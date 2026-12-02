<?php
namespace App\Http\Controllers;
use App\Models\{Document, Item, Loan};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};

class AppController extends Controller {
    private function bphOnly() { abort_unless(auth()->user()->role === 'bph', 403); }

    function dashboard() {
        $u = auth()->user(); $p = Document::query();
        $u->role === 'bph' ? $p->where('status', 'review_bph') : $p->where('uploader_id', $u->id)->where('status', '!=', 'approved');
        return view('dashboard', [
            'total' => Document::count(),
            'approved' => Document::where('status', 'approved')->count(),
            'waiting' => Document::where('status', 'review_bph')->count(),
            'rejected' => Document::where('status', 'rejected')->count(),
            'loansActive' => Loan::where('status', 'dipinjam')->count(),
            'perDept' => Document::select(DB::raw("COALESCE(department, 'Tanpa departemen') as dep"), DB::raw('count(*) c'))->groupBy('dep')->pluck('c', 'dep'),
            'perMonth' => Document::where('status', 'approved')->get(['updated_at'])->groupBy(fn ($d) => $d->updated_at->format('Y-m'))->map->count()->sortKeys(),
            'pending' => $p->latest()->take(8)->get(),
        ]);
    }

    function docForm() { return view('docs'); }

    function docStore(Request $r) {
        $u = auth()->user();
        $v = $r->validate(['title' => 'required|max:150', 'type' => 'required|in:' . implode(',', array_keys(Document::TYPES)),
            'department' => 'required|in:' . implode(',', Document::DEPTS), 'file' => 'required|file|mimes:pdf,doc,docx|max:10240']);
        $bph = $u->role === 'bph'; // BPH Inti: langsung disetujui. Staf: antre di BPH Inti.
        $d = Document::make(['title' => $v['title'], 'type' => $v['type'], 'department' => $v['department'], 'uploader_id' => $u->id,
            'file_path' => $r->file('file')->store('documents', 'local'),
            'status' => $bph ? 'approved' : 'review_bph', 'note' => $bph ? 'Disetujui' : null]);
        return redirect('/arsip/' . $d->id)->with('ok', $bph ? 'Dokumen langsung disetujui dan tersimpan di Arsip.' : 'Dokumen terkirim dan menunggu pemeriksaan BPH Inti.');
    }

    function arsip(Request $r) {
        $q = Document::with('uploader');
        foreach (['type', 'status', 'department'] as $f) if ($r->filled($f)) $q->where($f, $r->$f);
        if ($r->filled('q')) $q->where('title', 'like', '%' . $r->q . '%');
        return view('arsip', ['docs' => $q->latest()->get()]);
    }
    function arsipShow(Document $doc) { return view('arsip-show', ['d' => $doc->load('uploader')]); }

    function review(Request $r, Document $doc) {
        $this->bphOnly();
        $a = $r->validate(['action' => 'required|in:approve,reject', 'note' => 'required_if:action,reject|nullable|string|max:255'],
            ['note.required_if' => 'Alasan penolakan wajib diisi.']);
        if ($doc->status !== 'review_bph') return back()->withErrors(['doc' => 'Dokumen ini sudah diperiksa.']);
        $doc->update(['status' => $a['action'] === 'approve' ? 'approved' : 'rejected', 'note' => trim((string) ($a['note'] ?? '')) ?: null]);
        return back()->with('ok', $a['action'] === 'approve' ? 'Dokumen disetujui.' : 'Dokumen ditolak dan tetap tersimpan di Arsip.');
    }

    function docDelete(Document $doc) {
        $this->bphOnly();
        if ($disk = $this->fileDisk($doc)) Storage::disk($disk)->delete($doc->file_path);
        $doc->delete();
        return redirect('/arsip')->with('ok', 'Dokumen dihapus dari Arsip.');
    }

    // Berkas baru disimpan di disk privat ('local'); dokumen lama bisa berada di disk 'public'.
    private function fileDisk(Document $doc) {
        if (!$doc->file_path) return null;
        foreach (['local', 'public'] as $d) if (Storage::disk($d)->exists($doc->file_path)) return $d;
        return null;
    }
    function berkas(Document $doc) {
        $disk = $this->fileDisk($doc);
        abort_unless($disk, 404, 'Berkas tidak ditemukan.');
        $name = \Illuminate\Support\Str::slug($doc->title) . '.' . pathinfo($doc->file_path, PATHINFO_EXTENSION);
        return Storage::disk($disk)->response($doc->file_path, $name, ['X-Content-Type-Options' => 'nosniff']);
    }

    private function itemRules() {
        return ['name' => 'required|max:100', 'category' => 'nullable|max:60', 'qty' => 'required|integer|min:0', 'condition' => 'required|in:Baik,Perlu servis,Rusak', 'location' => 'nullable|max:80'];
    }
    function inventory() {
        return view('inventory', [
            'items' => Item::withSum(['loans as dipinjam' => fn ($q) => $q->where('status', 'dipinjam')], 'qty')->orderBy('name')->get(),
            'active' => Loan::with(['item', 'user'])->where('status', 'dipinjam')->orderBy('planned_return_date')->get(),
            'history' => Loan::with(['item', 'user', 'finisher'])->where('status', 'selesai')->latest('returned_at')->take(50)->get(),
        ]);
    }
    function itemStore(Request $r) { Item::create($r->validate($this->itemRules())); return back()->with('ok', 'Barang ditambahkan.'); }
    function itemEdit(Item $item) { return view('inventory-edit', ['i' => $item]); }
    function itemUpdate(Request $r, Item $item) { $item->update($r->validate($this->itemRules())); return redirect('/inventory')->with('ok', 'Barang diperbarui.'); }
    function itemDelete(Item $item) {
        $this->bphOnly();
        if ($item->loans()->exists()) return back()->withErrors(['item' => 'Barang ini punya riwayat peminjaman sehingga tidak dapat dihapus.']);
        $item->delete();
        return back()->with('ok', 'Barang dihapus.');
    }

    function loanStore(Request $r, Item $item) {
        $v = $r->validate(['qty' => 'required|integer|min:1', 'purpose' => 'required|max:150', 'planned_return_date' => 'required|date|after_or_equal:today', 'contact_note' => 'nullable|max:150']);
        $err = DB::transaction(function () use ($v, $item) {
            $i = Item::whereKey($item->id)->lockForUpdate()->first();
            if ($v['qty'] > $i->qty) return "Jumlah melebihi stok tersedia ({$i->qty}).";
            $i->decrement('qty', $v['qty']);
            Loan::create($v + ['item_id' => $i->id, 'user_id' => auth()->id(), 'borrowed_at' => now(), 'status' => 'dipinjam']);
            return null;
        });
        return $err ? back()->withErrors(['qty' => $err])->withInput() : back()->with('ok', 'Peminjaman dicatat dengan status Sedang Dipinjam.');
    }

    function loanDone(Loan $loan) {
        $ok = DB::transaction(function () use ($loan) {
            $l = Loan::whereKey($loan->id)->lockForUpdate()->first();
            if ($l->status !== 'dipinjam') return false; // sudah selesai: stok tidak ditambah lagi
            Item::whereKey($l->item_id)->lockForUpdate()->first()->increment('qty', $l->qty);
            $l->update(['status' => 'selesai', 'returned_at' => now(), 'returned_by' => auth()->id()]);
            return true;
        });
        return $ok ? back()->with('ok', 'Peminjaman selesai dan stok dikembalikan.') : back()->withErrors(['loan' => 'Peminjaman ini sudah selesai sebelumnya.']);
    }
}

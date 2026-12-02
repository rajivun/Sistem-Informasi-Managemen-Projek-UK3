<?php
namespace App\Http\Controllers;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestController extends Controller {
    function form() { return view('guest.kirim'); }

    function store(Request $r) {
        $v = $r->validate([
            'sender' => 'required|string|max:120',
            'contact' => 'required|string|max:30',
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ], [
            'sender.required' => 'Instansi/asal pengirim wajib diisi.',
            'contact.required' => 'Narahubung wajib diisi.',
            'file.required' => 'Berkas dokumen wajib dipilih.',
            'file.mimes' => 'Format berkas harus PDF atau DOC/DOCX.',
            'file.max' => 'Ukuran berkas maksimal 10 MB.',
        ]);
        $f = $r->file('file');
        $d = Document::make([
            'title' => Str::limit(pathinfo($f->getClientOriginalName(), PATHINFO_FILENAME), 140, '') ?: 'Dokumen dari Guest',
            'type' => 'surat', 'sender' => $v['sender'], 'contact' => $v['contact'],
            'file_path' => $f->store('documents', 'local'), // disk privat; tidak ada URL publik
            'status' => 'review_bph', // menunggu BPH Inti
        ]);
        session(['kode_terakhir' => $d->code]);
        return redirect('/guest/sukses');
    }

    function sukses() {
        $kode = session('kode_terakhir');
        return $kode ? view('guest.sukses', ['kode' => $kode]) : redirect('/guest/kirim');
    }

    function status(Request $r) {
        if (!$r->filled('code')) return view('guest.status', ['doc' => null]);
        $code = Str::limit(strtoupper(ltrim(trim($r->code), '#')), 40, '');
        // Hanya dokumen yang dikirim Guest yang dapat dicek tanpa login; dokumen internal tidak pernah ditampilkan.
        $doc = Document::where('code', $code)->whereNotNull('sender')->first();
        $view = view('guest.status', ['doc' => $doc]);
        return $doc ? $view : $view->withErrors(['code' => 'Kode dokumen tidak ditemukan.']);
    }
}

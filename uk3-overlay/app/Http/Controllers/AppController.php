<?php
namespace App\Http\Controllers;
use App\Models\{Document, Task, Item, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppController extends Controller {
    private function pendingFor($u) {
        $q = Document::query();
        if ($u->role == 'menengah') { $q->where('status', 'review_koor'); if ($u->department) $q->where('department', $u->department); }
        elseif ($u->role == 'bph') $q->where('status', 'review_bph');
        else $q->where('uploader_id', $u->id)->where('status', '!=', 'approved');
        return $q->latest()->take(8)->get();
    }

    function dashboard() {
        return view('dashboard', [
            'total' => Document::count(),
            'approved' => Document::where('status', 'approved')->count(),
            'koor' => Document::where('status', 'review_koor')->count(),
            'bph' => Document::where('status', 'review_bph')->count(),
            'tasks' => Task::select('status', DB::raw('count(*) c'))->groupBy('status')->pluck('c', 'status'),
            'perDept' => Document::select('department', DB::raw('count(*) c'))->whereNotNull('department')->groupBy('department')->pluck('c', 'department'),
            'perMonth' => Document::where('status', 'approved')->select(DB::raw("DATE_FORMAT(updated_at,'%Y-%m') m"), DB::raw('count(*) c'))->groupBy('m')->orderBy('m')->pluck('c', 'm'),
            'pending' => $this->pendingFor(auth()->user()),
        ]);
    }

    function docs(Request $r) {
        $u = auth()->user(); $q = Document::with('uploader');
        if ($u->role == 'operasional') $q->where(fn ($x) => $x->where('status', 'approved')->orWhere('uploader_id', $u->id));
        elseif ($u->role == 'menengah') $q->where(fn ($x) => $x->where('status', 'approved')->orWhere('department', $u->department)->orWhere('uploader_id', $u->id));
        foreach (['type', 'status', 'department'] as $f) if ($r->filled($f)) $q->where($f, $r->$f);
        if ($r->filled('q')) $q->where('title', 'like', '%' . $r->q . '%');
        return view('docs', ['docs' => $q->latest()->get()]);
    }

    function docStore(Request $r) {
        $u = auth()->user();
        $v = $r->validate(['title' => 'required|max:150', 'type' => 'required|in:' . implode(',', Document::TYPES),
            'department' => 'required|in:' . implode(',', Document::DEPTS), 'file' => 'required|file|mimes:pdf,doc,docx|max:10240']);
        $status = in_array($v['type'], Document::ARCHIVE) || $u->role == 'bph' ? 'approved' : ($u->role == 'menengah' ? 'review_bph' : 'review_koor');
        $d = Document::make(['title' => $v['title'], 'type' => $v['type'], 'department' => $v['department'], 'uploader_id' => $u->id,
            'file_path' => $r->file('file')->store('documents', 'public'), 'status' => $status]);
        return back()->with('ok', "Dokumen tersimpan dengan kode #{$d->code}.");
    }

    function review(Request $r, Document $doc) {
        $u = auth()->user();
        $a = $r->validate(['action' => 'required|in:approve,reject', 'note' => 'nullable|string|max:255']);
        $ok = $a['action'] == 'approve';
        if ($u->role == 'menengah' && $doc->status == 'review_koor' && (!$u->department || $u->department == $doc->department)) $next = $ok ? 'review_bph' : 'rejected';
        elseif ($u->role == 'bph' && $doc->status == 'review_bph') $next = $ok ? 'approved' : 'rejected';
        else abort(403);
        $doc->update(['status' => $next, 'note' => $a['note']]);
        return back()->with('ok', 'Status dokumen diperbarui.');
    }

    function tracker() {
        $tasks = Task::with('pic')->orderBy('start_date')->get();
        $min = $tasks->min('start_date'); $max = $tasks->max('due_date');
        $span = $min ? max(1, abs($min->diffInDays($max)) + 1) : 1;
        return view('tracker', ['tasks' => $tasks->groupBy('event'), 'min' => $min, 'span' => $span, 'users' => User::orderBy('name')->get()]);
    }
    function taskStore(Request $r) {
        abort_if(auth()->user()->role == 'bph', 403);
        Task::create($r->validate(['event' => 'required|max:100', 'department' => 'required', 'title' => 'required|max:150', 'pic_id' => 'required|exists:users,id',
            'start_date' => 'required|date', 'due_date' => 'required|date|after_or_equal:start_date']));
        return back()->with('ok', 'Tugas ditambahkan.');
    }
    function taskStatus(Request $r, Task $task) {
        abort_if(auth()->user()->role == 'bph', 403);
        $task->update($r->validate(['status' => 'required|in:todo,progress,done']));
        return back();
    }

    function inventory() { return view('inventory', ['items' => Item::orderBy('name')->get()]); }
    function itemStore(Request $r) {
        abort_if(auth()->user()->role == 'operasional', 403);
        Item::create($r->validate(['name' => 'required|max:100', 'category' => 'nullable|max:60', 'qty' => 'required|integer|min:0', 'condition' => 'required', 'location' => 'nullable|max:80']));
        return back()->with('ok', 'Barang ditambahkan.');
    }
    function itemDelete(Item $item) {
        abort_if(auth()->user()->role == 'operasional', 403);
        $item->delete();
        return back()->with('ok', 'Barang dihapus.');
    }
}

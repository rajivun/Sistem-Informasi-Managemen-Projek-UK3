<?php
namespace App\Http\Controllers;
use App\Models\Document;
use Illuminate\Http\Request;

class GuestController extends Controller {
    function form() { return view('guest.kirim'); }
    function store(Request $r) {
        $v = $r->validate(['sender' => 'required|max:120', 'contact' => 'required|max:30', 'file' => 'required|file|mimes:pdf,doc,docx|max:10240']);
        $f = $r->file('file');
        $d = Document::make([
            'title' => $f->getClientOriginalName(), 'type' => 'surat', 'sender' => $v['sender'], 'contact' => $v['contact'],
            'file_path' => $f->store('documents', 'public'), 'status' => 'review_bph',
        ]);
        return view('guest.sukses', ['doc' => $d]);
    }
    function status(Request $r) {
        if (!$r->filled('code')) return view('guest.status', ['doc' => null]);
        $code = strtoupper(ltrim(trim($r->code), '#'));
        $doc = Document::where('code', $code)->first();
        $view = view('guest.status', ['doc' => $doc]);
        return $doc ? $view : $view->withErrors(['code' => 'Kode dokumen tidak ditemukan.']);
    }
}

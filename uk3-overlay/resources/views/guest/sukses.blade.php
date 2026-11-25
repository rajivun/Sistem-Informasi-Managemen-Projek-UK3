@extends('layouts.base')
@section('title', 'Berhasil dikirim')
@section('body')
<div class="topbar"><a href="/">« Kembali</a><span>Kirim Dokumen Baru</span></div>
<div class="paper center" style="max-width:480px">
  <h1>Berhasil dikirim!</h1><p>Dokumen akan ditinjau secepatnya oleh BPH UK3.</p>
  <b>Simpan kode dokumen Anda:</b><br><span class="code">#{{ $doc->code }}</span><br><br>
  <a class="btn" href="/guest/status?code={{ $doc->code }}">Cek status dokumen</a>
</div>
@endsection

@extends('layouts.base')
@section('title', 'Berhasil dikirim · UK3 UNNES')
@section('body')
<div class="topbar"><a href="/">« Beranda</a><span>Kirim Dokumen Baru</span></div>
<div class="paper center" style="max-width:480px">
  <h1>Berhasil dikirim!</h1><p>Dokumen akan ditinjau secepatnya oleh BPH UK3.</p>
  <b>Simpan kode dokumen Anda:</b><br><span class="code">#{{ $kode }}</span>
  <p><small>Kode ini diperlukan untuk mengecek status dokumen.</small></p>
  <a class="btn" href="/guest/status?code={{ $kode }}">Cek Status Dokumen</a>
</div>
@endsection

@extends('layouts.base')
@section('body')
<div class="split">
  <section class="hero"><h1>Shalom, Selamat Datang!</h1><p>Portal resmi layanan administrasi dan kolaborasi UK3 UNNES.</p></section>
  <section class="stage">
    <h2>Pilih Peran Anda</h2>
    <a class="role" href="/login"><div><b>BPH UK3</b><small>Akses dasbor, arsip, dan inventory (BPH Inti dan Staf)</small></div></a>
    <div class="role multi"><div><b>Guest</b><small>Kirim surat, proposal, atau kerja sama tanpa login</small>
      <div class="subs"><a href="/guest/kirim">Kirim Dokumen</a><a href="/guest/status">Cek Status Dokumen</a></div></div></div>
    <div class="role"><div><b>Kontak Darurat</b><small>Hubungi <a href="tel:12345678"><b style="display:inline">12345678</b></a></small></div></div>
  </section>
</div>
@endsection

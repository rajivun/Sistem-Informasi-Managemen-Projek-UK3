@extends('layouts.base')
@section('body')
<div class="split">
  <section class="hero"><h1>Shalom, Selamat Datang!</h1><p>Portal resmi layanan administrasi dan kolaborasi UK3 UNNES.</p></section>
  <section class="stage">
    <h2>Pilih Peran Anda</h2>
    <a class="role" href="/login"><div><b>BPH UK3</b><small>Akses dasbor dan program kerja</small></div></a>
    <a class="role" href="/guest/kirim"><div><b>Guest</b><small>Kirim surat, proposal, kerja sama</small></div></a>
    <a class="role" href="/guest/status"><div><b>Cek status dokumen</b><small>Pakai kode dokumen yang Anda terima</small></div></a>
  </section>
</div>
@endsection

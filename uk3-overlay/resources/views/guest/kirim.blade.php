@extends('layouts.base')
@section('title', 'Kirim Dokumen · UK3 UNNES')
@section('body')
<div class="topbar"><a href="/">« Kembali</a><span>Kirim Dokumen Baru</span></div>
<form method="post" action="/guest/kirim" enctype="multipart/form-data" class="paper">@csrf
  <h1>Portal Dokumen UK3 UNNES</h1>
  <label for="sender">Instansi / asal pengirim</label><input id="sender" name="sender" value="{{ old('sender') }}" placeholder="Contoh: BEM Fakultas Teknik" required>
  <label for="contact">Narahubung</label><input id="contact" name="contact" value="{{ old('contact') }}" placeholder="Contoh: 0812345678" required>
  <label for="file">Unggah dokumen (PDF atau DOC, maks. 10 MB)</label><input id="file" name="file" type="file" accept=".pdf,.doc,.docx" required>
  @if ($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
  <p class="center"><button class="btn">Kirim</button></p>
</form>
<div class="foot">“Apa pun juga yang kamu perbuat, perbuatlah dengan segenap hatimu seperti untuk Tuhan dan bukan untuk manusia” — Kolose 3:23</div>
@endsection

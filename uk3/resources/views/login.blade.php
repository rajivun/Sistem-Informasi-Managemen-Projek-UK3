@extends('layouts.base')
@section('title', 'Masuk · UK3 UNNES')
@section('body')
<div class="split">
  <section class="hero"><h1>Selamat Datang Kembali</h1><p>Masuk untuk mengelola agenda, dokumen, dan kebutuhan organisasi Anda.</p></section>
  <section class="stage"><form method="post" action="/login" class="paper" style="width:100%">@csrf
    <h1>Masuk</h1>
    <label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@students.unnes.ac.id" required>
    @error('email')<div class="err">{{ $message }}</div>@enderror
    <label for="password">Kata sandi</label><input id="password" name="password" type="password" required>
    <label for="role">Peran</label>
    <select id="role" name="role" required><option value="">Pilih peran Anda</option>
      @foreach (\App\Models\User::ROLES as $k => $l)<option value="{{ $k }}" @selected(old('role') == $k)>{{ $l }}</option>@endforeach</select>
    <label style="font-weight:400"><input type="checkbox" name="remember" value="1" style="width:auto"> Ingatkan saya</label>
    <p class="center"><button class="btn">Masuk</button></p>
    <p class="center"><a href="/">Kembali</a></p>
  </form></section>
</div>
@endsection

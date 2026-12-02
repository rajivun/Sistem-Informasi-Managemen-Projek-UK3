@extends('layouts.app')
@section('title', 'Edit Barang · UK3')
@section('heading', 'Edit Barang')
@section('content')
<div class="card"><form method="post" action="/inventory/{{ $i->id }}" class="row">@csrf @method('PUT')
  <div><label for="n">Nama</label><input id="n" name="name" value="{{ old('name', $i->name) }}" required></div>
  <div><label for="c">Kategori</label><input id="c" name="category" value="{{ old('category', $i->category) }}"></div>
  <div><label for="q">Stok tersedia</label><input id="q" type="number" min="0" name="qty" value="{{ old('qty', $i->qty) }}" required></div>
  <div><label for="k">Kondisi</label><select id="k" name="condition">@foreach (['Baik', 'Perlu servis', 'Rusak'] as $k)<option @selected(old('condition', $i->condition) == $k)>{{ $k }}</option>@endforeach</select></div>
  <div><label for="l">Lokasi</label><input id="l" name="location" value="{{ old('location', $i->location) }}"></div>
  <div style="align-self:end"><button class="btn">Simpan</button> <a href="/inventory">Batal</a></div>
</form></div>
@endsection

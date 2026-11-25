@extends('layouts.app')
@section('title', 'Inventory · UK3')
@section('heading', 'Inventory')
@section('content')
@php $edit = auth()->user()->role != 'operasional'; @endphp
@if ($edit)
<div class="card"><h3>Tambah barang</h3>
  <form method="post" action="/inventory" class="row">@csrf
    <div><label for="n">Nama</label><input id="n" name="name" required></div>
    <div><label for="c">Kategori</label><input id="c" name="category"></div>
    <div><label for="q">Jumlah</label><input id="q" type="number" min="0" name="qty" value="1" required></div>
    <div><label for="k">Kondisi</label><select id="k" name="condition"><option>Baik</option><option>Perlu servis</option><option>Rusak</option></select></div>
    <div><label for="l">Lokasi</label><input id="l" name="location"></div>
    <div style="align-self:end"><button class="btn">Tambah</button></div>
  </form></div>
@endif
<div class="card tbl"><table>
  <tr><th>Barang</th><th>Kategori</th><th>Jumlah</th><th>Kondisi</th><th>Lokasi</th>@if ($edit)<th></th>@endif</tr>
  @forelse ($items as $i)
  <tr><td>{{ $i->name }}</td><td>{{ $i->category }}</td><td>{{ $i->qty }}</td><td>{{ $i->condition }}</td><td>{{ $i->location }}</td>
    @if ($edit)<td><form method="post" action="/inventory/{{ $i->id }}" onsubmit="return confirm('Hapus barang ini?')">@csrf @method('DELETE')<button class="btn sm ghost" style="color:var(--cream)">Hapus</button></form></td>@endif</tr>
  @empty <tr><td colspan="6">Belum ada barang.</td></tr> @endforelse
</table></div>
@endsection

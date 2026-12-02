@extends('layouts.app')
@section('title', 'Inventory · UK3')
@section('heading', 'Inventory')
@section('content')
@php $bph = auth()->user()->role == 'bph'; @endphp
<div class="card"><h3>Tambah barang</h3>
  <form method="post" action="/inventory" class="row">@csrf
    <div><label for="n">Nama</label><input id="n" name="name" required></div>
    <div><label for="c">Kategori</label><input id="c" name="category"></div>
    <div><label for="q">Stok tersedia</label><input id="q" type="number" min="0" name="qty" value="1" required></div>
    <div><label for="k">Kondisi</label><select id="k" name="condition"><option>Baik</option><option>Perlu servis</option><option>Rusak</option></select></div>
    <div><label for="l">Lokasi</label><input id="l" name="location"></div>
    <div style="align-self:end"><button class="btn">Tambah</button></div>
  </form></div>
<div class="card tbl"><h3>Daftar barang</h3><table>
  <tr><th>Barang</th><th>Kategori</th><th>Tersedia</th><th>Dipinjam</th><th>Total</th><th>Status</th><th>Kondisi</th><th>Lokasi</th><th>Tindakan</th></tr>
  @forelse ($items as $i)
  @php $dp = (int) $i->dipinjam; @endphp
  <tr><td>{{ $i->name }}</td><td>{{ $i->category }}</td><td>{{ $i->qty }}</td><td>{{ $dp }}</td><td>{{ $i->qty + $dp }}</td><td>@if ($dp == 0 && $i->qty > 0)<span class="b b-done">Tersedia</span>@elseif ($i->qty > 0)<span class="b b-progress">Sebagian Dipinjam</span>@elseif ($dp > 0)<span class="b b-progress">Sedang Dipinjam</span>@else<span class="b b-todo">Habis</span>@endif</td><td>{{ $i->condition }}</td><td>{{ $i->location }}</td>
    <td>
      <details><summary>Pinjam</summary>
        <form method="post" action="/inventory/{{ $i->id }}/pinjam" class="row" style="min-width:230px">@csrf
          <div><label for="jq{{ $i->id }}">Jumlah</label><input id="jq{{ $i->id }}" type="number" name="qty" min="1" max="{{ $i->qty }}" value="1" required></div>
          <div><label for="jp{{ $i->id }}">Keperluan</label><input id="jp{{ $i->id }}" name="purpose" required></div>
          <div><label for="jr{{ $i->id }}">Rencana kembali</label><input id="jr{{ $i->id }}" type="date" name="planned_return_date" required></div>
          <div><label for="jc{{ $i->id }}">Catatan/kontak</label><input id="jc{{ $i->id }}" name="contact_note"></div>
          <div><button class="btn sm">Pinjam</button></div>
        </form></details>
      <a href="/inventory/{{ $i->id }}/edit">Edit</a>
      @if ($bph)<form method="post" action="/inventory/{{ $i->id }}" onsubmit="return confirm('Hapus barang ini?')" style="display:inline">@csrf @method('DELETE')<button class="btn sm ghost" style="color:var(--cream)">Hapus</button></form>@endif
    </td></tr>
  @empty <tr><td colspan="9">Belum ada barang.</td></tr> @endforelse
</table></div>
<div class="card tbl"><h3>Sedang dipinjam</h3><table>
  <tr><th>Barang</th><th>Jumlah</th><th>Peminjam</th><th>Keperluan</th><th>Tanggal pinjam</th><th>Rencana kembali</th><th>Kontak/catatan</th><th>Status</th><th></th></tr>
  @forelse ($active as $l)
  <tr><td>{{ $l->item->name }}</td><td>{{ $l->qty }}</td><td>{{ $l->user->name ?? '-' }}</td><td>{{ $l->purpose }}</td><td>{{ $l->borrowed_at->format('d M Y') }}</td><td>{{ $l->planned_return_date->format('d M Y') }}</td><td>{{ $l->contact_note }}</td>
    <td><span class="b b-progress">Sedang Dipinjam</span></td>
    <td><form method="post" action="/peminjaman/{{ $l->id }}/selesai">@csrf<button class="btn sm">Sudah Selesai Dipinjam</button></form></td></tr>
  @empty <tr><td colspan="9">Tidak ada barang yang sedang dipinjam.</td></tr> @endforelse
</table></div>
<div class="card tbl"><h3>Riwayat peminjaman</h3><table>
  <tr><th>Barang</th><th>Jumlah</th><th>Peminjam</th><th>Tanggal pinjam</th><th>Dikembalikan</th><th>Diselesaikan oleh</th></tr>
  @forelse ($history as $l)
  <tr><td>{{ $l->item->name }}</td><td>{{ $l->qty }}</td><td>{{ $l->user->name ?? '-' }}</td><td>{{ $l->borrowed_at->format('d M Y') }}</td><td>{{ $l->returned_at?->format('d M Y H:i') }}</td><td>{{ $l->finisher->name ?? '-' }}</td></tr>
  @empty <tr><td colspan="6">Belum ada riwayat.</td></tr> @endforelse
</table></div>
@endsection

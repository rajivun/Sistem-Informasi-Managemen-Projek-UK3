@extends('layouts.app')
@section('title', 'Arsip · UK3')
@section('heading', 'Arsip Dokumen')
@section('content')
<form method="get" class="card row">
  <div><label for="q">Cari judul</label><input id="q" name="q" value="{{ request('q') }}"></div>
  <div><label for="ft">Jenis</label><select id="ft" name="type"><option value="">Semua</option>@foreach (\App\Models\Document::TYPES as $k => $l)<option value="{{ $k }}" @selected(request('type') == $k)>{{ $l }}</option>@endforeach</select></div>
  <div><label for="fd">Departemen</label><select id="fd" name="department"><option value="">Semua</option>@foreach (\App\Models\Document::DEPTS as $t)<option @selected(request('department') == $t)>{{ $t }}</option>@endforeach</select></div>
  <div><label for="fs">Status</label><select id="fs" name="status"><option value="">Semua</option>@foreach (\App\Models\Document::STATUS as $k => $l)<option value="{{ $k }}" @selected(request('status') == $k)>{{ $l }}</option>@endforeach</select></div>
  <div style="align-self:end"><button class="btn">Terapkan</button></div>
</form>
<div class="card tbl"><table>
  <tr><th>Kode</th><th>Judul</th><th>Jenis</th><th>Departemen / pengirim</th><th>Pengaju &amp; tanggal</th><th>Status</th><th>Tindakan</th></tr>
  @forelse ($docs as $d)
  <tr><td>#{{ $d->code }}</td>
    <td><a href="/arsip/{{ $d->id }}">{{ $d->title }}</a>@if ($d->note)<br><small>Catatan: {{ $d->note }}</small>@endif</td>
    <td>{{ $d->typeLabel() }}</td><td>{{ $d->department ?? $d->sender ?? 'Tanpa departemen' }}</td><td>{{ $d->uploader->name ?? ($d->sender ? 'Guest' : '-') }}<br><small>{{ $d->created_at->format('d M Y') }}</small></td>
    <td><span class="b b-{{ $d->status }}">{{ $d->statusLabel() }}</span></td>
    <td>@include('_review')
      @if (auth()->user()->role == 'bph')<form method="post" action="/arsip/{{ $d->id }}" onsubmit="return confirm('Hapus dokumen ini dari Arsip?')">@csrf @method('DELETE')<button class="btn sm ghost" style="color:var(--cream)">Hapus</button></form>@endif</td></tr>
  @empty <tr><td colspan="7">Belum ada dokumen yang cocok. Ajukan dokumen lewat menu Ajukan Dokumen.</td></tr> @endforelse
</table></div>
@endsection

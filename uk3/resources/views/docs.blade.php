@extends('layouts.app')
@section('title', 'Dokumen · UK3')
@section('heading', 'Repositori Dokumen')
@section('content')
<div class="card"><h3>Unggah dokumen</h3>
  <form method="post" action="/dokumen" enctype="multipart/form-data" class="row">@csrf
    <div><label for="t">Judul</label><input id="t" name="title" required></div>
    <div><label for="ty">Jenis</label><select id="ty" name="type">@foreach (\App\Models\Document::TYPES as $t)<option>{{ $t }}</option>@endforeach</select></div>
    <div><label for="dp">Departemen</label><select id="dp" name="department">@foreach (\App\Models\Document::DEPTS as $t)<option @selected(auth()->user()->department == $t)>{{ $t }}</option>@endforeach</select></div>
    <div><label for="f">Berkas (PDF/DOC)</label><input id="f" type="file" name="file" accept=".pdf,.doc,.docx" required></div>
    <div style="align-self:end"><button class="btn">Unggah</button></div>
  </form>
  <small>Surat, proposal, RAB, dan LPJ melewati alur ACC. Notulen, hasil sidang, aturan, dan template langsung masuk arsip.</small></div>
<form method="get" class="card row">
  <div><label for="q">Cari</label><input id="q" name="q" value="{{ request('q') }}"></div>
  <div><label for="ft">Jenis</label><select id="ft" name="type"><option value="">Semua</option>@foreach (\App\Models\Document::TYPES as $t)<option @selected(request('type') == $t)>{{ $t }}</option>@endforeach</select></div>
  <div><label for="fs">Status</label><select id="fs" name="status"><option value="">Semua</option>@foreach (\App\Models\Document::STATUS as $k => $l)<option value="{{ $k }}" @selected(request('status') == $k)>{{ $l }}</option>@endforeach</select></div>
  <div style="align-self:end"><button class="btn">Terapkan</button></div>
</form>
<div class="card tbl"><table>
  <tr><th>Kode</th><th>Judul</th><th>Jenis</th><th>Departemen / pengirim</th><th>Status</th><th>Tindakan</th></tr>
  @forelse ($docs as $d)
  <tr><td>#{{ $d->code }}</td>
    
<td>
    @if ($d->file_path)
        <a href="{{ asset('storage/' . $d->file_path) }}" target="_blank">
            {{ $d->title }}
        </a>
    @else
        {{ $d->title }}
    @endif

    @if ($d->note)
        <br>
        <small>Catatan: {{ $d->note }}</small>
    @endif
</td>

    <td>{{ $d->type }}</td><td>{{ $d->department ?? $d->sender }}</td>
    <td><span class="b b-{{ $d->status }}">{{ \App\Models\Document::STATUS[$d->status] }}</span></td><td>@include('_review')</td></tr>
  @empty <tr><td colspan="6">Belum ada dokumen. Unggah dokumen pertama lewat formulir di atas.</td></tr> @endforelse
</table></div>
@endsection

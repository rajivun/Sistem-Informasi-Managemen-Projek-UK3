@extends('layouts.app')
@section('title', 'Ajukan Dokumen · UK3')
@section('heading', 'Ajukan Dokumen')
@section('content')
<div class="card">
  <form method="post" action="/dokumen" enctype="multipart/form-data" class="row">@csrf
    <div><label for="t">Judul</label><input id="t" name="title" value="{{ old('title') }}" required></div>
    <div><label for="ty">Jenis</label><select id="ty" name="type">@foreach (\App\Models\Document::TYPES as $k => $l)<option value="{{ $k }}" @selected(old('type') == $k)>{{ $l }}</option>@endforeach</select></div>
    <div><label for="dp">Departemen</label><select id="dp" name="department">@foreach (\App\Models\Document::DEPTS as $t)<option @selected(old('department', auth()->user()->department) == $t)>{{ $t }}</option>@endforeach</select></div>
    <div><label for="f">Berkas (PDF/DOC, maks. 10 MB)</label><input id="f" type="file" name="file" accept=".pdf,.doc,.docx" required></div>
    <div style="align-self:end"><button class="btn">Kirim dokumen</button></div>
  </form>
  <p><small>{{ auth()->user()->role == 'bph' ? 'Dokumen dari BPH Inti langsung berstatus Disetujui dan masuk Arsip.' : 'Dokumen dari Staf akan diperiksa BPH Inti. Pantau statusnya di Arsip.' }}</small></p>
</div>
@endsection

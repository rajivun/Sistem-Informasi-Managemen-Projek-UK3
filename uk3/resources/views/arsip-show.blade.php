@extends('layouts.app')
@section('title', 'Detail Dokumen · UK3')
@section('heading', $d->title)
@section('content')
<div class="card">
  <p><span class="b b-{{ $d->status }}">{{ $d->statusLabel() }}</span></p>
  <p>Kode: #{{ $d->code }}<br>Jenis: {{ $d->typeLabel() }}<br>Departemen / pengirim: {{ $d->department ?? $d->sender ?? 'Tanpa departemen' }}<br>Pengaju: {{ $d->uploader->name ?? ($d->sender ? 'Guest' : '-') }}<br>@if ($d->sender)<br>Instansi pengirim (Guest): {{ $d->sender }}<br>Narahubung: {{ $d->contact }}@endif<br>Dikirim: {{ $d->created_at->format('d M Y H:i') }}<br>{{ $d->status == 'rejected' ? 'Alasan penolakan' : 'Catatan' }}: {{ $d->note ?: '-' }}</p>
  @if ($d->file_path)<p><a class="btn" href="/arsip/{{ $d->id }}/berkas" target="_blank">Buka berkas</a></p>@endif
  @include('_review')
  @if (auth()->user()->role == 'bph')<form method="post" action="/arsip/{{ $d->id }}" onsubmit="return confirm('Hapus dokumen ini dari Arsip?')" style="margin-top:.8rem">@csrf @method('DELETE')<button class="btn sm ghost" style="color:var(--cream)">Hapus dari Arsip</button></form>@endif
  <p><a href="/arsip">« Kembali ke Arsip</a></p>
</div>
@endsection

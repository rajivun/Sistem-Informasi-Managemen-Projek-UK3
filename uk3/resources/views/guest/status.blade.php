@extends('layouts.base')
@section('title', 'Cek Status Dokumen · UK3 UNNES')
@section('body')
<div class="topbar"><a href="/">« Kembali</a><span>Cek Status Dokumen</span></div>
<div class="paper">
  <h1>Portal Dokumen UK3 UNNES</h1>
  <form method="get" action="/guest/status"><label for="code">Kode dokumen</label>
    <input id="code" name="code" value="{{ request('code') }}" placeholder="Contoh: #UK3-2026-081" required>
    @error('code')<div class="err">{{ $message }}</div>@enderror
    <p class="center"><button class="btn">Lihat status</button></p></form>
  <p class="center"><a href="/guest/kirim">Kirim dokumen baru</a></p>
  @if ($doc)
    <hr>
    <p class="center"><b>Pelacakan dokumen #{{ $doc->code }}</b><br>Pengirim: {{ $doc->sender ?? ($doc->uploader->name ?? '-') }}</p>
    @php $bad = $doc->status == 'rejected'; $done = $doc->status == 'approved'; @endphp
    <div class="steps"><span class="dot">✓</span><span class="line"></span><span class="dot {{ $doc->status == 'review_bph' ? 'off' : '' }}">✓</span><span class="line"></span>
      <span class="dot {{ $bad ? 'bad' : ($done ? '' : 'off') }}">{{ $bad ? '✕' : ($done ? '✓' : '…') }}</span></div>
    <p class="center">Terkirim · Ditinjau · {{ $bad ? 'Ditolak' : 'Disetujui' }}</p>
    <p><b>{{ $doc->title }}</b><br>Status: {{ (\App\Models\Document::STATUS[$doc->status] ?? $doc->status) }}<br>Keterangan: {{ $doc->note ?: '-' }}</p>
  @endif
</div>
@endsection

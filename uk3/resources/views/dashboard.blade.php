@extends('layouts.app')
@section('title', 'Dasbor · UK3')
@section('heading', 'Shalom, ' . explode(' ', auth()->user()->name)[0] . '!')
@section('content')
<div class="grid">
  <div class="card stat"><b>{{ $total }}</b>Total dokumen</div>
  <div class="card stat"><b>{{ $approved }}</b>Disetujui</div>
  <div class="card stat"><b>{{ $waiting }}</b>Menunggu BPH Inti</div>
  <div class="card stat"><b>{{ $rejected }}</b>Ditolak</div>
  <div class="card stat"><b>{{ $loansActive }}</b>Sedang dipinjam</div>
</div>
<div class="card"><h3>{{ auth()->user()->role == 'bph' ? 'Dokumen menunggu pemeriksaan Anda' : 'Dokumen Anda yang belum disetujui' }}</h3>
  @forelse ($pending as $d)
    <div class="bar" style="grid-template-columns:1fr auto auto"><span><a href="/arsip/{{ $d->id }}">{{ $d->title }}</a> <small>({{ $d->typeLabel() }}, {{ $d->department ?? $d->sender ?? 'Tanpa departemen' }})</small></span>
      @include('_review')<span class="b b-{{ $d->status }}">{{ $d->statusLabel() }}</span></div>
  @empty <p>Tidak ada dokumen yang perlu ditindaklanjuti.</p> @endforelse
</div>
<div class="row" style="align-items:start">
  <div class="card"><h3>Dokumen per departemen</h3>
    @php $mx = max(1, $perDept->max() ?? 1); @endphp
    @forelse ($perDept as $dep => $c)<div class="bar"><span>{{ $dep }}</span><i style="width:{{ $c / $mx * 100 }}%"></i><b>{{ $c }}</b></div>@empty<p>Belum ada data.</p>@endforelse</div>
  <div class="card"><h3>Disetujui per periode</h3>
    @php $mm = max(1, $perMonth->max() ?? 1); @endphp
    @forelse ($perMonth as $m => $c)<div class="bar"><span>{{ $m }}</span><i style="width:{{ $c / $mm * 100 }}%"></i><b>{{ $c }}</b></div>@empty<p>Belum ada data.</p>@endforelse</div>
</div>
@endsection

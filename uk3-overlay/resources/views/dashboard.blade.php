@extends('layouts.app')
@section('title', 'Dasbor · UK3')
@section('heading', 'Shalom, ' . explode(' ', auth()->user()->name)[0] . '!')
@section('content')
<div class="grid">
  <div class="card stat"><b>{{ $total }}</b>Total dokumen</div>
  <div class="card stat"><b>{{ $approved }}</b>Disetujui</div>
  <div class="card stat"><b>{{ $koor }}</b>Menunggu Koordinator</div>
  <div class="card stat"><b>{{ $bph }}</b>Menunggu BPH Inti</div>
</div>
<div class="card"><h3>{{ auth()->user()->role == 'operasional' ? 'Dokumen Anda yang belum disetujui' : 'Dokumen menunggu review Anda' }}</h3>
  @forelse ($pending as $d)
    <div class="bar" style="grid-template-columns:1fr auto"><span>{{ $d->title }} <small>({{ $d->type }}, {{ $d->department ?? $d->sender }})</small></span>
      @include('_review')<span class="b b-{{ $d->status }}">{{ \App\Models\Document::STATUS[$d->status] }}</span></div>
  @empty <p>Tidak ada dokumen yang perlu ditindaklanjuti.</p> @endforelse
</div>
<div class="row" style="align-items:start">
  <div class="card"><h3>Dokumen per departemen</h3>
    @php $mx = max(1, $perDept->max() ?? 1); @endphp
    @forelse ($perDept as $dep => $c)<div class="bar"><span>{{ $dep }}</span><i style="width:{{ $c / $mx * 100 }}%"></i><b>{{ $c }}</b></div>@empty<p>Belum ada data.</p>@endforelse</div>
  <div class="card"><h3>Progres tugas</h3>
    @foreach (\App\Models\Task::STATUS as $k => $l)<div class="bar"><span>{{ $l }}</span><i style="width:{{ ($tasks[$k] ?? 0) / max(1, $tasks->sum()) * 100 }}%"></i><b>{{ $tasks[$k] ?? 0 }}</b></div>@endforeach</div>
  <div class="card"><h3>Disetujui per periode</h3>
    @forelse ($perMonth as $m => $c)<div class="bar"><span>{{ $m }}</span><i style="width:{{ $c / max(1, $perMonth->max()) * 100 }}%"></i><b>{{ $c }}</b></div>@empty<p>Belum ada data.</p>@endforelse</div>
</div>
@endsection

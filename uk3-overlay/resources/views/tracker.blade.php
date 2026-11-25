@extends('layouts.app')
@section('title', 'Tracker · UK3')
@section('heading', 'Tracker Progres Kegiatan')
@section('content')
@php $edit = auth()->user()->role != 'bph'; @endphp
@if ($edit)
<div class="card"><h3>Tambah tugas</h3>
  <form method="post" action="/tracker" class="row">@csrf
    <div><label for="e">Kegiatan</label><input id="e" name="event" placeholder="Natal Bersama 2026" required></div>
    <div><label for="d">Departemen</label><select id="d" name="department">@foreach (\App\Models\Document::DEPTS as $t)<option @selected(auth()->user()->department == $t)>{{ $t }}</option>@endforeach</select></div>
    <div><label for="ti">Tugas (WBS)</label><input id="ti" name="title" required></div>
    <div><label for="p">PIC</label><select id="p" name="pic_id">@foreach ($users as $x)<option value="{{ $x->id }}" @selected($x->id == auth()->id())>{{ $x->name }}</option>@endforeach</select></div>
    <div><label for="s">Mulai</label><input id="s" type="date" name="start_date" required></div>
    <div><label for="du">Tenggat</label><input id="du" type="date" name="due_date" required></div>
    <div style="align-self:end"><button class="btn">Tambah</button></div>
  </form></div>
@else<p>Mode lihat saja untuk BPH Inti.</p>@endif
<div class="card">
  @forelse ($tasks as $event => $list)
    <div class="g-ev">{{ $event }}</div>
    @foreach ($list as $t)
      <div class="g-row">
        <div><b>{{ $t->title }}</b><br><small>{{ $t->department }} · PIC {{ $t->pic->name ?? '-' }} · {{ $t->start_date->format('d M') }}–{{ $t->due_date->format('d M') }}</small>
          @if ($edit)<form method="post" action="/tracker/{{ $t->id }}">@csrf<select name="status" onchange="this.form.submit()" aria-label="Status">@foreach (\App\Models\Task::STATUS as $k => $l)<option value="{{ $k }}" @selected($t->status == $k)>{{ $l }}</option>@endforeach</select></form>
          @else<br><span class="b b-{{ $t->status }}">{{ \App\Models\Task::STATUS[$t->status] }}</span>@endif</div>
        <div class="g-track"><div class="g-bar {{ $t->status }}" style="left:{{ abs($min->diffInDays($t->start_date)) / $span * 100 }}%;width:{{ (abs($t->start_date->diffInDays($t->due_date)) + 1) / $span * 100 }}%"></div></div>
      </div>
    @endforeach
  @empty <p>Belum ada tugas. Tambahkan tugas pertama lewat formulir di atas.</p> @endforelse
</div>
@endsection

@extends('layouts.base')
@section('body')
@php $u = auth()->user(); $nav = ['/dashboard' => 'Dasbor', '/dokumen' => 'Ajukan Dokumen', '/arsip' => 'Arsip', '/inventory' => 'Inventory']; @endphp
<div class="app">
  <aside class="side">
    <div class="me"><b>{{ $u->name }}</b><small>{{ $u->roleLabel() }}{{ $u->department ? ' · ' . $u->department : '' }}</small></div>
    @foreach ($nav as $href => $label)<a href="{{ $href }}" class="{{ request()->is(ltrim($href, '/'), ltrim($href, '/') . '/*') ? 'on' : '' }}">{{ $label }}</a>@endforeach
    <form method="post" action="/logout">@csrf<button>Keluar</button></form>
  </aside>
  <main class="main">
    <h1>@yield('heading')</h1>
    @if (session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="ok" style="background:var(--bad)">{{ $errors->first() }}</div>@endif
    @yield('content')
  </main>
</div>
@endsection

@extends('layouts.base')
@section('body')
@php($menu = ['dashboard' => ['home','Dashboard'], 'circle' => ['users','Circle'], 'tambah' => ['plus','Tambah Bill'], 'pengalihan' => ['arrow-left-right','Pengalihan'], 'notifikasi' => ['bell','Notifikasi'], 'profil' => ['user','Profil']])
<nav class="side">
  <a class="brand" href="{{ route('dashboard') }}"><img src="{{ asset('img/logo.png') }}" alt=""><span>BillWithMe</span></a>
  @foreach($menu as $r => [$icon, $label])
    <a href="{{ route($r) }}" @class(['nav', 'on' => request()->routeIs($r)])><i data-lucide="{{ $icon }}"></i><span>{{ $label }}</span>@if($r === 'notifikasi')<b class="count">3</b>@endif</a>
  @endforeach
  <a class="nav logout" href="{{ route('login') }}"><i data-lucide="log-out"></i><span>Keluar</span></a>
  <p class="motto"><i data-lucide="handshake"></i>Temenan tetap, hutang kecatat.</p>
</nav>
<main>
  <header>
    <div><h1>@yield('title') <i data-lucide="@yield('icon')"></i></h1><p class="muted">@yield('sub')</p></div>
    <a class="me" href="{{ route('profil') }}"><x-avatar nama="Anjelia"/><span><b>Anjelia</b><small>@@anjelia</small></span></a>
  </header>
  @yield('content')
</main>
@endsection

@extends('layouts.base')
@section('body')
<div class="gz">
  <section class="gz-form">
    <p class="brand"><img src="{{ asset('img/logo.png') }}" alt=""><span>BillWithMe</span></p>
    <h1>Circle aman,<br><mark>tagihan jalan.</mark></h1>
    <p>Nalangin boleh, pura-pura lupa jangan.</p>
    <div class="card">
      <div class="tabs">
        <a href="{{ route('login') }}" @class(['on' => request()->routeIs('login')])><i data-lucide="log-in"></i>Masuk</a>
        <a href="{{ route('register') }}" @class(['on' => request()->routeIs('register')])><i data-lucide="sparkles"></i>Daftar</a>
      </div>
      <form action="{{ route('dashboard') }}">@yield('fields')</form>
    </div>
    <small>BillWithMe cuma mencatat, tidak memindahkan uang.</small>
  </section>

  <aside class="gz-art">
    <h2>Track Together,<br>Trust Forever</h2>
    <div class="struk">
      <b>Struk patungan</b>
      <p>Seblak level 5 <span>40.000</span></p>
      <p>Boba brown sugar <span>36.000</span></p>
      <p>Parkir <span>4.000</span></p>
      <p class="total">Total <span>Rp80.000</span></p>
      <em><i data-lucide="check-check"></i>Lunas</em>
    </div>
    <span class="stiker s1"><i data-lucide="flame"></i>Anti ngutang ghosting</span>
    <span class="stiker s2"><i data-lucide="heart-handshake"></i>Bestie tetap aman</span>
    <span class="stiker s3"><i data-lucide="alarm-clock"></i>H-1 diingetin</span>
    @foreach(['zap','pizza','gamepad-2','star'] as $ic)<span class="bulat b{{ $loop->index }}"><i data-lucide="{{ $ic }}"></i></span>@endforeach
    <div class="ticker" aria-hidden="true"><div>@for($i = 0; $i < 2; $i++)<span>Split bill tanpa awkward <i data-lucide="sparkles"></i> Cicil juga boleh <i data-lucide="sparkles"></i> Catat dulu, santai kemudian <i data-lucide="sparkles"></i></span>@endfor</div></div>
  </aside>
</div>
@endsection

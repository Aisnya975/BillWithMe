@extends('layouts.app')
@section('title', 'Bikin bill baru') @section('icon', 'receipt') @section('sub', 'Baru aktif kalau bestie kamu setuju')
@section('content')
<div class="grid two">
  <form class="card" id="bill" data-toast="Bill terkirim, menunggu persetujuan">
    <div class="tabs"><button type="button" class="on" data-mode="pinjamkan"><i data-lucide="banknote"></i>Aku nalangin</button><button type="button" data-mode="pinjam"><i data-lucide="hand-coins"></i>Aku minjem</button></div>
    <label>Teman <select id="friend"><option>Widya</option><option>Aggra</option><option>Aisyah</option><option>Afifah</option></select></label>
    <label>Nominal <input class="money" id="amount" inputmode="numeric" value="Rp50.000" required></label>
    <label>Keterangan <input id="note" value="Patungan bensin" required></label>
    <label>Jatuh tempo <input type="date" value="2027-01-15" min="2026-12-28" required></label>
    <button class="btn full"><i data-lucide="send"></i>Kirim ke bestie</button>
  </form>
  <section class="card"><h2>Ringkasan</h2>
    <div class="row"><span><span id="sum">Widya berhutang ke kamu</span><small id="sumNote">Patungan bensin</small></span><b id="sumAmount">Rp50.000</b></div>
    <div class="row"><span>Status awal</span><em class="tag wait">Menunggu</em></div>
    <p class="hint">Pengingat muncul 3 hari sebelum, 1 hari sebelum, dan pada hari jatuh tempo.</p>
  </section>
</div>
@endsection

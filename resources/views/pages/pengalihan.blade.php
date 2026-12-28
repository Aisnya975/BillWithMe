@extends('layouts.app')
@section('title', 'Oper hutang') @section('icon', 'repeat') @section('sub', 'Aggra membayar sebagian hutangmu ke Aisyah secara langsung')
@section('content')
<div class="grid two">
  <form class="card" data-toast="Diajukan ke Aggra dan Aisyah"><h2>Ajukan pengalihan</h2>
    <label>Yang berhutang ke kamu (A) <select><option>Aggra · sisa Rp100.000</option></select></label>
    <label>Yang kamu hutangi (C) <select><option>Aisyah · sisa Rp80.000</option></select></label>
    <label>Nominal dialihkan <input class="money" id="move" inputmode="numeric" value="Rp40.000" data-max="80000" required><small>Maksimal Rp80.000</small></label>
    <button class="btn full"><i data-lucide="arrow-left-right"></i>Ajukan</button>
  </form>
  <section class="card scroll"><h2>Jalur baru</h2>
    <table><tr><th>Hutang</th><th>Sebelum</th><th>Sesudah</th></tr>
      <tr><td>Aggra ke kamu</td><td>Rp100.000</td><td><b id="ab">Rp60.000</b></td></tr>
      <tr><td>Kamu ke Aisyah</td><td>Rp80.000</td><td><b id="bc">Rp40.000</b></td></tr>
      <tr><td>Aggra ke Aisyah</td><td>Rp0</td><td><b id="ac">Rp40.000</b></td></tr></table>
    <p class="hint">Berlaku hanya jika A dan C setuju. Jika salah satu menolak, tidak ada yang berubah.</p>
  </section>
  <section class="card"><h2>Menunggu persetujuan kamu (contoh)</h2>
    <div class="row" data-item><x-avatar nama="Aisyah"/><span>Aisyah minta kamu bayar Rp20.000 ke Afifah<small>Total hutangmu tetap sama</small></span><button class="btn" data-done="Pengalihan disetujui">Setujui</button><button class="btn alt" data-done="Pengalihan ditolak">Tolak</button></div>
  </section>
</div>
@endsection

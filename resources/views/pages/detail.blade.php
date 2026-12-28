@extends('layouts.app')
@php($rp = fn($n) => 'Rp'.number_format($n,0,',','.'))
@section('title', $hutang['judul']) @section('icon', 'receipt')
@section('sub', $hutang['piutang'] ? $hutang['nama'].' berhutang ke kamu' : 'Kamu berhutang ke '.$hutang['nama'])
@section('content')
@php($bayar = $hutang['total'] - $hutang['sisa'])
<div class="grid two">
  <section class="card">Sisa hutang <em class="tag ok">Aktif</em><strong>{{ $rp($hutang['sisa']) }}</strong>
    <progress max="{{ $hutang['total'] }}" value="{{ $bayar }}"></progress>
    <p class="muted">Sudah dibayar {{ $rp($bayar) }} dari {{ $rp($hutang['total']) }} · Jatuh tempo {{ $hutang['tempo'] }}</p>
    @if($hutang['piutang'])
      <a class="btn" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode('Halo '.$hutang['nama'].', ingat ya, sisa '.$rp($hutang['sisa']).' jatuh tempo '.$hutang['tempo']) }}"><i data-lucide="message-circle"></i>Ingatkan via WhatsApp</a>
    @endif
  </section>
  @if($hutang['piutang'] && request()->route('id') === 'aggra')
    <section class="card" data-item><h2>Cek dulu</h2><p class="hint">Aggra menandai sudah membayar <b>Rp25.000</b>. Sisa baru berkurang setelah kamu konfirmasi.</p><button class="btn" data-done="Pembayaran dikonfirmasi"><i data-lucide="check"></i>Konfirmasi</button> <button class="btn alt" data-done="Pembayaran ditolak">Tolak</button></section>
  @elseif(!$hutang['piutang'])
    <form class="card" data-toast="Ditandai sudah bayar, menunggu konfirmasi"><label>Jumlah dibayar (boleh dicicil) <input class="money" inputmode="numeric" data-max="{{ $hutang['sisa'] }}" required></label><button class="btn full"><i data-lucide="check"></i>Tandai sudah bayar</button><p class="hint">Transfer uang dilakukan di luar aplikasi.</p></form>
  @endif
</div>
@if(request()->route('id') === 'aggra')
<section class="card scroll"><h2>Riwayat cicilan</h2>
  <table><tr><th>Tanggal</th><th>Keterangan</th><th>Nominal</th><th>Status</th></tr>
  @foreach([['28 Des 2026','Cicilan','Rp25.000','wait','Menunggu'],['20 Des 2026','Cicilan','Rp20.000','ok','Dikonfirmasi'],['10 Des 2026','Cicilan','Rp30.000','ok','Dikonfirmasi'],['1 Des 2026','Hutang dibuat','Rp150.000','ok','Disetujui']] as [$t,$k,$n,$c,$s])
    <tr><td>{{ $t }}</td><td>{{ $k }}</td><td><b>{{ $n }}</b></td><td><em class="tag {{ $c }}">{{ $s }}</em></td></tr>
  @endforeach</table>
</section>
@endif
@endsection

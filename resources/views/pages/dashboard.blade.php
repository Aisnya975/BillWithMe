@extends('layouts.app')
@section('title', 'Yo, Anjelia!') @section('icon', 'hand') @section('sub', 'Senin, 28 Des 2026 · ada 3 hal yang nungguin kamu')
@section('content')
<div class="grid three">
  <div class="card lime"><i data-lucide="trending-up" class="big"></i>Bakal balik ke kamu<strong>Rp175.000</strong>dari 2 bestie</div>
  <div class="card pink"><i data-lucide="trending-down" class="big"></i>Harus kamu bayar<strong>Rp125.000</strong>ke 2 bestie</div>
  <div class="card blue"><i data-lucide="scale" class="big"></i>Selisih<strong>+Rp50.000</strong>posisi kamu aman</div>
</div>
<div class="grid two">
  <section class="card"><h2>Circle kamu</h2>
    <div class="orbit small"><x-avatar nama="Anjelia" class="center"/>
      @foreach(['Aggra'=>'+100rb','Aisyah'=>'-80rb','Widya'=>'+75rb','Afifah'=>'-45rb'] as $n=>$v)<span class="p q{{ $loop->index }}"><x-avatar :nama="$n"/><b>{{ $n }} {{ $v }}</b></span>@endforeach
    </div>
  </section>
  <section class="card"><h2>Deket jatuh tempo</h2>
    @foreach(config('dummy.hutang') as $id => $h)
      <a class="row" href="{{ route('detail', $id) }}"><x-avatar :nama="$h['nama']"/><span>{{ $h['piutang'] ? 'Tagih' : 'Bayar' }} ke {{ $h['nama'] }}<small>{{ $h['tempo'] }}</small></span><b class="{{ $h['piutang'] ? 'plus' : 'minus' }}">Rp{{ number_format($h['sisa'],0,',','.') }}</b></a>
    @endforeach
  </section>
  <section class="card"><h2>Butuh respon kamu</h2>
    <div class="row" data-item><x-avatar nama="Widya"/><span>Widya: kamu minjem<small>Tiket bioskop · Rp30.000</small></span><button class="btn" data-done="Hutang disetujui">Setujui</button><button class="btn alt" data-done="Hutang ditolak">Tolak</button></div>
    <div class="row" data-item><x-avatar nama="Aggra"/><span>Aggra bilang udah bayar<small>Makan bareng · Rp25.000</small></span><button class="btn" data-done="Pembayaran dikonfirmasi">Konfirmasi</button><button class="btn alt" data-done="Pembayaran ditolak">Tolak</button></div>
  </section>
  <section class="card"><h2>Riwayat</h2>
    <div class="row"><x-avatar nama="Aggra"/><span>Aggra nyicil<small>20 Des</small></span><b class="plus">Rp20.000</b></div>
    <div class="row"><x-avatar nama="Nurul"/><span>Hutang ke Nurul lunas<small>18 Des</small></span><em class="tag ok">Lunas</em></div>
  </section>
</div>
@endsection

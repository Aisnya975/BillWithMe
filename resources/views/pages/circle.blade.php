@extends('layouts.app')
@section('title', 'Circle kamu') @section('icon', 'users') @section('sub', 'Cari username bestie, terus ajak masuk')
@section('content')
<section class="card">
  <form class="inline" data-toast="Pencarian belum tersambung ke database"><input type="search" placeholder="Cari username" aria-label="Cari username"><button class="btn"><i data-lucide="search"></i>Cari</button></form>
</section>
<div class="grid two">
  <section class="card"><h2>Mau join</h2>
    @foreach(['Nurul'=>'nurul'] as $n=>$u)
      <div class="row" data-item><x-avatar :nama="$n"/><span>{{ $n }}<small>@@{{ $u }}</small></span><button class="btn" data-done="Permintaan diterima">Terima</button><button class="btn alt" data-done="Permintaan ditolak">Tolak</button></div>
    @endforeach
  </section>
  <section class="card"><h2>Anggota circle</h2>
    @foreach([['Aggra','aggra','plus','Piutang Rp100.000'],['Aisyah','aisyah','minus','Hutang Rp80.000'],['Widya','widya','plus','Piutang Rp75.000'],['Afifah','afifah','minus','Hutang Rp45.000']] as [$n,$u,$c,$t])
      <div class="row"><x-avatar :nama="$n"/><span>{{ $n }}<small>@@{{ $u }}</small></span><b class="{{ $c }}">{{ $t }}</b></div>
    @endforeach
  </section>
</div>
@endsection

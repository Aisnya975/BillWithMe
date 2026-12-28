@extends('layouts.app')
@section('title', 'Notifikasi') @section('icon', 'bell') @section('sub', '3 belum dibaca')
@section('content')
@foreach(['Hari ini' => [['clock','Hutang Rp80.000 ke Aisyah jatuh tempo besok','08.00 WIB','Lihat',route('detail','aisyah')],['plus','Widya mencatat kamu meminjam Rp30.000','Menunggu persetujuanmu','Tinjau',route('dashboard')],['check','Aggra menandai sudah bayar Rp25.000','Menunggu konfirmasimu','Konfirmasi',route('detail','aggra')]], 'Sebelumnya' => [['users','Nurul ingin berteman','26 Des','Lihat',route('circle')],['check','Pembayaran Rp20.000 dikonfirmasi','20 Des','Lihat',route('detail','aggra')]]] as $grup => $list)
<section class="card"><h2>{{ $grup }}</h2>
  @foreach($list as [$ic,$teks,$ket,$aksi,$url])<div class="row"><span class="avatar av-{{ $loop->index }}"><i data-lucide="{{ $ic }}"></i></span><span>{{ $teks }}<small>{{ $ket }}</small></span><a class="btn alt" href="{{ $url }}">{{ $aksi }}</a></div>@endforeach
</section>
@endforeach
@endsection

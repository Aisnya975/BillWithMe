@extends('layouts.app')
@section('title', 'Profil kamu') @section('icon', 'smile') @section('sub', 'Atur akun dan pengingat')
@section('content')
<div class="grid two">
  <form class="card" data-toast="Perubahan tersimpan (contoh)"><h2>Data diri</h2>
    <label>Nama lengkap <input value="Anjelia" required></label>
    <label>Username (unik) <input value="anjelia" required pattern="[a-z0-9_]{3,20}"></label>
    <label>Email <input type="email" value="anjelia@email.com" required></label>
    <button class="btn"><i data-lucide="save"></i>Simpan perubahan</button>
  </form>
  <section class="card"><h2>Pengingat</h2>
    <div class="row"><i data-lucide="bell"></i><span>Notifikasi di website<small>Ikon lonceng</small></span><em class="tag ok">Aktif</em></div>
    <div class="row"><i data-lucide="smartphone"></i><span>Notifikasi ke HP<small>Web Push</small></span><button class="btn" data-toast="Web Push dibuat di tahap berikutnya">Aktifkan</button></div>
    <p class="hint">Di iPhone, tambahkan website ke layar utama terlebih dahulu.</p>
    <a class="btn alt full" href="{{ route('login') }}"><i data-lucide="log-out"></i>Keluar</a>
  </section>
</div>
@endsection

@extends('auth.layout')
@section('title', 'Daftar')
@section('fields')
<label>Nama lengkap <input required></label>
<label>Username (unik) <input required pattern="[a-z0-9_]{3,20}" title="3-20 huruf kecil, angka, atau _"></label>
<label>Email <input type="email" required></label>
<label>Kata sandi <span class="pw"><input type="password" required minlength="8"><button type="button" data-eye aria-label="Tampilkan sandi"><i data-lucide="eye"></i></button></span></label>
<button class="btn full">Daftar <i data-lucide="user-plus"></i></button>
@endsection

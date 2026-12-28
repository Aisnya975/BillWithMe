@extends('auth.layout')
@section('title', 'Masuk')
@section('fields')
<label>Email atau username <input required autocomplete="username"></label>
<label>Kata sandi <span class="pw"><input type="password" required minlength="8"><button type="button" data-eye aria-label="Tampilkan sandi"><i data-lucide="eye"></i></button></span></label>
<button class="btn full">Masuk <i data-lucide="log-in"></i></button>
@endsection

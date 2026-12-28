<?php

use Illuminate\Support\Facades\Route;

// Frontend saja: data contoh ada di config/dummy.php
Route::view('/', 'auth.login')->name('login');
Route::view('/daftar', 'auth.register')->name('register');
foreach (['dashboard', 'circle', 'tambah', 'pengalihan', 'notifikasi', 'profil'] as $page) {
    Route::view("/$page", "pages.$page")->name($page);
}
Route::get('/hutang/{id}', function (string $id) {
    abort_unless($hutang = config("dummy.hutang.$id"), 404);
    return view('pages.detail', compact('hutang'));
})->name('detail');

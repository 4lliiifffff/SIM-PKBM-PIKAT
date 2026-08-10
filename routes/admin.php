<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Administrator — SIMPIKAT
| Middleware: auth, role:admin
| Prefix: /admin | Nama: admin.
|--------------------------------------------------------------------------
*/

// Beranda / Dashboard Admin
Route::get('/', function () {
    return view('admin.beranda');
})->name('beranda');

// Placeholder Rute Kelola CMS & Pengaturan Situs
Route::get('/pengaturan', function () {
    return view('admin.beranda');
})->name('pengaturan');

Route::get('/postingan', function () {
    return view('admin.beranda');
})->name('postingan');

Route::get('/pesan-masuk', function () {
    return view('admin.beranda');
})->name('pesan-masuk');

Route::get('/pengguna', function () {
    return view('admin.beranda');
})->name('pengguna');

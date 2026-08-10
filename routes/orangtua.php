<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Orang Tua / Wali — SIMPIKAT
| Middleware: auth, role:orang_tua
| Prefix: /orang-tua | Nama: orangtua.
|--------------------------------------------------------------------------
*/

// Beranda / Dashboard Orang Tua
Route::get('/', function () {
    return view('orangtua.beranda');
})->name('beranda');

// Placeholder Rute Pantau Perkembangan Anak
Route::get('/perkembangan', function () {
    return view('orangtua.beranda');
})->name('perkembangan');

Route::get('/kehadiran', function () {
    return view('orangtua.beranda');
})->name('kehadiran');

Route::get('/tagihan', function () {
    return view('orangtua.beranda');
})->name('tagihan');

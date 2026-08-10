<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Peserta Didik / Siswa — SIMPIKAT
| Middleware: auth, role:peserta_didik
| Prefix: /siswa | Nama: siswa.
|--------------------------------------------------------------------------
*/

// Beranda / Dashboard Peserta Didik
Route::get('/', function () {
    return view('siswa.beranda');
})->name('beranda');

// Placeholder Rute Belajar & Presensi
Route::get('/jadwal-belajar', function () {
    return view('siswa.beranda');
})->name('jadwal');

Route::get('/materi-modul', function () {
    return view('siswa.beranda');
})->name('materi');

Route::get('/raport', function () {
    return view('siswa.beranda');
})->name('raport');

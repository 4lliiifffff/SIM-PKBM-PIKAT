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
    return view('siswa.jadwal');
})->name('jadwal');

Route::get('/materi-modul', function () {
    return view('siswa.materi');
})->name('materi');

Route::get('/raport', function () {
    return view('siswa.raport');
})->name('raport');

Route::get('/kartu', function () {
    return view('siswa.kartu');
})->name('kartu');

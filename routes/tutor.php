<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Tutor / Pengajar — SIMPIKAT
| Middleware: auth, role:tutor
| Prefix: /tutor | Nama: tutor.
|--------------------------------------------------------------------------
*/

// Beranda / Dashboard Tutor
Route::get('/', function () {
    return view('tutor.beranda');
})->name('beranda');

// Placeholder Rute Mengajar & Jadwal
Route::get('/jadwal', function () {
    return view('tutor.beranda');
})->name('jadwal');

Route::get('/materi', function () {
    return view('tutor.beranda');
})->name('materi');

Route::get('/nilai', function () {
    return view('tutor.beranda');
})->name('nilai');

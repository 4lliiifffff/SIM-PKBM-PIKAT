<?php

declare(strict_types=1);

use App\Http\Controllers\Asesor\AsesorAkreditasiController;
use App\Http\Controllers\Asesor\AsesorBukuIndukController;
use App\Http\Controllers\Asesor\AsesorDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Asesor Routes — SIMPIKAT (Portal Akreditasi & Audit)
|--------------------------------------------------------------------------
*/

// Dashboard Asesor
Route::get('/', AsesorDashboardController::class)->name('dashboard');

// Peninjauan 8 Standar & 72 Butir Akreditasi
Route::prefix('standar')->name('standar.')->group(function () {
    Route::get('/{standar}', [AsesorAkreditasiController::class, 'standar'])->name('tampil');
});

Route::prefix('butir')->name('butir.')->group(function () {
    Route::get('/{butir}',        [AsesorAkreditasiController::class, 'tampilButir'])->name('tampil');
    Route::post('/{butir}/nilai', [AsesorAkreditasiController::class, 'simpanNilai'])->name('nilai');
});

// Peninjauan Data Buku Induk (Read-Only)
Route::prefix('buku-induk')->name('buku_induk.')->group(function () {
    Route::get('/',                           [AsesorBukuIndukController::class, 'index'])->name('index');
    Route::get('/{siswa}',                    [AsesorBukuIndukController::class, 'tampil'])->name('tampil');
    Route::get('/{siswa}/rapor/{rapor}',      [AsesorBukuIndukController::class, 'tampilRapor'])->name('rapor');
});

// Berita Acara & Laporan Hasil Asesmen
Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/',      [AsesorAkreditasiController::class, 'laporan'])->name('index');
    Route::get('/cetak', [AsesorAkreditasiController::class, 'cetakLaporan'])->name('cetak');
});

// Profil Asesor & Ganti Kata Sandi
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/',         [\App\Http\Controllers\Admin\ProfilController::class, 'index'])->name('index');
    Route::put('/',         [\App\Http\Controllers\Admin\ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [\App\Http\Controllers\Admin\ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\KepalaSekolah\KepalaSekolahDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Eksekutif Kepala Sekolah / Pimpinan PKBM - SIMPIKAT
| Middleware: auth, role:kepala_sekolah|admin
| Prefix: /kepala-sekolah | Nama: kepala_sekolah.
|--------------------------------------------------------------------------
*/

// Dashboard Utama Eksekutif
Route::get('/', [KepalaSekolahDashboardController::class, 'index'])->name('dashboard');

// Menu Pemantauan Manajerial
Route::get('/akademik', [KepalaSekolahDashboardController::class, 'akademik'])->name('akademik');
Route::get('/keuangan', [KepalaSekolahDashboardController::class, 'keuangan'])->name('keuangan');
Route::get('/akreditasi', [KepalaSekolahDashboardController::class, 'akreditasi'])->name('akreditasi');

// Pengaturan Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

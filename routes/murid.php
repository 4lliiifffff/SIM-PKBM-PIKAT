<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Murid\MuridDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Murid / Warga Belajar Kesetaraan - SIMPIKAT
| Middleware: auth, role:murid|peserta_didik
| Prefix: /murid | Nama: murid.
|--------------------------------------------------------------------------
*/

// Dashboard Utama Belajar
Route::get('/', [MuridDashboardController::class, 'index'])->name('dashboard');

// Lembar e-Rapor & Kartu Pelajar Digital ID-1
Route::get('/raport', [MuridDashboardController::class, 'raport'])->name('raport');
Route::get('/kartu', [MuridDashboardController::class, 'kartu'])->name('kartu');

// Pengaturan Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

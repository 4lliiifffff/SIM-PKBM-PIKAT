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
Route::get('/', [\App\Http\Controllers\OrangTua\OrangTuaPendaftaranController::class, 'dashboard'])->name('dashboard');

// Pendaftaran Anak baru oleh Orang Tua
Route::get('/pendaftaran', [\App\Http\Controllers\OrangTua\OrangTuaPendaftaranController::class, 'index'])->name('pendaftaran');
Route::post('/pendaftaran', [\App\Http\Controllers\OrangTua\OrangTuaPendaftaranController::class, 'simpan'])->name('pendaftaran.simpan');

// Placeholder Rute Pantau Perkembangan Anak
Route::get('/perkembangan', function () {
    return view('orangtua.perkembangan');
})->name('perkembangan');

Route::get('/kehadiran', function () {
    return view('orangtua.kehadiran');
})->name('kehadiran');

Route::get('/tagihan', function () {
    return view('orangtua.tagihan');
})->name('tagihan');

// Rute Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\ProfilController::class, 'index'])->name('index');
    Route::put('/', [\App\Http\Controllers\Admin\ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [\App\Http\Controllers\Admin\ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

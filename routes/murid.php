<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Murid\MuridBahanAjarController;
use App\Http\Controllers\Murid\MuridDashboardController;
use App\Http\Controllers\Murid\MuridDokumenController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Murid Kesetaraan - SIMPIKAT
| Middleware: auth, role:murid|peserta_didik
| Prefix: /murid | Nama: murid.
|--------------------------------------------------------------------------
*/

// 1. Dashboard Utama Belajar
Route::get('/', [MuridDashboardController::class, 'index'])->name('dashboard');

// 1b. Pemberitahuan Penangguhan Akun Akibat Tunggakan 1 Semester
Route::get('/ditangguhkan', [MuridDashboardController::class, 'ditangguhkan'])->name('ditangguhkan');

// 2. Lembar e-Rapor Akademik (Dukungan Multi-Semester & Cetak A4 Resmi)
Route::get('/raport', [MuridDashboardController::class, 'raport'])->name('raport');
Route::get('/raport/{rapor}/cetak', [MuridDashboardController::class, 'cetakRapor'])->name('raport.cetak');

// 3. Informasi Rombongan Belajar, Tutor Pengampu, dan Teman Sekelas
Route::get('/rombel', [MuridDashboardController::class, 'rombel'])->name('rombel');

// 4. Kartu Pelajar Digital Standar ID-1 (Tanpa QR Code)
Route::get('/kartu', [MuridDashboardController::class, 'kartu'])->name('kartu');

// 5. Bank Bahan & Modul Ajar Kurikulum Merdeka
Route::prefix('bahan-ajar')->name('bahan_ajar.')->group(function () {
    Route::get('/', [MuridBahanAjarController::class, 'index'])->name('index');
    Route::get('/{bahanAjar}/unduh', [MuridBahanAjarController::class, 'unduh'])->name('unduh');
});

// 6. Manajemen Berkas & Dokumen Persyaratan Murid
Route::prefix('dokumen')->name('dokumen.')->group(function () {
    Route::get('/', [MuridDokumenController::class, 'index'])->name('index');
    Route::post('/unggah', [MuridDokumenController::class, 'unggah'])->name('unggah');
    Route::get('/{dokumen}/unduh', [MuridDokumenController::class, 'unduh'])->name('unduh');
    Route::delete('/{dokumen}', [MuridDokumenController::class, 'hapus'])->name('hapus');
});

// 7. Pengaturan Profil dan Keamanan Akun
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

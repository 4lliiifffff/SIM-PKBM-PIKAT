<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\KepalaSekolah\KepalaSekolahDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Eksekutif Kepala Sekolah / Pimpinan PKBM - SIMPIKAT
| Middleware: auth, role:kepala_sekolah
| Prefix: /kepala-sekolah | Nama: kepala_sekolah.
|--------------------------------------------------------------------------
*/

// Dashboard Utama Eksekutif
Route::get('/', [KepalaSekolahDashboardController::class, 'index'])->name('dashboard');

// Menu Pemantauan Manajerial & Pengesahan Eksekutif
Route::get('/akademik', [KepalaSekolahDashboardController::class, 'akademik'])->name('akademik');
Route::get('/keuangan', [KepalaSekolahDashboardController::class, 'keuangan'])->name('keuangan');
Route::get('/akreditasi', [KepalaSekolahDashboardController::class, 'akreditasi'])->name('akreditasi');

// Aksi Pengesahan Digital Kepala Sekolah (REC-07 Executive Approval Workflow)
Route::post('/persetujuan/rapor/{rapor}/sahkan', [KepalaSekolahDashboardController::class, 'sahkanRapor'])->name('persetujuan.rapor.sahkan');
Route::post('/persetujuan/rapor/{rapor}/revisi', [KepalaSekolahDashboardController::class, 'revisiRapor'])->name('persetujuan.rapor.revisi');
Route::post('/persetujuan/penggajian/{penggajian}/setujui', [KepalaSekolahDashboardController::class, 'setujuiPenggajian'])->name('persetujuan.penggajian.setujui');
Route::post('/persetujuan/penggajian/{penggajian}/revisi', [KepalaSekolahDashboardController::class, 'revisiPenggajian'])->name('persetujuan.penggajian.revisi');
Route::post('/persetujuan/bosp/{bundel}/sahkan', [KepalaSekolahDashboardController::class, 'sahkanBundelBosp'])->name('persetujuan.bosp.sahkan');
Route::post('/persetujuan/bosp/{bundel}/revisi', [KepalaSekolahDashboardController::class, 'revisiBundelBosp'])->name('persetujuan.bosp.revisi');

// Pengaturan Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

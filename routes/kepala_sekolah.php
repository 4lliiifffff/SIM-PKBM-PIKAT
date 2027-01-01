<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\PencarianGlobalAdminController;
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

// Pencarian Global Role-Aware (Spotlight Search Ctrl+K untuk Kepala Sekolah)
Route::get('/pencarian-global', [PencarianGlobalAdminController::class, 'cari'])->name('pencarian.global');

// Pusat Pengesahan & Persetujuan Digital Pimpinan (REC-07 Executive Approval Workflow)
Route::prefix('persetujuan')->name('persetujuan.')->group(function () {
    Route::get('/', [KepalaSekolahDashboardController::class, 'persetujuan'])->name('index');
    Route::get('/rapor/{rapor}/pratinjau', [KepalaSekolahDashboardController::class, 'pratinjauRapor'])->name('rapor.pratinjau');
    Route::post('/rapor/{rapor}/sahkan', [KepalaSekolahDashboardController::class, 'sahkanRapor'])->name('rapor.sahkan');
    Route::post('/rapor/{rapor}/revisi', [KepalaSekolahDashboardController::class, 'revisiRapor'])->name('rapor.revisi');
    Route::get('/penggajian/{penggajian}/pratinjau', [KepalaSekolahDashboardController::class, 'pratinjauPenggajian'])->name('penggajian.pratinjau');
    Route::post('/penggajian/{penggajian}/setujui', [KepalaSekolahDashboardController::class, 'setujuiPenggajian'])->name('penggajian.setujui');
    Route::post('/penggajian/{penggajian}/revisi', [KepalaSekolahDashboardController::class, 'revisiPenggajian'])->name('penggajian.revisi');
    Route::post('/bosp/{bundel}/sahkan', [KepalaSekolahDashboardController::class, 'sahkanBundelBosp'])->name('bosp.sahkan');
    Route::post('/bosp/{bundel}/revisi', [KepalaSekolahDashboardController::class, 'revisiBundelBosp'])->name('bosp.revisi');
});

// Pemantauan Kesiswaan (Buku Induk, PMB Online & Dapodik)
Route::prefix('kesiswaan')->name('kesiswaan.')->group(function () {
    Route::get('/', [KepalaSekolahDashboardController::class, 'kesiswaan'])->name('index');
    Route::get('/murid/{murid}', [KepalaSekolahDashboardController::class, 'detailMurid'])->name('detail');
    Route::get('/murid/{murid}/cetak', [KepalaSekolahDashboardController::class, 'cetakBukuInduk'])->name('cetak');
});

// Pemantauan Akademik, Rombel & PTK
Route::get('/akademik', [KepalaSekolahDashboardController::class, 'akademik'])->name('akademik');

// Laporan Keuangan Terpadu, Tagihan, Penggajian & LPJ BOSP
Route::get('/keuangan', [KepalaSekolahDashboardController::class, 'keuangan'])->name('keuangan');
Route::get('/keuangan/cetak-laporan', [KepalaSekolahDashboardController::class, 'cetakLaporanKeuangan'])->name('keuangan.cetak_laporan');
Route::get('/keuangan/ekspor-excel', [KepalaSekolahDashboardController::class, 'eksporExcelKeuangan'])->name('keuangan.ekspor_excel');

// Kesiapan 8 Standar Akreditasi BAN-PDM (72 Butir) & Cetak Audit A4
Route::get('/akreditasi', [KepalaSekolahDashboardController::class, 'akreditasi'])->name('akreditasi');
Route::get('/akreditasi/cetak-audit', [KepalaSekolahDashboardController::class, 'cetakAuditAkreditasi'])->name('akreditasi.cetak_audit');

// Log Audit & Pengawasan Aktivitas Lembaga
Route::get('/log-audit', [KepalaSekolahDashboardController::class, 'logAudit'])->name('log_audit');

// Pengaturan Profil Pimpinan
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

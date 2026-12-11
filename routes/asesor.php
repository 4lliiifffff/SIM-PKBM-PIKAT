<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\PencarianGlobalAdminController;
use App\Http\Controllers\Asesor\AsesorAkreditasiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Portal Asesor Akreditasi (100% Read-Only / Hanya Lihat) - SIMPIKAT
| Middleware: auth, role:asesor, hanya_baca_asesor
| Prefix: /asesor | Nama: asesor.
| CATATAN KEAMANAN: Dilarang keras menambahkan rute POST/PUT/PATCH/DELETE.
|--------------------------------------------------------------------------
*/

// 1. Dashboard Ringkasan Audit Kesiapan 8 Standar & Identitas Lembaga
Route::get('/', [AsesorAkreditasiController::class, 'dashboard'])->name('dashboard');

// 2. Matriks Verifikasi 72 Butir & Repositori Bukti Fisik
Route::get('/butir', [AsesorAkreditasiController::class, 'butir'])->name('butir');

// 3. Penelusuran Data Pendukung 8 Standar SNP (Read-Only)
Route::prefix('standar')->group(function () {
    Route::get('/kurikulum-proses', [AsesorAkreditasiController::class, 'kurikulum'])->name('kurikulum');
    Route::get('/ptk-sarpras', [AsesorAkreditasiController::class, 'ptkSarpras'])->name('ptk_sarpras');
    Route::get('/pengelolaan', [AsesorAkreditasiController::class, 'pengelolaan'])->name('pengelolaan');
    Route::get('/pembiayaan-penilaian', [AsesorAkreditasiController::class, 'pembiayaanPenilaian'])->name('pembiayaan_penilaian');
});

// 4. Lembar Cetak Audit Kesiapan Akreditasi Format A4
Route::get('/cetak-audit', [AsesorAkreditasiController::class, 'cetakAudit'])->name('cetak_audit');

// 5. Streaming Pratinjau & Unduh Aman Bukti Fisik Akreditasi
Route::get('/dokumen/{dokumenAkreditasi}/buka', [AsesorAkreditasiController::class, 'bukaDokumen'])->name('dokumen.buka');
Route::get('/dokumen/{dokumenAkreditasi}/unduh', [AsesorAkreditasiController::class, 'unduhDokumen'])->name('dokumen.unduh');
Route::get('/berkas/{modul}/{id}', [AsesorAkreditasiController::class, 'bukaBerkasSubModul'])
    ->whereNumber('id')
    ->name('berkas.buka');

// 6. Pencarian Cepat Dokumen & Bukti Akreditasi (Spotlight Search Read-Only)
Route::get('/pencarian', [PencarianGlobalAdminController::class, 'cari'])->name('pencarian');

// 7. Informasi Akun Asesor (Read-Only, Tanpa Form Edit)
Route::get('/profil', [AsesorAkreditasiController::class, 'profil'])->name('profil');

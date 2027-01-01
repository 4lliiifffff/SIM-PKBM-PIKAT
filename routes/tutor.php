<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Tutor\BahanAjarTutorController;
use App\Http\Controllers\Tutor\DashboardTutorController;
use App\Http\Controllers\Tutor\MuridTutorController;
use App\Http\Controllers\Tutor\PenilaianTutorController;
use App\Http\Controllers\Tutor\SlipGajiTutorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Portal Tutor / Pendidik - SIMPIKAT
| Middleware: auth, role:tutor
| Prefix: /tutor | Nama: tutor.
|--------------------------------------------------------------------------
*/

// 1. Beranda / Dashboard Interaktif Tutor
Route::get('/', DashboardTutorController::class)->name('dashboard');

// 2. Direktori Murid Bimbingan, Kontak Wali & Pantauan Tagihan (Read-Only)
Route::prefix('murid')->name('murid.')->group(function () {
    Route::get('/', [MuridTutorController::class, 'index'])->name('index');
    Route::get('/tagihan', [MuridTutorController::class, 'tagihanIndex'])->name('tagihan');
    Route::get('/{murid}', [MuridTutorController::class, 'show'])->name('detail');
    Route::post('/{murid}/nilai', [MuridTutorController::class, 'simpanNilaiIndividual'])->name('nilai.simpan');
    Route::put('/{murid}/rapor/{rapor}', [MuridTutorController::class, 'perbaruiRaporWali'])->name('rapor.perbarui');
});

// 3. Bank Bahan & Modul Ajar Kurikulum Merdeka
Route::prefix('bahan-ajar')->name('bahan_ajar.')->group(function () {
    Route::get('/', [BahanAjarTutorController::class, 'index'])->name('index');
    Route::post('/', [BahanAjarTutorController::class, 'simpan'])->name('simpan');
    Route::put('/{bahanAjar}', [BahanAjarTutorController::class, 'perbarui'])->name('perbarui');
    Route::delete('/{bahanAjar}', [BahanAjarTutorController::class, 'hapus'])->name('hapus');
    Route::get('/{bahanAjar}/unduh', [BahanAjarTutorController::class, 'unduh'])->name('unduh');
});

// 4. Asesmen & Penilaian Nilai Akhir Semester (Kurikulum Merdeka)
Route::get('/nilai', [PenilaianTutorController::class, 'index'])->name('nilai');
Route::get('/nilai/rombel/{rombel}/mapel/{mapel}', [PenilaianTutorController::class, 'inputNilai'])->name('nilai.input');
Route::post('/nilai/rombel/{rombel}/mapel/{mapel}', [PenilaianTutorController::class, 'simpanNilai'])->name('nilai.simpan');

// 5. Transparansi Rekapitulasi Honor & Unduh Slip Gaji PDF
Route::prefix('slip-gaji')->name('slip_gaji.')->group(function () {
    Route::get('/', [SlipGajiTutorController::class, 'index'])->name('index');
    Route::get('/{penggajian}/cetak', [SlipGajiTutorController::class, 'cetak'])->name('cetak');
});

// 6. Pengaturan Profil Tutor
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

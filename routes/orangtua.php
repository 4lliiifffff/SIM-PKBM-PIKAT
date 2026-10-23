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

// Rute Pantau Perkembangan Anak & Kehadiran
Route::get('/perkembangan', [\App\Http\Controllers\OrangTua\OrangTuaPendaftaranController::class, 'perkembangan'])->name('perkembangan');
Route::get('/kehadiran', [\App\Http\Controllers\OrangTua\OrangTuaPendaftaranController::class, 'kehadiran'])->name('kehadiran');

// Rute Kelola Dokumen Anak
Route::post('/dokumen/unggah/{siswa}', [\App\Http\Controllers\OrangTua\OrangTuaPendaftaranController::class, 'unggahDokumen'])->name('dokumen.unggah');
Route::delete('/dokumen/hapus/{dokumen}', [\App\Http\Controllers\OrangTua\OrangTuaPendaftaranController::class, 'hapusDokumen'])->name('dokumen.hapus');

// Rute Tagihan & Pembayaran Administrasi Siswa
Route::prefix('tagihan')->name('tagihan.')->group(function () {
    Route::get('/', [\App\Http\Controllers\OrangTua\TagihanOrangTuaController::class, 'index'])->name('index');
    Route::post('/{tagihan}/bayar', [\App\Http\Controllers\OrangTua\TagihanOrangTuaController::class, 'kirimBukti'])->name('bayar');
    Route::get('/{tagihan}/kuitansi', [\App\Http\Controllers\OrangTua\TagihanOrangTuaController::class, 'kuitansi'])->name('kuitansi');
    Route::get('/cicilan/{riwayat}/kuitansi', [\App\Http\Controllers\OrangTua\TagihanOrangTuaController::class, 'kuitansiCicilan'])->name('cicilan.kuitansi');
    Route::get('/paket/{paket}/kartu-spp', [\App\Http\Controllers\OrangTua\TagihanOrangTuaController::class, 'cetakKartuSpp'])->name('kartu_spp');
});

// Rute Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\ProfilController::class, 'index'])->name('index');
    Route::put('/', [\App\Http\Controllers\Admin\ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [\App\Http\Controllers\Admin\ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

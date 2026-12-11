<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\OrangTua\OrangTuaPendaftaranController;
use App\Http\Controllers\OrangTua\TagihanOrangTuaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Orang Tua / Wali - SIMPIKAT
| Middleware: auth, role:orang_tua
| Prefix: /orang-tua | Nama: orangtua.
|--------------------------------------------------------------------------
*/

// Beranda / Dashboard Orang Tua
Route::get('/', [OrangTuaPendaftaranController::class, 'dashboard'])->name('dashboard');

// Pendaftaran Anak baru oleh Orang Tua
Route::get('/pendaftaran', [OrangTuaPendaftaranController::class, 'index'])->name('pendaftaran');
Route::post('/pendaftaran', [OrangTuaPendaftaranController::class, 'simpan'])->name('pendaftaran.simpan');

// Rute Pantau Perkembangan Anak, Cetak e-Rapor A4, Kehadiran & Kartu Pelajar Anak
Route::get('/perkembangan', [OrangTuaPendaftaranController::class, 'perkembangan'])->name('perkembangan');
Route::get('/perkembangan/{rapor}/cetak', [OrangTuaPendaftaranController::class, 'cetakRapor'])->name('perkembangan.cetak');
Route::get('/kehadiran', [OrangTuaPendaftaranController::class, 'kehadiran'])->name('kehadiran');
Route::get('/kartu-pelajar', [OrangTuaPendaftaranController::class, 'kartuPelajar'])->name('kartu');

// Rute Kelola Dokumen Anak
Route::post('/dokumen/unggah/{murid}', [OrangTuaPendaftaranController::class, 'unggahDokumen'])->name('dokumen.unggah');
Route::delete('/dokumen/hapus/{dokumen}', [OrangTuaPendaftaranController::class, 'hapusDokumen'])->name('dokumen.hapus');

// Rute Tagihan & Pembayaran Administrasi Murid
Route::prefix('tagihan')->name('tagihan.')->group(function () {
    Route::get('/', [TagihanOrangTuaController::class, 'index'])->name('index');
    Route::get('/rekap-keluarga/cetak', [TagihanOrangTuaController::class, 'cetakRekapKeluarga'])->name('rekap_keluarga');
    Route::post('/{tagihan}/bayar', [TagihanOrangTuaController::class, 'kirimBukti'])->name('bayar');
    Route::get('/{tagihan}/kuitansi', [TagihanOrangTuaController::class, 'kuitansi'])->name('kuitansi');
    Route::get('/cicilan/{riwayat}/kuitansi', [TagihanOrangTuaController::class, 'kuitansiCicilan'])->name('cicilan.kuitansi');
    Route::get('/paket/{paket}/kartu-spp', [TagihanOrangTuaController::class, 'cetakKartuSpp'])->name('kartu_spp');
});

// Rute Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

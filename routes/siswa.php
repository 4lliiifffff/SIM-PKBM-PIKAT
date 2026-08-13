<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Peserta Didik / Siswa — SIMPIKAT
| Middleware: auth, role:peserta_didik
| Prefix: /siswa | Nama: siswa.
|--------------------------------------------------------------------------
*/

// Beranda / Dashboard Peserta Didik
Route::get('/', function () {
    return view('siswa.dashboard');
})->name('dashboard');

// Placeholder Rute Belajar & Presensi
Route::get('/jadwal-belajar', function () {
    return view('siswa.jadwal');
})->name('jadwal');

Route::get('/materi-modul', function () {
    return view('siswa.materi');
})->name('materi');

Route::get('/raport', function () {
    $siswa = \App\Models\PesertaDidik::where('pengguna_id', auth()->id())->first();
    $rapor = $siswa ? \App\Models\RaporAkademik::with('rombel', 'tahunAjaran', 'nilaiAkademik.mataPelajaran', 'nilaiAkademik.tutor')
        ->where('peserta_didik_id', $siswa->id)
        ->latest()
        ->first() : null;

    return view('siswa.raport', [
        'siswa' => $siswa,
        'rapor' => $rapor,
    ]);
})->name('raport');

Route::get('/kartu', function () {
    $siswa = \App\Models\PesertaDidik::where('pengguna_id', auth()->id())->first();
    $kartu = $siswa ? $siswa->kartuPelajar : null;

    return view('siswa.kartu', [
        'siswa' => $siswa,
        'kartu' => $kartu,
    ]);
})->name('kartu');

// Rute Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\ProfilController::class, 'index'])->name('index');
    Route::put('/', [\App\Http\Controllers\Admin\ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [\App\Http\Controllers\Admin\ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

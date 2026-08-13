<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Tutor / Pengajar — SIMPIKAT
| Middleware: auth, role:tutor
| Prefix: /tutor | Nama: tutor.
|--------------------------------------------------------------------------
*/

// Beranda / Dashboard Tutor
Route::get('/', function () {
    return view('tutor.dashboard');
})->name('dashboard');

// Rute Mengajar & Jadwal
Route::get('/jadwal', function () {
    return view('tutor.jadwal');
})->name('jadwal');

Route::get('/materi', function () {
    return view('tutor.materi');
})->name('materi');

Route::get('/nilai', [\App\Http\Controllers\Tutor\PenilaianTutorController::class, 'index'])->name('nilai');
Route::get('/nilai/rombel/{rombel}/mapel/{mapel}', [\App\Http\Controllers\Tutor\PenilaianTutorController::class, 'inputNilai'])->name('nilai.input');
Route::post('/nilai/rombel/{rombel}/mapel/{mapel}', [\App\Http\Controllers\Tutor\PenilaianTutorController::class, 'simpanNilai'])->name('nilai.simpan');

// Rute Profil
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\ProfilController::class, 'index'])->name('index');
    Route::put('/', [\App\Http\Controllers\Admin\ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [\App\Http\Controllers\Admin\ProfilController::class, 'gantiPassword'])->name('ganti-password');
});



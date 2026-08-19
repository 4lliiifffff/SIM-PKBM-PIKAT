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
    $siswa = \App\Models\PesertaDidik::where('pengguna_id', auth()->id())->first();
    $raporTerbaru = $siswa ? \App\Models\RaporAkademik::with(['rombel', 'tahunAjaran'])
        ->where('peserta_didik_id', $siswa->id)
        ->latest()
        ->first() : null;

    return view('siswa.dashboard', [
        'siswa'        => $siswa,
        'raporTerbaru' => $raporTerbaru,
    ]);
})->name('dashboard');

// Rute e-Raport & Kartu Pelajar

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
    $kartu = null;
    if ($siswa) {
        $kartu = $siswa->kartuPelajar ?? (new \App\Services\LayananTokenQr())->terbitkanKartu($siswa);
    }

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

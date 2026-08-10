<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\MasukController;
use App\Http\Controllers\Publik\BerandaController;
use App\Http\Controllers\Publik\BeritaPublikController;
use App\Http\Controllers\Publik\KontakPublikController;
use App\Http\Controllers\Publik\ProgramPublikController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — SIMPIKAT
| Semua nama rute menggunakan Bahasa Indonesia
|--------------------------------------------------------------------------
*/

/* ============================================================
   RUTE PUBLIK — Dapat diakses tanpa login
   ============================================================ */
Route::group([], function () {

    // Beranda / Landing Page
    Route::get('/', [BerandaController::class, 'index'])->name('beranda');

    // Program Pendidikan
    Route::prefix('program')->name('program.')->group(function () {
        Route::get('/',          [ProgramPublikController::class, 'index'])->name('index');
        Route::get('/{slug}',    [ProgramPublikController::class, 'tampil'])->name('tampil');
    });

    // Berita & Pengumuman
    Route::prefix('berita')->name('berita.')->group(function () {
        Route::get('/',       [BeritaPublikController::class, 'index'])->name('index');
        Route::get('/{slug}', [BeritaPublikController::class, 'tampil'])->name('tampil');
    });

    // Halaman Kontak & Widget Form
    Route::get('/kontak',         [KontakPublikController::class, 'index'])->name('kontak');
    Route::post('/kontak',        [KontakPublikController::class, 'kirim'])->name('kontak.kirim');
});

/* ============================================================
   RUTE AUTENTIKASI
   ============================================================ */
Route::prefix('portal')->name('auth.')->group(function () {
    // Login
    Route::get('/masuk',     [MasukController::class, 'index'])->name('masuk')
         ->middleware('guest');
    Route::post('/masuk',    [MasukController::class, 'proses'])->name('masuk.proses')
         ->middleware('guest');

    // Logout
    Route::post('/keluar', [MasukController::class, 'keluar'])->name('keluar')
         ->middleware('auth');

    // Lupa kata sandi
    Route::get('/lupa-kata-sandi', function () {
        return view('auth.lupa-kata-sandi');
    })->name('lupa-kata-sandi')->middleware('guest');

    Route::post('/lupa-kata-sandi', function () {
        return back()->with('status', 'Tautan pemulihan kata sandi telah dikirim jika email terdaftar.');
    })->name('lupa-kata-sandi.proses')->middleware('guest');
});

// Alias rute autentikasi standar Laravel
Route::get('/login', fn () => redirect()->route('auth.masuk'))->name('login');
Route::post('/lupa-kata-sandi', function () {
    return back()->with('status', 'Tautan pemulihan kata sandi telah dikirim jika email terdaftar.');
})->name('password.email')->middleware('guest');

/*
|--------------------------------------------------------------------------
| CATATAN RUTE PERAN (ROLES):
| Rute khusus setiap peran kini dipisahkan di berkas terpisah:
| - Admin        : routes/admin.php    (Prefix: /admin | Name: admin.)
| - Tutor        : routes/tutor.php    (Prefix: /tutor | Name: tutor.)
| - Siswa        : routes/siswa.php    (Prefix: /siswa | Name: siswa.)
| - Orang Tua    : routes/orangtua.php (Prefix: /orang-tua | Name: orangtua.)
|--------------------------------------------------------------------------
*/

<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\MasukController;
use App\Http\Controllers\Auth\SsoController;
use App\Http\Controllers\Publik\BerandaController;
use App\Http\Controllers\Publik\BeritaPublikController;
use App\Http\Controllers\Publik\GaleriPublikController;
use App\Http\Controllers\Publik\KontakPublikController;
use App\Http\Controllers\Publik\PmbPendaftaranController;
use App\Http\Controllers\Publik\ProgramPublikController;
use App\Http\Controllers\Publik\VerifikasiKartuController;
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
    Route::get('/autocomplete', [BerandaController::class, 'autocomplete'])->name('autocomplete');

    // Program Pendidikan
    Route::prefix('program')->name('program.')->group(function () {
        Route::get('/', [ProgramPublikController::class, 'index'])->name('index');
        Route::get('/{slug}', [ProgramPublikController::class, 'tampil'])->name('tampil');
    });

    // Berita & Pengumuman
    Route::prefix('berita')->name('berita.')->group(function () {
        Route::get('/', [BeritaPublikController::class, 'index'])->name('index');
        Route::get('/{slug}', [BeritaPublikController::class, 'tampil'])->name('tampil');
    });

    // Halaman Kontak & Widget Form
    Route::get('/kontak', [KontakPublikController::class, 'index'])->name('kontak');
    Route::post('/kontak', [KontakPublikController::class, 'kirim'])->name('kontak.kirim');

    // Halaman Galeri Foto Publik
    Route::get('/galeri', [GaleriPublikController::class, 'index'])->name('galeri.index');

    // Public QR Validator Kartu Pelajar Digital
    Route::get('/verifikasi/kartu/{token_qr}', [VerifikasiKartuController::class, 'verifikasi'])->name('verifikasi.kartu');

    // Pendaftaran PMB Publik (Calon Murid)
    Route::get('/pmb/daftar', [PmbPendaftaranController::class, 'index'])->name('pmb.daftar');
    Route::post('/pmb/daftar', [PmbPendaftaranController::class, 'simpan'])->name('pmb.daftar.simpan');
});

/* ============================================================
   RUTE AUTENTIKASI
   ============================================================ */
Route::prefix('portal')->name('auth.')->group(function () {
    // Login
    Route::get('/masuk', [MasukController::class, 'index'])->name('masuk')
        ->middleware('guest');
    Route::post('/masuk', [MasukController::class, 'proses'])->name('masuk.proses')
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

/* ============================================================
   RUTE SINGLE SIGN-ON (SSO) TERPADU
   ============================================================ */
Route::prefix('sso')->name('sso.')->group(function () {
    // Inbound: Masuk otomatis dari aplikasi satelit
    Route::get('/presensi', [SsoController::class, 'masukPresensi'])->name('presensi');
    Route::get('/lapor', [SsoController::class, 'masukLapor'])->name('lapor');

    // Outbound: Berpindah dari SIMPIKAT ke aplikasi satelit dengan signed token
    Route::middleware('auth')->group(function () {
        Route::get('/ke-presensi', [SsoController::class, 'kePresensi'])->name('ke-presensi');
        Route::get('/ke-lapor', [SsoController::class, 'keLapor'])->name('ke-lapor');
    });
});

/* ============================================================
   RUTE MODULAR PERAN (6 PERAN RESMI)
   ============================================================ */

// 1. Role: Administrator Utama
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(base_path('routes/admin.php'));

// 2. Role: Kepala Sekolah / Pimpinan PKBM
Route::middleware(['auth', 'role:kepala_sekolah|admin'])
    ->prefix('kepala-sekolah')
    ->name('kepala_sekolah.')
    ->group(base_path('routes/kepala_sekolah.php'));

// 3. Role: Murid / Warga Belajar Kesetaraan
Route::middleware(['auth', 'role:murid|peserta_didik'])
    ->prefix('murid')
    ->name('murid.')
    ->group(base_path('routes/murid.php'));

// Pengalihan tautan lama /siswa ke /murid
Route::get('/siswa', fn () => redirect()->route('murid.dashboard'));
Route::get('/siswa/{any}', fn () => redirect()->route('murid.dashboard'))->where('any', '.*');

// 4. Role: Tutor / Tenaga Pendidik
Route::middleware(['auth', 'role:tutor'])
    ->prefix('tutor')
    ->name('tutor.')
    ->group(base_path('routes/tutor.php'));

// 5. Role: Orang Tua / Wali Murid
Route::middleware(['auth', 'role:orang_tua'])
    ->prefix('orang-tua')
    ->name('orangtua.')
    ->group(base_path('routes/orangtua.php'));

// 6. Role: Asesor Akreditasi (Dinonaktifkan / Disembunyikan Sesuai Arahan)
// Route::middleware(['auth', 'role:asesor'])
//     ->prefix('asesor')
//     ->name('asesor.')
//     ->group(base_path('routes/asesor.php'));

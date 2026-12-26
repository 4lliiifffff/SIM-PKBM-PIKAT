<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\GantiKataSandiWajibController;
use App\Http\Controllers\Auth\LupaKataSandiController;
use App\Http\Controllers\Auth\MasukController;
use App\Http\Controllers\Auth\SsoController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Publik\BerandaController;
use App\Http\Controllers\Publik\BeritaPublikController;
use App\Http\Controllers\Publik\GaleriPublikController;
use App\Http\Controllers\Publik\KontakPublikController;
use App\Http\Controllers\Publik\PmbPendaftaranController;
use App\Http\Controllers\Publik\ProgramPublikController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SIMPIKAT
| Semua nama rute menggunakan Bahasa Indonesia
|--------------------------------------------------------------------------
*/

/* ============================================================
   RUTE PUBLIK - Dapat diakses tanpa login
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
    Route::post('/kontak', [KontakPublikController::class, 'kirim'])->name('kontak.kirim')
        ->middleware('throttle:10,1');

    // Halaman Galeri Foto Publik
    Route::get('/galeri', [GaleriPublikController::class, 'index'])->name('galeri.index');

    // Pengalihan Huruf Kapital (Case-Insensitive Aliases)
    Route::redirect('/Berita', '/berita', 301);
    Route::redirect('/Kontak', '/kontak', 301);
    Route::redirect('/Program', '/program', 301);
    Route::redirect('/Galeri', '/galeri', 301);

    // Pendaftaran PMB Publik & Cek Status Pendaftaran (Calon Murid)
    Route::get('/pmb/daftar', [PmbPendaftaranController::class, 'index'])->name('pmb.daftar');
    Route::post('/pmb/daftar', [PmbPendaftaranController::class, 'simpan'])->name('pmb.daftar.simpan')
        ->middleware('throttle:6,1');
    Route::get('/pmb/status', [PmbPendaftaranController::class, 'cekStatus'])->name('pmb.status')
        ->middleware('throttle:30,1');
});

/* ============================================================
   RUTE AUTENTIKASI
   ============================================================ */
Route::prefix('portal')->name('auth.')->group(function () {
    // Login
    Route::get('/masuk', [MasukController::class, 'index'])->name('masuk')
        ->middleware('guest');
    Route::post('/masuk', [MasukController::class, 'proses'])->name('masuk.proses')
        ->middleware(['guest', 'throttle:10,1']);

    // Logout
    Route::post('/keluar', [MasukController::class, 'keluar'])->name('keluar')
        ->middleware('auth');

    // Lupa kata sandi & Cek Status Bantuan Pengajuan
    Route::get('/lupa-kata-sandi', [LupaKataSandiController::class, 'index'])
        ->name('lupa-kata-sandi')->middleware('guest');

    Route::post('/lupa-kata-sandi', [LupaKataSandiController::class, 'proses'])
        ->name('lupa-kata-sandi.proses')->middleware(['guest', 'throttle:5,1']);

    Route::get('/lupa-kata-sandi/status', [LupaKataSandiController::class, 'statusPengajuan'])
        ->name('lupa-kata-sandi.status')->middleware('throttle:20,1');

    // Pembaruan kata sandi wajib (untuk akun dengan penanda wajib_ganti_password)
    Route::middleware('auth')->group(function () {
        Route::get('/ganti-kata-sandi-wajib', [GantiKataSandiWajibController::class, 'index'])
            ->name('ganti-kata-sandi-wajib');
        Route::post('/ganti-kata-sandi-wajib', [GantiKataSandiWajibController::class, 'proses'])
            ->name('ganti-kata-sandi-wajib.proses');
    });
});

// Alias rute autentikasi standar Laravel
Route::get('/login', fn () => redirect()->route('auth.masuk'))->name('login');
Route::get('/forgot-password', fn () => redirect()->route('auth.lupa-kata-sandi'))->name('password.request');
Route::post('/forgot-password', [LupaKataSandiController::class, 'proses'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('password.email');

// Notifikasi Sistem In-App Lintas Peran (R10)
Route::middleware('auth')->prefix('notifikasi')->name('notifikasi.')->group(function () {
    Route::post('/{id}/baca', [NotifikasiController::class, 'baca'])->name('baca');
    Route::post('/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('baca_semua');
});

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

// 2. Role: Kepala Sekolah / Pimpinan PKBM (Eksklusif peran kepala_sekolah)
Route::middleware(['auth', 'role:kepala_sekolah'])
    ->prefix('kepala-sekolah')
    ->name('kepala_sekolah.')
    ->group(base_path('routes/kepala_sekolah.php'));

// 3. Role: Murid Kesetaraan
Route::middleware(['auth', 'role:murid|peserta_didik', 'cek_penangguhan_murid'])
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

// 6. Role: Asesor Akreditasi BAN-PDM (100% Hanya Baca / Read-Only)
Route::middleware(['auth', 'role:asesor', 'hanya_baca_asesor'])
    ->prefix('asesor')
    ->name('asesor.')
    ->group(base_path('routes/asesor.php'));

/* ============================================================
   RUTE BERKAS KESISWAAN PRIVAT TEROTORISASI (RBAC)
   ============================================================ */
Route::middleware('auth')
    ->prefix('dokumen-kesiswaan')
    ->name('dokumen_kesiswaan.')
    ->group(function () {
        Route::get('/{dokumen}/buka', [\App\Http\Controllers\Kesiswaan\BerkasKesiswaanController::class, 'buka'])->name('buka');
        Route::get('/{dokumen}/unduh', [\App\Http\Controllers\Kesiswaan\BerkasKesiswaanController::class, 'unduh'])->name('unduh');
    });

/* ============================================================
   FALLBACK PENYAJI BERKAS PUBLIK (/storage/{path})
   Menjaga akses berkas disk `public` tetap berjalan apabila
   symbolic link `public/storage` terputus atau di shared hosting.
   ============================================================ */
Route::get('/storage/{path}', \App\Http\Controllers\Publik\BerkasStoragePublikController::class)
    ->where('path', '.*')
    ->name('storage.publik');





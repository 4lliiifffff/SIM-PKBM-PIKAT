<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\BerandaAdminController;
use App\Http\Controllers\Admin\FaqAdminController;
use App\Http\Controllers\Admin\InboxPesanAdminController;
use App\Http\Controllers\Admin\PengaturanSitusAdminController;
use App\Http\Controllers\Admin\PostinganAdminController;
use App\Http\Controllers\Admin\ProgramAdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Administrator — SIMPIKAT
| Middleware: auth, role:admin
| Prefix: /admin | Nama: admin.
|--------------------------------------------------------------------------
*/

// Beranda / Dashboard Admin
Route::get('/', BerandaAdminController::class)->name('beranda');

// Inbox Pesan Masuk
Route::prefix('inbox')->name('inbox.')->group(function () {
    Route::get('/',                   [InboxPesanAdminController::class, 'index'])->name('index');
    Route::get('/{pesan}',           [InboxPesanAdminController::class, 'tampil'])->name('tampil');
    Route::patch('/{pesan}/status',  [InboxPesanAdminController::class, 'updateStatus'])->name('status');
    Route::get('/{pesan}/balas-wa',  [InboxPesanAdminController::class, 'balasWa'])->name('balas_wa');
    Route::delete('/{pesan}',        [InboxPesanAdminController::class, 'hapus'])->name('hapus');
});

// CMS & Pengaturan Situs
Route::prefix('cms')->name('cms.')->group(function () {
    // Pengaturan Situs
    Route::get('/pengaturan',        [PengaturanSitusAdminController::class, 'index'])->name('pengaturan');
    Route::post('/pengaturan',       [PengaturanSitusAdminController::class, 'update'])->name('pengaturan.update');

    // Postingan (Berita & Pengumuman)
    Route::get('/postingan',          [PostinganAdminController::class, 'index'])->name('postingan.index');
    Route::get('/postingan/buat',     [PostinganAdminController::class, 'buat'])->name('postingan.buat');
    Route::post('/postingan',         [PostinganAdminController::class, 'simpan'])->name('postingan.simpan');
    Route::get('/postingan/{postingan}/edit', [PostinganAdminController::class, 'edit'])->name('postingan.edit');
    Route::put('/postingan/{postingan}',     [PostinganAdminController::class, 'update'])->name('postingan.update');
    Route::delete('/postingan/{postingan}',  [PostinganAdminController::class, 'hapus'])->name('postingan.hapus');

    // Program Pendidikan
    Route::get('/program',            [ProgramAdminController::class, 'index'])->name('program.index');
    Route::post('/program',           [ProgramAdminController::class, 'simpan'])->name('program.simpan');
    Route::put('/program/{program}',  [ProgramAdminController::class, 'update'])->name('program.update');
    Route::delete('/program/{program}',[ProgramAdminController::class, 'hapus'])->name('program.hapus');

    // FAQ
    Route::get('/faq',                [FaqAdminController::class, 'index'])->name('faq.index');
    Route::post('/faq',               [FaqAdminController::class, 'simpan'])->name('faq.simpan');
    Route::put('/faq/{faq}',          [FaqAdminController::class, 'update'])->name('faq.update');
    Route::delete('/faq/{faq}',       [FaqAdminController::class, 'hapus'])->name('faq.hapus');
});

// Alias Rute Langsung
Route::get('/pengaturan', [PengaturanSitusAdminController::class, 'index'])->name('pengaturan');
Route::get('/postingan',  [PostinganAdminController::class, 'index'])->name('postingan');
Route::get('/pesan-masuk',[InboxPesanAdminController::class, 'index'])->name('pesan-masuk');
Route::get('/inbox',      [InboxPesanAdminController::class, 'index'])->name('inbox');

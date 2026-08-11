<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\BerandaAdminController;
use App\Http\Controllers\Admin\FaqAdminController;
use App\Http\Controllers\Admin\InboxPesanAdminController;
use App\Http\Controllers\Admin\PengaturanSitusAdminController;
use App\Http\Controllers\Admin\PostinganAdminController;
use App\Http\Controllers\Admin\ProgramAdminController;
use App\Http\Controllers\Admin\ProfilController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Administrator — SIMPIKAT
| Middleware: auth, role:admin
| Prefix: /admin | Nama Prefix: admin.
|--------------------------------------------------------------------------
*/

// Beranda / Dashboard Admin
Route::get('/', BerandaAdminController::class)->name('beranda');

// Inbox Pesan Masuk
Route::get('/inbox',                  [InboxPesanAdminController::class, 'index'])->name('inbox.index');
Route::get('/inbox/{pesan}',          [InboxPesanAdminController::class, 'tampil'])->name('inbox.tampil');
Route::patch('/inbox/{pesan}/status', [InboxPesanAdminController::class, 'updateStatus'])->name('inbox.status');
Route::get('/inbox/{pesan}/balas-wa', [InboxPesanAdminController::class, 'balasWa'])->name('inbox.balas_wa');
Route::delete('/inbox/{pesan}',       [InboxPesanAdminController::class, 'hapus'])->name('inbox.hapus');

// CMS Pengaturan Situs
Route::get('/cms/pengaturan',         [PengaturanSitusAdminController::class, 'index'])->name('cms.pengaturan.index');
Route::post('/cms/pengaturan',        [PengaturanSitusAdminController::class, 'update'])->name('cms.pengaturan.update');

// CMS Postingan (Berita & Pengumuman)
Route::get('/cms/postingan',          [PostinganAdminController::class, 'index'])->name('cms.postingan.index');
Route::get('/cms/postingan/buat',     [PostinganAdminController::class, 'buat'])->name('cms.postingan.buat');
Route::post('/cms/postingan',         [PostinganAdminController::class, 'simpan'])->name('cms.postingan.simpan');
Route::get('/cms/postingan/{postingan}/edit', [PostinganAdminController::class, 'edit'])->name('cms.postingan.edit');
Route::put('/cms/postingan/{postingan}',     [PostinganAdminController::class, 'update'])->name('cms.postingan.update');
Route::delete('/cms/postingan/{postingan}',  [PostinganAdminController::class, 'hapus'])->name('cms.postingan.hapus');

// CMS Program Pendidikan
Route::get('/cms/program',            [ProgramAdminController::class, 'index'])->name('cms.program.index');
Route::post('/cms/program',           [ProgramAdminController::class, 'simpan'])->name('cms.program.simpan');
Route::put('/cms/program/{program}',  [ProgramAdminController::class, 'update'])->name('cms.program.update');
Route::delete('/cms/program/{program}',[ProgramAdminController::class, 'hapus'])->name('cms.program.hapus');

// CMS FAQ
Route::get('/cms/faq',                [FaqAdminController::class, 'index'])->name('cms.faq.index');
Route::post('/cms/faq',               [FaqAdminController::class, 'simpan'])->name('cms.faq.simpan');
Route::put('/cms/faq/{faq}',          [FaqAdminController::class, 'update'])->name('cms.faq.update');
Route::delete('/cms/faq/{faq}',       [FaqAdminController::class, 'hapus'])->name('cms.faq.hapus');

// Alias Rute Langsung / Portabilitas
Route::get('/pengaturan', [PengaturanSitusAdminController::class, 'index'])->name('pengaturan');
Route::get('/postingan',  [PostinganAdminController::class, 'index'])->name('postingan');
Route::get('/pesan-masuk',[InboxPesanAdminController::class, 'index'])->name('pesan-masuk');
Route::get('/inbox-alias',[InboxPesanAdminController::class, 'index'])->name('inbox');

// PMB & Buku Induk Register Abadi
Route::get('/pmb',                            [\App\Http\Controllers\Admin\PmbAdminController::class, 'index'])->name('pmb.index');
Route::post('/pmb/{pmb}/terima',              [\App\Http\Controllers\Admin\PmbAdminController::class, 'terima'])->name('pmb.terima');
Route::get('/buku-induk',                     [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'index'])->name('buku_induk.index');
Route::get('/buku-induk/{siswa}',             [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'tampil'])->name('buku_induk.tampil');
Route::post('/buku-induk/{siswa}/inspek',      [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'inspek'])->name('buku_induk.inspek');

// Akademik & Rombel
Route::get('/akademik',                       [\App\Http\Controllers\Admin\AkademikAdminController::class, 'index'])->name('akademik.index');

// Kartu Pelajar Digital
Route::get('/kartu-pelajar',                  [\App\Http\Controllers\Admin\KartuPelajarAdminController::class, 'index'])->name('kartu_pelajar.index');
Route::post('/kartu-pelajar/{siswa}/terbitkan',[\App\Http\Controllers\Admin\KartuPelajarAdminController::class, 'terbitkan'])->name('kartu_pelajar.terbitkan');

// Profil Admin
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->name('ganti-password');
});


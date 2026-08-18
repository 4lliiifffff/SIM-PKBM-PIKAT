<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\DashboardAdminController;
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
Route::get('/', DashboardAdminController::class)->name('dashboard');

// Inbox Pesan Masuk
Route::get('/inbox',                  [InboxPesanAdminController::class, 'index'])->name('inbox.index');
Route::get('/inbox/{pesan}',          [InboxPesanAdminController::class, 'tampil'])->name('inbox.tampil');
Route::patch('/inbox/{pesan}/status', [InboxPesanAdminController::class, 'updateStatus'])->name('inbox.status');
Route::get('/inbox/{pesan}/balas-wa',       [InboxPesanAdminController::class, 'balasWa'])->name('inbox.balas_wa');
Route::post('/inbox/{pesan}/konversi-pmb', [InboxPesanAdminController::class, 'konversiKePmb'])->name('inbox.konversi_pmb');
Route::delete('/inbox/{pesan}',            [InboxPesanAdminController::class, 'hapus'])->name('inbox.hapus');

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

Route::prefix('buku-induk')->name('buku_induk.')->group(function () {
    Route::get('/',                     [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'index'])->name('index');
    Route::get('/buat',                 [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'buat'])->name('buat');
    Route::post('/',                    [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'simpan'])->name('simpan');
    Route::get('/{siswa}',              [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'tampil'])->name('tampil');
    Route::get('/{siswa}/edit',         [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'edit'])->name('edit');
    Route::put('/{siswa}',              [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'update'])->name('update');
    Route::delete('/{siswa}',           [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'hapus'])->name('hapus');
    Route::post('/{siswa}/inspek',      [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'inspek'])->name('inspek');
    Route::post('/{siswa}/kunci',       [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'toggleKunci'])->name('kunci');

    // Rapor Akademik / Data Nilai Siswa
    Route::get('/{siswa}/rapor',                   [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'indexRapor'])->name('rapor.index');
    Route::get('/{siswa}/rapor/buat',              [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'buatRapor'])->name('rapor.buat');
    Route::post('/{siswa}/rapor',                  [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'simpanRapor'])->name('rapor.simpan');
    Route::get('/{siswa}/rapor/{rapor}',           [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'tampilRapor'])->name('rapor.tampil');
    Route::get('/{siswa}/rapor/{rapor}/edit',      [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'editRapor'])->name('rapor.edit');
    Route::put('/{siswa}/rapor/{rapor}',           [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'updateRapor'])->name('rapor.update');
    Route::delete('/{siswa}/rapor/{rapor}',        [\App\Http\Controllers\Admin\BukuIndukAdminController::class, 'hapusRapor'])->name('rapor.hapus');
});

// Akademik & Rombel
Route::get('/akademik',                           [\App\Http\Controllers\Admin\AkademikAdminController::class, 'index'])->name('akademik.index');
Route::get('/akademik/rombel/{rombel}/mapel',     [\App\Http\Controllers\Admin\AkademikAdminController::class, 'manageMapel'])->name('akademik.rombel.mapel');
Route::post('/akademik/rombel/{rombel}/mapel',    [\App\Http\Controllers\Admin\AkademikAdminController::class, 'saveMapel'])->name('akademik.rombel.mapel.save');
Route::post('/akademik/rombel',                  [\App\Http\Controllers\Admin\AkademikAdminController::class, 'tambahRombel'])->name('akademik.rombel.tambah');
Route::put('/akademik/rombel/{rombel}',          [\App\Http\Controllers\Admin\AkademikAdminController::class, 'updateRombel'])->name('akademik.rombel.update');
Route::delete('/akademik/rombel/{rombel}',       [\App\Http\Controllers\Admin\AkademikAdminController::class, 'hapusRombel'])->name('akademik.rombel.hapus');

Route::post('/akademik/mapel',                   [\App\Http\Controllers\Admin\AkademikAdminController::class, 'tambahMapel'])->name('akademik.mapel.tambah');
Route::put('/akademik/mapel/{mapel}',            [\App\Http\Controllers\Admin\AkademikAdminController::class, 'updateMapel'])->name('akademik.mapel.update');
Route::delete('/akademik/mapel/{mapel}',         [\App\Http\Controllers\Admin\AkademikAdminController::class, 'hapusMapel'])->name('akademik.mapel.hapus');

// CRUD Paket (Program Pendidikan)
Route::post('/akademik/paket',                  [\App\Http\Controllers\Admin\AkademikAdminController::class, 'tambahPaket'])->name('akademik.paket.tambah');
Route::put('/akademik/paket/{paket}',            [\App\Http\Controllers\Admin\AkademikAdminController::class, 'updatePaket'])->name('akademik.paket.update');
Route::delete('/akademik/paket/{paket}',         [\App\Http\Controllers\Admin\AkademikAdminController::class, 'hapusPaket'])->name('akademik.paket.hapus');

// CRUD Tahun Ajaran
Route::post('/akademik/tahun-ajaran',                  [\App\Http\Controllers\Admin\AkademikAdminController::class, 'tambahTahunAjaran'])->name('akademik.tahun_ajaran.tambah');
Route::put('/akademik/tahun-ajaran/{tahunAjaran}',     [\App\Http\Controllers\Admin\AkademikAdminController::class, 'updateTahunAjaran'])->name('akademik.tahun_ajaran.update');
Route::delete('/akademik/tahun-ajaran/{tahunAjaran}',  [\App\Http\Controllers\Admin\AkademikAdminController::class, 'hapusTahunAjaran'])->name('akademik.tahun_ajaran.hapus');
Route::post('/akademik/tahun-ajaran/{tahunAjaran}/aktif', [\App\Http\Controllers\Admin\AkademikAdminController::class, 'aktifkanTahunAjaran'])->name('akademik.tahun_ajaran.aktifkan');

// Kartu Pelajar Digital
Route::get('/kartu-pelajar',                   [\App\Http\Controllers\Admin\KartuPelajarAdminController::class, 'index'])->name('kartu_pelajar.index');
Route::post('/kartu-pelajar/{siswa}/terbitkan', [\App\Http\Controllers\Admin\KartuPelajarAdminController::class, 'terbitkan'])->name('kartu_pelajar.terbitkan');
Route::get('/kartu-pelajar/cetak-massal',       [\App\Http\Controllers\Admin\KartuPelajarAdminController::class, 'cetakMassal'])->name('kartu_pelajar.cetak_massal');
Route::post('/kartu-pelajar/terbitkan-massal',  [\App\Http\Controllers\Admin\KartuPelajarAdminController::class, 'terbitkanMassal'])->name('kartu_pelajar.terbitkan_massal');

// Profil Admin
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->name('ganti-password');
});


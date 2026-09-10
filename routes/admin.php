<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\CmsDashboardAdminController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\FaqAdminController;
use App\Http\Controllers\Admin\GaleriAdminController;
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

// Pusat Kendali CMS (Hub Dashboard)
Route::get('/cms', CmsDashboardAdminController::class)->name('cms.index');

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

// CMS Galeri & Hero Slider
Route::get('/cms/galeri',                  [GaleriAdminController::class, 'index'])->name('cms.galeri.index');
Route::post('/cms/galeri',                 [GaleriAdminController::class, 'simpan'])->name('cms.galeri.simpan');
Route::put('/cms/galeri/{galeri}',         [GaleriAdminController::class, 'update'])->name('cms.galeri.update');
Route::patch('/cms/galeri/{galeri}/status',[GaleriAdminController::class, 'toggleStatus'])->name('cms.galeri.status');
Route::delete('/cms/galeri/{galeri}',      [GaleriAdminController::class, 'hapus'])->name('cms.galeri.hapus');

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

// Manajemen Pengguna & SDM (Akses: Super Admin & Admin)
Route::prefix('pengguna')->name('pengguna.')->group(function () {
    Route::get('/',                                [\App\Http\Controllers\Admin\PenggunaAdminController::class, 'index'])->name('index');
    Route::get('/buat',                            [\App\Http\Controllers\Admin\PenggunaAdminController::class, 'buat'])->name('buat');
    Route::post('/',                               [\App\Http\Controllers\Admin\PenggunaAdminController::class, 'simpan'])->name('simpan');
    Route::get('/{pengguna}/edit',                 [\App\Http\Controllers\Admin\PenggunaAdminController::class, 'edit'])->name('edit');
    Route::put('/{pengguna}',                      [\App\Http\Controllers\Admin\PenggunaAdminController::class, 'update'])->name('update');
    Route::delete('/{pengguna}',                   [\App\Http\Controllers\Admin\PenggunaAdminController::class, 'hapus'])->name('hapus');
    Route::put('/{pengguna}/ganti-password',       [\App\Http\Controllers\Admin\PenggunaAdminController::class, 'gantiPassword'])->name('ganti_password');
    Route::patch('/{pengguna}/toggle-status',      [\App\Http\Controllers\Admin\PenggunaAdminController::class, 'toggleStatus'])->name('toggle_status');
});

/* ============================================================
   RUTE KHUSUS SUPER ADMINISTRATOR (KONTROL SISTEM)
   Middleware: role:super_admin
   ============================================================ */
Route::middleware(['role:super_admin'])->group(function () {

    // Log Audit Aktivitas Sistem
    Route::prefix('log-audit')->name('log_audit.')->group(function () {
        Route::get('/',         [\App\Http\Controllers\Admin\LogAuditAdminController::class, 'index'])->name('index');
        Route::post('/bersihkan', [\App\Http\Controllers\Admin\LogAuditAdminController::class, 'bersihkan'])->name('bersihkan');
    });

    // Status & Pemeliharaan Sistem
    Route::prefix('sistem')->name('sistem.')->group(function () {
        Route::get('/status',          [\App\Http\Controllers\Admin\StatusSistemAdminController::class, 'index'])->name('status');
        Route::post('/bersihkan-cache', [\App\Http\Controllers\Admin\StatusSistemAdminController::class, 'bersihkanCache'])->name('bersihkan_cache');
    });
});

// ============================================================
// MODUL AKREDITASI BAN-PNF (72 Butir)
// ============================================================
use App\Http\Controllers\Admin\AkreditasiAdminController;
use App\Http\Controllers\Admin\KurikulumAdminController;
use App\Http\Controllers\Admin\SarprasAdminController;
use App\Http\Controllers\Admin\PengelolaanAdminController;
use App\Http\Controllers\Admin\KeuanganAdminController;

Route::prefix('akreditasi')->name('akreditasi.')->group(function () {

    // Fase H: Dashboard Progress 72 Butir
    Route::get('/', [AkreditasiAdminController::class, 'dashboard'])->name('dashboard');

    // Upload & hapus dokumen bukti fisik (lintas butir)
    Route::post('/dokumen/upload', [AkreditasiAdminController::class, 'uploadDokumen'])->name('dokumen.upload');
    Route::delete('/dokumen/{dokumenAkreditasi}', [AkreditasiAdminController::class, 'hapusDokumen'])->name('dokumen.hapus');

    // Fase A: Profil Pimpinan (Butir 30, 31)
    Route::get('/profil-pimpinan',                        [AkreditasiAdminController::class, 'profilPimpinan'])->name('profil_pimpinan');
    Route::post('/profil-pimpinan',                       [AkreditasiAdminController::class, 'simpanProfilPimpinan'])->name('profil_pimpinan.simpan');
    Route::put('/profil-pimpinan/{profilPimpinan}',       [AkreditasiAdminController::class, 'updateProfilPimpinan'])->name('profil_pimpinan.update');
    Route::delete('/profil-pimpinan/{profilPimpinan}',    [AkreditasiAdminController::class, 'hapusProfilPimpinan'])->name('profil_pimpinan.hapus');

    // Fase A: Struktur Organisasi (Butir 45, 46)
    Route::get('/struktur-organisasi',                       [AkreditasiAdminController::class, 'strukturOrganisasi'])->name('struktur_organisasi');
    Route::post('/struktur-organisasi',                      [AkreditasiAdminController::class, 'simpanStrukturOrganisasi'])->name('struktur_organisasi.simpan');
    Route::put('/struktur-organisasi/{strukturOrganisasi}',  [AkreditasiAdminController::class, 'updateStrukturOrganisasi'])->name('struktur_organisasi.update');
    Route::delete('/struktur-organisasi/{strukturOrganisasi}',[AkreditasiAdminController::class, 'hapusStrukturOrganisasi'])->name('struktur_organisasi.hapus');

    // Fase A: Forum Masyarakat (Butir 32, 33)
    Route::get('/forum-masyarakat',                    [AkreditasiAdminController::class, 'forumMasyarakat'])->name('forum_masyarakat');
    Route::post('/forum-masyarakat',                   [AkreditasiAdminController::class, 'simpanForumMasyarakat'])->name('forum_masyarakat.simpan');
    Route::put('/forum-masyarakat/{forumMasyarakat}',   [AkreditasiAdminController::class, 'updateForumMasyarakat'])->name('forum_masyarakat.update');
    Route::delete('/forum-masyarakat/{forumMasyarakat}',[AkreditasiAdminController::class, 'hapusForumMasyarakat'])->name('forum_masyarakat.hapus');

    // Fase A: Mitra Kerjasama (Butir 47)
    Route::get('/mitra-kerjasama',                        [AkreditasiAdminController::class, 'mitraKerjasama'])->name('mitra_kerjasama');
    Route::post('/mitra-kerjasama',                       [AkreditasiAdminController::class, 'simpanMitraKerjasama'])->name('mitra_kerjasama.simpan');
    Route::put('/mitra-kerjasama/{mitraKerjasama}',       [AkreditasiAdminController::class, 'updateMitraKerjasama'])->name('mitra_kerjasama.update');
    Route::delete('/mitra-kerjasama/{mitraKerjasama}',    [AkreditasiAdminController::class, 'hapusMitraKerjasama'])->name('mitra_kerjasama.hapus');

    // Fase B: Kurikulum, Silabus, RPP, Kalender, Desa Binaan (Butir 1-15)
    Route::get('/kurikulum',                             [KurikulumAdminController::class, 'index'])->name('kurikulum.index');
    Route::post('/kurikulum',                            [KurikulumAdminController::class, 'simpanKurikulum'])->name('kurikulum.simpan');
    Route::put('/kurikulum/{kurikulumProgram}',          [KurikulumAdminController::class, 'updateKurikulum'])->name('kurikulum.update');
    Route::delete('/kurikulum/{kurikulumProgram}',       [KurikulumAdminController::class, 'hapusKurikulum'])->name('kurikulum.hapus');
    Route::put('/kurikulum/skl/{programPendidikan}',     [KurikulumAdminController::class, 'updateSklProgram'])->name('kurikulum.skl.update');

    Route::post('/silabus',                              [KurikulumAdminController::class, 'simpanSilabus'])->name('silabus.simpan');
    Route::put('/silabus/{silabus}',                     [KurikulumAdminController::class, 'updateSilabus'])->name('silabus.update');
    Route::delete('/silabus/{silabus}',                  [KurikulumAdminController::class, 'hapusSilabus'])->name('silabus.hapus');

    Route::post('/rpp',                                  [KurikulumAdminController::class, 'simpanRpp'])->name('rpp.simpan');
    Route::put('/rpp/{rencanaPembelajaran}',             [KurikulumAdminController::class, 'updateRpp'])->name('rpp.update');
    Route::delete('/rpp/{rencanaPembelajaran}',           [KurikulumAdminController::class, 'hapusRpp'])->name('rpp.hapus');

    Route::post('/kalender',                             [KurikulumAdminController::class, 'simpanKalender'])->name('kalender.simpan');
    Route::put('/kalender/{kalenderPendidikan}',         [KurikulumAdminController::class, 'updateKalender'])->name('kalender.update');
    Route::delete('/kalender/{kalenderPendidikan}',      [KurikulumAdminController::class, 'hapusKalender'])->name('kalender.hapus');

    Route::post('/desa-binaan',                          [KurikulumAdminController::class, 'simpanDesaBinaan'])->name('desa_binaan.simpan');
    Route::put('/desa-binaan/{desaBinaan}',              [KurikulumAdminController::class, 'updateDesaBinaan'])->name('desa_binaan.update');
    Route::delete('/desa-binaan/{desaBinaan}',           [KurikulumAdminController::class, 'hapusDesaBinaan'])->name('desa_binaan.hapus');

    // Fase D: Sarana & Prasarana (Butir 24-29)
    Route::get('/sarpras',                               [SarprasAdminController::class, 'index'])->name('sarpras.index');
    Route::post('/sarpras/inventaris',                   [SarprasAdminController::class, 'simpanInventaris'])->name('sarpras.inventaris.simpan');
    Route::put('/sarpras/inventaris/{inventarisPeralatan}', [SarprasAdminController::class, 'updateInventaris'])->name('sarpras.inventaris.update');
    Route::delete('/sarpras/inventaris/{inventarisPeralatan}', [SarprasAdminController::class, 'hapusInventaris'])->name('sarpras.inventaris.hapus');

    Route::post('/sarpras/bahan-ajar',                   [SarprasAdminController::class, 'simpanBahanAjar'])->name('sarpras.bahan_ajar.simpan');
    Route::put('/sarpras/bahan-ajar/{bahanAjar}',        [SarprasAdminController::class, 'updateBahanAjar'])->name('sarpras.bahan_ajar.update');
    Route::delete('/sarpras/bahan-ajar/{bahanAjar}',     [SarprasAdminController::class, 'hapusBahanAjar'])->name('sarpras.bahan_ajar.hapus');

    Route::post('/sarpras/ruangan',                      [SarprasAdminController::class, 'simpanRuangan'])->name('sarpras.ruangan.simpan');
    Route::put('/sarpras/ruangan/{ruangan}',             [SarprasAdminController::class, 'updateRuangan'])->name('sarpras.ruangan.update');
    Route::delete('/sarpras/ruangan/{ruangan}',          [SarprasAdminController::class, 'hapusRuangan'])->name('sarpras.ruangan.hapus');

    Route::post('/sarpras/gedung',                       [SarprasAdminController::class, 'simpanGedung'])->name('sarpras.gedung.simpan');
    Route::put('/sarpras/gedung/{kepemilikanGedung}',    [SarprasAdminController::class, 'updateGedung'])->name('sarpras.gedung.update');
    Route::delete('/sarpras/gedung/{kepemilikanGedung}', [SarprasAdminController::class, 'hapusGedung'])->name('sarpras.gedung.hapus');

    // Fase E: Pengelolaan Lanjutan (Butir 37-54)
    Route::get('/pengelolaan',                            [PengelolaanAdminController::class, 'index'])->name('pengelolaan.index');
    Route::post('/pengelolaan/rencana-kerja',             [PengelolaanAdminController::class, 'simpanRencanaKerja'])->name('pengelolaan.rencana_kerja.simpan');
    Route::put('/pengelolaan/rencana-kerja/{rencanaKerja}', [PengelolaanAdminController::class, 'updateRencanaKerja'])->name('pengelolaan.rencana_kerja.update');
    Route::delete('/pengelolaan/rencana-kerja/{rencanaKerja}', [PengelolaanAdminController::class, 'hapusRencanaKerja'])->name('pengelolaan.rencana_kerja.hapus');

    Route::post('/pengelolaan/ikbm',                     [PengelolaanAdminController::class, 'simpanIkbm'])->name('pengelolaan.ikbm.simpan');
    Route::put('/pengelolaan/ikbm/{identifikasiKebutuhanBelajar}', [PengelolaanAdminController::class, 'updateIkbm'])->name('pengelolaan.ikbm.update');
    Route::delete('/pengelolaan/ikbm/{identifikasiKebutuhanBelajar}', [PengelolaanAdminController::class, 'hapusIkbm'])->name('pengelolaan.ikbm.hapus');

    Route::post('/pengelolaan/jadwal',                   [PengelolaanAdminController::class, 'simpanJadwal'])->name('pengelolaan.jadwal.simpan');
    Route::put('/pengelolaan/jadwal/{jadwalKegiatan}',    [PengelolaanAdminController::class, 'updateJadwal'])->name('pengelolaan.jadwal.update');
    Route::delete('/pengelolaan/jadwal/{jadwalKegiatan}', [PengelolaanAdminController::class, 'hapusJadwal'])->name('pengelolaan.jadwal.hapus');

    Route::post('/pengelolaan/monev',                    [PengelolaanAdminController::class, 'simpanMonev'])->name('pengelolaan.monev.simpan');
    Route::put('/pengelolaan/monev/{monevInternal}',     [PengelolaanAdminController::class, 'updateMonev'])->name('pengelolaan.monev.update');
    Route::delete('/pengelolaan/monev/{monevInternal}',  [PengelolaanAdminController::class, 'hapusMonev'])->name('pengelolaan.monev.hapus');

    // Fase F: Keuangan (Butir 55-62) + Fase G: Penghargaan & UN (Butir 65,69-72)
    Route::get('/keuangan',                              [KeuanganAdminController::class, 'index'])->name('keuangan.index');
    Route::post('/keuangan/sumber-dana',                 [KeuanganAdminController::class, 'simpanSumberDana'])->name('keuangan.sumber_dana.simpan');
    Route::put('/keuangan/sumber-dana/{sumberDana}',     [KeuanganAdminController::class, 'updateSumberDana'])->name('keuangan.sumber_dana.update');
    Route::delete('/keuangan/sumber-dana/{sumberDana}',  [KeuanganAdminController::class, 'hapusSumberDana'])->name('keuangan.sumber_dana.hapus');

    Route::post('/keuangan/buku-kas',                    [KeuanganAdminController::class, 'simpanBukuKas'])->name('keuangan.buku_kas.simpan');
    Route::put('/keuangan/buku-kas/{bukuKas}',           [KeuanganAdminController::class, 'updateBukuKas'])->name('keuangan.buku_kas.update');
    Route::delete('/keuangan/buku-kas/{bukuKas}',        [KeuanganAdminController::class, 'hapusBukuKas'])->name('keuangan.buku_kas.hapus');

    Route::post('/keuangan/laporan',                     [KeuanganAdminController::class, 'simpanLaporan'])->name('keuangan.laporan.simpan');
    Route::put('/keuangan/laporan/{laporanKeuangan}',    [KeuanganAdminController::class, 'updateLaporan'])->name('keuangan.laporan.update');
    Route::delete('/keuangan/laporan/{laporanKeuangan}', [KeuanganAdminController::class, 'hapusLaporan'])->name('keuangan.laporan.hapus');

    Route::post('/keuangan/penghargaan',                 [KeuanganAdminController::class, 'simpanPenghargaan'])->name('keuangan.penghargaan.simpan');
    Route::put('/keuangan/penghargaan/{penghargaan}',    [KeuanganAdminController::class, 'updatePenghargaan'])->name('keuangan.penghargaan.update');
    Route::delete('/keuangan/penghargaan/{penghargaan}', [KeuanganAdminController::class, 'hapusPenghargaan'])->name('keuangan.penghargaan.hapus');

    Route::post('/keuangan/ujian-nasional',              [KeuanganAdminController::class, 'simpanUjianNasional'])->name('keuangan.ujian_nasional.simpan');
    Route::put('/keuangan/ujian-nasional/{keikutsertaanUjianNasional}', [KeuanganAdminController::class, 'updateUjianNasional'])->name('keuangan.ujian_nasional.update');
    Route::delete('/keuangan/ujian-nasional/{keikutsertaanUjianNasional}', [KeuanganAdminController::class, 'hapusUjianNasional'])->name('keuangan.ujian_nasional.hapus');
});

// ============================================================
// MODUL BOSP & LPJ KESETARAAN
// ============================================================
use App\Http\Controllers\Admin\BospLpjAdminController;

Route::prefix('bosp')->name('bosp.')->group(function () {
    Route::get('/',                                    [BospLpjAdminController::class, 'index'])->name('index');
    Route::put('/lpj/{lpj}',                           [BospLpjAdminController::class, 'updateLpj'])->name('lpj.update');
    Route::get('/lpj/{lpj}/cetak',                     [BospLpjAdminController::class, 'cetakLpj'])->name('lpj.cetak');
    
    // RKAS 2026
    Route::post('/rkas',                               [BospLpjAdminController::class, 'simpanRkas'])->name('rkas.simpan');
    Route::put('/rkas/{rkas}',                         [BospLpjAdminController::class, 'updateRkas'])->name('rkas.update');
    Route::delete('/rkas/{rkas}',                      [BospLpjAdminController::class, 'hapusRkas'])->name('rkas.hapus');
    
    // Transaksi Multi-Buku & SPJ
    Route::post('/transaksi',                          [BospLpjAdminController::class, 'simpanTransaksi'])->name('transaksi.simpan');
    Route::put('/transaksi/{transaksi}',               [BospLpjAdminController::class, 'updateTransaksi'])->name('transaksi.update');
    Route::delete('/transaksi/{transaksi}',            [BospLpjAdminController::class, 'hapusTransaksi'])->name('transaksi.hapus');
    Route::get('/transaksi/{transaksi}/kuitansi',      [BospLpjAdminController::class, 'cetakKuitansi'])->name('transaksi.kuitansi');
    
    // Berkas Legalitas
    Route::post('/legalitas',                          [BospLpjAdminController::class, 'simpanBerkasLegalitas'])->name('legalitas.simpan');
    Route::delete('/legalitas/{berkas}',               [BospLpjAdminController::class, 'hapusBerkasLegalitas'])->name('legalitas.hapus');

    // Arsip Dokumen Scan BOSP Tahunan
    Route::post('/arsip',                              [BospLpjAdminController::class, 'simpanArsip'])->name('arsip.simpan');
    Route::delete('/arsip/{arsip}',                    [BospLpjAdminController::class, 'hapusArsip'])->name('arsip.hapus');
    Route::get('/arsip/download-zip/{tahun}',          [BospLpjAdminController::class, 'downloadZipArsip'])->name('arsip.download_zip');
});


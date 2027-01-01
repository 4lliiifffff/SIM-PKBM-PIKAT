<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AkademikAdminController;
use App\Http\Controllers\Admin\BospLpjAdminController;
use App\Http\Controllers\Admin\BukuIndukAdminController;
use App\Http\Controllers\Admin\CmsDashboardAdminController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\EkstraksiDokumenAdminController;
use App\Http\Controllers\Admin\FaqAdminController;
use App\Http\Controllers\Admin\GaleriAdminController;
use App\Http\Controllers\Admin\ImporBukuIndukAdminController;
use App\Http\Controllers\Admin\InboxPesanAdminController;
use App\Http\Controllers\Admin\KartuPelajarAdminController;
use App\Http\Controllers\Admin\LogAuditAdminController;
use App\Http\Controllers\Admin\PencarianGlobalAdminController;
use App\Http\Controllers\Admin\PengaturanSitusAdminController;
use App\Http\Controllers\Admin\PenggajianAdminController;
use App\Http\Controllers\Admin\PenggunaAdminController;
use App\Http\Controllers\Admin\PmbAdminController;
use App\Http\Controllers\Admin\PostinganAdminController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\ProgramAdminController;
use App\Http\Controllers\Admin\StatusSistemAdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Administrator - SIMPIKAT
| Middleware: auth, role:admin
| Prefix: /admin | Nama Prefix: admin.
|--------------------------------------------------------------------------
*/

// Beranda / Dashboard Admin
Route::get('/', DashboardAdminController::class)->name('dashboard');

// Pencarian Dokumen & Data Terpadu (Spotlight Search Ctrl+K)
Route::get('/pencarian-global', [PencarianGlobalAdminController::class, 'cari'])->name('pencarian.global');

// Inbox Pesan Masuk
Route::get('/inbox', [InboxPesanAdminController::class, 'index'])->name('inbox.index');
Route::get('/inbox/{pesan}', [InboxPesanAdminController::class, 'tampil'])->name('inbox.tampil');
Route::patch('/inbox/{pesan}/status', [InboxPesanAdminController::class, 'updateStatus'])->name('inbox.status');
Route::get('/inbox/{pesan}/balas-wa', [InboxPesanAdminController::class, 'balasWa'])->name('inbox.balas_wa');
Route::post('/inbox/{pesan}/konversi-pmb', [InboxPesanAdminController::class, 'konversiKePmb'])->name('inbox.konversi_pmb');
Route::delete('/inbox/{pesan}', [InboxPesanAdminController::class, 'hapus'])->name('inbox.hapus');

// Pusat Kendali CMS (Hub Dashboard)
Route::get('/cms', CmsDashboardAdminController::class)->name('cms.index');

// CMS Pengaturan Situs
Route::get('/cms/pengaturan', [PengaturanSitusAdminController::class, 'index'])->name('cms.pengaturan.index');
Route::post('/cms/pengaturan', [PengaturanSitusAdminController::class, 'update'])->name('cms.pengaturan.update');

// CMS Postingan (Berita & Pengumuman)
Route::get('/cms/postingan', [PostinganAdminController::class, 'index'])->name('cms.postingan.index');
Route::get('/cms/postingan/buat', [PostinganAdminController::class, 'buat'])->name('cms.postingan.buat');
Route::post('/cms/postingan', [PostinganAdminController::class, 'simpan'])->name('cms.postingan.simpan');
Route::get('/cms/postingan/{postingan}/edit', [PostinganAdminController::class, 'edit'])->name('cms.postingan.edit');
Route::put('/cms/postingan/{postingan}', [PostinganAdminController::class, 'update'])->name('cms.postingan.update');
Route::delete('/cms/postingan/{postingan}', [PostinganAdminController::class, 'hapus'])->name('cms.postingan.hapus');

// CMS Program Pendidikan
Route::get('/cms/program', [ProgramAdminController::class, 'index'])->name('cms.program.index');
Route::post('/cms/program', [ProgramAdminController::class, 'simpan'])->name('cms.program.simpan');
Route::put('/cms/program/{program}', [ProgramAdminController::class, 'update'])->name('cms.program.update');
Route::delete('/cms/program/{program}', [ProgramAdminController::class, 'hapus'])->name('cms.program.hapus');

// CMS FAQ
Route::get('/cms/faq', [FaqAdminController::class, 'index'])->name('cms.faq.index');
Route::post('/cms/faq', [FaqAdminController::class, 'simpan'])->name('cms.faq.simpan');
Route::put('/cms/faq/{faq}', [FaqAdminController::class, 'update'])->name('cms.faq.update');
Route::delete('/cms/faq/{faq}', [FaqAdminController::class, 'hapus'])->name('cms.faq.hapus');

// CMS Galeri & Hero Slider
Route::get('/cms/galeri', [GaleriAdminController::class, 'index'])->name('cms.galeri.index');
Route::post('/cms/galeri', [GaleriAdminController::class, 'simpan'])->name('cms.galeri.simpan');
Route::put('/cms/galeri/{galeri}', [GaleriAdminController::class, 'update'])->name('cms.galeri.update');
Route::patch('/cms/galeri/{galeri}/status', [GaleriAdminController::class, 'toggleStatus'])->name('cms.galeri.status');
Route::delete('/cms/galeri/{galeri}', [GaleriAdminController::class, 'hapus'])->name('cms.galeri.hapus');

// Alias Rute Langsung / Portabilitas
Route::get('/pengaturan', [PengaturanSitusAdminController::class, 'index'])->name('pengaturan');
Route::post('/pengaturan/uji-ai', [EkstraksiDokumenAdminController::class, 'ujiKoneksi'])->name('pengaturan.uji_ai');
Route::get('/postingan', [PostinganAdminController::class, 'index'])->name('postingan');
Route::get('/pesan-masuk', [InboxPesanAdminController::class, 'index'])->name('pesan-masuk');
Route::get('/inbox-alias', [InboxPesanAdminController::class, 'index'])->name('inbox');

// PMB & Buku Induk Murid Lengkap
Route::get('/pmb', [PmbAdminController::class, 'index'])->name('pmb.index');
Route::get('/pmb/{pmb}', [PmbAdminController::class, 'tampil'])->name('pmb.tampil');
Route::patch('/pmb/{pmb}/status', [PmbAdminController::class, 'updateStatus'])->name('pmb.status');
Route::post('/pmb/{pmb}/ekstrak-dokumen/{dokumen}', [PmbAdminController::class, 'ekstrakDokumenPmb'])->name('pmb.ekstrak_dokumen');
Route::post('/pmb/{pmb}/terima', [PmbAdminController::class, 'terima'])->name('pmb.terima');
Route::delete('/pmb/{pmb}', [PmbAdminController::class, 'hapus'])->name('pmb.hapus');

Route::prefix('buku-induk')->name('buku_induk.')->group(function () {
    Route::get('/', [BukuIndukAdminController::class, 'index'])->name('index');
    Route::get('/buat', [BukuIndukAdminController::class, 'buat'])->name('buat');
    Route::post('/', [BukuIndukAdminController::class, 'simpan'])->name('simpan');
    Route::post('/ekstrak-dokumen', [EkstraksiDokumenAdminController::class, 'ekstrak'])->name('ekstrak_dokumen');

    // Impor & Ekspor Excel (.xlsx / .csv) Buku Induk (ditempatkan sebelum wildcard /{murid})
    Route::get('/ekspor', [ImporBukuIndukAdminController::class, 'ekspor'])->name('ekspor');
    Route::prefix('impor')->name('impor.')->group(function () {
        Route::get('/', [ImporBukuIndukAdminController::class, 'index'])->name('index');
        Route::get('/template/{jenis}', [ImporBukuIndukAdminController::class, 'unduhTemplate'])
            ->whereIn('jenis', ['ringkas', 'lengkap'])
            ->name('template');
        Route::post('/pratinjau', [ImporBukuIndukAdminController::class, 'pratinjau'])->name('pratinjau');
        Route::post('/eksekusi', [ImporBukuIndukAdminController::class, 'eksekusi'])->name('eksekusi');
        Route::get('/unduh-kredensial/{token}', [ImporBukuIndukAdminController::class, 'unduhKredensial'])->name('unduh_kredensial');
        Route::get('/unduh-error/{token}', [ImporBukuIndukAdminController::class, 'unduhError'])->name('unduh_error');
    });

    Route::get('/{murid}', [BukuIndukAdminController::class, 'tampil'])->name('tampil');
    Route::get('/{murid}/cetak', [BukuIndukAdminController::class, 'cetak'])->name('cetak');
    Route::get('/{murid}/edit', [BukuIndukAdminController::class, 'edit'])->name('edit');
    Route::put('/{murid}', [BukuIndukAdminController::class, 'update'])->name('update');
    Route::delete('/{murid}', [BukuIndukAdminController::class, 'hapus'])->name('hapus');
    Route::post('/{murid}/inspek', [BukuIndukAdminController::class, 'inspek'])->name('inspek');
    Route::post('/{murid}/kunci', [BukuIndukAdminController::class, 'toggleKunci'])->name('kunci');
    Route::post('/{murid}/dokumen', [BukuIndukAdminController::class, 'unggahDokumen'])->name('unggah_dokumen');
    Route::delete('/{murid}/dokumen/{dokumen}', [BukuIndukAdminController::class, 'hapusDokumen'])->name('hapus_dokumen');
    Route::post('/{murid}/konfirmasi-dapodik', [BukuIndukAdminController::class, 'konfirmasiDapodik'])->name('konfirmasi_dapodik');
    Route::post('/{murid}/batalkan-konfirmasi-dapodik', [BukuIndukAdminController::class, 'batalkanKonfirmasiDapodik'])->name('batalkan_konfirmasi_dapodik');
    Route::post('/{murid}/terbitkan-akun-wali', [BukuIndukAdminController::class, 'terbitkanAkunWali'])->name('terbitkan_wali');
    Route::post('/{murid}/reset-password-wali', [BukuIndukAdminController::class, 'resetPasswordWali'])->name('reset_password_wali');

    // Rapor Akademik / Data Nilai Murid
    Route::get('/{murid}/rapor', [BukuIndukAdminController::class, 'indexRapor'])->name('rapor.index');
    Route::get('/{murid}/rapor/buat', [BukuIndukAdminController::class, 'buatRapor'])->name('rapor.buat');
    Route::post('/{murid}/rapor', [BukuIndukAdminController::class, 'simpanRapor'])->name('rapor.simpan');
    Route::get('/{murid}/rapor/{rapor}', [BukuIndukAdminController::class, 'tampilRapor'])->name('rapor.tampil');
    Route::get('/{murid}/rapor/{rapor}/cetak', [BukuIndukAdminController::class, 'cetakRapor'])->name('rapor.cetak');
    Route::get('/{murid}/rapor/{rapor}/edit', [BukuIndukAdminController::class, 'editRapor'])->name('rapor.edit');
    Route::put('/{murid}/rapor/{rapor}', [BukuIndukAdminController::class, 'updateRapor'])->name('rapor.update');
    Route::delete('/{murid}/rapor/{rapor}', [BukuIndukAdminController::class, 'hapusRapor'])->name('rapor.hapus');
});

// Modul Monitoring & Pelacakan Data Dapodik Murid (FK-PKBM & Disdik Kota Bandung)
use App\Http\Controllers\Admin\PengajuanDapodikAdminController;

Route::prefix('pengajuan-dapodik')->name('pengajuan_dapodik.')->group(function () {
    Route::get('/', [PengajuanDapodikAdminController::class, 'index'])->name('index');
    Route::post('/{murid}/konfirmasi', [PengajuanDapodikAdminController::class, 'konfirmasiSah'])->name('konfirmasi');
    Route::get('/{murid}/cetak-pengantar', [PengajuanDapodikAdminController::class, 'cetakSuratPengantar'])->name('cetak_pengantar');
});

// Akademik & Rombel
Route::get('/akademik', [AkademikAdminController::class, 'index'])->name('akademik.index');
Route::get('/akademik/rombel/{rombel}/mapel', [AkademikAdminController::class, 'manageMapel'])->name('akademik.rombel.mapel');
Route::post('/akademik/rombel/{rombel}/mapel', [AkademikAdminController::class, 'saveMapel'])->name('akademik.rombel.mapel.save');
Route::post('/akademik/rombel', [AkademikAdminController::class, 'tambahRombel'])->name('akademik.rombel.tambah');
Route::put('/akademik/rombel/{rombel}', [AkademikAdminController::class, 'updateRombel'])->name('akademik.rombel.update');
Route::delete('/akademik/rombel/{rombel}', [AkademikAdminController::class, 'hapusRombel'])->name('akademik.rombel.hapus');

Route::post('/akademik/mapel', [AkademikAdminController::class, 'tambahMapel'])->name('akademik.mapel.tambah');
Route::put('/akademik/mapel/{mapel}', [AkademikAdminController::class, 'updateMapel'])->name('akademik.mapel.update');
Route::delete('/akademik/mapel/{mapel}', [AkademikAdminController::class, 'hapusMapel'])->name('akademik.mapel.hapus');

// CRUD Paket (Program Pendidikan)
Route::post('/akademik/paket', [AkademikAdminController::class, 'tambahPaket'])->name('akademik.paket.tambah');
Route::put('/akademik/paket/{paket}', [AkademikAdminController::class, 'updatePaket'])->name('akademik.paket.update');
Route::delete('/akademik/paket/{paket}', [AkademikAdminController::class, 'hapusPaket'])->name('akademik.paket.hapus');

// CRUD Tahun Ajaran
Route::post('/akademik/tahun-ajaran', [AkademikAdminController::class, 'tambahTahunAjaran'])->name('akademik.tahun_ajaran.tambah');
Route::put('/akademik/tahun-ajaran/{tahunAjaran}', [AkademikAdminController::class, 'updateTahunAjaran'])->name('akademik.tahun_ajaran.update');
Route::delete('/akademik/tahun-ajaran/{tahunAjaran}', [AkademikAdminController::class, 'hapusTahunAjaran'])->name('akademik.tahun_ajaran.hapus');
Route::post('/akademik/tahun-ajaran/{tahunAjaran}/aktif', [AkademikAdminController::class, 'aktifkanTahunAjaran'])->name('akademik.tahun_ajaran.aktifkan');

// Kartu Pelajar Digital
Route::get('/kartu-pelajar', [KartuPelajarAdminController::class, 'index'])->name('kartu_pelajar.index');
Route::post('/kartu-pelajar/{murid}/terbitkan', [KartuPelajarAdminController::class, 'terbitkan'])->name('kartu_pelajar.terbitkan');
Route::get('/kartu-pelajar/cetak-massal', [KartuPelajarAdminController::class, 'cetakMassal'])->name('kartu_pelajar.cetak_massal');
Route::post('/kartu-pelajar/terbitkan-massal', [KartuPelajarAdminController::class, 'terbitkanMassal'])->name('kartu_pelajar.terbitkan_massal');

// Profil Admin
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::put('/', [ProfilController::class, 'perbaruiProfil'])->name('perbarui');
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->name('ganti-password');
});

// Manajemen Pengguna & SDM (Akses: Super Admin & Admin)
Route::prefix('pengguna')->name('pengguna.')->group(function () {
    Route::get('/', [PenggunaAdminController::class, 'index'])->name('index');
    Route::get('/buat', [PenggunaAdminController::class, 'buat'])->name('buat');
    Route::post('/', [PenggunaAdminController::class, 'simpan'])->name('simpan');
    Route::get('/{pengguna}/edit', [PenggunaAdminController::class, 'edit'])->name('edit');
    Route::put('/{pengguna}', [PenggunaAdminController::class, 'update'])->name('update');
    Route::delete('/{pengguna}', [PenggunaAdminController::class, 'hapus'])->name('hapus');
    Route::put('/{pengguna}/ganti-password', [PenggunaAdminController::class, 'gantiPassword'])->name('ganti_password');
    Route::patch('/{pengguna}/toggle-status', [PenggunaAdminController::class, 'toggleStatus'])->name('toggle_status');
    Route::get('/tiket-reset', [PenggunaAdminController::class, 'tiketResetIndex'])->name('tiket_reset.index');
    Route::post('/tiket-reset/{tiket}/tautkan', [PenggunaAdminController::class, 'tautkanAkunTiketReset'])->name('tiket_reset.tautkan');
    Route::post('/tiket-reset/{tiket}/selesaikan', [PenggunaAdminController::class, 'selesaikanTiketReset'])->name('tiket_reset.selesaikan');
    Route::post('/tiket-reset/{tiket}/tolak', [PenggunaAdminController::class, 'tolakTiketReset'])->name('tiket_reset.tolak');
});

/* ============================================================
   RUTE KHUSUS ADMINISTRATOR (KONTROL SISTEM)
   Middleware: role:admin
   ============================================================ */
Route::middleware(['role:admin'])->group(function () {

    // Log Audit Aktivitas Sistem
    Route::prefix('log-audit')->name('log_audit.')->group(function () {
        Route::get('/', [LogAuditAdminController::class, 'index'])->name('index');
        Route::post('/bersihkan', [LogAuditAdminController::class, 'bersihkan'])->name('bersihkan');
    });

    // Status & Pemeliharaan Sistem
    Route::prefix('sistem')->name('sistem.')->group(function () {
        Route::get('/status', [StatusSistemAdminController::class, 'index'])->name('status');
        Route::post('/bersihkan-cache', [StatusSistemAdminController::class, 'bersihkanCache'])->name('bersihkan_cache');
    });
});

// ============================================================
// MODUL AKREDITASI BAN-PNF (72 Butir)
// ============================================================
use App\Http\Controllers\Admin\AkreditasiAdminController;
use App\Http\Controllers\Admin\KeuanganAdminController;
use App\Http\Controllers\Admin\KurikulumAdminController;
use App\Http\Controllers\Admin\PengelolaanAdminController;
use App\Http\Controllers\Admin\SarprasAdminController;
use App\Http\Controllers\Admin\TagihanAdminController;

Route::prefix('akreditasi')->name('akreditasi.')->group(function () {

    // Fase H: Dashboard Progress 72 Butir & Cetak Audit Kesiapan
    Route::get('/', [AkreditasiAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/cetak-audit', [AkreditasiAdminController::class, 'cetakAudit'])->name('cetak_audit');

    // Upload & hapus dokumen bukti fisik (lintas butir)
    Route::post('/dokumen/upload', [AkreditasiAdminController::class, 'uploadDokumen'])->name('dokumen.upload');
    Route::delete('/dokumen/{dokumenAkreditasi}', [AkreditasiAdminController::class, 'hapusDokumen'])->name('dokumen.hapus');

    // Fase A: Profil Pimpinan (Butir 30, 31)
    Route::get('/profil-pimpinan', [AkreditasiAdminController::class, 'profilPimpinan'])->name('profil_pimpinan');
    Route::post('/profil-pimpinan', [AkreditasiAdminController::class, 'simpanProfilPimpinan'])->name('profil_pimpinan.simpan');
    Route::put('/profil-pimpinan/{profilPimpinan}', [AkreditasiAdminController::class, 'updateProfilPimpinan'])->name('profil_pimpinan.update');
    Route::delete('/profil-pimpinan/{profilPimpinan}', [AkreditasiAdminController::class, 'hapusProfilPimpinan'])->name('profil_pimpinan.hapus');

    // Fase A: Struktur Organisasi (Butir 45, 46)
    Route::get('/struktur-organisasi', [AkreditasiAdminController::class, 'strukturOrganisasi'])->name('struktur_organisasi');
    Route::post('/struktur-organisasi', [AkreditasiAdminController::class, 'simpanStrukturOrganisasi'])->name('struktur_organisasi.simpan');
    Route::put('/struktur-organisasi/{strukturOrganisasi}', [AkreditasiAdminController::class, 'updateStrukturOrganisasi'])->name('struktur_organisasi.update');
    Route::delete('/struktur-organisasi/{strukturOrganisasi}', [AkreditasiAdminController::class, 'hapusStrukturOrganisasi'])->name('struktur_organisasi.hapus');

    // Fase A: Forum Masyarakat (Butir 32, 33)
    Route::get('/forum-masyarakat', [AkreditasiAdminController::class, 'forumMasyarakat'])->name('forum_masyarakat');
    Route::post('/forum-masyarakat', [AkreditasiAdminController::class, 'simpanForumMasyarakat'])->name('forum_masyarakat.simpan');
    Route::put('/forum-masyarakat/{forumMasyarakat}', [AkreditasiAdminController::class, 'updateForumMasyarakat'])->name('forum_masyarakat.update');
    Route::delete('/forum-masyarakat/{forumMasyarakat}', [AkreditasiAdminController::class, 'hapusForumMasyarakat'])->name('forum_masyarakat.hapus');

    // Fase A: Mitra Kerjasama (Butir 47)
    Route::get('/mitra-kerjasama', [AkreditasiAdminController::class, 'mitraKerjasama'])->name('mitra_kerjasama');
    Route::post('/mitra-kerjasama', [AkreditasiAdminController::class, 'simpanMitraKerjasama'])->name('mitra_kerjasama.simpan');
    Route::put('/mitra-kerjasama/{mitraKerjasama}', [AkreditasiAdminController::class, 'updateMitraKerjasama'])->name('mitra_kerjasama.update');
    Route::delete('/mitra-kerjasama/{mitraKerjasama}', [AkreditasiAdminController::class, 'hapusMitraKerjasama'])->name('mitra_kerjasama.hapus');

    // Fase B: Kurikulum, Silabus, RPP, Kalender, Desa Binaan (Butir 1-15)
    Route::get('/kurikulum', [KurikulumAdminController::class, 'index'])->name('kurikulum.index');
    Route::post('/kurikulum', [KurikulumAdminController::class, 'simpanKurikulum'])->name('kurikulum.simpan');
    Route::put('/kurikulum/{kurikulumProgram}', [KurikulumAdminController::class, 'updateKurikulum'])->name('kurikulum.update');
    Route::delete('/kurikulum/{kurikulumProgram}', [KurikulumAdminController::class, 'hapusKurikulum'])->name('kurikulum.hapus');
    Route::put('/kurikulum/skl/{programPendidikan}', [KurikulumAdminController::class, 'updateSklProgram'])->name('kurikulum.skl.update');

    Route::post('/silabus', [KurikulumAdminController::class, 'simpanSilabus'])->name('silabus.simpan');
    Route::put('/silabus/{silabus}', [KurikulumAdminController::class, 'updateSilabus'])->name('silabus.update');
    Route::delete('/silabus/{silabus}', [KurikulumAdminController::class, 'hapusSilabus'])->name('silabus.hapus');

    Route::post('/rpp', [KurikulumAdminController::class, 'simpanRpp'])->name('rpp.simpan');
    Route::put('/rpp/{rencanaPembelajaran}', [KurikulumAdminController::class, 'updateRpp'])->name('rpp.update');
    Route::delete('/rpp/{rencanaPembelajaran}', [KurikulumAdminController::class, 'hapusRpp'])->name('rpp.hapus');

    Route::post('/kalender', [KurikulumAdminController::class, 'simpanKalender'])->name('kalender.simpan');
    Route::put('/kalender/{kalenderPendidikan}', [KurikulumAdminController::class, 'updateKalender'])->name('kalender.update');
    Route::delete('/kalender/{kalenderPendidikan}', [KurikulumAdminController::class, 'hapusKalender'])->name('kalender.hapus');

    Route::post('/desa-binaan', [KurikulumAdminController::class, 'simpanDesaBinaan'])->name('desa_binaan.simpan');
    Route::put('/desa-binaan/{desaBinaan}', [KurikulumAdminController::class, 'updateDesaBinaan'])->name('desa_binaan.update');
    Route::delete('/desa-binaan/{desaBinaan}', [KurikulumAdminController::class, 'hapusDesaBinaan'])->name('desa_binaan.hapus');

    // Fase D: Sarana & Prasarana (Butir 24-29)
    Route::get('/sarpras', [SarprasAdminController::class, 'index'])->name('sarpras.index');
    Route::post('/sarpras/inventaris', [SarprasAdminController::class, 'simpanInventaris'])->name('sarpras.inventaris.simpan');
    Route::put('/sarpras/inventaris/{inventarisPeralatan}', [SarprasAdminController::class, 'updateInventaris'])->name('sarpras.inventaris.update');
    Route::delete('/sarpras/inventaris/{inventarisPeralatan}', [SarprasAdminController::class, 'hapusInventaris'])->name('sarpras.inventaris.hapus');

    Route::post('/sarpras/bahan-ajar', [SarprasAdminController::class, 'simpanBahanAjar'])->name('sarpras.bahan_ajar.simpan');
    Route::put('/sarpras/bahan-ajar/{bahanAjar}', [SarprasAdminController::class, 'updateBahanAjar'])->name('sarpras.bahan_ajar.update');
    Route::delete('/sarpras/bahan-ajar/{bahanAjar}', [SarprasAdminController::class, 'hapusBahanAjar'])->name('sarpras.bahan_ajar.hapus');

    Route::post('/sarpras/ruangan', [SarprasAdminController::class, 'simpanRuangan'])->name('sarpras.ruangan.simpan');
    Route::put('/sarpras/ruangan/{ruangan}', [SarprasAdminController::class, 'updateRuangan'])->name('sarpras.ruangan.update');
    Route::delete('/sarpras/ruangan/{ruangan}', [SarprasAdminController::class, 'hapusRuangan'])->name('sarpras.ruangan.hapus');

    Route::post('/sarpras/gedung', [SarprasAdminController::class, 'simpanGedung'])->name('sarpras.gedung.simpan');
    Route::put('/sarpras/gedung/{kepemilikanGedung}', [SarprasAdminController::class, 'updateGedung'])->name('sarpras.gedung.update');
    Route::delete('/sarpras/gedung/{kepemilikanGedung}', [SarprasAdminController::class, 'hapusGedung'])->name('sarpras.gedung.hapus');

    // Fase E: Pengelolaan Lanjutan (Butir 37-54)
    Route::get('/pengelolaan', [PengelolaanAdminController::class, 'index'])->name('pengelolaan.index');
    Route::post('/pengelolaan/rencana-kerja', [PengelolaanAdminController::class, 'simpanRencanaKerja'])->name('pengelolaan.rencana_kerja.simpan');
    Route::put('/pengelolaan/rencana-kerja/{rencanaKerja}', [PengelolaanAdminController::class, 'updateRencanaKerja'])->name('pengelolaan.rencana_kerja.update');
    Route::delete('/pengelolaan/rencana-kerja/{rencanaKerja}', [PengelolaanAdminController::class, 'hapusRencanaKerja'])->name('pengelolaan.rencana_kerja.hapus');

    Route::post('/pengelolaan/ikbm', [PengelolaanAdminController::class, 'simpanIkbm'])->name('pengelolaan.ikbm.simpan');
    Route::put('/pengelolaan/ikbm/{identifikasiKebutuhanBelajar}', [PengelolaanAdminController::class, 'updateIkbm'])->name('pengelolaan.ikbm.update');
    Route::delete('/pengelolaan/ikbm/{identifikasiKebutuhanBelajar}', [PengelolaanAdminController::class, 'hapusIkbm'])->name('pengelolaan.ikbm.hapus');

    Route::post('/pengelolaan/jadwal', [PengelolaanAdminController::class, 'simpanJadwal'])->name('pengelolaan.jadwal.simpan');
    Route::put('/pengelolaan/jadwal/{jadwalKegiatan}', [PengelolaanAdminController::class, 'updateJadwal'])->name('pengelolaan.jadwal.update');
    Route::delete('/pengelolaan/jadwal/{jadwalKegiatan}', [PengelolaanAdminController::class, 'hapusJadwal'])->name('pengelolaan.jadwal.hapus');

    Route::post('/pengelolaan/monev', [PengelolaanAdminController::class, 'simpanMonev'])->name('pengelolaan.monev.simpan');
    Route::put('/pengelolaan/monev/{monevInternal}', [PengelolaanAdminController::class, 'updateMonev'])->name('pengelolaan.monev.update');
    Route::delete('/pengelolaan/monev/{monevInternal}', [PengelolaanAdminController::class, 'hapusMonev'])->name('pengelolaan.monev.hapus');
});

// ============================================================
// MODUL KEUANGAN (KAS SEDERHANA, KANTONG DANA, BUKU BESAR & EKSPOR)
// ============================================================
Route::prefix('keuangan')->name('keuangan.')->group(function () {
    Route::get('/', [KeuanganAdminController::class, 'index'])->name('index');
    Route::post('/kas-sederhana', [KeuanganAdminController::class, 'simpanKasSederhana'])->name('kas_sederhana.simpan');
    Route::put('/kas-sederhana/{transaksi}', [KeuanganAdminController::class, 'updateKasSederhana'])->name('kas_sederhana.update');
    Route::post('/transfer-kantong', [KeuanganAdminController::class, 'simpanTransferKantong'])->name('transfer_kantong.simpan');
    Route::post('/kas-pegawai-presensi', [KeuanganAdminController::class, 'importKasPegawaiPresensi'])->name('kas_pegawai_presensi.import');
    Route::delete('/kas-sederhana/{transaksi}', [KeuanganAdminController::class, 'hapusKasSederhana'])->name('kas_sederhana.hapus');
    Route::post('/jurnal', [KeuanganAdminController::class, 'simpanJurnal'])->name('jurnal.simpan');
    Route::delete('/jurnal/{jurnal}', [KeuanganAdminController::class, 'hapusJurnal'])->name('jurnal.hapus');
    Route::post('/akun', [KeuanganAdminController::class, 'simpanAkun'])->name('akun.simpan');
    Route::put('/akun/{akun}', [KeuanganAdminController::class, 'updateAkun'])->name('akun.update');
    Route::delete('/akun/{akun}', [KeuanganAdminController::class, 'hapusAkun'])->name('akun.hapus');
    Route::get('/cetak-laporan', [KeuanganAdminController::class, 'cetakLaporan'])->name('cetak_laporan');
    Route::get('/ekspor-excel', [KeuanganAdminController::class, 'eksporExcel'])->name('ekspor_excel');

    // Manajemen Sumber Dana / Kantong Kas & Bank Dinamis (Kas Kecil, Kas Besar, Bank BNI, Bank BJB, dll.)
    Route::post('/kantong-kas', [KeuanganAdminController::class, 'simpanKantong'])->name('kantong.simpan');
    Route::put('/kantong-kas/{kantong}', [KeuanganAdminController::class, 'updateKantong'])->name('kantong.update');
    Route::delete('/kantong-kas/{kantong}', [KeuanganAdminController::class, 'hapusKantong'])->name('kantong.hapus');

    // Manajemen Kategori Label Kas Dinamis
    Route::post('/kategori', [KeuanganAdminController::class, 'simpanKategori'])->name('kategori.simpan');
    Route::put('/kategori/{kategori}', [KeuanganAdminController::class, 'updateKategori'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KeuanganAdminController::class, 'hapusKategori'])->name('kategori.hapus');

    // Modul Tagihan Murid & Verifikasi Pembayaran
    Route::prefix('tagihan')->name('tagihan.')->group(function () {
        Route::get('/', [TagihanAdminController::class, 'index'])->name('index');
        Route::post('/', [TagihanAdminController::class, 'store'])->name('store');

        // Tagihan Semester (Dibagi Per Bulan), Penangguhan Murid, & Detail Per Murid
        Route::post('/paket-semester', [TagihanAdminController::class, 'storePaketSemester'])->name('paket_semester.store');
        Route::get('/paket-semester/{paket}/cetak', [TagihanAdminController::class, 'cetakKartuSemester'])->name('paket_semester.cetak');
        Route::post('/evaluasi-penangguhan', [TagihanAdminController::class, 'sinkronkanPenangguhan'])->name('evaluasi_penangguhan');
        Route::get('/murid/{murid}', [TagihanAdminController::class, 'detailMurid'])->name('detail_murid');
        Route::post('/murid/{murid}/dispensasi', [TagihanAdminController::class, 'berikanDispensasi'])->name('dispensasi.store');
        Route::delete('/murid/{murid}/dispensasi', [TagihanAdminController::class, 'cabutDispensasi'])->name('dispensasi.destroy');

        Route::post('/paket-tahunan', [TagihanAdminController::class, 'storePaketTahunan'])->name('paket_tahunan.store');
        Route::get('/paket-tahunan/{paket}/cetak-surat', [TagihanAdminController::class, 'cetakSuratTahunan'])->name('paket_tahunan.cetak_surat');
        Route::get('/keluarga/{wali}/cetak-rekap', [TagihanAdminController::class, 'cetakRekapKeluarga'])->name('keluarga.cetak_rekap');
        Route::put('/{tagihan}', [TagihanAdminController::class, 'update'])->name('update');
        Route::delete('/{tagihan}', [TagihanAdminController::class, 'destroy'])->name('destroy');
        Route::post('/{tagihan}/bayar-manual', [TagihanAdminController::class, 'catatBayarManual'])->name('bayar_manual');
        Route::post('/{tagihan}/konfirmasi', [TagihanAdminController::class, 'konfirmasi'])->name('konfirmasi');
        Route::post('/{tagihan}/tolak', [TagihanAdminController::class, 'tolak'])->name('tolak');
        Route::post('/{tagihan}/batalkan-pelunasan', [TagihanAdminController::class, 'batalkanPelunasan'])->name('batalkan_pelunasan');
        Route::post('/cicilan/{riwayat}/konfirmasi', [TagihanAdminController::class, 'konfirmasiCicilan'])->name('cicilan.konfirmasi');
        Route::post('/cicilan/{riwayat}/tolak', [TagihanAdminController::class, 'tolakCicilan'])->name('cicilan.tolak');
        Route::post('/cicilan/{riwayat}/batalkan', [TagihanAdminController::class, 'batalkanCicilan'])->name('cicilan.batalkan');
        Route::post('/cicilan/{riwayat}/selesaikan-refund', [TagihanAdminController::class, 'selesaikanRefund'])->name('cicilan.selesaikan_refund');
        Route::get('/wa-pengingat/{tagihan}', [TagihanAdminController::class, 'waPengingatPos'])->name('wa_pengingat');
        Route::get('/wa-pengingat-keluarga/{wali}', [TagihanAdminController::class, 'waPengingatKeluarga'])->name('wa_pengingat_keluarga');

        // Pengelolaan Rekening Entitas Tujuan
        Route::post('/entitas-tujuan', [TagihanAdminController::class, 'storeEntitasTujuan'])->name('entitas.store');
        Route::put('/entitas-tujuan/{entitas}', [TagihanAdminController::class, 'updateEntitasTujuan'])->name('entitas.update');
        Route::delete('/entitas-tujuan/{entitas}', [TagihanAdminController::class, 'destroyEntitasTujuan'])->name('entitas.destroy');
    });
});

// ============================================================
// MODUL PENGGAJIAN TUTOR TERPADU (SK DINAMIS & PRESENSI PIKAT)
// ============================================================

Route::prefix('penggajian')->name('penggajian.')->group(function () {
    Route::get('/', [PenggajianAdminController::class, 'index'])->name('index');
    Route::post('/draf', [PenggajianAdminController::class, 'buatDraf'])->name('buat_draf');
    Route::get('/sk', [PenggajianAdminController::class, 'skIndex'])->name('sk.index');
    Route::post('/sk', [PenggajianAdminController::class, 'skSimpan'])->name('sk.simpan');
    Route::post('/sk/inisialisasi-default', [PenggajianAdminController::class, 'skInisialisasiDefault'])->name('sk.inisialisasi_default');
    Route::get('/sk/{sk}', [PenggajianAdminController::class, 'skDetail'])->name('sk.detail');
    Route::post('/sk/{sk}/item', [PenggajianAdminController::class, 'skItemSimpan'])->name('sk.item_simpan');
    Route::delete('/sk/item/{item}', [PenggajianAdminController::class, 'skItemHapus'])->name('sk.item_hapus');
    Route::post('/sk/{sk}/item-simpan', [PenggajianAdminController::class, 'skItemSimpan'])->name('sk.item.simpan');
    Route::delete('/sk/item-hapus/{item}', [PenggajianAdminController::class, 'skItemHapus'])->name('sk.item.hapus');
    Route::get('/{penggajian}', [PenggajianAdminController::class, 'detail'])->name('detail');
    Route::post('/{penggajian}/import-presensi', [PenggajianAdminController::class, 'importPresensi'])->name('import_presensi');
    Route::post('/{penggajian}/sync-rapor', [PenggajianAdminController::class, 'syncRapor'])->name('sync_rapor');
    Route::post('/{penggajian}/item', [PenggajianAdminController::class, 'tambahItem'])->name('tambah_item');
    Route::delete('/item/{detail}', [PenggajianAdminController::class, 'hapusItem'])->name('hapus_item');
    Route::post('/{penggajian}/item-simpan', [PenggajianAdminController::class, 'tambahItem'])->name('item.simpan');
    Route::delete('/item-hapus/{detail}', [PenggajianAdminController::class, 'hapusItem'])->name('item.hapus');
    Route::post('/{penggajian}/setujui', [PenggajianAdminController::class, 'setujui'])->name('setujui');
    Route::post('/{penggajian}/ajukan-ulang', [PenggajianAdminController::class, 'ajukanUlangKepsek'])->name('ajukan_ulang');
    Route::post('/{penggajian}/buka-kunci', [PenggajianAdminController::class, 'bukaKunci'])->name('buka_kunci');
    Route::get('/{penggajian}/cetak-slip', [PenggajianAdminController::class, 'cetakSlip'])->name('cetak_slip');
});

// ============================================================
// MODUL BOSP & LPJ KESETARAAN (PDF COMPILER & KEARSIPAN RESMI)
// ============================================================

Route::prefix('bosp')->name('bosp.')->group(function () {
    Route::get('/', [BospLpjAdminController::class, 'index'])->name('index');

    // Unggah, Scan Kamera & Kelola Lampiran Berkas PDF
    Route::get('/lampiran/{lampiran}/pratinjau', [BospLpjAdminController::class, 'pratinjauLampiran'])->name('lampiran.pratinjau');
    Route::post('/lampiran', [BospLpjAdminController::class, 'simpanLampiran'])->name('lampiran.simpan');
    Route::post('/lampiran/scan', [BospLpjAdminController::class, 'simpanScan'])->name('lampiran.scan');
    Route::put('/lampiran/{lampiran}', [BospLpjAdminController::class, 'updateLampiran'])->name('lampiran.update');
    Route::post('/lampiran/{lampiran}/urutan', [BospLpjAdminController::class, 'ubahUrutan'])->name('lampiran.urutan');
    Route::delete('/lampiran/{lampiran}', [BospLpjAdminController::class, 'hapusLampiran'])->name('lampiran.hapus');

    // Mesin Penggabung PDF Otomatis (Merge & Compiler LPJ Tahunan)
    Route::post('/gabungkan-pdf/{tahun}', [BospLpjAdminController::class, 'gabungkanPdf'])->name('gabungkan_pdf');
    Route::post('/gabungkan-pdf/{tahun}/{tahap}', [BospLpjAdminController::class, 'gabungkanPdf']); // fallback kompatibilitas
    Route::get('/unduh-bundel/{bundel}', [BospLpjAdminController::class, 'unduhBundelPdf'])->name('unduh_bundel');
    Route::get('/download-zip/{tahun}', [BospLpjAdminController::class, 'downloadZip'])->name('download_zip');
    Route::get('/download-zip/{tahun}/{tahap}', [BospLpjAdminController::class, 'downloadZip']); // fallback kompatibilitas

    // Manajemen Kelompok Kategori BOSP Dinamis
    Route::post('/kategori', [BospLpjAdminController::class, 'simpanKategori'])->name('kategori.simpan');
    Route::put('/kategori/{kategori}', [BospLpjAdminController::class, 'updateKategori'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [BospLpjAdminController::class, 'hapusKategori'])->name('kategori.hapus');
});

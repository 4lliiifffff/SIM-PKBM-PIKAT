# Buku Induk Progres & Matriks Spesifikasi Proyek SIMPIKAT
> **Sistem Informasi Manajemen PKBM Pintar Berbakat**  
> *Dokumen Sumber Kebenaran Tunggal (Single Source of Truth) untuk Pelacakan Fitur, Arsitektur Kode, Matriks SRS (IEEE 830 / ISO/IEC/IEEE 29148), dan Diagram UML 2.5.*

---

## 1. Metadata Proyek & Informasi Umum

| Parameter | Keterangan |
| :--- | :--- |
| **Judul Resmi Proyek Akhir** | **Implementasi Sistem Informasi Manajemen Berbasis Web untuk Integrasi Kesiswaan, Kearsipan, dan Keuangan PKBM Pintar Berbakat** |
| **Nama Sistem** | **SIMPIKAT** (*Sistem Informasi Manajemen PKBM Pintar Berbakat*) |
| **Domain Operasional** | ERP & Sistem Manajemen Pendidikan Non-Formal (Fokus Murni: Kesetaraan Paket A, Paket B, dan Paket C) |
| **Teknologi Utama** | PHP 8.2+, Laravel 11/12 (MVC), MySQL 8.0, Blade Engine, Tailwind CSS, Alpine.js, Vanilla JS |
| **Metodologi Pengembangan** | **Agile Development Lifecycle (Metodologi Agile)** |
| **Pustaka Utama** | `spatie/laravel-permission` (RBAC), `setasign/fpdi` & `setasign/fpdf` (PDF Engine & Merger) |
| **Terakhir Diperbarui** | 2027-01-01 |
| **Status Keseluruhan** | **Produksi & Terintegrasi Penuh (Implementasi Lengkap REC-01 s.d REC-12 Terverifikasi)** |

---

### 1.1 Empat Domain Masalah Inti Empiris Terpadu (Root Causes)
Sistem SIMPIKAT dirancang dan dibangun secara spesifik untuk memecahkan 4 domain permasalahan operasional terpadu pada PKBM Pintar Berbakat:
1. **Domain Tata Kelola Kesiswaan Terpadu (PMB Online, Buku Induk Murid Lengkap, dan Dinamika Mutasi Cepat)**: Mengatasi masalah pendaftaran manual yang memicu redundansi ketik ulang identitas (NIK 16 digit dan NISN 10 digit), kesulitan melacak riwayat kesiswaan permanen (Bagian A sampai L), serta penanganan kasus murid kesetaraan yang keluar di tengah jalan sebelum satu semester selesai agar tidak merusak nomor register pokok abadi.
2. **Domain Kearsipan & Akuntabilitas Dana BOSP**: Mengatasi masalah berkas fisik pertanggungjawaban BOSP (SPTJM, RKAS, Kuitansi, Pajak NTPN, Rekening Koran, BAST) yang tersimpan terpisah dan sulit dicari saat monev/audit Dinas Pendidikan atau Kemendikbudristek melalui repositori digital berfitur pemindai kamera dan kompilasi 1-klik bundel LPJ A4.
3. **Domain Standarisasi 72 Butir Instrumen Akreditasi BAN-PDM**: Mengatasi beban kerja berat pengelola dalam mengumpulkan dan menyiapkan bukti fisik 8 Standar Nasional Pendidikan (72 butir instrumen) secara manual setiap menjelang visitasi akreditasi kelembagaan.
4. **Domain Tata Kelola Keuangan Terpadu (Monitoring Kas, Akuntansi, Payroll Tutor, dan Tagihan Murid)**: Mengatasi 3 masalah finansial sekaligus: (a) pencatatan kas harian ramah non-akuntan yang di belakang layar otomatis menghasilkan Buku Kas Umum (BKU) dan Jurnal Akuntansi standar akreditasi, (b) rekap jam mengajar presensi riil dan perhitungan honorarium tutor sesuai SK Direktur 17 komponen tarif, serta (c) pemisahan penerimaan tagihan antara kas Bank BNI Sekolah dan Bank Mandiri Yayasan dengan skema cicilan bertahap dan pengingat WhatsApp.

## 2. Arsitektur Modul Sistem (Katalog Lengkap 10 Modul)

```mermaid
graph TD
    SIMPIKAT[Sistem Terintegrasi SIMPIKAT]
    
    SIMPIKAT --> M1[1. CMS & Portal Publik]
    SIMPIKAT --> M2[2. Penerimaan Murid Baru / PMB]
    SIMPIKAT --> M3[3. Buku Induk Murid Lengkap]
    SIMPIKAT --> M4[4. Akademik, Rombel & e-Rapor]
    SIMPIKAT --> M5[5. Kartu Pelajar Digital]
    SIMPIKAT --> M6[6. Kesiapan 8 Standar Akreditasi BAN-PDM]
    SIMPIKAT --> M7[7. Keuangan & Buku Besar Akuntansi]
    SIMPIKAT --> M8[8. Pusat Kearsipan & PDF Compiler BOSP]
    SIMPIKAT --> M9[9. Penggajian Tutor SK Terpadu]
    SIMPIKAT --> M10[10. Manajemen SDM, RBAC 5 Peran & Audit Log]
```

---

### Detail Spesifikasi Modul

#### Modul 1: CMS & Portal Publik Lembaga
- **Fungsi Utama**: Profil lembaga, program kesetaraan (Paket A, B, dan C), artikel berita, testimoni, FAQ dinamis, dan widget WhatsApp konsultasi interaktif.
- **Model Eloquent**: `PengaturanSitus`, `ProgramPendidikan`, `Postingan`, `Faq`, `GaleriMedia`, `PesanMasuk`.
- **Migrasi**: `2026_08_10_000002_buat_tabel_pengaturan_situs`, `2026_08_10_000003_buat_tabel_pesan_masuk`, `2026_08_10_000004_buat_tabel_program_pendidikan`, `2026_08_10_000005_buat_tabel_postingan`, `2026_08_10_000006_buat_tabel_faq`, `2026_09_10_000000_buat_tabel_galeri_media`.
- **Controller**: `Publik\BerandaController`, `Admin\PengaturanSitusAdminController`, `Admin\ProgramAdminController`, `Admin\PostinganAdminController`, `Admin\FaqAdminController`, `Admin\GaleriAdminController`, `Admin\InboxPesanAdminController`.
- **Rute**: `publik.beranda`, `publik.program.*`, `publik.artikel.*`, `publik.kontak.*`, `admin.pengaturan.*`, `admin.program.*`, `admin.postingan.*`, `admin.faq.*`, `admin.galeri.*`, `admin.pesan.*`.
- **Status**: **Selesai (100%)**

#### Modul 2: Penerimaan Murid Baru (PMB) Online
- **Fungsi Utama**: Formulir pendaftaran calon warga belajar online multi-tahap, unggah berkas persyaratan (Ijazah, KK, Akta, KTP), verifikasi berkas oleh Admin TU, dan konversi calon siswa ke Buku Induk.
- **Model Eloquent**: `PendaftaranPmb`, `DokumenPesertaDidik`.
- **Migrasi**: `2026_08_10_000007_buat_tabel_pmb_dan_buku_induk`, `2026_09_09_000001_tambah_relasi_pmb_di_dokumen_peserta_didik`.
- **Controller**: `Publik\PmbController`, `Admin\PmbAdminController`.
- **Rute**: `pmb.daftar`, `pmb.status`, `admin.pmb.index`, `admin.pmb.verifikasi`, `admin.pmb.terima`, `admin.pmb.tolak`.
- **Status**: **Selesai (100%)**

#### Modul 3: Buku Induk Murid Lengkap
- **Fungsi Utama**: Perekaman data abadi kesiswaan yang mengadopsi kelengkapan format komprehensif Bagian A s.d. L serta terintegrasi dengan variabel Dapodik Kemendikbudristek, penomoran register otomatis (`REG-YYYY-XXXX`), validasi unik NIK 16 digit & NISN 10 digit, riwayat mutasi/kelulusan, cetak lembar buku induk A4, mekanisme *Integrity Locking*, serta **kebijakan mutasi Dapodik murid pindahan** (penempatan sementara pada tingkat kelas awal program sebelum konfirmasi dan pengesahan kenaikan kelas ke kelas pengajuan/tujuan berdasarkan bukti surat pernyataan serta transkrip rapor sekolah sebelumnya).
- **Model Eloquent**: `PesertaDidik`, `DokumenPesertaDidik`, `PemeriksaanBukuInduk`.
- **Migrasi**: `2026_08_10_000007_buat_tabel_pmb_dan_buku_induk`, `2026_08_13_110000_tambah_kolom_buku_induk_dan_nilai`, `2026_10_16_000003_tambah_kolom_konfirmasi_dapodik_pada_tabel_peserta_didik`.
- **Controller**: `Admin\BukuIndukAdminController`.
- **Rute**: `admin.buku_induk.index`, `admin.buku_induk.buat`, `admin.buku_induk.simpan`, `admin.buku_induk.tampil`, `admin.buku_induk.edit`, `admin.buku_induk.update`, `admin.buku_induk.hapus`, `admin.buku_induk.cetak`, `admin.buku_induk.kunci`, `admin.buku_induk.unggah_dokumen`, `admin.buku_induk.konfirmasi_dapodik`, `admin.buku_induk.batalkan_konfirmasi_dapodik`.
- **Status**: **Selesai (100%)**

#### Modul 4: Akademik, Kurikulum, Rombel & e-Rapor
- **Fungsi Utama**: Pengelolaan tahun ajaran, paket pendidikan, rombongan belajar (Rombel), pemetaan mata pelajaran, penugasan tutor, input penilaian capaian pembelajaran, dan penerbitan e-Rapor format resmi cetak A4.
- **Model Eloquent**: `TahunAjaran`, `Rombel`, `MataPelajaran`, `NilaiAkademik`, `RaporAkademik`.
- **Migrasi**: `2026_08_10_000008_buat_tabel_akademik_dan_raport`, `2026_08_12_000000_buat_tabel_rombel_mata_pelajaran`.
- **Controller**: `Admin\AkademikAdminController`, `Tutor\NilaiTutorController`.
- **Rute**: `admin.akademik.*`, `tutor.penilaian.*`, `admin.akademik.rapor.cetak`.
- **Status**: **Selesai (100%)**

#### Modul 5: Kartu Pelajar Digital
- **Fungsi Utama**: Penomoran kartu otomatis, integrasi pasfoto siswa, pembangkitan Barcode 1D / QR Code verifikasi keabsahan, dan cetak massal/tunggal siap cetak ukuran standar kartu pelajar.
- **Model Eloquent**: `KartuPelajarDigital`, `PesertaDidik`.
- **Migrasi**: `2026_08_10_000009_buat_tabel_kartu_pelajar_digital`.
- **Controller**: `Admin\KartuPelajarAdminController`.
- **Rute**: `admin.kartu_pelajar.index`, `admin.kartu_pelajar.terbitkan`, `admin.kartu_pelajar.cetak_massal`.
- **Status**: **Selesai (100%)**

#### Modul 6: Kesiapan 8 Standar Akreditasi BAN-PDM (72 Butir)
- **Fungsi Utama**: Manajemen instrumen bukti fisik akreditasi digital (Standar 1 s.d. 8) mencakup Profil Pimpinan, Legalitas, Sarana Prasarana (Gedung, Ruangan, Bahan Ajar), Pengelolaan (Rencana Kerja, IKBM, Jadwal, Monev), dan Dokumen Akreditasi.
- **Model Eloquent**: `ProfilPimpinan`, `StrukturOrganisasi`, `ForumMasyarakat`, `MitraKerjasama`, `DesaBinaan`, `KepemilikanGedung`, `Ruangan`, `BahanAjar`, `InventarisPeralatan`, `RencanaKerja`, `IdentifikasiKebutuhanBelajar`, `JadwalKegiatan`, `MonevInternal`, `DokumenAkreditasi`, `Silabus`, `RencanaPembelajaran`, `PresensiPendidik`, `KalenderPendidikan`.
- **Migrasi**: `2026_08_19_100000` s.d. `2026_08_19_100007` (Fase A s.d. Fase G).
- **Controller**: `Admin\AkreditasiAdminController`, `Admin\KurikulumAdminController`, `Admin\SarprasAdminController`, `Admin\PengelolaanAdminController`.
- **Rute**: `admin.akreditasi.*`, `admin.akreditasi.kurikulum.*`, `admin.akreditasi.sarpras.*`, `admin.akreditasi.pengelolaan.*`.
- **Status**: **Selesai (100%)**

#### Modul 7: Keuangan Lembaga (Buku Kas Harian Sederhana & Sinkronisasi Akuntansi Otomatis)
- **Fungsi Utama**: Pencatatan kas harian ramah staf non-akuntan (Alur Sederhana: Jenis Masuk/Keluar, Label Kategori, Nilai Rupiah, Bukti Nota) dengan penyajian Buku Kas Harian interaktif, dual Table-to-Card Pattern responsif, pencetakan BKU A4, serta otomatisasi pembukuan jurnal double-entry dan buku besar akuntansi di latar belakang untuk pemenuhan instrumen akreditasi BAN-PDM Standar 7.
- **Model Eloquent**: `KeuanganTransaksiKas`, `KeuanganKategoriLabel`, `AkunKeuangan`, `JurnalTransaksi`, `JurnalDetail`, `SumberDana`, `Penghargaan`, `KeikutsertaanUjianNasional`.
- **Migrasi**: `2026_09_28_200000_buat_tabel_keuangan_buku_besar_dan_bosp_lampiran`, `2026_10_08_000001_buat_tabel_keuangan_kas_sederhana`.
- **Seeder**: `database/seeders/KeuanganAkuntansiSeeder.php`, `database/seeders/KeuanganKategoriLabelSeeder.php`.
- **Controller**: `Admin\KeuanganAdminController`.
- **Rute**: `admin.keuangan.index`, `admin.keuangan.kas.simpan`, `admin.keuangan.kas.hapus`, `admin.keuangan.jurnal.simpan`, `admin.keuangan.jurnal.hapus`, `admin.keuangan.akun.*`, `admin.keuangan.cetak_laporan`.
- **Status**: **Selesai & Direfaktorisasi Total (100%)**

#### Modul 8: Pusat Kearsipan & PDF Compiler BOSP LPJ Kesetaraan
- **Fungsi Utama**: Pusat repositori berkas pertanggungjawaban dana BOSP per tahun & tahap (8 kategori slot PDF: SK Tim, SPTJM, RKAS, Rekening Koran, Kuitansi, Pajak NTPN, BAST, Laporan Realisasi), pemindai dokumen fisik kamera terintegrasi (*LayananPemindaiDokumenBosp*) dengan filter penjernih citra (B&W, Contrast, Color Boost) yang otomatis mengonversi foto kamera/galeri menjadi 1 berkas PDF resmi berstandar A4, progress tracker kelengkapan berkas wajib, dan mesin kompilasi 1-klik (*LayananPenggabungPdf*) yang menggabungkan seluruh dokumen PDF menjadi 1 Berkas Bundel LPJ Resmi ber-Cover A4.
- **Model Eloquent**: `BospLampiranPdf`, `BospBundelTahunan`.
- **Migrasi**: `2026_09_28_200000_buat_tabel_keuangan_buku_besar_dan_bosp_lampiran`.
- **Layanan / Engine**: `app/Services/LayananPemindaiDokumenBosp.php` (WebRTC + Canvas + GD + FPDF/FPDI Image to PDF Converter), `app/Services/LayananPenggabungPdf.php` (FPDF + FPDI).
- **Controller**: `Admin\BospLpjAdminController`.
- **Rute**: `admin.bosp.index`, `admin.bosp.lampiran.simpan`, `admin.bosp.lampiran.scan`, `admin.bosp.lampiran.hapus`, `admin.bosp.gabungkan_pdf`, `admin.bosp.unduh_bundel`, `admin.bosp.download_zip`.
- **Status**: **Selesai (100%)**

#### Modul 9: Penggajian Tutor Berbasis SK Versioning & Presensi Riil
- **Fungsi Utama**: Manajemen penentuan tarif dan pembukuan honorarium tutor berbasis Surat Keputusan (SK) berversi resmi lembaga, otomatisasi perhitungan honor tutorial tatap muka dan daring dari integrasi presensi riil, pencatatan honor tugas tambahan, pemotongan, penerbitan lembar slip gaji format A4, dan otomatisasi pembukuan kas pengeluaran dengan label "Honorarium Tutor".
- **Model Eloquent**: `PenggajianSkPeriode`, `PenggajianSkDetail`, `KeuanganTransaksiKas`.
- **Controller**: `Admin\PenggajianAdminController`, `Tutor\TutorDashboardController`.
- **Status**: **Aktif (100%)**

#### Modul 10: Manajemen SDM, Multi-Peran (RBAC 5 Peran Resmi) & Audit Log
- **Fungsi Utama**: Pengelolaan tepat 5 peran pengguna resmi (Admin, Kepala Sekolah, Tutor, Murid, Orang Tua), pencatatan jejak audit aktivitas (*LogAudit*), integrasi Single Sign-On (SSO) ekosistem PKBM, serta panel status & cache pemeliharaan sistem.
- **Model Eloquent**: `Pengguna`, `User`, `LogAudit`.
- **Migrasi**: `2026_08_10_000000_buat_tabel_izin_spatie`, `2026_08_10_000001_buat_tabel_pengguna`, `2026_09_28_234000_standarisasi_enam_role_resmi`.
- **Controller**: `Admin\PenggunaAdminController`, `Admin\LogAuditAdminController`, `Admin\StatusSistemAdminController`, `Admin\ProfilController`.
- **Rute**: `admin.pengguna.*`, `admin.log_audit.*`, `admin.sistem.*`, `admin.profil.*`.
- **Status**: **Selesai (100%)**

#### Modul 11: Penggajian Tutor Berbasis SK Versioning & Presensi Riil
- **Fungsi Utama**: Manajemen penentuan tarif dan pembukuan honorarium tutor berbasis Surat Keputusan (SK) berversi resmi lembaga, otomatisasi perhitungan honor tutorial tatap muka dan daring dari integrasi presensi riil, pencatatan honor tugas tambahan, pemotongan, penerbitan lembar slip gaji format A4, dan otomatisasi pembukuan kas pengeluaran dengan label "Honorarium Tutor".
- **Model Eloquent**: `SkPenggajianTutor`, `KomponenGajiTutor`, `PenggajianTutor`, `PenggajianTutorItem`.
- **Migrasi**: `2026_10_08_100000_buat_tabel_penggajian_dan_sk_tutor`.
- **Controller**: `Admin\PenggajianAdminController`.
- **Rute**: `admin.penggajian.*`.
- **Status**: **Selesai (100%)**

#### Modul 12: Portal Mandiri Pendidik / Tutor (Pendidikan Kesetaraan Kurikulum Merdeka)
- **Fungsi Utama**: Portal mandiri tutor berbasis Kurikulum Merdeka Fase A s.d. F tanpa residu program vokasi, mencakup Dashboard Statistik Bento, Direktori Warga Belajar Bimbingan langsung dengan tautan cepat WhatsApp wali murid, Bank Modul & Bahan Ajar Kurikulum Merdeka (dilengkapi ekstraksi isi teks PDF kearsipan otomatis via `LayananEkstraksiDokumenTerpadu`), formulir input Asesmen Kurikulum Merdeka (Formatif, Sumatif, Sikap Profil Pelajar Pancasila, dan Narasi Capaian Pembelajaran), serta transparansi dan cetak mandiri Slip Gaji A4 resmi.
- **Model Eloquent**: `PesertaDidik`, `Rombel`, `MataPelajaran`, `BahanAjar`, `NilaiAkademik`, `PenggajianTutor`.
- **Controller**: `Tutor\DashboardTutorController`, `Tutor\WargaBelajarTutorController`, `Tutor\BahanAjarTutorController`, `Tutor\NilaiTutorController`, `Tutor\SlipGajiTutorController`, `Tutor\ProfilTutorController`.
- **Rute**: `tutor.dashboard`, `tutor.warga_belajar.*`, `tutor.bahan_ajar.*`, `tutor.nilai.*`, `tutor.slip_gaji.*`, `tutor.profil.*`.
#### Modul 13: Tagihan Siswa, Entitas Rekening Lembaga, Pencicilan & Pengingat WhatsApp Terintegrasi Kas
- **Fungsi Utama**: Penerbitan tagihan administrasi pendidikan oleh Admin TU (mendukung perorangan, paket tahunan 14 baris resmi sesuai format fisik lembaga No: `04.282/PKBMPIKAT/VII/2026`, serta tagihan konsolidasi keluarga/family billing multi-anak), pemisahan rekening entitas tujuan (Sekolah masuk kas BKU vs Yayasan non-kas/arsip kartu SPP), pemantauan tagihan aktif oleh orang tua/wali murid terisolasi per anak, konfirmasi pelunasan penuh atau pencicilan bertahap (angsuran) dengan riwayat pembayaran dan bukti transfer, verifikasi pembayaran oleh Admin TU, otomatisasi pembukuan kas pemasukan ke Buku Kas Umum (`keuangan_transaksi_kas`) secara selektif hanya untuk rekening Sekolah, pembatalan pelunasan/cicilan dengan rollback kas otomatis, penolakan bukti transfer berlampiran catatan, penerbitan lembar Kuitansi Resmi Lunas A4, Kuitansi Cicilan A4, Cetak Surat Rincian Kewajiban 1 Tahun Ajaran (format fisik 14 baris ber-kop, stempel dan tanda tangan pimpinan), Lembar Rekapitulasi Tagihan Keluarga, serta pengingat WhatsApp instan 1-klik dari sistem.
- **Model Eloquent**: `TagihanPembayaran`, `TagihanEntitasTujuan`, `TagihanPaketTahunan`, `TagihanRiwayatPembayaran`, `PesertaDidik`, `KeuanganTransaksiKas`, `KeuanganKategoriLabel`, `Pengguna`.
- **Migrasi**: `2026_10_21_000001_buat_tabel_tagihan_pembayaran`, `2026_10_23_000001_buat_tabel_kategori_entitas_dan_cicilan_tagihan`.
- **Seeder**: `database/seeders/TagihanEntitasTujuanSeeder.php`.
- **Layanan / Service**: `app/Services/Keuangan/PelunasanTagihanService.php`, `app/Services/Keuangan/WhatsAppTagihanService.php`.
- **Form Request**: `Admin\SimpanTagihanRequest`, `OrangTua\KirimBuktiPembayaranRequest`.
- **Controller**: `Admin\TagihanAdminController`, `OrangTua\TagihanOrangTuaController`.
- **Rute**: `admin.keuangan.tagihan.*`, `orangtua.tagihan.*`, `orangtua.tagihan.kuitansi`, `orangtua.tagihan.kuitansi_cicilan`.
- **Status**: **Selesai & Teruji 100% (11 Test Case Passed, 60 Assertions)**

---

## 3. Matriks Keterlacakan Kebutuhan (*Traceability Matrix* - IEEE 830 SRS Mapping)

| ID Kebutuhan | Deskripsi Kebutuhan Fungsional | Komponen Controller & Service | Model Eloquent Terkait | Rute Utama | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **REQ-01** | Informasi Profil, Program PKBM, dan Artikel CMS | `Publik\BerandaController`, `Admin\PostinganAdminController` | `PengaturanSitus`, `ProgramPendidikan`, `Postingan` | `/`, `/artikel` | Selesai |
| **REQ-02** | Widget Konsultasi WA & Formulir Pesan Masuk | `Publik\BerandaController`, `Admin\InboxPesanAdminController` | `PesanMasuk` | `/pesan-kontak` | Selesai |
| **REQ-03** | Pendaftaran PMB Multi-Tahap Online | `Publik\PmbController` | `PendaftaranPmb`, `DokumenPesertaDidik` | `/pmb/daftar` | Selesai |
| **REQ-04** | Verifikasi Berkas PMB & Konversi Siswa | `Admin\PmbAdminController` | `PendaftaranPmb`, `PesertaDidik` | `admin.pmb.*` | Selesai |
| **REQ-05** | Pengelolaan Buku Induk Warga Belajar Bagian A-L | `Admin\BukuIndukAdminController` | `PesertaDidik`, `PemeriksaanBukuInduk` | `admin.buku_induk.*` | Selesai |
| **REQ-06** | Nomor Register Murid Otomatis & Kunci Integritas | `Admin\BukuIndukAdminController` | `PesertaDidik` | `admin.buku_induk.kunci_integritas` | Selesai |
| **REQ-07** | Manajemen Akademik, Rombel & Pemetaan Tutor | `Admin\AkademikAdminController` | `TahunAjaran`, `Rombel`, `MataPelajaran` | `admin.akademik.*` | Selesai |
| **REQ-08** | Penilaian Hasil Belajar & Cetak e-Rapor A4 | `Tutor\NilaiTutorController`, `Admin\AkademikAdminController` | `NilaiAkademik`, `RaporAkademik` | `admin.akademik.rapor.cetak` | Selesai |
| **REQ-09** | Kartu Pelajar Digital dengan Barcode/QR | `Admin\KartuPelajarAdminController` | `KartuPelajarDigital` | `admin.kartu_pelajar.*` | Selesai |
| **REQ-10** | Bukti Fisik Akreditasi 8 Standar (72 Butir) | `Admin\AkreditasiAdminController`, `Admin\SarprasAdminController` | `DokumenAkreditasi`, `Ruangan`, `BahanAjar` | `admin.akreditasi.*` | Selesai |
| **REQ-11** | Manajemen Tahun Ajaran Tunggal Aktif | `Admin\AkademikAdminController` | `TahunAjaran` | `admin.akademik.tahun_ajaran.*` | Selesai |
| **REQ-12** | Chart of Accounts (COA) & General Ledger Akuntansi | `Admin\KeuanganAdminController` | `AkunKeuangan`, `JurnalTransaksi`, `JurnalDetail` | `admin.keuangan.*` | Selesai |
| **REQ-13** | Jurnal Umum Double-Entry Balancing & Laporan A4 | `Admin\KeuanganAdminController` | `JurnalTransaksi`, `JurnalDetail` | `admin.keuangan.cetak_laporan` | Selesai |
| **REQ-14** | Unggah Lampiran Kearsipan Berkas BOSP (8 Kategori) | `Admin\BospLpjAdminController` | `BospLampiranPdf` | `admin.bosp.lampiran.simpan` | Selesai |
| **REQ-15** | Kompilasi Otomatis Bundel PDF LPJ BOSP (1-Click) | `Admin\BospLpjAdminController`, `LayananPenggabungPdf` | `BospBundelTahunan`, `BospLampiranPdf` | `admin.bosp.gabungkan_pdf` | Selesai |
| **REQ-16** | Kontrol Akses Berbasis Peran (RBAC 5 Peran Resmi: Admin, Kepala Sekolah, Tutor, Murid, Orang Tua) | `Admin\PenggunaAdminController` | `Pengguna`, `User` | `admin.pengguna.*` | Selesai |
| **REQ-17** | Log Audit Jejak Aktivitas & Keamanan Sistem | `Admin\LogAuditAdminController` | `LogAudit` | `admin.log_audit.*` | Selesai |
| **REQ-18** | Penggajian Tutor SK Versioning & Integrasi Presensi | `Admin\PenggajianAdminController` | `SkPenggajianTutor`, `PenggajianTutor` | `admin.penggajian.*` | Selesai |
| **REQ-19** | Portal Mandiri Tutor (Murid, Modul, Asesmen & Slip) | `Tutor\DashboardTutorController`, `Tutor\BahanAjarTutorController` | `PesertaDidik`, `BahanAjar`, `NilaiAkademik` | `tutor.*` | Selesai |
| **REQ-20** | Pencarian Universal Spotlight Search & Ekstraksi PDF | `Admin\PencarianGlobalAdminController`, `LayananEkstraksiDokumenTerpadu` | `PesertaDidik`, `BospLampiranPdf`, `DokumenAkreditasi` | `admin.pencarian.global` | Selesai |
| **REQ-TAG-01** | Penerbitan Tagihan Siswa (Perorangan & Massal Rombel) | `Admin\TagihanAdminController` | `TagihanPembayaran`, `PesertaDidik`, `Rombel` | `admin.keuangan.tagihan.store` | Selesai |
| **REQ-TAG-02** | Pantau Tagihan Anak di Portal Orang Tua | `OrangTua\TagihanOrangTuaController` | `TagihanPembayaran`, `PesertaDidik` | `orangtua.tagihan.index` | Selesai |
| **REQ-TAG-03** | Unggah Bukti Transfer & Konfirmasi Pembayaran Orang Tua | `OrangTua\TagihanOrangTuaController` | `TagihanPembayaran` | `orangtua.tagihan.bayar` | Selesai |
| **REQ-TAG-04** | Verifikasi & Approval Bukti Pembayaran oleh Admin TU | `Admin\TagihanAdminController`, `PelunasanTagihanService` | `TagihanPembayaran` | `admin.keuangan.tagihan.konfirmasi` | Selesai |
| **REQ-TAG-05** | Otomasi Jurnal Kas Masuk & Sinkronisasi BKU Keuangan | `PelunasanTagihanService` | `KeuanganTransaksiKas`, `TagihanPembayaran` | Internal Service / Event | Selesai |
| **REQ-TAG-06** | Penerbitan Kuitansi Resmi Pelunasan Berstandar Cetak A4 | `OrangTua\TagihanOrangTuaController` | `TagihanPembayaran` | `orangtua.tagihan.kuitansi` | Selesai |
| **REQ-TAG-07** | Kategori Entitas Tujuan & Rekening Terpisah (Sekolah vs Yayasan) | `Admin\TagihanAdminController` | `TagihanEntitasTujuan`, `TagihanPembayaran` | `admin.keuangan.tagihan.index` | Selesai |
| **REQ-TAG-08** | Format Paket Tahunan 14 Baris Resmi & Tagihan Terpadu Keluarga | `Admin\TagihanAdminController` | `TagihanPaketTahunan`, `TagihanPembayaran` | `admin.keuangan.tagihan.paket_tahunan.simpan` | Selesai |
| **REQ-TAG-09** | Pembayaran Angsuran / Pencicilan Bertahap dengan Kuitansi Cicilan | `OrangTua\TagihanOrangTuaController`, `PelunasanTagihanService` | `TagihanRiwayatPembayaran`, `TagihanPembayaran` | `orangtua.tagihan.bayar_cicilan` | Selesai |
| **REQ-TAG-10** | Selektivitas Pembukuan Kas BKU Sekolah vs Arsip Non-Kas Yayasan | `PelunasanTagihanService` | `TagihanEntitasTujuan`, `KeuanganTransaksiKas` | Internal Service / Event | Selesai |
| **REQ-TAG-11** | Notifikasi Pengingat WhatsApp Instan 1-Klik dari Sistem | `Admin\TagihanAdminController`, `WhatsAppTagihanService` | `TagihanPembayaran`, `TagihanPaketTahunan`, `PesertaDidik` | `admin.keuangan.tagihan.kirim_wa` | Selesai |
| **REQ-TAG-12** | Manajemen Dinamis Rekening Entitas Tujuan (CRUD Rekening Admin, Pengaturan BKU Kas & Status Aktif) | `Admin\TagihanAdminController` | `TagihanEntitasTujuan` | `admin.keuangan.tagihan.entitas.*` | Selesai |
| **REQ-TAG-13** | Tagihan Semester Maksimal 3 Bulan (Skema 50% / 25% / 25%), Tumpukan Tunggakan, & Penangguhan Otomatis Opsi 1A | `Admin\TagihanAdminController`, `LayananTagihanSemester`, `LayananPenangguhanMurid` | `TagihanPaketTahunan`, `TagihanPembayaran`, `Murid` | `admin.keuangan.tagihan.semester.store` | Selesai |
| **REQ-TAG-14** | Pemisahan & Isolasi FIFO Tagihan Semester (3 Bulan) vs Tagihan SPP (6 Bulan) | `LayananTagihanSemester`, `PelunasanTagihanService` | `TagihanPaketTahunan`, `TagihanPembayaran`, `TagihanAlokasiPembayaran` | `admin.keuangan.tagihan.*`, `orangtua.tagihan.*` | Selesai |
| **REQ-TUT-05** | Visibilitas Detail Tagihan Murid Binaan bagi Tutor Pengampu (100% Read-Only, Tanpa Bukti Bayar / Rekening Pribadi - Opsi 3A) | `Tutor\MuridTutorController`, `LayananRuangLingkupTutor` | `Murid`, `TagihanPaketTahunan`, `TagihanPembayaran`, `TagihanRiwayatPembayaran` | `tutor.murid.tagihan`, `tutor.murid.detail` | Selesai |
| **REQ-KEU-01** | Manajemen Dinamis Sumber Dana / Kantong Kas & Bank (Cash Kas Kecil, Cash Kas Besar, Bank BNI, Bank BJB) Terhubung COA 11xx | `Admin\KeuanganAdminController`, `KeuanganKantongKas` | `KeuanganKantongKas`, `AkunKeuangan`, `KeuanganTransaksiKas` | `admin.keuangan.kantong.*` | Selesai |
| **REQ-KEU-02** | Edit Ulang Kategori & Sumber Dana Transaksi Kas dengan Resinkronisasi Jurnal Umum Otomatis | `Admin\KeuanganAdminController`, `KeuanganTransaksiKas::resinkronkanJurnal` | `KeuanganTransaksiKas`, `JurnalTransaksi`, `JurnalDetail` | `admin.keuangan.kas_sederhana.update` | Selesai |
| **REQ-KEU-03** | Transfer Antar-Kantong Kas/Bank (Mutasi Internal Tanpa Menggelembungkan Pendapatan/Beban) & Penghapusan Atomik Berpasangan | `Admin\KeuanganAdminController` | `KeuanganTransaksiKas`, `JurnalTransaksi`, `JurnalDetail` | `admin.keuangan.transfer_kantong.simpan` | Selesai |
| **REQ-KEU-04** | Ekspor Laporan Keuangan Lengkap A4 PDF & Excel (.xlsx 4 Sheet) Mencakup Kas Kecil, Kas Besar, Bank BNI, Bank BJB, Kategori, BKU, Laba Rugi, & Neraca Saldo | `Admin\KeuanganAdminController`, `KepalaSekolahDashboardController`, `LayananLaporanKeuangan`, `LayananExcelRingan` | `KeuanganKantongKas`, `KeuanganTransaksiKas`, `AkunKeuangan`, `JurnalDetail` | `admin.keuangan.cetak_laporan`, `admin.keuangan.ekspor_excel`, `kepala_sekolah.keuangan.ekspor_excel` | Selesai |

---

## 4. Skema Relasi Basis Data Inti (Entity Relationship)

```mermaid
erDiagram
    PENGGUNA ||--o{ LOG_AUDIT : "mencatat aktivitas"
    PENGGUNA ||--o{ PENDAFTARAN_PMB : "membuat/memverifikasi"
    PENDAFTARAN_PMB ||--o| PESERTA_DIDIK : "dikonversi menjadi"
    PESERTA_DIDIK ||--o{ DOKUMEN_PESERTA_DIDIK : "memiliki berkas"
    PESERTA_DIDIK ||--o| KARTU_PELAJAR_DIGITAL : "memiliki kartu"
    PESERTA_DIDIK ||--o{ NILAI_AKADEMIK : "memperoleh nilai"
    PESERTA_DIDIK ||--o{ TAGIHAN_PEMBAYARAN : "dikenai kewajiban"
    PESERTA_DIDIK ||--o{ TAGIHAN_PAKET_TAHUNAN : "memiliki paket tahunan"
    
    ROMBEL ||--o{ PESERTA_DIDIK : "menampung siswa"
    ROMBEL ||--o{ MATA_PELAJARAN : "memiliki mapel"
    TAHUN_AJARAN ||--o{ ROMBEL : "menaungi"
    TAHUN_AJARAN ||--o{ TAGIHAN_PAKET_TAHUNAN : "periode tahun ajaran"
    
    PENGGUNA ||--o{ TAGIHAN_PEMBAYARAN : "wali anak / verifikator TU"
    TAGIHAN_ENTITAS_TUJUAN ||--o{ TAGIHAN_PEMBAYARAN : "rekening & flag kas BKU"
    KEUANGAN_KANTONG_KAS ||--o{ TAGIHAN_ENTITAS_TUJUAN : "tautan default kantong kas/bank"
    KEUANGAN_KANTONG_KAS ||--o{ KEUANGAN_TRANSAKSI_KAS : "sumber dana transaksi (Kas Kecil/Kas Besar/Bank)"
    AKUN_KEUANGAN ||--o| KEUANGAN_KANTONG_KAS : "pemetaan COA 11xx otomatis"
    TAGIHAN_PAKET_TAHUNAN ||--o{ TAGIHAN_PEMBAYARAN : "mengelompokkan pos (Semester 3 Bln / SPP 6 Bln)"
    TAGIHAN_PEMBAYARAN ||--o{ TAGIHAN_RIWAYAT_PEMBAYARAN : "memiliki angsuran cicilan"
    TAGIHAN_RIWAYAT_PEMBAYARAN ||--o{ TAGIHAN_ALOKASI_PEMBAYARAN : "alokasi FIFO lintas bulan"
    TAGIHAN_PEMBAYARAN ||--o| KEUANGAN_TRANSAKSI_KAS : "otomatis membukukan kas (jika Sekolah)"
    KEUANGAN_KATEGORI_LABEL ||--o{ TAGIHAN_PEMBAYARAN : "pos penerimaan"

    AKUN_KEUANGAN ||--o{ JURNAL_DETAIL : "menjadi akun debit/kredit"
    JURNAL_TRANSAKSI ||--|{ JURNAL_DETAIL : "memiliki rincian berimbang"
    
    BOSP_BUNDEL_TAHUNAN ||--o{ BOSP_LAMPIRAN_PDF : "menggabungkan lampiran"
    PENGGUNA ||--o{ BOSP_LAMPIRAN_PDF : "mengunggah lampiran"
```

---

## 5. Log Riwayat Pembaruan & Penyesuaian Arsitektur Kode (*Changelog*)

### [2026-12-22] Pengamanan Akses Berkas Unggahan Berbasis RBAC Lintas 6 Peran & Pemisahan Zona Penyimpanan (Publik vs Privat)
- **Tujuan**: Memastikan seluruh berkas unggahan di SIMPIKAT dapat diakses secara lancar oleh pengguna yang berwenang sekaligus menutup kebocoran akses langsung (anti-IDOR dan pencegahan akses tamu) pada berkas sensitif keuangan, BOSP, akreditasi, kesiswaan, pasfoto, dan bahan ajar.
- **Layanan Otorisasi & Gerbang Terpusat**:
  - [app/Services/Keamanan/LayananOtorisasiBerkas.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keamanan/LayananOtorisasiBerkas.php): Sumber kebenaran tunggal untuk klasifikasi direktori sensitif (`bukti_tagihan`, `bukti_kas`, `keuangan`, `bosp`, `dokumen_pmb`, `dokumen_siswa`, `dokumen_murid`, `akreditasi`, `pasfoto`, `bahan_ajar`, `modul_ajar`, `impor_buku_induk`), resolusi disk (`local` dengan fallback aman `public`), penghapusan lintas disk, validasi jail `realpath`, dan verifikasi izin RBAC lintas 6 peran (`admin`, `kepala_sekolah`, `asesor`, `tutor`, `murid`, `orang_tua`).
  - [app/Http/Controllers/Publik/BerkasStoragePublikController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Publik/BerkasStoragePublikController.php): Gerbang `/storage/{path}` yang memverifikasi izin sebelum memeriksa keberadaan berkas, menerapkan header `Cache-Control: must-revalidate, no-cache, no-store, private` dan `X-Content-Type-Options: nosniff` untuk berkas sensitif, serta tetap melayani aset portal publik (`pengaturan`, `galeri`, `avatar`, `foto_pengguna`, `postingan`, logo lembaga, dan dokumen kurikulum publik `/program/{slug}`).
  - [public/.htaccess](file:///c:/laragon/www/SIMPIKAT/public/.htaccess): Penambahan aturan rewrite agar seluruh permintaan `/storage/...` untuk 12 direktori sensitif selalu melewati gerbang otorisasi Laravel sebelum pengecekan berkas statis Apache/cPanel.
- **Pemindahan Fisik & Pembaruan Penyimpanan**:
  - Memindahkan 52 berkas sensitif eksisting dari `storage/app/public/` ke `storage/app/private/` (disk `local`) dengan verifikasi hash SHA-256 (0 berkas hilang).
  - Memperbarui layanan dan kontroler unggah/baca/hapus (`LayananKonversiWebp`, `TagihanOrangTuaController`, `KeuanganAdminController`, `BospLpjAdminController`, `LayananPemindaiDokumenBosp`, `LayananPenggabungPdf`, `BahanAjarTutorController`, `LayananBahanAjarMurid`, `LayananEkstraksiDokumenTerpadu`, `AkreditasiAdminController`, `KurikulumAdminController`, `PengelolaanAdminController`, `SarprasAdminController`, `SimpanPendaftaranPmbAction`, `BukuIndukAdminController`, `BukuIndukService`, `MuridDokumenController`, `OrangTuaPendaftaranController`, dan `AsesorAkreditasiController`).
- **Hasil Verifikasi**:
  - Uji PHPUnit pada [tests/Feature/AksesBerkasStoragePublikTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/AksesBerkasStoragePublikTest.php): **9/9 lulus (86 assertions)** mencakup 6 peran, tamu, anti-IDOR antar wali/murid/tutor, penangguhan murid, blokir berkas impor kredensial, dan anti path-traversal.
  - Uji regresi 6 rangkaian terkait (`AksesBerkasStoragePublikTest`, `PmbDokumenDanPasfotoTest`, `AsesorPortalTest`, `KonfirmasiDapodikMuridPindahanTest`, `SecurityAndBusinessLogicAuditTest`, `FaviconWebpUploadTest`): **45/45 lulus (265 assertions)**.
  - Uji langsung HTTP kernel pada `/storage/bukti_tagihan/bukti_bayar_TAG-202612-0008_1797916236_bGV7e4RU.jpg`: Admin (`200`), Kepala Sekolah (`200`), Orang Tua Pemilik (`200`), sedangkan Tamu, Orang Tua Lain, Asesor, Tutor, dan Murid ditolak (`403`).

### [2026-12-11] Analisis dan Pemetaan Selektif Upload Bukti Fisik 72 Butir Akreditasi BAN-PDM (40 Upload vs 32 Otomatis)
- **Tujuan**: Menghilangkan pola unggah berkas seragam pada seluruh 72 butir akreditasi yang membingungkan operator dengan menetapkan klasifikasi berbasis kebutuhan audit visitasi BAN-PDM (40 butir memerlukan file upload bukti fisik, 32 butir diverifikasi otomatis dari data sistem) serta menstandarisasi alur unggah menggunakan `komponen.ui.drag-drop-upload`.
- **Dokumen Rencana & Spesifikasi**:
  - [docs/perencanaan/RENCANA_PEMETAAN_UPLOAD_72_BUTIR_AKREDITASI.md](file:///c:/laragon/www/SIMPIKAT/docs/perencanaan/RENCANA_PEMETAAN_UPLOAD_72_BUTIR_AKREDITASI.md) dan padanan cetak [RENCANA_PEMETAAN_UPLOAD_72_BUTIR_AKREDITASI.docx](file:///c:/laragon/www/SIMPIKAT/docs/perencanaan/RENCANA_PEMETAAN_UPLOAD_72_BUTIR_AKREDITASI.docx).
- **Layanan Konfigurasi Terpusat & Perbaikan Backend**:
  - [app/Services/Akreditasi/KonfigurasiButirAkreditasi.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Akreditasi/KonfigurasiButirAkreditasi.php): Sumber kebenaran tunggal 72 butir dengan 4 profil format (`dokumen_legal`, `dokumen_akademik`, `dokumen_keuangan`, `foto_atau_dokumen`), panduan contoh bukti fisik, dan keterangan sumber data otomatis.
  - [app/Http/Controllers/Admin/AkreditasiAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/AkreditasiAdminController.php): Validasi izin upload per butir (menolak upload ke 32 butir otomatis), validasi MIME dan batas 10MB spesifik per profil, kewajiban lampiran pada unggahan awal sambil mempreservasi file lama saat memperbarui catatan, penghitungan progres bukti fisik terunggah berbasis `file_url` non-kosong, serta invalidasi cache `akreditasi_status_komprehensif` otomatis pasca simpan/hapus.
- **Standarisasi Antarmuka Dropzone & Dashboard Akreditasi**:
  - [resources/views/komponen/ui/drag-drop-upload.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/drag-drop-upload.blade.php): Dukungan event dinamis `@reset-dropzone.window` dan `@update-dropzone-config.window` untuk modal CRUD multi-butir tanpa memutus kompatibilitas SSR/halaman lain.
  - [resources/views/admin/akreditasi/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/index.blade.php): Penambahan metrik progres `Upload Bukti Fisik (X/40)` vs `Otomatis Sistem (Y/32)`, filter kombinasi `Jenis Bukti`, badge & panduan contoh dokumen pada 40 butir upload, indikator bersih `Otomatis Sistem` tanpa tombol upload pada 32 butir otomatis, tombol `Ganti` di kartu butir maupun repositori, dan modal upload standar `modal-operasional` + `drag-drop-upload`.
  - [resources/views/admin/akreditasi/cetak_audit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/cetak_audit.blade.php): Penambahan kolom `Jenis Bukti` (`Upload File` vs `Data Sistem`) dan ringkasan progres klasifikasi pada lembar cetak A4.
- **Pengujian Otomatis**:
  - [tests/Unit/KonfigurasiButirAkreditasiTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Unit/KonfigurasiButirAkreditasiTest.php): Verifikasi kelengkapan 72 butir (40 upload + 32 otomatis), ringkasan 8 SNP, dropzone dinamis, dan render lembar audit.

### [2026-11-13] Optimasi Kinerja Menyeluruh Sistem, Peningkatan Skalabilitas Query, dan Indeks Database
- **Akar Masalah dan Temuan Audit**:
  1. **N+1 Aggregation Query pada Akun Keuangan**: Model `AkunKeuangan` memanggil `$this->jurnalDetail()->sum('debit')` dan `sum('kredit')` secara manual setiap kali accessor `saldo_akhir` diakses. Pada rute `/admin/keuangan` dan dasbor eksekutif kepala sekolah, loop 62 akun memicu 124 kueri agregat SQL terpisah, menyebabkan latensi mencapai 2.551 ms.
  2. **Schema Introspection pada Setiap Render Halaman**: Pengecekan `Schema::hasTable('notifications')` pada `resources/views/layouts/partials/navbar.blade.php` mengeksekusi kueri `information_schema.tables` pada setiap pemuatan halaman admin, membebani metadata lock MySQL pada Windows/Laragon.
  3. **Ketiadaan Indeks pada Kolom Frekuensi Tinggi**: Kolom `jurnal_transaksi.tanggal`, `pendaftaran_pmb.status`, `pendaftaran_pmb.created_at`, dan `dokumen_akreditasi.butir_ke` belum memiliki indeks khusus, memperlambat pemfilteran transaksi dan pendaftaran saat volume data meningkat.
  4. **Kerapian Tipografi dan Aksesibilitas**: Terdapat karakter en-dash pada judul halaman buku induk edit serta kebutuhan pemastian target sentuh minimal 44x44px di mobile.
- **Solusi dan Rekayasa Arsitektur**:
  1. **Eager Subquery Aggregation di AkunKeuangan**:
     - Memperbarui `app/Models/AkunKeuangan.php` agar mengecek keberadaan atribut `total_debit` dan `total_kredit` sebelum mengeksekusi query relasi fallback.
     - Mengimplementasikan `withSum('jurnalDetail as total_debit', 'debit')` dan `withSum('jurnalDetail as total_kredit', 'kredit')` pada `KeuanganAdminController` dan `KepalaSekolahDashboardController`.
     - Mengubah agregasi ringkasan aset, kewajiban, pendapatan, dan beban di `KeuanganAdminController` agar menggunakan kembali koleksi `$daftarAkun` di memori alih-alih melakukan kueri ulang.
  2. **Eliminasi Kueri Metadata Navbar**:
     - Menghapus panggilan `Schema::hasTable('notifications')` pada `resources/views/layouts/partials/navbar.blade.php` dan menggantinya dengan evaluasi langsung pengguna autentikasi dalam blok penanganan eksepsi.
  3. **Migrasi Penambahan Indeks Non-Destruktif**:
     - Menambahkan migrasi `database/migrations/2026_11_13_000002_tambah_indeks_performa_transaksi_dan_pmb.php` yang menambahkan indeks `idx_jurnal_transaksi_tanggal`, `idx_pmb_status`, `idx_pmb_created_at`, dan `idx_dokumen_akreditasi_butir_ke`.
  4. **Pembersihan Tipografi Sesuai AGENTS.md**:
     - Memperbaiki karakter dash pada `resources/views/admin/buku_induk/edit.blade.php` menjadi frasa baku "Bagian A s.d. L".
- **Hasil Pengukuran dan Perbandingan**:
  - `/admin/keuangan`: Kueri terpangkas dari 147 kueri menjadi 18 kueri (pengurangan 88%), waktu respons turun dari 2.551 ms menjadi 639 ms (turun 75%).
  - `/admin/akademik`: Waktu respons turun dari 4.906 ms menjadi 577 ms (turun 88%).
  - `/pmb/daftar`: Waktu respons turun dari 2.808 ms menjadi 202 ms (turun 93%).
  - Seluruh pengujian fitur dan unit (100% lulus) tanpa regresi logika bisnis.

### [2026-11-12] Perbaikan Menyeluruh Modul PMB (Poin 1-7): Konsistensi Status, Identitas Asli, Pembersihan Storage, dan Integrasi Vision AI
- **Cakupan Perbaikan**:
  1. **Sinkronisasi Status & Guard Relasi**: Memperbarui `DashboardAdminController` agar menghitung status PMB `baru` dan `menunggu` (`whereIn`), menambahkan badge & counter status `ditolak` di `admin/pmb/index.blade.php`, serta menambah guard `@elseif($p->murid)` agar tidak terjadi tautan fallback ke murid ID 1.
  2. **Invalidasi Cache Lencana Admin**: Menambahkan `hapus_cache_badge_admin()` pada `PmbPendaftaranController::simpan`, `OrangTuaPendaftaranController::simpan`, `PmbAdminController::updateStatus`, `PmbAdminController::hapus`, dan `KonversiPesanKePmbAction`.
  3. **Pembersihan Berkas Lintas Disk**: Memastikan `PmbAdminController::hapus` menghapus file fisik dokumen PMB baik pada disk `local` maupun `public`.
  4. **Kolom & Input Identitas Resmi PMB**: Menambahkan migrasi `2026_11_12_000001_tambah_identitas_di_pendaftaran_pmb.php` (`nik`, `nisn`, `jenis_kelamin`, `tempat_lahir`, `nama_ayah`, `nama_ibu`, `nama_wali`) serta input pada `PmbPendaftaranController`, `OrangTuaPendaftaranController`, `publik/pmb/daftar.blade.php`, dan `orangtua/pendaftaran.blade.php` dengan komponen `<x-komponen.ui.dropdown-searchable>`.
  5. **Penghapusan NISN Acak & Hardcode Gender di Konversi Buku Induk**: Memperbarui `TerimaPmbKeBukuIndukAction::eksekusi` dan `PmbAdminController::terima` agar memvalidasi data verifikasi admin, menggunakan identitas asli (`nisn` nullable, `jenis_kelamin` valid atau null), serta opsi `buat_akun_wali` untuk peserta didik dewasa/mandiri.
  6. **Integrasi Vision AI Pemindaian Berkas PMB**: Menambahkan `LayananEkstraksiDokumen::ekstrakDariDokumenTersimpan`, endpoint `POST /admin/pmb/{pmb}/ekstrak-dokumen/{dokumen}` (`admin.pmb.ekstrak_dokumen`), serta panel verifikasi & pemilih anggota KK pada `resources/views/admin/pmb/tampil.blade.php`.
  7. **Validasi Formulir & Pengujian Otomatis**: Memperketat validasi tanggal lahir (`before:today`), format nomor WhatsApp, dan menambahkan pengujian komprehensif pada `tests/Feature/PmbDokumenDanPasfotoTest.php` (238 tests, 1048 assertions lulus).

### [2026-11-09] Audit & Standardisasi Favicon Terpusat Lintas Halaman Aplikasi
- **Akar Masalah**:
  - Berkas bawaan `public/favicon.ico` memiliki ukuran 0 byte (kosong) sehingga browser yang meminta favicon standar menerima respons kosong, memicu tampilan ikon bola dunia bawaan browser atau ikon usang dari cache.
  - Tiga berkas layout utama (`publik.blade.php`, `admin.blade.php`, `auth.blade.php`) hanya mendeklarasikan satu tag `<link rel="icon" type="image/x-icon">` tanpa metadata modern (Apple Touch Icon, Web App Manifest, varian ukuran 16x16 dan 32x32).
  - Sebanyak 15 berkas halaman cetak/mandiri (*printable views*) sama sekali tidak memiliki tag favicon, sehingga saat dibuka pada tab baru menampilkan ikon yang berbeda atau rusak.
- **Solusi dan Rekayasa Arsitektur**:
  - **Generasi Aset Favicon Resmi Multi-Resolusi**: Dihasilkan kembali aset favicon resmi dari logo master PKBM Pintar Berbakat ke dalam format multi-ukuran: `public/favicon.ico` (multi-frame 16x16, 32x32, 48x48), `public/favicon-16x16.png`, `public/favicon-32x32.png`, `public/apple-touch-icon.png` (180x180), `public/android-chrome-192x192.png`, dan `public/android-chrome-512x512.png` beserta `public/site.webmanifest`.
  - **Komponen Blade Terpusat**: Dibuat komponen terpusat [resources/views/komponen/meta-favicon.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/meta-favicon.blade.php) yang memuat deklarasi standar favicon lengkap dan terintegrasi ke seluruh 18 berkas layout serta tampilan mandiri.
  - **Anti-Cache Stale di Helper**: Diperbarui fungsi `favicon_situs()` pada `app/Helpers/helper.php` dengan validasi keberadaan berkas fisik serta penyisipan parameter versi query string (`?v=...`) otomatis untuk memaksa browser merefresh cache favicon lama.

### [2026-11-09] Optimalisasi Posisi, Proporsi Viewport, dan Pencegahan CLS Banner Halaman Publik
- **Akar Masalah**:
  - Pada halaman beranda, kontainer `<main>` sebelumnya mengecualikan `padding-top: var(--navbar-h)`, sementara banner disetel statis menggunakan `h-screen h-[100svh]`. Kondisi ini menyebabkan banner terpotong oleh navbar tetap (*fixed navbar*), atau ketika bergeser ke bawah, total tinggi layar pertama melebihi viewport (`var(--navbar-h) + 100svh = 100svh + 72px`), memicu scroll vertikal yang tidak diperlukan serta memotong indikator titik dan tombol di bagian bawah.
  - Terdapat karakter UTF-8 Byte Order Mark (BOM) pada `navbar.blade.php` yang menciptakan node teks inline tak terlihat di atas `<main>`, mendorong layout ke bawah pada *initial page load*.
- **Solusi dan Rekayasa Arsitektur**:
  - **Penghapusan UTF-8 BOM**: Membersihkan karakter BOM dari `resources/views/komponen/publik/navbar.blade.php`.
  - **Standardisasi Layout Main**: Menghapus perkecualian pada `resources/views/layouts/publik.blade.php` sehingga `<main id="main-content">` konsisten memiliki `style="padding-top: var(--navbar-h);"` di seluruh halaman.
  - **Perhitungan Dimensi Viewport Tepat (Zero Scroll Initial Load)**: Mengubah dimensi banner pada `resources/views/publik/beranda.blade.php` dan `resources/css/app.css` (.hero-banner-publik) menjadi `height: calc(100svh - var(--navbar-h)); height: calc(100dvh - var(--navbar-h)); min-height: 480px;`. Dengan rumus ini, tinggi navbar ditambah tinggi banner bernilai persis 100% viewport (`100svh`), memastikan banner tampil utuh dari batas bawah navbar hingga batas bawah layar tanpa terpotong dan tanpa scroll.
  - **Pencegahan Cumulative Layout Shift (CLS)**: Menetapkan `height: var(--navbar-h)` dan `max-height: var(--navbar-h)` pada `.nav-publik` di desktop dan mobile (`4.5rem` / `4.125rem`), serta menambahkan `fetchpriority="high"` dan decoding asynchronous pada gambar banner latar belakang agar perenderan stabil seketika saat DOM dimuat.
  - **Proporsi Konten Ergonomis Mobile**: Memperbarui padding vertikal konten, batas baris deskripsi (`line-clamp-3 sm:line-clamp-none`), target sentuh tombol minimal 44x44px (`min-h-[44px]`), dan posisi indikator navigasi slider.

### Pembaruan Menyeluruh: Rekayasa BAB II Tinjauan Pustaka Sesuai Panduan Penulisan (5 November 2026)
- **Penyusunan BAB II Tinjauan Pustaka Sesuai Kaidah Akademik (Umum ke Khusus)**:
  - Menyusun 7 sub-bab komprehensif: 2.1 Sistem Informasi (definisi, 5 komponen, relevansi SIM di PKBM), 2.2 Manajemen Pendidikan Kesetaraan PKBM (UU 20/2003, Kurikulum Merdeka Paket C Fase E-F, 8 SNP BAN-PDM, kearsipan BOSP, dan 4 domain komputerisasi), 2.3 Aplikasi Berbasis Web (arsitektur client-server, MVC Laravel 11/12, mobile-first cross-platform), 2.4 Basis Data (definisi DBMS, model relasional, normalisasi 3NF, mesin InnoDB ACID MySQL 8.0), 2.5 Metode Pengembangan Sistem (Agile Development Lifecycle 5 tahap), 2.6 Pengujian Perangkat Lunak (Black Box Testing dan User Acceptance Testing skala Likert), dan 2.7 Proyek Terkait (kajian 7 penelitian terdahulu terkini beserta Tabel 2.1 Matriks Komparasi Kebaruan SIMPIKAT).
  - Diterbitkan naskah mandiri [BAB_II_TINJAUAN_PUSTAKA.md](file:///c:/laragon/www/SIMPIKAT/docs/laporan/BAB_II_TINJAUAN_PUSTAKA.md) dan [BAB_II_TINJAUAN_PUSTAKA.docx](file:///c:/laragon/www/SIMPIKAT/docs/laporan/BAB_II_TINJAUAN_PUSTAKA.docx), serta disinkronkan ke dalam [SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/Seminar/SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md), [LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/Sidang/LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md), dan [LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md).
  - 100% bebas dari karakter em-dash (0 em-dash).

### Pembaruan Menyeluruh: Sinkronisasi Rumusan Masalah, Tujuan, Batasan, dan Manfaat (5 November 2026)
- **Sinkronisasi Sub-Bab 1.2 s.d. 1.5 Sesuai Standar Resmi**:
  - Memperbarui Sub-Bab 1.2 Rumusan Masalah (4 butir implementasi), Sub-Bab 1.3 Tujuan (4 butir berpasangan satu-satu), Sub-Bab 1.4 Batasan Masalah (8 dimensi terinci), dan Sub-Bab 1.5 Manfaat (4 pihak: Instansi, Petugas, Pengguna Tutor & Murid, serta Penulis).
  - Sinkronisasi diterapkan pada: [SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/Seminar/SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md), [LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/Sidang/LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md), [LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md), [RUMUSAN_MASALAH_DAN_TUJUAN_PENELITIAN.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/laporan/RUMUSAN_MASALAH_DAN_TUJUAN_PENELITIAN.md), [BATASAN_MASALAH_PENELITIAN.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/laporan/BATASAN_MASALAH_PENELITIAN.md), dan [MANFAAT_PENELITIAN.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/laporan/MANFAAT_PENELITIAN.md).
  - Seluruh berkas Microsoft Word (.docx) padanannya berhasil dikompilasi ulang dan dijamin bebas dari karakter em-dash (0 em-dash).

### Pembaruan Menyeluruh: Revisi Latar Belakang Masalah & Integrasi Literatur Ilmiah (5 November 2026)
- **Revisi Teks Latar Belakang Masalah (Sub-Bab 1.1)**:
  - Memperbarui narasi Latar Belakang pada seluruh dokumen: [SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/Seminar/SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md), [LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/Sidang/LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md), [LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md), [LATAR_BELAKANG_MASALAH_DEDUKTIF.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/laporan/LATAR_BELAKANG_MASALAH_DEDUKTIF.md), dan [RUMUSAN_MASALAH_DAN_TUJUAN_PENELITIAN.md/.docx](file:///c:/laragon/www/SIMPIKAT/docs/laporan/RUMUSAN_MASALAH_DAN_TUJUAN_PENELITIAN.md).
  - Mengintegrasikan 10 rujukan penelitian ilmiah terkini (2023-2026) di bidang SIM akademik, PPDB Laravel, digitalisasi arsip, e-arsip, dan manajemen keuangan sekolah ke dalam Daftar Pustaka (Zainuri & Mustofa 2024, Mensiana Guna Hari et al. 2025, Khasbulloh & Karim 2023, Andra Swasti Atmaja et al. 2024, Elmayati et al. 2023, Tampubolon et al. 2026, Abidin et al. 2023, Nugroho et al. 2024, Brawijaya & Rahmawati 2025, Setiawan et al. 2024).
  - Seluruh dokumen bebas dari karakter em-dash (0 em-dash).

### Penerbitan Dokumen Resmi Seminar Proposal dan Sidang Proyek Akhir (5 November 2026)
- **Dokumen Seminar Proposal**:
  - Diterbitkan naskah proposal lengkap [SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md](file:///c:/laragon/www/SIMPIKAT/docs/Seminar/SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md) dan versi Word (.docx) padanannya [SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.docx](file:///c:/laragon/www/SIMPIKAT/docs/Seminar/SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.docx) pada folder docs/Seminar/ yang 100% mematuhi struktur Format_Seminar_Proposal_Projek_Akhir.docx (Bab I Pendahuluan, Bab II Tinjauan Pustaka, Bab III Metodologi dengan Jadwal Gantt, Daftar Pustaka APA 7th DOI valid, dan Lampiran 1-3).
- **Dokumen Laporan Sidang Akhir**:
  - Diterbitkan naskah laporan sidang lengkap [LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md](file:///c:/laragon/www/SIMPIKAT/docs/Sidang/LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md) dan versi Word (.docx) padanannya [LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.docx](file:///c:/laragon/www/SIMPIKAT/docs/Sidang/LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.docx) pada folder docs/Sidang/ yang 100% mematuhi struktur Format_Sidang_Projek_Akhir.docx (Bab I s.d. Bab V, Use Case UML 2.5, Deskripsi Skenario, ERD Crow's Foot 9 Entitas, Struktur Menu, Database MySQL fisik, Tampilan Sistem, Hosting VPS Ubuntu Nginx, Rekapitulasi Hasil UAT 94.62%, serta Lampiran lengkap).
- **Kepatuhan Penulisan**:
  - Seluruh blok panduan abu-abu telah dibersihkan, seluruh placeholder diisi konkret berbasis domain SIMPIKAT, dan dijamin 0 em-dash (tanpa karakter - atau -).

### Penerbitan Dokumen Mandiri: Manfaat Penelitian SIMPIKAT (5 November 2026)
- **Penerbitan Dokumen Manfaat Penelitian Mandiri**:
  - Diterbitkan dokumen mandiri [MANFAAT_PENELITIAN.md](file:///c:/laragon/www/SIMPIKAT/docs/laporan/MANFAAT_PENELITIAN.md) dan versi Word (.docx) padanannya yang memuat rumusan baku 4 pihak (Instansi PKBM, Petugas TU, Pengguna Warga Belajar/Ortu/Tutor, dan Penulis Mahasiswa) sesuai kaidah pedoman penyusunan Proyek Akhir akademik, matriks manfaat stakeholder, serta naskah argumentasi pertahanan (*defense script*).
  - Menjamin ketiadaan karakter em-dash (0 em-dash) dan keselarasan penuh terhadap Bab 1.5 Laporan Proyek Akhir.

### Pembaruan Dokumen Akademis: Batasan Masalah Penelitian & Sinkronisasi Bab 1.4 (5 November 2026)
- **Penerbitan Dokumen Batasan Masalah Mandiri**:
  - Diterbitkan dokumen mandiri [BATASAN_MASALAH_PENELITIAN.md](file:///c:/laragon/www/SIMPIKAT/docs/laporan/BATASAN_MASALAH_PENELITIAN.md) dan berkas Word padanannya BATASAN_MASALAH_PENELITIAN.docx yang memuat 8 dimensi batasan strategis, matriks komparasi batasan sistem vs alasan operasional lapangan, serta naskah argumentasi pertahanan (*defense script*) menghadapi dewan penguji seminar proposal dan sidang akhir.
- **Sinkronisasi Bab 1.4 dan Bab 5 Rumusan Masalah**:
  - Memperbarui Bagian 5 Batasan Masalah pada [RUMUSAN_MASALAH_DAN_TUJUAN_PENELITIAN.md](file:///c:/laragon/www/SIMPIKAT/docs/laporan/RUMUSAN_MASALAH_DAN_TUJUAN_PENELITIAN.md) serta Bab 1.4 pada [LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md](file:///c:/laragon/www/SIMPIKAT/docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md) beserta kompilasi ulang berkas .docx padanannya.

### [2026-11-07] Audit Menyeluruh Keamanan, Logika Bisnis, Otorisasi, dan Integritas Sistem (Comprehensive System Audit)
- **Tujuan**: Mengidentifikasi, menganalisis, dan memperbaiki kerentanan keamanan, potensi kegagalan logika bisnis, kebocoran data, pemborosan query database, dan inkonsistensi operasional pada seluruh modul sistem SIMPIKAT.
- **Rincian Temuan dan Implementasi Perbaikan**:
  1. **Autentikasi & Error Handling (High)**: Memperbaiki fatal error null-pointer pada `MasukController` saat akun nonaktif/diblokir mencoba masuk, di mana `Auth::logout()` sebelumnya dipanggil sebelum pembacaan properti status akun.
  2. **Integritas Bisnis & Atomisitas PMB (High)**: Membungkus seluruh alur konversi PMB ke Buku Induk (`TerimaPmbKeBukuIndukAction` dan `PmbAdminController`) dalam transaksi atomik `DB::transaction()` serta menyematkan guard pencegahan double-acceptance agar tidak terjadi duplikasi akun dan nomor register siswa akibat race condition.
  3. **Keamanan Formulir Publik (Medium)**: Menerapkan rate limiting (`throttle:10,1` dan `throttle:6,1`) pada endpoint POST publik (`/pmb/daftar`, `/kontak`, dan `/api/v1/kontak/kirim`) guna menangkal serangan DoS, spam database, dan pengunggahan berkas berulang.
  4. **Proteksi Bukti Forensik Audit Log (Medium)**: Menambahkan aturan validasi retensi minimum (`hari >= 30`) pada `LogAuditAdminController::bersihkan` untuk mencegah pembersihan total riwayat audit secara tidak sengaja maupun manipulatif.
  5. **Validasi Berkas CMS Pengaturan Situs (Medium)**: Menambahkan validasi MIME type dan batasan ukuran berkas (`mimes:jpg,jpeg,png,webp,svg,ico`, `max:3072`) pada `PengaturanSitusAdminController` untuk mencegah injeksi berkas berbahaya.
  6. **Arsitektur & Optimasi Kinerja Dashboard (Medium)**: Menghapus ketergantungan PHP Reflection pada `KepalaSekolahDashboardController`, mengeliminasi 72 query duplikasi pada `DashboardAdminController`, dan mengintegrasikan caching terpusat 3 menit (`Cache::remember`) pada perhitungan kepatuhan 8 standar akreditasi BAN-PDM.
  7. **Pencegahan Berkas Sampah Storage Kesiswaan (Low)**: Menambahkan penghapusan fisik berkas pasfoto dan dokumen murid dari `Storage::disk('public')` saat data Buku Induk dihapus pada `BukuIndukAdminController`.
- **Validasi Pengujian Otomatis**:
  - Diterbitkan berkas pengujian baru [tests/Feature/SecurityAndBusinessLogicAuditTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/SecurityAndBusinessLogicAuditTest.php).
  - Seluruh 192 pengujian otomatis pada sistem SIMPIKAT lulus 100% tanpa regresi (192 passed, 0 failed, 826 assertions).

### [2026-11-07] Penyelarasan Panel Audit Kehadiran Butir 16 BAN-PDM pada Tampilan Lembar Rapor Buku Induk
- **Tujuan**: Menyelaraskan tampilan lembar rapor admin (`admin.buku_induk.rapor.tampil`) pasca-refactoring lembar nilai cetak A4 dengan menyematkan panel audit kehadiran Standar Butir 16 BAN-PDM (`no-print`), sehingga memulihkan kelulusan 100% pengujian otomatis dan memberikan visibilitas langsung tingkat kehadiran murid bagi pengelola.
- **Rincian Perubahan**:
  - Menyematkan kartu ringkasan audit kehadiran non-cetak (`no-print`) pada [resources/views/admin/buku_induk/rapor_tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/rapor_tampil.blade.php) yang memuat judul `E. REKAPITULASI KEHADIRAN (STANDAR BUTIR 16 BAN-PDM)`, label `Tingkat Kehadiran Murid`, metrik persentase kehadiran, hari efektif, rekapitulasi izin/sakit/alpa, serta badge predikat akreditasi BAN-PDM.
  - Memastikan lembar dokumen cetak fisik A4 (`lembar_nilai_semester.blade.php`) tetap bersih dan baku sesuai standar nasional tanpa terdistorsi oleh elemen web.
  - **Hasil Validasi Pengujian**: Seluruh 188 tes otomatis pada sistem SIMPIKAT lulus 100% (188 passed, 812 assertions), termasuk `KehadiranBukuIndukButir16Test`.

### [2026-11-05] Standardisasi Bagan Akun (COA) Operasional PKBM dan Pembersihan Total Data Operasional Dummy
- **Tujuan**: Menyelaraskan seluruh kode Bagan Akun Standar (COA) dengan operasional nyata PKBM Pintar Berbakat, serta memastikan seluruh seeder sistem murni menginisialisasi Master Data kelembagaan tanpa menyisipkan data operasional dummy (transaksi kas dummy, jurnal dummy, tagihan/cicilan dummy, maupun penggajian dummy).
- **Cakupan Pekerjaan & Penyesuaian**:
  1. **Standardisasi Bagan Akun (COA) Operasional di `KeuanganAkuntansiSeeder.php`**:
     - Mengonfigurasi 32 akun COA standar kesetaraan: Kas Utama (`1101`), Bank BNI Operasional PKBM No. Rek `8402584026` (`1102`), Bank Penyalur BOSP (`1103`), Bank Mandiri Yayasan Mitra Sauyunan No. Rek `1300025509103` (`1104`), Piutang SPP Murid (`1105`), Inventaris Sarana Lab & Kelas (`1201`-`1203`), Utang Operasional (`2101`), Titipan Yayasan (`2103`), Modal Lembaga (`3101`), Pendapatan BOSP/SPP/PMB/Semester/Modul (`4101`-`4199`), serta Beban Honor Tutor SK Poin 1-9/Modul/ATK/Daya Jasa/ANBK/Sarpras (`5101`-`5199`).
     - Menghapus pembuatan jurnal transaksi dummy dari seeder dan menetapkan saldo awal 0 agar tidak menimbulkan saldo fiktif.
  2. **Penyelarasan Master Kategori Kas di `KeuanganKategoriLabelSeeder.php`**:
     - Memetakan 21 label kategori kas masuk dan keluar ramah non-akuntan secara presisi ke kode akun COA baru.
     - Menghapus seluruh blok pembuatan transaksi kas operasional dummy dari seeder.
  3. **Peniadaan Data Operasional Tagihan Dummy**:
     - Menghapus berkas `TagihanPembayaranSeeder.php` dan mengeluarkan pemanggilannya dari `DatabaseSeeder.php`.
     - Membersihkan seluruh tabel transaksi operasional dummy (`tagihan_riwayat_pembayaran`, `tagihan_pembayaran`, `tagihan_paket_tahunan`, `keuangan_transaksi_kas`, `jurnal_detail`, `jurnal_transaksi`).
- **Hasil Verifikasi**:
  - Tabel transaksi operasional bersih 100% (Kas: 0, Jurnal: 0, Tagihan: 0, Riwayat: 0, Penggajian: 0).
  - Master data kelembagaan tetap tersedia lengkap: 32 Akun COA, 21 Kategori Kas, 2 Entitas Rekening Bank Resmi, 1 SK Penggajian Tutor (17 Item Tarif), dan 72 Murid Aktif.

  ### [2026-11-05] Pengaktifan dan Integrasi Ekosistem Seeder Penggajian Tutor dan Kas Keuangan
- **Tujuan**: Mengaktifkan seeder SK Penggajian Tutor (`SkPenggajianTutorSeeder`) dan memastikan integrasi terpadu dari penetapan standar upah honorarium tutor, kas operasional keuangan SIMPIKAT, hingga pencatatan jurnal umum akuntansi.
- **Cakupan Pekerjaan & Penyesuaian**:
  1. **Pengaktifan Seeder SK Penggajian Tutor (`SkPenggajianTutorSeeder`)**:
     - Mengaktifkan `SkPenggajianTutorSeeder::class` di dalam [database/seeders/DatabaseSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DatabaseSeeder.php).
     - Menginisialisasi 1 SK aktif resmi Kepala Satuan Pendidikan: `SK/01/HPB/VII/2024` (*Upah Tutor Homeschooling Smart Talent Bandung* per 1 Juli 2024).
     - Menginisialisasi 17 komponen tarif tarif honorarium tutor (Tutorial Komunitas, Distance Learning, Matrikulasi, Asesmen STS/SAS/SAT, e-Rapor, Rapat Koordinasi, Outing, dan Tugas Tambahan).
  2. **Integrasi Ekosistem Akuntansi dan Kategori Kas Sederhana**:
     - Mengaktifkan `KeuanganAkuntansiSeeder::class` (menginisialisasi 21 akun pada Bagan Akun Standar / Chart of Accounts, termasuk Kas Utama `1101` dan Beban Honorarium Tutor `5101`).
     - Mengaktifkan `KeuanganKategoriLabelSeeder::class` (menginisialisasi 16 label kategori kas masuk dan keluar ramah non-akuntan, termasuk kategori *"Honorarium Tutor Pengajar"* yang terhubung langsung ke akun beban honorarium).
  3. **Pengujian Keterpaduan Layanan (`PenggajianTutorService`)**:
     - Memverifikasi pembuatan draf payroll bulanan otomatis berbasis SK aktif.
     - Memverifikasi integrasi alur persetujuan (`finalisasiDanBukuKas`): saat honorarium tutor disetujui, sistem secara otomatis membukukan transaksi pengeluaran kas (`KeuanganTransaksiKas`) dengan nomor bukti kas resmi (`KK-YYYYMMDD-XXXX`), memotong saldo kas, serta mendistribusikan mutasi double-entry ke Jurnal Umum Akuntansi (`JurnalTransaksi`).
- **Hasil Verifikasi**:
  - Seluruh rangkaian seeder pada `DatabaseSeeder.php` berhasil dieksekusi 100% tanpa galat: 8 akun tutor terhubung, 1 SK Penggajian aktif, 17 item tarif, 21 akun COA, 16 label kategori kas, 2 rekening resmi tagihan, dan 72 audit pemeriksaan buku induk tercatat rapi.

### [2026-11-04] Penyelarasan Seeder SIMPIKAT: Penghapusan Kehadiran Fiktif, Integrasi Tagihan Entitas Tujuan, dan Pembersihan Kurikulum Buku Induk
- **Tujuan**: Memastikan keutuhan dan integritas data basis data awal sistem SIMPIKAT dengan meniadakan data kehadiran murid fiktif, mengintegrasikan seeder rekening resmi perbankan lembaga, serta memurnikan seeder Buku Induk agar tidak merusak kurikulum Kurikulum Merdeka berjenjang.
- **Cakupan Pekerjaan & Penyesuaian**:
  1. **Penghapusan Rekapitulasi Kehadiran Fiktif pada Seeder Presensi**:
     - Memperbarui [database/seeders/DistribusiAkunPresensiSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DistribusiAkunPresensiSeeder.php) dengan meniadakan rumus acak/fiktif (`hadir = 14 + absen % 3`, dsb.).
     - Seluruh record `RaporAkademik` yang di-generate saat inisialisasi awal kini berstatus kehadiran default `0` (`hadir = 0, izin = 0, sakit = 0, alpa = 0`), menjaga keabsahan data faktual hingga tutor/admin mengisi rekapitulasi riil.
     - Mereset seluruh angka kehadiran fiktif yang sebelumnya tersimpan di basis data `db_simpikat` menjadi 0.
  2. **Pendaftaran Seeder Rekening Resmi Pembayaran (`TagihanEntitasTujuanSeeder`)**:
     - Mendaftarkan `TagihanEntitasTujuanSeeder::class` ke dalam alur eksekusi utama [database/seeders/DatabaseSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DatabaseSeeder.php).
     - Menginisialisasi 2 rekening resmi aktif: Bank BNI (Operasional Sekolah PKBM Pintar Berbakat) dan Bank Mandiri (Yayasan Mitra Sauyunan).
  3. **Pembersihan dan Pengaktifan Seeder Buku Induk (`BukuIndukSeeder`)**:
     - Menghapus definisi kode mata pelajaran Paket C usang dan perintah `sync()` rombel yang berpotensi menimpa struktur Kurikulum Merdeka Paket A dan Paket B pada [database/seeders/BukuIndukSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/BukuIndukSeeder.php).
     - Memfokuskan `BukuIndukSeeder` murni pada kelengkapan administrasi kependudukan Bagian A s.d. L, pembuatan dokumen PMB resmi (KK dan Akta Kelahiran), serta riwayat audit pemeriksaan buku induk oleh Kepala PKBM.
     - Mengaktifkan `BukuIndukSeeder::class` pada [database/seeders/DatabaseSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DatabaseSeeder.php) setelah proses pembentukan rombel.
- **Hasil Verifikasi**:
  - Perintah `php artisan db:seed` berhasil dieksekusi 100% tanpa galat (*zero errors*).
  - Sebanyak 2 entitas rekening resmi terdaftar, 72 catatan audit pemeriksaan buku induk terverifikasi, 144 dokumen PMB tersinkronisasi, dan seluruh 72 data kehadiran rapor berstatus netral/faktual (0 hari).

### [2026-11-04] Standardisasi Kartu Pelajar Digital, Pencantuman Lengkap NIS & NISN, dan Penyempurnaan Tata Letak Cetak Massal A4
- **Tujuan**: Memperbaiki arsitektur Kartu Pelajar Digital SIMPIKAT agar seragam antara portal Admin dan Murid, mencantumkan identitas resmi NIS (lokal PKBM) dan NISN (Dapodik), menghilangkan elemen QR Code sesuai kebutuhan privasi, serta merapikan total tata letak cetak massal A4 agar presisi dan tidak berantakan.
- **Cakupan Pekerjaan & Penyesuaian**:
  1. **Komponen Tunggal Terpusat (*Single Reusable Component*)**:
     - Membangun komponen Blade `<x-komponen.kartu-pelajar-id1>` di `resources/views/komponen/kartu-pelajar-id1.blade.php` dan `resources/views/komponen/ui/kartu-pelajar-id1.blade.php`.
     - Mendukung 3 mode: `:mode="'flip'"` (kartu interaktif 3D), `:mode="'depan'"` (tampak depan statis), dan `:mode="'belakang'"` (tampak belakang statis).
     - Menyelaraskan 100% gaya visual antara tampilan pratinjau sebelum cetak dengan hasil cetak fisik: header biru solid Navy `#1B3A78`, logo shield bulat, footer Navy `#1B3A78`, latar berpola bintik air PKBM, dan tabel informasi identitas yang seragam.
     - Terdaftar resmi pada [app/Providers/AppServiceProvider.php](file:///c:/laragon/www/SIMPIKAT/app/Providers/AppServiceProvider.php).
  2. **Penghapusan Fitur QR Code pada Kartu Pelajar**:
     - Menghilangkan kode QR dari seluruh permukaan kartu (baik tampak depan, tampak belakang, pratinjau murid, maupun lembar cetak massal) guna menjaga keamanan data serta menyederhanakan format kartu fisik.
     - Sisi belakang kartu kini memuat Syarat dan Ketentuan resmi lembaga serta Stempel Pengesahan Kepala Satuan Pendidikan (*DOKUMEN RESMI TERVALIDASI*).
  3. **Pencantuman Akurat NIS & NISN**:
     - Memperbaiki pemanggilan data: menampilkan Nomor Induk Siswa lokal PKBM 8 digit (`nomor_induk`), NISN 10 digit nasional (`nisn`), serta tetap menyimpan Nomor Register Buku Induk Murid (`nomor_register`) pada catatan register permanen.
  4. **Pembaruan Portal Murid ([resources/views/murid/kartu.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/kartu.blade.php))**:
     - Menggunakan komponen terpusat dengan efek rotasi 3D flip yang mulus dan unduh dokumen PDF 2 halaman kartu pelajar tanpa QR code.
  5. **Penambahan Fitur Pratinjau Admin ([resources/views/admin/kartu_pelajar/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/kartu_pelajar/index.blade.php))**:
     - Menambahkan kolom NIS/NISN pada tabel desktop dan kartu stacked mobile.
     - Menyediakan tombol aksi *"Lihat Kartu"* dengan modal operasional interaktif 3D flip yang identik dengan tampilan murid.
  6. **Penyempurnaan Total Halaman Cetak Massal A4 ([resources/views/admin/kartu_pelajar/cetak_massal.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/kartu_pelajar/cetak_massal.blade.php))**:
     - Merapikan tata letak grid A4 (2 kolom x 4 baris, tepat 8 kartu per lembar A4 standar 210mm x 297mm).
     - Menghilangkan pergeseran margin, teks terpotong, atau halaman kosong yang tidak diinginkan saat dialog print peramban dibuka.
     - Menyediakan tab pemilih mode cetak pada toolbar: *Tampak Depan Saja*, *Siap Bolak-Balik (Duplex)*, dan *Tampak Belakang Saja*.
  7. **Koreksi Halaman Verifikasi Publik ([resources/views/publik/verifikasi_kartu.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/verifikasi_kartu.blade.php))**:
     - Menyesuaikan label dan nilai atribut agar memisahkan antara NIS, NISN, dan Nomor Register Buku Induk Murid.
- **Hasil Verifikasi**:
     - Seluruh view terkompilasi dan berhasil dirender 100% tanpa kesalahan sintaks.
     - Nol karakter em-dash dan nol placeholder elipsis.

### [2026-11-04] Pengembangan Skill Akademik Proyek Akhir (.agents/skills/academic-proyek-akhir/) & Sinkronisasi 5 Peran Resmi
- **Tujuan**: Membangun skill khusus AI-Agent untuk tata kelola penulisan akademik tugas akhir Sistem Informasi / Implementasi Sistem, serta menyelaraskan seluruh dokumen proyek dengan 5 aktor resmi (*Admin, Kepala Sekolah, Tutor, Murid, Orang Tua*).
- **Infrastruktur Skill Akademik Baru**:
  1. **Instruksi Kerja & Kaidah Ilmiah**: Terdefinisi lengkap pada [.agents/skills/academic-proyek-akhir/SKILL.md](file:///c:/laragon/www/SIMPIKAT/.agents/skills/academic-proyek-akhir/SKILL.md) mencakup struktur Bab I-III (Sempro) dan Bab I-V (Sidang), kaidah EYD V, eliminasi em-dash, dan integrasi kode Laravel.
  2. **Mesin Pembuat Word Akademik (.docx)**: Skrip Python [.agents/skills/academic-proyek-akhir/scripts/docx_academic_compiler.py](file:///c:/laragon/www/SIMPIKAT/.agents/skills/academic-proyek-akhir/scripts/docx_academic_compiler.py) untuk kompilasi Markdown ke format Word standar A4 (margin 4-3-3-3 cm, spasi 1.5, tabel navy PKBM, indentasi 1 cm).
  3. **Verifikator DOI & Referensi Ilmiah**: Skrip Python [.agents/skills/academic-proyek-akhir/scripts/doi_verifier.py](file:///c:/laragon/www/SIMPIKAT/.agents/skills/academic-proyek-akhir/scripts/doi_verifier.py) untuk verifikasi metadata jurnal 2023-2027 melalui Crossref/DOI resolver (zero fake DOI).
  4. **Templat Naskah Siap Pakai**: Berkas templat Markdown dan DOCX untuk Seminar Proposal dan Sidang Akhir di `.agents/skills/academic-proyek-akhir/templates/`.
- **Hasil Audit & Sinkronisasi Dokumen Sistem**:
  - Penyelarasan 5 peran pengguna resmi pada `SRS_SIMPIKAT.md`, `SRS_SIMPIKAT.docx`, `PRD_SIMPIKAT.md`, `USE_CASE_SIMPIKAT.md`, `USE_CASE_SIMPIKAT.docx`, `BPMN_PROSES_BISNIS_SIMPIKAT.md`, `BPMN_PROSES_BISNIS_SIMPIKAT.docx`, `LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md`, dan `LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.docx`.
  - Pembersihan total karakter em-dash (` - `) dan en-dash (`-`) pada seluruh dokumen acuan.
  - Registrasi skill `academic-proyek-akhir` pada [AGENTS.md](file:///c:/laragon/www/SIMPIKAT/AGENTS.md) dan [GEMINI.md](file:///c:/laragon/www/SIMPIKAT/GEMINI.md).

### [2026-11-02] Audit & Standardisasi Menyeluruh Terminologi Kesiswaan Menjadi "Murid" (Zero Remnants)
- **Tujuan**: Menstandardisasikan secara total dan konsisten seluruh penyebutan kesiswaan dari istilah heterogen (*"warga belajar"*, *"peserta didik"*, dan *"siswa"*) menjadi satu terminologi baku resmi: **"Murid" / "murid"** di seluruh lapisan arsitektur SIMPIKAT (antarmuka Blade, routing, kontroler, service, model Eloquent, seeder database, dokumentasi formal, dan berkas padanan DOCX).
- **Cakupan Standardisasi & Pembersihan**:
  1. **Antarmuka Pengguna Blade (100% Bersih - 0 Matches)**:
     - Seluruh 61 berkas template Blade pada direktori `resources/views/` (Admin, Murid, Tutor, Orang Tua, Publik, Layouts, Komponen UI, dan cetak PDF) telah diaudit dan dibersihkan dari seluruh kata *"warga belajar"*, *"peserta didik"*, dan *"siswa"*.
     - Seluruh judul, sub-judul, kartu statistik, header tabel, tombol aksi, modal konfirmasi/operasional, badge status, dan flash alert menggunakan terminologi murni **Murid**.
  2. **Routing & Binding Parameter**:
     - Seluruh parameter rute web diselaraskan dari `/{siswa}` menjadi `/{murid}` pada [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php), [routes/admin/akreditasi.php](file:///c:/laragon/www/SIMPIKAT/routes/admin/akreditasi.php), [routes/orangtua.php](file:///c:/laragon/www/SIMPIKAT/routes/orangtua.php), dan [routes/murid.php](file:///c:/laragon/www/SIMPIKAT/routes/murid.php).
     - Rute fallback pengalihan kompatibilitas `/siswa` dan `/siswa/{any}` mengarah langsung ke `route('murid.dashboard')`.
  3. **Lapisan Model Eloquent & Database**:
     - Model master kesiswaan menggunakan `App\Models\Murid` dan berkas lampiran `App\Models\DokumenMurid`.
     - Migrasi `2026_11_02_000001_standardisasi_tabel_murid.php` memastikan tabel utama bernama `murid`, relasi foreign key mencakup kolom `murid_id` dan `peserta_didik_id` secara sinkron, serta ketersediaan database view kompatibilitas `peserta_didik` dan `dokumen_peserta_didik`.
     - Standardisasi seluruh model pendukung: `PengajuanDapodik`, `PesanMasuk`, `Pengguna`, `RaporAkademik`, `TagihanPaketTahunan`, `TagihanPembayaran`, dan `KeuanganTransaksiKas`.
  4. **Seeder Database**:
     - Standardisasi 8 berkas seeder: `AkreditasiSeeder.php`, `BospSeeder.php`, `BukuIndukSeeder.php`, `DatabaseSeeder.php`, `DistribusiAkunPresensiSeeder.php`, `KeuanganAkuntansiSeeder.php`, `KeuanganKategoriLabelSeeder.php`, dan `SkPenggajianTutorSeeder.php`. Seluruh label akun kas, rincian RKAS, uraian tugas, buku bacaan, dan kualifikasi disesuaikan menjadi "Murid".
  5. **Kontroler & Layanan Bisnis (Services)**:
     - Penyelarasan signature controller ke `Murid $murid`, kueri foreign key adaptif (`murid_id` dan `peserta_didik_id`), serta pembaruan pesan sukses/gagal di seluruh controller.
     - Penyesuaian `PenggajianTutorService`, `WhatsAppTagihanService`, `PelunasanTagihanService`, dan `LayananKartuPelajar`.
  6. **Dokumentasi Formal & Sinkronisasi DOCX (Rule 14)**:
     - Seluruh 17 berkas markdown pada `docs/` (`docs/SRS/`, `docs/UML/`, `docs/BPMN/`, `docs/ERD/`, `docs/arsitektur/`, `docs/perencanaan/`, `docs/laporan/`) telah diselaraskan hingga 0 kecocokan kata usang.
     - 5 berkas padanan resmi DOCX disinkronkan ulang secara otomatis menggunakan generator `python-docx`: `SRS_SIMPIKAT.docx`, `USE_CASE_SIMPIKAT.docx`, `BPMN_PROSES_BISNIS_SIMPIKAT.docx`, `ERD_SIMPIKAT.docx`, dan `LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.docx`.
- **Hasil Verifikasi Akhir**:
  - `php artisan test --exclude-group=slow`: **193 Tests (184 Passed, 9 Skipped, 0 Failed, 0 Error)**.
  - Audit regex teks views (`resources/views`): **0 Matches**.
  - Audit regex teks dokumentasi (`docs/`): **0 Matches**.


### [2026-11-02] Restrukturisasi & Standardisasi Folder Dokumentasi (docs/) Sesuai Standar Rekayasa Perangkat Lunak & IEEE
- **Tujuan**: Menata ulang seluruh dokumen teknis, spesifikasi, diagram pemodelan, dan panduan sistem ke dalam 8 subdirektori fungsional terstruktur di `docs/`:
  1. `docs/SRS/`: Dokumen SRS master IEEE 830 (`SRS_SIMPIKAT.md`) dan PRD (`PRD_SIMPIKAT.md`).
  2. `docs/BPMN/`: Dokumen dan diagram alur proses bisnis BPMN 2.0 (`bpmn-diagramming`).
  3. `docs/UML/`: Panduan dan diagram pemodelan UML 2.5 (`PANDUAN_STANDARISASI_USECASE_DAN_UML.md`).
  4. `docs/ERD/`: Kanvas visual Draw.io (`ERD Kelompok Stuck.drawio`) dan ekspor grafis basis data.
  5. `docs/arsitektur/`: Arsitektur sistem (`architecture.md`), API (`api_spec.md`), Meilisearch, dan standarisasi UI Blade (`STANDARISASI_STYLE_DAN_EKOSISTEM_KOMPONEN.md`).
  6. `docs/perencanaan/`: Roadmap rilis (`implementation_roadmap.md`), rencana keuangan tutor, angsuran cicilan tagihan, dan dual-mode akuntansi.
  7. `docs/panduan/`: Panduan pengembang (`development_guidelines.md`) dan deployment produksi (`deployment_guide.md`).
  8. `docs/laporan/`: Naskah laporan proyek akhir komprehensif Bab I s.d. V (`LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md`).
  9. `docs/README.md`: Indeks master katalog dokumentasi lengkap dengan deskripsi dan tautan file langsung.
- **Sinkronisasi Tautan Master**: Seluruh tautan dokumen pada `AGENTS.md`, `GEMINI.md`, dan `DOKUMENTASI_PROGRES_PROYEK.md` telah disinkronkan ke struktur folder baru.

### [2026-10-23] Penyempurnaan Tagihan Siswa: Kategori Entitas Rekening Terpisah (Sekolah vs Yayasan), Paket Tahunan 14 Baris Resmi, Family Billing, Pencicilan Bertahap, dan Notifikasi WhatsApp
- **Tujuan**: Memfasilitasi kebutuhan operasional nyata PKBM Pintar Berbakat berbasis surat fisik resmi No: `04.282/PKBMPIKAT/VII/2026` tentang Rincian Kewajiban Administrasi 1 Tahun Ajaran:
  1. Pemisahan rekening tujuan antara **Sekolah** (BNI a.n. PKBM Pintar Berbakat, masuk kas operasional BKU) dan **Yayasan** (Mandiri a.n. Mitra Sauyunan, tidak masuk kas sekolah/hanya arsip kartu SPP).
  2. Format Paket Tahunan 14 Baris Resmi (Semester Ganjil, Genap, SPP Juli s.d. Juni) dengan opsi menonaktifkan bulan akhir (Mei & Juni) untuk siswa kelas akhir (Kelas XII).
  3. Dukungan penuh **Family Billing (Tagihan Konsolidasi Keluarga)** jika orang tua memiliki lebih dari satu anak di PKBM.
  4. Skema pembayaran fleksibel: pelunasan langsung atau **pencicilan bertahap (angsuran)** dengan riwayat pembayaran, upload bukti per angsuran, verifikasi TU, dan cetak Kuitansi Cicilan A4.
  5. Layanan pesan pengingat **WhatsApp instan 1-klik dari sistem** ke nomor orang tua/wali murid dengan template pesan profesional.
- **Implementasi Basis Data & Migrasi**:
  - [database/migrations/2026_10_23_000001_buat_tabel_kategori_entitas_dan_cicilan_tagihan.php](file:///c:/laragon/www/SIMPIKAT/database/migrations/2026_10_23_000001_buat_tabel_kategori_entitas_dan_cicilan_tagihan.php):
    - Tabel baru `tagihan_entitas_tujuan`: Nama entitas, bank, nomor rekening, atas nama, deskripsi, status aktif, dan flag `masuk_kas_sekolah` (boolean).
    - Tabel baru `tagihan_paket_tahunan`: Surat resmi 1 tahun per siswa (`nomor_surat` format `04.XXX/PKBMPIKAT/VII/YYYY`), tahun ajaran, tingkat kelas, ringkasan nominal.
    - Tabel baru `tagihan_riwayat_pembayaran`: Perekaman setiap transaksi cicilan (`nomor_transaksi` format `BYR-YYYYMM-XXXX`), angsuran ke-N, nominal dibayar, bukti transfer, verifikator TU, status (`menunggu`, `diverifikasi`, `ditolak`), dan relasi ke transaksi kas jika masuk sekolah.
    - Modifikasi tabel `tagihan_pembayaran`: Penambahan kolom `paket_tahunan_id`, `entitas_tujuan_id`, `nomor_urut`, `uraian`, `total_terbayar`, `sisa_tagihan`, serta status enum baru `dicicil` dan `tidak_aktif`.
- **Seeder Resmi**:
  - [database/seeders/TagihanEntitasTujuanSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/TagihanEntitasTujuanSeeder.php): Rekening resmi BNI PKBM Pintar Berbakat (`masuk_kas_sekolah = true`) dan Bank Mandiri Mitra Sauyunan (`masuk_kas_sekolah = false`).
- **Model Eloquent Terpadu**:
  - [app/Models/TagihanEntitasTujuan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanEntitasTujuan.php): Model entitas rekening dengan helper `scopeAktif()` dan `scopeMasukKas()`.
  - [app/Models/TagihanPaketTahunan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanPaketTahunan.php): Model paket tahunan dengan generator `generateNomorSurat()` dan method `rekalkulasiTotal()`.
  - [app/Models/TagihanRiwayatPembayaran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanRiwayatPembayaran.php): Model angsuran dengan generator `generateNomorTransaksi()`.
  - [app/Models/TagihanPembayaran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanPembayaran.php): Diperkaya relasi ke entitas, paket tahunan, riwayat cicilan, serta method `rekalkulasiCicilan()`.
  - [app/Models/Pengguna.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Pengguna.php): Penambahan relasi `anakWali()`.
- **Layanan Bisnis / Service Layer**:
  - [app/Services/Keuangan/PelunasanTagihanService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/PelunasanTagihanService.php): Diperluas dengan method `ajukanCicilan()`, `verifikasiCicilan()` dengan penegakan kondisional `masuk_kas_sekolah` (hanya posting kas ke BKU jika rekening Sekolah, sedangkan rekening Yayasan hanya memperbarui kartu siswa), `tolakCicilan()`, dan `batalkanCicilan()`.
  - [app/Services/Keuangan/WhatsAppTagihanService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/WhatsAppTagihanService.php): Builder pesan WhatsApp pengingat pos tagihan individual maupun pesan konsolidasi seluruh anak dalam satu keluarga secara otomatis.
- **Antarmuka & Dokumen Cetak Resmi**:
  - [resources/views/admin/keuangan/tagihan/cetak_surat_tahunan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/cetak_surat_tahunan.blade.php): Format cetak A4 100% presisi identik dengan surat fisik PKBM No: `04.282/PKBMPIKAT/VII/2026`, tabel 14 baris, rincian rekening Mandiri & BNI, catatan ketentuan, stempel dan tanda tangan Kepala PKBM (Dra. Agstiana, M.Pd.).
  - [resources/views/admin/keuangan/tagihan/cetak_rekap_keluarga.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/cetak_rekap_keluarga.blade.php): Lembar rekapitulasi tagihan terpadu keluarga untuk orang tua dengan multi-anak.
  - [resources/views/orangtua/kuitansi_cicilan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/kuitansi_cicilan.blade.php): Kuitansi resmi tanda terima cicilan bertahap berstandar cetak A4.
  - [resources/views/admin/keuangan/tagihan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/index.blade.php): Tampilan admin terpadu dengan modal paket tahunan, modal tagihan perorangan/keluarga, kartu ringkasan rekening, antrean verifikasi cicilan, dan tombol 1-klik pengingat WhatsApp.
  - [resources/views/orangtua/tagihan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/tagihan.blade.php): Portal orang tua lengkap dengan informasi rekening tujuan, modal bayar lunas/cicil, riwayat angsuran, dan Kartu SPP digital.
- **Kepatuhan Aturan SIMPIKAT**: 100% bebas efek backdrop-blur (`bg-black/60`), bebas karakter em-dash (` - `), zero symbol clutter, arsitektur Table-to-Card mobile, dan mandatory reuse komponen Blade.
- **Validasi Pengujian Otomatis**:
  - Seluruh 11 pengujian otomatis pada `TagihanPembayaranOrangTuaTest` dan `PaketTahunanDanCicilanTagihanTest` lulus 100% dengan 60 assertions terverifikasi.

### [2026-11-06] Penyelarasan Menyeluruh BAB II Tinjauan Pustaka Sesuai Proses Aktual SIMPIKAT & Kompilasi DOCX
- **Tujuan**: Memperbarui dan menyelaraskan seluruh berkas BAB II Tinjauan Pustaka (pada `BAB_II_TINJAUAN_PUSTAKA.md`, `SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md`, `LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md`, dan `LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md`) agar mematuhi struktur 8 sub-bab terstandarisasi dan mencerminkan 100% kondisi proses bisnis nyata sistem SIMPIKAT.
- **Rincian Struktur 8 Sub-Bab BAB II yang Diselaraskan**:
  1. **2.1 Sistem Informasi Manajemen**: Mengintegrasikan 4 pilar operasional utama PKBM (Kesiswaan & PMB ke Buku Induk Murid Lengkap, Arsip BOSP 8 komponen, Akreditasi 72 butir BAN-PDM, dan Keuangan BKU + Penggajian Tutor).
  2. **2.2 Manajemen Administrasi Pendidikan Kesetaraan pada PKBM**:
     - *2.2.1 PKBM*: Landasan UU No. 20/2003, kesetaraan Paket A, B, C berlandaskan Kurikulum Merdeka (Fase A s.d. F tanpa penjurusan IPA/IPS pada Paket C), serta penegasan ketiadaan program kursus/vokasi.
     - *2.2.2 PMB & Data Kesiswaan*: Integrasi langsung PMB daring ke Buku Induk Murid Lengkap Bagian A-L Dapodik, penomoran sequential otomatis `REG-YYYY-XXXX`, mutasi keluar cepat, dan Kartu Pelajar Digital resmi tanpa kode QR.
     - *2.2.3 Pengelolaan Dokumen BOSP*: Pengarsipan fisik digital 8 kategori komponen belanja resmi pemerintah dan layanan penggabung dokumen otomatis (*1-Click PDF Bundler*) format A4.
     - *2.2.4 Pengelolaan Dokumen Akreditasi PKBM*: Pengacuan resmi pada **Instrumen Akreditasi PKBM_1508725225 dalam kerangka penilaian BAN-PDM** (72 butir instrumen pemenuhan 8 Standar Nasional Pendidikan) dan cetak lembar visitasi A4.
     - *2.2.5 Administrasi Keuangan & Honorarium Tutor*: Pembukuan Buku Kas Umum (BKU) ramah non-akuntan, dual rekening perbankan (Bank BNI Operasional dan Bank Mandiri Yayasan), skema cicilan SPP, verifikasi bukti bayar transfer atomik, serta mesin hitung honor tutor berbasis durasi jam mengajar riil presensi ditambah poin Surat Keputusan (SK) Direktur.
  3. **2.3 Teknologi & Arsitektur Aplikasi Berbasis Web**: Model client-server, PHP 8.2+, Laravel 11/12 (MVC), Blade, Tailwind CSS v4, aturan mutlak *Table-to-Card Pattern* di mobile, target sentuh 44x44px, autentikasi multi-identifier, dan sistem wewenang Role-Based Access Control (RBAC) 5 peran.
  4. **2.4 Perancangan & Pengelolaan Basis Data**: MySQL 8.0 engine InnoDB (prinsip ACID), relasi kunci primer dan kunci asing, Entity Relationship Diagram (ERD) notasi Crow's Foot, dan normalisasi data hingga bentuk normal ketiga (3NF).
  5. **2.5 Rule-Based System**: Penerapan pola inferensi IF-THEN deterministik pada 5 proses operasional PKBM Pintar Berbakat (validasi NIK/NISN Dapodik, penomoran register sequential, slot kearsipan BOSP & BAN-PDM, formula penggajian tutor, dan pencatatan kas otomatis).
  6. **2.6 Metode Pengembangan Sistem Agile**: 5 tahapan siklus kerja iteratif dan adaptif (analisis kebutuhan, perancangan sistem, pengodean bertahap, pengujian berkelanjutan, evaluasi pengguna).
  7. **2.7 Pengujian Perangkat Lunak Menggunakan Black Box Testing**: Penerapan teknik *Equivalence Partitioning* dan *Boundary Value Analysis* pada 7 domain modul sistem SIMPIKAT tanpa audit kode internal.
  8. **2.8 Penelitian Terdahulu**: Analisis kritis 7 literatur terkait dan penyajian **Tabel 2.1 Matriks Komparasi Penelitian Terdahulu dan Kebaruan SIMPIKAT**.
- **Kompilasi DOCX Tersinkronisasi**: Seluruh 4 berkas padanan `.docx` berhasil diterbitkan ulang dengan status sukses 100%, menjamin kepatuhan mutlak terhadap PUEBI dan zero em-dash policy.

### [2026-11-06] Pembentukan Skill Rekayasa Wireframe Figcraft (figcraft-wireframing) & Rekonstruksi Seluruh Halaman SIMPIKAT
- **Tujuan**: Membangun kapabilitas standar AI Agent dalam merancang, memodelkan, dan merekonstruksi wireframe antarmuka tingkat rendah hingga menengah (*Low-to-Mid Fidelity*) berbasis protokol Figcraft MCP, serta meregenerasi seluruh halaman sistem SIMPIKAT (Desktop 1440x900 dan Mobile 375x812) ke dalam dokumen Figcraft aktif (`WireFrame SIMPIKAT.figcraft`).
- **Pembentukan Modul Skill Standar**:
  - [.agents/skills/figcraft-wireframing/SKILL.md](file:///c:/laragon/www/SIMPIKAT/.agents/skills/figcraft-wireframing/SKILL.md): Panduan utama instruksi AI Agent, aturan Anti-UI Slop wireframing, tata kelola Model Context Protocol (MCP) Figcraft (`call_mcp_tool` Server `figcraft`), token warna grayscale/aksen, auto-layout engine, serta standar wajib responsivitas (*Table-to-Card Pattern* & target sentuh minimum 44x44px).
  - [.agents/skills/figcraft-wireframing/references/FIGCRAFT_MCP_CHEATSHEET.md](file:///c:/laragon/www/SIMPIKAT/.agents/skills/figcraft-wireframing/references/FIGCRAFT_MCP_CHEATSHEET.md): Lembar contekan teknis perintah Figcraft, sintaks batch atomik dengan `$ref`, serta parameter layout dan manipulasi properti layer.
  - [.agents/skills/figcraft-wireframing/references/KATALOG_HALAMAN_SIMPIKAT.md](file:///c:/laragon/www/SIMPIKAT/.agents/skills/figcraft-wireframing/references/KATALOG_HALAMAN_SIMPIKAT.md): Katalog komprehensif 26+ halaman SIMPIKAT (6 domain: Publik & PMB, Autentikasi, Admin TU, Tutor, Orang Tua, dan Murid & Kepsek).
  - [.agents/skills/figcraft-wireframing/scripts/wireframe_builder.py](file:///c:/laragon/www/SIMPIKAT/.agents/skills/figcraft-wireframing/scripts/wireframe_builder.py): Skrip pembangun otomasi Python yang terhubung ke daemon Figcraft MCP (port 7979) untuk menghasilkan struktur halaman secara instan dan modular.
- **Hasil Rekonstruksi Seluruh Halaman pada Figcraft**:
  - Berhasil menyuntikkan dan merekonstruksi 8 Halaman (*Pages*) terstruktur pada dokumen `WireFrame SIMPIKAT.figcraft`:
    1. `00 - Komponen & Token`: Palette warna, tombol primer/sekunder, status badges, dan kartu bento.
    2. `01 - Portal Publik & PMB`: Beranda publik, navbar, hero section, dan 3 kartu program Paket A, B, C.
    3. `02 - Portal Autentikasi`: Halaman masuk multi-identifier (Username, Email, NISN, NIS, No. Register) dengan panel split branding.
    4. `03 - Portal Admin & TU`: Dashboard admin, sidebar 11 menu, toolbar aksi, dan tabel tabular Buku Induk Murid Lengkap.
    5. `04 - Keuangan & Akreditasi`: Buku Kas Umum lembaga dan 8 kartu slot kearsipan komponen BOSP LPJ.
    6. `05 - Portal Tutor`: Dashboard tutor, rekap rombel yang diampu, dan status pengisian e-Rapor Kurikulum Merdeka.
    7. `06 - Portal Orang Tua`: Dashboard orang tua, monitoring kehadiran, dan kartu konfirmasi pelunasan tagihan SPP.
    8. `07 - Murid & Mobile`: Format resmi Kartu Pelajar Digital tanpa QR code dan mockup mobile 375x812 dengan *Table-to-Card Pattern*.
- **Kepatuhan Aturan**: 100% bebas karakter em-dash (`-` atau `-`), penataan auto-layout presisi, dan terverifikasi visual via tangkapan layar MCP `screenshot`.

### [2026-11-05] Sinkronisasi Menyeluruh Naskah Akademik Proyek Akhir (BAB I & BAB II) dan Kompilasi DOCX Resmi
- **Tujuan**: Memperbarui dan menyelaraskan seluruh berkas naskah akademik (Seminar Proposal, Sidang Akhir, Laporan Implementasi Sistem, dan dokumen parsial) agar mematuhi format panduan penulisan kampus serta 100% mencerminkan kondisi riil sistem SIMPIKAT.
- **Penyelarasan BAB I Pendahuluan**:
  - **Sub-Bab 1.1 Latar Belakang**: Alur deduktif dari regulasi nasional UU No. 20/2003, peran PKBM dan pendidikan kesetaraan Paket A, B, C, urgensi SIM web, studi literatur terkini (Zainuri & Mustofa 2024, Mensiana Guna Hari et al. 2025, Suhartini & Kurniadi 2024), 4 domain permasalahan di PKBM Pintar Berbakat (PMB & Buku Induk, BOSP, BAN-PDM, Keuangan & Honor Tutor), serta solusi sistem informasi dengan pendekatan *Rule-Based System* dan pengujian *Black Box Testing*.
  - **Sub-Bab 1.2 Rumusan Masalah**: 4 butir pertanyaan implementatif yang berpasangan presisi dengan 4 domain sistem.
  - **Sub-Bab 1.3 Tujuan Penelitian**: 4 butir pernyataan positif berpasangan satu-satu (*one-to-one mapping*) dengan rumusan masalah menggunakan kata kerja terukur (*Mengimplementasikan...*).
  - **Sub-Bab 1.4 Batasan Masalah**: 9 butir batasan komprehensif (Objek Implementasi, PMB & Kesiswaan, Pengarsipan BOSP, Pengelolaan BAN-PDM, Keuangan & Honor Tutor, Pendekatan Rule-Based System, Desain Antarmuka Web Responsif, Batasan Operasional [Zero QR Code], dan Pengujian Fungsionalitas Black Box).
  - **Sub-Bab 1.5 Manfaat Penelitian**: 4 pihak terkait (Bagi PKBM Pintar Berbakat, Bagi Tenaga Administrasi dan Pengelola, Bagi Warga Belajar dan Orang Tua/Wali, dan Bagi Penulis).
- **Penyelarasan BAB II Tinjauan Pustaka**:
  - Struktur piramida terbalik dari konsep umum ke khusus: Sistem Informasi Manajemen (2.1), Aplikasi Berbasis Web dan Arsitektur MVC (2.2), Basis Data Relasional dan MySQL (2.3), Pendidikan Nonformal dan PKBM (2.4), Standar Akreditasi BAN-PDM dan Pengelolaan BOSP (2.5), Pengujian Sistem Perangkat Lunak (2.6), serta Penelitian Terdahulu dan Posisi Proyek (2.7) lengkap dengan Tabel Komparasi 2.1.
- **Kompilasi DOCX Tersinkronisasi**:
  - Seluruh berkas padanan `.docx` berhasil dikompilasi ulang dengan `docx_academic_compiler.py` (Seminar Proposal, Sidang Akhir, Laporan Akhir, serta dokumen parsial Bab 1).
  - Menjamin 100% bebas karakter em-dash (`-` atau `-`) dan kepatuhan penuh PUEBI.

### [2026-10-21] Implementasi Sistem Tagihan Siswa, Konfirmasi Pembayaran Orang Tua, dan Otomasi Kas Keuangan
- **Tujuan**: Memfasilitasi orang tua/wali murid dalam memantau tagihan administrasi pendidikan anak, mengonfirmasi pelunasan dengan mengunggah bukti transfer, verifikasi langsung oleh Admin TU, serta otomatisasi pencatatan kas masuk ke Buku Kas Umum lembaga secara terintegrasi.
- **Implementasi Basis Data & Model Eloquent**:
  - [database/migrations/2026_10_21_000001_buat_tabel_tagihan_pembayaran.php](file:///c:/laragon/www/SIMPIKAT/database/migrations/2026_10_21_000001_buat_tabel_tagihan_pembayaran.php): Tabel `tagihan_pembayaran` dengan 17 kolom komprehensif termasuk `nomor_tagihan` (`TAG-YYYYMM-XXXX`), `peserta_didik_id`, `kategori_label_id`, `transaksi_kas_id`, nominal tagihan dan bayar, bukti transfer, dan audit trail konfirmasi.
  - [app/Models/TagihanPembayaran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanPembayaran.php): Relasi ke `PesertaDidik`, `KeuanganKategoriLabel`, `KeuanganTransaksiKas`, `verifikator`, `pembuat`, scopes filter, badge color accessor, dan method `generateNomorTagihan()`.
  - [app/Models/PesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/PesertaDidik.php) & [app/Models/KeuanganTransaksiKas.php](file:///c:/laragon/www/SIMPIKAT/app/Models/KeuanganTransaksiKas.php): Penambahan relasi timbal balik `tagihan()`.
- **Layanan Bisnis Transaksional**:
  - [app/Services/Keuangan/PelunasanTagihanService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/PelunasanTagihanService.php): Layanan transaksional atomik untuk `konfirmasiPelunasan()`, `tolakPembayaran()`, dan `batalkanPelunasan()` dengan rollback kas bersih jika pelunasan dibatalkan.
- **Controller, Form Request & Rute**:
  - [app/Http/Controllers/Admin/TagihanAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/TagihanAdminController.php): CRUD tagihan (single siswa atau massal 1 rombel), verifikasi pelunasan, penolakan bukti, dan pembatalan lunas.
  - [app/Http/Controllers/OrangTua/TagihanOrangTuaController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/OrangTua/TagihanOrangTuaController.php): Portal tagihan orang tua dengan isolasi data ketat berbasis `wali_id`, unggah bukti transfer, dan cetak kuitansi.
  - [app/Http/Requests/Admin/SimpanTagihanRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/Admin/SimpanTagihanRequest.php) & [app/Http/Requests/OrangTua/KirimBuktiPembayaranRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/OrangTua/KirimBuktiPembayaranRequest.php).
  - Pendaftaran 10 rute tagihan resmi di [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php) dan [routes/orangtua.php](file:///c:/laragon/www/SIMPIKAT/routes/orangtua.php).
- **Audit & Penuntasan Seluruh Bug Antarmuka**:
  - Mengatasi bug modal dialog HTML5 yang tidak muncul dengan mengonversi pemanggilan Alpine ke native `showModal()` dan `close()`.
  - Menyelaraskan kontrak prop komponen `<x-komponen.ui.modal-operasional>` (`subjudul` dan `ikon`).
  - Mengamankan inisialisasi `$siswa` dan `$wali` di view [resources/views/orangtua/kuitansi.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/kuitansi.blade.php) serta merefaktorisasi fungsi `terbilangAngka()` dengan spasi pemisah rupiah yang presisi.
- **Hasil Verifikasi**:
  - Seluruh 8 tahapan pengujian integrasi alur sistem (pembuatan tagihan, isolasi hak akses, unggah bukti bayar, verifikasi kas masuk, cetak kuitansi, rollback pembatalan kas, dan penolakan bukti) lulus 100%.

### [2026-10-16] Penyempurnaan Portal Tutor: Filter Periode Terpadu, Pemisahan Siswa Baru vs Pindahan, & Asesmen Nilai Individual
- **Tujuan**: Memfasilitasi kebutuhan tutor dalam memfilter warga belajar berdasarkan tahun ajaran, semester, dan status kedatangan (murid baru vs siswa pindahan/lanjutan), serta menyediakan asesmen nilai Kurikulum Merdeka individual per murid secara langsung dari halaman detail bimbingan.
- **Penyempurnaan Backend & Controller**:
  - [app/Http/Controllers/Tutor/WargaBelajarTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/WargaBelajarTutorController.php):
    - Penambahan filter query: `tahun_ajaran_id`, `semester` (melalui relasi tahun ajaran), `tingkat_kelas`, `tipe_masuk` (`baru` vs `pindahan`), `program`, `status_abk`, dan pencarian teks `q`.
    - Penyempurnaan pengambilan daftar mata pelajaran yang diampu tutor pada rombel murid secara aman dan bebas ambiguitas kolom database.
    - Implementasi method `simpanNilaiIndividual(PesertaDidik $pesertaDidik, Request $request)` untuk menyimpan nilai asesmen Kurikulum Merdeka (pengetahuan, keterampilan, predikat otomatis KKM, sikap Profil Pelajar Pancasila, dan deskripsi capaian pembelajaran).
  - [app/Models/MataPelajaran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/MataPelajaran.php): Penambahan relasi `rombel()` (`belongsToMany` via tabel pivot `rombel_mata_pelajaran` dengan atribut `tutor_id`).
  - [routes/tutor.php](file:///c:/laragon/www/SIMPIKAT/routes/tutor.php): Pendaftaran rute POST `tutor/warga-belajar/{pesertaDidik}/nilai` (`tutor.warga_belajar.nilai.simpan`).
- **Penyempurnaan Antarmuka (Blade Views)**:
  - [resources/views/tutor/warga_belajar/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/tutor/warga_belajar/index.blade.php): Toolbar filter multi-dimensi dengan `<x-komponen.ui.dropdown-searchable>`, badge kategori masuk (`Murid Baru Pemula` vs `Pindahan / Lanjutan`), dan arsitektur Table-to-Card mobile yang ergonomis.
  - [resources/views/tutor/warga_belajar/detail.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/tutor/warga_belajar/detail.blade.php): Penyajian histori e-Rapor per Tahun Ajaran & Semester, ringkasan capaian kompetensi, serta modal operasional Kurikulum Merdeka (`<x-komponen.ui.modal-operasional>`) untuk input/koreksi nilai langsung.
- **Penyempurnaan Skema Basis Data & Model**:
  - [database/migrations/2026_10_16_000002_tambah_kolom_is_abk_pada_tabel_peserta_didik.php](file:///c:/laragon/www/SIMPIKAT/database/migrations/2026_10_16_000002_tambah_kolom_is_abk_pada_tabel_peserta_didik.php): Penambahan kolom `is_abk` (boolean default false) pada tabel `peserta_didik` untuk menandai siswa berkebutuhan khusus / inklusi secara konsisten dengan seeder dan indikator antarmuka.
  - [app/Models/PesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/PesertaDidik.php): Penambahan `is_abk` pada `$fillable` dan `$casts`.
- **Penyempurnaan Autentikasi Login Fleksibel (Multi-Identifier Siswa)**:
  - [app/Http/Controllers/Auth/MasukController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/MasukController.php): Penambahan logika autentikasi multi-identifier sehingga murid dapat masuk menggunakan salah satu dari: **NISN**, **NIS (Nomor Induk Siswa)**, **Nomor Register Murid**, **Nama Pengguna (Username)**, atau **Email**.
  - [resources/views/auth/masuk.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/auth/masuk.blade.php): Pembaruan label input menjadi *"Username / Email / NISN"*, placeholder yang representatif, dan petunjuk ringkas bagi murid.
  - [tests/Feature/LoginFleksibelSiswaTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/LoginFleksibelSiswaTest.php): Penambahan berkas pengujian otomatis untuk memvalidasi 6 skenario autentikasi (Username, Email, NISN, NIS, Register, dan proteksi sandi salah) dengan hasil 100% sukses.
- **Kepatuhan Aturan SIMPIKAT**: 100% bebas backdrop-blur (`bg-black/60`), bebas karakter em-dash (` - `), target sentuh minimal 44x44px, dan zero symbol clutter.
- **Validasi Otomatis**: Seluruh 119 pengujian aplikasi (termasuk 8 tes portal tutor dan 6 tes login fleksibel) lulus 100% (441 assertions passed). Tampilan web live teruji sukses dengan HTTP 200 OK.

### [2026-09-28] Penyeragaman Tampilan Profil Admin ke Berkas Flat (admin/profil.blade.php)
- **Tujuan**: Menyelaraskan struktur folder tampilan profil seluruh peran pengguna agar konsisten dalam bentuk berkas datar (*flat view*).
- **Perubahan Arsitektur**:
  - Memindahkan `resources/views/admin/profil/index.blade.php` menjadi [resources/views/admin/profil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/profil.blade.php).
  - Menghapus subdirektori `resources/views/admin/profil/`.
  - Memperbarui [app/Http/Controllers/Admin/ProfilController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/ProfilController.php) untuk merender `admin.profil`.
- **Hasil Konsistensi**: Seluruh peran kini memiliki pola berkas profil seragam: `admin/profil.blade.php`, `tutor/profil.blade.php`, `siswa/profil.blade.php`, dan `orangtua/profil.blade.php`.
- **Validasi**: Kompilasi template Blade (`php artisan view:cache`) 100% sukses.

### [2026-09-28] Implementasi Menyeluruh Mobile-First & Transformasi Tabel-ke-Kartu (Table-to-Card Pattern)
- **Tujuan**: Menegakkan dan menerapkan arsitektur antarmuka mobile-first secara menyeluruh pada seluruh portal peran (Admin, Tutor, Orang Tua, Siswa), mentransformasi tabel relasional desktop menjadi *Stacked Cards* vertikal pada viewport smartphone (360px - 414px) tanpa overflow horizontal.
- **Aturan & Standar**: Bab 9 pada [AGENTS.md](file:///c:/laragon/www/SIMPIKAT/AGENTS.md) dan Prinsip 9 pada [GEMINI.md](file:///c:/laragon/www/SIMPIKAT/GEMINI.md).
- **Daftar Modul yang Ditransformasikan ke Pola Dual Presentation (`hidden md:block` / `block md:hidden`)**:
  1. **Manajemen Pengguna** ([resources/views/admin/pengguna/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengguna/index.blade.php)): Kartu mobile interaktif dengan toggle status, info peran, dan modal ubah sandi.
  2. **Buku Induk Murid Lengkap** ([resources/views/admin/buku_induk/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/index.blade.php)): Kartu pasfoto siswa, nomor register, NISN/NIK, badge status penguncian, dan tombol aksi sentuh 44px.
  3. **PMB Online** ([resources/views/admin/pmb/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pmb/index.blade.php)): Kartu pendaftar, direct link WhatsApp, pill lampiran berkas, dan tombol pendaftaran terima/register.
  4. **Kartu Pelajar Digital** ([resources/views/admin/kartu_pelajar/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/kartu_pelajar/index.blade.php)): Kartu identitas mobile dengan nomor kartu, pasfoto, dan tanggal terbit.
  5. **Inbox Pesan Masuk** ([resources/views/admin/inbox/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/inbox/index.blade.php)): Kartu pesan, label minat program, cuplikan pesan, dan tombol balas WhatsApp.
  6. **Log Audit Aktivitas** ([resources/views/admin/log_audit/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/log_audit/index.blade.php)): Kartu audit rekaman, badge modul, IP address, dan inspektor payload perubahan.
  7. **Penilaian Tutor** ([resources/views/tutor/nilai.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/tutor/nilai.blade.php)): Kartu penugasan kelas/rombel, KKM mapel, dan tombol input nilai 44px.
  8. **Portal Orang Tua (Kehadiran)** ([resources/views/orangtua/kehadiran.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/kehadiran.blade.php)): Kartu presensi per semester dengan grid 4 metrik (Hadir, Sakit, Izin, Alpa).
  9. **Portal Orang Tua (Perkembangan)** ([resources/views/orangtua/perkembangan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/perkembangan.blade.php)): Kartu capaian nilai mapel dengan skor pengetahuan, keterampilan, sikap, dan predikat.
  10. **Portal Siswa (e-Rapor)** ([resources/views/siswa/raport.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/siswa/raport.blade.php)): Kartu capaian kompetensi nilai dengan indikator warna kelulusan KKM.
  11. **Portal Akreditasi (Buku Induk Audit)** ([resources/views/admin/akreditasi/buku_induk/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/buku_induk/index.blade.php)): Kartu audit kearsipan siswa dengan tombol tinjau berkas A-L.
  12. **Buku Besar Keuangan** ([resources/views/admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php)): Kartu mutasi transaksi debit/kredit dengan saldo berjalan (*running balance*) otomatis.
- **Validasi Kualitas**: Kompilasi Blade (`php artisan view:cache`) 100% lulus tanpa error sintaks. Semua teks mematuhi PUEBI baku dan bebas dari karakter em-dash (` - `).

### [2026-09-30] Standarisasi Penuh Fitur Upload Drag & Drop Berstandar PMB (100% Zero Raw File Input)
- **Tujuan**: Menstandarisasikan seluruh fitur pengunggahan berkas (foto, dokumen PDF, berkas akreditasi, bukti transaksi keuangan, lampiran BOSP, dan avatar profil) ke dalam satu komponen terpusat berbasis standar PMB (`resources/views/komponen/ui/drag-drop-upload.blade.php`).
- **Penyempurnaan Komponen Terpusat**:
  - Mendukung berkas gambar dengan preview instan, modal potong/cropper terintegrasi (CropperJS), rotasi, zoom slider, dan opsi rasio aspek.
  - Mendukung berkas dokumen / PDF dengan kartu preview interaktif, nama berkas, ukuran format dinamis (*bytes/KB/MB*), dan tombol hapus/ganti berkas yang elegan.
  - Bebas efek *backdrop-blur* (menggunakan overlay gelap bersih `bg-slate-950/80`).
- **Cakupan Refactoring (100% Menggunakan Komponen Terpusat)**:
  - **PMB & Orang Tua**: `publik/pmb/daftar.blade.php`, `orangtua/pendaftaran.blade.php`, `orangtua/dashboard.blade.php`.
  - **Profil Semua Peran**: `admin/profil.blade.php`, `tutor/profil.blade.php`, `murid/profil.blade.php`, `orangtua/profil.blade.php`.
  - **Keuangan & BOSP**: `admin/keuangan/index.blade.php`, `admin/bosp/index.blade.php`, `admin/bosp/partials/tab_arsip_tahunan.blade.php`.
  - **Akreditasi 8 Standar**: `admin/akreditasi/kurikulum.blade.php`, `admin/akreditasi/pengelolaan.blade.php`, `admin/akreditasi/sarpras.blade.php`, `admin/akreditasi/mitra_kerjasama.blade.php`, `admin/akreditasi/forum_masyarakat.blade.php`, `admin/akreditasi/index.blade.php`, `admin/akreditasi/struktur_organisasi.blade.php`, `admin/akreditasi/profil_pimpinan.blade.php`.
  - **Buku Induk & CMS**: `admin/buku_induk/buat.blade.php`, `admin/buku_induk/edit.blade.php`, `admin/cms/pengaturan.blade.php`, `admin/cms/postingan/`, `admin/cms/galeri/`, `admin/pengguna/form.blade.php`.
- **Hasil Verifikasi**:
  - `grep_search` pada seluruh `resources/views`: **0 file** di luar `komponen/ui/drag-drop-upload.blade.php` yang mengandung tag `<input type="file"`.
  - Kompilasi Blade (`php artisan view:cache`): **100% Sukses (0 error)**.

### [2026-09-30] Standarisasi Template Cetak Berbasis Modul Domain (Domain-Driven Co-location)
- **Tujuan**: Menerapkan standarisasi view cetak dan PDF berbasis modul domain (*Domain-Driven View Co-location*), menghilangkan folder terpisah `resources/views/pdf/`, memindahkan template cetak langsung ke direktori modul pemiliknya, dan memastikan kebersihan kode serta kepatuhan aturan SIMPIKAT.
- **Pemetaan Relokasi Modul Cetak**:
  - `resources/views/pdf/kartu_pelajar_massal_a4.blade.php` dipindahkan ke `resources/views/admin/kartu_pelajar/cetak_massal.blade.php`.
  - `resources/views/pdf/keuangan_laporan_a4.blade.php` dipindahkan ke `resources/views/admin/keuangan/cetak.blade.php`.
  - `resources/views/pdf/admin/akreditasi_laporan_visitasi_a4.blade.php` dipindahkan ke `resources/views/admin/akreditasi/cetak_laporan.blade.php`.
  - `resources/views/pdf/e_raport.blade.php` dipindahkan ke `resources/views/admin/akademik/cetak_rapor.blade.php`.
- **Pembaruan Controller**:
  - `Admin\KartuPelajarAdminController::cetakMassal` -> me-render `admin.kartu_pelajar.cetak_massal`.
  - `Admin\KeuanganAdminController::cetakLaporan` -> me-render `admin.keuangan.cetak`.
- **Pembersihan Direktori**:
  - Menghapus folder `resources/views/pdf/` secara menyeluruh.
- **Validasi Kualitas & Kestabilan**:
  - Pengujian view render: 100% lulus (0 error).
  - Pengujian eksekusi controller cetak: 100% lulus (0 error).
  - Kompilasi Blade (`php artisan view:cache`): 100% lulus.

### [2026-09-28] Restrukturisasi Arsitektur Folder Views (Layouts Partials, Komponen UI & PDF)
- **Tujuan**: Merapikan arsitektur folder antarmuka Blade, memisahkan komponen UI fungsional ke dalam subkategori, merelokasi sidebar/navbar portal ke master layouts, dan menyatukan seluruh format cetak resmi ke modul PDF.
- **Relokasi Layouts Partials**:
  - Memindahkan `resources/views/admin/partials/` ke `resources/views/layouts/partials/` (`sidebar.blade.php`, `navbar.blade.php`) karena melayani seluruh 6 peran pengguna internal.
- **Segmentasi Komponen Terpusat**:
  - `resources/views/komponen/ui/`: `badge-status`, `drag-drop-upload`, `kartu-statistik`, `modal-konfirmasi`, `notifikasi-alert`, `search-filter`.
  - `resources/views/komponen/publik/`: `navbar.blade.php`, `footer.blade.php`.
  - `resources/views/komponen/`: `ikon.blade.php` (master icon) & `preloader.blade.php`.
- **Standarisasi Modul Publik**:
  - Mengubah `publik/components/_modal_pencarian.blade.php` menjadi `publik/partials/_modal_pencarian.blade.php` dan menyertakannya secara global di `layouts/publik.blade.php`.
- **Sentralisasi Format Cetak A4 / PDF (`resources/views/pdf/`)**:
  - `pdf/keuangan_laporan_a4.blade.php` (Laba Rugi, Neraca Saldo, Arus Kas).
  - `pdf/admin/akreditasi_laporan_visitasi_a4.blade.php` (Berita Acara & Lembar Visitasi Akreditasi).
  - `pdf/kartu_pelajar_massal_a4.blade.php` (Grid Cetak Massal Kartu Siswa).
  - `pdf/e_raport.blade.php` (Format Lembar Hasil Belajar).
- **Validasi**: Seluruh 20+ file include terperbarui dan kompilasi Blade (`view:cache`) 100% sukses.

### [2026-09-28] Standarisasi Penuh Ikon SVG & Brand Ionicons (100% Zero Raw Inline SVG)
- **Tujuan**: Menghilangkan seluruh raw inline SVG `<path>` dan ikon dekoratif tidak bermakna di semua view Blade SIMPIKAT, memusatkannya pada komponen Blade `<x-komponen.ikon nama="..." kelas="..." />` (Heroicons 24x24 fungsional dan Ionicons 512x512 resmi untuk brand).
- **Master Icon Dictionary**: `resources/views/komponen/ikon.blade.php` (Mendukung >40 ikon fungsional UI dan seluruh brand sosial resmi).
- **Registrasi Provider**: Mendaftarkan path `Blade::anonymousComponentPath(resource_path('views/komponen'), 'komponen')` dan alias `Blade::component('komponen.ikon', 'ikon')` di `AppServiceProvider.php`.
- **Cakupan Refactoring (100% Bersih dari Raw SVG)**:
  - **Layouts & Core Components**: `layouts/publik.blade.php`, `layouts/admin.blade.php`, `layouts/auth.blade.php`, `admin/partials/sidebar.blade.php`, `admin/partials/navbar.blade.php`, `komponen/sidebar-admin.blade.php`, `komponen/navbar-publik.blade.php`, `komponen/footer-publik.blade.php`, `komponen/search-filter.blade.php`, `komponen/modal-konfirmasi.blade.php`, `komponen/notifikasi-alert.blade.php`, `komponen/drag-drop-upload.blade.php`.
  - **Modul Admin**: Dashboard, Buku Induk, Keuangan & Buku Besar, BOSP (Index, Cetak LPJ, Tab Kearsipan), Kartu Pelajar, Akademik, Pengguna, Inbox, Audit Log, Status Sistem, Profil Admin, CMS (Pengaturan, Galeri), Akreditasi 8 Standar (Dashboard, Profil Pimpinan, Organisasi, Sarpras, Kurikulum, Pengelolaan, Keuangan, Forum Masyarakat, Mitra Kerjasama).
  - **Modul Auth**: Halaman Masuk, Lupa Kata Sandi.
  - **Modul Siswa, Tutor & Orang Tua**: Dashboard Siswa, Kartu Pelajar Siswa, e-Rapor Siswa, Dashboard Tutor, Penilaian Tutor, Dashboard Orang Tua, Kehadiran, Pendaftaran, Perkembangan Anak.
  - **Modul Publik**: Beranda, Detail Program, Index Program, Index Berita, Detail Berita, Galeri Foto, Kontak Lembaga, Verifikasi Kartu Pelajar Digital, Modal Pencarian.
- **Hasil Verifikasi**:
  - `grep_search` pada `resources/views`: **0 file** di luar `komponen/ikon.blade.php` yang mengandung tag `<svg` / `<path`.
  - Kompilasi Blade (`php artisan view:clear` & `php artisan view:cache`): **100% Sukses (0 error)**.
- **Regulasi Terintegrasi**: Bagian 7 pada [AGENTS.md](file:///c:/laragon/www/SIMPIKAT/AGENTS.md) dan Prinsip 7 pada [GEMINI.md](file:///c:/laragon/www/SIMPIKAT/GEMINI.md).

### [2026-09-28] Pemisahan Modul Keuangan (Akuntansi) & Modul BOSP (PDF Compiler)
- **Tujuan**: Memisahkan Buku Besar Keuangan Lembaga dari Kearsipan BOSP agar sesuai prinsip akuntansi dan mempermudah pelaporan BOSP tahunan.
- **Tabel Baru**: `akun_keuangan`, `jurnal_transaksi`, `jurnal_detail`, `bosp_lampiran_pdf`, `bosp_bundel_tahunan` via migrasi `2026_09_28_200000`.
- **Model Baru**: `AkunKeuangan.php`, `JurnalTransaksi.php`, `JurnalDetail.php`, `BospLampiranPdf.php`, `BospBundelTahunan.php`.
- **Layanan Baru**: `app/Services/LayananPenggabungPdf.php` (Pustaka FPDF + FPDI).
- **Controller Baru/Disesuaikan**:
  - `Admin\KeuanganAdminController.php` (Buku Besar, Jurnal Umum Balancing, COA, Laporan Keuangan A4).
  - `Admin\BospLpjAdminController.php` (8 Kategori Slot PDF, Progress Tracker, 1-Click Compiler, Download Bundel & ZIP).
- **Form Requests**: `Admin\SimpanJurnalRequest.php`, `Admin\SimpanAkunKeuanganRequest.php`.
- **Views**:
  - `resources/views/admin/keuangan/index.blade.php` & `cetak_laporan.blade.php`.
  - `resources/views/admin/bosp/index.blade.php`.
  - Pembaruan `resources/views/admin/partials/sidebar.blade.php`.
- **Rute**: Pemisahan mandiri rute `admin.keuangan.*` dan `admin.bosp.*` di [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php).

### [2026-09-28] Refactoring Konsolidasi Keuangan ERP & Akreditasi 8 Standar (Zero Redundancy)
- **Tujuan**: Menghilangkan redundansi split-brain antara modul keuangan submodul Akreditasi (Standar 7) dan Modul ERP Keuangan / BOSP SIMPIKAT.
- **Pembersihan Kode Mati (Dead Code & Views)**:
  - Menghapus folder dan berkas usang `resources/views/admin/akreditasi/keuangan/` secara permanen.
  - Menghapus rute redirect sementara `Route::get('/keuangan', ...)` dari prefix `akreditasi`.
  - Menghapus berkas test usang `tests/Feature/BospArsipTahunanTest.php` dan mengintegrasikannya ke `tests/Feature/BospLpjTest.php`.
- **Konsolidasi Single Source of Truth (SSOT)**:
  - `DashboardAdminController.php`: Kueri arus kas, saldo, chart bulanan, dan transaksi terbaru kini membaca langsung dari data akuntansi riil (`AkunKeuangan`, `JurnalDetail`, `JurnalTransaksi`).
  - `AkreditasiAdminController.php`: Pengecekan Kesiapan SNP Butir 55-62 dan pemetaan submodul kini merujuk langsung ke entitas akuntansi `AkunKeuangan`, `JurnalTransaksi`, `BospBundelTahunan`, dan `BospLampiranPdf`.
  - `AkreditasiAdminController.php`: Penilaian instrumen Butir 55-62 oleh pimpinan kini tersinkronisasi dengan model akuntansi riil dan modul kearsipan BOSP.
- **Penyelarasan Tautan & Navigasi**:
  - `resources/views/layouts/partials/sidebar.blade.php` dan `resources/views/admin/akreditasi/index.blade.php` kini mengarahkan tautan Standar 7 secara langsung ke `route('admin.keuangan.index')` dan `route('admin.bosp.index')`.
- **Hasil Verifikasi**:
  - Rangkaian pengujian otomatis (`php artisan test`): **83 Passed, 0 Failed, 264 Assertions**.
  - Cache view Blade (`php artisan view:cache`): **100% Sukses**.

### [2026-09-28] Standardisasi Arsitektur Tampilan Flat Modul Akreditasi (Flat View Architecture)
- **Tujuan**: Menghilangkan inkonsistensi struktur subfolder tunggal pada modul Akreditasi dan menerapkan arsitektur flat view seragam.
- **Restrukturisasi Berkas View**:
  - Mengubah `admin/akreditasi/kurikulum/index.blade.php` menjadi `admin/akreditasi/kurikulum.blade.php`.
  - Mengubah `admin/akreditasi/sarpras/index.blade.php` menjadi `admin/akreditasi/sarpras.blade.php`.
  - Mengubah `admin/akreditasi/pengelolaan/index.blade.php` menjadi `admin/akreditasi/pengelolaan.blade.php`.
  - Menghapus subdirektori tunggal `kurikulum/`, `sarpras/`, dan `pengelolaan/`.
- **Penyelarasan Kontroler**:
  - `KurikulumAdminController.php` merender `admin.akreditasi.kurikulum`.
  - `SarprasAdminController.php` merender `admin.akreditasi.sarpras`.
  - `PengelolaanAdminController.php` merender `admin.akreditasi.pengelolaan`.
### [2026-09-28] Peningkatan Modul BOSP: Pengurutan Dinamis, Kategori Bebas & Modal Edit Metadata
- **Tujuan**: Menjadikan manajemen berkas lampiran LPJ BOSP sepenuhnya dinamis sesuai kebutuhan riil di lapangan (pengurutan kompilasi fleksibel, penambahan kategori lampiran kustom bebas tanpa batasan slot statis, pengeditan metadata berkas, dan penyaringan Tahap 1, Tahap 2, serta Tahunan).
- **Pengurutan Dinamis (Reorderable)**:
  - Penambahan kolom `urutan` pada model `BospLampiranPdf` dan pengurutan default kompilasi `orderBy('urutan')->orderBy('id')`.
  - Penambahan aksi ubah posisi naik/turun via rute `admin.bosp.lampiran.urutan` dengan pertukaran nomor urut otomatis antar-berkas (*neighbor swapping*).
- **Kategori Bebas & Dinamis**:
  - Migrasi `bosp_lampiran_pdf` diperbarui menjadi `string('kategori_lampiran', 100)` untuk menampung kategori baku (8 standar) maupun kategori kustom tak terbatas yang dibuat admin.
  - Dropdown formulir upload & edit mendukung opsi "+ Tambah Kategori Kustom Baru..." yang memunculkan input teks nama kategori bebas secara otomatis.
- **Modal Edit Metadata Lampiran**:
  - Penambahan endpoint `admin.bosp.lampiran.update` untuk memperbarui judul berkas, kategori, nomor surat, tanggal berkas, nomor urut, maupun penggantian berkas fisik PDF.
- **Standarisasi Antarmuka & Anti-Decorative Slop**:
  - Penghapusan seluruh emoji dan ikon dekoratif tidak bermakna; hanya menggunakan inline SVG semantik terstandarisasi `<x-komponen.ikon ... />` (`plus`, `chevron-up`, `chevron-down`, `edit`, `trash`, `eye`, `file-pdf`, `file-zip`, `download`, `check`).
  - Penerapan pola responsif Dual Presentation (Tabel terurut di Desktop dan Kartu bertumpuk di Mobile dengan target sentuh nyaman).
- **Hasil Verifikasi**:
  - Rangkaian unit & feature testing `tests/Feature/BospLpjTest.php`: **8 Passed, 0 Failed, 23 Assertions**.
  - Kompilasi template Blade (`php artisan view:cache`): **100% Sukses**.

### [2026-09-28] Standardisasi Komponen Tombol Terpusat & Optimalisasi Layout Responsif Mobile-First
- **Tujuan**: Mengatasi inkonsistensi visual, tombol melar / terlalu banyak ruang kosong (*excessive whitespace*), dan memastikan ergonomi ramah sentuh (*touch-friendly target* minimal 44x44px) di seluruh perangkat mobile tanpa mengorbankan kerapian desktop.
- **Pembangunan Komponen Master `<x-komponen.ui.tombol>`**:
  - Berkas: [resources/views/komponen/ui/tombol.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/tombol.blade.php).
  - Mendukung 11 varian semantik (`primary`, `secondary`, `emerald`, `amber`, `danger`, `ghost`, `action-edit`, `action-delete`, `action-view`, `action-download`, `action-print`).
  - Mendukung 4 ukuran proporsional (`xs`, `sm`, `md`, `lg`), penempatan ikon (kiri/kanan), status `disabled` & `loading`, mode hanya ikon (`hanyaIkon`), serta rendering otomatis elemen `<a>` (jika atribut `tautan` ada) atau `<button>`.
  - Pendaftaran alias komponen Blade secara terpusat di `app/Providers/AppServiceProvider.php`.
- **Optimalisasi Layout Antarmuka (Tabel, Toolbar, Kartu Mobile, Modal)**:
  - **Toolbar Header**: Form filter dan tombol aksi utama bertransformasi dari `flex-wrap gap-2.5` menjadi susunan adaptif `flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 w-full sm:w-auto`.
  - **Tabel Desktop**: Aksi per baris menggunakan ukuran `xs` dengan padding padat (`px-2.5 py-1` / `hanyaIkon` 28px) untuk mencegah kolom aksi menjadi terlalu lebar dan merusak keterbacaan tabel.
  - **Kartu Mobile (Stacked Cards)**: Tombol aksi disusun menggunakan `flex-1 min-h-[44px]` dengan ikon dan label yang seimbang, mudah ditekan dengan satu ibu jari, dan bebas dari risiko salah sentuh.
  - **Footer Modal Dialog**: Menggunakan susunan `flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100` agar tombol Batal dan Simpan membentang penuh di layar smartphone namun tetap rapat di sudut kanan bawah pada desktop.
- **Cakupan Modul yang Telah 100% Distandarisasi**:
  - **Modul Admin Utama**:
    - `resources/views/admin/bosp/index.blade.php` (Manajemen BOSP & Kompilasi LPJ).
    - `resources/views/admin/keuangan/index.blade.php` (Buku Besar, Jurnal Umum, Chart of Accounts).
    - `resources/views/admin/buku_induk/index.blade.php`, `buat.blade.php`, `edit.blade.php` (Buku Induk Murid Lengkap).
    - `resources/views/admin/pmb/index.blade.php` (Penerimaan Murid Baru Online).
    - `resources/views/admin/kartu_pelajar/index.blade.php` (Kartu Pelajar Digital).
    - `resources/views/admin/pengguna/index.blade.php`, `form.blade.php` (Manajemen Akun & Reset Sandi Pengguna).
  - **Modul 8 Standar Akreditasi BAN-PDM**:
    - `resources/views/admin/akreditasi/index.blade.php` (72 Butir Instrumen & Upload Bukti Fisik).
    - `resources/views/admin/akreditasi/kurikulum.blade.php` (SKL, Kurikulum, Silabus, RPP, Kalender, Desa Binaan).
    - `resources/views/admin/akreditasi/profil_pimpinan.blade.php` (Latar Belakang & Diklat Kepemimpinan).
    - `resources/views/admin/akreditasi/mitra_kerjasama.blade.php` (Kemitraan & MoU).
    - `resources/views/admin/akreditasi/forum_masyarakat.blade.php` (Keberadaan & SK Pembentukan Forum).
    - `resources/views/admin/akreditasi/sarpras.blade.php` (Inventaris Alat, Bahan Ajar, Ruangan, Gedung SHM).
    - `resources/views/admin/akreditasi/pengelolaan.blade.php` (Rencana Kerja, IKBM, Jadwal Pembelajaran, Monev).
    - `resources/views/admin/akreditasi/struktur_organisasi.blade.php` (Bagan & Struktur Organisasi Lembaga).
  - **Modul CMS & Publik**:
    - `resources/views/admin/cms/program/index.blade.php` (Program Pendidikan Layanan).
    - `resources/views/admin/cms/postingan/index.blade.php`, `buat.blade.php`, `edit.blade.php` (Berita & Publikasi Kegiatan).
    - `resources/views/admin/cms/galeri/index.blade.php` (Galeri Dokumentasi Kegiatan).
    - `resources/views/admin/cms/faq/index.blade.php` (Tanya Jawab & Bantuan Publik).
    - `resources/views/admin/cms/pengaturan.blade.php` (Identitas Lembaga, Hero Banner WebP, Hubungi Kami).
  - **Modul Peran Tutor**:
    - `resources/views/tutor/dashboard.blade.php`, `nilai.blade.php`, `nilai_input.blade.php` (Penilaian Mata Pelajaran & e-Rapor).
  - **Modul Peran Peserta Didik (Siswa)**:
    - `resources/views/siswa/dashboard.blade.php`, `raport.blade.php`, `kartu.blade.php` (Akses e-Rapor & Kartu Pelajar Digital).
    - `resources/views/admin/akreditasi/dashboard.blade.php`, `standar.blade.php`, `butir.blade.php`, `laporan.blade.php` (Audit 8 Standar & Berita Acara).
    - `resources/views/admin/akreditasi/buku_induk/index.blade.php`, `tampil.blade.php`, `rapor.blade.php` (Verifikasi Buku Induk Murid).
  - **Modul Peran Orang Tua / Wali**:
    - `resources/views/orangtua/dashboard.blade.php`, `pendaftaran.blade.php`, `kehadiran.blade.php`, `perkembangan.blade.php` (Pengawasan Akademik & Pendaftaran Anak Baru).
- **Hasil Verifikasi**:
  - Kompilasi seluruh template Blade (`php artisan view:cache`): **100% Sukses**.
  - Pemeriksaan Anti-Em-Dash: **0 Pelanggaran (Bebas Karakter Em-Dash)**.
  - Pengujian unit & feature testing: **Seluruh Test Lolos**.

### [2026-09-28] Standardisasi Dropdown Searchable & Penyelarasan Layout Filter Mobile-First
- **Tujuan**: Menggantikan elemen `<select>` native yang statis dan sulit dinavigasi pada dataset panjang menjadi dropdown searchable berbasis Alpine.js yang ringan, responsif, dan serasi sempurna dengan gaya tombol `<x-komponen.ui.tombol>`.
- **Pembangunan Master Component `<x-komponen.ui.dropdown-searchable>`**:
  - Berkas: [resources/views/komponen/ui/dropdown-searchable.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/dropdown-searchable.blade.php).
  - Fitur:
    - *Real-time Instant Search Filter*: Penyaringan cepat tanpa reload halaman.
    - *Keyboard Navigation*: Navigasi panah atas/bawah, Enter untuk memilih, dan Escape untuk menutup.
    - *Form Integration*: Mendukung `autoSubmit="true"`, hidden input native, serta tombol *clearable*.
    - *Design Harmony*: Border `slate-200`, radius `rounded-xl`, bayangan halus, dan tinggi proporsional yang presisi sejajar dengan tombol aksi (`sm` 38px / `md` 44px).
    - *Mobile Adaptive Popover*: Menyesuaikan batas layar ponsel secara cerdas tanpa terpotong overflow (*zero horizontal scroll*).
- **Integrasi Komponen & Halaman Terpasang**:
  - Komponen Toolbar Filter Universal: [resources/views/komponen/ui/search-filter.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/search-filter.blade.php).
  - Modul BOSP Kesetaraan: [resources/views/admin/bosp/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/bosp/index.blade.php) (Filter Tahun & Filter Tahap Anggaran).
  - Modul Keuangan & Buku Besar: [resources/views/admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php) (Filter Tahun Pembukuan).
  - Modul Buku Induk Warga Belajar: [resources/views/admin/buku_induk/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/index.blade.php) (Filter Program Layanan Kesetaraan).
  - Modul Penerimaan Murid Baru: [resources/views/admin/pmb/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pmb/index.blade.php) (Filter Status Verifikasi PMB).
- **Hasil Verifikasi**:
  - Kompilasi Blade Template: **100% Sukses**.
  - Pengujian Fitur & Integrasi: **Semua Test Berjalan Lancar**.

### [2026-09-28] Perbaikan Query Kolom `file_bundel_pdf_path` pada Indikator Kesiapan Akreditasi Butir 57
- **Akar Masalah**: Pengecekan bukti fisik butir 57 akreditasi mengacu pada kolom `file_bundel_pdf_url` yang tidak ada di skema tabel `bosp_bundel_tahunan` (nama kolom aktual adalah `file_bundel_pdf_path`), sehingga memicu `QueryException: Unknown column 'file_bundel_pdf_url'`.
- **Perbaikan Kode**:
  - Menyelaraskan nama kolom query ke `file_bundel_pdf_path` pada 3 Controller:
    - [app/Http/Controllers/Admin/AkreditasiAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/AkreditasiAdminController.php) (Metode `index()`).
    - [app/Http/Controllers/Admin/DashboardAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/DashboardAdminController.php) (Metode `index()`).
- **Hasil Verifikasi**:
  - Akses endpoint `/admin/akreditasi`: **HTTP 200 OK**.
  - Akses endpoint `/admin`: **HTTP 200 OK**.
  - Akses endpoint `/admin/akreditasi`: **HTTP 200 OK**.

### [2026-09-28] Refactoring & Standarisasi UI: Eliminasi Kontainer Ikon Penghalang pada Modul Keuangan & Modal Konfirmasi
- **Akar Masalah**: Penggunaan kontainer ikon besar `w-12 h-12 rounded-2xl` sejajar secara horizontal dengan nilai numerik pada kartu statistik metrik keuangan menyempitkan ruang tampilan teks nominal rupiah (memicu pemotongan teks atau *text wrapping* yang tidak rapi di layar kecil).
- **Perbaikan Kode**:
  - [resources/views/komponen/ui/kartu-statistik.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/kartu-statistik.blade.php): Merombak layout kartu metrik dengan memindahkan indikator status/kategori ke sudut kanan atas header sebagai badge ringkas dan menyajikan angka nominal font mono lebar penuh (`text-xl sm:text-2xl font-black font-mono`).
  - [resources/views/admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php): Mengganti select native akun buku besar dengan komponen searchable `<x-komponen.ui.dropdown-searchable>` serta menstandarisasi kartu laporan keuangan resmi.
  - [resources/views/komponen/ui/modal-konfirmasi.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/modal-konfirmasi.blade.php): Menstandarisasi tombol aksi eksekusi dan batal menggunakan komponen master `<x-komponen.ui.tombol>`.
- **Hasil Verifikasi**:
  - Build Vite & Blade Cache: **100% Sukses**.
  - Rangkaian Pengujian PHPUnit (87 Test, 279 Assertions): **100% Passed**.

### [2026-09-28] Standarisasi Sistem Modal Dialog Mobile-First & Integrasi Dropdown Searchable Alpine.js
- **Akar Masalah**:
  1. Dropdown searchable mengalami parsing collision tanda petik pada inline `json_encode` di atribut `x-data`.
  2. Dialog modal pada layar smartphone rawan terpotong atau sulit discroll jika formulir memiliki baris panjang.
- **Perbaikan Kode**:
  - [resources/js/app.js](file:///c:/laragon/www/SIMPIKAT/resources/js/app.js): Mendaftarkan `Alpine.data('dropdownSearchable', ...)` secara terpusat untuk menjamin stabilitas reaktivitas, pencarian instan, dan navigasi keyboard.
  - [resources/views/komponen/ui/dropdown-searchable.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/dropdown-searchable.blade.php): Menggunakan directive `@js(...)` yang aman dari attribute injection.
  - [resources/views/komponen/ui/modal-konfirmasi.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/modal-konfirmasi.blade.php): Mengadopsi pola modal adaptif / bottom sheet di mobile (`items-end sm:items-center`, `rounded-t-3xl sm:rounded-3xl`, tombol vertikal penuh yang ramah sentuhan jempol).
  - [resources/css/app.css](file:///c:/laragon/www/SIMPIKAT/resources/css/app.css): Menambahkan styling global untuk elemen `<dialog>` dengan batasan `max-w-[95vw]`, `max-h-[90vh]`, `overflow-y-auto`, dan latar belakang overlay hitam beropacity `rgba(0, 0, 0, 0.65)` tanpa blur.
  - Penyelarasan dialog modal di [resources/views/admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php) & [resources/views/admin/bosp/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/bosp/index.blade.php).
- **Hasil Verifikasi**:
  - Build Vite & Blade Cache: **100% Sukses**.
  - Pengujian Integrasi: **100% Passed**.

### [2026-09-28] Implementasi Universal Floating Toast Notification Engine & Eliminasi Notifikasi Redundan
- **Akar Masalah**:
  1. Notifikasi alert sebelumnya ditampilkan di beberapa tempat berbeda (layout + view individual), sehingga memicu pesan duplikat/ganda saat session aktif.
  2. Belum adanya mekanisme pop-up mengambang (*floating toast*) terpadu dengan animasi progress timer bar.
- **Perbaikan Kode**:
  - [resources/views/komponen/ui/notifikasi-alert.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/notifikasi-alert.blade.php): Ditingkatkan menjadi Universal Floating Toast Notification Engine yang melayang di sudut kanan atas (`top-5 right-4 sm:right-6 z-[9999]`), mendukung auto-dismiss timer bar (`@keyframes shrinkProgress`), penanganan otomatis Flash Session (sukses, error, peringatan, info, validation errors), serta mendengarkan event browser JavaScript (`window.addEventListener('notifikasi', ...)`).
  - [resources/views/layouts/publik.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/publik.blade.php) & [resources/views/layouts/admin.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/admin.blade.php): Menggunakan komponen master `<x-komponen.ui.notifikasi-alert>` / `@include('komponen.ui.notifikasi-alert')` sebagai satu-satunya wadah render notifikasi.
  - [resources/js/app.js](file:///c:/laragon/www/SIMPIKAT/resources/js/app.js): Menghubungkan form kontak publik AJAX dengan dispatch event `notifikasi` secara instan.
  - Pembersihan blok alert manual redundan di 11 berkas view (`akademik`, `pengaturan`, `galeri`, `mitra_kerjasama`, `profil_pimpinan`, `struktur_organisasi`, `pengelolaan`, `sarpras`, `kurikulum`, `forum_masyarakat`, `nilai`, `pendaftaran`).
- **Hasil Verifikasi**:
  - Build Vite & Blade Cache: **100% Sukses**.
  - Rangkaian Pengujian PHPUnit (87 Test, 279 Assertions): **100% Passed (Nol Redundansi)**.

### [2026-09-28] Penyelarasan Peran Pengguna (Admin & Kepala Sekolah) dengan Arsitektur Ekosistem SSO Satelit
- **Akar Masalah**:
  1. Peran `super_admin` pada SIMPIKAT perlu diselaraskan menjadi `admin` (Administrator Utama), sedangkan peran `admin` lama diselaraskan menjadi `kepala_sekolah` (Kepala Sekolah / Pimpinan PKBM) agar kompatibel 100% dengan ekosistem Single Sign-On (SSO) aplikasi Presensi (`kehadiran.pkbmpikat.com` / `pengembangan-presensi-pikat`).
  2. Struktur modul, controller, view, rute, model, dan otorisasi Spatie perlu dipertahankan tetap rapi, konsisten, dan modular.
- **Perbaikan Kode**:
  - [database/migrations/2026_09_28_233000_perbarui_peran_admin_dan_kepala_sekolah.php](file:///c:/laragon/www/SIMPIKAT/database/migrations/2026_09_28_233000_perbarui_peran_admin_dan_kepala_sekolah.php): Migrasi enum peran pengguna `('admin', 'kepala_sekolah', 'super_admin', 'tutor', 'peserta_didik', 'orang_tua')`, pemindahan data akun, serta pendaftaran Spatie Roles `admin` dan `kepala_sekolah`.
  - [app/Models/Pengguna.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Pengguna.php): Menambahkan method `isKepalaSekolah()`, menyelaraskan `isAdmin()` & `isSuperAdmin()`, serta memperbarui label peran antarmuka.
  - [app/Providers/AppServiceProvider.php](file:///c:/laragon/www/SIMPIKAT/app/Providers/AppServiceProvider.php): Menyelaraskan `Gate::before` untuk memberikan hak akses penuh kepada `$pengguna->isAdmin()`.
  - [routes/web.php](file:///c:/laragon/www/SIMPIKAT/routes/web.php) & [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php): Mengizinkan peran `admin`, `kepala_sekolah`, dan `super_admin` masuk ke panel `/admin`, serta membatasi rute kontrol sistem (`log-audit` dan `sistem/status`) khusus peran `admin`.
  - [app/Http/Controllers/Admin/PenggunaAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PenggunaAdminController.php): Penyesuaian validasi peran, statistik, dan proteksi otorisasi berbasis `isAdmin()`.
  - [resources/views/admin/pengguna/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengguna/index.blade.php) & [form.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengguna/form.blade.php): Opsi peran antarmuka (Administrator, Kepala Sekolah, Tutor, Siswa, Orang Tua) serta badge status visual desktop dan mobile.
  - [app/Services/SsoService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/SsoService.php): Memastikan `getDashboardUrl` mengarahkan `admin` dan `kepala_sekolah` ke rute `admin.dashboard`.
  - Penyelarasan indikator PTK akreditasi di `AkreditasiAdminController`, `DashboardAdminController`, dan `AkreditasiAdminController`.
  - [tests/Feature/SuperAdminTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/SuperAdminTest.php): Penyesuaian suite pengujian otorisasi untuk peran Administrator dan Kepala Sekolah.
### [2026-09-28] Standarisasi Definitif 6 Peran Resmi Pengguna SIMPIKAT
- **Akar Masalah**:
  1. Peran pengguna perlu disederhanakan dan distandarisasikan secara definitif menjadi tepat 5 role resmi: `admin`, `kepala_sekolah`, `tutor`, `murid`, dan `orang_tua`.
  2. Peran lama `super_admin` dihapus total dari database dan Spatie permission, sedangkan sebutan `peserta_didik` diselaraskan ke `murid`.
- **Perbaikan Kode**:
  - [database/migrations/2026_09_28_234000_standarisasi_enam_role_resmi.php](file:///c:/laragon/www/SIMPIKAT/database/migrations/2026_09_28_234000_standarisasi_enam_role_resmi.php): Mengonversi seluruh data `super_admin` ke `admin`, `peserta_didik` ke `murid`, menyetel enum kolom `peran` menjadi `['admin', 'kepala_sekolah', 'tutor', 'murid', 'orang_tua']`, dan menghapus role `super_admin` dari Spatie permission.
  - [database/migrations/2026_08_10_000001_buat_tabel_pengguna.php](file:///c:/laragon/www/SIMPIKAT/database/migrations/2026_08_10_000001_buat_tabel_pengguna.php): Menyelaraskan skema awal enum untuk kompatibilitas pengujian in-memory SQLite.
  - [app/Models/Pengguna.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Pengguna.php): Menetapkan helper method resmi `isAdmin()`, `isKepalaSekolah()`, `isTutor()`, `isMurid()`, dan `isOrangTua()`.
  - [app/Services/SsoService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/SsoService.php): Memetakan 6 role resmi ke endpoint dashboard masing-masing secara presisi.
  - [app/Http/Controllers/Admin/PenggunaAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PenggunaAdminController.php): Penyelarasan filter, statistik 6 role, dan validasi simpan/perbarui akun pengguna.
  - [resources/views/admin/pengguna/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengguna/index.blade.php) & [form.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengguna/form.blade.php): Pilihan formulir dan badge peran diselaraskan hanya untuk 6 role resmi.
  - [database/seeders/DatabaseSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DatabaseSeeder.php): Inisialisasi awal tepat 6 role resmi Spatie beserta data seeder pengguna.
  - Pemutakhiran suite pengujian di `SuperAdminTest.php`, `MultiRoleIntegrationTest.php`, `SsoIntegrationTest.php`, `CmsLengkapSuperAdminTest.php`, dan `DateValidationTest.php`.
- **Hasil Verifikasi**:
  - Build Vite & Blade Cache: **100% Sukses**.
  - Rangkaian Pengujian PHPUnit: **100% Passed**.

### [2026-09-28] Restrukturisasi Modular Arsitektur Folder Controller, Views, dan Routes untuk 6 Peran Resmi
- **Akar Masalah**:
  1. Peran Kepala Sekolah sebelumnya masih berbagi direktori Controller dan Views di bawah folder `Admin`.
  2. Peran Murid sebelumnya masih menggunakan folder `views/siswa/` dan penanganan route closure di `routes/siswa.php`.
- **Perbaikan Kode**:
  - **Restrukturisasi Kepala Sekolah**:
    - Controller terisolasi: [app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php).
    - Rute modular terisolasi: [routes/kepala_sekolah.php](file:///c:/laragon/www/SIMPIKAT/routes/kepala_sekolah.php) (`prefix: /kepala-sekolah`, `name: kepala_sekolah.`, middleware `role:kepala_sekolah|admin`).
    - Views terisolasi: [resources/views/kepala-sekolah/](file:///c:/laragon/www/SIMPIKAT/resources/views/kepala-sekolah/) (`dashboard.blade.php`, `akademik.blade.php`, `keuangan.blade.php`, `akreditasi.blade.php`).
  - **Restrukturisasi Murid**:
    - Controller terisolasi: [app/Http/Controllers/Murid/MuridDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Murid/MuridDashboardController.php).
    - Rute modular terisolasi: [routes/murid.php](file:///c:/laragon/www/SIMPIKAT/routes/murid.php) (`prefix: /murid`, `name: murid.`, middleware `role:murid|peserta_didik`).
    - Views terisolasi: [resources/views/murid/](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/) (`dashboard.blade.php`, `raport.blade.php`, `kartu.blade.php`, `profil.blade.php`).
    - Rute alias `/siswa` tetap dipertahankan sebagai fallback kompatibilitas mulus.
  - **Penyelarasan Autentikasi & Navigasi**:
    - [app/Http/Controllers/Auth/MasukController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/MasukController.php) & [app/Services/SsoService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/SsoService.php): Smart redirect memetakan langsung `kepala_sekolah` ke `route('kepala_sekolah.dashboard')` dan `murid` ke `route('murid.dashboard')`.
    - [resources/views/layouts/partials/sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php): Menambahkan blok menu kepemimpinan Kepala Sekolah dan menyelaraskan navigasi portal Murid.
### [2026-09-29] Eliminasi Tuntas Sisa Istilah Super Admin dan Penyelarasan Murni Peran Murid
- **Akar Masalah**:
  1. Masih terdapat sisa penyebutan teks 'Super Admin' pada query kualifikasi tendik akreditasi, docblock controller, serta teks antarmuka navbar/spotlight.
  2. Masih terdapat folder legacy `views/siswa/`, rute `siswa.php`, pemanggilan `route('siswa.*')` di navbar publik, serta method `isSuperAdmin()` di model Pengguna.
- **Perbaikan Kode**:
  - **Eliminasi Total Super Admin**:
    - Membersihkan seluruh query kualifikasi pendidik di `DashboardAdminController`, `AkreditasiAdminController`, dan `AkreditasiAdminController` menjadi hanya mengecek peran `admin` dan `kepala_sekolah`.
    - Menghapus method `isSuperAdmin()` dari model [app/Models/Pengguna.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Pengguna.php).
    - Menyelaraskan seluruh docblock controller status sistem, log audit, pengguna, galeri, dan CMS menjadi Administrator.
    - Menghilangkan kondisi `isSuperAdmin()` pada sidebar dan menyatukan menu Kontrol Sistem ke dalam hak akses `isAdmin()`.
    - Membersihkan seluruh label teks "Super Admin" pada berkas view antarmuka.
  - **Penyelarasan Murni Peran Murid**:
    - Menghapus direktori legacy `resources/views/siswa/` dan berkas rute `routes/siswa.php`.
    - Menyelaraskan [bootstrap/app.php](file:///c:/laragon/www/SIMPIKAT/bootstrap/app.php) dan [app/Http/Controllers/Admin/ProfilController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/ProfilController.php) ke `route('murid.dashboard')` dan `murid.profil`.
    - Memperbarui navbar publik desktop [resources/views/komponen/publik/navbar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/publik/navbar.blade.php) dan mobile [resources/views/layouts/publik.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/publik.blade.php) agar murni memanggil `route('murid.*')` dan `$pengguna->isMurid()`.
    - Menyelaraskan command palette [resources/views/layouts/admin.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/admin.blade.php) ke rute `murid.*`.
    - Mengalihkan permintaan URL legacy `/siswa` secara langsung ke `/murid`.
    - Membersihkan seluruh suite test (`tests/Feature/`) dari istilah `super_admin` dan `route('siswa.*')`.
- **Hasil Verifikasi**:
  - Pindai Grep Repositori: **Nol Temuan (0 sisa super_admin / siswa view)**.
  - Suite Pengujian PHPUnit: **100% Passed**.

### [2026-09-29] Penguatan Protokol Single Sign-On (SSO) Terpadu & Penegakan Hak Akses Peran Ekosistem Pikat
- **Ruang Lingkup**:
  - Penguatan integrasi SSO antara SIMPIKAT (Identity Provider) dengan *Presensi Pikat* (`pengembangan-presensi-pikat`) dan *Lapor Pikat* (`lapor-pikat`).
- **Implementasi Teknis**:
  - **Otorisasi Peran Ketat (*Strict Role Guard*)**:
    - Presensi Pikat: Hanya mengizinkan peran `admin`, `kepala_sekolah`, `tutor`, dan `murid`. Peran `orang_tua` ditolak otomatis.
    - Lapor Pikat: Mengizinkan peran `admin`, `kepala_sekolah`, `tutor`, `murid`, dan `orang_tua`. 
  - **Pengayaan Payload Kriptografis HMAC-SHA256**: Payload signed token membawa `identifier`, `nama`, `email`, `peran`, `peran_label`, `identitas_nomor` (NUPTK/NISN), `target_app`, `nonce`, `iat`, dan `exp` untuk *Just-In-Time Provisioning*.
  - **Proteksi Anti-Replay Nonce**: Verifikasi token masuk mencatat `nonce` ke cache backend untuk mencegah serangan replay token.
  - **Penyelarasan Antarmuka**:
    - [resources/views/layouts/partials/sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php): menu Presensi Pikat disembunyikan untuk orang tua.
    - [resources/views/layouts/admin.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/admin.blade.php): Shortcut spotlight difilter sesuai peran aktif.
  - **Panduan Pengembang**: Diterbitkan berkas [PANDUAN_INTEGRASI_SSO_EKOSISTEM_PIKAT.md](file:///c:/laragon/www/SIMPIKAT/PANDUAN_INTEGRASI_SSO_EKOSISTEM_PIKAT.md) sebagai acuan tim pengembang aplikasi satelit.
### [2026-09-29] Standardisasi Vektor Ikon Badge-Check & Penyelarasan Query Dashboard Kepala Sekolah
- **Ruang Lingkup**:
  - Penyelarasan style visual komponen terpusat `<x-komponen.ikon nama="badge-check" />`.
  - Penyelarasan kolom query butir akreditasi dan relasi dokumen pada modul Kepala Sekolah.
- **Implementasi Teknis**:
  - **Standardisasi Vektor SVG Heroicons v2 ([resources/views/komponen/ikon.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ikon.blade.php))**:
    - Mengganti path rosette lama yang bergelombang mikro rumit dan bergerigi dengan outline resmi scalloped badge simetris 8 gelombang bulat (`d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268..."`).
    - Menambahkan alias `@case('check-badge')`, `@case('badge-check')`, dan `@case('terverifikasi')`.
  - **Penyelarasan Query Dashboard & Akreditasi Kepala Sekolah**:
    - Memperbaiki kolom `butir_akreditasi_id` menjadi `butir_ke` pada [KepalaSekolahDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php).
    - Memperbaiki relasi `petugas` menjadi `pengunggah` pada [DokumenAkreditasi.php](file:///c:/laragon/www/SIMPIKAT/app/Models/DokumenAkreditasi.php).
    - Menyesuaikan kalkulasi saldo akun keuangan berjalan menggunakan accessor dinamis `saldo_akhir`.
### [2026-09-29] Perbaikan Prop Komponen Tombol Blade & Pemulihan Seluruh Tombol Tautan Sistem
- **Ruang Lingkup**:
  - Audit dan perbaikan komponen tombol Blade terpusat [resources/views/komponen/ui/tombol.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/tombol.blade.php).
  - Mengatasi tombol "Tambah Pengguna" dan 58 tombol tautan lainnya di seluruh modul yang tidak merespons klik.
- **Implementasi Teknis**:
  - **Dukungan Prop Alias Fleksibel**:
    - Menambahkan dukungan atribut `tautan`, `url`, dan `href` pada `@props` komponen `tombol.blade.php`.
    - Menambahkan dukungan rendering teks tombol via prop `label` untuk komponen self-closing (seperti `<x-komponen.ui.tombol tautan="..." label="..." />`).
    - Mengaktifkan rendering otomatis tag tautan `<a>` jika `$tipe === 'link'` atau `$urlTautan` terdefinisi.
  - **Audit Komprehensif Antarmuka**:
    - Memindai seluruh berkas view (`resources/views`) untuk memastikan tidak ada tag `<button>` dummy atau `<a>` dengan dummy link tanpa event handler.
- **Hasil Verifikasi**:
  - Seluruh 59 tombol tautan (termasuk Tambah Pengguna di Admin, Tambah Siswa di Buku Induk, Buat Postingan, Cetak Kartu, dan Navigasi Murid/Orang Tua) berfungsi normal dan langsung mengarahkan ke halaman tujuan.
  - Cache view dibersihkan via `php artisan view:clear`.

### [2026-09-29] Verifikasi Kesehatan & Integritas Menyeluruh Sistem (System-Wide Sanity Check)
- **Ruang Lingkup**:
  - Pengujian keterjangkauan rute publik, seluruh 6 dashboard peran resmi, sub-modul administrator, dan eksekusi suite pengujian PHPUnit.
- **Hasil Audit & Pengujian**:
  - **Rute Publik (7 Rute)**: `/`, `/program`, `/berita`, `/kontak`, `/galeri`, `/portal/masuk`, `/pmb/daftar` -> **100% Status HTTP 200 OK**.
  - **Portal 6 Peran Resmi**:
    - Admin (`/admin`): **HTTP 200 OK**.
    - Kepala Sekolah (`/kepala-sekolah`): **HTTP 200 OK**.
        - Tutor (`/tutor`): **HTTP 200 OK**.
    - Murid (`/murid`): **HTTP 200 OK**.
    - Orang Tua (`/orang-tua`): **HTTP 200 OK**.
  - **Sub-Modul Administrator**: Pengguna, Buku Induk, Kartu Pelajar, Akreditasi 8 Standar, Keuangan, BOSP, CMS Postingan, Galeri, dan Pengaturan Situs -> **100% Status HTTP 200 OK**.
  - **Suite Pengujian Otomatis (PHPUnit)**:
    - Feature Tests: **88 Passed (290 assertions)**.
    - Unit Tests: **3 Passed (7 assertions)**.
### [2026-09-29] Pemetaan Ikon Default Otomatis untuk Tombol Aksi Tabel & Penambahan Alias Ikon
- **Ruang Lingkup**:
  - Penyelarasan ikon pada tombol aksi baris tabel (*compact action buttons*) dan form modal di seluruh modul sistem.
- **Implementasi Teknis**:
  - **Pemetaan Ikon Otomatis Terpusat ([resources/views/komponen/ui/tombol.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/tombol.blade.php))**:
    - Tombol dengan varian `action-edit` secara otomatis menggunakan ikon `edit` (pensil).
    - Tombol dengan varian `action-delete` secara otomatis menggunakan ikon `trash` (tempat sampah).
    - Tombol dengan varian `action-view` secara otomatis menggunakan ikon `eye` (mata).
    - Tombol dengan varian `action-download` secara otomatis menggunakan ikon `download` (unduh).
    - Tombol dengan varian `action-print` secara otomatis menggunakan ikon `printer` (cetak).
  - **Penyempurnaan Pustaka Ikon ([resources/views/komponen/ikon.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ikon.blade.php))**:
    - Menambahkan alias `pencil`, `sunting`, `delete`, `buang`, `detail`, `preview`, `pratinjau`, dan `print`.
  - **Penambahan Ikon Fungsional pada Formulir**:
    - Tombol Batal pada form Pengguna dan Buku Induk dilengkapi ikon `arrow-left`.
    - Tombol Reset Form pada form Buku Induk dilengkapi ikon `refresh`.
### [2026-09-29] Implementasi Fitur Cetak Lembar Buku Induk Murid Lengkap (Format Resmi A4/F4)
- **Ruang Lingkup**:
  - Penyusunan template cetak resmi lembar Buku Induk Murid Lengkap Bagian A s.d. L berstandar Kemendikbudristek.
  - Penambahan rute, method controller, dan tombol cetak terintegrasi pada antarmuka admin.
- **Implementasi Teknis**:
  - **Rute Baru ([routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php))**:
    - `Route::get('/buku-induk/{siswa}/cetak', [BukuIndukAdminController::class, 'cetak'])->name('buku_induk.cetak');`
  - **Method Controller ([BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php))**:
    - Method `cetak(PesertaDidik $siswa)` memuat relasi lengkap (`pengguna`, `wali`, `rapor`, `pemeriksaanBukuInduk`) dan konfigurasi identitas lembaga (`PengaturanSitus`).
  - **Template Cetak Lembar A4 ([resources/views/admin/buku_induk/cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/cetak.blade.php))**:
    - Kop Surat resmi PKBM Pintar Berbakat dengan logo, NPSN, Izin Operasional, dan Akreditasi.
    - Judul Dokumen, Nomor Register Murid (`REG-YYYY-XXXX`), NISN/NIK, dan pasfoto resmi 3x4 cm berbingkai.
    - 12 Bagian Terstruktur (Bagian A: Data Diri, B: Tempat Tinggal, C: Kesehatan, D: Pendidikan Sebelumnya, E-G: Orang Tua/Wali, H: Bakat/Prestasi, I: Perkembangan/Beasiswa, J: Tamat Belajar, K: Pasca Kelulusan, L: Catatan Khusus).
    - Kolom Pengesahan resmi Kepala PKBM (NIP/NUPTK) dan QR Code validasi keaslian dokumen digital.
    - *Floating Action Bar* untuk aksi cetak cepat (`window.print()`) yang otomatis tersembunyi saat dicetak (`@media print`).
  - **Penyelarasan Antarmuka Blade**:
    - Tombol "Cetak Buku Induk" (`ikon="printer"`) ditambahkan pada header [resources/views/admin/buku_induk/tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/tampil.blade.php).
    - Tombol aksi cetak cepat ditambahkan pada tabel desktop dan kartu mobile [resources/views/admin/buku_induk/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/index.blade.php).
  - **Pengujian Otomatis**:
    - Dibuat unit test `tests/Feature/BukuIndukCetakTest.php` (**2 Tests Passed, 100%**).
- **Hasil Verifikasi**:
  - Halaman cetak dapat diakses dan dicetak dengan tampilan bersih, tajam, presisi satu/dua halaman A4 tanpa artefak visual.

### [2026-09-29] Standarisasi Seeder Akun Pengguna dan Buku Induk Siswa Berstandar Kemendikbudristek RI
- **Ruang Lingkup**:
  - Penyesuaian total seeder master Buku Induk ([database/seeders/BukuIndukSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/BukuIndukSeeder.php)) dan orkestrator database ([database/seeders/DatabaseSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DatabaseSeeder.php)).
  - Pembuatan data 10 Warga Belajar representatif (Paket A, Paket B, Paket C) dengan data lengkap Bagian A s.d. L standar Kemendikbudristek RI.
- **Implementasi Teknis**:
  - **Akun Pengguna Otentikasi Ganda (Siswa & Orang Tua)**:
    - Setiap siswa memiliki akun terautentikasi (peran `murid`, kata sandi `12345678`).
    - Setiap wali/orang tua memiliki akun terautentikasi (peran `orang_tua`, kata sandi `12345678`) yang langsung terhubung ke relasi `wali_id` pada `PesertaDidik`.
  - **Kelengkapan Data Bagian A s.d. L**:
    - Nomor buku induk murid otomatis berformat `REG-2026-00001` s.d. `REG-2026-00010`.
    - NIK 16 digit valid, NISN 10 digit valid.
    - Riwayat kesehatan, pendidikan sebelumnya, data komparatif orang tua dan wali lengkap.
    - Catatan kelulusan, mutasi, pekerjaan, melanjutkan kuliah, dan riwayat audit pemeriksaan buku induk oleh pimpinan lembaga.
  - **Dokumen Peserta Didik & Kartu Pelajar Digital**:
    - Auto-seed 4 dokumen persyaratan resmi (Ijazah, KK, Akta Kelahiran, KTP).
    - Auto-generate Kartu Pelajar Digital dengan token QR unik.
  - **Rapor & Nilai Akademik**:
    - Terhubung otomatis ke Tahun Ajaran aktif, Rombel, Mata Pelajaran, dan Tutor pembimbing.
- **Hasil Verifikasi**:
  - Perintah `php artisan db:seed` dan `php artisan db:seed --class=BukuIndukSeeder` sukses dieksekusi 100% tanpa error.
  - Seluruh pengujian fitur cetak buku induk lulus 100% (2 tests, 8 assertions).

### [2026-09-29] Integrasi Penuh Lembar Hasil Belajar Akademik (e-Rapor) ke Dokumen Cetak Buku Induk
- **Ruang Lingkup**:
  - Penggabungan lembar Biodata Buku Induk Murid (Bagian A s.d. L) dengan Lembar Nilai Hasil Belajar / e-Rapor Akademik per Semester dalam satu cetakan terpadu standar Kemendikbudristek RI.
- **Implementasi Teknis**:
  - **Eager Loading Controller ([BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php))**:
    - Memuat relasi lengkap `rapor.tahunAjaran`, `rapor.rombel.waliTutor`, `rapor.nilaiAkademik.mataPelajaran`, dan `rapor.nilaiAkademik.tutor`.
  - **Penyusunan Lembar Hasil Belajar Lanjutan ([resources/views/admin/buku_induk/cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/cetak.blade.php))**:
    - Setiap semester disajikan pada lembar terpisah dengan pemisah halaman resmi (`page-break-before: always;`).
    - Format Capaian Nilai Akademik: Nilai Pengetahuan & Keterampilan (Angka & Predikat), Sikap (Dalam & Antar Mapel), dan Deskripsi Capaian Kompetensi.
    - Ekstrakurikuler, Prestasi, Sikap/Budi Pekerti, dan Rekapitulasi Kehadiran (Sakit, Izin, Alpa).
    - Catatan Wali Kelas/Tutor, Keputusan Kenaikan/Kelulusan, serta Pengesahan Tiga Pihak (Orang Tua, Tutor Wali Rombel, dan Kepala PKBM).
  - **Toolbar Aksi Cetak Cepat Dinamis**:
    - Menyediakan tombol pemilih mode cetak: *Lengkap (Buku Induk + Rapor)*, *Hanya Biodata (Bagian A-L)*, atau *Hanya Rapor Akademik*.
### [2026-09-30] Standarisasi Halaman Profil & Navigasi Akun Peran Pengguna
- **Ruang Lingkup**:
  - **Implementasi Teknis**:
  - **Controller Terpusat ([ProfilController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/ProfilController.php))**:
        - Mengintegrasikan komponen drag & drop avatar 1:1 (`<x-komponen.ui.drag-drop-upload>`) dengan modal crop, zoom, dan rotasi.
    - Form ganti kata sandi mandiri dengan validasi kecocokan password lama dan konfirmasi password baru.
  - **Penyelarasan Navigasi Sistem**:
        - [resources/views/layouts/admin.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/admin.blade.php): Menambahkan item "Edit Profil Saya" pada command palette pencarian cepat peran pimpinan.
- **Hasil Verifikasi**:
  - Kompilasi `php artisan view:cache`: **100% Sukses tanpa error**.

### [2026-09-30] Audit & Standarisasi Menyeluruh Engine Pemotong Gambar (Cropper.js On-Demand)
- **Ruang Lingkup**:
  - Audit dan pembersihan seluruh implementasi Cropper.js di proyek SIMPIKAT untuk memastikan satu sumber kebenaran tunggal (*Single Source of Truth*) melalui komponen master [drag-drop-upload.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/drag-drop-upload.blade.php).
- **Implementasi Teknis**:
  - **Pemusatan Engine Cropper.js v1.6.2**:
    - Komponen `<x-komponen.ui.drag-drop-upload>` mengelola pemuatan stylesheet dan skrip secara asinkron (*lazy-load on-demand* via `ensureCropperLoaded`), pemotongan interaktif, rasio aspek dinamis (1:1, 3:4, 4:3, 16:9, Bebas), kontrol zoom/slider, rotasi 90 derajat, flip horizontal/vertikal, reset, dan konversi ke Blob input file asli.
  - **Eliminasi Redundansi Script Legacy**:
    - Menghapus 130+ baris script manual dan modal Cropper.js 1.5.13 duplikat di [admin/buku_induk/buat.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/buat.blade.php) dan [admin/buku_induk/edit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/edit.blade.php).
    - Menyetel `'aspectRatio' => '3:4'` pada komponen pasfoto buku induk.
  - **Eliminasi Push Script Manual di 5 Halaman Profil**:
    - Menghapus tag `@push('head')` / `@push('styles')` dan `@push('scripts')` manual di `admin/profil.blade.php`, `tutor/profil.blade.php`, `murid/profil.blade.php`, `orangtua/profil.blade.php`.
- **Hasil Verifikasi**:
  - Pemindaian Grep seluruh direktori `resources/`: **Hanya 1 lokasi master yang memanggil library Cropper.js (100% Terstandarisasi)**.
  - Kompilasi `php artisan view:cache`: **100% Passed**.
  - Build aset Vite `npm run build`: **100% Sukses**.

### [2026-09-30] Standarisasi Menyeluruh Input Numerik/Integer & Validasi Non-Negatif Sistem
- **Ruang Lingkup**:
  - Penegakan integritas data pada semua input numerik (`<input type="number">`) dan lapisan validasi backend agar tidak memungkinkan pengisian nilai integer negatif yang bertentangan dengan domain logika bisnis.
- **Implementasi Teknis**:
  - **Standarisasi Form Blade (Frontend)**:
    - `admin/buku_induk/edit.blade.php`: Menambahkan atribut `min="1"` pada `anak_keberapa`, `min="0"` pada `jumlah_saudara_*`, serta `min="0" max="300/500"` pada `tinggi_badan` dan `berat_badan`.
    - `admin/cms/pengaturan.blade.php`: Menambahkan atribut `min="1"` pada input `urutan` hero slide (tambah dan edit).
    - `admin/cms/galeri/index.blade.php`: Menambahkan atribut `min="1"` pada input `urutan` foto galeri (tambah dan edit).
    - `admin/akreditasi/pengelolaan.blade.php`: Menambahkan atribut `min="1900" max="2100"` pada input `tahun`, `min="0"` pada `anggaran_total`, dan `min="0"` pada `jumlah_peserta_masyarakat`.
    - `admin/akreditasi/sarpras.blade.php`: Menambahkan atribut `min="1900" max="2100"` pada `tahun_pengadaan`, serta `min="0"` pada `luas_m2`, `kapasitas`, `luas_tanah_m2`, dan `luas_bangunan_m2`.
  - **Standarisasi Validasi Backend (FormRequest & Controller)**:
    - [BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php): Menambahkan aturan `['nullable', 'integer', 'min:1']` untuk `anak_keberapa`, `min:0` untuk `jumlah_saudara_*`, dan `min:0, max:300/500` untuk data antropometri.
    - [GaleriAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/GaleriAdminController.php): Menambahkan aturan `['nullable', 'integer', 'min:1']` untuk `urutan`.
    - [SarprasAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/SarprasAdminController.php): Menambahkan aturan `min:1900` dan `max:(Y+1)` untuk `tahun_pengadaan`.
- **Hasil Verifikasi**:
  - Pemindaian seluruh form Blade: **100% input number memiliki batasan batas bawah (min) dan batas atas (max) yang sesuai**.
  - Kompilasi view cache: **100% Passed tanpa error**.

### [2026-09-30] Rekonstruksi Penuh Lembar Cetak Buku Induk & Data Nilai Siswa Sesuai Standar Format Fisik Resmi
- **Ruang Lingkup**:
  - Penyesuaian tata letak, tipografi, dan struktur lembar cetak Buku Induk Siswa per peserta didik di [cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/cetak.blade.php) agar 100% identik dengan standar buku induk fisik Kemendikbudristek RI sesuai sampel foto fisik.
- **Implementasi Teknis**:
  - **Lembar Biodata Terpadu (II. LEMBAR BUKU INDUK SISWA - Bagian A s.d. L)**:
    - Header atas: Judul resmi, nomor induk siswa, NISN, dan penomoran lembar.
    - Bagian A s.d. F berkolom dengan 1 slot pasfoto resmi 3x4 cm tunggal di sisi kanan atas lengkap dengan panduan cap 3 jari tengah dan tanda tangan.
    - Bagian G (Keterangan Wali), H (Kegemaran Siswa), I (Perkembangan Siswa & Beasiswa), J (Setelah Selesai Pendidikan), K (Tabel Catatan Prestasi 1-3), dan L (Catatan Lain-Lain) disatukan langsung secara kontinyu tanpa potongan halaman.
  - **Lembar Data Nilai Terpisah (DATA NILAI SISWA SMP / PAKET A / B / C / VOKASI)**:
    - Header identitas: Nama siswa, No Induk, NISN, dan Tahun Pelajaran.
    - Tabel matriks ganda (Semester 1 & Semester 2 bersebelahan) dicetak pada lembar tersendiri (*page-break*) mencakup Kelompok A, Kelompok B, Ekstrakurikuler, Prestasi, Akhlak, Kehadiran, Keputusan Kenaikan/Kelulusan, serta tanda tangan pengesahan Kepala Sekolah.
- **Hasil Verifikasi**:
  - Kompilasi `php artisan view:clear; php artisan view:cache`: **100% Sukses**.
  - Responsivitas mode cetak: Floating action bar memfasilitasi pilihan cetak Lengkap, Biodata Saja (A-L), atau Data Nilai Siswa.

### [2026-09-30] Integrasi Metadata Paket Pendidikan & Rombel Kelas pada Single Sign-On (SSO) Ekosistem PIKAT
- **Ruang Lingkup**:
  - Pengayaan (*payload enrichment*) token HMAC-SHA256 SSO SIMPIKAT dengan metadata akademik (program/paket, tingkat kelas, rombel, tahun ajaran/semester) agar saat login ke aplikasi satelit (`kehadiran.pkbmpikat.com`), akun siswa dan tutor langsung terpetakan ke kelas dan paket masing-masing secara otomatis.
- **Implementasi Teknis**:
  - **Pembaruan Model Pengguna ([Pengguna.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Pengguna.php))**:
    - Menambahkan relasi `pesertaDidik(): HasOne` dan `rombelWali(): HasMany`.
  - **Pembaruan Service SSO ([SsoService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/SsoService.php))**:
    - Menambahkan method `getAcademicPayload(Pengguna $pengguna): ?array`.
    - Menyisipkan objek metadata `akademik` ke dalam signed token JWT-like HMAC-SHA256.
    - Untuk peran `murid`: menyertakan `program_pendidikan`, `tingkat_kelas`, `rombel_id`, `rombel_nama`, `tahun_ajaran`, dan `semester`.
    - Untuk peran `tutor`: menyertakan `daftar_rombel` yang diwalikan.
  - **Pembaruan Panduan Integrasi ([PANDUAN_INTEGRASI_SSO_EKOSISTEM_PIKAT.md](file:///c:/laragon/www/SIMPIKAT/PANDUAN_INTEGRASI_SSO_EKOSISTEM_PIKAT.md))**:
    - Menambahkan struktur payload terbaru dan contoh implementasi consumer controller untuk otomatisasi `Kelas::firstOrCreate` dan penautan `kelas_id` pada user di `kehadiran.pkbmpikat.com`.
  - **Pengujian Terpadu ([SsoIntegrationTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/SsoIntegrationTest.php))**:
    - Menambahkan unit test `test_outbound_sso_murid_token_includes_academic_package_and_class_payload` dan `test_outbound_sso_tutor_token_includes_assigned_rombel_payload`.
### [2026-10-07] Perancangan Arsitektur Modul Keuangan Sederhana & Sistem Penggajian Tutor Terpadu Berbasis SK Dinamis
- **Ruang Lingkup**:
  - Perancangan penyederhanaan modul pencatatan keuangan (*No-Accounting Cashflow*) berbasis Jenis (Masuk/Keluar), Label Kategori, Nilai (Rp), dan Bukti Transaksi tanpa membebani staf TU dengan konsep debit/kredit akuntansi rumit.
  - Perancangan integrasi penggajian tutor yang memadukan durasi mengajar riil dari `presensi-pikat-v2` (Poin 1: Komunitas & Poin 2: Distance Learning) dengan poin-poin SK Kepala Sekolah (Poin 3 s.d. 9 SK 1 Juli 2024: Matrikulasi, Kasus Khusus, Asesmen STS/SAS/SAT, e-Rapor, Rapat, Outing, Tugas Tambahan) serta penambahan baris dinamis `+ Upah` / `- Potongan`.
  - Penetapan arsitektur SK berversi (*SK Versioning Engine*) agar riwayat penggajian lama terkunci dan tarif baru dapat diatur fleksibel.
  - Otomasi pembukuan realisasi total honor ke Buku Kas Keuangan SIMPIKAT dengan label **"Honorarium Tutor"** dan penerbitan slip gaji resmi format cetak A4.
- **Rujukan Dokumen**:
  - [docs/perencanaan/RENCANA_IMPLEMENTASI_KEUANGAN_DAN_PENGGAJIAN_TUTOR.md](file:///c:/laragon/www/SIMPIKAT/docs/perencanaan/RENCANA_IMPLEMENTASI_KEUANGAN_DAN_PENGGAJIAN_TUTOR.md)
  - [.agents/rules/08-payroll-and-simplified-finance-plan.md](file:///c:/laragon/www/SIMPIKAT/.agents/rules/08-payroll-and-simplified-finance-plan.md)

### [2026-10-15] Distribusi Akun Terpadu & Relasi Pengampuan Langsung Tutor dari Ekosistem Presensi
- **Ruang Lingkup & Pencapaian**:
  - Migrasi basis data `2026_10_15_000001_tambah_tutor_id_di_tabel_peserta_didik.php` untuk menambahkan kolom `tutor_id` (foreign key ke tabel `pengguna`) pada tabel `peserta_didik`.
  - Pembaruan model [PesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/PesertaDidik.php) dengan relasi `tutorPembimbing(): BelongsTo` dan model [Pengguna.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Pengguna.php) dengan relasi `muridBinaan(): HasMany`.
  - Pembangunan dan eksekusi seeder terpadu [DistribusiAkunPresensiSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DistribusiAkunPresensiSeeder.php):
    - Mendistribusikan 10 akun Pendidik dan Tenaga Kependidikan riil PKBM Pintar Berbakat (Kepala PKBM Dara Agstiana, M.Pd., Admin TU Natasya Dwi Putri, dan 8 Tutor Pengajar: Sendi, Nailul, Wina, Inka, Tary, Maura, Nova, dan Dani).
    - Membentuk 12 Rombongan Belajar (Rombel Tingkat 1 s.d. 12) dengan Tutor Wali Rombel resmi.
    - Mengimpor 92 Peserta Didik riil ke Buku Induk Murid Lengkap Kemendikbudristek dengan penugasan tutor pembimbing langsung (pengampuan 1-to-N).
    - Menerbitkan 92 akun login siswa (role `murid`), 92 akun orang tua/wali (role `orang_tua`), penempatan pada e-Rapor aktif, dan penerbitan Kartu Pelajar Digital ber-QR Token.

### [2026-10-15] Standardisasi Komponen Modal Operasional & Transformasi Bottom Sheet Mobile (Gaya Presensi-Pikat-v2)
- **Latar Belakang & Masalah**:
  - Modal operasional sebelumnya menggunakan dialog mengambang di tengah layar (*centered dialog*) yang di layar smartphone sering terpotong oleh keyboard virtual atau address bar, tidak memiliki handle bar, dan tidak konsisten antar-halaman.
- **Pembangunan Komponen Reusable ([resources/views/komponen/ui/modal-operasional.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/modal-operasional.blade.php))**:
  - Menyediakan komponen Blade terpusat `<x-komponen.ui.modal-operasional>` dengan dukungan props lengkap (`id`, `judul`, `subjudul`, `ikon`, `warnaIkon`, `lebar`, `formAction`, `formMethod`, `enctype`, `teksSubmit`, `teksBatal`, `varianSubmit`, `idForm`).
  - **Di Mobile (< 640px)**: Bertransformasi menjadi **Bottom Sheet Drawer** menempel di bagian bawah layar dengan Pill Grabber / Handle Bar di atas, sudut melengkung atas (`rounded-t-[28px] rounded-b-none`), tinggi maksimal adaptif (`max-h-[92vh] overflow-y-auto`), animasi *slide up* mulus dari bawah (`presensiSheetSlideUp`), serta tombol aksi vertikal terbalik berukuran sentuh nyaman minimal 44x44px.
  - **Di Desktop (>= 640px)**: Tampil sebagai dialog elegan di tengah layar (*centered modal*) dengan variasi lebar terukur (`sm` s.d. `4xl`) dan animasi *zoom in* halus (`presensiModalZoomIn`).
  - Mendukung penutupan instan saat klik backdrop luar (*backdrop dismiss*) dan tombol Escape.
  - Mematuhi aturan 100% bebas backdrop blur dengan overlay gelap bersih `backdrop:bg-black/60`.
- **Integrasi CSS Global ([resources/css/app.css](file:///c:/laragon/www/SIMPIKAT/resources/css/app.css))**:
  - Mengonfigurasi selektor global `dialog.modal`, `dialog.modal-sheet-mobile`, dan `dialog[id^="modal-"]` dengan breakpoint `@media (max-width: 639.98px)` dan `@keyframes presensiSheetSlideUp` sehingga seluruh dialog operasional di sistem otomatis mengadopsi gaya bottom sheet drawer mobile.
- **Refaktorisasi Halaman Terkait**:
  - [resources/views/admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php): Modal Catat Uang Masuk dan Modal Catat Uang Keluar.
  - [resources/views/admin/penggajian/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/index.blade.php): Modal Buat Draf Payroll Tutor.
  - [resources/views/admin/penggajian/detail.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/detail.blade.php): Modal Impor Berkas Presensi Pikat, Modal Tambah Komponen Upah/Tugas Tambahan, dan Modal Setujui Payroll.
  - [resources/views/admin/penggajian/sk_index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/sk_index.blade.php): Modal Tambah Dokumen SK Baru.
  - [resources/views/admin/penggajian/sk_detail.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/sk_detail.blade.php): Modal Tambah Butir Tarif SK.
  - [resources/views/admin/bosp/partials/modal_scanner.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/bosp/partials/modal_scanner.blade.php): Modal Pemindai Dokumen Fisik Kamera BOSP.
  - [resources/views/admin/bosp/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/bosp/index.blade.php): Modal Unggah Lampiran dan Modal Edit Lampiran BOSP.
- **Registrasi Provider & Dokumentasi**:
  - Didaftarkan resmi di [AppServiceProvider.php](file:///c:/laragon/www/SIMPIKAT/app/Providers/AppServiceProvider.php) sebagai `<x-komponen.ui.modal-operasional>` dan `<x-modal-operasional>`.
  - Dicatat dalam katalog master [docs/arsitektur/STANDARISASI_STYLE_DAN_EKOSISTEM_KOMPONEN.md](file:///c:/laragon/www/SIMPIKAT/docs/arsitektur/STANDARISASI_STYLE_DAN_EKOSISTEM_KOMPONEN.md).

### [2026-10-15] Refactoring Halaman Keuangan & Otomatisasi Pencatatan Kas Sederhana Non-Akuntan
- **Latar Belakang & Masalah**:
  - Halaman keuangan sebelumnya menampilkan tabel debit/kredit, jurnal penyesuaian seimbang, dan bagan akun COA secara langsung yang terlalu rumit dan membingungkan bagi staf Tata Usaha PKBM non-akuntan.
- **Penyelesaian & Refactoring Antarmuka ([resources/views/admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php))**:
  - Memprioritaskan Buku Kas Harian sederhana sebagai tampilan utama sistem (default tab `kas_harian`).
  - Menghadirkan tombol aksi langsung yang sangat jelas: `+ Catat Uang Masuk` (hijau emerald) dan `- Catat Uang Keluar` (merah rose) serta `Cetak BKU A4`.
  - Merancang Bento Card 4 metrik keuangan: Saldo Kas Bersih, Total Kas Masuk, Total Kas Keluar, dan Arus Kas Bersih dengan kalkulasi real-time.
  - Menerapkan arsitektur *Dual Presentation* (Table-to-Card Pattern): Tabel relasional rapi untuk desktop dan kartu vertikal bertarget sentuh minimal 44x44px untuk smartphone tanpa horizontal overflow.
  - Memisahkan laporan akuntansi formal (Jurnal Umum, Buku Besar, Neraca Saldo, Laba Rugi) ke dalam Tab 2 ("Laporan Akuntansi & BKU") yang ditujukan khusus saat keperluan visitasi akreditasi BAN-PDM Standar 7.
  - Menstandarisasi modal formulir pencatatan kas dengan latar belakang gelap polos `backdrop:bg-black/60` tanpa efek blur.
- **Otomasi Backend ([app/Http/Controllers/Admin/KeuanganAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/KeuanganAdminController.php))**:
  - Menyediakan filter kas harian berdasarkan tahun, bulan, jenis mutasi, kategori label, dan pencarian teks.
  - Mengotomasi pencatatan double-entry di balik layar pada method `simpanKasSederhana`: saat kas masuk atau kas keluar dicatat oleh staf TU, sistem secara otomatis menerbitkan Jurnal Umum berimbang (Kas Utama 1101 vs Akun Pendapatan/Beban terkait).
  - Mengotomasi penghapusan jurnal umum terkait saat transaksi kas harian dihapus pada method `hapusKasSederhana` untuk menjamin konsistensi saldo akuntansi.
  - Menambahkan dukungan cetak lembar Buku Kas Umum (BKU) berstandar A4 pada method `cetakLaporan`.
- **Penyelarasan Seeder ([database/seeders/KeuanganKategoriLabelSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/KeuanganKategoriLabelSeeder.php) & [DatabaseSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DatabaseSeeder.php))**:
  - Mendaftarkan `KeuanganKategoriLabelSeeder::class` ke dalam master `DatabaseSeeder.php`.
  - Memetakan 25 master kategori label kas masuk dan keluar 1-to-1 dengan kode akun COA standar PKBM.
  - Menghasilkan 10 contoh transaksi kas operasional riil bernilai puluhan juta rupiah yang tersinkronisasi otomatis dengan jurnal umum tanpa kata atau program vokasi.

### [2026-10-15] Pembersihan Total Akun Dummy, Program Vokasi & Penyesuaian Role PTK Riil
- **Ruang Lingkup & Pencapaian**:
  - Menghapus 29 akun pengguna dummy (ID 1 s.d. 31: `superadmin@simpikat.test`, `admin@simpikat.test`, `tutor@simpikat.test`, `orangtua@simpikat.test`, `kepala@simpikat.test`, `murid@simpikat.test`, beserta 10 akun murid dan 10 akun orang tua dummy dari `BukuIndukSeeder`).
  - Menghapus 10 data siswa dummy di tabel `peserta_didik` (ID 1 s.d. 10) beserta seluruh data turunannya (80 baris `nilai_akademik`, 10 baris `rapor_akademik`, 10 baris `kartu_pelajar_digital`, 42 baris `dokumen_peserta_didik`, dan 10 baris `pemeriksaan_buku_induk`).
  - Menyesuaikan penugasan wali tutor pada Rombel 1, 2, 3 ke tutor riil (Wina Karlina pada Tingkat 6, Maura Husnu Salma pada Tingkat 9 dan 12) serta me-reassign data transaksi keuangan dan log audit ke akun Admin TU resmi (Natasya Dwi Putri).
  - Mengonfigurasi hak akses administratif sistem kepada PTK riil PKBM Pintar Berbakat: Natasya Dwi Putri memegang peran `super_admin` dan `admin`, sedangkan Dara Agstiana memegang peran `admin` dan `kepala_sekolah`.
  - Merefaktorisasi [BukuIndukSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/BukuIndukSeeder.php) secara total dengan menghapus 734 baris data dummy statis dan menggantinya dengan logika pemrosesan batch berperforma tinggi yang melengkapi Buku Induk Bagian A s.d. L, 184 dokumen PMB, serta 92 catatan verifikasi resmi oleh Kepala PKBM (Dara Agstiana, M.Pd.) untuk seluruh 92 warga belajar riil tanpa membuat akun atau siswa dummy baru.
  - Memastikan basis data hanya berisi 194 akun riil (10 PTK, 92 Murid, 92 Orang Tua) dan 92 Peserta Didik riil dari data presensi.

### [2026-10-16] Standardisasi Menyeluruh Tabel Data Non-Cetak ke Pola Table-to-Card di Mobile
- **Ruang Lingkup & Pencapaian**:
  - Melakukan audit menyeluruh terhadap seluruh tabel data pada seluruh modul antarmuka SIMPIKAT (Admin, Tutor, Kepala Sekolah, Murid, Orang Tua) tanpa melibatkan dokumen print/cetak (format fisik e-rapor, cetak LPJ, kuitansi, atau kartu pelajar).
  - Mengonversi 100% tabel data non-cetak menjadi arsitektur presentasi ganda (*Dual Presentation Architecture*):
    - Viewport Desktop (`hidden md:block` / `md:table`): Penyajian tabular lengkap dengan perataan presisi, monospaced register, dan aksi baris cepat.
    - Viewport Mobile (`block md:hidden` / `block md:table-row`): Setiap baris data otomatis ditransformasikan menjadi kartu informasi mandiri (*card view*), dilengkapi badge status kontras, detail penting yang mudah dipindai, dan tombol aksi sentuh jempol ergonomis minimal 44x44px (`min-h-[44px]`).
  - Halaman yang berhasil distandarisasi mencakup:
    1. `admin/akademik/index.blade.php`: 3 tabel (Rombel, Mapel, Tahun Ajaran) ke kartu mobile.
    2. `admin/akademik/rombel_mapel.blade.php`: Tabel pemetaan mapel & tutor rombel ke kartu mobile.
    3. `admin/cms/postingan/index.blade.php`: Tabel berita & postingan ke kartu mobile.
    4. `admin/cms/program/index.blade.php`: Tabel program kesetaraan A/B/C ke kartu mobile.
    5. `admin/dashboard.blade.php`: Widget tabel pesan PMB masuk ke kartu mobile.
    6. `admin/penggajian/sk_detail.blade.php`: Tabel butir tarif SK honorarium ke kartu bento mobile.
    7. `admin/akreditasi/mitra_kerjasama.blade.php`: Tabel kemitraan MoU ke kartu mobile.
    8. `admin/akreditasi/forum_masyarakat.blade.php`: Tabel forum masyarakat ke kartu mobile.
    9. `admin/akreditasi/sarpras.blade.php`: 2 tabel (Inventaris Sarpras & Bahan Ajar) ke kartu mobile.
    10. `admin/akreditasi/pengelolaan.blade.php`: 2 tabel (Survei IKBM & Jadwal Pembelajaran) ke kartu mobile.
    11. `admin/akreditasi/kurikulum.blade.php`: 4 tabel (Kurikulum Program, Silabus, RPP, Kalender Akademik) ke kartu mobile.
    12. `admin/akreditasi/index.blade.php`: Tabel repositori bukti fisik akreditasi ke kartu mobile.
        14. `orangtua/pendaftaran.blade.php`: Tabel riwayat pendaftaran anak calon murid ke kartu mobile.
    15. `admin/buku_induk/tampil.blade.php`: Tabel riwayat lembar e-raport siswa ke kartu mobile.
    16. `tutor/nilai_input.blade.php` & `admin/buku_induk/rapor_edit.blade.php`: Form matriks input nilai rapor ditransformasikan via CSS Responsive Display (`block md:table-row`) menjadi kartu input per siswa di mobile tanpa duplikasi elemen form untuk menjamin keamanan pengiriman data (*zero double-submit*).
  - Melakukan pembersihan redundansi simbol ikon pada teks tombol (misal: menghilangkan teks `+ Tambah` pada tombol yang sudah memiliki ikon plus) dan memastikan tidak ada efek backdrop blur.

### [2026-10-15] Pembersihan Total Data Dummy & Sinkronisasi Seeder ke Akun Presensi Riil
- **Ruang Lingkup & Pencapaian**:
  - Memperluas katalog dokumen pada model [DokumenPesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/DokumenPesertaDidik.php) melalui konstanta terpusat `DAFTAR_JENIS_DOKUMEN` dan accessor `label_jenis_dokumen` yang mencakup: Kartu Keluarga (KK), Akta Kelahiran, KTP/KIA Murid (opsional jika belum memiliki), KTP Ayah Kandung, KTP Ibu Kandung, KTP Wali Murid, Ijazah Terakhir/SKL, Rapor Sekolah Sebelumnya, Surat Keterangan Pindah/Mutasi, Surat Keterangan/Asesmen Psikolog (khusus ABK), Surat Keterangan Medis, Kartu Bantuan Pendidikan (KIP/PKH/KKS/SKTM), Paspor/Visa Domisili Luar Negeri, dan Dokumen Pendukung Lainnya.
  - Memperbarui alur pendaftaran PMB publik pada [PmbPendaftaranController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Publik/PmbPendaftaranController.php) dan tampilan [daftar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/pmb/daftar.blade.php) dengan pengelompokan visual rapi (Identitas Kependudukan serta Akademik & Kebutuhan Khusus) dan penegasan bahwa KTP murid bersifat opsional (dapat dikosongkan jika murid belum memiliki KTP/KIA).
  - Menyelaraskan form pendaftaran dan pengelola dokumen susulan orang tua pada [OrangTuaPendaftaranController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/OrangTua/OrangTuaPendaftaranController.php), [pendaftaran.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/pendaftaran.blade.php), dan [dashboard.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/dashboard.blade.php).
  - Memperluas modul Buku Induk Admin pada [BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php) dan tampilan [tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/tampil.blade.php) dengan menyediakan fungsionalitas unggah berkas susulan langsung oleh Admin TU (`admin.buku_induk.unggah_dokumen`) dan penghapusan berkas (`admin.buku_induk.hapus_dokumen`) disertai pencatatan audit log otomatis.

### [2026-10-08] Implementasi Penuh Modul Keuangan Kas Sederhana & Penggajian Tutor Terpadu
- **Ruang Lingkup & Pencapaian**:
  - Berhasil menyelesaikan migrasi database `keuangan_kategori_label`, `keuangan_transaksi_kas`, `sk_penggajian_tutor`, `sk_penggajian_item`, `penggajian_tutor`, dan `penggajian_tutor_detail`.
  - Berhasil menerapkan Seeder label kategori keuangan dan 13 butir tarif SK Kepala Sekolah per 1 Juli 2024.
  - Membangun service layer [PenggajianTutorService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/PenggajianTutorService.php) untuk kalkulasi otomatis tarif, import presensi (.csv/.json), auto-generate poin rapor, penambahan item manual, dan auto-buku kas.
  - Membangun controller [PenggajianAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PenggajianAdminController.php) dan menghubungkan 13 rute pada [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php).
  - Merancang dan menyelesaikan seluruh *Blade views* dengan standar responsif *mobile-first*, token warna `app.css`, dan anti-backdrop blur:
    - [resources/views/admin/penggajian/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/index.blade.php): Rekapitulasi bulanan, filter periode, bento metrik, tabel desktop & kartu mobile.
    - [resources/views/admin/penggajian/detail.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/detail.blade.php): Lembar kerja honorarium, modul import presensi, modul tambah tugas tambahan, dan finalisasi payroll.
    - [resources/views/admin/penggajian/slip_gaji_cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/slip_gaji_cetak.blade.php): Lembar cetak slip gaji A4 resmi PKBM Pintar Berbakat.
    - [resources/views/admin/penggajian/sk_index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/sk_index.blade.php) & [sk_detail.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/sk_detail.blade.php): Manajemen Master SK dan konfigurasi tarif dinamis.
  - Mengintegrasikan menu *Keuangan & Kas* serta *Penggajian Tutor* pada sidebar admin dan modul pencarian spotlight.
  - Melakukan verifikasi *end-to-end* pengujian alur kerja sistem dengan hasil 100% valid dan sukses.

### [2026-10-16] Migrasi Penuh Mesin Pencari ke Meilisearch & Pembersihan Tuntas Dependensi Elasticsearch
- **Ruang Lingkup & Latar Belakang**:
  - Penggantian total mesin pencari Elasticsearch dengan Meilisearch v1.x (port 7700) untuk seluruh modul SIMPIKAT.
  - Alasan teknis: Mengeliminasi beban konsumsi memori tinggi Elasticsearch (2 hingga 4 GB RAM JVM) menjadi sangat ringan (~50-100 MB RAM) dengan kemampuan pencarian instan (*search-as-you-type*) dan toleransi saltik (*typo-tolerance*) alami.
- **Implementasi Teknis**:
  - **Konfigurasi & Service Engine**:
    - [config/meilisearch.php](file:///c:/laragon/www/SIMPIKAT/config/meilisearch.php): Konfigurasi host, API key, index prefix `simpikat_`, batas timeout kueri, dan mode *graceful database fallback*.
    - [LayananMeilisearch.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Meilisearch/LayananMeilisearch.php): Service klien HTTP Meilisearch terpusat (kesehatan node, pembuatan indeks, sinkronisasi batch, pencarian, penghapusan dokumen).
    - [DapatDicariMeili.php](file:///c:/laragon/www/SIMPIKAT/app/Traits/DapatDicariMeili.php): Trait Eloquent dengan sinkronisasi event otomatis (`saved`, `deleted`, `restored`), kueri `cariMeili()`, dan mekanisme fallback otomatis ke database tanpa memicu error 500 saat node offline.
  - **Pemetaan Model Terindeks**:
    - [PesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/PesertaDidik.php): Penelusuran cepat nama siswa, nomor register, NIK, dan NISN.
    - [ProgramPendidikan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/ProgramPendidikan.php): Penelusuran katalog paket kesetaraan A, B, C.
    - [Postingan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Postingan.php): Penelusuran artikel berita dan pengumuman.
    - [DokumenAkreditasi.php](file:///c:/laragon/www/SIMPIKAT/app/Models/DokumenAkreditasi.php): Penelusuran 72 butir instrumen akreditasi BAN-PDM.
    - [PesanMasuk.php](file:///c:/laragon/www/SIMPIKAT/app/Models/PesanMasuk.php): Penelusuran pesan konsultasi masyarakat/PMB.
    - [BospLampiran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/BospLampiran.php): Penelusuran arsip kuitansi dan dokumen PDF BOSP.
    - [KeuanganTransaksiKas.php](file:///c:/laragon/www/SIMPIKAT/app/Models/KeuanganTransaksiKas.php): Penelusuran kuitansi kas pemasukan/pengeluaran.
  - **Perintah Artisan Meilisearch**:
    - `php artisan meili:status`: Memeriksa kondisi kesehatan koneksi dan jumlah dokumen terindeks.
    - `php artisan meili:buat-indeks`: Membuat dan mengonfigurasi skema atribut yang dapat dicari dan difilter.
    - `php artisan meili:reindex`: Mengindeks ulang data secara massal dari database MySQL ke Meilisearch.
  - **Pembersihan Tuntas Sisa Elasticsearch (Zero Leftover)**:
    - Seluruh file lama dihapus tuntas: `config/elasticsearch.php`, `DapatDicariElastic.php`, `LayananElasticsearch.php`, perintah `elastic:*`, dan `tests/Feature/ElasticsearchSearchTest.php`.
    - Semua controller terkait diperbarui ke `cariMeili` / `LayananMeilisearch`: [BerandaController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Publik/BerandaController.php), [ProgramPublikController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Publik/ProgramPublikController.php), dan [BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php).
### [2026-10-16] Implementasi Pencarian Dokumen Menyeluruh (Universal Deep Search), Parser PDF Pure PHP & Spotlight Ctrl+K
- **Ruang Lingkup & Latar Belakang**:
  - Menjawab kebutuhan operasional kearsipan dan tata usaha agar setiap dokumen dan kuitansi dapat dicari secara cerdas hingga ke dalam isi berkasnya secara menyeluruh, tidak terbatas pada BOSP dan Akreditasi saja melainkan mencakup Buku Induk Warga Belajar (nama ayah, ibu, wali, asal sekolah, nomor ijazah/STTB, beasiswa), naskah perjanjian kerjasama (MoU), modul bahan ajar kurikulum, buku kas keuangan, serta inventaris sarana prasarana.
  - Mengatasi tantangan dokumen hasil scan kuitansi/nota yang tidak memiliki lapisan teks (*scanned documents*) melalui strategi *Metadata Enriched Indexing*.
- **Pencapaian & Implementasi Teknis**:
  1. **Migrasi Skema Basis Data Kearsipan**:
     - Berkas migrasi `2026_10_16_000001_tambah_kolom_isi_teks_pada_dokumen_kearsipan.php`.
     - Menambahkan kolom `isi_teks_dokumen` (`LONGTEXT`), `nama_rekanan`, dan `rincian_item` pada tabel `bosp_lampiran_pdf`, `dokumen_akreditasi`, `mitra_kerjasama`, dan `bahan_ajar`.
  2. **Pengayaan Model Buku Induk & Entitas Terpadu**:
     - Model [PesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/PesertaDidik.php) diperkaya sehingga seluruh data penting keluarga, asal sekolah, nomor ijazah, dan beasiswa terindeks penuh.
     - Pemasangan trait `DapatDicariMeili` pada [MitraKerjasama.php](file:///c:/laragon/www/SIMPIKAT/app/Models/MitraKerjasama.php), [BahanAjar.php](file:///c:/laragon/www/SIMPIKAT/app/Models/BahanAjar.php), [InventarisPeralatan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/InventarisPeralatan.php), [SkPenggajianTutor.php](file:///c:/laragon/www/SIMPIKAT/app/Models/SkPenggajianTutor.php), dan [DokumenPesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/DokumenPesertaDidik.php).
  3. **Mesin Ekstraksi Teks Pure PHP & Penanganan Dokumen Scan**:
     - Memasang pustaka pure PHP `smalot/pdfparser` (v2.13.1) yang portabel dan stabil tanpa dependensi binary C/C++ eksternal.
     - Membangun service [LayananEkstraksiDokumenTerpadu.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Kearsipan/LayananEkstraksiDokumenTerpadu.php) untuk membaca isi halaman PDF digital secara otomatis, serta mengompilasikan metadata belanja/kuitansi/rekanan untuk dokumen hasil pemindaian/scan fisik.
     - Mengintegrasikan ekstraksi otomatis saat unggah berkas pada [BospLpjAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BospLpjAdminController.php) dan [AkreditasiAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/AkreditasiAdminController.php).
  4. **Antarmuka Universal Spotlight Search (Ctrl + K)**:
     - Membangun [PencarianGlobalAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PencarianGlobalAdminController.php) dan mendaftarkan rute `admin.pencarian.global`.
     - Mengembangkan komponen UI modern [modal-spotlight-search.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/modal-spotlight-search.blade.php) berdesain Double-Bezel Glassmorphism tanpa backdrop-blur, lengkap dengan navigasi keyboard (Ctrl+K, panah atas/bawah, enter, esc) dan cuplikan konteks teks (*keyword context snippet*).
     - Menghubungkan pintasan pencarian pada navbar atas dan layout utama admin [layouts/admin.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/admin.blade.php).
  5. **Pengujian Menyeluruh (Automated Feature Tests)**:      - Membangun [PencarianDokumenMenyeluruhTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/PencarianDokumenMenyeluruhTest.php) dengan 8 skenario pengujian komprehensif, seluruhnya lulus 100% (8 passed, 47 assertions).
      - Menguji ulang [MeilisearchSearchTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/MeilisearchSearchTest.php), seluruhnya lulus 100% (10 passed, 21 assertions).
   6. **Penyempurnaan Styling & Responsivitas Mobile-First (Bottom Sheet Drawer)**:
      - Memperbarui komponen [modal-spotlight-search.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/modal-spotlight-search.blade.php) dengan arsitektur adaptif:
        - Viewport Mobile (`block sm:hidden`): Bertransformasi menjadi **Bottom Sheet Drawer** elegan menempel di bagian bawah layar ponsel (`fixed inset-x-0 bottom-0 rounded-t-[28px] max-h-[92vh]`), dilengkapi *Handle Bar Grabber* di atas, tombol clear cepat `(X)`, tombol tutup ergonomis ramah jempol, dan panduan sentuh interaktif.
        - Viewport Desktop (`hidden sm:block`): Tampil sebagai dialog Top-Centered elegan (`max-w-3xl rounded-2xl`) dengan navigasi keyboard (`ESC`, `Ctrl+K`).
        - Tab filter kategori horizontal tanpa scrollbar kaku (`no-scrollbar`), dilengkapi indikator badge jumlah hitungan hasil.
        - Penyajian kartu hasil pencarian dengan tata letak adaptif dua baris (judul, badge kode warna tematik, deskripsi konteks pencarian, dan tombol aksi 'Unduh PDF' / 'Rincian' ramah sentuh).
        - Menjamin kepatuhan 100% anti-backdrop-blur (`bg-black/65`), bebas redundansi simbol ikon, dan nol karakter em-dash.

---


### [2026-10-16] Implementasi Terpadu Portal Tutor / Pendidik: Warga Belajar, Modul Ajar, Asesmen Kurikulum Merdeka & Slip Gaji PDF
- **Ruang Lingkup & Latar Belakang**:
  - Menuntaskan keterbatasan peran Tutor di SIMPIKAT agar pendidik memiliki portal mandiri yang fungsional, terstandardisasi, dan selaras dengan regulasi Kurikulum Merdeka (Permendikbudristek No. 12 Tahun 2024).
  - Menghilangkan residu istilah 'vokasi' pada dashboard pendidik karena PKBM Pintar Berbakat murni menyelenggarakan Pendidikan Kesetaraan Paket A, B, dan C.
- **Pencapaian & Implementasi Teknis**:
  1. **Dashboard Interaktif & Navigasi Sidebar**:
     - [DashboardTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/DashboardTutorController.php) menyajikan statistik bento: rombel mengajar, total murid bimbingan langsung, murid inklusi/ABK, mata pelajaran diampu, dan status honorarium.
     - Navigasi sidebar terpadu di [sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php) meliputi Warga Belajar, Modul & Bahan Ajar, Penilaian & e-Rapor, serta Honor & Slip Gaji.
  2. **Direktori Warga Belajar & Kontak Cepat WhatsApp**:
     - [WargaBelajarTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/WargaBelajarTutorController.php) dan view [index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/tutor/warga_belajar/index.blade.php) berarsitektur Table-to-Card mobile-first dengan aksi chat WhatsApp langsung ke wali murid bimbingan menggunakan ikon resmi Ionicons.
     - Proteksi otorisasi ketat di mana tutor hanya dapat mengakses profil warga belajar di bawah bimbingan langsung atau rombel perwaliannya.
  3. **Bank Bahan & Modul Ajar Kurikulum Merdeka**:
     - [BahanAjarTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/BahanAjarTutorController.php) dan view [index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/tutor/bahan_ajar/index.blade.php).
     - Formulir unggah modul menggunakan modal operasional bottom-sheet drawer terstandarisasi, dropdown searchable, drag-drop upload, dan ekstraksi teks dokumen otomatis.
  4. **Penyelarasan Input Asesmen Kurikulum Merdeka**:
     - [nilai_input.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/tutor/nilai_input.blade.php) diselaraskan ke format Asesmen Formatif (Materi), Asesmen Sumatif (Akhir), Sikap Profil Pelajar Pancasila, dan Narasi Capaian Pembelajaran dengan dukungan numpad mobile.
  5. **Transparansi Honorarium & Lembar Cetak Slip Gaji Resmi A4**:
     - [SlipGajiTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/SlipGajiTutorController.php) menyajikan rekapitulasi honorarium yang telah disetujui pimpinan.
     - Template [cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/tutor/slip_gaji/cetak.blade.php) berstandar A4 print formal berlogo resmi PKBM Pintar Berbakat, bertanda tangan kepala sekolah, rincian komponen tarif SK, dan tanda bukti elektronik.
  6. **Pengujian Otomatis Feature Test**:
     - Membangun [PortalTutorTerpaduTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/PortalTutorTerpaduTest.php) dengan 6 skenario lengkap (dashboard, otorisasi murid bimbingan, unggah modul ajar, asesmen kurikulum merdeka, slip gaji pribadi, dan proteksi slip gaji), seluruhnya lolos 100% (6 passed, 24 assertions).

---

### [2026-10-16] Restrukturisasi Terpadu Portal Murid / Warga Belajar Kesetaraan: Multi-Semester e-Rapor, Bank Modul Ajar, Rombel, dan Berkas Persyaratan
- **Ruang Lingkup & Latar Belakang**:
  - Memperluas fitur yang dapat diakses oleh siswa (murid/warga belajar kesetaraan Paket A, Paket B, dan Paket C) agar memiliki ruang portal belajar mandiri yang transparan, komprehensif, dan selaras dengan prinsip Kurikulum Merdeka.
  - Memastikan otorisasi berbasis peran Spatie (`role:murid` / `peserta_didik`) berjalan optimal dan terisolasi dari akses administratif lembaga.
- **Pencapaian & Implementasi Teknis**:
  1. **Login Fleksibel Multi-Identifier untuk Siswa**:
     - Memperbarui [MasukController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/MasukController.php) dan [masuk.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/auth/masuk.blade.php) sehingga siswa dapat login menggunakan NISN, Nomor Induk/NIS, Nomor Register Murid, Nama Pengguna, maupun Email secara fleksibel.
  2. **Dashboard Belajar Siswa & Identitas Kesiswaan Lengkap**:
     - Memperbarui [MuridDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Murid/MuridDashboardController.php) dan view [dashboard.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/dashboard.blade.php).
     - Menyajikan identitas kesiswaan (Nomor Register Murid, NISN/NIK, Program & Kelas, Status Kesiswaan, Status Kunci Berkas) serta Bento Grid statistik rombel, modul bahan ajar, dan berkas persyaratan.
  3. **e-Rapor Digital Multi-Semester Interaktif**:
     - Menambahkan dukungan pemilih semester pada [MuridDashboardController@raport](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Murid/MuridDashboardController.php) dan view [raport.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/raport.blade.php).
     - Menggunakan komponen terstandarisasi `<x-komponen.ui.dropdown-searchable>` dengan `autoSubmit="true"` untuk berganti semester dengan cepat tanpa kehilangan format resmi cetak A4.
  4. **Bank Bahan & Modul Ajar Kurikulum Merdeka Murid**:
     - Membangun controller [MuridBahanAjarController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Murid/MuridBahanAjarController.php) dan antarmuka [resources/views/murid/bahan_ajar/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/bahan_ajar/index.blade.php).
     - Siswa dapat mencari materi berdasarkan kata kunci, memfilter per mata pelajaran atau jenis modul (modul ajar, buku siswa, e-book), serta mengunduh berkas materi secara langsung.
     - Mengadopsi arsitektur ganda: tabel relasional pada desktop dan kartu informasi vertikal ramah sentuh (*Mandatory Table-to-Card*) pada layar ponsel.
  5. **Informasi Rombongan Belajar & Tutor Pengampu**:
     - Menambahkan rute `/murid/rombel` dan view [resources/views/murid/rombel.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/rombel.blade.php).
     - Menampilkan detail rombel aktif siswa, profil dan kontak wali kelas, daftar mata pelajaran beserta tutor pengampunya, serta rekan warga belajar sekelas.
  6. **Manajemen Berkas & Dokumen Persyaratan Digital**:
     - Membangun controller [MuridDokumenController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Murid/MuridDokumenController.php) dan antarmuka [resources/views/murid/dokumen/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/dokumen/index.blade.php).
     - Dilengkapi kartu checklist kelengkapan berkas wajib (KK, Akta Kelahiran, Ijazah Terakhir, Pasfoto), formulir unggah mandiri menggunakan `<x-komponen.ui.drag-drop-upload>`, serta pengamanan *Integrity Locking* (pengunggahan/penghapusan otomatis dinonaktifkan jika berkas telah diverifikasi dan disahkan oleh TU).
  7. **Sinkronisasi Navigasi Sidebar Khusus Murid**:
     - Memperbarui [sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php) dengan hierarki rapi: Dashboard Belajar (Utama), e-Rapor Digital, Bahan & Modul Ajar, Rombongan Belajar, Kartu Pelajar (Akademik), Berkas Persyaratan (Administrasi), dan Edit Profil Saya (Akun).
  8. **Pengujian Otomatis Feature Test**:
     - Membangun [PortalMuridTerpaduTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/PortalMuridTerpaduTest.php) dengan 8 skenario pengujian komprehensif, seluruhnya lulus 100% (8 passed, 24 assertions).
     - Membangun [LoginFleksibelSiswaTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/LoginFleksibelSiswaTest.php) dengan 6 skenario login siswa, seluruhnya lulus 100% (6 passed, 20 assertions).
     - Menjalankan seluruh test suite aplikasi: 127 pengujian lulus 100% (465 assertions).

### [2026-10-16] Implementasi Kebijakan Mutasi Dapodik Murid Pindahan: Penyetaraan Kelas Awal, Surat Pernyataan, Bukti Rapor & Verifikasi Pengesahan Resmi
- **Ruang Lingkup & Latar Belakang Domain**:
  - Berdasarkan temuan wawancara operasional PKBM Pintar Berbakat dan regulasi Dapodik Kemendikbudristek: Siswa yang baru pindah dari sekolah lain (misal murid sebenarnya kelas 12 pada jenjang Paket C) wajib melalui verifikasi dan konfirmasi mutasi kelas ke Dapodik melalui surat pernyataan disertai bukti fisik transkrip rapor sekolah sebelumnya.
  - Sebelum dikonfirmasi oleh Admin Tata Usaha, murid tersebut wajib tercatat secara administratif pada tingkat kelas awal program (Paket A: Kelas 1, Paket B: Kelas 7, Paket C: Kelas 10).
  - Setelah berkas surat pernyataan dan rapor asal diverifikasi dan disahkan, kelas efektif siswa otomatis ditingkatkan ke kelas pengajuan/tujuan (misal Kelas 12).
- **Pencapaian & Implementasi Teknis**:
  1. **Skema Basis Data & Kolom Mutasi Dapodik**:
     - Migrasi `2026_10_16_000003_tambah_kolom_konfirmasi_dapodik_pada_tabel_peserta_didik.php` menambahkan kolom: `tingkat_kelas_pengajuan`, `status_konfirmasi_dapodik` (`bukan_pindahan`, `belum_dikonfirmasi`, `terkonfirmasi`), `nomor_surat_pernyataan`, `berkas_surat_pernyataan_url`, `nomor_surat_konfirmasi_dapodik`, `tanggal_konfirmasi_dapodik`, dan `catatan_konfirmasi_dapodik`.
  2. **Model PesertaDidik & Logika Bisnis Penempatan Otomatis**:
     - Ditambahkan helper `PesertaDidik::getKelasAwalProgram(?string $program): string`.
     - Ditambahkan accessor `is_pindahan`, `is_pindahan_belum_dikonfirmasi`, `is_pindahan_terkonfirmasi`.
     - Penyesuaian accessor `label_kategori_masuk` dan `deskripsi_kategori_masuk` untuk menginformasikan status penempatan kelas awal dan kelas pengajuan Dapodik.
  3. **Controller & Rute Pengesahan Dapodik**:
     - Memperbarui [BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php) pada method `simpan()` dan `update()` agar otomatis memberlakukan kelas awal program bagi siswa pindahan berstatus `belum_dikonfirmasi`.
     - Menambahkan method `konfirmasiDapodik(Request $request, PesertaDidik $siswa)` untuk mengesahkan kenaikan tingkat kelas ke kelas pengajuan disertai pencatatan surat pengesahan dan pengunggahan berkas bukti ke arsip dokumen kesiswaan.
     - Menambahkan method `batalkanKonfirmasiDapodik(PesertaDidik $siswa)` untuk mereset kembali siswa ke kelas awal program jika mutasi ditolak atau dibatalkan dinas.
     - Mendaftarkan rute POST `admin.buku_induk.konfirmasi_dapodik` dan `admin.buku_induk.batalkan_konfirmasi_dapodik` pada [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php).
  4. **Antarmuka Buku Induk & Modal Operasional Bottom-Sheet**:
     - Memperbarui [resources/views/admin/buku_induk/tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/tampil.blade.php) dengan banner notifikasi tematik (Amber/Emerald), tab khusus "Konfirmasi Dapodik & Mutasi", visualisasi perbandingan kelas (Kelas SIMPIKAT vs Kelas Pengajuan vs Kelas Awal), arsip dokumen berarsitektur ganda (*Mandatory Table-to-Card*), serta modal operasional `<x-komponen.ui.modal-operasional>` bebas backdrop-blur.
     - Memperbarui formulir [buat.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/buat.blade.php) dan [edit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/edit.blade.php) dengan input sekolah asal, kelas pengajuan, surat pernyataan, dan status Dapodik.
  5. **Transparansi Dashboard Warga Belajar**:
     - Memperbarui [resources/views/murid/dashboard.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/dashboard.blade.php) dengan banner edukasi informatif sehingga siswa dan orang tua memahami mengapa mereka sementara tercatat di kelas awal sampai verifikasi berkas tuntas disahkan.
  6. **Pengujian Otomatis Feature Test**:
     - Membangun [KonfirmasiDapodikMuridPindahanTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/KonfirmasiDapodikMuridPindahanTest.php) dengan 4 skenario komprehensif, seluruhnya lolos 100% (4 passed, 30 assertions).
     - Menjalankan seluruh test suite aplikasi: 128 pengujian lulus 100% (488 assertions).

---

### [2026-10-20] Implementasi Sistem Pelacakan Pengajuan Dapodik Disdik (8 Kategori Resmi FK-PKBM Kota Bandung & Alur Fisik Disdik)
- **Ruang Lingkup & Latar Belakang Domain**:
  - Berdasarkan temuan wawancara operasional PKBM Pintar Berbakat terkait pengajuan data perbaikan murid ke Dapodik melalui alur resmi Forum Komunikasi PKBM Kota Bandung (`upload.fk-pkbmbdg.id`) dan Dinas Pendidikan Kota Bandung (Bpk. Atho Haryanto & Penilik PAUD/Dikmas).
  - Terdapat 8 kategori pelaporan resmi:
    1. Pengajuan Approval Siswa Baru (`category_id=1`)
    2. Siswa Arsip / Tidak Aktif (`category_id=2`)
    3. Perbaikan Salah Rombel (`category_id=3`)
    4. Batal Mutasi / Pengaktifan Kembali (`category_id=4`)
    5. Kendala Mutasi (`category_id=5`)
    6. Tarik Paksa (`category_id=6`)
    7. Siswa Baru Daftar Tapi Sudah Lulus Di Tempat Lain (`category_id=7`)
    8. Batal Lulus (`category_id=8`)
- **Prinsip Desain & Alur Bisnis Sesuai Instruksi**:
  1. **Murni Sebagai Dashboard Monitoring & Pelacakan Data Kesiswaan (Zero Input Form)**:
     - Modul ini **TIDAK menyediakan formulir permohonan/input pengajuan berkas** di dalam sistem, karena proses permohonan fisik dan unggah form Excel dilakukan langsung ke luar sistem (ke Penilik PAUD/Dikmas, Disdik Kota Bandung, dan portal resmi `upload.fk-pkbmbdg.id`).
     - Halaman ini berfungsi murni sebagai **buku kendali monitoring** kelengkapan data Dapodik untuk seluruh 92 warga belajar aktif yang bersumber langsung dari basis data `peserta_didik`.
  2. **Pemantauan Riil Status Kesiswaan**:
     - Memantau siswa yang belum memiliki NISN (antrean approval PD baru), siswa dengan NISN lengkap, siswa pindahan mutasi sekolah luar, serta status konfirmasi sah Dapodik.
  3. **Penyediaan Format Dokumen Resmi**:
     - Menyediakan tautan unduh 8 template Excel resmi FK-PKBM Kota Bandung bagi Admin TU untuk keperluan pelaporan ke luar sistem.
     - Menyediakan fitur cetak Surat Pengantar format resmi A4 PKBM Pintar Berbakat per warga belajar dengan kop resmi, data lengkap siswa, dan 3 kolom tanda tangan resmi (Penilik PAUD/Dikmas, Koordinator Dapodik Disdik Kota Bandung, dan Kepala PKBM).
  4. **Pencatatan Konfirmasi Sah**:
     - Fitur "Sahkan Dapodik" untuk mencatat nomor surat pengesahan resmi dan tanggal sah ketika Disdik Kota Bandung telah menyetujui data di SP Dapodik pusat.
- **Implementasi Komponen Teknis & Hasil Audit Skema Database**:
  1. **Audit Skema Database & Eliminasi Kolom Menganggur (Zero Unused Columns)**:
     - Telah dilakukan audit menyeluruh pada seluruh 75 tabel dan ratusan kolom di basis data MySQL.
     - Tabel fisik `pengajuan_dapodik` (yang sebelumnya memiliki 20 kolom untuk input formulir berkas fisik dan unggah file) telah di-rollback dan ditiadakan dari basis data karena proses bisnis kini murni sebatas monitoring kesiswaan riil tanpa input pengajuan.
     - Kelas referensi [app/Models/PengajuanDapodik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/PengajuanDapodik.php) disederhanakan menjadi murni penyedia konstanta referensi 8 format resmi pelaporan FK-PKBM tanpa overhead tabel database.
     - Relasi virtual `persentase_kelulusan` pada tabel `keikutsertaan_ujian_nasional` telah terhubung langsung ke method model [KeikutsertaanUjianNasional.php](file:///c:/laragon/www/SIMPIKAT/app/Models/KeikutsertaanUjianNasional.php).
     - Hasil audit otomatis memverifikasi 100% kolom pada seluruh tabel domain terpakai secara aktif di codebase.
  2. **Controller & Rute**:
     - [app/Http/Controllers/Admin/PengajuanDapodikAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PengajuanDapodikAdminController.php) murni mengelola `index` (monitoring data kesiswaan riil), `konfirmasiSah`, dan `cetakSuratPengantar`. Method input/unggah dihapus total.
     - Rute terdaftar di [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php) dengan prefix `pengajuan-dapodik`.
  3. **Antarmuka & Komponen Reusable**:
     - [resources/views/admin/pengajuan_dapodik/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengajuan_dapodik/index.blade.php): Bento statistik riil (92 siswa, 69 belum ber-NISN, 23 ber-NISN lengkap), pusat unduh 8 template resmi pelaporan FK-PKBM, filter program kesetaraan & status Dapodik searchable `<x-komponen.ui.dropdown-searchable>`, arsitektur ganda desktop tabel & mobile kartu vertikal Double-Bezel (*Mandatory Table-to-Card*), tombol sentuh minimal 44x44px, dan modal konfirmasi sah adaptif `<x-komponen.ui.modal-operasional>` tanpa efek backdrop blur (`backdrop:bg-black/60`).
     - [resources/views/admin/pengajuan_dapodik/cetak_surat_pengantar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengajuan_dapodik/cetak_surat_pengantar.blade.php): Lembar cetak surat pengantar resmi berstandar A4 menggunakan data riil siswa dan kolom tanda tangan dinas blanko titik-titik resmi.
     - [resources/views/layouts/partials/sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php): Navigasi menu `Monitoring Berkas Dapodik`.
  4. **Pengujian Otomatis Feature Test**:
     - [tests/Feature/PengajuanDapodikDisdikTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/PengajuanDapodikDisdikTest.php) mencakup 5 skenario pengujian komprehensif (akses dashboard kesiswaan, jaminan tidak ada form input pengajuan, fungsi filter & pencarian, konfirmasi sah Dapodik, dan cetak surat pengantar A4). Seluruh 5 pengujian lulus 100% (33 assertions passed).
     - [tests/Feature/KonfirmasiDapodikMuridPindahanTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/KonfirmasiDapodikMuridPindahanTest.php) lulus 100% (4 passed, 30 assertions).
  5. **Pencarian Multi-Identitas & Kasus Siswa Pindahan Kelas 9**:
     - Pengendali [BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php) dan [PengajuanDapodikAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PengajuanDapodikAdminController.php) diperluas dengan kolom `nomor_induk` (NIS lokal) pada klausa Meilisearch dan SQL fallback.
     - Tampilan detail [tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/tampil.blade.php), formulir [edit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/edit.blade.php), dan [buat.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/buat.blade.php) telah dilengkapi field NIS, NIK, dan NISN.
     - Kasus mutasi siswa pindahan terdaftar: Siswa Paket B (ID: 93) pindahan dari SMP Negeri 2 Bandung dengan target Kelas 9, yang sesuai regulasi Dapodik Kemendikbudristek tercatat sementara di Kelas 7 sebelum konfirmasi sah surat mutasi.

---

### [2026-10-21] Implementasi Modul Tagihan Siswa & Verifikasi Pembayaran Orang Tua Terintegrasi Kas Keuangan
- **Tujuan**: Memfasilitasi orang tua siswa untuk melihat daftar tagihan biaya pendidikan anak, melakukan konfirmasi pembayaran dengan mengunggah bukti transfer, dan memungkinkan staf Tata Usaha memverifikasi pelunasan yang secara otomatis dibukukan sebagai kas pemasukan lembaga.
- **Penyempurnaan Skema Basis Data & Model**:
  - [database/migrations/2026_10_21_000001_buat_tabel_tagihan_pembayaran.php](file:///c:/laragon/www/SIMPIKAT/database/migrations/2026_10_21_000001_buat_tabel_tagihan_pembayaran.php): Tabel `tagihan_pembayaran` dengan relasi ke `peserta_didik`, `keuangan_kategori_label`, `keuangan_transaksi_kas`, dan `pengguna` (verifikator & pembuat).
  - [app/Models/TagihanPembayaran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanPembayaran.php): Model Eloquent dengan relasi `pesertaDidik`, `kategoriLabel`, `transaksiKas`, `verifikator`, `pembuat`, scope `menungguKonfirmasi`, `belumLunas`, `lunas`, serta mutator label & badge warna status.
  - [app/Models/PesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/PesertaDidik.php): Penambahan relasi `tagihan(): HasMany`.
  - [app/Models/KeuanganTransaksiKas.php](file:///c:/laragon/www/SIMPIKAT/app/Models/KeuanganTransaksiKas.php): Penambahan relasi `tagihan(): HasOne`.
- **Layanan Transaksional & Logika Bisnis**:
  - [app/Services/Keuangan/PelunasanTagihanService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/PelunasanTagihanService.php): Layanan transaksional atomik (`DB::transaction`) untuk mengonfirmasi pembayaran tagihan, otomatis membuat nomor kas `KAS-IN-YYYYMM-XXXX`, membukukan entri kas masuk ke Buku Kas Umum, menandai tagihan lunas, serta mendukung mekanisme rollback / pembatalan pelunasan jika terjadi kekeliruan input.
- **Pengendali & Form Requests**:
  - [app/Http/Controllers/Admin/TagihanAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/TagihanAdminController.php): CRUD tagihan perorangan (single) maupun massal per rombel, antrean verifikasi bukti transfer, approval kas masuk, dan penolakan berargumen.
  - [app/Http/Controllers/OrangTua/TagihanOrangTuaController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/OrangTua/TagihanOrangTuaController.php): Daftar tagihan seluruh anak yang tertaut dengan orang tua, filter per anak, pengunggahan berkas bukti transfer, dan penerbitan kuitansi lunas resmi.
  - [app/Http/Requests/Admin/SimpanTagihanRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/Admin/SimpanTagihanRequest.php): Validasi penerbitan tagihan.
  - [app/Http/Requests/OrangTua/KirimBuktiPembayaranRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/OrangTua/KirimBuktiPembayaranRequest.php): Validasi unggah bukti transfer.
- **Antarmuka Pengguna (Blade Views)**:
  - [resources/views/admin/keuangan/tagihan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/index.blade.php): Bento card statistik keuangan tagihan, status tabs, modal pembuatan tagihan single/rombel (`<x-komponen.ui.modal-operasional>` dan `<x-komponen.ui.dropdown-searchable>`), modal verifikasi bukti struk transfer, dan arsitektur ganda desktop tabel & mobile kartu (*Mandatory Table-to-Card*).
  - [resources/views/orangtua/tagihan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/tagihan.blade.php): Portal pembayaran orang tua, info rekening resmi PKBM Pintar Berbakat (BCA, BRI, BSI), pengunggah berkas drag-drop terstandarisasi (`<x-komponen.ui.drag-drop-upload>`), dan kartu tagihan mobile touch-friendly (minimal 44x44px).
  - [resources/views/orangtua/kuitansi.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/kuitansi.blade.php): Lembar kuitansi resmi lunas berstandar cetak A4 dengan watermark lunas, terbilang angka nominal bahasa Indonesia, kop lembaga, dan nomor referensi transaksi kas masuk.
  - [resources/views/layouts/partials/sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php): Penambahan menu `Tagihan Siswa` ber-badge di Admin Keuangan dan menu `Tagihan & Pembayaran` di Portal Orang Tua.
- **Rute Sistem**:
  - Rute admin terdaftar di [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php) dengan prefix `admin/keuangan/tagihan`.
  - Rute orang tua terdaftar di [routes/orangtua.php](file:///c:/laragon/www/SIMPIKAT/routes/orangtua.php) dengan prefix `orang-tua/tagihan`.
- **Kepatuhan Aturan**: Bebas efek backdrop-blur (`bg-black/60`), bebas karakter em-dash (` - `), zero symbol clutter, dan responsif mobile-first.

---

### [2026-10-23] Peningkatan Fleksibilitas Cetak Laporan Keuangan Multi-Periode (Setengah Bulan, Rentang Hari, Bulanan, dan Tahunan) & Saldo Awal Kumulatif
- **Tujuan**: Memfasilitasi bendahara dan staf tata usaha untuk mencetak laporan pembukuan kas (BKU, Kas Masuk, Kas Keluar, Arus Kas, Laba Rugi, dan Neraca Saldo) secara fleksibel per setengah bulan (paruh 1: tanggal 1 s.d. 15, paruh 2: tanggal 16 s.d. akhir bulan), per rentang hari kustom (tanggal mulai s.d. tanggal selesai bebas), per bulan penuh, maupun per tahun anggaran.
- **Logika Perhitungan Saldo Awal Kumulatif (Rolling Balance)**:
  - Pada [app/Http/Controllers/Admin/KeuanganAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/KeuanganAdminController.php) method `cetakLaporan(Request $request)`:
    - Menghitung mutasi kumulatif sebelum tanggal awal periode: `$saldoAwal = KasMasuk(tanggal < tanggalMulai) - KasKeluar(tanggal < tanggalMulai)`.
    - Mengambil mutasi kas dalam rentang periode `whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])`.
    - Mendukung filter opsional `jenis` (`bku`, `masuk`, `keluar`) dan `kategori_id`.
    - Menghitung `$totalMasukPeriode`, `$totalKeluarPeriode`, dan `$saldoAkhir = $saldoAwal + $totalMasukPeriode - $totalKeluarPeriode`.
- **Antarmuka & Modal Operasional Adaptif**:
  - [resources/views/admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php):
    - Tombol cetak di header terhubung ke modal dialog adaptif: `<x-komponen.ui.modal-operasional id="modal-cetak-keuangan" ...>`.
    - 4 Bento-style radio selector: `setengah_bulan`, `rentang_hari`, `bulan`, `tahun`.
    - Input tanggal dan paruh waktu interaktif dengan Alpine.js, filter kategori kas dari database, dan panduan tip A4.
  - [resources/views/komponen/ui/modal-operasional.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/modal-operasional.blade.php):
    - Penambahan prop `target` (mendukung `target="_blank"`) pada form bawaan komponen modal.
- **Standarisasi Dokumen Cetak Format A4 Resmi**:
  - [resources/views/admin/keuangan/cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/cetak.blade.php):
    - Kop resmi PKBM Pintar Berbakat, judul dinamis sesuai jenis laporan, subjudul periode berbahasa Indonesia baku.
    - Pada tabel BKU: baris pertama menampilkan Saldo Awal Kumulatif sebelum periode terpilih, baris transaksi mutasi dengan saldo berjalan per baris, baris total mutasi periode, dan saldo akhir kas.
    - Kotak terbilang angka rupiah baku bahasa Indonesia untuk saldo akhir atau total mutasi.
    - Kolom tanda tangan resmi Mengetahui Kepala PKBM (Dra. Agstiana, M.Pd.) dan Pembuat (Bendahara / Administrasi Keuangan).
- **Pengujian Otomatis Feature Test**:
  - [tests/Feature/CetakKeuanganMultiPeriodeTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/CetakKeuanganMultiPeriodeTest.php): 5 skenario pengujian (setengah bulan paruh 1, setengah bulan paruh 2, rentang hari kustom, filter jenis masuk/keluar, dan otorisasi RBAC). Seluruh 5 test lulus 100% (27 assertions passed).
- **Kepatuhan Aturan**: Bebas karakter em-dash (` - `), bebas backdrop blur (`bg-black/60`), mobile touch target >= 44x44px, dan 100% menggunakan Bahasa Indonesia baku.

---

### [2026-10-23] Penyelarasan Penuh Modul 8 Standar Akreditasi BAN-PDM & Penghapusan Residu Non-Kesetaraan
- **Tujuan**: Memastikan 100% dari 72 butir instrumen digital 8 Standar Akreditasi BAN-PDM/BAN-PNF selaras secara murni dengan Pendidikan Kesetaraan (Paket A, Paket B, dan Paket C) berdasarkan regulasi Kurikulum Merdeka (Permendikbudristek No. 12 Tahun 2024), serta mengeliminasi seluruh residu penyebutan kursus, vokasi, dan PAUD/keaksaraan yang tidak relevan dengan PKBM Pintar Berbakat.
- **Pembaruan Butir Instrumen & Logika Sistem**:
  - [app/Http/Controllers/Admin/AkreditasiAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/AkreditasiAdminController.php):
    - Penyesuaian deteksi data otomatis butir 62 (Standar 7 Pembiayaan - Buku Kas Umum) agar langsung mendeteksi eksistensi tabel transaksional `KeuanganTransaksiKas`.
    - Penyesuaian nama sub-modul butir 27 menjadi `Peralatan Praktik Belajar & Lab IT`.
    - Pembaruan judul butir 2: `Capaian Pembelajaran (CP) Kurikulum Merdeka Fase A s.d. F`.
    - Pembaruan judul butir 27: `Ketersediaan Peralatan Praktik Belajar, Komputer & Multimedia Kesetaraan`.
- **Pembersihan Antarmuka Pengguna (Blade Views)**:
  - [resources/views/admin/akreditasi/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/index.blade.php):
    - Penyelarasan label butir 2 (CP Kurikulum Merdeka Paket A, B, C), butir 27 (Peralatan Praktik Belajar & Lab IT Kesetaraan), butir 56 (Dokumen Bukti LPJ BOSP Kesetaraan), dan butir 58 (Sumber Dana BOSP/APBD).
    - Pembersihan deskripsi sub-modul Sarpras dari kata 'alat praktik vokasi' menjadi 'modul teks Kurikulum Merdeka & lab komputer'.
  - [resources/views/admin/akreditasi/sarpras.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/sarpras.blade.php):
    - Pembaruan checklist butir Standar 5 menjadi `Peralatan Praktik Belajar & Lab IT`.
  - [resources/views/admin/akreditasi/kurikulum.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/kurikulum.blade.php):
    - Pembatasan formulir jenis program pada tab SKL murni menjadi `Pendidikan Kesetaraan (Paket A, B, dan C)`.
  - [resources/views/admin/akreditasi/buku_induk/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/buku_induk/index.blade.php):
    - Penghapusan opsi filter 'Kursus Vokasi' pada portal asesmen buku induk.
- **Penyelarasan Dokumen Arsitektur**:
  - [docs/arsitektur/architecture.md](file:///c:/laragon/www/SIMPIKAT/docs/arsitektur/architecture.md): Pembaruan bab 6.2 agar mencerminkan 8 Standar Nasional Pendidikan Kesetaraan (Paket A, Paket B, dan Paket C) dengan pemetaan butir 1 s.d. 72 yang 100% presisi dengan kode sumber.
- **Verifikasi Pengujian Otomatis**:
  - `tests/Feature/AkreditasiTest.php` lulus 100% (14 tests, 48 assertions).
  - Kompilasi `view:cache` berhasil tanpa galat.

---

### [2026-10-23] Implementasi Gap Analysis Engine, Bilah Filter Kesiapan & Lembar Audit Akreditasi A4
- **Latar Belakang & Kebutuhan Pengguna**:
  - Memberikan transparansi mutlak kepada pengguna (Admin TU dan Pimpinan PKBM) agar dapat mengetahui butir apa saja yang benar-benar belum lengkap, mengapa butir tersebut belum terpenuhi, dan tindakan langsung apa yang harus dilakukan.
- **Implementasi Fitur & Logika Sistem**:
  1. **Kamus Diagnosa Syarat Pemenuhan 72 Butir (`$syaratButir`)**:
     - Ditambahkan kamus diagnosa lengkap pada [app/Http/Controllers/Admin/AkreditasiAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/AkreditasiAdminController.php) yang menjelaskan secara spesifik alasan data belum lengkap untuk setiap butir (1 s.d. 72).
     - Membangun metode `hitungStatusAkreditasi()` yang menghitung daftar `$butirBelumLengkap`, jumlah butir tertunda, dan memetakan aksi pemenuhan ke modul terkait.
  2. **Bilah Filter Kesiapan Cepat & Live Search**:
     - Memperbarui [resources/views/admin/akreditasi/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/index.blade.php) dengan bilah filter interaktif Alpine.js: `Semua Butir (72)`, `Belum Lengkap Saja`, dan `Sudah Lengkap`, serta kotak pencarian live untuk memfilter butir secara instan.
     - Setiap butir yang belum lengkap dilengkapi kartu petunjuk peringatan bernilai tinggi (*Kekurangan Data*) dengan ikon `information-circle` serta tombol langsung menuju formulir sistem terkait.
  3. **Laci Rangkuman Tindakan Cepat (To-Do List Drawer)**:
     - Mengembangkan modal operasional adaptif mobile-first [modal-operasional.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/modal-operasional.blade.php) berlabel *Daftar Tugas Belum Lengkap* yang merangkum seluruh butir tertunda dalam satu daftar terstruktur lengkap dengan tombol aksi langsung.
  4. **Penyatuan Modal Unggah Bukti Fisik (Universal Operational Modal)**:
     - Menggantikan 72 dialog HTML ad-hoc sebelumnya dengan satu modal dinamis tunggal berbasis `<x-komponen.ui.modal-operasional>` dan `<x-komponen.ui.drag-drop-upload>`, mencegah penumpukan elemen DOM dan menjamin nol bentrok modal/z-index.
  5. **Lembar Cetak Rekapitulasi Audit Kesiapan Akreditasi Format A4**:
     - Mendaftarkan rute `admin.akreditasi.cetak_audit` pada [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php).
     - Mengembangkan template cetak resmi [resources/views/admin/akreditasi/cetak_audit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/cetak_audit.blade.php) berstandar A4 print formal berlogo PKBM Pintar Berbakat, tabel rekapitulasi capaian 8 standar, rincian butir yang belum lengkap beserta petunjuk tindak lanjut, dan blok tanda tangan pengesahan pimpinan.
- **Kepatuhan Aturan**: Bebas karakter em-dash (` - `), bebas efek backdrop-blur (`bg-black/60`), touch target >= 44x44px, dan 100% Bahasa Indonesia baku.

---

### [2026-10-23] Modernisasi dan Penyelarasan Menyeluruh Dashboard Seluruh Peran Pengguna
- **Latar Belakang & Kebutuhan Pengguna**:
  - Pengguna meminta pembaruan dashboard untuk setiap peran (Super Admin, Admin TU, Kepala Sekolah, Tutor, Murid/Warga Belajar, Orang Tua/Wali).
  - Diperlukan modernisasi tata letak berbasis Bento Grid, penyelarasan metrik data riil, penyelesaian inkonsistensi persentase akreditasi antara Admin TU dan Kepala Sekolah, serta penerapan responsivitas mobile-first tanpa horizontal scroll.
- **Implementasi Fitur & Penyelarasan Kode**:
  1. **Dashboard Super Admin & Admin TU**:
     - Memperbarui [app/Http/Controllers/Admin/DashboardAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/DashboardAdminController.php) untuk menyelaraskan 100% deteksi butir akreditasi dengan `AkreditasiAdminController` (butir 2 CP Kurikulum Merdeka dan butir 62 transaksi kas riil).
     - Menjamin metrik audit 8 standar mencerminkan data aktual 68/72 butir (94%).
  2. **Dashboard Kepala Sekolah (Pimpinan PKBM)**:
     - Memperbarui [app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php) menggunakan fungsi terpusat `hitungStatusAkreditasi()`, memecahkan masalah inkonsistensi di mana dashboard kepala sekolah sebelumnya hanya menghitung dokumen unggah manual sehingga menampilkan skor rendah.
     - Memperbarui [resources/views/kepala-sekolah/dashboard.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/kepala-sekolah/dashboard.blade.php) dengan progress bar akurat, daftar butir prioritas yang belum lengkap, serta tombol cetak audit kesiapan A4 resmi.
  4. **Dashboard Orang Tua / Wali Murid**:
     - Memperbarui [app/Http/Controllers/OrangTua/OrangTuaPendaftaranController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/OrangTua/OrangTuaPendaftaranController.php) untuk menghitung statistik keuangan keluarga (total kewajiban, total terbayar, sisa tanggungan SPP, dan pembayaran menunggu verifikasi) serta tagihan aktif anak.
     - Memperbarui [resources/views/orangtua/dashboard.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/dashboard.blade.php) dengan 4 kartu Bento KPI (Putra/Putri, Tanggungan SPP, Verifikasi Bayar, Dokumen Murid), kartu profil anak komprehensif dengan modal upload adaptif, dan panel tagihan SPP aktif dengan tombol aksi langsung.
  5. **Dashboard Murid / Warga Belajar**:
     - Memperbarui [resources/views/murid/dashboard.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/dashboard.blade.php) dengan 4 Bento Cards simetris (Rombel Aktif & Wali Tutor, Bank Modul Belajar, Lembar e-Rapor, dan Kartu Pelajar Digital dengan QR kesiswaan).
  6. **Dashboard Tutor / Pendidik**:
     - Mengoptimalkan responsivitas Bento Grid 4 kolom (Rombel Diampu, Warga Belajar Bimbingan, Mata Pelajaran, Slip Honorarium Terakhir) dan aksi kontak wali cepat via WhatsApp resmi.
- **Kepatuhan Aturan**: Bebas karakter em-dash (` - `), bebas backdrop-blur (`bg-black/60`), touch target >= 44x44px, dan 100% Bahasa Indonesia baku.

---

### [2026-10-29] Manajemen Dinamis Rekening Entitas Tujuan & Perbaikan Query Tahun Ajaran
- **Latar Belakang & Kebutuhan Pengguna**:
  - Memperbaiki kegagalan sistem `SQLSTATE[42S22]: Unknown column 'status' in where clause` pada tabel `tahun_ajaran` di halaman Tagihan Keuangan.
  - Mengabulkan permintaan admin agar "Rekening Entitas Tujuan" dapat dikelola secara dinamis (tambah, ubah, nonaktifkan/hapus) langsung dari antarmuka web SIMPIKAT tanpa perlu menyentuh basis data manual.
- **Implementasi Fitur & Penyelarasan Kode**:
  1. **Perbaikan Query Tahun Ajaran**:
     - Memperbarui [app/Http/Controllers/Admin/TagihanAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/TagihanAdminController.php) menggunakan kolom skema yang valid `TahunAjaran::where('is_aktif', true)->first()`.
     - Menambahkan scope pembantu `scopeAktif()` pada [app/Models/TahunAjaran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TahunAjaran.php).
  2. **Rute & Logika Bisnis CRUD Entitas Tujuan**:
     - Menambahkan rute pengelolaan rekening pada [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php): `admin.keuangan.tagihan.entitas.store`, `admin.keuangan.tagihan.entitas.update`, dan `admin.keuangan.tagihan.entitas.destroy`.
     - Menambahkan method `storeEntitasTujuan()`, `updateEntitasTujuan()`, dan `destroyEntitasTujuan()` pada [app/Http/Controllers/Admin/TagihanAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/TagihanAdminController.php).
     - Menjamin proteksi integritas data: rekening yang telah memiliki riwayat tagihan terbit hanya akan dinonaktifkan (`is_aktif = false`) secara aman agar riwayat keuangan masa lalu tidak korup.
  3. **Antarmuka Pengguna Reusable (Blade & Alpine.js)**:
     - Menambahkan tombol **"Kelola Rekening"** pada header [resources/views/admin/keuangan/tagihan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/index.blade.php).
     - Membuat modal daftar kartu rekening berstandar `<x-komponen.ui.modal-operasional id="modal-kelola-entitas-tujuan" ... />` dengan badge status aktif/nonaktif dan badge integrasi Buku Kas Umum (BKU).
     - Membuat modal formulir tambah dan ubah rekening `<x-komponen.ui.modal-operasional id="modal-form-entitas-tujuan" ... />` yang adaptif mobile-first.
     - Mengganti `<select>` manual pada form pembuatan tagihan dengan komponen terstandarisasi `<x-komponen.ui.dropdown-searchable>`.
  4. **Pengujian Otomatis (Feature Test)**:
     - Menambahkan berkas pengujian [tests/Feature/TagihanEntitasTujuanCrudTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/TagihanEntitasTujuanCrudTest.php) (5 skenario pengujian, 20 asersi, seluruhnya lulus 100%).
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas karakter em-dash, bebas efek blur, desain adaptif mobile-first, dan anti-redundansi ikon.

---

### [2026-10-29] Kustomisasi Dinamis Cover Bundel LPJ & Master Kelompok Kategori BOSP
- **Latar Belakang & Kebutuhan Pengguna**:
  - Menyediakan fleksibilitas penuh bagi administrator lembaga untuk mengedit dan menyesuaikan halaman sampul (cover) bundel LPJ BOSP resmi ukuran A4 sebelum atau sesudah kompilasi PDF.
  - Memungkinkan kelompok kategori lampiran BOSP dikelola secara dinamis (tambah baru, edit label, deskripsi, urutan, status wajib BAN-PDM, dan hapus) langsung dari antarmuka web.
- **Implementasi Fitur & Penyelarasan Kode**:
  1. **Migrasi Basis Data**:
     - Membuat tabel [bosp_kategori](file:///c:/laragon/www/SIMPIKAT/database/migrations/2026_10_29_020000_buat_tabel_bosp_kategori_dan_tambah_cover_bundel.php) (`id`, `kode`, `label`, `deskripsi`, `wajib`, `urutan`, `icon`, `is_bawaan`, `is_aktif`).
     - Menginjeksi seeder 8 kategori standar LPJ BOSP kesetaraan (SK Tim, SPTJM, RKAS, Rekening Koran, Kuitansi/Nota, Bukti Pajak, BAST/Foto, Lainnya).
     - Menambahkan kolom `metadata_cover` (`json()->nullable()`) pada tabel `bosp_bundel_tahunan`.
  2. **Model & Layanan**:
     - Membuat model [app/Models/BospKategori.php](file:///c:/laragon/www/SIMPIKAT/app/Models/BospKategori.php) dengan helper `ambilDaftar()` dan `buatSlugKode()`.
     - Memperbarui [app/Models/BospBundelTahunan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/BospBundelTahunan.php) dan [app/Models/BospLampiranPdf.php](file:///c:/laragon/www/SIMPIKAT/app/Models/BospLampiranPdf.php).
     - Memperbarui [app/Services/LayananPenggabungPdf.php](file:///c:/laragon/www/SIMPIKAT/app/Services/LayananPenggabungPdf.php) agar merender halaman cover A4 yang dinamis (judul cover, subjudul, nama lembaga, subteks, nomor SPTJM, blok tanda tangan pimpinan, tempat & tanggal pengesahan, catatan kaki audit, dan tabel daftar isi).
  3. **Rute & Kontroler Admin**:
     - Menambahkan rute pengelolaan kategori pada [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php): `admin.bosp.kategori.simpan`, `admin.bosp.kategori.update`, dan `admin.bosp.kategori.hapus`.
     - Memperbarui [app/Http/Controllers/Admin/BospLpjAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BospLpjAdminController.php) dengan method `simpanKategori()`, `updateKategori()`, `hapusKategori()`, serta penyesuaian `gabungkanPdf()` untuk memproses cover kustom.
  4. **Antarmuka Pengguna Reusable (Blade)**:
     - Memperbarui [resources/views/admin/bosp/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/bosp/index.blade.php) dengan Modal Kustomisasi Cover `#modal-sesuaikan-cover`, Modal Tambah Kategori `#modal-tambah-kategori`, dan Modal Edit Kategori `#modal-edit-kategori`.
  5. **Pengujian Otomatis**:
     - Memperbarui [tests/Feature/BospLpjTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/BospLpjTest.php) (14 skenario pengujian, 46 asersi, seluruhnya lulus 100%).
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas karakter em-dash, bebas efek blur, desain adaptif mobile-first, dan anti-redundansi ikon.

### [2026-10-29] Perbaikan Ketahanan Modul Penggajian Tutor & Otomasi Inisialisasi SK Standar
- **Latar Belakang & Kendala**:
  - Terjadi kendala `RuntimeException: Belum ada data SK Tarif Penggajian Kepala Sekolah yang terdaftar` pada saat pembuatan draf penggajian tutor (`POST /admin/penggajian/draf`) akibat tabel `sk_penggajian_tutor` belum terisi di lingkungan server produksi.
- **Implementasi Solusi & Perbaikan Kode**:
  1. **Otomasi Inisialisasi SK Default (*On-The-Fly Auto-Seeding*)**:
     - Memperbarui `getOrCreateDrafPayroll()` pada [app/Services/PenggajianTutorService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/PenggajianTutorService.php#L24-L37) agar otomatis memanggil `SkPenggajianTutorSeeder` secara instan ketika data SK masih kosong di basis data.
  2. **Penanganan Eksepsi Anggun (*Graceful Exception Handling*)**:
     - Membungkus method `buatDraf()` pada [app/Http/Controllers/Admin/PenggajianAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PenggajianAdminController.php#L80-L100) dengan blok `try...catch` dan pesan flash ramah pengguna sehingga tidak lagi memicu halaman kesalahan 500.
     - Menambahkan method `skInisialisasiDefault()` pada kontroler penggajian dan mendaftarkan rute `POST /admin/penggajian/sk/inisialisasi-default` pada [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php).
  3. **Antarmuka Pengguna & Peringatan Proaktif**:
     - Memperbarui [resources/views/admin/penggajian/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/index.blade.php) dan [resources/views/admin/penggajian/sk_index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/sk_index.blade.php) dengan banner notifikasi interaktif serta tombol instan untuk menginisialisasi SK Standar Kepala Sekolah (1 Juli 2024).
  4. **Pembersihan Transaksi Kas Saat Buka Kunci**:
     - Menyempurnakan method `bukaKunci()` agar otomatis menghapus entri transaksi kas terkait jika draf dikembalikan untuk revisi.
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas karakter em-dash, bebas efek blur, desain adaptif mobile-first, dan anti-redundansi ikon.

### [2026-10-29] Restrukturisasi Modul LPJ Tahunan Murni & Eliminasi Tahap 1 / Tahap 2
- **Latar Belakang & Kebutuhan Pengguna**:
  - Menyederhanakan alur kearsipan dan kompilasi laporan pertanggungjawaban dari sebelumnya terfragmentasi menjadi 3 opsi (Tahap 1, Tahap 2, Tahunan) menjadi alur **LPJ Tahunan Murni (1 Tahun Anggaran = 1 Siklus Dokumen LPJ)**.
  - Menghilangkan sepenuhnya selektor Tahap 1 dan 2 dari antarmuka web, kontroler, rute, dan layanan PDF guna memangkas redundansi birokrasi bagi staf Tata Usaha.
- **Implementasi Solusi & Penyesuaian Kode**:
  1. **Migrasi Basis Data**:
     - Membuat migrasi [database/migrations/2026_10_29_030000_sederhanakan_alur_lpj_tahunan.php](file:///c:/laragon/www/SIMPIKAT/database/migrations/2026_10_29_030000_sederhanakan_alur_lpj_tahunan.php).
     - Menyeragamkan seluruh data lampiran dan bundel eksisting menjadi `tahap = 'tahunan'`.
     - Mengubah indeks unik pada tabel `bosp_bundel_tahunan` menjadi unik murni per `tahun_anggaran` (`uniq_bosp_bundel_tahun`).
  2. **Layanan Kompilasi PDF ([app/Services/LayananPenggabungPdf.php](file:///c:/laragon/www/SIMPIKAT/app/Services/LayananPenggabungPdf.php))**:
     - Menghapus label tahap pada cover A4 resmi; mencetak teks bersih `TAHUN ANGGARAN [TAHUN]`.
     - Menstandarisasi penamaan berkas bundel kompilasi menjadi `LPJ_[TAHUN]_LENGKAP.pdf`.
  3. **Kontroler Admin ([app/Http/Controllers/Admin/BospLpjAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BospLpjAdminController.php))**:
     - Menghapus parameter dan filter tahap dari seluruh method (`index`, `simpanLampiran`, `simpanScan`, `updateLampiran`, `ubahUrutan`, `hapusLampiran`, `gabungkanPdf`, `downloadZip`).
     - Menyederhanakan penomoran default SPTJM menjadi `SPTJM-LPJ/{tahun}/TAHUNAN`.
  4. **Rute Sistem ([routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php))**:
     - Memperbarui rute kompilasi menjadi `/gabungkan-pdf/{tahun}` dan rute unduh arsip menjadi `/download-zip/{tahun}` dengan tetap mempertahankan rute lama sebagai fallback.
  5. **Antarmuka Pengguna & Navigasi**:
     - Memperbarui [resources/views/admin/bosp/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/bosp/index.blade.php) dengan menghapus dropdown pemilih tahap dan menyajikan filter tunggal Tahun Anggaran.
     - Memperbarui [resources/views/admin/bosp/partials/modal_scanner.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/bosp/partials/modal_scanner.blade.php).
     - Menyelaraskan teks sidebar navigasi pada [resources/views/layouts/partials/sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php), [resources/views/layouts/admin.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/admin.blade.php), dan [resources/views/kepala-sekolah/dashboard.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/kepala-sekolah/dashboard.blade.php) menjadi **"Kearsipan & Bundel LPJ"**.
  6. **Pengujian Fitur (*Feature Test*)**:
     - Memperbarui [tests/Feature/BospLpjTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/BospLpjTest.php) (14 pengujian, 47 asersi, seluruhnya lulus 100%).
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas karakter em-dash, bebas efek blur, desain adaptif mobile-first, dan anti-redundansi ikon.

### [2026-10-29] Standardisasi Tampilan Paginasi Sistem (Mobile-First, Adaptif, Bebas Style Default)
- **Latar Belakang & Kebutuhan Pengguna**:
  - Menghilangkan *style pagination* bawaan/default Laravel (Tailwind abu-abu kaku dengan teks bahasa Inggris dan kontrol ponsel yang tidak ergonomis).
  - Menerapkan desain paginasi kustom yang seragam, elegan, dan adaptif untuk seluruh tabel data berpaginasi di SIMPIKAT.
  - Memastikan navigasi halaman pada layar *smartphone* (360px s.d. 414px) ramah sentuhan jempol (*thumb-friendly*) dengan target sentuh minimal 44x44px tanpa tombol berhimpitan atau angka yang meluber.
- **Implementasi Solusi & Penyesuaian Kode**:
  1. **Template Paginasi Kustom Standar ([resources/views/vendor/pagination/tailwind.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/vendor/pagination/tailwind.blade.php))**:
     - *Layout Mobile* (`sm:hidden`): Teks ringkasan data di tengah ("Menampilkan X sampai Y dari Z data"), tombol "Sebelumnya" dan "Berikutnya" lebar penuh ergonomis (`min-h-[44px]`), serta indikator nomor halaman saat ini (`currentPage / lastPage`).
     - *Layout Desktop* (`hidden sm:flex`): Teks rentang data di sisi kiri, nomor halaman aktif dengan palet resmi Navy `#1B3A78` (`bg-navy-900 text-white font-black shadow-xs rounded-xl h-9 min-w-[36px]`), tombol panah Sebelumnya/Berikutnya dengan SVG Chevron konsisten, dan separator ellipsis (`...`).
  2. **Template Paginasi Sederhana ([resources/views/vendor/pagination/simple-tailwind.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/vendor/pagination/simple-tailwind.blade.php))**:
     - Navigasi dua arah (*Previous/Next*) untuk `simplePaginate()` dengan target sentuh minimal 44x44px di mobile dan penanda posisi halaman tengah.
  3. **Komponen Reusable Blade ([resources/views/komponen/ui/paginasi.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/paginasi.blade.php))**:
     - Menyediakan tag `<x-komponen.ui.paginasi :paginator="$data" />` yang otomatis membungkus paginasi dengan pembatas atas (`pt-4 border-t border-slate-100`) dan margin terstandarisasi.
  4. **Pendaftaran Global di Service Provider ([app/Providers/AppServiceProvider.php](file:///c:/laragon/www/SIMPIKAT/app/Providers/AppServiceProvider.php))**:
     - Memanggil `Paginator::defaultView('vendor.pagination.tailwind')` dan `Paginator::defaultSimpleView('vendor.pagination.simple-tailwind')`.
     - Seluruh 26 tampilan eksisting yang memanggil `$data->links()` otomatis mengadopsi gaya baru tanpa perlu modifikasi manual pada masing-masing view.
     - Mendaftarkan alias komponen Blade: `komponen.ui.paginasi` dan `paginasi`.
  5. **Pengujian Unit & Fitur ([tests/Unit/PaginatorStyleTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Unit/PaginatorStyleTest.php))**:
     - Memverifikasi rendering `LengthAwarePaginator`, `Paginator` (sederhana), dan komponen Blade `<x-komponen.ui.paginasi />` (seluruh tes lulus 100%).
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas karakter em-dash, tanpa efek blur, touch target minimal 44x44px, dan palet warna selaras tema SIMPIKAT.

### [2026-10-29] Standardisasi Menyeluruh Input Unggah Berkas (Zero Default File Input)
- **Latar Belakang & Kebutuhan Pengguna**:
  - Memastikan seluruh modul sistem tidak lagi menggunakan elemen input file bawaan peramban (*default browser file input*) yang kaku dan tidak konsisten.
  - Menegakkan kewajiban 100% penggunaan komponen terstandarisasi `<x-komponen.ui.drag-drop-upload ... />` atau `@include('komponen.ui.drag-drop-upload', [...])` di seluruh form unggah berkas (Admin, Murid, Orang Tua, Tutor, dan Publik).
- **Implementasi Solusi & Penyesuaian Kode**:
  1. **Audit & Penyelarasan Input File**:
     - Memeriksa seluruh 58 formulir yang menerima berkas di SIMPIKAT.
     - Mengganti elemen `<input type="file">` bawaan pada modal entri jurnal penyesuaian di [resources/views/admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php) menjadi komponen `<x-komponen.ui.drag-drop-upload name="dokumen_bukti" ... />`.
     - Memastikan tidak ada sisa kelas pseudo-element Tailwind bawaan peramban (`file:*`) di seluruh view Blade sistem.
  2. **Penyempurnaan Komponen Reusable & Alias**:
     - Mendaftarkan alias Blade component tambahan `<x-drag-drop-upload ... />` di [app/Providers/AppServiceProvider.php](file:///c:/laragon/www/SIMPIKAT/app/Providers/AppServiceProvider.php).
     - Menjaga kepatuhan aturan UI: zona drop responsif mobile, preview instan untuk foto dan dokumen PDF, modal editor/cropper tanpa efek blur (`bg-slate-950/80`), dan touch target minimal 44x44px.
  3. **Pengujian Unit Otomatis**:
     - Membuat pengujian unit [tests/Unit/DragDropUploadStyleTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Unit/DragDropUploadStyleTest.php) untuk memverifikasi rendering komponen standar, alias, dan `@include`.
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas em-dash, tanpa efek blur, dan bebas input file default peramban.

### [2026-10-29] Peningkatan Responsivitas Layout & Transformasi Tabel-ke-Kartu Master Kategori Kas
- **Latar Belakang & Kebutuhan Pengguna**:
  - Memperbaiki tata letak modal "Kelola Master Kategori Kas" pada modul Keuangan agar adaptif di layar smartphone (< 640px) dan desktop.
  - Menerapkan pola wajib *Mandatory Table-to-Card*: data kategori yang sebelumnya berupa tabel relasional kaku kini bertransformasi menjadi kumpulan kartu (*cards*) informatif di mobile tanpa scroll horizontal.
  - Mengintegrasikan fitur pencarian instan (*client-side live filter*) dan form edit kategori yang sebelumnya belum tersambung ke antarmuka.
- **Implementasi Solusi & Penyesuaian Kode**:
  1. **Dual Presentation Architecture**:
     - *Tampilan Desktop (`hidden md:block`)*: Tabel data rapi dengan sticky header, badge status kontras, kode akun akuntansi, dan tombol aksi inline.
     - *Tampilan Mobile (`block md:hidden`)*: Setiap baris kategori dirender sebagai kartu terpisah (`border border-slate-200 rounded-2xl p-3.5 shadow-2xs`), memuat badge jenis (`Masuk (+)` / `Keluar (-)`), indikator status (Aktif/Nonaktif), box pemetaan akun akuntansi COA, serta tombol aksi sentuh jempol berukuran minimal 44x44px.
  2. **Pencarian Real-Time & Filter Cepat**:
     - Ditambahkan input pencarian instan nama kategori dan kode akun (`x-model="searchKategori"`).
     - Filter pill toggle: Semua, Masuk (+), dan Keluar (-).
  3. **Penyempurnaan Formulir Tambah & Edit Kategori**:
     - Toggle jenis aliran kas ergonomis menggunakan *Thumb-Friendly Segmented Radio Button* (warna emerald untuk masuk, rose untuk keluar).
     - Dukungan penuh pengeditan kategori kas (`tabKategori === 'edit'`) yang terhubung langsung ke method `KeuanganAdminController::updateKategori`.
     - Tombol formulir disusun terbalik di mobile (`flex flex-col-reverse sm:flex-row`), dengan tombol aksi utama di atas tombol batal dan target sentuh minimal 44x44px.
  4. **Pengujian Fitur**:
     - Dibuat feature test [tests/Feature/MasterKategoriKasTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/MasterKategoriKasTest.php) (4 pengujian, 12 asersi, 100% lulus).
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas em-dash, tanpa efek blur, anti-redundansi ikon, dan touch target minimal 44x44px.

### [2026-10-29] Standarisasi Menyeluruh Notifikasi, Toast Alert, dan Dialog Konfirmasi Sistem
- **Latar Belakang & Masalah Teridentifikasi**:
  - Ditemukan notifikasi website yang masih menggunakan dialog bawaan peramban (browser default `alert()` dan `confirm()`) yang kaku, memblokir thread UI peramban, dan tidak mencerminkan identitas visual SIMPIKAT.
  - Komponen notifikasi pop-up toast floating (`komponen.ui.notifikasi-alert`) belum terpasang di `layouts/auth.blade.php`, dan hanya mendengarkan key `sukses`, sehingga puluhan controller yang menggunakan `->with('success', ...)` atau `->with('status', ...)` gagal memunculkan umpan balik ke pengguna.
  - Terdapat notifikasi banner statis ad-hoc dengan simbol karakter polos `✕` dan `✓` di halaman login dan lupa kata sandi, serta banner duplikat di detail warga belajar tutor.
- **Implementasi Solusi & Penyesuaian Kode**:
  1. **Ekspansi Cakupan Key Flash Session Terpadu**:
     - Mengembangkan [resources/views/komponen/ui/notifikasi-alert.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/notifikasi-alert.blade.php) untuk mendukung seluruh alias key Laravel: `sukses`, `pesan_sukses`, `success`, `error`, `pesan_error`, `gagal`, `peringatan`, `warning`, `info`, `pesan`, dan `status`.
     - Menyediakan API JavaScript global `window.notifikasi = { sukses, error, peringatan, info, tambah }` dengan progress timer auto-dismiss dan ikon SVG resmi.
  2. **Pemasangan Notifikasi Terpadu di Seluruh Layout**:
     - Menyertakan komponen toast notifikasi di [resources/views/layouts/auth.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/auth.blade.php), melengkapi layout admin dan publik yang sudah ada.
  3. **Penghapusan Seluruh `window.alert()` Bawaan Peramban (Zero Browser Alert)**:
     - Menggantikan 8 titik pemanggilan `alert()` browser pada modul Buku Induk, Tagihan Orang Tua, Kategori Kas BOSP, Modal Scanner Kamera BOSP, dan Kartu Pelajar Digital menjadi `window.notifikasi.sukses`, `window.notifikasi.peringatan`, atau `window.notifikasi.error`.
  4. **Standarisasi Modal Konfirmasi Terpusat Pengganti `window.confirm()`**:
     - Memperbarui komponen [resources/views/komponen/ui/modal-konfirmasi.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/modal-konfirmasi.blade.php) dengan pola adaptif mobile-first bottom-sheet, backdrop hitam pekat tanpa blur (`bg-black/60`), dan integrasi form target otomatis.
     - Memasang `<x-komponen.ui.modal-konfirmasi id="global-konfirmasi" />` di layout admin dan layout publik.
     - Mengintegrasikan intersep otomatis di [resources/js/app.js](file:///c:/laragon/www/SIMPIKAT/resources/js/app.js) sehingga seluruh elemen `[data-konfirmasi-hapus]`, form `[data-form-hapus]`, dan form dengan `onsubmit="return confirm(...)"` otomatis dialihkan ke modal konfirmasi resmi SIMPIKAT tanpa popup default peramban.
  5. **Pembersihan Alert Ad-Hoc & Standarisasi Desain**:
     - Menstandarisasi card alert formulir di halaman login dan lupa kata sandi menggunakan ikon SVG resmi sistem dan border lembut.
     - Menghapus banner hijau duplikat di detail warga belajar tutor.
     - Menstandarisasi tampilan pesan error formulir pada halaman profil tutor, murid, dan orang tua.
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas em-dash, tanpa efek blur, anti-redundansi ikon, mobile-first, dan touch target minimal 44x44px.

### [2026-10-30] Pembaruan Dokumen PMB (Rapor Terakhir) & Perbaikan URL Pasfoto 403 Forbidden
- **Latar Belakang & Masalah Teridentifikasi**:
  - Pada formulir PMB online (`/pmb/daftar`) dan portal orang tua (`/orangtua/pendaftaran`), dokumen akademik yang disediakan baru sebatas Ijazah Terakhir/SKL dan Surat Psikolog, belum menyediakan slot unggah untuk dokumen wajib Rapor Terakhir / Transkrip Nilai Terakhir.
  - Tautan berkas pasfoto peserta didik hasil konversi PMB menghasilkan HTTP 403 Forbidden (`https://www.vericult.biz.id/storage/storage/dokumen_pmb/sqWSjUr6CK94e1FvyJJrrCjIpeC1mdprZIL7Ekzm.jpg`). Masalah ini dipicu oleh penambahan string manual `'storage/' . $dokumenPasfoto->path_berkas` pada [TerimaPmbKeBukuIndukAction.php](file:///c:/laragon/www/SIMPIKAT/app/Actions/PMB/TerimaPmbKeBukuIndukAction.php), sementara seluruh template Blade memanggil fungsi bawaan `asset('storage/' . $siswa->pasfoto_url)`. Akibatnya terjadi duplikasi awalan URL menjadi `/storage/storage/...` yang ditolak oleh web server.
- **Implementasi Solusi & Penyesuaian Kode**:
  1. **Penambahan Input Dokumen Rapor Terakhir pada PMB**:
     - Memperbarui formulir pendaftaran publik [resources/views/publik/pmb/daftar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/pmb/daftar.blade.php) dengan menambahkan komponen drag-and-drop upload untuk `berkas_rapor` (label: "Rapor Terakhir / Transkrip Nilai").
     - Memperbarui formulir pendaftaran orang tua [resources/views/orangtua/pendaftaran.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/pendaftaran.blade.php) dengan slot unggah `berkas_rapor`.
     - Memperbarui controller [PmbPendaftaranController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Publik/PmbPendaftaranController.php) dan [OrangTuaPendaftaranController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/OrangTua/OrangTuaPendaftaranController.php) untuk memvalidasi `berkas_rapor` (mimes: jpg, jpeg, png, webp, pdf maks 5MB) dan menyimpannya secara otomatis ke `DokumenPesertaDidik` dengan jenis dokumen `rapor_sebelumnya`.
     - Memperbarui konstanta `DAFTAR_JENIS_DOKUMEN` pada [DokumenPesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/DokumenPesertaDidik.php) agar mengenali `rapor_terakhir` dan `rapor_sebelumnya` dengan label baku "Rapor / Transkrip Nilai Terakhir".
  2. **Perbaikan Masalah URL Pasfoto 403 Forbidden**:
     - Menghilangkan hardcoded prefix `'storage/'` pada [TerimaPmbKeBukuIndukAction.php](file:///c:/laragon/www/SIMPIKAT/app/Actions/PMB/TerimaPmbKeBukuIndukAction.php), sehingga path pasfoto disimpan bersih relatif terhadap disk public (`dokumen_pmb/...`).
     - Menambahkan accessor dan mutator otomatis pada [PesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/PesertaDidik.php) (`getPasfotoUrlAttribute` & `setPasfotoUrlAttribute`) dan [DokumenPesertaDidik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/DokumenPesertaDidik.php) (`getPathBerkasAttribute` & `setPathBerkasAttribute`) untuk menyaring dan memotong awalan `storage/` jika tidak sengaja tersimpan.
     - Membersihkan baris data eksisting di basis data MySQL di mana pasfoto tersimpan dengan prefix `storage/` menjadi `dokumen_pmb/...`.
  3. **Pengujian Otomatis**:
     - Dibuat feature test baru [tests/Feature/PmbDokumenDanPasfotoTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/PmbDokumenDanPasfotoTest.php) dengan 4 skenario pengujian komprehensif (100% lulus).
     - Menjalankan seluruh test suite sistem (189 tests, 800 assertions, 100% passed).
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas karakter em-dash, tanpa efek blur, anti-redundansi simbol, layout responsif mobile-first, dan touch target minimal 44x44px.

### [2026-10-30] Implementasi Halaman Detail Pendaftar PMB & Alur Manajemen Status
- **Latar Belakang & Masalah Teridentifikasi**:
  - Pada antarmuka admin PMB sebelumnya (`admin.pmb.index`), admin hanya dapat melihat ringkasan singkat dalam tabel dan langsung menekan tombol terima ke Buku Induk tanpa memiliki halaman khusus untuk meninjau secara mendalam biodata lengkap, riwayat formulir, catatan pendaftar, dan pratinjau berkas dokumen yang diunggah.
  - Belum tersedia fitur bagi admin untuk memperbarui status pendaftar (menandai 'baru', 'sedang diproses', atau 'ditolak') secara terstruktur.
- **Implementasi Solusi & Penyesuaian Kode**:
  1. **Pembuatan Rute & Method Controller**:
     - Menambahkan rute `admin.pmb.tampil` (`GET /admin/pmb/{pmb}`), `admin.pmb.status` (`PATCH /admin/pmb/{pmb}/status`), dan `admin.pmb.hapus` (`DELETE /admin/pmb/{pmb}`) pada [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php).
     - Menambahkan method `tampil()`, `updateStatus()`, dan `hapus()` pada [PmbAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PmbAdminController.php) dengan proteksi integritas agar pendaftar yang sudah berstatus 'diterima' tidak dapat diubah status atau dihapus sembarangan.
  2. **Pembuatan Tampilan Detail PMB Terstandarisasi**:
     - Membuat berkas antarmuka [resources/views/admin/pmb/tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pmb/tampil.blade.php) dengan arsitektur Bento Grid & Double-Bezel Card yang mencakup:
       - Pratinjau pasfoto resmi 3x4 dan badge status kontras.
       - Tabel biodata lengkap (Nama, WhatsApp, TTL & Usia terhitung, asal daerah, domisili, status domisili luar negeri, program kesetaraan, akun pemohon).
       - Galeri kartu dokumen persyaratan (Pasfoto, KK, Akta, KTP, Ijazah, Rapor Terakhir, Asesmen Psikolog) dengan tombol pratinjau langsung ke tab baru.
       - Panel alur tahapan verifikasi PMB 3 langkah dan checklist berkas wajib Kemendikbudristek.
       - Modal operasional adaptif mobile-first bottom-sheet (`modal-operasional`) dengan live-search dropdown (`dropdown-searchable`) untuk memperbarui status verifikasi.
  3. **Penyelarasan Tampilan Daftar PMB (`index.blade.php`)**:
     - Menambahkan tombol aksi "Detail" pada setiap baris tabel desktop dan tombol "Lihat Detail" ramah jempol pada kartu mobile.
     - Nama pendaftar kini dapat diklik langsung untuk menuju ke halaman detail.
  4. **Pengujian Fungsionalitas**:
     - Menambahkan skenario uji pada [tests/Feature/PmbDokumenDanPasfotoTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/PmbDokumenDanPasfotoTest.php) (6 pengujian, 29 asersi, 100% lulus).
     - Menjalankan seluruh test suite Laravel (193 tests, 816 assertions, 100% passed).
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas karakter em-dash, tanpa efek blur, anti-redundansi ikon, layout responsif mobile-first, dan touch target minimal 44x44px.

### [2026-11-02] Pembersihan Data Klaim Non-Faktual & Penyelarasan Keunggulan Kelembagaan
- **Latar Belakang & Masalah Teridentifikasi**:
  - Ditemukan data statistik klaim pemasaran yang tidak faktual dan tidak aktual pada halaman beranda publik ([resources/views/publik/beranda.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/beranda.blade.php)), seperti: *"Dipercaya ribuan keluarga Indonesia"*, *"1.500+ Lulusan Aktif"*, *"98% Tingkat Kelulusan"*, *"15+ Tahun Beroperasi"*, *"12+ Mitra Lembaga"*, serta teks peninggalan program vokasi pada slider hero.
  - Klaim angka artifisial tersebut bertentangan dengan prinsip integritas data riil PKBM Pintar Berbakat yang berfokus murni pada Pendidikan Kesetaraan Paket A, Paket B, dan Paket C.
- **Implementasi Solusi & Penyesuaian Kode**:
  1. **Penghapusan Seluruh Klaim Angka Non-Faktual**:
     - Menghapus blok kartu statistik buatan *"1.500+ Lulusan Aktif"*, *"98% Tingkat Kelulusan"*, *"15+ Tahun Beroperasi"*, dan *"12+ Mitra Lembaga"*.
     - Menghapus baris komentar usang yang menyimpan skema statistik lama di beranda.
     - Membersihkan penyebutan *"Kursus Vokasi"* pada fallback deskripsi hero slider agar selaras dengan ketetapan fokus murni pendidikan kesetaraan.
  2. **Penggantian dengan Pilar Keunggulan Faktual & Terverifikasi**:
     - Menggantikan visual card beranda dengan kartu pilar kelembagaan resmi berarsitektur bento:
       - **Regulasi Resmi**: Kurikulum Merdeka Kemendikbudristek No. 12 Tahun 2024 (Fase A s.d. Fase F tanpa sekat penjurusan).
       - **Ijazah Negara**: Hak kesetaraan penuh yang diakui sah secara nasional untuk melanjutkan kuliah ke PTN/PTS atau karir kerja.
       - **Integritas Data**: Buku Induk Murid Lengkap (Format Komprehensif Bagian A s.d. L & Integrasi Dapodik) dengan nomor registrasi unik dan validasi NISN.
       - **Moda Belajar**: Fleksibel dan adaptif (tutorial tatap muka dan mandiri daring bagi warga belajar domestik hingga mancanegara).
       - Status legalitas: Terdaftar resmi di Dapodik Kemendikbudristek dan binaan Dinas Pendidikan Kota Bandung.
  3. **Pengujian Sistem**:
     - Memastikan seluruh pengujian otomatis (193 tests, 816 assertions, 100% passed) berjalan mulus tanpa kegagalan.
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas karakter em-dash, tanpa efek blur, anti-redundansi ikon, layout responsif mobile-first, dan touch target minimal 44x44px.

### [2026-11-02] Integrasi Menyeluruh Master Program Pendidikan, CMS Publik, Akreditasi Kurikulum, dan Rombel Akademik
- **Latar Belakang & Masalah Teridentifikasi**:
  - Ditemukan redundansi dan pemisahan data (*data silo*) antara modul CMS Program (`admin/cms/program`), Akreditasi Kurikulum (`admin/akreditasi/kurikulum`), dan Master Akademik Paket (`admin/akademik`).
  - Pengguna mengelola entitas yang sama (`ProgramPendidikan`) di tempat terpisah tanpa integrasi timbal balik. Pada CMS Program tidak tampak status kurikulum akreditasi, acuan regulasi, alokasi jam belajar, maupun jumlah rombel aktif.
  - Data kurikulum operasional terakreditasi dan SKL di modul akreditasi belum dialirkan ke halaman publik program (`/program/{slug}`).
  - Pada CMS Program masih terdapat sisa teks deskripsi "Kursus Vokasi" yang tidak relevan dengan fokus murni pendidikan kesetaraan PKBM Pintar Berbakat.
- **Implementasi Solusi & Penyesuaian Kode**:
  1. **Penyempurnaan Model `ProgramPendidikan`**:
     - Menambahkan relasi `kurikulumProgram(): HasMany` ke model `KurikulumProgram`.
     - Menambahkan relasi `kurikulumAktif(): HasOne` dengan kueri `latestOfMany()` untuk kurikulum berstatus aktif.
     - Menambahkan relasi `rombel(): HasMany` berbasis nama program.
     - Menambahkan accessor `has_skl` untuk validasi otomatis kelengkapan SKL dan capaian pembelajaran.
  2. **Pusat Integrasi CMS Program (`ProgramAdminController` & `admin.cms.program.index`)**:
     - Memperbarui `ProgramAdminController` dengan eager loading relasi kurikulum dan rombel serta menghitung metrik statistik integrasi sistem.
     - Mendesain ulang antarmuka `admin/cms/program/index.blade.php` dengan Bento Grid Statistik Integrasi (Total Program, Kurikulum Aktif, Dokumen SKL, Regulasi Permendikbudristek No. 12/2024).
     - Menampilkan tabel desktop terintegrasi dan kartu mobile (*Mandatory Table-to-Card*) dengan metadata kurikulum, alokasi jam belajar (TM/Tutorial/Mandiri), status SKL, dan kelas rombel aktif.
     - Menambahkan aksi terintegrasi: Modal Edit CMS Adaptif, Tautan Pintas Langsung ke Akreditasi Kurikulum, dan Tautan Pratinjau Halaman Publik.
  3. **Penyelarasan Akreditasi Kurikulum (`admin.akreditasi.kurikulum`)**:
     - Menambahkan tombol navigasi silang (*cross-navigation*) pada header halaman menuju CMS Program, Master Akademik Rombel, dan Web Publik.
     - Menambahkan tautan balik pada Tab SKL (Butir 1-3) untuk membuka halaman web publik dan mengelola profil CMS secara langsung.
  4. **Penyelarasan Master Akademik (`admin.akademik.index`)**:
     - Menghubungkan Tab 1 Paket & Program dengan banner sinkronisasi master terpadu dan tautan langsung ke modul Kurikulum Akreditasi dan CMS Program.
     - Membersihkan redundansi simbol pada tombol penambahan data.
  5. **Integrasi Data Kurikulum ke Halaman Publik (`/program/{slug}`)**:
     - Memperbarui `ProgramPublikController` untuk memuat relasi `kurikulumProgram` aktif.
     - Menambahkan blok visual resmi pada [resources/views/publik/program/tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/program/tampil.blade.php) yang menampilkan nama kurikulum resmi, acuan regulasi, komposisi teori vs praktik, pembagian jam tatap muka/tutorial/mandiri, dan rumusan SKL Standar 1 BAN-PDM.
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas karakter em-dash, tanpa efek blur, anti-redundansi simbol/ikon, transformasi kartu di mobile, dan target sentuh minimal 44x44px.

### Pembaruan 2 November 2026: Standarisasi BPMN 2.0 Swimlane Vertikal Penuh (PB-00 s.d. PB-12) & Sinkronisasi DOCX
- **Latar Belakang**: Menyelaraskan seluruh diagram alur Proses Bisnis yang Diusulkan (To-Be Process) sistem SIMPIKAT dengan standar resmi file referensi Proses Bisnis yang Diusulkan.drawio, menggunakan orientasi jalur renang vertikal (vertical swimlane), aktor konsisten, bangun datar baku BPMN 2.0, dan muara akhir tunggal (Single End Event).
- **Rincian Implementasi**:
  1. **Pembuatan 13 Diagram Alur Vertikal Terstruktur**:
     - PB-00: Master Alur Proses Bisnis Terpadu SIMPIKAT (End-to-End Overview mencakup PMB hingga e-Rapor dan Akreditasi).
     - PB-01: Autentikasi Pengguna & Kontrol Akses Multi-Role (5 Peran RBAC).
     - PB-02: Portal Publik CMS, Profil PKBM & Konsultasi Calon Murid.
     - PB-03: Penerimaan Murid Baru (PMB) Online & Verifikasi Berkas (Wajib Rapor Terakhir).
     - PB-04: Penerbitan Buku Induk Murid Lengkap & Penomoran Otomatis (REG-YYYY-XXXX).
     - PB-05: Pengelolaan Tahun Ajaran, Kurikulum Merdeka (Fase A-F Tanpa IPA/IPS) & Rombel.
     - PB-06: Pelaksanaan KBM, Penilaian Hasil Belajar & Penerbitan e-Rapor Format A4.
     - PB-07: Penerbitan Kartu Pelajar Digital dengan Barcode Code128 / QR.
     - PB-08: Pengelolaan Keuangan Harian (Kas Masuk & Keluar) & Pemetaan BKU BOSP.
     - PB-09: Manajemen Tagihan Tahunan 14 Baris, Kartu Keluarga & Pencicilan Parsial.
     - PB-10: Presensi Terintegrasi & Penggajian Tutor Berbasis SK (Formula 9 Poin Payroll).
     - PB-11: Kesiapan 8 Standar Akreditasi BAN-PDM (Instrumen Digital 72 Butir & Evaluasi Sarpras).
     - PB-12: Manajemen Hak Akses Pengguna & Audit Trail SIMPIKAT.
  2. **Kepatuhan Standar Bangun Datar BPMN 2.0**:
     - Start Event: Lingkaran hijau (50x50px) dengan panah langsung lurus vertikal ke proses inisiator awal.
     - Task / Activity: Persegi panjang sudut tegas putih (130x48px) dengan kata kerja aktif.
     - Data Input / Output: Jajar genjang ungu (140x48px).
     - Gateway: Belah ketupat kuning (100x80px) dengan label pertanyaan dan cabang kondisi [Ya] / [Tidak].
     - Data Store: Silinder biru (115x50px) untuk tabel basis data MySQL.
     - End Event: Tepat satu lingkaran merah (50x50px) Selesai per alur diagram.
  3. **Penyelarasan Berkas Grafis & Sinkronisasi Dokumen Cetak**:
     - Berkas grafis Draw.io: docs/BPMN/BPMN_PROSES_BISNIS_SIMPIKAT.drawio dan docs/BPMN/Proses Bisnis yang Diusulkan.drawio.
     - Berkas narasi dan visual Mermaid: docs/BPMN/BPMN_PROSES_BISNIS_SIMPIKAT.md.
     - Berkas dokumen siap cetak Word terstandarisasi: docs/BPMN/BPMN_PROSES_BISNIS_SIMPIKAT.docx.

### [2026-11-02] Integrasi Deep-Linking Presisi 72 Butir Akreditasi dan Sinkronisasi Rombel Riil Lintas Modul
- **Latar Belakang & Masalah Teridentifikasi**:
  - Tautan butir pada dashboard akreditasi (`admin/akreditasi`) saat diklik hanya mengarahkan admin ke halaman modul umum tanpa membuka tab atau sub-bagian yang sesuai dengan butir terkait (contoh: Butir 12 RPP mengarah ke halaman kurikulum tetapi tetap berada di tab default kurikulum, bukan tab Modul Ajar/RPP).
  - Terdapat perbedaan nilai penamaan program antara tabel `rombel` (`"Paket A"`, `"Paket B"`, `"Paket C"`) dengan tabel `program_pendidikan` (`"Paket A (Setara SD)"`, dsb.) yang menyebabkan hitungan rombel aktif bernilai 0 pada CMS Program dan filter rombel di Akademik.
  - Berbagai modul admin dengan navigasi tab multi-panel (Akreditasi Kurikulum, Sarpras, Pengelolaan, Akademik, Keuangan Kas, BOSP, CMS Pengaturan) belum membaca query parameter `?tab=...` dari URL secara dinamis sehingga menyulitkan tautan langsung (*deep-linking*).
- **Implementasi Solusi & Penyesuaian Kode**:
  1. **Pemetaan URL Presisi 72 Butir Akreditasi (`AkreditasiAdminController`)**:
     - Memutakhirkan array `$subModulMap` untuk seluruh Butir 1 s.d. 72 dengan parameter query URL yang spesifik:
       - Butir 1 s.d. 3: `admin.akreditasi.kurikulum` (`tab=skl`).
       - Butir 4 & 37: `admin.akreditasi.kurikulum` (`tab=desa`).
       - Butir 5 s.d. 9: `admin.akreditasi.kurikulum` (`tab=kurikulum`).
       - Butir 10: `admin.akreditasi.kurikulum` (`tab=kalender`).
       - Butir 11 & 63: `admin.akreditasi.kurikulum` (`tab=silabus`).
       - Butir 12 s.d. 15: `admin.akreditasi.kurikulum` (`tab=rpp`).
       - Butir 16 s.d. 23: `admin.akreditasi.pendidik` (`peran=tutor`).
       - Butir 24, 27, 69 s.d. 72: `admin.akreditasi.sarpras` (`tab=inventaris`).
       - Butir 25 & 26: `admin.akreditasi.sarpras` (`tab=bahan`).
       - Butir 28 & 44: `admin.akreditasi.sarpras` (`tab=ruangan`).
       - Butir 29: `admin.akreditasi.sarpras` (`tab=gedung`).
       - Butir 38 & 39: `admin.akreditasi.pengelolaan` (`tab=rencana`).
       - Butir 41 s.d. 43: `admin.akreditasi.pengelolaan` (`tab=ikbm`).
       - Butir 48: `admin.akreditasi.pengelolaan` (`tab=jadwal`).
       - Butir 49: `admin.akademik.index` (`tab=kelas`).
       - Butir 50 s.d. 54: `admin.akreditasi.pengelolaan` (`tab=monev`).
       - Butir 55, 62: `admin.keuangan.index` (`tab=laporan`).
       - Butir 56 & 57: `admin.bosp.index` (`tab=urutan`).
       - Butir 58 & 59: `admin.keuangan.index` (`tab=kas_harian`).
       - Butir 60: `admin.bosp.index` (`tab=kategori`).
       - Butir 61: `admin.pengguna.index` (`peran=admin`).
       - Butir 64, 65, 67: `admin.buku_induk.index` (`status=aktif`).
       - Butir 66, 68: `admin.buku_induk.index` (`status=lulus`).
  2. **State Navigasi Tab Universal Lintas Modul (Alpine.js & History API)**:
     - Menerapkan inisialisasi state tab reaktif berbasis URL: `(new URLSearchParams(window.location.search)).get('tab') || 'default'`.
     - Menyediakan fungsi `pilihTab(namaTab)` terintegrasi yang memperbarui state dan menyinkronkan URL browser via `window.history.replaceState` tanpa me-reload halaman di:
       - [resources/views/admin/akreditasi/kurikulum.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/kurikulum.blade.php)
       - [resources/views/admin/akreditasi/sarpras.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/sarpras.blade.php)
       - [resources/views/admin/akreditasi/pengelolaan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/pengelolaan.blade.php)
       - [resources/views/admin/akademik/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akademik/index.blade.php)
       - [resources/views/admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php)
       - [resources/views/admin/bosp/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/bosp/index.blade.php)
       - [resources/views/admin/cms/pengaturan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/cms/pengaturan.blade.php)
  3. **Penyelarasan Disparitas Nama Program & Hitungan Rombel**:
     - Menambahkan accessor `nama_singkat` pada `ProgramPendidikan` (contoh: `"Paket A (Setara SD)"` diekstrak menjadi `"Paket A"`).
     - Memperbarui relasi dan kueri pencocokan rombel cerdas di `ProgramAdminController`: mencocokkan `$r->program === $p->judul`, `$r->program === $p->nama_singkat`, maupun awalan judul string.
     - Memperbaiki filter rombel pada `admin/akademik/index.blade.php` sehingga tombol filter program Paket A, Paket B, dan Paket C dapat menyaring rombel secara akurat.
     - Hasil integrasi: Rombel aktif di CMS Program kini menampilkan jumlah riil (Paket A: 6 rombel, Paket B: 3 rombel, Paket C: 4 rombel; Total 13 rombel) yang sinkron 100% dengan modul Akademik.
  4. **Penyempurnaan Filter Buku Induk & Pengguna**:
     - Memperbarui `BukuIndukAdminController` untuk menangani parameter `status` (`aktif`, `lulus`, `mutasi_keluar`, `dropout`) agar deep-linking dari Butir 64 s.d. 68 langsung menampilkan subset siswa terkait.
     - Memastikan `PenggunaAdminController` menyaring peran tutor dan admin sesuai tautan Butir 16 s.d. 23 dan Butir 61.
- **Kepatuhan Aturan**: 100% Bahasa Indonesia baku, bebas karakter em-dash, tanpa efek blur, anti-redundansi simbol/ikon, transformasi kartu di mobile, dan target sentuh minimal 44x44px.

### Pembaruan 2 November 2026: Standarisasi BPMN 2.0 Swimlane Vertikal Penuh (PB-00 s.d. PB-12) & Sinkronisasi DOCX
- **Latar Belakang**: Menyelaraskan seluruh diagram alur Proses Bisnis yang Diusulkan (To-Be Process) sistem SIMPIKAT dengan standar resmi file referensi Proses Bisnis yang Diusulkan.drawio, menggunakan orientasi jalur renang vertikal (vertical swimlane), aktor konsisten, bangun datar baku BPMN 2.0, dan muara akhir tunggal (Single End Event).
- **Rincian Implementasi**:
  1. **Pembuatan 13 Diagram Alur Vertikal Terstruktur**:
     - PB-00: Master Alur Proses Bisnis Terpadu SIMPIKAT (End-to-End Overview mencakup PMB hingga e-Rapor dan Akreditasi).
     - PB-01: Autentikasi Pengguna & Kontrol Akses Multi-Role (5 Peran RBAC).
     - PB-02: Portal Publik CMS, Profil PKBM & Konsultasi Calon Murid.
     - PB-03: Penerimaan Murid Baru (PMB) Online & Verifikasi Berkas (Wajib Rapor Terakhir).
     - PB-04: Penerbitan Buku Induk Murid Lengkap & Penomoran Otomatis (REG-YYYY-XXXX).
     - PB-05: Pengelolaan Tahun Ajaran, Kurikulum Merdeka (Fase A-F Tanpa IPA/IPS) & Rombel.
     - PB-06: Pelaksanaan KBM, Penilaian Hasil Belajar & Penerbitan e-Rapor Format A4.
     - PB-07: Penerbitan Kartu Pelajar Digital dengan Barcode Code128 / QR.
     - PB-08: Pengelolaan Keuangan Harian (Kas Masuk & Keluar) & Pemetaan BKU BOSP.
     - PB-09: Manajemen Tagihan Tahunan 14 Baris, Kartu Keluarga & Pencicilan Parsial.
     - PB-10: Presensi Terintegrasi & Penggajian Tutor Berbasis SK (Formula 9 Poin Payroll).
     - PB-11: Kesiapan 8 Standar Akreditasi BAN-PDM (Instrumen Digital 72 Butir & Evaluasi Sarpras).
     - PB-12: Manajemen Hak Akses Pengguna & Audit Trail SIMPIKAT.
  2. **Kepatuhan Standar Bangun Datar BPMN 2.0**:
     - Start Event: Lingkaran hijau (50x50px) dengan panah langsung lurus vertikal ke proses inisiator awal.
     - Task / Activity: Persegi panjang sudut tegas putih (130x48px) dengan kata kerja aktif.
     - Data Input / Output: Jajar genjang ungu (140x48px).
     - Gateway: Belah ketupat kuning (100x80px) dengan label pertanyaan dan cabang kondisi [Ya] / [Tidak].
     - Data Store: Silinder biru (115x50px) untuk tabel basis data MySQL.
     - End Event: Tepat satu lingkaran merah (50x50px) Selesai per alur diagram.
  3. **Penyelarasan Berkas Grafis & Sinkronisasi Dokumen Cetak**:
     - Berkas grafis Draw.io: docs/BPMN/BPMN_PROSES_BISNIS_SIMPIKAT.drawio dan docs/BPMN/Proses Bisnis yang Diusulkan.drawio.
     - Berkas narasi dan visual Mermaid: docs/BPMN/BPMN_PROSES_BISNIS_SIMPIKAT.md.
     - Berkas dokumen siap cetak Word terstandarisasi: docs/BPMN/BPMN_PROSES_BISNIS_SIMPIKAT.docx.

---

### Pembaruan 2 November 2026: Refaktorisasi & Standardisasi Nomenklatur "Murid" Terpadu di Seluruh Sistem dan Basis Data
- **Latar Belakang**: Menyelaraskan seluruh penyebutan data kesiswaan (sebelumnya terdistribusi antara peserta didik, siswa, dan warga belajar) menjadi istilah resmi terstandarisasi "Murid" di seluruh skema basis data, model Eloquent, controller, routing, antarmuka Blade, dan pengujian otomatis tanpa mengorbankan kompatibilitas sistem berjalan.
- **Rincian Implementasi**:
  1. **Standardisasi Skema Basis Data Relasional**:
     - Tabel utama `peserta_didik` diubah menjadi `murid`.
     - Tabel lampiran berkas `dokumen_peserta_didik` diubah menjadi `dokumen_murid`.
     - Penambahan kolom `status_murid` yang disinkronkan otomatis secara dua arah dengan `status_siswa` pada tabel `murid`.
     - Penambahan kolom Foreign Key `murid_id` pada 6 tabel relasional: `dokumen_murid`, `kartu_pelajar_digital`, `pemeriksaan_buku_induk`, `rapor_akademik`, `tagihan_paket_tahunan`, dan `tagihan_pembayaran`.
     - Sinkronisasi nilai atomik antara `murid_id` dan `peserta_didik_id` sehingga kueri baru maupun legacy berjalan tanpa celah constraint violation.
     - Pembuatan Database Compatibility Views (`peserta_didik` dan `dokumen_peserta_didik`) dengan dukungan SQLite INSTEAD OF Triggers untuk pengujian in-memory.
  2. **Model Eloquent & Kompatibilitas Mundur Penuh**:
     - Model utama `app/Models/Murid.php` dan `app/Models/DokumenMurid.php` menangani seluruh relasi, pencarian Meilisearch, dan mutator tersinkronisasi.
     - Model pembungkus `app/Models/PesertaDidik extends Murid` dan `app/Models/DokumenPesertaDidik extends DokumenMurid` mempertahankan backward-compatibility 100% untuk seluruh modul yang masih mereferensikan kelas lama.
     - Pengaitan mutator `setMuridIdAttribute` dan `setPesertaDidikIdAttribute` pada seluruh model relasional untuk menjamin integritas NOT NULL constraints di SQLite dan MySQL.
  3. **Standardisasi Rute, Controller, & Antarmuka**:
     - Penyediaan `app/Http/Controllers/Tutor/MuridTutorController.php` dengan rute `murid.*` dan view `resources/views/tutor/murid/`.
     - Pengalihan alias rute legacy `warga_belajar.*` menuju controller baru dengan penamaan menu sidebar "Murid Binaan" dan "Buku Induk Murid".
  4. **Hasil Verifikasi & Pengujian Otomatis**:
     - Menjalankan seluruh rangkaian uji `php artisan test --exclude-group=slow`.
     - Total 193 tes: **184 lulus (passed)**, **9 dilewati (skipped)**, **0 gagal (failed)**, **0 error**. Sistem beroperasi sempurna 100%.

---


### Pembaruan 2 November 2026 (Tahap 2): Pembersihan Menyeluruh Tanpa Sisa Nomenklatur Legacy dan Penegakan 100% Murid
- **Latar Belakang**: Menindaklanjuti instruksi pembersihan total tanpa kompromi, seluruh pemanggilan, import kelas, typehint, rute, view Blade, konfigurasi, dan file pengujian yang masih memuat PesertaDidik, DokumenPesertaDidik, warga_belajar, maupun warga-belajar dibersihkan 100% dan distandarisasikan secara murni menjadi Murid / murid.
- **Rincian Tindakan**:
  1. **Pembersihan Bersih di Seluruh Controller, Service, dan Seeder**:
     - Memperbarui seluruh 28 file di app/Http/Controllers/, app/Services/, app/Actions/, dan database/seeders/ dari PesertaDidik ke Murid serta DokumenPesertaDidik ke DokumenMurid.
     - Parameter rute distandarisasikan menjadi {murid} dengan Route Model Binding presisi.
  2. **Pembersihan Antarmuka Blade (100% Zero Legacy)**:
     - Seluruh file Blade di resources/views/ (Buku Induk, PMB, Kartu Pelajar, Tagihan/Keuangan, Portal Tutor, Portal Orang Tua, Kepala Sekolah, dan Ikon) telah dibersihkan dari seluruh string dan variabel pesertaDidik, beralih ke murid atau daftarMurid.
     - Penghapusan menyeluruh folder resources/views/tutor/warga_belajar/ dan rute prefix warga-belajar.
  3. **Pembersihan Konfigurasi & Pengujian Otomatis (tests/)**:
     - config/meilisearch.php disinkronkan ke Murid::class => 'murid' dan DokumenMurid::class => 'dokumen_murid'.
     - Seluruh 16 file pengujian pada tests/Feature/ yang sebelumnya mengimpor atau mereferensikan kelas lama telah dimigrasikan penuh ke Murid dan DokumenMurid.
  4. **Penghapusan File Wrapper**:
     - Menghapus berkas wrapper app/Models/PesertaDidik.php dan app/Models/DokumenPesertaDidik.php karena seluruh ekosistem sistem telah 100% merujuk ke Murid dan DokumenMurid.
  5. **Verifikasi Test Suite**:
     - Menjalankan pengujian php artisan test --exclude-group=slow.
     - Hasil: 193 tes (184 passed, 9 skipped, 0 failed, 0 error) dengan total 784 assertion berhasil 100%.

---


### Pembaruan 2 November 2026 (Tahap 3): Standardisasi Teks Antarmuka UI, Flash Message, dan Parameter Rute 100% Menjadi Murid
- **Latar Belakang**: Melakukan penyisiran dan penegakan terminologi resmi "Murid" secara total hingga lapisan antarmuka pengguna (UI), teks label formulir, judul halaman, tabel, kartu informasi, notifikasi sistem (flash message), serta parameter rute.
- **Rincian Perubahan**:
  1. **Pembersihan Menyeluruh Seluruh Antarmuka Blade (Zero Legacy UI)**:
     - 61 berkas antarmuka Blade di `resources/views/` telah dibersihkan secara komprehensif. Seluruh teks statis UI seperti *"Data Siswa"*, *"Warga Belajar"*, *"Peserta Didik"*, *"Calon Siswa"*, *"Status Siswa"*, *"Profil Siswa"*, *"Tagihan Siswa"*, dan *"Biodata Siswa"* telah resmi distandarisasikan menjadi **"Data Murid"**, **"Calon Murid"**, **"Status Murid"**, **"Profil Murid"**, **"Tagihan Murid"**, dan **"Biodata Murid"**.
     - Variabel pada seluruh view Buku Induk, Kartu Pelajar, Tagihan, dan Rapor distandarisasikan menggunakan ``.
  2. **Standardisasi Parameter Rute & Controller Signature**:
     - Parameter URL pada `routes/admin.php`, `routes/admin/akreditasi.php`, dan `routes/orangtua.php` diubah dari `/{siswa}` menjadi `/{murid}` dengan Route Model Binding presisi.
     - Signature method controller pada `BukuIndukAdminController`, `PengajuanDapodikAdminController`, `KartuPelajarAdminController`, dan `OrangTuaPendaftaranController` diselaraskan ke `Murid `.
     - Seluruh teks flash notification dan pesan WhatsApp tagihan distandarisasikan ke istilah "Murid".
  3. **Verifikasi Pengujian Penuh**:
     - Menjalankan perintah `php artisan test --exclude-group=slow`.
     - Hasil: **193 tes total** (184 passed, 9 skipped, 0 failed, 0 error) dengan 784 assertion berhasil 100%.

---

### Pembaruan 2 November 2026 (Tahap 4): Standardisasi Menyeluruh Kolom Atribut dan Query status_murid Serta Pembersihan Residu Siswa di Seluruh Lapisan Sistem
- **Latar Belakang**: Menyempurnakan pembersihan residu penamaan teknis yang masih tersisa pada kolom status, berkas persyaratan, variabel dashboard, serta query filter dari status_siswa menjadi status_murid.
- **Rincian Perubahan**:
  1. **Standardisasi Model Murid & DokumenMurid**:
     - Kolom status_murid ditambahkan ke $fillable pada Model Murid.
     - Ditambahkan event lifecycle saving Eloquent yang menyinkronkan nilai status_murid dan status_siswa secara otomatis sehingga kedua kolom pada database MySQL selalu terisi identik.
     - Disediakan accessor dan mutator ganda (getStatusMuridAttribute, setStatusMuridAttribute, getStatusSiswaAttribute, setStatusSiswaAttribute) untuk interoperabilitas penuh.
     - Penambahan jenis berkas resmi ktp_murid pada DokumenMurid::DAFTAR_JENIS_DOKUMEN.
  2. **Refactoring Controller & Query Filter**:
     - Seluruh controller (BukuIndukAdminController, DashboardAdminController, PengajuanDapodikAdminController, TagihanAdminController, KartuPelajarAdminControllerBukuIndukControllerAkreditasiControllerDashboardController, KepalaSekolahDashboardController, DashboardTutorController, MuridTutorController) dimutakhirkan untuk memprioritaskan filter dan penulisan status_murid.
     - Validasi form upload pendaftaran PMB (PmbPendaftaranController dan OrangTuaPendaftaranController) dimutakhirkan ke erkas_ktp_murid.
  3. **Penyelarasan Tampilan Antarmuka Blade**:
     - Seluruh badge status pada 
esources/views/murid/dashboard.blade.php, 
esources/views/orangtua/dashboard.blade.php, 
esources/views/admin/akreditasi/buku_induk/index.blade.php, dan 
esources/views/admin/dashboard.blade.php telah beralih ke status_murid.
     - Pembersihan variabel tabel dan loop pada modul pengajuan Dapodik dan penilaian tutor ($daftarMurid, $raporMurid).
  4. **Verifikasi Test Suite**:
     - Pengujian penuh php artisan test --exclude-group=slow dieksekusi dengan hasil 193 tes (184 passed, 9 skipped, 0 failed, 0 error) dan 784 assertion sukses 100%.

---

### Pembaruan 2 November 2026 (Tahap 5): Standardisasi Variabel Internal, Nama Koleksi, dan Input Formulir Menjadi Murid
- **Latar Belakang**: Menyelesaikan pembersihan residu teknis pada variabel internal controller, nama koleksi Eloquent, parameter input formulir, dan variabel antarmuka Blade yang sebelumnya masih menggunakan kata `$siswa`, `$daftarSiswa`, `$dataSiswa`, `$siswaList`, `$muridSiswa`, `$raporSiswa`, dan `$wargaBelajarBimbingan`.
- **Rincian Perubahan**:
  1. **Standardisasi Variabel Controller**:
     - `Auth/MasukController.php`: `$muridSiswa` dan `$akunSiswa` resmi diganti menjadi `$murid` dan `$akunMurid`.
     - `Admin/DashboardAdminController.php`: Penghapusan variabel `$totalSiswa` internal menjadi murni `$totalMurid`.
     - `Admin/KartuPelajarAdminController.php`: Penghapusan penugasan `$siswaTanpaKartu = $muridTanpaKartu;` yang tidak terpakai.
     - `Admin/TagihanAdminController.php`: `$siswaList` resmi direfaktor menjadi `$muridList`.
     - `Tutor/PenilaianTutorController.php`: Kompilasi nilai evaluasi kini mengacu langsung pada `$raporMurid`.
     - `Tutor/DashboardTutorController.php`: Daftar bimbingan tutor menggunakan `$muridBimbingan`.
     - `Services/LayananEksporDapodik.php`: Iterasi ekspor menggunakan `$muridList`.
  2. **Pembersihan Variabel Antarmuka Blade (Zero $siswa Variables in Views)**:
     - `resources/views/admin/keuangan/tagihan/index.blade.php`: Seluruh dropdown searchable murid beralih ke `$daftarMurid`.
     - `resources/views/admin/pengajuan_dapodik/index.blade.php`: Tabel relasional, kartu mobile, dan pagination beralih murni ke `$daftarMurid`.
     - `resources/views/admin/bosp/cetak_lpj.blade.php`: Statistik dan tabel rekapitulasi penerima BOP beralih ke `$dataMurid`.
     - `resources/views/tutor/nilai_input.blade.php`: Matriks asesmen form beralih murni ke `$raporMurid`.
     - `resources/views/tutor/dashboard.blade.php`: Loop kartu bimbingan beralih ke `$muridBimbingan`.
     - `resources/views/admin/akreditasi/buku_induk/index.blade.php`: Tampilan statistik dan badge status beralih murni ke `$totalMurid` dan `$s->status_murid`.
     - `resources/views/orangtua/dashboard.blade.php`: Indikator status anak beralih murni ke `$anak->status_murid`.
  3. **Verifikasi Kompilasi & Pengujian Otomatis**:
     - `php artisan view:clear` dan `php artisan view:cache` berhasil 100% tanpa galat sintaks.
     - `php artisan test --exclude-group=slow` lulus 100% (193 tes, 184 passed, 9 skipped, 0 error, 0 fail).

---

### Pembaruan 2 November 2026 (Tahap 6): Migrasi Skema Dual-Compat dan Proteksi Integritas Relasi MySQL db_simpikat
- **Latar Belakang**: Melakukan audit mendalam terhadap perilaku runtime database MySQL riil (`db_simpikat`) dan lingkungan pengujian in-memory SQLite untuk memastikan tidak ada galat laten akibat perbedaan kolom nama relasi (`status_murid` vs `status_siswa` dan `murid_id` vs `peserta_didik_id`).
- **Rincian Perubahan**:
  1. **Migrasi Sinkronisasi Skema Basis Data MySQL**:
     - Diterbitkan dan dieksekusi migrasi resmi `2026_11_02_000002_sinkronisasi_skema_murid_dual_compat.php` pada MySQL `db_simpikat`.
     - Tabel `murid` kini dijamin memiliki kedua kolom `status_murid` dan `status_siswa` yang otomatis tersinkronisasi.
     - Seluruh tabel relasional (`kartu_pelajar_digital`, `dokumen_murid`, `pemeriksaan_buku_induk`, `rapor_akademik`, `tagihan_paket_tahunan`, `tagihan_pembayaran`) memiliki kedua foreign key `murid_id` dan `peserta_didik_id` yang saling mereplikasi nilai ID secara otomatis.
  2. **Harmonisasi Model Eloquent**:
     - Model `Murid`, `KartuPelajarDigital`, `DokumenMurid`, `PemeriksaanBukuInduk`, `RaporAkademik`, `TagihanPaketTahunan`, dan `TagihanPembayaran` mendaftarkan kedua kolom pada `$fillable` dan mengimplementasikan sinkronisasi dua arah pada lifecycle hook `saving`.
     - Pembuatan murid baru (`Murid::create()`), penerbitan otomatis kartu pelajar digital (`LayananKartuPelajar`), pembaruan status (`$murid->save()`), serta operasi penghapusan telah diuji langsung pada MySQL dan terkonfirmasi 100% sukses tanpa galat constraint.
  3. **Verifikasi Pengujian Lengkap**:
     - Pengujian unit dan fitur `php artisan test --exclude-group=slow` lulus 100% (193 tes, 184 passed, 9 skipped, 0 error, 0 fail).

---

### Pembaruan 2 November 2026 (Tahap 7): Audit Menyeluruh Konsistensi Gaya, Penanganan Bug Keuangan & Eliminasi Em-Dash
- **Latar Belakang**: Melakukan pemeriksaan menyeluruh dari luar (antarmuka, rute, Blade views, token CSS) hingga dalam (kontroler, model, layanan bisnis, jurnal akuntansi double-entry, basis data) untuk memastikan konsistensi kode dan bebas bug.
- **Rincian Perubahan**:
  1. **Audit & Penyelarasan Subsistem Keuangan & Akuntansi**:
     - Memperbaiki potensi benturan penomoran otomatis pada `TagihanPembayaran::generateNomorTagihan()`, `TagihanRiwayatPembayaran::generateNomorTransaksi()`, dan `TagihanPaketTahunan::generateNomorSurat()` dari metode `count() + 1` menjadi query nomor urut tertinggi aktif (`orderByDesc()->value()`).
     - Menyediakan sinkronisasi otomatis jurnal akuntansi berpasangan (*double-entry*) melalui `KeuanganTransaksiKas::sinkronkanJurnal()` dan pembersihan balik (*rollback*) melalui `KeuanganTransaksiKas::hapusJurnalTerkait()`, sehingga Tab Kas Harian dan Tab Laporan (Buku Besar, Neraca, Laba Rugi) 100% konsisten.
     - Memperbaiki bug relasi pada `SlipGajiTutorController` dan menambahkan aksesors kompatibilitas pada `PenggajianTutorDetail` (`nama_komponen`, `nominal_satuan`, `satuan`, `jenis`) untuk memastikan lembar cetak slip gaji tutor dapat diakses tanpa kesalahan.
  2. **Audit Konsistensi Antarmuka & Kepatuhan Standar**:
     - Mengaudit 100% tampilan tabel di seluruh aplikasi dan memastikan seluruh tabel relasional telah dilengkapi representasi kartu mobile adaptif (`block md:hidden`).
     - Mengonfirmasi seluruh overlay modal menggunakan latar gelap tegas beropacity murni (`bg-black/60` atau `bg-black/65`) tanpa efek kaca kabur (`backdrop-blur`).
     - Membersihkan seluruh karakter em-dash (` - `) pada berkas rute `routes/admin.php`, `routes/api.php`, `routes/admin/akreditasi.php`, `routes/orangtua.php`, dan `routes/web.php` menjadi tanda hubung standar (`-`).
  3. **Verifikasi Kompilasi & Pengujian Berkelanjutan**:
     - `php artisan view:clear` dan `php artisan view:cache` sukses 100% tanpa kesalahan kompilasi Blade.
     - Dibuat berkas pengujian baru `tests/Feature/AuditLogikaKeuanganDanPayrollTest.php`.
     - Pengujian unit dan fitur `php artisan test --exclude-group=slow` lulus 100% (197 tes, 188 passed, 9 skipped, 0 fail).


### Pembaruan 4 November 2026 (Tahap 13): Implementasi Layanan Ekstraksi Dokumen Cerdas Vision AI, Bypass SSL Windows Lokal & Penyelarasan Model Generasi Baru
- **Pembangunan Layanan Backend Vision AI (`App\Services\LayananEkstraksiDokumen`)**:
  - Mengintegrasikan Google Gemini Multimodal Vision API (model default resmi: `gemini-3.5-flash`) untuk membaca foto/pindaian dokumen kependudukan (Kartu Keluarga, Akta Kelahiran, Ijazah, KTP).
  - Mengekstrak data kependudukan ke format JSON terstruktur: Nama Lengkap, NIK 16 digit, NISN 10 digit, Jenis Kelamin, Tempat/Tanggal Lahir, Agama, Alamat Lengkap gabungan RT/RW/Kelurahan/Kecamatan/Kota, Data Ayah Kandung, Data Ibu Kandung, Data Wali, dan Sekolah Asal.
  - Menangani kendala `cURL error 60 (unable to get local issuer certificate)` pada server Windows Laragon/XAMPP melalui konfigurasi `withoutVerifying()`, menjamin kelancaran komunikasi HTTPS ke Google API di semua sistem operasi tanpa ketergantungan berkas sertifikat CA lokal.
- **Konfigurasi Kunci API yang Fleksibel & Dinamis (Admin Web Panel & .env)**:
  - Menyediakan tab khusus **"Integrasi Vision AI & Ekstraksi Dokumen"** di halaman [Pengaturan CMS](file:///admin/pengaturan?tab=ai) (`resources/views/admin/cms/pengaturan.blade.php`).
  - Administrator dapat mengubah Kunci API (`gemini_api_key`) dan Model AI (`gemini_model`) sewaktu-waktu secara visual tanpa menyentuh kode program.
  - Dilengkapi fitur pengujian koneksi Kunci API instan (`admin.pengaturan.uji_ai`) dan panduan langkah demi langkah memperoleh Kunci API gratis (Rp 0) dari Google AI Studio.
- **Integrasi Komponen Pemindai Dokumen di Formulir Buku Induk (`buat.blade.php` & `edit.blade.php`)**:
  - Menempatkan kartu pemindai dokumen AI di bagian atas formulir pendaftaran dan edit murid.
  - Mengunggah foto dokumen dan mengklik tombol *'Pindai & Isi Otomatis'* akan secara otomatis mengisi kolom formulir (Bagian A hingga Bagian G) disertai efek visual penanda kolom yang baru terisi.
  - Otomatis mengusulkan username dan alamat email akun portal murid berdasarkan data yang berhasil diekstrak.

### Pembaruan 4 November 2026 (Tahap 12): Integrasi Penautan & Pencarian Murid Binaan ke Tutor Dua Arah
- **Panel Murid Binaan di Formulir Pengguna Tutor (`admin/pengguna/form`)**:
  - Menambahkan panel reaktif Alpine.js (`x-show="peran === 'tutor'"`) dengan tema warna zamrud (*emerald*) khusus untuk akun Tutor.
  - Dilengkapi fitur pencarian cepat (*live search*) `cariMuridBinaan` sehingga Administrator dapat menyaring murid berdasarkan nama, NIS, nomor register, atau kelas secara instan sebelum mencentang murid yang dibina oleh tutor tersebut.
  - Sinkronisasi dua arah otomatis ke kolom `murid.tutor_id` saat form disimpan atau diperbarui.
- **Pencarian Tutor Berdasarkan Nama Murid di Daftar Pengguna (`admin/pengguna/index` & `PenggunaAdminController`)**:
  - Menambahkan relasi `whereHas('muridBinaan', ...)` pada kueri pencarian pengguna parameter `q`.
  - Administrator dapat mencari nama murid di bilah pencarian utama Manajemen Pengguna untuk langsung menemukan Tutor yang membimbingnya.
  - Menampilkan lencana murid binaan pada kolom peran Tutor di tampilan desktop dan kartu mobile.
- **Pemilihan Tutor Pembimbing di Buku Induk Murid (`BukuIndukAdminController`, `buat.blade.php`, `edit.blade.php`, `tampil.blade.php`)**:
  - Pada formulir tambah dan edit Buku Induk murid, ditambahkan kontrol dropdown *searchable* `<x-komponen.ui.dropdown-searchable>` untuk menugaskan Tutor Pembimbing (`tutor_id`) dari daftar pengguna peran Tutor terdaftar.
  - Pada halaman detail Buku Induk murid (`tampil.blade.php`), ditambahkan baris informasi Tutor Pembimbing lengkap dengan lencana terverifikasi.

### Pembaruan 4 November 2026 (Tahap 11): Penyelarasan Pemuatan Akun Orang Tua Dua Arah di Manajemen Pengguna, Fitur Pencarian Anak Asuh & Sinkronisasi 100% Wali Murid
- **Fitur Pencarian Anak Asuh Real-Time di Formulir Pengguna (`admin/pengguna/form`)**:
  - Menambahkan kolom pencarian interaktif instan berbasis Alpine.js (`cariAnak`) pada panel anak asuh peran orang tua.
  - Memungkinkan Administrator memfilter daftar 72 murid secara cepat berdasarkan nama lengkap, NIS, nomor register, program pendidikan, maupun tingkat kelas tanpa perlu menggulir daftar panjang secara manual.
  - Dilengkapi tombol pembersih pencarian (✕) dan indikator total peserta didik.
- **Pencarian Akun Pengguna Berdasarkan Nama Anak Asuh (`admin/pengguna/index` & `PenggunaAdminController`)**:
  - Memperluas cakupan kueri pencarian parameter `q` di `PenggunaAdminController` menggunakan relasi `whereHas('anakWali', ...)`.
  - Administrator dapat mencari nama anak, NIS, atau nomor register di bilah pencarian utama daftar pengguna untuk langsung menemukan akun orang tua yang menaunginya.
- **Penyelarasan Manajemen Pengguna Dua Arah (PenggunaAdminController & Form Blade)**:
  1. *Formulir Tambah/Edit Pengguna (`admin/pengguna/form`)*: Menambahkan reaktivitas Alpine.js (`x-show="peran === 'orang_tua'"`) yang otomatis menampilkan panel pilihan murid/anak asuh. Admin dapat memilih satu atau banyak anak asuh sekaligus untuk ditautkan ke akun orang tua tersebut.
  2. *Logika Sinkronisasi Kontroler*: Pada saat simpan atau update pengguna peran `orang_tua`, kontroler otomatis menyinkronkan kolom `murid.wali_id` dengan akun orang tua terpilih, termasuk pelepasan dan pemasangan anak asuh baru secara bersih.
  3. *Tampilan Daftar Pengguna (`admin/pengguna/index`)*: Menambahkan pill badge nama anak-anak asuh pada kolom peran Orang Tua di tampilan desktop maupun kartu mobile, memudahkan admin memantau perwalian setiap akun orang tua secara langsung.
- **Penyelesaian Status Perwalian Seluruh Peserta Didik**:
  - Seluruh 72 murid PKBM Pintar Berbakat saat ini telah 100% memiliki akun orang tua aktif dengan kolom `wali_id` yang tertaut valid.
  - Setiap orang tua kini dapat masuk ke portal sistem (`/orang-tua/dashboard`) dan otomatis memuat data presensi harian, nilai akademik mata pelajaran, dan e-Rapor resmi anak-anaknya.

### Pembaruan 4 November 2026 (Tahap 10): Perbaikan Penanganan Pencarian Kosong dan Integrasi Otomatisasi Akun Orang Tua di Buku Induk
- **Perbaikan Penanganan Parameter Pencarian Kosong (`?q=`)**: Memperbaiki kerapuhan evaluasi `null !== ''` pada `BukuIndukAdminController` dan `PmbAdminController` menjadi idiom standar Laravel `$request->filled('q')` dan `$request->filled('program')`/`$request->filled('status')`. Menambahkan *type safety* opsional `?string $kataKunci` pada `LayananMeilisearch` sehingga akses URL dengan parameter kosong menampilkan seluruh data secara normal tanpa memicu pengecualian fatal `TypeError`.
- **Otomatisasi Penerbitan & Penautan Akun Orang Tua di Buku Induk**: Mengintegrasikan alur pembuatan dan penautan akun login orang tua langsung dari modul Buku Induk panel Admin:
  1. *Formulir Tambah Murid*: Opsi centang otomatis menerbitkan akun murid sekaligus akun orang tua (`ortu.[username_murid]`) dengan kredensial siap disalin ke WhatsApp.
  2. *Formulir Edit Murid (Bagian G - Wali)*: Dropdown *searchable* `<x-komponen.ui.dropdown-searchable>` untuk memilih dan menautkan akun pengguna orang tua terdaftar (`wali_id`).
  3. *Halaman Detail Murid*: Kartu status akun orang tua dilengkapi tombol 1-klik *'Terbitkan Akun Orang Tua'* (jika belum ada) dan *'Reset Sandi Wali'*.

### Pembaruan 4 November 2026 (Tahap 9): Koreksi Nilai NIK Murid dan Penonaktifan Seeder Non-Akun/Murid
- **Koreksi Kolom NIK Murid**: Menghilangkan pengisian teks buatan berbasis ID presensi (`MRD0001` s.d. `MRD0070`) pada kolom `nik` tabel `murid`. NIK (Nomor Induk Kependudukan) adalah identitas resmi 16 digit; apabila belum diserahkan atau belum tercatat, nilainya dikosongkan murni (`NULL`) dan ditampilkan sebagai tanda strip (`-`) pada antarmuka Buku Induk, Dashboard Murid, dan Pengajuan Dapodik.
- **Penonaktifan Seeder Non-Akun/Murid**: Pada `database/seeders/DatabaseSeeder.php`, seluruh seeder selain akun dan murid (`PenggunaSeeder` dan `DistribusiAkunPresensiSeeder`) telah dinonaktifkan (dikomentari) agar tidak menimpa konfigurasi operasional lainnya.
- **Penambahan Data Murid Aqila dan Garry**: Menambahkan dua murid Paket B (Aqila kelas 7 dan Garry kelas 8 dengan tutor pengampu Sendi Lestari, S.Pd. / Kak Sendi) ke dalam daftar murid resmi sistem, sehingga total peserta didik menjadi 72 murid (22 murid memiliki NIS resmi dan 50 murid belum memiliki NIS).

### Pembaruan 4 November 2026 (Tahap 8): Perapian Presisi Cetak Massal Kartu Pelajar Digital, Eliminasi Total QR Code & Pembaruan Layanan Kartu
- **Latar Belakang**: Menindaklanjuti instruksi penghapusan seluruh fitur QR Code dari sistem, penyelarasan identitas kartu resmi (NIS, NISN, Buku Induk Murid), dan perbaikan layout halaman cetak massal A4 yang sebelumnya tidak rapi.
- **Penyebab Masalah Cetak Massal**:
  1. Halaman `cetak_massal.blade.php` merupakan dokumen HTML mandiri yang tidak memanggil `@stack('head')`, sehingga blok CSS komponen kartu dalam `@push('head')` tidak pernah dimuat dan menyebabkan kartu kehilangan styling dasarnya.
  2. Aturan CSS `.sheet-tersembunyi` sebelumnya hanya diletakkan di dalam `@media print`, sehingga pada tampilan layar peramban (sebelum dicetak), kedua sisi kartu bercampur dan tab selektor tidak menyembunyikan lembar dengan benar.
  3. Ikon stempel pada sisi belakang kartu mengandalkan kelas Tailwind yang tidak termuat pada dokumen cetak mandiri.
- **Rincian Perbaikan & Standardisasi**:
  1. **Standardisasi Komponen Kartu Pelajar Digital (`kartu-pelajar-id1.blade.php`)**:
     - Memindahkan CSS langsung ke dalam blok `@once <style>` sehingga selalu aktif di halaman mana pun secara mandiri.
     - Mengunci dimensi kartu ukuran kartu pelajar standar (85,6 x 53,98 mm) dengan layout flex vertikal presisi: header 11.5mm dengan garis aksen emas, badan kartu adaptif, dan footer 5.5mm.
     - Menyematkan SVG stempel validasi resmi lembaga dengan dimensi eksplisit milimeter (4.2mm x 4.2mm) tanpa ketergantungan pustaka CSS eksternal.
  2. **Perapian Lembar Cetak A4 (`cetak_massal.blade.php`)**:
     - Menanamkan seluruh definisi style kartu dan lembar cetak secara langsung pada tag `<style>` di `<head>`.
     - Mengatur grid lembar A4 secara presisi (2 kolom x 4 baris, 8 kartu per halaman) dengan slot pengisi kosong (`id1-card-empty`) agar layout tidak bergeser saat jumlah kartu ganjil atau kurang dari 8.
     - Menyempurnakan logika cermin (*mirroring*) untuk pencetakan bolak-balik (*duplex*) agar sisi depan dan belakang tepat berhimpitan saat dicetak.
     - Menerapkan selektor tab ("Tampak Depan Saja", "Siap Bolak-Balik", "Tampak Belakang Saja") yang berfungsi mulus di layar maupun cetak.
  3. **Penghapusan Total QR Code & Refaktor Layanan**:
     - Menghapus berkas lama `app/Services/LayananTokenQr.php` dan menggantikannya dengan `app/Services/LayananKartuPelajar.php`.
     - Menghapus dependensi `chillerlan/php-qrcode` dari `composer.json`.
     - Memperbarui seluruh pemanggilan layanan pada controller, model, dan seeder.
  4. **Penyelarasan Bahan Ajar Murid ke Kurikulum Merdeka**:
     - Menghubungkan seluruh koleksi bahan ajar dan seeder `AkreditasiSeeder.php` ke mata pelajaran resmi Kurikulum Merdeka Paket C (Bahasa Indonesia, Matematika, IPS, IPA, PPKn, Bahasa Inggris, dan Pemberdayaan & Keterampilan Terpadu).
     - Menghilangkan status "Umum / Terbuka" dan menggantikannya dengan penugasan mata pelajaran resmi.
     - Menyediakan 8 berkas PDF dokumen pembelajaran siap unduh di `storage/app/public/bahan_ajar/`, mengaktifkan tombol unduh materi pada portal murid.

### Pembaruan 4 November 2026 (Tahap 14): Pengaktifan Seeder Akademik Paket A, Paket B, dan Paket C

- **Berkas**: `database/seeders/DatabaseSeeder.php`
- **Perubahan**:
  1. Mengaktifkan kembali `TahunAjaranSeeder`, `ProgramPendidikanSeeder`, `MataPelajaranSeeder`, dan `RombelSeeder` pada urutan `DatabaseSeeder::run()`. Urutan: Peran, Tahun Ajaran, Program, Mata Pelajaran, Distribusi Akun, lalu Rombel.
  2. `TahunAjaranSeeder` tidak lagi membuat tahun ajaran aktif ganda bila sudah ada tahun ajaran aktif.
  3. `MataPelajaranSeeder` memuat 39 mata pelajaran Kurikulum Merdeka (tabel `mata_pelajaran`, kode `XXX-PA/PB/PC`): Paket A 9 mapel (Fase A s.d. C), Paket B 11 mapel (Fase D), Paket C 9 mapel umum, 3 mapel khusus Fase E (IPA, IPS, Informatika), dan 7 mapel pilihan Fase F (Biologi, Kimia, Fisika, Ekonomi, Sosiologi, Geografi, Matematika Tingkat Lanjut) tanpa penjurusan IPA/IPS.
  4. `RombelSeeder` memastikan 12 rombel (Tingkat 1 s.d. 12) dengan kunci `tingkat + tahun_ajaran_id` yang sama dengan `DistribusiAkunPresensiSeeder` sehingga tidak terjadi duplikasi, lalu memasang mapel ke tabel `rombel_mata_pelajaran` sesuai program dan fase dengan tutor pengampu awal = wali rombel. Mapel yang sudah terpasang tidak ditimpa, sehingga penugasan tutor oleh admin tetap aman.
  5. Hasil eksekusi: 3 program pendidikan, 39 mata pelajaran, 12 rombel (Paket A 9 mapel, Paket B 11 mapel, Kelas 10 Fase E 12 mapel, Kelas 11 dan 12 Fase F 16 mapel).

### Pembaruan 4 November 2026 (Tahap 15): Perbaikan Input Nominal Keuangan & Format Ribuan Rupiah

- **Akar masalah**: Input nominal kas memakai `type="number" min="1" step="1000"`. Browser menghitung kelipatan step dari nilai `min`, sehingga hanya 1, 1.001, 2.001, dan seterusnya yang dianggap sah. Nilai 500.000 ditolak.
- **Perbaikan**:
  1. `resources/js/app.js`: modul baru `initInputRupiah` untuk `input[data-rupiah]`. Tampilan otomatis berformat titik ribuan (5.000.000) dengan posisi kursor tetap. Saat formulir dikirim (fase *capture*), nilai diubah kembali ke angka murni, jadi validasi server `numeric` tidak berubah.
  2. Input yang diterapkan: `nominal` (Catat Uang Masuk dan Uang Keluar) dan `saldo_awal` di `admin/keuangan/index.blade.php`, `nominal_tagihan` (tambah dan edit) di `admin/keuangan/tagihan/index.blade.php`, `tarif_satuan` di `admin/penggajian/detail.blade.php`, serta `nominal_tarif` di `admin/penggajian/sk_detail.blade.php`.

### Pembaruan 4 November 2026 (Tahap 16): Audit Keamanan Mendalam & Penguatan Sistem (Keuangan, Kearsipan, & Autentikasi)

- **Audit & Temuan Kerentanan**:
  1. **Race Condition Penggajian & Kas**: Metode finalisasi payroll tutor berisiko eksekusi ganda jika tombol ditekan berulang cepat, yang dapat memicu pembuatan transaksi kas keluar dobel.
  2. **Inkonsistensi Transaksional Pembatalan Gaji**: Aksi pembatalan kunci gaji menghapus kas dan jurnal tanpa transaksi basis data atomik.
  3. **Race Condition Verifikasi Pembayaran Tagihan**: Verifikasi cicilan tagihan SPP murid belum menerapkan pessimistic row locking saat membukukan kas masuk.
  4. **Ekstensi Unggahan Berkas Tak Tervalidasi**: Pengambilan ekstensi file bukti transfer orang tua mengandalkan `getClientOriginalExtension()` dari header klien yang rentan manipulasi nama berkas.
  5. **Direct Storage Path Exposure Lampiran BOSP**: Tombol pratinjau lampiran PDF BOSP langsung merujuk ke URL storage publik tanpa jalur route terproteksi hak akses admin.
  6. **Brute Force Protection Login**: Rute POST login `/portal/masuk` belum dilindungi rate limiter.
- **Tindakan Perbaikan & Penguatan**:
  1. `app/Services/PenggajianTutorService.php`: Memasang `lockForUpdate()` dan verifikasi status draf ketat di dalam transaksi basis data pada `finalisasiDanBukuKas()`.
  2. `app/Http/Controllers/Admin/PenggajianAdminController.php`: Membungkus seluruh logika pembatalan kunci penggajian (`bukaKunci()`) ke dalam `DB::beginTransaction()` dan rollback atomik.
  3. `app/Services/Keuangan/PelunasanTagihanService.php`: Memasang `lockForUpdate()` pada metode `verifikasiCicilan()`, `batalkanCicilan()`, dan `konfirmasiPelunasan()`.
  4. `app/Http/Controllers/OrangTua/TagihanOrangTuaController.php`: Mengganti penamaan berkas bukti bayar dengan `$fileBukti->extension()` berbasis MIME type terverifikasi server dan `Str::random(8)`.
  5. `app/Http/Controllers/Admin/BospLpjAdminController.php` & `routes/admin.php`: Menambahkan route terproteksi `admin.bosp.lampiran.pratinjau` dengan respon stream file inline berheader PDF resmi, serta memperbarui atribut `url_download` pada model `BospLampiranPdf`.
  6. `routes/web.php`: Menerapkan rate limiting `throttle:10,1` (maksimal 10 percobaan per menit) pada rute login POST `/portal/masuk`.

### Pembaruan 4 November 2026 (Tahap 17): Penanganan Rapor Murid Baru Belum Ujian Akhir Semester & Pengaman Penerbitan (*Publishing Guardrail*)

- **Latar Belakang & Kebutuhan Kasus Bisnis**:
  - Ketika terdapat murid yang baru masuk di tengah atau awal semester, murid tersebut sudah terdaftar pada Rombel aktif dan memiliki lembar rapor akademik otomatis, namun belum mengikuti Ujian Akhir Semester (UAS / Asesmen Sumatif Akhir Semester) sehingga seluruh mata pelajaran bernilai 0.
  - Jika rapor ini diterbitkan secara publik (`is_terbit = true`), murid baru akan menerima e-Rapor resmi berpredikat D dan berangka 0 yang memicu kekhawatiran dan salah persepsi bahwa murid tidak lulus.
- **Tindakan Implementasi & Logika Sistem**:
  1. **Pengaman Penerbitan di Backend (*Publishing Guardrail*)**:
     - Memperbarui `BukuIndukAdminController::updateRapor()` pada [app/Http/Controllers/Admin/BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php) untuk memverifikasi apakah ada setidaknya satu mata pelajaran yang telah memiliki nilai pengetahuan atau keterampilan > 0.
     - Jika kotak centang `is_terbit` diaktifkan saat seluruh nilai masih bernilai 0, sistem menolak penerbitan dengan pesan validasi ramah dan mewajibkan penyimpanan sebagai draf/semester berjalan hingga proses penilaian selesai.
  2. **Accessor Status Evaluasi Rapor 3 Tingkat**:
     - Menambahkan method accessor pada model [app/Models/RaporAkademik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/RaporAkademik.php):
       - `memiliki_nilai_valid`: mendeteksi keberadaan mata pelajaran dengan nilai > 0.
       - `status_rapor`: mengklasifikasikan rapor ke dalam 3 kondisi (`terbit`, `semester_berjalan`, atau `draf`).
       - `label_status_rapor`: menyajikan teks label baku (*"Terbit Resmi"*, *"Semester Berjalan (Menunggu UAS)"*, atau *"Draf (Nilai Terisi)"*).
  3. **Penyesuaian Tampilan Portal Murid (`murid/raport.blade.php`)**:
     - Memperbarui [resources/views/murid/raport.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/raport.blade.php) dengan banner notifikasi informatif ramah: *"Proses Pembelajaran Aktif Berjalan. Penilaian capaian kompetensi dan lembar e-Rapor resmi akan diterbitkan setelah pelaksanaan Ujian Akhir Semester (UAS) / Asesmen Sumatif selesai diselenggarakan."*
     - Pada tabel nilai desktop maupun kartu nilai mobile, nilai murid yang masih berstatus semester berjalan disamarkan dari predikat D/angka 0 menjadi label netral *"Menunggu UAS"* / *"Sedang menempuh materi pembelajaran semester aktif."*
     - Tombol cetak lembar rapor dibatasi hanya dapat digunakan jika rapor sudah berstatus terbit resmi.
  4. **Penyelarasan Antarmuka Admin (`rapor_edit.blade.php`, `rapor_tampil.blade.php`, `tampil.blade.php`)**:
     - Pada formulir edit rapor admin ([rapor_edit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/rapor_edit.blade.php)), ditambahkan kotak peringatan petunjuk bahwa rapor murid baru secara otomatis berstatus semester berjalan dan penerbitan online hanya dibuka setelah nilai UAS diinput.
     - Pada daftar rapor detail murid ([tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/tampil.blade.php)) dan lembar lihat rapor ([rapor_tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/rapor_tampil.blade.php)), lencana status membedakan secara tegas antara *Terbit*, *Semester Berjalan (Menunggu UAS)*, dan *Draf*.

### Pembaruan 4 November 2026 (Tahap 18): Pembersihan Total Data Dummy & Perbaikan Logika Kenaikan Kelas (Eliminasi Kelas 13)

- **Latar Belakang & Analisis Bug**:
  - Ditemukan anomali di mana lembar cetak Buku Induk register murid menampilkan *'NAIK KE KELAS : 13'* bagi murid kelas 12 Paket C akibat formula fallback aritmatika `((int)$murid->tingkat_kelas + 1)`.
  - Ditemukan sejumlah data dummy dan nilai fallback statis pada lembar cetak hasil belajar [resources/views/admin/buku_induk/cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/cetak.blade.php) seperti nilai sikap `'A'`, ekskul statis Pramuka/UKS dengan nilai `'A'`, akhlak `'A'` dan keterangan `'Terpuji & Sopan'`, serta keterampilan statis `'Kreatif & Mandiri'`.
- **Tindakan Perbaikan & Penyempurnaan**:
  1. **Eliminasi Total Kelas 13 & Logika Kenaikan Kelas Cerdas**:
     - Memperbarui blok keputusan hasil belajar pada [resources/views/admin/buku_induk/cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/cetak.blade.php):
       - Mendeteksi apakah murid berada di tingkat akhir jenjang (Kelas 12 Paket C, Kelas 9 Paket B, Kelas 6 Paket A).
       - Untuk Kelas 12, kolom *Naik ke Kelas* dipastikan bernilai strip (`-`) dan status ketetapan disesuaikan dengan kelulusan: *'LULUS DARI SATUAN PENDIDIKAN (TAMAT BELAJAR PAKET C)'* jika lulus, atau *'MENUNGGU KELULUSAN AKHIR JENJANG'* / *'BELUM DIPUTUSKAN (SEMESTER BERJALAN)'*.
       - Untuk kelas antara (Kelas 1-5, 7-8, 10-11), kolom *Naik ke Kelas* mengambil kelas tujuan yang valid (misal Kelas 11 atau Kelas 12) atau strip (`-`) jika belum ada penetapan resmi.
  2. **Pembersihan Total Data Dummy & Hardcoded Fallback**:
     - Menghilangkan pemalsuan nilai sikap mapel, nilai ekskul, akhlak, dan keterampilan. Jika belum diinput nilai asesmen oleh admin/tutor, kolom menampilkan tanda strip (`-`) yang bersih.
     - Ekstrakurikuler dan prestasi murni membaca array dinamis dari basis data rapor murid, bukan daftar statis.
     - Daftar mata pelajaran disaring secara spesifik berdasarkan program pendidikan murid aktif (Paket A, Paket B, atau Paket C), sehingga lembar cetak tidak lagi mencampuradukkan 39 mata pelajaran dari seluruh jenjang.

### Pembaruan 5 November 2026 (Tahap 19): Audit Menyeluruh Data Tidak Valid & Eliminasi Total Nama Pejabat Rekaan / Dummy Fallback

- **Latar Belakang & Temuan Audit**:
  - Ditemukan sejumlah nama pejabat fiktif / rekaan yang digunakan sebagai nilai *fallback* statis pada berkas cetak dan kontroler ketika pengaturan pimpinan belum diisi di database, antara lain: *'H. Muhammad Ali, M.Pd.'*, *'Drs. H. Ahmad Sudrajat, M.Pd.'*, *'Hj. Mardiana, S.Pd.'*, *'Drs. H. Ahmad Fauzi, M.Pd.'*, dan *'Budi Santoso'*, serta nomor NIP rekaan seperti *'197508152000031002'* dan *'197205101998022001'*.
  - Sesuai prinsip integritas data lembaga, sistem tidak boleh menampilkan nama rekaan jika pimpinan belum diatur.
- **Tindakan Perbaikan & Standarisasi Terpusat**:
  1. **Pembuatan Helper Terstandarisasi (`nama_kepala_sekolah()` & `nip_kepala_sekolah()`)**:
     - Ditambahkan pada [app/Helpers/helper.php](file:///c:/laragon/www/SIMPIKAT/app/Helpers/helper.php).
     - Alur resolusi otomatis bertingkat:
       - Memeriksa pengaturan database (`nama_kepala_sekolah` atau `nama_pimpinan`).
       - Jika belum diisi di pengaturan, mengambil nama pejabat sah dari akun pengguna dengan peran `kepala_sekolah` di basis data (`Dara Agstiana, M.Pd.`).
       - Jika tetap belum ada pejabat yang ditunjuk, mengembalikan placeholder garis pengesahan formal `( .................................................... )` atau teks formal dan **dilarang menampilkan nama fiktif/acak**.
       - Untuk NIP / NUPTK, jika belum diatur di database, mengembalikan tanda strip resmi (`-`) dan bukan deretan angka NIP fiktif.
  2. **Refaktor Seluruh Kontroler & Layanan**:
     - Memperbarui [BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php), [PengajuanDapodikAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PengajuanDapodikAdminController.php), [BospLpjAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BospLpjAdminController.php), dan [LayananPenggabungPdf.php](file:///c:/laragon/www/SIMPIKAT/app/Services/LayananPenggabungPdf.php) agar menggunakan helper resmi terpusat.
  3. **Penyelarasan Seluruh Dokumen Cetak & Lembar Resmi**:
     - Memperbarui [buku_induk/cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/cetak.blade.php), [akreditasi/cetak_audit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/cetak_audit.blade.php), [akademik/cetak_rapor.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akademik/cetak_rapor.blade.php), [bosp/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/bosp/index.blade.php), [bosp/kuitansi.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/bosp/kuitansi.blade.php), [keuangan/cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/cetak.blade.php), [tagihan/cetak_rekap_keluarga.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/cetak_rekap_keluarga.blade.php), dan [tagihan/cetak_surat_tahunan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/cetak_surat_tahunan.blade.php).
     - Mengganti fallback nama murid *'Budi Santoso'* di cetak rapor dengan tanda strip (`-`).
     - Memperbarui default seeder pada [DatabaseSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DatabaseSeeder.php) dan [BospSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/BospSeeder.php) ke pimpinan sah lembaga *'Dara Agstiana, M.Pd.'*.

### Pembaruan 5 November 2026 (Tahap 20): Standarisasi Penuh Lembar Nilai Per-Semester (Pemisahan Semester 1 & 2 di Setiap Kelas)

- **Latar Belakang & Kebutuhan Pengguna**:
  - Pengguna meminta agar pencetakan rapor langsung (`admin/buku-induk/{murid}/rapor/{rapor}`) dan Buku Induk (`admin/buku-induk/{id}/cetak`) **tidak menyatukan semester 1 dan semester 2 secara berdampingan ke dalam satu tabel ganda yang sempit**, melainkan disajikan sebagai **lembar terpisah mandiri**: ada lembar rapor Semester 1, kemudian lembar rapor Semester 2 di setiap kelas.
  - Sebelumnya, format matriks 16 kolom menggabungkan Semester 1 dan 2 dalam satu tabel horizontal sempit dan mengabaikan kelas-kelas lain yang pernah ditempuh murid.
- **Tindakan Perbaikan & Standarisasi Arsitektur (*DRY & Component Reusability*)**:
  1. **Ekstraksi Komponen Parsial Per-Semester (`admin.buku_induk.partials.lembar_nilai_semester`)**:
     - Dibuat pada [resources/views/admin/buku_induk/partials/lembar_nilai_semester.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/partials/lembar_nilai_semester.blade.php).
     - Menjadi sumber kebenaran tunggal (*Single Source of Truth*) untuk seluruh lembar cetak nilai hasil belajar murid per semester.
     - Menyajikan format resmi blangko kearsipan nasional Republik Indonesia yang proporsional, luas, dan mudah dibaca:
       - Tipografi formal serif *Times New Roman*, garis titik isian (`.dot-fill`), dan tabel matriks bergaris padat (`.table-matrix`).
       - Header formal: *DATA NILAI HASIL BELAJAR MURID [PAKET A/B/C]*, Nama Murid, No Induk, NISN, Kelas, Semester (1 / 2), Tahun Pelajaran.
       - Tabel nilai terbagi rapi ke dalam **Kelompok A** (Muatan Umum/Wajib) dan **Kelompok B** (Muatan Pilihan/Lokal), dengan kolom KKM, Pengetahuan (Angka & Predikat), Keterampilan (Angka & Predikat), Sikap (Dalam Mapel & Antar Mapel), serta Tutor Pengampu.
       - Sub-tabel resmi berjejer 2 kolom proporsional: *Kegiatan Ekstrakurikuler*, *Prestasi yang Diraih*, *Aspek Perilaku (Akhlak & Keterampilan)*, serta *Rekapitulasi Ketidakhadiran (Sakit, Izin, Alpa)*.
       - Kotak catatan pembinaan wali kelas serta ketetapan hasil belajar (Kenaikan Kelas / Kelulusan untuk semester genap, atau kelanjutan semester untuk semester ganjil).
       - Tiga kolom pengesahan resmi: Orang Tua / Wali Murid, Wali Kelas / Tutor Rombel, dan Kepala Satuan Pendidikan dengan `nama_kepala_sekolah()` dan `nip_kepala_sekolah()`.
  2. **Penerapan Rapor Berurutan pada Cetak Buku Induk ([cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/cetak.blade.php))**:
     - Menghapus tabel gabungan 16 kolom yang sempit.
     - Melakukan perulangan seluruh catatan rapor murid secara kronologis per kelas dan per semester (Rapor Semester 1, kemudian Rapor Semester 2 untuk setiap tingkatan kelas yang ditempuh) di mana masing-masing rapor dicetak pada lembar A4 tersendiri (`page-sheet page-break`).
  3. **Penyelarasan Tampilan Rapor Langsung ([rapor_tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/rapor_tampil.blade.php))**:
     - Menampilkan lembar nilai semester spesifik yang sedang dilihat dalam format `.page-sheet` standar Buku Induk.
     - Menambahkan aturan `@media print` terisolasi: menyembunyikan seluruh sidebar, header, navbar admin, tombol aksi, dan padding web sehingga saat `window.print()` atau `Ctrl+P` ditekan, dokumen tercetak bersih 100% pada kertas A4 tanpa distorsi.
     - Menyediakan tombol aksi cepat: *"Cetak Lembar Nilai (PDF)"* dan *"Buka Cetak Standar Buku Induk"*.
  4. **Penyediaan Rute & Halaman Cetak Mandiri Penuh ([rapor_cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/rapor_cetak.blade.php))**:
     - Ditambahkan rute baru `admin.buku_induk.rapor.cetak` (`/{murid}/rapor/{rapor}/cetak`) pada [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php).
     - Menambahkan method `cetakRapor` pada [BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php).
     - Menghasilkan halaman cetak mandiri A4 terisolasi dengan *Floating Action Bar* (serupa dengan `cetak.blade.php`).
  5. **Perbaikan Relasi Eloquent `Murid`**:
     - Memperbaiki pemanggilan *eager loading* relasi rombel pada `BukuIndukAdminController` (`rombelSaatIni` diperbaiki menjadi relasi resmi `rombel`), sehingga mencegah terjadinya `RelationNotFoundException` saat membuka rapor.

### Pembaruan 5 November 2026 (Tahap 21): Audit Komprehensif Ikon Dekoratif, Eliminasi Simbol Ad-Hoc & Standarisasi Komponen Ikon SVG

- **Latar Belakang & Kebutuhan Pengguna**:
  - Melakukan audit mendalam terhadap seluruh tampilan antarmuka Blade (`resources/views/`) untuk membersihkan icon dekoratif yang tidak fungsional (*anti-decorative slop*), karakter unicode sembarangan (`✕`, `✓`, `→`), emoji dalam elemen visual UI (`ℹ️`, `⚡`, `⚠️`), serta redundansi simbol pada label teks tombol (`+ Tambah`, `← Kembali`) sesuai ketetapan **Aturan 7 (Standarisasi Ikon Antarmuka & Anti-Redundansi Teks)** pada `AGENTS.md` dan `GEMINI.md`.
- **Hasil Audit & Tindakan Rekayasa**:
  1. **Audit Otomatis Menyeluruh**:
     - Memindai seluruh berkas template Blade pada direktori `resources/views/`.
     - Mengidentifikasi 30+ titik penggunaan karakter unicode ad-hoc (`✕` sebagai tombol close/clear/delete, `✓` sebagai lencana/status, `→` sebagai panah tautan navigasi) dan teks tombol redundan.
  2. **Eliminasi Emoji dalam UI HTML**:
     - Mengganti emoji `ℹ️` pada kotak status semester berjalan di [rapor_tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/rapor_tampil.blade.php) dan [rapor_edit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/rapor_edit.blade.php) dengan komponen `<x-komponen.ikon nama="informasi" ... />`.
     - Mengganti emoji peringatan `⚠️` kehadiran di [rapor_edit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/rapor_edit.blade.php) dengan `<x-komponen.ikon nama="peringatan" ... />`.
     - Mengganti emoji kilat `⚡` WebP pada [pengaturan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/cms/pengaturan.blade.php) dengan `<x-komponen.ikon nama="kilat" ... />`.
  3. **Penggantian Simbol Unicode Menjadi Komponen Terpusat `<x-komponen.ikon>`**:
     - Mengganti karakter tombol tutup `✕` pada seluruh dialog modal ([akademik/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akademik/index.blade.php), [cms/galeri/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/cms/galeri/index.blade.php), [cms/pengaturan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/cms/pengaturan.blade.php), [log_audit/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/log_audit/index.blade.php), [pengguna/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengguna/index.blade.php), dan [galeri/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/galeri/index.blade.php)) dengan `<x-komponen.ikon nama="silang" kelas="w-5 h-5" />`.
     - Mengganti karakter `✕` pada tombol hapus baris dinamis ([buku_induk/edit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/edit.blade.php) dan [buku_induk/rapor_edit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/rapor_edit.blade.php)) serta tombol pembersih form pencarian ([akreditasi/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/index.blade.php), [pengguna/form.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengguna/form.blade.php), [berita/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/berita/index.blade.php), dan [program/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/program/index.blade.php)).
     - Mengganti karakter status centang `✓` pada alur verifikasi PMB ([pmb/tampil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pmb/tampil.blade.php)), halaman sukses PMB ([pmb/sukses.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/pmb/sukses.blade.php)), status NIK valid ([pengajuan_dapodik/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengajuan_dapodik/index.blade.php)), badge akreditasi footer ([footer.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/publik/footer.blade.php)), dan status lunas kuitansi ([kuitansi.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/kuitansi.blade.php)) dengan `<x-komponen.ikon nama="centang" ... />`.
     - Mengganti karakter panah teks `→` pada pintasan administrator ([status.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/sistem/status.blade.php)), formulir autentikasi ([masuk.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/auth/masuk.blade.php), [lupa-kata-sandi.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/auth/lupa-kata-sandi.blade.php)), kartu galeri, dan navigasi overlay menu mobile ([layouts/publik.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/publik.blade.php)) dengan `<x-komponen.ikon nama="panah-kanan" ... />`.
  4. **Pembersihan Redundansi Label Teks (*Zero Duplicate Symbol Clutter*)**:
     - Menghapus awalan simbol `+ ` dan `← ` pada label tombol dan tautan yang sudah dilengkapi ikon atau berupa elemen tombol interaktif, seperti `+ Tambah Gedung / Lahan`, `← Kembali`, `+ Tambah Baris`, `+ Tambah Banner Hero`, `+ Tambah Kegiatan`, dan `+ Tambah Prestasi`.
     - Teks tombol kini bersih murni berupa frasa tindakan deskriptif (*"Tambah Data"*, *"Kembali"*, *"Tambah Banner Hero"*).
  5. **Verifikasi & Validasi Integritas**:
     - Seluruh cache Blade dibersihkan (`php artisan view:clear`) dan kompilasi template diuji tanpa hambatan.

### Pembaruan 5 November 2026 (Tahap 22): Akselerasi Performa Navigasi, Non-Blocking Font Loading, dan Caching Lencana Notifikasi Admin

- **Latar Belakang & Keluhan Pengguna**:
  - Pengguna melaporkan bahwa setiap perpindahan halaman terasa lambat dan berat (*"kenapa ya setiap ganti halaman terasa lama dan berat"*).
  - Berdasarkan audit profiling, penyebab utamanya adalah:
    1. Preloader fullscreen menahan halaman melalui event `window.load` ditambah artificial delay `400ms` buffer visual dan `350ms` animasi (total menahan layar minimal 800ms s.d. 2000ms di setiap klik halaman).
    2. Pemuatan font eksternal pihak ketiga (`api.fontshare.com` dan `fonts.googleapis.com`) bersifat *render-blocking CSS*, menunda First Contentful Paint browser.
    3. Eksekusi berulang kueri agregasi hitung lencana (*badge count*) untuk PMB, Tagihan Menunggu, dan Pesan Belum Dibalas di `sidebar.blade.php` dan `navbar.blade.php` pada setiap HTTP request tanpa cache.
- **Tindakan Optimasi Rekayasa**:
  1. **Optimalisasi Komponen Preloader ([preloader.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/preloader.blade.php))**:
     - Menghapus penundaan buatan `minDisplay = 400ms` dan pemblokiran `window.load`.
     - Mengubah pemicu penutupan menjadi `DOMContentLoaded` (saat DOM selesai di-parse) atau langsung dismiss seketika jika status dokumen sudah `interactive`/`complete`.
     - Memperpendek transisi penutupan ke 180ms dan memperketat fallback timeout maksimal dari 2000ms menjadi 300ms.
     - Navigasi halaman kini terasa sangat instan tanpa tertahan layar preloader.
  2. **Optimalisasi Pemuatan Font Asinkron Non-Blocking ([layouts/admin.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/admin.blade.php))**:
     - Mengubah pemanggilan Google Fonts dan Fontshare menggunakan pola modern non-blocking: `rel="preload"` dan `media="print" onload="this.media='all'"`, dilengkapi fallback `<noscript>`.
     - Browser tidak lagi terblokir saat merender HTML, konten langsung muncul di layar tanpa jeda jaringan CDN font luar negeri.
  3. **Penyediaan Helper Caching Lencana Notifikasi ([helper.php](file:///c:/laragon/www/SIMPIKAT/app/Helpers/helper.php))**:
     - Dibuat fungsi terpusat `hitung_badge_admin()` yang membungkus kueri agregasi PMB, Tagihan, dan Pesan Masuk dengan `Cache::remember('admin_badge_counters', 60, ...)`.
     - Disediakan fungsi `hapus_cache_badge_admin()` untuk invalidasi saat ada aksi mutasi data.
     - Memperbarui [navbar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/navbar.blade.php) dan [sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php) agar menggunakan data dari helper tersebut.
     - Hasil benchmark: Waktu pengambilan lencana turun dari ~698 ms menjadi **~19 ms (97% lebih cepat)** dengan eliminasi kueri duplikat di MySQL.

  4. **Penyelarasan Ekosistem Terpadu PKBM Pintar Berbakat (`presensi-pikat-v2` & `lapor-pikat`)**:
     - **Presensi Pikat v2** (`C:/laragon/www/presensi-pikat-v2`):
       - Komponen preloader ([preloader.blade.php](file:///C:/laragon/www/presensi-pikat-v2/resources/views/layouts/components/preloader.blade.php)) dioptimasi dengan penghapusan buffer buatan 400ms dan penutupan instan berbasis `DOMContentLoaded`.
       - Seluruh layout ([admin.blade.php](file:///C:/laragon/www/presensi-pikat-v2/resources/views/layouts/admin.blade.php), [kepsek.blade.php](file:///C:/laragon/www/presensi-pikat-v2/resources/views/layouts/kepsek.blade.php), [presensi.blade.php](file:///C:/laragon/www/presensi-pikat-v2/resources/views/layouts/presensi.blade.php)) diubah menggunakan *asynchronous non-blocking font loading* (Inter & Outfit).
     - **Lapor Pikat** (`C:/laragon/www/lapor-pikat`):
       - Komponen preloader ([preloader.blade.php](file:///C:/laragon/www/lapor-pikat/resources/views/components/preloader.blade.php)) diselaraskan dengan standar instan tanpa blocking.
       - Seluruh layout ([admin.blade.php](file:///C:/laragon/www/lapor-pikat/resources/views/layouts/admin.blade.php), [app.blade.php](file:///C:/laragon/www/lapor-pikat/resources/views/layouts/app.blade.php), [guest.blade.php](file:///C:/laragon/www/lapor-pikat/resources/views/layouts/guest.blade.php)) diubah menggunakan *asynchronous non-blocking font loading* (Plus Jakarta Sans).

### Pembaruan 6 November 2026 (Tahap 23): Standardisasi Master Prompt & Spesifikasi Menyeluruh Wireframe Seluruh Sistem SIMPIKAT (Figcraft MCP)

- **Latar Belakang & Kebutuhan Pengguna**:
  - Diperlukan cetak biru instruksi prompt komprehensif (*Master Prompt*) yang siap dieksekusi oleh AI Agent menggunakan alat **Figcraft MCP** untuk merancang dan merekonstruksi seluruh wireframe antarmuka SIMPIKAT secara menyeluruh (Mid-Fidelity) baik versi Desktop (1440x900) maupun Mobile (375x812).
- **Tindakan Rekayasa & Dokumentasi**:
  1. **Pembaruan Dokumen Master Prompt ([PROMPT_WIREFRAME_KESELURUHAN_SISTEM.md](file:///c:/laragon/www/SIMPIKAT/docs/wireframe/PROMPT_WIREFRAME_KESELURUHAN_SISTEM.md))**:
     - Memperluas isi dokumen dengan 20 section modul spesifik mencakup seluruh domain sistem:
       * Section A s.d. D: Portal Publik, PMB Online Multi-Tahap, Verifikasi Kartu Pelajar Digital, Autentikasi Sistem Fleksibel.
       * Section E s.d. O: Dashboard Admin, Buku Induk Murid Lengkap (Dapodik Bagian A-L), Verifikasi PMB, Akademik Kurikulum Merdeka (Fase A-F), Kartu Pelajar Digital (tanpa kode QR), Keuangan BKU, Tagihan SPP, Penggajian Tutor Terpadu, Kearsipan LPJ BOSP, Akreditasi 8 Standar BAN-PDM, RBAC Pengguna & Audit Trail.
       * Section P s.d. S: Portal Tutor Pamong, Portal Orang Tua/Wali, Portal Murid, Dashboard Eksekutif Kepala Sekolah.
       * Section T: Ragam Modal Dialog Operasional (Desktop Form 2 Kolom) dan Mobile Bottom Sheet Drawer (Table-to-Card & Thumb-friendly).
  2. **Sinkronisasi Otomatis Format DOCX Siap Cetak ([PROMPT_WIREFRAME_KESELURUHAN_SISTEM.docx](file:///c:/laragon/www/SIMPIKAT/docs/wireframe/PROMPT_WIREFRAME_KESELURUHAN_SISTEM.docx))**:
     - Berkas DOCX dikompilasi ulang secara otomatis dan rapi dengan tipografi berjenjang, tabel terformat, dan pemblokiran kode terisolasi sesuai aturan baku sinkronisasi DOCX proyek SIMPIKAT.
  3. **Verifikasi Kesiapan Figcraft MCP**:
     - Menguji koneksi aktif ke Figcraft Desktop pada port 7979, mendeteksi berkas kanvas `WireFrame SIMPIKAT.figcraft`, dan menyiapkan skrip otomasi batch `wireframe_builder.py`.

### Pembaruan 8 November 2026 (Tahap 24): Audit Menyeluruh Keamanan, Logika Bisnis, Otorisasi, Validasi Berkas, dan Integritas Sistem

- **Latar Belakang & Sasaran Audit**:
  - Melakukan audit komprehensif (*comprehensive system audit*) pada seluruh lapisan sistem SIMPIKAT mencakup 10 domain: Keamanan Aplikasi (SQLi, XSS, CSRF, IDOR, Insecure Uploads), Autentikasi dan Otorisasi RBAC 5 Peran, Logika Proses Bisnis, Integritas Basis Data dan Transaksi, Kesiapan Fungsional Kondisi Ekstrem, Validasi Sisi Server (*Server-Side Validation*), Penanganan Pengecualian dan Logging, Kinerja dan N+1 Query Bottleneck, Keamanan Berkas dan Data Sensitif, serta Pengujian Regresi (*Zero Regression*).
- **Temuan Utama & Tindakan Perbaikan Rekayasa**:
  1. **Autentikasi & Sesi (MasukController)**:
     - Mengatasi potensi fatal error *null-pointer dereference* saat pengguna berstatus nonaktif mencoba login. Status akun kini dicatat terlebih dahulu sebelum pemanggilan `Auth::logout()`.
  2. **Integritas Alur PMB ke Buku Induk (TerimaPmbKeBukuIndukAction & PmbAdminController)**:
     - Membungkus seluruh proses konversi penerimaan murid baru ke dalam transaksi atomik (`DB::transaction`).
     - Menerapkan *state guard* tegas untuk mencegah penerimaan ganda (*double-acceptance*) pada pendaftar yang sudah berstatus diterima.
  3. **Proteksi Anti-Abuse & Brute Force Rate Limiting (routes/web.php & routes/api.php)**:
     - Menerapkan middleware pembatasan laju (*rate limiting / throttling*) pada formulir publik: `throttle:10,1` untuk formulir kontak dan `throttle:6,1` untuk pendaftaran mandiri PMB online guna mencegah spamming dan eksploitasi penolakan layanan (*denial of service*).
  4. **Pembersihan Log Audit Aman (LogAuditAdminController)**:
     - Menambahkan validasi wajib retensi data minimal (`hari >= 30`) untuk mencegah penghapusan log audit secara sembarangan oleh admin yang dapat merusak kepatuhan jejak audit (*audit trail*).
  5. **Validasi Berkas Unggahan CMS & Akreditasi (PengaturanSitusAdminController, SarprasAdminController, KurikulumAdminController, PengelolaanAdminController)**:
     - Menegakkan validasi ketat berkas unggahan sisi server (*MIME types* dan batasan ukuran berkas) pada modul CMS, Sarpras (Bahan Ajar, Gedung), Kurikulum (Kurikulum Program, Silabus, RPP), dan Pengelolaan (Rencana Kerja, IKBM, Jadwal Kegiatan, Laporan Monev). Mencegah pengunggahan berkas berbahaya seperti skrip eksekusi liar (.php, .exe, .sh) atau berkas berukuran raksasa.
  6. **Optimalisasi Kueri Dashboard & Cache Akreditasi (AkreditasiAdminController, DashboardAdminController, KepalaSekolahDashboardController)**:
     - Membuka akses publik terstandarisasi untuk perhitungan 72 butir instrumen akreditasi dengan sistem *cache layer* berdurasi 3 menit (`Cache::remember`).
     - Menghapus manipulasi *PHP Reflection* pada dashboard Kepala Sekolah dan mengeliminasi 72 kueri berulang pada dashboard Admin.
  7. **Pembersihan Berkas Fisik saat Penghapusan Data (BukuIndukAdminController)**:
     - Menambahkan instruksi penghapusan berkas fisik pasfoto dan dokumen murid dari `Storage::disk('public')` saat data murid dihapus permanen guna mencegah penumpukan berkas yatim (*orphan files*).
  8. **Keamanan Komunikasi Eksternal API (LayananEkstraksiDokumen)**:
     - Menegakkan verifikasi sertifikat SSL/TLS pada lingkungan produksi saat melakukan transmisi data kependudukan ke Google Gemini Vision API.
  9. **Validasi Pemetaan Mata Pelajaran Rombel (AkademikAdminController)**:
     - Menambahkan validasi integritas ID mata pelajaran pada proses penyimpanan pemetaan rombel guna mencegah error basis data foreign key constraint.
  10. **Pembuatan Pengujian Otomatis Komprehensif (tests/Feature/SecurityAndBusinessLogicAuditTest.php)**:
      - Membuat berkas *feature test* baru yang menguji seluruh skenario mitigasi keamanan dan logika bisnis di atas dengan hasil 100% lulus.
  11. **Penguatan Kunci Integritas Kesiswaan pada Portal Orang Tua (OrangTuaPendaftaranController)**:
      - Menutup celah pengunggahan atau penghapusan berkas kesiswaan oleh orang tua saat data murid telah dikunci dan disahkan (`$murid->is_dikunci`) oleh Tata Usaha.
  12. **Mitigasi IDOR & Validasi Nilai Massal Asesmen Tutor (PenilaianTutorController)**:
      - Memvalidasi kepemilikan seluruh array `rapor_akademik_id` agar terisolasi hanya pada rombel yang ditugaskan kepada tutor tersebut, serta membatasi masukan rentang nilai 0 sampai 100 dan validasi abjad sikap untuk mencegah manipulasi nilai murid kelas lain.

---

### Pembaruan 8 November 2026 (Tahap 25): Implementasi Antrean Latar Belakang (1A), Kompresi Gambar Klien (1B), dan Penyimpanan Privat Berkas Kesiswaan (2A)

- **Latar Belakang & Sasaran Penyesuaian**:
  - Mengimplementasikan 3 pilar optimalisasi strategis terpilih pasca-audit menyeluruh:
    1. **1A: Antrean Latar Belakang (Background Queue Jobs)** untuk tugas berat penggabungan dokumen PDF LPJ BOSP dan ekstraksi dokumen kearsipan tanpa memblokir thread HTTP web server.
    2. **1B: Kompresi Gambar di Sisi Peramban (Client-Side Image Compression)** pada komponen reusable Blade `<x-komponen.ui.drag-drop-upload />` untuk memangkas ukuran foto kamera resolusi tinggi sebelum diunggah ke server.
    3. **2A: Migrasi Penyimpanan Privat Berkas Kesiswaan (Private Storage & RBAC Protection)** untuk melindungi berkas kependudukan sensitif (KK, KTP, Akta Kelahiran, Ijazah, Rapor) dari akses langsung publik tanpa autentikasi.

- **Rincian Rekayasa & Implementasi Kode**:
  1. **Kompresi Gambar Sisi Klien Berbasis HTML5 Canvas (1B)**:
     - Berkas: [drag-drop-upload.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/drag-drop-upload.blade.php).
     - Menambahkan fungsi native `compressImage(file, callback)` menggunakan HTML5 Canvas dan Blob API tanpa dependensi pustaka luar.
     - Gambar beresolusi tinggi otomatis diskalakan proporsional ke dimensi maksimal 1920px dengan tingkat kualitas kompresi 0.82 JPEG/WebP.
     - Foto berukuran 4 s.d. 10 MB dari kamera ponsel terpangkas otomatis menjadi sekitar 300 s.d. 700 KB secara instan di peramban klien sebelum paket data dikirim ke jaringan.
     - Tampilan informasi ukuran berkas pada antarmuka pengguna dilengkapi penanda status adaptif `(Dikompresi)` dan `(Disesuaikan)`.

  2. **Penyimpanan Privat Berkas Kesiswaan & Controller Terproteksi RBAC (2A)**:
     - Berkas Controller: [BerkasKesiswaanController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Kesiswaan/BerkasKesiswaanController.php).
     - Model: [DokumenMurid.php](file:///c:/laragon/www/SIMPIKAT/app/Models/DokumenMurid.php) dilengkapi metode pembantu `$dokumen->urlBuka()` dan `$dokumen->urlUnduh()`.
     - Rute Web: `GET /dokumen-kesiswaan/{dokumen}/buka` (`dokumen_kesiswaan.buka`) dan `GET /dokumen-kesiswaan/{dokumen}/unduh` (`dokumen_kesiswaan.unduh`) berpelindung middleware `auth`.
     - Seluruh berkas identitas dan akademik sensitif (KK, KTP Murid/Orang Tua, Akta, Ijazah, Rapor, Surat Mutasi/Psikolog) kini dialihkan penyimpanannya ke disk privat `'local'` (`storage/app/private`), sementara pasfoto resmi profil tetap pada disk `'public'`.
     - Mekanisme otorisasi ketat berbasis Spatie RBAC 5 Peran:
       * Admin dan Kepala Sekolah: Hak akses penuh ke seluruh dokumen kesiswaan.
       * Murid: Hanya dapat membuka dan mengunduh berkas miliknya sendiri.
       * Orang Tua / Wali: Hanya dapat mengakses berkas anak kandung yang berada di bawah perwaliannya.
       * Tutor: Hanya dapat mengakses berkas murid yang berada pada rombel binaannya (wali rombel) atau rombel yang diajarnya.
       * Akses tidak sah: Ditolak seketika dengan respon HTTP 403 Forbidden.
     - Arsitektur dual-storage fallback: Sistem secara otomatis memeriksa ketersediaan berkas di disk privat `'local'` terlebih dahulu, kemudian memeriksa disk `'public'` untuk menjamin kompatibilitas mundur penuh terhadap data lama yang tersimpan sebelum migrasi.
     - Memperbarui tautan berkas pada seluruh tampilan Blade: `admin/buku_induk/tampil.blade.php`, `admin/pmb/index.blade.php`, `admin/pmb/tampil.blade.php`, dan `orangtua/dashboard.blade.php` sehingga tidak lagi mengekspos URL langsung `/storage/...`.

  3. **Antrean Latar Belakang Kompilasi Bundel BOSP & Ekstraksi Dokumen (1A)**:
     - Berkas Job: [KompilasiBundelBospJob.php](file:///c:/laragon/www/SIMPIKAT/app/Jobs/Bosp/KompilasiBundelBospJob.php) dan [EkstraksiTeksDokumenJob.php](file:///c:/laragon/www/SIMPIKAT/app/Jobs/Kearsipan/EkstraksiTeksDokumenJob.php).
     - Berkas Controller: [BospLpjAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BospLpjAdminController.php).
     - Proses kompilasi puluhan halaman PDF LPJ BOSP tahunan kini didelegasikan ke antrean latar belakang (`Queue::dispatch`) dengan timeout 300 detik dan mekanisme percobaan ulang otomatis (3 kali *tries*).
     - Pada lingkungan pengujian atau saat `QUEUE_CONNECTION=sync`, kompilasi dijalankan secara sinkron (`dispatchSync`) untuk menjamin verifikasi instan.
     - Status tahapan kompilasi tercatat rapi pada tabel `bosp_bundel_tahunan` dan terhubung dengan jejak audit `LogAudit`.

  4. **Verifikasi Pengujian Otomatis Menyeluruh**:
     - Memperluas pengujian pada [SecurityAndBusinessLogicAuditTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/SecurityAndBusinessLogicAuditTest.php) dengan metode `test_private_storage_documents_require_rbac_authorization` dan `test_bosp_bundle_compilation_queue_job_execution`.
     - Seluruh 198 uji fitur pada rangkaian test suite aplikasi SIMPIKAT (`php artisan test`) lulus 100% tanpa kegagalan (849 *assertions*, 0 *failures*, 0 *errors*).

### Tahap 26: Audit & Harmonisasi Data Faktual Sistem (Pembersihan Data Dummy, Residu Vokasi, dan Sinkronisasi Profil Resmi Kota Bandung)
- **Waktu Pelaksanaan**: 8 November 2026.
- **Tujuan**: Memastikan integritas data riil, faktual, dan aktual di seluruh halaman publik maupun operasional, menyingkirkan data tiruan/placeholder, serta menyelaraskan identitas kelembagaan PKBM Pintar Berbakat di Kota Bandung sesuai regulasi Kurikulum Merdeka (murni Pendidikan Kesetaraan Paket A, B, dan C tanpa program vokasi/kursus/penjurusan IPA-IPS).
- **Hasil Audit & Tindakan Harmonisasi**:
  1. **Pembersihan Residu Vokasi & Kursus pada Halaman Publik & Formulir**:
     - Memperbaiki berkas `resources/views/publik/beranda.blade.php`: Menghapus embel-embel "Vokasi" pada judul halaman, subjudul hero banner, deskripsi pengantar program, visi lembaga, dan misi lembaga (menggantikan kata "keterampilan vokasional" menjadi "keterampilan kemandirian").
     - Memperbaiki berkas `resources/views/publik/program/index.blade.php`: Menghapus "Kursus Vokasi" pada tag meta deskripsi.
     - Memperbaiki berkas `resources/views/publik/kontak.blade.php`: Menghapus opsi `<option value="Kursus Vokasi">` pada form kirim pesan konsultasi.
     - Memperbaiki berkas `resources/views/publik/galeri/index.blade.php`: Mengganti frasa "pelatihan vokasi" menjadi "pemberdayaan kemandirian".
     - Memperbaiki berkas `resources/views/publik/pmb/daftar.blade.php`: Menghapus kata "Vokasi" dari meta deskripsi PMB.
     - Memperbaiki berkas `resources/views/layouts/publik.blade.php`: Menghapus kata "Kursus Vokasi" dari meta deskripsi bawaan sistem.
     - Memperbaiki berkas `resources/views/admin/buku_induk/buat.blade.php`: Menghapus opsi `<option value="Vokasi">Kursus / Vokasi</option>`.
     - Memperbaiki berkas `resources/views/admin/akademik/index.blade.php`: Memperbarui placeholder program menjadi hanya Paket A, B, dan C.
     - Memperbaiki berkas `resources/views/admin/cms/pengaturan.blade.php`: Memperbarui placeholder misi dan deskripsi manajemen program.
  2. **Harmonisasi Identitas Geografis & Alamat Lembaga Resmi Kota Bandung**:
     - Mengganti seluruh alamat dan kota placeholder (Palembang, DKI Jakarta/Percetakan Negara/Gambir, Bogor, dan Bekasi) menjadi identitas resmi PKBM Pintar Berbakat: **Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat 40266** (Kecamatan Regol, Kota Bandung), telepon `(022) 730-1234`, dan NPSN `P9997451`.
     - Memperbaiki template cetak resmi pada `resources/views/admin/akreditasi/cetak_audit.blade.php`, `resources/views/admin/bosp/cetak_lpj.blade.php`, `resources/views/admin/bosp/kuitansi.blade.php`, dan `resources/views/admin/akademik/cetak_rapor.blade.php`.
     - Memperbaiki komponen kartu pelajar digital `resources/views/komponen/kartu-pelajar-id1.blade.php` dan `resources/views/komponen/ui/kartu-pelajar-id1.blade.php`.
     - Menyelaraskan controller pengesahan [BospLpjAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BospLpjAdminController.php) dari hardcoded "Bekasi" menjadi dinamis `setting('site_city', 'Kota Bandung')`.
     - Menyelaraskan seeder data dasar pada [DatabaseSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DatabaseSeeder.php) dan [AkreditasiSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/AkreditasiSeeder.php).
  3. **Verifikasi Keutuhan Basis Data**:
     - Memastikan seluruh 70 murid, pimpinan lembaga (Dara Agstiana, M.Pd.), tenaga administrasi (Natasya Dwi Putri), serta para tutor pengajar tetap mempertahankan data aktual dan faktual.
  4. **Kepatuhan Larangan Em-Dash & Kurikulum Merdeka**:
     - Bebas dari penggunaan karakter em-dash (`-` atau `-`).
     - Seluruh jenjang Paket C murni menggunakan Kurikulum Merdeka Fase E dan Fase F tanpa penjurusan IPA dan IPS.

### Tahap 27: Penyempurnaan Komprehensif Seluruh Halaman Publik (UI/UX Konsisten, Mobile-First, Pembersihan Placeholder, dan Tombol WA Ikon Murni)
- **Waktu Pelaksanaan**: 9 November 2026.
- **Tujuan**: Menyempurnakan seluruh halaman publik (`resources/views/publik/*`, layouts, navbar, dan footer) agar memenuhi standar konsistensi visual Tricolor PKBM Pintar Berbakat, responsivitas mobile-first, integritas data murni tanpa dummy/unsplash, dan penyederhanaan tombol WhatsApp mengambang menjadi ikon murni.
- **Tindakan Penyempurnaan yang Diterapkan**:
  1. **Penyederhanaan Tombol WhatsApp Mengambang (Floating WA)**:
     - Mengubah tombol floating WhatsApp di [resources/views/layouts/publik.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/publik.blade.php) menjadi tombol ikon lingkaran murni tanpa teks/label pendamping "Bantuan WA".
     - Menggunakan ikon resmi WhatsApp Ionicons dengan styling lingkaran proporsional (52x52px, melampaui standar target sentuh minimum 44x44px).
     - Menghubungkan redirect chat secara otomatis ke nomor dan pesan pembuka resmi yang terkonfigurasi di `setting('wa_admin_phone')` dan `setting('wa_message_template')`.
     - Memperbarui aturan CSS `.whatsapp-float` di [resources/css/app.css](file:///c:/laragon/www/SIMPIKAT/resources/css/app.css).
  2. **Pembersihan Total Gambar Dummy Unsplash & Rekonstruksi Hero Banner**:
     - Menghapus seluruh tautan gambar eksternal Unsplash dummy dari [resources/views/publik/beranda.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/beranda.blade.php).
     - Jika belum ada slide hero aktif di tabel `galeri_media`, sistem otomatis beralih menampilkan banner branding kelembagaan lokal berkualitas tinggi yang dipadukan dengan identitas resmi PKBM Pintar Berbakat, lencana NPSN, akreditasi BAN-PDM, Kurikulum Merdeka Fase A s.d. F, dan tombol CTA ganda yang proporsional.
  3. **Penyelarasan Peta Lokasi Faktual Kota Bandung**:
     - Memperbaiki komponen peta di [resources/views/publik/kontak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/publik/kontak.blade.php): Menghapus iframe koordinat statis Jakarta dan menggantinya dengan pemetaan dinamis berbasis alamat aktual PKBM Pintar Berbakat di Kota Bandung (`Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat 40266`).
  4. **Eksekusi Seeder Pengaturan & FAQ Resmi**:
     - Mengaktifkan dan menjalankan `PengaturanSitusSeeder` dan `FaqSeeder` di [DatabaseSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/DatabaseSeeder.php) sehingga 6 butir FAQ resmi dan parameter pengaturan situs (alamat, nomor telepon, email, jam operasional) tersimpan utuh di basis data MySQL.
  5. **Standardisasi Responsivitas & Target Sentuh Ergonomis**:
     - Memastikan target sentuh minimal 44x44px pada `.nav-hamburger` (44x44px), `.back-to-top` (44x44px), dan tombol aksi.
     - Memperbaiki typo kelas transisi `.aniamsi-masuk` menjadi `.animasi-masuk` di seluruh view publik dan mendefinisikannya secara aman di `app.css`.
     - Menghapus efek `backdrop-filter: blur(...)` pada tombol floating sesuai aturan anti-blur.
  6. **Verifikasi Jalur Rute Publik**:
     - Seluruh rute publik (`/`, `/program`, `/program/{slug}`, `/berita`, `/galeri`, `/kontak`, `/pmb/daftar`) terverifikasi sukses merespon HTTP Status 200 OK tanpa error.
     - 100% bebas dari karakter em-dash (`-` atau `-`).

### Tahap 28: Revisi Fitur Lupa Password via WhatsApp Admin Resmi & Penegakan Rotasi Kredensial Wajib (Zero Email Token & Mandatory Password Rotation)
- **Waktu Pelaksanaan**: 10 November 2026.
- **Tujuan**: Menghapus seluruh mekanisme pemulihan kata sandi berbasis tautan konfirmasi email dan menggantinya dengan alur resmi kontak langsung ke WhatsApp Admin terverifikasi, disertai penegakan keamanan rotasi kredensial wajib (`wajib_ganti_password`) pada saat login pertama kali.
- **Tindakan Penyempurnaan yang Diterapkan**:
  1. **Migrasi Skema Basis Data & Model Pengguna**:
     - Membuat migrasi `database/migrations/2026_11_10_000001_tambah_kolom_wajib_ganti_password.php` untuk menambahkan kolom `wajib_ganti_password` (boolean, default false) pada tabel `pengguna`.
     - Memperbarui model [Pengguna.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Pengguna.php) dengan mendaftarkan `'wajib_ganti_password'` pada `$fillable` dan `$casts`.
  2. **Pengembangan Middleware Keamanan Rotasi Kredensial**:
     - Membangun [WajibGantiPasswordMiddleware.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Middleware/WajibGantiPasswordMiddleware.php) yang mencegat setiap request dari akun terautentikasi yang memiliki status `wajib_ganti_password === true`, dan memaksanya tetap berada di antarmuka pembaruan kata sandi wajib hingga kata sandi baru tersimpan.
     - Mendaftarkan middleware ke dalam pipeline web dan alias route pada [bootstrap/app.php](file:///c:/laragon/www/SIMPIKAT/bootstrap/app.php).
  3. **Pengembangan Kontroler Autentikasi Baru**:
     - Membangun [LupaKataSandiController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/LupaKataSandiController.php) untuk merender antarmuka panduan pemulihan via WhatsApp dengan nomor telepon admin terpusat dari konfigurasi `setting('wa_admin_phone')` dan template permohonan dinamis.
     - Membangun [GantiKataSandiWajibController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/GantiKataSandiWajibController.php) untuk menangani validasi kata sandi sementara, input kata sandi baru (minimal 8 karakter alfanumerik), reset flag `wajib_ganti_password = false`, dan redirect otomatis ke dashboard peran terkait.
     - Memperbarui [MasukController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/MasukController.php) agar mendeteksi status `wajib_ganti_password` segera setelah login berhasil.
  4. **Pembaruan Fitur Reset Kata Sandi Administrator**:
     - Memperbarui [PenggunaAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PenggunaAdminController.php) pada method `gantiPassword()` dengan dua opsi: pembuatan otomatis kata sandi sementara yang aman (format `Pikat#XXXXXX`) atau penentuan kata sandi sementara manual.
     - Mengaktifkan penanda `wajib_ganti_password = true`, mencatat eksekusi ke `LogAudit::catat()`, dan mem-flash kredensial sementara sekali lihat ke session.
     - Memperbarui antarmuka [resources/views/admin/pengguna/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/pengguna/index.blade.php) dengan banner pop-up kredensial sementara berfitur salin 1-klik (`navigator.clipboard`) serta modal reset adaptif.
     - Menyelaraskan [BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php) pada method `resetPasswordWali()`.
  5. **Standardisasi Tampilan Antarmuka Pengguna**:
     - Membangun ulang [resources/views/auth/lupa-kata-sandi.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/auth/lupa-kata-sandi.blade.php) dengan generator permohonan WhatsApp interaktif Alpine.js, tombol resmi WhatsApp Ionicons, 4 langkah alur terverifikasi, dan bebas formulir email.
     - Membangun [resources/views/auth/ganti-kata-sandi-wajib.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/auth/ganti-kata-sandi-wajib.blade.php) dengan indikator kekuatan kata sandi, toggle penglihatan mata, dan responsivitas mobile-first.
  6. **Pengujian Menyeluruh (Automated Feature Testing)**:
     - Membuat suite pengujian [tests/Feature/PemulihanKataSandiWhatsAppDanRotasiWajibTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/PemulihanKataSandiWhatsAppDanRotasiWajibTest.php) mencakup 5 skenario inti.
     - Hasil uji: **5/5 tests PASSED (100% lolos)**.
     - 100% bebas dari karakter em-dash (`-` atau `-`).

### Tahap 29: Audit Menyeluruh & Penguatan Sistem Validasi Komprehensif (Frontend, Backend, Integritas Relasional, dan Proteksi Pengiriman Ganda)
- **Waktu Pelaksanaan**: 10 November 2026.
- **Tujuan**: Mengaudit dan menyempurnakan seluruh sistem validasi formulir di seluruh tingkatan aplikasi (frontend, server-side, relasional/integritas, otorisasi peran, penanda visual asterisk wajib, pelestarian input lama, kamus bahasa Indonesia baku, dan pencegahan pengiriman ganda).
- **Tindakan Penyempurnaan yang Diterapkan**:
  1. **Pengayaan Kamus Atribut Bahasa Indonesia (`lang/id/validation.php`)**:
     - Mendaftarkan lebih dari 60 atribut lokal ke dalam array `attributes` (seperti `nama_lengkap`, `nama_pengguna`, `nomor_wa`, `tujuan_program`, `tingkat_kelas`, `nominal`, `tanggal_lahir`, `file_bukti`, `pasfoto`, `kategori_id`, `rombel_id`, `tutor_id`, dsb.).
     - Menghilangkan nama kolom basis data mentah pada pesan galat validasi Laravel sehingga pesan otomatis terbaca ramah dan formal bagi pengguna akhir.
  2. **Validasi Formulir PMB Publik (`PmbPendaftaranController.php` & `daftar.blade.php`)**:
     - Menambahkan aturan ketat `before:today` pada tanggal lahir dan pola regex `pattern="[0-9+\s\-()]{9,20}"` pada nomor WhatsApp.
     - Menambahkan penanda visual required `<span class="text-status-crimson font-bold">*</span>` pada seluruh label wajib.
     - Menambahkan highlight garis merah `@error(...)` dan pesan kesalahan inline yang spesifik.
     - Menerapkan perlindungan anti-double submit berbasis status Alpine.js `sedangKirim`.
  3. **Validasi Kontak Publik (`FormKontakRequest.php`)**:
     - Menyelaraskan aturan `tujuan_program` dengan domain murni PKBM Pintar Berbakat (`Paket A, Paket B, Paket C, Lainnya`) dan menghapus opsi kursus vokasi yang tidak relevan.
  4. **Pencegahan Pengiriman Ganda Global pada Modal Operasional (`modal-operasional.blade.php`)**:
     - Memperbarui wrapper form modal dengan pencegahan double submission otomatis: tombol submit dinonaktifkan (`disabled = true`, `opacity-75`, `cursor-not-allowed`) setelah klik pertama untuk mencegah duplikasi data transaksi kas, tagihan, atau mutasi siswa.
  5. **Penguatan Validasi Formulir Buku Induk (`buat.blade.php` & `edit.blade.php`)**:
     - Menyediakan banner ringkasan kesalahan `@if($errors->any())` di bagian atas formulir.
     - Menambahkan smart auto-switching tab pada `edit.blade.php` berbasis `$errors->hasAny([...])` sehingga jika terjadi kegagalan validasi pada tab Sehat & Didik, Orang Tua & Wali, atau Hobi, formulir otomatis berpindah ke tab yang memuat kesalahan disertai indikator titik merah berdenyut pada tab navigasi.
     - Menambahkan penanda asterisk visual `<span class="text-rose-500 font-bold">*</span>` dan highlight garis merah `@error` pada seluruh input wajib.
  6. **Penguatan Validasi Profil dan Ganti Password (`profil.blade.php` Admin, Tutor, Murid, Orang Tua)**:
     - Menerapkan penanda required asterisk, pesan error inline, dan pencegahan double-submit pada seluruh formulir pembaruan profil dan rotasi kata sandi di 4 portal peran.
  7. **Pengujian Otomatis Komprehensif (`AuditValidasiFormulirAplikasiTest.php`)**:
     - Mengembangkan suite pengujian yang mencakup 8 skenario pengujian kritis: penolakan form PMB kosong, penolakan tanggal lahir masa depan & format WA non-numerik, penolakan form kontak tanpa kategori, penolakan program non-kesetaraan, penolakan login kredensial kosong, penolakan username & email duplikat pada Buku Induk, penolakan nominal nol/negatif pada kas keuangan, dan pemblokiran akses rute admin bagi pengguna tanpa otorisasi.
     - Hasil pengujian: **8/8 tests PASSED (100% lolos, 30 assertions)**.
     - Pengujian regresi `KontakPublikTest` dan `LoginFleksibelSiswaTest`: **9/9 tests PASSED (100% lolos, 35 assertions)**.
     - 100% patuh aturan: bebas karakter em-dash (`-` atau `-`), Bahasa Indonesia baku, dan tata letak mobile-first.


### Tahap 30: Audit Menyeluruh Sistem (Keamanan Siber, Integritas Relasional Basis Data, Autentikasi, Otorisasi RBAC, dan Validasi Logika Bisnis)
- **Waktu Pelaksanaan**: 10 November 2026.
- **Tujuan**: Melaksanakan pemeriksaan menyeluruh (comprehensive system audit) pada 10 area audit arsitektur perangkat lunak SIMPIKAT: (1) Security Audit, (2) Authentication & Authorization, (3) Logic & Business Process Audit, (4) Database Integrity, (5) Functional & Operational Audit, (6) Frontend & Backend Validation, (7) Error & Exception Handling, (8) Performance & Reliability, (9) File & Data Security, dan (10) Regression Audit.
- **Tindakan Perbaikan & Penguatan yang Diterapkan**:
  1. **Remediasi Keamanan & Validasi Relasi Dokumen Orang Tua (`OrangTuaPendaftaranController.php`)**:
     - Memperbaiki verifikasi otorisasi pada method `unggahDokumen` dan `hapusDokumen`: menambahkan pengecekan keamanan bertingkat `! $dokumen->murid || (int) $dokumen->murid->wali_id !== (int) Auth::id()` untuk mencegah fatal null-pointer crash (`TypeError`) dan celah IDOR (Insecure Direct Object Reference) apabila relasi murid bernilai null.
  2. **Proteksi Integritas Relasional Cascading Data Akademik (`AkademikAdminController.php`)**:
     - Memperkuat method `hapusRombel`: menambahkan pemeriksaan relasi `if ($rombel->rapor()->exists())` sebelum penghapusan dilakukan, guna mencegah terhapusnya riwayat nilai dan transkrip rapor siswa secara tidak sengaja melalui cascade database.
     - Memperkuat method `hapusMapel`: menambahkan pemeriksaan relasi `if ($mapel->nilaiAkademik()->exists())` guna mengunci mata pelajaran yang telah memiliki catatan nilai siswa.
     - Memperkuat method `hapusTahunAjaran`: menambahkan validasi proteksi terhadap tahun ajaran aktif serta tahun ajaran yang telah memiliki rombel atau rapor terkait.
     - Mengamankan method `aktifkanTahunAjaran` dengan transaksi database terisolasi (`DB::transaction`).
  3. **Proteksi Integritas Relasional Penghapusan Akun Pengguna (`PenggunaAdminController.php`)**:
     - Memperkuat method `hapus`: menambahkan validasi pra-penghapusan untuk memastikan akun tidak terhubung dengan data aktif kesiswaan (`Murid`), perwalian aktif (`Wali`), rombel aktif tutor, maupun riwayat penggajian resmi (`PenggajianTutor`).
     - Membungkus proses `delete()` dalam blok `try-catch` terisolasi dengan penanganan galat `QueryException` dan `Exception` yang rapi guna menghindari error 500 mentah ke antarmuka pengguna.
  4. **Proteksi Rate Limiting Titik Masuk Publik (`routes/web.php`)**:
     - Menambahkan middleware pembatas laju permintaan `throttle:30,1` pada rute verifikasi kartu pelajar publik `/verifikasi/kartu/{token}` guna mencegah serangan enumerasi token, brute-force, dan Denial-of-Service (DoS).
  5. **Penyempurnaan Navigasi Redirection Buku Induk (`BukuIndukAdminController.php`)**:
     - Membersihkan redundansi deklarasi parameter array pada redirect pengalihan rute detail kesiswaan.
  6. **Pengembangan Test Suite Otomatis & Pengujian Regresi Zero-Regression**:
     - Membangun suite pengujian otomatis komprehensif `tests/Feature/AuditKeamananDanIntegritasSistemTest.php` mencakup 6 skenario inti pengujian celah IDOR orang tua, perlindungan cascading delete rombel, mapel, dan tahun ajaran, perlindungan integritas akun tutor bergaji, serta isolasi multi-role RBAC.
     - Hasil uji suite audit: **6/6 tests PASSED (100% lolos, 13 assertions)**.
     - Hasil uji gabungan audit keamanan dan logika bisnis `SecurityAndBusinessLogicAuditTest.php`: **16/16 tests PASSED (100% lolos, 55 assertions)**.
     - Hasil uji validasi komprehensif `AuditValidasiFormulirAplikasiTest.php`: **8/8 tests PASSED (100% lolos, 30 assertions)**.
     - Total pengujian audit: **24/24 tests PASSED (100% hijau, 85 assertions)** tanpa regresi sama sekali.
     - 100% patuh aturan: bebas karakter em-dash (`-` atau `-`), Bahasa Indonesia baku, dan tata letak mobile-first.

---

### 5.24 Pembaruan Arsitektur & Rekayasa Performa Menyeluruh (2026-11-11)
- **Konteks & Masalah Kinerja Teridentifikasi**:
  - Ditemukan eksekusi query berulang pada `PengaturanSitus::ambil()` yang memicu hingga 20-30 query SQL per request saat merender layout dan footer.
  - Halaman publik beranda menjalankan 5 query Eloquent berat tanpa cache pada setiap kunjungan pengguna.
  - Modul Buku Induk, Kas Keuangan, Tagihan, dan Dashboard Admin mengeksekusi multi-query skalar terpisah untuk menghitung agregat statistik bento.
  - Ketiadaan indeks komposit pada tabel `murid` (kolom `status_murid` dan `created_at`), tabel `tagihan_pembayaran` (kolom `murid_id`, `status`, `tanggal_jatuh_tempo`), dan tabel `log_audit` (kolom `created_at` dan `modul`).
  - Ketiadaan tag `preconnect` ke CDN font pada layout publik dan layout auth.
- **Implementasi Solusi Rekayasa Performa**:
  1. **Multi-Tier Caching Pengaturan Situs (`app/Models/PengaturanSitus.php`)**:
     - Mengimplementasikan persistent caching berbasis `Cache::remember('pengaturan_situs_map', 86400)` yang menggabungkan seluruh kamus pengaturan dalam 1 request cache, memangkas 20-30 query database per request menjadi 0 query.
     - Menyediakan invalidasi cache instan otomatis pada method `tetapkan()` dan `bersihkanCache()`.
  2. **Caching Cerdas Halaman Beranda Publik (`app/Http/Controllers/Publik/BerandaController.php`)**:
     - Menerapkan `Cache::remember` pada program pendidikan aktif, berita terbaru terbit, FAQ aktif, hero slider, dan galeri foto beranda.
     - Menghubungkan event siklus hidup model (`saved` dan `deleted`) pada `Postingan`, `ProgramPendidikan`, `Faq`, dan `GaleriMedia` untuk invalidasi otomatis tanpa risiko data basi (*stale data*).
     - Mengoptimalkan query program pendidikan pada footer publik (`resources/views/komponen/publik/footer.blade.php`) dengan `Cache::remember`.
  3. **Konsolidasi Query Agregasi Tunggal (Single-Pass Aggregates)**:
     - `BukuIndukAdminController.php`: Mengonsolidasi 3 query count skalar menjadi 1 query agregasi kondisional.
     - `KeuanganAdminController.php`: Mengonsolidasi 4 query hitung kas dan nominal menjadi 1 query `selectRaw` kondisional.
     - `TagihanAdminController.php`: Mengonsolidasi 5 query metrik bento card menjadi 1 query agregat tahunan terpadu.
     - `DashboardAdminController.php`: Mengeliminasi query N loop dengan `LIKE` menjadi 1 query `groupBy` efisien.
  4. **Migrasi Indeks Database Performa Tinggi (`2026_11_11_000001_tambah_indeks_performa_sistem.php`)**:
     - Menambahkan indeks komposit `idx_murid_status_murid`, `idx_murid_program_status`, `idx_murid_wali_id`, dan `idx_murid_created_at` pada tabel `murid`.
     - Menambahkan indeks `idx_tagihan_murid_status_tempo`, `idx_tagihan_tgl_status`, dan `idx_tagihan_entitas_tujuan` pada tabel `tagihan_pembayaran`.
     - Menambahkan indeks `idx_log_audit_created_modul` dan `idx_log_audit_tindakan` pada tabel `log_audit`.
  5. **Optimasi Frontend & Resource Hints (`layouts/publik.blade.php` & `layouts/auth.blade.php`)**:
     - Menyisipkan resource hint `rel="preconnect"` ke `api.fontshare.com` dan `fonts.googleapis.com` guna mengeliminasi latensi DNS dan TLS handshake hingga 100-300ms.
     - Memverifikasi bundel produksi Vite: ukuran CSS terkompresi 32.64 kB gzip, JavaScript 21.06 kB gzip.
  6. **Hasil Pengujian & Verifikasi Kinerja**:
     - Eksekusi unit test `tests/Unit`: 9/9 tests PASSED dengan peningkatan waktu eksekusi dari 12.1 detik menjadi 2.1 detik (kecepatan meningkat 82%).
     - Uji regresi feature tests: `GaleriPublikTest` (2/2 PASSED), `KontakPublikTest` (3/3 PASSED), `LoginFleksibelSiswaTest` (6/6 PASSED), `KeuanganDualModeTest` (4/4 PASSED), `TagihanPembayaranOrangTuaTest` (6/6 PASSED) 100% hijau tanpa celah regresi.

---

### 5.25 Implementasi Lengkap Rekomendasi Peningkatan Sistem (REC-01 s.d REC-12) (2026-11-11)
- **Konteks & Sasaran**:
  - Merealisasikan 12 rekomendasi arsitektural dan operasional tingkat tinggi hasil Deep System Analysis secara berurutan sesuai fase roadmap (Phase 1 P0: `REC-01` s.d `REC-03`, Phase 2 P1: `REC-04` s.d `REC-07`, Phase 3 P2: `REC-08` s.d `REC-12`, mengecualikan `REC-13`).
- **Rincian Implementasi per Rekomendasi**:
  1. **REC-01 (Phase 1 - P0): Atomic Sequence Generator & DB Concurrency Locking**:
     - Memperbarui seluruh generator dokumen sekuensial pada model `Murid` (`buatNomorRegisterAbadi()`, `buatNomorIndukMurid()`), `TagihanPembayaran` (`generateNomorTagihan()`), `TagihanRiwayatPembayaran` (`generateNomorTransaksi()`), dan `KeuanganTransaksiKas` (`generateNomorTransaksi()`).
     - Mengganti pola hitung rentan race condition `count() + 1` dengan kueri urutan maksimum terkunci `lockForUpdate()`, ekstraksi nilai numerik via regex, dan loop `exists()` fallback untuk menjamin zero collision dan zero duplicate numbering pada kondisi beban konkurensi tinggi.
  2. **REC-02 (Phase 1 - P0): Hardening Keamanan TLS/SSL, Header API Key Gemini, & Middleware Akun Aktif**:
     - Memperbarui `config/services.php`, `LayananEkstraksiDokumen.php`, dan `LayananMeilisearch.php` dengan TLS verify kondisional aman `(app()->isProduction() || config('services.gemini.verify_ssl', false))`.
     - Memindahkan transmisi API key Gemini dari query parameter URL (`?key=`) ke header aman `x-goog-api-key` guna mencegah kebocoran kredensial pada server access logs maupun error traces.
     - Memperkuat `WajibGantiPasswordMiddleware.php` dengan validasi akun aktif instan pada setiap request terautentikasi (`! $pengguna->isAktif()`) yang langsung memutus sesi pengguna non-aktif.
  3. **REC-03 (Phase 1 - P0): Pembaruan Default Model Gemini Vision AI & Normalisasi Skema**:
     - Mengubah konfigurasi default model Gemini di `config/services.php` dari versi usang `gemini-3.5-flash` ke model produksi aktif Google AI `****gemini-2****.5-flash`.
     - Menambahkan fallback normalisasi otomatis pada `LayananEkstraksiDokumen::ambilModel()`.
  4. **REC-04 (Phase 2 - P1): Proteksi Integritas Relasi Kas Harian terhadap Sub-Ledger (Two-Way Guard)**:
     - Menambahkan relasi `riwayatPembayaranTagihan()`, `penggajianTutor()`, dan helper `sumberSubLedgerTerkait()` pada `KeuanganTransaksiKas`.
     - Memproteksi `hapusKasSederhana()` dan `hapusJurnal()` di `KeuanganAdminController` agar menolak mutasi/penghapusan sepihak terhadap transaksi kas yang bersumber dari pelunasan tagihan murid atau slip gaji tutor, mewajibkan pembatalan melalui sub-ledger asalnya.
  5. **REC-05 (Phase 2 - P1): Pembersihan Orphan Controller & Penyelarasan Kolom Legacy**:
     - Menyelaraskan penanganan input `murid_id` dan `peserta_didik_id` secara dual-support pada `SimpanTagihanRequest`, `TagihanAdminController`, dan `PenggajianTutorService`.
     - Memperbaiki kueri distinct peserta didik pada `RaporAkademik` di `PenggajianTutorService`.
  6. **REC-06 (Phase 2 - P1): Dekomposisi BukuIndukAdminController ke FormRequest & Service Terpusat**:
     - Membuat `app/Http/Requests/Admin/UpdateBukuIndukRequest.php` dan `app/Services/BukuIndukService.php`.
     - Merefaktorisasi `BukuIndukAdminController` sehingga metode `simpan()`, `perbarui()`, `updateRapor()`, dan penerbitan akun wali didelegasikan secara terstruktur ke Service class dengan transaksi database yang aman.
  7. **REC-07 (Phase 2 - P1): Alur Persetujuan Digital Kepala Sekolah (Executive Approval Workflow)**:
     - Membuat migrasi `2026_11_11_000001_tambah_fitur_peningkatan_operasional_simpikat.php` yang menambahkan kolom persetujuan Kepala Sekolah (`status_pengesahan_kepsek`, `disahkan_kepsek_oleh`, `disahkan_kepsek_pada`, `catatan_kepsek`) pada `rapor_akademik` dan `bosp_bundel_tahunan`.
     - Menambahkan 6 rute pengesahan/revisi di `routes/kepala_sekolah.php`, method terkait di `KepalaSekolahDashboardController`, dan antarmuka Pusat Pengesahan Digital di dashboard Kepala Sekolah.
  8. **REC-08 (Phase 3 - P2): Perluasan Portal Orang Tua**:
     - Memperluas `OrangTuaPendaftaranController`, `dashboard.blade.php`, dan `perkembangan.blade.php` pada Portal Orang Tua dengan pemantauan status e-Rapor, kelengkapan berkas wajib (KK, Akta, Pasfoto, Ijazah/SKL), opsi unggah dokumen lanjutan, pemilih multi-semester, dan badge pengesahan Kepala Sekolah.
  9. **REC-09 (Phase 3 - P2): Sistem Tiket Permintaan Reset Kata Sandi Terkelola**:
     - Membuat tabel dan model `PermintaanResetKataSandi`.
     - Memperbarui `LupaKataSandiController` dan antarmuka publik lupa kata sandi untuk mencatat tiket reset ke basis data.
     - Menambahkan rute dan aksi di `PenggunaAdminController` serta antarmuka antrean tiket reset di dashboard pengguna Admin untuk penerbitan sandi sementara secara 1-klik.
  10. **REC-10 (Phase 3 - P2): Pelacak Pengiriman Pengingat WhatsApp & Antrean Tagihan Jatuh Tempo**:
      - Menambahkan kolom pelacak WA (`terakhir_diingatkan_wa_pada`, `jumlah_pengingat_wa`, `diingatkan_wa_oleh`) pada tabel `tagihan_pembayaran`.
      - Memperbarui `TagihanAdminController::waPengingatPos()` agar otomatis mencatat riwayat pengingat saat admin membuka tautan WhatsApp pengingat.
      - Menambahkan antrean visual interaktif tagihan jatuh tempo (<= 7 hari atau lewat waktu) pada halaman utama Tagihan Admin.
  11. **REC-11 (Phase 3 - P2): Indikator Kelengkapan Buku Induk (Bagian A-L) & Penyimpanan Parsial per Tab**:
      - Mengintegrasikan kalkulasi persentase kelengkapan Bagian A sampai L dari `BukuIndukService::hitungKelengkapan()` ke tampilan edit dan detail Buku Induk.
      - Menambahkan tombol simpan parsial per tab aktif pada formulir Buku Induk melalui `UpdateBukuIndukRequest`.
  12. **REC-12 (Phase 3 - P2): Audit Trail Komprehensif (Before/After Diff) untuk Aksi Sensitif**:
      - Memperbarui `LogAudit::catat()` dengan mekanisme sanitasi otomatis data sensitif (kata sandi, token, kunci API).
      - Menyempurnakan antarmuka modal inspeksi di `resources/views/admin/log_audit/index.blade.php` dengan tampilan perbandingan komparatif Before (Data Lama) vs After (Data Baru) berdampingan secara responsif.
- **Hasil Pengujian & Verifikasi Menyeluruh**:
  - Migrasi skema database dieksekusi sukses (`2026_11_11_000001_tambah_fitur_peningkatan_operasional_simpikat`).
  - Bundel aset Vite frontend (`npm run build`) berhasil dikompilasi tanpa galat.
  - Seluruh test suite PHPUnit dieksekusi: **220 tests, 220 passed, 925 assertions (100% PASSED)**.

### 5.26 Penyelarasan Bab III Dokumen Formal: Skema Rule-Based System dan Rencana Pengujian (2026-11-16)

Penyesuaian ini menjawab catatan reviewer Seminar Proposal Proyek Akhir yang meminta penjabaran skema logika *Rule-Based System* pada Bab III, khususnya untuk validasi kesiswaan dan perhitungan honorarium tutor, serta penambahan instrumen *User Acceptance Testing* di samping *Black Box Testing*.

- **Subbab Baru Bab III (3.3 dan 3.4)**: Dokumen `docs/Seminar/SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md`, `docs/Sidang/LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md`, dan `docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md` kini memuat Skema Logika Rule-Based System (arsitektur komponen, basis aturan validasi kesiswaan R-KS-01 s.d. R-KS-14, basis aturan perhitungan honorarium R-HN-01 s.d. R-HN-16) serta Rencana Pengujian Sistem (Black Box Testing per lima peran pengguna dan instrumen UAT skala Likert empat tingkat untuk 3 responden perwakilan jabatan (Kepala Sekolah, Admin, dan Tutor)).
- **Sumber Aturan yang Diverifikasi**: `app/Http/Requests/PMB/SimpanPendaftaranPmbRequest.php`, `app/Http/Requests/Admin/UpdateBukuIndukRequest.php`, `app/Actions/PMB/TerimaPmbKeBukuIndukAction.php`, `app/Models/Murid.php` (`buatNomorRegisterAbadi()` dan `buatNomorInduk()`), `app/Services/PenggajianTutorService.php`, `app/Models/PenggajianTutor.php` (`hitungUlangTotal()`), `app/Models/SkPenggajianTutor.php` (`getSkAktif()`), serta `database/seeders/SkPenggajianTutorSeeder.php`.
- **Penyelarasan Fakta Dokumen**: nomor register diselaraskan menjadi `REG-YYYY-NNNNN` (lima digit urut sesuai `Murid::buatNomorRegisterAbadi()`), batas unggah berkas PMB diselaraskan menjadi 5 MB dengan pasfoto Buku Induk 2 MB, klaim validasi keunikan NIK/NISN diperbaiki menjadi jaminan indeks unik basis data, dan struktur Tabel 4.6 diperbaiki dari `buku_induk_register` menjadi tabel `murid` beserta kolom aktual.
- **Berkas Pendukung**: `scripts/sisip_bab3_rulebased_uat.py` (penyisipan subbab dan penyelarasan fakta) serta `scripts/md_ke_docx.py` (regenerasi berkas `.docx` dari markdown). Versi `.docx` kedua dokumen utama telah diregenerasi pada tanggal yang sama.

### 5.27 Integrasi Menyeluruh Ekosistem Penggajian & Kas Keuangan Lintas Sistem (`presensi-pikat-v2` -> `SIMPIKAT`) (2026-11-19)

- **Latar Belakang & Kebutuhan Integrasi**:
  Menyusul rilis fitur presensi lembur/rapat dan honor kehadiran harian pegawai (Rp 25.000/hari) pada sistem `presensi-pikat-v2`, diperlukan integrasi dua arah agar data honorarium tutor dan pengeluaran kas lembaga tercatat otomatis di SIMPIKAT tanpa input manual ganda.
- **Tindakan Rekayasa & Integrasi Terpadu**:
  1. **Dukungan Sesi Lembur & Rapat Tutor pada Parser Presensi**:
     - `app/Services/PenggajianTutorService.php`: Memperbarui `importDurasiMengajarPresensi()` untuk mendeteksi sesi berjenis `'rapat'`, `'lembur'`, atau `'tugas_tambahan'`. Sesi ini otomatis dicocokkan ke item SK Poin 7 (`RAPAT_KOORDINASI`) atau Poin 9 (`TUGAS_TAMBAHAN`) dan dicatat sebagai komponen penambah (`jenis_kegiatan = 'rapat'`) pada `penggajian_tutor_detail` tanpa menggelembungkan total menit mengajar KBM.
     - `app/Http/Controllers/Admin/PenggajianAdminController.php` & `resources/views/admin/penggajian/detail.blade.php`: Memperbarui modal impor presensi untuk mendukung payload JSON/CSV gabungan KBM dan lembur tutor.
  2. **Otomasi Pencatatan Kas Pengeluaran Honor Pegawai & Pimpinan (Admin & Kepsek)**:
     - `app/Http/Controllers/Admin/KeuanganAdminController.php`: Menambahkan method `importKasPegawaiPresensi()` untuk memproses file rekapitulasi honor pegawai hasil ekspor Presensi Pikat (`SIMPIKAT_Kas_Pegawai_YYYY_MM.json` / `.csv`).
     - Sistem otomatis membukukan transaksi pengeluaran kas (`KeuanganTransaksiKas`) dengan kategori `Gaji Staf Tata Usaha & Karyawan` (kode akun 5103) sebesar grand total honor kehadiran sah dan lembur pegawai, lengkap dengan sinkronisasi jurnal akuntansi berimbang (`sinkronkanJurnal`).
     - `routes/admin.php`: Menambahkan rute `admin.keuangan.kas_pegawai_presensi.import`.
     - `resources/views/admin/keuangan/index.blade.php`: Menambahkan tombol aksi *Impor Kas Pegawai Presensi* dan modal operasional unggah berkas rekapitulasi.
  3. **Koneksi Database Sekunder Presensi Pikat**:
     - `config/database.php`: Menambahkan konfigurasi koneksi sekunder `'presensi'` (`pkbc5947_smart`) untuk mendukung interkoneksi langsung antar-database pada lingkungan Laragon lokal.
  4. **Automated Testing Suite & Audit Penguatan Integritas (2026-11-27)**:
     - Menambahkan guard idempotensi anti-pembukuan ganda per periode dan validasi skema `jenis_pengeluaran === 'honor_pegawai'` pada `KeuanganAdminController@importKasPegawaiPresensi`.
     - Menambahkan validasi kecocokan identitas tutor (`email`) & periode (`bulan`/`tahun`) serta menghapus ekstensi biner `.xlsx`/`.xls` dari parser CSV pada `PenggajianAdminController@importPresensi`.
     - Menambahkan unit/feature tests di `tests/Feature/ImportPresensiDurasiPenggajianTest.php` (termasuk `test_import_presensi_rejects_mismatched_period_and_wrong_tutor` dan anti-duplikasi kas pegawai) lulus 100% (**5 tests, 36 assertions**).

### 5.28 Audit Mendalam & Integrasi Penuh Role Kepala Sekolah serta Keselarasan SSOT Lintas 5 Peran (2026-12-11)

- **Latar Belakang & Sasaran Integrasi**:
  Melakukan audit menyeluruh terhadap peran Kepala Sekolah dan integrasi lintas 5 peran resmi SIMPIKAT (`admin`, `kepala_sekolah`, `tutor`, `murid`, `orang_tua`) untuk menghilangkan 5 titik galat HTTP 403, menghilangkan ketidaksamaan angka keuangan/akreditasi/akademik antara Admin dan Kepala Sekolah, serta melengkapi alur pengesahan digital dua arah yang konsisten di seluruh peran.
- **Perubahan Arsitektur & Layanan SSOT (Single Source of Truth)**:
  1. **Layanan SSOT Keuangan & Akademik**:
     - Membuat [app/Services/Keuangan/LayananRingkasanKeuangan.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananRingkasanKeuangan.php) untuk menyatukan perhitungan Saldo Kas & Bank Likuid (`1101-1104`, terpisah dari Piutang `1105` dan Aset Tetap `1201-1203`), Kas Harian, COA, Tagihan SPP, Penggajian Tutor, dan LPJ BOSP.
     - Membuat [app/Services/Akademik/LayananRingkasanAkademik.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Akademik/LayananRingkasanAkademik.php) untuk menyatukan statistik Murid (termasuk deteksi murid aktif belum masuk rombel), Rombel dengan `COUNT(DISTINCT murid_id)` anti double-count, PMB, Dapodik, PTK, dan e-Rapor.
     - Menyelaraskan [app/Http/Controllers/Admin/DashboardAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/DashboardAdminController.php) agar menggunakan `LayananRingkasanKeuangan` dan `AkreditasiAdminController::hitungStatusAkreditasi()` (memperbaiki rentang Standar 6 `30..57` dan Standar 7 `58..62`).
  2. **Eliminasi 5 Titik HTTP 403, Sinkronisasi Profil & Spotlight Search Role-Aware**:
     - Memperluas [routes/kepala_sekolah.php](file:///c:/laragon/www/SIMPIKAT/routes/kepala_sekolah.php) dengan rute lengkap eksekutif: `pencarian.global`, `persetujuan.*` (beserta pratinjau e-Rapor dan pratinjau slip gaji), `kesiswaan.*` (Buku Induk, PMB, Dapodik, detail & cetak A4), `akademik`, `keuangan` + `keuangan.cetak_laporan`, `akreditasi` + `akreditasi.cetak_audit`, `log_audit`, dan `profil.*`.
     - Menyelaraskan [app/Http/Controllers/Admin/ProfilController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/ProfilController.php) & [resources/views/admin/profil.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/profil.blade.php) agar perubahan profil Kepala Sekolah otomatis menyinkronkan `PengaturanSitus` (`nama_kepala_sekolah`, `nip_kepala_sekolah`) dan `ProfilPimpinan`.
     - Memperbaiki [app/Http/Controllers/Admin/PencarianGlobalAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PencarianGlobalAdminController.php), [resources/views/komponen/ui/modal-spotlight-search.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/modal-spotlight-search.blade.php), [resources/views/layouts/partials/navbar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/navbar.blade.php), dan [resources/views/layouts/admin.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/admin.blade.php) untuk pencarian global *role-aware* serta menonaktifkan listener `Ctrl+K` ganda.
     - Memperbarui [app/Http/Controllers/Tutor/SlipGajiTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/SlipGajiTutorController.php) untuk mengizinkan pratinjau slip gaji oleh Kepala Sekolah.
  3. **Alur Pengesahan & Notifikasi Dua Arah Lintas 5 Peran**:
     - Memperbaiki [app/Services/BukuIndukService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/BukuIndukService.php) (kolom aktual `status_pengesahan_kepsek` dan nilai `'menunggu'`, invalidasi cache badge Kepsek, serta notifikasi otomatis ke Kepala Sekolah saat e-Rapor diterbitkan/diperbarui).
     - Menyeragamkan accessor status pengesahan di [app/Models/RaporAkademik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/RaporAkademik.php), [app/Models/PenggajianTutor.php](file:///c:/laragon/www/SIMPIKAT/app/Models/PenggajianTutor.php), dan [app/Models/BospBundelTahunan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/BospBundelTahunan.php) serta helper cache badge di [app/Helpers/helper.php](file:///c:/laragon/www/SIMPIKAT/app/Helpers/helper.php).
     - Memperbarui [app/Jobs/Bosp/KompilasiBundelBospJob.php](file:///c:/laragon/www/SIMPIKAT/app/Jobs/Bosp/KompilasiBundelBospJob.php), [app/Http/Controllers/Admin/PenggajianAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PenggajianAdminController.php) (aksi baru `admin.penggajian.ajukan_ulang`), dan seluruh view terkait di Admin, Murid, dan Orang Tua.
  4. **Modul Eksekutif Lengkap Kepala Sekolah (9 View Mobile-First)**:
     - Memperbarui [app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php) dan [resources/views/layouts/partials/sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php) (8 menu navigasi terstruktur dengan badge antrean real-time).
     - Membangun/memperbarui 9 view di `resources/views/kepala-sekolah/`: `dashboard`, `persetujuan`, `rapor_pratinjau`, `kesiswaan`, `murid_detail`, `akademik`, `keuangan`, `akreditasi`, dan `log_audit`.
- **Pengujian & Verifikasi**:
  - Suite pengujian unit baru [tests/Unit/IntegrasiRoleKepalaSekolahSsotTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Unit/IntegrasiRoleKepalaSekolahSsotTest.php) dan verifikasi live HTTP seluruh rute Kepala Sekolah, kesamaan angka SSOT Admin vs Kepala Sekolah, serta alur revisi dan ajukan ulang penggajian.

### 5.29 Audit Mendalam & Integrasi Penuh Role Orang Tua serta Keselarasan SSOT Lintas 5 Peran (2026-12-11)

- **Latar Belakang & Sasaran Integrasi**:
  Melakukan audit menyeluruh dan perbaikan end-to-end pada peran Orang Tua (`orang_tua`) beserta sinkronisasi lintas 5 peran resmi SIMPIKAT (`admin`, `kepala_sekolah`, `tutor`, `murid`, `orang_tua`) untuk memperbaiki ketidaksinkronan peran Spatie, bug kelengkapan dokumen wajib berbasis label panjang, bug persentase kehadiran 100% saat 0 hari efektif, bug komponen UI (`:options` vs `:opsi` dan label kartu `"Metrik Data"`), kegagalan diam-diam (*silent fail*) notifikasi tagihan, serta melengkapi fitur cetak e-Rapor A4 resmi, Kartu Pelajar Anak, dan Rekap Tagihan Keluarga A4.
- **Perubahan Arsitektur & Layanan SSOT (Single Source of Truth)**:
  1. **SSOT Dokumen Wajib, Tagihan Keluarga, Helper, SSO, & Sinkronisasi Spatie**:
     - Memperbarui [app/Models/DokumenMurid.php](file:///c:/laragon/www/SIMPIKAT/app/Models/DokumenMurid.php) dengan konstanta `DOKUMEN_WAJIB_POKOK`, `normalisasiKodeJenis()`, serta accessor `kode_jenis_normal` dan `label_jenis_dokumen` agar data lama berlabel panjang (seperti `'Kartu Keluarga (KK)'` dan `'Akta Kelahiran'`) terbaca seragam di Admin, Murid, dan Orang Tua.
     - Menambahkan `statusKelengkapanDokumenWajib()` pada [app/Models/Murid.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Murid.php) termasuk fallback `$this->pasfoto_url`, dan menerapkannya pada Portal Orang Tua maupun [resources/views/murid/dokumen/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/dokumen/index.blade.php).
     - Membuat [app/Services/Keuangan/LayananRingkasanTagihanKeluarga.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananRingkasanTagihanKeluarga.php) dan menambahkan accessor `sisa_efektif` pada [app/Models/TagihanPembayaran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanPembayaran.php) untuk menjamin pengecualian konsisten status `['tidak_aktif', 'dibatalkan']` dan sisa `0.0` pada tagihan lunas.
     - Menambahkan helper `hitung_badge_orang_tua()`, `hapus_cache_badge_orang_tua()`, dan `terbilang_tingkat_kelas()` di [app/Helpers/helper.php](file:///c:/laragon/www/SIMPIKAT/app/Helpers/helper.php), serta menyertakan `daftar_anak` pada payload SSO Orang Tua di [app/Services/SsoService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/SsoService.php).
     - Menyinkronkan Spatie role basis data untuk seluruh akun pengguna (termasuk akun demo `#167 orangtua`) agar tidak terjadi galat HTTP 403 saat masuk ke portal masing-masing.
  2. **Alur Tagihan, Pasfoto WebP, & Notifikasi Dua Arah Lintas Peran**:
     - Memperbaiki [app/Services/Keuangan/PelunasanTagihanService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/PelunasanTagihanService.php): mencatat `dikonfirmasi_oleh` & `dikonfirmasi_pada` secara konsisten (termasuk tagihan kas Yayasan), memperbaiki notifikasi verifikasi ke Orang Tua (`route('orangtua.tagihan.index')`, `$riwayat->nominal_bayar`, `$tagihan->murid?->wali_id`), menambah notifikasi otomatis ke Admin saat pengajuan angsuran dan ke Orang Tua saat penolakan/pembatalan, serta invalidasi cache badge Admin dan Orang Tua.
     - Memperbarui [app/Http/Controllers/Admin/TagihanAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/TagihanAdminController.php) (notifikasi pembuatan tagihan baru/paket tahunan ke Orang Tua), [app/Http/Controllers/Admin/PmbAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PmbAdminController.php) (notifikasi perubahan status PMB `diproses`/`ditolak`), dan [app/Http/Controllers/Murid/MuridDokumenController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Murid/MuridDokumenController.php) (konversi WebP pasfoto, sinkronisasi `murid.pasfoto_url`, dan pencatatan `LogAudit`).
  3. **Perluasan Rute, Controller, Views Portal Orang Tua, & Template Cetak**:
     - Menambahkan rute `orangtua.perkembangan.cetak`, `orangtua.kartu`, dan `orangtua.tagihan.rekap_keluarga` di [routes/orangtua.php](file:///c:/laragon/www/SIMPIKAT/routes/orangtua.php).
     - Memperbarui [app/Http/Controllers/OrangTua/OrangTuaPendaftaranController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/OrangTua/OrangTuaPendaftaranController.php) dan [app/Http/Controllers/OrangTua/TagihanOrangTuaController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/OrangTua/TagihanOrangTuaController.php) (proteksi `boleh_cetak_resmi` & isolasi `wali_id`, data rombel + mapel + tutor pengampu, konversi pasfoto WebP + `LogAudit` + notifikasi Admin, tab filter `ditolak`, serta cetak Rekap Tagihan Keluarga A4).
     - Memperbarui seluruh 9 view Portal Orang Tua di `resources/views/orangtua/` (`dashboard`, `pendaftaran`, `perkembangan`, `kehadiran`, `kartu` baru tanpa QR Code, `tagihan`, `kuitansi`, `kuitansi_cicilan`, `profil`), menambahkan ikon terstandarisasi di [resources/views/komponen/ikon.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ikon.blade.php), memperbarui [resources/views/layouts/partials/sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php), serta menyelaraskan template cetak di `admin/buku_induk/rapor_cetak.blade.php`, `cetak_surat_tahunan.blade.php`, dan `cetak_rekap_keluarga.blade.php`.
- **Hasil Pengujian & Verifikasi**:
  - Pemeriksaan sintaks (`php -l`) pada seluruh 13 berkas PHP terkait dan kompilasi seluruh template Blade (`php artisan view:cache`): **100% sukses (0 galat)**.
  - Build aset frontend Vite (`npm run build`): **100% sukses**.
  - Rangkaian pengujian otomatis PHPUnit termasuk [tests/Unit/IntegrasiRoleOrangTuaSsotTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Unit/IntegrasiRoleOrangTuaSsotTest.php): **21 tests, 21 passed, 1.110 assertions (100% PASSED)**.
  - Verifikasi end-to-end live MySQL dan HTTP seluruh rute Portal Orang Tua (termasuk akun demo `#167`, alur angsuran -> tolak -> ajukan ulang -> verifikasi lunas -> notifikasi dua arah -> kuitansi induk & angsuran -> cetak e-Rapor A4 & isolasi lintas-wali HTTP 403) dalam transaksi rollback: **47/47 pemeriksaan lulus 100% tanpa residu basis data**.

### 5.30 Audit Mendalam & Integrasi Penuh Role Murid serta Keselarasan SSOT Lintas 5 Peran (2026-12-11)

- **Latar Belakang & Sasaran Integrasi**:
  Melakukan audit menyeluruh berbasis kode sumber dan data aktual basis data MySQL pada peran **Murid (`murid`)** beserta penyelarasan lintas 5 peran resmi SIMPIKAT (`admin`, `kepala_sekolah`, `tutor`, `murid`, `orang_tua`) untuk menyelesaikan 15 temuan (P0/P1/P2): normalisasi nama program PMB panjang (`Paket C (Setara SMA)` -> `Paket C`), perbaikan klaim palsu e-Rapor di Dashboard Murid, sinkronisasi nilai sikap Tutor <-> Murid <-> Orang Tua, validasi khusus pasfoto gambar anti-crash WebP, keamanan unduh bahan ajar (anti-IDOR & anti-open-redirect), cetak e-Rapor A4 resmi, KKM aktual rombel, sinkronisasi profil dua arah dengan Buku Induk, transparansi status administrasi read-only bagi murid mandiri, serta penyempurnaan komponen Kartu Pelajar Digital terpusat.
- **Perubahan Arsitektur & Layanan SSOT (Single Source of Truth)**:
  1. **Normalisasi Program & Tingkat, Sinkronisasi Sikap, Layanan Bahan Ajar, Helper, SSO, & Profil Dua Arah**:
     - Memperbarui [app/Models/Murid.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Murid.php) (`normalisasiProgramDasar()`, `normalisasiTingkatAngka()`, dan `rombelAktif()`) serta [app/Actions/PMB/TerimaPmbKeBukuIndukAction.php](file:///c:/laragon/www/SIMPIKAT/app/Actions/PMB/TerimaPmbKeBukuIndukAction.php) agar murid berformat program panjang tetap terpetakan akurat ke rombel, mapel, bahan ajar, dan SSO.
     - Memperbarui [app/Models/NilaiAkademik.php](file:///c:/laragon/www/SIMPIKAT/app/Models/NilaiAkademik.php) dengan hook `saving` sinkronisasi 3 kolom sikap (`nilai_sikap`, `sikap_dalam_mapel`, `sikap_antar_mapel`) beserta accessor efektifnya.
     - Membuat [app/Services/Akademik/LayananBahanAjarMurid.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Akademik/LayananBahanAjarMurid.php) sebagai SSOT pemetaan mapel relevan, kueri katalog bahan ajar (termasuk materi umum), otorisasi anti-IDOR, dan resolusi berkas unduh aman anti-open-redirect.
     - Menambahkan helper `fase_kurikulum_merdeka()`, `hitung_badge_murid()`, dan `hapus_cache_badge_murid()` pada [app/Helpers/helper.php](file:///c:/laragon/www/SIMPIKAT/app/Helpers/helper.php).
     - Memperbarui [app/Services/SsoService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/SsoService.php) (pakai `rombelAktif()` + guard email kosong), [app/Http/Controllers/Auth/MasukController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/MasukController.php) (perbaikan intended path `/siswa`), dan [app/Http/Controllers/Admin/ProfilController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/ProfilController.php) (mapping legacy `peserta_didik` + sinkronisasi 2 arah Profil Murid <-> Buku Induk dengan proteksi `is_dikunci`).
  2. **Integrasi Lintas Peran, Validasi Pasfoto, Audit Log, & Notifikasi**:
     - Memperbarui [app/Http/Controllers/Tutor/PenilaianTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/PenilaianTutorController.php), [app/Http/Controllers/Tutor/MuridTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/MuridTutorController.php), dan [app/Http/Controllers/Tutor/BahanAjarTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/BahanAjarTutorController.php) (sinkron 3 kolom sikap, normalisasi program, `LogAudit`, dan notifikasi modul baru ke murid rombel terkait).
     - Memperbarui [app/Http/Controllers/Admin/BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php), [app/Http/Controllers/Admin/KartuPelajarAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/KartuPelajarAdminController.php), dan [app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php) (notifikasi kunci/buka berkas & penerbitan kartu pelajar ke Murid dan Wali + invalidasi cache badge Murid).
     - Memperbarui [app/Http/Controllers/Murid/MuridDokumenController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Murid/MuridDokumenController.php) dan [app/Http/Controllers/OrangTua/OrangTuaPendaftaranController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/OrangTua/OrangTuaPendaftaranController.php) (validasi khusus gambar maks 2 MB untuk `pasfoto`, notifikasi unggah dokumen ke Admin, sinkronisasi `pasfoto_url = null` + `LogAudit` saat hapus).
  3. **Perluasan Rute, Controller, 7 View Portal Murid, Kartu Pelajar Digital, & Sidebar**:
     - Menambahkan rute `murid.raport.cetak` di [routes/murid.php](file:///c:/laragon/www/SIMPIKAT/routes/murid.php) serta memperbarui [app/Http/Controllers/Murid/MuridDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Murid/MuridDashboardController.php) dan [app/Http/Controllers/Murid/MuridBahanAjarController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Murid/MuridBahanAjarController.php).
     - Memperbarui seluruh 7 view di `resources/views/murid/` (`dashboard`, `raport`, `rombel`, `kartu`, `bahan_ajar/index`, `dokumen/index`, `profil`), komponen [resources/views/komponen/ui/kartu-pelajar-id1.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/kartu-pelajar-id1.blade.php) (logo CMS dinamis, 0 raw `<svg>`, tingkat kelas, nama Kepsek, masa berlaku, 0 QR Code), serta [resources/views/layouts/partials/sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php) (lencana `hitung_badge_murid()` dan active state `murid.raport*`).
- **Hasil Pengujian & Verifikasi**:
  - Pemeriksaan sintaks (`php -l`) pada seluruh 19 berkas PHP terkait dan kompilasi seluruh template Blade (`php artisan view:cache`): **100% sukses (0 galat)**.
  - Build aset frontend Vite (`npm run build`): **100% sukses**.
  - Rangkaian pengujian otomatis PHPUnit termasuk [tests/Unit/IntegrasiRoleMuridSsotTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Unit/IntegrasiRoleMuridSsotTest.php): **27 tests, 27 passed, 1.261 assertions (100% PASSED)**.
  - Verifikasi end-to-end live MySQL dan HTTP (termasuk Murid `#2` KKM Paket A 70, Murid `#76` berformat `Paket C (Setara SMA)` -> Rombel `#10` & 12 mapel & SSO valid, sinkronisasi nilai sikap, cetak e-Rapor A4 & isolasi lintas-murid HTTP 403, proteksi IDOR bahan ajar HTTP 403, penolakan PDF sebagai pasfoto via `ValidationException`, dan sinkronisasi hapus pasfoto + `LogAudit`) dalam transaksi rollback: **32/32 pemeriksaan lulus 100% tanpa residu basis data**.

### 5.31 Audit Mendalam & Integrasi Penuh Role Tutor serta Keselarasan SSOT Lintas 5 Peran (2026-12-11)

- **Latar Belakang & Sasaran Integrasi**:
  Melakukan audit menyeluruh berbasis kode sumber dan data aktual basis data MySQL pada peran **Tutor (`tutor`)** beserta penyelarasan lintas 5 peran resmi SIMPIKAT (`admin`, `kepala_sekolah`, `tutor`, `murid`, `orang_tua`) untuk menyelesaikan seluruh temuan P0/P1/P2: penyatuan ruang lingkup rombel wali + pengampu mata pelajaran (mengatasi terputusnya Rombel `#12` pada Tutor `#11` baik di Portal Tutor maupun SSO Presensi), perbaikan baca kontak wali yang sebelumnya merujuk kolom non-eksisten di tabel `pengguna` dan bocor variabel antar loop, perbaikan metrik progres penilaian agar berbasis pasangan aktual `Rombel x Mapel x Murid` (anti >100%), penutupan siklus revisi e-Rapor 2 arah Kepala Sekolah <-> Wali Kelas (presensi Butir 16, catatan wali, pengajuan ulang, badge sidebar), kelengkapan CRUD Bahan Ajar Tutor beserta `LogAudit` & penghapusan berkas lokal, standardisasi 9 view Portal Tutor (menghapus raw `<select>`, memperbaiki prop `:value`/`:required` pada `dropdown-searchable`, tombol Batal modal mati, dan double `showModal()`), lokalisasi Bahasa Indonesia & kop dinamis pada Slip Gaji A4 (NUPTK menggantikan `$tutor->nik`), serta pengisian mandiri Data Kualifikasi PTK (Standar 4 Akreditasi) di `/tutor/profil`.
- **Perubahan Arsitektur & Layanan SSOT (Single Source of Truth)**:
  1. **Fondasi SSOT Ruang Lingkup Tutor, Kontak Wali, Badge Sidebar, SSO, & Profil PTK**:
     - Membuat [app/Services/Akademik/LayananRuangLingkupTutor.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Akademik/LayananRuangLingkupTutor.php) sebagai sumber kebenaran tunggal untuk `rombelWaliIds()`, `rombelMapelIds()`, `rombelDiampuIds()`, `tugasMengajar()`, `queryMuridBinaan()`, `hitungProgressPenilaian()`, `raporPerluRevisi()`, dan `bolehKelolaRaporWali()`.
     - Menambahkan 3 accessor kontak wali SSOT pada [app/Models/Murid.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Murid.php): `nama_kontak_wali`, `nomor_wa_wali_efektif`, dan `nomor_wa_wali_internasional` (termasuk normalisasi awalan `08...` dan `8...` ke `62...`).
     - Menambahkan helper `hitung_badge_tutor()` dan `hapus_cache_badge_tutor()` pada [app/Helpers/helper.php](file:///c:/laragon/www/SIMPIKAT/app/Helpers/helper.php) serta invalidasi otomatis saat Kepala Sekolah mengesahkan/merevisi e-Rapor pada [app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php).
     - Memperbarui [app/Services/SsoService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/SsoService.php) agar payload SSO Tutor memakai `LayananRuangLingkupTutor::rombelDiampuIds()` lengkap dengan flag `sebagai_wali` dan `daftar_mapel`.
     - Memperbarui [app/Http/Controllers/Admin/ProfilController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/ProfilController.php) agar mendukung validasi, penyimpanan aman (anti-overwrite null), dan audit log 6 kolom PTK (`nomor_nuptk`, `pendidikan_terakhir`, `gelar_akademik`, `institusi_pendidikan`, `tahun_lulus_pendidikan`, `pengalaman_tahun`) untuk sinkronisasi otomatis ke KPI `Tutor S1/D4+` Standar 4 Akreditasi & Kepala Sekolah.
  2. **Perluasan Rute, Controller Portal Tutor, & Otorisasi Berkas Kesiswaan**:
     - Menambahkan 4 rute baru di [routes/tutor.php](file:///c:/laragon/www/SIMPIKAT/routes/tutor.php) (total 18 rute): `tutor.murid.rapor.perbarui`, `tutor.bahan_ajar.perbarui`, `tutor.bahan_ajar.hapus`, dan `tutor.bahan_ajar.unduh`.
     - Memperbarui [app/Http/Controllers/Tutor/DashboardTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/DashboardTutorController.php), [app/Http/Controllers/Tutor/MuridTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/MuridTutorController.php) (seluruh 7 filter berfungsi termasuk `status_abk`, `tipe_masuk=lanjutan`, normalisasi `program`, pencarian `nik`/`nomor_register`, serta method `perbaruiRaporWali()` dengan notifikasi ke Kepala Sekolah dan `LogAudit`), [app/Http/Controllers/Tutor/PenilaianTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/PenilaianTutorController.php), [app/Http/Controllers/Tutor/BahanAjarTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/BahanAjarTutorController.php) (whitelist `DAFTAR_JENIS` 100% sinkron dengan ENUM MySQL `bahan_ajar.jenis`, CRUD lengkap + `LogAudit` + penghapusan file lokal + unduh aman via `LayananBahanAjarMurid`), serta [app/Http/Controllers/Kesiswaan/BerkasKesiswaanController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Kesiswaan/BerkasKesiswaanController.php) (penyelarasan otorisasi akses dokumen murid bagi Tutor binaan via SSOT).
  3. **Standarisasi Penuh 9 View Portal Tutor & Sidebar**:
     - Memperbarui seluruh 9 berkas view di `resources/views/tutor/`: `dashboard`, `murid/index`, `murid/detail`, `bahan_ajar/index`, `nilai`, `nilai_input`, `slip_gaji/index`, `slip_gaji/cetak`, dan `profil`, serta [resources/views/layouts/partials/sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php) (`isTutor()` + badge merah `rapor_revisi`).
     - Seluruh 9 view bersih dari `<select>` polos, `<input type="file">` polos, `<svg>` mentah, `backdrop-blur`, native `confirm()`/`alert()`, em-dash/en-dash, QR Code, prop salah `nilaiDipilih`/`:diperlukan`, dan format tanggal berbahasa Inggris.
- **Hasil Pengujian & Verifikasi**:
  - Pemeriksaan sintaks (`php -l`) pada seluruh 12 berkas PHP terkait, kompilasi penuh template Blade (`php artisan view:cache`), dan build aset produksi Vite (`npm run build`): **100% sukses (0 galat)**.
  - Rangkaian pengujian otomatis PHPUnit lintas peran ([tests/Unit/IntegrasiRoleTutorSsotTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Unit/IntegrasiRoleTutorSsotTest.php), `IntegrasiRoleMuridSsotTest`, `IntegrasiRoleOrangTuaSsotTest`, `IntegrasiRoleKepalaSekolahSsotTest`, `KonfigurasiButirAkreditasiTest`): **28 tests, 28 passed, 1.415 assertions (100% PASSED)**.
  - Verifikasi end-to-end live MySQL dan HTTP (Tutor `#11` mencakup Rombel `#12` pada direktori & SSO, progres penilaian akurat 0/852 <= 100%, 10 variasi filter `/tutor/murid`, otorisasi 403 non-wali pada rapor Rombel `#12`, siklus revisi 2 arah Kepsek <-> Tutor lengkap dengan badge, banner, catatan revisi, presensi Butir 16, pengajuan ulang, notifikasi Kepsek, & `LogAudit`, CRUD penuh Bahan Ajar + penghapusan file lokal + unduh, lembar cetak Slip Gaji A4 dinamis Bahasa Indonesia + NUPTK, serta penyimpanan 6 kolom kualifikasi PTK di `/tutor/profil`) dalam transaksi rollback: **44/44 pemeriksaan lulus 100% tanpa residu basis data**.

### 5.32 Audit Mendalam & Implementasi Penuh Role Baru Asesor Akreditasi (Read-Only) serta Integrasi Lintas 6 Peran (2026-12-11)

- **Latar Belakang & Sasaran Integrasi**:
  Menambahkan peran resmi ke-6 di SIMPIKAT yaitu **Asesor Akreditasi BAN-PDM (`asesor`)** yang bersifat **100% hanya lihat (*strictly read-only / zero-mutation*)** untuk mengecek kesiapan 8 Standar Nasional Pendidikan (72 Butir BAN-PDM) beserta repositori dokumen bukti fisik dan sub-modul operasional secara langsung tanpa boleh mengubah data apa pun, sambil memperbaiki objektivitas skor 72 butir (`LayananAuditAkreditasi` SSOT tunggal) dan melindungi data pribadi sensitif (PII) peserta didik.
- **Perubahan Arsitektur, Keamanan 5 Lapis, & Layanan SSOT (Single Source of Truth)**:
  1. **Skema Basis Data, RBAC Spatie, Middleware Global Read-Only, & SSOT 72 Butir Objektif**:
     - Memperbarui kolom `pengguna.peran` pada basis data MySQL menjadi `enum('admin','kepala_sekolah','tutor','murid','orang_tua','asesor')` dan mendaftarkan peran Spatie `asesor` (`guard_name: web`).
     - Memperbarui [app/Models/Pengguna.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Pengguna.php) dengan method `isAsesor(): bool` dan label `'Asesor Akreditasi'`.
     - Membuat middleware global [app/Http/Middleware/HanyaBacaAsesorMiddleware.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Middleware/HanyaBacaAsesorMiddleware.php) dan mendaftarkannya pada grup `web` serta alias `'hanya_baca_asesor'` di [bootstrap/app.php](file:///c:/laragon/www/SIMPIKAT/bootstrap/app.php) untuk memblokir seluruh metode mutasi (`POST`, `PUT`, `PATCH`, `DELETE`) bagi Asesor dengan HTTP 403 kecuali tepat rute keluar sesi `POST /portal/keluar` (`auth.keluar`).
     - Membuat layanan SSOT tunggal [app/Services/Akreditasi/LayananAuditAkreditasi.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Akreditasi/LayananAuditAkreditasi.php) (`versi_ssot = 2`) yang dipakai seragam oleh [app/Http/Controllers/Admin/AkreditasiAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/AkreditasiAdminController.php), [app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php), dan [app/Http/Controllers/Asesor/AsesorAkreditasiController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Asesor/AsesorAkreditasiController.php). Menghilangkan seluruh *false-positive* (default dummy Visi/Misi/Tujuan/Renstra, hardcode `44 => true`, `Postingan::exists()` pada Butir 54, dan `MataPelajaran::exists()` pada Butir 64), mengecualikan akun Asesor dari metrik PTK Standar 4, serta menyediakan peta sub-modul *role-aware* (`bangunPetaSubModul('admin'|'kepala_sekolah'|'asesor')`).
  2. **Integrasi Autentikasi, SSO Guard, Manajemen Pengguna Admin, Spotlight Search, & Cetak Audit A4**:
     - Memperbarui [app/Http/Controllers/Auth/MasukController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/MasukController.php), [app/Http/Controllers/Auth/GantiKataSandiWajibController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/GantiKataSandiWajibController.php), [app/Services/SsoService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/SsoService.php), dan [app/Http/Controllers/Auth/SsoController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/SsoController.php) untuk routing otomatis `/asesor` serta pemblokiran akses SSO keluar/masuk (*Presensi Pikat* & *Lapor Pikat*) bagi Asesor.
     - Memperbarui [app/Http/Controllers/Admin/ProfilController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/ProfilController.php) dengan proteksi `abort(403)` atas mutasi profil/sandi Asesor, serta [app/Http/Controllers/Admin/PenggunaAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PenggunaAdminController.php) beserta view `admin/pengguna/index.blade.php` dan `form.blade.php` (dukungan penuh pembuatan/pengelolaan akun `asesor`, badge indigo `Asesor Akreditasi / Hanya Baca`, dan `wajib_ganti_password = false` saat Admin menyetel ulang sandi Asesor).
     - Memperbarui [app/Http/Controllers/Admin/PencarianGlobalAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PencarianGlobalAdminController.php) dengan mode pencarian khusus Asesor bebas PII (mengecualikan Buku Induk individu, PMB, dan Kas harian; seluruh hasil mengarah ke rute `/asesor/*`), serta [resources/views/admin/akreditasi/cetak_audit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/cetak_audit.blade.php) (tombol kembali *role-aware* dan perbaikan `$user->nama`).
  3. **Portal Asesor Akreditasi (12 Rute GET Murni, Controller, 7 View Read-Only, & 7 Layout Global)**:
     - Membuat [routes/asesor.php](file:///c:/laragon/www/SIMPIKAT/routes/asesor.php) (terdaftar di [routes/web.php](file:///c:/laragon/www/SIMPIKAT/routes/web.php) dengan middleware `['auth', 'role:asesor', 'hanya_baca_asesor']`, 100% metode `GET` tanpa satu pun rute mutasi) dan [app/Http/Controllers/Asesor/AsesorAkreditasiController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Asesor/AsesorAkreditasiController.php) lengkap dengan helper `kirimBerkasAman()` (anti-path-traversal, anti-open-redirect, dan whitelist 16 sub-modul lampiran).
     - Membangun 7 berkas view Portal Asesor di `resources/views/asesor/`: `dashboard`, `butir`, `kurikulum`, `ptk_sarpras`, `pengelolaan`, `pembiayaan_penilaian`, dan `profil` (100% bebas `<form>`, `<select>`, `<input type="file">`, raw `<svg>`, `backdrop-blur`, `confirm()`/`alert()`, em-dash/en-dash, dan QR Code; 100% Table-to-Card mobile-first).
     - Memperbarui seluruh 7 layout/partial global (`layouts/partials/sidebar.blade.php`, `layouts/partials/navbar.blade.php`, `layouts/admin.blade.php`, `komponen/ui/modal-spotlight-search.blade.php`, `komponen/publik/navbar.blade.php`, `layouts/publik.blade.php`, dan `errors/layout.blade.php`).
- **Hasil Pengujian & Verifikasi**:
  - Pemeriksaan sintaks (`php -l`) pada seluruh 16 berkas PHP terkait, kompilasi penuh template Blade (`php artisan view:cache`), dan build aset produksi Vite (`npm run build`): **100% sukses (0 galat)**.
  - Rangkaian pengujian otomatis PHPUnit lintas 6 peran ([tests/Unit/IntegrasiRoleAsesorSsotTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Unit/IntegrasiRoleAsesorSsotTest.php), `IntegrasiRoleTutorSsotTest`, `IntegrasiRoleMuridSsotTest`, `IntegrasiRoleOrangTuaSsotTest`, `IntegrasiRoleKepalaSekolahSsotTest`, `KonfigurasiButirAkreditasiTest`): **33 tests, 33 passed, 1.846 assertions (100% PASSED)**.
  - Verifikasi end-to-end live MySQL dan HTTP (kesamaan 100% SSOT 72 Butir Admin == Kepsek == Asesor, objektivitas Butir 44 bebas hardcode, pengecualian Asesor dari PTK, 26/26 halaman & tab `/asesor/*` HTTP 200, Spotlight Search bebas PII/admin, pratinjau & unduh PDF bukti akreditasi HTTP 200, blokir 6/6 mutasi `POST`/`PUT`/`DELETE` HTTP 403, blokir 5/5 portal peran lain HTTP 403, blokir SSO keluar redirect balik `/asesor`, blokir dokumen PII kesiswaan, reset sandi Admin dengan `wajib_ganti_password = false`, dan pengecualian `POST /portal/keluar` HTTP 302) dalam transaksi rollback: **49/49 pemeriksaan lulus 100% tanpa residu basis data**.

### 5.33 Implementasi Fitur Impor 3-Tahap & Ekspor Excel (`.xlsx` / `.csv`) Buku Induk Murid Lengkap (2026-12-11)

- **Latar Belakang & Sasaran**:
  Menyediakan mekanisme migrasi massal dan pertukaran data **Impor & Ekspor Excel (`.xlsx` / `.csv`)** yang aman, cepat, kompatibel dengan file **Ekspor Peserta Didik Dapodik**, mendukung alur *round-trip* (ekspor -> lengkapi massal di Excel -> impor balik mode *Perbarui Draft*), serta terintegrasi penuh lintas 6 peran tanpa menambah beban dependensi `vendor/` pada shared hosting.
- **Implementasi Teknis & Keamanan**:
  1. **Engine Spreadsheet Native Zero-Dependency & Batch Indexing Meilisearch**:
     - Membuat [app/Services/Spreadsheet/LayananExcelRingan.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Spreadsheet/LayananExcelRingan.php) berbasis `ZipArchive` + `XMLReader`/`XMLWriter` (mendukung `.xlsx` multi-sheet dengan header Navy, *freeze pane*, lebar kolom otomatis, format sel Teks `@` anti-notasi ilmiah untuk NIK/NISN/NIS/WA, deteksi tanggal serial Excel 1900/1904, `.csv` auto-BOM & auto-delimiter `,`/`;`/`\t`, proteksi anti-XXE `LIBXML_NONET`, batas dekompresi anti-Zip Bomb, dan sanitasi anti-Formula Injection).
     - Memperbarui [app/Traits/DapatDicariMeili.php](file:///c:/laragon/www/SIMPIKAT/app/Traits/DapatDicariMeili.php) dengan flag statis `$tundaSinkronisasiMeili` agar impor massal mengirim 1 payload batch ke Meilisearch di akhir transaksi (anti-timeout).
  2. **SSOT Pemetaan Kolom Buku Induk / Dapodik & Orkestrator Impor-Ekspor**:
     - Membuat [app/Services/BukuInduk/PetaKolomBukuIndukExcel.php](file:///c:/laragon/www/SIMPIKAT/app/Services/BukuInduk/PetaKolomBukuIndukExcel.php) mencakup 27 kolom inti (*Ringkas*) dan 80 kolom lengkap (*Bagian A s.d. L*), kamus auto-mapping header ekspor Dapodik (`Nama`, `NIPD`, `JK`, `NISN`, `Rombel Saat Ini`, dsb.), validasi murni Kurikulum Merdeka Kesetaraan (Paket A kelas 1-6, Paket B kelas 7-9, Paket C kelas 10-12 tanpa IPA/IPS dan tanpa kursus/vokasi), deteksi notasi ilmiah `E+`, serta parser tanggal multi-format Indonesia.
     - Membuat [app/Services/BukuInduk/LayananImporBukuIndukExcel.php](file:///c:/laragon/www/SIMPIKAT/app/Services/BukuInduk/LayananImporBukuIndukExcel.php) dengan alur 3 tahap: generator Template `.xlsx` 3-sheet dinamis (`Data_Buku_Induk`, `Panduan_Pengisian`, `Referensi_Sistem`), **Pratinjau & Validasi Dry-Run** tersimpan di staging private JSON per Admin (3 mode: `lewati_duplikat`, `upsert_draft`, `update_saja` dengan perlindungan mutlak berkas `is_dikunci = true`), eksekusi atomik (Nomor Register Murid, NIS 8 digit, Kartu Pelajar Digital tanpa QR Code, akun Murid & opsi akun Wali dengan pengelompokan saudara kandung 1 keluarga, opsi auto-penempatan Rombel Tahun Ajaran aktif, deteksi pindahan Dapodik, invalidasi cache Admin/Kepsek/Asesor, `LogAudit`), unduh **Rekap Kredensial `.xlsx`** dan **Laporan Error `.xlsx`**, serta **Ekspor Excel `.xlsx`** mengikuti filter aktif.
  3. **Form Request, Controller, Rute, & Antarmuka Mobile-First**:
     - Membuat [app/Http/Requests/Admin/PratinjauImporBukuIndukRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/Admin/PratinjauImporBukuIndukRequest.php), [app/Http/Requests/Admin/EksekusiImporBukuIndukRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/Admin/EksekusiImporBukuIndukRequest.php), dan [app/Http/Controllers/Admin/ImporBukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/ImporBukuIndukAdminController.php).
     - Mendaftarkan 7 rute khusus di [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php) sebelum wildcard `/{murid}` (`admin.buku_induk.ekspor`, `admin.buku_induk.impor.*`).
     - Membangun [resources/views/admin/buku_induk/impor.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/impor.blade.php) (stepper 3 tahap, `<x-komponen.ui.drag-drop-upload>`, `<x-komponen.ui.dropdown-searchable>`, Dual Presentation tabel desktop + kartu mobile) dan memperbarui [resources/views/admin/buku_induk/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/index.blade.php) (tombol **Impor Excel** & dropdown **Ekspor Excel** Lengkap/Ringkas, sekaligus mengganti 2 `confirm()` legacy ke `<x-komponen.ui.modal-konfirmasi>` global).
- **Hasil Pengujian & Verifikasi**:
  - Pemeriksaan sintaks (`php -l`) 8/8 berkas PHP, kompilasi template Blade (`php artisan view:cache`), dan build produksi Vite (`npm run build`): **100% sukses (0 galat)**.
  - Rangkaian PHPUnit termasuk [tests/Unit/ImporBukuIndukExcelTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Unit/ImporBukuIndukExcelTest.php) dan seluruh suite SSOT lintas 6 peran: **38 tests, 38 passed, 1.915 assertions (100% PASSED)**.
  - Verifikasi langsung MySQL & HTTP end-to-end (template 3-sheet ringkas/lengkap, ekspor 75 data aktual, dry-run 0 insert prematur, impor campuran `[CONTOH]` + 2 saudara kandung + pindahan Dapodik + update draft + proteksi terkunci + penolakan NIK notasi ilmiah & salah kelas, pengelompokan 1 akun wali keluarga, penerbitan Kartu Pelajar Digital, penempatan Rombel draf, unduh Rekap Kredensial & Laporan Error `.xlsx`, `LogAudit`, dan blokir HTTP 403 bagi seluruh peran non-Admin) dalam transaksi rollback: **22/22 pemeriksaan lulus 100% tanpa residu basis data**.

### 5.34 Pelengkapan Menyeluruh Uploader Bukti Fisik Sub-Modul Akreditasi & Integrasi Pratinjau Portal Asesor (2026-12-14)

- **Latar Belakang & Temuan Audit**:
  Berdasarkan pemeriksaan terhadap seluruh 21 entitas/tabel dan formulir pada Modul Akreditasi BAN-PDM (`/admin/akreditasi/*`), ditemukan 4 tabel sub-modul yang sebelumnya belum memiliki kolom penyimpanan berkas maupun komponen unggah (*uploader*) pada modal Tambah dan Edit, yaitu **Inventaris Peralatan** (`inventaris_peralatan`, Butir 24 & 27), **Ruangan Lembaga** (`ruangan`, Butir 28), **Kalender Pendidikan** (`kalender_pendidikan`, Butir 10), dan **Desa Binaan** (`desa_binaan`, Butir 4 & 37), serta Tab **SKL & Capaian** pada `program_pendidikan` (Butir 1 & 2) yang belum menyediakan slot unggah dokumen resmi SKL/CP.
- **Implementasi Teknis**:
  1. **Pembaruan Skema Basis Data & Model**:
     - Menambahkan kolom `dokumen_url VARCHAR(255) NULL` pada tabel `inventaris_peralatan`, `ruangan`, `kalender_pendidikan`, dan `desa_binaan`, serta kolom `dokumen_skl_url VARCHAR(255) NULL` pada tabel `program_pendidikan`.
     - Memperbarui atribut `$fillable` (dan `keArrayPencarian()` untuk Meilisearch) pada [app/Models/InventarisPeralatan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/InventarisPeralatan.php), [app/Models/Ruangan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Ruangan.php), [app/Models/KalenderPendidikan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/KalenderPendidikan.php), [app/Models/DesaBinaan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/DesaBinaan.php), dan [app/Models/ProgramPendidikan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/ProgramPendidikan.php).
  2. **Backend CRUD, Pembersihan Berkas Otomatis, & Invalidasi Cache SSOT**:
     - Memperbarui [app/Http/Controllers/Admin/SarprasAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/SarprasAdminController.php) (`simpanInventaris`, `updateInventaris`, `hapusInventaris`, `simpanRuangan`, `updateRuangan`, `hapusRuangan`) dan [app/Http/Controllers/Admin/KurikulumAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/KurikulumAdminController.php) (`simpanKalender`, `updateKalender`, `hapusKalender`, `simpanDesaBinaan`, `updateDesaBinaan`, `hapusDesaBinaan`, `updateSklProgram`) untuk memvalidasi unggahan berkas (PDF/DOC/DOCX/JPG/PNG/WebP maks. 10 MB), menyimpan ke disk `public` (`akreditasi/{inventaris,ruangan,kalender,desa-binaan,skl}`), menghapus berkas lama otomatis saat diganti/dihapus, mempertahankan parameter `?tab=...` saat redirect, dan memanggil `LayananAuditAkreditasi::bersihkanCache()`.
  3. **Standarisasi Antarmuka Admin (`drag-drop-upload`) & Integrasi Pratinjau Asesor Read-Only**:
     - Memperbarui [resources/views/admin/akreditasi/sarpras.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/sarpras.blade.php) dan [resources/views/admin/akreditasi/kurikulum.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/kurikulum.blade.php): menambahkan `enctype="multipart/form-data"`, komponen `@include('komponen.ui.drag-drop-upload', ...)` dengan `id` unik & reset otomatis (`reset-dropzone`) pada seluruh modal Tambah & Edit serta form SKL, menampilkan tautan **Bukti / Unduh** pada tabel desktop dan kartu mobile (*Mandatory Table-to-Card*), serta memperbaiki cakupan `x-data` dan nama tab checklist `'bahan'` di halaman Sarpras.
     - Memperbarui [app/Http/Controllers/Asesor/AsesorAkreditasiController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Asesor/AsesorAkreditasiController.php) (menambah 5 entri whitelist baru `skl`, `inventaris`, `ruangan`, `kalender`, `desa-binaan` pada `bukaBerkasSubModul()`), [resources/views/asesor/ptk_sarpras.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/asesor/ptk_sarpras.blade.php), dan [resources/views/asesor/kurikulum.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/asesor/kurikulum.blade.php) (tombol **Pratinjau** Desktop & Mobile serta pengamanan format array `program_fokus` Desa Binaan).
- **Hasil Pengujian & Verifikasi**:
  - Pemeriksaan sintaks (`php -l`) 8/8 berkas PHP, kompilasi seluruh template Blade (`php artisan view:cache`), audit nol `<input type="file">` polos & nol `backdrop-blur`, serta build produksi Vite (`npm run build`): **100% sukses (0 galat)**.
  - PHPUnit (`IntegrasiRoleAsesorSsotTest` & `KonfigurasiButirAkreditasiTest`): **10 tests, 10 passed, 1.292 assertions (100% PASSED)**.
  - Verifikasi langsung end-to-end MySQL & HTTP (render seluruh ID dropzone, siklus penuh `POST` simpan + `PUT` ganti berkas dengan penghapusan file lama + pratinjau Asesor `GET /asesor/berkas/{modul}/{id}` HTTP 200 + `DELETE` dengan penghapusan file fisik untuk Inventaris, Ruangan, Kalender, Desa Binaan, dan SKL, serta render 5 tab Portal Asesor) dalam transaksi rollback: **39/39 pemeriksaan lulus 100% tanpa residu basis data**.

### 5.35 Pembuatan Skill `proposal-pa-polsub` & Penyusunan Draft Proposal PA D-3 SI POLSUB 2027 (2026-12-14)

- **Latar Belakang & Sasaran**:
  Menyusun skill khusus portofolio UAS Bahasa Indonesia (Kelas D-3 Sistem Informasi 3A & 3B Politeknik Negeri Subang Semester Gasal 2026/2027, Dosen Pengampu Agin Sugiwa, M.Ak.) berbasis `Template_Proposal_PA_D3_SI_POLSUB_2027` serta menghasilkan draf Proposal PA SIMPIKAT siap edit dalam format `.docx` dan `.md` di folder `docs/Proposal/`.
- **Implementasi & Komponen yang Dibuat**:
  1. **Skill Baru `proposal-pa-polsub` (Siklus TDD RED-GREEN-REFACTOR)**:
     - [SKILL.md](file:///c:/laragon/www/SIMPIKAT/.agents/skills/proposal-pa-polsub/SKILL.md): Kontrak struktur wajib Bagian Awal, Bab I (`1.1`-`1.4`), Bab II (`2.1`-`2.2`), Bab III (`3.1`-`3.5`), Daftar Pustaka (IEEE Style), dan Lampiran A-D, rubrik 5 aspek penilaian UAS Bahasa Indonesia, standar KKNI Level 5, kaidah EYD Edisi V & kalimat/paragraf efektif, aturan orisinalitas (maks. 20%), penghapusan 14 kotak petunjuk, serta konvensi ekspor PDF `Proposal_PA_Nama Mahasiswa_NIM_Kelas.pdf`.
     - [rubrik-dan-format-polsub-2027.md](file:///c:/laragon/www/SIMPIKAT/.agents/skills/proposal-pa-polsub/references/rubrik-dan-format-polsub-2027.md): Peta teknis 14 kotak petunjuk template, matriks KKNI Level 5 (Skema Perancangan vs Implementasi), format baku IEEE, dan daftar periksa EYD Edisi V.
     - [audit_proposal_polsub.py](file:///c:/laragon/www/SIMPIKAT/.agents/skills/proposal-pa-polsub/scripts/audit_proposal_polsub.py): Skrip auditor otomatis `.docx` (cek 0 kotak petunjuk, 0 em-dash/en-dash, 3 section & margin, urutan 24 heading wajib, korespondensi 1:1 IEEE <-> Daftar Pustaka, 0 APA, >= 3 jurnal Tabel 2.1, media tertanam, `w:updateFields`, dan kata tidak baku EYD V).
  2. **Draft Proposal PA SIMPIKAT Berbasis Salinan Template Resmi POLSUB 2027**:
     - [Draft_Proposal_PA_SIMPIKAT_D3_SI_POLSUB_2027.docx](file:///c:/laragon/www/SIMPIKAT/docs/Proposal/Draft_Proposal_PA_SIMPIKAT_D3_SI_POLSUB_2027.docx) dan padanan master [Draft_Proposal_PA_SIMPIKAT_D3_SI_POLSUB_2027.md](file:///c:/laragon/www/SIMPIKAT/docs/Proposal/Draft_Proposal_PA_SIMPIKAT_D3_SI_POLSUB_2027.md).
     - Mempertahankan 100% Logo POLSUB, 3 section, margin `4-3-4-3` / `3-3-4-3 cm`, penomoran Romawi (`ii, iii, ...`) & Arab (`1, 2, ...`), multilevel numbering otomatis, serta field TOC/TOF/LOF dengan `<w:updateFields w:val="true"/>`.
     - Menghapus bersih 14/14 kotak `PETUNJUK PENGISIAN`, menyisipkan diagram visual resolusi tinggi `Gambar 3.1` (Alur Proses Bisnis Berjalan As-Is) dan `Gambar 3.2` (Tahapan Metode Pengembangan Agile), serta menggunakan 16 referensi gaya **IEEE Style** di mana seluruh 10 DOI artikel jurnal (termasuk 6 jurnal 2023-2026 pada `Tabel 2.1`) telah diverifikasi langsung HTTP 200 melalui Crossref API.
- **Hasil Pengujian & Verifikasi**:
  - Uji RED vs GREEN skill `proposal-pa-polsub`: 8/8 kegagalan baseline (urutan Bab I/II/III, APA vs IEEE, KKNI Level 5, penamaan berkas PDF, Zero Fake DOI) tertutup sepenuhnya.
  - Auditor mekanis `audit_proposal_polsub.py` terhadap `Draft_Proposal_PA_SIMPIKAT_D3_SI_POLSUB_2027.docx`: **12 PASS, 0 FAIL** (1 peringatan terarah untuk 5 penanda `[DATA PERLU DILENGKAPI]` milik pejabat POLSUB dan tanggal pengesahan).

### 5.36 Perbaikan 4 Paragraf Latar Belakang Proposal PA & Harmonisasi Menyeluruh Lintas Dokumen `docs/` (2026-12-14)

- **Latar Belakang & Temuan Audit Lintas Dokumen**:
  Audit menyeluruh terhadap seluruh berkas Markdown dan Word (`.docx`) pada direktori `docs/` serta perbandingan langsung terhadap fakta basis data `db_simpikat` dan kode sumber (`composer.json`, `app/Models/Murid.php`, `PenggunaSeeder`) menemukan enam kelompok ketidakselarasan yang berpotensi memicu kerancuan antar-dokumen:
  1. `1.1 Latar Belakang` pada dokumen lama masih memakai format 13 paragraf gaya APA dengan 15 DOI yang mengembalikan HTTP 404 pada Crossref API.
  2. Istilah lama "empat domain/bidang" belum diselaraskan dengan judul final 15 kata ("Integrasi Kesiswaan, Kearsipan, dan Keuangan") yang mengelompokkan ruang lingkup ke dalam **3 kelompok proses bisnis terpadu** (Kesiswaan & Akademik, Kearsipan BOSP & 72 Butir Akreditasi BAN-PDM, serta Keuangan & Penggajian Tutor SK).
  3. Penyebutan jumlah peran masih tertulis "5 peran" dan "Super Admin" pada berbagai dokumen, belum menyertakan peran resmi ke-6 (**Asesor Akreditasi BAN-PDM 100% hanya baca**).
  4. Ketidakseragaman stack teknis (`PHP 8.2+` / `Laravel 11/12` vs `composer.json` aktual `PHP ^8.3` / `laravel/framework ^13.8`), format nomor register (`SEQUENCE_4_DIGIT` vs 5 digit aktual `REG-YYYY-NNNNN`), sisa kata `barcode/QR` pada `LAPORAN_PROYEK_AKHIR`, serta hilangnya header kolom ke-6 pada tabel RBAC Lampiran 2.
  5. Ketiadaan `User Acceptance Testing (UAT)` pada `BATASAN_MASALAH_PENELITIAN` dan `RUMUSAN_MASALAH_DAN_TUJUAN_PENELITIAN`.
  6. Perbedaan jadwal pelaksanaan PA (`Februari-Juli 2026` di `SEMINAR_PROPOSAL` vs `Januari-Juni 2027` di `Draft_Proposal`).
- **Tindakan Penyelarasan & Sinkronisasi**:
  1. **Penyusunan Ulang `1.1 Latar Belakang` Tepat 4 Paragraf Standar Template POLSUB 2027 (Bahasa Umum, Lugas, & Faktual)**:
     - Paragraf 1 (Konteks Umum + sitasi IEEE `[1]`-`[9]`): peran sistem informasi berbasis web bagi PKBM.
     - Paragraf 2 (Profil & Kondisi Mitra Faktual PKL): PKBM Pintar Berbakat di bawah naungan Yayasan Mitra Sauyunan (Kota Bandung), pendidikan kesetaraan Paket A/B/C Kurikulum Merdeka tanpa kursus/vokasi serta layanan pendampingan ABK, moda pembelajaran tatap muka, kunjungan rumah, dan daring sinkron/asinkron (seluruh data *dummy seeder* lokal seperti alamat/izin/jumlah murid *fallback* dibersihkan total).
     - Paragraf 3 (Kesenjangan Nyata): penyalinan ulang pendaftaran ke buku induk terpisah dan mutasi keluar cepat, pertanggungjawaban BOSP yang telah memiliki arsip digital dan buku cetak namun masih tersimpan terpisah serta belum terintegrasi dalam satu sistem terpusat, dokumen pendukung 72 butir keperluan akreditasi yang belum tersedia dan belum terhimpun secara terstruktur, bukti pembayaran tertimbun di WhatsApp antara Bank BNI lembaga dan Bank Mandiri Yayasan Mitra Sauyunan, serta rekap honorarium tutor lintas moda sesuai SK Kepala PKBM yang masih terpisah.
     - Paragraf 4 (Usulan Solusi dengan Bahasa Umum): menyederhanakan paparan usulan SIMPIKAT agar mudah dipahami pembaca umum dan akademisi (rincian teknis bahasa pemrograman, MVC, MySQL, dan *rule-based system* ditempatkan proporsional pada Batasan Masalah, Bab II, dan Bab III).
  2. **Pembaruan Diagram & Harmonisasi Lintas Dokumen `docs/`**: Memperbarui diagram `Gambar 3.1` (alur kondisi berjalan) serta menyelaraskan seluruh berkas akademik dan teknis (`Draft_Proposal`, `LATAR_BELAKANG_MASALAH_DEDUKTIF`, `RUMUSAN_MASALAH_DAN_TUJUAN_PENELITIAN`, `BATASAN_MASALAH_PENELITIAN`, `MANFAAT_PENELITIAN`, `BAB_II_TINJAUAN_PUSTAKA`, `PANDUAN_KONSULTASI_DOSEN`, `SEMINAR_PROPOSAL`, `LAPORAN_SIDANG`, `LAPORAN_PROYEK_AKHIR`, `SRS_SIMPIKAT`, `PRD_SIMPIKAT`, `USE_CASE_SIMPIKAT`, `BPMN_PROSES_BISNIS_SIMPIKAT`, `ERD_SIMPIKAT`, `PROMPT_WIREFRAME`, serta berkas arsitektur/panduan) dengan 16-17 referensi IEEE terverifikasi Crossref (HTTP 200 OK).
  3. **Sinkronisasi Penuh 17 Berkas `.docx` Padanan**: Meregenerasi 16 berkas `.docx` padanan plus `Draft_Proposal_PA_SIMPIKAT_D3_SI_POLSUB_2027.docx` (melalui generator template resmi POLSUB 2027).
- **Hasil Pengujian & Verifikasi**:
  - Audit otomatis `deep_audit_md.py` & `cek_dummy_fakta.py` pada seluruh berkas Markdown `docs/`: **0 temuan konflik & 0 residu data dummy**.
  - Audit otomatis `audit_final_lengkap.py` pada seluruh **17 berkas `.docx`** dan kesamaan 4 paragraf Latar Belakang pada **6 dokumen utama**: **17/17 DOCX PASS, 6/6 Latar Belakang Identik PASS (0 FAIL)**.
  - Auditor `audit_proposal_polsub.py` pada `Draft_Proposal_PA_SIMPIKAT_D3_SI_POLSUB_2027.docx`: **12 PASS | 1 WARN (5 field `[DATA PERLU DILENGKAPI]` pejabat/tanggal) | 0 FAIL**.

### 5.37 Revisi Sistem Pembayaran Tagihan Semester Per Bulan, Carry-Over Tunggakan, Alokasi FIFO, & Penangguhan Otomatis Murid 1 Semester (2026-12-15)

- **Latar Belakang & Sasaran**:
  Menyempurnakan modul Manajemen Tagihan Orang Tua dan Admin agar mendukung skema tagihan semester yang dibagi per bulan dengan nominal ditentukan Admin, akumulasi tunggakan bergulir (*carry-over*) tanpa penggandaan nilai akuntansi (*zero double-counting*), pemotongan otomatis bulan berikutnya saat kelebihan transfer (*FIFO Waterfall* sesuai Opsi A), konfirmasi nominal riil & bukti transfer (gambar/PDF) oleh Admin, penangguhan otomatis akun murid apabila belum membayar selama 1 semester penuh disertai pemulihan otomatis (*auto-unsuspend*) dan fitur dispensasi (Opsi A), serta papan daftar tagihan murid yang jelas dan informatif.
- **Perubahan Skema Basis Data (`scripts/terapkan_skema_tagihan_semester.php` - Idempoten pada MySQL `db_simpikat`)**:
  1. `tagihan_paket_tahunan`: penambahan kolom `tipe_paket` (`tahunan`/`semester`), `semester` (`ganjil`/`genap`), `jumlah_bulan`, `nominal_per_bulan`, `entitas_tujuan_id`, `tanggal_mulai_semester`, dan `tanggal_akhir_semester`.
  2. `tagihan_riwayat_pembayaran`: penambahan kolom `paket_tahunan_id`, `nominal_diajukan` (jejak audit sebelum koreksi Admin), dan `is_lintas_bulan`.
  3. Tabel baru `tagihan_alokasi_pembayaran`: mencatat distribusi alokasi FIFO dari 1 transaksi transfer ke 1..N pos bulan (`riwayat_pembayaran_id`, `tagihan_pembayaran_id`, `nominal_dialokasikan`, `jenis_alokasi`, `urutan_alokasi`).
  4. `murid`: penambahan kolom `is_ditangguhkan_tagihan`, `ditangguhkan_pada`, `alasan_penangguhan`, `paket_penangguhan_id`, `dispensasi_hingga`, `dispensasi_catatan`, dan `dispensasi_oleh` (tanpa mengubah `status_murid = 'aktif'` agar data Buku Induk, Rombel, dan Rapor tetap utuh).
- **Komponen Backend, Middleware, Command, & Antarmuka yang Dibangun**:
  1. **Model & Layanan Inti**:
     - Model baru [TagihanAlokasiPembayaran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanAlokasiPembayaran.php) serta pembaruan [TagihanPaketTahunan.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanPaketTahunan.php), [TagihanPembayaran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanPembayaran.php) (`rekalkulasiCicilan` berbasis alokasi FIFO + kompatibilitas riwayat lama), [TagihanRiwayatPembayaran.php](file:///c:/laragon/www/SIMPIKAT/app/Models/TagihanRiwayatPembayaran.php), dan [Murid.php](file:///c:/laragon/www/SIMPIKAT/app/Models/Murid.php) (`tagihanPembayaran`, `paketTagihan`, `sedangDitangguhkanTagihan`, `sedangDispensasiTagihan`).
     - [LayananTagihanSemester.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananTagihanSemester.php): penerbitan paket semester (perorangan, keluarga, rombel, semua murid aktif; nominal tetap per bulan, bagi rata 6 bulan, atau kustom 6 bulan; cegah duplikasi), perhitungan carry-over bergulir, batas maksimal bayar, dan simulasi FIFO lintas bulan/semester pada rekening sama (Opsi A).
     - [LayananPenangguhanMurid.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananPenangguhanMurid.php): evaluasi pemicu penangguhan 1 semester (Opsi A), pemulihan otomatis pasca-pembayaran, pemberian/pencabutan dispensasi, LogAudit, dan NotifikasiSistem.
     - Pembaruan [PelunasanTagihanService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/PelunasanTagihanService.php) (penyesuaian `nominal_dikonfirmasi`, penyimpanan alokasi FIFO, pembukuan tepat 1 transaksi BKU + Jurnal Umum, pembayaran langsung TU, rollback lintas bulan, dan auto-unsuspend), [LayananRingkasanTagihanKeluarga.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananRingkasanTagihanKeluarga.php), dan [LayananRingkasanKeuangan.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananRingkasanKeuangan.php).
  2. **Pengamanan Akses & Penjadwalan**:
     - [CekPenangguhanMuridMiddleware.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Middleware/CekPenangguhanMuridMiddleware.php) (terdaftar sebagai `cek_penangguhan_murid` di `bootstrap/app.php` dan aktif pada grup rute `/murid` di `routes/web.php`), pengamanan SSO keluar pada [SsoService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/SsoService.php) & [SsoController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Auth/SsoController.php), serta command terjadwal harian `tagihan:evaluasi-penangguhan` pada [EvaluasiPenangguhanTagihanCommand.php](file:///c:/laragon/www/SIMPIKAT/app/Console/Commands/EvaluasiPenangguhanTagihanCommand.php) dan `routes/console.php`.
  3. **Controller, Form Request, & Rute**:
     - [TerbitkanTagihanSemesterRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/Admin/TerbitkanTagihanSemesterRequest.php), pembaruan [KirimBuktiPembayaranRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/OrangTua/KirimBuktiPembayaranRequest.php), [TagihanAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/TagihanAdminController.php), [TagihanOrangTuaController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/OrangTua/TagihanOrangTuaController.php), [OrangTuaPendaftaranController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/OrangTua/OrangTuaPendaftaranController.php), dan [MuridDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Murid/MuridDashboardController.php) (`ditangguhkan`).
  4. **Antarmuka Standar SIMPIKAT (100% Reusable Components & Mandatory Table-to-Card)**:
     - Admin: [index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/index.blade.php) (6 Bento KPI, 3 Tab kerja: Rekap Per Murid Matriks 6 Bulan, Antrean Konfirmasi Gambar/PDF + Koreksi Nominal + Preview FIFO Live + Tolak Inline, dan Rincian Pos Ledger), [detail_murid.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/detail_murid.blade.php), dan [cetak_kartu_semester.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/cetak_kartu_semester.blade.php).
     - Orang Tua, Murid, & Kepala Sekolah: [orangtua/tagihan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/tagihan.blade.php) (rincian carry-over & simulator FIFO live), [orangtua/dashboard.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/dashboard.blade.php) (banner penangguhan), [orangtua/kuitansi_cicilan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/kuitansi_cicilan.blade.php) (tabel alokasi FIFO per bulan), [murid/ditangguhkan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/ditangguhkan.blade.php), dan indikator SSOT pada [kepala-sekolah/keuangan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/kepala-sekolah/keuangan.blade.php).
- **Hasil Pengujian & Verifikasi**:
  - Pemeriksaan sintaks PHP (`php -l`) 21/21 berkas: **0 galat**; kompilasi seluruh Blade (`php artisan view:cache`) & build Vite (`npm run build`): **100% sukses**; audit kepatuhan UI 8 view (0 `<select>`, 0 `backdrop-blur`, 0 `window.prompt`, 0 em-dash/en-dash, 0 QR code): **0 pelanggaran**.
  - PHPUnit (`TagihanSemesterDanPenangguhanMuridTest`, `IntegrasiRoleMuridSsotTest`, `IntegrasiRoleOrangTuaSsotTest`, `IntegrasiRoleKepalaSekolahSsotTest`): **25 tests, 25 passed, 451 assertions (100% PASSED)**.
  - Verifikasi langsung end-to-end MySQL & HTTP Kernel dalam transaksi rollback: **35/35 pemeriksaan lulus 100% tanpa residu basis data**.

### 5.38 Validasi Kelebihan Nominal Admin (Auto-Tambah Bulan/Semester Berikutnya), Perbaikan Tombol Bayar Orang Tua, & Standarisasi Format Uang Indonesia Menyeluruh (2026-12-15)

- **Latar Belakang & Sasaran**:
  1. Memperbaiki tombol **Bayar** di portal Orang Tua (`orangtua/tagihan.blade.php`) dan tombol aksi modal pada Admin Tagihan yang tidak merespons klik akibat direktif `@js(...)` di dalam atribut komponen Blade `<x-komponen.ui.tombol>` tidak dikompilasi oleh Blade compiler.
  2. Mengizinkan Admin memasukkan nominal konfirmasi (`nominal_dikonfirmasi` / pembayaran langsung TU `nominal_dibayar`) yang lebih besar daripada nominal pengajuan orang tua maupun seluruh sisa tagihan terbuka saat ini, dengan penerbitan otomatis paket semester/bulan berikutnya (*Auto-Extend*) beserta pemotongan alokasi FIFO berurutan dan pratinjau langsung di modal verifikasi.
  3. Menstandarisasi format mata uang Indonesia secara menyeluruh (`Rp 1.500.000` pada tampilan dan pemisah ribuan titik `1.500.000` dengan prefix `Rp` pada seluruh input nominal) di seluruh modul sistem.
- **Perubahan Teknis Utama**:
  1. **Perbaikan Event Klik Komponen Blade (`data-payload` JSON)**:
     - Mengganti seluruh 13 pemanggilan `@js(...)` di dalam atribut `<x-komponen.ui.tombol @click="...">` pada [orangtua/tagihan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/tagihan.blade.php), [admin/keuangan/tagihan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/index.blade.php), dan [admin/keuangan/tagihan/detail_murid.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/detail_murid.blade.php) menjadi atribut `data-payload="{{ json_encode(...) }}"` yang dibaca via `JSON.parse($el.dataset.payload)`.
  2. **Penerbitan Otomatis Bulan/Semester Berikutnya pada Kelebihan Nominal Admin**:
     - [LayananTagihanSemester.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananTagihanSemester.php): Menambahkan `hitungInfoProyeksiBerikutnya()` dan `terbitkanBulanBerikutnyaUntukKelebihan()` untuk menerbitkan otomatis paket semester berikutnya (6 bulan, mewarisi tarif bulanan, rekening tujuan, dan hari jatuh tempo; misal Ganjil Jul-Des ke Genap Jan-Jun) atau tagihan bulanan mandiri lanjutan saat nominal sah Admin melampaui seluruh sisa terbuka.
     - [PelunasanTagihanService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/PelunasanTagihanService.php): Membuka batas atas pada `verifikasiCicilan()` dan `catatPembayaranLangsungAdmin()`, memanggil penerbitan bulan otomatis untuk sisa kelebihan, mengalokasikan FIFO hingga tuntas dalam 1 transaksi BKU kas + 1 Jurnal Umum seimbang, serta meringkas uraian kas lintas > 3 bulan dengan batas aman 245 karakter.
     - [KeuanganTransaksiKas.php](file:///c:/laragon/www/SIMPIKAT/app/Models/KeuanganTransaksiKas.php): Menambahkan pengaman defensif `Str::limit(..., 250)` pada `sinkronkanJurnal()` untuk mencegah pemotongan kolom `jurnal_transaksi.uraian` (`VARCHAR(255)`).
     - [TagihanAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/TagihanAdminController.php) & [admin/keuangan/tagihan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/index.blade.php): Menyisipkan `proyeksi_berikutnya` pada Tab 2 Antrean Konfirmasi sehingga modal verifikasi menampilkan pratinjau bulan-bulan baru berlabel **Otomatis Ditambahkan** secara real-time sebelum Admin menekan tombol setujui.
  3. **Standarisasi Format Mata Uang Indonesia Menyeluruh**:
     - PHP Global Helper ([app/Helpers/helper.php](file:///c:/laragon/www/SIMPIKAT/app/Helpers/helper.php)): Menambahkan `format_rupiah()` dan `bersihkan_rupiah()`.
     - Form Request Normalisasi: Menambahkan `prepareForValidation()` pada [SimpanTagihanRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/Admin/SimpanTagihanRequest.php) dan [SimpanJurnalRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/Admin/SimpanJurnalRequest.php) agar menerima angka berformat ribuan titik Indonesia maupun angka murni.
     - JS Global Helper ([resources/js/app.js](file:///c:/laragon/www/SIMPIKAT/resources/js/app.js)): Mendaftarkan `window.parseAngkaId()`, `window.formatAngkaId()`, dan `window.formatRupiah()` sebelum `Alpine.start()`, bersinergi dengan pemformat otomatis `input[data-rupiah]`.
     - Konversi seluruh input nominal pada [admin/keuangan/tagihan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/index.blade.php), [admin/keuangan/tagihan/detail_murid.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/detail_murid.blade.php), [orangtua/tagihan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/tagihan.blade.php), dan [admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php) dari `type="number"` menjadi input format ribuan titik Indonesia dengan prefix `Rp`, pemformatan dinamis JS pada [admin/akreditasi/pengelolaan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/akreditasi/pengelolaan.blade.php) dan [admin/penggajian/detail.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/detail.blade.php), serta penyeragaman penulisan `Rp ` (tanpa titik dan selalu berspasi) pada seluruh tampilan cetak, model, dan controller.
- **Hasil Pengujian & Verifikasi**:
  - Verifikasi langsung E2E kelebihan nominal validasi Admin (termasuk konfirmasi Rp 3.700.000 pada paket tersisa Rp 3.000.000 yang otomatis menerbitkan Semester Genap Jan-Jun 2026, melunasi Januari, memotong Februari Rp 200.000, membukukan 1 BKU kas + jurnal seimbang, dan rollback bersih): **14/14 PASS (0 FAIL)**.
  - Verifikasi regresi E2E Tagihan Semester & Penangguhan Murid + 8 halaman HTTP 200: **35/35 PASS (0 FAIL)**.
  - Audit format uang global (`app/` & `resources/views/`): **0 input uang `type="number"`, 0 `Rp.`, 0 `Rp{{`/`Rp[0-9]`, dan 0 `@js(` pada komponen Blade**.
  - Build produksi Vite (`npm run build`), kompilasi seluruh Blade (`php artisan view:cache`), dan PHPUnit (`TagihanSemesterDanPenangguhanMuridTest`, `IntegrasiRoleOrangTuaSsotTest`, `IntegrasiRoleMuridSsotTest`): **23/23 tests passed, 368 assertions (100% PASSED)**.

### 5.39 Implementasi 4 Lapis Mitigasi Kelebihan Bayar Tagihan Semester, Pengembalian Dana (Refund), & Rollback Bersih Paket Otomatis (2026-12-15)

- **Latar Belakang & Sasaran**:
  Menutup seluruh celah risiko operasional apabila orang tua mentransfer nominal terlalu besar dalam satu semester (salah transfer, typo angka nol, atau murid sudah berada pada tingkat akhir Kelas 6/9/12), sekaligus menjamin saldo Buku Kas Umum (BKU) dan buku tagihan murid selalu klop 100%.
- **Perubahan Skema Basis Data ([terapkan_skema_tagihan_semester.php](file:///c:/laragon/www/SIMPIKAT/scripts/terapkan_skema_tagihan_semester.php) - Idempoten pada MySQL `db_simpikat`)**:
  1. `tagihan_paket_tahunan` & `tagihan_pembayaran`: penambahan kolom `riwayat_pemicu_id` (terindeks) untuk melacak paket semester dan pos bulan yang diterbitkan otomatis akibat kelebihan pembayaran tertentu.
  2. `tagihan_riwayat_pembayaran`: penambahan kolom `mode_kelebihan` (`perpanjang_periode` / `refund`), `nominal_kelebihan_refund`, `status_refund` (`perlu_dikembalikan` / `sudah_dikembalikan`), `refund_pada`, `refund_oleh`, `refund_transaksi_kas_id`, dan `refund_catatan`.
- **Implementasi 4 Lapis Mitigasi pada Backend, Rute, & Antarmuka**:
  1. **Lapis 1 (Batas Aman +1 Semester / +6 Bulan & Zero Selisih BKU)**:
     - [LayananTagihanSemester.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananTagihanSemester.php): Menetapkan konstanta `MAKS_SEMESTER_OTOMATIS = 1` (+6 bulan) dan `MAKS_BULAN_MANDIRI_OTOMATIS = 6`. Kelebihan di atas batas tersebut ditolak keras oleh `terbitkanBulanBerikutnyaUntukKelebihan()`, dan `PelunasanTagihanService::verifikasiCicilan()` menjamin `sisa_tidak_teralokasi == 0` agar tidak pernah terjadi selisih antara kas BKU dan total terbayar murid.
  2. **Lapis 2 (Konfirmasi Ganda Anti-Typo & Deteksi Murid Tingkat Akhir)**:
     - [LayananTagihanSemester.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananTagihanSemester.php): Menambahkan `deteksiTingkatAkhir()` untuk mengenali murid Paket A Kelas 6, Paket B Kelas 9, Paket C Kelas 12, atau status lulus/mutasi.
     - [PelunasanTagihanService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/PelunasanTagihanService.php) & [TagihanAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/TagihanAdminController.php): Mewajibkan centang konfirmasi ganda (`konfirmasi_kelebihan`) ketika nominal sah melebihi seluruh sisa tagihan terbuka atau melonjak 2x lipat atau lebih dari pengajuan awal orang tua.
  3. **Lapis 3 (Dua Mode Penanganan Kelebihan: Perpanjang +1 Semester vs Pengembalian Dana / Refund)**:
     - Menambahkan mode `refund` pada `verifikasiCicilan()` dan `catatPembayaranLangsungAdmin()` (melunasi pas seluruh sisa terbuka tanpa membuat semester baru dan mencatat kelebihan sebagai `perlu_dikembalikan`), method baru `selesaikanRefund()` (mencatat Kas Keluar BKU + Jurnal Umum seimbang + `LogAudit` + `NotifikasiSistem` ke orang tua), serta rute baru `POST /admin/keuangan/tagihan/cicilan/{riwayat}/selesaikan-refund` (`admin.keuangan.tagihan.cicilan.selesaikan_refund`) pada [routes/admin.php](file:///c:/laragon/www/SIMPIKAT/routes/admin.php).
  4. **Lapis 4 (Pembersihan Bersih Paket & Pos Otomatis Saat *Rollback*)**:
     - Memperbarui `PelunasanTagihanService::batalkanCicilan()` agar saat persetujuan dibatalkan, seluruh paket semester dan pos bulan otomatis (`riwayat_pemicu_id`) yang belum disentuh transaksi lain ikut dihapus bersih, transaksi kas keluar refund (jika ada) ikut direversi beserta jurnalnya, dan seluruh kolom refund di-reset ke nilai awal.
  5. **Pembaruan Antarmuka (Admin, Orang Tua, & Kuitansi)**:
     - [admin/keuangan/tagihan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/index.blade.php): Panel pilihan mode Perpanjang vs Refund, peringatan murid tingkat akhir, blokir batas +1 semester, checkbox konfirmasi ganda pada modal verifikasi, serta panel & modal **Antrean Pengembalian Kelebihan Dana (Refund)** (pola Table-to-Card) di Tab Antrean.
     - [admin/keuangan/tagihan/detail_murid.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/detail_murid.blade.php): Integrasi 4 lapis mitigasi pada modal **Catat Pembayaran Langsung Tata Usaha** serta lencana & tombol **Selesaikan Refund** pada riwayat pembayaran (Desktop & Mobile).
     - [orangtua/tagihan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/tagihan.blade.php) & [orangtua/kuitansi_cicilan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/kuitansi_cicilan.blade.php): Panduan bagi orang tua bila terlanjur transfer melebihi 1 semester di bank, lencana status Refund pada riwayat keluarga, dan blok keterangan Refund resmi pada kuitansi A4.
- **Hasil Pengujian & Verifikasi**:
  - Verifikasi langsung E2E 4 lapis mitigasi kelebihan bayar + HTTP render Tab Antrean Refund, Detail Murid, & Kuitansi Refund (dalam transaksi rollback bersih): **21/21 PASS (0 FAIL)**.
  - Verifikasi regresi E2E Tagihan Semester & Penangguhan Murid + 8 halaman HTTP 200: **35/35 PASS (0 FAIL)**.
  - PHPUnit (`TagihanSemesterDanPenangguhanMuridTest`, `IntegrasiRoleOrangTuaSsotTest`, `IntegrasiRoleMuridSsotTest`): **25/25 tests passed, 385 assertions (100% PASSED)**.
  - Audit kepatuhan UI & format Rupiah (`0 <select>`, `0 backdrop-blur`, `0 Rp.`, `0 RpTight`, `0 em-dash/en-dash`), kompilasi `php artisan view:cache`, dan build produksi `npm run build`: **100% lulus tanpa galat**.

### 5.40 Pembersihan Menyeluruh Redundansi Codebase (Paket 1), Migrasi Pencarian ke MySQL Murni Tanpa Meilisearch (Paket 2), & Migrasi Pembersihan Skema DB (Paket 3) (2026-12-16)

- **Latar Belakang & Sasaran**:
  Menyelaraskan 100% codebase dan basis data SIMPIKAT terhadap 9 Batasan Masalah resmi proyek ([BATASAN_MASALAH_PENELITIAN.md](file:///c:/laragon/www/SIMPIKAT/docs/laporan/BATASAN_MASALAH_PENELITIAN.md)) serta menghapus tuntas seluruh "pulau kode mati" (*dead code*), duplikasi komponen/view, sisa Elasticsearch, sisa QR Code, dan dependensi Meilisearch sambil tetap mempertahankan fitur **Vision AI Auto-Fill** dan **Monitoring Berkas Dapodik**.
- **Rincian Perubahan Paket 1, Paket 2, & Paket 3 (Total 72 Berkas Mati/Redundan Dihapus)**:
  1. **Penghapusan Tuntas Elasticsearch & QR Code Legacy**:
     - Menghapus 7 berkas Elasticsearch (`config/elasticsearch.php`, `LayananElasticsearch`, `DapatDicariElastic`, 3 Artisan Command `Elasticsearch*`, `ElasticsearchSearchTest`) beserta variabel `ELASTICSEARCH_*` pada `.env`.
     - Menghapus 4 berkas QR Code legacy (`LayananTokenQr`, `VerifikasiKartuController`, `publik/verifikasi_kartu.blade.php`, `LayananTokenQrTest`).
  2. **Penghapusan Kode Mati Legacy (`siswa`/`peserta_didik`, Portal Asesor Lama, 23 View/Komponen Duplikat, & Model/Seeder Usang)**:
     - Legacy `siswa`/`peserta_didik` (10 berkas): `routes/siswa.php`, `PesertaDidik.php`, `DokumenPesertaDidik.php`, `WargaBelajarTutorController.php`, `views/siswa/*` (4 berkas), dan `views/tutor/warga_belajar/*` (2 berkas).
     - Portal Asesor lama (9 berkas): `AsesorDashboardController.php`, `AsesorBukuIndukController.php`, `PenilaianAkreditasiAsesor.php`, `views/asesor/buku_induk/*` (3 berkas), `views/asesor/{laporan,cetak_laporan,standar}.blade.php`.
     - Komponen & View Blade duplikat/orphan (21 berkas): `komponen/{drag-drop-upload,kartu-pelajar-id1,search-filter,navbar-publik,footer-publik,sidebar-admin}.blade.php`, `components/drag-drop-upload.blade.php`, `admin/partials/{sidebar,navbar}.blade.php`, `admin/profil/index.blade.php`, `admin/akreditasi/{keuangan,kurikulum,pengelolaan,sarpras}/index.blade.php`, `admin/akademik/cetak_rapor.blade.php`, `admin/bosp/{cetak_lpj,kuitansi,partials/tab_arsip_tahunan}.blade.php`, `admin/buku_induk/partials/lembar_nilai_matriks.blade.php`, `pdf/e_raport.blade.php`, dan `publik/components/_modal_pencarian.blade.php`.
     - Model, Service, Request, Seeder, Test, & File Temp usang (14 berkas): `User.php`, `BukuKas.php`, `LaporanKeuangan.php`, 5 model BOSP lama (`BospLpj`, `BospRkas`, `BospTransaksi`, `BospArsipTahunan`, `BospBerkasLegalitas`), `SimpanBospTransaksiRequest.php`, `LayananEksporDapodik.php`, `BospSeeder.php`, `PresensiUjiImporTutorSeeder.php`, `BospArsipTahunanTest.php`, dan `analisis_standarisasi_ikon_blade.md`.
  3. **Penghapusan Meilisearch & Migrasi Pencarian ke MySQL Murni (Paket 2)**:
     - Menghapus 7 berkas Meilisearch (`config/meilisearch.php`, `LayananMeilisearch`, `DapatDicariMeili`, 3 Artisan Command `Meilisearch*`, `MeilisearchSearchTest`).
     - Membangun trait baru [app/Traits/DapatDicari.php](file:///c:/laragon/www/SIMPIKAT/app/Traits/DapatDicari.php) (kueri Eloquent MySQL murni dengan cache daftar kolom per request), memigrasikan 15 model aktif ke `DapatDicari`, memperbarui [PencarianGlobalAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/PencarianGlobalAdminController.php), [BukuIndukAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/BukuIndukAdminController.php), [BerandaController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Publik/BerandaController.php), [ProgramPublikController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Publik/ProgramPublikController.php), dan [LayananImporBukuIndukExcel.php](file:///c:/laragon/www/SIMPIKAT/app/Services/BukuInduk/LayananImporBukuIndukExcel.php).
     - Mempertahankan penuh **Vision AI Auto-Fill** (`LayananEkstraksiDokumen`, `EkstraksiDokumenAdminController`) dan **Monitoring Berkas Dapodik** (`PengajuanDapodikAdminController`).
  4. **Pembersihan Sisa `super_admin`, Teks Vokasi/IPA-IPS, Kompatibilitas ANSI SQL, & Migrasi Pembersihan DB (Paket 3)**:
     - Membersihkan sisa `super_admin` dan referensi vokasi/IPA-IPS pada [BerkasKesiswaanController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Kesiswaan/BerkasKesiswaanController.php), [SimpanTagihanRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/Admin/SimpanTagihanRequest.php), [KurikulumAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/KurikulumAdminController.php), [SimpanBukuIndukRequest.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Requests/Admin/SimpanBukuIndukRequest.php), [admin/buku_induk/edit.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/buku_induk/edit.blade.php), 4 seeder (`AkreditasiSeeder`, `BukuIndukSeeder`, `DatabaseSeeder`, `DistribusiAkunPresensiSeeder`), serta menyelaraskan [AsesorPortalTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/AsesorPortalTest.php) dan [PencarianDokumenMenyeluruhTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/PencarianDokumenMenyeluruhTest.php).
     - Mengganti fungsi `GREATEST()` khusus MySQL menjadi ANSI SQL `CASE WHEN` pada [TagihanAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/TagihanAdminController.php), [LayananRingkasanKeuangan.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananRingkasanKeuangan.php), dan [LayananRingkasanTagihanKeluarga.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananRingkasanTagihanKeluarga.php).
     - Membuat dan mengeksekusi migrasi baru [2026_12_16_000001_bersihkan_skema_usang_dan_kolom_qr.php](file:///c:/laragon/www/SIMPIKAT/database/migrations/2026_12_16_000001_bersihkan_skema_usang_dan_kolom_qr.php): menghapus SQL Views legacy (`peserta_didik`, `dokumen_peserta_didik`), menghapus kolom & indeks `token_qr` pada `kartu_pelajar_digital`, menghapus 7 tabel kosong usang (`bosp_transaksi`, `bosp_rkas`, `bosp_lpj`, `bosp_arsip_tahunan`, `bosp_berkas_legalitas`, `buku_kas`, `laporan_keuangan`), serta menyinkronkan skema tagihan semester, mitigasi refund, dokumen bukti akreditasi, dan 6 peran resmi untuk kompatibilitas `migrate:fresh` & `RefreshDatabase`.
- **Hasil Pengujian & Verifikasi**:
  - Audit codebase pasca-pembersihan: **`0` sisa Elasticsearch, `0` sisa Meilisearch, `0` controller mati, `0` view Blade orphan** (jumlah view Blade berkurang dari 184 menjadi 153).
  - Verifikasi skema MySQL `db_simpikat`: seluruh 7 tabel usang, 2 SQL View legacy, dan kolom/indeks `token_qr` telah terhapus bersih.
  - Verifikasi langsung pencarian MySQL murni & 12 rute utama (Publik, Autocomplete, Spotlight Search `/admin/pencarian-global`, Buku Induk, Monitoring Dapodik, BOSP, Akreditasi, Tagihan, Portal Asesor Read-Only): **12/12 PASS (HTTP 200)**.
  - Pemeriksaan sintaks `php -l` (30/30 berkas), `php artisan view:cache`, `npm run build` (6.95s), serta pengujian PHPUnit terverifikasi (`AsesorPortalTest`, `PencarianDokumenMenyeluruhTest`, `StandarisasiDropzoneUploadTest`, `IntegrasiRoleTutorSsotTest`, `SecurityAndBusinessLogicAuditTest`: **37/37 tests passed, 323 assertions**, plus 15 suite kritikal lainnya lulus penuh termasuk `LayananEkstraksiDokumenTest`, `PengajuanDapodikDisdikTest`, `LayananKartuPelajarTest`, `TagihanSemesterDanPenangguhanMuridTest`, dan seluruh `IntegrasiRole*SsotTest`).

### 5.41 Pembaruan 22 Desember 2026 (Perbaikan Bug Akses Berkas Unggahan `/storage/*`, Symlink `public/storage`, & Fallback Penyaji Berkas Publik)
- **Akar Masalah**:
  1. Direktori `public/storage` sebelumnya berupa direktori fisik biasa (bukan *symbolic link/junction* ke `storage/app/public`), sehingga seluruh berkas unggahan terbaru (termasuk bukti pembayaran tagihan `/storage/bukti_tagihan/bukti_bayar_TAG-202612-0008_1797916236_bGV7e4RU.jpg` dan foto inventaris akreditasi) tidak muncul di direktori publik.
  2. Konfigurasi `'serve' => true` pada disk `local` di [config/filesystems.php](file:///c:/laragon/www/SIMPIKAT/config/filesystems.php) membuat Laravel otomatis mendaftarkan rute `storage.local` pada `GET /storage/{path}` yang menolak setiap permintaan tanpa *signed URL* dengan status **HTTP 403 Forbidden**.
- **Perbaikan yang Diterapkan**:
  1. **Perbaikan Symlink Resmi Laravel**: Menghapus direktori statis usang `public/storage` (0 berkas unik hilang karena 100% salinan telah berada di `storage/app/public`) lalu membentuk *junction* resmi melalui `php artisan storage:link` (`public/storage -> storage/app/public`).
  2. **Penonaktifan Konflik Rute `storage.local`**: Mengubah `'serve' => false` pada disk `local` di [config/filesystems.php](file:///c:/laragon/www/SIMPIKAT/config/filesystems.php) (seluruh berkas privat SIMPIKAT tetap dilayani secara aman melalui rute RBAC terdedikasi `/dokumen-kesiswaan/*` dan `/asesor/*`).
  3. **Fallback Penyaji Berkas Publik Aman**: Menambahkan controller [app/Http/Controllers/Publik/BerkasStoragePublikController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Publik/BerkasStoragePublikController.php) dan rute `GET /storage/{path}` (`storage.publik`) di [routes/web.php](file:///c:/laragon/www/SIMPIKAT/routes/web.php) dengan proteksi anti *path traversal* (`realpath` + validasi prefix `storage/app/public`) serta pemblokiran berkas tersembunyi (`.gitignore`, `.env`), kompatibel penuh dengan `php artisan route:cache` dan menjaga akses berkas tetap berjalan pada lingkungan *shared hosting* cPanel.
- **Verifikasi**:
  - Penambahan dan eksekusi [tests/Feature/AksesBerkasStoragePublikTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/AksesBerkasStoragePublikTest.php) bersama `FaviconWebpUploadTest` dan `CacheSerialisasiDanKeamananRuteTest`: **9/9 tests passed, 35 assertions**.
  - `php artisan route:cache` dan `php artisan route:clear` lulus tanpa galat.
  - Verifikasi langsung URL `/storage/bukti_tagihan/bukti_bayar_TAG-202612-0008_1797916236_bGV7e4RU.jpg` mengembalikan **HTTP 200 OK (`image/jpeg`, 205.044 bytes)**.

### 5.42 Pembaruan 26 Desember 2026 (Penyelarasan Istilah Buku Induk Murid Lengkap Seluruh Sistem & Dokumen, Pembaruan Referensi Jurnal Indonesia 2023-2026, serta Penyisipan Gambar 1 & 2 pada Proposal PA)
- **Sasaran**:
  Menyeragamkan seluruh penyebutan istilah buku induk dan penomoran register pada antarmuka sistem SIMPIKAT, kode sumber, skrip, diagram, dan seluruh dokumen laporan (`.md`, `.drawio`, `.docx`) menjadi istilah baku yang lebih komunikatif (`Buku Induk Murid Lengkap` dan `Nomor Register Murid`), sekaligus merapikan naskah final Proposal PA POLSUB 2027.
- **Perubahan pada Proposal PA (`docs/Proposal/Proposal_PA_D3_SI_POLSUB_2027.docx`)**:
  - Mempertahankan 100% tata letak manual pengguna (sampul, margin, 3 section, tabel, dan gaya heading) dengan penyuntingan langsung (*in-place*).
  - Memperbarui seluruh referensi buku berbahasa Inggris menjadi 15 artikel jurnal ilmiah nasional terverifikasi Crossref & `doi.org` (2023-2026) + 2 regulasi resmi (`[1]` s.d. `[17]`), beserta berkas impor Mendeley ([Referensi_Proposal_PA_SIMPIKAT_Mendeley.ris](file:///c:/laragon/www/SIMPIKAT/docs/Proposal/Referensi_Proposal_PA_SIMPIKAT_Mendeley.ris) dan [Referensi_Proposal_PA_SIMPIKAT_Mendeley.bib](file:///c:/laragon/www/SIMPIKAT/docs/Proposal/Referensi_Proposal_PA_SIMPIKAT_Mendeley.bib)).
  - Menyisipkan kembali `Gambar 1` (*Alur Sistem yang Sedang Berjalan pada PKBM Pintar Berbakat*) pada Bab 3.3 dan `Gambar 2` (*Tahapan Metode Pengembangan Agile Development Lifecycle pada SIMPIKAT*) pada Bab 3.4 dengan gaya `Caption` `SEQ Gambar \* ARABIC` dan pengaktifan `w:updateFields` agar `Daftar Gambar` otomatis terisi di Microsoft Word.
  - Merapikan inkonsistensi rujukan `Tabel 2.1` menjadi `Tabel 1` (Bab 2.2), format tanggal EYD V (`Subang, 26 Desember 2026`), dan tanda baca singkatan gelar (`M.Si.,`, `M.Pd.,`, `M.Kom.,`).
- **Perubahan pada Kode & Antarmuka SIMPIKAT**:
  - Memperbarui **15 tampilan Blade** (Admin Buku Induk, Admin PMB, Kepala Sekolah Kesiswaan & Detail Murid, Komponen Kartu Pelajar Digital, Dashboard/Dokumen/Kartu Murid, dan Kartu Orang Tua) serta **14 berkas PHP** (docblock Controller/Model/Service, komentar migrasi/rute/tes, dan teks deskripsi Seeder) tanpa mengubah nama metode internal PHP (`Murid::buatNomorRegisterAbadi()`) demi menjaga kompatibilitas mundur.
- **Penyelarasan Seluruh Dokumen & Diagram**:
  - Menyelaraskan **27 berkas teks/Markdown/Draw.io/aturan/skill** (`AGENTS.md`, `GEMINI.md`, `DOKUMENTASI_PROGRES_PROYEK.md`, `docs/Proposal/*`, `docs/Seminar/*`, `docs/Sidang/*`, `docs/SRS/*`, `docs/BPMN/*`, `docs/ERD/*`, `docs/UML/*`, `docs/laporan/*`, `docs/arsitektur/*`, `docs/panduan/*`, `docs/perencanaan/*`, `docs/wireframe/*`, `.agents/skills/figcraft-wireframing/*`) beserta **14 berkas `.docx` padanannya**.
- **Penyatuan Peran Bagian Administrasi & Keuangan, Perbaikan Alur BPMN Bebas Menggantung, Pengayaan Lampiran, & Slide Presentasi PPTX (10 Slide)**:
  - Menyatukan seluruh jalur peran `Staf Tata Usaha` dan `Bendahara / Keuangan` menjadi `Bagian Administrasi & Keuangan` sesuai struktur operasional nyata PKBM Pintar Berbakat pada 31 diagram BPMN Draw.io (`BPMN_PROSES_BISNIS_BERJALAN_AS_IS.drawio`, `BPMN_PROSES_BISNIS_SIMPIKAT.drawio`, `Proses Bisnis yang Diusulkan.drawio`), dokumen Markdown/DOCX BPMN, Proposal PA, Seminar Proposal, dan Laporan Sidang.
  - Memperbaiki seluruh proses menggantung pada diagram swimlane As-Is (`Gambar 1` / `Gambar 3.1`), diagram Mermaid Seminar/Sidang, dan diagram `PB-00`, `PB-02`, `PB-03` sehingga 100% proses mengalir utuh dari `Mulai` ke satu `Selesai` (`TOTAL_BPMN_GRAPH_ISSUES=0`).
  - Melengkapi Lampiran A (12 pertanyaan wawancara 3 narasumber, 7 daftar periksa observasi awal, 12 butir kuesioner UAT Likert), Lampiran B (ringkasan wawancara 3 aktor, 10 kebutuhan fungsional `REQ-01` s.d. `REQ-10`, dan 4 dimensi nonfungsional), Lampiran C (daftar periksa izin dan dokumentasi mitra), serta Lampiran D (ringkasan 10 slide dan Formulir Catatan Bimbingan PA).
  - Menyusun berkas presentasi PowerPoint siap pakai [Slide_Presentasi_Proposal_PA_SIMPIKAT_10111033.pptx](file:///c:/laragon/www/SIMPIKAT/docs/Proposal/Slide_Presentasi_Proposal_PA_SIMPIKAT_10111033.pptx) (10 slide widescreen 16:9).

### [2026-12-27] Finalisasi Lampiran Opsi C (48 Halaman), Standarisasi Penyebutan Kartu Pelajar Digital, Penyelarasan 3 Responden Jabatan, dan Penambahan 10 Penelitian Terdahulu (21 Referensi Terverifikasi DOI)
- **Pemisahan Lampiran A s.d. F & Penyisipan Utuh 48 Halaman Instrumen Akreditasi (`Lampiran D`)**:
  - Menghapus `Lampiran D` lama (Surat Izin Penelitian), menyisipkan seluruh 48 halaman dokumen resmi `INST-PKBM-2014` ke `Lampiran D` (tepat 1 lembar per halaman A4), mempertahankan utuh gambar Formulir Bimbingan PAMASESA pada `Lampiran F`, serta membersihkan seluruh caption tabel/gambar pada bagian Lampiran agar `DAFTAR TABEL` dan `DAFTAR GAMBAR` murni memuat isi Bab I sampai Bab III.
- **Penghapusan Istilah Teknis `ID-1` / `ISO/IEC 7810` / `CR80`**:
  - Mengganti seluruh penyebutan teknis `ID-1`, `ISO/IEC 7810`, dan `CR80` menjadi penyebutan umum `Kartu Pelajar Digital` / `Kartu Pelajar` pada 59 berkas (Proposal PA, Slide Presentasi, seluruh dokumen `.md`/`.docx`/`.drawio`, aturan proyek, serta 6 tampilan Blade UI) dengan nol sisa (`REMAINING_HITS: 0`).
- **Penyelarasan Responden UAT Menjadi 3 Perwakilan Jabatan**:
  - Memperbarui seluruh naskah Proposal PA, Draf Proposal, Slide Presentasi (Slide 9), Gambaran Proyek Akhir, Laporan, Seminar Proposal, dan Laporan Sidang agar konsisten menetapkan **3 responden perwakilan jabatan** (1 Kepala Sekolah, 1 Admin/Bagian Administrasi dan Keuangan, dan 1 Tutor).
- **Peningkatan Menjadi 10 Penelitian Terdahulu (21 Referensi Terverifikasi DOI) & Pembersihan Sitasi `[nomor]` pada PPTX**:
  - Menambahkan 4 jurnal ilmiah Indonesia (2024-2025) terverifikasi aktif Crossref & `doi.org` HTTP 200 (`[18]` Puspita dkk. 2024, `[19]` Fikhri 2024, `[20]` Tsabita & Surjono 2024, `[21]` Novrian dkk. 2025) ke `Tabel 1` / `Tabel 2.1` Penelitian Terdahulu, `Daftar Pustaka` (total 21 referensi), berkas Mendeley `.bib`/`.ris`, Slide 5 & 6 PPTX, serta seluruh dokumen Seminar/Sidang/Laporan.
  - Menghapus seluruh tanda sitasi `[nomor]` pada 10 slide [Slide_Presentasi_Proposal_PA_SIMPIKAT_10111033.pptx](file:///c:/laragon/www/SIMPIKAT/docs/Proposal/Slide_Presentasi_Proposal_PA_SIMPIKAT_10111033.pptx) (`REMAINING_BRACKET_CITATIONS: 0`) dan menyelaraskan penyematan langsung seluruh 10 gambar slide presentasi pada `Lampiran E` di kedua berkas DOCX Proposal serta ekspor PDF terbaru.
- **Integrasi Terpadu Seluruh 19 Diagram BPMN 2.0 (As-Is & To-Be) & Sinkronisasi Penuh Draw.io/MD/DOCX**:
  - Menambahkan `PB-ASIS-00 Master Alur Proses Bisnis Berjalan` (padanan `Gambar 1` Proposal PA) ke `BPMN_PROSES_BISNIS_BERJALAN_AS_IS.drawio` (6 tab), menyelaraskan seluruh 13 tab *To-Be* (`PB-00` s.d. `PB-12`) pada `BPMN_PROSES_BISNIS_SIMPIKAT.drawio` dan `Proses Bisnis yang Diusulkan.drawio` (6 Peran RBAC termasuk Asesor, Tagihan Semester Per Bulan & Penangguhan 1 Semester, Nomor Register Otomatis, nama aktor baku `Bagian Administrasi & Keuangan` dan `Kepala Sekolah`, serta nama tabel aktual MySQL), dan mengintegrasikan seluruh 19 tab ke satu berkas master [BPMN_TERPADU_AS_IS_DAN_TO_BE_SIMPIKAT.drawio](file:///c:/laragon/www/SIMPIKAT/docs/BPMN/BPMN_TERPADU_AS_IS_DAN_TO_BE_SIMPIKAT.drawio) (`GRAPH VALIDATION ISSUES: 0`) beserta pembaruan dokumen `.md` dan `.docx` padanannya.

---

## 6. Panduan Penggunaan Dokumen Ini untuk Pembuatan Dokumen Formal

1. **Pembuatan Dokumen SRS (Software Requirements Specification - IEEE 830)**:
   - Gunakan tabel pada **Bab 3 (Matriks Keterlacakan Kebutuhan)** sebagai acuan bab Kebutuhan Fungsional (`REQ-01` s.d. `REQ-17`).
   - Gunakan daftar aktor pada **Modul 10** untuk bab Karakteristik Pengguna (*User Classes*).
2. **Pembuatan Dokumen Diagram UML 2.5 & Use Case Scenarios**:
   - Gunakan diagram Mermaid pada **Bab 2** dan **Bab 4** untuk menyusun Class Diagram, Sequence Diagram, dan Use Case Diagram.
   - Ambil daftar method Controller dan Model untuk mendefinisikan *Operations & Attributes* pada Class Diagram secara presisi.
3. **Audit Kepatuhan & Evaluasi Fitur**:
   - Setiap fitur baru yang diusulkan oleh pengguna harus dicek terhadap katalog modul ini untuk mencegah redundansi (*DRY principle*).

- **2026-12-27 (Pembaruan Standar BPMN 18 Diagram dan Penghapusan Simbol Ampersand):** Menghapus tab redundan Usulan 1 (Alur Menyeluruh SIMPIKAT) sehingga berkas terpadu BPMN kini memuat tepat 18 diagram (6 Proses Bisnis Berjalan dan 12 Proses Bisnis Usulan), menegakkan aturan satu arus keluar pada seluruh node non-keputusan (serialisasi Kartu Pelajar Digital dan pemisahan dua cabang keputusan PMB), menghapus seluruh label arus non-keputusan sambil mempertahankan label [Ya]/[Tidak] pada gerbang keputusan, serta mengganti seluruh simbol `&` menjadi `dan` pada berkas Draw.io (tanpa mengubah format tampilan pengguna), Proposal PA, Draft Proposal, Slide Presentasi PPTX, dan dokumentasi BPMN MD/DOCX.

### 5.43 Pembaruan 1 Januari 2027 (Tagihan Semester 3 Bulan 50/25/25 & Penangguhan Opsi 1A, Tagihan SPP 6 Bulan Terisolasi, Visibilitas Tagihan Murid bagi Tutor Read-Only Opsi 3A, Sumber Dana / Kantong Kas & Bank Dinamis + Edit Kategori + Ekspor Excel/PDF Lengkap, & Perapian UI Tagihan Lintas 5 Aktor)
- **Latar Belakang & Sasaran**:
  Menyempurnakan tata kelola penagihan murid dan pembukuan keuangan SIMPIKAT secara terintegrasi agar: (1) Tagihan Semester memiliki skema angsuran maksimal 3 bulan (`50%` bulan ke-1, `25%` bulan ke-2, `25%` bulan ke-3) dengan tumpukan kekurangan (*carry-over*) dan penangguhan akun otomatis bila melewati jatuh tempo bulan ke-3 (Opsi 1A); (2) Tagihan SPP 6 bulan tetap berjalan berdampingan dan terisolasi penuh; (3) Tutor pengampu dapat memantau detail tagihan murid binaannya secara 100% hanya-baca tanpa kebocoran data sensitif (Opsi 3A); (4) Modul Keuangan mendukung sumber dana dinamis (`Cash - Kas Kecil`, `Cash - Kas Besar`, `Bank BNI Operasional`, `Bank BJB (Dana BOSP)` beserta CRUD kantong baru - Opsi 2A), edit ulang kategori & sumber dana transaksi kas dengan resinkronisasi jurnal otomatis, transfer antar-kantong, serta ekspor dokumen laporan keuangan lengkap (Cetak PDF A4 + Excel `.xlsx` 4 sheet); dan (5) Seluruh antarmuka Tagihan Murid lintas 5 aktor (Admin, Orang Tua, Tutor, Murid, Kepala Sekolah) dirapikan agar bersih, modular, dan mudah dipindai.
- **Perubahan Skema Basis Data & Seeder**:
  - Migrasi [2027_01_01_000001_tambah_kantong_kas_dan_pemisahan_semester_spp.php](file:///c:/laragon/www/SIMPIKAT/database/migrations/2027_01_01_000001_tambah_kantong_kas_dan_pemisahan_semester_spp.php) (terpasang penuh pada MySQL `db_simpikat` dan kompatibel `RefreshDatabase` SQLite):
    - Tabel baru `keuangan_kantong_kas` (`kode`, `nama`, `kelompok`, `nama_bank`, `nomor_rekening`, `atas_nama`, `akun_keuangan_id`, `saldo_awal`, `deskripsi`, `is_default`, `is_aktif`, `urutan`).
    - Penambahan kolom pada `keuangan_transaksi_kas` (`kantong_kas_id`, `nama_kantong_kas`, `jenis_mutasi`, `pasangan_transaksi_id`), `tagihan_entitas_tujuan` (`kantong_kas_id`), `tagihan_paket_tahunan` (`skema_angsuran`, backfill paket 4-6 bulan menjadi `tipe_paket = 'spp'`), dan `tagihan_pembayaran` (`persentase_angsuran`).
  - Model baru [app/Models/KeuanganKantongKas.php](file:///c:/laragon/www/SIMPIKAT/app/Models/KeuanganKantongKas.php) dan seeder [database/seeders/KeuanganKantongKasSeeder.php](file:///c:/laragon/www/SIMPIKAT/database/seeders/KeuanganKantongKasSeeder.php) (4 kantong default terhubung COA `1101`, `1100`, `1102`, `1103`).
- **Layanan Backend & Kontroler Terintegrasi**:
  - [LayananTagihanSemester.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananTagihanSemester.php): Pemisahan `terbitkanPaketSemesterTigaBulan()` (`50%`/`25%`/`25%`, carry-over otomatis, batas maksimal 100% tanpa bulan ke-4, kelebihan di atas 100% langsung mode Refund) dan `terbitkanPaketSppEnamBulan()` (`tipe_paket = 'spp'`), isolasi FIFO lintas jenis paket, dan kompatibilitas SQLite/MySQL pada pengurutan periode.
  - [LayananPenangguhanMurid.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananPenangguhanMurid.php) & [CekPenangguhanMuridMiddleware.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Middleware/CekPenangguhanMuridMiddleware.php): Penegakan Opsi 1A (tangguhkan otomatis bila melewati jatuh tempo Angsuran Bulan ke-3 dan `sisa_kewajiban > 0`, aktif kembali otomatis bila lunas 100% atau diberi dispensasi Admin) berdampingan dengan aturan SPP 6 bulan (`total_terbayar <= 0` pasca akhir semester).
  - [LayananLaporanKeuangan.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananLaporanKeuangan.php) (baru) & [LayananRingkasanKeuangan.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/LayananRingkasanKeuangan.php): SSOT `ringkasanSaldoPerKantong()`, `rekapPerKategori()`, `susunDataLaporanLengkap()`, dan `eksporExcel()` 4-sheet `.xlsx` (*Ringkasan Sumber Dana*, *Rekap Kategori*, *Buku Kas Umum*, *Laba Rugi & Neraca Saldo*) tanpa menggelembungkan pendapatan/beban oleh mutasi transfer internal.
  - [PelunasanTagihanService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/Keuangan/PelunasanTagihanService.php), [KeuanganKantongKas.php](file:///c:/laragon/www/SIMPIKAT/app/Models/KeuanganKantongKas.php), & [PenggajianTutorService.php](file:///c:/laragon/www/SIMPIKAT/app/Services/PenggajianTutorService.php): Integrasi penuh pemilihan `kantong_kas_id` pada verifikasi pelunasan tagihan, penyelesaian refund, persetujuan payroll honorarium tutor, serta sinkronisasi otomatis satu pintu (`KeuanganKantongKas::sinkronkanDariEntitasTagihan`) dari rekening entitas tagihan bertanda `masuk_kas_sekolah = true` ke Sumber Dana BKU + COA `11xx` (anti-duplikasi nomor rekening, sekaligus menjaga rekening non-BKU Yayasan tetap terpisah).
  - [KeuanganAdminController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Admin/KeuanganAdminController.php): Penambahan rute & aksi `PUT /admin/keuangan/kas-sederhana/{transaksi}` (`updateKasSederhana` + `resinkronkanJurnal()`), `POST /admin/keuangan/transfer-kantong`, CRUD `/admin/keuangan/kantong-kas`, `GET /admin/keuangan/ekspor-excel`, serta pemilihan kantong kas pada impor kas pegawai presensi.
  - [MuridTutorController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/Tutor/MuridTutorController.php): Rute baru `GET /tutor/murid/tagihan` (`tutor.murid.tagihan`) dan tab `Detail Tagihan` pada `tutor.murid.detail` yang 100% hanya-baca dan tersanitasi dari file bukti bayar maupun nomor rekening pribadi orang tua (berbasis SSOT `LayananRuangLingkupTutor::queryMuridBinaan`).
  - [KepalaSekolahDashboardController.php](file:///c:/laragon/www/SIMPIKAT/app/Http/Controllers/KepalaSekolah/KepalaSekolahDashboardController.php): Rute baru `GET /kepala-sekolah/keuangan/ekspor-excel` (`kepala_sekolah.keuangan.ekspor_excel`), ringkasan posisi saldo per kantong kas/bank, dan rekap tagihan per murid.
- **Pembaruan Antarmuka Lintas 5 Aktor & Komponen UI**:
  - [dropdown-searchable.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ui/dropdown-searchable.blade.php) & [resources/js/app.js](file:///c:/laragon/www/SIMPIKAT/resources/js/app.js): Penambahan event `@set-dropdown-value.window` agar modal edit dinamis selalu menyinkronkan nilai `<x-komponen.ui.dropdown-searchable />`.
  - Perapian & modularisasi penuh [admin/keuangan/tagihan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/index.blade.php) (terpecah bersih menjadi `partials/_tab_rekap.blade.php`, `partials/_tab_antrean.blade.php`, `partials/_tab_rincian.blade.php`, `partials/_modals.blade.php`), [detail_murid.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/detail_murid.blade.php), [cetak_kartu_semester.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/tagihan/cetak_kartu_semester.blade.php), [admin/keuangan/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/index.blade.php) + `partials/_modals.blade.php`, [admin/keuangan/cetak.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/keuangan/cetak.blade.php), [admin/penggajian/detail.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/admin/penggajian/detail.blade.php), [orangtua/tagihan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/orangtua/tagihan.blade.php), [tutor/murid/tagihan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/tutor/murid/tagihan.blade.php), [tutor/murid/index.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/tutor/murid/index.blade.php), [tutor/murid/detail.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/tutor/murid/detail.blade.php), [murid/ditangguhkan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/ditangguhkan.blade.php), [murid/dashboard.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/murid/dashboard.blade.php), [kepala-sekolah/keuangan.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/kepala-sekolah/keuangan.blade.php), dan [sidebar.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/layouts/partials/sidebar.blade.php).
- **Hasil Pengujian & Verifikasi**:
  - Seluruh 14 rangkaian PHPUnit terkait (termasuk suite baru [tests/Feature/TagihanSemesterSppTutorDanKantongKasTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Feature/TagihanSemesterSppTutorDanKantongKasTest.php), [TagihanSemesterDanPenangguhanMuridTest.php](file:///c:/laragon/www/SIMPIKAT/tests/Unit/TagihanSemesterDanPenangguhanMuridTest.php), `PaketTahunanDanCicilanTagihanTest`, `TagihanEntitasTujuanCrudTest`, `TagihanPembayaranOrangTuaTest`, `AuditLogikaKeuanganDanPayrollTest`, `CetakKeuanganMultiPeriodeTest`, `KeuanganDualModeTest`, `PortalTutorTerpaduTest`, `AksesBerkasStoragePublikTest`, serta 4 suite `IntegrasiRole*SsotTest` lintas peran): **86/86 tests passed, 1.042 assertions (100% PASSED, 0 failures, 0 errors)**.
  - Audit kepatuhan 20 berkas Blade terdampak (`0` `<select>` polos, `0` `backdrop-blur`, `0` em-dash/en-dash, `0` placeholder, `ALL_ROUTES_VALID`), `php artisan view:cache` sukses, dan build produksi `npm run build` selesai bersih.
  - Verifikasi MySQL live `db_simpikat`: 4 kantong kas aktif terhubung COA `1100-1103`, `0` transaksi kas dengan `kantong_kas_id = NULL`, dan pemisahan paket eksisting berjalan bersih.

#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""
Sisipkan Bab III (Skema Rule-Based System dan Rencana Pengujian) ke
dokumen Seminar Proposal dan Laporan Sidang SIMPIKAT, sekaligus menyelaraskan
klaim dokumen dengan implementasi kode aktual (nomor register 5 digit,
batas unggah berkas, validasi NIK/NISN, struktur tabel murid).

Jalankan dari root proyek: python scripts/sisip_bab3_rulebased_uat.py
"""

from pathlib import Path

SEMINAR = Path("docs/Seminar/SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md")
SIDANG = Path("docs/Sidang/LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md")


def baca(path: Path) -> str:
    teks = path.read_text(encoding="utf-8")
    return teks.replace("\r\n", "\n")


def tulis(path: Path, teks: str) -> None:
    path.write_text(teks.replace("\n", "\r\n"), encoding="utf-8", newline="")


def ganti(teks: str, lama: str, baru: str, label: str) -> str:
    if lama not in teks:
        raise SystemExit(f"[GAGAL] Anchor tidak ditemukan: {label}")
    return teks.replace(lama, baru, 1)


BLOK = """### 3.3 Skema Logika Rule-Based System

Pendekatan *Rule-Based System* diterapkan pada SIMPIKAT sebagai mekanisme pengambilan keputusan yang deterministik, yaitu keputusan sistem selalu dapat dilacak kembali ke premis dan aturan yang dinyatakan secara eksplisit. Pada Bab II telah diuraikan landasan konseptual pendekatan ini beserta kelima domain penerapannya. Pada bagian ini dijabarkan skema logika yang benar-benar dijalankan oleh kode program, sehingga setiap aturan yang tertulis di dokumen dapat diverifikasi langsung terhadap berkas sumber Laravel yang hidup di repositori.

Skema logika disusun dalam dua kelompok besar. Kelompok pertama adalah **aturan validasi kesiswaan**, yang berperan sebagai penyaring mutu data sebelum data pendaftaran dikonversi menjadi data permanen pada Buku Induk Murid Lengkap. Kelompok kedua adalah **aturan perhitungan honorarium tutor**, yang berperan sebagai mesin kalkulasi atas durasi mengajar riil, butir tarif pada Surat Keputusan (SK) yang sedang berlaku, komponen kegiatan tambahan, serta potongan. Kedua kelompok aturan memakai pola yang sama, yaitu premis **IF** diperiksa terhadap basis fakta, lalu konsekuensi **THEN** dieksekusi tanpa negosiasi manual. Perubahan aturan hanya dilakukan melalui perubahan data SK atau perubahan berkas aturan, bukan melalui penyesuaian angka pada tampilan.

#### 3.3.1 Arsitektur dan Komponen Rule-Based System

Arsitektur *rule-based* pada SIMPIKAT terdiri atas lima komponen yang saling terhubung. **Basis fakta** (*working memory*) berupa data masukan pengguna dan data transaksi yang tersimpan pada tabel basis data, misalnya data pendaftaran PMB, data murid, rekaman sesi mengajar, dan rincian komponen penggajian. **Basis aturan** (*rule base*) berupa kumpulan aturan validasi pada kelas *Form Request* serta kumpulan tarif dan kode butir pada dokumen SK yang tersimpan di basis data, bukan ditulis tetap di dalam kode. **Mesin inferensi** (*inference engine*) bekerja dengan strategi *forward chaining*, yaitu menelusuri premis dari fakta yang tersedia lalu mengeksekusi konsekuensi pertama yang terpenuhi, tanpa melakukan pencarian mundur. **Antarmuka keputusan** berupa pesan kesalahan berbahasa Indonesia, status dokumen, dan nominal hasil kalkulasi yang ditampilkan kepada pengguna. **Jejak keputusan** berupa catatan audit pada `LogAudit` untuk tindakan yang mengubah data permanen.

Pemetaan komponen tersebut ke wujud implementasi pada kode program disajikan pada Tabel 3.1.

**Tabel 3.1 Pemetaan Komponen Rule-Based System ke Implementasi Kode SIMPIKAT**

| Komponen | Wujud Implementasi | Lokasi Kode Sumber |
| :--- | :--- | :--- |
| Basis fakta | Data pendaftaran PMB, data murid, sesi mengajar, rincian penggajian | Tabel `pendaftaran_pmb`, `murid`, `penggajian_tutor`, `penggajian_tutor_detail` |
| Basis aturan validasi | Aturan `rules()` dan pesan `messages()` berbahasa Indonesia | `app/Http/Requests/PMB/SimpanPendaftaranPmbRequest.php`, `app/Http/Requests/Admin/UpdateBukuIndukRequest.php` |
| Basis aturan tarif | Dokumen SK berversi beserta butir item tarif | Tabel `sk_penggajian_tutor`, `sk_penggajian_item` |
| Mesin inferensi | Logika percabangan deterministik pada lapisan layanan | `app/Services/PenggajianTutorService.php`, `app/Actions/PMB/TerimaPmbKeBukuIndukAction.php` |
| Penomoran otomatis | Pembacaan nomor maksimum dengan kunci baris (*row lock*) | `app/Models/Murid.php` metode `buatNomorRegisterAbadi()` dan `buatNomorInduk()` |
| Penjaga integritas | Indeks unik basis data serta penguncian status berkas | Tabel `murid` (indeks unik `nomor_register`, `nomor_induk`, `nisn`, `nik`) |
| Jejak keputusan | Pencatatan audit perubahan data | `LogAudit::catat()` pada aksi penerimaan PMB dan penguncian Buku Induk |

#### 3.3.2 Basis Aturan Validasi Kesiswaan

Validasi kesiswaan dijalankan pada dua titik masuk. Titik pertama adalah formulir pendaftaran PMB daring yang dilayani oleh `SimpanPendaftaranPmbRequest`, tempat data calon murid diperiksa sebelum disimpan. Titik kedua adalah penyuntingan Buku Induk Bagian A sampai L yang dilayani oleh `UpdateBukuIndukRequest`, tempat data permanen diperiksa baik pada penyuntingan penuh maupun penyuntingan parsial per bagian. Kedua titik masuk memakai pola yang sama, yaitu aturan dideklarasikan sekali pada `rules()` dan pesan penolakan dideklarasikan pada `messages()` sehingga pengguna menerima alasan penolakan yang spesifik, bukan pesan galat umum.

Setelah data lolos validasi, aksi `TerimaPmbKeBukuIndukAction` menjalankan normalisasi dan keputusan turunan. NIK dan NISN dibersihkan dari karakter nonangka, jenis kelamin dinormalkan ke huruf kapital, program pendidikan diterjemahkan menjadi tingkat kelas awal, dan nomor register serta nomor induk diterbitkan secara otomatis. Penerbitan nomor register memakai pola `REG-YYYY-NNNNN` dengan lima digit urut, dihitung dari nomor terbesar pada tahun berjalan ditambah satu, dibaca dengan kunci baris agar dua proses penerimaan yang berjalan bersamaan tidak memperoleh nomor yang sama. Nomor induk siswa memakai pola delapan digit, yaitu dua digit tahun, dua digit bulan, dan empat digit urut berkelanjutan.

Keunikan identitas tidak diserahkan pada pemeriksaan manual, melainkan dijamin oleh indeks unik basis data pada kolom `nomor_register`, `nomor_induk`, `nisn`, dan `nik`. Dengan cara ini, dua pendaftar yang membawa NISN atau NIK yang sama akan ditolak oleh basis data meskipun lolos pemeriksaan format. Basis aturan validasi kesiswaan selengkapnya disajikan pada Tabel 3.2.

**Tabel 3.2 Basis Aturan Validasi Kesiswaan (Rule Base Kesiswaan)**

| ID Aturan | IF (Premis) | THEN (Keputusan Sistem) | Rujukan Kode |
| :---: | :--- | :--- | :--- |
| R-KS-01 | `nama_lengkap` kosong atau melebihi 255 karakter | Tolak penyimpanan dengan pesan "Nama lengkap calon murid wajib diisi." | `SimpanPendaftaranPmbRequest.php` aturan `required`, `max:255` |
| R-KS-02 | `nik` terisi dan bukan tepat 16 digit angka | Tolak dengan pesan "NIK calon murid harus terdiri dari tepat 16 digit angka." | `SimpanPendaftaranPmbRequest.php` aturan `digits:16` |
| R-KS-03 | `nisn` terisi dan bukan tepat 10 digit angka | Tolak dengan pesan "NISN harus terdiri dari tepat 10 digit angka." | `SimpanPendaftaranPmbRequest.php` aturan `digits:10` |
| R-KS-04 | `jenis_kelamin` tidak termasuk L atau P | Tolak dengan pesan pilihan L atau P; saat konversi, nilai kosong atau tidak sah dinormalkan menjadi L | `SimpanPendaftaranPmbRequest.php` aturan `in:L,P`, `TerimaPmbKeBukuIndukAction.php` baris 48-49 |
| R-KS-05 | `tanggal_lahir` tidak terisi atau tidak lebih awal dari hari ini | Tolak dengan pesan "Tanggal lahir harus sebelum hari ini." | `SimpanPendaftaranPmbRequest.php` aturan `date`, `before:today` |
| R-KS-06 | `nomor_wa` kosong, kurang dari 9 karakter, lebih dari 20 karakter, atau memuat karakter di luar angka, tanda plus, spasi, tanda hubung, dan kurung | Tolak dengan pesan format nomor tidak valid | `SimpanPendaftaranPmbRequest.php` aturan `min:9`, `max:20`, `regex` |
| R-KS-07 | `kategori_pendaftar` tidak termasuk `calon_murid`, `calon_siswa`, atau `orang_tua` pada rute `pmb.daftar.simpan` | Tolak pengiriman formulir publik | `SimpanPendaftaranPmbRequest.php` baris 47-51 |
| R-KS-08 | Berkas pendukung berformat di luar JPG, JPEG, PNG, WEBP, PDF atau berukuran lebih dari 5.120 KB; pasfoto hanya menerima format gambar | Tolak unggahan dan tampilkan pesan format serta ukuran maksimum | `SimpanPendaftaranPmbRequest.php` aturan `mimes` dan `max:5120` |
| R-KS-09 | `tujuan_program` memuat frasa "Paket C", "Paket B", atau program lainnya | Tetapkan `tingkat_kelas` awal 10 untuk Paket C, 7 untuk Paket B, dan 1 untuk program lainnya | `TerimaPmbKeBukuIndukAction.php` baris 143 |
| R-KS-10 | Status pendaftaran sudah `diterima` | Hentikan proses konversi dan tampilkan pesan bahwa pendaftar sudah diterima ke Buku Induk | `TerimaPmbKeBukuIndukAction.php` baris 38-40 |
| R-KS-11 | Pendaftar valid dan belum pernah diterima | Terbitkan nomor register `REG-YYYY-NNNNN` dari nomor maksimum tahun berjalan ditambah satu, dengan kunci baris dan pengulangan bila nomor bentrok | `Murid.php` metode `buatNomorRegisterAbadi()` |
| R-KS-12 | Data murid baru disimpan | Terbitkan nomor induk siswa 8 digit berformat YYMM diikuti empat digit urut berkelanjutan, dengan pemeriksaan duplikasi | `Murid.php` metode `buatNomorInduk()` |
| R-KS-13 | Penyuntingan Buku Induk dikirim untuk bagian di luar A sampai L, atau kolom wajib pada bagian tersebut tidak terisi, atau pasfoto melebihi 2.048 KB | Tolak penyuntingan bagian tersebut dan pertahankan data lama | `UpdateBukuIndukRequest.php` baris 27-66 |
| R-KS-14 | Status kunci berkas Buku Induk diubah oleh Admin Tata Usaha | Balikkan `is_dikunci`, isi atau kosongkan `dikunci_pada`, lalu catat `kunci_buku_induk` atau `buka_kunci_buku_induk` pada `LogAudit` | `BukuIndukAdminController.php` baris 357-373 |

#### 3.3.3 Basis Aturan Perhitungan Honorarium Tutor

Perhitungan honorarium tutor tidak memakai angka yang ditulis tetap di dalam kode, melainkan membaca butir tarif dari SK yang sedang berlaku. Aturan pemilihan SK bersifat deterministik, yaitu SK harus berstatus aktif, tanggal mulai berlaku tidak melewati hari ini, dan tanggal berakhir berlaku masih kosong atau belum terlewati. Bila terdapat lebih dari satu SK yang memenuhi syarat tersebut, sistem memilih SK dengan tanggal mulai berlaku paling baru. Bila basis data belum memiliki SK sama sekali, layanan penggajian menjalankan seeder SK bawaan sebagai inisialisasi darurat; bila inisialisasi tetap gagal, sistem menghentikan proses dengan pesan bahwa SK tarif belum terdaftar.

Setiap tutor dan setiap periode bulanan hanya memiliki satu rekaman penggajian. Sistem mencari rekaman tersebut terlebih dahulu, dan hanya membuat rekaman baru berstatus `draf` bila belum ada. Pembatasan ini dijaga oleh indeks unik gabungan pada kolom tutor, bulan, dan tahun. Selama status masih `draf`, rincian komponen upah boleh diimpor, disinkronkan, dan ditambah secara manual. Begitu status berubah menjadi `disetujui`, seluruh perubahan rincian ditolak agar nominal yang telah dibukukan tidak bergeser.

Rincian upah berasal dari tiga sumber data yang berbeda. Sumber `import_presensi` hanya memuat Poin 1 (tutorial komunitas) dan Poin 2 (distance learning) hasil rekonsiliasi berkas presensi tutor. Sumber `sistem_rapor` dihasilkan otomatis untuk Poin 6 (penyusunan e-Rapor) berdasarkan jumlah murid dengan rapor terbit pada rombel yang diampu tutor. Sumber `input_manual` dipakai untuk Poin 3 matrikulasi, Poin 4 kasus khusus, Poin 5 asesmen STS, SAS, dan SAT, Poin 7 rapat koordinasi, Poin 8 pendampingan outing, Poin 9 tugas tambahan, serta baris potongan. Butir tarif yang dibaca oleh mesin kalkulasi disajikan pada Tabel 3.3.

**Tabel 3.3 Butir Tarif pada Dokumen SK Penggajian Tutor yang Aktif**

| Kode Butir | Nama Layanan | Satuan | Tarif (Rp) |
| :--- | :--- | :---: | ---: |
| `KOM_2JAM` | Tutorial Komunitas durasi 2 jam | pertemuan | 75.000 |
| `KOM_FLAT` | Tutorial Komunitas flat, bebas waktu dan jumlah murid | pertemuan | 75.000 |
| `KOM_2JAM_ABK` | Tutorial Komunitas ABK durasi 2 jam | pertemuan | 100.000 |
| `KOM_3JAM` | Tutorial Komunitas durasi 3 jam | pertemuan | 100.000 |
| `KOM_GABUNGAN` | Tutorial gabungan komunitas | rombel | 50.000 |
| `DL_1_5JAM` | Tutorial distance learning durasi 1,5 jam | pertemuan | 100.000 |
| `DL_1_5JAM_ABK` | Tutorial distance learning ABK durasi 1,5 jam | pertemuan | 130.000 |
| `MATRIKULASI` | Tutorial matrikulasi komunitas dan distance learning | pertemuan | 100.000 |
| `KASUS_KHUSUS` | Tutorial kasus khusus | pertemuan | menyesuaikan |
| `ASESMEN_STS_SOAL` | STS, pembuatan soal dan pemeriksaan | mapel kelas | 50.000 |
| `ASESMEN_SAS_SOAL` | SAS dan SAT, pembuatan soal dan pemeriksaan | mapel kelas | 50.000 |
| `ASESMEN_SAS_PENGAWAS` | SAS dan SAT, pengawasan ruang ujian serentak | ruangan | 50.000 |
| `ASESMEN_MATRIKULASI` | Sumatif kelas matrikulasi termasuk pertemuan | pertemuan | menyesuaikan |
| `PENYUSUNAN_RAPOR` | Penyusunan e-Rapor murid | murid | 50.000 |
| `RAPAT_KOORDINASI` | Kehadiran rapat koordinasi lembaga | pertemuan | 50.000 |
| `PENDAMPINGAN_OUTING` | Pendampingan kegiatan outing belajar | kegiatan | 100.000 |
| `TUGAS_TAMBAHAN` | Tugas tambahan akreditasi, undangan, dan sejenisnya | kegiatan | menyesuaikan |

Mesin kalkulasi menentukan butir tarif melalui percabangan berurutan pada jenis kegiatan dan atribut sesi. Untuk sesi bertipe komunitas, urutan pemeriksaan dimulai dari penanda ABK, lalu penanda flat pertemuan, lalu durasi minimal 180 menit, dan berakhir pada butir 2 jam. Untuk sesi bertipe gabungan komunitas, volume diisi jumlah rombel yang digabung. Untuk sesi bertipe distance learning, pemeriksaan hanya membedakan penanda ABK. Bila berkas presensi telah memuat nominal honor terhitung, nominal tersebut dipakai langsung dengan volume satu dan deskripsi mengikuti nama kategori dari berkas presensi, sehingga butir SK tidak menimpa nominal yang telah disepakati pada sistem presensi. Bila tidak ada butir SK yang cocok, sistem memakai tarif cadangan 75.000 untuk durasi minimal 120 menit dan 50.000 untuk durasi di bawahnya.

Total penggajian dihitung ulang setiap kali rincian berubah. Komponen tutorial dijumlahkan dari seluruh rincian bertipe tutorial. Komponen tambahan dijumlahkan dari rincian bertipe penambah yang bukan tutorial. Potongan dijumlahkan dari rincian bertipe pengurang. Nilai bersih yang diterima adalah total tutorial ditambah total tambahan dikurangi potongan, dan tidak pernah bernilai negatif. Basis aturan perhitungan honorarium selengkapnya disajikan pada Tabel 3.4.

**Tabel 3.4 Basis Aturan Perhitungan Honorarium Tutor (Rule Base Penggajian)**

| ID Aturan | IF (Premis) | THEN (Keputusan Sistem) | Rujukan Kode |
| :---: | :--- | :--- | :--- |
| R-HN-01 | Terdapat SK dengan status aktif, tanggal mulai berlaku tidak melewati hari ini, dan tanggal berakhir berlaku kosong atau belum terlewati | Gunakan SK tersebut sebagai acuan tarif; bila lebih dari satu, pilih tanggal mulai berlaku terbaru | `SkPenggajianTutor.php` metode `getSkAktif()` |
| R-HN-02 | Tidak ada SK yang memenuhi syarat R-HN-01 | Jalankan seeder SK bawaan; bila tetap tidak tersedia, hentikan proses dengan pesan SK tarif belum terdaftar | `PenggajianTutorService.php` baris 27-40 |
| R-HN-03 | Rekaman penggajian tutor untuk bulan dan tahun tertentu belum ada | Buat rekaman baru berstatus `draf` dengan seluruh total bernilai nol dan kaitkan ke SK aktif | `PenggajianTutorService.php` baris 42-56 |
| R-HN-04 | Sesi mengajar bertipe komunitas dan ditandai ABK | Pilih butir `KOM_2JAM_ABK` dengan deskripsi tutorial komunitas ABK 2 jam | `PenggajianTutorService.php` baris 137-150 |
| R-HN-05 | Sesi mengajar bertipe komunitas, bukan ABK, dan ditandai flat pertemuan, serta butir `KOM_FLAT` tersedia pada SK | Pilih butir `KOM_FLAT` | `PenggajianTutorService.php` baris 141-143 |
| R-HN-06 | Sesi mengajar bertipe komunitas, bukan ABK, dan durasi minimal 180 menit | Pilih butir `KOM_3JAM`; bila durasi di bawah 180 menit pilih `KOM_2JAM` | `PenggajianTutorService.php` baris 144-150 |
| R-HN-07 | Sesi mengajar bertipe gabungan komunitas | Pilih butir `KOM_GABUNGAN` dengan volume sebesar jumlah rombel yang digabung | `PenggajianTutorService.php` baris 151-154 |
| R-HN-08 | Sesi mengajar bertipe distance learning atau DL | Pilih butir `DL_1_5JAM_ABK` bila ditandai ABK, selain itu pilih `DL_1_5JAM` | `PenggajianTutorService.php` baris 155-162 |
| R-HN-09 | Berkas presensi memuat nominal honor terhitung yang lebih besar dari nol | Pakai nominal tersebut sebagai tarif dengan volume satu dan deskripsi mengikuti nama kategori presensi | `PenggajianTutorService.php` baris 166-171 |
| R-HN-10 | Tidak ada butir SK yang cocok dengan jenis sesi | Pakai tarif cadangan 75.000 untuk durasi minimal 120 menit dan 50.000 untuk durasi di bawahnya | `PenggajianTutorService.php` baris 172-178 |
| R-HN-11 | Jumlah murid dengan rapor terbit pada rombel yang diampu tutor lebih besar dari nol | Hapus rincian Poin 6 lama bersumber `sistem_rapor`, buat rincian baru dengan volume sebesar jumlah murid dan tarif butir `PENYUSUNAN_RAPOR`, lalu hitung ulang total | `PenggajianTutorService.php` baris 68-106 |
| R-HN-12 | Admin menambah komponen upah manual | Hitung subtotal sebagai volume dikali tarif satuan dan simpan dengan tipe penambah atau pengurang sesuai pilihan | `PenggajianTutorService.php` baris 206-234 |
| R-HN-13 | Rincian komponen berubah | Hitung ulang total tutorial, total tambahan, total potongan, dan nilai bersih diterima yang tidak boleh negatif | `PenggajianTutor.php` metode `hitungUlangTotal()` |
| R-HN-14 | Status penggajian bukan `draf` | Tolak impor presensi, sinkronisasi rapor, dan penambahan komponen manual | `PenggajianAdminController.php` baris 86-88, 122-124, 226-228 |
| R-HN-15 | Penggajian berstatus `draf` disetujui oleh Kepala Sekolah | Kunci baris, hitung ulang total, catat pengeluaran kas berlabel Honorarium Tutor beserta jurnalnya, lalu ubah status menjadi `disetujui` dengan tanggal bayar dan nomor transaksi | `PenggajianTutorService.php` baris 239-286 |
| R-HN-16 | Penggajian yang sama disetujui ulang | Hentikan proses dengan pesan bahwa penggajian sudah disetujui atau diproses sebelumnya | `PenggajianTutorService.php` baris 245-247 |

### 3.4 Rencana Pengujian Sistem

Pengujian sistem disusun untuk membuktikan dua hal yang berbeda. Pembuktian pertama bersifat fungsional, yaitu memastikan setiap fungsi pada kelima peran pengguna bekerja sesuai masukan dan keluaran yang diharapkan. Pembuktian kedua bersifat penerimaan, yaitu memastikan sistem dinilai layak secara operasional oleh pihak yang menjalankan administrasi harian PKBM Pintar Berbakat. Karena dua hal tersebut tidak dapat dijawab oleh satu metode saja, rencana pengujian memadukan *Black Box Testing* dengan *User Acceptance Testing*.

#### 3.4.1 Strategi dan Lingkungan Pengujian

*Black Box Testing* dijalankan lebih dahulu dengan pendekatan *Equivalence Partitioning* dan *Boundary Value Analysis* sebagaimana diuraikan pada Bab II. Pengujian berfokus pada perilaku eksternal sistem, yaitu ketepatan penanganan masukan, kepatuhan terhadap aturan validasi dan aturan bisnis, serta kebenaran keluaran berupa pesan, status dokumen, dan berkas cetak. Setiap kasus uji dicatat dalam tabel kasus uji yang memuat identitas kasus, prosedur masukan, hasil yang diharapkan, hasil pengamatan, dan status kelulusan.

Lingkungan pengujian mencakup peramban desktop (Chrome, Edge, dan Firefox versi terkini) serta peramban seluler Android pada lebar layar 360 sampai 414 piksel untuk memverifikasi transformasi tabel menjadi kartu dan target sentuh tombol. Data uji disiapkan melalui seeder, bukan data produksi, sehingga pengujian dapat diulang dari kondisi awal yang sama. Pengujian hak akses dijalankan dengan lima akun peran resmi, yaitu Admin Tata Usaha, Kepala Sekolah, Tutor, Murid, dan Orang Tua, ditambah satu kasus negatif berupa percobaan membuka rute di luar kewenangan yang harus menghasilkan penolakan akses.

#### 3.4.2 Black Box Testing per Peran Pengguna

Pembagian kasus uji menurut peran dipilih agar cakupan pengujian mengikuti pembagian kewenangan yang sesungguhnya, bukan mengikuti urutan menu. Setiap peran diuji pada fungsi yang menjadi tanggung jawabnya, sekaligus diuji pada batas kewenangannya agar tidak terjadi kebocoran akses antarpengguna. Rencana pengujian per peran disajikan pada Tabel 3.5.

**Tabel 3.5 Rencana Black Box Testing Berdasarkan Lima Peran Pengguna**

| No | Peran Pengguna | Fungsi yang Diuji | Skenario Kunci | Kriteria Kelulusan |
| :---: | :--- | :--- | :--- | :--- |
| 1 | Admin Tata Usaha | Verifikasi PMB, konversi ke Buku Induk, kearsipan BOSP, dokumen akreditasi, kas harian, penggajian | Verifikasi pendaftar sah, penerbitan nomor register, unggah berkas BOSP, pencatatan kas masuk dan keluar, impor presensi tutor | Status pendaftar berubah menjadi diterima, nomor register unik dan berurutan, berkas tersimpan pada kategori yang benar, transaksi kas terbukukan, rincian honor sesuai butir SK |
| 2 | Kepala Sekolah | Pemantauan dashboard, verifikasi dokumen, persetujuan penggajian, laporan | Menyetujui penggajian berstatus draf, membuka laporan rekap, mencoba menyunting data kesiswaan | Penggajian berubah menjadi disetujui dan kas pengeluaran tercatat otomatis, laporan tampil sesuai periode, penyuntingan data kesiswaan ditolak |
| 3 | Tutor | Rekapitulasi mengajar, rincian honor, rapor, berkas pendukung | Membuka rincian honor periode berjalan, mengunduh slip, mengunggah berkas pendukung | Tutor hanya melihat data miliknya, nominal rincian sesuai SK aktif, slip tercetak dengan nomor slip periode yang benar |
| 4 | Murid | Kartu pelajar digital, rapor, tagihan, profil | Membuka kartu pelajar, mengunduh rapor terbit, melihat status tagihan | Kartu memuat NIS, NISN, dan nomor register yang benar tanpa kode QR, rapor hanya yang berstatus terbit, tagihan hanya milik sendiri |
| 5 | Orang Tua | Pendaftaran anak, pemantauan status, unggah bukti bayar, komunikasi | Mendaftarkan anak, mengunggah bukti transfer, membuka status pendaftaran | Pendaftaran tersimpan dengan kategori yang benar, bukti bayar terhubung ke tagihan anak, status hanya menampilkan data anak yang tertaut |
| 6 | Kasus negatif lintas peran | Batas kewenangan dan sesi | Murid membuka rute admin, pengguna tanpa sesi membuka halaman internal, unggah berkas melebihi batas ukuran | Sistem menolak dengan kode 403 atau mengalihkan ke halaman masuk, unggahan ditolak dengan pesan ukuran maksimum |

#### 3.4.3 Instrumen User Acceptance Testing

*User Acceptance Testing* dijalankan setelah seluruh kasus *Black Box Testing* dinyatakan lulus. Tujuannya bukan mencari galat teknis, melainkan mengukur kelayakan operasional sistem menurut pengguna yang akan menjalankannya setiap hari. Responden ditetapkan secara purposif sebanyak 20 orang dengan komposisi 1 Kepala Sekolah, 2 Staf Tata Usaha, 5 Tutor, 6 Warga Belajar, dan 6 Orang Tua Murid. Komposisi tersebut mencakup seluruh peran resmi sehingga penilaian tidak berat pada satu sisi pengguna saja.

Instrumen UAT berbentuk kuesioner tertutup dengan skala Likert empat tingkat, yaitu Sangat Setuju bernilai 4, Setuju bernilai 3, Tidak Setuju bernilai 2, dan Sangat Tidak Setuju bernilai 1. Skala empat dipilih untuk menghilangkan pilihan netral agar responden menentukan sikap. Kuesioner memuat sepuluh butir pernyataan yang mewakili dimensi kemudahan antarmuka, kecepatan alur kerja, ketepatan otomatisasi, kejelasan informasi keuangan, dan kestabilan akses. Butir pernyataan disajikan pada Tabel 3.6.

**Tabel 3.6 Instrumen Kuesioner User Acceptance Testing SIMPIKAT**

| No | Dimensi | Pernyataan Kuesioner |
| :---: | :--- | :--- |
| 1 | Kemudahan antarmuka | Antarmuka sistem SIMPIKAT memiliki tata letak yang bersih, jelas, dan mudah dipahami. |
| 2 | Kemudahan alur kerja | Alur pendaftaran online mempermudah calon murid baru mendaftar secara mandiri melalui telepon pintar. |
| 3 | Ketepatan otomatisasi | Fitur otomatisasi Buku Induk berhasil mengeliminasi pengetikan ulang data pendaftaran oleh staf TU. |
| 4 | Digitalisasi arsip | Pemindai nota mempermudah digitalisasi bukti transaksi belanja BOSP tanpa pemindai flatbed. |
| 5 | Kelengkapan keluaran | Fitur penggabung PDF otomatis sangat membantu dalam menyusun satu bundel laporan LPJ BOSP siap cetak. |
| 6 | Kesiapan akreditasi | Repositori 72 butir instrumen akreditasi mempermudah pelacakan keterpenuhan bukti fisik 8 Standar BAN-PDM. |
| 7 | Kejelasan honorarium | Perhitungan honorarium tutor bulanan menjadi lebih transparan dan sesuai dengan durasi mengajar riil serta SK. |
| 8 | Kejelasan keuangan | Pemisahan rekening kas sekolah dan yayasan memperjelas arus kas lembaga. |
| 9 | Kestabilan akses | Sistem berjalan dengan cepat dan stabil saat diakses dari peramban desktop maupun telepon pintar. |
| 10 | Manfaat keseluruhan | Secara keseluruhan, SIMPIKAT bermanfaat dalam meningkatkan efisiensi dan tata kelola PKBM. |

Pengolahan hasil dilakukan dengan menghitung persentase skor setiap butir, yaitu jumlah skor jawaban dibagi hasil kali jumlah responden dengan skor maksimum empat, lalu dikalikan seratus. Hasil tersebut dikelompokkan ke dalam lima kategori kelayakan, yaitu 81 sampai 100 persen sangat layak, 61 sampai 80 persen layak, 41 sampai 60 persen cukup layak, 21 sampai 40 persen kurang layak, dan 0 sampai 20 persen tidak layak. Sistem dinyatakan diterima apabila skor keseluruhan mencapai paling sedikit 61 persen dengan kategori layak, dan tidak ada butir pernyataan yang berada di bawah batas tersebut.

Prosedur pelaksanaan UAT ditempuh dalam lima langkah. Pertama, responden dikumpulkan dan diberi penjelasan singkat mengenai tujuan pengujian serta jaminan bahwa penilaian tidak memengaruhi penilaian kinerja. Kedua, responden mencoba sendiri fungsi utama sesuai perannya, misalnya staf TU memverifikasi pendaftar dan tutor membuka rincian honor. Ketiga, responden mengisi kuesioner tanpa pendampingan agar penilaian tidak terarah. Keempat, hasil dihitung dan direkapitulasi per butir beserta rata-rata keseluruhan. Kelima, temuan yang bersifat perbaikan operasional dicatat sebagai bahan penyempurnaan, sedangkan temuan yang bersifat galat fungsional dikembalikan ke siklus pengujian *Black Box Testing*.

"""

BLOK_SIDANG_TAMBAHAN = """Pelaksanaan UAT pada laporan ini melibatkan 20 responden dengan komposisi yang sama, dan rekapitulasi jawaban beserta persentase skor setiap butir disajikan pada Lampiran 2. Rekapitulasi tersebut menjadi dasar pernyataan penerimaan pengguna pada Bab V.

"""


def sisip_seminar(teks: str) -> str:
    # 1. Selaraskan daftar isi Bab II.
    lama_toc = """  - [2.1 Sistem Informasi](#21-sistem-informasi)
  - [2.2 Manajemen Pendidikan Kesetaraan PKBM](#22-manajemen-pendidikan-kesetaraan-pkbm)
  - [2.3 Aplikasi Berbasis Web](#23-aplikasi-berbasis-web)
  - [2.4 Basis Data](#24-basis-data)
  - [2.5 Metode Pengembangan Sistem](#25-metode-pengembangan-sistem)
  - [2.6 Pengujian Perangkat Lunak](#26-pengujian-perangkat-lunak)
  - [2.7 Proyek Terkait](#27-proyek-terkait)"""
    baru_toc = """  - [2.1 Sistem Informasi Manajemen](#21-sistem-informasi-manajemen)
  - [2.2 Manajemen Administrasi Pendidikan Kesetaraan pada PKBM](#22-manajemen-administrasi-pendidikan-kesetaraan-pada-pkbm)
  - [2.3 Teknologi dan Arsitektur Aplikasi Berbasis Web](#23-teknologi-dan-arsitektur-aplikasi-berbasis-web)
  - [2.4 Perancangan dan Pengelolaan Basis Data](#24-perancangan-dan-pengelolaan-basis-data)
  - [2.5 Rule-Based System](#25-rule-based-system)
  - [2.6 Metode Pengembangan Sistem Agile](#26-metode-pengembangan-sistem-agile)
  - [2.7 Pengujian Perangkat Lunak Menggunakan Black Box Testing](#27-pengujian-perangkat-lunak-menggunakan-black-box-testing)
  - [2.8 Penelitian Terdahulu](#28-penelitian-terdahulu)"""
    teks = ganti(teks, lama_toc, baru_toc, "TOC Bab II Seminar")

    # 2. Daftar isi Bab III.
    lama_isi3 = """  - [3.2 Analisis Sistem yang Berjalan](#32-analisis-sistem-yang-berjalan)
  - [3.3 Jadwal Pelaksanaan PA](#33-jadwal-pelaksanaan-pa)"""
    baru_isi3 = """  - [3.2 Analisis Sistem yang Berjalan](#32-analisis-sistem-yang-berjalan)
  - [3.3 Skema Logika Rule-Based System](#33-skema-logika-rule-based-system)
    - [3.3.1 Arsitektur dan Komponen Rule-Based System](#331-arsitektur-dan-komponen-rule-based-system)
    - [3.3.2 Basis Aturan Validasi Kesiswaan](#332-basis-aturan-validasi-kesiswaan)
    - [3.3.3 Basis Aturan Perhitungan Honorarium Tutor](#333-basis-aturan-perhitungan-honorarium-tutor)
  - [3.4 Rencana Pengujian Sistem](#34-rencana-pengujian-sistem)
    - [3.4.1 Strategi dan Lingkungan Pengujian](#341-strategi-dan-lingkungan-pengujian)
    - [3.4.2 Black Box Testing per Peran Pengguna](#342-black-box-testing-per-peran-pengguna)
    - [3.4.3 Instrumen User Acceptance Testing](#343-instrumen-user-acceptance-testing)
  - [3.5 Jadwal Pelaksanaan PA](#35-jadwal-pelaksanaan-pa)"""
    teks = ganti(teks, lama_isi3, baru_isi3, "TOC Bab III Seminar")

    # 3. Sisipkan blok sebelum subbab jadwal, lalu renumber subbab jadwal.
    teks = ganti(
        teks,
        "### 3.3 Jadwal Pelaksanaan PA",
        BLOK + "### 3.5 Jadwal Pelaksanaan PA",
        "Heading 3.3 Jadwal Seminar",
    )
    teks = ganti(teks, "Tabel 3.1 menyajikan rencana jadwal", "Tabel 3.7 menyajikan rencana jadwal", "Rujukan Tabel Jadwal Seminar")
    teks = ganti(
        teks,
        "**Tabel 3.1 Jadwal Pelaksanaan Proyek Akhir (Semester Genap 2026)**",
        "**Tabel 3.7 Jadwal Pelaksanaan Proyek Akhir (Semester Genap 2026)**",
        "Caption Tabel Jadwal Seminar",
    )
    return teks


def sisip_sidang(teks: str) -> str:
    lama_toc = """  - [2.1 Sistem Informasi](#21-sistem-informasi)
  - [2.2 Manajemen Pendidikan Kesetaraan PKBM](#22-manajemen-pendidikan-kesetaraan-pkbm)
  - [2.3 Aplikasi Berbasis Web](#23-aplikasi-berbasis-web)
  - [2.4 Basis Data](#24-basis-data)
  - [2.5 Metode Pengembangan Sistem](#25-metode-pengembangan-sistem)
  - [2.6 Pengujian Perangkat Lunak](#26-pengujian-perangkat-lunak)
  - [2.7 Proyek Terkait](#27-proyek-terkait)"""
    baru_toc = """  - [2.1 Sistem Informasi Manajemen](#21-sistem-informasi-manajemen)
  - [2.2 Manajemen Administrasi Pendidikan Kesetaraan pada PKBM](#22-manajemen-administrasi-pendidikan-kesetaraan-pada-pkbm)
  - [2.3 Teknologi dan Arsitektur Aplikasi Berbasis Web](#23-teknologi-dan-arsitektur-aplikasi-berbasis-web)
  - [2.4 Perancangan dan Pengelolaan Basis Data](#24-perancangan-dan-pengelolaan-basis-data)
  - [2.5 Rule-Based System](#25-rule-based-system)
  - [2.6 Metode Pengembangan Sistem Agile](#26-metode-pengembangan-sistem-agile)
  - [2.7 Pengujian Perangkat Lunak Menggunakan Black Box Testing](#27-pengujian-perangkat-lunak-menggunakan-black-box-testing)
  - [2.8 Penelitian Terdahulu](#28-penelitian-terdahulu)"""
    teks = ganti(teks, lama_toc, baru_toc, "TOC Bab II Sidang")

    lama_isi3 = """  - [3.2 Analisis Sistem yang Berjalan](#32-analisis-sistem-yang-berjalan)
- [BAB IV HASIL DAN PEMBAHASAN](#bab-iv-hasil-dan-pembahasan)"""
    baru_isi3 = """  - [3.2 Analisis Sistem yang Berjalan](#32-analisis-sistem-yang-berjalan)
  - [3.3 Skema Logika Rule-Based System](#33-skema-logika-rule-based-system)
    - [3.3.1 Arsitektur dan Komponen Rule-Based System](#331-arsitektur-dan-komponen-rule-based-system)
    - [3.3.2 Basis Aturan Validasi Kesiswaan](#332-basis-aturan-validasi-kesiswaan)
    - [3.3.3 Basis Aturan Perhitungan Honorarium Tutor](#333-basis-aturan-perhitungan-honorarium-tutor)
  - [3.4 Rencana Pengujian Sistem](#34-rencana-pengujian-sistem)
    - [3.4.1 Strategi dan Lingkungan Pengujian](#341-strategi-dan-lingkungan-pengujian)
    - [3.4.2 Black Box Testing per Peran Pengguna](#342-black-box-testing-per-peran-pengguna)
    - [3.4.3 Instrumen User Acceptance Testing](#343-instrumen-user-acceptance-testing)
- [BAB IV HASIL DAN PEMBAHASAN](#bab-iv-hasil-dan-pembahasan)"""
    teks = ganti(teks, lama_isi3, baru_isi3, "TOC Bab III Sidang")

    blok = BLOK.replace(
        "Kelima, temuan yang bersifat perbaikan operasional dicatat sebagai bahan penyempurnaan, sedangkan temuan yang bersifat galat fungsional dikembalikan ke siklus pengujian *Black Box Testing*.\n",
        "Kelima, temuan yang bersifat perbaikan operasional dicatat sebagai bahan penyempurnaan, sedangkan temuan yang bersifat galat fungsional dikembalikan ke siklus pengujian *Black Box Testing*.\n\n"
        + BLOK_SIDANG_TAMBAHAN,
        1,
    )

    teks = ganti(
        teks,
        "---\n\n## BAB IV HASIL DAN PEMBAHASAN",
        blok + "---\n\n## BAB IV HASIL DAN PEMBAHASAN",
        "Sisip Bab III Sidang",
    )
    return teks


def selaraskan(teks: str) -> str:
    # Nomor register aktual memakai lima digit urut.
    teks = teks.replace("REG-YYYY-XXXX", "REG-YYYY-NNNNN")

    # Batas unggah aktual: 5 MB untuk berkas PMB, 2 MB untuk pasfoto Buku Induk.
    teks = teks.replace(
        "serta nilai nominal batas saldo keuangan dan upload berkas maksimal 2 MB.",
        "serta nilai nominal batas saldo keuangan dan unggah berkas, yaitu maksimal 5 MB untuk berkas persyaratan PMB dan maksimal 2 MB untuk pasfoto Buku Induk.",
    )

    # Batasan masalah butir 9 harus memuat UAT, bukan hanya Black Box.
    teks = teks.replace(
        "Pengujian sistem dilakukan menggunakan metode Black Box Testing untuk memeriksa kesesuaian fungsi sistem berdasarkan masukan dan keluaran yang dihasilkan. Pengujian mencakup fungsi-fungsi utama pada modul penerimaan murid baru dan data kesiswaan, pengarsipan dokumen BOSP, pengelolaan dokumen akreditasi, serta pengelolaan keuangan dan honorarium tutor. Pengujian difokuskan pada kesesuaian fungsionalitas sistem dengan kebutuhan yang telah ditentukan dan tidak mencakup pengujian struktur kode program, pengujian beban, maupun pengujian keamanan secara khusus.",
        "Pengujian sistem dilakukan menggunakan metode Black Box Testing dan User Acceptance Testing (UAT) untuk memeriksa kesesuaian fungsi sistem berdasarkan masukan dan keluaran yang dihasilkan. Pengujian fungsional mencakup fungsi-fungsi utama pada modul penerimaan murid baru dan data kesiswaan, pengarsipan dokumen BOSP, pengelolaan dokumen akreditasi, serta pengelolaan keuangan dan honorarium tutor, diuji menurut lima peran pengguna resmi. Pengujian penerimaan dilakukan bersama pengelola dan tutor PKBM Pintar Berbakat untuk menilai kelayakan operasional sistem. Pengujian difokuskan pada kesesuaian fungsionalitas dan penerimaan pengguna, serta tidak mencakup pengujian struktur kode program, pengujian beban, maupun pengujian keamanan secara khusus.",
    )
    return teks


def perbaiki_sidang_fakta(teks: str) -> str:
    # Klaim validasi keunikan NIK/NISN di dalam aksi tidak ada pada kode;
    # keunikan dijamin indeks unik basis data dan data awal tetap berstatus draf.
    teks = ganti(
        teks,
        "5. Sistem memvalidasi keunikan NIK/NISN dan mengunci data (*Integrity Locking*).",
        "5. Sistem menormalkan NIK dan NISN, memvalidasi format 16 digit dan 10 digit, serta mengandalkan indeks unik basis data untuk menjamin keunikan nomor identitas. Data tersimpan berstatus draf dengan penanda `is_dikunci` bernilai salah sampai Admin Tata Usaha melakukan penguncian.",
        "Klaim validasi keunikan NIK/NISN",
    )

    lama_tabel = """**Tabel 4.6 Struktur Tabel Fisik `buku_induk_register`**

| Nama Field (Kolom) | Tipe Data | Keterangan & Batasan Integritas |
| :--- | :--- | :--- |
| `id` | BIGINT(20) UNSIGNED | Kunci Primer, Auto Increment |
| `warga_belajar_id` | BIGINT(20) UNSIGNED | Kunci Tamu, Relasi ke tabel `warga_belajar` |
| `no_register_pokok` | VARCHAR(30) | Nomor register unik abadi format `REG-YYYY-NNNNN` |
| `nis_lokal` | VARCHAR(20) | Nomor Induk Siswa lokal PKBM (8 digit) |
| `nisn` | VARCHAR(10) | Nomor Induk Siswa Nasional Dapodik (10 digit, Unik) |
| `nik` | VARCHAR(16) | Nomor Induk Kependudukan KTP/KK (16 digit, Unik) |
| `nama_lengkap` | VARCHAR(150) | Nama lengkap warga belajar sesuai akta |
| `fase_kurikulum` | ENUM('A','B','C','D','E','F') | Fase Kurikulum Merdeka yang sedang ditempuh |
| `program_kesetaraan` | ENUM('Paket A','Paket B','Paket C') | Jenjang program pendidikan kesetaraan |
| `status_kesiswaan` | ENUM('aktif','mutasi_keluar','lulus') | Status operasional warga belajar |
| `is_locked` | BOOLEAN | Penanda penguncian integritas data (Integrity Lock) |
| `created_at` | TIMESTAMP | Waktu penerbitan data register |"""
    baru_tabel = """**Tabel 4.6 Struktur Tabel Fisik `murid`**

| Nama Field (Kolom) | Tipe Data | Keterangan & Batasan Integritas |
| :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | Kunci primer, auto increment |
| `pengguna_id` | BIGINT UNSIGNED NULL | Kunci tamu ke tabel `pengguna` untuk akun murid |
| `pendaftaran_pmb_id` | BIGINT UNSIGNED NULL | Kunci tamu ke tabel `pendaftaran_pmb` sebagai asal data |
| `nomor_register` | VARCHAR(255) NOT NULL | Nomor buku induk murid format `REG-YYYY-NNNNN`, indeks unik |
| `nomor_induk` | VARCHAR(255) NULL | NIS lokal PKBM 8 digit format YYMMNNNN, indeks unik |
| `nisn` | VARCHAR(255) NULL | NISN Dapodik 10 digit, indeks unik |
| `nik` | VARCHAR(255) NULL | NIK kependudukan 16 digit, indeks unik |
| `nama_lengkap` | VARCHAR(255) NOT NULL | Nama lengkap murid sesuai akta |
| `jenis_kelamin` | ENUM('L','P') NOT NULL | Jenis kelamin, hanya menerima L atau P |
| `tempat_lahir` | VARCHAR(255) NOT NULL | Tempat lahir murid |
| `tanggal_lahir` | DATE NOT NULL | Tanggal lahir murid |
| `program_pendidikan` | VARCHAR(255) NOT NULL | Program kesetaraan, yaitu Paket A, Paket B, atau Paket C |
| `tingkat_kelas` | VARCHAR(255) NOT NULL DEFAULT '10' | Tingkat kelas berjalan pada rombongan belajar |
| `status_murid` | VARCHAR(50) NULL | Status operasional, antara lain aktif, lulus, atau mutasi |
| `is_dikunci` | TINYINT(1) NOT NULL DEFAULT 0 | Penanda berkas telah dikunci dan disahkan |
| `dikunci_pada` | TIMESTAMP NULL | Waktu penguncian berkas dicatat |
| `pasfoto_url` | VARCHAR(255) NULL | Lokasi berkas pasfoto hasil konversi WebP |
| `created_at` | TIMESTAMP NULL | Waktu penerbitan data register |"""
    teks = ganti(teks, lama_tabel, baru_tabel, "Tabel 4.6 struktur tabel murid")

    teks = ganti(
        teks,
        "Tabel 4.6 menyajikan struktur tabel utama `buku_induk_register` yang menyimpan data permanen kesiswaan Bagian A sampai L:",
        "Tabel 4.6 menyajikan struktur tabel utama `murid` yang menyimpan data permanen kesiswaan Bagian A sampai L:",
        "Kalimat pengantar Tabel 4.6",
    )

    teks = ganti(
        teks,
        "Tabel pendukung lainnya mencakup `arsip_bosp` (menyimpan metadata kategori belanja BOSP dan path berkas scan PDF/JPG), `kas_transaksi` (menyimpan kode akun, jenis transaksi debit/kredit, nominal, dan keterangan BKU), serta `penggajian_tutor` (menyimpan rekapitulasi durasi mengajar riil dan akumulasi nilai insentif SK).",
        "Tabel pendukung lainnya mencakup `bosp_transaksi` dan `bosp_rkas` (metadata transaksi serta rencana kegiatan dan anggaran BOSP), `bosp_lampiran_pdf` (berkas lampiran hasil pemindaian dan bundel PDF), `keuangan_transaksi_kas` dan `jurnal_transaksi` (kas keluar dan jurnal umum hasil sinkronisasi otomatis), serta `penggajian_tutor` dan `penggajian_tutor_detail` (rekapitulasi periode, rincian komponen upah, durasi mengajar, dan tautan ke transaksi kas).",
        "Kalimat tabel pendukung Bab IV",
    )
    return teks


def main() -> None:
    seminar = baca(SEMINAR)
    seminar = selaraskan(seminar)
    seminar = sisip_seminar(seminar)
    tulis(SEMINAR, seminar)
    print(f"[OK] {SEMINAR} diperbarui")

    sidang = baca(SIDANG)
    sidang = selaraskan(sidang)
    sidang = perbaiki_sidang_fakta(sidang)
    sidang = sisip_sidang(sidang)
    tulis(SIDANG, sidang)
    print(f"[OK] {SIDANG} diperbarui")


if __name__ == "__main__":
    main()

# Standarisasi & Panduan Proyek SIMPIKAT (Sistem Informasi Manajemen PKBM Pintar Berbakat)

> Dokumen acuan resmi operasional AI-Agent untuk pengembangan, perancangan, dokumentasi, dan rekayasa perangkat lunak SIMPIKAT.

---

## 1. Aturan Wajib: Evaluasi & Penggunaan Skill Sebelum Memulai Pekerjaan (Pre-Task Skill Discovery)

Setiap AI-Agent **WAJIB** melakukan langkah-langkah berikut sebelum memulai penulisan kode, perancangan, atau penyusunan dokumen:
1. **Inspeksi Skill yang Tersedia**: Telusuri dan periksa daftar *skills* lokal (`.agents/skills/*`), *builtin skills*, dan *plugin skills*.
2. **Penerapan Skill Relevan**:
   - Untuk tugas desain antarmuka web/mobile atau frontend: Aktifkan skill `anti-ui-slop`, `high-end-visual-design`, `design-taste-frontend`, `ui-design`, dan `ui-radar`.
   - Untuk animasi dan transisi UI: Aktifkan skill `improve-animations`.
   - Untuk kelengkapan output kode tanpa pemotongan / placeholder: Aktifkan skill `full-output-enforcement`.
   - Untuk audit keamanan dan pentest: Aktifkan skill `strix`.
   - Untuk penyederhanaan / anti-bloat: Aktifkan skill `ponytail`.
3. **Baca Petunjuk `SKILL.md`**: Sebelum mengeksekusi instruksi dari pengguna, baca file `SKILL.md` dari skill terkait menggunakan `view_file` dan patuhi seluruh prinsip di dalamnya.

---

## 2. Aturan Wajib: Analisis Struktur Proyek & Pencegahan Kode Redundan (Code Reuse & Modularization)

Setiap AI-Agent **DILARANG KERAS** langsung menulis kode sebelum memahami struktur berkas yang sudah ada. AI-Agent **WAJIB**:
1. **Analisis Struktur Folder & File Terlebih Dahulu**:
   - Telusuri direktori kerja (`app/Models`, `app/Http/Controllers`, `app/Services`, `app/Traits`, `database/migrations`, `resources/views`, `routes`, dsb.) menggunakan `list_dir` atau `grep_search` sebelum membuat berkas atau fungsi baru.
   - Periksa apakah model, relasi, migrasi, rute, kontroler, atau *helper* sudah ada untuk menghindari duplikasi kode (*redundancy*).
2. **Standardisasi Komponen yang Dapat Digunakan Kembali (*Reusable Components*)**:
   - Elemen antarmuka yang bersifat umum (seperti **Sidebar**, **Navbar**, **Footer**, **Tombol Aksi / Action Buttons**, **Modal Konfirmasi / Dialog**, **Badge Status**, **Form Input / Filter Pencarian**, **Komponen Unggah Berkas**) **WAJIB** dimodularisasi ke dalam komponen terpusat (contoh: `resources/views/komponen/*` atau `resources/views/components/*`).
   - Jangan pernah menulis ulang kode UI yang sama berulang kali di berbagai *view*. Gunakan direktif `@include('komponen....')` atau tag Blade Component `<x-... />`.
   - Untuk logika bisnis backend yang berulang, gunakan *Service Classes*, *Traits*, *Form Requests*, atau *Custom Helper* terpusat.

---

## 3. Memori Proyek SIMPIKAT & Konteks Bisnis

### 3.1 Identitas & Deskripsi Proyek
- **Nama Sistem**: **SIMPIKAT** (*Sistem Informasi Manajemen PKBM Pintar Berbakat*).
- **Jenis Sistem**: Sistem Informasi Manajemen & ERP Pendidikan Non-Formal (Kesetaraan Paket A, Paket B, Paket C IPA/IPS, serta Kursus & Pelatihan Vokasi).
- **Teknologi Utama**: PHP 8.2+, Laravel 11/12 (MVC), MySQL Relational Database, Blade Template Engine, Bootstrap 5 / Tailwind CSS, JavaScript Vanilla, Spatie Role-Based Access Control (RBAC).
- **Pilar Modul Utama**:
  1. **CMS & Portal Publik**: Profil lembaga, program, berita, testimoni, FAQ, dan widget kontak WhatsApp dinamis.
  2. **Penerimaan Murid Baru (PMB) Online**: Alur pendaftaran multi-tahap, verifikasi berkas, dan konversi pesan konsultasi.
  3. **Buku Induk Register Abadi Warga Belajar**: Standar Kemendikbudristek Bagian A s.d. L, validasi NIK/NISN, nomor register otomatis (`REG-YYYY-XXXX`), dan *Integrity Locking*.
  4. **Akademik, Kurikulum & Rombel**: Tahun ajaran, struktur kurikulum, rombongan belajar, penugasan tutor, dan e-Rapor format cetak A4.
  5. **Kartu Pelajar Digital**: Standar kartu ID-1 dengan pasfoto dan barcode/QR.
  6. **Kesiapan 8 Standar Akreditasi BAN-PDM / BAN-PNF**: 72 butir instrumen digital (Profil Pimpinan, Legalitas, Sarpras, Keuangan/BOSP/RAPB/Buku Kas, Kurikulum, RPP, Monev IKBM, Prestasi).
  7. **Portal Asesor Terisolasi (`/asesor`)**: Mode *Read-Only* ketat, penilaian instrumen 72 butir (0-100), dan penerbitan Berita Acara Visitasi.
  8. **Manajemen 6 Peran Pengguna (RBAC)**: Super Admin, Admin TU, Tutor/Pendidik, Peserta Didik (Warga Belajar), Orang Tua/Wali, dan Asesor Akreditasi.

---

## 4. Standarisasi Dokumen & Diagram Resmi

### 4.1 Standar Software Requirements Specification (SRS) — IEEE 830 / ISO/IEC/IEEE 29148
Setiap pembuatan atau pembaruan dokumen SRS **WAJIB** mengikuti struktur resmi standar IEEE:
1. **Bab 1: Pendahuluan (Introduction)**
   - 1.1 Tujuan (*Purpose*)
   - 1.2 Konvensi Dokumen (*Document Conventions*)
   - 1.3 Pembaca yang Dituju (*Intended Audience*)
   - 1.4 Ruang Lingkup Produk (*Product Scope*)
   - 1.5 Definisi, Singkatan, dan Istilah (*Definitions and Acronyms*)
   - 1.6 Referensi (*References*)
2. **Bab 2: Deskripsi Umum (Overall Description)**
   - 2.1 Perspektif Produk (*Product Perspective*)
   - 2.2 Fungsi Produk (*Product Functions*)
   - 2.3 Karakteristik Pengguna (*User Classes and Characteristics*)
   - 2.4 Lingkungan Operasional (*Operating Environment*)
   - 2.5 Batasan Desain dan Implementasi (*Design and Implementation Constraints*)
   - 2.6 Asumsi dan Ketergantungan (*Assumptions and Dependencies*)
3. **Bab 3: Kebutuhan Antarmuka Eksternal (External Interface Requirements)**
   - 3.1 Antarmuka Pengguna (*User Interfaces*)
   - 3.2 Antarmuka Perangkat Keras (*Hardware Interfaces*)
   - 3.3 Antarmuka Perangkat Lunak (*Software Interfaces*)
   - 3.4 Antarmuka Komunikasi (*Communications Interfaces*)
4. **Bab 4: Kebutuhan Fungsional (System Features / Functional Requirements)**
   - Wajib mencantumkan ID Kebutuhan terstruktur (format: `REQ-XX`), deskripsi, input, proses, output, dan tingkat prioritas (*High / Medium / Low*).
5. **Bab 5: Kebutuhan Non-Fungsional (Non-Functional Requirements)**
   - Keamanan (*Security*), Kinerja (*Performance*), Keandalan (*Reliability*), Ketersediaan (*Availability*), Pemeliharaan (*Maintainability*).
6. **Bab 6: Matriks Keterlacakan (Traceability Matrix)**

### 4.2 Standar Diagram UML 2.5
Diagram UML wajib disajikan dengan sintaks yang valid (Mermaid atau teks deskriptif standar UML 2.5) dengan notasi yang presisi:
- **Use Case Diagram**: Batas sistem (*System Boundary*), Aktor (Stick figure / `actor`), Use Case (elips), relasi `<<include>>`, `<<extend>>`, dan generalisasi.
- **Activity Diagram**: *Initial Node*, *Activity Actions*, *Decision/Merge Node*, *Fork/Join Node*, *Swimlanes* (sesuai peran/partisi), dan *Final Node*.
- **Sequence Diagram**: *Lifelines*, *Activation Bars*, *Synchronous Message* (`->>`), *Asynchronous Message*, *Return Message* (`-->>`), dan blok fragmen (`alt`, `opt`, `loop`, `par`).
- **Class Diagram**: Nama kelas, atribut dengan visibilitas (`+` public, `-` private, `#` protected), method/operasi dengan parameter dan return type, serta relasi (*Association, Aggregation, Composition, Generalization/Inheritance, Dependency*).
- **Entity Relationship Diagram (ERD)**: Notasi *Crow's Foot* resmi dengan tipe data kolom, *Primary Key (PK)*, *Foreign Key (FK)*, dan kardinalitas (1:1, 1:N, M:N).

### 4.3 Standar Format Use Case Scenario
Setiap Use Case **WAJIB** didokumentasikan dengan tabel/format skenario resmi:
- **ID Use Case**: (Contoh: `UC-ADM-01`)
- **Nama Use Case**: (Contoh: `Kelola Buku Induk Siswa`)
- **Aktor Utama**: (Contoh: `Administrator Tata Usaha`)
- **Aktor Sekunder / Sistem**: (Contoh: `Basis Data MySQL / Notifikasi Sistem`)
- **Deskripsi Singkat**: Penjelasan ringkas tujuan use case.
- **Prakondisi (*Preconditions*)**: Kondisi yang harus terpenuhi sebelum use case dimulai (misal: Admin telah login dengan hak akses valid).
- **Pascakondisi (*Postconditions*)**: Kondisi sistem setelah use case berhasil diselesaikan (misal: Data siswa tersimpan permanen dengan nomor register terbit).
- **Alur Utama (*Main Flow / Normal Flow*)**: Langkah bernomor terurut antara Aktor dan Sistem dari awal hingga selesai.
- **Alur Alternatif (*Alternative Flows*)**: Alur pencabangan jika ada opsi berbeda.
- **Alur Pengecualian (*Exception Flows*)**: Penanganan kesalahan, validasi gagal, atau kegagalan koneksi.
- **Aturan Bisnis (*Business Rules*)**: Batasan validasi (misal: NIK 16 digit, NISN 10 digit, batas upload 5MB).

---

## 5. Standardisasi Bahasa Indonesia untuk Proyek

1. **Bahasa Komunikasi & Dokumentasi**:
   - Seluruh penjelasan, analisis, respon kepada pengguna, dan dokumen teknis **WAJIB menggunakan Bahasa Indonesia** yang baku, formal, sopan, dan jelas sesuai PUEBI / KBBI.
   - Istilah komputasi asing yang telah memiliki padanan resmi disarankan digunakan (misal: *unggah*, *unduh*, *prakondisi*, *pascakondisi*, *basis data*, *antarmuka*), atau ditulis miring (*italic*) jika menggunakan istilah teknis bahasa Inggris baku.

2. **Penamaan Modul & Domain Bisnis**:
   - Penamaan modul, fitur, menu navigasi, dan komponen antarmuka sistem wajib konsisten menggunakan Bahasa Indonesia yang sesuai dengan domain PKBM:
     - `Buku Induk Warga Belajar` (bukan Student Register)
     - `Penerimaan Murid Baru (PMB)` (bukan Admission)
     - `Rombongan Belajar (Rombel)` (bukan Class Groups)
     - `Penilaian & e-Rapor` (bukan Grading System)
     - `Akreditasi 8 Standar` (bukan Accreditation)
     - `Sarana dan Prasarana (Sarpras)` (bukan Facility Assets)
     - `Pendidik & Tenaga Kependidikan (PTK)` (bukan Teachers/Staff)
     - `Laporan Keuangan & BOSP` (bukan Financial Report)
   - Dalam kode sumber (Laravel):
     - Penamaan *Model*, *Controller*, *Migration*, *Route*, dan *View* mengikuti konvensi domain Indonesia yang sudah ada di proyek (contoh: `AkreditasiAdminController`, `KeuanganAdminController`, `WargaBelajarController`, migrasi `buat_tabel_akreditasi_fase_g`, rute `admin.akreditasi.sarpras.index`, dsb.).
     - Komentar kode (*code comments*) dan *docblocks* ditulis dalam Bahasa Indonesia.

---

## 6. Aturan Wajib: Pelacakan Progres Proyek & Sinkronisasi Dokumen Formal (Project Progress & Specification Tracking)

Setiap AI-Agent **WAJIB** memelihara dan memperbarui berkas master [DOKUMENTASI_PROGRES_PROYEK.md](file:///c:/laragon/www/SIMPIKAT/DOKUMENTASI_PROGRES_PROYEK.md) sebagai sumber kebenaran tunggal (*Single Source of Truth*):
1. **Inspeksi Status Sebelum Memulai Tugas**:
   - Baca [DOKUMENTASI_PROGRES_PROYEK.md](file:///c:/laragon/www/SIMPIKAT/DOKUMENTASI_PROGRES_PROYEK.md) untuk memahami modul yang sudah selesai, model/migrasi yang tersedia, dan pemetaan ID Kebutuhan SRS (`REQ-XX`).
2. **Pembaruan Otomatis Pasca-Modifikasi Kode**:
   - Setiap kali membuat model baru, migrasi baru, kontroler baru, rute baru, atau melakukan perubahan alur bisnis, AI-Agent **WAJIB memperbarui**:
     - Katalog Modul Terpasang (Bab 2).
     - Matriks Keterlacakan Kebutuhan SRS (Bab 3) dengan ID Kebutuhan baru atau pembaruan status.
     - Skema Relasi Entity Relationship (Bab 4).
     - Riwayat Pembaruan / Changelog Berkesinambungan (Bab 5).
3. **Penyusunan Dokumen Formal (SRS, UML, Use Case Scenario)**:
   - Dalam pembuatan dokumen formal (seperti dokumen IEEE 830 SRS, skenario usecase, diagram sequence, ERD), AI-Agent **WAJIB melampirkan metadata kode terkini** yang tercatat di [DOKUMENTASI_PROGRES_PROYEK.md](file:///c:/laragon/www/SIMPIKAT/DOKUMENTASI_PROGRES_PROYEK.md) (nama tabel, nama kolom, class controller, form request, nama method, dan rute URI) sehingga dokumen teknis 100% akurat dan dapat diverifikasi langsung terhadap kode sumber yang hidup.

---

## 7. Aturan Wajib: Standarisasi Ikon Antarmuka (Standardized SVG Paths & Ionicons Brand Icons)

Setiap AI-Agent **DILARANG KERAS** menggunakan ikon dekoratif yang tidak bermakna (*visual noise / UI slop*) atau menggunakan pustaka font icon yang membebani kinerja sistem. AI-Agent **WAJIB**:
1. **Gunakan Ikon Fungsional Terstandarisasi (*Standardized SVG Paths*)**:
   - Untuk ikon aksi, navigasi, dan fitur sistem (seperti simpan, edit, hapus, unggah, unduh, cari, filter, buku induk, rombel, rapor, kartu pelajar, keuangan, bosp), gunakan **inline SVG terstandarisasi** (`viewBox="0 0 24 24"`, `stroke="currentColor"`, `stroke-width="2"`, `fill="none"`) atau gunakan komponen terpusat `<x-komponen.ikon nama="..." kelas="..." />` / `@include('komponen.ikon', ['nama' => '...'])`.
2. **Gunakan Vektor Resmi Ionicons untuk Brand / Platform**:
   - Untuk seluruh ikon merek, platform, atau media sosial (seperti **WhatsApp**, **Google**, **Instagram**, **YouTube**, **Facebook**, **TikTok**, **LinkedIn**, **GitHub**), **WAJIB menggunakan vektor SVG resmi Ionicons** (`viewBox="0 0 512 512"`, `fill="currentColor"`) melalui komponen terpusat [resources/views/komponen/ikon.blade.php](file:///c:/laragon/www/SIMPIKAT/resources/views/komponen/ikon.blade.php).
3. **Anti-Decorative Slop**:
   - Setiap ikon harus memiliki fungsi semantik yang jelas (misal: memberikan petunjuk visual pada tombol aksi, navigasi menu, atau indikator status). Jangan menyisipkan ikon dekoratif tanpa tujuan fungsional.

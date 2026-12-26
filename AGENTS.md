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
   - Untuk pembuatan diagram Proses Bisnis (BPMN 2.0), UML 2.5, dan ERD (Mermaid `.md` maupun Draw.io `.drawio`): Aktifkan skill `bpmn-diagramming`, `uml-diagramming`, dan `erd-diagramming`.
   - Untuk pembuatan, perancangan, dan rekonstruksi wireframe antarmuka sistem (Desktop & Mobile) menggunakan Figcraft MCP: Aktifkan skill igcraft-wireframing.
   - Untuk penyusunan, pemeriksaan, audit, revisi, validasi referensi/DOI, dan penerbitan dokumen Proyek Akhir (Seminar Proposal dan Sidang Akhir) format Word (.docx): Aktifkan skill `academic-proyek-akhir`.
3. **Baca Petunjuk `SKILL.md`**: Sebelum mengeksekusi instruksi dari pengguna, baca file `SKILL.md` dari skill terkait menggunakan `view_file` dan patuhi seluruh prinsip di dalamnya.

---

## 2. Aturan Wajib: Analisis Struktur Proyek & Pencegahan Kode Redundan (Code Reuse & Modularization)

Setiap AI-Agent **DILARANG KERAS** langsung menulis kode sebelum memahami struktur berkas yang sudah ada. AI-Agent **WAJIB**:
1. **Analisis Struktur Folder & File Terlebih Dahulu**:
   - Telusuri direktori kerja (`app/Models`, `app/Http/Controllers`, `app/Services`, `app/Traits`, `database/migrations`, `resources/views`, `routes`, dsb.) menggunakan `list_dir` atau `grep_search` sebelum membuat berkas atau fungsi baru.
   - Periksa apakah model, relasi, migrasi, rute, kontroler, atau *helper* sudah ada untuk menghindari duplikasi kode (*redundancy*).
2. **Standardisasi Komponen yang Dapat Digunakan Kembali (*Reusable Components*)**:
   - Setiap ada komponen antarmuka yang sudah distandarisasi di `resources/views/komponen/ui/*`, AI-Agent **WAJIB MENGGUNAKAN KEMBALI (*MANDATORY REUSE*)** dan **DILARANG KERAS** membuat elemen HTML manual ad-hoc.
   - **Semua Dropdown / Input Pilihan**: **WAJIB 100% menggunakan `<x-komponen.ui.dropdown-searchable ... />`**. Dilarang keras membuat elemen `<select>` polos biasa tanpa fitur live-search.
   - **Semua Modal Formulir Operasional**: **WAJIB 100% menggunakan `<x-komponen.ui.modal-operasional ... />`**. Modal ini mengusung pola adaptif mobile-first *Bottom Sheet Drawer* (gaya `presensi-pikat-v2`) dengan pill handle grabber, transisi geser ke atas yang halus, tombol aksi sentuh jempol ergonomis, dan backdrop overlay gelap pekat tanpa blur.
   - **Semua Input Unggah Berkas**: **WAJIB 100% menggunakan `<x-komponen.ui.drag-drop-upload ... />`**. Dilarang keras membuat `<input type="file">` manual tanpa wrapper standar.
   - **Semua Tombol Aksi**: **WAJIB menggunakan `<x-komponen.ui.tombol ... />`** yang responsif dan berukuran sentuh minimal 44x44px di mobile.
   - **Semua Tabel Data di Mobile Wajib Menjadi Kartu (*Mandatory Table-to-Card*)**: Pada layar ponsel/mobile (`block md:hidden`), **SETIAP DATA PADA TABEL WAJIB 100% DITAMPILKAN SEBAGAI KARTU (*CARD*)** agar pengguna smartphone nyaman membaca data tanpa scroll horizontal. Tabel relasional hanya diperbolehkan pada viewport desktop (`hidden md:block` / `md:table`).
   - Jangan pernah menulis ulang kode UI yang sama berulang kali di berbagai *view*. Gunakan direktif `@include('komponen....')` atau tag Blade Component `<x-... />`.
   - Untuk logika bisnis backend yang berulang, gunakan *Service Classes*, *Traits*, *Form Requests*, atau *Custom Helper* terpusat.

---

## 3. Memori Proyek SIMPIKAT & Konteks Bisnis

### 3.1 Identitas & Deskripsi Proyek
- **Nama Sistem**: **SIMPIKAT** (*Sistem Informasi Manajemen PKBM Pintar Berbakat*).
- **Jenis Sistem**: Sistem Informasi Manajemen & ERP Pendidikan Non-Formal (Fokus Murni: Pendidikan Kesetaraan Paket A, Paket B, dan Paket C).
- **Kebaruan Regulasi Kurikulum**:
  - Sesuai dengan **Kurikulum Merdeka** (Permendikbudristek No. 12 Tahun 2024), pada jenjang Paket C **sudah tidak ada penjurusan IPA dan IPS**. Struktur kurikulum menggunakan Fase E (Kelas X / Umum) dan Fase F (Kelas XI & XII / Mata Pelajaran Pilihan sesuai minat dan bakat).
  - Pada PKBM Pintar Berbakat sebagai objek penelitian, **TIDAK ADA program kecakapan hidup, kursus, maupun pelatihan vokasi**. Seluruh proses bisnis dan dokumentasi berfokus secara eksklusif pada Pendidikan Kesetaraan Paket A, B, dan C.
- **Teknologi Utama**: PHP 8.2+, Laravel 11/12 (MVC), MySQL Relational Database, Blade Template Engine, Tailwind CSS v4, JavaScript Vanilla, Spatie Role-Based Access Control (RBAC).
- **Metodologi Pengembangan**: Wajib menggunakan metodologi **Agile** (Agile Development Lifecycle) berbasis siklus iteratif dan adaptif (*perencanaan kebutuhan adaptif, desain & implementasi modular berulang, pengujian berkelanjutan, serta umpan balik pengguna langsung*).
- **Pilar Modul Utama**:
  1. **CMS & Portal Publik**: Profil lembaga, program kesetaraan, berita, testimoni, FAQ, dan widget kontak WhatsApp dinamis.
  2. **Penerimaan Murid Baru (PMB) Online**: Alur pendaftaran multi-tahap, verifikasi berkas, dan konversi pesan konsultasi.
  3. **Buku Induk Murid Lengkap**: Perekaman data permanen format komprehensif Bagian A s.d. L terintegrasi variabel Dapodik, validasi NIK/NISN, nomor register otomatis (REG-YYYY-XXXX), dan *Integrity Locking*.
  4. **Akademik, Kurikulum & Rombel**: Tahun ajaran, struktur Kurikulum Merdeka (Fase A s.d. F), rombongan belajar, penugasan tutor, dan e-Rapor format cetak A4.
  5. **Kartu Pelajar Digital**: Kartu pelajar digital resmi siap cetak dengan pasfoto, NIS (8 digit lokal PKBM), NISN (10 digit nasional Dapodik), Nomor Register Buku Induk Murid, dan Stempel Pengesahan Satuan Pendidikan resmi (Sistem ini tidak menggunakan QR Code).
  6. **Kesiapan 8 Standar Akreditasi BAN-PDM / BAN-PNF**: 72 butir instrumen digital (Profil Pimpinan, Legalitas, Sarpras, Keuangan/BOSP/RAPB/Buku Kas, Kurikulum, RPP, Monev IKBM, Prestasi).
  7. **Manajemen 5 Peran Pengguna (RBAC)**: Admin, Kepala Sekolah, Tutor, Murid, dan Orang Tua.


---

## 4. Standarisasi Dokumen & Diagram Resmi

### 4.1 Standar Software Requirements Specification (SRS) (IEEE 830 / ISO/IEC/IEEE 29148)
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

### 4.2 Standar Diagram UML 2.5 (Use Case & Behavioral Diagrams)
Diagram UML wajib disajikan dengan sintaks yang valid (Mermaid atau teks deskriptif standar UML 2.5) dengan notasi yang presisi:
- **Use Case Diagram**:
  - **Batas Sistem (*System Boundary / Subject*)**: Kotak persegi panjang berlabel sistem (*SIMPIKAT*). Seluruh elips use case berada di dalam batas, sedangkan aktor di luar batas.
  - **Aktor (*Actor*)**: Entitas pengguna/sistem luar (5 peran resmi: Super Admin, Admin TU, Tutor, Warga Belajar, Orang Tua). Aktor utama di kiri, aktor sekunder di kanan.
  - **Use Case**: Elips dengan penamaan **Kata Kerja Aktif + Objek** (contoh: *Mengelola Buku Induk Siswa*, *Menerbitkan e-Rapor*, *Mencatat Kas Masuk*).
  - **Relasi**:
    - **Asosiasi**: Garis solid antara aktor dan use case.
    - **Include (`<<include>>`)**: Garis putus-putus berarah dari use case dasar ke use case wajib (*mandatory shared sub-flow*).
    - **Extend (`<<extend>>`)**: Garis putus-putus berarah dari use case opsional ke use case dasar disertai kondisi / titik perluasan (*extension point*).
    - **Generalisasi**: Garis panah segitiga tertutup untuk pewarisan peran aktor atau spesialisasi use case.
- **Activity Diagram**: *Initial Node*, *Activity Actions*, *Decision/Merge Node*, *Fork/Join Node*, *Swimlanes* (sesuai peran/partisi), dan *Activity Final Node*.
- **Sequence Diagram**: *Lifelines*, *Activation Bars*, *Synchronous Message* (`->>`), *Asynchronous Message*, *Return Message* (`-->>`), dan blok fragmen (`alt`, `opt`, `loop`, `par`).
- **Class Diagram**: Nama kelas, atribut dengan visibilitas (`+` public, `-` private, `#` protected) dan tipe data, method/operasi dengan parameter dan return type, serta relasi (*Association, Aggregation, Composition, Generalization/Inheritance, Dependency*).
- **Entity Relationship Diagram (ERD)**: Notasi *Crow's Foot* resmi dengan tipe data kolom, *Primary Key (PK)*, *Foreign Key (FK)*, dan kardinalitas (1:1, 1:N, M:N) sesuai skill `erd-diagramming`. Untuk file Draw.io (`.drawio`), wajib mengikuti template `docs/ERD/ERD Kelompok Stuck.drawio`: ukuran bangun datar diperbesar (`Entitas` `200x70` / `220x120`, `Relasi Rhombus` `220x110`), nama relasi wajib Kata Kerja Aktif (*Me-*), penggunaan `ISA` konsisten, bebas perpotongan dan tabrakan garis (*Zero Line Crossing & Zero Collision* dengan jarak paralel `>= 50px` serta distribusi port 4 sisi), dan wajib menyertakan blok `Kamus Data:` (`ENTITAS` & `RELASI`) lengkap di dalam kanvas.
- **Business Process Diagram (BPMN 2.0)**: Mengacu pada skill `bpmn-diagramming` dengan swimlane terpisah per aktor dan sistem, Start Event ("Mulai") lurus vertikal ke proses pertama, simbol jajar genjang untuk data Input/Output, larangan tag `<br>`, dan tepat satu End Event ("Selesai").

### 4.3 Standar Format Use Case Scenario (Cockburn / IEEE Standard)
Setiap Use Case **WAJIB** didokumentasikan dengan tabel skenario lengkap yang dapat diverifikasi ke kode program:

| Elemen Skenario | Deskripsi / Nilai Spesifikasi |
| :--- | :--- |
| **ID Use Case** | `UC-[KODE_MODUL]-[NOMOR]` (Contoh: `UC-PMB-01`, `UC-BI-02`, `UC-GAJI-03`, `UC-KEU-01`) |
| **Nama Use Case** | Nama use case berupa kata kerja aktif (Contoh: *Memverifikasi dan Menerbitkan Buku Induk Siswa*) |
| **ID Kebutuhan Terkait** | Pemetaan ke SRS (Contoh: `REQ-BI-01`, `REQ-BI-02`) |
| **Tingkat (*Level*)** | *User-Goal Level* (Tujuan Pengguna) / *Subfunction Level* |
| **Aktor Utama** | Peran pengguna yang menginisiasi tindakan (Contoh: *Admin Tata Usaha*) |
| **Aktor Sekunder** | Sistem eksternal atau subsistem pendukung (Contoh: *Basis Data MySQL*, *Layanan SSO*) |
| **Pemicu (*Trigger*)** | Peristiwa pemicu (Contoh: *Admin memilih menu verifikasi calon siswa pada daftar pendaftar PMB*) |
| **Deskripsi Singkat** | Penjelasan ringkas sasaran bisnis use case |
| **Prakondisi (*Preconditions*)** | Kondisi yang **wajib terpenuhi** sebelum use case dimulai |
| **Pascakondisi Sukses (*Success End Condition*)** | Kondisi sistem dan basis data setelah use case berhasil diselesaikan |
| **Pascakondisi Gagal (*Failure End Condition*)** | Kondisi rollback / pesan kesalahan jika use case dibatalkan atau gagal |
| **Alur Utama (*Main Success Scenario*)** | Langkah bernomor urut interaksi Aktor dan Respons Sistem secara detail |
| **Alur Alternatif (*Alternative Flows*)** | Langkah pencabangan jika ada opsi berbeda (misal: `3a. Berkas tidak lengkap...`) |
| **Alur Pengecualian (*Exception Flows*)** | Penanganan kesalahan sistem/validasi (misal: `4e. NIK/NISN duplikat...`) |
| **Aturan Bisnis (*Business Rules*)** | Batasan validasi domain (misal: NIK 16 digit, format registrasi `REG-YYYY-XXXX`) |
| **Metadata Implementasi Kode** | Keterlacakan kode Laravel: Class Controller, Form Request, Model/Tabel, dan Rute URL |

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
4. **Anti-Redundansi Ikon & Teks Label (Zero Duplicate Symbol Clutter)**:
   - Dilarang keras menduplikasi simbol ikon ke dalam teks label tombol atau tautan aksi.
   - Contoh yang **DILARANG KERAS**: Menulis teks `"+ Tambah Data"` atau `"+ Catat Transaksi"` pada tombol yang sudah menggunakan atribut `ikon="plus"` atau mengandung tag `<x-komponen.ikon nama="plus" ... />`, karena akan memunculkan tanda plus ganda (`+ +`) yang merusak estetika antarmuka.
   - Begitu pula dilarang menulis teks `"- Hapus"`, `"- Catat Keluar"`, `"x Tutup"` jika tombol sudah dilengkapi ikon terkait.
   - **Aturan Baku**: Jika tombol sudah berikon, teks label tombol wajib bersih dan murni berupa kata atau frasa deskriptif (contoh: `"Tambah Data"`, `"Catat Uang Masuk"`, `"Catat Uang Keluar"`, `"Tutup"`).

---

## 8. Aturan Wajib: Larangan Karakter Em-Dash ( - ) & Anti-AI Slop Writing

Setiap AI-Agent **DILARANG KERAS** menggunakan gaya bahasa dan tipografi khas AI Slop / LLM cliché:
1. **Larangan Mutlak Penggunaan Karakter Em-Dash (` - `) atau En-Dash (`-`)**:
   - Dilarang menggunakan karakter ` - ` atau `-` dalam teks percakapan, respon kepada pengguna, dokumentasi teknis, komentar kode, berkas markdown, maupun teks tampilan antarmuka (Blade views).
   - Karakter em-dash adalah tanda khas kalimat generatif AI yang terasa kaku dan artifisial.
2. **Gunakan Tanda Baca Alami & Baku Sesuai PUEBI**:
   - Gunakan tanda baca standar bahasa Indonesia yang bersih dan natural: titik (`.`), koma (`,`), tanda hubung standar (`-`), titik dua (`:`), atau tanda kurung `(...)`.
   - Untuk kalimat penjelas, gunakan klausa dengan koma atau kurung daripada memotong alur kalimat dengan em-dash.
3. **Bahasa Lugas, Presisi, dan Anti-Hyperbole**:
   - Hindari ungkapan klise AI (seperti: *"menyelami lebih dalam"*, *"tapestri solusi"*, *"merajut masa depan"*, *"dalam lanskap dinamis"*).
   - Gunakan kalimat teknis yang tegas, lugas, padat, dan profesional tanpa filler.

---

## 9. Aturan Wajib: Desain Antarmuka Responsif Mobile-First & Transformasi Komponen Adaptif

Setiap perancangan atau modifikasi antarmuka Blade **WAJIB** menerapkan prinsip responsivitas mobile-first secara ketat:

1. **Kewajiban Mutlak Transformasi Tabel Data ke Kartu Mobile (Mandatory Table-to-Card Pattern)**:
   - **ATURAN MUTLAK**: Ketika berada pada viewport mobile/smartphone, **SETIAP BARIS DATA PADA TABEL WAJIB DIJADIKAN SEBAGAI KARTU (*CARD*)** (`block md:hidden` atau kumpulan kartu vertikal `flex flex-col gap-3`).
   - Dilarang keras membiarkan tabel data mentah yang lebar terpotong atau hanya mengandalkan scroll horizontal pada ponsel.
   - Pola Presentasi Ganda (*Dual Presentation Architecture*):
     - **Tampilan Desktop (`hidden md:block` / `md:table`)**: Tabel relasional tabular lengkap dengan header kolom rapi, perataan nominal monospace presisi, dan aksi inline.
     - **Tampilan Mobile (`block md:hidden`)**: Setiap baris data otomatis dirender ulang sebagai kartu informasi mandiri (*card view*), dilengkapi badge status kontras, detail penting bernilai tinggi (*glanceable metadata*), serta tombol aksi berukuran sentuh minimal 44x44px yang ramah ketukan jempol (*thumb-friendly*).
2. **Kewajiban Mutlak Responsivitas Seluruh Tombol di Mobile (Mandatory Mobile-First Responsive Buttons)**:
   - **SEMUA TOMBOL SISTEM WAJIB 100% RESPONSIF DI MOBILE TANPA KECUALI**:
     - Setiap baris atau kelompok tombol aksi (header halaman, toolbar filter, footer modal formulir, maupun tombol pada kartu data mobile) **WAJIB menerapkan layout adaptif**:
       - Kontainer tombol pada viewport mobile (< sm) wajib menggunakan `flex flex-col sm:flex-row sm:items-center gap-2.5 w-full sm:w-auto`.
       - Setiap tombol aksi utama di mobile **WAJIB memenuhi lebar kontainer (`w-full sm:w-auto justify-center`)** agar nyaman ditekan oleh jempol (*thumb-friendly*). Dilarang keras membiarkan tombol header berdesakan horizontal, teksnya terpotong, atau saling tumpang tindih pada layar sempit 360px s.d. 414px.
       - Seluruh tombol aksi, link navigasi, ikon interaktif, dan kontrol form **wajib memiliki target sentuh minimal 44x44 pixel (`min-h-[44px]` atau `p-2.5`)** dengan jarak aman antar-elemen untuk mencegah salah tekan (*fat-finger prevention*).
       - Pada footer modal dialog/operasional, tombol formulir wajib disusun terbalik di mobile (`flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5`), di mana tombol Simpan/Aksi Utama berada di atas dan tombol Batal berada di bawah agar ergonomis bagi kedua jempol tangan pengguna ponsel.
3. **Formulir & Filter Pencarian Adaptif**:
   - Grid formulir multi-kolom (2 atau 3 kolom) wajib otomatis berubah menjadi 1 kolom (`grid-cols-1 md:grid-cols-2 lg:grid-cols-3`) pada viewport mobile.
   - Toolbar aksi pencarian dan filter bertransformasi menjadi susunan vertikal atau drawer collapsible.
4. **Modal Dialog & Bottom Sheet Drawer**:
   - Modal popup di desktop bertransformasi menjadi modal adaptif atau *bottom sheet* di mobile (`fixed inset-x-0 bottom-0 rounded-t-2xl max-h-[90vh] overflow-y-auto`) dengan penutup klik luar (*backdrop click*) dan scroll internal yang mulus.
5. **Grid Statistik & Bento Card Proporsional**:
   - Grid statistik 4 atau 6 kolom otomatis menyesuaikan menjadi 2 kolom di tablet dan 1-2 kolom di ponsel (`grid-cols-2 sm:grid-cols-3 lg:grid-cols-6`) dengan penyesuaian ukuran font angka agar tidak terjadi *text wrapping* yang berantakan.
6. **Pencegahan Overflow Horizontal (Zero Horizontal Scroll)**:
   - Pastikan tidak ada elemen kontainer, teks, atau gambar yang memicu scroll horizontal pada layar ponsel dengan lebar 360px s.d. 414px (`overflow-x-hidden`, `break-words`, `truncate`, `w-full max-w-full`).

---

## 10. Aturan Wajib: Larangan Efek Backdrop Blur & Standardisasi Drop Overlay Hitam Beropacity (Dark Backdrop Overlay)

Setiap AI-Agent **DILARANG KERAS** menggunakan efek kaca kabur (*backdrop-blur*, `backdrop-filter: blur(...)`, atau `backdrop:backdrop-blur-*`) pada modal dialog, drawer, dropdown, overlay sidebar, maupun popup sistem. AI-Agent **WAJIB**:
1. **Larangan Mutlak Efek Blur**:
   - Dilarang menambahkan kelas Tailwind seperti `backdrop-blur`, `backdrop-blur-sm`, `backdrop-blur-xs`, `backdrop-blur-md` atau properti CSS `backdrop-filter: blur(...)` pada backdrop modal atau kontainer overlay. Efek blur membebani rendering GPU, memicu artefak visual di peramban seluler, dan menyulitkan fokus pengguna.
2. **Gunakan Drop Overlay Hitam Polos dengan Opacity**:
   - Gunakan warna latar overlay hitam semi-transparan yang bersih dan tegas: `bg-black/60` (atau `bg-slate-900/60` / `rgba(0, 0, 0, 0.65)`).
   - Pada elemen `<dialog>`, gunakan `dialog::backdrop { background-color: rgba(0, 0, 0, 0.65); backdrop-filter: none !important; }` atau kelas Blade `backdrop:bg-black/60`.
3. **Kontras & Kejelasan Fokus Visual**:
   - Overlay gelap dengan transparansi murni memberikan pemisahan layer yang jelas antara konten latar belakang dan modal aktif di atasnya tanpa distorsi blur.

---

## 11. Aturan Wajib: Standardisasi Styling app.css & Ekosistem Komponen Reusable

Setiap perancangan antarmuka, pembaruan layout, dan pembuatan halaman Blade **WAJIB**:
1. **Inspeksi Standardisasi & Katalog Komponen Terlebih Dahulu (Pre-Implementation Component Check)**:
   - Sebelum membuat berkas Blade baru atau memodifikasi halaman yang sudah ada, AI-Agent **WAJIB membaca dan mematuhi** panduan master [docs/arsitektur/STANDARISASI_STYLE_DAN_EKOSISTEM_KOMPONEN.md](file:///c:/laragon/www/SIMPIKAT/docs/arsitektur/STANDARISASI_STYLE_DAN_EKOSISTEM_KOMPONEN.md) serta memeriksa komponen yang sudah tersedia di `resources/views/komponen/ui/*`.
   - Wajib menggunakan komponen yang sudah terstandardisasi:
     - **Unggah Berkas / Dokumen / Gambar**: Wajib gunakan komponen `<x-komponen.ui.drag-drop-upload ... />` (jangan membuat `<input type="file">` manual tanpa wrapper standar).
     - **Pilihan / Dropdown Pilihan**: Wajib gunakan komponen `<x-komponen.ui.dropdown-searchable ... />` (jangan membuat elemen `<select>` polos biasa agar seluruh dropdown memiliki fitur pencarian cepat / *searchable*).
     - **Tombol & Aksi Terstandarisasi**: Wajib gunakan komponen `<x-komponen.ui.tombol ... />` atau arsitektur tombol `app.css`. Setiap grup tombol aksi wajib responsif mobile-first (`w-full sm:w-auto`, tata letak adaptif `flex-col sm:flex-row`, jarak aman antar-elemen, dan target sentuh minimal 44x44px `min-h-[44px]` untuk mencegah *fat-finger* di layar smartphone).
     - **Ikon Antarmuka**: Wajib gunakan `<x-komponen.ikon nama="..." />` atau SVG terstandarisasi.
     - **Modal Operasional Formulir (Mobile Bottom Sheet)**: Wajib gunakan komponen `<x-komponen.ui.modal-operasional ... />` untuk setiap form modal input data, penambahan, edit, atau entri transaksi. Pada layar ponsel, modal otomatis bertransformasi menjadi **Bottom Sheet Drawer** (gaya `presensi-pikat-v2`) dengan handle pill grabber, scroll internal, dan tombol aksi sentuh jempol ergonomis.
     - **Modal Konfirmasi Tindakan**: Wajib gunakan `<x-komponen.ui.modal-konfirmasi ... />` untuk konfirmasi hapus atau tindakan kritis dengan backdrop hitam pekat `backdrop:bg-black/60` (tanpa blur).
     - **Badge Status & Label**: Wajib gunakan `<x-komponen.ui.badge-status ... />`.
     - **Kartu Metrik / Statistik**: Wajib gunakan `<x-komponen.ui.kartu-statistik ... />` atau Bento Grid `app.css`.
     - **Filter & Bilah Pencarian**: Wajib gunakan `<x-komponen.ui.search-filter ... />`.
2. **Mematuhi Desain Terstandarisasi app.css**:
   - Seluruh token warna wajib menggunakan **Tricolor Identity PKBM Pintar Berbakat**: Primary Navy (`#1B3A78`), Accent Red (`#E31E24`), Accent Gold/Orange (`#F5A017`), Status Emerald (`#10B981`), dan Netral Slate/Ink.
   - Tipografi wajib terstandarisasi: Font Utama `'Satoshi', 'Geist'` dan Font Monospace `'JetBrains Mono'`.
   - Gunakan Button Architecture, Double-Bezel Card System, dan Bento Grid yang telah dikonfigurasi di `resources/css/app.css`.
3. **Membangun & Menggunakan Ekosistem Komponen Terpusat**:
   - Setiap elemen UI yang dipakai berulang wajib diletakkan di `resources/views/komponen/` (seperti `ikon.blade.php`, `modal-konfirmasi`, `badge-status`, `search-filter`, `drag-drop-upload`, `kartu-statistik`).
   - Dilarang melakukan duplikasi kode HTML/CSS antar-view.

---

## 12. Aturan Wajib: Pencatatan Perubahan Signifikan & Penulisan Laporan Proyek Akhir di Folder docs/

Setiap kali AI-Agent membuat atau memodifikasi fitur penting, modul baru, skema database (tabel/migrasi baru), rute utama, atau perombakan sistem, AI-Agent **WAJIB**:
1. **Mencatat Perubahan Signifikan**:
   - Mencatat penambahan fitur penting, skema tabel, dan rute baru ke dalam file dokumen [docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md](file:///c:/laragon/www/SIMPIKAT/docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md) serta [DOKUMENTASI_PROGRES_PROYEK.md](file:///c:/laragon/www/SIMPIKAT/DOKUMENTASI_PROGRES_PROYEK.md).
2. **Kualitas Penulisan Paragraf Mendalam (Multi-Paragraph Standard)**:
   - Setiap pembahasan sub-bab dalam laporan proyek akhir wajib diuraikan sejelas-jelasnya dan mendalam dengan susunan **multi-paragraf** (tidak dibatasi hanya dalam satu paragraf ringkas).
3. **Standar Daftar Pustaka dengan DOI Valid (Zero Fake/Hallucinated DOIs)**:
   - Seluruh referensi jurnal dan prosiding ilmiah **WAJIB menyertakan Digital Object Identifier (DOI) yang valid dan aktif** (`https://doi.org/10.xxxx/...`). Dilarang keras membuat DOI palsu (*DOI gaib*).
   - Sumber buku dan regulasi pemerintah (Permendikbudristek) wajib menyertakan penerbit resmi atau tautan aktif JDIH Kemendikbudristek.
4. **Menjaga Struktur Skema Proyek Akhir Terstandarisasi**:
   - Dokumen proyek akhir di folder `docs/` wajib selalu mencerminkan status implementasi aktual dengan sistematika:
     - **BAB I PENDAHULUAN** (Latar Belakang, Rumusan Masalah, Tujuan, Batasan Masalah, Manfaat).
     - **BAB II TINJAUAN PUSTAKA** (Teori SIM, Konsep ERP Pendidikan Kesetaraan & Vokasi PKBM, 8 Standar BAN-PDM/BAN-PNF, Laravel MVC, Blade, MySQL, SSO).
     - **BAB III METODOLOGI** (Teknik Pengumpulan Data, Analisis Sistem yang Berjalan As-Is, Siklus Agile).
     - **BAB IV HASIL DAN PEMBAHASAN** (Gambaran Umum Sistem, Analisis Kebutuhan Pengguna, Fungsional REQ-XX, Non-Fungsional, Perancangan Sistem: Use Case Diagram, Use Case Skenario, ERD Crow's Foot, Struktur Menu RBAC, Implementasi Database, Implementasi Tampilan Sistem berbasis `app.css` & Komponen, serta Hosting/Deployment).
     - **BAB V KESIMPULAN DAN SARAN** (Kesimpulan Implementasi, Saran Pengembangan Lanjutan).
     - **DAFTAR PUSTAKA** (Jurnal dengan DOI Valid, Buku, Regulasi Permendikbudristek Resmi).
     - **LAMPIRAN** (Log Perubahan Signifikan Sistem, Struktur Rute, Matriks Hak Akses RBAC).

---

## 13. Aturan Wajib: Arsitektur Modul Keuangan Sederhana & Penggajian Tutor Terpadu

Setiap perancangan dan implementasi fitur keuangan dan penggajian tutor **WAJIB** mengikuti arsitektur:
1. **Penyederhanaan Keuangan (*No-Accounting Cashflow*)**:
   - Form pencatatan kas harian menggunakan pendekatan **Jenis (Pemasukan/Pengeluaran) + Label Kategori + Nilai (Rp) + Bukti**. Dilarang membebani staf TU dengan istilah akuntansi rumit (debit/kredit).
   - Pemetaan ke Buku Kas Umum (BKU) dan laporan BOSP berjalan otomatis di balik layar untuk memenuhi Standar 7 BAN-PDM.
2. **Penggajian Tutor Terpadu (Presensi Pikat + SIMPIKAT + SK Dinamis)**:
   - File ekspor dari `presensi-pikat-v2` hanya memuat **Durasi Tutor Mengajar** (Poin 1: Komunitas dan Poin 2: Distance Learning).
   - Seluruh poin upah lainnya dikelola di SIMPIKAT: Poin 3 (Matrikulasi), Poin 4 (Kasus Khusus), Poin 5 (Asesmen STS/SAS/SAT), Poin 6 (Penyusunan Rapor), Poin 7 (Rapat), Poin 8 (Outing), Poin 9 (Tugas Tambahan/Akreditasi), serta baris dinamis `+ Tambah Upah` / `- Potongan`.
   - **SK Berversi (*SK Versioning*)**: Tarif disimpan dalam tabel `sk_penggajian_tutor` dan `sk_penggajian_item` (dilarang hardcode) agar riwayat penggajian lama tidak berubah saat ada SK baru.
   - **Otomasi Jurnal Kas**: Penggajian yang disetujui otomatis tercatat sebagai pengeluaran kas di SIMPIKAT dengan label **"Honorarium Tutor"**.
   - Dokumen acuan lengkap: [docs/perencanaan/RENCANA_IMPLEMENTASI_KEUANGAN_DAN_PENGGAJIAN_TUTOR.md](file:///c:/laragon/www/SIMPIKAT/docs/perencanaan/RENCANA_IMPLEMENTASI_KEUANGAN_DAN_PENGGAJIAN_TUTOR.md).

---

## 14. Aturan Wajib: Penyediaan Berkas Versi DOCX Bersamaan dengan Markdown (Mandatory Synchronized DOCX Versioning)

Setiap kali membuat, merevisi, atau memperbarui dokumen formal sistem di folder `docs/` (terutama SRS di `docs/SRS/`, skenario/panduan di `docs/UML/`, dan laporan di `docs/laporan/`), AI-Agent **WAJIB 100% selalu menyediakan dan memperbarui berkas versi `.docx` padanannya** menggunakan pustaka `python-docx`. Dilarang keras hanya meninggalkan dokumen dalam format `.md` saja tanpa menyertakan versi `.docx` resmi siap cetak yang setara, rapi, dan terformat presisi.








---

## 15. Aturan Wajib: Larangan Penggunaan Kode QR (Zero QR Code Enforcement)

Sistem SIMPIKAT secara tegas **TIDAK MENGGUNAKAN FITUR KODE QR (QR CODE)** dalam seluruh modul dan alur operasional:
1. **Tidak Ada Kode QR pada Kartu Pelajar**: Kartu Pelajar Digital resmi mengandalkan Nomor Induk Siswa (NIS lokal PKBM 8 digit), Nomor Induk Siswa Nasional (NISN 10 digit Dapodik), Nomor Register Buku Induk Murid, serta Stempel Pengesahan Satuan Pendidikan resmi. Sisi belakang kartu memuat Syarat dan Ketentuan serta stempel validasi resmi kepala satuan pendidikan tanpa kode QR.
2. **Tidak Ada Kode QR untuk Autentikasi / Login**: Seluruh autentikasi pengguna masuk ke sistem SIMPIKAT dilakukan secara aman melalui formulir masuk terpadu berbasis kombinasi multi-identifier (Username, Email, NISN, NIS, atau Nomor Register) dan kata sandi akun.
3. **Pembersihan Dependensi & Komponen**: Dilarang menginstal atau mengimpor pustaka generator QR eksternal. Seluruh tampilan dan dokumen cetak wajib bersih dari visual kode QR.

# Aturan & Panduan Antigravity / Gemini AI-Agent untuk Proyek SIMPIKAT

Dokumen ini mereferensikan dan menegakkan seluruh aturan resmi yang didefinisikan dalam [AGENTS.md](file:///c:/laragon/www/SIMPIKAT/AGENTS.md).

## Ringkasan Prinsip Utama:
1. **Wajib Pre-Task Skill Evaluation**: Periksa seluruh *skills* yang tersedia (`.agents/skills`, builtin, plugins) dan gunakan petunjuk `SKILL.md` sebelum memulai pekerjaan.
2. **Wajib Analisis Struktur & Penggunaan Kembali Komponen (Mandatory Component Reuse)**:
   - Selalu inspeksi struktur folder/file (`app/Models`, `app/Http/Controllers`, `database/migrations`, `resources/views`, `resources/views/komponen`, `routes`) sebelum membuat kode baru.
   - **MANDATORY REUSE**: Setiap ada komponen yang sudah distandarisasi, AI-Agent **WAJIB MENGGUNAKAN KEMBALI** dan **DILARANG KERAS** membuat elemen HTML manual ad-hoc.
   - **Semua Dropdown**: Wajib 100% menggunakan `<x-komponen.ui.dropdown-searchable ... />` (dilarang memakai tag `<select>` polos biasa).
   - **Semua Modal Operasional Formulir**: Wajib 100% menggunakan `<x-komponen.ui.modal-operasional ... />` yang mengadopsi tampilan adaptif mobile-first *Bottom Sheet Drawer* (gaya `presensi-pikat-v2`) dengan pill handle bar dan scroll internal.
   - **Semua Upload Berkas**: Wajib 100% menggunakan `<x-komponen.ui.drag-drop-upload ... />`.
   - **Semua Tombol Aksi**: Wajib menggunakan `<x-komponen.ui.tombol ... />` yang responsif.
   - **Semua Tabel Data di Mobile Wajib Menjadi Kartu**: Setiap data pada tabel WAJIB 100% ditampilkan sebagai kartu (*card view*) pada tampilan mobile agar pengguna nyaman melihat data tanpa terpotong atau scroll horizontal.
3. **Memori Proyek SIMPIKAT & Kebaruan Kurikulum**: Memahami secara utuh domain *SIM PKBM Pintar Berbakat* yang berfokus murni pada **Pendidikan Kesetaraan (Paket A, Paket B, dan Paket C)**. Mengikuti regulasi Kurikulum Merdeka terbaru (Permendikbudristek No. 12 Tahun 2024) di mana **sudah tidak ada penjurusan IPA dan IPS pada Paket C**, serta pada PKBM objek penelitian **TIDAK ADA program kecakapan hidup, kursus, maupun pelatihan vokasi**. Seluruh rekayasa perangkat lunak dikembangkan menggunakan metodologi **Agile** (Agile Development Lifecycle).

   - Untuk pembuatan, perancangan, dan rekonstruksi wireframe antarmuka sistem (Desktop & Mobile) menggunakan Figcraft MCP: Aktifkan skill igcraft-wireframing.
4. **Standarisasi Dokumen SRS, BPMN 2.0, ERD, Diagram UML 2.5, & Naskah Akademik PA (`bpmn-diagramming`, `uml-diagramming`, `erd-diagramming`, `academic-proyek-akhir`)**:
   - Penyusunan, audit, pemeriksaan, dan revisi naskah Seminar Proposal dan Sidang Akhir wajib mengacu pada skill `academic-proyek-akhir`.
   - SRS wajib mengikuti struktur standar IEEE Std 830-1998 / ISO/IEC/IEEE 29148.
   - Diagram UML wajib standar resmi UML 2.5: **Use Case Diagram** (Batas Sistem, 5 Aktor RBAC: Admin, Kepala Sekolah, Tutor, Murid, Orang Tua, elips Use Case berawalan Kata Kerja Aktif, relasi `<<include>>`, `<<extend>>`, asosiasi, generalisasi), Activity Diagram (Swimlanes), Sequence Diagram, Class Diagram, dan ERD Crow's Foot.
   - Pembuatan ERD pada Draw.io (`.drawio`) wajib mengikuti template `docs/ERD/ERD Kelompok Stuck.drawio` sesuai skill `erd-diagramming`: ukuran bangun datar diperbesar (`Entitas` `200x70` / `220x120`, `Relasi Rhombus` `220x110`), nama relasi wajib Kata Kerja Aktif (*Me-*), simbol `ISA` konsisten, bebas perpotongan dan tabrakan garis (*Zero Line Crossing & Zero Collision* dengan jarak paralel `>= 50px` serta distribusi port 4 sisi), dan wajib memuat blok `Kamus Data:` (`ENTITAS` & `RELASI`) lengkap di dalam kanvas.
   - Setiap Use Case **WAJIB disertai Use Case Scenario standar industri (Cockburn / IEEE)** yang mencakup ID Use Case, Nama, ID Kebutuhan SRS, Tingkat, Aktor Utama, Aktor Sekunder, Pemicu, Prakondisi, Pascakondisi Sukses/Gagal, Alur Utama bernomor urut, Alur Alternatif, Alur Pengecualian, Aturan Bisnis, serta **Metadata Implementasi Kode Laravel** (Controller, Method, Form Request, Model/Tabel, Rute URL).
5. **Wajib Bahasa Indonesia**: Seluruh komunikasi, penjelasan teknis, dokumentasi, penamaan modul bisnis (misal: `BukuInduk`, `Akreditasi`, `Sarpras`, `WargaBelajar`, `Rombel`), dan antarmuka pengguna wajib menggunakan Bahasa Indonesia yang baku dan konsisten.
6. **Wajib Pelacakan Progres Proyek & Sinkronisasi Spesifikasi (Project Progress & Specification Tracking)**:
   - Wajib memelihara dan memperbarui berkas master [DOKUMENTASI_PROGRES_PROYEK.md](file:///c:/laragon/www/SIMPIKAT/DOKUMENTASI_PROGRES_PROYEK.md) sebagai *Single Source of Truth*.
   - Setiap ada penambahan model, tabel, migrasi, rute, atau penyesuaian kode, wajib mencatat riwayat pembaruan (*Changelog*) dan memperbarui Matriks Keterlacakan Kebutuhan IEEE 830 (`REQ-XX`).
   - Gunakan metadata kode di [DOKUMENTASI_PROGRES_PROYEK.md](file:///c:/laragon/www/SIMPIKAT/DOKUMENTASI_PROGRES_PROYEK.md) untuk menyusun dokumen formal (SRS, Use Case Scenario, Class Diagram, Activity Diagram, Sequence Diagram, dan ERD) secara presisi.
7. **Wajib Standarisasi Ikon Antarmuka & Anti-Redundansi Teks (Zero Symbol Clutter)**:
   - Dilarang menggunakan ikon dekoratif yang tidak bermakna (*anti-decorative slop*).
   - Ikon fungsional/fitur UI wajib menggunakan **inline SVG path terstandarisasi** (`viewBox="0 0 24 24"`, `stroke="currentColor"`) atau komponen `<x-komponen.ikon nama="..." />`.
   - Ikon brand/sosial (seperti **WhatsApp**, **Google**, **Instagram**, **YouTube**, **Facebook**, **TikTok**, **LinkedIn**, **GitHub**) wajib menggunakan vektor resmi **Ionicons** (`viewBox="0 0 512 512"`, `fill="currentColor"`).
   - **DILARANG KERAS Redundansi Ikon & Teks**: Dilarang menduplikasi simbol ikon ke dalam teks label (contoh dilarang: menulis teks `"+ Tambah"` atau `"+ Catat Masuk"` jika tombol sudah berikon plus, karena akan menghasilkan simbol ganda `+ +`). Teks tombol wajib bersih dan deskriptif murni (misal: `"Tambah Data"`, `"Catat Uang Masuk"`).
8. **Wajib Larangan Karakter Em-Dash ( - ) & Anti-AI Slop Writing**:
   - Dilarang keras menggunakan karakter ` - ` (em-dash) atau `-` (en-dash) dalam respon percakapan, dokumentasi, komentar kode, maupun teks antarmuka Blade.
   - Gunakan tanda baca standar bahasa Indonesia yang bersih dan natural: titik (`.`), koma (`,`), tanda hubung standar (`-`), titik dua (`:`), atau tanda kurung `(...)`.
   - Hindari ungkapan klise hiperbolik khas AI. Gunakan bahasa lugas, teknis, dan profesional.
9. **Wajib Responsivitas Mobile-First, Transformasi Tabel ke Kartu, & Responsivitas Mutlak Seluruh Tombol**:
   - Seluruh halaman wajib optimal pada layar smartphone (360px - 414px) hingga desktop tanpa overflow horizontal.
   - **KEWAJIBAN MUTLAK TABEL**: Di mobile (`block md:hidden`), **SETIAP DATA PADA TABEL WAJIB DIJADIKAN SEBAGAI KARTU (*CARD*)**. Dilarang keras membiarkan tabel mentah lebar terpotong atau memaksa scroll horizontal di smartphone. Format kartu vertikal wajib menyajikan badge status yang kontras, informasi penting yang mudah dipindai, dan tombol aksi sentuh yang nyaman (minimal 44x44px).
   - **KEWAJIBAN MUTLAK RESPONSIVITAS TOMBOL DI MOBILE**:
     - Setiap baris/kelompok tombol aksi (header halaman, toolbar filter, footer modal, atau kartu data) **WAJIB 100% responsif di mobile**.
     - Kontainer tombol pada layar ponsel (`< sm`) wajib menggunakan `flex flex-col sm:flex-row sm:items-center gap-2.5 w-full sm:w-auto`.
     - Tombol aksi utama di mobile **WAJIB memenuhi lebar kontainer (`w-full sm:w-auto justify-center min-h-[44px]`)** agar tombol tidak berdesakan, tidak saling tumpang tindih, dan tidak terpotong teksnya.
     - Seluruh tombol interaktif wajib memenuhi target sentuh ergonomis minimal 44x44px untuk kenyamanan ketukan jempol (*fat-finger prevention*).
     - Pada footer modal, tombol wajib disusun terbalik di mobile (`flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5`) dengan tombol aksi utama di atas tombol batal.
   - Form multi-kolom otomatis menjadi 1 kolom di mobile, modal dialog bertransformasi menjadi modal adaptif / bottom-sheet drawer.
10. **Wajib Larangan Efek Backdrop Blur & Standardisasi Drop Overlay Hitam Beropacity**:
    - Dilarang keras menggunakan `backdrop-blur`, `backdrop-filter: blur(...)`, atau sejenisnya pada modal, drawer, maupun popup.
    - Gunakan drop overlay hitam polos dengan opacity yang tegas dan bersih (`bg-black/60` atau `rgba(0, 0, 0, 0.65)`).
11. **Wajib Standardisasi Styling app.css & Ekosistem Komponen Reusable**:
    - **Inspeksi Komponen Terlebih Dahulu**: Sebelum membuat atau memodifikasi tampilan Blade, AI-Agent WAJIB membaca [docs/arsitektur/STANDARISASI_STYLE_DAN_EKOSISTEM_KOMPONEN.md](file:///c:/laragon/www/SIMPIKAT/docs/arsitektur/STANDARISASI_STYLE_DAN_EKOSISTEM_KOMPONEN.md) dan memanfaatkan komponen terpusat di `resources/views/komponen/ui/*` (seperti `<x-komponen.ui.drag-drop-upload ... />`, `<x-komponen.ui.dropdown-searchable ... />`, `<x-komponen.ui.tombol ... />`, `<x-komponen.ui.modal-operasional ... />` (mobile bottom-sheet), `<x-komponen.ui.modal-konfirmasi ... />`, `<x-komponen.ui.badge-status ... />`, `<x-komponen.ui.kartu-statistik ... />`).
    - Seluruh antarmuka wajib mengikuti token warna resmi Tricolor PKBM Pintar Berbakat (Navy `#1B3A78`, Red `#E31E24`, Gold `#F5A017`, Emerald, Slate), tipografi Satoshi/Geist/JetBrains Mono, Button Architecture, Double-Bezel Card, dan Bento Grids dari `app.css`.
    - Wajib memusatkan komponen yang dapat digunakan kembali ke dalam `resources/views/komponen/*` dan dilarang menduplikasi kode UI antar-view.
12. **Wajib Pencatatan Perubahan Signifikan & Penulisan Laporan Proyek Akhir di Folder docs/**:
    - Setiap penambahan fitur penting, modul baru, skema database/tabel baru, dan rute utama wajib dicatat ke dalam [docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md](file:///c:/laragon/www/SIMPIKAT/docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md) dan [DOKUMENTASI_PROGRES_PROYEK.md](file:///c:/laragon/www/SIMPIKAT/DOKUMENTASI_PROGRES_PROYEK.md).
    - **Standar Multi-Paragraf Mendalam**: Setiap bab/sub-bab wajib diuraikan sejelas-jelasnya dengan susunan multi-paragraf komprehensif (dilarang hanya merangkum dalam satu paragraf pendek).
    - **Standar DOI Valid Mutlak**: Seluruh referensi jurnal/paper ilmiah dalam Daftar Pustaka wajib memiliki DOI yang valid dan dapat diakses (`https://doi.org/...`) tanpa adanya DOI halusinasi/palsu (*zero fake DOIs*).
    - Struktur dokumen laporan akhir wajib terstruktur rapi mengikuti skema 5 Bab (BAB I Pendahuluan, BAB II Tinjauan Pustaka, BAB III Metodologi, BAB IV Hasil dan Pembahasan [Use Case, ERD, Implementasi Database, Tampilan Sistem, Hosting], BAB V Kesimpulan & Saran, Daftar Pustaka, Lampiran).
13. **Wajib Arsitektur Keuangan Sederhana & Penggajian Tutor Terpadu**:
    - Keuangan harian menggunakan pendekatan ramah non-akuntan: **Jenis (Pemasukan/Pengeluaran) + Label Kategori + Nilai (Rp) + Bukti**. Pemetaan ke BKU BOSP berjalan otomatis di belakang layar.
    - Penggajian tutor memadukan durasi mengajar riil dari `presensi-pikat-v2` (Poin 1 & 2) dengan poin-poin SK lainnya (Poin 3 s.d. 9) di SIMPIKAT berbasis SK berversi (*SK Versioning Engine*). Grand total otomatis dibukukan ke kas keuangan SIMPIKAT dengan label "Honorarium Tutor".
    - Panduan rencana implementasi: [docs/perencanaan/RENCANA_IMPLEMENTASI_KEUANGAN_DAN_PENGGAJIAN_TUTOR.md](file:///c:/laragon/www/SIMPIKAT/docs/perencanaan/RENCANA_IMPLEMENTASI_KEUANGAN_DAN_PENGGAJIAN_TUTOR.md).
14. **Wajib Penyediaan Berkas Versi DOCX Bersamaan dengan Markdown (Mandatory Synchronized DOCX Versioning)**:
    - Setiap kali membuat, merevisi, atau memperbarui dokumen formal di folder `docs/` (khususnya SRS di `docs/SRS/`, panduan/skenario di `docs/UML/`, dan laporan di `docs/laporan/`), AI-Agent **WAJIB 100% selalu menyediakan dan memperbarui berkas versi `.docx` padanannya** menggunakan generator `python-docx`.
    - Dilarang hanya meninggalkan dokumen dalam format `.md` saja tanpa menyertakan versi `.docx` siap cetak yang setara dan rapi.









15. **Wajib Larangan Penggunaan Kode QR (Zero QR Code Enforcement)**:
    - Sistem SIMPIKAT secara tegas **TIDAK MENGGUNAKAN FITUR KODE QR (QR CODE)** dalam modul apa pun (login, presensi, verifikasi fisik, atau cetak kartu).
    - Kartu Pelajar Digital ID-1 resmi mengandalkan Nomor Induk Siswa (NIS lokal PKBM 8 digit), Nomor Induk Siswa Nasional (NISN 10 digit Dapodik), Nomor Register Buku Induk Abadi, serta Stempel Pengesahan Satuan Pendidikan resmi. Sisi belakang kartu memuat Syarat dan Ketentuan serta stempel validasi resmi kepala satuan pendidikan tanpa kode QR.
    - Autentikasi masuk ke sistem menggunakan formulir multi-identifier (Username, Email, NISN, NIS, atau Nomor Register) dan kata sandi akun tanpa kode QR.
    - Seluruh dependensi generator QR dilarang dipasang dan seluruh tampilan visual kartu bersih dari kode QR.

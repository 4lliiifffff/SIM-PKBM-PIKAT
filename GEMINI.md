# Aturan & Panduan Antigravity / Gemini AI-Agent untuk Proyek SIMPIKAT

Dokumen ini mereferensikan dan menegakkan seluruh aturan resmi yang didefinisikan dalam [AGENTS.md](file:///c:/laragon/www/SIMPIKAT/AGENTS.md).

## Ringkasan Prinsip Utama:
1. **Wajib Pre-Task Skill Evaluation**: Periksa seluruh *skills* yang tersedia (`.agents/skills`, builtin, plugins) dan gunakan petunjuk `SKILL.md` sebelum memulai pekerjaan.
2. **Wajib Analisis Struktur & Anti-Redundansi (Code Reuse)**:
   - Selalu inspeksi struktur folder/file (`app/Models`, `app/Http/Controllers`, `database/migrations`, `resources/views`, `resources/views/komponen`, `routes`) sebelum membuat kode baru.
   - Standardisasikan komponen UI yang dapat digunakan kembali (*reusable components*) seperti **Sidebar**, **Navbar**, **Footer**, **Tombol Aksi**, **Modal Dialog**, **Badge Status**, **Filter Pencarian**, dan **Form Upload** ke dalam `resources/views/komponen/*` atau `<x-... />`. Dilarang membuat kode redundan.
3. **Memori Proyek SIMPIKAT & Kebaruan Kurikulum**: Memahami secara utuh domain *SIM PKBM Pintar Berbakat* yang berfokus murni pada **Pendidikan Kesetaraan (Paket A, Paket B, dan Paket C)**. Mengikuti regulasi Kurikulum Merdeka terbaru (Permendikbudristek No. 12 Tahun 2024) di mana **sudah tidak ada penjurusan IPA dan IPS pada Paket C**, serta pada PKBM objek penelitian **TIDAK ADA program kecakapan hidup, kursus, maupun pelatihan vokasi**.

4. **Standarisasi Dokumen SRS & Diagram UML 2.5**:
   - SRS wajib mengikuti struktur standar IEEE Std 830-1998 / ISO/IEC/IEEE 29148.
   - Diagram UML wajib standar resmi UML 2.5: **Use Case Diagram** (Batas Sistem, 6 Aktor RBAC, elips Use Case berawalan Kata Kerja Aktif, relasi `<<include>>`, `<<extend>>`, asosiasi, generalisasi), Activity Diagram (Swimlanes), Sequence Diagram, Class Diagram, dan ERD Crow's Foot.
   - Setiap Use Case **WAJIB disertai Use Case Scenario standar industri (Cockburn / IEEE)** yang mencakup ID Use Case, Nama, ID Kebutuhan SRS, Tingkat, Aktor Utama, Aktor Sekunder, Pemicu, Prakondisi, Pascakondisi Sukses/Gagal, Alur Utama bernomor urut, Alur Alternatif, Alur Pengecualian, Aturan Bisnis, serta **Metadata Implementasi Kode Laravel** (Controller, Method, Form Request, Model/Tabel, Rute URL).
5. **Wajib Bahasa Indonesia**: Seluruh komunikasi, penjelasan teknis, dokumentasi, penamaan modul bisnis (misal: `BukuInduk`, `Akreditasi`, `Sarpras`, `WargaBelajar`, `Rombel`), dan antarmuka pengguna wajib menggunakan Bahasa Indonesia yang baku dan konsisten.
6. **Wajib Pelacakan Progres Proyek & Sinkronisasi Spesifikasi (Project Progress & Specification Tracking)**:
   - Wajib memelihara dan memperbarui berkas master [DOKUMENTASI_PROGRES_PROYEK.md](file:///c:/laragon/www/SIMPIKAT/DOKUMENTASI_PROGRES_PROYEK.md) sebagai *Single Source of Truth*.
   - Setiap ada penambahan model, tabel, migrasi, rute, atau penyesuaian kode, wajib mencatat riwayat pembaruan (*Changelog*) dan memperbarui Matriks Keterlacakan Kebutuhan IEEE 830 (`REQ-XX`).
   - Gunakan metadata kode di [DOKUMENTASI_PROGRES_PROYEK.md](file:///c:/laragon/www/SIMPIKAT/DOKUMENTASI_PROGRES_PROYEK.md) untuk menyusun dokumen formal (SRS, Use Case Scenario, Class Diagram, Activity Diagram, Sequence Diagram, dan ERD) secara presisi.
7. **Wajib Standarisasi Ikon Antarmuka (Standardized SVG & Ionicons Brand Icons)**:
   - Dilarang menggunakan ikon dekoratif yang tidak bermakna (*anti-decorative slop*).
   - Ikon fungsional/fitur UI wajib menggunakan **inline SVG path terstandarisasi** (`viewBox="0 0 24 24"`, `stroke="currentColor"`) atau komponen `<x-komponen.ikon nama="..." />`.
   - Ikon brand/sosial (seperti **WhatsApp**, **Google**, **Instagram**, **YouTube**, **Facebook**, **TikTok**, **LinkedIn**, **GitHub**) wajib menggunakan vektor resmi **Ionicons** (`viewBox="0 0 512 512"`, `fill="currentColor"`).
8. **Wajib Larangan Karakter Em-Dash (—) & Anti-AI Slop Writing**:
   - Dilarang keras menggunakan karakter `—` (em-dash) atau `–` (en-dash) dalam respon percakapan, dokumentasi, komentar kode, maupun teks antarmuka Blade.
   - Gunakan tanda baca standar bahasa Indonesia yang bersih dan natural: titik (`.`), koma (`,`), tanda hubung standar (`-`), titik dua (`:`), atau tanda kurung `(...)`.
   - Hindari ungkapan klise hiperbolik khas AI. Gunakan bahasa lugas, teknis, dan profesional.
9. **Wajib Responsivitas Mobile-First & Transformasi Komponen Adaptif**:
   - Seluruh halaman wajib optimal pada layar smartphone (360px - 414px) hingga desktop tanpa overflow horizontal.
   - Tabel data lebar wajib menerapkan pola *Table-to-Card Transformation* (`hidden md:block` untuk tabel desktop dan `block md:hidden` untuk kartu mobile vertikal berdesain ringkas).
   - Target sentuh tombol dan elemen interaktif minimal 44x44px.
   - Form multi-kolom otomatis menjadi 1 kolom di mobile, modal dialog bertransformasi menjadi modal adaptif / bottom-sheet drawer.
10. **Wajib Larangan Efek Backdrop Blur & Standardisasi Drop Overlay Hitam Beropacity**:
    - Dilarang keras menggunakan `backdrop-blur`, `backdrop-filter: blur(...)`, atau sejenisnya pada modal, drawer, maupun popup.
    - Gunakan drop overlay hitam polos dengan opacity yang tegas dan bersih (`bg-black/60` atau `rgba(0, 0, 0, 0.65)`).
11. **Wajib Standardisasi Styling app.css & Ekosistem Komponen Reusable**:
    - **Inspeksi Komponen Terlebih Dahulu**: Sebelum membuat atau memodifikasi tampilan Blade, AI-Agent WAJIB membaca [docs/STANDARISASI_STYLE_DAN_EKOSISTEM_KOMPONEN.md](file:///c:/laragon/www/SIMPIKAT/docs/STANDARISASI_STYLE_DAN_EKOSISTEM_KOMPONEN.md) dan memanfaatkan komponen terpusat di `resources/views/komponen/ui/*` (seperti `<x-komponen.ui.drag-drop-upload ... />`, `<x-komponen.ui.dropdown-searchable ... />`, `<x-komponen.ui.tombol ... />`, `<x-komponen.ui.modal-konfirmasi ... />`, `<x-komponen.ui.badge-status ... />`, `<x-komponen.ui.kartu-statistik ... />`).
    - Seluruh antarmuka wajib mengikuti token warna resmi Tricolor PKBM Pintar Berbakat (Navy `#1B3A78`, Red `#E31E24`, Gold `#F5A017`, Emerald, Slate), tipografi Satoshi/Geist/JetBrains Mono, Button Architecture, Double-Bezel Card, dan Bento Grids dari `app.css`.
    - Wajib memusatkan komponen yang dapat digunakan kembali ke dalam `resources/views/komponen/*` dan dilarang menduplikasi kode UI antar-view.
12. **Wajib Pencatatan Perubahan Signifikan & Penulisan Laporan Proyek Akhir di Folder docs/**:
    - Setiap penambahan fitur penting, modul baru, skema database/tabel baru, dan rute utama wajib dicatat ke dalam [docs/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md](file:///c:/laragon/www/SIMPIKAT/docs/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md) dan [DOKUMENTASI_PROGRES_PROYEK.md](file:///c:/laragon/www/SIMPIKAT/DOKUMENTASI_PROGRES_PROYEK.md).
    - **Standar Multi-Paragraf Mendalam**: Setiap bab/sub-bab wajib diuraikan sejelas-jelasnya dengan susunan multi-paragraf komprehensif (dilarang hanya merangkum dalam satu paragraf pendek).
    - **Standar DOI Valid Mutlak**: Seluruh referensi jurnal/paper ilmiah dalam Daftar Pustaka wajib memiliki DOI yang valid dan dapat diakses (`https://doi.org/...`) tanpa adanya DOI halusinasi/palsu (*zero fake DOIs*).
    - Struktur dokumen laporan akhir wajib terstruktur rapi mengikuti skema 5 Bab (BAB I Pendahuluan, BAB II Tinjauan Pustaka, BAB III Metodologi, BAB IV Hasil dan Pembahasan [Use Case, ERD, Implementasi Database, Tampilan Sistem, Hosting], BAB V Kesimpulan & Saran, Daftar Pustaka, Lampiran).
13. **Wajib Arsitektur Keuangan Sederhana & Penggajian Tutor Terpadu**:
    - Keuangan harian menggunakan pendekatan ramah non-akuntan: **Jenis (Pemasukan/Pengeluaran) + Label Kategori + Nilai (Rp) + Bukti**. Pemetaan ke BKU BOSP berjalan otomatis di belakang layar.
    - Penggajian tutor memadukan durasi mengajar riil dari `presensi-pikat-v2` (Poin 1 & 2) dengan poin-poin SK lainnya (Poin 3 s.d. 9) di SIMPIKAT berbasis SK berversi (*SK Versioning Engine*). Grand total otomatis dibukukan ke kas keuangan SIMPIKAT dengan label "Honorarium Tutor".
    - Panduan rencana implementasi: [docs/RENCANA_IMPLEMENTASI_KEUANGAN_DAN_PENGGAJIAN_TUTOR.md](file:///c:/laragon/www/SIMPIKAT/docs/RENCANA_IMPLEMENTASI_KEUANGAN_DAN_PENGGAJIAN_TUTOR.md).









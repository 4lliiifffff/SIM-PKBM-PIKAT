# Aturan & Panduan Antigravity / Gemini AI-Agent untuk Proyek SIMPIKAT

Dokumen ini mereferensikan dan menegakkan seluruh aturan resmi yang didefinisikan dalam [AGENTS.md](file:///c:/laragon/www/SIMPIKAT/AGENTS.md).

## Ringkasan Prinsip Utama:
1. **Wajib Pre-Task Skill Evaluation**: Periksa seluruh *skills* yang tersedia (`.agents/skills`, builtin, plugins) dan gunakan petunjuk `SKILL.md` sebelum memulai pekerjaan.
2. **Wajib Analisis Struktur & Anti-Redundansi (Code Reuse)**:
   - Selalu inspeksi struktur folder/file (`app/Models`, `app/Http/Controllers`, `database/migrations`, `resources/views`, `resources/views/komponen`, `routes`) sebelum membuat kode baru.
   - Standardisasikan komponen UI yang dapat digunakan kembali (*reusable components*) seperti **Sidebar**, **Navbar**, **Footer**, **Tombol Aksi**, **Modal Dialog**, **Badge Status**, **Filter Pencarian**, dan **Form Upload** ke dalam `resources/views/komponen/*` atau `<x-... />`. Dilarang membuat kode redundan.
3. **Memori Proyek SIMPIKAT**: Memahami secara utuh domain sistem *Sistem Informasi Manajemen PKBM Pintar Berbakat* (8 Standar SNP / BAN-PNF, Buku Induk, PMB, Akademik, e-Rapor, Keuangan, Portal Asesor).
4. **Standarisasi Dokumen & UML**:
   - SRS wajib mengikuti struktur standar IEEE Std 830-1998 / ISO/IEC/IEEE 29148.
   - Diagram UML wajib standar resmi UML 2.5 (Use Case, Activity, Sequence, Class, ERD) disertai format lengkap **Use Case Scenario** (Prakondisi, Pascakondisi, Main Flow, Alternative Flow, Exception Flow).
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






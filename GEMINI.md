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

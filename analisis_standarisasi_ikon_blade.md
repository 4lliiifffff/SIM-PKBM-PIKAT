# Laporan Analisis Audit & Standarisasi Ikon Seluruh Blade Template SIMPIKAT
> **Dokumen Audit Visual & Rekayasa Antarmuka SIMPIKAT**  
> *Tanggal: 28 September 2026 | Standarisasi: Anti-Decorative Slop, SVG Paths Terstandarisasi & Vektor Resmi Ionicons*

---

## 1. Ringkasan Eksekutif Hasil Audit

Audit mendalam telah dilakukan terhadap seluruh berkas Blade template (`resources/views/**/*.blade.php`) untuk memeriksa konsistensi visual, efisiensi render, dan kepatuhan terhadap standarisasi ikon.

```mermaid
pie title Distribusi Penggunaan Ikon dalam Kode Blade SIMPIKAT
    "Ikon Aksi Fungsional (Search, Edit, Trash, Print, Filter)" : 48
    "Ikon Navigasi & Modul (Buku Induk, Rombel, Keuangan, BOSP)" : 24
    "Ikon Status & Indikator (Check, X, Alert, Lock, Unlock)" : 16
    "Ikon Brand & Media Sosial (WhatsApp, Instagram, FB, YT, Google)" : 12
```

### Temuan Kunci Audit:
1. **Total Berkas Terdampak**: Ditemukan lebih dari **350+ deklarasi inline `<svg>`** yang tersebar di 5 kelompok modul utama.
2. **Redundansi Kode Vektor (*Code Bloat*)**: Ikon-ikon umum seperti tombol cetak printer, hapus tempat sampah, unduh berkas, kunci gembok, dan pencarian kaca pembesar ditulis ulang berulang kali secara manual dengan variasi *stroke-width* yang berbeda (antara 1.5, 1.75, 2.0, hingga 2.5).
3. **Inkonsistensi Ikon Brand**: Ikon WhatsApp dan media sosial pada `layouts/publik.blade.php`, `footer-publik.blade.php`, `kontak.blade.php`, dan `berita/tampil.blade.php` masih menggunakan koordinat SVG *hardcoded* versi lama (ViewBox 24×24) dan belum mengadopsi vektor resmi **Ionicons** (ViewBox 512×512).
4. **Peluang Optimasi Aksesibilitas (A11y)**: Sebagian besar SVG manual belum menyematkan atribut `aria-hidden="true"`, yang berpotensi menimbulkan noise pembacaan pada *Screen Reader*.

---

## 2. Matriks Analisis Komparasi per Direktori View

| Direktori View | Total SVG Terdeteksi | Kondisi Saat Ini | Rekomendasi Standardisasi | Tingkat Prioritas |
| :--- | :---: | :--- | :--- | :---: |
| **`resources/views/layouts/`** (`publik`, `admin`, `app`) | 28 | Floating WA button dan toggle menu ditulis inline manual | Ganti WA button dengan `<x-komponen.ikon nama="whatsapp" />` | **Tinggi (High)** |
| **`resources/views/komponen/`** (`footer`, `navbar`, `filter`) | 46 | Ikon medsos IG/FB/YT/WA masih ditulis inline 24x24 | Migrasi seluruh medsos ke Ionicons via `<x-komponen.ikon />` | **Tinggi (High)** |
| **`resources/views/publik/`** (`kontak`, `program`, `berita`, `galeri`) | 62 | Duplikasi ikon WA share, lokasi, telepon, kalender, mata | Gunakan `<x-komponen.ikon nama="..." />` | **Sedang (Medium)** |
| **`resources/views/admin/`** (`sidebar`, `keuangan`, `bosp`, `buku_induk`) | 165 | Ikon modul (buku, rombel, dompet, arsip, printer) inline | Konsolidasikan aksi CRUD ke komponen standar | **Sedang (Medium)** |
| **Portal Khusus** (`siswa/`, `tutor/`, `asesor/`, `orang-tua/`) | 74 | Duplikasi ikon kunci rapor, tombol nilai, dan unduh kartu | Standarisasikan pemanggilan ikon aksi tabel | **Sedang (Medium)** |

---

## 3. Rincian Analisis Berdasarkan Kategori Ikon

### 3.1 Kategori Ikon Brand & Platform Media Sosial
- **Lokasi Tersebar**:
  - `resources/views/layouts/publik.blade.php` (Floating WA Widget)
  - `resources/views/komponen/footer-publik.blade.php` (Instagram, Facebook, YouTube, WhatsApp CS)
  - `resources/views/publik/kontak.blade.php` (Tombol WhatsApp Interaktif & Telepon)
  - `resources/views/publik/berita/tampil.blade.php` (Tombol Bagikan Berita ke WhatsApp)
- **Masalah**: Path SVG tidak seragam, sebagian terdistorsi jika diubah skalanya.
- **Solusi Standar SIMPIKAT**:
  ```blade
  {{-- Sebelum (Raw Hardcoded SVG 24x24) --}}
  <svg width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c..."/></svg>

  {{-- Sesudah (Ionicons Official Vector 512x512 via Komponen) --}}
  <x-komponen.ikon nama="whatsapp" kelas="w-5 h-5 text-emerald-500" />
  <x-komponen.ikon nama="instagram" kelas="w-5 h-5 text-pink-500" />
  <x-komponen.ikon nama="facebook" kelas="w-5 h-5 text-blue-600" />
  <x-komponen.ikon nama="youtube" kelas="w-5 h-5 text-red-600" />
  ```

---

### 3.2 Kategori Ikon Aksi Fungsional (CRUD & Operasional)
- **Ikon Kunci**: `search` (cari), `filter` (saring), `plus` (tambah), `edit` (ubah), `trash` (hapus), `printer` (cetak), `download` (unduh), `upload` (unggah), `lock`/`unlock` (kunci integritas).
- **Lokasi Tersebar**:
  - `resources/views/admin/keuangan/index.blade.php`
  - `resources/views/admin/bosp/index.blade.php`
  - `resources/views/admin/buku_induk/index.blade.php` & `detail.blade.php`
  - `resources/views/admin/pmb/index.blade.php`
  - `resources/views/tutor/nilai_input.blade.php` & `tutor/nilai.blade.php`
  - `resources/views/siswa/kartu.blade.php` & `siswa/raport.blade.php`
- **Solusi Standar SIMPIKAT**:
  ```blade
  {{-- Standarisasi Tombol Aksi Tabel --}}
  <a href="{{ route('admin.keuangan.cetak_laporan') }}" class="btn-cetak">
      <x-komponen.ikon nama="printer" kelas="w-4 h-4 mr-1.5" /> Cetak Laporan A4
  </a>

  <button type="button" @click="bukaModalHapus()" class="btn-hapus">
      <x-komponen.ikon nama="trash" kelas="w-4 h-4 text-rose-600" />
  </button>
  ```

---

### 3.3 Kategori Ikon Navigasi Modul (Sidebar & Menu)
- **Lokasi Tersebar**:
  - `resources/views/admin/partials/sidebar.blade.php`
  - `resources/views/komponen/sidebar-admin.blade.php`
  - `resources/views/komponen/navbar-publik.blade.php`
- **Ikon Terstandarisasi**:
  - `home` (Beranda / Dashboard)
  - `users` (SDM & Pengguna)
  - `book` (Buku Induk Warga Belajar)
  - `academic` (Kurikulum, Rombel & Mapel)
  - `card` (Kartu Pelajar Digital)
  - `shield` (Akreditasi 8 Standar)
  - `wallet` (Buku Besar Akuntansi Keuangan)
  - `bosp` (Kearsipan & PDF Compiler BOSP)
  - `file-pdf` (Dokumen PDF & LPJ)
  - `cog` (Pengaturan Situs & Kontrol Sistem)

---

## 4. Rencana Implementasi & Refactoring Terjadwal

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Pengembang / AI-Agent
    participant Comp as komponen.ikon
    participant Pub as Views Publik & Layout
    participant Adm as Views Admin & Sidebar
    participant Role as Views Tutor, Siswa, Asesor

    Admin->>Comp: Validasi ketersediaan alias nama icon fungsional & brand
    Admin->>Pub: Refactor Floating WA, Footer Medsos, & Kontak ke x-komponen.ikon
    Admin->>Adm: Refactor Navigasi Sidebar & Action Buttons CRUD ke x-komponen.ikon
    Admin->>Role: Standarisasi tombol tabel penilaian & kartu pelajar
    Admin->>Comp: Pengujian kompilasi Blade (view:cache)
```

### Tahapan Eksekusi:
1. **Tahap 1 (Prioritas Utama)**: Mengganti seluruh ikon Brand & Medsos pada `layouts/publik.blade.php`, `komponen/footer-publik.blade.php`, dan `publik/kontak.blade.php` dengan `<x-komponen.ikon nama="whatsapp|instagram|facebook|youtube" />`.
2. **Tahap 2 (Prioritas Menengah)**: Menstandarisasikan tombol aksi berulang (Cetak, Unduh, Unggah, Kunci Integritas, Search, Filter) pada modul Keuangan, BOSP, dan Buku Induk.
3. **Tahap 3 (Pembersihan)**: Menghapus seluruh SVG dekoratif yang tidak fungsional dari portal siswa, tutor, dan asesor.

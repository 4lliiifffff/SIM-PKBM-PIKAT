<?php

declare(strict_types=1);

use App\Models\PengaturanSitus;

if (!function_exists('setting')) {
    /**
     * Ambil nilai pengaturan situs dari database.
     * Menggunakan cache in-memory agar efisien dalam satu request.
     *
     * Contoh penggunaan di Blade:
     *   {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}
     *   {{ setting('wa_admin_phone', '081234567890') }}
     *
     * @param string $kunci   Kunci pengaturan
     * @param mixed  $bawaan  Nilai default jika kunci tidak ada di database
     * @return mixed
     */
    function setting(string $kunci, mixed $bawaan = null): mixed
    {
        try {
            return PengaturanSitus::ambil($kunci, $bawaan);
        } catch (\Throwable) {
            // Fallback graceful jika tabel belum ada (misal saat migrate:fresh)
            return $bawaan;
        }
    }
}

if (!function_exists('logo_situs')) {
    /**
     * Ambil URL logo situs dari CMS pengaturan dengan fallback otomatis.
     */
    function logo_situs(): string
    {
        $logo = setting('logo_situs');
        if (!$logo) {
            return asset('storage/PKBM Pintar Berbakat.jpg.jpeg');
        }
        return str_starts_with($logo, '/') ? $logo : asset('storage/' . $logo);
    }
}

if (!function_exists('favicon_situs')) {
    /**
     * Ambil URL favicon situs dari CMS pengaturan dengan fallback otomatis.
     */
    function favicon_situs(): string
    {
        $fav = setting('favicon_situs');
        if (!$fav) {
            return asset('favicon.ico');
        }
        return str_starts_with($fav, '/') ? $fav : asset('storage/' . $fav);
    }
}

if (!function_exists('format_tanggal_id')) {
    /**
     * Format tanggal ke format panjang Bahasa Indonesia.
     * Contoh: "10 Agustus 2026"
     *
     * @param \Carbon\Carbon|string|null $tanggal
     * @return string
     */
    function format_tanggal_id(mixed $tanggal): string
    {
        if (!$tanggal) return '-';

        $karbon = $tanggal instanceof \Carbon\Carbon
            ? $tanggal
            : \Carbon\Carbon::parse($tanggal);

        return $karbon->locale('id')->isoFormat('D MMMM YYYY');
    }
}

if (!function_exists('format_tanggal_pendek')) {
    /**
     * Format tanggal pendek: "10 Agu 2026"
     */
    function format_tanggal_pendek(mixed $tanggal): string
    {
        if (!$tanggal) return '-';
        $karbon = $tanggal instanceof \Carbon\Carbon
            ? $tanggal
            : \Carbon\Carbon::parse($tanggal);
        return $karbon->locale('id')->isoFormat('D MMM YYYY');
    }
}

if (!function_exists('waktu_relatif')) {
    /**
     * Waktu relatif dalam Bahasa Indonesia.
     * Contoh: "3 hari yang lalu", "5 menit yang lalu"
     */
    function waktu_relatif(mixed $tanggal): string
    {
        if (!$tanggal) return '-';
        $karbon = $tanggal instanceof \Carbon\Carbon
            ? $tanggal
            : \Carbon\Carbon::parse($tanggal);
        return $karbon->locale('id')->diffForHumans();
    }
}

if (!function_exists('terbilang')) {
    /**
     * Konversi bilangan angka ke kalimat terbilang Bahasa Indonesia.
     * Contoh: 1500000 -> "satu juta lima ratus ribu"
     */
    function terbilang(int|float $angka): string
    {
        $angka = abs((int) $angka);
        $baca = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

        if ($angka < 12) {
            return ' ' . $baca[$angka];
        } elseif ($angka < 20) {
            return terbilang($angka - 10) . ' belas';
        } elseif ($angka < 100) {
            return terbilang((int) ($angka / 10)) . ' puluh' . terbilang($angka % 10);
        } elseif ($angka < 200) {
            return ' seratus' . terbilang($angka - 100);
        } elseif ($angka < 1000) {
            return terbilang((int) ($angka / 100)) . ' ratus' . terbilang($angka % 100);
        } elseif ($angka < 2000) {
            return ' seribu' . terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            return terbilang((int) ($angka / 1000)) . ' ribu' . terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            return terbilang((int) ($angka / 1000000)) . ' juta' . terbilang($angka % 1000000);
        } elseif ($angka < 1000000000000) {
            return terbilang((int) ($angka / 1000000000)) . ' milyar' . terbilang(fmod($angka, 1000000000));
        } else {
            return terbilang((int) ($angka / 1000000000000)) . ' triliun' . terbilang(fmod($angka, 1000000000000));
        }
    }
}


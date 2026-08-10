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

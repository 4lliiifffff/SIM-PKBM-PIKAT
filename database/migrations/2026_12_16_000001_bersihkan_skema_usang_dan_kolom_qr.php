<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bersihkan skema basis data usang (Paket 3):
     * 1. Hapus SQL View legacy (`peserta_didik`, `dokumen_peserta_didik`).
     * 2. Hapus kolom `token_qr` beserta indeks uniknya pada `kartu_pelajar_digital` (Zero QR Code).
     * 3. Hapus tabel kosong generasi lama yang sudah digantikan model aktif (dengan proteksi COUNT(*) === 0).
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        // 1. Hapus SQL Views kompatibilitas lama yang merujuk nama tabel legacy
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('DROP VIEW IF EXISTS `dokumen_peserta_didik`');
            DB::statement('DROP VIEW IF EXISTS `peserta_didik`');
        }

        // 2. Hapus kolom token_qr dari tabel kartu_pelajar_digital (Zero QR Code Enforcement)
        if (Schema::hasTable('kartu_pelajar_digital') && Schema::hasColumn('kartu_pelajar_digital', 'token_qr')) {
            try {
                Schema::table('kartu_pelajar_digital', function (Blueprint $table) {
                    $table->dropUnique('kartu_pelajar_digital_token_qr_unique');
                });
            } catch (\Throwable) {
                // Indeks mungkin sudah tidak ada pada lingkungan tertentu
            }

            Schema::table('kartu_pelajar_digital', function (Blueprint $table) {
                $table->dropColumn('token_qr');
            });
        }

        // 3. Hapus tabel kosong generasi lama secara berurutan (anak sebelum induk agar FK aman)
        $tabelUsang = [
            'bosp_transaksi',
            'bosp_rkas',
            'bosp_lpj',
            'bosp_arsip_tahunan',
            'bosp_berkas_legalitas',
            'buku_kas',
            'laporan_keuangan',
            'penilaian_akreditasi_asesor',
        ];

        foreach ($tabelUsang as $tabel) {
            if (! Schema::hasTable($tabel)) {
                continue;
            }

            // Pengaman mutlak: hanya hapus apabila tabel benar-benar kosong (0 baris)
            if (DB::table($tabel)->count() === 0) {
                Schema::dropIfExists($tabel);
            }
        }
    }

    /**
     * Rollback minimal untuk menjaga keterbalikan kolom nullable jika diperlukan.
     */
    public function down(): void
    {
        if (Schema::hasTable('kartu_pelajar_digital') && ! Schema::hasColumn('kartu_pelajar_digital', 'token_qr')) {
            Schema::table('kartu_pelajar_digital', function (Blueprint $table) {
                $table->string('token_qr', 120)->nullable()->after('nomor_kartu');
            });
        }
    }
};

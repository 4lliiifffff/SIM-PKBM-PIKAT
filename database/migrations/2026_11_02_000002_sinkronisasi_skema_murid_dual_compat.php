<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Pastikan tabel murid memiliki KEDUA kolom status_murid dan status_siswa
        if (Schema::hasTable('murid')) {
            Schema::table('murid', function (Blueprint $table) {
                if (! Schema::hasColumn('murid', 'status_murid')) {
                    $table->string('status_murid', 50)->default('aktif')->nullable()->after('nomor_wa_orangtua');
                }
                if (! Schema::hasColumn('murid', 'status_siswa')) {
                    $table->string('status_siswa', 50)->default('aktif')->nullable()->after('status_murid');
                }
            });

            try {
                DB::statement('UPDATE murid SET status_siswa = status_murid WHERE status_siswa IS NULL AND status_murid IS NOT NULL');
                DB::statement('UPDATE murid SET status_murid = status_siswa WHERE status_murid IS NULL AND status_siswa IS NOT NULL');
            } catch (\Throwable $e) {
            }
        }

        // 2. Pastikan seluruh tabel relasional memiliki KEDUA kolom murid_id dan peserta_didik_id (nullable)
        $tabelRelasi = [
            'kartu_pelajar_digital',
            'dokumen_murid',
            'pemeriksaan_buku_induk',
            'rapor_akademik',
            'tagihan_paket_tahunan',
            'tagihan_pembayaran',
        ];

        foreach ($tabelRelasi as $namaTabel) {
            if (Schema::hasTable($namaTabel)) {
                Schema::table($namaTabel, function (Blueprint $table) use ($namaTabel) {
                    if (! Schema::hasColumn($namaTabel, 'murid_id')) {
                        $table->unsignedBigInteger('murid_id')->nullable()->after('id')->index();
                    }
                    if (! Schema::hasColumn($namaTabel, 'peserta_didik_id')) {
                        $table->unsignedBigInteger('peserta_didik_id')->nullable()->after('id')->index();
                    }
                });

                try {
                    DB::statement("UPDATE {$namaTabel} SET murid_id = peserta_didik_id WHERE murid_id IS NULL AND peserta_didik_id IS NOT NULL");
                    DB::statement("UPDATE {$namaTabel} SET peserta_didik_id = murid_id WHERE peserta_didik_id IS NULL AND murid_id IS NOT NULL");
                } catch (\Throwable $e) {
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tetap dipertahankan untuk kompatibilitas
    }
};


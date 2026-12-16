<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi penambahan indeks komposit untuk optimasi performa query.
     */
    public function up(): void
    {
        // 1. Optimasi tabel peserta_didik (Buku Induk & Filter Program)
        if (Schema::hasTable('peserta_didik')) {
            Schema::table('peserta_didik', function (Blueprint $table) {
                $table->index(['program_pendidikan', 'status_siswa'], 'idx_siswa_program_status');
            });
        }

        // 2. Optimasi tabel nilai_akademik (Kalkulasi e-Rapor & Transkrip)
        if (Schema::hasTable('nilai_akademik')) {
            Schema::table('nilai_akademik', function (Blueprint $table) {
                $table->index(['rapor_akademik_id', 'mata_pelajaran_id'], 'idx_nilai_rapor_mapel');
            });
        }

        // 3. Optimasi tabel bosp_transaksi (Rekapitulasi Kas & LPJ)
        if (Schema::hasTable('bosp_transaksi')) {
            Schema::table('bosp_transaksi', function (Blueprint $table) {
                $table->index(['bosp_lpj_id', 'jenis_arus'], 'idx_bosp_lpj_arus');
            });
        }
    }

    /**
     * Kembalikan perubahan migrasi.
     */
    public function down(): void
    {
        if (Schema::hasTable('peserta_didik')) {
            Schema::table('peserta_didik', function (Blueprint $table) {
                $table->dropIndex('idx_siswa_program_status');
            });
        }

        if (Schema::hasTable('nilai_akademik')) {
            Schema::table('nilai_akademik', function (Blueprint $table) {
                $table->dropIndex('idx_nilai_rapor_mapel');
            });
        }

        if (Schema::hasTable('bosp_transaksi')) {
            Schema::table('bosp_transaksi', function (Blueprint $table) {
                $table->dropIndex('idx_bosp_lpj_arus');
            });
        }
    }
};

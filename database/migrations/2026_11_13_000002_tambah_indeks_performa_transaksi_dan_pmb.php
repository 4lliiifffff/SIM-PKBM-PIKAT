<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan penambahan indeks performa pada tabel jurnal_transaksi dan pendaftaran_pmb.
     */
    public function up(): void
    {
        // 1. Indeks Performa Tabel Jurnal Transaksi (Filter tanggal mutasi & buku besar)
        if (Schema::hasTable('jurnal_transaksi')) {
            Schema::table('jurnal_transaksi', function (Blueprint $table) {
                if (Schema::hasColumn('jurnal_transaksi', 'tanggal')) {
                    $table->index('tanggal', 'idx_jurnal_transaksi_tanggal');
                }
            });
        }

        // 2. Indeks Performa Tabel Pendaftaran PMB (Filter status antrean dan tanggal daftar)
        if (Schema::hasTable('pendaftaran_pmb')) {
            Schema::table('pendaftaran_pmb', function (Blueprint $table) {
                if (Schema::hasColumn('pendaftaran_pmb', 'status')) {
                    $table->index('status', 'idx_pmb_status');
                }
                $table->index('created_at', 'idx_pmb_created_at');
            });
        }

        // 3. Indeks Performa Tabel Dokumen Akreditasi (Lookup butir_ke pada dashboard kesiapan)
        if (Schema::hasTable('dokumen_akreditasi')) {
            Schema::table('dokumen_akreditasi', function (Blueprint $table) {
                if (Schema::hasColumn('dokumen_akreditasi', 'butir_ke')) {
                    $table->index('butir_ke', 'idx_dokumen_akreditasi_butir_ke');
                }
            });
        }
    }

    /**
     * Batalkan penambahan indeks.
     */
    public function down(): void
    {
        if (Schema::hasTable('jurnal_transaksi')) {
            Schema::table('jurnal_transaksi', function (Blueprint $table) {
                $table->dropIndex('idx_jurnal_transaksi_tanggal');
            });
        }

        if (Schema::hasTable('pendaftaran_pmb')) {
            Schema::table('pendaftaran_pmb', function (Blueprint $table) {
                $table->dropIndex('idx_pmb_status');
                $table->dropIndex('idx_pmb_created_at');
            });
        }

        if (Schema::hasTable('dokumen_akreditasi')) {
            Schema::table('dokumen_akreditasi', function (Blueprint $table) {
                $table->dropIndex('idx_dokumen_akreditasi_butir_ke');
            });
        }
    }
};

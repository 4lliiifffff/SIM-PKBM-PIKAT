<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan penambahan indeks performa query tinggi pada tabel murid, tagihan, dan log_audit.
     */
    public function up(): void
    {
        // 1. Indeks Performa Tabel Murid (Buku Induk, Filter Program, Mutasi, dan Relasi Wali)
        if (Schema::hasTable('murid')) {
            Schema::table('murid', function (Blueprint $table) {
                if (Schema::hasColumn('murid', 'status_murid')) {
                    $table->index('status_murid', 'idx_murid_status_murid');
                    $table->index(['program_pendidikan', 'status_murid'], 'idx_murid_program_status');
                }
                if (Schema::hasColumn('murid', 'wali_id')) {
                    $table->index('wali_id', 'idx_murid_wali_id');
                }
                $table->index('created_at', 'idx_murid_created_at');
            });
        }

        // 2. Indeks Performa Tabel Tagihan Pembayaran (Dashboard Kas, Bento Card, & Tagihan Orang Tua)
        if (Schema::hasTable('tagihan_pembayaran')) {
            Schema::table('tagihan_pembayaran', function (Blueprint $table) {
                if (Schema::hasColumn('tagihan_pembayaran', 'murid_id')) {
                    $table->index(['murid_id', 'status', 'tanggal_jatuh_tempo'], 'idx_tagihan_murid_status_tempo');
                }
                $table->index(['tanggal_tagihan', 'status'], 'idx_tagihan_tgl_status');
                if (Schema::hasColumn('tagihan_pembayaran', 'entitas_tujuan_id')) {
                    $table->index('entitas_tujuan_id', 'idx_tagihan_entitas_tujuan');
                }
            });
        }

        // 3. Indeks Performa Tabel Log Audit (Aktivitas Sistem & Sorting Cepat)
        if (Schema::hasTable('log_audit')) {
            Schema::table('log_audit', function (Blueprint $table) {
                $table->index(['created_at', 'modul'], 'idx_log_audit_created_modul');
                $table->index('tindakan', 'idx_log_audit_tindakan');
            });
        }
    }

    /**
     * Batalkan penambahan indeks.
     */
    public function down(): void
    {
        if (Schema::hasTable('murid')) {
            Schema::table('murid', function (Blueprint $table) {
                $table->dropIndex('idx_murid_status_murid');
                $table->dropIndex('idx_murid_program_status');
                $table->dropIndex('idx_murid_wali_id');
                $table->dropIndex('idx_murid_created_at');
            });
        }

        if (Schema::hasTable('tagihan_pembayaran')) {
            Schema::table('tagihan_pembayaran', function (Blueprint $table) {
                $table->dropIndex('idx_tagihan_murid_status_tempo');
                $table->dropIndex('idx_tagihan_tgl_status');
                $table->dropIndex('idx_tagihan_entitas_tujuan');
            });
        }

        if (Schema::hasTable('log_audit')) {
            Schema::table('log_audit', function (Blueprint $table) {
                $table->dropIndex('idx_log_audit_created_modul');
                $table->dropIndex('idx_log_audit_tindakan');
            });
        }
    }
};

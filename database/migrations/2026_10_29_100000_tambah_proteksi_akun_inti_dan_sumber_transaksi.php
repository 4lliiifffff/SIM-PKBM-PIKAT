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
        // 1. Tambah is_system_core pada tabel akun_keuangan
        if (Schema::hasTable('akun_keuangan') && ! Schema::hasColumn('akun_keuangan', 'is_system_core')) {
            Schema::table('akun_keuangan', function (Blueprint $table) {
                $table->boolean('is_system_core')->default(false)->after('saldo_awal')
                    ->comment('Proteksi akun inti standar akreditasi BAN-PDM Standar 7');
            });

            // Set 21 akun inti awal yang sudah ada menjadi is_system_core = true
            DB::table('akun_keuangan')->update(['is_system_core' => true]);
        }

        // 2. Tambah sumber_transaksi pada tabel jurnal_transaksi
        if (Schema::hasTable('jurnal_transaksi') && ! Schema::hasColumn('jurnal_transaksi', 'sumber_transaksi')) {
            Schema::table('jurnal_transaksi', function (Blueprint $table) {
                $table->string('sumber_transaksi', 50)->default('kas_harian')->after('nomor_referensi')
                    ->comment('Asal mutasi: kas_harian, payroll_presensi, jurnal_manual, penyesuaian, tutup_buku');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('akun_keuangan') && Schema::hasColumn('akun_keuangan', 'is_system_core')) {
            Schema::table('akun_keuangan', function (Blueprint $table) {
                $table->dropColumn('is_system_core');
            });
        }

        if (Schema::hasTable('jurnal_transaksi') && Schema::hasColumn('jurnal_transaksi', 'sumber_transaksi')) {
            Schema::table('jurnal_transaksi', function (Blueprint $table) {
                $table->dropColumn('sumber_transaksi');
            });
        }
    }
};

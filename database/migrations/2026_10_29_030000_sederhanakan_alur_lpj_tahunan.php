<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menyederhanakan alur LPJ menjadi Tahunan Murni tanpa Tahap 1 dan Tahap 2.
     */
    public function up(): void
    {
        // 1. Seragamkan data tahap eksisting pada bosp_lampiran_pdf menjadi 'tahunan'
        if (Schema::hasTable('bosp_lampiran_pdf')) {
            DB::table('bosp_lampiran_pdf')
                ->whereIn('tahap', ['tahap_1', 'tahap_2'])
                ->update(['tahap' => 'tahunan']);
        }

        // 2. Bersihkan dan seragamkan data bundel tahunan
        if (Schema::hasTable('bosp_bundel_tahunan')) {
            // Jika ada lebih dari 1 bundel per tahun, simpan yang id terbesar dan hapus yang lain
            $tahunList = DB::table('bosp_bundel_tahunan')->pluck('tahun_anggaran')->unique();
            foreach ($tahunList as $thn) {
                $maxId = DB::table('bosp_bundel_tahunan')->where('tahun_anggaran', $thn)->max('id');
                if ($maxId) {
                    DB::table('bosp_bundel_tahunan')
                        ->where('tahun_anggaran', $thn)
                        ->where('id', '!=', $maxId)
                        ->delete();
                }
            }

            DB::table('bosp_bundel_tahunan')->update(['tahap' => 'tahunan']);

            // Sesuaikan index unik
            Schema::table('bosp_bundel_tahunan', function (Blueprint $table) {
                // Drop index lama jika ada
                try {
                    $table->dropUnique('uniq_bosp_bundel_tahun_tahap');
                } catch (Throwable $e) {
                    // Abaikan jika index sudah tidak ada
                }

                try {
                    $table->unique('tahun_anggaran', 'uniq_bosp_bundel_tahun');
                } catch (Throwable $e) {
                    // Abaikan jika index sudah ada
                }
            });
        }

        // 3. Seragamkan data tabel pendukung lainnya jika ada
        if (Schema::hasTable('bosp_lpj')) {
            DB::table('bosp_lpj')
                ->whereIn('tahap', ['tahap_1', 'tahap_2'])
                ->update(['tahap' => 'tahunan']);
        }

        if (Schema::hasTable('bosp_rkas')) {
            DB::table('bosp_rkas')
                ->whereIn('tahap', ['tahap_1', 'tahap_2'])
                ->update(['tahap' => 'tahunan']);
        }
    }

    /**
     * Kembalikan perubahan migrasi.
     */
    public function down(): void
    {
        if (Schema::hasTable('bosp_bundel_tahunan')) {
            Schema::table('bosp_bundel_tahunan', function (Blueprint $table) {
                try {
                    $table->dropUnique('uniq_bosp_bundel_tahun');
                } catch (Throwable $e) {
                    // Abaikan
                }

                try {
                    $table->unique(['tahun_anggaran', 'tahap'], 'uniq_bosp_bundel_tahun_tahap');
                } catch (Throwable $e) {
                    // Abaikan
                }
            });
        }
    }
};

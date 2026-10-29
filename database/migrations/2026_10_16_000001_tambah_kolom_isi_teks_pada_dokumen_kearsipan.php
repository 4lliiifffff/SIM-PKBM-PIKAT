<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom isi teks dan rincian pada bosp_lampiran_pdf
        if (Schema::hasTable('bosp_lampiran_pdf')) {
            Schema::table('bosp_lampiran_pdf', function (Blueprint $table) {
                if (! Schema::hasColumn('bosp_lampiran_pdf', 'isi_teks_dokumen')) {
                    $table->longText('isi_teks_dokumen')->nullable();
                }
                if (! Schema::hasColumn('bosp_lampiran_pdf', 'nama_rekanan')) {
                    $table->string('nama_rekanan', 255)->nullable();
                }
                if (! Schema::hasColumn('bosp_lampiran_pdf', 'rincian_item')) {
                    $table->text('rincian_item')->nullable();
                }
            });
        }

        // 2. Tambah kolom isi teks pada dokumen_akreditasi
        if (Schema::hasTable('dokumen_akreditasi')) {
            Schema::table('dokumen_akreditasi', function (Blueprint $table) {
                if (! Schema::hasColumn('dokumen_akreditasi', 'isi_teks_dokumen')) {
                    $table->longText('isi_teks_dokumen')->nullable();
                }
            });
        }

        // 3. Tambah kolom isi teks pada mitra_kerjasama
        if (Schema::hasTable('mitra_kerjasama')) {
            Schema::table('mitra_kerjasama', function (Blueprint $table) {
                if (! Schema::hasColumn('mitra_kerjasama', 'isi_teks_dokumen')) {
                    $table->longText('isi_teks_dokumen')->nullable();
                }
                if (! Schema::hasColumn('mitra_kerjasama', 'nomor_mou')) {
                    $table->string('nomor_mou', 100)->nullable();
                }
            });
        }

        // 4. Tambah kolom isi teks pada bahan_ajar
        if (Schema::hasTable('bahan_ajar')) {
            Schema::table('bahan_ajar', function (Blueprint $table) {
                if (! Schema::hasColumn('bahan_ajar', 'isi_teks_dokumen')) {
                    $table->longText('isi_teks_dokumen')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('bosp_lampiran_pdf')) {
            Schema::table('bosp_lampiran_pdf', function (Blueprint $table) {
                $cols = array_filter(['isi_teks_dokumen', 'nama_rekanan', 'rincian_item'], fn ($c) => Schema::hasColumn('bosp_lampiran_pdf', $c));
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('dokumen_akreditasi')) {
            Schema::table('dokumen_akreditasi', function (Blueprint $table) {
                if (Schema::hasColumn('dokumen_akreditasi', 'isi_teks_dokumen')) {
                    $table->dropColumn('isi_teks_dokumen');
                }
            });
        }

        if (Schema::hasTable('mitra_kerjasama')) {
            Schema::table('mitra_kerjasama', function (Blueprint $table) {
                $cols = array_filter(['isi_teks_dokumen', 'nomor_mou'], fn ($c) => Schema::hasColumn('mitra_kerjasama', $c));
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('bahan_ajar')) {
            Schema::table('bahan_ajar', function (Blueprint $table) {
                if (Schema::hasColumn('bahan_ajar', 'isi_teks_dokumen')) {
                    $table->dropColumn('isi_teks_dokumen');
                }
            });
        }
    }
};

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
        // 1. Rename tabel utama jika belum di-rename
        if (Schema::hasTable('peserta_didik') && ! Schema::hasTable('murid')) {
            Schema::rename('peserta_didik', 'murid');
        }

        if (Schema::hasTable('dokumen_peserta_didik') && ! Schema::hasTable('dokumen_murid')) {
            Schema::rename('dokumen_peserta_didik', 'dokumen_murid');
        }

        // 2. Pastikan tabel murid memiliki KEDUA kolom status_murid dan status_siswa
        if (Schema::hasTable('murid')) {
            Schema::table('murid', function (Blueprint $table) {
                if (! Schema::hasColumn('murid', 'status_murid')) {
                    $table->string('status_murid', 50)->default('aktif')->nullable();
                }
                if (! Schema::hasColumn('murid', 'status_siswa')) {
                    $table->string('status_siswa', 50)->default('aktif')->nullable();
                }
            });

            try {
                DB::table('murid')->whereNull('status_murid')->update(['status_murid' => 'aktif']);
                DB::table('murid')->whereNull('status_siswa')->update(['status_siswa' => 'aktif']);
                DB::statement('UPDATE murid SET status_murid = status_siswa WHERE (status_murid IS NULL OR status_murid = "") AND status_siswa IS NOT NULL');
                DB::statement('UPDATE murid SET status_siswa = status_murid WHERE (status_siswa IS NULL OR status_siswa = "") AND status_murid IS NOT NULL');
            } catch (\Throwable $e) {
            }
        }

        // 3. Update Foreign Keys di tabel-tabel relasional (Pastikan KEDUA kolom murid_id & peserta_didik_id ada)
        $tabelRelasi = [
            'dokumen_murid',
            'kartu_pelajar_digital',
            'pemeriksaan_buku_induk',
            'rapor_akademik',
            'tagihan_paket_tahunan',
            'tagihan_pembayaran',
        ];

        foreach ($tabelRelasi as $namaTabel) {
            if (Schema::hasTable($namaTabel)) {
                Schema::table($namaTabel, function (Blueprint $table) use ($namaTabel) {
                    if (! Schema::hasColumn($namaTabel, 'murid_id')) {
                        $table->unsignedBigInteger('murid_id')->nullable()->index();
                    }
                    if (! Schema::hasColumn($namaTabel, 'peserta_didik_id')) {
                        $table->unsignedBigInteger('peserta_didik_id')->nullable()->index();
                    }
                });

                // Sinkronkan nilai antar kolom
                try {
                    DB::statement("UPDATE {$namaTabel} SET murid_id = peserta_didik_id WHERE murid_id IS NULL AND peserta_didik_id IS NOT NULL");
                    DB::statement("UPDATE {$namaTabel} SET peserta_didik_id = murid_id WHERE peserta_didik_id IS NULL AND murid_id IS NOT NULL");
                } catch (\Throwable $e) {
                }

                // Tambahkan foreign key murid_id jika belum ada
                try {
                    Schema::table($namaTabel, function (Blueprint $table) {
                        $table->foreign('murid_id')->references('id')->on('murid')->onDelete('cascade');
                    });
                } catch (\Throwable $e) {
                }
            }
        }

        // 4. Buat Database View untuk backward-compatibility query raw SQL
        try {
            DB::statement('DROP VIEW IF EXISTS peserta_didik');
            DB::statement('CREATE VIEW peserta_didik AS SELECT *, id AS peserta_didik_id FROM murid');
        } catch (\Throwable $e) {
        }

        try {
            DB::statement('DROP VIEW IF EXISTS dokumen_peserta_didik');
            DB::statement('CREATE VIEW dokumen_peserta_didik AS SELECT * FROM dokumen_murid');
        } catch (\Throwable ) {
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        try {
            DB::statement('DROP VIEW IF EXISTS peserta_didik');
            DB::statement('DROP VIEW IF EXISTS dokumen_peserta_didik');
        } catch (\Throwable $e) {
        }
    }
};

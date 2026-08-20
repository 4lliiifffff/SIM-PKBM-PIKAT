<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah nilai enum 'asesor' pada kolom peran tabel pengguna
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('super_admin', 'admin', 'tutor', 'peserta_didik', 'orang_tua', 'asesor') NOT NULL DEFAULT 'peserta_didik'");
        }

        // 2. Buat tabel penilaian akreditasi oleh asesor
        Schema::create('penilaian_akreditasi_asesor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asesor_id')->constrained('pengguna')->cascadeOnDelete();
            $table->unsignedSmallInteger('butir_nomor')->comment('Nomor butir 1 - 72');
            $table->enum('status_kelayakan', ['memenuhi', 'belum_memenuhi', 'perlu_perbaikan'])->default('memenuhi');
            $table->unsignedTinyInteger('skor')->nullable()->comment('Skor 0 - 100');
            $table->text('catatan_rekomendasi')->nullable()->comment('Catatan hasil verifikasi & rekomendasi asesor');
            $table->timestamps();

            $table->unique(['asesor_id', 'butir_nomor'], 'asesor_butir_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_akreditasi_asesor');

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('super_admin', 'admin', 'tutor', 'peserta_didik', 'orang_tua') NOT NULL DEFAULT 'peserta_didik'");
        }
    }
};

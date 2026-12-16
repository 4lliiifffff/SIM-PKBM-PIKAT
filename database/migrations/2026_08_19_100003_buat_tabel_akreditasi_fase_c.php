<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Butir 18-23: Kualifikasi SDM ke tabel pengguna
        Schema::table('pengguna', function (Blueprint $table) {
            $table->string('pendidikan_terakhir', 10)->nullable()->after('status')
                ->comment('SD/SLTP/SLTA/D1/D2/D3/S1/S2/S3 (Butir 18,21)');
            $table->string('gelar_akademik', 100)->nullable()->after('pendidikan_terakhir');
            $table->string('institusi_pendidikan')->nullable()->after('gelar_akademik');
            $table->year('tahun_lulus_pendidikan')->nullable()->after('institusi_pendidikan');
            $table->string('nomor_nuptk', 20)->nullable()->after('tahun_lulus_pendidikan');
            $table->integer('pengalaman_tahun')->default(0)->after('nomor_nuptk')
                ->comment('Pengalaman mengajar/kerja dalam tahun (Butir 20,23)');
            $table->json('riwayat_sertifikasi')->nullable()->after('pengalaman_tahun')
                ->comment('Sertifikasi & diklat (Butir 19,22)');
            $table->json('riwayat_diklat')->nullable()->after('riwayat_sertifikasi');
        });

        // Butir 17: Presensi Pendidik
        Schema::create('presensi_pendidik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_id')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('rombel_id')->nullable()->constrained('rombel')->nullOnDelete();
            $table->foreignId('mata_pelajaran_id')->nullable()->constrained('mata_pelajaran')->nullOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpa'])->default('hadir');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['tutor_id', 'tanggal'], 'idx_tutor_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi_pendidik');
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn([
                'pendidikan_terakhir', 'gelar_akademik', 'institusi_pendidikan',
                'tahun_lulus_pendidikan', 'nomor_nuptk', 'pengalaman_tahun',
                'riwayat_sertifikasi', 'riwayat_diklat',
            ]);
        });
    }
};

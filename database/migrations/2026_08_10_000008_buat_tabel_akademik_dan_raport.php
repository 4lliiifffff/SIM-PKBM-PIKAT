<?php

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
        // Tabel Tahun Ajaran
        Schema::create('tahun_ajaran', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // e.g. 2025/2026-GANJIL
            $table->string('nama'); // 2025/2026
            $table->enum('semester', ['ganjil', 'genap'])->default('ganjil');
            $table->boolean('is_aktif')->default(false);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->timestamps();
        });

        // Tabel Rombongan Belajar (Rombel)
        Schema::create('rombel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->foreignId('tutor_id')->nullable()->constrained('pengguna')->nullOnDelete(); // Wali Rombel
            $table->string('nama_rombel'); // Paket A Kelas 6, Paket C Kelas 10
            $table->string('program'); // Paket A, Paket B, Paket C, Kursus Vokasi
            $table->string('tingkat')->default('10');
            $table->timestamps();
        });

        // Tabel Mata Pelajaran
        Schema::create('mata_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mapel')->unique();
            $table->string('nama_mapel');
            $table->string('program'); // Paket A, Paket B, Paket C, Kursus Vokasi
            $table->integer('kkm')->default(75);
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        // Tabel Rapor Akademik
        Schema::create('rapor_akademik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_didik_id')->constrained('peserta_didik')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->foreignId('rombel_id')->constrained('rombel')->cascadeOnDelete();
            $table->integer('hadir')->default(0);
            $table->integer('izin')->default(0);
            $table->integer('sakit')->default(0);
            $table->integer('alpa')->default(0);
            $table->string('catatan_wali')->nullable();
            $table->string('keputusan_akhir')->nullable(); // Naik Kelas, Lulus, Belum Lulus
            $table->boolean('is_terbit')->default(false);
            $table->date('tanggal_terbit')->nullable();
            $table->timestamps();
        });

        // Tabel Matriks Nilai Akademik
        Schema::create('nilai_akademik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rapor_akademik_id')->constrained('rapor_akademik')->cascadeOnDelete();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('tutor_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->integer('nilai_pengetahuan')->default(0);
            $table->string('predikat_pengetahuan')->default('C');
            $table->integer('nilai_keterampilan')->default(0);
            $table->string('predikat_keterampilan')->default('C');
            $table->string('nilai_sikap')->default('B');
            $table->text('deskripsi_capaian')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_akademik');
        Schema::dropIfExists('rapor_akademik');
        Schema::dropIfExists('mata_pelajaran');
        Schema::dropIfExists('rombel');
        Schema::dropIfExists('tahun_ajaran');
    }
};

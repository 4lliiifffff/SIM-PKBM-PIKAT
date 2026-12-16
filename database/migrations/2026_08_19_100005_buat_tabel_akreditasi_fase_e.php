<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Butir 39, 40: Rencana Kerja (Tahunan & 5 Tahun)
        Schema::create('rencana_kerja', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['tahunan', '5_tahun'])->default('tahunan');
            $table->integer('tahun');
            $table->string('judul');
            $table->json('isi_rencana')->nullable();        // [{program, kegiatan, target, anggaran}]
            $table->bigInteger('anggaran_total')->default(0);
            $table->string('dokumen_url')->nullable();
            $table->timestamps();
        });

        // Butir 41, 42, 43: IKBM — Identifikasi Kebutuhan Belajar Masyarakat
        Schema::create('identifikasi_kebutuhan_belajar', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_pelaksanaan');
            $table->string('wilayah')->nullable();
            $table->enum('metode', ['survei', 'wawancara', 'fgd', 'observasi', 'lainnya'])->default('survei');
            $table->text('hasil_identifikasi')->nullable();
            $table->json('program_ditetapkan')->nullable()  // program yang dipilih berdasarkan IKBM (Butir 42)
                ->comment('Program yang ditetapkan berdasarkan hasil IKBM');
            $table->integer('jumlah_peserta_masyarakat')->default(0)
                ->comment('Keterlibatan aktif masyarakat (Butir 43)');
            $table->string('dokumen_url')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Pivot IKBM → Program Pendidikan (Butir 42)
        Schema::create('ikbm_program', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ikbm_id')->constrained('identifikasi_kebutuhan_belajar')->cascadeOnDelete();
            $table->foreignId('program_pendidikan_id')->constrained('program_pendidikan')->cascadeOnDelete();
        });

        // Butir 48: Jadwal Kegiatan Rutin
        Schema::create('jadwal_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kegiatan');
            $table->string('jenis_kegiatan')->nullable();  // rutin, insidental, tahunan
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('penanggung_jawab')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('dokumentasi_url')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Butir 51, 52, 53: Monev Internal
        Schema::create('monev_internal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete();
            $table->date('tanggal');
            $table->json('aspek_dinilai')->nullable();      // ['Proses Pembelajaran', 'Sarana', 'PTK']
            $table->enum('metode', ['kunjungan', 'laporan', 'diskusi', 'angket', 'lainnya'])->default('kunjungan')
                ->comment('Teknis monev (Butir 53)');
            $table->string('petugas_monev')->nullable();
            $table->text('temuan')->nullable();
            $table->text('rekomendasi')->nullable();
            $table->string('laporan_url')->nullable();      // Laporan hasil monev (Butir 52)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monev_internal');
        Schema::dropIfExists('jadwal_kegiatan');
        Schema::dropIfExists('ikbm_program');
        Schema::dropIfExists('identifikasi_kebutuhan_belajar');
        Schema::dropIfExists('rencana_kerja');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Butir 1, 2, 3: SKL & jenis program
        Schema::table('program_pendidikan', function (Blueprint $table) {
            $table->text('skl')->nullable()->after('deskripsi_lengkap')
                ->comment('Standar Kompetensi Lulusan (Butir 1-2)');
            $table->json('capaian_pembelajaran')->nullable()->after('skl')
                ->comment('Capaian pembelajaran per tingkat');
            $table->enum('jenis_program', [
                'kesetaraan', 'kursus', 'keaksaraan', 'paud', 'life_skill', 'tbm', 'lainnya',
            ])->default('kesetaraan')->after('capaian_pembelajaran')
                ->comment('Jenis program (Butir 3)');
        });

        // Butir 5, 6, 7, 8, 9: Kurikulum Program
        Schema::create('kurikulum_program', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_pendidikan_id')->constrained('program_pendidikan')->cascadeOnDelete();
            $table->string('nama_kurikulum');
            $table->string('acuan_regulasi')->nullable()
                ->comment('Contoh: Permendikbud No. X Tahun Y (Butir 6)');
            $table->integer('jam_tatap_muka')->default(0)->comment('Butir 8');
            $table->integer('jam_tutorial')->default(0)->comment('Butir 8');
            $table->integer('jam_mandiri')->default(0)->comment('Butir 8');
            $table->integer('persen_teori')->default(60)->comment('Butir 9');
            $table->integer('persen_praktik')->default(40)->comment('Butir 9');
            $table->date('tanggal_penetapan')->nullable();
            $table->date('tanggal_revisi')->nullable()->comment('Peninjauan berkala (Butir 7)');
            $table->string('dokumen_url')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // Butir 10: Kalender Pendidikan
        Schema::create('kalender_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->string('nama_kegiatan');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('jenis', ['libur', 'ujian', 'kegiatan', 'pembelajaran', 'lainnya'])->default('kegiatan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Butir 11: Silabus
        Schema::create('silabus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('kurikulum_program_id')->nullable()->constrained('kurikulum_program')->nullOnDelete();
            $table->string('judul_silabus');
            $table->text('kompetensi_inti')->nullable();
            $table->text('kompetensi_dasar')->nullable();
            $table->json('materi_pembelajaran')->nullable(); // array topik
            $table->integer('alokasi_waktu')->default(0);   // total jam
            $table->string('dokumen_url')->nullable();
            $table->timestamps();
        });

        // Butir 12, 13, 14, 15: RPP / Rencana Pembelajaran
        Schema::create('rencana_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('tutor_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->foreignId('rombel_id')->nullable()->constrained('rombel')->nullOnDelete();
            $table->string('judul_rpp');
            $table->text('tujuan_pembelajaran')->nullable();
            $table->text('materi_pokok')->nullable();
            $table->json('metode_pembelajaran')->nullable()  // ['ceramah','diskusi','praktik','tugas']
                ->comment('Metode pembelajaran (Butir 15)');
            $table->integer('alokasi_waktu')->default(2);   // jam pelajaran
            $table->text('langkah_pembelajaran')->nullable();
            $table->text('penilaian')->nullable();
            $table->string('dokumen_url')->nullable();
            $table->timestamps();
        });

        // Butir 4: Desa Binaan
        Schema::create('desa_binaan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_desa');
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('provinsi')->nullable();
            $table->json('program_fokus')->nullable();       // ['Keaksaraan','PAUD','Life Skill']
            $table->text('keterkaitan_visi_misi')->nullable()
                ->comment('Kesesuaian desa binaan dengan VMT lembaga (Butir 37)');
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // Butir 14: tambah kolom pola_kelas ke tabel rombel
        Schema::table('rombel', function (Blueprint $table) {
            $table->enum('pola_kelas', ['klasikal', 'kelompok_kecil', 'tutorial', 'mandiri'])
                ->default('klasikal')
                ->after('tingkat')
                ->comment('Pola pengelolaan kelas (Butir 14)');
        });
    }

    public function down(): void
    {
        Schema::table('rombel', function (Blueprint $table) {
            $table->dropColumn('pola_kelas');
        });
        Schema::dropIfExists('desa_binaan');
        Schema::dropIfExists('rencana_pembelajaran');
        Schema::dropIfExists('silabus');
        Schema::dropIfExists('kalender_pendidikan');
        Schema::dropIfExists('kurikulum_program');
        Schema::table('program_pendidikan', function (Blueprint $table) {
            $table->dropColumn(['skl', 'capaian_pembelajaran', 'jenis_program']);
        });
    }
};

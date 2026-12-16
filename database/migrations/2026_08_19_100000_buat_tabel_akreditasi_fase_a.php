<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Profil Pimpinan (Butir 30, 31)
        Schema::create('profil_pimpinan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('pendidikan_terakhir')->nullable(); // SD, SLTP, SLTA, D3, S1, S2, S3
            $table->string('gelar_akademik', 100)->nullable();
            $table->string('institusi_pendidikan')->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->json('riwayat_diklat')->nullable();     // [{nama, penyelenggara, tahun, durasi}]
            $table->string('foto_url')->nullable();
            $table->integer('urutan')->default(1);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // Tabel Struktur Organisasi (Butir 45, 46)
        Schema::create('struktur_organisasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan');
            $table->text('uraian_tugas')->nullable();
            $table->string('foto_url')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        // Tabel Forum Masyarakat (Butir 32, 33)
        Schema::create('forum_masyarakat', function (Blueprint $table) {
            $table->id();
            $table->string('nama_forum');
            $table->date('tanggal_pembentukan')->nullable();
            $table->json('anggota')->nullable();            // [{nama, jabatan, asal_unsur}]
            $table->string('dokumen_sk_url')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Tabel Mitra Kerjasama / MoU (Butir 47)
        Schema::create('mitra_kerjasama', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mitra');
            $table->string('jenis_kerjasama')->nullable(); // akademik, magang, sponsor, dll.
            $table->date('tanggal_mou')->nullable();
            $table->date('tanggal_berakhir')->nullable();
            $table->string('dokumen_mou_url')->nullable();
            $table->enum('status', ['aktif', 'berakhir', 'proses'])->default('aktif');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Tabel Dokumen Akreditasi — Repositori Bukti Fisik Lintas Butir
        Schema::create('dokumen_akreditasi', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('standar')->comment('1-8 (Standar BAN-PNF)');
            $table->tinyInteger('butir_ke')->comment('1-72 (Nomor Butir)');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('file_url')->nullable();         // path storage lokal
            $table->string('tipe_file', 20)->nullable();    // pdf, jpg, webp, xlsx
            $table->bigInteger('ukuran_file')->nullable();  // bytes
            $table->text('catatan_admin')->nullable();
            $table->enum('status', ['ada', 'tidak_ada', 'perlu_diperbarui'])->default('tidak_ada');
            $table->foreignId('diunggah_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();

            $table->index(['standar', 'butir_ke'], 'idx_standar_butir');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_akreditasi');
        Schema::dropIfExists('mitra_kerjasama');
        Schema::dropIfExists('forum_masyarakat');
        Schema::dropIfExists('struktur_organisasi');
        Schema::dropIfExists('profil_pimpinan');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bosp_arsip_tahunan', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun_anggaran')->default(2026);
            $table->enum('tahap', ['tahap_1', 'tahap_2', 'tahunan', 'semua'])->default('tahunan');
            $table->string('kategori_dokumen', 50); // lpj_lengkap_ttd, sptjm_materai, dll.
            $table->string('judul_dokumen');
            $table->string('nomor_dokumen', 100)->nullable();
            $table->date('tanggal_dokumen')->nullable();
            $table->string('file_url');
            $table->bigInteger('ukuran_file')->nullable();
            $table->string('tipe_mime', 100)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('diunggah_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('status_verifikasi', 30)->default('tersimpan'); // tersimpan, diverifikasi, arsip_permanen
            $table->timestamps();

            $table->index(['tahun_anggaran', 'kategori_dokumen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bosp_arsip_tahunan');
    }
};

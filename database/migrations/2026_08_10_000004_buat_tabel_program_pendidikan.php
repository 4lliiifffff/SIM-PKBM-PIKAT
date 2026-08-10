<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel program_pendidikan — CMS untuk halaman program publik.
     */
    public function up(): void
    {
        Schema::create('program_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_program', 20)->unique()
                  ->comment('Kode unik: paket_a, paket_b, paket_c, vokasi');
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('deskripsi_singkat');
            $table->longText('deskripsi_lengkap');
            $table->json('syarat_json')->nullable()
                  ->comment('Array persyaratan pendaftaran dalam format JSON');
            $table->string('ikon_path')->nullable()
                  ->comment('Path SVG/WebP ikon program');
            $table->string('gambar_sampul')->nullable()
                  ->comment('Path WebP gambar sampul program');
            $table->boolean('is_aktif')->default(true);
            $table->unsignedSmallInteger('urutan')->default(0)
                  ->comment('Urutan tampil di halaman publik');
            $table->timestamps();

            $table->index(['is_aktif', 'urutan']);
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_pendidikan');
    }
};

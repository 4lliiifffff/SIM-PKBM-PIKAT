<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel galeri_media.
     */
    public function up(): void
    {
        Schema::create('galeri_media', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('tipe', ['hero_slide', 'foto_galeri'])->default('foto_galeri');
            $table->string('gambar_url');
            $table->text('deskripsi')->nullable();
            $table->string('link_url')->nullable();
            $table->string('kategori')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeri_media');
    }
};

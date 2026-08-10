<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel postingan — CMS untuk berita, pengumuman, dan artikel.
     */
    public function up(): void
    {
        Schema::create('postingan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penulis_id')->constrained('pengguna')->cascadeOnDelete()
                  ->comment('FK ke tabel pengguna (Admin yang menulis)');
            $table->string('judul');
            $table->string('slug')->unique();
            $table->enum('kategori', ['berita', 'pengumuman', 'artikel'])->default('berita');
            $table->text('ringkasan')->nullable();
            $table->longText('konten')->comment('HTML dari WYSIWYG editor, sudah disanitasi');
            $table->string('gambar_utama')->nullable()
                  ->comment('Path WebP gambar utama/thumbnail');
            $table->enum('status', ['draf', 'terbit', 'diarsipkan'])->default('draf');
            $table->timestamp('dipublikasikan_pada')->nullable();
            $table->unsignedBigInteger('jumlah_tayang')->default(0);
            $table->timestamps();

            $table->index(['status', 'kategori', 'dipublikasikan_pada']);
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('postingan');
    }
};

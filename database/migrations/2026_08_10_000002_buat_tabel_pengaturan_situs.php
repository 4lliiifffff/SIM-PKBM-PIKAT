<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel pengaturan_situs untuk CMS Website Publik.
     * Menyimpan seluruh konfigurasi dinamis website: logo, hero, kontak, sosmed.
     */
    public function up(): void
    {
        Schema::create('pengaturan_situs', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique()->comment('Kunci pengaturan, misal: nama_lembaga, wa_admin_phone');
            $table->longText('nilai')->nullable()->comment('Nilai pengaturan');
            $table->string('grup', 50)->default('umum')
                  ->comment('Kelompok: umum | hero | kontak | sosmed | media');
            $table->string('label')->nullable()->comment('Label tampilan di dashboard admin');
            $table->string('tipe', 30)->default('teks')
                  ->comment('Tipe input: teks | textarea | gambar | boolean | url | warna');
            $table->timestamps();

            $table->index('grup');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan_situs');
    }
};

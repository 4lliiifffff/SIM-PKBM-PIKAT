<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel pesan_masuk — menyimpan kiriman dari widget kontak publik.
     */
    public function up(): void
    {
        Schema::create('pesan_masuk', function (Blueprint $table) {
            $table->id();
            $table->enum('kategori', ['calon_siswa', 'orang_tua', 'lembaga', 'umum'])
                  ->comment('Kategori pengirim pesan');
            $table->string('nama_pengirim');
            $table->string('nomor_wa', 20);
            $table->string('daerah_asal')->nullable();
            $table->string('domisili_saat_ini')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->boolean('apakah_luar_negeri')->default(false);
            $table->string('tujuan_program')->nullable()
                  ->comment('Paket A / Paket B / Paket C / Vokasi / Lainnya');
            $table->text('isi_pesan')->nullable();
            $table->string('nama_instansi')->nullable()
                  ->comment('Untuk kategori lembaga/umum');
            $table->enum('status', ['belum_dibalas', 'sudah_dibalas', 'dikonversi_pmb', 'diarsipkan'])
                  ->default('belum_dibalas');
            $table->timestamp('dikonversi_pada')->nullable();
            $table->string('catatan_admin')->nullable();
            $table->timestamps();

            $table->index(['status', 'kategori']);
            $table->index('created_at');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesan_masuk');
    }
};

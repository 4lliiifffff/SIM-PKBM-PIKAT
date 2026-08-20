<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi: Membuat tabel pengguna, token reset kata sandi, dan sesi.
     */
    public function up(): void
    {
        // Hapus tabel bawaan Laravel jika ada
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');

        // Tabel utama pengguna sistem (menggantikan tabel 'users' bawaan Laravel)
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nama_pengguna')->unique()->comment('NISN/NIK untuk siswa, NIP/kode untuk Admin/Tutor');
            $table->string('email')->unique()->nullable();
            $table->timestamp('email_terverifikasi_pada')->nullable();
            $table->string('kata_sandi');
            $table->enum('peran', ['super_admin', 'admin', 'tutor', 'peserta_didik', 'orang_tua', 'asesor'])->default('peserta_didik');
            $table->enum('status', ['aktif', 'nonaktif', 'diblokir'])->default('aktif');
            $table->string('foto')->nullable()->comment('Path file WebP');
            $table->rememberToken();
            $table->timestamps();

            $table->index(['peran', 'status']);
        });

        // Tabel token reset kata sandi
        Schema::create('token_reset_kata_sandi', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('dibuat_pada')->nullable();
        });

        // Tabel sesi database
        Schema::create('sesi', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index(); // Laravel auth menggunakan user_id
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('sesi');
        Schema::dropIfExists('token_reset_kata_sandi');
        Schema::dropIfExists('pengguna');
    }
};

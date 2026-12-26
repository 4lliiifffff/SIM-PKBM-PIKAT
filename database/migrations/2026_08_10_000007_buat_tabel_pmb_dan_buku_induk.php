<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        try {
            DB::statement('DROP VIEW IF EXISTS dokumen_peserta_didik');
            DB::statement('DROP VIEW IF EXISTS peserta_didik');
        } catch (\Throwable $e) {
        }

        // Tabel Pendaftaran PMB
        Schema::create('pendaftaran_pmb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesan_masuk_id')->nullable()->constrained('pesan_masuk')->nullOnDelete();
            $table->string('nomor_pendaftaran')->unique();
            $table->string('nama_lengkap');
            $table->string('nomor_wa');
            $table->string('kategori_pendaftar')->default('calon_siswa'); // calon_siswa, orang_tua
            $table->string('tujuan_program'); // Paket A, Paket B, Paket C, Kursus Vokasi
            $table->string('daerah_asal')->nullable();
            $table->string('domisili_saat_ini')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->boolean('apakah_luar_negeri')->default(false);
            $table->text('catatan_pmb')->nullable();
            $table->string('status')->default('baru'); // baru, diproses, diterima, ditolak
            $table->timestamps();
        });

        // Tabel Buku Induk Register Peserta Didik
        Schema::create('peserta_didik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->foreignId('pendaftaran_pmb_id')->nullable()->constrained('pendaftaran_pmb')->nullOnDelete();
            $table->string('nomor_register')->unique(); // Nomor Register Murid Otomatis
            $table->string('nomor_induk')->nullable()->unique();
            $table->string('nisn')->nullable()->unique();
            $table->string('nik')->nullable()->unique();
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('agama')->default('Islam');
            $table->string('kewarganegaraan')->default('WNI');
            $table->string('nomor_wa');
            $table->string('email')->nullable();
            $table->text('alamat_lengkap');
            $table->string('daerah_asal')->nullable();
            $table->boolean('apakah_luar_negeri')->default(false);
            $table->string('negara_domisili')->nullable();
            $table->string('program_pendidikan'); // Paket A, Paket B, Paket C, Kursus Vokasi
            $table->string('tingkat_kelas')->default('10');

            // Data Orang Tua / Wali
            $table->string('nama_ayah')->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('nama_wali')->nullable();
            $table->string('nomor_wa_orangtua')->nullable();

            // Status & Penguncian Berkas
            $table->string('status_siswa')->default('aktif'); // aktif, lulus, mutasi, do
            $table->boolean('is_dikunci')->default(false);
            $table->timestamp('dikunci_pada')->nullable();
            $table->string('pasfoto_url')->nullable();
            $table->timestamps();
        });

        // Tabel Inspeksi / Pemeriksaan Buku Induk
        Schema::create('pemeriksaan_buku_induk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_didik_id')->constrained('peserta_didik')->cascadeOnDelete();
            $table->foreignId('pemeriksa_id')->constrained('pengguna')->cascadeOnDelete();
            $table->string('jabatan_pemeriksa');
            $table->date('tanggal_pemeriksaan');
            $table->text('catatan_pemeriksaan');
            $table->timestamps();
        });

        // Tabel Dokumen Pendukung Peserta Didik
        Schema::create('dokumen_peserta_didik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_didik_id')->constrained('peserta_didik')->cascadeOnDelete();
            $table->string('jenis_dokumen'); // kk, akta, ijazah_terakhir, pasfoto
            $table->string('nama_berkas');
            $table->string('path_berkas');
            $table->string('format_berkas')->default('webp');
            $table->timestamps();
        });

        // Tabel Log Audit Perubahan Data
        Schema::create('log_audit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('tindakan'); // konversi_pmb, kunci_data, update_buku_induk, terbitkan_rapor
            $table->string('modul');
            $table->unsignedBigInteger('target_id')->nullable();
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->string('alamat_ip')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_audit');
        Schema::dropIfExists('dokumen_peserta_didik');
        Schema::dropIfExists('pemeriksaan_buku_induk');
        Schema::dropIfExists('peserta_didik');
        Schema::dropIfExists('pendaftaran_pmb');
    }
};

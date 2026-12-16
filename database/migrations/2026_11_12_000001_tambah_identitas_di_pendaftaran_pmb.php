<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom identitas calon murid dan orang tua pada tabel pendaftaran_pmb
     * agar data Buku Induk yang berasal dari PMB lebih akurat dan tidak diisi acak.
     */
    public function up(): void
    {
        Schema::table('pendaftaran_pmb', function (Blueprint $table) {
            if (! Schema::hasColumn('pendaftaran_pmb', 'nik')) {
                $table->string('nik', 16)->nullable()->after('nama_lengkap');
            }
            if (! Schema::hasColumn('pendaftaran_pmb', 'nisn')) {
                $table->string('nisn', 10)->nullable()->after('nik');
            }
            if (! Schema::hasColumn('pendaftaran_pmb', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 1)->nullable()->after('nisn');
            }
            if (! Schema::hasColumn('pendaftaran_pmb', 'tempat_lahir')) {
                $table->string('tempat_lahir', 100)->nullable()->after('jenis_kelamin');
            }
            if (! Schema::hasColumn('pendaftaran_pmb', 'nama_ayah')) {
                $table->string('nama_ayah', 150)->nullable()->after('domisili_saat_ini');
            }
            if (! Schema::hasColumn('pendaftaran_pmb', 'nama_ibu')) {
                $table->string('nama_ibu', 150)->nullable()->after('nama_ayah');
            }
            if (! Schema::hasColumn('pendaftaran_pmb', 'nama_wali')) {
                $table->string('nama_wali', 150)->nullable()->after('nama_ibu');
            }
        });
    }

    /**
     * Balikkan penambahan kolom identitas pada tabel pendaftaran_pmb.
     */
    public function down(): void
    {
        Schema::table('pendaftaran_pmb', function (Blueprint $table) {
            $kolom = array_values(array_filter([
                Schema::hasColumn('pendaftaran_pmb', 'nik') ? 'nik' : null,
                Schema::hasColumn('pendaftaran_pmb', 'nisn') ? 'nisn' : null,
                Schema::hasColumn('pendaftaran_pmb', 'jenis_kelamin') ? 'jenis_kelamin' : null,
                Schema::hasColumn('pendaftaran_pmb', 'tempat_lahir') ? 'tempat_lahir' : null,
                Schema::hasColumn('pendaftaran_pmb', 'nama_ayah') ? 'nama_ayah' : null,
                Schema::hasColumn('pendaftaran_pmb', 'nama_ibu') ? 'nama_ibu' : null,
                Schema::hasColumn('pendaftaran_pmb', 'nama_wali') ? 'nama_wali' : null,
            ]));

            if (! empty($kolom)) {
                $table->dropColumn($kolom);
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom konfirmasi Dapodik untuk murid pindahan sesuai regulasi Kemendikbudristek.
     */
    public function up(): void
    {
        Schema::table('peserta_didik', function (Blueprint $table) {
            if (! Schema::hasColumn('peserta_didik', 'tingkat_kelas_pengajuan')) {
                $table->string('tingkat_kelas_pengajuan', 20)->nullable()->after('tingkat_kelas')
                    ->comment('Kelas yang diajukan/sebenarnya dari sekolah asal sebelum konfirmasi Dapodik');
            }
            if (! Schema::hasColumn('peserta_didik', 'status_konfirmasi_dapodik')) {
                $table->string('status_konfirmasi_dapodik', 30)->default('bukan_pindahan')->after('tingkat_kelas_pengajuan')
                    ->comment('Status verifikasi dan konfirmasi mutasi kelas ke Dapodik: bukan_pindahan, belum_dikonfirmasi, terkonfirmasi');
            }
            if (! Schema::hasColumn('peserta_didik', 'nomor_surat_pernyataan')) {
                $table->string('nomor_surat_pernyataan')->nullable()->after('status_konfirmasi_dapodik')
                    ->comment('Nomor surat pernyataan mutasi / pindah dari sekolah asal / orang tua');
            }
            if (! Schema::hasColumn('peserta_didik', 'berkas_surat_pernyataan_url')) {
                $table->string('berkas_surat_pernyataan_url')->nullable()->after('nomor_surat_pernyataan')
                    ->comment('Path berkas surat pernyataan pindah');
            }
            if (! Schema::hasColumn('peserta_didik', 'nomor_surat_konfirmasi_dapodik')) {
                $table->string('nomor_surat_konfirmasi_dapodik')->nullable()->after('berkas_surat_pernyataan_url')
                    ->comment('Nomor bukti konfirmasi mutasi kelas Dapodik');
            }
            if (! Schema::hasColumn('peserta_didik', 'tanggal_konfirmasi_dapodik')) {
                $table->date('tanggal_konfirmasi_dapodik')->nullable()->after('nomor_surat_konfirmasi_dapodik')
                    ->comment('Tanggal konfirmasi penyetaraan kelas Dapodik disahkan');
            }
            if (! Schema::hasColumn('peserta_didik', 'catatan_konfirmasi_dapodik')) {
                $table->text('catatan_konfirmasi_dapodik')->nullable()->after('tanggal_konfirmasi_dapodik')
                    ->comment('Catatan hasil verifikasi bukti rapor dan dokumen pindahan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peserta_didik', function (Blueprint $table) {
            $kolom = [
                'tingkat_kelas_pengajuan',
                'status_konfirmasi_dapodik',
                'nomor_surat_pernyataan',
                'berkas_surat_pernyataan_url',
                'nomor_surat_konfirmasi_dapodik',
                'tanggal_konfirmasi_dapodik',
                'catatan_konfirmasi_dapodik',
            ];

            foreach ($kolom as $k) {
                if (Schema::hasColumn('peserta_didik', $k)) {
                    $table->dropColumn($k);
                }
            }
        });
    }
};

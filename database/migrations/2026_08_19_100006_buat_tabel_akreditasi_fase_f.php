<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Butir 58, 59, 60: Sumber Dana
        Schema::create('sumber_dana', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->enum('jenis', [
                'pemerintah_pusat', 'pemerintah_daerah', 'csr', 'swadana', 'hibah', 'lainnya',
            ])->default('swadana');
            $table->string('nama_sumber');
            $table->bigInteger('jumlah')->default(0);
            $table->string('dokumen_url')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Butir 62: Buku Kas
        Schema::create('buku_kas', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('jenis', ['masuk', 'keluar'])->default('masuk');
            $table->string('kode_akun', 20)->nullable();
            $table->text('keterangan');
            $table->bigInteger('jumlah')->default(0);
            $table->bigInteger('saldo')->default(0);
            $table->string('bukti_url')->nullable();        // scan kuitansi/bukti
            $table->timestamps();
        });

        // Butir 55, 56, 57: Laporan Keuangan
        Schema::create('laporan_keuangan', function (Blueprint $table) {
            $table->id();
            $table->string('judul_laporan');
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->bigInteger('total_pemasukan')->default(0);
            $table->bigInteger('total_pengeluaran')->default(0);
            $table->bigInteger('saldo_akhir')->default(0);
            $table->json('penerima_laporan')->nullable()    // Butir 57: dinas, yayasan, dll.
                ->comment('Pihak penerima laporan keuangan');
            $table->string('dokumen_url')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_keuangan');
        Schema::dropIfExists('buku_kas');
        Schema::dropIfExists('sumber_dana');
    }
};

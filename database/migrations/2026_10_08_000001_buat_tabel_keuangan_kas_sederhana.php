<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk tabel Keuangan Sederhana berbasis Label & Nilai.
     */
    public function up(): void
    {
        // 1. Master Kategori Label Keuangan (Pemasukan & Pengeluaran Ramah Non-Akuntan)
        Schema::create('keuangan_kategori_label', function (Blueprint $table) {
            $table->id();
            $table->string('nama_label', 100);
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->string('kode_akun_pemetaan', 20)->nullable(); // Terhubung ke Buku Besar (misal 1101, 4101, 5101)
            $table->string('kategori_bosp', 100)->nullable();     // Pemetaan ke 8 Standar / BOSP
            $table->string('deskripsi', 255)->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();

            $table->index(['jenis', 'is_aktif']);
        });

        // 2. Transaksi Kas Harian Berbasis Label & Nilai
        Schema::create('keuangan_transaksi_kas', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_transaksi', 50)->unique();
            $table->date('tanggal');
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->foreignId('kategori_label_id')->nullable()->constrained('keuangan_kategori_label')->nullOnDelete();
            $table->string('label_kategori', 100);
            $table->decimal('nominal', 15, 2);
            $table->text('keterangan')->nullable();
            $table->string('nama_pihak', 150)->nullable(); // Pembayar / Penerima Uang
            $table->string('file_bukti', 255)->nullable();  // Path foto nota / kuitansi
            $table->foreignId('created_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();

            $table->index(['tanggal', 'jenis']);
            $table->index('label_kategori');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('keuangan_transaksi_kas');
        Schema::dropIfExists('keuangan_kategori_label');
    }
};

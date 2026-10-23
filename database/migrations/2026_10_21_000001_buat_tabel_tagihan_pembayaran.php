<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel tagihan pembayaran siswa.
     */
    public function up(): void
    {
        Schema::create('tagihan_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tagihan', 40)->unique();
            $table->foreignId('peserta_didik_id')
                ->constrained('peserta_didik')
                ->cascadeOnDelete();
            $table->foreignId('kategori_label_id')
                ->nullable()
                ->constrained('keuangan_kategori_label')
                ->nullOnDelete();
            
            $table->string('judul_tagihan', 150);
            $table->unsignedTinyInteger('periode_bulan')->nullable();
            $table->unsignedSmallInteger('periode_tahun')->nullable();
            $table->decimal('nominal_tagihan', 14, 2);
            $table->date('tanggal_tagihan');
            $table->date('tanggal_jatuh_tempo');
            
            $table->enum('status', [
                'belum_dibayar',
                'menunggu_konfirmasi',
                'lunas',
                'ditolak',
                'dibatalkan',
            ])->default('belum_dibayar')->index();

            $table->text('catatan_admin')->nullable();

            // Data Pelunasan & Konfirmasi Pembayaran Orang Tua
            $table->decimal('nominal_dibayar', 14, 2)->nullable();
            $table->date('tanggal_bayar')->nullable();
            $table->string('bank_pengirim', 80)->nullable();
            $table->string('nomor_rekening_pengirim', 60)->nullable();
            $table->string('file_bukti_bayar', 255)->nullable();
            $table->text('catatan_pembayar')->nullable();

            // Integrasi ke Kas & Audit
            $table->foreignId('dikonfirmasi_oleh')
                ->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();
            $table->timestamp('dikonfirmasi_pada')->nullable();

            $table->foreignId('transaksi_kas_id')
                ->nullable()
                ->constrained('keuangan_transaksi_kas')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['peserta_didik_id', 'status']);
            $table->index(['tanggal_tagihan', 'tanggal_jatuh_tempo']);
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan_pembayaran');
    }
};

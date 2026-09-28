<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi pembuatan tabel Buku Besar Akuntansi dan Lampiran PDF BOSP.
     */
    public function up(): void
    {
        // 1. Tabel Bagan Akun (Chart of Accounts - COA)
        Schema::create('akun_keuangan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_akun', 30)->unique(); // e.g. 1101, 1102, 4101, 5101
            $table->string('nama_akun', 150);
            $table->enum('kategori', ['aset', 'kewajiban', 'ekuitas', 'pendapatan', 'beban']);
            $table->enum('saldo_normal', ['debit', 'kredit'])->default('debit');
            $table->decimal('saldo_awal', 15, 2)->default(0);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        // 2. Tabel Header Jurnal Transaksi Umum
        Schema::create('jurnal_transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_transaksi', 50)->unique(); // e.g. JRN-2026-0001
            $table->date('tanggal');
            $table->string('nomor_referensi', 100)->nullable(); // No kuitansi/nota/faktur
            $table->string('uraian', 255);
            $table->decimal('total_nominal', 15, 2)->default(0);
            $table->string('dokumen_bukti_url', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });

        // 3. Tabel Detail Jurnal Transaksi (Baris Debit & Kredit)
        Schema::create('jurnal_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jurnal_transaksi_id')->constrained('jurnal_transaksi')->cascadeOnDelete();
            $table->foreignId('akun_keuangan_id')->constrained('akun_keuangan')->cascadeOnDelete();
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('kredit', 15, 2)->default(0);
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();

            // Indeks untuk pencarian cepat buku besar
            $table->index(['akun_keuangan_id', 'created_at'], 'idx_jurnal_detail_akun_tgl');
        });

        // 4. Tabel Lampiran PDF BOSP Terstruktur
        Schema::create('bosp_lampiran_pdf', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun_anggaran');
            $table->enum('tahap', ['tahap_1', 'tahap_2', 'tahunan'])->default('tahunan');
            $table->enum('kategori_lampiran', [
                'sk_tim',
                'sptjm',
                'rkas',
                'rekening_bank',
                'kuitansi_nota',
                'setor_pajak',
                'bast_dokumentasi',
                'lainnya'
            ]);
            $table->string('judul_dokumen', 255);
            $table->string('nomor_surat_berkas', 100)->nullable();
            $table->date('tanggal_berkas')->nullable();
            $table->string('file_pdf_path', 255);
            $table->integer('ukuran_file_byte')->default(0);
            $table->integer('jumlah_halaman')->default(1);
            $table->integer('urutan')->default(1);
            $table->boolean('is_wajib')->default(true);
            $table->foreignId('diunggah_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();

            $table->index(['tahun_anggaran', 'tahap', 'kategori_lampiran'], 'idx_bosp_lampiran_filter');
        });

        // 5. Tabel Hasil Bundel Kompilasi LPJ BOSP Tahunan
        Schema::create('bosp_bundel_tahunan', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun_anggaran');
            $table->enum('tahap', ['tahap_1', 'tahap_2', 'tahunan'])->default('tahunan');
            $table->string('nama_bundel', 255);
            $table->string('file_bundel_pdf_path', 255)->nullable();
            $table->integer('total_halaman')->default(0);
            $table->integer('total_lampiran_digabung')->default(0);
            $table->integer('ukuran_file_byte')->default(0);
            $table->enum('status_kelengkapan', ['draf', 'lengkap', 'terkunci'])->default('draf');
            $table->timestamp('tanggal_kompilasi')->nullable();
            $table->foreignId('dikompilasi_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tahun_anggaran', 'tahap'], 'uniq_bosp_bundel_tahun_tahap');
        });
    }

    /**
     * Kembalikan perubahan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('bosp_bundel_tahunan');
        Schema::dropIfExists('bosp_lampiran_pdf');
        Schema::dropIfExists('jurnal_detail');
        Schema::dropIfExists('jurnal_transaksi');
        Schema::dropIfExists('akun_keuangan');
    }
};

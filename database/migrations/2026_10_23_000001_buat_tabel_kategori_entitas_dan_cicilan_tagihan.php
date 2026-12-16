<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi entitas tujuan, paket tahunan, dan cicilan tagihan.
     */
    public function up(): void
    {
        // 1. Tabel Master Entitas Tujuan Tagihan & Rekening Pembayaran
        Schema::create('tagihan_entitas_tujuan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_entitas', 100);
            $table->string('kode', 50)->unique();
            $table->string('nama_bank', 100);
            $table->string('nomor_rekening', 100);
            $table->string('atas_nama', 150);
            $table->text('instruksi_pembayaran')->nullable();
            $table->boolean('masuk_kas_sekolah')->default(true);
            $table->boolean('is_aktif')->default(true);
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->timestamps();
        });

        // 2. Tabel Paket Tahunan Rincian Kewajiban Siswa (Sesuai Surat Resmi PKBM)
        Schema::create('tagihan_paket_tahunan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat', 100)->unique();
            $table->foreignId('tahun_ajaran_id')
                ->nullable()
                ->constrained('tahun_ajaran')
                ->nullOnDelete();
            $table->foreignId('peserta_didik_id')
                ->constrained('peserta_didik')
                ->cascadeOnDelete();
            $table->foreignId('wali_id')
                ->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();
            $table->date('tanggal_surat');
            $table->string('program_layanan', 120)->nullable();
            $table->decimal('total_kewajiban', 15, 2)->default(0);
            $table->decimal('total_terbayar', 15, 2)->default(0);
            $table->decimal('sisa_kewajiban', 15, 2)->default(0);
            $table->string('status_paket', 30)->default('aktif');
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['peserta_didik_id', 'status_paket']);
            $table->index(['wali_id', 'status_paket']);
        });

        // 3. Modifikasi Tabel tagihan_pembayaran
        Schema::table('tagihan_pembayaran', function (Blueprint $table) {
            $table->foreignId('paket_tahunan_id')
                ->nullable()
                ->after('id')
                ->constrained('tagihan_paket_tahunan')
                ->cascadeOnDelete();

            $table->foreignId('entitas_tujuan_id')
                ->nullable()
                ->after('kategori_label_id')
                ->constrained('tagihan_entitas_tujuan')
                ->nullOnDelete();

            $table->unsignedSmallInteger('nomor_urut')->default(1)->after('entitas_tujuan_id');
            $table->string('uraian', 255)->nullable()->after('judul_tagihan');
            $table->decimal('total_terbayar', 15, 2)->default(0)->after('nominal_tagihan');
            $table->decimal('sisa_tagihan', 15, 2)->default(0)->after('total_terbayar');
        });

        // Ubah kolom status pada tagihan_pembayaran menjadi string fleksibel
        Schema::table('tagihan_pembayaran', function (Blueprint $table) {
            $table->string('status', 40)->default('belum_dibayar')->change();
        });

        // 4. Tabel Riwayat Transaksi Angsuran / Cicilan Pembayaran
        Schema::create('tagihan_riwayat_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_transaksi_bayar', 50)->unique();
            $table->foreignId('tagihan_pembayaran_id')
                ->constrained('tagihan_pembayaran')
                ->cascadeOnDelete();
            $table->unsignedSmallInteger('cicilan_ke')->default(1);
            $table->decimal('nominal_bayar', 15, 2);
            $table->date('tanggal_bayar');
            $table->string('bank_pengirim', 100)->nullable();
            $table->string('nomor_rekening_pengirim', 100)->nullable();
            $table->string('nama_pengirim', 150)->nullable();
            $table->string('file_bukti_bayar', 255);
            $table->text('catatan_pembayar')->nullable();
            $table->string('status', 30)->default('menunggu_konfirmasi');
            $table->text('catatan_admin')->nullable();

            $table->foreignId('transaksi_kas_id')
                ->nullable()
                ->constrained('keuangan_transaksi_kas')
                ->nullOnDelete();

            $table->foreignId('dikonfirmasi_oleh')
                ->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();
            $table->timestamp('dikonfirmasi_pada')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['tagihan_pembayaran_id', 'status']);
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan_riwayat_pembayaran');

        Schema::table('tagihan_pembayaran', function (Blueprint $table) {
            $table->dropForeign(['paket_tahunan_id']);
            $table->dropForeign(['entitas_tujuan_id']);
            $table->dropColumn([
                'paket_tahunan_id',
                'entitas_tujuan_id',
                'nomor_urut',
                'uraian',
                'total_terbayar',
                'sisa_tagihan',
            ]);
        });

        Schema::dropIfExists('tagihan_paket_tahunan');
        Schema::dropIfExists('tagihan_entitas_tujuan');
    }
};

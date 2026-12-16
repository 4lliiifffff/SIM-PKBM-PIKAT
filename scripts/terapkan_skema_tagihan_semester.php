<?php

declare(strict_types=1);

/**
 * Skrip Migrasi Idempoten (Lokal & Hosting) untuk Revisi Sistem Pembayaran Tagihan Semester,
 * Alokasi Kelebihan Bayar FIFO (Waterfall), dan Penangguhan Otomatis Murid.
 *
 * Aman dijalankan berulang kali (mengecek keberadaan tabel dan kolom sebelum ALTER).
 * Cara jalan: php scripts/terapkan_skema_tagihan_semester.php
 */

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// 1. Perluas tabel tagihan_paket_tahunan untuk mendukung paket semester per bulan
Schema::table('tagihan_paket_tahunan', function (Blueprint $table) {
    if (! Schema::hasColumn('tagihan_paket_tahunan', 'tipe_paket')) {
        $table->string('tipe_paket', 20)->default('tahunan')->after('nomor_surat');
    }
    if (! Schema::hasColumn('tagihan_paket_tahunan', 'semester')) {
        $table->string('semester', 15)->nullable()->after('tipe_paket');
    }
    if (! Schema::hasColumn('tagihan_paket_tahunan', 'jumlah_bulan')) {
        $table->unsignedTinyInteger('jumlah_bulan')->default(6)->after('semester');
    }
    if (! Schema::hasColumn('tagihan_paket_tahunan', 'nominal_per_bulan')) {
        $table->decimal('nominal_per_bulan', 15, 2)->nullable()->after('jumlah_bulan');
    }
    if (! Schema::hasColumn('tagihan_paket_tahunan', 'entitas_tujuan_id')) {
        $table->unsignedBigInteger('entitas_tujuan_id')->nullable()->after('wali_id');
    }
    if (! Schema::hasColumn('tagihan_paket_tahunan', 'tanggal_mulai_semester')) {
        $table->date('tanggal_mulai_semester')->nullable()->after('tanggal_surat');
    }
    if (! Schema::hasColumn('tagihan_paket_tahunan', 'tanggal_akhir_semester')) {
        $table->date('tanggal_akhir_semester')->nullable()->after('tanggal_mulai_semester');
    }
});
echo "[OK] Kolom paket semester pada tabel tagihan_paket_tahunan siap.\n";

// 2. Perluas tabel tagihan_riwayat_pembayaran untuk verifikasi nominal & lintas bulan
Schema::table('tagihan_riwayat_pembayaran', function (Blueprint $table) {
    if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'paket_tahunan_id')) {
        $table->unsignedBigInteger('paket_tahunan_id')->nullable()->after('tagihan_pembayaran_id');
        $table->index('paket_tahunan_id', 'idx_riwayat_paket_tahunan');
    }
    if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'nominal_diajukan')) {
        $table->decimal('nominal_diajukan', 15, 2)->nullable()->after('nominal_bayar');
    }
    if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'is_lintas_bulan')) {
        $table->boolean('is_lintas_bulan')->default(false)->after('status');
    }
});
echo "[OK] Kolom lintas bulan & nominal diajukan pada tabel tagihan_riwayat_pembayaran siap.\n";

// 3. Buat tabel baru tagihan_alokasi_pembayaran (Ledger Alokasi FIFO per Bulan)
if (! Schema::hasTable('tagihan_alokasi_pembayaran')) {
    Schema::create('tagihan_alokasi_pembayaran', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('riwayat_pembayaran_id');
        $table->unsignedBigInteger('tagihan_pembayaran_id');
        $table->decimal('nominal_dialokasikan', 15, 2);
        $table->string('jenis_alokasi', 30)->default('bulan_berjalan'); // tunggakan_lalu | bulan_berjalan | potong_bulan_depan
        $table->unsignedTinyInteger('urutan_alokasi')->default(1);
        $table->timestamps();

        $table->index('riwayat_pembayaran_id', 'idx_alokasi_riwayat');
        $table->index('tagihan_pembayaran_id', 'idx_alokasi_tagihan');
        $table->foreign('riwayat_pembayaran_id', 'fk_alokasi_riwayat')
            ->references('id')->on('tagihan_riwayat_pembayaran')
            ->onDelete('cascade');
        $table->foreign('tagihan_pembayaran_id', 'fk_alokasi_tagihan')
            ->references('id')->on('tagihan_pembayaran')
            ->onDelete('cascade');
    });
    echo "[OK] Tabel baru tagihan_alokasi_pembayaran berhasil dibuat.\n";
} else {
    echo "[SKIP] Tabel tagihan_alokasi_pembayaran sudah ada.\n";
}

// 4. Tambah kolom penangguhan otomatis & dispensasi pada tabel murid
Schema::table('murid', function (Blueprint $table) {
    if (! Schema::hasColumn('murid', 'is_ditangguhkan_tagihan')) {
        $table->boolean('is_ditangguhkan_tagihan')->default(false);
        $table->index('is_ditangguhkan_tagihan', 'idx_murid_ditangguhkan_tagihan');
    }
    if (! Schema::hasColumn('murid', 'ditangguhkan_pada')) {
        $table->timestamp('ditangguhkan_pada')->nullable();
    }
    if (! Schema::hasColumn('murid', 'alasan_penangguhan')) {
        $table->string('alasan_penangguhan', 255)->nullable();
    }
    if (! Schema::hasColumn('murid', 'paket_penangguhan_id')) {
        $table->unsignedBigInteger('paket_penangguhan_id')->nullable();
    }
    if (! Schema::hasColumn('murid', 'dispensasi_hingga')) {
        $table->date('dispensasi_hingga')->nullable();
    }
    if (! Schema::hasColumn('murid', 'dispensasi_catatan')) {
        $table->string('dispensasi_catatan', 255)->nullable();
    }
    if (! Schema::hasColumn('murid', 'dispensasi_oleh')) {
        $table->unsignedBigInteger('dispensasi_oleh')->nullable();
    }
});
echo "[OK] Kolom penangguhan tagihan & dispensasi pada tabel murid siap.\n";

// 5. Tambah kolom mitigasi kelebihan bayar (pemicu auto-extend & pencatatan refund)
Schema::table('tagihan_paket_tahunan', function (Blueprint $table) {
    if (! Schema::hasColumn('tagihan_paket_tahunan', 'riwayat_pemicu_id')) {
        $table->unsignedBigInteger('riwayat_pemicu_id')->nullable()->after('created_by');
        $table->index('riwayat_pemicu_id', 'idx_paket_riwayat_pemicu');
    }
});
Schema::table('tagihan_pembayaran', function (Blueprint $table) {
    if (! Schema::hasColumn('tagihan_pembayaran', 'riwayat_pemicu_id')) {
        $table->unsignedBigInteger('riwayat_pemicu_id')->nullable()->after('created_by');
        $table->index('riwayat_pemicu_id', 'idx_tagihan_riwayat_pemicu');
    }
});
Schema::table('tagihan_riwayat_pembayaran', function (Blueprint $table) {
    if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'mode_kelebihan')) {
        $table->string('mode_kelebihan', 30)->nullable()->after('is_lintas_bulan');
    }
    if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'nominal_kelebihan_refund')) {
        $table->decimal('nominal_kelebihan_refund', 15, 2)->default(0)->after('mode_kelebihan');
    }
    if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'status_refund')) {
        $table->string('status_refund', 25)->nullable()->after('nominal_kelebihan_refund');
        $table->index('status_refund', 'idx_riwayat_status_refund');
    }
    if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'refund_pada')) {
        $table->timestamp('refund_pada')->nullable()->after('status_refund');
    }
    if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'refund_oleh')) {
        $table->unsignedBigInteger('refund_oleh')->nullable()->after('refund_pada');
    }
    if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'refund_transaksi_kas_id')) {
        $table->unsignedBigInteger('refund_transaksi_kas_id')->nullable()->after('refund_oleh');
    }
    if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'refund_catatan')) {
        $table->string('refund_catatan', 500)->nullable()->after('refund_transaksi_kas_id');
    }
});
echo "[OK] Kolom mitigasi kelebihan bayar (riwayat_pemicu_id & refund) siap.\n";
echo "SELESAI: Skema revisi tagihan semester, penangguhan murid, dan mitigasi kelebihan bayar telah diterapkan.\n";

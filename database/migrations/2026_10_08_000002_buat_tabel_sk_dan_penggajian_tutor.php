<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk Master SK Penggajian Dinamis & Rekap Payroll Tutor.
     */
    public function up(): void
    {
        // 1. Induk Dokumen SK Tarif Penggajian Kepala Sekolah (Berversi)
        Schema::create('sk_penggajian_tutor', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sk', 100);
            $table->string('judul_sk', 255);
            $table->date('berlaku_mulai');
            $table->date('berlaku_sampai')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['is_aktif', 'berlaku_mulai']);
        });

        // 2. Butir Item Komponen Tarif SK
        Schema::create('sk_penggajian_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sk_penggajian_tutor_id')->constrained('sk_penggajian_tutor')->cascadeOnDelete();
            $table->string('kode_item', 50); // misal: KOM_2JAM, DL_1_5JAM, ASESMEN_STS, dll
            $table->string('kategori', 50);  // tutorial_komunitas, tutorial_dl, asesmen, rapor, kegiatan, dll
            $table->string('nama_layanan', 255);
            $table->integer('durasi_menit')->nullable(); // 90, 120, 180
            $table->boolean('is_abk')->default(false);
            $table->string('satuan', 50)->default('pertemuan'); // pertemuan, rombel, mapel_kelas, ruangan, siswa, kegiatan
            $table->decimal('nominal_tarif', 15, 2)->default(0);
            $table->boolean('is_custom_nominal')->default(false); // true untuk kasus khusus / tugas tambahan
            $table->integer('urutan')->default(0);
            $table->timestamps();

            $table->index(['sk_penggajian_tutor_id', 'kode_item']);
        });

        // 3. Rekap Penggajian Tutor Bulanan
        Schema::create('penggajian_tutor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sk_penggajian_tutor_id')->constrained('sk_penggajian_tutor');
            $table->foreignId('tutor_id')->constrained('pengguna'); // Mengacu ke akun tutor
            $table->integer('periode_bulan');                       // 1 s.d. 12
            $table->integer('periode_tahun');                       // 2024, 2025, 2026
            $table->decimal('total_honor_tutorial', 15, 2)->default(0);
            $table->decimal('total_honor_tambahan', 15, 2)->default(0);
            $table->decimal('total_potongan', 15, 2)->default(0);
            $table->decimal('grand_total_diterima', 15, 2)->default(0);
            $table->enum('status', ['draf', 'disetujui', 'dibayarkan'])->default('draf');
            $table->date('tanggal_bayar')->nullable();
            $table->string('nomor_transaksi_kas', 50)->nullable(); // Terhubung ke keuangan_transaksi_kas
            $table->text('catatan_admin')->nullable();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tutor_id', 'periode_bulan', 'periode_tahun'], 'unik_tutor_periode_gaji');
            $table->index(['periode_tahun', 'periode_bulan', 'status']);
        });

        // 4. Rincian Item Komponen Penggajian Tutor
        Schema::create('penggajian_tutor_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penggajian_tutor_id')->constrained('penggajian_tutor')->cascadeOnDelete();
            $table->foreignId('sk_penggajian_item_id')->nullable()->constrained('sk_penggajian_item')->nullOnDelete();
            $table->date('tanggal_kegiatan')->nullable();
            $table->string('jenis_kegiatan', 100);
            $table->string('deskripsi', 255);
            $table->integer('volume')->default(1);
            $table->decimal('tarif_satuan', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->enum('tipe_nilai', ['penambah', 'pengurang'])->default('penambah');
            $table->enum('sumber_data', ['import_presensi', 'sistem_rapor', 'input_manual'])->default('input_manual');
            $table->timestamps();

            $table->index('penggajian_tutor_id');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajian_tutor_detail');
        Schema::dropIfExists('penggajian_tutor');
        Schema::dropIfExists('sk_penggajian_item');
        Schema::dropIfExists('sk_penggajian_tutor');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Induk Laporan Pertanggungjawaban (LPJ) BOSP
        Schema::create('bosp_lpj', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun_anggaran')->default(2026);
            $table->enum('tahap', ['tahap_1', 'tahap_2', 'tahunan'])->default('tahap_1');
            $table->string('judul_laporan')->default('Laporan Pertanggungjawaban Penggunaan BOP Kesetaraan');
            $table->string('nomor_surat_pengantar')->nullable();
            $table->string('nomor_sptjm')->nullable();
            $table->date('tanggal_pengesahan');
            $table->bigInteger('pagu_anggaran')->default(0);
            $table->bigInteger('total_realisasi')->default(0);
            $table->bigInteger('sisa_anggaran')->default(0);
            
            // Bab I Narasi
            $table->text('latar_belakang')->nullable();
            $table->text('maksud_tujuan')->nullable();
            $table->text('ruang_lingkup')->nullable();
            $table->text('kesimpulan_penutup')->nullable();
            
            // Personalia Penanggung Jawab
            $table->string('nama_kepala');
            $table->string('nip_nik_kepala')->nullable();
            $table->string('nama_bendahara');
            $table->string('nip_nik_bendahara')->nullable();
            $table->json('tim_pelaksana')->nullable();
            
            $table->enum('status', ['draf', 'diverifikasi', 'final'])->default('draf');
            $table->timestamps();
        });

        // 2. Rencana Kegiatan dan Anggaran Satuan (RKAS 2026)
        Schema::create('bosp_rkas', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun_anggaran')->default(2026);
            $table->enum('tahap', ['tahap_1', 'tahap_2', 'tahunan'])->default('tahap_1');
            $table->string('kode_kegiatan', 50)->default('02.01');
            $table->string('nama_kegiatan');
            $table->string('komponen_bosp'); // Pelaksanaan Pembelajaran, Administrasi, Sarpras, Honor, dll.
            $table->string('uraian_belanja');
            $table->integer('volume')->default(1);
            $table->string('satuan', 50)->default('Paket');
            $table->bigInteger('tarif_harga')->default(0);
            $table->bigInteger('total_anggaran')->default(0);
            $table->timestamps();
        });

        // 3. Transaksi Pembukuan BOSP (Multi-Buku: BKU, Tunai, Bank, Pajak, Objek Belanja)
        Schema::create('bosp_transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bosp_lpj_id')->constrained('bosp_lpj')->cascadeOnDelete();
            $table->foreignId('rkas_id')->nullable()->constrained('bosp_rkas')->nullOnDelete();
            $table->date('tanggal');
            $table->string('nomor_bukti', 100); // BKM / BKK / Kuitansi
            $table->enum('jenis_arus', ['masuk', 'keluar'])->default('keluar');
            $table->enum('metode_pembayaran', ['tunai', 'bank'])->default('bank');
            
            $table->text('uraian');
            $table->string('penerima_pembayar')->nullable();
            $table->bigInteger('nominal')->default(0);
            $table->bigInteger('saldo_berjalan')->default(0);
            
            // Kolom Pajak
            $table->boolean('kena_pajak')->default(false);
            $table->string('jenis_pajak', 50)->nullable(); // PPh 21, PPh 22, PPh 23, PPN
            $table->bigInteger('nominal_pajak')->default(0);
            $table->string('ntpn_billing', 100)->nullable();
            $table->date('tanggal_setor_pajak')->nullable();
            
            // Komponen Belanja SNP & File Bukti
            $table->string('komponen_bosp')->nullable();
            $table->string('kategori_belanja')->nullable(); // Belanja Pegawai, Belanja Barang/Jasa, Belanja Modal
            $table->string('file_kuitansi_url')->nullable();
            $table->string('file_faktur_nota_url')->nullable();
            $table->string('file_foto_barang_url')->nullable();
            
            $table->timestamps();
        });

        // 4. Berkas Legalitas Pendukung Lembaga
        Schema::create('bosp_berkas_legalitas', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_dokumen', [
                'ktp_kepala', 'npwp_lembaga', 'rekening_bank',
                'akta_pendirian', 'izin_operasional', 'surat_domisili',
                'sk_kemenkumham'
            ]);
            $table->string('nomor_dokumen')->nullable();
            $table->string('nama_file');
            $table->string('file_url');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bosp_berkas_legalitas');
        Schema::dropIfExists('bosp_transaksi');
        Schema::dropIfExists('bosp_rkas');
        Schema::dropIfExists('bosp_lpj');
    }
};

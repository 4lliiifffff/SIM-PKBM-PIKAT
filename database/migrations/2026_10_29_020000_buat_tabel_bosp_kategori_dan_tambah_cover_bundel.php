<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi pembuatan tabel bosp_kategori dan penambahan kolom metadata_cover pada bosp_bundel_tahunan.
     */
    public function up(): void
    {
        // 1. Tabel Kategori Lampiran BOSP Dinamis
        if (! Schema::hasTable('bosp_kategori')) {
            Schema::create('bosp_kategori', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 100)->unique();
                $table->string('label', 255);
                $table->text('deskripsi')->nullable();
                $table->boolean('wajib')->default(true);
                $table->integer('urutan')->default(1);
                $table->string('icon', 50)->default('folder');
                $table->boolean('is_bawaan')->default(false);
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();
            });

            // Seeder kategori bawaan standar LPJ BOSP Kemendikbudristek / BAN-PDM
            $kategoriBawaan = [
                [
                    'kode' => 'sk_tim',
                    'label' => '1. SK Tim Manajemen BOSP',
                    'deskripsi' => 'Surat Keputusan Kepala PKBM tentang Pembentukan Tim Pengelola Dana BOSP',
                    'wajib' => true,
                    'urutan' => 1,
                    'icon' => 'users',
                    'is_bawaan' => true,
                    'is_aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode' => 'sptjm',
                    'label' => '2. Lembar Pengesahan & SPTJM Bermaterai',
                    'deskripsi' => 'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) bermaterai Rp 10.000',
                    'wajib' => true,
                    'urutan' => 2,
                    'icon' => 'shield',
                    'is_bawaan' => true,
                    'is_aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode' => 'rkas',
                    'label' => '3. Rencana Kegiatan & Anggaran (RKAS / RAPB)',
                    'deskripsi' => 'Dokumen RKAS/RAPB yang telah disahkan Dinas Pendidikan',
                    'wajib' => true,
                    'urutan' => 3,
                    'icon' => 'document',
                    'is_bawaan' => true,
                    'is_aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode' => 'rekening_bank',
                    'label' => '4. Rekening Koran & Bukti Salur Bank',
                    'deskripsi' => 'Rekening koran bank penyalur yang memuat tanggal & nominal dana BOP masuk',
                    'wajib' => true,
                    'urutan' => 4,
                    'icon' => 'credit-card',
                    'is_bawaan' => true,
                    'is_aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode' => 'kuitansi_nota',
                    'label' => '5. Kuitansi & Faktur Nota Belanja SPJ',
                    'deskripsi' => 'Kumpulan kuitansi resmi, nota belanja barang/jasa, dan tanda terima honor',
                    'wajib' => true,
                    'urutan' => 5,
                    'icon' => 'receipt',
                    'is_bawaan' => true,
                    'is_aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode' => 'setor_pajak',
                    'label' => '6. Bukti Setor Pajak (NTPN / e-Billing)',
                    'deskripsi' => 'Bukti Penerimaan Negara (BPN/NTPN) untuk PPh 21, PPh 22, PPh 23, dan PPN',
                    'wajib' => true,
                    'urutan' => 6,
                    'icon' => 'currency',
                    'is_bawaan' => true,
                    'is_aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode' => 'bast_dokumentasi',
                    'label' => '7. BAST & Dokumentasi Foto Hasil Belanja',
                    'deskripsi' => 'Berita Acara Serah Terima hasil belanja & foto dokumentasi fisik kegiatan',
                    'wajib' => true,
                    'urutan' => 7,
                    'icon' => 'camera',
                    'is_bawaan' => true,
                    'is_aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode' => 'lainnya',
                    'label' => '8. Berkas Tambahan / Surat Pengantar',
                    'deskripsi' => 'Surat pengantar ke dinas atau dokumen pelengkap kearsipan lainnya',
                    'wajib' => false,
                    'urutan' => 8,
                    'icon' => 'folder',
                    'is_bawaan' => true,
                    'is_aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ];

            DB::table('bosp_kategori')->insert($kategoriBawaan);
        }

        // 2. Tambah Kolom metadata_cover pada bosp_bundel_tahunan jika belum ada
        if (Schema::hasTable('bosp_bundel_tahunan') && ! Schema::hasColumn('bosp_bundel_tahunan', 'metadata_cover')) {
            Schema::table('bosp_bundel_tahunan', function (Blueprint $table) {
                $table->json('metadata_cover')->nullable()->after('status_kelengkapan');
            });
        }
    }

    /**
     * Kembalikan perubahan migrasi.
     */
    public function down(): void
    {
        if (Schema::hasTable('bosp_bundel_tahunan') && Schema::hasColumn('bosp_bundel_tahunan', 'metadata_cover')) {
            Schema::table('bosp_bundel_tahunan', function (Blueprint $table) {
                $table->dropColumn('metadata_cover');
            });
        }

        Schema::dropIfExists('bosp_kategori');
    }
};

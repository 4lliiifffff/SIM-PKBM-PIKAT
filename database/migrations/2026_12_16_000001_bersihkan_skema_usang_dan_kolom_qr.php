<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bersihkan skema basis data usang (Paket 3) sekaligus pastikan sinkronisasi penuh
     * kolom produksi (tagihan semester, mitigasi kelebihan/refund, dokumen akreditasi, & 6 peran resmi)
     * agar `php artisan migrate:fresh` dan pengujian `RefreshDatabase` 100% identik dengan produksi.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        // 1. Hapus SQL Views kompatibilitas lama yang merujuk nama tabel legacy
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('DROP VIEW IF EXISTS `dokumen_peserta_didik`');
            DB::statement('DROP VIEW IF EXISTS `peserta_didik`');
        }

        // 2. Hapus kolom token_qr dari tabel kartu_pelajar_digital (Zero QR Code Enforcement)
        if (Schema::hasTable('kartu_pelajar_digital') && Schema::hasColumn('kartu_pelajar_digital', 'token_qr')) {
            try {
                Schema::table('kartu_pelajar_digital', function (Blueprint $table) {
                    $table->dropUnique('kartu_pelajar_digital_token_qr_unique');
                });
            } catch (\Throwable) {
                // Indeks mungkin sudah tidak ada pada lingkungan tertentu
            }

            Schema::table('kartu_pelajar_digital', function (Blueprint $table) {
                $table->dropColumn('token_qr');
            });
        }

        // 3. Hapus tabel kosong generasi lama secara berurutan (anak sebelum induk agar FK aman)
        $tabelUsang = [
            'bosp_transaksi',
            'bosp_rkas',
            'bosp_lpj',
            'bosp_arsip_tahunan',
            'bosp_berkas_legalitas',
            'buku_kas',
            'laporan_keuangan',
            'penilaian_akreditasi_asesor',
        ];

        foreach ($tabelUsang as $tabel) {
            if (! Schema::hasTable($tabel)) {
                continue;
            }

            // Pengaman mutlak: hanya hapus apabila tabel benar-benar kosong (0 baris)
            if (DB::table($tabel)->count() === 0) {
                Schema::dropIfExists($tabel);
            }
        }

        // 4. Sinkronisasi idempoten skema Tagihan Semester, Alokasi FIFO, Penangguhan Murid, & Mitigasi Refund
        if (Schema::hasTable('tagihan_paket_tahunan')) {
            Schema::table('tagihan_paket_tahunan', function (Blueprint $table) {
                if (! Schema::hasColumn('tagihan_paket_tahunan', 'tipe_paket')) {
                    $table->string('tipe_paket', 20)->default('tahunan');
                }
                if (! Schema::hasColumn('tagihan_paket_tahunan', 'semester')) {
                    $table->string('semester', 15)->nullable();
                }
                if (! Schema::hasColumn('tagihan_paket_tahunan', 'jumlah_bulan')) {
                    $table->unsignedTinyInteger('jumlah_bulan')->default(6);
                }
                if (! Schema::hasColumn('tagihan_paket_tahunan', 'nominal_per_bulan')) {
                    $table->decimal('nominal_per_bulan', 15, 2)->nullable();
                }
                if (! Schema::hasColumn('tagihan_paket_tahunan', 'entitas_tujuan_id')) {
                    $table->unsignedBigInteger('entitas_tujuan_id')->nullable();
                }
                if (! Schema::hasColumn('tagihan_paket_tahunan', 'tanggal_mulai_semester')) {
                    $table->date('tanggal_mulai_semester')->nullable();
                }
                if (! Schema::hasColumn('tagihan_paket_tahunan', 'tanggal_akhir_semester')) {
                    $table->date('tanggal_akhir_semester')->nullable();
                }
                if (! Schema::hasColumn('tagihan_paket_tahunan', 'riwayat_pemicu_id')) {
                    $table->unsignedBigInteger('riwayat_pemicu_id')->nullable();
                    $table->index('riwayat_pemicu_id', 'idx_paket_riwayat_pemicu');
                }
            });
        }

        if (Schema::hasTable('tagihan_pembayaran')) {
            Schema::table('tagihan_pembayaran', function (Blueprint $table) {
                if (! Schema::hasColumn('tagihan_pembayaran', 'riwayat_pemicu_id')) {
                    $table->unsignedBigInteger('riwayat_pemicu_id')->nullable();
                    $table->index('riwayat_pemicu_id', 'idx_tagihan_riwayat_pemicu');
                }
            });
        }

        if (Schema::hasTable('tagihan_riwayat_pembayaran')) {
            Schema::table('tagihan_riwayat_pembayaran', function (Blueprint $table) {
                if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'paket_tahunan_id')) {
                    $table->unsignedBigInteger('paket_tahunan_id')->nullable();
                    $table->index('paket_tahunan_id', 'idx_riwayat_paket_tahunan');
                }
                if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'nominal_diajukan')) {
                    $table->decimal('nominal_diajukan', 15, 2)->nullable();
                }
                if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'is_lintas_bulan')) {
                    $table->boolean('is_lintas_bulan')->default(false);
                }
                if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'mode_kelebihan')) {
                    $table->string('mode_kelebihan', 30)->nullable();
                }
                if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'nominal_kelebihan_refund')) {
                    $table->decimal('nominal_kelebihan_refund', 15, 2)->default(0);
                }
                if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'status_refund')) {
                    $table->string('status_refund', 25)->nullable();
                    $table->index('status_refund', 'idx_riwayat_status_refund');
                }
                if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'refund_pada')) {
                    $table->timestamp('refund_pada')->nullable();
                }
                if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'refund_oleh')) {
                    $table->unsignedBigInteger('refund_oleh')->nullable();
                }
                if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'refund_transaksi_kas_id')) {
                    $table->unsignedBigInteger('refund_transaksi_kas_id')->nullable();
                }
                if (! Schema::hasColumn('tagihan_riwayat_pembayaran', 'refund_catatan')) {
                    $table->string('refund_catatan', 500)->nullable();
                }
            });
        }

        if (! Schema::hasTable('tagihan_alokasi_pembayaran')) {
            Schema::create('tagihan_alokasi_pembayaran', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('riwayat_pembayaran_id');
                $table->unsignedBigInteger('tagihan_pembayaran_id');
                $table->decimal('nominal_dialokasikan', 15, 2);
                $table->string('jenis_alokasi', 30)->default('bulan_berjalan');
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
        }

        if (Schema::hasTable('murid')) {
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
        }

        // 5. Sinkronisasi idempoten kolom berkas bukti fisik akreditasi
        foreach (['inventaris_peralatan', 'ruangan', 'kalender_pendidikan', 'desa_binaan'] as $tblDok) {
            if (Schema::hasTable($tblDok) && ! Schema::hasColumn($tblDok, 'dokumen_url')) {
                Schema::table($tblDok, function (Blueprint $table) {
                    $table->string('dokumen_url', 255)->nullable();
                });
            }
        }
        if (Schema::hasTable('program_pendidikan') && ! Schema::hasColumn('program_pendidikan', 'dokumen_skl_url')) {
            Schema::table('program_pendidikan', function (Blueprint $table) {
                $table->string('dokumen_skl_url', 255)->nullable();
            });
        }

        // 6. Pastikan kolom peran pada tabel pengguna mengizinkan 6 peran resmi (termasuk asesor)
        if (Schema::hasTable('pengguna')) {
            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('admin', 'kepala_sekolah', 'asesor', 'tutor', 'murid', 'orang_tua') NOT NULL DEFAULT 'murid'");
            } elseif ($driver === 'sqlite') {
                Schema::table('pengguna', function (Blueprint $table) {
                    $table->string('peran', 30)->default('murid')->change();
                });
            }
        }
    }

    /**
     * Rollback minimal untuk menjaga keterbalikan kolom nullable jika diperlukan.
     */
    public function down(): void
    {
        if (Schema::hasTable('kartu_pelajar_digital') && ! Schema::hasColumn('kartu_pelajar_digital', 'token_qr')) {
            Schema::table('kartu_pelajar_digital', function (Blueprint $table) {
                $table->string('token_qr', 120)->nullable()->after('nomor_kartu');
            });
        }
    }
};

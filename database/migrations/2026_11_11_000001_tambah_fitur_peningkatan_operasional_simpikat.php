<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. REC-07: Kolom Pengesahan Eksekutif Kepala Sekolah pada Rapor Akademik
        if (Schema::hasTable('rapor_akademik')) {
            Schema::table('rapor_akademik', function (Blueprint $table) {
                if (! Schema::hasColumn('rapor_akademik', 'status_pengesahan_kepsek')) {
                    $table->string('status_pengesahan_kepsek', 30)->default('menunggu')->after('tanggal_terbit');
                }
                if (! Schema::hasColumn('rapor_akademik', 'disahkan_kepsek_oleh')) {
                    $table->unsignedBigInteger('disahkan_kepsek_oleh')->nullable()->after('status_pengesahan_kepsek');
                }
                if (! Schema::hasColumn('rapor_akademik', 'disahkan_kepsek_pada')) {
                    $table->timestamp('disahkan_kepsek_pada')->nullable()->after('disahkan_kepsek_oleh');
                }
                if (! Schema::hasColumn('rapor_akademik', 'catatan_kepsek')) {
                    $table->text('catatan_kepsek')->nullable()->after('disahkan_kepsek_pada');
                }
            });
        }

        // 2. REC-07: Kolom Pengesahan Eksekutif Kepala Sekolah pada Bundel LPJ BOSP Tahunan
        if (Schema::hasTable('bosp_bundel_tahunan')) {
            Schema::table('bosp_bundel_tahunan', function (Blueprint $table) {
                if (! Schema::hasColumn('bosp_bundel_tahunan', 'status_pengesahan_kepsek')) {
                    $table->string('status_pengesahan_kepsek', 30)->default('menunggu')->after('status_kelengkapan');
                }
                if (! Schema::hasColumn('bosp_bundel_tahunan', 'disahkan_kepsek_oleh')) {
                    $table->unsignedBigInteger('disahkan_kepsek_oleh')->nullable()->after('status_pengesahan_kepsek');
                }
                if (! Schema::hasColumn('bosp_bundel_tahunan', 'disahkan_kepsek_pada')) {
                    $table->timestamp('disahkan_kepsek_pada')->nullable()->after('disahkan_kepsek_oleh');
                }
                if (! Schema::hasColumn('bosp_bundel_tahunan', 'catatan_kepsek')) {
                    $table->text('catatan_kepsek')->nullable()->after('disahkan_kepsek_pada');
                }
            });
        }

        // 3. REC-09: Tabel Tiket Permintaan Reset Kata Sandi Terkelola
        if (! Schema::hasTable('permintaan_reset_kata_sandi')) {
            Schema::create('permintaan_reset_kata_sandi', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pengguna_id')->nullable()->index();
                $table->string('identitas_input', 150);
                $table->string('nama_pemohon', 150)->nullable();
                $table->string('peran_pemohon', 50)->nullable();
                $table->string('nomor_wa', 50)->nullable();
                $table->text('keterangan')->nullable();
                $table->string('status', 30)->default('menunggu')->index(); // menunggu, diselesaikan, ditolak
                $table->unsignedBigInteger('diproses_oleh')->nullable();
                $table->timestamp('diproses_pada')->nullable();
                $table->text('catatan_admin')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }

        // 4. REC-10: Pelacak Pengiriman Pengingat WhatsApp pada Tagihan Pembayaran
        if (Schema::hasTable('tagihan_pembayaran')) {
            Schema::table('tagihan_pembayaran', function (Blueprint $table) {
                if (! Schema::hasColumn('tagihan_pembayaran', 'terakhir_diingatkan_wa_pada')) {
                    $table->timestamp('terakhir_diingatkan_wa_pada')->nullable();
                }
                if (! Schema::hasColumn('tagihan_pembayaran', 'jumlah_pengingat_wa')) {
                    $table->unsignedInteger('jumlah_pengingat_wa')->default(0);
                }
                if (! Schema::hasColumn('tagihan_pembayaran', 'diingatkan_wa_oleh')) {
                    $table->unsignedBigInteger('diingatkan_wa_oleh')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('permintaan_reset_kata_sandi')) {
            Schema::dropIfExists('permintaan_reset_kata_sandi');
        }
    }
};

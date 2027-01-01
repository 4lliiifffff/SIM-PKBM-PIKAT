<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Kantong Sumber Dana Keuangan (Kas Kecil, Kas Besar, Bank BNI, Bank BJB, dll.)
        if (! Schema::hasTable('keuangan_kantong_kas')) {
            Schema::create('keuangan_kantong_kas', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 50)->unique();
                $table->string('nama', 120);
                $table->string('kelompok', 30)->default('kas_kecil'); // kas_kecil | kas_besar | bank
                $table->string('nama_bank', 100)->nullable();
                $table->string('nomor_rekening', 80)->nullable();
                $table->string('atas_nama', 150)->nullable();
                $table->foreignId('akun_keuangan_id')->nullable()->constrained('akun_keuangan')->nullOnDelete();
                $table->decimal('saldo_awal', 15, 2)->default(0);
                $table->string('deskripsi', 255)->nullable();
                $table->boolean('is_default')->default(false);
                $table->boolean('is_aktif')->default(true);
                $table->integer('urutan')->default(0);
                $table->timestamps();

                $table->index(['kelompok', 'is_aktif'], 'idx_kantong_kas_kelompok_aktif');
            });
        }

        // 2. Kolom Sumber Dana & Mutasi Internal pada Transaksi Kas Harian
        if (Schema::hasTable('keuangan_transaksi_kas')) {
            Schema::table('keuangan_transaksi_kas', function (Blueprint $table) {
                if (! Schema::hasColumn('keuangan_transaksi_kas', 'kantong_kas_id')) {
                    $table->foreignId('kantong_kas_id')
                        ->nullable()
                        ->after('jenis')
                        ->constrained('keuangan_kantong_kas')
                        ->nullOnDelete();
                }
                if (! Schema::hasColumn('keuangan_transaksi_kas', 'nama_kantong_kas')) {
                    $table->string('nama_kantong_kas', 120)->nullable()->after('kantong_kas_id');
                }
                if (! Schema::hasColumn('keuangan_transaksi_kas', 'jenis_mutasi')) {
                    $table->string('jenis_mutasi', 30)->default('operasional')->after('nama_kantong_kas');
                }
                if (! Schema::hasColumn('keuangan_transaksi_kas', 'pasangan_transaksi_id')) {
                    $table->unsignedBigInteger('pasangan_transaksi_id')->nullable()->after('jenis_mutasi');
                }
            });
        }

        // 3. Tautan Rekening Entitas Tagihan -> Kantong Sumber Dana Kas
        if (Schema::hasTable('tagihan_entitas_tujuan') && ! Schema::hasColumn('tagihan_entitas_tujuan', 'kantong_kas_id')) {
            Schema::table('tagihan_entitas_tujuan', function (Blueprint $table) {
                $table->foreignId('kantong_kas_id')
                    ->nullable()
                    ->after('masuk_kas_sekolah')
                    ->constrained('keuangan_kantong_kas')
                    ->nullOnDelete();
            });
        }

        // 4. Skema Angsuran pada Paket Tagihan & Persentase pada Pos Tagihan
        if (Schema::hasTable('tagihan_paket_tahunan') && ! Schema::hasColumn('tagihan_paket_tahunan', 'skema_angsuran')) {
            Schema::table('tagihan_paket_tahunan', function (Blueprint $table) {
                $table->string('skema_angsuran', 30)->nullable()->after('tipe_paket');
            });
        }

        if (Schema::hasTable('tagihan_pembayaran') && ! Schema::hasColumn('tagihan_pembayaran', 'persentase_angsuran')) {
            Schema::table('tagihan_pembayaran', function (Blueprint $table) {
                $table->decimal('persentase_angsuran', 5, 2)->nullable()->after('nomor_urut');
            });
        }

        // 5. Pastikan Akun COA 1100 (Kas Besar) tersedia & inisialisasi 4 kantong sumber dana default
        $now = now();
        $akun1100Id = null;
        $akun1101Id = null;
        $akun1102Id = null;
        $akun1103Id = null;

        if (Schema::hasTable('akun_keuangan')) {
            $akun1100Id = DB::table('akun_keuangan')->where('kode_akun', '1100')->value('id');
            if (! $akun1100Id) {
                $akun1100Id = DB::table('akun_keuangan')->insertGetId([
                    'kode_akun' => '1100',
                    'nama_akun' => 'Kas Besar Lembaga (Tunai)',
                    'kategori' => 'aset',
                    'saldo_normal' => 'debit',
                    'saldo_awal' => 0,
                    'is_system_core' => true,
                    'deskripsi' => 'Simpanan kas tunai utama / brankas lembaga PKBM Pintar Berbakat',
                    'is_aktif' => true,
                    'urutan' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $akun1101Id = DB::table('akun_keuangan')->where('kode_akun', '1101')->value('id');
            $akun1102Id = DB::table('akun_keuangan')->where('kode_akun', '1102')->value('id');
            $akun1103Id = DB::table('akun_keuangan')->where('kode_akun', '1103')->value('id');
        }

        $defaults = [
            [
                'kode' => 'kas_kecil',
                'nama' => 'Cash - Kas Kecil',
                'kelompok' => 'kas_kecil',
                'nama_bank' => null,
                'nomor_rekening' => null,
                'atas_nama' => 'Bendahara PKBM Pintar Berbakat',
                'akun_keuangan_id' => $akun1101Id,
                'saldo_awal' => 0,
                'deskripsi' => 'Kas tunai operasional harian (petty cash) untuk belanja rutin dan penerimaan tunai kecil.',
                'is_default' => true,
                'is_aktif' => true,
                'urutan' => 1,
            ],
            [
                'kode' => 'kas_besar',
                'nama' => 'Cash - Kas Besar',
                'kelompok' => 'kas_besar',
                'nama_bank' => null,
                'nomor_rekening' => null,
                'atas_nama' => 'PKBM Pintar Berbakat',
                'akun_keuangan_id' => $akun1100Id,
                'saldo_awal' => 0,
                'deskripsi' => 'Simpanan kas tunai besar / brankas lembaga sebelum disetor ke bank atau dialokasikan.',
                'is_default' => false,
                'is_aktif' => true,
                'urutan' => 2,
            ],
            [
                'kode' => 'bank_bni',
                'nama' => 'Bank BNI Operasional',
                'kelompok' => 'bank',
                'nama_bank' => 'Bank BNI',
                'nomor_rekening' => '8402584026',
                'atas_nama' => 'PKBM Pintar Berbakat',
                'akun_keuangan_id' => $akun1102Id,
                'saldo_awal' => 0,
                'deskripsi' => 'Rekening Bank BNI operasional sekolah untuk penerimaan SPP, tagihan semester, dan belanja operasional.',
                'is_default' => false,
                'is_aktif' => true,
                'urutan' => 3,
            ],
            [
                'kode' => 'bank_bjb',
                'nama' => 'Bank BJB (Dana BOSP)',
                'kelompok' => 'bank',
                'nama_bank' => 'Bank BJB',
                'nomor_rekening' => '8402584027',
                'atas_nama' => 'PKBM Pintar Berbakat',
                'akun_keuangan_id' => $akun1103Id,
                'saldo_awal' => 0,
                'deskripsi' => 'Rekening Bank BJB penyaluran dana BOSP Kesetaraan dan pengeluaran operasional terkait.',
                'is_default' => false,
                'is_aktif' => true,
                'urutan' => 4,
            ],
        ];

        $kantongIds = [];
        foreach ($defaults as $item) {
            $ada = DB::table('keuangan_kantong_kas')->where('kode', $item['kode'])->first();
            if ($ada) {
                $kantongIds[$item['kode']] = (int) $ada->id;
            } else {
                $item['created_at'] = $now;
                $item['updated_at'] = $now;
                $kantongIds[$item['kode']] = (int) DB::table('keuangan_kantong_kas')->insertGetId($item);
            }
        }

        // 6. Tautkan entitas tagihan eksisting (BNI -> bank_bni, BJB -> bank_bjb)
        if (Schema::hasTable('tagihan_entitas_tujuan') && Schema::hasColumn('tagihan_entitas_tujuan', 'kantong_kas_id')) {
            if (! empty($kantongIds['bank_bni'])) {
                DB::table('tagihan_entitas_tujuan')
                    ->whereNull('kantong_kas_id')
                    ->where('nama_bank', 'like', '%BNI%')
                    ->update(['kantong_kas_id' => $kantongIds['bank_bni']]);
            }
            if (! empty($kantongIds['bank_bjb'])) {
                DB::table('tagihan_entitas_tujuan')
                    ->whereNull('kantong_kas_id')
                    ->where('nama_bank', 'like', '%BJB%')
                    ->update(['kantong_kas_id' => $kantongIds['bank_bjb']]);
            }
        }

        // 7. Backfill transaksi kas eksisting ke kantong default (Cash - Kas Kecil)
        if (Schema::hasTable('keuangan_transaksi_kas') && ! empty($kantongIds['kas_kecil'])) {
            DB::table('keuangan_transaksi_kas')
                ->whereNull('kantong_kas_id')
                ->update([
                    'kantong_kas_id' => $kantongIds['kas_kecil'],
                    'nama_kantong_kas' => 'Cash - Kas Kecil',
                ]);
        }

        // 8. Migrasi aman paket 6-bulan eksisting: ubah tipe_paket 'semester' (6 bulan) -> 'spp'
        if (Schema::hasTable('tagihan_paket_tahunan') && Schema::hasColumn('tagihan_paket_tahunan', 'tipe_paket')) {
            DB::table('tagihan_paket_tahunan')
                ->where('tipe_paket', 'semester')
                ->where('jumlah_bulan', '>', 3)
                ->update([
                    'tipe_paket' => 'spp',
                    'skema_angsuran' => 'rata_6_bulan',
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tagihan_pembayaran') && Schema::hasColumn('tagihan_pembayaran', 'persentase_angsuran')) {
            Schema::table('tagihan_pembayaran', function (Blueprint $table) {
                $table->dropColumn('persentase_angsuran');
            });
        }

        if (Schema::hasTable('tagihan_paket_tahunan') && Schema::hasColumn('tagihan_paket_tahunan', 'skema_angsuran')) {
            Schema::table('tagihan_paket_tahunan', function (Blueprint $table) {
                $table->dropColumn('skema_angsuran');
            });
        }

        if (Schema::hasTable('tagihan_entitas_tujuan') && Schema::hasColumn('tagihan_entitas_tujuan', 'kantong_kas_id')) {
            Schema::table('tagihan_entitas_tujuan', function (Blueprint $table) {
                $table->dropConstrainedForeignId('kantong_kas_id');
            });
        }

        if (Schema::hasTable('keuangan_transaksi_kas')) {
            Schema::table('keuangan_transaksi_kas', function (Blueprint $table) {
                if (Schema::hasColumn('keuangan_transaksi_kas', 'kantong_kas_id')) {
                    $table->dropConstrainedForeignId('kantong_kas_id');
                }
                foreach (['nama_kantong_kas', 'jenis_mutasi', 'pasangan_transaksi_id'] as $col) {
                    if (Schema::hasColumn('keuangan_transaksi_kas', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        Schema::dropIfExists('keuangan_kantong_kas');
    }
};

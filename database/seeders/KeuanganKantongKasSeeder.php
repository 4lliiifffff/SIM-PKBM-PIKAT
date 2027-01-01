<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AkunKeuangan;
use App\Models\KeuanganKantongKas;
use App\Models\TagihanEntitasTujuan;
use Illuminate\Database\Seeder;

class KeuanganKantongKasSeeder extends Seeder
{
    public function run(): void
    {
        $akun1100 = AkunKeuangan::firstOrCreate(
            ['kode_akun' => '1100'],
            [
                'nama_akun' => 'Kas Besar Lembaga (Tunai)',
                'kategori' => 'aset',
                'saldo_normal' => 'debit',
                'saldo_awal' => 0,
                'is_system_core' => true,
                'deskripsi' => 'Simpanan kas tunai besar / brankas lembaga PKBM Pintar Berbakat',
                'is_aktif' => true,
                'urutan' => 0,
            ]
        );
        $akun1101 = AkunKeuangan::where('kode_akun', '1101')->first();
        $akun1102 = AkunKeuangan::where('kode_akun', '1102')->first();
        $akun1103 = AkunKeuangan::where('kode_akun', '1103')->first();

        $daftar = [
            [
                'kode' => 'kas_kecil',
                'nama' => 'Cash - Kas Kecil',
                'kelompok' => KeuanganKantongKas::KELOMPOK_KAS_KECIL,
                'nama_bank' => null,
                'nomor_rekening' => null,
                'atas_nama' => 'Bendahara PKBM Pintar Berbakat',
                'akun_keuangan_id' => $akun1101?->id,
                'saldo_awal' => 0,
                'deskripsi' => 'Kas tunai operasional harian (petty cash) untuk belanja rutin dan penerimaan tunai kecil.',
                'is_default' => true,
                'is_aktif' => true,
                'urutan' => 1,
            ],
            [
                'kode' => 'kas_besar',
                'nama' => 'Cash - Kas Besar',
                'kelompok' => KeuanganKantongKas::KELOMPOK_KAS_BESAR,
                'nama_bank' => null,
                'nomor_rekening' => null,
                'atas_nama' => 'PKBM Pintar Berbakat',
                'akun_keuangan_id' => $akun1100->id,
                'saldo_awal' => 0,
                'deskripsi' => 'Simpanan kas tunai besar / brankas lembaga sebelum disetor ke bank atau dialokasikan.',
                'is_default' => false,
                'is_aktif' => true,
                'urutan' => 2,
            ],
            [
                'kode' => 'bank_bni',
                'nama' => 'Bank BNI Operasional',
                'kelompok' => KeuanganKantongKas::KELOMPOK_BANK,
                'nama_bank' => 'Bank BNI',
                'nomor_rekening' => '8402584026',
                'atas_nama' => 'PKBM Pintar Berbakat',
                'akun_keuangan_id' => $akun1102?->id,
                'saldo_awal' => 0,
                'deskripsi' => 'Rekening Bank BNI operasional sekolah untuk penerimaan SPP, tagihan semester, dan belanja operasional.',
                'is_default' => false,
                'is_aktif' => true,
                'urutan' => 3,
            ],
            [
                'kode' => 'bank_bjb',
                'nama' => 'Bank BJB (Dana BOSP)',
                'kelompok' => KeuanganKantongKas::KELOMPOK_BANK,
                'nama_bank' => 'Bank BJB',
                'nomor_rekening' => '8402584027',
                'atas_nama' => 'PKBM Pintar Berbakat',
                'akun_keuangan_id' => $akun1103?->id,
                'saldo_awal' => 0,
                'deskripsi' => 'Rekening Bank BJB penyaluran dana BOSP Kesetaraan dan pengeluaran operasional terkait.',
                'is_default' => false,
                'is_aktif' => true,
                'urutan' => 4,
            ],
        ];

        $map = [];
        foreach ($daftar as $item) {
            $k = KeuanganKantongKas::updateOrCreate(['kode' => $item['kode']], $item);
            $map[$item['kode']] = $k;
        }

        TagihanEntitasTujuan::whereNull('kantong_kas_id')
            ->where('nama_bank', 'like', '%BNI%')
            ->update(['kantong_kas_id' => $map['bank_bni']->id]);

        TagihanEntitasTujuan::whereNull('kantong_kas_id')
            ->where('nama_bank', 'like', '%BJB%')
            ->update(['kantong_kas_id' => $map['bank_bjb']->id]);
    }
}

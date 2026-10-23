<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TagihanEntitasTujuan;
use Illuminate\Database\Seeder;

class TagihanEntitasTujuanSeeder extends Seeder
{
    /**
     * Jalankan seeder entitas tujuan dan rekening resmi PKBM Pintar Berbakat.
     */
    public function run(): void
    {
        $entitas = [
            [
                'kode'                 => 'sekolah',
                'nama_entitas'         => 'PKBM Pintar Berbakat (Operasional Sekolah)',
                'nama_bank'            => 'Bank BNI',
                'nomor_rekening'       => '8402584026',
                'atas_nama'            => 'PKBM Pintar Berbakat',
                'instruksi_pembayaran' => 'Rekening resmi untuk pembayaran SPP bulanan, modul ajar, asesmen, dan operasional PKBM.',
                'masuk_kas_sekolah'    => true,
                'is_aktif'             => true,
                'urutan'               => 1,
            ],
            [
                'kode'                 => 'yayasan',
                'nama_entitas'         => 'Yayasan (Mitra Sauyunan)',
                'nama_bank'            => 'Bank Mandiri',
                'nomor_rekening'       => '1300025509103',
                'atas_nama'            => 'Mitra Sauyunan',
                'instruksi_pembayaran' => 'Rekening resmi untuk pembayaran biaya semester ganjil, semester genap, uang pangkal, dan infaq sarana yayasan.',
                'masuk_kas_sekolah'    => false,
                'is_aktif'             => true,
                'urutan'               => 2,
            ],
        ];

        foreach ($entitas as $item) {
            TagihanEntitasTujuan::updateOrCreate(
                ['kode' => $item['kode']],
                $item
            );
        }
    }
}

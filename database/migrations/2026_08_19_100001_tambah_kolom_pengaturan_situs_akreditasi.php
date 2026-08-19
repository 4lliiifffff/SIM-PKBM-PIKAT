<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Butir 36 & 38: Inisialisasi kunci setting ke tabel pengaturan_situs (Key-Value)
        $pengaturan = [
            [
                'kunci' => 'tujuan_lembaga',
                'nilai' => 'Mewujudkan layanan pendidikan nonformal yang inklusif, adaptif, dan berorientasi pada kemandirian peserta didik.',
                'grup'  => 'profil',
                'label' => 'Tujuan Lembaga (Butir 36)',
                'tipe'  => 'textarea',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'renstra_ringkasan',
                'nilai' => 'Rencana Strategis 5 Tahunan PKBM Pintar Berbakat mencakup peningkatan mutu PTK, digitalisasi pembelajaran, dan perluasan kemitraan.',
                'grup'  => 'profil',
                'label' => 'Ringkasan Rencana Strategis (Butir 38)',
                'tipe'  => 'textarea',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'renstra_dokumen_url',
                'nilai' => null,
                'grup'  => 'profil',
                'label' => 'Dokumen Renstra 5 Tahun (Butir 38)',
                'tipe'  => 'url',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($pengaturan as $p) {
            DB::table('pengaturan_situs')->updateOrInsert(
                ['kunci' => $p['kunci']],
                $p
            );
        }
    }

    public function down(): void
    {
        DB::table('pengaturan_situs')->whereIn('kunci', [
            'tujuan_lembaga', 'renstra_ringkasan', 'renstra_dokumen_url'
        ])->delete();
    }
};

<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\KartuPelajarDigital;
use App\Models\Murid;

/**
 * Layanan penerbitan dan pembaruan data Kartu Pelajar Digital murid (ID-1 tanpa kode QR).
 */
class LayananKartuPelajar
{
    /**
     * Terbitkan atau perbarui Kartu Pelajar Digital murid.
     */
    public function terbitkanKartu(Murid $murid): KartuPelajarDigital
    {
        $nomorKartu = 'KPD-'.date('Y').'-'.str_pad((string) $murid->id, 5, '0', STR_PAD_LEFT);

        return KartuPelajarDigital::updateOrCreate(
            ['murid_id' => $murid->id],
            [
                'nomor_kartu' => $nomorKartu,
                'tanggal_terbit' => now()->toDateString(),
                'tanggal_kadaluarsa' => now()->addYears(3)->toDateString(),
                'status' => 'aktif',
            ]
        );
    }
}


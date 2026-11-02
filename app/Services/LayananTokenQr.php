<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\KartuPelajarDigital;
use App\Models\Murid;

class LayananTokenQr
{
    /**
     * Terbitkan atau perbarui Kartu Pelajar Digital terintegrasi dengan Token QR.
     */
    public function terbitkanKartu(Murid $murid): KartuPelajarDigital
    {
        $nomorKartu = 'KPD-'.date('Y').'-'.str_pad((string) $murid->id, 5, '0', STR_PAD_LEFT);
        $tokenQr = KartuPelajarDigital::buatTokenQrUnik();

        return KartuPelajarDigital::updateOrCreate(
            ['murid_id' => $murid->id],
            [
                'nomor_kartu' => $nomorKartu,
                'token_qr' => $tokenQr,
                'tanggal_terbit' => now()->toDateString(),
                'tanggal_kadaluarsa' => now()->addYears(3)->toDateString(),
                'status' => 'aktif',
            ]
        );
    }
}

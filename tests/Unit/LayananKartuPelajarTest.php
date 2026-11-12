<?php

namespace Tests\Unit;

use App\Models\KartuPelajarDigital;
use PHPUnit\Framework\TestCase;

class LayananKartuPelajarTest extends TestCase
{
    public function test_generasi_token_menghasilkan_hash_unik_32_karakter(): void
    {
        $token = KartuPelajarDigital::buatTokenUnik();

        $this->assertIsString($token);
        $this->assertEquals(32, strlen($token));
    }

    public function test_model_kartu_pelajar_digital_bersih_dari_atribut_qr(): void
    {
        $kartu = new KartuPelajarDigital();

        $this->assertNotContains('token_qr', $kartu->getFillable());
        $this->assertFalse(method_exists(KartuPelajarDigital::class, 'buatTokenQrUnik'));
    }
}


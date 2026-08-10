<?php

namespace Tests\Unit;

use App\Models\KartuPelajarDigital;
use PHPUnit\Framework\TestCase;

class LayananTokenQrTest extends TestCase
{
    public function test_generasi_token_qr_menghasilkan_hash_unik_32_karakter(): void
    {
        $token = KartuPelajarDigital::buatTokenQrUnik();

        $this->assertIsString($token);
        $this->assertEquals(32, strlen($token));
    }
}

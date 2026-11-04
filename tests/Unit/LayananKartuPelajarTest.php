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
}


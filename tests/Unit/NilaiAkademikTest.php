<?php

namespace Tests\Unit;

use App\Models\NilaiAkademik;
use PHPUnit\Framework\TestCase;

class NilaiAkademikTest extends TestCase
{
    public function test_kalkulasi_predikat_nilai_sesuai_kkm(): void
    {
        $this->assertEquals('A', NilaiAkademik::HitungPredikat(95, 75));
        $this->assertEquals('B', NilaiAkademik::HitungPredikat(80, 75));
        $this->assertEquals('C', NilaiAkademik::HitungPredikat(65, 75));
        $this->assertEquals('D', NilaiAkademik::HitungPredikat(50, 75));
    }
}

<?php

declare(strict_types=1);

namespace App\Actions\Akademik;

use App\Models\NilaiAkademik;
use App\Models\RaporAkademik;

class HitungNilaiRaporAction
{
    public function eksekusi(RaporAkademik $rapor): void
    {
        $rapor->load('nilaiAkademik.mataPelajaran');

        $semuaLulus = true;
        foreach ($rapor->nilaiAkademik as $nilai) {
            $kkm = $nilai->mataPelajaran->kkm ?? 75;
            $predikatP = NilaiAkademik::HitungPredikat($nilai->nilai_pengetahuan, $kkm);
            $predikatK = NilaiAkademik::HitungPredikat($nilai->nilai_keterampilan, $kkm);

            $nilai->update([
                'predikat_pengetahuan' => $predikatP,
                'predikat_keterampilan' => $predikatK,
            ]);

            if ($nilai->nilai_pengetahuan < $kkm || $nilai->nilai_keterampilan < $kkm) {
                $semuaLulus = false;
            }
        }

        $rapor->update([
            'keputusan_akhir' => $semuaLulus ? 'Lulus / Naik Kelas' : 'Perlu Remedial',
            'is_terbit'       => true,
            'tanggal_terbit'  => now()->toDateString(),
        ]);
    }
}

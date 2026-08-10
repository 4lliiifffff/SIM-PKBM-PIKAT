<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PesertaDidik;

class LayananEksporDapodik
{
    /**
     * Hasilkan array data terstruktur berstandar format Dapodik Kemendikbudristek.
     */
    public function hasilkanDataDapodik(): array
    {
        $siswaList = PesertaDidik::with('pengguna')->get();

        $rows = [];
        foreach ($siswaList as $s) {
            $rows[] = [
                'nomor_register'     => $s->nomor_register,
                'nomor_induk'        => $s->nomor_induk ?? '-',
                'nisn'               => $s->nisn ?? '-',
                'nik'                => $s->nik ?? '-',
                'nama_lengkap'       => $s->nama_lengkap,
                'jenis_kelamin'      => $s->jenis_kelamin,
                'tempat_lahir'       => $s->tempat_lahir,
                'tanggal_lahir'      => $s->tanggal_lahir->format('Y-m-d'),
                'agama'              => $s->agama,
                'nama_ibu_kandung'   => $s->nama_ibu ?? '-',
                'program_pendidikan' => $s->program_pendidikan,
                'tingkat_kelas'      => $s->tingkat_kelas,
                'status_siswa'       => $s->status_siswa,
            ];
        }

        return $rows;
    }
}

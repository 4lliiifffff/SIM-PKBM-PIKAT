<?php

declare(strict_types=1);

namespace App\Actions\PMB;

use App\Models\LogAudit;
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TerimaPmbKeBukuIndukAction
{
    public function eksekusi(PendaftaranPmb $pmb): PesertaDidik
    {
        $nomorRegister = PesertaDidik::buatNomorRegisterAbadi();

        // Buat akun pengguna otomatis
        $username = strtolower(Str::slug($pmb->nama_lengkap)) . rand(10, 99);
        $pengguna = Pengguna::create([
            'nama'          => $pmb->nama_lengkap,
            'nama_pengguna' => $username,
            'email'         => $username . '@simpikat.test',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'peserta_didik',
            'status'        => 'aktif',
        ]);
        $pengguna->assignRole('peserta_didik');

        // Buat data Buku Induk Register Peserta Didik
        $siswa = PesertaDidik::create([
            'pengguna_id'        => $pengguna->id,
            'pendaftaran_pmb_id' => $pmb->id,
            'nomor_register'     => $nomorRegister,
            'nomor_induk'        => 'IND-' . rand(10000, 99999),
            'nisn'               => (string) rand(1000000000, 9999999999),
            'nama_lengkap'       => $pmb->nama_lengkap,
            'jenis_kelamin'      => 'L',
            'tempat_lahir'       => $pmb->daerah_asal ?? 'Indonesia',
            'tanggal_lahir'      => $pmb->tanggal_lahir ?? now()->subYears(16)->toDateString(),
            'nomor_wa'           => $pmb->nomor_wa,
            'email'              => $pengguna->email,
            'alamat_lengkap'     => $pmb->domisili_saat_ini ?? 'Alamat Belum Diisi',
            'daerah_asal'        => $pmb->daerah_asal,
            'apakah_luar_negeri' => $pmb->apakah_luar_negeri,
            'program_pendidikan' => $pmb->tujuan_program,
            'status_siswa'       => 'aktif',
            'is_dikunci'         => true,
            'dikunci_pada'       => now(),
            'wali_id'            => $pmb->pengguna_id,
        ]);

        $pmb->update(['status' => 'diterima']);

        LogAudit::catat(
            tindakan: 'terima_pmb_ke_buku_induk',
            modul: 'buku_induk',
            targetId: $siswa->id,
            baru: $siswa->toArray()
        );

        return $siswa;
    }
}

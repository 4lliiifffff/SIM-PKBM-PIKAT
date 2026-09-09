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

        // 1. Buat akun pengguna Peserta Didik
        $slugNama = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', Str::slug($pmb->nama_lengkap, '')));
        if (empty($slugNama)) {
            $slugNama = 'siswa';
        }
        $usernameSiswa = $slugNama . rand(100, 999);
        $passwordSiswa = 'password123';

        $penggunaSiswa = Pengguna::create([
            'nama'          => $pmb->nama_lengkap,
            'nama_pengguna' => $usernameSiswa,
            'email'         => $usernameSiswa . '@simpikat.test',
            'kata_sandi'    => Hash::make($passwordSiswa),
            'peran'         => 'peserta_didik',
            'status'        => 'aktif',
        ]);
        $penggunaSiswa->assignRole('peserta_didik');

        // 2. Kelola akun Orang Tua / Wali
        $waliId = null;
        $waliInfo = null;

        if ($pmb->pengguna_id) {
            // Orang tua mendaftar saat login di portal orang tua
            $waliId = $pmb->pengguna_id;
            $waliAkun = Pengguna::find($waliId);
            if ($waliAkun) {
                $waliInfo = [
                    'nama'     => $waliAkun->nama,
                    'username' => $waliAkun->nama_pengguna,
                    'tipe'     => 'Akun Orang Tua Sudah Ada (Tertaut)',
                ];
            }
        } elseif ($pmb->kategori_pendaftar === 'orang_tua') {
            // Pendaftar dari form publik berkategori orang tua -> Otomatis buatkan Akun Orang Tua
            $usernameWali = 'wali_' . $slugNama . rand(10, 99);
            $passwordWali = 'password123';

            $penggunaWali = Pengguna::create([
                'nama'          => 'Wali dari ' . $pmb->nama_lengkap,
                'nama_pengguna' => $usernameWali,
                'email'         => $usernameWali . '@simpikat.test',
                'kata_sandi'    => Hash::make($passwordWali),
                'peran'         => 'orang_tua',
                'status'        => 'aktif',
            ]);
            $penggunaWali->assignRole('orang_tua');

            $waliId = $penggunaWali->id;
            $pmb->update(['pengguna_id' => $waliId]);

            $waliInfo = [
                'nama'     => $penggunaWali->nama,
                'username' => $usernameWali,
                'password' => $passwordWali,
                'tipe'     => 'Akun Orang Tua Baru (Otomatis Diterbitkan)',
            ];
        }

        // 3. Buat data Buku Induk Register Peserta Didik
        $siswa = PesertaDidik::create([
            'pengguna_id'        => $penggunaSiswa->id,
            'pendaftaran_pmb_id' => $pmb->id,
            'nomor_register'     => $nomorRegister,
            'nomor_induk'        => 'IND-' . rand(10000, 99999),
            'nisn'               => (string) rand(1000000000, 9999999999),
            'nama_lengkap'       => $pmb->nama_lengkap,
            'jenis_kelamin'      => 'L',
            'tempat_lahir'       => $pmb->daerah_asal ?? 'Indonesia',
            'tanggal_lahir'      => $pmb->tanggal_lahir ?? now()->subYears(16)->toDateString(),
            'nomor_wa'           => $pmb->nomor_wa,
            'nomor_wa_orangtua'  => $pmb->kategori_pendaftar === 'orang_tua' ? $pmb->nomor_wa : null,
            'email'              => $penggunaSiswa->email,
            'alamat_lengkap'     => $pmb->domisili_saat_ini ?? 'Alamat Belum Diisi',
            'daerah_asal'        => $pmb->daerah_asal,
            'apakah_luar_negeri' => $pmb->apakah_luar_negeri,
            'program_pendidikan' => $pmb->tujuan_program,
            'tingkat_kelas'      => str_contains(strtolower($pmb->tujuan_program ?? ''), 'paket c') ? '10' : (str_contains(strtolower($pmb->tujuan_program ?? ''), 'paket b') ? '7' : '1'),
            'status_siswa'       => 'aktif',
            'is_dikunci'         => true,
            'dikunci_pada'       => now(),
            'wali_id'            => $waliId,
        ]);

        // 4. Hubungkan semua dokumen pendukung PMB ke Peserta Didik baru
        \App\Models\DokumenPesertaDidik::where('pendaftaran_pmb_id', $pmb->id)
            ->update(['peserta_didik_id' => $siswa->id]);

        $dokumenPasfoto = \App\Models\DokumenPesertaDidik::where('pendaftaran_pmb_id', $pmb->id)
            ->where('jenis_dokumen', 'pasfoto')
            ->first();

        if ($dokumenPasfoto) {
            $siswa->update(['pasfoto_url' => 'storage/' . $dokumenPasfoto->path_berkas]);
        }

        $pmb->update(['status' => 'diterima']);



        // Simpan flash kredensial untuk ditampilkan ke admin
        session()->flash('kredensial_dibuat', [
            'siswa' => [
                'nama'     => $siswa->nama_lengkap,
                'username' => $usernameSiswa,
                'password' => $passwordSiswa,
            ],
            'wali' => $waliInfo,
        ]);

        LogAudit::catat(
            tindakan: 'terima_pmb_ke_buku_induk',
            modul: 'buku_induk',
            targetId: $siswa->id,
            baru: $siswa->toArray()
        );

        return $siswa;
    }
}

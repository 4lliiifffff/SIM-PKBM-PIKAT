<?php

declare(strict_types=1);

namespace App\Actions\PMB;

use App\Models\DokumenMurid;
use App\Models\LogAudit;
use App\Models\Murid;
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TerimaPmbKeBukuIndukAction
{
    public function eksekusi(PendaftaranPmb $pmb): Murid
    {
        if ($pmb->status === 'diterima') {
            throw new \InvalidArgumentException('Pendaftar ini sudah diterima ke Buku Induk sebelumnya.');
        }

        return DB::transaction(function () use ($pmb) {
            $nomorRegister = Murid::buatNomorRegisterAbadi();

            // 1. Buat akun pengguna Murid
            $slugNama = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', Str::slug($pmb->nama_lengkap, '')));
            if (empty($slugNama)) {
                $slugNama = 'murid';
            }
            $usernameMurid = $slugNama.rand(100, 999);
            $passwordMurid = 'password123';

            $penggunaMurid = Pengguna::create([
                'nama' => $pmb->nama_lengkap,
                'nama_pengguna' => $usernameMurid,
                'email' => $usernameMurid.'@simpikat.test',
                'kata_sandi' => Hash::make($passwordMurid),
                'peran' => 'murid',
                'status' => 'aktif',
            ]);
            $penggunaMurid->syncRoles(['murid']);

            // 2. Kelola akun Orang Tua / Wali
            $waliId = null;
            $waliInfo = null;

            if ($pmb->pengguna_id) {
                // Orang tua mendaftar saat login di portal orang tua
                $waliId = $pmb->pengguna_id;
                $waliAkun = Pengguna::find($waliId);
                if ($waliAkun) {
                    $waliInfo = [
                        'nama' => $waliAkun->nama,
                        'username' => $waliAkun->nama_pengguna,
                        'tipe' => 'Akun Orang Tua Sudah Ada (Tertaut)',
                    ];
                }
            } elseif ($pmb->kategori_pendaftar === 'orang_tua') {
                // Pendaftar dari form publik berkategori orang tua -> Otomatis buatkan Akun Orang Tua
                $usernameWali = 'wali_'.$slugNama.rand(10, 99);
                $passwordWali = 'password123';

                $penggunaWali = Pengguna::create([
                    'nama' => 'Wali dari '.$pmb->nama_lengkap,
                    'nama_pengguna' => $usernameWali,
                    'email' => $usernameWali.'@simpikat.test',
                    'kata_sandi' => Hash::make($passwordWali),
                    'peran' => 'orang_tua',
                    'status' => 'aktif',
                ]);
                $penggunaWali->assignRole('orang_tua');

                $waliId = $penggunaWali->id;
                $pmb->update(['pengguna_id' => $waliId]);

                $waliInfo = [
                    'nama' => $penggunaWali->nama,
                    'username' => $usernameWali,
                    'password' => $passwordWali,
                    'tipe' => 'Akun Orang Tua Baru (Otomatis Diterbitkan)',
                ];
            }

            // 3. Buat data Buku Induk Register Murid
            $murid = Murid::create([
                'pengguna_id' => $penggunaMurid->id,
                'pendaftaran_pmb_id' => $pmb->id,
                'nomor_register' => $nomorRegister,
                'nomor_induk' => Murid::buatNomorInduk($pmb->created_at ?? now()),
                'nisn' => (string) rand(1000000000, 9999999999),
                'nama_lengkap' => $pmb->nama_lengkap,
                'jenis_kelamin' => 'L',
                'tempat_lahir' => $pmb->daerah_asal ?? 'Indonesia',
                'tanggal_lahir' => $pmb->tanggal_lahir ?? now()->subYears(16)->toDateString(),
                'nomor_wa' => $pmb->nomor_wa,
                'nomor_wa_orangtua' => $pmb->kategori_pendaftar === 'orang_tua' ? $pmb->nomor_wa : null,
                'email' => $penggunaMurid->email,
                'alamat_lengkap' => $pmb->domisili_saat_ini ?? 'Alamat Belum Diisi',
                'daerah_asal' => $pmb->daerah_asal,
                'apakah_luar_negeri' => (bool) ($pmb->apakah_luar_negeri ?? false),
                'program_pendidikan' => $pmb->tujuan_program,
                'tingkat_kelas' => str_contains(strtolower($pmb->tujuan_program ?? ''), 'paket c') ? '10' : (str_contains(strtolower($pmb->tujuan_program ?? ''), 'paket b') ? '7' : '1'),
                'status_murid' => 'aktif',
                'is_dikunci' => true,
                'dikunci_pada' => now(),
                'wali_id' => $waliId,
            ]);

            // 4. Hubungkan semua dokumen pendukung PMB ke Murid baru
            DokumenMurid::where('pendaftaran_pmb_id', $pmb->id)
                ->update(['murid_id' => $murid->id, 'peserta_didik_id' => $murid->id]);

            $dokumenPasfoto = DokumenMurid::where('pendaftaran_pmb_id', $pmb->id)
                ->where('jenis_dokumen', 'pasfoto')
                ->first();

            if ($dokumenPasfoto) {
                $cleanPasfoto = ltrim(str_replace('storage/', '', (string) $dokumenPasfoto->path_berkas), '/');
                $murid->update(['pasfoto_url' => $cleanPasfoto]);
            }

            $pmb->update(['status' => 'diterima']);

            // Simpan flash kredensial untuk ditampilkan ke admin
            session()->flash('kredensial_dibuat', [
                'murid' => [
                    'nama' => $murid->nama_lengkap,
                    'username' => $usernameMurid,
                    'password' => $passwordMurid,
                ],
                'wali' => $waliInfo,
            ]);

            LogAudit::catat(
                tindakan: 'terima_pmb_ke_buku_induk',
                modul: 'buku_induk',
                targetId: $murid->id,
                baru: $murid->toArray()
            );

            return $murid;
        });
    }
}

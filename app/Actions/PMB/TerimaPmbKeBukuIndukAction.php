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
    /**
     * Menerima pendaftar PMB menjadi data resmi di Buku Induk Register Murid.
     *
     * @param  array{
     *     nama_lengkap?: string|null,
     *     nik?: string|null,
     *     nisn?: string|null,
     *     jenis_kelamin?: string|null,
     *     tempat_lahir?: string|null,
     *     tanggal_lahir?: string|null,
     *     agama?: string|null,
     *     alamat_lengkap?: string|null,
     *     nama_ayah?: string|null,
     *     nama_ibu?: string|null,
     *     nama_wali?: string|null,
     *     buat_akun_wali?: bool|null
     * }  $dataTambahan
     */
    public function eksekusi(PendaftaranPmb $pmb, array $dataTambahan = []): Murid
    {
        if ($pmb->status === 'diterima') {
            throw new \InvalidArgumentException('Pendaftar ini sudah diterima ke Buku Induk sebelumnya.');
        }

        return DB::transaction(function () use ($pmb, $dataTambahan) {
            $nomorRegister = Murid::buatNomorRegisterAbadi();

            $namaLengkap = trim((string) ($dataTambahan['nama_lengkap'] ?? '')) ?: $pmb->nama_lengkap;
            $nik = preg_replace('/\D/', '', (string) ($dataTambahan['nik'] ?? $pmb->nik ?? '')) ?: null;
            $nisn = preg_replace('/\D/', '', (string) ($dataTambahan['nisn'] ?? $pmb->nisn ?? '')) ?: null;
            $jenisKelaminInput = strtoupper(trim((string) ($dataTambahan['jenis_kelamin'] ?? $pmb->jenis_kelamin ?? '')));
            $jenisKelamin = in_array($jenisKelaminInput, ['L', 'P'], true) ? $jenisKelaminInput : 'L';
            $tempatLahir = trim((string) ($dataTambahan['tempat_lahir'] ?? $pmb->tempat_lahir ?? ''))
                ?: (trim((string) ($pmb->daerah_asal ?? '')) ?: 'Indonesia');
            $tanggalLahir = trim((string) ($dataTambahan['tanggal_lahir'] ?? ''))
                ?: ($pmb->tanggal_lahir ? $pmb->tanggal_lahir->format('Y-m-d') : now()->subYears(16)->toDateString());
            $agama = trim((string) ($dataTambahan['agama'] ?? '')) ?: 'Islam';
            $alamatLengkap = trim((string) ($dataTambahan['alamat_lengkap'] ?? ''))
                ?: (trim((string) ($pmb->domisili_saat_ini ?? '')) ?: 'Alamat Belum Diisi');
            $namaAyah = trim((string) ($dataTambahan['nama_ayah'] ?? $pmb->nama_ayah ?? '')) ?: null;
            $namaIbu = trim((string) ($dataTambahan['nama_ibu'] ?? $pmb->nama_ibu ?? '')) ?: null;
            $namaWali = trim((string) ($dataTambahan['nama_wali'] ?? $pmb->nama_wali ?? '')) ?: null;

            // 1. Buat akun pengguna Murid
            $slugNama = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', Str::slug($namaLengkap, '')));
            if (empty($slugNama)) {
                $slugNama = 'murid';
            }
            $usernameMurid = $slugNama.rand(100, 999);
            $passwordMurid = 'password123';

            $penggunaMurid = Pengguna::create([
                'nama' => $namaLengkap,
                'nama_pengguna' => $usernameMurid,
                'email' => $usernameMurid.'@simpikat.test',
                'kata_sandi' => Hash::make($passwordMurid),
                'peran' => 'murid',
                'status' => 'aktif',
            ]);
            $penggunaMurid->syncRoles(['murid']);

            // 2. Kelola akun Orang Tua / Wali (opsional untuk pendaftar dewasa / mandiri)
            $waliId = null;
            $waliInfo = null;
            $perluBuatAkunWali = array_key_exists('buat_akun_wali', $dataTambahan)
                ? (bool) $dataTambahan['buat_akun_wali']
                : ($pmb->kategori_pendaftar === 'orang_tua');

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
            } elseif ($perluBuatAkunWali) {
                // Pendaftar dari form publik berkategori orang tua -> Otomatis buatkan Akun Orang Tua
                $usernameWali = 'wali_'.$slugNama.rand(10, 99);
                $passwordWali = 'password123';

                $penggunaWali = Pengguna::create([
                    'nama' => 'Wali dari '.$namaLengkap,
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

            // 3. Buat data Buku Induk Register Murid (status awal draf agar TU dapat melengkapi Bagian A-L sebelum dikunci)
            $murid = Murid::create([
                'pengguna_id' => $penggunaMurid->id,
                'pendaftaran_pmb_id' => $pmb->id,
                'nomor_register' => $nomorRegister,
                'nomor_induk' => Murid::buatNomorInduk($pmb->created_at ?? now()),
                'nik' => $nik,
                'nisn' => $nisn,
                'nama_lengkap' => $namaLengkap,
                'jenis_kelamin' => $jenisKelamin,
                'tempat_lahir' => $tempatLahir,
                'tanggal_lahir' => $tanggalLahir,
                'agama' => $agama,
                'nomor_wa' => $pmb->nomor_wa,
                'nomor_wa_orangtua' => $perluBuatAkunWali ? $pmb->nomor_wa : null,
                'email' => $penggunaMurid->email,
                'alamat_lengkap' => $alamatLengkap,
                'daerah_asal' => $pmb->daerah_asal,
                'apakah_luar_negeri' => (bool) ($pmb->apakah_luar_negeri ?? false),
                'program_pendidikan' => Murid::normalisasiProgramDasar($pmb->tujuan_program),
                'tingkat_kelas' => str_contains(strtolower($pmb->tujuan_program ?? ''), 'paket c') ? '10' : (str_contains(strtolower($pmb->tujuan_program ?? ''), 'paket b') ? '7' : '1'),
                'nama_ayah' => $namaAyah,
                'nama_ibu' => $namaIbu,
                'nama_wali' => $namaWali,
                'status_murid' => 'aktif',
                'is_dikunci' => false,
                'dikunci_pada' => null,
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

            $pmb->update([
                'nama_lengkap' => $namaLengkap,
                'nik' => $nik,
                'nisn' => $nisn,
                'jenis_kelamin' => $jenisKelamin,
                'tempat_lahir' => $tempatLahir,
                'tanggal_lahir' => $tanggalLahir,
                'nama_ayah' => $namaAyah,
                'nama_ibu' => $namaIbu,
                'nama_wali' => $namaWali,
                'status' => 'diterima',
            ]);

            hapus_cache_badge_admin();

            try {
                if ($waliId) {
                    $waliUser = Pengguna::find($waliId);
                    $waliUser?->notify(new \App\Notifications\NotifikasiSistem(
                        judul: 'Pendaftaran PMB Diterima: ' . $murid->nama_lengkap,
                        pesan: "Calon murid telah resmi diterima di {$murid->program_pendidikan} dengan Nomor Register {$murid->nomor_register}.",
                        tautan: route('orangtua.pendaftaran'),
                        kategori: 'pmb'
                    ));
                }
            } catch (\Throwable) {}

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

<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DokumenMurid;
use App\Models\LogAudit;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Models\NilaiAkademik;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BukuIndukService
{
    /**
     * Simpan data murid baru ke Buku Induk beserta pembuatan akun login Murid & Orang Tua.
     *
     * @return array{murid: Murid, kredensial: array<string, mixed>}
     */
    public function buatMuridBaru(Request $request): array
    {
        return DB::transaction(function () use ($request) {
            $nomorRegister = Murid::buatNomorRegisterAbadi();

            $pengguna = Pengguna::create([
                'nama' => $request->nama_lengkap,
                'nama_pengguna' => $request->nama_pengguna,
                'email' => $request->email,
                'kata_sandi' => Hash::make($request->kata_sandi ?? 'password123'),
                'peran' => 'murid',
                'status' => 'aktif',
            ]);
            $pengguna->syncRoles(['murid']);

            $pasfotoUrl = null;
            if ($request->hasFile('pasfoto')) {
                $service = new LayananKonversiWebp;
                $pasfotoUrl = $service->konversiDanSimpan($request->file('pasfoto'), 'pasfoto');
            }

            $tingkatPengajuan = $request->tingkat_kelas_pengajuan ?: ($request->diterima_di_tingkat ?: $request->tingkat_kelas);
            $statusDapodik = $request->status_konfirmasi_dapodik;

            if ($request->filled('pindahan_dari_sekolah')) {
                if (empty($statusDapodik)) {
                    $statusDapodik = 'belum_dikonfirmasi';
                }
                $tingkatEfektif = $tingkatPengajuan ?: $request->tingkat_kelas;
            } else {
                $statusDapodik = 'bukan_pindahan';
                $tingkatPengajuan = null;
                $tingkatEfektif = $request->tingkat_kelas;
            }

            $murid = Murid::create([
                'pengguna_id' => $pengguna->id,
                'nomor_register' => $nomorRegister,
                'nomor_induk' => $request->filled('nomor_induk') ? $request->nomor_induk : Murid::buatNomorInduk(),
                'nisn' => $request->nisn,
                'nik' => $request->nik,
                'nama_lengkap' => $request->nama_lengkap,
                'nama_panggilan' => $request->nama_panggilan,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'agama' => $request->agama ?? 'Islam',
                'kewarganegaraan' => $request->kewarganegaraan ?? 'WNI',
                'anak_keberapa' => $request->anak_keberapa ? (int) $request->anak_keberapa : null,
                'jumlah_saudara_kandung' => $request->jumlah_saudara_kandung ? (int) $request->jumlah_saudara_kandung : 0,
                'jumlah_saudara_tiri' => $request->jumlah_saudara_tiri ? (int) $request->jumlah_saudara_tiri : 0,
                'jumlah_saudara_angkat' => $request->jumlah_saudara_angkat ? (int) $request->jumlah_saudara_angkat : 0,
                'status_yatim' => $request->status_yatim,
                'bahasa_harian' => $request->bahasa_harian,
                'nomor_wa' => $request->nomor_wa,
                'email' => $request->email,
                'alamat_lengkap' => $request->alamat_lengkap ?? 'Alamat Belum Diisi',
                'tinggal_dengan' => $request->tinggal_dengan,
                'jarak_sekolah' => $request->jarak_sekolah,
                'program_pendidikan' => $request->program_pendidikan,
                'tingkat_kelas' => $tingkatEfektif,
                'tingkat_kelas_pengajuan' => $tingkatPengajuan,
                'status_konfirmasi_dapodik' => $statusDapodik,
                'nomor_surat_pernyataan' => $request->nomor_surat_pernyataan,
                'pindahan_dari_sekolah' => $request->pindahan_dari_sekolah,
                'pindahan_alasan' => $request->pindahan_alasan,
                'diterima_di_tingkat' => $request->diterima_di_tingkat,
                'status_murid' => 'aktif',
                'is_dikunci' => false,
                'pasfoto_url' => $pasfotoUrl,
                'tutor_id' => $request->filled('tutor_id') ? $request->tutor_id : null,
            ]);

            $waliInfo = null;
            if ($request->boolean('buat_akun_wali', true)) {
                $waliResult = $this->buatDanTautkanAkunWali(
                    $murid,
                    $request->nama_wali ?: ($request->nama_ayah ?: null),
                    $request->nama_pengguna,
                    $request->email,
                    $request->kata_sandi_wali ?: 'password123'
                );
                $waliInfo = [
                    'nama' => $waliResult['pengguna']->nama,
                    'username' => $waliResult['pengguna']->nama_pengguna,
                    'password' => $waliResult['password'],
                    'tipe' => 'Akun Orang Tua Diterbitkan Otomatis',
                ];
            } elseif ($request->filled('wali_id')) {
                $murid->update(['wali_id' => $request->wali_id]);
                $waliAkun = Pengguna::find($request->wali_id);
                if ($waliAkun) {
                    $waliInfo = [
                        'nama' => $waliAkun->nama,
                        'username' => $waliAkun->nama_pengguna,
                        'tipe' => 'Tertaut ke Akun Wali Terdaftar',
                    ];
                }
            }

            LogAudit::catat(
                tindakan: 'buat_buku_induk',
                modul: 'buku_induk',
                targetId: $murid->id,
                baru: $murid->toArray()
            );

            $kredensial = [
                'murid' => [
                    'nama' => $murid->nama_lengkap,
                    'username' => $pengguna->nama_pengguna,
                    'password' => $request->kata_sandi ?: 'password123',
                ],
                'wali' => $waliInfo,
            ];

            return [
                'murid' => $murid,
                'kredensial' => $kredensial,
            ];
        });
    }

    /**
     * Perbarui data Buku Induk murid (mendukung pembaruan penuh maupun parsial per bagian A-L).
     */
    public function perbaruiMurid(Request $request, Murid $murid): Murid
    {
        return DB::transaction(function () use ($request, $murid) {
            $dataLama = $murid->toArray();

            $pasfotoUrl = $murid->pasfoto_url;
            if ($request->hasFile('pasfoto')) {
                if ($murid->pasfoto_url && Storage::disk('public')->exists($murid->pasfoto_url)) {
                    Storage::disk('public')->delete($murid->pasfoto_url);
                }
                $service = new LayananKonversiWebp;
                $pasfotoUrl = $service->konversiDanSimpan($request->file('pasfoto'), 'pasfoto');
            }

            $prestasiList = $murid->catatan_prestasi ?? [];
            if ($request->has('prestasi_nama')) {
                $prestasiList = [];
                foreach ((array) $request->prestasi_nama as $idx => $nama) {
                    if (trim((string) $nama) !== '') {
                        $prestasiList[] = [
                            'nama' => $nama,
                            'tahun' => $request->prestasi_tahun[$idx] ?? '',
                            'keterangan' => $request->prestasi_keterangan[$idx] ?? '',
                        ];
                    }
                }
            }

            $programPendidikan = $request->input('program_pendidikan', $murid->program_pendidikan);
            $tingkatKelasInput = $request->input('tingkat_kelas', $murid->tingkat_kelas);
            $pindahanDariSekolah = $request->has('pindahan_dari_sekolah')
                ? $request->input('pindahan_dari_sekolah')
                : $murid->pindahan_dari_sekolah;

            $tingkatPengajuan = $request->input('tingkat_kelas_pengajuan')
                ?: ($request->input('diterima_di_tingkat') ?: ($murid->tingkat_kelas_pengajuan ?: $tingkatKelasInput));
            $statusDapodik = $request->input('status_konfirmasi_dapodik')
                ?: ($murid->status_konfirmasi_dapodik ?: 'belum_dikonfirmasi');

            if (! empty($pindahanDariSekolah)) {
                if ($statusDapodik === 'bukan_pindahan') {
                    $statusDapodik = 'belum_dikonfirmasi';
                }
                if ($statusDapodik === 'belum_dikonfirmasi') {
                    $tingkatEfektif = Murid::getKelasAwalProgram($programPendidikan);
                } else {
                    $tingkatEfektif = $tingkatPengajuan;
                }
            } else {
                $statusDapodik = 'bukan_pindahan';
                $tingkatPengajuan = null;
                $tingkatEfektif = $tingkatKelasInput;
            }

            $atributBaru = [
                'nomor_induk' => $request->input('nomor_induk', $murid->nomor_induk),
                'nisn' => $request->input('nisn', $murid->nisn),
                'nik' => $request->input('nik', $murid->nik),
                'nama_lengkap' => $request->input('nama_lengkap', $murid->nama_lengkap),
                'nama_panggilan' => $request->input('nama_panggilan', $murid->nama_panggilan),
                'jenis_kelamin' => $request->input('jenis_kelamin', $murid->jenis_kelamin),
                'tempat_lahir' => $request->input('tempat_lahir', $murid->tempat_lahir),
                'tanggal_lahir' => $request->input('tanggal_lahir', $murid->tanggal_lahir?->format('Y-m-d')),
                'agama' => $request->input('agama', $murid->agama),
                'kewarganegaraan' => $request->input('kewarganegaraan', $murid->kewarganegaraan),
                'anak_keberapa' => $request->has('anak_keberapa') ? ($request->anak_keberapa ? (int) $request->anak_keberapa : null) : $murid->anak_keberapa,
                'jumlah_saudara_kandung' => $request->has('jumlah_saudara_kandung') ? (int) $request->jumlah_saudara_kandung : $murid->jumlah_saudara_kandung,
                'jumlah_saudara_tiri' => $request->has('jumlah_saudara_tiri') ? (int) $request->jumlah_saudara_tiri : $murid->jumlah_saudara_tiri,
                'jumlah_saudara_angkat' => $request->has('jumlah_saudara_angkat') ? (int) $request->jumlah_saudara_angkat : $murid->jumlah_saudara_angkat,
                'status_yatim' => $request->input('status_yatim', $murid->status_yatim),
                'bahasa_harian' => $request->input('bahasa_harian', $murid->bahasa_harian),
                'nomor_wa' => $request->input('nomor_wa', $murid->nomor_wa),
                'email' => $request->input('email', $murid->email),
                'alamat_lengkap' => $request->input('alamat_lengkap', $murid->alamat_lengkap),
                'tinggal_dengan' => $request->input('tinggal_dengan', $murid->tinggal_dengan),
                'jarak_sekolah' => $request->input('jarak_sekolah', $murid->jarak_sekolah),
                'program_pendidikan' => $programPendidikan,
                'tingkat_kelas' => $tingkatEfektif,
                'tingkat_kelas_pengajuan' => $tingkatPengajuan,
                'status_konfirmasi_dapodik' => $statusDapodik,
                'nomor_surat_pernyataan' => $request->input('nomor_surat_pernyataan', $murid->nomor_surat_pernyataan),
                'nomor_surat_konfirmasi_dapodik' => $request->input('nomor_surat_konfirmasi_dapodik', $murid->nomor_surat_konfirmasi_dapodik),
                'tanggal_konfirmasi_dapodik' => $request->input('tanggal_konfirmasi_dapodik', $murid->tanggal_konfirmasi_dapodik?->format('Y-m-d')),
                'catatan_konfirmasi_dapodik' => $request->input('catatan_konfirmasi_dapodik', $murid->catatan_konfirmasi_dapodik),

                // Kesehatan (Bagian C)
                'golongan_darah' => $request->input('golongan_darah', $murid->golongan_darah),
                'penyakit_diderita' => $request->input('penyakit_diderita', $murid->penyakit_diderita),
                'kelainan_jasmani' => $request->input('kelainan_jasmani', $murid->kelainan_jasmani),
                'tinggi_badan' => $request->has('tinggi_badan') ? ($request->tinggi_badan ? (int) $request->tinggi_badan : null) : $murid->tinggi_badan,
                'berat_badan' => $request->has('berat_badan') ? ($request->berat_badan ? (int) $request->berat_badan : null) : $murid->berat_badan,

                // Pendidikan Sebelumnya (Bagian D)
                'pendidikan_sebelumnya_lulusan' => $request->input('pendidikan_sebelumnya_lulusan', $murid->pendidikan_sebelumnya_lulusan),
                'pendidikan_sebelumnya_tanggal_sttb' => $request->input('pendidikan_sebelumnya_tanggal_sttb', $murid->pendidikan_sebelumnya_tanggal_sttb?->format('Y-m-d')),
                'pendidikan_sebelumnya_nomor_sttb' => $request->input('pendidikan_sebelumnya_nomor_sttb', $murid->pendidikan_sebelumnya_nomor_sttb),
                'pendidikan_sebelumnya_lama_belajar' => $request->input('pendidikan_sebelumnya_lama_belajar', $murid->pendidikan_sebelumnya_lama_belajar),
                'pindahan_dari_sekolah' => $pindahanDariSekolah,
                'pindahan_alasan' => $request->input('pindahan_alasan', $murid->pindahan_alasan),
                'diterima_di_tingkat' => $request->input('diterima_di_tingkat', $murid->diterima_di_tingkat),
                'diterima_di_kelompok' => $request->input('diterima_di_kelompok', $murid->diterima_di_kelompok),
                'diterima_di_jurusan' => $request->input('diterima_di_jurusan', $murid->diterima_di_jurusan),
                'diterima_di_tanggal' => $request->input('diterima_di_tanggal', $murid->diterima_di_tanggal?->format('Y-m-d')),

                // Ayah (Bagian E)
                'nama_ayah' => $request->input('nama_ayah', $murid->nama_ayah),
                'tempat_lahir_ayah' => $request->input('tempat_lahir_ayah', $murid->tempat_lahir_ayah),
                'tanggal_lahir_ayah' => $request->input('tanggal_lahir_ayah', $murid->tanggal_lahir_ayah?->format('Y-m-d')),
                'agama_ayah' => $request->input('agama_ayah', $murid->agama_ayah),
                'kewarganegaraan_ayah' => $request->input('kewarganegaraan_ayah', $murid->kewarganegaraan_ayah),
                'pendidikan_ayah' => $request->input('pendidikan_ayah', $murid->pendidikan_ayah),
                'pekerjaan_ayah' => $request->input('pekerjaan_ayah', $murid->pekerjaan_ayah),
                'penghasilan_ayah' => $request->input('penghasilan_ayah', $murid->penghasilan_ayah),
                'alamat_ayah' => $request->input('alamat_ayah', $murid->alamat_ayah),
                'telepon_ayah' => $request->input('telepon_ayah', $murid->telepon_ayah),
                'status_hidup_ayah' => $request->input('status_hidup_ayah', $murid->status_hidup_ayah),

                // Ibu (Bagian F)
                'nama_ibu' => $request->input('nama_ibu', $murid->nama_ibu),
                'tempat_lahir_ibu' => $request->input('tempat_lahir_ibu', $murid->tempat_lahir_ibu),
                'tanggal_lahir_ibu' => $request->input('tanggal_lahir_ibu', $murid->tanggal_lahir_ibu?->format('Y-m-d')),
                'agama_ibu' => $request->input('agama_ibu', $murid->agama_ibu),
                'kewarganegaraan_ibu' => $request->input('kewarganegaraan_ibu', $murid->kewarganegaraan_ibu),
                'pendidikan_ibu' => $request->input('pendidikan_ibu', $murid->pendidikan_ibu),
                'pekerjaan_ibu' => $request->input('pekerjaan_ibu', $murid->pekerjaan_ibu),
                'penghasilan_ibu' => $request->input('penghasilan_ibu', $murid->penghasilan_ibu),
                'alamat_ibu' => $request->input('alamat_ibu', $murid->alamat_ibu),
                'telepon_ibu' => $request->input('telepon_ibu', $murid->telepon_ibu),
                'status_hidup_ibu' => $request->input('status_hidup_ibu', $murid->status_hidup_ibu),

                // Wali (Bagian G)
                'nama_wali' => $request->input('nama_wali', $murid->nama_wali),
                'tempat_lahir_wali' => $request->input('tempat_lahir_wali', $murid->tempat_lahir_wali),
                'tanggal_lahir_wali' => $request->input('tanggal_lahir_wali', $murid->tanggal_lahir_wali?->format('Y-m-d')),
                'agama_wali' => $request->input('agama_wali', $murid->agama_wali),
                'kewarganegaraan_wali' => $request->input('kewarganegaraan_wali', $murid->kewarganegaraan_wali),
                'pendidikan_wali' => $request->input('pendidikan_wali', $murid->pendidikan_wali),
                'pekerjaan_wali' => $request->input('pekerjaan_wali', $murid->pekerjaan_wali),
                'penghasilan_wali' => $request->input('penghasilan_wali', $murid->penghasilan_wali),
                'alamat_wali' => $request->input('alamat_wali', $murid->alamat_wali),
                'telepon_wali' => $request->input('telepon_wali', $murid->telepon_wali),
                'nomor_wa_orangtua' => $request->input('nomor_wa_orangtua', $murid->nomor_wa_orangtua),
                'wali_id' => $request->has('wali_id') ? ($request->filled('wali_id') ? $request->wali_id : null) : $murid->wali_id,
                'tutor_id' => $request->has('tutor_id') ? ($request->filled('tutor_id') ? $request->tutor_id : null) : $murid->tutor_id,

                // Kegemaran / Hobi (Bagian H)
                'hobi_kesenian' => $request->input('hobi_kesenian', $murid->hobi_kesenian),
                'hobi_olahraga' => $request->input('hobi_olahraga', $murid->hobi_olahraga),
                'hobi_organisasi' => $request->input('hobi_organisasi', $murid->hobi_organisasi),
                'hobi_lainnya' => $request->input('hobi_lainnya', $murid->hobi_lainnya),

                // Perkembangan (Bagian I)
                'perkembangan_beasiswa' => $request->input('perkembangan_beasiswa', $murid->perkembangan_beasiswa),
                'meninggalkan_sekolah_tanggal' => $request->input('meninggalkan_sekolah_tanggal', $murid->meninggalkan_sekolah_tanggal?->format('Y-m-d')),
                'meninggalkan_sekolah_alasan' => $request->input('meninggalkan_sekolah_alasan', $murid->meninggalkan_sekolah_alasan),
                'akhir_pendidikan_tamat' => $request->input('akhir_pendidikan_tamat', $murid->akhir_pendidikan_tamat),
                'akhir_pendidikan_nomor_sttb' => $request->input('akhir_pendidikan_nomor_sttb', $murid->akhir_pendidikan_nomor_sttb),

                // Setelah Selesai Pendidikan (Bagian J)
                'selesai_melanjutkan_di' => $request->input('selesai_melanjutkan_di', $murid->selesai_melanjutkan_di),
                'selesai_bekerja_tanggal' => $request->input('selesai_bekerja_tanggal', $murid->selesai_bekerja_tanggal?->format('Y-m-d')),
                'selesai_bekerja_perusahaan' => $request->input('selesai_bekerja_perusahaan', $murid->selesai_bekerja_perusahaan),
                'selesai_bekerja_penghasilan' => $request->input('selesai_bekerja_penghasilan', $murid->selesai_bekerja_penghasilan),

                // Lain-lain (Bagian L)
                'catatan_prestasi' => $prestasiList,
                'status_murid' => $request->input('status_murid', $murid->status_murid ?? 'aktif'),
                'status_siswa' => $request->input('status_murid', $murid->status_murid ?? 'aktif'),
                'pasfoto_url' => $pasfotoUrl,
                'lain_lain' => $request->input('lain_lain', $murid->lain_lain),
            ];

            $murid->update($atributBaru);

            if ($murid->pengguna) {
                $murid->pengguna->update([
                    'nama' => $murid->nama_lengkap,
                    'email' => $murid->email,
                ]);
            }

            LogAudit::catat(
                tindakan: 'update_buku_induk',
                modul: 'buku_induk',
                targetId: $murid->id,
                lama: $dataLama,
                baru: $murid->fresh()?->toArray()
            );

            return $murid;
        });
    }

    /**
     * Buat dan tautkan akun login Orang Tua / Wali ke murid.
     *
     * @return array{pengguna: Pengguna, password: string}
     */
    public function buatDanTautkanAkunWali(
        Murid $murid,
        ?string $namaWaliInput = null,
        ?string $baseUsername = null,
        ?string $baseEmail = null,
        string $passwordWali = 'password123'
    ): array {
        $cleanSlug = strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', Str::slug($murid->nama_lengkap, '')));
        if (empty($cleanSlug)) {
            $cleanSlug = 'murid';
        }

        $baseUserWali = 'ortu.'.($baseUsername ?: ($murid->pengguna?->nama_pengguna ?: $cleanSlug));
        $usernameWali = $baseUserWali;
        $counter = 1;
        while (Pengguna::where('nama_pengguna', $usernameWali)->exists()) {
            $usernameWali = $baseUserWali.$counter;
            $counter++;
        }

        $emailDasar = $baseEmail ?: ($murid->email ?: ($usernameWali.'@pkbmpikat.com'));
        $emailWali = 'ortu.'.$emailDasar;
        if (Pengguna::where('email', $emailWali)->exists()) {
            $emailWali = 'ortu.'.rand(100, 999).'.'.$emailDasar;
        }

        $namaWali = $namaWaliInput ?: ($murid->nama_wali ?: ($murid->nama_ayah ?: 'Orang Tua dari '.$murid->nama_lengkap));

        $penggunaWali = Pengguna::create([
            'nama' => $namaWali,
            'nama_pengguna' => $usernameWali,
            'email' => $emailWali,
            'kata_sandi' => Hash::make($passwordWali),
            'peran' => 'orang_tua',
            'status' => 'aktif',
        ]);
        $penggunaWali->syncRoles(['orang_tua']);

        $murid->update(['wali_id' => $penggunaWali->id]);

        return [
            'pengguna' => $penggunaWali,
            'password' => $passwordWali,
        ];
    }

    /**
     * Simpan perubahan nilai dan atribut lembar e-Rapor murid.
     */
    public function perbaruiRaporMurid(Request $request, RaporAkademik $rapor): RaporAkademik
    {
        return DB::transaction(function () use ($request, $rapor) {
            $dataLama = $rapor->toArray();

            $inginTerbit = $request->has('is_terbit');
            $statusPengesahan = $rapor->status_pengesahan_kepsek;
            $perluNotifKepsek = false;

            if ($inginTerbit && in_array($statusPengesahan, [null, '', 'draf', 'revisi'], true)) {
                $statusPengesahan = 'menunggu';
                $perluNotifKepsek = true;
            } elseif (! $inginTerbit && $statusPengesahan !== 'disahkan') {
                $statusPengesahan = null;
            }

            $rapor->update([
                'hadir' => (int) $request->hadir,
                'izin' => (int) $request->izin,
                'sakit' => (int) $request->sakit,
                'alpa' => (int) $request->alpa,
                'catatan_wali' => $request->catatan_wali,
                'keputusan_akhir' => $request->keputusan_akhir,
                'kenaikan_keputusan' => $request->kenaikan_keputusan,
                'kenaikan_kelas_tujuan' => $request->kenaikan_kelas_tujuan,
                'kenaikan_tanggal' => $request->kenaikan_tanggal,
                'is_terbit' => $inginTerbit,
                'tanggal_terbit' => $inginTerbit ? ($request->tanggal_terbit ?? now()->toDateString()) : null,
                'status_pengesahan_kepsek' => $statusPengesahan,
            ]);

            if ($perluNotifKepsek) {
                hapus_cache_badge_kepala_sekolah();
                try {
                    $rapor->loadMissing(['murid', 'tahunAjaran']);
                    $daftarKepsek = \App\Models\Pengguna::where('peran', 'kepala_sekolah')
                        ->where('status', 'aktif')
                        ->get();
                    foreach ($daftarKepsek as $kepsek) {
                        $kepsek->notify(new \App\Notifications\NotifikasiSistem(
                            judul: 'e-Rapor Menunggu Pengesahan',
                            pesan: 'e-Rapor atas nama '.($rapor->murid?->nama_lengkap ?? 'Murid').' ('.($rapor->tahunAjaran?->nama ?? 'Semester Aktif').') siap ditinjau dan disahkan.',
                            tautan: route('kepala_sekolah.persetujuan.index', ['tab' => 'rapor']),
                            kategori: 'akademik'
                        ));
                    }
                } catch (\Throwable) {
                }
            }

            if ($request->has('nilai')) {
                foreach ($request->nilai as $mapelId => $item) {
                    $nilaiPengetahuan = (int) ($item['pengetahuan'] ?? 0);
                    $nilaiKeterampilan = (int) ($item['keterampilan'] ?? 0);
                    $sikapDalamMapel = $item['sikap_dalam_mapel'] ?? 'B';
                    $sikapAntarMapel = $item['sikap_antar_mapel'] ?? 'B';
                    $deskripsi = $item['deskripsi_capaian'] ?? '';
                    $tutorId = $item['tutor_id'] ?? null;

                    $mapel = MataPelajaran::find($mapelId);
                    $kkm = $mapel ? $mapel->kkm : 75;

                    $predikatPengetahuan = NilaiAkademik::HitungPredikat($nilaiPengetahuan, $kkm);
                    $predikatKeterampilan = NilaiAkademik::HitungPredikat($nilaiKeterampilan, $kkm);

                    NilaiAkademik::updateOrCreate(
                        [
                            'rapor_akademik_id' => $rapor->id,
                            'mata_pelajaran_id' => (int) $mapelId,
                        ],
                        [
                            'nilai_pengetahuan' => $nilaiPengetahuan,
                            'predikat_pengetahuan' => $predikatPengetahuan,
                            'nilai_keterampilan' => $nilaiKeterampilan,
                            'predikat_keterampilan' => $predikatKeterampilan,
                            'nilai_sikap' => $sikapDalamMapel,
                            'sikap_dalam_mapel' => $sikapDalamMapel,
                            'sikap_antar_mapel' => $sikapAntarMapel,
                            'deskripsi_capaian' => $deskripsi,
                            'tutor_id' => $tutorId ?: null,
                        ]
                    );
                }
            }

            $ekskulList = [];
            if ($request->has('ekskul_nama')) {
                foreach ($request->ekskul_nama as $index => $nama) {
                    if (trim((string) $nama) !== '') {
                        $ekskulList[] = [
                            'nama' => $nama,
                            'nilai' => $request->ekskul_nilai[$index] ?? '',
                            'keterangan' => $request->ekskul_keterangan[$index] ?? '',
                        ];
                    }
                }
            }
            $rapor->ekstrakurikuler = $ekskulList;

            $prestasiList = [];
            if ($request->has('prestasi_nama')) {
                foreach ($request->prestasi_nama as $index => $nama) {
                    if (trim((string) $nama) !== '') {
                        $prestasiList[] = [
                            'nama' => $nama,
                            'nilai' => $request->prestasi_nilai[$index] ?? '',
                            'keterangan' => $request->prestasi_keterangan[$index] ?? '',
                        ];
                    }
                }
            }
            $rapor->prestasi = $prestasiList;

            $rapor->update([
                'akhlak_nilai' => $request->akhlak_nilai,
                'akhlak_keterangan' => $request->akhlak_keterangan,
                'keterampilan_nilai' => $request->keterampilan_nilai,
                'keterampilan_keterangan' => $request->keterampilan_keterangan,
            ]);

            $rapor->save();

            LogAudit::catat(
                tindakan: 'update_rapor_akademik',
                modul: 'akademik',
                targetId: $rapor->id,
                lama: $dataLama,
                baru: $rapor->toArray()
            );

            return $rapor;
        });
    }

    /**
     * Hitung persentase kelengkapan data murid pada Buku Induk Bagian A s.d L.
     *
     * @return array{persentase: int, terisi: int, total_kolom: int, rincian_bagian: array<string, array{nama: string, terisi: int, total: int, persentase: int, lengkap: bool}>}
     */
    public function hitungKelengkapan(Murid $murid): array
    {
        $definisiBagian = [
            'A' => [
                'nama' => 'Data Pribadi',
                'kolom' => ['nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'kewarganegaraan', 'status_yatim', 'alamat_lengkap'],
            ],
            'B' => [
                'nama' => 'Tempat Tinggal',
                'kolom' => ['alamat_lengkap', 'tinggal_dengan'],
            ],
            'C' => [
                'nama' => 'Kondisi Jasmani',
                'kolom' => ['golongan_darah', 'tinggi_badan', 'berat_badan'],
            ],
            'D' => [
                'nama' => 'Pendidikan Sebelumnya',
                'kolom' => ['pendidikan_sebelumnya_lulusan', 'pendidikan_sebelumnya_nomor_sttb'],
            ],
            'E' => [
                'nama' => 'Data Orang Tua (Ayah & Ibu)',
                'kolom' => ['nama_ayah', 'pekerjaan_ayah', 'nama_ibu', 'pekerjaan_ibu'],
            ],
            'F' => [
                'nama' => 'Data Wali Murid',
                'kolom' => ['nama_wali'],
            ],
            'G' => [
                'nama' => 'Bakat, Minat & Hobi',
                'kolom' => ['hobi_kesenian', 'hobi_olahraga', 'hobi_organisasi'],
            ],
            'H' => [
                'nama' => 'Beasiswa & Bantuan',
                'kolom' => ['perkembangan_beasiswa'],
            ],
            'I' => [
                'nama' => 'Meninggalkan Satuan',
                'kolom' => ['meninggalkan_sekolah_alasan'],
            ],
            'J' => [
                'nama' => 'Tamat & Kelulusan',
                'kolom' => ['akhir_pendidikan_tamat'],
            ],
            'K' => [
                'nama' => 'Pasca Lulus / Kerja',
                'kolom' => ['selesai_bekerja_perusahaan'],
            ],
            'L' => [
                'nama' => 'Catatan Prestasi',
                'kolom' => ['catatan_prestasi'],
            ],
        ];

        $totalKolom = 0;
        $totalTerisi = 0;
        $rincianBagian = [];

        foreach ($definisiBagian as $kode => $info) {
            $bagianTerisi = 0;
            $bagianTotal = count($info['kolom']);
            $totalKolom += $bagianTotal;

            foreach ($info['kolom'] as $field) {
                $val = $murid->{$field};
                if (! is_null($val) && $val !== '' && $val !== false) {
                    $bagianTerisi++;
                    $totalTerisi++;
                }
            }

            $bagianPersen = $bagianTotal > 0 ? (int) round(($bagianTerisi / $bagianTotal) * 100) : 0;

            $rincianBagian[$kode] = [
                'nama' => $info['nama'],
                'terisi' => $bagianTerisi,
                'total' => $bagianTotal,
                'persentase' => min(100, $bagianPersen),
                'lengkap' => $bagianTerisi > 0 && $bagianTerisi >= $bagianTotal,
            ];
        }

        $persentase = $totalKolom > 0 ? (int) round(($totalTerisi / $totalKolom) * 100) : 0;

        return [
            'persentase' => min(100, $persentase),
            'terisi' => $totalTerisi,
            'total_kolom' => $totalKolom,
            'rincian_bagian' => $rincianBagian,
        ];
    }
}

<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DokumenMurid;
use App\Models\KartuPelajarDigital;
use App\Models\MataPelajaran;
use App\Models\PemeriksaanBukuInduk;
use App\Models\Pengguna;
use App\Models\Murid;
use App\Models\PresensiPendidik;
use App\Models\ProfilPimpinan;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Services\LayananKartuPelajar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * Seeder Distribusi Akun Terpadu Resmi PKBM Pintar Berbakat ke SIMPIKAT.
 *
 * Mendistribusikan:
 * 1. 10 Akun Pendidik & Tenaga Kependidikan riil (Kepala Sekolah, Admin TU, dan 8 Tutor Pengajar).
 * 2. 12 Rombongan Belajar (Rombel Tingkat 1 s.d. 12) dengan Tutor Wali Rombel.
 * 3. Tepat 70 Murid Riil Resmi:
 *    - 25 Murid Reguler TA 2026/2027 (Paket A: 10 murid, Paket B: 2 murid, Paket C: 13 murid)
 *    - 45 Murid Program Pembelajaran Masyarakat Kecamatan Regol (Paket A: 2 murid, Paket B: 8 murid, Paket C: 35 murid)
 * 4. Akun Login Murid (Role: murid) dan Akun Orang Tua/Wali (Role: orang_tua).
 * 5. Penugasan ke Rapor Akademik dan Penerbitan Kartu Pelajar Digital ber-QR Token.
 * 6. Pembersihan otomatis cascade terhadap akun atau data murid usang di luar 70 murid resmi.
 */
class DistribusiAkunPresensiSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan seluruh peran Spatie terdaftar
        $roles = ['super_admin', 'admin', 'kepala_sekolah', 'tutor', 'murid', 'orang_tua', 'peserta_didik'];
        foreach ($roles as $r) {
            Role::firstOrCreate(['name' => $r, 'guard_name' => 'web']);
        }

        // 2. Tahun Ajaran Aktif
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first() ?? TahunAjaran::firstOrCreate(
            ['kode' => '2025/2026-GANJIL'],
            [
                'nama' => '2025/2026',
                'semester' => 'ganjil',
                'tanggal_mulai' => '2025-07-14',
                'tanggal_selesai' => '2025-12-19',
                'is_aktif' => true,
            ]
        );

        // 3. Distribusi Akun Pendidik & Tenaga Kependidikan
        $karyawanList = [
            [
                'nik' => 'KRY001',
                'nama' => 'Dara Agstiana, M.Pd.',
                'nama_pengguna' => 'dara.agstiana',
                'email' => 'dara.agstiana@pkbmpikat.com',
                'peran' => 'kepala_sekolah',
                'nomor_nuptk' => '4839201948572019',
                'jabatan' => 'Kepala PKBM Pintar Berbakat',
            ],
            [
                'nik' => 'KRY002',
                'nama' => 'Natasya Dwi Putri',
                'nama_pengguna' => 'natasya.putri',
                'email' => 'natasya.putri@pkbmpikat.com',
                'peran' => 'admin',
                'nomor_nuptk' => null,
                'jabatan' => 'Staf Tata Usaha & Administrasi',
            ],
            [
                'nik' => 'TTR001',
                'nama' => 'Sendi Lestari, S.Pd.',
                'nama_pengguna' => 'sendi.lestari',
                'email' => 'sendi.lestari@pkbmpikat.com',
                'peran' => 'tutor',
                'nomor_nuptk' => '3948756281900031',
                'jabatan' => 'Tutor Tetap Bahasa & Literasi',
            ],
            [
                'nik' => 'TTR002',
                'nama' => 'Muhammad Nailul Fathul Wafiq, S.Hub.Int.',
                'nama_pengguna' => 'nailul.wafiq',
                'email' => 'nailul.wafiq@pkbmpikat.com',
                'peran' => 'tutor',
                'nomor_nuptk' => '3948756281900032',
                'jabatan' => 'Tutor PKn & Ilmu Sosial',
            ],
            [
                'nik' => 'TTR003',
                'nama' => 'Wina Karlina, S.Pd.',
                'nama_pengguna' => 'wina.karlina',
                'email' => 'wina.karlina@pkbmpikat.com',
                'peran' => 'tutor',
                'nomor_nuptk' => '3948756281900033',
                'jabatan' => 'Tutor Matematika & Sains',
            ],
            [
                'nik' => 'TTR004',
                'nama' => 'Inka Purnamasari, S.Hum.',
                'nama_pengguna' => 'inka.purnamasari',
                'email' => 'inka.purnamasari@pkbmpikat.com',
                'peran' => 'tutor',
                'nomor_nuptk' => '3948756281900034',
                'jabatan' => 'Tutor Humaniora & Literasi',
            ],
            [
                'nik' => 'TTR005',
                'nama' => 'Lestary Jungjunan Effendy, S.Li.',
                'nama_pengguna' => 'lestary.effendy',
                'email' => 'lestary.effendy@pkbmpikat.com',
                'peran' => 'tutor',
                'nomor_nuptk' => '3948756281900035',
                'jabatan' => 'Tutor Linguistik & Bahasa Inggris',
            ],
            [
                'nik' => 'TTR006',
                'nama' => 'Maura Husnu Salma, S.Sos.',
                'nama_pengguna' => 'maura.salma',
                'email' => 'maura.salma@pkbmpikat.com',
                'peran' => 'tutor',
                'nomor_nuptk' => '3948756281900036',
                'jabatan' => 'Tutor Sosiologi & Pendidikan Karakter',
            ],
            [
                'nik' => 'TTR007',
                'nama' => 'Nova Arzazi, S.Pd.',
                'nama_pengguna' => 'nova.arzazi',
                'email' => 'nova.arzazi@pkbmpikat.com',
                'peran' => 'tutor',
                'nomor_nuptk' => '3948756281900037',
                'jabatan' => 'Tutor Keterampilan & Olahraga',
            ],
            [
                'nik' => 'TTR008',
                'nama' => 'Dani Ramdani, S.Pd.',
                'nama_pengguna' => 'dani.ramdani',
                'email' => 'dani.ramdani@pkbmpikat.com',
                'peran' => 'tutor',
                'nomor_nuptk' => '3948756281900038',
                'jabatan' => 'Tutor Pendamping Khusus / Inklusi',
            ],
        ];

        $tutorMap = [];
        foreach ($karyawanList as $k) {
            $user = Pengguna::updateOrCreate(
                ['nama_pengguna' => $k['nama_pengguna']],
                [
                    'nama' => $k['nama'],
                    'email' => $k['email'],
                    'kata_sandi' => Hash::make('password123'),
                    'peran' => $k['peran'],
                    'status' => 'aktif',
                    'nomor_nuptk' => $k['nomor_nuptk'],
                ]
            );

            $user->syncRoles([$k['peran']]);
            if ($k['peran'] === 'tutor') {
                $tutorMap[$k['nik']] = $user->id;
            }

            // Jika kepala sekolah, perbarui profil pimpinan
            if ($k['peran'] === 'kepala_sekolah') {
                ProfilPimpinan::updateOrCreate(
                    ['id' => 1],
                    [
                        'nama' => $k['nama'],
                        'jabatan' => $k['jabatan'],
                        'pendidikan_terakhir' => 'S2 Magister Pendidikan',
                        'gelar_akademik' => 'M.Pd.',
                        'is_aktif' => true,
                    ]
                );
            }
        }

        // 4. Pastikan 12 Rombel (Tingkat 1 s.d. 12) Tersedia
        $rombelWali = [
            1 => $tutorMap['TTR001'] ?? null, // Sendi
            2 => $tutorMap['TTR005'] ?? null, // Tary
            3 => $tutorMap['TTR005'] ?? null, // Tary
            4 => $tutorMap['TTR004'] ?? null, // Inka
            5 => $tutorMap['TTR003'] ?? null, // Wina
            6 => $tutorMap['TTR003'] ?? null, // Wina
            7 => $tutorMap['TTR006'] ?? null, // Maura
            8 => $tutorMap['TTR006'] ?? null, // Maura
            9 => $tutorMap['TTR006'] ?? null, // Maura
            10 => $tutorMap['TTR002'] ?? null, // Nailul
            11 => $tutorMap['TTR006'] ?? null, // Maura
            12 => $tutorMap['TTR006'] ?? null, // Maura
        ];

        $rombelMap = [];
        for ($t = 1; $t <= 12; $t++) {
            if ($t <= 6) {
                $program = 'Paket A';
                $namaRombel = "Paket A - Kelas {$t} SD";
            } elseif ($t <= 9) {
                $program = 'Paket B';
                $namaRombel = "Paket B - Kelas {$t} SMP";
            } elseif ($t === 10) {
                $program = 'Paket C';
                $namaRombel = 'Paket C - Kelas 10 SMA (Fase E)';
            } else {
                $program = 'Paket C';
                $namaRombel = "Paket C - Kelas {$t} SMA (Fase F)";
            }

            $waliId = $rombelWali[$t] ?? ($tutorMap['TTR001'] ?? null);

            $rombel = Rombel::firstOrCreate(
                ['tingkat' => (string) $t, 'tahun_ajaran_id' => $tahunAjaranAktif->id],
                [
                    'nama_rombel' => $namaRombel,
                    'program' => $program,
                    'tutor_id' => $waliId,
                    'pola_kelas' => 'tutorial',
                ]
            );
            $rombelMap[$t] = $rombel->id;
        }

        // 5. Daftar Tepat 72 Murid Resmi (27 Reguler + 45 Kecamatan Regol)
        $muridList = [
            0 => [
                'no_absen' => 1,
                'nama_murid' => 'Ari Tri Agusta',
                'tingkat' => '1',
                'tutor_id' => 'TTR001',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2019-08-10',
                'is_regol' => false,
            ],
            1 => [
                'no_absen' => 2,
                'nama_murid' => 'Rafardhan Izzatul Ibad Barliant',
                'tingkat' => '2',
                'tutor_id' => 'TTR005',
                'nis' => '25070090',
                'nisn' => '3174248579',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2017-03-07',
                'is_regol' => false,
            ],
            2 => [
                'no_absen' => 3,
                'nama_murid' => 'Reiya Arfan Faizan',
                'tingkat' => '2',
                'tutor_id' => 'TTR005',
                'nis' => '26040106',
                'nisn' => '3183215853',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2018-06-21',
                'is_regol' => false,
            ],
            3 => [
                'no_absen' => 4,
                'nama_murid' => 'Gelvan Purwo Yonanta',
                'tingkat' => '3',
                'tutor_id' => 'TTR005',
                'nis' => '26040107',
                'nisn' => '3180297643',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Magelang',
                'tanggal_lahir' => '2018-07-12',
                'is_regol' => false,
            ],
            4 => [
                'no_absen' => 5,
                'nama_murid' => 'Zefa Aryan Pranata Indra',
                'tingkat' => '3',
                'tutor_id' => 'TTR005',
                'nis' => '25090097',
                'nisn' => '3167270518',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '2016-04-08',
                'is_regol' => false,
            ],
            5 => [
                'no_absen' => 6,
                'nama_murid' => 'Muhammad Rianza Fariz',
                'tingkat' => '4',
                'tutor_id' => 'KRY001',
                'nis' => '23070080',
                'nisn' => '3167684838',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2016-01-07',
                'is_regol' => false,
            ],
            6 => [
                'no_absen' => 7,
                'nama_murid' => 'Ratu Hazel Kevamouza',
                'tingkat' => '4',
                'tutor_id' => 'TTR001',
                'nis' => '26040108',
                'nisn' => '3170169549',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Cikampek',
                'tanggal_lahir' => '2017-01-27',
                'is_regol' => false,
            ],
            7 => [
                'no_absen' => 8,
                'nama_murid' => 'Treivenn Wee',
                'tingkat' => '4',
                'tutor_id' => 'TTR004',
                'nis' => '26010105',
                'nisn' => '3168612555',
                'jenis_kelamin' => 'L',
                'agama' => 'Katolik',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2016-09-03',
                'is_regol' => false,
            ],
            8 => [
                'no_absen' => 9,
                'nama_murid' => 'Violeta Yasmin',
                'tingkat' => '5',
                'tutor_id' => 'TTR003',
                'nis' => '26040109',
                'nisn' => '3141214948',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2014-12-30',
                'is_regol' => false,
            ],
            9 => [
                'no_absen' => 10,
                'nama_murid' => 'Muhammad Gibran Al Mughni',
                'tingkat' => '6',
                'tutor_id' => 'TTR003',
                'nis' => '24070082',
                'nisn' => '3134281675',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2013-10-25',
                'is_regol' => false,
            ],
            10 => [
                'no_absen' => 11,
                'nama_murid' => 'Aqila',
                'tingkat' => '7',
                'tutor_id' => 'TTR001',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2013-05-10',
                'is_regol' => false,
            ],
            11 => [
                'no_absen' => 12,
                'nama_murid' => 'Raeesa Qamra Ramandita',
                'tingkat' => '7',
                'tutor_id' => 'TTR005',
                'nis' => '26010104',
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2011-04-14',
                'is_regol' => false,
            ],
            12 => [
                'no_absen' => 13,
                'nama_murid' => 'Garry',
                'tingkat' => '8',
                'tutor_id' => 'TTR001',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2012-08-15',
                'is_regol' => false,
            ],
            13 => [
                'no_absen' => 14,
                'nama_murid' => 'Audric Sebastian Tiago',
                'tingkat' => '9',
                'tutor_id' => 'KRY001',
                'nis' => '25090096',
                'nisn' => '0113131545',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2011-09-20',
                'is_regol' => false,
            ],
            14 => [
                'no_absen' => 15,
                'nama_murid' => 'Andrean Nur Rauf',
                'tingkat' => '10',
                'tutor_id' => 'TTR002',
                'nis' => null,
                'nisn' => '0095161665',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-05-13',
                'is_regol' => false,
            ],
            15 => [
                'no_absen' => 16,
                'nama_murid' => 'Muhammad Labibul Akmal',
                'tingkat' => '10',
                'tutor_id' => 'TTR002',
                'nis' => '25070092',
                'nisn' => '0095569642',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-12-30',
                'is_regol' => false,
            ],
            16 => [
                'no_absen' => 17,
                'nama_murid' => 'Sandi Agung Pamungkas',
                'tingkat' => '10',
                'tutor_id' => 'TTR002',
                'nis' => null,
                'nisn' => '9987568925',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1998-02-04',
                'is_regol' => false,
            ],
            17 => [
                'no_absen' => 18,
                'nama_murid' => 'Arini Ulvy Khairunnisa',
                'tingkat' => '11',
                'tutor_id' => 'TTR003',
                'nis' => '25080095',
                'nisn' => '0093023125',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-11-12',
                'is_regol' => false,
            ],
            18 => [
                'no_absen' => 19,
                'nama_murid' => 'Najmi Abyakta Wiguna',
                'tingkat' => '11',
                'tutor_id' => 'TTR004',
                'nis' => '26010103',
                'nisn' => '0091949940',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-11-20',
                'is_regol' => false,
            ],
            19 => [
                'no_absen' => 20,
                'nama_murid' => 'Raihan Bestari Putra',
                'tingkat' => '11',
                'tutor_id' => 'TTR002',
                'nis' => '23020061',
                'nisn' => '0079455858',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2007-11-27',
                'is_regol' => false,
            ],
            20 => [
                'no_absen' => 21,
                'nama_murid' => 'Shakira Aurasatriani Muhaimin',
                'tingkat' => '11',
                'tutor_id' => 'TTR005',
                'nis' => '25060089',
                'nisn' => '0107082312',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2010-10-08',
                'is_regol' => false,
            ],
            21 => [
                'no_absen' => 22,
                'nama_murid' => 'Alika Futhri Azkiatunnisa',
                'tingkat' => '12',
                'tutor_id' => 'TTR004',
                'nis' => '25070091',
                'nisn' => '0097796769',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-06-11',
                'is_regol' => false,
            ],
            22 => [
                'no_absen' => 23,
                'nama_murid' => 'Felicia Nuni Morozin',
                'tingkat' => '12',
                'tutor_id' => 'TTR005',
                'nis' => '24070081',
                'nisn' => '3087962498',
                'jenis_kelamin' => 'P',
                'agama' => 'Kristen',
                'tempat_lahir' => 'Rijeka',
                'tanggal_lahir' => '2008-10-01',
                'is_regol' => false,
            ],
            23 => [
                'no_absen' => 24,
                'nama_murid' => 'Melody Saisha Galenina Satyanagh',
                'tingkat' => '12',
                'tutor_id' => 'TTR001',
                'nis' => '24070084',
                'nisn' => '0086828897',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2008-12-02',
                'is_regol' => false,
            ],
            24 => [
                'no_absen' => 25,
                'nama_murid' => 'Muhammad Akasyah Nur Zaidan',
                'tingkat' => '12',
                'tutor_id' => 'TTR004',
                'nis' => '22120059',
                'nisn' => '0074596517',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2007-08-23',
                'is_regol' => false,
            ],
            25 => [
                'no_absen' => 26,
                'nama_murid' => 'Thalyta Nayla Putri Nugraha',
                'tingkat' => '12',
                'tutor_id' => 'TTR004',
                'nis' => '25060088',
                'nisn' => '0085845008',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Mataram',
                'tanggal_lahir' => '2008-08-07',
                'is_regol' => false,
            ],
            26 => [
                'no_absen' => 27,
                'nama_murid' => 'Zahira Fatina Putri Erwina',
                'tingkat' => '12',
                'tutor_id' => 'TTR008',
                'nis' => '24070085',
                'nisn' => '3096843185',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-05-28',
                'is_regol' => false,
            ],
            27 => [
                'no_absen' => 28,
                'nama_murid' => 'Mia Angelina',
                'tingkat' => '6',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2012-04-10',
                'is_regol' => true,
            ],
            28 => [
                'no_absen' => 29,
                'nama_murid' => 'Muhamad Arsyakara',
                'tingkat' => '6',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2012-08-15',
                'is_regol' => true,
            ],
            29 => [
                'no_absen' => 30,
                'nama_murid' => 'Anne Denia Agustina',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-08-20',
                'is_regol' => true,
            ],
            30 => [
                'no_absen' => 31,
                'nama_murid' => 'Faisal Azhar',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-03-11',
                'is_regol' => true,
            ],
            31 => [
                'no_absen' => 32,
                'nama_murid' => 'Fitria Putri Hidayanti',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-05-18',
                'is_regol' => true,
            ],
            32 => [
                'no_absen' => 33,
                'nama_murid' => 'Fitriani Aulianisa',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-07-22',
                'is_regol' => true,
            ],
            33 => [
                'no_absen' => 34,
                'nama_murid' => 'Hendru Gunawan Septian',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-09-09',
                'is_regol' => true,
            ],
            34 => [
                'no_absen' => 35,
                'nama_murid' => 'Maman Sulaeman',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2008-11-05',
                'is_regol' => true,
            ],
            35 => [
                'no_absen' => 36,
                'nama_murid' => 'Meriska Tri Aulia',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-04-12',
                'is_regol' => true,
            ],
            36 => [
                'no_absen' => 37,
                'nama_murid' => 'Patimah',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-06-25',
                'is_regol' => true,
            ],
            37 => [
                'no_absen' => 38,
                'nama_murid' => 'Am Ridwan',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-03-01',
                'is_regol' => true,
            ],
            38 => [
                'no_absen' => 39,
                'nama_murid' => 'Angga Rizki Maulana',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-05-10',
                'is_regol' => true,
            ],
            39 => [
                'no_absen' => 40,
                'nama_murid' => 'Anwar Haryanto',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-07-15',
                'is_regol' => true,
            ],
            40 => [
                'no_absen' => 41,
                'nama_murid' => 'Ardiyansah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-08-20',
                'is_regol' => true,
            ],
            41 => [
                'no_absen' => 42,
                'nama_murid' => 'Ari Kurnia',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-09-12',
                'is_regol' => true,
            ],
            42 => [
                'no_absen' => 43,
                'nama_murid' => 'Asep Ugan Suhara',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2005-12-05',
                'is_regol' => true,
            ],
            43 => [
                'no_absen' => 44,
                'nama_murid' => 'Azidjah Noer Djannah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-02-14',
                'is_regol' => true,
            ],
            44 => [
                'no_absen' => 45,
                'nama_murid' => 'Christina Winata Suryanata',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-04-18',
                'is_regol' => true,
            ],
            45 => [
                'no_absen' => 46,
                'nama_murid' => 'Dhea Putri Rahmawati',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-06-22',
                'is_regol' => true,
            ],
            46 => [
                'no_absen' => 47,
                'nama_murid' => 'Fahriz Febriansyah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-08-30',
                'is_regol' => true,
            ],
            47 => [
                'no_absen' => 48,
                'nama_murid' => 'Felmy Febrian Alpiko',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-10-04',
                'is_regol' => true,
            ],
            48 => [
                'no_absen' => 49,
                'nama_murid' => 'Fizky Bilqist Azzahra',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-11-19',
                'is_regol' => true,
            ],
            49 => [
                'no_absen' => 50,
                'nama_murid' => 'Ghaida Khansa Nabalah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2007-01-25',
                'is_regol' => true,
            ],
            50 => [
                'no_absen' => 51,
                'nama_murid' => 'Halimah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-03-14',
                'is_regol' => true,
            ],
            51 => [
                'no_absen' => 52,
                'nama_murid' => 'Hasanah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-03-14',
                'is_regol' => true,
            ],
            52 => [
                'no_absen' => 53,
                'nama_murid' => 'Indra Nurdiansyah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2005-09-08',
                'is_regol' => true,
            ],
            53 => [
                'no_absen' => 54,
                'nama_murid' => 'Iyus Yusilah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-05-20',
                'is_regol' => true,
            ],
            54 => [
                'no_absen' => 55,
                'nama_murid' => 'Kelvin Hidayat',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-07-29',
                'is_regol' => true,
            ],
            55 => [
                'no_absen' => 56,
                'nama_murid' => 'Lilis Kurniawati',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-11-03',
                'is_regol' => true,
            ],
            56 => [
                'no_absen' => 57,
                'nama_murid' => 'Muhamad Baihaqi Faridz',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-12-12',
                'is_regol' => true,
            ],
            57 => [
                'no_absen' => 58,
                'nama_murid' => 'Nuri Kartini',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-04-21',
                'is_regol' => true,
            ],
            58 => [
                'no_absen' => 59,
                'nama_murid' => 'Raimadhan Ibrahim',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-10-10',
                'is_regol' => true,
            ],
            59 => [
                'no_absen' => 60,
                'nama_murid' => 'Reza Aditya Rachman',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-08-16',
                'is_regol' => true,
            ],
            60 => [
                'no_absen' => 61,
                'nama_murid' => 'Risma Yanti Apriella',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-04-05',
                'is_regol' => true,
            ],
            61 => [
                'no_absen' => 62,
                'nama_murid' => 'Rizki Kustiana',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2005-07-07',
                'is_regol' => true,
            ],
            62 => [
                'no_absen' => 63,
                'nama_murid' => 'Rizki Ruskandi',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2005-09-17',
                'is_regol' => true,
            ],
            63 => [
                'no_absen' => 64,
                'nama_murid' => 'Rizky Ardiansah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-06-06',
                'is_regol' => true,
            ],
            64 => [
                'no_absen' => 65,
                'nama_murid' => 'Rizky Muhammad Ikbar',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-01-21',
                'is_regol' => true,
            ],
            65 => [
                'no_absen' => 66,
                'nama_murid' => 'Salma Nurhaerani',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-05-02',
                'is_regol' => true,
            ],
            66 => [
                'no_absen' => 67,
                'nama_murid' => 'Sri Maryani',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-08-11',
                'is_regol' => true,
            ],
            67 => [
                'no_absen' => 68,
                'nama_murid' => 'Sri Suminarsih',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-09-24',
                'is_regol' => true,
            ],
            68 => [
                'no_absen' => 69,
                'nama_murid' => 'Sumarni',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2005-04-14',
                'is_regol' => true,
            ],
            69 => [
                'no_absen' => 70,
                'nama_murid' => 'Suningsih',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-12-05',
                'is_regol' => true,
            ],
            70 => [
                'no_absen' => 71,
                'nama_murid' => 'Taufan Krisna Rizyansyah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-02-28',
                'is_regol' => true,
            ],
            71 => [
                'no_absen' => 72,
                'nama_murid' => 'Viky Rizkyaldy',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'nis' => null,
                'nisn' => null,
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2006-10-18',
                'is_regol' => true,
            ],
        ];

        $layananKartuPelajar = new LayananKartuPelajar;
        $defaultPasswordHash = Hash::make('password123');

        DB::beginTransaction();
        try {
            Murid::withoutEvents(function () use (
                $muridList,
                $tutorMap,
                $rombelMap,
                $tahunAjaranAktif,
                $layananKartuPelajar,
                $defaultPasswordHash
            ) {
                foreach ($muridList as $index => $item) {
                    $tingkatInt = (int) $item['tingkat'];
                    if ($tingkatInt <= 6) {
                        $program = 'Paket A';
                    } elseif ($tingkatInt <= 9) {
                        $program = 'Paket B';
                    } else {
                        $program = 'Paket C';
                    }

                    $tutorNik = $item['tutor_id'] ?? 'TTR006';
                    $tutorId = $tutorMap[$tutorNik] ?? ($tutorMap['TTR001'] ?? null);

                    $isRegol = ! empty($item['is_regol']);

                    // Standarisasi Akun Murid mengikuti format Seeder Presensi PKBM Pikat
                    $absenPad = str_pad((string) $item['no_absen'], 4, '0', STR_PAD_LEFT);
                    $mrdNik = 'MRD'.$absenPad;
                    $usernameSiswa = $mrdNik;
                    $nisSiswa = ! empty($item['nis']) ? (string) $item['nis'] : $absenPad;

                    // Standarisasi Email Murid: namadepan.nis@pkbmpikat.com
                    $namaDepan = Str::slug(explode(' ', trim($item['nama_murid']))[0] ?? 'murid', '');
                    if (empty($namaDepan)) {
                        $namaDepan = 'murid';
                    }
                    $emailSiswa = strtolower($namaDepan.'.'.$nisSiswa.'@pkbmpikat.com');

                    // Bersihkan akun slug / email format lama jika ada
                    $cleanSlug = Str::slug($item['nama_murid'], '.');
                    if ($cleanSlug !== $usernameSiswa) {
                        Pengguna::whereIn('nama_pengguna', [$cleanSlug, $cleanSlug.'.'.$item['no_absen']])->delete();
                    }

                    // Buat Akun Pengguna Murid Standar Presensi
                    $muridUser = Pengguna::updateOrCreate(
                        ['nama_pengguna' => $usernameSiswa],
                        [
                            'nama' => $item['nama_murid'],
                            'email' => $emailSiswa,
                            'kata_sandi' => $defaultPasswordHash,
                            'peran' => 'murid',
                            'status' => 'aktif',
                        ]
                    );
                    $muridUser->syncRoles(['murid']);

                    // Buat Akun Pengguna Orang Tua
                    $usernameOrtu = 'ortu.'.$usernameSiswa;
                    if ($cleanSlug !== $usernameSiswa) {
                        Pengguna::where('nama_pengguna', 'ortu.'.$cleanSlug)->delete();
                    }
                    $ortuUser = Pengguna::updateOrCreate(
                        ['nama_pengguna' => $usernameOrtu],
                        [
                            'nama' => 'Orang Tua dari '.$item['nama_murid'],
                            'email' => 'ortu.'.$emailSiswa,
                            'kata_sandi' => $defaultPasswordHash,
                            'peran' => 'orang_tua',
                            'status' => 'aktif',
                        ]
                    );
                    $ortuUser->syncRoles(['orang_tua']);

                    $nomorInduk = ! empty($item['nis']) ? (string) $item['nis'] : null;
                    $nikMurid = ! empty($item['nik']) ? (string) $item['nik'] : null;

                    // Cari atau buat data Murid di Buku Induk Abadi
                    $murid = Murid::where('nama_lengkap', $item['nama_murid'])->first();

                    if (! $murid) {
                        $nomorRegister = Murid::buatNomorRegisterAbadi();
                        $murid = new Murid;
                        $murid->nomor_register = $nomorRegister;
                    }

                    $murid->pengguna_id = $muridUser->id;
                    $murid->wali_id = $ortuUser->id;
                    $murid->tutor_id = $tutorId; // Relasi Pengampuan Langsung Tutor
                    $murid->nama_lengkap = $item['nama_murid'];
                    $murid->nama_panggilan = explode(' ', $item['nama_murid'])[0];
                    $murid->jenis_kelamin = $item['jenis_kelamin'] ?? (($index % 2 === 0) ? 'L' : 'P');
                    $murid->tempat_lahir = $item['tempat_lahir'] ?? 'Bandung';
                    $murid->tanggal_lahir = $item['tanggal_lahir'] ?? '2008-05-12';
                    $murid->agama = $item['agama'] ?? 'Islam';
                    $murid->kewarganegaraan = 'WNI';

                    $murid->daerah_asal = $isRegol ? 'Kecamatan Regol, Kota Bandung' : 'Kota Bandung (Reguler)';
                    $murid->alamat_lengkap = $isRegol
                        ? 'Kecamatan Regol, Kota Bandung (Program Pembelajaran Masyarakat)'
                        : 'Jl. Terusan Buah Batu No. '.($item['no_absen'] + 10).', Bandung';

                    $murid->program_pendidikan = $program;
                    $murid->tingkat_kelas = (string) $item['tingkat'];
                    $murid->nomor_induk = $nomorInduk;
                    if (! empty($item['nisn'])) {
                        $murid->nisn = (string) $item['nisn'];
                    }
                    $murid->nik = $nikMurid;
                    $murid->status_murid = 'aktif';
                    $murid->status_siswa = 'aktif';
                    $murid->nama_ayah = 'Ayah dari '.$item['nama_murid'];
                    $murid->nama_ibu = 'Ibu dari '.$item['nama_murid'];
                    $murid->nama_wali = $item['nama_wali'] ?? ('Wali '.$item['nama_murid']);
                    $murid->nomor_wa = $item['no_hp'] ?? ('081234567'.str_pad((string) $item['no_absen'], 3, '0', STR_PAD_LEFT));
                    $murid->nomor_wa_orangtua = '081298765'.str_pad((string) $item['no_absen'], 3, '0', STR_PAD_LEFT);
                    $murid->save();

                    // Hubungkan ke Rapor Akademik di Rombel Tingkat Terkait
                    $rombelId = $rombelMap[$tingkatInt] ?? null;
                    if ($rombelId) {
                        $hadirCount = 14 + ($item['no_absen'] % 3);
                        $izinCount = ($item['no_absen'] % 7 === 0) ? 1 : 0;
                        $sakitCount = ($item['no_absen'] % 11 === 0) ? 1 : 0;

                        RaporAkademik::updateOrCreate(
                            [
                                'peserta_didik_id' => $murid->id,
                                'tahun_ajaran_id' => $tahunAjaranAktif->id,
                            ],
                            [
                                'rombel_id' => $rombelId,
                                'hadir' => $hadirCount,
                                'izin' => $izinCount,
                                'sakit' => $sakitCount,
                                'alpa' => 0,
                                'is_terbit' => false,
                            ]
                        );
                    }

                    // Terbitkan Kartu Pelajar Digital jika belum ada
                    if (! KartuPelajarDigital::where('peserta_didik_id', $murid->id)->exists()) {
                        $layananKartuPelajar->terbitkanKartu($murid);
                    }
                }

                // 6. Sinkronisasi Presensi Kehadiran Pendidik / Tutor Terintegrasi Presensi (Butir 17)
                $defaultMapel = MataPelajaran::first();
                $today = now()->toDateString();
                foreach ($tutorMap as $nik => $userId) {
                    $rombelTutor = Rombel::where('tutor_id', $userId)->first() ?? Rombel::first();
                    if ($rombelTutor && $defaultMapel) {
                        PresensiPendidik::firstOrCreate(
                            [
                                'tutor_id' => $userId,
                                'rombel_id' => $rombelTutor->id,
                                'mata_pelajaran_id' => $defaultMapel->id,
                                'tanggal' => $today,
                            ],
                            [
                                'status' => 'hadir',
                                'keterangan' => 'Kehadiran mengajar dan tutorial terjadwal PKBM Pintar Berbakat.',
                            ]
                        );
                    }
                }

                // 7. Bersihkan Murid & Akun Login di Luar 70 Murid Resmi (Cascade Protection)
                $validNames = array_column($muridList, 'nama_murid');
                $obsoletePeserta = Murid::whereNotIn('nama_lengkap', $validNames)->get();
                foreach ($obsoletePeserta as $op) {
                    DokumenMurid::where('peserta_didik_id', $op->id)->delete();
                    PemeriksaanBukuInduk::where('peserta_didik_id', $op->id)->delete();

                    $raporIds = RaporAkademik::where('peserta_didik_id', $op->id)->pluck('id');
                    if ($raporIds->isNotEmpty()) {
                        DB::table('nilai_akademik')->whereIn('rapor_akademik_id', $raporIds)->delete();
                        RaporAkademik::whereIn('id', $raporIds)->delete();
                    }

                    DB::table('tagihan_paket_tahunan')->where('peserta_didik_id', $op->id)->delete();
                    $tagihanIds = DB::table('tagihan_pembayaran')->where('peserta_didik_id', $op->id)->pluck('id');
                    if ($tagihanIds->isNotEmpty()) {
                        DB::table('tagihan_riwayat_pembayaran')->whereIn('tagihan_pembayaran_id', $tagihanIds)->delete();
                        DB::table('tagihan_pembayaran')->whereIn('id', $tagihanIds)->delete();
                    }

                    KartuPelajarDigital::where('peserta_didik_id', $op->id)->delete();

                    if ($op->pengguna_id) {
                        Pengguna::where('id', $op->pengguna_id)->delete();
                    }
                    if ($op->wali_id) {
                        Pengguna::where('id', $op->wali_id)->delete();
                    }
                    $op->delete();
                }
            });

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}

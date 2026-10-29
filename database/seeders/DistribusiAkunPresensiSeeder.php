<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\KartuPelajarDigital;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\ProfilPimpinan;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Services\LayananTokenQr;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * Seeder Distribusi Akun Terpadu dari Project presensi-pikat-v2 ke SIMPIKAT.
 *
 * Mendistribusikan:
 * 1. 10 Akun Pendidik & Tenaga Kependidikan riil (Kepala Sekolah, Admin TU, dan 8 Tutor Pengajar).
 * 2. 12 Rombongan Belajar (Rombel Tingkat 1 s.d. 12) dengan Tutor Wali Rombel.
 * 3. 92 Peserta Didik riil ke Buku Induk Register Abadi Kemendikbudristek dengan relasi pengampuan langsung tutor_id.
 * 4. Akun Login Peserta Didik (Role: murid) dan Akun Orang Tua/Wali (Role: orang_tua).
 * 5. Penugasan ke Rapor Akademik dan Penerbitan Kartu Pelajar Digital ber-QR Token.
 */
class DistribusiAkunPresensiSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan seluruh peran Spatie terdaftar
        $roles = ['super_admin', 'admin', 'kepala_sekolah', 'asesor', 'tutor', 'murid', 'orang_tua', 'peserta_didik'];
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

        // 5. Data 92 Peserta Didik Riil dari presensi-pikat-v2
        $muridList = [
            0 => [
                'no_absen' => 1,
                'nama_murid' => 'Ari Tri Agusta',
                'tingkat' => '1',
                'tutor_id' => 'TTR001',
                'nis' => null,
                'nisn' => null,
                'is_abk' => false,
            ],
            1 => [
                'no_absen' => 2,
                'nama_murid' => 'Rafardhan Izzatul Ibad Barliant',
                'tingkat' => '2',
                'tutor_id' => 'TTR005',
                'nis' => '25070090',
                'nisn' => '3174248579',
                'is_abk' => false,
            ],
            2 => [
                'no_absen' => 3,
                'nama_murid' => 'Reiya Arfan Faizan',
                'tingkat' => '2',
                'tutor_id' => 'TTR005',
                'nis' => '26040106',
                'nisn' => '3183215853',
                'is_abk' => false,
            ],
            3 => [
                'no_absen' => 4,
                'nama_murid' => 'Gelvan Purwo Yonanta',
                'tingkat' => '3',
                'tutor_id' => 'TTR005',
                'nis' => '26040107',
                'nisn' => '3180297643',
                'is_abk' => false,
            ],
            4 => [
                'no_absen' => 5,
                'nama_murid' => 'Zefa Aryan Pranata Indra',
                'tingkat' => '3',
                'tutor_id' => 'TTR005',
                'nis' => '25090097',
                'nisn' => '3167270518',
                'is_abk' => false,
            ],
            5 => [
                'no_absen' => 6,
                'nama_murid' => 'Muhammad Rianza Fariz',
                'tingkat' => '4',
                'tutor_id' => 'TTR004',
                'nis' => '23070080',
                'nisn' => '3167684838',
                'is_abk' => false,
            ],
            6 => [
                'no_absen' => 7,
                'nama_murid' => 'Ratu Hazel Kevamouza',
                'tingkat' => '4',
                'tutor_id' => 'TTR001',
                'nis' => '26040108',
                'nisn' => '3170169549',
                'is_abk' => false,
            ],
            7 => [
                'no_absen' => 8,
                'nama_murid' => 'Treivenn Wee',
                'tingkat' => '4',
                'tutor_id' => 'TTR004',
                'nis' => '26010105',
                'nisn' => '3168612555',
                'is_abk' => false,
            ],
            8 => [
                'no_absen' => 9,
                'nama_murid' => 'Violeta Yasmin',
                'tingkat' => '5',
                'tutor_id' => 'TTR003',
                'nis' => '26040109',
                'nisn' => '3141214948',
                'is_abk' => false,
            ],
            9 => [
                'no_absen' => 10,
                'nama_murid' => 'Muhammad Gibran Al Mughni',
                'tingkat' => '6',
                'tutor_id' => 'TTR003',
                'nis' => '24070082',
                'nisn' => '3134281675',
                'is_abk' => false,
            ],
            10 => [
                'no_absen' => 11,
                'nama_murid' => 'Raeesa Qamra Ramandita',
                'tingkat' => '8',
                'tutor_id' => 'TTR005',
                'nis' => '26010104',
                'nisn' => null,
                'is_abk' => false,
            ],
            11 => [
                'no_absen' => 12,
                'nama_murid' => 'Audric Sebastian Tiago',
                'tingkat' => '9',
                'tutor_id' => 'TTR001',
                'nis' => '25090096',
                'nisn' => '0113131545',
                'is_abk' => false,
            ],
            12 => [
                'no_absen' => 13,
                'nama_murid' => 'Andrean Nur Rauf',
                'tingkat' => '10',
                'tutor_id' => null,
                'nis' => null,
                'nisn' => '0095161665',
                'is_abk' => false,
            ],
            13 => [
                'no_absen' => 14,
                'nama_murid' => 'Muhammad Labibul Akmal',
                'tingkat' => '10',
                'tutor_id' => 'TTR002',
                'nis' => '25070092',
                'nisn' => '0095569642',
                'is_abk' => false,
            ],
            14 => [
                'no_absen' => 15,
                'nama_murid' => 'Sandi Agung Pamungkas',
                'tingkat' => '10',
                'tutor_id' => null,
                'nis' => null,
                'nisn' => '9987568925',
                'is_abk' => false,
            ],
            15 => [
                'no_absen' => 16,
                'nama_murid' => 'Arini Ulvy Khairunnisa',
                'tingkat' => '11',
                'tutor_id' => 'TTR003',
                'nis' => '25080095',
                'nisn' => '0093023125',
                'is_abk' => false,
            ],
            16 => [
                'no_absen' => 17,
                'nama_murid' => 'Najmi Abyakta Wiguna',
                'tingkat' => '11',
                'tutor_id' => 'TTR004',
                'nis' => '26010103',
                'nisn' => '0091949940',
                'is_abk' => false,
            ],
            17 => [
                'no_absen' => 18,
                'nama_murid' => 'Raihan Bestari Putra',
                'tingkat' => '11',
                'tutor_id' => 'TTR002',
                'nis' => '23020061',
                'nisn' => '0079455858',
                'is_abk' => false,
            ],
            18 => [
                'no_absen' => 19,
                'nama_murid' => 'Shakira Aurasatriani Muhaimin',
                'tingkat' => '11',
                'tutor_id' => 'TTR005',
                'nis' => '25060089',
                'nisn' => '0107082312',
                'is_abk' => false,
            ],
            19 => [
                'no_absen' => 20,
                'nama_murid' => 'Alika Futhri Azkiatunnisa',
                'tingkat' => '12',
                'tutor_id' => 'TTR004',
                'nis' => '25070091',
                'nisn' => '0097796769',
                'is_abk' => false,
            ],
            20 => [
                'no_absen' => 21,
                'nama_murid' => 'Felicia Nuni Morozin',
                'tingkat' => '12',
                'tutor_id' => 'TTR005',
                'nis' => '24070081',
                'nisn' => '3087962498',
                'is_abk' => false,
            ],
            21 => [
                'no_absen' => 22,
                'nama_murid' => 'Melody Saisha Galenina Satyanagh',
                'tingkat' => '12',
                'tutor_id' => 'TTR001',
                'nis' => '24070084',
                'nisn' => '0086828897',
                'is_abk' => false,
            ],
            22 => [
                'no_absen' => 23,
                'nama_murid' => 'Muhammad Akasyah Nur Zaidan',
                'tingkat' => '12',
                'tutor_id' => 'TTR004',
                'nis' => '22120059',
                'nisn' => '0074596517',
                'is_abk' => false,
            ],
            23 => [
                'no_absen' => 24,
                'nama_murid' => 'Thalyta Nayla Putri Nugraha',
                'tingkat' => '12',
                'tutor_id' => 'TTR004',
                'nis' => '25060088',
                'nisn' => '0085845008',
                'is_abk' => false,
            ],
            24 => [
                'no_absen' => 25,
                'nama_murid' => 'Zahira Fatina Putri Erwina',
                'tingkat' => '12',
                'tutor_id' => 'TTR008',
                'nis' => '24070085',
                'nisn' => '3096843185',
                'is_abk' => false,
            ],
            25 => [
                'no_absen' => 26,
                'nama_murid' => 'Yasir Bazaz',
                'tingkat' => '4',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            26 => [
                'no_absen' => 27,
                'nama_murid' => 'Helena Clarisa',
                'tingkat' => '6',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            27 => [
                'no_absen' => 28,
                'nama_murid' => 'Mia Angelina',
                'tingkat' => '6',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            28 => [
                'no_absen' => 29,
                'nama_murid' => 'Mochamad Hafidz Erdiansyah',
                'tingkat' => '6',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            29 => [
                'no_absen' => 30,
                'nama_murid' => 'Muhamad Arsyakara',
                'tingkat' => '6',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            30 => [
                'no_absen' => 31,
                'nama_murid' => 'Christopher',
                'tingkat' => '7',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            31 => [
                'no_absen' => 32,
                'nama_murid' => 'Ferdi Wisnu',
                'tingkat' => '7',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            32 => [
                'no_absen' => 33,
                'nama_murid' => 'Muhamad Bagja Permana',
                'tingkat' => '7',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            33 => [
                'no_absen' => 34,
                'nama_murid' => 'Muhamad Najib Fauzan',
                'tingkat' => '7',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            34 => [
                'no_absen' => 35,
                'nama_murid' => 'Angga Saputra',
                'tingkat' => '8',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            35 => [
                'no_absen' => 36,
                'nama_murid' => 'Enan Jaka Suhara',
                'tingkat' => '8',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            36 => [
                'no_absen' => 37,
                'nama_murid' => 'Ilwa Adam Assyauri',
                'tingkat' => '8',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            37 => [
                'no_absen' => 38,
                'nama_murid' => 'Jeni Melani',
                'tingkat' => '8',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            38 => [
                'no_absen' => 39,
                'nama_murid' => 'Muhamad Fazri',
                'tingkat' => '8',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            39 => [
                'no_absen' => 40,
                'nama_murid' => 'Anne Denia Agustina',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            40 => [
                'no_absen' => 41,
                'nama_murid' => 'Ardli Hidayat',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            41 => [
                'no_absen' => 42,
                'nama_murid' => 'Faisal Azhar',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            42 => [
                'no_absen' => 43,
                'nama_murid' => 'Fitriani Aulianisa',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            43 => [
                'no_absen' => 44,
                'nama_murid' => 'Fitria Putri Hidayanti',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            44 => [
                'no_absen' => 45,
                'nama_murid' => 'Maman Sulaeman',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            45 => [
                'no_absen' => 46,
                'nama_murid' => 'Muhammad Khadafi',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            46 => [
                'no_absen' => 47,
                'nama_murid' => 'Patimah',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            47 => [
                'no_absen' => 48,
                'nama_murid' => 'Rasya Chandra Putra',
                'tingkat' => '9',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            48 => [
                'no_absen' => 49,
                'nama_murid' => 'Ade Mulyani',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            49 => [
                'no_absen' => 50,
                'nama_murid' => 'Aliza Rizki Chrissanti',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            50 => [
                'no_absen' => 51,
                'nama_murid' => 'Anah',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            51 => [
                'no_absen' => 52,
                'nama_murid' => 'Ardhan Syafutra',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            52 => [
                'no_absen' => 53,
                'nama_murid' => 'Hendru Gunawan Septian',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            53 => [
                'no_absen' => 54,
                'nama_murid' => 'Kenny Destiana Nugraha',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            54 => [
                'no_absen' => 55,
                'nama_murid' => 'Keyza Pratama',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            55 => [
                'no_absen' => 56,
                'nama_murid' => 'Mochmad Restu Maulana',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            56 => [
                'no_absen' => 57,
                'nama_murid' => 'Nabila Putri Patarani',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            57 => [
                'no_absen' => 58,
                'nama_murid' => 'Nendi Nurzaman',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            58 => [
                'no_absen' => 59,
                'nama_murid' => 'Ridho Aliansyah',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            59 => [
                'no_absen' => 60,
                'nama_murid' => 'Rizky Ardiansah',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            60 => [
                'no_absen' => 61,
                'nama_murid' => 'Sifa Indra Pratama Putri',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            61 => [
                'no_absen' => 62,
                'nama_murid' => 'Sundafa Ashar Alkatiri',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            62 => [
                'no_absen' => 63,
                'nama_murid' => 'Supriadin',
                'tingkat' => '10',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            63 => [
                'no_absen' => 64,
                'nama_murid' => 'Agung Rizki Nurrahman',
                'tingkat' => '11',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            64 => [
                'no_absen' => 65,
                'nama_murid' => 'Ardhi Annizah',
                'tingkat' => '11',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            65 => [
                'no_absen' => 66,
                'nama_murid' => 'Elsa Oktaviani Ramadhan',
                'tingkat' => '11',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            66 => [
                'no_absen' => 67,
                'nama_murid' => 'Evi Kurniawati',
                'tingkat' => '11',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            67 => [
                'no_absen' => 68,
                'nama_murid' => 'Faqih Sendo Maulana',
                'tingkat' => '11',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            68 => [
                'no_absen' => 69,
                'nama_murid' => 'Muhammad Nur Rizki',
                'tingkat' => '11',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            69 => [
                'no_absen' => 70,
                'nama_murid' => 'Putra Azis Satriani',
                'tingkat' => '11',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            70 => [
                'no_absen' => 71,
                'nama_murid' => 'Syalwa Nur Fithria',
                'tingkat' => '11',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            71 => [
                'no_absen' => 72,
                'nama_murid' => 'Suherlan',
                'tingkat' => '11',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            72 => [
                'no_absen' => 73,
                'nama_murid' => 'Taufik',
                'tingkat' => '11',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            73 => [
                'no_absen' => 74,
                'nama_murid' => 'Am Ridwan',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            74 => [
                'no_absen' => 75,
                'nama_murid' => 'Asep Ugan Suhara',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            75 => [
                'no_absen' => 76,
                'nama_murid' => 'Azidjah Noer Djannah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            76 => [
                'no_absen' => 77,
                'nama_murid' => 'Christina Winata Suryanata',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            77 => [
                'no_absen' => 78,
                'nama_murid' => 'Dhea Putri Rahmawati',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            78 => [
                'no_absen' => 79,
                'nama_murid' => 'Fizky Bilqist Azzahra',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            79 => [
                'no_absen' => 80,
                'nama_murid' => 'Ghaida Khansa Nabalah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            80 => [
                'no_absen' => 81,
                'nama_murid' => 'Halimah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            81 => [
                'no_absen' => 82,
                'nama_murid' => 'Hasanah',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            82 => [
                'no_absen' => 83,
                'nama_murid' => 'Lilis Kurniawati',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            83 => [
                'no_absen' => 84,
                'nama_murid' => 'Mochammad Guntur Merinda S',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            84 => [
                'no_absen' => 85,
                'nama_murid' => 'Nuri Kartini',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            85 => [
                'no_absen' => 86,
                'nama_murid' => 'Risma Yanti Apriella',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            86 => [
                'no_absen' => 87,
                'nama_murid' => 'Riyanti',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            87 => [
                'no_absen' => 88,
                'nama_murid' => 'Rizky Ruskandi',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            88 => [
                'no_absen' => 89,
                'nama_murid' => 'Salma Nurhaerani',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            89 => [
                'no_absen' => 90,
                'nama_murid' => 'Sumarni',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            90 => [
                'no_absen' => 91,
                'nama_murid' => 'Suningsih',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
            91 => [
                'no_absen' => 92,
                'nama_murid' => 'Viky Rizkyaldy',
                'tingkat' => '12',
                'tutor_id' => 'TTR006',
                'is_abk' => false,
            ],
        ];

        $layananQr = new LayananTokenQr;
        $defaultPasswordHash = Hash::make('password123');

        DB::beginTransaction();
        try {
            PesertaDidik::withoutEvents(function () use (
                $muridList,
                $tutorMap,
                $rombelMap,
                $tahunAjaranAktif,
                $layananQr,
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

                    // Buat username bersih untuk siswa
                    $cleanName = Str::slug($item['nama_murid'], '.');
                    if (empty($cleanName)) {
                        $cleanName = 'murid.'.$item['no_absen'];
                    }
                    $usernameSiswa = $cleanName;
                    if (Pengguna::where('nama_pengguna', $usernameSiswa)->where('nama', '!=', $item['nama_murid'])->exists()) {
                        $usernameSiswa .= '.'.$item['no_absen'];
                    }

                    // Buat Akun Pengguna Siswa
                    $siswaUser = Pengguna::updateOrCreate(
                        ['nama_pengguna' => $usernameSiswa],
                        [
                            'nama' => $item['nama_murid'],
                            'email' => $usernameSiswa.'@siswa.simpikat.sch.id',
                            'kata_sandi' => $defaultPasswordHash,
                            'peran' => 'murid',
                            'status' => 'aktif',
                        ]
                    );
                    $siswaUser->syncRoles(['murid']);

                    // Buat Akun Pengguna Orang Tua
                    $usernameOrtu = 'ortu.'.$usernameSiswa;
                    $ortuUser = Pengguna::updateOrCreate(
                        ['nama_pengguna' => $usernameOrtu],
                        [
                            'nama' => 'Orang Tua dari '.$item['nama_murid'],
                            'email' => $usernameOrtu.'@wali.simpikat.sch.id',
                            'kata_sandi' => $defaultPasswordHash,
                            'peran' => 'orang_tua',
                            'status' => 'aktif',
                        ]
                    );
                    $ortuUser->syncRoles(['orang_tua']);

                    // NIK deterministic 16 digit jika belum ada
                    $absenPad = str_pad((string) $item['no_absen'], 4, '0', STR_PAD_LEFT);
                    $nikSimulasi = '3273'.'0101'.'0800'.$absenPad;

                    $nomorInduk = ! empty($item['nis']) ? (string) $item['nis'] : ('PIKAT-'.date('Y').'-'.str_pad((string) $item['no_absen'], 3, '0', STR_PAD_LEFT));

                    // Cari atau buat data Peserta Didik di Buku Induk Abadi
                    $pesertaDidik = PesertaDidik::where('nama_lengkap', $item['nama_murid'])->first();

                    if (! $pesertaDidik) {
                        $nomorRegister = PesertaDidik::buatNomorRegisterAbadi();
                        $pesertaDidik = new PesertaDidik;
                        $pesertaDidik->nomor_register = $nomorRegister;
                    }

                    $pesertaDidik->pengguna_id = $siswaUser->id;
                    $pesertaDidik->wali_id = $ortuUser->id;
                    $pesertaDidik->tutor_id = $tutorId; // Relasi Pengampuan Langsung Tutor
                    $pesertaDidik->nama_lengkap = $item['nama_murid'];
                    $pesertaDidik->nama_panggilan = explode(' ', $item['nama_murid'])[0];
                    $pesertaDidik->jenis_kelamin = ($index % 2 === 0) ? 'L' : 'P';
                    $pesertaDidik->tempat_lahir = 'Bandung';
                    $pesertaDidik->tanggal_lahir = '2008-05-12';
                    $pesertaDidik->agama = 'Islam';
                    $pesertaDidik->kewarganegaraan = 'WNI';
                    $pesertaDidik->alamat_lengkap = 'Jl. Terusan Buah Batu No. '.($item['no_absen'] + 10).', Bandung';
                    $pesertaDidik->daerah_asal = 'Kota Bandung';
                    $pesertaDidik->program_pendidikan = $program;
                    $pesertaDidik->tingkat_kelas = (string) $item['tingkat'];
                    $pesertaDidik->nomor_induk = $nomorInduk;
                    if (! empty($item['nisn'])) {
                        $pesertaDidik->nisn = (string) $item['nisn'];
                    }
                    if (empty($pesertaDidik->nik)) {
                        $pesertaDidik->nik = $nikSimulasi;
                    }
                    $pesertaDidik->status_siswa = 'aktif';
                    $pesertaDidik->nama_ayah = 'Ayah dari '.$item['nama_murid'];
                    $pesertaDidik->nama_ibu = 'Ibu dari '.$item['nama_murid'];
                    $pesertaDidik->nama_wali = $item['nama_wali'] ?? ('Wali '.$item['nama_murid']);
                    $pesertaDidik->nomor_wa = $item['no_hp'] ?? '081234567'.str_pad((string) $item['no_absen'], 3, '0', STR_PAD_LEFT);
                    $pesertaDidik->nomor_wa_orangtua = '081298765'.str_pad((string) $item['no_absen'], 3, '0', STR_PAD_LEFT);
                    $pesertaDidik->save();

                    // Hubungkan ke Rapor Akademik di Rombel Tingkat Terkait
                    $rombelId = $rombelMap[$tingkatInt] ?? null;
                    if ($rombelId) {
                        RaporAkademik::updateOrCreate(
                            [
                                'peserta_didik_id' => $pesertaDidik->id,
                                'tahun_ajaran_id' => $tahunAjaranAktif->id,
                            ],
                            [
                                'rombel_id' => $rombelId,
                                'is_terbit' => false,
                            ]
                        );
                    }

                    // Terbitkan Kartu Pelajar Digital jika belum ada
                    if (! KartuPelajarDigital::where('peserta_didik_id', $pesertaDidik->id)->exists()) {
                        $layananQr->terbitkanKartu($pesertaDidik);
                    }
                }
            });

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}

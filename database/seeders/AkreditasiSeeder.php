<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BahanAjar;
use App\Models\BukuKas;
use App\Models\DesaBinaan;
use App\Models\ForumMasyarakat;
use App\Models\IdentifikasiKebutuhanBelajar;
use App\Models\InventarisPeralatan;
use App\Models\JadwalKegiatan;
use App\Models\KalenderPendidikan;
use App\Models\KeikutsertaanUjianNasional;
use App\Models\KepemilikanGedung;
use App\Models\KurikulumProgram;
use App\Models\LaporanKeuangan;
use App\Models\MataPelajaran;
use App\Models\MitraKerjasama;
use App\Models\MonevInternal;
use App\Models\PengaturanSitus;
use App\Models\Pengguna;
use App\Models\Penghargaan;
use App\Models\ProfilPimpinan;
use App\Models\ProgramPendidikan;
use App\Models\RencanaKerja;
use App\Models\RencanaPembelajaran;
use App\Models\Rombel;
use App\Models\Ruangan;
use App\Models\Silabus;
use App\Models\StrukturOrganisasi;
use App\Models\SumberDana;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class AkreditasiSeeder extends Seeder
{
    public function run(): void
    {
        $ta = TahunAjaran::where('is_aktif', true)->first() ?? TahunAjaran::first();
        $adminUser = Pengguna::where('peran', 'admin')->first() ?? Pengguna::first();
        $tutorUser = Pengguna::where('peran', 'tutor')->first() ?? $adminUser;

        // =========================================================================
        // 1. STANDAR 1: STANDAR KOMPETENSI LULUSAN (SKL) — BUTIR 1–2
        // =========================================================================
        $capaianUmum = [
            'Fase A: Menguasai literasi baca tulis dan dasar numerasi kontekstual',
            'Fase B: Mampu berkomunikasi efektif dan berpikir kritis dalam kehidupan bermasyarakat',
            'Fase C: Memiliki keterampilan vokasional terapan dan kesiapan kerja/kuliah mandiri',
        ];

        $programSkl = [
            'paket_a' => [
                'jenis_program'        => 'kesetaraan',
                'skl'                  => 'Lulusan memiliki kompetensi sikap spiritual dan sosial yang beriman, bertakwa, berakhlak mulia, berilmu, mandiri, kritis, kreatif, dan memiliki pengetahuan faktual serta konseptual dasar setara Sekolah Dasar.',
                'capaian_pembelajaran' => $capaianUmum,
            ],
            'paket_b' => [
                'jenis_program'        => 'kesetaraan',
                'skl'                  => 'Lulusan menguasai pengetahuan faktual, konseptual, dan prosedural dalam ilmu pengetahuan, teknologi, seni, dan budaya serta memiliki keterampilan berpikir kritis, mandiri, dan komunikatif setara SMP.',
                'capaian_pembelajaran' => $capaianUmum,
            ],
            'paket_c' => [
                'jenis_program'        => 'kesetaraan',
                'skl'                  => 'Lulusan berwawasan kebangsaan, memiliki keterampilan abad 21 (kritis, kreatif, kolaboratif, komunikatif), siap bersaing memasuki perguruan tinggi negeri/swasta atau bekerja mandiri sesuai kompetensi vokasional setara SMA/SMK.',
                'capaian_pembelajaran' => $capaianUmum,
            ],
            'vokasi' => [
                'jenis_program'        => 'kursus',
                'skl'                  => 'Peserta kursus menguasai kompetensi terapan bersertifikat industri pada bidang teknologi digital, desain grafis, dan kewirausahaan dengan standar KKNI Level 2-3.',
                'capaian_pembelajaran' => $capaianUmum,
            ],
        ];

        foreach ($programSkl as $kode => $info) {
            ProgramPendidikan::where('kode_program', $kode)->update($info);
        }

        // =========================================================================
        // 2. STANDAR 2: STANDAR ISI — BUTIR 3–9
        // =========================================================================
        $programPaketA = ProgramPendidikan::where('kode_program', 'paket_a')->first();
        $programPaketB = ProgramPendidikan::where('kode_program', 'paket_b')->first();
        $programPaketC = ProgramPendidikan::where('kode_program', 'paket_c')->first();
        $programVokasi = ProgramPendidikan::where('kode_program', 'vokasi')->first();

        // Kurikulum Program (Butir 5-9)
        $kurikulums = [
            [
                'program_pendidikan_id' => $programPaketA?->id,
                'nama_kurikulum'        => 'Kurikulum Merdeka Paket A (Fase A-C)',
                'acuan_regulasi'        => 'Permendikbudristek No. 12 Tahun 2024 tentang Kurikulum PNF',
                'tanggal_revisi'        => '2025-06-20',
                'jam_tatap_muka'        => 720,
                'jam_tutorial'          => 360,
                'jam_mandiri'           => 180,
                'persen_teori'          => 70,
                'persen_praktik'        => 30,
            ],
            [
                'program_pendidikan_id' => $programPaketB?->id,
                'nama_kurikulum'        => 'Kurikulum Merdeka Paket B (Fase D)',
                'acuan_regulasi'        => 'Permendikbudristek No. 12 Tahun 2024 & BSKAP No. 032/H/KR/2024',
                'tanggal_revisi'        => '2025-06-20',
                'jam_tatap_muka'        => 840,
                'jam_tutorial'          => 420,
                'jam_mandiri'           => 210,
                'persen_teori'          => 60,
                'persen_praktik'        => 40,
            ],
            [
                'program_pendidikan_id' => $programPaketC?->id,
                'nama_kurikulum'        => 'Kurikulum Merdeka Paket C (Fase E-F)',
                'acuan_regulasi'        => 'Permendikbudristek No. 12 Tahun 2024 & Standar Kompetensi BAN-PNF',
                'tanggal_revisi'        => '2025-06-20',
                'jam_tatap_muka'        => 960,
                'jam_tutorial'          => 480,
                'jam_mandiri'           => 240,
                'persen_teori'          => 50,
                'persen_praktik'        => 50,
            ],
            [
                'program_pendidikan_id' => $programVokasi?->id,
                'nama_kurikulum'        => 'Kurikulum Berbasis Kompetensi (KBK) Vokasi Digital',
                'acuan_regulasi'        => 'SKKNI No. 321 Tahun 2020 Bidang Desain & IT',
                'tanggal_revisi'        => '2025-06-20',
                'jam_tatap_muka'        => 120,
                'jam_tutorial'          => 60,
                'jam_mandiri'           => 60,
                'persen_teori'          => 30,
                'persen_praktik'        => 70,
            ],
        ];

        foreach ($kurikulums as $k) {
            if ($k['program_pendidikan_id']) {
                KurikulumProgram::updateOrCreate(
                    ['program_pendidikan_id' => $k['program_pendidikan_id']],
                    $k
                );
            }
        }

        // Desa Binaan (Butir 4 & 37)
        DesaBinaan::firstOrCreate(
            ['nama_desa' => 'Desa Sukamaju Mandiri'],
            [
                'nama_desa'              => 'Desa Sukamaju Mandiri',
                'kecamatan'              => 'Kecamatan Gambir',
                'kabupaten'              => 'Jakarta Pusat',
                'provinsi'               => 'DKI Jakarta',
                'keterkaitan_visi_misi'  => 'Mendukung pengentasan buta aksara dan penyediaan akses pendidikan kesetaraan bagi keluarga prasejahtera sesuai visi PKBM yang inklusif.',
                'program_fokus'          => ['Paket A', 'Paket B', 'Keaksaraan Fungsional', 'Pelatihan Sablon & Digital'],
                'is_aktif'               => true,
            ]
        );

        DesaBinaan::firstOrCreate(
            ['nama_desa' => 'Kelurahan Mekar Melati'],
            [
                'nama_desa'              => 'Kelurahan Mekar Melati',
                'kecamatan'              => 'Kecamatan Tanah Abang',
                'kabupaten'              => 'Jakarta Pusat',
                'provinsi'               => 'DKI Jakarta',
                'keterkaitan_visi_misi'  => 'Pemberdayaan ibu rumah tangga dan pemuda putus sekolah dalam pelatihan life skill dan kejar Paket C.',
                'program_fokus'          => ['Paket C', 'Life Skill Menjahit', 'TBM Komunitas'],
                'is_aktif'               => true,
            ]
        );

        // =========================================================================
        // 3. STANDAR 3: STANDAR PROSES — BUTIR 10–20
        // =========================================================================
        if ($ta) {
            // Kalender Pendidikan (Butir 10)
            $tahunIni = (int) date('Y');
            $tahunDepan = $tahunIni + 1;
            
            $agendas = [
                ['nama_kegiatan' => 'Masa Pengenalan Lingkungan Belajar (MPLB)', 'tanggal_mulai' => "{$tahunIni}-07-15", 'tanggal_selesai' => "{$tahunIni}-07-18", 'jenis' => 'kegiatan'],
                ['nama_kegiatan' => 'Pembelajaran Efektif Semester Ganjil',        'tanggal_mulai' => "{$tahunIni}-07-21", 'tanggal_selesai' => "{$tahunIni}-11-28", 'jenis' => 'pembelajaran'],
                ['nama_kegiatan' => 'Asesmen Sumatif Tengah Semester (ASTS)',       'tanggal_mulai' => "{$tahunIni}-09-22", 'tanggal_selesai' => "{$tahunIni}-09-26", 'jenis' => 'ujian'],
                ['nama_kegiatan' => 'Asesmen Sumatif Akhir Semester (ASAS)',        'tanggal_mulai' => "{$tahunIni}-12-01", 'tanggal_selesai' => "{$tahunIni}-12-12", 'jenis' => 'ujian'],
                ['nama_kegiatan' => 'Pembagian Rapor Semester Ganjil',             'tanggal_mulai' => "{$tahunIni}-12-19", 'tanggal_selesai' => "{$tahunIni}-12-20", 'jenis' => 'kegiatan'],
                ['nama_kegiatan' => 'Libur Akhir Semester Ganjil',                 'tanggal_mulai' => "{$tahunIni}-12-22", 'tanggal_selesai' => "{$tahunDepan}-01-03", 'jenis' => 'libur'],
                ['nama_kegiatan' => 'Ujian Pendidikan Kesetaraan (UPK) Paket C',   'tanggal_mulai' => "{$tahunDepan}-03-15", 'tanggal_selesai' => "{$tahunDepan}-03-20", 'jenis' => 'ujian'],
            ];

            foreach ($agendas as $ag) {
                KalenderPendidikan::updateOrCreate(
                    ['nama_kegiatan' => $ag['nama_kegiatan'], 'tahun_ajaran_id' => $ta->id],
                    array_merge($ag, ['tahun_ajaran_id' => $ta->id])
                );
            }
        }

        // Silabus (Butir 11) & RPP (Butir 12, 13, 15)
        $mapels = MataPelajaran::all();
        $rombelC = Rombel::where('nama_rombel', 'like', '%Paket C%')->first() ?? Rombel::first();

        foreach ($mapels as $mp) {
            Silabus::firstOrCreate(
                ['mata_pelajaran_id' => $mp->id],
                [
                    'mata_pelajaran_id' => $mp->id,
                    'judul_silabus'     => 'Silabus ' . $mp->nama . ' Kurikulum Merdeka',
                    'alokasi_waktu'     => 36,
                    'kompetensi_inti'   => 'Mengembangkan pemahaman konseptual dan keterampilan terapan sesuai capaian pembelajaran.',
                    'kompetensi_dasar'  => 'Mampu mengaplikasikan pengetahuan dalam konteks kehidupan sehari-hari dan dunia kerja.',
                ]
            );

            if ($ta) {
                RencanaPembelajaran::updateOrCreate(
                    ['mata_pelajaran_id' => $mp->id, 'tahun_ajaran_id' => $ta->id],
                    [
                        'mata_pelajaran_id'   => $mp->id,
                        'tahun_ajaran_id'     => $ta->id,
                        'tutor_id'            => $tutorUser->id,
                        'rombel_id'           => $rombelC?->id,
                        'judul_rpp'           => 'Modul Ajar / RPP ' . $mp->nama . ' Pertemuan 1-16',
                        'tujuan_pembelajaran' => 'Warga belajar mampu menguasai capaian pembelajaran dengan metode saintifik dan project-based learning.',
                        'metode_pembelajaran' => ['Ceramah Interaktif', 'Diskusi Terbimbing', 'Praktik Terapan', 'Project-Based Learning'],
                        'alokasi_waktu'       => 2,
                    ]
                );
            }
        }

        // Presensi Pendidik & Rapor (Butir 16, 17, 64, 66, 67)
        if ($tutorUser && $rombelC && $mapels->first()) {
            \App\Models\PresensiPendidik::firstOrCreate(
                ['tutor_id' => $tutorUser->id, 'rombel_id' => $rombelC->id, 'mata_pelajaran_id' => $mapels->first()->id, 'tanggal' => date('Y-m-d')],
                [
                    'tutor_id'          => $tutorUser->id,
                    'rombel_id'         => $rombelC->id,
                    'mata_pelajaran_id' => $mapels->first()->id,
                    'tanggal'           => date('Y-m-d'),
                    'status'            => 'hadir',
                    'keterangan'        => 'Melaksanakan pembelajaran tatap muka dan tutorial terstruktur.',
                ]
            );
        }

        $sampleSiswa = \App\Models\PesertaDidik::first();
        if ($sampleSiswa && $ta && $rombelC) {
            $sampleSiswa->update(['status_siswa' => 'lulus']);

            $rapor = \App\Models\RaporAkademik::firstOrCreate(
                ['peserta_didik_id' => $sampleSiswa->id, 'tahun_ajaran_id' => $ta->id],
                [
                    'peserta_didik_id' => $sampleSiswa->id,
                    'tahun_ajaran_id'  => $ta->id,
                    'rombel_id'        => $rombelC->id,
                    'hadir'            => 96,
                    'izin'             => 2,
                    'sakit'            => 2,
                    'alpa'             => 0,
                    'keputusan_akhir'  => 'LULUS',
                    'is_terbit'        => true,
                    'tanggal_terbit'   => date('Y-m-d'),
                    'catatan_wali'     => 'Menunjukkan dedikasi dan prestasi belajar yang sangat baik.',
                ]
            );

            if ($mapels->first() && $tutorUser) {
                \App\Models\NilaiAkademik::firstOrCreate(
                    ['rapor_akademik_id' => $rapor->id, 'mata_pelajaran_id' => $mapels->first()->id],
                    [
                        'rapor_akademik_id'     => $rapor->id,
                        'mata_pelajaran_id'     => $mapels->first()->id,
                        'tutor_id'              => $tutorUser->id,
                        'nilai_pengetahuan'     => 88,
                        'predikat_pengetahuan'  => 'A',
                        'nilai_keterampilan'    => 90,
                        'predikat_keterampilan' => 'A',
                        'nilai_sikap'           => 'Sangat Baik',
                        'deskripsi_capaian'     => 'Sangat terampil dalam memecahkan studi kasus kontekstual.',
                    ]
                );
            }
        }

        // Update Kualifikasi Admin / Super Admin (Butir 21-23)
        $admins = Pengguna::whereIn('peran', ['admin', 'super_admin'])->get();
        foreach ($admins as $adm) {
            $adm->update([
                'pendidikan_terakhir'    => 'S1',
                'gelar_akademik'         => 'S.Kom.',
                'institusi_pendidikan'   => 'Universitas Indonesia',
                'tahun_lulus_pendidikan' => 2020,
                'pengalaman_tahun'       => 5,
                'riwayat_diklat'         => ['Diklat Tata Kelola Lembaga PNF', 'Bimtek Akreditasi SNP'],
            ]);
        }

        // =========================================================================
        // 4. STANDAR 4: PENDIDIK & TENAGA KEPENDIDIKAN — BUTIR 21–23, 30–31, 45–46
        // =========================================================================
        // Profil Pimpinan (Butir 30, 31)
        ProfilPimpinan::truncate();
        $pimpinanList = [
            [
                'nama'                 => 'Dara Agstiana, M.Pd.',
                'jabatan'              => 'Kepala PKBM Pintar Berbakat',
                'pendidikan_terakhir'  => 'S2',
                'gelar_akademik'       => 'M.Pd.',
                'institusi_pendidikan' => 'Universitas Pendidikan Indonesia',
                'tahun_lulus'          => 2020,
                'riwayat_diklat'       => [
                    'Diklat Penguatan Kepala PKBM Tingkat Nasional (2022)',
                    'Pelatihan Kurikulum Merdeka PNF (2023)',
                    'Bimtek Penjaminan Mutu & Akreditasi BAN-PNF (2024)',
                ],
                'urutan'               => 1,
                'is_aktif'             => true,
            ],
            [
                'nama'                 => 'Natasya Dwi Putri',
                'jabatan'              => 'Tenaga Administrasi',
                'pendidikan_terakhir'  => 'S1',
                'gelar_akademik'       => 'S.Kom.',
                'institusi_pendidikan' => 'Universitas Gunadarma',
                'tahun_lulus'          => 2022,
                'riwayat_diklat'       => [
                    'Pelatihan Tata Kelola Administrasi Lembaga PNF (2023)',
                    'Bimtek Pengelolaan SIM Dapodikmas & Sispena (2024)',
                ],
                'urutan'               => 2,
                'is_aktif'             => true,
            ],
            [
                'nama'                 => 'Muhammad Nailul Fathul Wafiq, S.Hub.Int.',
                'jabatan'              => 'Bidang Humas & TIK',
                'pendidikan_terakhir'  => 'S1',
                'gelar_akademik'       => 'S.Hub.Int.',
                'institusi_pendidikan' => 'Universitas Padjadjaran',
                'tahun_lulus'          => 2021,
                'riwayat_diklat'       => [
                    'Workshop Pengelolaan Website & Media Digital Edukasi (2023)',
                    'Pelatihan Kehumasan & Kemitraan Strategis PNF (2024)',
                ],
                'urutan'               => 3,
                'is_aktif'             => true,
            ],
            [
                'nama'                 => 'Inka Purnamasari, S.Hum.',
                'jabatan'              => 'Koordinator Paket C (Setara SMA)',
                'pendidikan_terakhir'  => 'S1',
                'gelar_akademik'       => 'S.Hum.',
                'institusi_pendidikan' => 'Universitas Indonesia',
                'tahun_lulus'          => 2019,
                'riwayat_diklat'       => [
                    'Bimtek Implementasi Kurikulum Merdeka Paket C (2023)',
                    'Pelatihan Asesmen & Uji Kesetaraan Nasional (2024)',
                ],
                'urutan'               => 4,
                'is_aktif'             => true,
            ],
        ];

        foreach ($pimpinanList as $pimp) {
            ProfilPimpinan::create($pimp);
        }

        // Struktur Organisasi (Butir 45, 46)
        StrukturOrganisasi::truncate();
        $strukturList = [
            [
                'nama'         => 'Yayasan Mitra Sauyunan',
                'jabatan'      => 'Badan Penyelenggara / Yayasan',
                'uraian_tugas' => 'Menaungi, membina, mengawasi legalitas formal serta arah kebijakan umum dan keberlanjutan penyelenggaraan PKBM Pintar Berbakat.',
                'urutan'       => 1,
            ],
            [
                'nama'         => 'Dara Agstiana, M.Pd.',
                'jabatan'      => 'Kepala PKBM Pintar Berbakat',
                'uraian_tugas' => 'Bertanggung jawab penuh atas manajemen operasional, kepemimpinan akademik, penjaminan mutu akreditasi BAN-PNF, serta kemitraan strategis lembaga.',
                'urutan'       => 2,
            ],
            [
                'nama'         => 'Natasya Dwi Putri',
                'jabatan'      => 'Tenaga Administrasi',
                'uraian_tugas' => 'Mengelola ketatausahaan, arsip dokumen akreditasi, data induk peserta didik, sinkronisasi Dapodikmas, dan korespondensi resmi lembaga.',
                'urutan'       => 3,
            ],
            [
                'nama'         => 'Muhammad Nailul Fathul Wafiq, S.Hub.Int.',
                'jabatan'      => 'Bidang Humas TIK',
                'uraian_tugas' => 'Mengelola komunikasi publik, media sosial, publikasi informasi PMB, kemitraan institusional, dan infrastruktur sistem informasi SIMPIKAT.',
                'urutan'       => 4,
            ],
            [
                'nama'         => 'Wina Karlina, S.Pd.',
                'jabatan'      => 'Bidang Humas TIK',
                'uraian_tugas' => 'Mengelola konten digital edukatif, dokumentasi kegiatan pembelajaran, hubungan masyarakat, dan pemeliharaan materi media online.',
                'urutan'       => 5,
            ],
            [
                'nama'         => 'Lestary Jungjunan Effendy, S.Li.',
                'jabatan'      => 'Koordinator Paket A (Setara SD)',
                'uraian_tugas' => 'Mengkoordinasikan perencanaan kurikulum, modul ajar, pemantauan kehadiran, dan evaluasi pembelajaran warga belajar program Paket A.',
                'urutan'       => 6,
            ],
            [
                'nama'         => 'Sendi Lestari, S.Pd.',
                'jabatan'      => 'Koordinator Paket B (Setara SMP)',
                'uraian_tugas' => 'Mengkoordinasikan proses pembelajaran tutorial dan mandiri, pemetaan capaian belajar, serta persiapan ujian akhir program Paket B.',
                'urutan'       => 7,
            ],
            [
                'nama'         => 'Inka Purnamasari, S.Hum.',
                'jabatan'      => 'Koordinator Paket C (Setara SMA)',
                'uraian_tugas' => 'Mengkoordinasikan kurikulum merdeka Paket C, bimbingan kelulusan, persiapan Asesmen Nasional (ANBK), dan Ujian Pendidikan Kesetaraan (UPK).',
                'urutan'       => 8,
            ],
        ];

        foreach ($strukturList as $st) {
            StrukturOrganisasi::create($st);
        }

        // Update Tutor Qualifications (Butir 21, 22, 23)
        $tutors = Pengguna::where('peran', 'tutor')->get();
        foreach ($tutors as $ttr) {
            $ttr->update([
                'pendidikan_terakhir'    => 'S1',
                'gelar_akademik'         => 'S.Pd.',
                'institusi_pendidikan'   => 'Universitas Negeri Jakarta',
                'tahun_lulus_pendidikan' => 2020,
                'nomor_nuptk'            => '1234567890123456',
                'pengalaman_tahun'       => 5,
                'riwayat_sertifikasi'    => ['Sertifikat Pendidik PNF (Kemdikbud)', 'Sertifikasi Asesor Kompetensi'],
                'riwayat_diklat'         => ['Diklat Metodologi Pembelajaran Andragogi', 'Bimtek Kurikulum Merdeka'],
            ]);
        }

        // =========================================================================
        // 5. STANDAR 5: SARANA & PRASARANA — BUTIR 24–29
        // =========================================================================
        // Inventaris Peralatan (Butir 24, 27)
        $alatList = [
            ['nama_alat' => 'Proyektor LCD Epson EB-E500', 'kode_alat' => 'ALT-001', 'jenis' => 'pembelajaran', 'jumlah' => 4,  'kondisi' => 'baik', 'sumber_pengadaan' => 'BOP Kesetaraan', 'tahun_pengadaan' => 2023],
            ['nama_alat' => 'Papan Tulis Whiteboard Magnetik', 'kode_alat' => 'ALT-002', 'jenis' => 'pembelajaran', 'jumlah' => 6,  'kondisi' => 'baik', 'sumber_pengadaan' => 'Swadana', 'tahun_pengadaan' => 2022],
            ['nama_alat' => 'Meja & Kursi Belajar Warga Belajar', 'kode_alat' => 'ALT-003', 'jenis' => 'pembelajaran', 'jumlah' => 60, 'kondisi' => 'baik', 'sumber_pengadaan' => 'APBD Hibah', 'tahun_pengadaan' => 2023],
            ['nama_alat' => 'PC Lab Komputer Intel Core i5', 'kode_alat' => 'ALT-004', 'jenis' => 'praktik',       'jumlah' => 20, 'kondisi' => 'baik', 'sumber_pengadaan' => 'CSR Bank Mandiri', 'tahun_pengadaan' => 2024],
            ['nama_alat' => 'Mesin Jahit High Speed Juki', 'kode_alat' => 'ALT-005', 'jenis' => 'praktik',       'jumlah' => 8,  'kondisi' => 'baik', 'sumber_pengadaan' => 'BOP Kinerja', 'tahun_pengadaan' => 2023],
            ['nama_alat' => 'Set Sablon Manual & Digital Heatpress', 'kode_alat' => 'ALT-006', 'jenis' => 'praktik', 'jumlah' => 2, 'kondisi' => 'baik', 'sumber_pengadaan' => 'Swadana', 'tahun_pengadaan' => 2024],
            ['nama_alat' => 'Router WiFi Gigabit Mikrotik', 'kode_alat' => 'ALT-007', 'jenis' => 'kantor',        'jumlah' => 3,  'kondisi' => 'baik', 'sumber_pengadaan' => 'Swadana', 'tahun_pengadaan' => 2024],
        ];

        foreach ($alatList as $alat) {
            InventarisPeralatan::firstOrCreate(['kode_alat' => $alat['kode_alat']], $alat);
        }

        // Bahan Ajar (Butir 25, 26)
        $bahanList = [
            ['judul' => 'Buku Siswa Bahasa Indonesia Paket C Kelas 10', 'jenis' => 'buku',   'jumlah_eksemplar' => 35, 'pengarang' => 'Kemdikbudristek', 'penerbit' => 'Pusat Perbukuan', 'tahun_terbit' => 2023, 'isbn' => '978-602-244-550-0'],
            ['judul' => 'Buku Siswa Matematika Terapan Paket C Kelas 10', 'jenis' => 'buku',   'jumlah_eksemplar' => 35, 'pengarang' => 'Kemdikbudristek', 'penerbit' => 'Pusat Perbukuan', 'tahun_terbit' => 2023, 'isbn' => '978-602-244-551-7'],
            ['judul' => 'Modul Literasi Digital & Pemrograman Dasar',    'jenis' => 'modul',  'jumlah_eksemplar' => 25, 'pengarang' => 'Tim Tutor PKBM',  'penerbit' => 'PKBM Press',       'tahun_terbit' => 2024],
            ['judul' => 'Modul Keterampilan Tata Busana & Desain Pola', 'jenis' => 'modul',  'jumlah_eksemplar' => 20, 'pengarang' => 'Tim Tutor Vokasi', 'penerbit' => 'PKBM Press',       'tahun_terbit' => 2024],
            ['judul' => 'E-Book Interaktif Sejarah Indonesia Paket B/C', 'jenis' => 'digital','jumlah_eksemplar' => 50, 'pengarang' => 'Kemdikbudristek', 'penerbit' => 'Platform Merdeka', 'tahun_terbit' => 2024],
        ];

        foreach ($bahanList as $bahan) {
            BahanAjar::firstOrCreate(['judul' => $bahan['judul']], $bahan);
        }

        // Ruangan (Butir 28)
        $ruanganList = [
            ['nama_ruangan' => 'Ruang Pimpinan & Tata Usaha', 'jenis' => 'kantor',       'luas_m2' => 32.0, 'kapasitas' => 8,  'kondisi' => 'baik', 'keterangan' => 'Dilengkapi meja kerja, AC, lemari arsip akreditasi, dan komputer admin.'],
            ['nama_ruangan' => 'Ruang Belajar Teori 1 (Paket C)', 'jenis' => 'belajar',  'luas_m2' => 48.0, 'kapasitas' => 30, 'kondisi' => 'baik', 'keterangan' => 'Dilengkapi proyektor, whiteboard, meja kursi ergonomis, pencahayaan alami.'],
            ['nama_ruangan' => 'Ruang Belajar Teori 2 (Paket A & B)', 'jenis' => 'belajar', 'luas_m2' => 48.0, 'kapasitas' => 30, 'kondisi' => 'baik', 'keterangan' => 'Ruang kelas fleksibel untuk pembelajaran tutorial dan tatap muka.'],
            ['nama_ruangan' => 'Laboratorium Komputer & IT',   'jenis' => 'praktik',     'luas_m2' => 56.0, 'kapasitas' => 25, 'kondisi' => 'baik', 'keterangan' => 'Tersedia 20 unit PC, koneksi fiber optik 100 Mbps, dan UPS sentral.'],
            ['nama_ruangan' => 'Bengkel / Workshop Keterampilan', 'jenis' => 'praktik',   'luas_m2' => 40.0, 'kapasitas' => 20, 'kondisi' => 'baik', 'keterangan' => 'Area praktik menjahit, sablon, dan prakarya kewirausahaan.'],
            ['nama_ruangan' => 'Taman Bacaan Masyarakat (TBM)', 'jenis' => 'perpustakaan','luas_m2' => 30.0, 'kapasitas' => 15, 'kondisi' => 'baik', 'keterangan' => 'Koleksi 1.200 judul buku, meja baca santai, dan komputer pencarian katalog.'],
            ['nama_ruangan' => 'Toilet Pria & Wanita (Terpisah)', 'jenis' => 'toilet',    'luas_m2' => 12.0, 'kapasitas' => 4,  'kondisi' => 'baik', 'keterangan' => 'Sanitasi bersih dengan suplai air mengalir 24 jam.'],
        ];

        foreach ($ruanganList as $rng) {
            Ruangan::firstOrCreate(['nama_ruangan' => $rng['nama_ruangan']], $rng);
        }

        // Kepemilikan Gedung (Butir 29)
        KepemilikanGedung::firstOrCreate(
            ['nama_gedung' => 'Gedung Pusat Belajar PKBM Pintar Berbakat'],
            [
                'nama_gedung'        => 'Gedung Pusat Belajar PKBM Pintar Berbakat',
                'alamat'             => 'Jl. Pendidikan No. 1, Kel. Gambir, Kec. Gambir, Jakarta Pusat',
                'status'             => 'milik_sendiri',
                'luas_tanah_m2'      => 450.0,
                'luas_bangunan_m2'   => 320.0,
                'tanggal_sertifikat' => '2015-08-17',
                'nomor_sertifikat'   => 'SHM No. 04512/Gambir/2015',
                'keterangan'         => 'Sertifikat Hak Milik (SHM) atas nama Yayasan Pintar Berbakat Indonesia.',
            ]
        );

        // =========================================================================
        // 6. STANDAR 6: PENGELOLAAN — BUTIR 32–54
        // =========================================================================
        // Forum Masyarakat (Butir 32, 33)
        ForumMasyarakat::firstOrCreate(
            ['nama_forum' => 'Forum Komunikasi Warga Belajar & Tokoh Masyarakat PKBM'],
            [
                'nama_forum'          => 'Forum Komunikasi Warga Belajar & Tokoh Masyarakat PKBM',
                'tanggal_pembentukan' => '2021-03-10',
                'anggota'             => ['Drs. H. Mulyadi (Ketua RW)', 'Ibu Hj. Ratna (Tokoh Wanita)', 'Bpk. Hendra (Perwakilan Orang Tua)', 'Ahmad Riyadi (Perwakilan Warga Belajar)'],
                'keterangan'          => 'Forum konsultasi masyarakat untuk mendukung keberlanjutan program dan usulan pelatihan masyarakat.',
            ]
        );

        // Mitra Kerjasama (Butir 47)
        $mitraList = [
            [
                'nama_mitra'       => 'PT Solusi Digital Pratama',
                'jenis_kerjasama'  => 'Penyaluran Magang & Tenaga Kerja IT',
                'tanggal_mou'      => '2024-01-15',
                'tanggal_berakhir' => '2027-01-15',
                'status'           => 'aktif',
                'keterangan'       => 'Penyediaan tempat magang kerja industri untuk lulusan Kursus Vokasi & Paket C.',
            ],
            [
                'nama_mitra'       => 'Balai Besar Pelatihan Vokasi dan Produktivitas (BBPVP)',
                'jenis_kerjasama'  => 'Sertifikasi Kompetensi BNSP & Pelatihan Tutor',
                'tanggal_mou'      => '2023-08-01',
                'tanggal_berakhir' => '2026-08-01',
                'status'           => 'aktif',
                'keterangan'       => 'Pelaksanaan uji kompetensi teknis bagi warga belajar PKBM.',
            ],
            [
                'nama_mitra'       => 'Puskesmas Kecamatan Gambir',
                'jenis_kerjasama'  => 'Pemeriksaan Kesehatan Berkala & Penyuluhan',
                'tanggal_mou'      => '2024-02-10',
                'tanggal_berakhir' => '2026-02-10',
                'status'           => 'aktif',
                'keterangan'       => 'Pemeriksaan kesehatan gratis dan screening gizi bagi warga belajar usia remaja dan dewasa.',
            ],
        ];

        foreach ($mitraList as $mitra) {
            MitraKerjasama::firstOrCreate(['nama_mitra' => $mitra['nama_mitra']], $mitra);
        }

        // Rencana Kerja (Butir 38, 39)
        RencanaKerja::firstOrCreate(
            ['judul' => 'Rencana Kerja Tahunan (RKT) TP 2025/2026'],
            [
                'jenis'          => 'tahunan',
                'tahun'          => 2025,
                'judul'          => 'Rencana Kerja Tahunan (RKT) TP 2025/2026',
                'isi_rencana'    => [
                    'Peningkatan mutu pembelajaran berbasis digital',
                    'Pelaksanaan Asesmen Nasional (ANBK) 100% mandiri',
                    'Penyelenggaraan kursus wirausaha sablon & digital marketing',
                    'Akreditasi A BAN-PNF',
                ],
                'anggaran_total' => 175000000,
            ]
        );

        RencanaKerja::firstOrCreate(
            ['judul' => 'Rencana Strategis (Renstra) Lembaga 2024–2029'],
            [
                'jenis'          => '5_tahun',
                'tahun'          => 2024,
                'judul'          => 'Rencana Strategis (Renstra) Lembaga 2024–2029',
                'isi_rencana'    => [
                    'Pengembangan pusat pelatihan vokasi mandiri bersertifikat BNSP',
                    'Ekspansi desa binaan ke 5 wilayah di DKI Jakarta',
                    'Digitalisasi penuh manajemen pembelajaran (LMS & CBT)',
                ],
                'anggaran_total' => 850000000,
            ]
        );

        // IKBM (Butir 40, 41)
        $ikbm = IdentifikasiKebutuhanBelajar::firstOrCreate(
            ['wilayah' => 'Kelurahan Gambir & Petojo Selatan'],
            [
                'tanggal_pelaksanaan'       => '2025-05-20',
                'wilayah'                   => 'Kelurahan Gambir & Petojo Selatan',
                'metode'                    => 'survei',
                'hasil_identifikasi'        => 'Ditemukan 45 warga usia 18-35 tahun membutuhkan ijazah Paket C untuk melamar kerja dan 30 ibu rumah tangga meminati pelatihan kewirausahaan konveksi/menjahit.',
                'program_ditetapkan'        => ['Paket C Kelas Sore/Malam', 'Kursus Tata Busana & Sablon'],
                'jumlah_peserta_masyarakat' => 75,
                'keterangan'                => 'Survei bekerjasama dengan pengurus RT/RW setempat.',
            ]
        );

        if ($programPaketC && $programVokasi) {
            $ikbm->programPendidikan()->syncWithoutDetaching([$programPaketC->id, $programVokasi->id]);
        }

        // Jadwal Kegiatan (Butir 49)
        $jadwalList = [
            ['nama_kegiatan' => 'Sosialisasi & PMB Gelombang 1 TP 2025/2026',   'tanggal_mulai' => '2025-05-01', 'tanggal_selesai' => '2025-06-30', 'penanggung_jawab' => 'Sekretariat PKBM', 'lokasi' => 'Aula PKBM & Online'],
            ['nama_kegiatan' => 'Workshop Pembelajaran Kurikulum Merdeka PNF', 'tanggal_mulai' => '2025-07-10', 'tanggal_selesai' => '2025-07-12', 'penanggung_jawab' => 'Dr. H. M. Arifin', 'lokasi' => 'Lab Komputer PKBM'],
            ['nama_kegiatan' => 'Pelatihan Kewirausahaan Sablon Digital',        'tanggal_mulai' => '2025-08-15', 'tanggal_selesai' => '2025-08-20', 'penanggung_jawab' => 'Dewi Anggraini',    'lokasi' => 'Workshop PKBM'],
            ['nama_kegiatan' => 'Simulasi Asesmen Nasional Berbasis Komputer',  'tanggal_mulai' => '2025-09-08', 'tanggal_selesai' => '2025-09-10', 'penanggung_jawab' => 'Rahmat Hidayat',   'lokasi' => 'Lab Komputer PKBM'],
        ];

        foreach ($jadwalList as $jdw) {
            JadwalKegiatan::firstOrCreate(['nama_kegiatan' => $jdw['nama_kegiatan']], $jdw);
        }

        // Monev Internal (Butir 51–54)
        if ($ta) {
            MonevInternal::firstOrCreate(
                ['tanggal' => '2025-10-15', 'tahun_ajaran_id' => $ta->id],
                [
                    'tahun_ajaran_id' => $ta->id,
                    'tanggal'         => '2025-10-15',
                    'aspek_dinilai'   => ['Kehadiran Tutor', 'Kesesuaian RPP dengan Realisasi', 'Kelengkapan Nilai Formatif', 'Kenyamanan Ruang Belajar'],
                    'metode'          => 'kunjungan',
                    'petugas_monev'   => 'Tim Penjamin Mutu Internal (TPMI)',
                    'temuan'          => 'Kehadiran tutor mencapai 96%, seluruh silabus dan RPP telah terunggah di SIMPIKAT, pemanfaatan proyektor aktif di seluruh kelas.',
                    'rekomendasi'     => 'Menambah bandwidth internet lab komputer dari 50 Mbps menjadi 100 Mbps menjelang simulasi UPK.',
                ]
            );
        }

        // =========================================================================
        // 7. STANDAR 7: PEMBIAYAAN — BUTIR 55–62
        // =========================================================================
        $tahunIni = (int) date('Y');

        // Sumber Dana (Butir 55-58)
        $sumberDanaList = [
            ['tahun' => $tahunIni, 'jenis' => 'pemerintah_pusat', 'nama_sumber' => 'BOP Kesetaraan Tahap I Kemendikbudristek', 'jumlah' => 65000000, 'keterangan' => 'Alokasi BOP Kesetaraan 50 warga belajar Paket C.'],
            ['tahun' => $tahunIni, 'jenis' => 'pemerintah_pusat', 'nama_sumber' => 'BOP Kesetaraan Tahap II Kemendikbudristek', 'jumlah' => 65000000, 'keterangan' => 'Alokasi BOP Kesetaraan tahap lanjutan.'],
            ['tahun' => $tahunIni, 'jenis' => 'pemerintah_daerah', 'nama_sumber' => 'Dana Hibah APBD DKI Jakarta',              'jumlah' => 30000000, 'keterangan' => 'Bantuan operasional penguatan sarana TBM & vokasi.'],
            ['tahun' => $tahunIni, 'jenis' => 'swadana',          'nama_sumber' => 'Iuran Pelatihan Kursus Vokasi Mandiri',     'jumlah' => 25000000, 'keterangan' => 'Pendapatan mandiri dari kursus komputer & sablon.'],
            ['tahun' => $tahunIni, 'jenis' => 'csr',              'nama_sumber' => 'Program CSR Pendidikan PT Bank Mandiri',     'jumlah' => 20000000, 'keterangan' => 'Bantuan pengadaan perlengkapan lab komputer.'],
        ];

        foreach ($sumberDanaList as $sd) {
            SumberDana::firstOrCreate(['nama_sumber' => $sd['nama_sumber'], 'tahun' => $sd['tahun']], $sd);
        }

        // Buku Kas (Butir 59)
        $kasList = [
            ['tanggal' => date('Y') . '-01-10', 'jenis' => 'masuk',  'kode_akun' => 'BKM-001', 'keterangan' => 'Penerimaan Kas Awal Tahun 2026', 'jumlah' => 15000000],
            ['tanggal' => date('Y') . '-02-15', 'jenis' => 'masuk',  'kode_akun' => 'BKM-002', 'keterangan' => 'Pencairan BOP Kesetaraan Tahap I', 'jumlah' => 65000000],
            ['tanggal' => date('Y') . '-02-20', 'jenis' => 'keluar', 'kode_akun' => 'BKK-001', 'keterangan' => 'Pembelian Buku Teks Modul Kurikulum Merdeka Paket C', 'jumlah' => 12500000],
            ['tanggal' => date('Y') . '-03-05', 'jenis' => 'keluar', 'kode_akun' => 'BKK-002', 'keterangan' => 'Honorarium Tutor Pembelajaran Bulan Februari', 'jumlah' => 18000000],
            ['tanggal' => date('Y') . '-03-25', 'jenis' => 'keluar', 'kode_akun' => 'BKK-003', 'keterangan' => 'Biaya Langganan Internet & Listrik Gedung PKBM', 'jumlah' => 2400000],
            ['tanggal' => date('Y') . '-04-10', 'jenis' => 'masuk',  'kode_akun' => 'BKM-003', 'keterangan' => 'Penerimaan Swadana Pelatihan Sablon & Komputer', 'jumlah' => 8500000],
            ['tanggal' => date('Y') . '-04-20', 'jenis' => 'keluar', 'kode_akun' => 'BKK-004', 'keterangan' => 'Pengadaan Bahan Praktik Menjahit & Tinta Sablon', 'jumlah' => 4500000],
        ];

        $runningSaldo = 0;
        foreach ($kasList as $kasItem) {
            if ($kasItem['jenis'] === 'masuk') {
                $runningSaldo += $kasItem['jumlah'];
            } else {
                $runningSaldo -= $kasItem['jumlah'];
            }
            BukuKas::firstOrCreate(
                ['kode_akun' => $kasItem['kode_akun']],
                array_merge($kasItem, ['saldo' => $runningSaldo])
            );
        }

        // Laporan Keuangan (Butir 60-62)
        LaporanKeuangan::firstOrCreate(
            ['judul_laporan' => 'Laporan Pertanggungjawaban (LPJ) Keuangan BOP Tahap I'],
            [
                'judul_laporan'     => 'Laporan Pertanggungjawaban (LPJ) Keuangan BOP Tahap I',
                'periode_mulai'     => date('Y') . '-01-01',
                'periode_selesai'   => date('Y') . '-06-30',
                'total_pemasukan'   => 65000000,
                'total_pengeluaran' => 62500000,
                'saldo_akhir'       => 2500000,
                'penerima_laporan'  => ['Dinas Pendidikan Provinsi DKI Jakarta', 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi'],
                'catatan'           => 'Laporan telah diaudit internal dan diverifikasi oleh Dinas Pendidikan.',
            ]
        );

        // =========================================================================
        // 8. STANDAR 8: PENILAIAN PENDIDIKAN & PRESTASI — BUTIR 63–72
        // =========================================================================
        // Penghargaan (Butir 65)
        $penghargaanList = [
            [
                'penerima_tipe'    => 'lembaga',
                'nama_penerima'    => 'PKBM Pintar Berbakat',
                'nama_penghargaan' => 'Juara 1 PKBM Berprestasi Tingkat Provinsi DKI Jakarta',
                'pemberi'          => 'Dinas Pendidikan Provinsi DKI Jakarta',
                'tingkat'          => 'regional',
                'tahun'            => 2024,
                'tanggal'          => '2024-05-02',
                'keterangan'       => 'Penghargaan atas inovasi digitalisasi pembelajaran kesetaraan inklusif.',
            ],
            [
                'penerima_tipe'    => 'pendidik',
                'nama_penerima'    => 'Rahmat Hidayat, S.Kom.',
                'nama_penghargaan' => 'Finalis Apresiasi GTK Inspiratif PNF Tingkat Nasional',
                'pemberi'          => 'Kemendikbudristek RI',
                'tingkat'          => 'nasional',
                'tahun'            => 2023,
                'tanggal'          => '2023-11-25',
                'keterangan'       => 'Kategori Tutor Kesetaraan Inovatif berbasis Media Interaktif.',
            ],
            [
                'penerima_tipe'    => 'peserta_didik',
                'nama_penerima'    => 'Budi Santoso',
                'nama_penghargaan' => 'Juara 2 Lomba Kompetensi Siswa (LKS) Kesetaraan Bidang Desain Grafis',
                'pemberi'          => 'Suku Dinas Pendidikan Jakarta Pusat',
                'tingkat'          => 'lokal',
                'tahun'            => 2024,
                'tanggal'          => '2024-08-14',
                'keterangan'       => 'Prestasi warga belajar Paket C kelas 12.',
            ],
        ];

        foreach ($penghargaanList as $pgh) {
            Penghargaan::firstOrCreate(['nama_penghargaan' => $pgh['nama_penghargaan']], $pgh);
        }

        // Ujian Nasional / Asesmen Nasional (Butir 69-72)
        if ($ta) {
            $ujianList = [
                [
                    'tahun_ajaran_id'    => $ta->id,
                    'jenis'              => 'Asesmen_Nasional',
                    'program_pendidikan' => 'Paket C',
                    'jumlah_peserta'     => 45,
                    'jumlah_lulus'       => 45,
                    'keterangan'         => 'Keikutsertaan ANBK 100% dengan status mandiri dan moda online.',
                ],
                [
                    'tahun_ajaran_id'    => $ta->id,
                    'jenis'              => 'UNPK',
                    'program_pendidikan' => 'Paket C (Ujian Pendidikan Kesetaraan)',
                    'jumlah_peserta'     => 48,
                    'jumlah_lulus'       => 48,
                    'keterangan'         => 'Tingkat kelulusan 100%, seluruh peserta memperoleh ijazah resmi negara.',
                ],
                [
                    'tahun_ajaran_id'    => $ta->id,
                    'jenis'              => 'UNPK',
                    'program_pendidikan' => 'Paket B (Ujian Pendidikan Kesetaraan)',
                    'jumlah_peserta'     => 32,
                    'jumlah_lulus'       => 32,
                    'keterangan'         => 'Tingkat kelulusan 100%, seluruhnya melanjutkan ke jenjang Paket C / SMK.',
                ],
            ];

            foreach ($ujianList as $un) {
                KeikutsertaanUjianNasional::firstOrCreate(
                    ['jenis' => $un['jenis'], 'program_pendidikan' => $un['program_pendidikan'], 'tahun_ajaran_id' => $ta->id],
                    $un
                );
            }
        }

        // Penghargaan Tendik (Butir 71)
        Penghargaan::firstOrCreate(
            ['nama_penghargaan' => 'Tenaga Administrasi PNF Teladan Tingkat Kota'],
            [
                'penerima_tipe'    => 'tendik',
                'nama_penerima'    => 'Natasya Dwi Putri',
                'nama_penghargaan' => 'Tenaga Administrasi PNF Teladan Tingkat Kota',
                'pemberi'          => 'Suku Dinas Pendidikan Jakarta Pusat',
                'tingkat'          => 'lokal',
                'tahun'            => 2024,
                'tanggal'          => '2024-11-20',
                'keterangan'       => 'Dedikasi dalam tata kelola administrasi dan digitalisasi arsip SIMPIKAT.',
            ]
        );

        // Update Pengaturan Situs Akreditasi (Visi, Misi, Tujuan, Renstra)
        PengaturanSitus::updateOrCreate(
            ['kunci' => 'visi'],
            [
                'nilai' => 'Menjadi pusat kegiatan belajar masyarakat yang unggul, adaptif, berkarakter, dan berdaya saing global melalui pendidikan kesetaraan dan vokasi berbasis teknologi.',
                'grup'  => 'akreditasi',
                'label' => 'Visi Lembaga',
                'tipe'  => 'textarea',
            ]
        );

        PengaturanSitus::updateOrCreate(
            ['kunci' => 'misi'],
            [
                'nilai' => "1. Menyelenggarakan pendidikan kesetaraan Paket A, B, dan C yang bermutu dan fleksibel.\n2. Mengembangkan keterampilan vokasional dan kewirausahaan yang relevan dengan kebutuhan dunia kerja.\n3. Menerapkan digitalisasi manajemen dan pembelajaran inklusif bagi seluruh lapisan masyarakat.",
                'grup'  => 'akreditasi',
                'label' => 'Misi Lembaga',
                'tipe'  => 'textarea',
            ]
        );

        PengaturanSitus::updateOrCreate(
            ['kunci' => 'tujuan_lembaga'],
            [
                'nilai' => 'Mewujudkan layanan pendidikan nonformal yang berkualitas, inklusif, dan berorientasi pada kemandirian wirausaha serta keberlanjutan masa depan warga belajar.',
                'grup'  => 'akreditasi',
                'label' => 'Tujuan Lembaga (Butir 37)',
                'tipe'  => 'textarea',
            ]
        );

        PengaturanSitus::updateOrCreate(
            ['kunci' => 'renstra_ringkasan'],
            [
                'nilai' => 'Rencana Strategis 5 Tahunan PKBM Pintar Berbakat berfokus pada 3 pilar: (1) Peningkatan Mutu & Akreditasi A, (2) Penguatan Vokasi & Kemitraan Industri, (3) Digitalisasi Tata Kelola & Desa Binaan.',
                'grup'  => 'akreditasi',
                'label' => 'Ringkasan Rencana Strategis (Butir 39)',
                'tipe'  => 'textarea',
            ]
        );
    }
}

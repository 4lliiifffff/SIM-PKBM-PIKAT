<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DokumenPesertaDidik;
use App\Models\MataPelajaran;
use App\Models\NilaiAkademik;
use App\Models\PemeriksaanBukuInduk;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class BukuIndukSeeder extends Seeder
{
    /**
     * Jalankan Seeder Buku Induk Register Abadi Warga Belajar Standar Kemendikbudristek RI.
     */
    public function run(): void
    {
        // 1. Pastikan 6 Role Resmi Spatie Tersedia
        $peranDaftar = ['admin', 'kepala_sekolah', 'asesor', 'tutor', 'murid', 'orang_tua'];
        foreach ($peranDaftar as $namaPeran) {
            Role::firstOrCreate(['name' => $namaPeran, 'guard_name' => 'web']);
        }

        // Kompatibilitas alias peran
        Role::firstOrCreate(['name' => 'peserta_didik', 'guard_name' => 'web']);

        // 2. Dapatkan atau Buat Tahun Ajaran Aktif
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first() ?? TahunAjaran::firstOrCreate(
            ['kode' => '2025/2026-GANJIL'],
            [
                'nama'           => '2025/2026',
                'semester'       => 'ganjil',
                'tanggal_mulai'  => '2025-07-14',
                'tanggal_selesai'=> '2025-12-19',
                'is_aktif'       => true,
            ]
        );

        // 3. Ambil Akun Tutor dan Kepala Sekolah / Admin
        $tutorUser = Pengguna::where('peran', 'tutor')->first();
        if (!$tutorUser) {
            $tutorUser = Pengguna::firstOrCreate(
                ['nama_pengguna' => 'tutor'],
                [
                    'nama'         => 'Tutor Pengajar Vokasi & Akademik',
                    'email'        => 'tutor@simpikat.test',
                    'kata_sandi'   => Hash::make('12345678'),
                    'peran'        => 'tutor',
                    'status'       => 'aktif',
                    'nomor_nuptk'  => '3948756281900032',
                ]
            );
            $tutorUser->syncRoles(['tutor']);
        }

        $adminUser = Pengguna::whereIn('peran', ['admin', 'kepala_sekolah'])->first();
        if (!$adminUser) {
            $adminUser = Pengguna::firstOrCreate(
                ['nama_pengguna' => 'admin'],
                [
                    'nama'         => 'Administrator SIMPIKAT',
                    'email'        => 'admin@simpikat.test',
                    'kata_sandi'   => Hash::make('12345678'),
                    'peran'        => 'admin',
                    'status'       => 'aktif',
                ]
            );
            $adminUser->syncRoles(['admin']);
        }

        // 4. Pastikan Rombel Tersedia (Paket A, B, C)
        $rombelA = Rombel::firstOrCreate(
            ['nama_rombel' => 'Paket A - Kelas 6 SD', 'tahun_ajaran_id' => $tahunAjaranAktif->id],
            ['program' => 'Paket A', 'tingkat' => '6', 'tutor_id' => $tutorUser->id]
        );

        $rombelB = Rombel::firstOrCreate(
            ['nama_rombel' => 'Paket B - Kelas 9 SMP', 'tahun_ajaran_id' => $tahunAjaranAktif->id],
            ['program' => 'Paket B', 'tingkat' => '9', 'tutor_id' => $tutorUser->id]
        );

        $rombelC = Rombel::firstOrCreate(
            ['nama_rombel' => 'Paket C - Kelas 12 SMA', 'tahun_ajaran_id' => $tahunAjaranAktif->id],
            ['program' => 'Paket C', 'tingkat' => '12', 'tutor_id' => $tutorUser->id]
        );

        // 5. Pastikan Mata Pelajaran Tersedia Sesuai Kurikulum Kemendikbudristek
        $daftarMapelData = [
            ['kode' => 'PAI',    'nama' => 'Pendidikan Agama dan Budi Pekerti', 'program' => 'Paket C', 'kkm' => 75],
            ['kode' => 'PPKN',   'nama' => 'Pendidikan Pancasila dan Kewarganegaraan', 'program' => 'Paket C', 'kkm' => 75],
            ['kode' => 'BINDO',  'nama' => 'Bahasa Indonesia', 'program' => 'Paket C', 'kkm' => 70],
            ['kode' => 'MTK',    'nama' => 'Matematika', 'program' => 'Paket C', 'kkm' => 68],
            ['kode' => 'IPA',    'nama' => 'Ilmu Pengetahuan Alam', 'program' => 'Paket C', 'kkm' => 70],
            ['kode' => 'IPS',    'nama' => 'Ilmu Pengetahuan Sosial', 'program' => 'Paket C', 'kkm' => 72],
            ['kode' => 'BING',   'nama' => 'Bahasa Inggris', 'program' => 'Paket C', 'kkm' => 70],
            ['kode' => 'KTRMPL', 'nama' => 'Keterampilan Fungsional dan Komputer', 'program' => 'Paket C', 'kkm' => 75],
        ];

        $mapelList = [];
        foreach ($daftarMapelData as $index => $md) {
            $m = MataPelajaran::firstOrCreate(
                ['kode_mapel' => $md['kode']],
                [
                    'nama_mapel' => $md['nama'],
                    'program'    => $md['program'],
                    'kkm'        => $md['kkm'],
                    'urutan'     => $index + 1,
                ]
            );
            $mapelList[] = $m;
        }

        // Sinkronisasi Mapel ke Rombel
        $syncMapel = [];
        foreach ($mapelList as $m) {
            $syncMapel[$m->id] = ['tutor_id' => $tutorUser->id];
        }
        $rombelA->mataPelajaran()->sync($syncMapel);
        $rombelB->mataPelajaran()->sync($syncMapel);
        $rombelC->mataPelajaran()->sync($syncMapel);

        // 6. Data 10 Warga Belajar Representatif Standar Kemendikbudristek (Bagian A s.d. L)
        $dataSiswa = [
            [
                'nama_lengkap'       => 'Budi Santoso',
                'nama_panggilan'     => 'Budi',
                'nama_pengguna'      => 'budisantoso',
                'email'              => 'budi.santoso@siswa.simpikat.sch.id',
                'ortu_pengguna'      => 'ortu.budisantoso',
                'ortu_email'         => 'suparman.ortu@simpikat.sch.id',
                'nisn'               => '0061234501',
                'nik'                => '3201011205060001',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Bogor',
                'tanggal_lahir'      => '2006-05-12',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'WNI',
                'anak_keberapa'      => 1,
                'jumlah_saudara_kandung' => 2,
                'jumlah_saudara_tiri'=> 0,
                'jumlah_saudara_angkat' => 0,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia, Sunda',
                'alamat_lengkap'     => 'Jl. Pajajaran No. 45, RT 02/RW 05, Kel. Baranangsiang, Kec. Bogor Timur, Kota Bogor, Jawa Barat 16143',
                'tinggal_dengan'     => 'Orang Tua',
                'jarak_sekolah'      => '2 km',
                'nomor_wa'           => '081234567801',
                'golongan_darah'     => 'O',
                'tinggi_badan'       => 168,
                'berat_badan'        => 58,
                'penyakit_diderita'  => 'Tidak ada',
                'kelainan_jasmani'   => 'Tidak ada',
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '12',
                'status_siswa'       => 'lulus',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_kelompok' => 'Paket C Warga Belajar Mandiri',
                'diterima_di_jurusan'=> 'IPS',
                'diterima_di_tanggal'=> '2023-07-17',
                'pendidikan_sebelumnya_lulusan' => 'SMP Negeri 3 Bogor',
                'pendidikan_sebelumnya_nomor_sttb' => 'DN-02/DIK/SMP/2023/00192',
                'pendidikan_sebelumnya_tanggal_sttb' => '2023-06-15',
                'pendidikan_sebelumnya_lama_belajar' => '3 Tahun',
                'nama_ayah'          => 'Suparman',
                'tempat_lahir_ayah'  => 'Bogor',
                'tanggal_lahir_ayah' => '1978-03-10',
                'agama_ayah'         => 'Islam',
                'kewarganegaraan_ayah' => 'WNI',
                'pekerjaan_ayah'     => 'Wiraswasta',
                'penghasilan_ayah'   => 'Rp 4.500.000',
                'pendidikan_ayah'    => 'SLTA Sederajat',
                'alamat_ayah'        => 'Jl. Pajajaran No. 45, Kota Bogor',
                'telepon_ayah'       => '081298765401',
                'status_hidup_ayah'  => 'Masih Hidup',
                'nama_ibu'           => 'Siti Aminah',
                'tempat_lahir_ibu'   => 'Sukabumi',
                'tanggal_lahir_ibu'  => '1981-08-20',
                'agama_ibu'          => 'Islam',
                'kewarganegaraan_ibu'=> 'WNI',
                'pekerjaan_ibu'      => 'Ibu Rumah Tangga',
                'penghasilan_ibu'    => 'Tidak Berpenghasilan',
                'pendidikan_ibu'     => 'SLTA Sederajat',
                'alamat_ibu'         => 'Jl. Pajajaran No. 45, Kota Bogor',
                'telepon_ibu'        => '081298765402',
                'status_hidup_ibu'   => 'Masih Hidup',
                'hobi_kesenian'      => 'Musik Akustik',
                'hobi_olahraga'      => 'Futsal dan Bulu Tangkis',
                'hobi_organisasi'    => 'Ketua OSIS PKBM 2024/2025',
                'perkembangan_beasiswa' => 'Penerima Bantuan Program Indonesia Pintar (PIP) 2024',
                'akhir_pendidikan_tamat' => 'Tamat Belajar Paket C (Setara SMA)',
                'akhir_pendidikan_nomor_sttb' => 'DN-02/PKBM/PKTC/2026/00088',
                'selesai_melanjutkan_di' => 'Universitas Terbuka (S1 Manajemen)',
                'selesai_bekerja_tanggal' => '2026-08-01',
                'selesai_bekerja_perusahaan' => 'PT Sumber Rejeki Abadi (Staff Logistik)',
                'selesai_bekerja_penghasilan' => 'Rp 4.200.000',
                'catatan_prestasi'   => [
                    ['nama' => 'Juara 1 Lomba Kewirausahaan Vokasi PKBM Tingkat Kota', 'tahun' => '2025', 'keterangan' => 'Dinas Pendidikan Kota Bogor'],
                ],
                'rombel'             => $rombelC,
            ],
            [
                'nama_lengkap'       => 'Siti Nurhaliza',
                'nama_panggilan'     => 'Siti',
                'nama_pengguna'      => 'sitinurhaliza',
                'email'              => 'siti.nurhaliza@siswa.simpikat.sch.id',
                'ortu_pengguna'      => 'ortu.sitinurhaliza',
                'ortu_email'         => 'nurhayati.ortu@simpikat.sch.id',
                'nisn'               => '0071234502',
                'nik'                => '3201015508070002',
                'jenis_kelamin'      => 'P',
                'tempat_lahir'       => 'Sukabumi',
                'tanggal_lahir'      => '2007-08-15',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'WNI',
                'anak_keberapa'      => 2,
                'jumlah_saudara_kandung' => 3,
                'jumlah_saudara_tiri'=> 0,
                'jumlah_saudara_angkat' => 0,
                'status_yatim'       => 'yatim',
                'bahasa_harian'      => 'Bahasa Indonesia, Sunda',
                'alamat_lengkap'     => 'Kampung Babakan No. 12, RT 01/RW 03, Kel. Ciawi, Kec. Ciawi, Kab. Bogor, Jawa Barat 16720',
                'tinggal_dengan'     => 'Ibu Kandung',
                'jarak_sekolah'      => '4 km',
                'nomor_wa'           => '081234567802',
                'golongan_darah'     => 'A',
                'tinggi_badan'       => 156,
                'berat_badan'        => 48,
                'penyakit_diderita'  => 'Tidak ada',
                'kelainan_jasmani'   => 'Tidak ada',
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '12',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => false,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_kelompok' => 'Paket C Reguler',
                'diterima_di_jurusan'=> 'MIPA',
                'diterima_di_tanggal'=> '2023-07-17',
                'pendidikan_sebelumnya_lulusan' => 'MTs Nurul Huda Sukabumi',
                'pendidikan_sebelumnya_nomor_sttb' => 'MTs-02/2023/88910',
                'pendidikan_sebelumnya_tanggal_sttb' => '2023-06-18',
                'nama_ayah'          => 'Alm. Hendra Gunawan',
                'status_hidup_ayah'  => 'Meninggal Dunia',
                'pekerjaan_ayah'     => 'Almarhum',
                'nama_ibu'           => 'Nurhayati',
                'tempat_lahir_ibu'   => 'Sukabumi',
                'tanggal_lahir_ibu'  => '1983-05-14',
                'agama_ibu'          => 'Islam',
                'kewarganegaraan_ibu'=> 'WNI',
                'pekerjaan_ibu'      => 'Pedagang Kue Rumahan',
                'penghasilan_ibu'    => 'Rp 2.000.000',
                'pendidikan_ibu'     => 'SLTP Sederajat',
                'alamat_ibu'         => 'Kampung Babakan No. 12, Ciawi, Bogor',
                'telepon_ibu'        => '081298765403',
                'status_hidup_ibu'   => 'Masih Hidup',
                'hobi_kesenian'      => 'Menjahit dan Tata Busana',
                'hobi_olahraga'      => 'Senam Sehat',
                'perkembangan_beasiswa' => 'Penerima Beasiswa PIP PKBM 2024 dan 2025',
                'catatan_prestasi'   => [
                    ['nama' => 'Juara 2 Lomba Tata Busana PKBM Kreatif', 'tahun' => '2024', 'keterangan' => 'Festival Vokasi Non-Formal'],
                ],
                'rombel'             => $rombelC,
            ],
            [
                'nama_lengkap'       => 'Ahmad Fauzi Rahman',
                'nama_panggilan'     => 'Fauzi',
                'nama_pengguna'      => 'ahmadfauzi',
                'email'              => 'ahmad.fauzi@siswa.simpikat.sch.id',
                'ortu_pengguna'      => 'ortu.ahmadfauzi',
                'ortu_email'         => 'rahmat.ortu@simpikat.sch.id',
                'nisn'               => '0081234503',
                'nik'                => '3201011903080003',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Jakarta',
                'tanggal_lahir'      => '2008-03-19',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'WNI',
                'anak_keberapa'      => 1,
                'jumlah_saudara_kandung' => 1,
                'jumlah_saudara_tiri'=> 0,
                'jumlah_saudara_angkat' => 0,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia',
                'alamat_lengkap'     => 'Jl. Raya Tajur No. 88, RT 04/RW 02, Kel. Tajur, Kec. Bogor Selatan, Kota Bogor, Jawa Barat 16134',
                'tinggal_dengan'     => 'Orang Tua',
                'jarak_sekolah'      => '1.5 km',
                'nomor_wa'           => '081234567803',
                'golongan_darah'     => 'B',
                'tinggi_badan'       => 165,
                'berat_badan'        => 55,
                'program_pendidikan' => 'Paket B',
                'tingkat_kelas'      => '9',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 7',
                'diterima_di_kelompok' => 'Paket B Terpadu',
                'diterima_di_tanggal'=> '2023-07-17',
                'pendidikan_sebelumnya_lulusan' => 'SD Negeri Siliwangi 1',
                'pendidikan_sebelumnya_nomor_sttb' => 'DN-02/SD/2023/12093',
                'pendidikan_sebelumnya_tanggal_sttb' => '2023-06-10',
                'nama_ayah'          => 'Rahmat Hidayat',
                'tempat_lahir_ayah'  => 'Jakarta',
                'tanggal_lahir_ayah' => '1979-11-12',
                'agama_ayah'         => 'Islam',
                'kewarganegaraan_ayah' => 'WNI',
                'pekerjaan_ayah'     => 'Karyawan Swasta',
                'penghasilan_ayah'   => 'Rp 5.500.000',
                'pendidikan_ayah'    => 'Diploma 3',
                'alamat_ayah'        => 'Jl. Raya Tajur No. 88, Kota Bogor',
                'telepon_ayah'       => '081298765404',
                'status_hidup_ayah'  => 'Masih Hidup',
                'nama_ibu'           => 'Ratna Dewi',
                'tempat_lahir_ibu'   => 'Bogor',
                'tanggal_lahir_ibu'  => '1982-04-25',
                'agama_ibu'          => 'Islam',
                'kewarganegaraan_ibu'=> 'WNI',
                'pekerjaan_ibu'      => 'Guru PAUD',
                'penghasilan_ibu'    => 'Rp 1.800.000',
                'pendidikan_ibu'     => 'Sarjana (S1)',
                'alamat_ibu'         => 'Jl. Raya Tajur No. 88, Kota Bogor',
                'telepon_ibu'        => '081298765405',
                'status_hidup_ibu'   => 'Masih Hidup',
                'hobi_kesenian'      => 'Kaligrafi Islam',
                'hobi_olahraga'      => 'Catur dan Bulu Tangkis',
                'hobi_organisasi'    => 'Anggota Pramuka Penegak PKBM',
                'rombel'             => $rombelB,
            ],
            [
                'nama_lengkap'       => 'Dewi Lestari Anggraeni',
                'nama_panggilan'     => 'Dewi',
                'nama_pengguna'      => 'dewilestari',
                'email'              => 'dewi.lestari@siswa.simpikat.sch.id',
                'ortu_pengguna'      => 'ortu.dewilestari',
                'ortu_email'         => 'bambang.ortu@simpikat.sch.id',
                'nisn'               => '0091234504',
                'nik'                => '3201016211090004',
                'jenis_kelamin'      => 'P',
                'tempat_lahir'       => 'Bandung',
                'tanggal_lahir'      => '2009-11-22',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'WNI',
                'anak_keberapa'      => 3,
                'jumlah_saudara_kandung' => 3,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia, Sunda',
                'alamat_lengkap'     => 'Jl. Pahlawan Gg. Kelinci No. 5, RT 03/RW 04, Kel. Empang, Kec. Bogor Selatan, Kota Bogor 16132',
                'tinggal_dengan'     => 'Orang Tua',
                'jarak_sekolah'      => '3 km',
                'nomor_wa'           => '081234567804',
                'golongan_darah'     => 'AB',
                'tinggi_badan'       => 152,
                'berat_badan'        => 44,
                'program_pendidikan' => 'Paket B',
                'tingkat_kelas'      => '9',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => false,
                'diterima_di_tingkat'=> 'Kelas 8',
                'diterima_di_kelompok' => 'Paket B Pindahan',
                'diterima_di_tanggal'=> '2024-07-15',
                'pindahan_dari_sekolah'=> 'SMP Terbuka Cimahi',
                'pindahan_alasan'    => 'Mengikuti orang tua pindah tugas kerja ke Kota Bogor',
                'nama_ayah'          => 'Bambang Irawan',
                'pekerjaan_ayah'     => 'PNS / ASN',
                'penghasilan_ayah'   => 'Rp 6.000.000',
                'pendidikan_ayah'    => 'Sarjana (S1)',
                'nama_ibu'           => 'Endang Sulastri',
                'pekerjaan_ibu'      => 'PNS Guru',
                'penghasilan_ibu'    => 'Rp 5.000.000',
                'pendidikan_ibu'     => 'Sarjana (S1)',
                'hobi_kesenian'      => 'Tari Tradisional Jaipong',
                'hobi_olahraga'      => 'Renang',
                'rombel'             => $rombelB,
            ],
            [
                'nama_lengkap'       => 'Muhammad Rizky Pratama',
                'nama_panggilan'     => 'Rizky',
                'nama_pengguna'      => 'rizkypratama',
                'email'              => 'rizky.pratama@siswa.simpikat.sch.id',
                'ortu_pengguna'      => 'ortu.rizkypratama',
                'ortu_email'         => 'iskandar.ortu@simpikat.sch.id',
                'nisn'               => '0111234505',
                'nik'                => '3201010507110005',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Bogor',
                'tanggal_lahir'      => '2011-07-05',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'WNI',
                'anak_keberapa'      => 1,
                'jumlah_saudara_kandung' => 0,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia',
                'alamat_lengkap'     => 'Jl. Dr. Semeru No. 104, Kel. Menteng, Kec. Bogor Barat, Kota Bogor, Jawa Barat 16111',
                'tinggal_dengan'     => 'Orang Tua',
                'jarak_sekolah'      => '2.5 km',
                'nomor_wa'           => '081234567805',
                'golongan_darah'     => 'O',
                'tinggi_badan'       => 145,
                'berat_badan'        => 39,
                'program_pendidikan' => 'Paket A',
                'tingkat_kelas'      => '6',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 4',
                'diterima_di_kelompok' => 'Paket A Komunitas Belajar',
                'diterima_di_tanggal'=> '2023-07-17',
                'pendidikan_sebelumnya_lulusan' => 'SD Islam Terpadu Bogor (Kelas 3)',
                'nama_ayah'          => 'Iskandar Zulkarnaen',
                'pekerjaan_ayah'     => 'Mekanik Bengkel Mobil',
                'penghasilan_ayah'   => 'Rp 3.500.000',
                'pendidikan_ayah'    => 'SMK Teknik',
                'nama_ibu'           => 'Yuliana',
                'pekerjaan_ibu'      => 'Ibu Rumah Tangga',
                'penghasilan_ibu'    => 'Tidak Berpenghasilan',
                'pendidikan_ibu'     => 'SMA Sederajat',
                'hobi_olahraga'      => 'Sepak Bola dan Renang',
                'hobi_kesenian'      => 'Menggambar Ilustrasi Komik',
                'rombel'             => $rombelA,
            ],
            [
                'nama_lengkap'       => 'Rina Marlina',
                'nama_panggilan'     => 'Rina',
                'nama_pengguna'      => 'rinamarlina',
                'email'              => 'rina.marlina@siswa.simpikat.sch.id',
                'ortu_pengguna'      => 'ortu.rinamarlina',
                'ortu_email'         => 'hasan.wali@simpikat.sch.id',
                'nisn'               => '0051234506',
                'nik'                => '3201014809050006',
                'jenis_kelamin'      => 'P',
                'tempat_lahir'       => 'Cianjur',
                'tanggal_lahir'      => '2005-09-08',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'WNI',
                'anak_keberapa'      => 2,
                'jumlah_saudara_kandung' => 4,
                'status_yatim'       => 'yatim_piatu',
                'bahasa_harian'      => 'Bahasa Indonesia, Sunda',
                'alamat_lengkap'     => 'Pondok Rumput Indah No. 17, Kel. Kebon Pedes, Kec. Tanah Sareal, Kota Bogor, Jawa Barat 16162',
                'tinggal_dengan'     => 'Wali',
                'jarak_sekolah'      => '3.5 km',
                'nomor_wa'           => '081234567806',
                'golongan_darah'     => 'A',
                'tinggi_badan'       => 158,
                'berat_badan'        => 50,
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '12',
                'status_siswa'       => 'lulus',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_kelompok' => 'Paket C Vokasi Wirausaha',
                'diterima_di_tanggal'=> '2022-07-18',
                'nama_wali'          => 'Hasan Basri',
                'tempat_lahir_wali'  => 'Cianjur',
                'tanggal_lahir_wali' => '1975-02-18',
                'agama_wali'         => 'Islam',
                'kewarganegaraan_wali' => 'WNI',
                'pendidikan_wali'    => 'SLTA Sederajat',
                'pekerjaan_wali'     => 'Pedagang Grosir Sembako',
                'penghasilan_wali'   => 'Rp 6.500.000',
                'alamat_wali'        => 'Pondok Rumput Indah No. 17, Kota Bogor',
                'telepon_wali'       => '081298765406',
                'akhir_pendidikan_tamat' => 'Lulus Paket C 2025',
                'akhir_pendidikan_nomor_sttb' => 'DN-02/PKBM/PKTC/2025/00045',
                'selesai_bekerja_tanggal' => '2025-08-01',
                'selesai_bekerja_perusahaan' => 'Toko Busana Muslimah Barokah (Owner)',
                'selesai_bekerja_penghasilan' => 'Rp 5.000.000',
                'rombel'             => $rombelC,
            ],
            [
                'nama_lengkap'       => 'Yusuf Maulana Hakim',
                'nama_panggilan'     => 'Yusuf',
                'nama_pengguna'      => 'yusufmaulana',
                'email'              => 'yusuf.maulana@siswa.simpikat.sch.id',
                'ortu_pengguna'      => 'ortu.yusufmaulana',
                'ortu_email'         => 'lukman.ortu@simpikat.sch.id',
                'nisn'               => '0061234507',
                'nik'                => '3201011401060007',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Bogor',
                'tanggal_lahir'      => '2006-01-14',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'WNI',
                'anak_keberapa'      => 1,
                'jumlah_saudara_kandung' => 2,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia',
                'alamat_lengkap'     => 'Jl. Pahlawan No. 23, RT 01/RW 02, Kel. Bondongan, Kec. Bogor Selatan, Kota Bogor 16131',
                'tinggal_dengan'     => 'Orang Tua',
                'jarak_sekolah'      => '1 km',
                'nomor_wa'           => '081234567807',
                'golongan_darah'     => 'B',
                'tinggi_badan'       => 170,
                'berat_badan'        => 62,
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '11',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => false,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_tanggal'=> '2024-07-15',
                'pendidikan_sebelumnya_lulusan' => 'SMP Negeri 9 Bogor',
                'nama_ayah'          => 'Lukman Hakim',
                'pekerjaan_ayah'     => 'Mitra Pengemudi Daring',
                'penghasilan_ayah'   => 'Rp 3.500.000',
                'pendidikan_ayah'    => 'SLTA Sederajat',
                'nama_ibu'           => 'Khotimah',
                'pekerjaan_ibu'      => 'Penjahit Pakaian',
                'penghasilan_ibu'    => 'Rp 1.500.000',
                'pendidikan_ibu'     => 'SLTP Sederajat',
                'hobi_kesenian'      => 'Fotografi Ponsel',
                'hobi_olahraga'      => 'Voli dan Lari Santai',
                'rombel'             => $rombelC,
            ],
            [
                'nama_lengkap'       => 'Anisa Fitriani',
                'nama_panggilan'     => 'Anisa',
                'nama_pengguna'      => 'anisafitriani',
                'email'              => 'anisa.fitriani@siswa.simpikat.sch.id',
                'ortu_pengguna'      => 'ortu.anisafitriani',
                'ortu_email'         => 'dedi.ortu@simpikat.sch.id',
                'nisn'               => '0071234508',
                'nik'                => '3201016712070008',
                'jenis_kelamin'      => 'P',
                'tempat_lahir'       => 'Depok',
                'tanggal_lahir'      => '2007-12-27',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'WNI',
                'anak_keberapa'      => 2,
                'jumlah_saudara_kandung' => 2,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia',
                'alamat_lengkap'     => 'Komplek Griya Indah Blok C No. 8, Kel. Kedunghalang, Kec. Bogor Utara, Kota Bogor 16158',
                'tinggal_dengan'     => 'Orang Tua',
                'jarak_sekolah'      => '4.5 km',
                'nomor_wa'           => '081234567808',
                'golongan_darah'     => 'O',
                'tinggi_badan'       => 155,
                'berat_badan'        => 47,
                'program_pendidikan' => 'Paket B',
                'tingkat_kelas'      => '8',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 7',
                'diterima_di_tanggal'=> '2024-07-15',
                'pendidikan_sebelumnya_lulusan' => 'SD Negeri Kedunghalang 2',
                'nama_ayah'          => 'Dedi Suryadi',
                'pekerjaan_ayah'     => 'Petugas Keamanan Satpam',
                'penghasilan_ayah'   => 'Rp 3.800.000',
                'pendidikan_ayah'    => 'SLTA Sederajat',
                'nama_ibu'           => 'Maimunah',
                'pekerjaan_ibu'      => 'Ibu Rumah Tangga',
                'penghasilan_ibu'    => 'Tidak Berpenghasilan',
                'pendidikan_ibu'     => 'SLTA Sederajat',
                'hobi_kesenian'      => 'Seni Kriya Tangan',
                'hobi_olahraga'      => 'Bulu Tangkis',
                'rombel'             => $rombelB,
            ],
            [
                'nama_lengkap'       => 'Kevin Aditya Nugraha',
                'nama_panggilan'     => 'Kevin',
                'nama_pengguna'      => 'kevinaditya',
                'email'              => 'kevin.aditya@siswa.simpikat.sch.id',
                'ortu_pengguna'      => 'ortu.kevinaditya',
                'ortu_email'         => 'johan.ortu@simpikat.sch.id',
                'nisn'               => '0051234509',
                'nik'                => '3201012304050009',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Jakarta',
                'tanggal_lahir'      => '2005-04-23',
                'agama'              => 'Kristen Protestan',
                'kewarganegaraan'    => 'WNI',
                'anak_keberapa'      => 1,
                'jumlah_saudara_kandung' => 1,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia, Inggris',
                'alamat_lengkap'     => 'Jl. Suryakencana No. 210, Kel. Babakan Pasar, Kec. Bogor Tengah, Kota Bogor 16126',
                'tinggal_dengan'     => 'Orang Tua',
                'jarak_sekolah'      => '1.8 km',
                'nomor_wa'           => '081234567809',
                'golongan_darah'     => 'B',
                'tinggi_badan'       => 173,
                'berat_badan'        => 65,
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '12',
                'status_siswa'       => 'lulus',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_tanggal'=> '2023-07-17',
                'pendidikan_sebelumnya_lulusan' => 'SMP Regina Pacis Bogor',
                'nama_ayah'          => 'Johan Nugraha',
                'pekerjaan_ayah'     => 'Pengusaha Kuliner Resto',
                'penghasilan_ayah'   => 'Rp 10.000.000',
                'pendidikan_ayah'    => 'Sarjana (S1)',
                'nama_ibu'           => 'Maria Magdalena',
                'pekerjaan_ibu'      => 'Akuntan Perusahaan',
                'penghasilan_ibu'    => 'Rp 8.000.000',
                'pendidikan_ibu'     => 'Sarjana (S1)',
                'hobi_kesenian'      => 'Desain Grafis dan Video Editing',
                'hobi_olahraga'      => 'Basket dan Tenis Meja',
                'akhir_pendidikan_tamat' => 'Lulus Paket C MIPA 2026',
                'akhir_pendidikan_nomor_sttb' => 'DN-02/PKBM/PKTC/2026/00089',
                'selesai_melanjutkan_di' => 'Institut Bisnis dan Informatika Kesatuan (S1 Akuntansi)',
                'rombel'             => $rombelC,
            ],
            [
                'nama_lengkap'       => 'Farhan Saputra',
                'nama_panggilan'     => 'Farhan',
                'nama_pengguna'      => 'farhansaputra',
                'email'              => 'farhan.saputra@siswa.simpikat.sch.id',
                'ortu_pengguna'      => 'ortu.farhansaputra',
                'ortu_email'         => 'sugeng.ortu@simpikat.sch.id',
                'nisn'               => '0061234510',
                'nik'                => '3201011110060010',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Bogor',
                'tanggal_lahir'      => '2006-10-11',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'WNI',
                'anak_keberapa'      => 2,
                'jumlah_saudara_kandung' => 3,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia',
                'alamat_lengkap'     => 'Kampung Muara RT 03/RW 07, Kel. Pasir Jaya, Kec. Bogor Barat, Kota Bogor 16119',
                'tinggal_dengan'     => 'Orang Tua',
                'jarak_sekolah'      => '3 km',
                'nomor_wa'           => '081234567810',
                'golongan_darah'     => 'O',
                'tinggi_badan'       => 167,
                'berat_badan'        => 56,
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '11',
                'status_siswa'       => 'mutasi',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_tanggal'=> '2024-07-15',
                'pendidikan_sebelumnya_lulusan' => 'SMP Negeri 4 Bogor',
                'meninggalkan_sekolah_tanggal' => '2025-11-10',
                'meninggalkan_sekolah_alasan'  => 'Pindah domisili mengikuti orang tua dan mutasi ke PKBM Karya Mandiri Bekasi',
                'nama_ayah'          => 'Sugeng Riyadi',
                'pekerjaan_ayah'     => 'Buruh Pabrik Manufaktur',
                'penghasilan_ayah'   => 'Rp 3.800.000',
                'pendidikan_ayah'    => 'SLTA Sederajat',
                'nama_ibu'           => 'Sulastri',
                'pekerjaan_ibu'      => 'Ibu Rumah Tangga',
                'penghasilan_ibu'    => 'Tidak Berpenghasilan',
                'pendidikan_ibu'     => 'SLTA Sederajat',
                'hobi_kesenian'      => 'Membaca Buku Sejarah',
                'hobi_olahraga'      => 'Futsal',
                'rombel'             => $rombelC,
            ],
        ];

        DB::beginTransaction();

        try {
            foreach ($dataSiswa as $index => $item) {
                $nomorUrut = str_pad((string)($index + 1), 5, '0', STR_PAD_LEFT);
                $nomorReg = 'REG-2026-' . $nomorUrut;

                // 1. Akun Pengguna Warga Belajar (Murid)
                $userSiswa = Pengguna::firstOrCreate(
                    ['nama_pengguna' => $item['nama_pengguna']],
                    [
                        'nama'       => $item['nama_lengkap'],
                        'email'      => $item['email'],
                        'kata_sandi' => Hash::make('12345678'),
                        'peran'      => 'murid',
                        'status'     => $item['status_siswa'] === 'aktif' ? 'aktif' : 'aktif',
                    ]
                );
                $userSiswa->syncRoles(['murid']);

                // 2. Akun Pengguna Orang Tua / Wali
                $userOrtu = Pengguna::firstOrCreate(
                    ['nama_pengguna' => $item['ortu_pengguna']],
                    [
                        'nama'       => $item['nama_ayah'] ?? ($item['nama_wali'] ?? 'Orang Tua / Wali'),
                        'email'      => $item['ortu_email'],
                        'kata_sandi' => Hash::make('12345678'),
                        'peran'      => 'orang_tua',
                        'status'     => 'aktif',
                    ]
                );
                $userOrtu->syncRoles(['orang_tua']);

                // 3. Data Register Abadi Buku Induk Warga Belajar
                $siswaData = [
                    'pengguna_id'        => $userSiswa->id,
                    'wali_id'            => $userOrtu->id,
                    'nomor_register'     => $nomorReg,
                    'nomor_induk'        => 'IND-2026-' . str_pad((string)($index + 1), 4, '0', STR_PAD_LEFT),
                    'nisn'               => $item['nisn'],
                    'nik'                => $item['nik'],
                    'nama_lengkap'       => $item['nama_lengkap'],
                    'nama_panggilan'     => $item['nama_panggilan'] ?? null,
                    'jenis_kelamin'      => $item['jenis_kelamin'],
                    'tempat_lahir'       => $item['tempat_lahir'],
                    'tanggal_lahir'      => $item['tanggal_lahir'],
                    'agama'              => $item['agama'],
                    'kewarganegaraan'    => $item['kewarganegaraan'],
                    'anak_keberapa'      => $item['anak_keberapa'] ?? 1,
                    'jumlah_saudara_kandung' => $item['jumlah_saudara_kandung'] ?? 0,
                    'jumlah_saudara_tiri'=> $item['jumlah_saudara_tiri'] ?? 0,
                    'jumlah_saudara_angkat' => $item['jumlah_saudara_angkat'] ?? 0,
                    'status_yatim'       => $item['status_yatim'] ?? 'tidak',
                    'bahasa_harian'      => $item['bahasa_harian'] ?? 'Bahasa Indonesia',
                    'alamat_lengkap'     => $item['alamat_lengkap'],
                    'tinggal_dengan'     => $item['tinggal_dengan'] ?? 'Orang Tua',
                    'jarak_sekolah'      => $item['jarak_sekolah'] ?? '2 km',
                    'nomor_wa'           => $item['nomor_wa'],
                    'email'              => $item['email'],
                    'golongan_darah'     => $item['golongan_darah'] ?? 'O',
                    'tinggi_badan'       => $item['tinggi_badan'] ?? 160,
                    'berat_badan'        => $item['berat_badan'] ?? 50,
                    'penyakit_diderita'  => $item['penyakit_diderita'] ?? 'Tidak ada',
                    'kelainan_jasmani'   => $item['kelainan_jasmani'] ?? 'Tidak ada',
                    'program_pendidikan' => $item['program_pendidikan'],
                    'tingkat_kelas'      => $item['tingkat_kelas'],
                    'status_siswa'       => $item['status_siswa'],
                    'is_dikunci'         => $item['is_dikunci'],
                    'dikunci_pada'       => $item['is_dikunci'] ? now() : null,
                    'diterima_di_tingkat'=> $item['diterima_di_tingkat'] ?? null,
                    'diterima_di_kelompok' => $item['diterima_di_kelompok'] ?? null,
                    'diterima_di_jurusan'=> $item['diterima_di_jurusan'] ?? null,
                    'diterima_di_tanggal'=> $item['diterima_di_tanggal'] ?? '2024-07-15',
                    'pendidikan_sebelumnya_lulusan' => $item['pendidikan_sebelumnya_lulusan'] ?? null,
                    'pendidikan_sebelumnya_nomor_sttb' => $item['pendidikan_sebelumnya_nomor_sttb'] ?? null,
                    'pendidikan_sebelumnya_tanggal_sttb' => $item['pendidikan_sebelumnya_tanggal_sttb'] ?? null,
                    'pendidikan_sebelumnya_lama_belajar' => $item['pendidikan_sebelumnya_lama_belajar'] ?? '3 Tahun',
                    'pindahan_dari_sekolah' => $item['pindahan_dari_sekolah'] ?? null,
                    'pindahan_alasan'    => $item['pindahan_alasan'] ?? null,
                    'nama_ayah'          => $item['nama_ayah'] ?? null,
                    'tempat_lahir_ayah'  => $item['tempat_lahir_ayah'] ?? null,
                    'tanggal_lahir_ayah' => $item['tanggal_lahir_ayah'] ?? null,
                    'agama_ayah'         => $item['agama_ayah'] ?? 'Islam',
                    'kewarganegaraan_ayah' => $item['kewarganegaraan_ayah'] ?? 'WNI',
                    'pekerjaan_ayah'     => $item['pekerjaan_ayah'] ?? null,
                    'penghasilan_ayah'   => $item['penghasilan_ayah'] ?? null,
                    'pendidikan_ayah'    => $item['pendidikan_ayah'] ?? null,
                    'alamat_ayah'        => $item['alamat_ayah'] ?? null,
                    'telepon_ayah'       => $item['telepon_ayah'] ?? null,
                    'status_hidup_ayah'  => $item['status_hidup_ayah'] ?? 'Masih Hidup',
                    'nama_ibu'           => $item['nama_ibu'] ?? null,
                    'tempat_lahir_ibu'   => $item['tempat_lahir_ibu'] ?? null,
                    'tanggal_lahir_ibu'  => $item['tanggal_lahir_ibu'] ?? null,
                    'agama_ibu'          => $item['agama_ibu'] ?? 'Islam',
                    'kewarganegaraan_ibu'=> $item['kewarganegaraan_ibu'] ?? 'WNI',
                    'pekerjaan_ibu'      => $item['pekerjaan_ibu'] ?? null,
                    'penghasilan_ibu'    => $item['penghasilan_ibu'] ?? null,
                    'pendidikan_ibu'     => $item['pendidikan_ibu'] ?? null,
                    'alamat_ibu'         => $item['alamat_ibu'] ?? null,
                    'telepon_ibu'        => $item['telepon_ibu'] ?? null,
                    'status_hidup_ibu'   => $item['status_hidup_ibu'] ?? 'Masih Hidup',
                    'nama_wali'          => $item['nama_wali'] ?? null,
                    'tempat_lahir_wali'  => $item['tempat_lahir_wali'] ?? null,
                    'tanggal_lahir_wali' => $item['tanggal_lahir_wali'] ?? null,
                    'agama_wali'         => $item['agama_wali'] ?? null,
                    'kewarganegaraan_wali' => $item['kewarganegaraan_wali'] ?? null,
                    'pendidikan_wali'    => $item['pendidikan_wali'] ?? null,
                    'pekerjaan_wali'     => $item['pekerjaan_wali'] ?? null,
                    'penghasilan_wali'   => $item['penghasilan_wali'] ?? null,
                    'alamat_wali'        => $item['alamat_wali'] ?? null,
                    'telepon_wali'       => $item['telepon_wali'] ?? null,
                    'nomor_wa_orangtua'  => $item['telepon_ayah'] ?? ($item['telepon_ibu'] ?? ($item['telepon_wali'] ?? null)),
                    'hobi_kesenian'      => $item['hobi_kesenian'] ?? 'Membaca',
                    'hobi_olahraga'      => $item['hobi_olahraga'] ?? 'Lari Santai',
                    'hobi_organisasi'    => $item['hobi_organisasi'] ?? null,
                    'perkembangan_beasiswa' => $item['perkembangan_beasiswa'] ?? null,
                    'meninggalkan_sekolah_tanggal' => $item['meninggalkan_sekolah_tanggal'] ?? null,
                    'meninggalkan_sekolah_alasan'  => $item['meninggalkan_sekolah_alasan'] ?? null,
                    'akhir_pendidikan_tamat' => $item['akhir_pendidikan_tamat'] ?? null,
                    'akhir_pendidikan_nomor_sttb' => $item['akhir_pendidikan_nomor_sttb'] ?? null,
                    'selesai_melanjutkan_di' => $item['selesai_melanjutkan_di'] ?? null,
                    'selesai_bekerja_tanggal' => $item['selesai_bekerja_tanggal'] ?? null,
                    'selesai_bekerja_perusahaan' => $item['selesai_bekerja_perusahaan'] ?? null,
                    'selesai_bekerja_penghasilan' => $item['selesai_bekerja_penghasilan'] ?? null,
                    'catatan_prestasi'   => $item['catatan_prestasi'] ?? null,
                    'lain_lain'          => 'Data Warga Belajar ini tercatat secara permanen dan sah pada Buku Induk Register Abadi SIMPIKAT berstandar Kemendikbudristek.',
                ];

                $pesertaDidik = PesertaDidik::updateOrCreate(
                    ['nomor_register' => $nomorReg],
                    $siswaData
                );

                // 4. Seed Dokumen Persyaratan Siswa
                $dokumenDefault = [
                    ['jenis_dokumen' => 'ijazah', 'nama_berkas' => 'Salinan Ijazah Pendidikan Sebelumnya Terlegalisir', 'path_berkas' => 'dokumen_siswa/ijazah_contoh.pdf', 'format_berkas' => 'pdf'],
                    ['jenis_dokumen' => 'kk',     'nama_berkas' => 'Salinan Kartu Keluarga (KK) Resmi',                  'path_berkas' => 'dokumen_siswa/kk_contoh.pdf',     'format_berkas' => 'pdf'],
                    ['jenis_dokumen' => 'akta',   'nama_berkas' => 'Salinan Akta Kelahiran Warga Belajar',               'path_berkas' => 'dokumen_siswa/akta_contoh.pdf',   'format_berkas' => 'pdf'],
                    ['jenis_dokumen' => 'ktp',    'nama_berkas' => 'Salinan KTP Orang Tua / Wali / Siswa',               'path_berkas' => 'dokumen_siswa/ktp_contoh.pdf',    'format_berkas' => 'pdf'],
                ];
                foreach ($dokumenDefault as $dok) {
                    DokumenPesertaDidik::firstOrCreate(
                        [
                            'peserta_didik_id' => $pesertaDidik->id,
                            'jenis_dokumen'    => $dok['jenis_dokumen'],
                        ],
                        [
                            'nama_berkas'      => $dok['nama_berkas'],
                            'path_berkas'      => $dok['path_berkas'],
                            'format_berkas'    => $dok['format_berkas'],
                        ]
                    );
                }

                // 5. Buat Rapor Akademik & Nilai untuk Siswa
                $rombelTarget = $item['rombel'] ?? $rombelC;
                $rapor = RaporAkademik::firstOrCreate(
                    [
                        'peserta_didik_id' => $pesertaDidik->id,
                        'tahun_ajaran_id'  => $tahunAjaranAktif->id,
                    ],
                    [
                        'rombel_id'           => $rombelTarget->id,
                        'hadir'               => rand(16, 20),
                        'sakit'               => rand(0, 2),
                        'izin'                => rand(0, 2),
                        'alpa'                => 0,
                        'catatan_wali'        => "Ananda {$item['nama_lengkap']} menunjukkan disiplin belajar, kemandirian modul, dan keaktifan tutorial yang sangat baik.",
                        'keputusan_akhir'     => $item['status_siswa'] === 'lulus' ? 'Lulus dan Memenuhi Standar Kompetensi Lulusan (SKL)' : 'Lanjut ke Semester Berikutnya',
                        'is_terbit'           => true,
                        'tanggal_terbit'      => '2025-12-20',
                    ]
                );

                // 6. Rincian Nilai Akademik Tiap Mata Pelajaran
                foreach ($mapelList as $mapel) {
                    $nilaiPengetahuan   = rand(76, 94);
                    $nilaiKeterampilan  = rand(78, 96);
                    $predikatP          = $nilaiPengetahuan >= 88 ? 'A' : ($nilaiPengetahuan >= 78 ? 'B' : ($nilaiPengetahuan >= 68 ? 'C' : 'D'));
                    $predikatK          = $nilaiKeterampilan >= 88 ? 'A' : ($nilaiKeterampilan >= 78 ? 'B' : ($nilaiKeterampilan >= 68 ? 'C' : 'D'));

                    NilaiAkademik::updateOrCreate(
                        [
                            'rapor_akademik_id' => $rapor->id,
                            'mata_pelajaran_id' => $mapel->id,
                        ],
                        [
                            'tutor_id'              => $tutorUser->id,
                            'nilai_pengetahuan'     => $nilaiPengetahuan,
                            'predikat_pengetahuan'  => $predikatP,
                            'nilai_keterampilan'    => $nilaiKeterampilan,
                            'predikat_keterampilan' => $predikatK,
                            'nilai_sikap'           => 'A',
                            'sikap_dalam_mapel'     => 'A',
                            'sikap_antar_mapel'     => 'A',
                            'deskripsi_capaian'     => "Telah menguasai seluruh capaian pembelajaran pada mata pelajaran {$mapel->nama_mapel} dengan sangat memuaskan.",
                        ]
                    );
                }

                // 7. Riwayat Audit & Pemeriksaan Buku Induk oleh Kepala PKBM
                PemeriksaanBukuInduk::firstOrCreate(
                    [
                        'peserta_didik_id'    => $pesertaDidik->id,
                        'tanggal_pemeriksaan' => '2025-08-01',
                    ],
                    [
                        'pemeriksa_id'        => $adminUser->id,
                        'jabatan_pemeriksa'   => 'Kepala Satuan Pendidikan PKBM',
                        'catatan_pemeriksaan' => 'Data dan berkas pendukung pada Buku Induk Register Abadi telah diverifikasi sah, akurat, dan sesuai dokumen ijazah/akta kelahiran.',
                    ]
                );
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}

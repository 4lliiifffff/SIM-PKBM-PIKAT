<?php

declare(strict_types=1);

namespace Database\Seeders;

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
    public function run(): void
    {
        // Pastikan role peserta_didik tersedia
        Role::firstOrCreate(['name' => 'peserta_didik', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);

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

        $tutorUser = Pengguna::where('peran', 'tutor')->first();
        $adminUser = Pengguna::whereIn('peran', ['super_admin', 'admin'])->first();

        // Pastikan Rombel tersedia untuk setiap tingkatan
        $rombelA = Rombel::firstOrCreate(
            ['nama_rombel' => 'Paket A — Kelas 6 SD', 'tahun_ajaran_id' => $tahunAjaranAktif->id],
            ['program' => 'Paket A', 'tingkat' => '6', 'tutor_id' => $tutorUser?->id]
        );

        $rombelB = Rombel::firstOrCreate(
            ['nama_rombel' => 'Paket B — Kelas 9 SMP', 'tahun_ajaran_id' => $tahunAjaranAktif->id],
            ['program' => 'Paket B', 'tingkat' => '9', 'tutor_id' => $tutorUser?->id]
        );

        $rombelC = Rombel::firstOrCreate(
            ['nama_rombel' => 'Paket C — Kelas 12 SMA', 'tahun_ajaran_id' => $tahunAjaranAktif->id],
            ['program' => 'Paket C', 'tingkat' => '12', 'tutor_id' => $tutorUser?->id]
        );

        // Pastikan Mata Pelajaran tersedia dengan kolom 'kode_mapel' dan 'nama_mapel'
        $daftarMapelData = [
            ['kode' => 'PAI',    'nama' => 'Pendidikan Agama dan Budi Pekerti', 'program' => 'Paket C', 'kkm' => 75],
            ['kode' => 'PPKN',   'nama' => 'Pendidikan Pancasila dan Kewarganegaraan', 'program' => 'Paket C', 'kkm' => 75],
            ['kode' => 'BINDO',  'nama' => 'Bahasa Indonesia', 'program' => 'Paket C', 'kkm' => 70],
            ['kode' => 'MTK',    'nama' => 'Matematika', 'program' => 'Paket C', 'kkm' => 68],
            ['kode' => 'IPA',    'nama' => 'Ilmu Pengetahuan Alam', 'program' => 'Paket C', 'kkm' => 70],
            ['kode' => 'IPS',    'nama' => 'Ilmu Pengetahuan Sosial', 'program' => 'Paket C', 'kkm' => 72],
            ['kode' => 'BING',   'nama' => 'Bahasa Inggris', 'program' => 'Paket C', 'kkm' => 70],
            ['kode' => 'KTRMPL', 'nama' => 'Keterampilan Fungsional & Komputer', 'program' => 'Paket C', 'kkm' => 75],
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

        // Enroll mata pelajaran ke setiap rombel agar terdaftar di e-Rapor
        $syncMapel = [];
        foreach ($mapelList as $m) {
            $syncMapel[$m->id] = ['tutor_id' => $tutorUser?->id];
        }
        $rombelA->mataPelajaran()->sync($syncMapel);
        $rombelB->mataPelajaran()->sync($syncMapel);
        $rombelC->mataPelajaran()->sync($syncMapel);

        // 10 Data Siswa Representatif Buku Induk Lengkap (Bagian A - L)
        $dataSiswa = [
            [
                'nama_lengkap'       => 'Budi Santoso',
                'nama_panggilan'     => 'Budi',
                'nama_pengguna'      => 'budisantoso',
                'email'              => 'budi.santoso@siswa.simpikat.sch.id',
                'nisn'               => '0061234501',
                'nik'                => '3201011205060001',
                'no_kk'              => '3201011205060000',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Bogor',
                'tanggal_lahir'      => '2006-05-12',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'Indonesia',
                'anak_keberapa'      => 1,
                'jumlah_saudara_kandung' => 2,
                'jumlah_saudara_tiri'=> 0,
                'jumlah_saudara_angkat' => 0,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia, Sunda',
                'alamat_lengkap'     => 'Jl. Pajajaran No. 45, RT 02/RW 05',
                'kelurahan'          => 'Baranangsiang',
                'kecamatan'          => 'Bogor Timur',
                'kabupaten'          => 'Kota Bogor',
                'provinsi'           => 'Jawa Barat',
                'kode_pos'           => '16143',
                'tinggal_dengan'     => 'Orang Tua',
                'jarak_sekolah'      => '2 km',
                'nomor_wa'           => '6281234567801',
                'golongan_darah'     => 'O',
                'tinggi_badan'       => 168,
                'berat_badan'        => 58,
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '12',
                'status_siswa'       => 'lulus',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_kelompok' => 'Paket C Warga Belajar Mandiri',
                'diterima_di_tanggal'=> '2023-07-17',
                'pendidikan_sebelumnya_lulusan' => 'SMP Negeri 3 Bogor',
                'pendidikan_sebelumnya_nomor_sttb' => 'DN-02/DIK/SMP/2023/00192',
                'pendidikan_sebelumnya_tanggal_sttb' => '2023-06-15',
                'nama_ayah'          => 'Suparman',
                'pekerjaan_ayah'     => 'Wiraswasta',
                'penghasilan_ayah'   => 'Rp 3.000.000 - Rp 5.000.000',
                'pendidikan_ayah'    => 'SLTA Sederajat',
                'status_hidup_ayah'  => 'Masih Hidup',
                'nama_ibu'           => 'Siti Aminah',
                'pekerjaan_ibu'      => 'Ibu Rumah Tangga',
                'penghasilan_ibu'    => 'Tidak Berpenghasilan',
                'pendidikan_ibu'     => 'SLTA Sederajat',
                'status_hidup_ibu'   => 'Masih Hidup',
                'hobi_kesenian'      => 'Musik Akustik',
                'hobi_olahraga'      => 'Futsal & Bulu Tangkis',
                'hobi_organisasi'    => 'Ketua Osis PKBM 2024/2025',
                'akhir_pendidikan_tamat' => 'Tamat Belajar Paket C (Setara SMA)',
                'akhir_pendidikan_nomor_sttb' => 'DN-02/PKBM/PKTC/2026/00088',
                'selesai_melanjutkan_di' => 'Universitas Terbuka (S1 Manajemen)',
                'selesai_bekerja_perusahaan' => 'PT Sumber Rejeki Abadi (Staff Logistik)',
                'selesai_bekerja_penghasilan' => 'Rp 4.200.000',
                'rombel'             => $rombelC,
            ],
            [
                'nama_lengkap'       => 'Siti Nurhaliza',
                'nama_panggilan'     => 'Siti',
                'nama_pengguna'      => 'sitinurhaliza',
                'email'              => 'siti.nurhaliza@siswa.simpikat.sch.id',
                'nisn'               => '0071234502',
                'nik'                => '3201015508070002',
                'no_kk'              => '3201015508070000',
                'jenis_kelamin'      => 'P',
                'tempat_lahir'       => 'Sukabumi',
                'tanggal_lahir'      => '2007-08-15',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'Indonesia',
                'anak_keberapa'      => 2,
                'jumlah_saudara_kandung' => 3,
                'status_yatim'       => 'yatim',
                'bahasa_harian'      => 'Bahasa Indonesia, Sunda',
                'alamat_lengkap'     => 'Kampung Babakan No. 12, RT 01/RW 03',
                'kelurahan'          => 'Ciawi',
                'kecamatan'          => 'Ciawi',
                'kabupaten'          => 'Kabupaten Bogor',
                'provinsi'           => 'Jawa Barat',
                'kode_pos'           => '16720',
                'tinggal_dengan'     => 'Ibu Kandung',
                'jarak_sekolah'      => '4 km',
                'nomor_wa'           => '6281234567802',
                'golongan_darah'     => 'A',
                'tinggi_badan'       => 156,
                'berat_badan'        => 48,
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '12',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => false,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_kelompok' => 'Paket C Reguler',
                'diterima_di_tanggal'=> '2023-07-17',
                'pendidikan_sebelumnya_lulusan' => 'MTs Nurul Huda',
                'nama_ayah'          => 'Alm. Hendra Gunawan',
                'pekerjaan_ayah'     => 'Meninggal Dunia',
                'status_hidup_ayah'  => 'Meninggal Dunia (2019)',
                'nama_ibu'           => 'Nurhayati',
                'pekerjaan_ibu'      => 'Pedagang Kue',
                'penghasilan_ibu'    => 'Rp 1.500.000 - Rp 2.500.000',
                'pendidikan_ibu'     => 'SLTP Sederajat',
                'hobi_kesenian'      => 'Menjahit & Tata Busana',
                'perkembangan_beasiswa' => 'Penerima Beasiswa PIP PKBM 2024 & 2025',
                'rombel'             => $rombelC,
            ],
            [
                'nama_lengkap'       => 'Ahmad Fauzi Rahman',
                'nama_panggilan'     => 'Fauzi',
                'nama_pengguna'      => 'ahmadfauzi',
                'email'              => 'ahmad.fauzi@siswa.simpikat.sch.id',
                'nisn'               => '0081234503',
                'nik'                => '3201011903080003',
                'no_kk'              => '3201011903080000',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Jakarta',
                'tanggal_lahir'      => '2008-03-19',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'Indonesia',
                'anak_keberapa'      => 1,
                'jumlah_saudara_kandung' => 1,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia',
                'alamat_lengkap'     => 'Jl. Raya Tajur No. 88, RT 04/RW 02',
                'kelurahan'          => 'Tajur',
                'kecamatan'          => 'Bogor Selatan',
                'kabupaten'          => 'Kota Bogor',
                'provinsi'           => 'Jawa Barat',
                'kode_pos'           => '16134',
                'tinggal_dengan'     => 'Orang Tua',
                'jarak_sekolah'      => '1.5 km',
                'nomor_wa'           => '6281234567803',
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
                'nama_ayah'          => 'Rahmat Hidayat',
                'pekerjaan_ayah'     => 'Karyawan Swasta',
                'penghasilan_ayah'   => 'Rp 4.000.000 - Rp 6.000.000',
                'pendidikan_ayah'    => 'Diploma 3',
                'nama_ibu'           => 'Ratna Dewi',
                'pekerjaan_ibu'      => 'Guru PAUD',
                'penghasilan_ibu'    => 'Rp 1.500.000',
                'pendidikan_ibu'     => 'Sarjana (S1)',
                'hobi_olahraga'      => 'Catur & Bulutangkis',
                'rombel'             => $rombelB,
            ],
            [
                'nama_lengkap'       => 'Dewi Lestari Anggraeni',
                'nama_panggilan'     => 'Dewi',
                'nama_pengguna'      => 'dewilestari',
                'email'              => 'dewi.lestari@siswa.simpikat.sch.id',
                'nisn'               => '0091234504',
                'nik'                => '3201016211090004',
                'no_kk'              => '3201016211090000',
                'jenis_kelamin'      => 'P',
                'tempat_lahir'       => 'Bandung',
                'tanggal_lahir'      => '2009-11-22',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'Indonesia',
                'anak_keberapa'      => 3,
                'jumlah_saudara_kandung' => 3,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia, Sunda',
                'alamat_lengkap'     => 'Jl. Pahlawan Gg. Kelinci No. 5',
                'kelurahan'          => 'Empang',
                'kecamatan'          => 'Bogor Selatan',
                'kabupaten'          => 'Kota Bogor',
                'provinsi'           => 'Jawa Barat',
                'kode_pos'           => '16132',
                'tinggal_dengan'     => 'Orang Tua',
                'nomor_wa'           => '6281234567804',
                'golongan_darah'     => 'AB',
                'tinggi_badan'       => 152,
                'berat_badan'        => 44,
                'program_pendidikan' => 'Paket B',
                'tingkat_kelas'      => '9',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => false,
                'diterima_di_tingkat'=> 'Kelas 8',
                'diterima_di_kelompok' => 'Paket B Pindahan',
                'pindahan_dari_sekolah'=> 'SMP Terbuka Cimahi',
                'pindahan_alasan'    => 'Mengikuti orang tua pindah dinas kerja ke Bogor',
                'diterima_di_tanggal'=> '2024-07-15',
                'nama_ayah'          => 'Bambang Irawan',
                'pekerjaan_ayah'     => 'PNS / ASN',
                'penghasilan_ayah'   => 'Rp 5.000.000 - Rp 7.500.000',
                'nama_ibu'           => 'Endang Sulastri',
                'pekerjaan_ibu'      => 'PNS',
                'hobi_kesenian'      => 'Tari Tradisional Jaipong',
                'rombel'             => $rombelB,
            ],
            [
                'nama_lengkap'       => 'Muhammad Rizky Pratama',
                'nama_panggilan'     => 'Rizky',
                'nama_pengguna'      => 'rizkypratama',
                'email'              => 'rizky.pratama@siswa.simpikat.sch.id',
                'nisn'               => '0111234505',
                'nik'                => '3201010507110005',
                'no_kk'              => '3201010507110000',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Bogor',
                'tanggal_lahir'      => '2011-07-05',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'Indonesia',
                'anak_keberapa'      => 1,
                'jumlah_saudara_kandung' => 0,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia',
                'alamat_lengkap'     => 'Jl. Dr. Semeru No. 104',
                'kelurahan'          => 'Menteng',
                'kecamatan'          => 'Bogor Barat',
                'kabupaten'          => 'Kota Bogor',
                'provinsi'           => 'Jawa Barat',
                'kode_pos'           => '16111',
                'tinggal_dengan'     => 'Orang Tua',
                'nomor_wa'           => '6281234567805',
                'golongan_darah'     => 'O',
                'tinggi_badan'       => 145,
                'berat_badan'        => 39,
                'program_pendidikan' => 'Paket A',
                'tingkat_kelas'      => '6',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 4',
                'diterima_di_kelompok' => 'Paket A Komunitas',
                'diterima_di_tanggal'=> '2023-07-17',
                'nama_ayah'          => 'Iskandar Zulkarnaen',
                'pekerjaan_ayah'     => 'Mekanik Bengkel',
                'penghasilan_ayah'   => 'Rp 3.000.000',
                'nama_ibu'           => 'Yuliana',
                'pekerjaan_ibu'      => 'Ibu Rumah Tangga',
                'hobi_olahraga'      => 'Sepak Bola & Renang',
                'rombel'             => $rombelA,
            ],
            [
                'nama_lengkap'       => 'Rina Marlina',
                'nama_panggilan'     => 'Rina',
                'nama_pengguna'      => 'rinamarlina',
                'email'              => 'rina.marlina@siswa.simpikat.sch.id',
                'nisn'               => '0051234506',
                'nik'                => '3201014809050006',
                'no_kk'              => '3201014809050000',
                'jenis_kelamin'      => 'P',
                'tempat_lahir'       => 'Cianjur',
                'tanggal_lahir'      => '2005-09-08',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'Indonesia',
                'anak_keberapa'      => 2,
                'jumlah_saudara_kandung' => 4,
                'status_yatim'       => 'yatim_piatu',
                'bahasa_harian'      => 'Bahasa Indonesia, Sunda',
                'alamat_lengkap'     => 'Pondok Rumput Indah No. 17',
                'kelurahan'          => 'Kebon Pedes',
                'kecamatan'          => 'Tanah Sareal',
                'kabupaten'          => 'Kota Bogor',
                'provinsi'           => 'Jawa Barat',
                'kode_pos'           => '16162',
                'tinggal_dengan'     => 'Wali (Paman)',
                'nomor_wa'           => '6281234567806',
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
                'pekerjaan_wali'     => 'Pedagang Grosir',
                'penghasilan_wali'   => 'Rp 6.000.000',
                'alamat_wali'        => 'Pondok Rumput Indah No. 17, Bogor',
                'akhir_pendidikan_tamat' => 'Lulus Paket C 2025',
                'akhir_pendidikan_nomor_sttb' => 'DN-02/PKBM/PKTC/2025/00045',
                'selesai_bekerja_perusahaan' => 'Toko Busana Muslimah Barokah (Owner)',
                'rombel'             => $rombelC,
            ],
            [
                'nama_lengkap'       => 'Yusuf Maulana Hakim',
                'nama_panggilan'     => 'Yusuf',
                'nama_pengguna'      => 'yusufmaulana',
                'email'              => 'yusuf.maulana@siswa.simpikat.sch.id',
                'nisn'               => '0061234507',
                'nik'                => '3201011401060007',
                'no_kk'              => '3201011401060000',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Bogor',
                'tanggal_lahir'      => '2006-01-14',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'Indonesia',
                'anak_keberapa'      => 1,
                'jumlah_saudara_kandung' => 2,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia',
                'alamat_lengkap'     => 'Jl. Pahlawan No. 23',
                'kelurahan'          => 'Bondongan',
                'kecamatan'          => 'Bogor Selatan',
                'kabupaten'          => 'Kota Bogor',
                'provinsi'           => 'Jawa Barat',
                'kode_pos'           => '16131',
                'tinggal_dengan'     => 'Orang Tua',
                'nomor_wa'           => '6281234567807',
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '11',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => false,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_tanggal'=> '2024-07-15',
                'nama_ayah'          => 'Lukman Hakim',
                'pekerjaan_ayah'     => 'Driver Online',
                'penghasilan_ayah'   => 'Rp 3.000.000',
                'nama_ibu'           => 'Khotimah',
                'pekerjaan_ibu'      => 'Penjahit',
                'rombel'             => $rombelC,
            ],
            [
                'nama_lengkap'       => 'Anisa Fitriani',
                'nama_panggilan'     => 'Anisa',
                'nama_pengguna'      => 'anisafitriani',
                'email'              => 'anisa.fitriani@siswa.simpikat.sch.id',
                'nisn'               => '0071234508',
                'nik'                => '3201016712070008',
                'no_kk'              => '3201016712070000',
                'jenis_kelamin'      => 'P',
                'tempat_lahir'       => 'Depok',
                'tanggal_lahir'      => '2007-12-27',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'Indonesia',
                'anak_keberapa'      => 2,
                'jumlah_saudara_kandung' => 2,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia',
                'alamat_lengkap'     => 'Komplek Griya Indah Blok C No. 8',
                'kelurahan'          => 'Kedunghalang',
                'kecamatan'          => 'Bogor Utara',
                'kabupaten'          => 'Kota Bogor',
                'provinsi'           => 'Jawa Barat',
                'kode_pos'           => '16158',
                'tinggal_dengan'     => 'Orang Tua',
                'nomor_wa'           => '6281234567808',
                'program_pendidikan' => 'Paket B',
                'tingkat_kelas'      => '8',
                'status_siswa'       => 'aktif',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 7',
                'diterima_di_tanggal'=> '2024-07-15',
                'nama_ayah'          => 'Dedi Suryadi',
                'pekerjaan_ayah'     => 'Satpam / Security',
                'penghasilan_ayah'   => 'Rp 3.500.000',
                'nama_ibu'           => 'Maimunah',
                'pekerjaan_ibu'      => 'Ibu Rumah Tangga',
                'rombel'             => $rombelB,
            ],
            [
                'nama_lengkap'       => 'Kevin Aditya Nugraha',
                'nama_panggilan'     => 'Kevin',
                'nama_pengguna'      => 'kevinaditya',
                'email'              => 'kevin.aditya@siswa.simpikat.sch.id',
                'nisn'               => '0051234509',
                'nik'                => '3201012304050009',
                'no_kk'              => '3201012304050000',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Jakarta',
                'tanggal_lahir'      => '2005-04-23',
                'agama'              => 'Kristen Protestan',
                'kewarganegaraan'    => 'Indonesia',
                'anak_keberapa'      => 1,
                'jumlah_saudara_kandung' => 1,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia, Inggris',
                'alamat_lengkap'     => 'Jl. Suryakencana No. 210',
                'kelurahan'          => 'Babakan Pasar',
                'kecamatan'          => 'Bogor Tengah',
                'kabupaten'          => 'Kota Bogor',
                'provinsi'           => 'Jawa Barat',
                'kode_pos'           => '16126',
                'tinggal_dengan'     => 'Orang Tua',
                'nomor_wa'           => '6281234567809',
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '12',
                'status_siswa'       => 'lulus',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_tanggal'=> '2023-07-17',
                'nama_ayah'          => 'Johan Nugraha',
                'pekerjaan_ayah'     => 'Pengusaha Kuliner',
                'penghasilan_ayah'   => 'Rp 8.000.000',
                'nama_ibu'           => 'Maria Magdalena',
                'pekerjaan_ibu'      => 'Akuntan',
                'akhir_pendidikan_tamat' => 'Lulus Paket C MIPA 2026',
                'akhir_pendidikan_nomor_sttb' => 'DN-02/PKBM/PKTC/2026/00089',
                'selesai_melanjutkan_di' => 'Institut Bisnis & Informatika Kesatuan (S1 Akuntansi)',
                'rombel'             => $rombelC,
            ],
            [
                'nama_lengkap'       => 'Farhan Saputra',
                'nama_panggilan'     => 'Farhan',
                'nama_pengguna'      => 'farhansaputra',
                'email'              => 'farhan.saputra@siswa.simpikat.sch.id',
                'nisn'               => '0061234510',
                'nik'                => '3201011110060010',
                'no_kk'              => '3201011110060000',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Bogor',
                'tanggal_lahir'      => '2006-10-11',
                'agama'              => 'Islam',
                'kewarganegaraan'    => 'Indonesia',
                'anak_keberapa'      => 2,
                'jumlah_saudara_kandung' => 3,
                'status_yatim'       => 'tidak',
                'bahasa_harian'      => 'Bahasa Indonesia',
                'alamat_lengkap'     => 'Kampung Muara RT 03/RW 07',
                'kelurahan'          => 'Pasir Jaya',
                'kecamatan'          => 'Bogor Barat',
                'kabupaten'          => 'Kota Bogor',
                'provinsi'           => 'Jawa Barat',
                'kode_pos'           => '16119',
                'tinggal_dengan'     => 'Orang Tua',
                'nomor_wa'           => '6281234567810',
                'program_pendidikan' => 'Paket C',
                'tingkat_kelas'      => '11',
                'status_siswa'       => 'mutasi',
                'is_dikunci'         => true,
                'diterima_di_tingkat'=> 'Kelas 10',
                'diterima_di_tanggal'=> '2024-07-15',
                'meninggalkan_sekolah_tanggal' => '2025-11-10',
                'meninggalkan_sekolah_alasan'  => 'Pindah domisili dan melanjutkan di PKBM Karya Mandiri Bekasi',
                'nama_ayah'          => 'Sugeng Riyadi',
                'pekerjaan_ayah'     => 'Buruh Pabrik',
                'penghasilan_ayah'   => 'Rp 3.200.000',
                'nama_ibu'           => 'Sulastri',
                'pekerjaan_ibu'      => 'Ibu Rumah Tangga',
                'rombel'             => $rombelC,
            ],
        ];

        DB::beginTransaction();

        try {
            foreach ($dataSiswa as $index => $item) {
                $nomorUrut = str_pad((string)($index + 1), 4, '0', STR_PAD_LEFT);
                $nomorReg = 'REG-2026-' . $nomorUrut;

                // 1. Akun Pengguna Siswa
                $userSiswa = Pengguna::firstOrCreate(
                    ['nama_pengguna' => $item['nama_pengguna']],
                    [
                        'nama'       => $item['nama_lengkap'],
                        'email'      => $item['email'],
                        'kata_sandi' => Hash::make('Siswa@12345'),
                        'peran'      => 'peserta_didik',
                        'status'     => $item['status_siswa'] === 'aktif' ? 'aktif' : 'nonaktif',
                    ]
                );
                $userSiswa->syncRoles(['peserta_didik']);

                // 2. Data Register Abadi Buku Induk
                $siswaData = [
                    'pengguna_id'        => $userSiswa->id,
                    'nomor_register'     => $nomorReg,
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
                    'golongan_darah'     => $item['golongan_darah'] ?? 'O',
                    'tinggi_badan'       => $item['tinggi_badan'] ?? 160,
                    'berat_badan'        => $item['berat_badan'] ?? 50,
                    'program_pendidikan' => $item['program_pendidikan'],
                    'tingkat_kelas'      => $item['tingkat_kelas'],
                    'status_siswa'       => $item['status_siswa'],
                    'is_dikunci'         => $item['is_dikunci'],
                    'diterima_di_tingkat'=> $item['diterima_di_tingkat'] ?? null,
                    'diterima_di_kelompok' => $item['diterima_di_kelompok'] ?? null,
                    'diterima_di_tanggal'=> $item['diterima_di_tanggal'] ?? '2024-07-15',
                    'pendidikan_sebelumnya_lulusan' => $item['pendidikan_sebelumnya_lulusan'] ?? null,
                    'pendidikan_sebelumnya_nomor_sttb' => $item['pendidikan_sebelumnya_nomor_sttb'] ?? null,
                    'pendidikan_sebelumnya_tanggal_sttb' => $item['pendidikan_sebelumnya_tanggal_sttb'] ?? null,
                    'pindahan_dari_sekolah' => $item['pindahan_dari_sekolah'] ?? null,
                    'pindahan_alasan'    => $item['pindahan_alasan'] ?? null,
                    'nama_ayah'          => $item['nama_ayah'] ?? 'Ayah Siswa',
                    'pekerjaan_ayah'     => $item['pekerjaan_ayah'] ?? 'Wiraswasta',
                    'penghasilan_ayah'   => $item['penghasilan_ayah'] ?? 'Rp 3.000.000',
                    'pendidikan_ayah'    => $item['pendidikan_ayah'] ?? 'SLTA Sederajat',
                    'status_hidup_ayah'  => $item['status_hidup_ayah'] ?? 'Masih Hidup',
                    'nama_ibu'           => $item['nama_ibu'] ?? 'Ibu Siswa',
                    'pekerjaan_ibu'      => $item['pekerjaan_ibu'] ?? 'Ibu Rumah Tangga',
                    'penghasilan_ibu'    => $item['penghasilan_ibu'] ?? 'Tidak Berpenghasilan',
                    'pendidikan_ibu'     => $item['pendidikan_ibu'] ?? 'SLTA Sederajat',
                    'status_hidup_ibu'   => $item['status_hidup_ibu'] ?? 'Masih Hidup',
                    'nama_wali'          => $item['nama_wali'] ?? null,
                    'pekerjaan_wali'     => $item['pekerjaan_wali'] ?? null,
                    'penghasilan_wali'   => $item['penghasilan_wali'] ?? null,
                    'alamat_wali'        => $item['alamat_wali'] ?? null,
                    'hobi_kesenian'      => $item['hobi_kesenian'] ?? 'Membaca',
                    'hobi_olahraga'      => $item['hobi_olahraga'] ?? 'Lari Pagi',
                    'hobi_organisasi'    => $item['hobi_organisasi'] ?? null,
                    'perkembangan_beasiswa' => $item['perkembangan_beasiswa'] ?? null,
                    'meninggalkan_sekolah_tanggal' => $item['meninggalkan_sekolah_tanggal'] ?? null,
                    'meninggalkan_sekolah_alasan'  => $item['meninggalkan_sekolah_alasan'] ?? null,
                    'akhir_pendidikan_tamat' => $item['akhir_pendidikan_tamat'] ?? null,
                    'akhir_pendidikan_nomor_sttb' => $item['akhir_pendidikan_nomor_sttb'] ?? null,
                    'selesai_melanjutkan_di' => $item['selesai_melanjutkan_di'] ?? null,
                    'selesai_bekerja_perusahaan' => $item['selesai_bekerja_perusahaan'] ?? null,
                    'selesai_bekerja_penghasilan' => $item['selesai_bekerja_penghasilan'] ?? null,
                ];

                $pesertaDidik = PesertaDidik::firstOrCreate(
                    ['nomor_register' => $nomorReg],
                    $siswaData
                );

                // 3. Buat Rapor Akademik & Nilai untuk Siswa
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
                        'catatan_wali'        => "Ananda {$item['nama_lengkap']} menunjukkan disiplin belajar dan keaktifan yang sangat baik dalam pembelajaran tutorial maupun modul mandiri.",
                        'keputusan_akhir'     => $item['status_siswa'] === 'lulus' ? 'Lulus dan Memenuhi SKL Satuan Pendidikan' : 'Lanjut ke Semester Berikutnya',
                        'is_terbit'           => true,
                        'tanggal_terbit'      => '2025-12-20',
                    ]
                );

                // 4. Rincian Nilai Akademik Tiap Mata Pelajaran
                foreach ($mapelList as $mapel) {
                    $nilaiPengetahuan   = rand(75, 92);
                    $nilaiKeterampilan  = rand(78, 95);
                    $predikatP          = $nilaiPengetahuan >= 88 ? 'A' : ($nilaiPengetahuan >= 78 ? 'B' : ($nilaiPengetahuan >= 68 ? 'C' : 'D'));
                    $predikatK          = $nilaiKeterampilan >= 88 ? 'A' : ($nilaiKeterampilan >= 78 ? 'B' : ($nilaiKeterampilan >= 68 ? 'C' : 'D'));

                    NilaiAkademik::firstOrCreate(
                        [
                            'rapor_akademik_id' => $rapor->id,
                            'mata_pelajaran_id' => $mapel->id,
                        ],
                        [
                            'tutor_id'              => $tutorUser?->id,
                            'nilai_pengetahuan'     => $nilaiPengetahuan,
                            'predikat_pengetahuan'  => $predikatP,
                            'nilai_keterampilan'    => $nilaiKeterampilan,
                            'predikat_keterampilan' => $predikatK,
                            'nilai_sikap'           => 'A',
                            'deskripsi_capaian'     => "Telah menguasai seluruh indikator kompetensi dasar pada mata pelajaran {$mapel->nama_mapel} dengan sangat baik.",
                        ]
                    );
                }

                // 5. Riwayat Pemeriksaan / Audit Buku Induk
                if ($adminUser) {
                    PemeriksaanBukuInduk::firstOrCreate(
                        [
                            'peserta_didik_id'    => $pesertaDidik->id,
                            'tanggal_pemeriksaan' => '2025-08-01',
                        ],
                        [
                            'pemeriksa_id'        => $adminUser->id,
                            'jabatan_pemeriksa'   => 'Kepala Satuan Pendidikan PKBM',
                            'catatan_pemeriksaan' => 'Berkas Buku Induk terverifikasi lengkap, sah, dan sesuai dokumen ijazah/akta kelahiran.',
                        ]
                    );
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}

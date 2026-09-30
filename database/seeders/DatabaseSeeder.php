<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\PengaturanSitus;
use App\Models\Pengguna;
use App\Models\ProgramPendidikan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi database dengan data awal sistem SIMPIKAT.
     */
    public function run(): void
    {
        $this->call([
            PengaturanSitusSeeder::class,
            ProgramPendidikanSeeder::class,
            FaqSeeder::class,
            PenggunaSeeder::class,
            TahunAjaranSeeder::class,
            MataPelajaranSeeder::class,
            RombelSeeder::class,
            BukuIndukSeeder::class,
            AkreditasiSeeder::class,
            KeuanganAkuntansiSeeder::class,
            BospSeeder::class,
        ]);
    }
}

// ============================================================
// SEEDER TAHUN AJARAN
// ============================================================
class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\TahunAjaran::firstOrCreate(
            ['kode' => '2025/2026-GANJIL'],
            [
                'nama'           => '2025/2026',
                'semester'       => 'ganjil',
                'is_aktif'       => true,
                'tanggal_mulai'  => '2025-07-15',
                'tanggal_selesai'=> '2025-12-20',
            ]
        );
    }
}

// ============================================================
// SEEDER MATA PELAJARAN
// ============================================================
class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $mapels = [
            ['kode_mapel' => 'IND-PA', 'nama_mapel' => 'Bahasa Indonesia (Paket A)', 'program' => 'Paket A', 'kkm' => 75, 'urutan' => 1],
            ['kode_mapel' => 'MAT-PA', 'nama_mapel' => 'Matematika Dasar (Paket A)',   'program' => 'Paket A', 'kkm' => 70, 'urutan' => 2],
            ['kode_mapel' => 'IND-PB', 'nama_mapel' => 'Bahasa Indonesia (Paket B)', 'program' => 'Paket B', 'kkm' => 75, 'urutan' => 3],
            ['kode_mapel' => 'MAT-PB', 'nama_mapel' => 'Matematika Terapan (Paket B)', 'program' => 'Paket B', 'kkm' => 70, 'urutan' => 4],
            ['kode_mapel' => 'IND-PC', 'nama_mapel' => 'Bahasa dan Sastra (Paket C)', 'program' => 'Paket C', 'kkm' => 75, 'urutan' => 5],
            ['kode_mapel' => 'MAT-PC', 'nama_mapel' => 'Matematika Lanjut (Paket C)', 'program' => 'Paket C', 'kkm' => 70, 'urutan' => 6],
            ['kode_mapel' => 'VOK-KOM','nama_mapel' => 'Keterampilan Digital dan IT', 'program' => 'Kursus Vokasi', 'kkm' => 80, 'urutan' => 7],
        ];

        foreach ($mapels as $m) {
            \App\Models\MataPelajaran::firstOrCreate(['kode_mapel' => $m['kode_mapel']], $m);
        }
    }
}

// ============================================================
// SEEDER ROMBEL
// ============================================================
class RombelSeeder extends Seeder
{
    public function run(): void
    {
        $ta = \App\Models\TahunAjaran::where('is_aktif', true)->first();
        if (!$ta) return;

        $tutor = \App\Models\Pengguna::where('peran', 'tutor')->first() ?? \App\Models\Pengguna::first();

        $rombels = [
            ['nama_rombel' => 'Paket A - Kelas 6 SD',  'program' => 'Paket A', 'tingkat' => '6'],
            ['nama_rombel' => 'Paket B - Kelas 9 SMP', 'program' => 'Paket B', 'tingkat' => '9'],
            ['nama_rombel' => 'Paket C - Kelas 12 SMA', 'program' => 'Paket C', 'tingkat' => '12'],
        ];

        $mapels = \App\Models\MataPelajaran::all();
        foreach ($rombels as $r) {
            $rombel = \App\Models\Rombel::firstOrCreate(
                ['nama_rombel' => $r['nama_rombel'], 'tahun_ajaran_id' => $ta->id],
                array_merge($r, ['tahun_ajaran_id' => $ta->id, 'tutor_id' => $tutor?->id])
            );

            if ($mapels->isNotEmpty()) {
                $syncData = [];
                foreach ($mapels as $m) {
                    $syncData[$m->id] = ['tutor_id' => $tutor?->id];
                }
                $rombel->mataPelajaran()->sync($syncData);
            }
        }
    }
}

// ============================================================
// SEEDER PENGATURAN SITUS
// ============================================================
class PengaturanSitusSeeder extends Seeder
{
    public function run(): void
    {
        $pengaturan = [
            // Grup: umum
            ['kunci' => 'nama_lembaga',    'nilai' => 'PKBM Pintar Berbakat',     'grup' => 'umum', 'label' => 'Nama Lembaga',      'tipe' => 'teks'],
            ['kunci' => 'nama_sekolah',    'nilai' => 'PKBM PINTAR BERBAKAT',     'grup' => 'umum', 'label' => 'Nama Satuan PKBM',  'tipe' => 'teks'],
            ['kunci' => 'tagline_lembaga', 'nilai' => 'Belajar Tanpa Batas, Masa Depan Tanpa Batas', 'grup' => 'umum', 'label' => 'Tagline',     'tipe' => 'teks'],
            ['kunci' => 'deskripsi_singkat', 'nilai' => 'Pusat Kegiatan Belajar Masyarakat yang berkomitmen menghadirkan pendidikan berkualitas, inklusif, dan terjangkau bagi seluruh lapisan masyarakat.', 'grup' => 'umum', 'label' => 'Deskripsi Singkat', 'tipe' => 'textarea'],
            ['kunci' => 'tahun_berdiri',   'nilai' => '2010',                     'grup' => 'umum', 'label' => 'Tahun Berdiri',    'tipe' => 'teks'],
            ['kunci' => 'npsn',            'nilai' => 'P9997451',                 'grup' => 'umum', 'label' => 'NPSN',              'tipe' => 'teks'],
            ['kunci' => 'ijin_operasional', 'nilai' => '421.9/015/DISDIK-PNFI/2020', 'grup' => 'umum', 'label' => 'Izin Operasional', 'tipe' => 'teks'],
            ['kunci' => 'status_akreditasi', 'nilai' => 'Terakreditasi B (BAN-PDM)', 'grup' => 'umum', 'label' => 'Status Akreditasi', 'tipe' => 'teks'],
            ['kunci' => 'nama_kepala_sekolah', 'nilai' => 'H. Muhammad Ali, M.Pd.', 'grup' => 'umum', 'label' => 'Nama Kepala PKBM', 'tipe' => 'teks'],
            ['kunci' => 'nip_kepala_sekolah', 'nilai' => '197508152000031002',    'grup' => 'umum', 'label' => 'NIP Kepala',       'tipe' => 'teks'],
            ['kunci' => 'nuptk_kepala_sekolah', 'nilai' => '4837753655200012',    'grup' => 'umum', 'label' => 'NUPTK Kepala',     'tipe' => 'teks'],

            // Grup: kontak
            ['kunci' => 'wa_admin_phone',      'nilai' => '6281234567890',        'grup' => 'kontak', 'label' => 'Nomor WhatsApp Admin (Format: 62xxx)', 'tipe' => 'teks'],
            ['kunci' => 'wa_message_template', 'nilai' => 'Halo Admin PKBM Pintar Berbakat, saya ingin berkonsultasi mengenai program pendidikan.',  'grup' => 'kontak', 'label' => 'Template Pesan WA Bawaan', 'tipe' => 'textarea'],
            ['kunci' => 'email_lembaga',       'nilai' => 'info@pkbmpintarberbakat.sch.id', 'grup' => 'kontak', 'label' => 'Email Lembaga', 'tipe' => 'teks'],
            ['kunci' => 'site_email',          'nilai' => 'pkbmpikat@gmail.com',  'grup' => 'kontak', 'label' => 'Email Resmi',     'tipe' => 'teks'],
            ['kunci' => 'telepon_lembaga',     'nilai' => '(0251) 834-5678',      'grup' => 'kontak', 'label' => 'Nomor Telepon',  'tipe' => 'teks'],
            ['kunci' => 'site_phone',          'nilai' => '0812-3456-7890',       'grup' => 'kontak', 'label' => 'Nomor Handphone', 'tipe' => 'teks'],
            ['kunci' => 'alamat_lembaga',      'nilai' => 'Jl. Raya Pajajaran No. 45, Kota Bogor, Jawa Barat 16143', 'grup' => 'kontak', 'label' => 'Alamat Lengkap', 'tipe' => 'textarea'],
            ['kunci' => 'site_address',        'nilai' => 'Jl. Raya Pajajaran No. 45, Kecamatan Bogor Timur, Kota Bogor', 'grup' => 'kontak', 'label' => 'Alamat Cetak', 'tipe' => 'textarea'],
            ['kunci' => 'site_city',           'nilai' => 'Kota Bogor',           'grup' => 'kontak', 'label' => 'Kota Lembaga',    'tipe' => 'teks'],
            ['kunci' => 'site_url',            'nilai' => 'http://localhost:8000', 'grup' => 'kontak', 'label' => 'Laman Web',      'tipe' => 'url'],
            ['kunci' => 'gmaps_embed_url',     'nilai' => '',                     'grup' => 'kontak', 'label' => 'URL Embed Google Maps', 'tipe' => 'url'],
            ['kunci' => 'jam_operasional',     'nilai' => 'Senin - Jumat, 08.00 - 16.00 WIB', 'grup' => 'kontak', 'label' => 'Jam Operasional', 'tipe' => 'teks'],

            // Grup: hero
            ['kunci' => 'hero_judul',        'nilai' => 'Raih Ijazah Kesetaraan, Buka Pintu Masa Depan', 'grup' => 'hero', 'label' => 'Judul Hero',       'tipe' => 'teks'],
            ['kunci' => 'hero_subjudul',     'nilai' => 'Program Paket A, B, C, dan Kursus Vokasi tersedia untuk semua usia. Daftar sekarang dan mulai perjalanan belajar Anda bersama kami.', 'grup' => 'hero', 'label' => 'Sub-Judul Hero', 'tipe' => 'textarea'],
            ['kunci' => 'hero_teks_cta',     'nilai' => 'Konsultasi Gratis via WA', 'grup' => 'hero', 'label' => 'Teks Tombol CTA Utama', 'tipe' => 'teks'],
            ['kunci' => 'hero_teks_cta2',    'nilai' => 'Pelajari Program Kami', 'grup' => 'hero', 'label' => 'Teks Tombol CTA Sekunder', 'tipe' => 'teks'],
            ['kunci' => 'hero_gambar',       'nilai' => '',                       'grup' => 'hero', 'label' => 'Gambar Background Hero (WebP)', 'tipe' => 'gambar'],

            // Grup: sosmed
            ['kunci' => 'sosmed_instagram',  'nilai' => 'https://instagram.com/pkbmpintarberbakat', 'grup' => 'sosmed', 'label' => 'Instagram',  'tipe' => 'url'],
            ['kunci' => 'sosmed_facebook',   'nilai' => 'https://facebook.com/pkbmpintarberbakat',  'grup' => 'sosmed', 'label' => 'Facebook',   'tipe' => 'url'],
            ['kunci' => 'sosmed_youtube',    'nilai' => 'https://youtube.com/@pkbmpintarberbakat',   'grup' => 'sosmed', 'label' => 'YouTube',    'tipe' => 'url'],
            ['kunci' => 'sosmed_tiktok',     'nilai' => 'https://tiktok.com/@pkbmpintarberbakat',    'grup' => 'sosmed', 'label' => 'TikTok',     'tipe' => 'url'],

            // Grup: media
            ['kunci' => 'logo_situs',        'nilai' => '',                       'grup' => 'media', 'label' => 'Logo Utama (WebP)',    'tipe' => 'gambar'],
            ['kunci' => 'favicon_situs',     'nilai' => '',                       'grup' => 'media', 'label' => 'Favicon (.ico/.png)', 'tipe' => 'gambar'],
        ];

        foreach ($pengaturan as $item) {
            PengaturanSitus::firstOrCreate(['kunci' => $item['kunci']], $item);
        }
    }
}

// ============================================================
// SEEDER PROGRAM PENDIDIKAN
// ============================================================
class ProgramPendidikanSeeder extends Seeder
{
    public function run(): void
    {
        $program = [
            [
                'kode_program'      => 'paket_a',
                'judul'             => 'Paket A (Setara SD)',
                'slug'              => 'paket-a',
                'deskripsi_singkat' => 'Program kesetaraan Sekolah Dasar untuk warga belajar usia produktif yang belum menyelesaikan pendidikan dasar 6 tahun.',
                'deskripsi_lengkap' => '<p>Program Paket A memberikan kesempatan bagi warga belajar untuk mendapatkan ijazah setara Sekolah Dasar (SD). Program ini dirancang khusus untuk masyarakat yang tidak sempat menyelesaikan pendidikan formal tingkat dasar.</p><p>Kurikulum mengikuti standar Kemendikbudristek dengan sistem pembelajaran fleksibel yang memungkinkan warga belajar tetap bekerja sembari belajar.</p>',
                'syarat_json'       => ['Usia minimal 15 tahun atau tidak terdaftar di sekolah formal', 'Memiliki Kartu Keluarga (KK)', 'Bersedia mengikuti ujian akhir (UASBN Kesetaraan)', 'Berdomisili di wilayah layanan PKBM'],
                'urutan'            => 1,
                'is_aktif'          => true,
            ],
            [
                'kode_program'      => 'paket_b',
                'judul'             => 'Paket B (Setara SMP)',
                'slug'              => 'paket-b',
                'deskripsi_singkat' => 'Program kesetaraan Sekolah Menengah Pertama untuk membantu masyarakat memperoleh ijazah setara SMP/MTs.',
                'deskripsi_lengkap' => '<p>Program Paket B ditujukan bagi warga belajar yang telah menyelesaikan Paket A atau SD/MI sederajat namun belum dapat melanjutkan ke jenjang SMP formal. Dengan mengikuti Paket B, peserta didik akan mendapatkan ijazah setara SMP yang diakui secara nasional.</p>',
                'syarat_json'       => ['Memiliki ijazah Paket A atau SD/MI sederajat', 'Usia minimal 15 tahun', 'Tidak sedang terdaftar di sekolah formal', 'Melampirkan fotokopi ijazah terakhir'],
                'urutan'            => 2,
                'is_aktif'          => true,
            ],
            [
                'kode_program'      => 'paket_c',
                'judul'             => 'Paket C (Setara SMA)',
                'slug'              => 'paket-c',
                'deskripsi_singkat' => 'Program kesetaraan Sekolah Menengah Atas, ijazah diakui untuk masuk perguruan tinggi negeri dan swasta.',
                'deskripsi_lengkap' => '<p>Paket C adalah program unggulan PKBM Pintar Berbakat. Ijazah Paket C diakui setara SMA/MA dan dapat digunakan untuk melanjutkan ke perguruan tinggi (S1/D3/D4) melalui jalur SNBP, SNBT, maupun mandiri.</p><p>Tersedia pilihan peminatan MIPA dan IPS dengan jadwal belajar yang fleksibel, sangat cocok untuk pekerja, ibu rumah tangga, dan warga di luar negeri.</p>',
                'syarat_json'       => ['Memiliki ijazah Paket B atau SMP/MTs sederajat', 'Tidak sedang terdaftar di sekolah formal', 'Melampirkan fotokopi ijazah dan KTP/KK', 'Tersedia untuk WNI yang berada di luar negeri'],
                'urutan'            => 3,
                'is_aktif'          => true,
            ],
            [
                'kode_program'      => 'vokasi',
                'judul'             => 'Kursus Vokasi',
                'slug'              => 'kursus-vokasi',
                'deskripsi_singkat' => 'Pelatihan keterampilan vokasi praktis yang menghasilkan sertifikat kompetensi untuk meningkatkan daya saing di dunia kerja.',
                'deskripsi_lengkap' => '<p>Program Kursus Vokasi PKBM Pintar Berbakat menyediakan berbagai pelatihan keterampilan praktis yang berorientasi pada kebutuhan dunia kerja. Sertifikat kompetensi yang dikeluarkan diakui oleh BNSP (Badan Nasional Sertifikasi Profesi).</p>',
                'syarat_json'       => ['Usia minimal 17 tahun', 'Tidak ada persyaratan ijazah tertentu', 'Bersedia mengikuti seluruh sesi pelatihan', 'Membayar biaya kursus sesuai ketentuan'],
                'urutan'            => 4,
                'is_aktif'          => true,
            ],
        ];

        foreach ($program as $item) {
            ProgramPendidikan::firstOrCreate(['kode_program' => $item['kode_program']], $item);
        }
    }
}

// ============================================================
// SEEDER FAQ
// ============================================================
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['pertanyaan' => 'Apakah ijazah Paket C diakui untuk masuk perguruan tinggi?',         'jawaban' => 'Ya, ijazah Paket C setara SMA dan diakui secara nasional. Anda dapat mendaftar ke perguruan tinggi negeri (PTN) melalui jalur SNBP, SNBT, dan mandiri menggunakan ijazah Paket C.',          'kategori' => 'umum', 'urutan' => 1],
            ['pertanyaan' => 'Berapa lama waktu tempuh program Paket C?',                           'jawaban' => 'Program Paket C umumnya ditempuh dalam 3 tahun (6 semester). Namun, terdapat program akselerasi yang memungkinkan penyelesaian lebih cepat tergantung kemampuan dan kehadiran warga belajar.', 'kategori' => 'umum', 'urutan' => 2],
            ['pertanyaan' => 'Apakah bisa belajar sambil bekerja?',                                 'jawaban' => 'Tentu saja. Jadwal pembelajaran kami dirancang fleksibel (tersedia kelas pagi, siang, dan malam). Banyak warga belajar kami yang berhasil menyelesaikan program sambil tetap bekerja penuh waktu.', 'kategori' => 'umum', 'urutan' => 3],
            ['pertanyaan' => 'Bagaimana cara mendaftar program pendidikan?',                        'jawaban' => 'Pendaftaran dapat dilakukan melalui: (1) WhatsApp langsung ke nomor admin, (2) Mengisi formulir kontak di website ini, atau (3) Datang langsung ke kantor PKBM. Tim kami akan menghubungi Anda dalam 1x24 jam.',      'kategori' => 'pmb',  'urutan' => 4],
            ['pertanyaan' => 'Apakah ada biaya pendidikan?',                                       'jawaban' => 'PKBM Pintar Berbakat memiliki kebijakan biaya yang transparan dan terjangkau. Terdapat juga program beasiswa untuk warga belajar yang memenuhi kriteria. Hubungi admin untuk informasi biaya terkini.',               'kategori' => 'pmb',  'urutan' => 5],
            ['pertanyaan' => 'Apakah program tersedia untuk WNI yang tinggal di luar negeri?',     'jawaban' => 'Ya! Kami melayani WNI yang bekerja atau menetap di luar negeri (pekerja migran dan diaspora). Tersedia kelas daring dengan jadwal yang menyesuaikan zona waktu. Hubungi kami untuk informasi lebih lanjut.', 'kategori' => 'umum', 'urutan' => 6],
        ];

        foreach ($faqs as $item) {
            Faq::firstOrCreate(['pertanyaan' => $item['pertanyaan']], array_merge($item, ['is_aktif' => true]));
        }
    }
}

// ============================================================
// SEEDER PENGGUNA AWAL & SPATIE ROLES
// ============================================================
class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Spatie Roles Resmi (Tepat 6 Role)
        $peranDaftar = ['admin', 'kepala_sekolah', 'asesor', 'tutor', 'murid', 'orang_tua'];
        foreach ($peranDaftar as $namaPeran) {
            Role::firstOrCreate(['name' => $namaPeran, 'guard_name' => 'web']);
        }
        Role::firstOrCreate(['name' => 'peserta_didik', 'guard_name' => 'web']);

        // 2. Akun Administrator SIMPIKAT
        $admin = Pengguna::firstOrCreate(
            ['nama_pengguna' => 'admin'],
            [
                'nama'         => 'Administrator SIMPIKAT',
                'email'        => 'admin@simpikat.test',
                'kata_sandi'   => Hash::make('12345678'),
                'peran'        => 'admin',
                'status'       => 'aktif',
            ]
        );
        $admin->syncRoles(['admin']);

        // 3. Akun Kepala Sekolah PKBM
        $kepalaSekolah = Pengguna::firstOrCreate(
            ['nama_pengguna' => 'kepala_sekolah'],
            [
                'nama'         => 'H. Muhammad Ali, M.Pd.',
                'email'        => 'kepala@simpikat.test',
                'kata_sandi'   => Hash::make('12345678'),
                'peran'        => 'kepala_sekolah',
                'status'       => 'aktif',
                'nomor_nuptk'  => '4837753655200012',
            ]
        );
        $kepalaSekolah->syncRoles(['kepala_sekolah']);

        // 4. Akun Asesor BAN-PNF / BAN-PDM
        $asesor = Pengguna::firstOrCreate(
            ['nama_pengguna' => 'asesor'],
            [
                'nama'         => 'Dr. H. Bambang Sudrajat, M.Pd.',
                'email'        => 'asesor@simpikat.test',
                'kata_sandi'   => Hash::make('12345678'),
                'peran'        => 'asesor',
                'status'       => 'aktif',
                'nomor_nuptk'  => 'ASESOR-BAN-PDM-2026',
            ]
        );
        $asesor->syncRoles(['asesor']);

        // 5. Akun Tutor
        $tutor = Pengguna::firstOrCreate(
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
        $tutor->syncRoles(['tutor']);

        // 6. Akun Murid Contoh Utama
        $murid = Pengguna::firstOrCreate(
            ['nama_pengguna' => 'murid'],
            [
                'nama'         => 'Budi Santoso',
                'email'        => 'murid@simpikat.test',
                'kata_sandi'   => Hash::make('12345678'),
                'peran'        => 'murid',
                'status'       => 'aktif',
            ]
        );
        $murid->syncRoles(['murid']);

        // 7. Akun Orang Tua Contoh Utama
        $orangTua = Pengguna::firstOrCreate(
            ['nama_pengguna' => 'orangtua'],
            [
                'nama'         => 'Suparman (Orang Tua Budi)',
                'email'        => 'orangtua@simpikat.test',
                'kata_sandi'   => Hash::make('12345678'),
                'peran'        => 'orang_tua',
                'status'       => 'aktif',
            ]
        );
        $orangTua->syncRoles(['orang_tua']);
    }
}

<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\MataPelajaran;
use App\Models\PengaturanSitus;
use App\Models\Pengguna;
use App\Models\ProgramPendidikan;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi database dengan data awal sistem SIMPIKAT.
     */
    public function run(): void
    {
        $this->call([
            PenggunaSeeder::class, // Inisialisasi Peran Spatie RBAC & Guard Akun

            // Data akademik Paket A, Paket B, dan Paket C (wajib sebelum distribusi akun)
            TahunAjaranSeeder::class,
            ProgramPendidikanSeeder::class,
            MataPelajaranSeeder::class,

            DistribusiAkunPresensiSeeder::class, // Akun PTK, Akun Murid, Akun Orang Tua, dan Data Murid Resmi

            // Rombel Tingkat 1 s.d. 12 beserta pemetaan mata pelajaran dan tutor pengampu
            RombelSeeder::class,

            // Kelengkapan Berkas PMB dan Pemeriksaan Buku Induk Murid Lengkap
            BukuIndukSeeder::class,

            // Entitas Rekening Resmi Pembayaran PKBM dan Yayasan
            TagihanEntitasTujuanSeeder::class,

            // Ekosistem Terpadu Keuangan & Penggajian Tutor
            KeuanganAkuntansiSeeder::class,     // Standar Master Bagan Akun (COA Akuntansi)
            KeuanganKantongKasSeeder::class,    // Master Kantong Sumber Dana (Kas Kecil, Kas Besar, Bank BNI, Bank BJB)
            KeuanganKategoriLabelSeeder::class, // Kategori Label Kas Sederhana (Termasuk Honorarium Tutor)
            SkPenggajianTutorSeeder::class,     // Master SK & 17 Komponen Tarif Honorarium Penggajian Tutor

            // Ekosistem Pengaturan Situs dan FAQ Resmi
            PengaturanSitusSeeder::class,
            FaqSeeder::class,

            // Seeder opsional akreditasi (dinonaktifkan default):
            // AkreditasiSeeder::class,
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
        // Jangan membuat tahun ajaran aktif ganda bila sudah ada yang aktif
        if (TahunAjaran::where('is_aktif', true)->exists()) {
            return;
        }

        TahunAjaran::firstOrCreate(
            ['kode' => '2025/2026-GANJIL'],
            [
                'nama' => '2025/2026',
                'semester' => 'ganjil',
                'is_aktif' => true,
                'tanggal_mulai' => '2025-07-15',
                'tanggal_selesai' => '2025-12-20',
            ]
        );
    }
}

// ============================================================
// SEEDER MATA PELAJARAN (Kurikulum Merdeka Pendidikan Kesetaraan)
// ============================================================
class MataPelajaranSeeder extends Seeder
{
    /**
     * Struktur mata pelajaran Paket A (Fase A s.d. C), Paket B (Fase D),
     * dan Paket C (Fase E umum serta Fase F pilihan, tanpa penjurusan IPA/IPS).
     * Kunci 'fase' hanya dipakai untuk pemetaan rombel dan tidak disimpan.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function daftar(): array
    {
        $umumA = [
            ['PAI', 'Pendidikan Agama dan Budi Pekerti'],
            ['PPKN', 'Pendidikan Pancasila'],
            ['BIND', 'Bahasa Indonesia'],
            ['MTK', 'Matematika'],
            ['IPAS', 'Ilmu Pengetahuan Alam dan Sosial (IPAS)'],
            ['SBD', 'Seni dan Budaya'],
            ['PJOK', 'Pendidikan Jasmani, Olahraga, dan Kesehatan'],
            ['BING', 'Bahasa Inggris'],
            ['PMB', 'Pemberdayaan'],
        ];

        $umumB = [
            ['PAI', 'Pendidikan Agama dan Budi Pekerti'],
            ['PPKN', 'Pendidikan Pancasila'],
            ['BIND', 'Bahasa Indonesia'],
            ['MTK', 'Matematika'],
            ['IPA', 'Ilmu Pengetahuan Alam'],
            ['IPS', 'Ilmu Pengetahuan Sosial'],
            ['BING', 'Bahasa Inggris'],
            ['SBD', 'Seni dan Budaya'],
            ['PJOK', 'Pendidikan Jasmani, Olahraga, dan Kesehatan'],
            ['INF', 'Informatika'],
            ['PMB', 'Pemberdayaan'],
        ];

        $umumC = [
            ['PAI', 'Pendidikan Agama dan Budi Pekerti'],
            ['PPKN', 'Pendidikan Pancasila'],
            ['BIND', 'Bahasa Indonesia'],
            ['MTK', 'Matematika'],
            ['BING', 'Bahasa Inggris'],
            ['SEJ', 'Sejarah'],
            ['SBD', 'Seni dan Budaya'],
            ['PJOK', 'Pendidikan Jasmani, Olahraga, dan Kesehatan'],
            ['PMB', 'Pemberdayaan'],
        ];

        // Khusus Fase E (Kelas X): mata pelajaran umum terintegrasi
        $faseE = [
            ['IPA', 'Ilmu Pengetahuan Alam'],
            ['IPS', 'Ilmu Pengetahuan Sosial'],
            ['INF', 'Informatika'],
        ];

        // Khusus Fase F (Kelas XI dan XII): mata pelajaran pilihan sesuai minat dan bakat
        $faseF = [
            ['BIO', 'Biologi'],
            ['KIM', 'Kimia'],
            ['FIS', 'Fisika'],
            ['EKO', 'Ekonomi'],
            ['SOS', 'Sosiologi'],
            ['GEO', 'Geografi'],
            ['MTKL', 'Matematika Tingkat Lanjut'],
        ];

        $hasil = [];
        $urutan = 1;
        $tambah = function (array $daftar, string $program, string $sufiks, string $fase, int $kkm) use (&$hasil, &$urutan): void {
            foreach ($daftar as [$kode, $nama]) {
                $hasil[] = [
                    'kode_mapel' => $kode.'-'.$sufiks,
                    'nama_mapel' => $nama,
                    'program' => $program,
                    'kkm' => $kkm,
                    'urutan' => $urutan++,
                    'fase' => $fase,
                ];
            }
        };

        $tambah($umumA, 'Paket A', 'PA', 'semua', 70);
        $tambah($umumB, 'Paket B', 'PB', 'semua', 72);
        $tambah($umumC, 'Paket C', 'PC', 'semua', 75);
        $tambah($faseE, 'Paket C', 'PC', 'E', 75);
        $tambah($faseF, 'Paket C', 'PC', 'F', 75);

        return $hasil;
    }

    public function run(): void
    {
        foreach (self::daftar() as $m) {
            unset($m['fase']);
            MataPelajaran::firstOrCreate(['kode_mapel' => $m['kode_mapel']], $m);
        }
    }
}

// ============================================================
// SEEDER ROMBEL (Tingkat 1 s.d. 12, Paket A s.d. Paket C)
// ============================================================
class RombelSeeder extends Seeder
{
    public function run(): void
    {
        $ta = TahunAjaran::where('is_aktif', true)->first();
        if (! $ta) {
            return;
        }

        $tutorCadangan = Pengguna::where('peran', 'tutor')->orderBy('id')->value('id');

        // Kode mapel per fase Paket C untuk pemetaan Fase E dan Fase F
        $faseMapel = collect(MataPelajaranSeeder::daftar())->groupBy('fase')
            ->map(fn ($g) => $g->pluck('kode_mapel')->all());

        for ($t = 1; $t <= 12; $t++) {
            [$program, $nama] = match (true) {
                $t <= 6 => ['Paket A', "Paket A - Kelas {$t} SD"],
                $t <= 9 => ['Paket B', "Paket B - Kelas {$t} SMP"],
                $t === 10 => ['Paket C', 'Paket C - Kelas 10 SMA (Fase E)'],
                default => ['Paket C', "Paket C - Kelas {$t} SMA (Fase F)"],
            };

            // Kunci sama dengan DistribusiAkunPresensiSeeder agar tidak terjadi duplikasi rombel
            $rombel = Rombel::firstOrCreate(
                ['tingkat' => (string) $t, 'tahun_ajaran_id' => $ta->id],
                ['nama_rombel' => $nama, 'program' => $program, 'tutor_id' => $tutorCadangan]
            );

            $query = MataPelajaran::where('program', $program);
            if ($program === 'Paket C') {
                $kecuali = $t === 10 ? ($faseMapel['F'] ?? []) : ($faseMapel['E'] ?? []);
                $query->whereNotIn('kode_mapel', $kecuali);
            }

            // Hanya tambahkan mapel yang belum terpasang agar penugasan tutor oleh admin tidak tertimpa
            $sudahAda = $rombel->mataPelajaran()->pluck('mata_pelajaran.id')->all();
            $lampiran = [];
            foreach ($query->pluck('id') as $mapelId) {
                if (! in_array($mapelId, $sudahAda)) {
                    $lampiran[$mapelId] = ['tutor_id' => $rombel->tutor_id ?? $tutorCadangan];
                }
            }
            if ($lampiran !== []) {
                $rombel->mataPelajaran()->attach($lampiran);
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
            ['kunci' => 'nama_kepala_sekolah', 'nilai' => 'Dara Agstiana, M.Pd.', 'grup' => 'umum', 'label' => 'Nama Kepala PKBM', 'tipe' => 'teks'],
            ['kunci' => 'nip_kepala_sekolah', 'nilai' => '197508152000031002',    'grup' => 'umum', 'label' => 'NIP Kepala',       'tipe' => 'teks'],
            ['kunci' => 'nuptk_kepala_sekolah', 'nilai' => '4837753655200012',    'grup' => 'umum', 'label' => 'NUPTK Kepala',     'tipe' => 'teks'],

            // Grup: kontak
            ['kunci' => 'wa_admin_phone',      'nilai' => '6281234567890',        'grup' => 'kontak', 'label' => 'Nomor WhatsApp Admin (Format: 62xxx)', 'tipe' => 'teks'],
            ['kunci' => 'wa_message_template', 'nilai' => 'Halo Admin PKBM Pintar Berbakat, saya ingin berkonsultasi mengenai program pendidikan.',  'grup' => 'kontak', 'label' => 'Template Pesan WA Bawaan', 'tipe' => 'textarea'],
            ['kunci' => 'email_lembaga',       'nilai' => 'info@pkbmpintarberbakat.sch.id', 'grup' => 'kontak', 'label' => 'Email Lembaga', 'tipe' => 'teks'],
            ['kunci' => 'site_email',          'nilai' => 'pkbmpikat@gmail.com',  'grup' => 'kontak', 'label' => 'Email Resmi',     'tipe' => 'teks'],
            ['kunci' => 'telepon_lembaga',     'nilai' => '(022) 730-1234',      'grup' => 'kontak', 'label' => 'Nomor Telepon',  'tipe' => 'teks'],
            ['kunci' => 'site_phone',          'nilai' => '0812-3456-7890',       'grup' => 'kontak', 'label' => 'Nomor Handphone', 'tipe' => 'teks'],
            ['kunci' => 'alamat_lembaga',      'nilai' => 'Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat 40266', 'grup' => 'kontak', 'label' => 'Alamat Lengkap', 'tipe' => 'textarea'],
            ['kunci' => 'site_address',        'nilai' => 'Jl. Terusan Buah Batu No. 25, Kecamatan Regol, Kota Bandung', 'grup' => 'kontak', 'label' => 'Alamat Cetak', 'tipe' => 'textarea'],
            ['kunci' => 'site_city',           'nilai' => 'Kota Bandung',          'grup' => 'kontak', 'label' => 'Kota Lembaga',    'tipe' => 'teks'],
            ['kunci' => 'site_url',            'nilai' => 'http://localhost:8000', 'grup' => 'kontak', 'label' => 'Laman Web',      'tipe' => 'url'],
            ['kunci' => 'gmaps_embed_url',     'nilai' => '',                     'grup' => 'kontak', 'label' => 'URL Embed Google Maps', 'tipe' => 'url'],
            ['kunci' => 'jam_operasional',     'nilai' => 'Senin - Jumat, 08.00 - 16.00 WIB', 'grup' => 'kontak', 'label' => 'Jam Operasional', 'tipe' => 'teks'],

            // Grup: hero
            ['kunci' => 'hero_judul',        'nilai' => 'Raih Ijazah Kesetaraan, Buka Pintu Masa Depan', 'grup' => 'hero', 'label' => 'Judul Hero',       'tipe' => 'teks'],
            ['kunci' => 'hero_subjudul',     'nilai' => 'Program Pendidikan Kesetaraan Paket A, Paket B, dan Paket C tersedia untuk semua usia. Daftar sekarang dan mulai perjalanan belajar Anda bersama kami.', 'grup' => 'hero', 'label' => 'Sub-Judul Hero', 'tipe' => 'textarea'],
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
                'kode_program' => 'paket_a',
                'judul' => 'Paket A (Setara SD)',
                'slug' => 'paket-a',
                'deskripsi_singkat' => 'Program kesetaraan Sekolah Dasar untuk murid usia produktif yang belum menyelesaikan pendidikan dasar 6 tahun.',
                'deskripsi_lengkap' => '<p>Program Paket A memberikan kesempatan bagi murid untuk mendapatkan ijazah setara Sekolah Dasar (SD). Program ini dirancang khusus untuk masyarakat yang tidak sempat menyelesaikan pendidikan formal tingkat dasar.</p><p>Kurikulum mengikuti standar Kemendikbudristek dengan sistem pembelajaran fleksibel yang memungkinkan murid tetap bekerja sembari belajar.</p>',
                'syarat_json' => ['Usia minimal 15 tahun atau tidak terdaftar di sekolah formal', 'Memiliki Kartu Keluarga (KK)', 'Bersedia mengikuti ujian akhir (UASBN Kesetaraan)', 'Berdomisili di wilayah layanan PKBM'],
                'urutan' => 1,
                'is_aktif' => true,
            ],
            [
                'kode_program' => 'paket_b',
                'judul' => 'Paket B (Setara SMP)',
                'slug' => 'paket-b',
                'deskripsi_singkat' => 'Program kesetaraan Sekolah Menengah Pertama untuk membantu masyarakat memperoleh ijazah setara SMP/MTs.',
                'deskripsi_lengkap' => '<p>Program Paket B ditujukan bagi murid yang telah menyelesaikan Paket A atau SD/MI sederajat namun belum dapat melanjutkan ke jenjang SMP formal. Dengan mengikuti Paket B, murid akan mendapatkan ijazah setara SMP yang diakui secara nasional.</p>',
                'syarat_json' => ['Memiliki ijazah Paket A atau SD/MI sederajat', 'Usia minimal 15 tahun', 'Tidak sedang terdaftar di sekolah formal', 'Melampirkan fotokopi ijazah terakhir'],
                'urutan' => 2,
                'is_aktif' => true,
            ],
            [
                'kode_program' => 'paket_c',
                'judul' => 'Paket C (Setara SMA)',
                'slug' => 'paket-c',
                'deskripsi_singkat' => 'Program kesetaraan Sekolah Menengah Atas, ijazah diakui untuk masuk perguruan tinggi negeri dan swasta.',
                'deskripsi_lengkap' => '<p>Paket C adalah program unggulan PKBM Pintar Berbakat. Ijazah Paket C diakui setara SMA/MA dan dapat digunakan untuk melanjutkan ke perguruan tinggi (S1/D3/D4) melalui jalur SNBP, SNBT, maupun mandiri.</p><p>Struktur pembelajaran menggunakan Kurikulum Merdeka (Fase E dan Fase F) dengan mata pelajaran pilihan sesuai minat dan bakat murid.</p>',
                'syarat_json' => ['Memiliki ijazah Paket B atau SMP/MTs sederajat', 'Tidak sedang terdaftar di sekolah formal', 'Melampirkan fotokopi ijazah dan KTP/KK', 'Tersedia untuk WNI yang berada di luar negeri'],
                'urutan' => 3,
                'is_aktif' => true,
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
            ['pertanyaan' => 'Berapa lama waktu tempuh program Paket C?',                           'jawaban' => 'Program Paket C umumnya ditempuh dalam 3 tahun (6 semester). Namun, terdapat program akselerasi yang memungkinkan penyelesaian lebih cepat tergantung kemampuan dan kehadiran murid.', 'kategori' => 'umum', 'urutan' => 2],
            ['pertanyaan' => 'Apakah bisa belajar sambil bekerja?',                                 'jawaban' => 'Tentu saja. Jadwal pembelajaran kami dirancang fleksibel (tersedia kelas pagi, siang, dan malam). Banyak murid kami yang berhasil menyelesaikan program sambil tetap bekerja penuh waktu.', 'kategori' => 'umum', 'urutan' => 3],
            ['pertanyaan' => 'Bagaimana cara mendaftar program pendidikan?',                        'jawaban' => 'Pendaftaran dapat dilakukan melalui: (1) WhatsApp langsung ke nomor admin, (2) Mengisi formulir kontak di website ini, atau (3) Datang langsung ke kantor PKBM. Tim kami akan menghubungi Anda dalam 1x24 jam.',      'kategori' => 'pmb',  'urutan' => 4],
            ['pertanyaan' => 'Apakah ada biaya pendidikan?',                                       'jawaban' => 'PKBM Pintar Berbakat memiliki kebijakan biaya yang transparan dan terjangkau. Terdapat juga program beasiswa untuk murid yang memenuhi kriteria. Hubungi admin untuk informasi biaya terkini.',               'kategori' => 'pmb',  'urutan' => 5],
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
        // Pastikan seluruh 6 peran resmi Spatie tersedia
        $peranDaftar = ['admin', 'kepala_sekolah', 'tutor', 'murid', 'orang_tua', 'asesor'];
        foreach ($peranDaftar as $namaPeran) {
            Role::firstOrCreate(['name' => $namaPeran, 'guard_name' => 'web']);
        }
    }
}

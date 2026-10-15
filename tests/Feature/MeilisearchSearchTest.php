<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\DokumenAkreditasi;
use App\Models\KeuanganTransaksiKas;
use App\Models\Pengguna;
use App\Models\PesanMasuk;
use App\Models\PesertaDidik;
use App\Models\Postingan;
use App\Models\ProgramPendidikan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MeilisearchSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['meilisearch.aktif' => false]);
    }

    public function test_artisan_meili_status_command_berjalan_lancar(): void
    {
        $this->artisan('meili:status')
            ->expectsOutputToContain('STATUS SERVER MEILISEARCH SIMPIKAT')
            ->assertExitCode(0);
    }

    public function test_artisan_meili_buat_indeks_command_berjalan_lancar(): void
    {
        $this->artisan('meili:buat-indeks')
            ->expectsOutputToContain('PEMBUATAN INDEKS MEILISEARCH SIMPIKAT')
            ->assertExitCode(0);
    }

    public function test_artisan_meili_reindex_command_berjalan_lancar(): void
    {
        ProgramPendidikan::create([
            'kode_program'      => 'paket_c',
            'judul'             => 'Pendidikan Kesetaraan Paket C',
            'slug'              => 'paket-c',
            'deskripsi_singkat' => 'Setara SMA',
            'deskripsi_lengkap' => '<p>Program setara SMA.</p>',
            'is_aktif'          => true,
            'urutan'            => 1,
        ]);

        $this->artisan('meili:reindex')
            ->expectsOutputToContain('SINKRONISASI MASSAL (REINDEX) MEILISEARCH')
            ->assertExitCode(0);
    }

    public function test_pencarian_program_menggunakan_trait_dapat_dicari_meili_fallback(): void
    {
        $program = ProgramPendidikan::create([
            'kode_program'      => 'paket_a',
            'judul'             => 'Pendidikan Kesetaraan Paket A',
            'slug'              => 'paket-a',
            'deskripsi_singkat' => 'Program Sekolah Dasar',
            'deskripsi_lengkap' => '<p>Setara SD.</p>',
            'is_aktif'          => true,
            'urutan'            => 1,
        ]);

        $hasil = ProgramPendidikan::cariMeili('Paket A');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $program->id));
    }

    public function test_pencarian_peserta_didik_menggunakan_trait_dapat_dicari_meili_fallback(): void
    {
        $siswa = PesertaDidik::create([
            'nomor_register'     => 'REG-2026-0001',
            'nama_lengkap'       => 'Siti Nurhaliza',
            'jenis_kelamin'      => 'P',
            'nik'                => '3201010101010001',
            'nisn'               => '0012345678',
            'tempat_lahir'       => 'Bandung',
            'tanggal_lahir'      => '2005-04-12',
            'nomor_wa'           => '08123456789',
            'alamat_lengkap'     => 'Jl. Merdeka No. 45',
            'status'             => 'aktif',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas'      => 'Kelas 12',
        ]);

        $hasil = PesertaDidik::cariMeili('Nurhaliza');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $siswa->id));
    }

    public function test_pencarian_postingan_menggunakan_trait_dapat_dicari_meili_fallback(): void
    {
        $penulis = Pengguna::create([
            'nama'          => 'Admin Redaksi',
            'nama_pengguna' => 'redaksi',
            'email'         => 'redaksi@simpikat.sch.id',
            'kata_sandi'    => bcrypt('password'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);

        $post = Postingan::create([
            'penulis_id'   => $penulis->id,
            'judul'        => 'Jadwal Ujian Pendidikan Kesetaraan 2026',
            'slug'         => 'jadwal-ujian-2026',
            'kategori'     => 'pengumuman',
            'ringkasan'    => 'Pengumuman resmi jadwal ujian kesetaraan.',
            'konten'       => '<p>Pelaksanaan ujian berbasis komputer dimulai pekan depan.</p>',
            'status'       => 'terbit',
        ]);

        $hasil = Postingan::cariMeili('Jadwal Ujian');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $post->id));
    }

    public function test_pencarian_dokumen_akreditasi_menggunakan_trait_dapat_dicari_meili_fallback(): void
    {
        $dokumen = DokumenAkreditasi::create([
            'standar'       => 1,
            'butir_ke'      => 1,
            'judul'         => 'Dokumen Kurikulum Operasional Satuan Pendidikan (KOSP)',
            'deskripsi'     => 'Kurikulum operasional lembaga PKBM sesuai Kurikulum Merdeka.',
            'catatan_admin' => 'Lengkap dan terverifikasi',
            'status'        => 'ada',
        ]);

        $hasil = DokumenAkreditasi::cariMeili('KOSP');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $dokumen->id));
    }

    public function test_pencarian_pesan_masuk_menggunakan_trait_dapat_dicari_meili_fallback(): void
    {
        $pesan = PesanMasuk::create([
            'kategori'      => 'calon_siswa',
            'nama_pengirim' => 'Rian Hidayat',
            'nomor_wa'      => '081234567890',
            'daerah_asal'   => 'Surabaya',
            'isi_pesan'     => 'Ingin menanyakan pendaftaran kejar paket B.',
            'status'        => 'belum_dibalas',
        ]);

        $hasil = PesanMasuk::cariMeili('Rian Hidayat');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $pesan->id));
    }

    public function test_pencarian_transaksi_kas_menggunakan_trait_dapat_dicari_meili_fallback(): void
    {
        $transaksi = KeuanganTransaksiKas::create([
            'nomor_transaksi' => 'KM-20261016-ABCD',
            'tanggal'         => now(),
            'jenis'           => 'masuk',
            'label_kategori'  => 'Dana BOSP Reguler Tahap 1',
            'nominal'         => 45000000,
            'keterangan'      => 'Pencairan dana bantuan operasional satuan pendidikan',
            'nama_pihak'      => 'Dinas Pendidikan',
        ]);

        $hasil = KeuanganTransaksiKas::cariMeili('BOSP Reguler');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $transaksi->id));
    }

    public function test_mock_meilisearch_client_search_berhasil(): void
    {
        config([
            'meilisearch.aktif'   => true,
            'meilisearch.host'    => 'http://127.0.0.1:7700',
            'meilisearch.api_key' => 'masterKey123',
        ]);

        $program = ProgramPendidikan::create([
            'kode_program'      => 'paket_b',
            'judul'             => 'Pendidikan Kesetaraan Paket B',
            'slug'              => 'paket-b',
            'deskripsi_singkat' => 'Setara SMP',
            'deskripsi_lengkap' => '<p>Program setara SMP.</p>',
            'is_aktif'          => true,
            'urutan'            => 1,
        ]);

        Http::fake([
            'http://127.0.0.1:7700/indexes/simpikat_program_pendidikan/search' => Http::response([
                'hits' => [
                    [
                        'id'                => $program->id,
                        'kode_program'      => 'paket_b',
                        'judul'             => 'Pendidikan Kesetaraan Paket B',
                        'slug'              => 'paket-b',
                        'deskripsi_singkat' => 'Setara SMP',
                        'deskripsi_lengkap' => 'Program setara SMP.',
                        'is_aktif'          => true,
                        '_formatted'        => [
                            'judul' => 'Pendidikan Kesetaraan <em>Paket B</em>',
                        ],
                    ],
                ],
                'estimatedTotalHits' => 1,
                'limit'              => 20,
                'offset'             => 0,
                'processingTimeMs'   => 1,
                'query'              => 'Paket B',
            ], 200),
        ]);

        $hasil = ProgramPendidikan::cariMeili('Paket B');

        $this->assertNotEmpty($hasil);
        $this->assertEquals($program->id, $hasil->first()->id);
        $this->assertNotNull($hasil->first()->getAttribute('_formatted'));
    }
}

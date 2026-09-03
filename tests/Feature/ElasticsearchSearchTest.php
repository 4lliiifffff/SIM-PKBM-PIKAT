<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\DokumenAkreditasi;
use App\Models\Pengguna;
use App\Models\PesanMasuk;
use App\Models\PesertaDidik;
use App\Models\Postingan;
use App\Models\ProgramPendidikan;
use App\Services\Elasticsearch\LayananElasticsearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ElasticsearchSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['elasticsearch.aktif' => false]);
    }

    public function test_artisan_elastic_status_command_berjalan_lancar(): void
    {
        $this->artisan('elastic:status')
            ->expectsOutputToContain('STATUS CLUSTER ELASTICSEARCH SIMPIKAT')
            ->assertExitCode(0);
    }

    public function test_artisan_elastic_buat_indeks_command_berjalan_lancar(): void
    {
        $this->artisan('elastic:buat-indeks')
            ->expectsOutputToContain('PEMBUATAN INDEKS ELASTICSEARCH SIMPIKAT')
            ->assertExitCode(0);
    }

    public function test_artisan_elastic_reindex_command_berjalan_lancar(): void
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

        $this->artisan('elastic:reindex')
            ->expectsOutputToContain('SINKRONISASI MASSAL (REINDEX) ELASTICSEARCH')
            ->assertExitCode(0);
    }

    public function test_pencarian_program_menggunakan_trait_dapat_dicari_elastic_fallback(): void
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

        $hasil = ProgramPendidikan::cariElastic('Paket A');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $program->id));
    }

    public function test_pencarian_peserta_didik_menggunakan_trait_dapat_dicari_elastic_fallback(): void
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

        $hasil = PesertaDidik::cariElastic('Nurhaliza');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $siswa->id));
    }

    public function test_pencarian_postingan_menggunakan_trait_dapat_dicari_elastic_fallback(): void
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
            'judul'        => 'Jadwal Ujian Nasional Pendidikan Kesetaraan 2026',
            'slug'         => 'jadwal-un-2026',
            'kategori'     => 'pengumuman',
            'ringkasan'    => 'Pengumuman resmi jadwal ujian.',
            'konten'       => '<p>Pelaksanaan ujian berbasis komputer dimulai pekan depan.</p>',
            'status'       => 'terbit',
        ]);

        $hasil = Postingan::cariElastic('Ujian Nasional');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $post->id));
    }

    public function test_pencarian_dokumen_akreditasi_menggunakan_trait_dapat_dicari_elastic_fallback(): void
    {
        $dokumen = DokumenAkreditasi::create([
            'standar'       => 1,
            'butir_ke'      => 1,
            'judul'         => 'Dokumen Kurikulum Tingkat Satuan Pendidikan (KTSP)',
            'deskripsi'     => 'Kurikulum operasional lembaga PKBM.',
            'catatan_admin' => 'Lengkap dan terverifikasi',
            'status'        => 'ada',
        ]);

        $hasil = DokumenAkreditasi::cariElastic('KTSP');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $dokumen->id));
    }

    public function test_pencarian_pesan_masuk_menggunakan_trait_dapat_dicari_elastic_fallback(): void
    {
        $pesan = PesanMasuk::create([
            'kategori'      => 'calon_siswa',
            'nama_pengirim' => 'Rian Hidayat',
            'nomor_wa'      => '081234567890',
            'daerah_asal'   => 'Surabaya',
            'isi_pesan'     => 'Ingin menanyakan pendaftaran kursus digital vokasi.',
            'status'        => 'belum_dibalas',
        ]);

        $hasil = PesanMasuk::cariElastic('Rian Hidayat');

        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $pesan->id));
    }

    public function test_mock_elasticsearch_client_search_berhasil(): void
    {
        config([
            'elasticsearch.aktif' => true,
            'elasticsearch.host'  => 'http://127.0.0.1:9200',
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
            'http://127.0.0.1:9200/*' => Http::response([
                'took' => 5,
                'hits' => [
                    'total' => ['value' => 1],
                    'hits' => [
                        [
                            '_id'        => (string) $program->id,
                            '_score'     => 1.5,
                            '_source'    => $program->keArrayPencarian(),
                            'highlight'  => ['judul' => ['<em>Paket B</em>']],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $hasil = ProgramPendidikan::cariElastic('Paket B');

        $this->assertNotEmpty($hasil);
        $this->assertEquals($program->id, $hasil->first()->id);
        $this->assertNotNull($hasil->first()->getAttribute('_highlight'));
    }
}

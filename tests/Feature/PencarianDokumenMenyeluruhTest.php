<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\BahanAjar;
use App\Models\BospLampiranPdf;
use App\Models\DokumenAkreditasi;
use App\Models\KeuanganTransaksiKas;
use App\Models\MitraKerjasama;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Services\Kearsipan\LayananEkstraksiDokumenTerpadu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PencarianDokumenMenyeluruhTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config(['meilisearch.aktif' => false]); // Uji dengan basis data fallback aktif

        $this->admin = Pengguna::create([
            'nama'          => 'Admin Tata Usaha',
            'nama_pengguna' => 'admin_tu',
            'email'         => 'admin_tu@simpikat.sch.id',
            'kata_sandi'    => bcrypt('password'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);

        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $this->admin->assignRole('admin');
    }

    public function test_pencarian_buku_induk_berdasarkan_nama_orang_tua(): void
    {
        $siswa = PesertaDidik::create([
            'nomor_register'     => 'REG-2026-9001',
            'nama_lengkap'       => 'Muhammad Fajar Alamsyah',
            'jenis_kelamin'      => 'L',
            'nomor_wa'           => '081234567891',
            'nik'                => '3204010101019001',
            'nisn'               => '0098765432',
            'tempat_lahir'       => 'Bandung',
            'tanggal_lahir'      => '2006-05-10',
            'nama_ayah'          => 'Bambang Sudarmono',
            'pekerjaan_ayah'     => 'Wiraswasta',
            'nama_ibu'           => 'Rina Marlina',
            'alamat_lengkap'     => 'Kp. Sukamenak RT 02 RW 05',
            'status'             => 'aktif',
            'program_pendidikan' => 'Paket C',
        ]);

        $hasilAyah = PesertaDidik::cariMeili('Sudarmono');
        $this->assertNotEmpty($hasilAyah);
        $this->assertTrue($hasilAyah->contains('id', $siswa->id));

        $hasilIbu = PesertaDidik::cariMeili('Rina Marlina');
        $this->assertNotEmpty($hasilIbu);
        $this->assertTrue($hasilIbu->contains('id', $siswa->id));
    }

    public function test_pencarian_buku_induk_berdasarkan_sekolah_asal_dan_nomor_ijazah(): void
    {
        $siswa = PesertaDidik::create([
            'nomor_register'                   => 'REG-2026-9002',
            'nama_lengkap'                     => 'Anisa Rahmawati',
            'jenis_kelamin'                    => 'P',
            'nomor_wa'                         => '081234567892',
            'nik'                              => '3204010101019002',
            'nisn'                             => '0098765433',
            'tempat_lahir'                     => 'Bandung',
            'tanggal_lahir'                    => '2007-08-20',
            'alamat_lengkap'                   => 'Jl. Terusan Buah Batu No. 10',
            'pendidikan_sebelumnya_lulusan'    => 'SMP Negeri 2 Bojongsoang',
            'pendidikan_sebelumnya_nomor_sttb' => 'DN-02/DIK/2023/889911',
            'status'                           => 'aktif',
            'program_pendidikan'               => 'Paket C',
        ]);

        $hasilSekolah = PesertaDidik::cariMeili('Bojongsoang');
        $this->assertNotEmpty($hasilSekolah);
        $this->assertTrue($hasilSekolah->contains('id', $siswa->id));

        $hasilIjazah = PesertaDidik::cariMeili('889911');
        $this->assertNotEmpty($hasilIjazah);
        $this->assertTrue($hasilIjazah->contains('id', $siswa->id));
    }

    public function test_layanan_ekstraksi_dokumen_dapat_menggabungkan_metadata_dan_teks(): void
    {
        $service = new LayananEkstraksiDokumenTerpadu();

        $hasil = $service->gabungkanDenganMetadata("Teks hasil pindaian naskah dokumen belanja resmi", [
            'nomor_kuitansi' => 'KWT-BOSP-2026-001',
            'nama_rekanan'   => 'Toko Alat Tulis Berkah',
            'rincian_item'   => '10 Rim Kertas A4, 5 Buah Spidol Snowman',
            'catatan'        => 'Belanja tahap pertama',
        ]);

        $this->assertStringContainsString('KWT-BOSP-2026-001', $hasil);
        $this->assertStringContainsString('Toko Alat Tulis Berkah', $hasil);
        $this->assertStringContainsString('10 Rim Kertas A4', $hasil);
        $this->assertStringContainsString('Teks hasil pindaian', $hasil);
    }

    public function test_pencarian_dokumen_bosp_berdasarkan_isi_teks_dan_rincian(): void
    {
        $bosp = BospLampiranPdf::create([
            'tahun_anggaran'     => 2026,
            'tahap'              => 'tahap_1',
            'kategori_lampiran'  => 'kuitansi_belanja',
            'judul_dokumen'      => 'Kuitansi Pengadaan Perlengkapan Belajar Modul',
            'nomor_surat_berkas' => 'BOSP/2026/01/KW-09',
            'nama_rekanan'       => 'Percetakan Sahabat Edukasi',
            'rincian_item'       => 'Cetak 50 Eksemplar Modul Sosiologi dan Antropologi Kesetaraan',
            'isi_teks_dokumen'   => 'Telah diterima pembayaran tunai lunas untuk belanja modul cetak bahan ajar kurikulum',
            'file_pdf_path'      => 'bosp/lampiran/2026/kuitansi/kw09.pdf',
            'ukuran_file_byte'   => 120400,
            'jumlah_halaman'     => 2,
            'urutan'             => 1,
            'is_wajib'           => true,
            'diunggah_oleh'      => $this->admin->id,
        ]);

        $hasilRincian = BospLampiranPdf::cariMeili('Sosiologi');
        $this->assertNotEmpty($hasilRincian);
        $this->assertTrue($hasilRincian->contains('id', $bosp->id));

        $hasilIsi = BospLampiranPdf::cariMeili('pembayaran tunai');
        $this->assertNotEmpty($hasilIsi);
        $this->assertTrue($hasilIsi->contains('id', $bosp->id));
    }

    public function test_pencarian_bukti_fisik_akreditasi_berdasarkan_isi_dokumen(): void
    {
        $akreditasi = DokumenAkreditasi::create([
            'standar'          => 2,
            'butir_ke'         => 14,
            'judul'            => 'Dokumen Silabus dan Kurikulum Operasional',
            'deskripsi'        => 'Struktur muatan pembelajaran fase E dan fase F',
            'isi_teks_dokumen' => 'Capaian Pembelajaran (CP) dan Alur Tujuan Pembelajaran (ATP) mata pelajaran pilihan',
            'file_url'         => 'akreditasi/dokumen/butir14.pdf',
            'tipe_file'        => 'pdf',
            'ukuran_file'      => 45000,
            'status'           => 'ada',
            'diunggah_oleh'    => $this->admin->id,
        ]);

        $hasil = DokumenAkreditasi::cariMeili('Tujuan Pembelajaran');
        $this->assertNotEmpty($hasil);
        $this->assertTrue($hasil->contains('id', $akreditasi->id));
    }

    public function test_pencarian_kemitraan_mou_dan_bahan_ajar(): void
    {
        $mitra = MitraKerjasama::create([
            'nama_mitra'       => 'Puskesmas Kecamatan Baleendah',
            'nomor_mou'        => '440/MoU-012/PKM-BL/2026',
            'jenis_kerjasama'  => 'Pemeriksaan Kesehatan dan Penyuluhan ABK',
            'status'           => 'aktif',
            'keterangan'       => 'Penyuluhan berkala kesehatan gigi dan gizi siswa kesetaraan',
            'isi_teks_dokumen' => 'Naskah kesepakatan bersama program skrining kesehatan reproduksi remaja',
        ]);

        $hasilMitra = MitraKerjasama::cariMeili('Baleendah');
        $this->assertNotEmpty($hasilMitra);
        $this->assertTrue($hasilMitra->contains('id', $mitra->id));

        $bahan = BahanAjar::create([
            'judul'            => 'Modul Pendidikan Kewarganegaraan Fase F',
            'jenis'            => 'modul',
            'pengarang'        => 'Dra. Endang Setyawati',
            'penerbit'         => 'Pusat Kurikulum dan Perbukuan',
            'isi_teks_dokumen' => 'Bab 3: Harmonisasi Hak dan Kewajiban Warga Negara dalam Demokrasi Pancasila',
        ]);

        $hasilBahan = BahanAjar::cariMeili('Harmonisasi Hak');
        $this->assertNotEmpty($hasilBahan);
        $this->assertTrue($hasilBahan->contains('id', $bahan->id));
    }

    public function test_endpoint_spotlight_search_global_mengembalikan_json_terkelompok(): void
    {
        $siswa = PesertaDidik::create([
            'nomor_register'     => 'REG-2026-9099',
            'nama_lengkap'       => 'Daffa Pratama',
            'jenis_kelamin'      => 'L',
            'nomor_wa'           => '081234567893',
            'nik'                => '3204010101019099',
            'nisn'               => '0098765499',
            'tempat_lahir'       => 'Bandung',
            'tanggal_lahir'      => '2006-01-01',
            'alamat_lengkap'     => 'Jl. Bojongsoang Raya No. 12',
            'status'             => 'aktif',
            'program_pendidikan' => 'Paket C',
        ]);

        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.pencarian.global', ['q' => 'Daffa']));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'kata_kunci',
                'total_hasil',
                'kategori' => [
                    'buku_induk',
                    'pmb',
                    'tutor',
                    'rombel',
                    'bosp',
                    'akreditasi',
                    'kemitraan',
                    'keuangan',
                    'akademik',
                    'sarpras',
                ],
            ]);

        $data = $response->json();
        $this->assertGreaterThanOrEqual(1, $data['total_hasil']);
        $this->assertEquals('Daffa Pratama', $data['kategori']['buku_induk'][0]['judul']);
    }

    public function test_pencarian_calon_murid_pmb_dan_tutor_ptk(): void
    {
        $pmb = \App\Models\PendaftaranPmb::create([
            'nomor_pendaftaran'  => 'PMB-202610-7788',
            'nama_lengkap'       => 'Siti Nurhaliza PMB',
            'nomor_wa'           => '085799998888',
            'tujuan_program'     => 'Paket B',
            'daerah_asal'        => 'Kota Bandung',
            'status'             => 'menunggu_verifikasi',
        ]);

        $hasilPmb = \App\Models\PendaftaranPmb::cariMeili('Nurhaliza');
        $this->assertNotEmpty($hasilPmb);
        $this->assertTrue($hasilPmb->contains('id', $pmb->id));

        $tutor = \App\Models\Pengguna::create([
            'nama'                 => 'Hendra Gunawan, M.Pd.',
            'nama_pengguna'        => 'hendra_tutor',
            'email'                => 'hendra.gunawan@example.com',
            'kata_sandi'           => bcrypt('password123'),
            'nomor_nuptk'          => '9876543210123456',
            'gelar_akademik'       => 'M.Pd.',
            'pendidikan_terakhir'  => 'S2 Pendidikan Luar Sekolah',
            'institusi_pendidikan' => 'Universitas Pendidikan Indonesia',
            'peran'                => 'tutor',
            'status'               => 'aktif',
        ]);

        $hasilTutor = \App\Models\Pengguna::cariMeili('9876543210123456');
        $this->assertNotEmpty($hasilTutor);
        $this->assertTrue($hasilTutor->contains('id', $tutor->id));

        // Uji endpoint spotlight menemukan data calon PMB dan tutor
        $respPmb = $this->actingAs($this->admin)->getJson(route('admin.pencarian.global', ['q' => 'Nurhaliza']));
        $respPmb->assertStatus(200);
        $this->assertEquals('Siti Nurhaliza PMB', $respPmb->json('kategori.pmb.0.judul'));

        $respTutor = $this->actingAs($this->admin)->getJson(route('admin.pencarian.global', ['q' => 'Hendra']));
        $respTutor->assertStatus(200);
        $this->assertEquals('Hendra Gunawan, M.Pd.', $respTutor->json('kategori.tutor.0.judul'));
    }
}

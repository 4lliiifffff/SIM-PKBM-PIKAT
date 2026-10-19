<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\DokumenPesertaDidik;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class KonfirmasiDapodikMuridPindahanTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $adminUser;
    private Pengguna $muridUser;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);

        $this->adminUser = Pengguna::create([
            'nama'          => 'Admin Tata Usaha',
            'nama_pengguna' => 'admin.tu',
            'email'         => 'admin.tu@simpikat.test',
            'kata_sandi'    => \Illuminate\Support\Facades\Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->adminUser->assignRole('admin');

        $this->muridUser = Pengguna::create([
            'nama'          => 'Budi Pindahan',
            'nama_pengguna' => 'budi.pindahan',
            'email'         => 'budi.pindahan@simpikat.test',
            'kata_sandi'    => \Illuminate\Support\Facades\Hash::make('password123'),
            'peran'         => 'murid',
            'status'        => 'aktif',
        ]);
        $this->muridUser->assignRole('murid');
    }

    public function test_murid_pindahan_baru_otomatis_tercatat_di_kelas_awal_sebelum_konfirmasi_dapodik(): void
    {
        $response = $this->actingAs($this->adminUser)->post(route('admin.buku_induk.simpan'), [
            'nama_lengkap'              => 'Budi Santoso',
            'nama_pengguna'             => 'budi.santoso.pindahan',
            'email'                     => 'budi.santoso@simpikat.test',
            'jenis_kelamin'             => 'L',
            'tempat_lahir'              => 'Surabaya',
            'tanggal_lahir'             => '2008-05-12',
            'nik'                       => '3201012345678901',
            'nomor_wa'                  => '081234567890',
            'program_pendidikan'        => 'Paket C',
            'tingkat_kelas'             => '12', // Diajukan kelas 12
            'tingkat_kelas_pengajuan'   => '12',
            'pindahan_dari_sekolah'     => 'SMA Negeri 5 Surabaya',
            'pindahan_alasan'           => 'Pindah domisili orang tua',
            'nomor_surat_pernyataan'    => 'SP-MUTASI/2026/001',
        ]);

        $response->assertRedirect();

        $siswa = PesertaDidik::where('nama_lengkap', 'Budi Santoso')->first();
        $this->assertNotNull($siswa);

        // Siswa adalah pindahan
        $this->assertTrue($siswa->is_pindahan);
        $this->assertTrue($siswa->is_pindahan_belum_dikonfirmasi);
        $this->assertFalse($siswa->is_pindahan_terkonfirmasi);

        // Sebelum dikonfirmasi, tingkat kelas WAJIB tercatat di kelas awal program (Paket C = 10)
        $this->assertEquals('10', $siswa->tingkat_kelas);
        $this->assertEquals('12', $siswa->tingkat_kelas_pengajuan);
        $this->assertEquals('belum_dikonfirmasi', $siswa->status_konfirmasi_dapodik);
        $this->assertStringContainsString('Menunggu Konfirmasi Dapodik: Kelas 12', $siswa->label_kategori_masuk);
    }

    public function test_admin_tu_dapat_mengonfirmasi_kesesuaian_dapodik_dengan_surat_dan_bukti_rapor(): void
    {
        Storage::fake('public');

        $siswa = PesertaDidik::create([
            'pengguna_id'               => $this->muridUser->id,
            'nomor_register'            => 'REG-2026-0001',
            'nomor_induk'               => 'IND-10001',
            'nama_lengkap'              => 'Siti Pindahan',
            'jenis_kelamin'             => 'P',
            'tempat_lahir'              => 'Bandung',
            'tanggal_lahir'             => '2008-04-10',
            'alamat_lengkap'            => 'Jl. Belajar Mandiri No. 10',
            'nik'                       => '3201019876543210',
            'nomor_wa'                  => '081298765432',
            'program_pendidikan'        => 'Paket C',
            'tingkat_kelas'             => '10', // Kelas awal
            'tingkat_kelas_pengajuan'   => '12', // Pengajuan kelas 12
            'pindahan_dari_sekolah'     => 'SMA Swasta Teladan',
            'pindahan_alasan'           => 'Mengikuti orang tua',
            'status_konfirmasi_dapodik' => 'belum_dikonfirmasi',
            'nomor_surat_pernyataan'    => 'SP/ORTU/2026/99',
            'status_siswa'              => 'aktif',
        ]);

        $fileBukti = UploadedFile::fake()->create('surat_pernyataan_dan_rapor.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->adminUser)->post(route('admin.buku_induk.konfirmasi_dapodik', $siswa->id), [
            'nomor_surat_konfirmasi_dapodik' => '421.9/550/DISDIK/2026',
            'tanggal_konfirmasi_dapodik'     => '2026-10-16',
            'tingkat_kelas_tujuan'           => '12',
            'nomor_surat_pernyataan'         => 'SP/ORTU/2026/99-REVISI',
            'catatan_konfirmasi_dapodik'     => 'Transkrip rapor semester 1-4 telah dicocokkan dengan data Dapodik dan valid.',
            'berkas_surat_pernyataan'        => $fileBukti,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $siswa->refresh();

        // Setelah dikonfirmasi, tingkat kelas efektif menjadi Kelas 12
        $this->assertEquals('terkonfirmasi', $siswa->status_konfirmasi_dapodik);
        $this->assertEquals('12', $siswa->tingkat_kelas);
        $this->assertEquals('421.9/550/DISDIK/2026', $siswa->nomor_surat_konfirmasi_dapodik);
        $this->assertEquals('2026-10-16', $siswa->tanggal_konfirmasi_dapodik->toDateString());
        $this->assertNotNull($siswa->berkas_surat_pernyataan_url);

        // Berkas terunggah juga masuk ke relasi dokumen_peserta_didik
        $dokumen = DokumenPesertaDidik::where('peserta_didik_id', $siswa->id)
            ->where('jenis_dokumen', 'surat_mutasi')
            ->first();
        $this->assertNotNull($dokumen);
        $this->assertStringContainsString('surat_pernyataan_dan_rapor.pdf', $dokumen->nama_berkas);

        // Label status menjadi pindahan sah terkonfirmasi
        $this->assertTrue($siswa->is_pindahan_terkonfirmasi);
        $this->assertStringContainsString('Pindahan Sah (Kelas 12 - Terkonfirmasi Dapodik)', $siswa->label_kategori_masuk);
    }

    public function test_admin_tu_dapat_membatalkan_konfirmasi_dapodik_dan_mereset_ke_kelas_awal(): void
    {
        $siswa = PesertaDidik::create([
            'nomor_register'                 => 'REG-2026-0002',
            'nomor_induk'                    => 'IND-10002',
            'nama_lengkap'                   => 'Rian Pindahan',
            'jenis_kelamin'                  => 'L',
            'tempat_lahir'                   => 'Surabaya',
            'tanggal_lahir'                  => '2007-12-05',
            'alamat_lengkap'                 => 'Jl. Merdeka No. 22',
            'nik'                            => '3201011122334455',
            'nomor_wa'                       => '081211223344',
            'program_pendidikan'             => 'Paket C',
            'tingkat_kelas'                  => '12', // Sudah terkonfirmasi sebelumnya
            'tingkat_kelas_pengajuan'        => '12',
            'pindahan_dari_sekolah'          => 'SMA Luar Kota',
            'status_konfirmasi_dapodik'      => 'terkonfirmasi',
            'nomor_surat_konfirmasi_dapodik' => '421.9/111/DISDIK/2026',
            'tanggal_konfirmasi_dapodik'     => '2026-10-10',
            'status_siswa'                   => 'aktif',
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.buku_induk.batalkan_konfirmasi_dapodik', $siswa->id));

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $siswa->refresh();

        // Status kembali belum dikonfirmasi dan kelas kembali ke kelas awal program (Paket C = 10)
        $this->assertEquals('belum_dikonfirmasi', $siswa->status_konfirmasi_dapodik);
        $this->assertEquals('10', $siswa->tingkat_kelas);
        $this->assertStringContainsString('Dibatalkan', (string)$siswa->catatan_konfirmasi_dapodik);
    }

    public function test_dashboard_murid_menampilkan_banner_informasi_penyetaraan_dapodik(): void
    {
        $siswa = PesertaDidik::create([
            'pengguna_id'               => $this->muridUser->id,
            'nomor_register'            => 'REG-2026-0003',
            'nomor_induk'               => 'IND-10003',
            'nama_lengkap'              => $this->muridUser->nama,
            'jenis_kelamin'             => 'L',
            'tempat_lahir'              => 'Jakarta',
            'tanggal_lahir'             => '2008-01-01',
            'alamat_lengkap'            => 'Jl. Pintar Berbakat No. 5',
            'nik'                       => '3201015566778899',
            'nomor_wa'                  => '081255667788',
            'program_pendidikan'        => 'Paket C',
            'tingkat_kelas'             => '10', // Tercatat sementara kelas 10
            'tingkat_kelas_pengajuan'   => '12', // Pengajuan kelas 12
            'pindahan_dari_sekolah'     => 'SMK Merdeka Sejahtera',
            'status_konfirmasi_dapodik' => 'belum_dikonfirmasi',
            'status_siswa'              => 'aktif',
        ]);

        $response = $this->actingAs($this->muridUser)->get(route('murid.dashboard'));

        $response->assertOk();
        $response->assertSeeText('Informasi Penyetaraan Tingkat Kelas Dapodik');
        $response->assertSeeText('SMK Merdeka Sejahtera');
        $response->assertSeeText('Tercatat Sementara: Kelas 10');
        $response->assertSeeText('Kelas 12');
    }
}


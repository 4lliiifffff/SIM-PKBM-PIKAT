<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\KurikulumProgram;
use App\Models\PengaturanSitus;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PengajuanDapodikDisdikTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $adminUser;
    private TahunAjaran $tahunAjaran;
    private Rombel $rombel;
    private PesertaDidik $siswaBelumNisn;
    private PesertaDidik $siswaSudahNisn;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        $this->adminUser = Pengguna::create([
            'nama'          => 'Admin Tata Usaha',
            'nama_pengguna' => 'admin.tu',
            'email'         => 'admin.tu@simpikat.test',
            'kata_sandi'    => \Illuminate\Support\Facades\Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->adminUser->assignRole('admin');

        $this->tahunAjaran = TahunAjaran::create([
            'kode'            => '2026-1',
            'nama'            => '2026/2027 Ganjil',
            'semester'        => 'ganjil',
            'is_aktif'        => true,
            'tanggal_mulai'   => '2026-07-15',
            'tanggal_selesai' => '2026-12-20',
        ]);

        $this->rombel = Rombel::create([
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'nama_rombel'     => 'Paket C - Kelas X',
            'program'         => 'Paket C',
            'tingkat'         => 10,
        ]);

        $this->siswaBelumNisn = PesertaDidik::create([
            'nomor_register'                 => 'REG-2026-0001',
            'nama_lengkap'                   => 'Budi Santoso',
            'nama_panggilan'                 => 'Budi',
            'jenis_kelamin'                  => 'L',
            'tempat_lahir'                   => 'Bandung',
            'tanggal_lahir'                  => '2008-04-18',
            'agama'                          => 'Islam',
            'kewarganegaraan'                => 'WNI',
            'alamat_lengkap'                 => 'Jl. Buah Batu No. 120 Bandung',
            'nomor_wa'                       => '081234567899',
            'program_pendidikan'             => 'Paket C',
            'tingkat_kelas'                  => '10',
            'rombel_id'                      => $this->rombel->id,
            'diterima_di_kelompok'           => 'Paket C - Kelas X',
            'status_siswa'                   => 'aktif',
            'nisn'                           => null,
            'nik'                            => '3273010101080001',
            'is_pindahan'                    => false,
            'status_konfirmasi_dapodik'      => 'belum_dikonfirmasi',
        ]);

        $this->siswaSudahNisn = PesertaDidik::create([
            'nomor_register'                 => 'REG-2026-0002',
            'nama_lengkap'                   => 'Siti Aisyah',
            'nama_panggilan'                 => 'Siti',
            'jenis_kelamin'                  => 'P',
            'tempat_lahir'                   => 'Bandung',
            'tanggal_lahir'                  => '2007-08-20',
            'agama'                          => 'Islam',
            'kewarganegaraan'                => 'WNI',
            'alamat_lengkap'                 => 'Jl. Kiaracondong No. 45 Bandung',
            'nomor_wa'                       => '081234567888',
            'program_pendidikan'             => 'Paket C',
            'tingkat_kelas'                  => '10',
            'rombel_id'                      => $this->rombel->id,
            'diterima_di_kelompok'           => 'Paket C - Kelas X',
            'status_siswa'                   => 'aktif',
            'nisn'                           => '0071234567',
            'nik'                            => '3273010202070002',
            'is_pindahan'                    => true,
            'pindahan_dari_sekolah'          => 'SMA Pasundan 1 Bandung',
            'status_konfirmasi_dapodik'      => 'belum_dikonfirmasi',
        ]);
    }

    public function test_halaman_monitoring_dapodik_kesiswaan_dapat_diakses_admin(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.pengajuan_dapodik.index'));

        $response->assertOk();
        $response->assertSee('Monitoring Data Dapodik Kesiswaan');
        $response->assertSee('Total Warga Belajar');
        $response->assertSee('Belum Ber-NISN');
        $response->assertSee('NISN Terdata');
        $response->assertSee('Portal FK-PKBM Kota Bandung');
        $response->assertSee('8 Format Template Resmi Pelaporan Dapodik');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Siti Aisyah');
    }

    public function test_halaman_monitoring_murni_tanpa_fitur_input_pengajuan_berkas(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.pengajuan_dapodik.index'));

        $response->assertOk();
        // Memastikan tidak ada form input pengajuan baru
        $response->assertDontSee('modal-tambah-pengajuan');
        $response->assertDontSee('Catat Monitoring Berkas');
        $response->assertDontSee('Unggah Form Excel');
    }

    public function test_filter_dan_pencarian_monitoring_dapodik_berfungsi(): void
    {
        // Cari siswa berdasarkan nama
        $responseCari = $this->actingAs($this->adminUser)->get(route('admin.pengajuan_dapodik.index', [
            'q' => 'Budi',
        ]));

        $responseCari->assertOk();
        $responseCari->assertSee('Budi Santoso');
        $responseCari->assertDontSee('Siti Aisyah');

        // Filter status belum ber-NISN
        $responseFilterNisn = $this->actingAs($this->adminUser)->get(route('admin.pengajuan_dapodik.index', [
            'status_dapodik' => 'belum_nisn',
        ]));

        $responseFilterNisn->assertOk();
        $responseFilterNisn->assertSee('Budi Santoso');
        $responseFilterNisn->assertDontSee('Siti Aisyah');
    }

    public function test_konfirmasi_sah_status_dapodik_siswa(): void
    {
        $response = $this->actingAs($this->adminUser)->post(route('admin.pengajuan_dapodik.konfirmasi', $this->siswaBelumNisn->id), [
            'nomor_konfirmasi_dapodik' => 'SP-DAPODIK-BDG/2026/099',
            'tanggal_konfirmasi_sah'   => '2026-10-22',
            'catatan_verifikasi'       => 'Telah disetujui Disdik Kota Bandung dan sinkron di SP Dapodik.',
        ]);

        $response->assertRedirect(route('admin.pengajuan_dapodik.index'));
        $response->assertSessionHas('sukses');

        $siswaSegar = $this->siswaBelumNisn->fresh();
        $this->assertEquals('terkonfirmasi', $siswaSegar->status_konfirmasi_dapodik);
        $this->assertEquals('SP-DAPODIK-BDG/2026/099', $siswaSegar->nomor_surat_konfirmasi_dapodik);
        $this->assertEquals('2026-10-22', $siswaSegar->tanggal_konfirmasi_dapodik?->format('Y-m-d'));
    }

    public function test_cetak_surat_pengantar_resmi_per_siswa(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.pengajuan_dapodik.cetak_pengantar', [
            'siswa' => $this->siswaBelumNisn->id,
            'kategori' => 1,
        ]));

        $response->assertOk();
        $response->assertSee('421.9/REG-2026-0001/PKBM-PB/');
        $response->assertSee('Budi Santoso');
        $response->assertSee('REG-2026-0001');
        $response->assertSee('Paket C');
        $response->assertSee('Pengajuan Approval Siswa Baru');
        $response->assertSee('Kepala Dinas Pendidikan Kota Bandung');
        $response->assertSee('Penilik PAUD');
    }
}

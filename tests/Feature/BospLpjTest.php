<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\BospBerkasLegalitas;
use App\Models\BospLpj;
use App\Models\BospRkas;
use App\Models\BospTransaksi;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BospLpjTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;
    protected Pengguna $tutor;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama'          => 'Bendahara BOSP',
            'nama_pengguna' => 'bendahara_bosp',
            'email'         => 'bendahara@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->tutor = Pengguna::create([
            'nama'          => 'Tutor Budi',
            'nama_pengguna' => 'tutor_budi',
            'email'         => 'tutor@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'tutor',
            'status'        => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');
    }

    public function test_halaman_manajemen_bosp_dapat_diakses_oleh_admin(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.bosp.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen BOSP', false);
        $response->assertSee('Buku Kas Umum (BKU)', false);
        $response->assertSee('RKAS Tahapan', false);
    }

    public function test_non_admin_tidak_dapat_mengakses_modul_bosp(): void
    {
        $response = $this->actingAs($this->tutor)->get(route('admin.bosp.index'));
        $response->assertStatus(403);
    }

    public function test_dapat_memperbarui_konfigurasi_induk_lpj(): void
    {
        $lpj = BospLpj::create([
            'tahun_anggaran'     => 2026,
            'tahap'              => 'tahap_1',
            'judul_laporan'      => 'LPJ BOP Awal',
            'tanggal_pengesahan' => '2026-06-30',
            'pagu_anggaran'      => 65000000,
            'nama_kepala'        => 'Drs. H. Ahmad Sudrajat, M.Pd.',
            'nama_bendahara'     => 'Siti Rahmawati, S.E.',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.bosp.lpj.update', $lpj), [
            'judul_laporan'         => 'LPJ BOP Kesetaraan Tahap 1 2026 Terverifikasi',
            'nomor_surat_pengantar' => '421.9/100/PKBM/2026',
            'nomor_sptjm'           => 'SPTJM/2026/01',
            'tanggal_pengesahan'    => '2026-06-30',
            'pagu_anggaran'         => 70000000,
            'nama_kepala'           => 'Drs. H. Ahmad Sudrajat, M.Pd.',
            'nama_bendahara'        => 'Siti Rahmawati, S.E.',
            'status'                => 'diverifikasi',
        ]);

        $response->assertRedirect(route('admin.bosp.index', ['tahun' => 2026, 'tahap' => 'tahap_1']));
        $this->assertDatabaseHas('bosp_lpj', [
            'id'            => $lpj->id,
            'judul_laporan' => 'LPJ BOP Kesetaraan Tahap 1 2026 Terverifikasi',
            'pagu_anggaran' => 70000000,
            'status'        => 'diverifikasi',
        ]);
    }

    public function test_dapat_crud_rkas_bosp(): void
    {
        // 1. Create
        $response = $this->actingAs($this->admin)->post(route('admin.bosp.rkas.simpan'), [
            'tahun_anggaran' => 2026,
            'tahap'          => 'tahap_1',
            'kode_kegiatan'  => '02.01',
            'nama_kegiatan'  => 'Pengadaan Modul Pembelajaran Kurikulum Merdeka',
            'komponen_bosp'  => 'Pengadaan Modul & Bahan Ajar',
            'uraian_belanja' => 'Cetak Modul 50 Siswa Paket C',
            'volume'         => 50,
            'satuan'         => 'Paket',
            'tarif_harga'    => 200000,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bosp_rkas', [
            'kode_kegiatan'  => '02.01',
            'total_anggaran' => 10000000, // 50 * 200000
        ]);

        $rkas = BospRkas::where('kode_kegiatan', '02.01')->first();
        $this->assertNotNull($rkas);

        // 2. Update
        $this->actingAs($this->admin)->put(route('admin.bosp.rkas.update', $rkas), [
            'kode_kegiatan'  => '02.01',
            'nama_kegiatan'  => 'Pengadaan Modul Pembelajaran Paket C Lengkap',
            'komponen_bosp'  => 'Pengadaan Modul & Bahan Ajar',
            'uraian_belanja' => 'Cetak Modul 60 Siswa Paket C',
            'volume'         => 60,
            'satuan'         => 'Paket',
            'tarif_harga'    => 200000,
        ])->assertRedirect();

        $this->assertDatabaseHas('bosp_rkas', [
            'id'             => $rkas->id,
            'volume'         => 60,
            'total_anggaran' => 12000000,
        ]);

        // 3. Delete
        $this->actingAs($this->admin)->delete(route('admin.bosp.rkas.hapus', $rkas))->assertRedirect();
        $this->assertDatabaseMissing('bosp_rkas', ['id' => $rkas->id]);
    }

    public function test_dapat_mencatat_transaksi_pembukuan_dan_kalkulasi_saldo(): void
    {
        Storage::fake('public');

        $lpj = BospLpj::create([
            'tahun_anggaran'     => 2026,
            'tahap'              => 'tahap_1',
            'judul_laporan'      => 'LPJ BOP 2026',
            'tanggal_pengesahan' => '2026-06-30',
            'pagu_anggaran'      => 65000000,
            'nama_kepala'        => 'Kepala PKBM',
            'nama_bendahara'     => 'Bendahara',
        ]);

        // 1. Catat Penerimaan
        $this->actingAs($this->admin)->post(route('admin.bosp.transaksi.simpan'), [
            'bosp_lpj_id'       => $lpj->id,
            'tanggal'           => '2026-01-15',
            'nomor_bukti'       => 'BKM-01',
            'jenis_arus'        => 'masuk',
            'metode_pembayaran' => 'bank',
            'uraian'            => 'Penyaluran BOP Tahap 1',
            'nominal'           => 65000000,
        ])->assertRedirect();

        // 2. Catat Belanja Kena Pajak & Upload Bukti
        $this->actingAs($this->admin)->post(route('admin.bosp.transaksi.simpan'), [
            'bosp_lpj_id'       => $lpj->id,
            'tanggal'           => '2026-01-20',
            'nomor_bukti'       => 'BKK-01',
            'jenis_arus'        => 'keluar',
            'metode_pembayaran' => 'bank',
            'uraian'            => 'Pembelian Buku Teks & Modul',
            'penerima_pembayar' => 'CV Media Sarana Edukasi',
            'nominal'           => 12500000,
            'kena_pajak'        => 1,
            'jenis_pajak'       => 'PPh 22',
            'nominal_pajak'     => 187500,
            'ntpn_billing'      => 'NTPN-99887766',
            'tanggal_setor_pajak' => '2026-01-22',
            'komponen_bosp'     => 'Pengadaan Modul & Bahan Ajar',
            'kategori_belanja'  => 'Belanja Barang & Jasa',
            'file_kuitansi'     => UploadedFile::fake()->create('kuitansi.pdf', 100),
        ])->assertRedirect();

        $this->assertDatabaseHas('bosp_transaksi', [
            'nomor_bukti'   => 'BKK-01',
            'nominal'       => 12500000,
            'nominal_pajak' => 187500,
            'kena_pajak'    => true,
            'saldo_berjalan'=> 52500000, // 65.000.000 - 12.500.000
        ]);

        $lpj->refresh();
        $this->assertEquals(12500000, $lpj->total_realisasi);
        $this->assertEquals(52500000, $lpj->sisa_anggaran);
    }

    public function test_dapat_upload_dan_hapus_berkas_legalitas(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin)->post(route('admin.bosp.legalitas.simpan'), [
            'jenis_dokumen' => 'ktp_kepala',
            'nomor_dokumen' => '3171011408750004',
            'nama_file'     => 'KTP Kepala Sekolah',
            'berkas'        => UploadedFile::fake()->create('ktp.pdf', 200),
            'keterangan'    => 'KTP Resmi Pimpinan',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bosp_berkas_legalitas', [
            'jenis_dokumen' => 'ktp_kepala',
            'nomor_dokumen' => '3171011408750004',
        ]);

        $berkas = BospBerkasLegalitas::where('jenis_dokumen', 'ktp_kepala')->first();
        $this->assertNotNull($berkas);

        $this->actingAs($this->admin)->delete(route('admin.bosp.legalitas.hapus', $berkas))->assertRedirect();
        $this->assertDatabaseMissing('bosp_berkas_legalitas', ['id' => $berkas->id]);
    }

    public function test_dapat_merender_halaman_cetak_lpj_a4_lengkap(): void
    {
        $lpj = BospLpj::create([
            'tahun_anggaran'     => 2026,
            'tahap'              => 'tahap_1',
            'judul_laporan'      => 'Laporan Pertanggungjawaban BOP Kesetaraan',
            'tanggal_pengesahan' => '2026-06-30',
            'pagu_anggaran'      => 65000000,
            'nama_kepala'        => 'Drs. H. Ahmad Sudrajat, M.Pd.',
            'nama_bendahara'     => 'Siti Rahmawati, S.E.',
        ]);

        // Buat dummy siswa
        PesertaDidik::create([
            'nomor_register'     => 'REG-2026-0001',
            'nama_lengkap'       => 'Warga Belajar Pintar',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas'      => 10,
            'jenis_kelamin'      => 'L',
            'tempat_lahir'       => 'Jakarta',
            'tanggal_lahir'      => '2008-05-10',
            'nomor_wa'           => '081234567890',
            'alamat_lengkap'     => 'Jl. Percetakan Negara No. 12, Jakarta',
            'status_siswa'       => 'aktif',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.bosp.lpj.cetak', $lpj));
        $response->assertStatus(200);
        $response->assertSee('SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)');
        $response->assertSee('BAB I. LAPORAN KEGIATAN');
        $response->assertSee('BAB II. LAPORAN KEUANGAN');
        $response->assertSee('BAB III. LAMPIRAN');
        $response->assertSee('Lampiran 9: Data Siswa Penerima BOP Kesetaraan');
        $response->assertSee('Warga Belajar Pintar');
    }

    public function test_dapat_merender_lembar_kuitansi_individual(): void
    {
        $lpj = BospLpj::create([
            'tahun_anggaran'     => 2026,
            'tahap'              => 'tahap_1',
            'judul_laporan'      => 'LPJ BOP',
            'tanggal_pengesahan' => '2026-06-30',
            'nama_kepala'        => 'Drs. H. Ahmad Sudrajat, M.Pd.',
            'nama_bendahara'     => 'Siti Rahmawati, S.E.',
        ]);

        $transaksi = BospTransaksi::create([
            'bosp_lpj_id'       => $lpj->id,
            'tanggal'           => '2026-01-20',
            'nomor_bukti'       => 'KW-001/BOP/2026',
            'jenis_arus'        => 'keluar',
            'metode_pembayaran' => 'bank',
            'uraian'            => 'Pembelian Buku Modul Kesetaraan',
            'penerima_pembayar' => 'Toko Buku Cerdas',
            'nominal'           => 3500000,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.bosp.transaksi.kuitansi', $transaksi));
        $response->assertStatus(200);
        $response->assertSee('K W I T A N S I');
        $response->assertSee('KW-001/BOP/2026');
        $response->assertSee('Toko Buku Cerdas');
        $response->assertSee('3.500.000');
    }
}

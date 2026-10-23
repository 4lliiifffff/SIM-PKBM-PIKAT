<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\TagihanPembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TagihanPembayaranOrangTuaTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;
    protected Pengguna $wali;
    protected PesertaDidik $siswa;
    protected KeuanganKategoriLabel $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan Role jika belum ada
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);

        // Akun Admin
        $this->admin = Pengguna::create([
            'nama'          => 'Admin TU Uji',
            'nama_pengguna' => 'admin_uji_' . rand(100, 999),
            'email'         => 'admin_uji_' . rand(100, 999) . '@test.com',
            'kata_sandi'    => \Illuminate\Support\Facades\Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        // Akun Orang Tua / Wali
        $this->wali = Pengguna::create([
            'nama'          => 'Orang Tua Uji',
            'nama_pengguna' => 'wali_uji_' . rand(100, 999),
            'email'         => 'wali_uji_' . rand(100, 999) . '@test.com',
            'kata_sandi'    => \Illuminate\Support\Facades\Hash::make('password123'),
            'peran'         => 'orang_tua',
            'status'        => 'aktif',
        ]);
        $this->wali->assignRole('orang_tua');

        // Data Peserta Didik (Anak dari Wali)
        $this->siswa = PesertaDidik::create([
            'wali_id'            => $this->wali->id,
            'nomor_register'     => 'REG-2026-' . rand(1000, 9999),
            'nomor_induk'        => 'IND-' . rand(1000, 9999),
            'nisn'               => (string) rand(1000000000, 9999999999),
            'nama_lengkap'       => 'Warga Belajar Uji',
            'jenis_kelamin'      => 'L',
            'tempat_lahir'       => 'Bandung',
            'tanggal_lahir'      => '2008-05-10',
            'nomor_wa'           => '081234567890',
            'alamat_lengkap'     => 'Jl. Belajar Mandiri No. 10',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas'      => '10',
            'status_siswa'       => 'aktif',
            'is_dikunci'         => true,
            'dikunci_pada'       => now(),
        ]);

        // Kategori Kas Pemasukan
        $this->kategori = KeuanganKategoriLabel::firstOrCreate(
            ['nama_label' => 'SPP / Iuran Warga Belajar', 'jenis' => 'masuk'],
            ['urutan' => 1, 'is_aktif' => true]
        );

        $this->seed(\Database\Seeders\TagihanEntitasTujuanSeeder::class);
    }

    public function test_admin_dapat_melihat_halaman_manajemen_tagihan(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.keuangan.tagihan.index'));
        $response->assertStatus(200);
        $response->assertSee('Tagihan Siswa & Administrasi', false);
    }

    public function test_admin_dapat_menerbitkan_tagihan_baru(): void
    {
        $payload = [
            'tipe_target'         => 'single',
            'peserta_didik_id'    => $this->siswa->id,
            'kategori_label_id'   => $this->kategori->id,
            'judul_tagihan'       => 'SPP Bulan Oktober 2026',
            'nominal_tagihan'     => 250000,
            'tanggal_tagihan'     => '2026-10-01',
            'tanggal_jatuh_tempo' => '2026-10-10',
            'periode_bulan'       => 10,
            'periode_tahun'       => 2026,
            'catatan_admin'       => 'Harap transfer ke rekening BCA PKBM.',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.keuangan.tagihan.store'), $payload);

        $response->assertRedirect(route('admin.keuangan.tagihan.index'));
        $this->assertDatabaseHas('tagihan_pembayaran', [
            'peserta_didik_id' => $this->siswa->id,
            'judul_tagihan'    => 'SPP Bulan Oktober 2026',
            'nominal_tagihan'  => 250000,
            'status'           => 'belum_dibayar',
        ]);
    }

    public function test_orang_tua_dapat_melihat_tagihan_anak_dan_rekening_resmi(): void
    {
        $tagihan = TagihanPembayaran::create([
            'nomor_tagihan'       => 'TAG-202610-0001',
            'peserta_didik_id'    => $this->siswa->id,
            'kategori_label_id'   => $this->kategori->id,
            'judul_tagihan'       => 'Uang Modul Paket C',
            'nominal_tagihan'     => 150000,
            'tanggal_tagihan'     => '2026-10-05',
            'tanggal_jatuh_tempo' => '2026-10-20',
            'status'              => 'belum_dibayar',
            'created_by'          => $this->admin->id,
        ]);

        $response = $this->actingAs($this->wali)->get(route('orangtua.tagihan.index'));
        $response->assertStatus(200);
        $response->assertSee('TAG-202610-0001');
        $response->assertSee('Uang Modul Paket C');
        $response->assertSee('150.000');
        $response->assertSee('PKBM Pintar Berbakat');
    }

    public function test_orang_tua_dapat_mengunggah_bukti_transfer_pembayaran(): void
    {
        Storage::fake('public');

        $tagihan = TagihanPembayaran::create([
            'nomor_tagihan'       => 'TAG-202610-0002',
            'peserta_didik_id'    => $this->siswa->id,
            'kategori_label_id'   => $this->kategori->id,
            'judul_tagihan'       => 'SPP Bulan Oktober 2026',
            'nominal_tagihan'     => 250000,
            'tanggal_tagihan'     => '2026-10-01',
            'tanggal_jatuh_tempo' => '2026-10-10',
            'status'              => 'belum_dibayar',
            'created_by'          => $this->admin->id,
        ]);

        $file = UploadedFile::fake()->image('bukti_transfer.jpg');

        $response = $this->actingAs($this->wali)
            ->post(route('orangtua.tagihan.bayar', $tagihan), [
                'nominal_dibayar'         => 250000,
                'tanggal_bayar'           => '2026-10-08',
                'bank_pengirim'           => 'BCA',
                'nomor_rekening_pengirim' => 'Bpk. Ahmad 12345678',
                'file_bukti_bayar'        => $file,
                'catatan_pembayar'        => 'Sudah ditransfer via mobile banking.',
            ]);

        $response->assertRedirect(route('orangtua.tagihan.index'));

        $tagihanSegar = $tagihan->fresh();
        $this->assertEquals('menunggu_konfirmasi', $tagihanSegar->status);
        $this->assertEquals(250000, $tagihanSegar->nominal_dibayar);
        $this->assertNotNull($tagihanSegar->file_bukti_bayar);
        Storage::disk('public')->assertExists($tagihanSegar->file_bukti_bayar);
    }

    public function test_admin_dapat_mengonfirmasi_pelunasan_dan_otomatis_menerbitkan_kas_masuk(): void
    {
        $tagihan = TagihanPembayaran::create([
            'nomor_tagihan'       => 'TAG-202610-0003',
            'peserta_didik_id'    => $this->siswa->id,
            'kategori_label_id'   => $this->kategori->id,
            'judul_tagihan'       => 'SPP Bulan Oktober 2026',
            'nominal_tagihan'     => 250000,
            'nominal_dibayar'     => 250000,
            'tanggal_bayar'       => '2026-10-08',
            'bank_pengirim'       => 'BCA',
            'file_bukti_bayar'    => 'bukti_tagihan/dummy.jpg',
            'tanggal_tagihan'     => '2026-10-01',
            'tanggal_jatuh_tempo' => '2026-10-10',
            'status'              => 'menunggu_konfirmasi',
            'created_by'          => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.keuangan.tagihan.konfirmasi', $tagihan), [
                'catatan_admin' => 'Mutasi BCA telah dicek dan sesuai.',
            ]);

        $response->assertRedirect(route('admin.keuangan.tagihan.index'));

        $tagihanLunas = $tagihan->fresh();
        $this->assertEquals('lunas', $tagihanLunas->status);
        $this->assertNotNull($tagihanLunas->transaksi_kas_id);
        $this->assertEquals($this->admin->id, $tagihanLunas->dikonfirmasi_oleh);

        // Verifikasi Kas Masuk Terbentuk
        $kas = KeuanganTransaksiKas::find($tagihanLunas->transaksi_kas_id);
        $this->assertNotNull($kas);
        $this->assertEquals('masuk', $kas->jenis);
        $this->assertEquals(250000, $kas->nominal);
        $this->assertStringContainsString('TAG-202610-0003', $kas->keterangan);
    }

    public function test_orang_tua_dapat_mencetak_kuitansi_resmi_setelah_lunas(): void
    {
        $tagihan = TagihanPembayaran::create([
            'nomor_tagihan'       => 'TAG-202610-0004',
            'peserta_didik_id'    => $this->siswa->id,
            'kategori_label_id'   => $this->kategori->id,
            'judul_tagihan'       => 'Biaya Ujian Asesmen Akhir',
            'nominal_tagihan'     => 300000,
            'nominal_dibayar'     => 300000,
            'tanggal_bayar'       => '2026-10-09',
            'tanggal_tagihan'     => '2026-10-01',
            'tanggal_jatuh_tempo' => '2026-10-10',
            'status'              => 'lunas',
            'dikonfirmasi_oleh'   => $this->admin->id,
            'dikonfirmasi_pada'   => now(),
            'created_by'          => $this->admin->id,
        ]);

        $response = $this->actingAs($this->wali)
            ->get(route('orangtua.tagihan.kuitansi', $tagihan));

        $response->assertStatus(200);
        $response->assertSee('TANDA BUKTI PEMBAYARAN RESMI');
        $response->assertSee('TAG-202610-0004');
        $response->assertSee('300.000');
        $response->assertSee('LUNAS');
    }
}

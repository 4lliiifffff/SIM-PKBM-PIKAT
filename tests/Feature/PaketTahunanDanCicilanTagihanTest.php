<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\TahunAjaran;
use App\Models\TagihanEntitasTujuan;
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use App\Services\Keuangan\PelunasanTagihanService;
use App\Services\Keuangan\WhatsAppTagihanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PaketTahunanDanCicilanTagihanTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;
    protected Pengguna $wali;
    protected PesertaDidik $anak1;
    protected PesertaDidik $anak2;
    protected TagihanEntitasTujuan $entitasSekolah;
    protected TagihanEntitasTujuan $entitasYayasan;
    protected TahunAjaran $tahunAjaran;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama'          => 'Admin TU Uji',
            'nama_pengguna' => 'admin_test_' . rand(100, 999),
            'email'         => 'admin_test_' . rand(100, 999) . '@test.com',
            'kata_sandi'    => bcrypt('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->wali = Pengguna::create([
            'nama'          => 'Bapak Hendra Nugraha',
            'nama_pengguna' => 'wali_test_' . rand(100, 999),
            'email'         => 'wali_test_' . rand(100, 999) . '@test.com',
            'kata_sandi'    => bcrypt('password123'),
            'nomor_wa'      => '081234567890',
            'peran'         => 'orang_tua',
            'status'        => 'aktif',
        ]);
        $this->wali->assignRole('orang_tua');

        $this->anak1 = PesertaDidik::create([
            'wali_id'            => $this->wali->id,
            'nomor_register'     => 'REG-2026-0001',
            'nomor_induk'        => 'IND-2026-0001',
            'nama_lengkap'       => 'Thalyta Nayla Putri Nugraha',
            'jenis_kelamin'      => 'P',
            'tempat_lahir'       => 'Bandung',
            'tanggal_lahir'      => '2008-07-16',
            'nomor_wa'           => '081234567890',
            'alamat_lengkap'     => 'Jl. Moch Toha No. 155',
            'nisn'               => '0061234567',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas'      => 'XII',
            'status_siswa'       => 'aktif',
        ]);

        $this->anak2 = PesertaDidik::create([
            'wali_id'            => $this->wali->id,
            'nomor_register'     => 'REG-2026-0002',
            'nomor_induk'        => 'IND-2026-0002',
            'nama_lengkap'       => 'Muhammad Farhan Nugraha',
            'jenis_kelamin'      => 'L',
            'tempat_lahir'       => 'Bandung',
            'tanggal_lahir'      => '2012-03-20',
            'nomor_wa'           => '081234567890',
            'alamat_lengkap'     => 'Jl. Moch Toha No. 155',
            'nisn'               => '0089876543',
            'program_pendidikan' => 'Paket B',
            'tingkat_kelas'      => 'VIII',
            'status_siswa'       => 'aktif',
        ]);

        $this->entitasSekolah = TagihanEntitasTujuan::create([
            'kode'                 => 'sekolah',
            'nama_entitas'         => 'PKBM Pintar Berbakat',
            'nama_bank'            => 'Bank BNI',
            'nomor_rekening'       => '8402584026',
            'atas_nama'            => 'PKBM Pintar Berbakat',
            'masuk_kas_sekolah'    => true,
            'is_aktif'             => true,
        ]);

        $this->entitasYayasan = TagihanEntitasTujuan::create([
            'kode'                 => 'yayasan',
            'nama_entitas'         => 'Yayasan Mitra Sauyunan',
            'nama_bank'            => 'Bank Mandiri',
            'nomor_rekening'       => '1300025509103',
            'atas_nama'            => 'Mitra Sauyunan',
            'masuk_kas_sekolah'    => false,
            'is_aktif'             => true,
        ]);

        $this->tahunAjaran = TahunAjaran::create([
            'nama'   => '2026/2027',
            'kode'   => '2026-2027',
            'status' => 'aktif',
        ]);
    }

    public function test_admin_dapat_menerbitkan_paket_tahunan_resmi_14_baris(): void
    {
        $payload = [
            'mode_paket'       => 'siswa',
            'peserta_didik_id' => $this->anak1->id,
            'tahun_ajaran_id'  => $this->tahunAjaran->id,
            'tanggal_surat'    => '2026-07-16',
            'program_layanan'  => 'Intensif - Distance Learning',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.keuangan.tagihan.paket_tahunan.store'), $payload);

        $response->assertRedirect();

        $this->assertDatabaseHas('tagihan_paket_tahunan', [
            'peserta_didik_id' => $this->anak1->id,
            'program_layanan'  => 'Intensif - Distance Learning',
        ]);

        $paket = TagihanPaketTahunan::first();
        $this->assertNotNull($paket);
        $this->assertCount(14, $paket->posTagihan);

        // Pos Semester Ganjil dialokasikan ke Yayasan Mandiri
        $posSemester = $paket->posTagihan()->where('nomor_urut', 1)->first();
        $this->assertEquals('Semester Ganjil', $posSemester->judul_tagihan);
        $this->assertEquals($this->entitasYayasan->id, $posSemester->entitas_tujuan_id);
        $this->assertEquals(3000000, $posSemester->nominal_tagihan);

        // Pos SPP Juli dialokasikan ke Sekolah BNI
        $posSpp = $paket->posTagihan()->where('nomor_urut', 2)->first();
        $this->assertEquals('SPP Juli', $posSpp->judul_tagihan);
        $this->assertEquals($this->entitasSekolah->id, $posSpp->entitas_tujuan_id);
        $this->assertEquals(1080000, $posSpp->nominal_tagihan);

        // Siswa kelas XII menonaktifkan Mei & Juni
        $posMei = $paket->posTagihan()->where('nomor_urut', 13)->first();
        $this->assertEquals('tidak_aktif', $posMei->status);
    }

    public function test_admin_dapat_menerbitkan_paket_keluarga_multi_anak_sekaligus(): void
    {
        $payload = [
            'mode_paket'      => 'keluarga',
            'wali_id'         => $this->wali->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'tanggal_surat'   => '2026-07-16',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.keuangan.tagihan.paket_tahunan.store'), $payload);

        $response->assertRedirect(route('admin.keuangan.tagihan.index'));

        // Harus terbit 2 paket tahunan (1 untuk anak1 dan 1 untuk anak2)
        $this->assertEquals(2, TagihanPaketTahunan::where('wali_id', $this->wali->id)->count());
    }

    public function test_orang_tua_dapat_mencicil_tagihan(): void
    {
        Storage::fake('public');

        $tagihan = TagihanPembayaran::create([
            'nomor_tagihan'       => 'TAG-202607-0001',
            'peserta_didik_id'    => $this->anak1->id,
            'entitas_tujuan_id'   => $this->entitasYayasan->id,
            'judul_tagihan'       => 'Semester Ganjil',
            'nominal_tagihan'     => 3000000,
            'total_terbayar'      => 0,
            'sisa_tagihan'        => 3000000,
            'tanggal_tagihan'     => '2026-07-16',
            'tanggal_jatuh_tempo' => '2026-08-10',
            'status'              => 'belum_dibayar',
        ]);

        $fileBukti = UploadedFile::fake()->image('bukti_transfer.jpg');

        $payload = [
            'nominal_dibayar' => 1500000,
            'tanggal_bayar'   => '2026-07-20',
            'bank_pengirim'   => 'BCA',
            'file_bukti_bayar'=> $fileBukti,
        ];

        $response = $this->actingAs($this->wali)
            ->post(route('orangtua.tagihan.bayar', $tagihan), $payload);

        $response->assertRedirect(route('orangtua.tagihan.index'));

        $this->assertDatabaseHas('tagihan_riwayat_pembayaran', [
            'tagihan_pembayaran_id' => $tagihan->id,
            'nominal_bayar'         => 1500000,
            'status'                => 'menunggu_konfirmasi',
        ]);
    }

    public function test_verifikasi_cicilan_sekolah_masuk_kas_bku_sedangkan_yayasan_hanya_arsip(): void
    {
        Storage::fake('public');
        $service = app(PelunasanTagihanService::class);

        // 1. Tagihan SPP (Sekolah BNI) -> Harus masuk kas BKU
        $tagihanSpp = TagihanPembayaran::create([
            'nomor_tagihan'       => 'TAG-202607-0002',
            'peserta_didik_id'    => $this->anak1->id,
            'entitas_tujuan_id'   => $this->entitasSekolah->id,
            'judul_tagihan'       => 'SPP Juli',
            'nominal_tagihan'     => 1080000,
            'total_terbayar'      => 0,
            'sisa_tagihan'        => 1080000,
            'tanggal_tagihan'     => '2026-07-16',
            'tanggal_jatuh_tempo' => '2026-07-24',
            'status'              => 'belum_dibayar',
        ]);

        $cicilanSpp = TagihanRiwayatPembayaran::create([
            'nomor_transaksi_bayar' => 'BYR-202607-0001',
            'tagihan_pembayaran_id' => $tagihanSpp->id,
            'cicilan_ke'            => 1,
            'nominal_bayar'         => 1080000,
            'tanggal_bayar'         => '2026-07-20',
            'file_bukti_bayar'      => 'bukti_tagihan/spp.jpg',
            'status'                => 'menunggu_konfirmasi',
        ]);

        $service->verifikasiCicilan($cicilanSpp, $this->admin);

        $this->assertEquals('diterima', $cicilanSpp->fresh()->status);
        $this->assertNotNull($cicilanSpp->fresh()->transaksi_kas_id);
        $this->assertEquals('lunas', $tagihanSpp->fresh()->status);

        // 2. Tagihan Semester (Yayasan Mandiri) -> TIDAK boleh masuk kas BKU
        $tagihanSemester = TagihanPembayaran::create([
            'nomor_tagihan'       => 'TAG-202607-0003',
            'peserta_didik_id'    => $this->anak1->id,
            'entitas_tujuan_id'   => $this->entitasYayasan->id,
            'judul_tagihan'       => 'Semester Ganjil',
            'nominal_tagihan'     => 3000000,
            'total_terbayar'      => 0,
            'sisa_tagihan'        => 3000000,
            'tanggal_tagihan'     => '2026-07-16',
            'tanggal_jatuh_tempo' => '2026-08-10',
            'status'              => 'belum_dibayar',
        ]);

        $cicilanSemester = TagihanRiwayatPembayaran::create([
            'nomor_transaksi_bayar' => 'BYR-202607-0002',
            'tagihan_pembayaran_id' => $tagihanSemester->id,
            'cicilan_ke'            => 1,
            'nominal_bayar'         => 1000000,
            'tanggal_bayar'         => '2026-07-20',
            'file_bukti_bayar'      => 'bukti_tagihan/semester.jpg',
            'status'                => 'menunggu_konfirmasi',
        ]);

        $service->verifikasiCicilan($cicilanSemester, $this->admin);

        $this->assertEquals('diterima', $cicilanSemester->fresh()->status);
        $this->assertNull($cicilanSemester->fresh()->transaksi_kas_id); // TIDAK MASUK KAS
        $this->assertEquals('dicicil', $tagihanSemester->fresh()->status);
        $this->assertEquals(2000000, $tagihanSemester->fresh()->sisa_tagihan);
    }

    public function test_whatsapp_service_dapat_membuat_link_pengingat(): void
    {
        $waService = app(WhatsAppTagihanService::class);

        $tagihan = TagihanPembayaran::create([
            'nomor_tagihan'       => 'TAG-202607-0004',
            'peserta_didik_id'    => $this->anak1->id,
            'entitas_tujuan_id'   => $this->entitasSekolah->id,
            'judul_tagihan'       => 'SPP Juli',
            'nominal_tagihan'     => 1080000,
            'total_terbayar'      => 0,
            'sisa_tagihan'        => 1080000,
            'tanggal_tagihan'     => '2026-07-16',
            'tanggal_jatuh_tempo' => '2026-07-24',
            'status'              => 'belum_dibayar',
        ]);

        $linkPos = $waService->generateLinkPengingatPos($tagihan);
        $this->assertNotNull($linkPos);
        $this->assertStringContainsString('6281234567890', $linkPos);
        $this->assertStringContainsString('SPP%20Juli', $linkPos);

        $linkKeluarga = $waService->generateLinkPengingatKeluarga($this->wali);
        $this->assertNotNull($linkKeluarga);
        $this->assertStringContainsString('6281234567890', $linkKeluarga);
        $this->assertStringContainsString('Thalyta', $linkKeluarga);
    }
}

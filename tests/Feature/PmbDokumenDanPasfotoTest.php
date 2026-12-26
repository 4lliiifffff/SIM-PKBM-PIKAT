<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\PMB\TerimaPmbKeBukuIndukAction;
use App\Models\DokumenMurid;
use App\Models\Murid;
use App\Models\PendaftaranPmb;
use App\Models\PengaturanSitus;
use App\Models\Pengguna;
use App\Models\ProgramPendidikan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PmbDokumenDanPasfotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin', 'kepala_sekolah', 'tutor', 'murid', 'orang_tua', 'asesor'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        ProgramPendidikan::firstOrCreate(
            ['kode_program' => 'PAKET_C'],
            [
                'judul' => 'Paket C',
                'slug' => 'paket-c',
                'deskripsi_singkat' => 'Pendidikan Kesetaraan Setara SMA',
                'deskripsi_lengkap' => 'Program pendidikan kesetaraan Paket C setara SMA/SMK.',
                'urutan' => 3,
                'is_aktif' => true,
            ]
        );
    }

    public function test_halaman_pmb_publik_menampilkan_input_rapor_terakhir(): void
    {
        $response = $this->get(route('pmb.daftar'));

        $response->assertStatus(200);
        $response->assertSee('berkas_rapor');
        $response->assertSee('Rapor Terakhir / Transkrip Nilai');
        $response->assertSee('Ijazah Terakhir / SKL');
    }

    public function test_pendaftaran_pmb_menyimpan_dokumen_rapor_terakhir_dan_pasfoto(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $filePasfoto = UploadedFile::fake()->image('pasfoto_calon.jpg', 300, 400);
        $fileRapor = UploadedFile::fake()->create('rapor_semester_akhir.pdf', 1024, 'application/pdf');

        $response = $this->post(route('pmb.daftar.simpan'), [
            'nama_lengkap' => 'Budi Santoso',
            'nomor_wa' => '081234567890',
            'kategori_pendaftar' => 'calon_siswa',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Kota Bandung',
            'domisili_saat_ini' => 'Jl. Buah Batu No. 20, Bandung',
            'tanggal_lahir' => '2007-06-15',
            'apakah_luar_negeri' => 0,
            'berkas_pasfoto' => $filePasfoto,
            'berkas_rapor' => $fileRapor,
        ]);

        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Berhasil!');

        $pmb = PendaftaranPmb::where('nama_lengkap', 'Budi Santoso')->first();
        $this->assertNotNull($pmb);

        // Pastikan dokumen rapor tersimpan dengan jenis dokumen yang tepat
        $dokumenRapor = DokumenMurid::where('pendaftaran_pmb_id', $pmb->id)
            ->where('jenis_dokumen', 'rapor_sebelumnya')
            ->first();
        $this->assertNotNull($dokumenRapor);
        $this->assertFalse(str_starts_with($dokumenRapor->path_berkas, 'storage/'));
        Storage::disk('local')->assertExists($dokumenRapor->path_berkas);

        // Pastikan dokumen pasfoto tersimpan di disk privat (local) untuk proteksi RBAC
        $dokumenPasfoto = DokumenMurid::where('pendaftaran_pmb_id', $pmb->id)
            ->where('jenis_dokumen', 'pasfoto')
            ->first();
        $this->assertNotNull($dokumenPasfoto);
        $this->assertFalse(str_starts_with($dokumenPasfoto->path_berkas, 'storage/'));
        Storage::disk('local')->assertExists($dokumenPasfoto->path_berkas);
    }

    public function test_penerimaan_pmb_ke_buku_induk_tidak_menghasilkan_awalan_storage_ganda(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-9999',
            'nama_lengkap' => 'Ahmad Fauzi',
            'nomor_wa' => '081234567891',
            'kategori_pendaftar' => 'calon_siswa',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Kota Bandung',
            'domisili_saat_ini' => 'Jl. Asia Afrika No. 10',
            'tanggal_lahir' => '2006-03-10',
            'status' => 'baru',
        ]);

        $pasfotoPath = 'dokumen_pmb/dummy_pasfoto.jpg';
        Storage::disk('public')->put($pasfotoPath, 'fake-image-content');

        DokumenMurid::create([
            'pendaftaran_pmb_id' => $pmb->id,
            'jenis_dokumen' => 'pasfoto',
            'nama_berkas' => 'pasfoto.jpg',
            'path_berkas' => $pasfotoPath,
            'format_berkas' => 'jpg',
        ]);

        $action = new TerimaPmbKeBukuIndukAction;
        $siswa = $action->eksekusi($pmb);

        $this->assertNotNull($siswa);
        $this->assertEquals($pasfotoPath, $siswa->pasfoto_url);
        $this->assertFalse(str_starts_with($siswa->pasfoto_url, 'storage/'));

        // Cek URL asset yang dihasilkan tidak mengandung duplikasi /storage/storage/
        $urlTampilan = asset('storage/'.$siswa->pasfoto_url);
        $this->assertStringNotContainsString('/storage/storage/', $urlTampilan);
        $this->assertStringContainsString('/storage/dokumen_pmb/dummy_pasfoto.jpg', $urlTampilan);
    }

    public function test_accessor_dan_mutator_membersihkan_awalan_storage(): void
    {
        $siswa = new Murid;
        $siswa->pasfoto_url = 'storage/dokumen_pmb/foto_murid.jpg';
        $this->assertEquals('dokumen_pmb/foto_murid.jpg', $siswa->pasfoto_url);

        $dokumen = new DokumenMurid;
        $dokumen->path_berkas = 'storage/dokumen_pmb/rapor.pdf';
        $this->assertEquals('dokumen_pmb/rapor.pdf', $dokumen->path_berkas);
    }

    public function test_admin_dapat_melihat_halaman_detail_pendaftar_pmb(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin PMB',
            'nama_pengguna' => 'admin_pmb_1',
            'email' => 'admin_pmb_1@test.com',
            'kata_sandi' => bcrypt('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->syncRoles(['admin']);

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-0001',
            'nama_lengkap' => 'Dewi Sartika',
            'nomor_wa' => '081299998888',
            'kategori_pendaftar' => 'calon_siswa',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Kota Bandung',
            'domisili_saat_ini' => 'Jl. Braga No. 15',
            'tanggal_lahir' => '2007-02-14',
            'apakah_luar_negeri' => false,
            'catatan_pmb' => 'Pindahan dari SMA luar kota',
            'status' => 'baru',
        ]);

        DokumenMurid::create([
            'pendaftaran_pmb_id' => $pmb->id,
            'jenis_dokumen' => 'rapor_sebelumnya',
            'nama_berkas' => 'rapor_kelas10.pdf',
            'path_berkas' => 'dokumen_pmb/rapor_dewi.pdf',
            'format_berkas' => 'pdf',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pmb.tampil', $pmb->id));

        $response->assertStatus(200);
        $response->assertSee('Dewi Sartika');
        $response->assertSee('PMB-2026-0001');
        $response->assertSee('rapor_kelas10.pdf');
        $response->assertSee('Pindahan dari SMA luar kota');
        $response->assertSee('Terima ke Buku Induk');
    }

    public function test_admin_dapat_memperbarui_status_pendaftar_pmb(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin PMB 2',
            'nama_pengguna' => 'admin_pmb_2',
            'email' => 'admin_pmb_2@test.com',
            'kata_sandi' => bcrypt('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->syncRoles(['admin']);

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-0002',
            'nama_lengkap' => 'Cecep Supriatna',
            'nomor_wa' => '081277776666',
            'kategori_pendaftar' => 'calon_siswa',
            'tujuan_program' => 'Paket B',
            'daerah_asal' => 'Kota Bandung',
            'domisili_saat_ini' => 'Jl. Dago No. 12',
            'tanggal_lahir' => '2009-08-20',
            'apakah_luar_negeri' => false,
            'status' => 'baru',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.pmb.status', $pmb->id), [
            'status' => 'diproses',
            'catatan_admin' => 'Berkas sedang diverifikasi petugas TU',
        ]);

        $response->assertRedirect();
        $pmb->refresh();
        $this->assertEquals('diproses', $pmb->status);
        $this->assertStringContainsString('Berkas sedang diverifikasi petugas TU', (string) $pmb->catatan_pmb);
    }

    public function test_dashboard_admin_menghitung_pmb_status_baru_dan_menunggu(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Dashboard',
            'nama_pengguna' => 'admin_dash_pmb',
            'email' => 'admin_dash_pmb@test.com',
            'kata_sandi' => bcrypt('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->syncRoles(['admin']);

        PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-0101',
            'nama_lengkap' => 'Pendaftar Baru',
            'nomor_wa' => '081111111111',
            'kategori_pendaftar' => 'calon_murid',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Bandung',
            'domisili_saat_ini' => 'Bandung',
            'tanggal_lahir' => '2005-01-01',
            'status' => 'baru',
        ]);

        PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-0102',
            'nama_lengkap' => 'Pendaftar Menunggu',
            'nomor_wa' => '081111111112',
            'kategori_pendaftar' => 'calon_murid',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Bandung',
            'domisili_saat_ini' => 'Bandung',
            'tanggal_lahir' => '2005-02-01',
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertViewHas('statistik', fn ($statistik) => ($statistik['pmb_baru'] ?? null) === 2);
    }

    public function test_admin_pmb_index_menampilkan_status_ditolak_dan_guard_relasi_murid_kosong(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Index PMB',
            'nama_pengguna' => 'admin_idx_pmb',
            'email' => 'admin_idx_pmb@test.com',
            'kata_sandi' => bcrypt('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->syncRoles(['admin']);

        PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-0201',
            'nama_lengkap' => 'Calon Ditolak',
            'nomor_wa' => '081222222221',
            'kategori_pendaftar' => 'calon_murid',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Bandung',
            'domisili_saat_ini' => 'Bandung',
            'tanggal_lahir' => '2005-03-01',
            'status' => 'ditolak',
        ]);

        PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-0202',
            'nama_lengkap' => 'Calon Diterima Tanpa Murid',
            'nomor_wa' => '081222222222',
            'kategori_pendaftar' => 'calon_murid',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Bandung',
            'domisili_saat_ini' => 'Bandung',
            'tanggal_lahir' => '2005-04-01',
            'status' => 'diterima',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pmb.index'));
        $response->assertStatus(200);
        $response->assertSee('Ditolak');
        $response->assertSee('Arsip Murid Tidak Ditemukan');
        $response->assertDontSee(route('admin.buku_induk.tampil', 1));
    }

    public function test_pendaftaran_dan_konversi_verifikasi_pmb_mempertahankan_identitas_asli_tanpa_nisn_acak(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Verifikasi PMB',
            'nama_pengguna' => 'admin_verif_pmb',
            'email' => 'admin_verif_pmb@test.com',
            'kata_sandi' => bcrypt('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->syncRoles(['admin']);

        Cache::put('admin_badge_counters', ['pmb_baru' => 99], 60);

        $this->post(route('pmb.daftar.simpan'), [
            'nama_lengkap' => 'Siti Aminah',
            'nik' => '3273015506950001',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Kota Bandung',
            'nomor_wa' => '081333333331',
            'kategori_pendaftar' => 'calon_murid',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Bandung',
            'domisili_saat_ini' => 'Jl. Merdeka No. 5, Bandung',
            'nama_ayah' => 'Hendra Wijaya',
            'nama_ibu' => 'Ratna Sari',
            'tanggal_lahir' => '1995-06-15',
        ])->assertStatus(200);

        $this->assertFalse(Cache::has('admin_badge_counters'));

        $pmb = PendaftaranPmb::where('nama_lengkap', 'Siti Aminah')->firstOrFail();
        $this->assertEquals('3273015506950001', $pmb->nik);
        $this->assertEquals('P', $pmb->jenis_kelamin);
        $this->assertEquals('Kota Bandung', $pmb->tempat_lahir);

        $response = $this->actingAs($admin)->post(route('admin.pmb.terima', $pmb->id), [
            'form_verifikasi' => 1,
            'nama_lengkap' => 'Siti Aminah',
            'nik' => '3273015506950001',
            'nisn' => '',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Kota Bandung',
            'tanggal_lahir' => '1995-06-15',
            'agama' => 'Islam',
            'alamat_lengkap' => 'Jl. Merdeka No. 5, Bandung',
            'nama_ayah' => 'Hendra Wijaya',
            'nama_ibu' => 'Ratna Sari',
            'buat_akun_wali' => 0,
        ]);

        $murid = Murid::where('pendaftaran_pmb_id', $pmb->id)->firstOrFail();
        $response->assertRedirect(route('admin.buku_induk.tampil', $murid->id));

        $this->assertEquals('3273015506950001', $murid->nik);
        $this->assertNull($murid->nisn);
        $this->assertEquals('P', $murid->jenis_kelamin);
        $this->assertEquals('Kota Bandung', $murid->tempat_lahir);
        $this->assertEquals('Hendra Wijaya', $murid->nama_ayah);
        $this->assertEquals('Ratna Sari', $murid->nama_ibu);
        $this->assertFalse((bool) $murid->is_dikunci);
        $this->assertNull($murid->wali_id);
    }

    public function test_admin_dapat_memindai_dokumen_kk_pmb_dengan_vision_ai_dan_menghapus_berkas_lintas_disk(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $admin = Pengguna::create([
            'nama' => 'Admin AI PMB',
            'nama_pengguna' => 'admin_ai_pmb',
            'email' => 'admin_ai_pmb@test.com',
            'kata_sandi' => bcrypt('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->syncRoles(['admin']);

        PengaturanSitus::updateOrCreate(['kunci' => 'gemini_api_key'], ['nilai' => 'test-dummy-key']);

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-0301',
            'nama_lengkap' => 'Rina Kartika',
            'nomor_wa' => '081444444441',
            'kategori_pendaftar' => 'calon_murid',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Cimahi',
            'domisili_saat_ini' => 'Cimahi',
            'tanggal_lahir' => '1990-08-12',
            'status' => 'baru',
        ]);

        $kkPath = 'dokumen_pmb/kk_rina.jpg';
        $pasfotoPath = 'dokumen_pmb/pasfoto_rina.jpg';
        Storage::disk('local')->put($kkPath, 'fake-kk-image-bytes');
        Storage::disk('public')->put($pasfotoPath, 'fake-pasfoto-bytes');

        $dokKk = DokumenMurid::create([
            'pendaftaran_pmb_id' => $pmb->id,
            'jenis_dokumen' => 'kk',
            'nama_berkas' => 'kk_rina.jpg',
            'path_berkas' => $kkPath,
            'format_berkas' => 'jpg',
        ]);

        DokumenMurid::create([
            'pendaftaran_pmb_id' => $pmb->id,
            'jenis_dokumen' => 'pasfoto',
            'nama_berkas' => 'pasfoto_rina.jpg',
            'path_berkas' => $pasfotoPath,
            'format_berkas' => 'jpg',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'jenis_dokumen' => 'KARTU_KELUARGA',
                                'nomor_kartu_keluarga' => '3277010101900001',
                                'alamat_lengkap' => 'Jl. Gandawijaya No. 10',
                                'daftar_anggota_keluarga' => [
                                    [
                                        'no_urut' => 1,
                                        'nama_lengkap' => 'Budi Santoso',
                                        'nik' => '3277011205880001',
                                        'jenis_kelamin' => 'L',
                                        'tempat_lahir' => 'Bandung',
                                        'tanggal_lahir' => '1988-05-12',
                                        'agama' => 'Islam',
                                        'status_hubungan' => 'KEPALA KELUARGA',
                                        'nama_ayah' => 'Slamet',
                                        'nama_ibu' => 'Yanti',
                                    ],
                                    [
                                        'no_urut' => 2,
                                        'nama_lengkap' => 'Rina Kartika',
                                        'nik' => '3277015208900002',
                                        'jenis_kelamin' => 'P',
                                        'tempat_lahir' => 'Cimahi',
                                        'tanggal_lahir' => '1990-08-12',
                                        'agama' => 'Islam',
                                        'status_hubungan' => 'ISTRI',
                                        'nama_ayah' => 'Dedi',
                                        'nama_ibu' => 'Sari',
                                    ],
                                ],
                                'ringkasan_ekstraksi' => 'KK terbaca lengkap (2 anggota).',
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $resScan = $this->actingAs($admin)->postJson(route('admin.pmb.ekstrak_dokumen', [$pmb->id, $dokKk->id]));
        $resScan->assertStatus(200)
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('data.nik', '3277015208900002')
            ->assertJsonPath('data.jenis_kelamin', 'P')
            ->assertJsonPath('data.nama_ayah', 'Dedi')
            ->assertJsonCount(2, 'data.daftar_anggota_keluarga');

        $resHapus = $this->actingAs($admin)->delete(route('admin.pmb.hapus', $pmb->id));
        $resHapus->assertRedirect(route('admin.pmb.index'));

        Storage::disk('local')->assertMissing($kkPath);
        Storage::disk('public')->assertMissing($pasfotoPath);
        $this->assertDatabaseMissing('pendaftaran_pmb', ['id' => $pmb->id]);
    }
}

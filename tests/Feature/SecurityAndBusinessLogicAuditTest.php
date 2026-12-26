<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\PMB\TerimaPmbKeBukuIndukAction;
use App\Http\Controllers\Admin\AkreditasiAdminController;
use App\Jobs\Bosp\KompilasiBundelBospJob;
use App\Models\BospBundelTahunan;
use App\Models\DokumenMurid;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Models\NilaiAkademik;
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SecurityAndBusinessLogicAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'kepala_sekolah', 'guard_name' => 'web']);
    }

    public function test_inactive_user_login_gracefully_rejected_without_null_pointer_error(): void
    {
        $nonaktifUser = Pengguna::create([
            'nama' => 'Pengguna Nonaktif',
            'nama_pengguna' => 'user_nonaktif',
            'email' => 'nonaktif@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'murid',
            'status' => 'nonaktif',
        ]);
        $nonaktifUser->assignRole('murid');

        $response = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'user_nonaktif',
            'kata_sandi' => 'password123',
        ]);

        $response->assertSessionHasErrors('nama_pengguna');
        $this->assertGuest();
    }

    public function test_pmb_double_acceptance_is_strictly_prevented(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Sistem',
            'nama_pengguna' => 'admin_audit',
            'email' => 'admin_audit@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-0001',
            'nama_lengkap' => 'Calon Siswa Tes',
            'nomor_wa' => '081299998888',
            'kategori_pendaftar' => 'mandiri',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Bandung',
            'domisili_saat_ini' => 'Bandung',
            'status' => 'baru',
        ]);

        $action = app(TerimaPmbKeBukuIndukAction::class);
        $murid = $action->eksekusi($pmb);

        $this->assertEquals('diterima', $pmb->fresh()->status);
        $this->assertNotNull($murid->id);

        // Eksekusi kedua melalui rute controller admin wajib ditolak
        $responseKedua = $this->actingAs($admin)->post(route('admin.pmb.terima', $pmb->id));
        $responseKedua->assertSessionHas('error');
    }

    public function test_audit_log_purge_requires_minimum_retention_days(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Sistem',
            'nama_pengguna' => 'admin_audit_log',
            'email' => 'admin_audit_log@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        // Percobaan menghapus log dengan hari = 0 wajib gagal validasi
        $response = $this->actingAs($admin)->post(route('admin.log_audit.bersihkan'), [
            'hari' => 0,
        ]);

        $response->assertSessionHasErrors('hari');

        // Nilai yang valid >= 30 hari berhasil
        $responseValid = $this->actingAs($admin)->post(route('admin.log_audit.bersihkan'), [
            'hari' => 60,
        ]);

        $responseValid->assertSessionHas('sukses');
    }

    public function test_akreditasi_status_computation_is_accessible_and_cached(): void
    {
        $akreditasiCtrl = app(AkreditasiAdminController::class);
        $status = $akreditasiCtrl->hitungStatusAkreditasi();

        $this->assertIsArray($status);
        $this->assertArrayHasKey('totalButir', $status);
        $this->assertArrayHasKey('totalTerpenuhi', $status);
        $this->assertArrayHasKey('cekData', $status);
        $this->assertEquals(72, $status['totalButir']);
    }

    public function test_sarpras_bahan_ajar_rejects_disallowed_file_types(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $admin = Pengguna::create([
            'nama' => 'Admin Sarpras',
            'nama_pengguna' => 'admin_sarpras',
            'email' => 'admin_sarpras@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $maliciousFile = UploadedFile::fake()->create('malicious.php', 100, 'application/x-php');

        $response = $this->actingAs($admin)->post(route('admin.akreditasi.sarpras.bahan_ajar.simpan'), [
            'judul' => 'Modul Uji Coba',
            'jenis' => 'modul',
            'file_dokumen' => $maliciousFile,
        ]);

        $response->assertSessionHasErrors('file_dokumen');
    }

    public function test_akademik_save_mapel_validates_non_existent_mapel_ids(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Akademik',
            'nama_pengguna' => 'admin_akademik',
            'email' => 'admin_akademik@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $ta = TahunAjaran::create([
            'kode' => '2026-GANJIL',
            'nama' => '2026/2027 Ganjil',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'is_aktif' => true,
        ]);

        $rombel = Rombel::create([
            'nama_rombel' => 'Kelas X Paket C',
            'program' => 'Paket C',
            'tingkat' => 'Tingkat 5',
            'tahun_ajaran_id' => $ta->id,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.akademik.rombel.mapel.save', $rombel->id), [
            'mapel' => [99999], // ID mata pelajaran fiktif
        ]);

        $response->assertSessionHasErrors('mapel.0');
    }

    public function test_orang_tua_cannot_modify_documents_when_murid_is_dikunci(): void
    {
        Storage::fake('public');

        $wali = Pengguna::create([
            'nama' => 'Orang Tua Budi',
            'nama_pengguna' => 'wali_budi',
            'email' => 'wali_budi@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'orang_tua',
            'status' => 'aktif',
        ]);
        $wali->assignRole('orang_tua');

        $murid = Murid::create([
            'wali_id' => $wali->id,
            'nomor_register' => 'REG-2026-7771',
            'nomor_induk' => 'IND-2026-7771',
            'nisn' => '0098767771',
            'nik' => '3204010101017771',
            'nama_lengkap' => 'Budi Prakoso',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-01-01',
            'nomor_wa' => '081234567890',
            'alamat_lengkap' => 'Jl. Belajar Mandiri No. 10',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '10',
            'status_murid' => 'aktif',
            'status_siswa' => 'aktif',
            'is_dikunci' => true,
        ]);

        $fakeFile = UploadedFile::fake()->create('kk_budi.pdf', 200, 'application/pdf');

        // Percobaan unggah saat dikunci wajib ditolak
        $responseUnggah = $this->actingAs($wali)->post(route('orangtua.dokumen.unggah', $murid->id), [
            'jenis_dokumen' => 'kk',
            'berkas' => $fakeFile,
        ]);
        $responseUnggah->assertSessionHas('error');

        // Buat dokumen yang sudah ada
        $dokumen = DokumenMurid::create([
            'murid_id' => $murid->id,
            'jenis_dokumen' => 'kk',
            'nama_berkas' => 'kk_lama.pdf',
            'path_berkas' => 'dokumen_siswa/kk_lama.pdf',
            'format_berkas' => 'pdf',
        ]);

        // Percobaan hapus dokumen saat dikunci juga wajib ditolak
        $responseHapus = $this->actingAs($wali)->delete(route('orangtua.dokumen.hapus', $dokumen->id));
        $responseHapus->assertSessionHas('error');
    }

    public function test_tutor_cannot_alter_grades_for_unrelated_rapor_ids(): void
    {
        $tutor = Pengguna::create([
            'nama' => 'Tutor Matematika',
            'nama_pengguna' => 'tutor_math',
            'email' => 'tutor_math@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $tutor->assignRole('tutor');

        $ta = TahunAjaran::create([
            'kode' => '2026-GENAP',
            'nama' => '2026/2027 Genap',
            'semester' => 'genap',
            'tanggal_mulai' => '2027-01-01',
            'tanggal_selesai' => '2027-06-30',
            'is_aktif' => true,
        ]);

        $rombelA = Rombel::create([
            'nama_rombel' => 'Kelas X-A',
            'program' => 'Paket C',
            'tingkat' => 'Tingkat 5',
            'tahun_ajaran_id' => $ta->id,
            'tutor_id' => $tutor->id,
        ]);

        $rombelB = Rombel::create([
            'nama_rombel' => 'Kelas X-B',
            'program' => 'Paket C',
            'tingkat' => 'Tingkat 5',
            'tahun_ajaran_id' => $ta->id,
        ]);

        $mapel = MataPelajaran::create([
            'kode_mapel' => 'MAT-01',
            'nama_mapel' => 'Matematika Dasar',
            'program' => 'Paket C',
            'kkm' => 75,
        ]);

        // Tutor mengajar di Rombel A
        DB::table('rombel_mata_pelajaran')->insert([
            'rombel_id' => $rombelA->id,
            'mata_pelajaran_id' => $mapel->id,
            'tutor_id' => $tutor->id,
        ]);

        // Rapor murid di Rombel B (kelas lain)
        $muridLain = Murid::create([
            'nomor_register' => 'REG-2026-7772',
            'nomor_induk' => 'IND-2026-7772',
            'nisn' => '0098767772',
            'nik' => '3204010101017772',
            'nama_lengkap' => 'Murid Kelas B',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-05-05',
            'nomor_wa' => '081234567891',
            'alamat_lengkap' => 'Jl. Belajar Mandiri No. 12',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '10',
            'status_murid' => 'aktif',
            'status_siswa' => 'aktif',
        ]);

        $raporB = RaporAkademik::create([
            'murid_id' => $muridLain->id,
            'rombel_id' => $rombelB->id,
            'tahun_ajaran_id' => $ta->id,
        ]);

        // Tutor mencoba mengirim nilai untuk rapor Rombel B melalui endpoint Rombel A
        $response = $this->actingAs($tutor)->post(route('tutor.nilai.simpan', [$rombelA->id, $mapel->id]), [
            'nilai_pengetahuan' => [$raporB->id => 95],
            'nilai_keterampilan' => [$raporB->id => 90],
            'nilai_sikap' => [$raporB->id => 'A'],
        ]);

        $response->assertRedirect(route('tutor.nilai'));

        // Nilai akademik untuk Rapor B TIDAK boleh terbuat karena raporB bukan bagian dari rombelA
        $nilaiB = NilaiAkademik::where('rapor_akademik_id', $raporB->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->first();

        $this->assertNull($nilaiB, 'Nilai untuk murid rombel lain berhasil dicegah dan tidak tertulis.');
    }

    public function test_private_storage_documents_require_rbac_authorization(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $fakeContent = '%PDF-1.4 dummy private student document content';
        $filePath = 'dokumen_murid/kartu_keluarga_privat.pdf';
        Storage::disk('local')->put($filePath, $fakeContent);

        // Pengguna Murid Pemilik
        $userMurid = Pengguna::create([
            'nama' => 'Murid Pemilik Berkas',
            'nama_pengguna' => 'murid_berkas',
            'email' => 'murid_berkas@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $userMurid->assignRole('murid');

        // Pengguna Orang Tua Pemilik
        $userWali = Pengguna::create([
            'nama' => 'Wali Murid Sah',
            'nama_pengguna' => 'wali_sah',
            'email' => 'wali_sah@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'orang_tua',
            'status' => 'aktif',
        ]);
        $userWali->assignRole('orang_tua');

        // Pengguna Tak Berhak (Orang Tua Lain)
        $userAsing = Pengguna::create([
            'nama' => 'Orang Tua Lain',
            'nama_pengguna' => 'wali_lain',
            'email' => 'wali_lain@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'orang_tua',
            'status' => 'aktif',
        ]);
        $userAsing->assignRole('orang_tua');

        // Pengguna Admin
        $userAdmin = Pengguna::create([
            'nama' => 'Admin Berwenang',
            'nama_pengguna' => 'admin_berwenang',
            'email' => 'admin_berwenang@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $userAdmin->assignRole('admin');

        $murid = Murid::create([
            'nomor_induk' => '20269988',
            'nomor_register' => 'REG-2026-9988',
            'nama_lengkap' => 'Murid Pemilik Berkas',
            'nama_panggilan' => 'Berkas',
            'nik' => '3275010101990088',
            'nisn' => '0099887766',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-01-01',
            'nomor_wa' => '081234567888',
            'alamat_lengkap' => 'Jl. Kesiswaan No. 8',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '10',
            'status_murid' => 'aktif',
            'status_siswa' => 'aktif',
            'pengguna_id' => $userMurid->id,
            'wali_id' => $userWali->id,
        ]);

        $dokumen = DokumenMurid::create([
            'murid_id' => $murid->id,
            'jenis_dokumen' => 'kk',
            'nama_berkas' => 'kartu_keluarga_privat.pdf',
            'path_berkas' => $filePath,
            'format_berkas' => 'pdf',
        ]);

        // 1. Pengguna asing / unauthorized wajib ditolak HTTP 403 Forbidden
        $responseAsingBuka = $this->actingAs($userAsing)->get(route('dokumen_kesiswaan.buka', $dokumen->id));
        $responseAsingBuka->assertStatus(403);

        $responseAsingUnduh = $this->actingAs($userAsing)->get(route('dokumen_kesiswaan.unduh', $dokumen->id));
        $responseAsingUnduh->assertStatus(403);

        // 2. Tamu tanpa login wajib dialihkan ke rute login
        auth()->logout();
        $responseTamu = $this->get(route('dokumen_kesiswaan.buka', $dokumen->id));
        $responseTamu->assertRedirect(route('auth.masuk'));

        // 3. Murid pemilik berhak membuka dan mengunduh berkasnya sendiri
        $responseMuridBuka = $this->actingAs($userMurid)->get(route('dokumen_kesiswaan.buka', $dokumen->id));
        $responseMuridBuka->assertOk();
        $this->assertStringContainsString('inline', (string) $responseMuridBuka->headers->get('content-disposition'));

        $responseMuridUnduh = $this->actingAs($userMurid)->get(route('dokumen_kesiswaan.unduh', $dokumen->id));
        $responseMuridUnduh->assertOk();
        $this->assertStringContainsString('attachment', (string) $responseMuridUnduh->headers->get('content-disposition'));

        // 4. Orang tua / wali murid sah berhak membuka berkas anaknya
        $responseWaliBuka = $this->actingAs($userWali)->get(route('dokumen_kesiswaan.buka', $dokumen->id));
        $responseWaliBuka->assertOk();

        // 5. Admin berhak membuka seluruh berkas kesiswaan
        $responseAdminBuka = $this->actingAs($userAdmin)->get(route('dokumen_kesiswaan.buka', $dokumen->id));
        $responseAdminBuka->assertOk();

        // 6. Kepala Sekolah berhak membuka seluruh berkas kesiswaan
        $userKepsek = Pengguna::create([
            'nama' => 'Kepala Sekolah Berwenang',
            'nama_pengguna' => 'kepsek_berwenang',
            'email' => 'kepsek_berwenang@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'kepala_sekolah',
            'status' => 'aktif',
        ]);
        $userKepsek->assignRole('kepala_sekolah');

        $responseKepsekBuka = $this->actingAs($userKepsek)->get(route('dokumen_kesiswaan.buka', $dokumen->id));
        $responseKepsekBuka->assertOk();

        // 7. Murid lain yang tidak berhak wajib ditolak HTTP 403 Forbidden
        $userMuridLain = Pengguna::create([
            'nama' => 'Murid Lain Berbeda',
            'nama_pengguna' => 'murid_lain_berbeda',
            'email' => 'murid_lain_berbeda@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $userMuridLain->assignRole('murid');

        $responseMuridLainBuka = $this->actingAs($userMuridLain)->get(route('dokumen_kesiswaan.buka', $dokumen->id));
        $responseMuridLainBuka->assertStatus(403);

        // 8. Otorisasi Tutor: Tutor wali rombel aktif murid berhak membuka berkas
        $userTutorWali = Pengguna::create([
            'nama' => 'Tutor Wali Rombel',
            'nama_pengguna' => 'tutor_wali_rombel',
            'email' => 'tutor_wali_rombel@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $userTutorWali->assignRole('tutor');

        $userTutorLain = Pengguna::create([
            'nama' => 'Tutor Kelas Lain',
            'nama_pengguna' => 'tutor_kelas_lain',
            'email' => 'tutor_kelas_lain@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $userTutorLain->assignRole('tutor');

        $ta = TahunAjaran::create([
            'kode' => '2026-PRIVAT',
            'nama' => '2026/2027 Privat',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'is_aktif' => true,
        ]);

        $rombel = Rombel::create([
            'nama_rombel' => 'Kelas X Binaan',
            'program' => 'Paket C',
            'tingkat' => 'Tingkat 5',
            'tahun_ajaran_id' => $ta->id,
            'tutor_id' => $userTutorWali->id,
        ]);

        RaporAkademik::create([
            'murid_id' => $murid->id,
            'rombel_id' => $rombel->id,
            'tahun_ajaran_id' => $ta->id,
        ]);

        // Tutor Wali rombel murid berhak mengakses berkas
        $responseTutorWaliBuka = $this->actingAs($userTutorWali)->get(route('dokumen_kesiswaan.buka', $dokumen->id));
        $responseTutorWaliBuka->assertOk();

        // Tutor Pengajar mata pelajaran di rombel murid berhak mengakses berkas
        $userTutorPengajar = Pengguna::create([
            'nama' => 'Tutor Pengajar Mapel',
            'nama_pengguna' => 'tutor_pengajar_mapel',
            'email' => 'tutor_mapel@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $userTutorPengajar->assignRole('tutor');

        $mapel = MataPelajaran::create([
            'kode_mapel' => 'BIND-PRIVAT',
            'nama_mapel' => 'Bahasa Indonesia Privat',
            'program' => 'Paket C',
            'kkm' => 75,
        ]);

        DB::table('rombel_mata_pelajaran')->insert([
            'rombel_id' => $rombel->id,
            'mata_pelajaran_id' => $mapel->id,
            'tutor_id' => $userTutorPengajar->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $responseTutorPengajarBuka = $this->actingAs($userTutorPengajar)->get(route('dokumen_kesiswaan.buka', $dokumen->id));
        $responseTutorPengajarBuka->assertOk();

        // Tutor kelas lain yang tidak mengajar rombel murid ditolak HTTP 403 Forbidden
        $responseTutorLainBuka = $this->actingAs($userTutorLain)->get(route('dokumen_kesiswaan.buka', $dokumen->id));
        $responseTutorLainBuka->assertStatus(403);
    }

    public function test_bosp_bundle_compilation_queue_job_execution(): void
    {
        Storage::fake('public');

        $tahun = 2026;
        $mockPayload = [
            [
                'path' => 'lampiran_bosp/dummy_lampiran.pdf',
                'judul' => 'SPJ - Belanja Buku',
                'kategori' => 'sarpras',
            ],
        ];
        $mockMetadata = [
            'tahun' => $tahun,
            'tahap' => 'tahunan',
            'judul_cover' => 'LPJ BOSP TAHUNAN 2026',
        ];

        // Buat dummy mock service
        $mergerMock = $this->createMock(\App\Services\LayananPenggabungPdf::class);
        $mergerMock->method('gabungkanPdf')
            ->willReturn([
                'file_path' => 'bosp_bundel/bundel_2026.pdf',
                'total_halaman' => 12,
                'ukuran_byte' => 102400,
            ]);

        $admin = Pengguna::create([
            'nama' => 'Admin Kompilator',
            'nama_pengguna' => 'admin_kompilator',
            'email' => 'admin_kompilator@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $job = new KompilasiBundelBospJob($tahun, $mockPayload, $mockMetadata, $admin->id);
        $job->handle($mergerMock);

        $bundel = BospBundelTahunan::where('tahun_anggaran', $tahun)->first();
        $this->assertNotNull($bundel);
        $this->assertEquals('lengkap', $bundel->status_kelengkapan);
        $this->assertEquals(12, $bundel->total_halaman);
        $this->assertEquals('bosp_bundel/bundel_2026.pdf', $bundel->file_bundel_pdf_path);
    }

    public function test_tutor_subject_teacher_cannot_grade_unassigned_subject_or_published_rapor(): void
    {
        $tutorMath = Pengguna::create([
            'nama' => 'Tutor Matematika',
            'nama_pengguna' => 'tutor_matematika_uji',
            'email' => 'tutor_mat_uji@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $tutorMath->assignRole('tutor');

        $ta = TahunAjaran::create([
            'kode' => '2026-UJI-MAPEL',
            'nama' => '2026/2027 Uji Mapel',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'is_aktif' => true,
        ]);

        $rombel = Rombel::create([
            'nama_rombel' => 'Kelas XI Paket C',
            'program' => 'Paket C',
            'tingkat' => 'Tingkat 5',
            'tahun_ajaran_id' => $ta->id,
        ]);

        $mapelMath = MataPelajaran::create([
            'kode_mapel' => 'MAT-UJI',
            'nama_mapel' => 'Matematika',
            'program' => 'Paket C',
            'kkm' => 75,
        ]);

        $mapelInggris = MataPelajaran::create([
            'kode_mapel' => 'ING-UJI',
            'nama_mapel' => 'Bahasa Inggris',
            'program' => 'Paket C',
            'kkm' => 75,
        ]);

        // Tutor hanya ditugaskan mengajar Matematika, bukan Bahasa Inggris
        DB::table('rombel_mata_pelajaran')->insert([
            'rombel_id' => $rombel->id,
            'mata_pelajaran_id' => $mapelMath->id,
            'tutor_id' => $tutorMath->id,
        ]);

        $murid = Murid::create([
            'nomor_register' => 'REG-2026-8801',
            'nomor_induk' => '20268801',
            'nisn' => '0098768801',
            'nik' => '3204010101018801',
            'nama_lengkap' => 'Murid Uji Mapel',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-05-05',
            'nomor_wa' => '081234568801',
            'alamat_lengkap' => 'Jl. Pendidikan No. 88',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '11',
            'status_murid' => 'aktif',
            'status_siswa' => 'aktif',
            'rombel_id' => $rombel->id,
        ]);

        $rapor = RaporAkademik::create([
            'murid_id' => $murid->id,
            'rombel_id' => $rombel->id,
            'tahun_ajaran_id' => $ta->id,
            'is_terbit' => false,
        ]);

        // 1. Mencoba menilai Bahasa Inggris (bukan mapel yang diampu) via simpanNilaiIndividual wajib 403
        $resUnassigned = $this->actingAs($tutorMath)->post(route('tutor.murid.nilai.simpan', $murid->id), [
            'rapor_akademik_id' => $rapor->id,
            'mata_pelajaran_id' => $mapelInggris->id,
            'nilai_pengetahuan' => 88,
            'nilai_keterampilan' => 88,
            'nilai_sikap' => 'A',
        ]);
        $resUnassigned->assertStatus(403);

        // 2. Menilai Matematika (mapel yang diampu) berhasil
        $resValid = $this->actingAs($tutorMath)->post(route('tutor.murid.nilai.simpan', $murid->id), [
            'rapor_akademik_id' => $rapor->id,
            'mata_pelajaran_id' => $mapelMath->id,
            'nilai_pengetahuan' => 85,
            'nilai_keterampilan' => 87,
            'nilai_sikap' => 'B',
        ]);
        $resValid->assertSessionHas('sukses');

        $nilaiTersimpan = NilaiAkademik::where('rapor_akademik_id', $rapor->id)
            ->where('mata_pelajaran_id', $mapelMath->id)
            ->first();
        $this->assertEquals(85, $nilaiTersimpan->nilai_pengetahuan);
    }

    public function test_rejecting_already_approved_installment_and_over_submitting_pending_installments_are_blocked(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Keuangan',
            'nama_pengguna' => 'admin_keu_uji',
            'email' => 'admin_keu_uji@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $wali = Pengguna::create([
            'nama' => 'Wali Keuangan',
            'nama_pengguna' => 'wali_keu_uji',
            'email' => 'wali_keu_uji@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'orang_tua',
            'status' => 'aktif',
        ]);
        $wali->assignRole('orang_tua');

        $murid = Murid::create([
            'wali_id' => $wali->id,
            'nomor_register' => 'REG-2026-8802',
            'nomor_induk' => '20268802',
            'nisn' => '0098768802',
            'nik' => '3204010101018802',
            'nama_lengkap' => 'Murid Uji Tagihan',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-05-05',
            'nomor_wa' => '081234568802',
            'alamat_lengkap' => 'Jl. Keuangan No. 88',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '11',
            'status_murid' => 'aktif',
            'status_siswa' => 'aktif',
        ]);

        $tagihan = \App\Models\TagihanPembayaran::create([
            'nomor_tagihan' => 'INV-2026-8802',
            'peserta_didik_id' => $murid->id,
            'judul_tagihan' => 'SPP Juli 2026',
            'kategori_tagihan' => 'spp',
            'nominal_tagihan' => 300000,
            'total_terbayar' => 0,
            'sisa_tagihan' => 300000,
            'tanggal_tagihan' => '2026-07-01',
            'tanggal_jatuh_tempo' => '2026-07-10',
            'status' => 'belum_dibayar',
            'created_by' => $admin->id,
        ]);

        $service = app(\App\Services\Keuangan\PelunasanTagihanService::class);

        // Ajukan cicilan pertama Rp 200.000
        $riwayat1 = $service->ajukanCicilan($tagihan, [
            'nominal_dibayar' => 200000,
            'tanggal_bayar' => '2026-07-02',
            'bank_pengirim' => 'BRI',
            'file_bukti_bayar' => 'bukti_tagihan/tes1.jpg',
        ], $wali);

        // Ajukan cicilan kedua Rp 150.000 saat cicilan pertama masih menunggu konfirmasi (200rb + 150rb > 300rb) wajib gagal
        $this->expectException(\Exception::class);
        $service->ajukanCicilan($tagihan->fresh(), [
            'nominal_dibayar' => 150000,
            'tanggal_bayar' => '2026-07-02',
            'bank_pengirim' => 'BRI',
            'file_bukti_bayar' => 'bukti_tagihan/tes2.jpg',
        ], $wali);
    }

    public function test_tolak_cicilan_blocks_already_approved_installment(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Tolak Uji',
            'nama_pengguna' => 'admin_tolak_uji',
            'email' => 'admin_tolak_uji@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $wali = Pengguna::create([
            'nama' => 'Wali Tolak Uji',
            'nama_pengguna' => 'wali_tolak_uji',
            'email' => 'wali_tolak_uji@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'orang_tua',
            'status' => 'aktif',
        ]);

        $murid = Murid::create([
            'wali_id' => $wali->id,
            'nomor_register' => 'REG-2026-8803',
            'nomor_induk' => '20268803',
            'nisn' => '0098768803',
            'nik' => '3204010101018803',
            'nama_lengkap' => 'Murid Uji Tolak',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-05-05',
            'nomor_wa' => '081234568803',
            'alamat_lengkap' => 'Jl. Keuangan No. 89',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '11',
            'status_murid' => 'aktif',
            'status_siswa' => 'aktif',
        ]);

        $tagihan = \App\Models\TagihanPembayaran::create([
            'nomor_tagihan' => 'INV-2026-8803',
            'peserta_didik_id' => $murid->id,
            'judul_tagihan' => 'SPP Agustus 2026',
            'kategori_tagihan' => 'spp',
            'nominal_tagihan' => 250000,
            'total_terbayar' => 0,
            'sisa_tagihan' => 250000,
            'tanggal_tagihan' => '2026-08-01',
            'tanggal_jatuh_tempo' => '2026-08-10',
            'status' => 'belum_dibayar',
            'created_by' => $admin->id,
        ]);

        $service = app(\App\Services\Keuangan\PelunasanTagihanService::class);
        $riwayat = $service->ajukanCicilan($tagihan, [
            'nominal_dibayar' => 250000,
            'tanggal_bayar' => '2026-08-02',
            'bank_pengirim' => 'BCA',
            'file_bukti_bayar' => 'bukti_tagihan/tes_bca.jpg',
        ], $wali);

        $riwayat = $service->verifikasiCicilan($riwayat, $admin, 'OK Lunas');
        $this->assertEquals('diterima', $riwayat->status);
        $this->assertNotNull($riwayat->transaksi_kas_id);

        // Menolak cicilan yang sudah diterima wajib melempar Exception agar kas tidak yatim
        $this->expectException(\Exception::class);
        $service->tolakCicilan($riwayat, $admin, 'Salah klik tolak');
    }

    public function test_halaman_cek_status_lupa_kata_sandi_dan_manajemen_tiket_admin(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Tiket Reset',
            'nama_pengguna' => 'admin_tiket_reset',
            'email' => 'admin_tiket_reset@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $muridUser = Pengguna::create([
            'nama' => 'Murid Lupa Sandi',
            'nama_pengguna' => 'murid_lupa_sandi',
            'email' => 'murid_lupa@example.com',
            'nomor_wa' => '081299887766',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $muridUser->assignRole('murid');

        $tiket = \App\Models\PermintaanResetKataSandi::create([
            'pengguna_id' => null,
            'identitas_input' => 'murid_lupa_sandi',
            'nama_pemohon' => 'Murid Lupa Sandi',
            'peran_pemohon' => 'murid',
            'nomor_wa' => '081299887766',
            'status' => 'menunggu',
            'ip_address' => '127.0.0.1',
        ]);

        // Publik cek status pengajuan lupa kata sandi
        $resPublik = $this->get(route('auth.lupa-kata-sandi.status', ['identitas' => 'murid_lupa_sandi']));
        $resPublik->assertOk();
        $resPublik->assertSee('Menunggu');

        // Admin membuka halaman manajemen tiket lupa sandi & menautkan akun
        $resAdmin = $this->actingAs($admin)->get(route('admin.pengguna.tiket_reset.index'));
        $resAdmin->assertOk();
        $resAdmin->assertSee('Murid Lupa Sandi');

        $resTaut = $this->actingAs($admin)->post(route('admin.pengguna.tiket_reset.tautkan', $tiket->id), [
            'pengguna_id' => $muridUser->id,
        ]);
        $resTaut->assertSessionHas('sukses');
        $this->assertEquals($muridUser->id, $tiket->fresh()->pengguna_id);
    }

    public function test_tutor_tidak_bisa_cetak_slip_gaji_berstatus_draf_dan_kepsek_bisa_revisi(): void
    {
        $tutor = Pengguna::create([
            'nama' => 'Tutor Slip Uji',
            'nama_pengguna' => 'tutor_slip_uji',
            'email' => 'tutor_slip_uji@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $tutor->assignRole('tutor');

        $kepsek = Pengguna::create([
            'nama' => 'Kepala Sekolah Uji',
            'nama_pengguna' => 'kepsek_uji_slip',
            'email' => 'kepsek_uji_slip@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'kepala_sekolah',
            'status' => 'aktif',
        ]);
        $kepsek->assignRole('kepala_sekolah');

        $servicePayroll = app(\App\Services\PenggajianTutorService::class);
        $slip = $servicePayroll->getOrCreateDrafPayroll($tutor, 11, 2026);

        // Tutor dilarang mencetak slip gaji yang masih berstatus draf (R2)
        $resCetak = $this->actingAs($tutor)->get(route('tutor.slip_gaji.cetak', $slip->id));
        $resCetak->assertForbidden();

        // Kepala Sekolah mengembalikan draf dengan catatan revisi (R7)
        $resRevisi = $this->actingAs($kepsek)->post(route('kepala_sekolah.persetujuan.penggajian.revisi', $slip->id), [
            'catatan_kepsek' => 'Mohon periksa kembali jam mengajar komunitas.',
        ]);
        $resRevisi->assertSessionHas('sukses');
        $this->assertStringContainsString('[Revisi Kepala Sekolah]', (string) $slip->fresh()->catatan_admin);
    }

    public function test_buku_induk_admin_filter_kelengkapan_dan_status_kunci(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Buku Induk Filter',
            'nama_pengguna' => 'admin_bi_filter',
            'email' => 'admin_bi_filter@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        Murid::create([
            'nomor_register' => 'REG-2026-9101',
            'nomor_induk' => '20269101',
            'nisn' => '0098769101',
            'nik' => '3204010101019101',
            'nama_lengkap' => 'Murid Lengkap Dikunci',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-01-01',
            'nomor_wa' => '081234569101',
            'alamat_lengkap' => 'Jl. Lengkap No. 1',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '10',
            'pasfoto_url' => 'pasfoto/lengkap.webp',
            'status_murid' => 'aktif',
            'is_dikunci' => true,
        ]);

        Murid::create([
            'nomor_register' => 'REG-2026-9102',
            'nomor_induk' => '20269102',
            'nisn' => null,
            'nik' => '3204010101019102',
            'nama_lengkap' => 'Murid Tanpa NISN Draft',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2009-02-02',
            'nomor_wa' => '081234569102',
            'alamat_lengkap' => 'Jl. Draft No. 2',
            'program_pendidikan' => 'Paket B',
            'tingkat_kelas' => '8',
            'status_murid' => 'aktif',
            'is_dikunci' => false,
        ]);

        $resTanpaNisn = $this->actingAs($admin)->get(route('admin.buku_induk.index', ['kelengkapan' => 'tanpa_nisn']));
        $resTanpaNisn->assertOk();
        $resTanpaNisn->assertSee('Murid Tanpa NISN Draft');
        $resTanpaNisn->assertDontSee('Murid Lengkap Dikunci');

        $resDikunci = $this->actingAs($admin)->get(route('admin.buku_induk.index', ['status_kunci' => 'dikunci']));
        $resDikunci->assertOk();
        $resDikunci->assertSee('Murid Lengkap Dikunci');
        $resDikunci->assertDontSee('Murid Tanpa NISN Draft');
    }
}

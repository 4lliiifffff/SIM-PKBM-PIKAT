<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\PMB\TerimaPmbKeBukuIndukAction;
use App\Http\Controllers\Admin\AkreditasiAdminController;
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
}

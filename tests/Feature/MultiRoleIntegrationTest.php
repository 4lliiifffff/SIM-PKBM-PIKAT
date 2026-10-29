<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\MataPelajaran;
use App\Models\NilaiAkademik;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MultiRoleIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;

    protected Pengguna $kepalaSekolah;

    protected Pengguna $tutor;

    protected Pengguna $siswaUser;

    protected Pengguna $orangTuaUser;

    protected PesertaDidik $pesertaDidik;

    protected TahunAjaran $tahunAjaran;

    protected Rombel $rombel;

    protected MataPelajaran $mapel;

    protected RaporAkademik $rapor;

    protected function setUp(): void
    {
        parent::setUp();

        // Buat 6 peran resmi Spatie
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'kepala_sekolah', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'asesor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);

        // 1. Akun Admin
        $this->admin = Pengguna::create([
            'nama' => 'Admin PKBM',
            'nama_pengguna' => 'admin_pkbm',
            'email' => 'admin@pkbm.test',
            'kata_sandi' => Hash::make('12345678'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        // 2. Akun Tutor
        $this->tutor = Pengguna::create([
            'nama' => 'Tutor Budi',
            'nama_pengguna' => 'tutor_budi',
            'email' => 'tutor.budi@pkbm.test',
            'kata_sandi' => Hash::make('12345678'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');

        // 3. Akun Orang Tua
        $this->orangTuaUser = Pengguna::create([
            'nama' => 'Wali Orang Tua',
            'nama_pengguna' => 'ortu_wali',
            'email' => 'ortu@pkbm.test',
            'kata_sandi' => Hash::make('12345678'),
            'peran' => 'orang_tua',
            'status' => 'aktif',
        ]);
        $this->orangTuaUser->assignRole('orang_tua');

        // 4. Akun Murid
        $this->siswaUser = Pengguna::create([
            'nama' => 'Siswa Pintar',
            'nama_pengguna' => 'siswa_pintar',
            'email' => 'siswa@pkbm.test',
            'kata_sandi' => Hash::make('12345678'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $this->siswaUser->assignRole('murid');

        // 5. Akun Kepala Sekolah
        $this->kepalaSekolah = Pengguna::create([
            'nama' => 'Kepala PKBM',
            'nama_pengguna' => 'kepala_pkbm',
            'email' => 'kepala@pkbm.test',
            'kata_sandi' => Hash::make('12345678'),
            'peran' => 'kepala_sekolah',
            'status' => 'aktif',
        ]);
        $this->kepalaSekolah->assignRole('kepala_sekolah');

        // Data Akademik & Hubungan
        $this->tahunAjaran = TahunAjaran::create([
            'kode' => '2026-GANJIL',
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-15',
            'tanggal_selesai' => '2026-12-20',
            'is_aktif' => true,
        ]);

        $this->rombel = Rombel::create([
            'nama_rombel' => 'Paket C - Kelas 10A',
            'program' => 'Paket C',
            'tingkat' => 10,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'tutor_id' => $this->tutor->id,
        ]);

        $this->mapel = MataPelajaran::create([
            'nama_mapel' => 'Matematika Terapan',
            'kode_mapel' => 'MAT-PC-10',
            'program' => 'Paket C',
            'kkm' => 75,
        ]);

        // Hubungkan mapel ke rombel dengan tutor pengampu
        DB::table('rombel_mata_pelajaran')->insert([
            'rombel_id' => $this->rombel->id,
            'mata_pelajaran_id' => $this->mapel->id,
            'tutor_id' => $this->tutor->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->pesertaDidik = PesertaDidik::create([
            'pengguna_id' => $this->siswaUser->id,
            'wali_id' => $this->orangTuaUser->id,
            'nomor_register' => 'REG-2026-0001',
            'nama_lengkap' => 'Siswa Pintar',
            'nik' => '3171012345670001',
            'nisn' => '0081234567',
            'nomor_wa' => '081234567890',
            'nomor_wa_orangtua' => '081298765432',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2008-05-12',
            'nama_ibu_kandung' => 'Ibu Pintar',
            'alamat_lengkap' => 'Jl. Pendidikan No. 10, Jakarta',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => 10,
            'status_siswa' => 'aktif',
            'is_dikunci' => true,
        ]);

        $this->rapor = RaporAkademik::create([
            'peserta_didik_id' => $this->pesertaDidik->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'rombel_id' => $this->rombel->id,
            'hadir' => 45,
            'sakit' => 1,
            'izin' => 1,
            'alpa' => 0,
            'catatan_wali' => 'Prestasi belajar ananda sangat memuaskan.',
            'is_terbit' => true,
        ]);
    }

    public function test_smart_login_redirect_for_all_roles(): void
    {
        // 1. Admin Login
        $responseAdmin = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'admin_pkbm',
            'kata_sandi' => '12345678',
        ]);
        $responseAdmin->assertRedirect(route('admin.dashboard'));
        $this->post(route('auth.keluar'));

        // 2. Kepala Sekolah Login
        $responseKepsek = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'kepala_pkbm',
            'kata_sandi' => '12345678',
        ]);
        $responseKepsek->assertRedirect(route('kepala_sekolah.dashboard'));
        $this->post(route('auth.keluar'));

        // 3. Tutor Login
        $responseTutor = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'tutor_budi',
            'kata_sandi' => '12345678',
        ]);
        $responseTutor->assertRedirect(route('tutor.dashboard'));
        $this->post(route('auth.keluar'));

        // 4. Murid Login
        $responseSiswa = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'siswa_pintar',
            'kata_sandi' => '12345678',
        ]);
        $responseSiswa->assertRedirect(route('murid.dashboard'));
        $this->post(route('auth.keluar'));

        // 5. Orang Tua Login
        $responseOrtu = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'ortu_wali',
            'kata_sandi' => '12345678',
        ]);
        $responseOrtu->assertRedirect(route('orangtua.dashboard'));
    }

    public function test_tutor_can_view_assigned_teaching_and_input_grades(): void
    {
        $this->actingAs($this->tutor);

        // Dashboard & list nilai
        $resList = $this->get(route('tutor.nilai'));
        $resList->assertOk();
        $resList->assertSee('Matematika Terapan');
        $resList->assertSee('Paket C - Kelas 10A');

        // Form input nilai
        $resForm = $this->get(route('tutor.nilai.input', [$this->rombel->id, $this->mapel->id]));
        $resForm->assertOk();
        $resForm->assertSee('Siswa Pintar');

        // Simpan nilai
        $resPost = $this->post(route('tutor.nilai.simpan', [$this->rombel->id, $this->mapel->id]), [
            'nilai_pengetahuan' => [$this->rapor->id => 92],
            'nilai_keterampilan' => [$this->rapor->id => 88],
            'nilai_sikap' => [$this->rapor->id => 'A'],
            'deskripsi_capaian' => [$this->rapor->id => 'Memahami materi aljabar dengan sangat baik.'],
        ]);

        $resPost->assertRedirect(route('tutor.nilai'));

        // Verifikasi di database
        $this->assertDatabaseHas('nilai_akademik', [
            'rapor_akademik_id' => $this->rapor->id,
            'mata_pelajaran_id' => $this->mapel->id,
            'tutor_id' => $this->tutor->id,
            'nilai_pengetahuan' => 92,
            'predikat_pengetahuan' => 'A',
            'nilai_keterampilan' => 88,
            'predikat_keterampilan' => 'B',
            'nilai_sikap' => 'A',
        ]);
    }

    public function test_siswa_can_view_raport_and_digital_id_card(): void
    {
        // Input nilai terlebih dahulu
        NilaiAkademik::create([
            'rapor_akademik_id' => $this->rapor->id,
            'mata_pelajaran_id' => $this->mapel->id,
            'tutor_id' => $this->tutor->id,
            'nilai_pengetahuan' => 90,
            'predikat_pengetahuan' => 'A',
            'nilai_keterampilan' => 85,
            'predikat_keterampilan' => 'B',
            'nilai_sikap' => 'A',
            'deskripsi_capaian' => 'Kompetensi tercapai optimal.',
        ]);

        $this->actingAs($this->siswaUser);

        // Siswa Dashboard
        $resDash = $this->get(route('murid.dashboard'));
        $resDash->assertOk();
        $resDash->assertSee('REG-2026-0001');

        // Siswa e-Rapor
        $resRapor = $this->get(route('murid.raport'));
        $resRapor->assertOk();
        $resRapor->assertSee('Matematika Terapan');
        $resRapor->assertSee('90');

        // Siswa Kartu Pelajar
        $resKartu = $this->get(route('murid.kartu'));
        $resKartu->assertOk();
        $resKartu->assertSee('Siswa Pintar');
        $resKartu->assertSee('0081234567');
    }

    public function test_orang_tua_can_monitor_child_progress_and_attendance(): void
    {
        // Input nilai
        NilaiAkademik::create([
            'rapor_akademik_id' => $this->rapor->id,
            'mata_pelajaran_id' => $this->mapel->id,
            'tutor_id' => $this->tutor->id,
            'nilai_pengetahuan' => 95,
            'predikat_pengetahuan' => 'A',
            'nilai_keterampilan' => 90,
            'predikat_keterampilan' => 'A',
            'nilai_sikap' => 'A',
            'deskripsi_capaian' => 'Sangat baik.',
        ]);

        $this->actingAs($this->orangTuaUser);

        // Orang Tua Dashboard
        $resDash = $this->get(route('orangtua.dashboard'));
        $resDash->assertOk();
        $resDash->assertSee('Siswa Pintar');

        // Orang Tua Perkembangan
        $resPerkembangan = $this->get(route('orangtua.perkembangan'));
        $resPerkembangan->assertOk();
        $resPerkembangan->assertSee('Matematika Terapan');
        $resPerkembangan->assertSee('95');

        // Orang Tua Kehadiran
        $resKehadiran = $this->get(route('orangtua.kehadiran'));
        $resKehadiran->assertOk();
        $resKehadiran->assertSee('45'); // hari hadir
    }

    public function test_unauthorized_role_guard_isolation(): void
    {
        // 1. Siswa tidak boleh akses dashboard Admin atau Tutor
        $this->actingAs($this->siswaUser);
        $this->get('/admin')->assertForbidden();
        $this->get('/tutor')->assertForbidden();

        // 2. Orang Tua tidak boleh akses dashboard Admin atau Tutor
        $this->actingAs($this->orangTuaUser);
        $this->get('/admin')->assertForbidden();
        $this->get('/tutor')->assertForbidden();

        // 3. Tutor tidak boleh akses dashboard Admin
        $this->actingAs($this->tutor);
        $this->get('/admin')->assertForbidden();
    }

    public function test_login_attempt_from_admin_intended_url_redirects_orang_tua_to_orang_tua_dashboard(): void
    {
        // 1. Guest mencoba akses /admin -> terlempar ke /portal/masuk dengan url.intended = /admin
        $resGuest = $this->get('/admin');
        $resGuest->assertRedirect('/portal/masuk');

        // 2. Login menggunakan akun Orang Tua
        $resLogin = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'ortu_wali',
            'kata_sandi' => '12345678',
        ]);

        // Harus diarahkan ke dashboard Orang Tua, bukan /admin
        $resLogin->assertRedirect(route('orangtua.dashboard'));
    }

    public function test_authenticated_user_visiting_login_page_redirects_to_their_role_dashboard(): void
    {
        // Orang Tua yang sudah login buka /portal/masuk
        $this->actingAs($this->orangTuaUser);
        $this->get('/portal/masuk')->assertRedirect(route('orangtua.dashboard'));

        // Tutor yang sudah login buka /portal/masuk
        $this->actingAs($this->tutor);
        $this->get('/portal/masuk')->assertRedirect(route('tutor.dashboard'));

        // Siswa yang sudah login buka /portal/masuk
        $this->actingAs($this->siswaUser);
        $this->get('/portal/masuk')->assertRedirect(route('murid.dashboard'));
    }
}

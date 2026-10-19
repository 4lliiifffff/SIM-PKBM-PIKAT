<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\BahanAjar;
use App\Models\DokumenPesertaDidik;
use App\Models\MataPelajaran;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PortalMuridTerpaduTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $muridUser;
    private PesertaDidik $siswa;
    private Rombel $rombel;
    private TahunAjaran $tahunAjaran;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'peserta_didik', 'guard_name' => 'web']);

        $this->muridUser = Pengguna::create([
            'nama'          => 'Warga Belajar Uji',
            'nama_pengguna' => 'murid.uji',
            'email'         => 'murid.uji@simpikat.test',
            'kata_sandi'    => \Illuminate\Support\Facades\Hash::make('password123'),
            'peran'         => 'murid',
            'status'        => 'aktif',
        ]);
        $this->muridUser->assignRole('murid');

        $this->tahunAjaran = TahunAjaran::create([
            'kode'     => '2025/2026-GANJIL',
            'nama'     => '2025/2026',
            'semester' => 'ganjil',
            'is_aktif' => true,
        ]);

        $this->rombel = Rombel::create([
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'nama_rombel'     => 'Paket C - Kelas 12 Merdeka',
            'program'         => 'Paket C',
            'tingkat'         => '12',
        ]);

        $this->siswa = PesertaDidik::create([
            'pengguna_id'        => $this->muridUser->id,
            'nomor_register'     => 'REG-2026-99001',
            'nomor_induk'        => '26079901',
            'nama_lengkap'       => 'Warga Belajar Uji',
            'jenis_kelamin'      => 'L',
            'tempat_lahir'       => 'Bandung',
            'tanggal_lahir'      => '2008-01-01',
            'alamat_lengkap'     => 'Jl. Uji Kesiswaan No. 1',
            'nomor_wa'           => '081234567890',
            'nik'                => '3201123456780001',
            'nisn'               => '0081234567',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas'      => '12',
            'status_siswa'       => 'aktif',
            'is_dikunci'         => false,
        ]);
    }

    public function test_tamu_tidak_bisa_mengakses_portal_murid(): void
    {
        $response = $this->get(route('murid.dashboard'));
        $response->assertRedirect(route('auth.masuk'));
    }

    public function test_murid_dapat_mengakses_dashboard_dan_melihat_identitasnya(): void
    {
        $response = $this->actingAs($this->muridUser)->get(route('murid.dashboard'));

        $response->assertOk();
        $response->assertSee('Selamat Datang, ' . $this->muridUser->nama);
        $response->assertSee($this->siswa->nomor_register);
        $response->assertSee('Paket C');
    }

    public function test_murid_dapat_mengakses_e_rapor_multi_semester(): void
    {
        $rapor1 = RaporAkademik::create([
            'peserta_didik_id' => $this->siswa->id,
            'tahun_ajaran_id'  => $this->tahunAjaran->id,
            'rombel_id'        => $this->rombel->id,
            'is_terbit'        => true,
            'hadir'            => 40,
        ]);

        $response = $this->actingAs($this->muridUser)->get(route('murid.raport', ['rapor_id' => $rapor1->id]));

        $response->assertOk();
        $response->assertSee('e-Raport Hasil Belajar');
        $response->assertSee($this->siswa->nama_lengkap);
    }

    public function test_murid_dapat_melihat_informasi_rombongan_belajar_dan_mapel(): void
    {
        $mapel = MataPelajaran::create([
            'kode_mapel' => 'MAPEL-001',
            'nama_mapel' => 'Bahasa Indonesia Merdeka',
            'program'    => 'Paket C',
            'kkm'        => 75,
        ]);

        $this->rombel->mataPelajaran()->attach($mapel->id, ['tutor_id' => null]);

        // Buat rapor agar rombel terikat
        RaporAkademik::create([
            'peserta_didik_id' => $this->siswa->id,
            'tahun_ajaran_id'  => $this->tahunAjaran->id,
            'rombel_id'        => $this->rombel->id,
            'is_terbit'        => true,
        ]);

        $response = $this->actingAs($this->muridUser)->get(route('murid.rombel'));

        $response->assertOk();
        $response->assertSee($this->rombel->nama_rombel);
        $response->assertSee('Bahasa Indonesia Merdeka');
    }

    public function test_murid_dapat_mengakses_kartu_pelajar(): void
    {
        $response = $this->actingAs($this->muridUser)->get(route('murid.kartu'));

        $response->assertOk();
        $response->assertSee($this->siswa->nama_lengkap);
    }

    public function test_murid_dapat_mencari_dan_melihat_bahan_ajar(): void
    {
        $mapel = MataPelajaran::create([
            'kode_mapel' => 'IND-01',
            'nama_mapel' => 'Literasi Kebangsaan',
            'program'    => 'Paket C',
            'kkm'        => 75,
        ]);

        BahanAjar::create([
            'mata_pelajaran_id' => $mapel->id,
            'judul'             => 'Modul Pengayaan Bahasa dan Sastra',
            'jenis'             => 'modul',
            'pengarang'         => 'Kemdikbudristek',
            'penerbit'          => 'Pusat Kurikulum',
            'tahun_terbit'      => 2024,
        ]);

        $response = $this->actingAs($this->muridUser)->get(route('murid.bahan_ajar.index', ['q' => 'Pengayaan']));

        $response->assertOk();
        $response->assertSee('Modul Pengayaan Bahasa dan Sastra');
    }

    public function test_murid_dapat_mengunggah_dan_menghapus_dokumen_saat_belum_dikunci(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('kartu_keluarga.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->muridUser)->post(route('murid.dokumen.unggah'), [
            'jenis_dokumen' => 'kk',
            'berkas'        => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('dokumen_peserta_didik', [
            'peserta_didik_id' => $this->siswa->id,
            'jenis_dokumen'    => 'kk',
        ]);

        $dokumen = DokumenPesertaDidik::where('peserta_didik_id', $this->siswa->id)->first();
        $this->assertNotNull($dokumen);

        // Hapus dokumen
        $hapusResponse = $this->actingAs($this->muridUser)->delete(route('murid.dokumen.hapus', $dokumen->id));
        $hapusResponse->assertRedirect();
        $this->assertDatabaseMissing('dokumen_peserta_didik', ['id' => $dokumen->id]);
    }

    public function test_murid_tidak_dapat_mengunggah_dokumen_jika_berkas_telah_dikunci_tu(): void
    {
        Storage::fake('public');

        // Kunci berkas siswa
        $this->siswa->update(['is_dikunci' => true]);

        $file = UploadedFile::fake()->create('akta.pdf', 300, 'application/pdf');

        $response = $this->actingAs($this->muridUser)->post(route('murid.dokumen.unggah'), [
            'jenis_dokumen' => 'akta',
            'berkas'        => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('dokumen_peserta_didik', [
            'peserta_didik_id' => $this->siswa->id,
            'jenis_dokumen'    => 'akta',
        ]);
    }
}

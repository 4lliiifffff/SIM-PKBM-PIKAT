<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\BahanAjar;
use App\Models\MataPelajaran;
use App\Models\PenggajianTutor;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\SkPenggajianTutor;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PortalTutorTerpaduTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $tutor;
    protected Pengguna $tutorLain;
    protected TahunAjaran $tahunAjaran;
    protected Rombel $rombel;
    protected MataPelajaran $mapel;
    protected PesertaDidik $siswaBimbingan;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);

        $this->tutor = Pengguna::create([
            'nama'          => 'Tutor Budi Utomo, S.Pd.',
            'nama_pengguna' => 'tutor_budi',
            'email'         => 'tutor_budi@simpikat.sch.id',
            'kata_sandi'    => bcrypt('password'),
            'peran'         => 'tutor',
            'status'        => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');

        $this->tutorLain = Pengguna::create([
            'nama'          => 'Tutor Siti Aminah, S.Pd.',
            'nama_pengguna' => 'tutor_siti',
            'email'         => 'tutor_siti@simpikat.sch.id',
            'kata_sandi'    => bcrypt('password'),
            'peran'         => 'tutor',
            'status'        => 'aktif',
        ]);
        $this->tutorLain->assignRole('tutor');

        $this->tahunAjaran = TahunAjaran::firstOrCreate(
            ['kode' => '20261'],
            ['nama' => '2026/2027 Ganjil', 'semester' => 'ganjil', 'is_aktif' => true, 'tanggal_mulai' => now(), 'tanggal_selesai' => now()->addMonths(6)]
        );

        $this->rombel = Rombel::create([
            'nama_rombel' => 'Paket C - Kelas 10 Fase E',
            'tingkat' => '10',
            'program' => 'Paket C',
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'tutor_id' => $this->tutor->id,
        ]);

        $this->mapel = MataPelajaran::firstOrCreate(
            ['kode_mapel' => 'IND-C-10'],
            ['nama_mapel' => 'Bahasa Indonesia', 'program' => 'Paket C', 'tingkat' => '10', 'kkm' => 75]
        );

        DB::table('rombel_mata_pelajaran')->insert([
            'rombel_id' => $this->rombel->id,
            'mata_pelajaran_id' => $this->mapel->id,
            'tutor_id' => $this->tutor->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->siswaBimbingan = PesertaDidik::create([
            'nomor_register'     => 'REG-2026-9999',
            'nomor_induk'        => 'REG-2026-9999',
            'nama_lengkap'       => 'Warga Belajar Uji Tutor',
            'jenis_kelamin'      => 'L',
            'nik'                => '3204010101019999',
            'nisn'               => '0098765499',
            'tempat_lahir'       => 'Bandung',
            'tanggal_lahir'      => '2008-01-15',
            'alamat_lengkap'     => 'Jl. Pahlawan No. 45 Bandung',
            'nomor_wa'           => '081234567899',
            'status_siswa'       => 'aktif',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas'      => '10',
            'tutor_id'           => $this->tutor->id,
            'is_abk'             => false,
        ]);

        RaporAkademik::create([
            'peserta_didik_id' => $this->siswaBimbingan->id,
            'rombel_id' => $this->rombel->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'semester' => 'ganjil',
        ]);
    }

    /**
     * 1. Dashboard Tutor dapat diakses dan menampilkan statistik bimbingan.
     */
    public function test_tutor_dapat_mengakses_dashboard_dan_melihat_statistik(): void
    {
        $response = $this->actingAs($this->tutor)->get(route('tutor.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Portal Pendidik Pendidikan Kesetaraan');
        $response->assertSee($this->tutor->nama);
        $response->assertDontSee('Portal Pengajar Vokasi');
    }

    /**
     * 2. Direktori Warga Belajar menampilkan siswa yang dibimbing langsung.
     */
    public function test_tutor_dapat_melihat_direktori_warga_belajar(): void
    {
        $response = $this->actingAs($this->tutor)->get(route('tutor.warga_belajar.index'));

        $response->assertStatus(200);
        $response->assertSee('Warga Belajar Bimbingan');
        $response->assertSee($this->siswaBimbingan->nama_lengkap);
    }

    /**
     * 3. Tutor dapat melihat detail profil bimbingan, namun ditolak jika bukan bimbingannya.
     */
    public function test_otorisasi_detail_warga_belajar(): void
    {
        // Tutor berhak
        $responseOk = $this->actingAs($this->tutor)->get(route('tutor.warga_belajar.detail', $this->siswaBimbingan->id));
        $responseOk->assertStatus(200);
        $responseOk->assertSee($this->siswaBimbingan->nama_lengkap);

        // Tutor lain tidak berhak
        $responseDitolak = $this->actingAs($this->tutorLain)->get(route('tutor.warga_belajar.detail', $this->siswaBimbingan->id));
        $responseDitolak->assertStatus(403);
    }

    /**
     * 4. Tutor dapat mengakses bank bahan ajar dan mengunggah modul baru.
     */
    public function test_tutor_dapat_melihat_dan_mengunggah_bahan_ajar(): void
    {
        Storage::fake('public');

        $responseIndex = $this->actingAs($this->tutor)->get(route('tutor.bahan_ajar.index'));
        $responseIndex->assertStatus(200);
        $responseIndex->assertSee('Bank Modul', false);

        $file = UploadedFile::fake()->create('modul_bahasa_indonesia.pdf', 500, 'application/pdf');

        $responseSimpan = $this->actingAs($this->tutor)->post(route('tutor.bahan_ajar.simpan'), [
            'mata_pelajaran_id' => $this->mapel->id,
            'judul' => 'Modul Teks Eksposisi Fase E',
            'jenis' => 'modul',
            'pengarang' => $this->tutor->nama,
            'penerbit' => 'PKBM Pintar Berbakat',
            'tahun_terbit' => 2026,
            'berkas' => $file,
        ]);

        $responseSimpan->assertRedirect(route('tutor.bahan_ajar.index'));
        $this->assertDatabaseHas('bahan_ajar', [
            'judul' => 'Modul Teks Eksposisi Fase E',
            'mata_pelajaran_id' => $this->mapel->id,
        ]);
    }

    /**
     * 5. Tutor dapat mengakses input nilai dan menyimpan nilai asesmen Kurikulum Merdeka.
     */
    public function test_tutor_dapat_menginput_dan_menyimpan_nilai_asesmen(): void
    {
        $rapor = $this->siswaBimbingan->rapor()->first();

        $responseInput = $this->actingAs($this->tutor)->get(route('tutor.nilai.input', [$this->rombel->id, $this->mapel->id]));
        $responseInput->assertStatus(200);
        $responseInput->assertSee('Input Asesmen Capaian Belajar');
        $responseInput->assertSee($this->siswaBimbingan->nama_lengkap);

        $responseSimpan = $this->actingAs($this->tutor)->post(route('tutor.nilai.simpan', [$this->rombel->id, $this->mapel->id]), [
            'nilai_pengetahuan' => [$rapor->id => 85],
            'nilai_keterampilan' => [$rapor->id => 88],
            'nilai_sikap' => [$rapor->id => 'A'],
            'deskripsi_capaian' => [$rapor->id => 'Menunjukkan pemahaman sangat baik dalam menganalisis teks negosiasi.'],
        ]);

        $responseSimpan->assertRedirect(route('tutor.nilai'));
        $this->assertDatabaseHas('nilai_akademik', [
            'rapor_akademik_id' => $rapor->id,
            'mata_pelajaran_id' => $this->mapel->id,
            'tutor_id' => $this->tutor->id,
            'nilai_pengetahuan' => 85,
            'nilai_keterampilan' => 88,
        ]);
    }

    /**
     * 6. Tutor dapat melihat riwayat dan mencetak slip gaji pribadi miliknya.
     */
    public function test_tutor_dapat_melihat_dan_mencetak_slip_gaji(): void
    {
        $sk = SkPenggajianTutor::create([
            'nomor_sk' => 'SK/01/TUTOR/2026',
            'judul_sk' => 'SK Tarif Honorarium Tutor 2026',
            'berlaku_mulai' => now(),
            'is_aktif' => true,
        ]);

        $slip = PenggajianTutor::create([
            'sk_penggajian_tutor_id' => $sk->id,
            'tutor_id' => $this->tutor->id,
            'periode_bulan' => 10,
            'periode_tahun' => 2026,
            'total_honor_tutorial' => 1200000,
            'total_honor_tambahan' => 300000,
            'total_potongan' => 0,
            'grand_total_diterima' => 1500000,
            'status' => 'dibayarkan',
        ]);

        $responseIndex = $this->actingAs($this->tutor)->get(route('tutor.slip_gaji.index'));
        $responseIndex->assertStatus(200);
        $responseIndex->assertSee('Rekapitulasi Honor', false);
        $responseIndex->assertSee('1.500.000');

        $responseCetak = $this->actingAs($this->tutor)->get(route('tutor.slip_gaji.cetak', $slip->id));
        $responseCetak->assertStatus(200);
        $responseCetak->assertSee('BUKTI PEMBAYARAN HONORARIUM');
        $responseCetak->assertSee($this->tutor->nama);

        // Verifikasi tutor lain tidak dapat mencetak slip ini
        $responseLain = $this->actingAs($this->tutorLain)->get(route('tutor.slip_gaji.cetak', $slip->id));
        $responseLain->assertStatus(403);
    }

    /**
     * 7. Tutor dapat memfilter warga belajar berdasarkan tahun ajaran, semester, dan tipe masuk.
     */
    public function test_tutor_dapat_memfilter_warga_belajar_berdasarkan_periode_dan_tipe_masuk(): void
    {
        // Buat siswa pindahan
        $siswaPindahan = PesertaDidik::create([
            'nomor_register'        => 'REG-2026-8888',
            'nomor_induk'           => 'REG-2026-8888',
            'nama_lengkap'          => 'Warga Belajar Pindahan',
            'jenis_kelamin'         => 'P',
            'tempat_lahir'          => 'Bandung',
            'tanggal_lahir'         => '2007-06-20',
            'alamat_lengkap'        => 'Jl. Buah Batu No. 12',
            'nomor_wa'              => '081234567888',
            'status_siswa'          => 'aktif',
            'program_pendidikan'    => 'Paket C',
            'tingkat_kelas'         => '11',
            'tutor_id'              => $this->tutor->id,
            'pindahan_dari_sekolah' => 'SMK Negeri 3 Bandung',
            'diterima_di_tingkat'   => '11',
        ]);

        RaporAkademik::create([
            'peserta_didik_id' => $siswaPindahan->id,
            'rombel_id'        => $this->rombel->id,
            'tahun_ajaran_id'  => $this->tahunAjaran->id,
            'semester'         => 'ganjil',
        ]);

        // Filter Tahun Ajaran
        $responseTahun = $this->actingAs($this->tutor)->get(route('tutor.warga_belajar.index', [
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'semester'        => 'ganjil',
        ]));
        $responseTahun->assertStatus(200);
        $responseTahun->assertSee($this->siswaBimbingan->nama_lengkap);
        $responseTahun->assertSee($siswaPindahan->nama_lengkap);

        // Filter Khusus Pindahan
        $responsePindahan = $this->actingAs($this->tutor)->get(route('tutor.warga_belajar.index', [
            'tipe_masuk' => 'pindahan',
        ]));
        $responsePindahan->assertStatus(200);
        $responsePindahan->assertSee('Warga Belajar Pindahan');
        $responsePindahan->assertDontSee($this->siswaBimbingan->nama_lengkap);

        // Filter Khusus Murid Baru
        $responseBaru = $this->actingAs($this->tutor)->get(route('tutor.warga_belajar.index', [
            'tipe_masuk' => 'baru',
        ]));
        $responseBaru->assertStatus(200);
        $responseBaru->assertSee($this->siswaBimbingan->nama_lengkap);
        $responseBaru->assertDontSee('Warga Belajar Pindahan');
    }

    /**
     * 8. Tutor dapat menginput nilai individual untuk satu murid langsung dari halaman detail.
     */
    public function test_tutor_dapat_menginput_nilai_individual_per_murid_dari_halaman_detail(): void
    {
        $rapor = $this->siswaBimbingan->rapor()->first();

        $responseSimpan = $this->actingAs($this->tutor)->post(route('tutor.warga_belajar.nilai.simpan', $this->siswaBimbingan->id), [
            'rapor_akademik_id'  => $rapor->id,
            'mata_pelajaran_id'  => $this->mapel->id,
            'nilai_pengetahuan'  => 92,
            'nilai_keterampilan' => 95,
            'nilai_sikap'        => 'A',
            'deskripsi_capaian'  => 'Menunjukkan pemahaman sangat komprehensif pada penulisan esai argumentasi.',
        ]);

        $responseSimpan->assertRedirect(route('tutor.warga_belajar.detail', $this->siswaBimbingan->id));
        $this->assertDatabaseHas('nilai_akademik', [
            'rapor_akademik_id'    => $rapor->id,
            'mata_pelajaran_id'    => $this->mapel->id,
            'tutor_id'             => $this->tutor->id,
            'nilai_pengetahuan'    => 92,
            'predikat_pengetahuan' => 'A',
            'nilai_keterampilan'   => 95,
        ]);

        // Verifikasi tampil di halaman detail
        $responseDetail = $this->actingAs($this->tutor)->get(route('tutor.warga_belajar.detail', $this->siswaBimbingan->id));
        $responseDetail->assertStatus(200);
        $responseDetail->assertSee('92');
        $responseDetail->assertSee('95');
        $responseDetail->assertSee('esai argumentasi');
    }
}

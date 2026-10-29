<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PenggajianTutor;
use App\Models\Pengguna;
use App\Models\SkPenggajianItem;
use App\Models\SkPenggajianTutor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ImportPresensiDurasiPenggajianTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;

    private Pengguna $tutor;

    private SkPenggajianTutor $sk;

    private PenggajianTutor $penggajian;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama' => 'Admin Penggajian',
            'nama_pengguna' => 'admin_payroll',
            'email' => 'admin_payroll@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->tutor = Pengguna::create([
            'nama' => 'Ahmad Tutor S.Pd',
            'nama_pengguna' => 'ahmad_tutor',
            'email' => 'ahmad_tutor@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');

        $this->sk = SkPenggajianTutor::create([
            'nomor_sk' => 'SK/2026/001',
            'judul_sk' => 'SK Tarif Honorarium Tutor 2026',
            'berlaku_mulai' => '2026-01-01',
            'is_aktif' => true,
        ]);

        SkPenggajianItem::create([
            'sk_penggajian_tutor_id' => $this->sk->id,
            'kode_item' => 'KOM_2JAM',
            'kategori' => 'tutorial_komunitas',
            'nama_layanan' => 'Tutorial Komunitas (2 Jam)',
            'durasi_menit' => 120,
            'satuan' => 'sesi',
            'nominal_tarif' => 75000,
            'urutan' => 1,
        ]);

        SkPenggajianItem::create([
            'sk_penggajian_tutor_id' => $this->sk->id,
            'kode_item' => 'DL_1_5JAM',
            'kategori' => 'tutorial_dl',
            'nama_layanan' => 'Tutorial Distance Learning (1,5 Jam)',
            'durasi_menit' => 90,
            'satuan' => 'sesi',
            'nominal_tarif' => 60000,
            'urutan' => 2,
        ]);

        $this->penggajian = PenggajianTutor::create([
            'sk_penggajian_tutor_id' => $this->sk->id,
            'tutor_id' => $this->tutor->id,
            'periode_bulan' => 10,
            'periode_tahun' => 2026,
            'status' => 'draf',
        ]);
    }

    public function test_import_presensi_json_stores_durasi_menit_and_calculates_total_hours(): void
    {
        $payload = [
            'sumber' => 'presensi-pikat-v2',
            'tutor' => ['id' => $this->tutor->id, 'nama' => $this->tutor->nama],
            'data' => [
                [
                    'tanggal' => '2026-10-10',
                    'jenis' => 'komunitas',
                    'durasi_menit' => 120,
                    'is_abk' => false,
                    'jumlah_rombel' => 1,
                    'nominal_honor' => 75000,
                    'keterangan' => 'Sesi Tatap Muka Matematika',
                ],
                [
                    'tanggal' => '2026-10-12',
                    'jenis' => 'dl',
                    'durasi_menit' => 90,
                    'is_abk' => false,
                    'jumlah_rombel' => 1,
                    'nominal_honor' => 60000,
                    'keterangan' => 'Sesi Online Bahasa Inggris',
                ],
            ],
        ];

        $jsonFile = UploadedFile::fake()->createWithContent(
            'SIMPIKAT_Presensi_Ahmad_2026_10.json',
            json_encode($payload)
        );

        $response = $this->actingAs($this->admin)->post(
            route('admin.penggajian.import_presensi', $this->penggajian->id),
            ['file_presensi' => $jsonFile]
        );

        $response->assertSessionHas('success');
        $this->penggajian->refresh();

        $this->assertCount(2, $this->penggajian->details);
        $detail1 = $this->penggajian->details->firstWhere('durasi_menit', 120);
        $detail2 = $this->penggajian->details->firstWhere('durasi_menit', 90);

        $this->assertNotNull($detail1);
        $this->assertNotNull($detail2);
        $this->assertEquals(120, $detail1->durasi_menit);
        $this->assertEquals(90, $detail2->durasi_menit);

        // 120 + 90 = 210 menit = 3.5 Jam
        $this->assertEquals(210, $this->penggajian->total_menit_mengajar);
        $this->assertEquals(135000, $this->penggajian->total_honor_tutorial);

        // Tampilan detail halaman admin harus menampilkan "120 Menit" dan "90 Menit" (bukan "0 Menit")
        $viewResponse = $this->actingAs($this->admin)->get(
            route('admin.penggajian.detail', $this->penggajian->id)
        );
        $viewResponse->assertOk();
        $viewResponse->assertSee('120 Menit');
        $viewResponse->assertSee('90 Menit');
        $viewResponse->assertSee('3.5 Jam');
    }

    public function test_import_presensi_csv_stores_durasi_menit_accurately(): void
    {
        $csvContent = "tanggal,jenis,durasi_menit,is_abk,jumlah_rombel,keterangan,nominal_honor,kategori_nama\n"
            ."2026-10-15,komunitas,120,0,1,Budi Santoso,75000,Tatap Muka Reguler\n";

        $csvFile = UploadedFile::fake()->createWithContent(
            'SIMPIKAT_Presensi_Ahmad_2026_10.csv',
            $csvContent
        );

        $response = $this->actingAs($this->admin)->post(
            route('admin.penggajian.import_presensi', $this->penggajian->id),
            ['file_presensi' => $csvFile]
        );

        $response->assertSessionHas('success');
        $this->penggajian->refresh();

        $detail = $this->penggajian->details->first();
        $this->assertNotNull($detail);
        $this->assertEquals(120, $detail->durasi_menit);
        $this->assertEquals(120, $this->penggajian->total_menit_mengajar);

        $viewResponse = $this->actingAs($this->admin)->get(
            route('admin.penggajian.detail', $this->penggajian->id)
        );
        $viewResponse->assertOk();
        $viewResponse->assertSee('120 Menit');
        $viewResponse->assertSee('2 Jam');
    }
}

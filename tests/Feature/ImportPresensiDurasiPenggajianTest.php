<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\KeuanganTransaksiKas;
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

    public function test_import_presensi_with_rapat_and_lembur_assigns_to_honor_tambahan(): void
    {
        SkPenggajianItem::create([
            'sk_penggajian_tutor_id' => $this->sk->id,
            'kode_item' => 'RAPAT_KOORDINASI',
            'kategori' => 'kegiatan',
            'nama_layanan' => 'Kehadiran Rapat Koordinasi Lembaga',
            'durasi_menit' => 120,
            'satuan' => 'pertemuan',
            'nominal_tarif' => 50000,
            'urutan' => 15,
        ]);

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
                    'tanggal' => '2026-10-20',
                    'jenis' => 'rapat',
                    'durasi_menit' => 120,
                    'is_abk' => false,
                    'jumlah_rombel' => 1,
                    'nominal_honor' => 50000,
                    'kategori_nama' => 'Rapat Guru & Evaluasi Bulanan',
                    'keterangan' => 'Rapat Koordinasi Evaluasi Belajar',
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
        $kbmDetail = $this->penggajian->details->firstWhere('jenis_kegiatan', 'tutorial');
        $rapatDetail = $this->penggajian->details->firstWhere('jenis_kegiatan', 'rapat');

        $this->assertNotNull($kbmDetail);
        $this->assertNotNull($rapatDetail);
        $this->assertEquals(75000, $kbmDetail->subtotal);
        $this->assertEquals(50000, $rapatDetail->subtotal);

        // KBM masuk ke total_honor_tutorial, Rapat masuk ke total_honor_tambahan
        $this->assertEquals(75000, $this->penggajian->total_honor_tutorial);
        $this->assertEquals(50000, $this->penggajian->total_honor_tambahan);
        $this->assertEquals(125000, $this->penggajian->grand_total_diterima);
    }

    public function test_import_kas_pegawai_presensi_creates_transaksi_kas_keluar(): void
    {
        $payloadPegawai = [
            'sumber' => 'presensi-pikat-v2',
            'jenis_pengeluaran' => 'honor_pegawai',
            'periode' => [
                'bulan' => 10,
                'tahun' => 2026,
                'label' => 'Oktober 2026',
            ],
            'ringkasan' => [
                'total_pegawai' => 2,
                'total_hari_hadir' => 40,
                'total_honor_kehadiran' => 1000000,
                'total_sesi_lembur' => 2,
                'total_honor_lembur' => 100000,
                'grand_total' => 1100000,
                'formatted_grand_total' => 'Rp 1.100.000',
            ],
            'data' => [
                [
                    'user_id' => 1,
                    'nama' => 'Admin Sekolah',
                    'role' => 'admin',
                    'hari_hadir' => 20,
                    'tarif_harian' => 25000,
                    'subtotal_kehadiran' => 500000,
                    'sesi_lembur' => 1,
                    'subtotal_lembur' => 50000,
                    'total_honor' => 550000,
                ],
                [
                    'user_id' => 2,
                    'nama' => 'Kepala Sekolah',
                    'role' => 'kepala_sekolah',
                    'hari_hadir' => 20,
                    'tarif_harian' => 25000,
                    'subtotal_kehadiran' => 500000,
                    'sesi_lembur' => 1,
                    'subtotal_lembur' => 50000,
                    'total_honor' => 550000,
                ],
            ],
        ];

        $jsonFile = UploadedFile::fake()->createWithContent(
            'SIMPIKAT_Kas_Pegawai_2026_10.json',
            json_encode($payloadPegawai)
        );

        $response = $this->actingAs($this->admin)->post(
            route('admin.keuangan.kas_pegawai_presensi.import'),
            [
                'file_rekap_pegawai' => $jsonFile,
                'tanggal_pembukuan' => '2026-10-31',
            ]
        );

        $response->assertRedirect(route('admin.keuangan.index', ['tab' => 'kas_harian']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('keuangan_transaksi_kas', [
            'jenis' => 'keluar',
            'nominal' => 1100000,
            'label_kategori' => 'Gaji Staf Tata Usaha & Karyawan',
        ]);

        // H-05: Impor ulang untuk periode yang sama harus ditolak (anti duplikasi kas)
        $duplicateFile = UploadedFile::fake()->createWithContent(
            'SIMPIKAT_Kas_Pegawai_2026_10.json',
            json_encode($payloadPegawai)
        );
        $dupResponse = $this->actingAs($this->admin)->post(
            route('admin.keuangan.kas_pegawai_presensi.import'),
            [
                'file_rekap_pegawai' => $duplicateFile,
                'tanggal_pembukuan' => '2026-10-31',
            ]
        );
        $dupResponse->assertSessionHas('error');
        $this->assertEquals(1, KeuanganTransaksiKas::where('jenis', 'keluar')->where('nominal', 1100000)->count());
    }

    public function test_import_presensi_rejects_mismatched_period_and_wrong_tutor(): void
    {
        // Periode tidak cocok (file bulan 11, draf bulan 10)
        $wrongPeriod = [
            'sumber' => 'presensi-pikat-v2',
            'tutor' => ['id' => $this->tutor->id, 'nama' => $this->tutor->nama, 'email' => $this->tutor->email],
            'periode' => ['bulan' => 11, 'tahun' => 2026],
            'data' => [
                ['tanggal' => '2026-11-10', 'jenis' => 'komunitas', 'durasi_menit' => 120, 'nominal_honor' => 75000],
            ],
        ];
        $file1 = UploadedFile::fake()->createWithContent('wrong_period.json', json_encode($wrongPeriod));
        $this->actingAs($this->admin)
            ->post(route('admin.penggajian.import_presensi', $this->penggajian->id), ['file_presensi' => $file1])
            ->assertSessionHas('error');

        // Email tutor tidak cocok
        $wrongTutor = [
            'sumber' => 'presensi-pikat-v2',
            'tutor' => ['id' => 999, 'nama' => 'Tutor Lain', 'email' => 'oranglain@example.com'],
            'periode' => ['bulan' => 10, 'tahun' => 2026],
            'data' => [
                ['tanggal' => '2026-10-10', 'jenis' => 'komunitas', 'durasi_menit' => 120, 'nominal_honor' => 75000],
            ],
        ];
        $file2 = UploadedFile::fake()->createWithContent('wrong_tutor.json', json_encode($wrongTutor));
        $this->actingAs($this->admin)
            ->post(route('admin.penggajian.import_presensi', $this->penggajian->id), ['file_presensi' => $file2])
            ->assertSessionHas('error');
    }
}

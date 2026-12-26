<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\BahanAjar;
use App\Models\DokumenMurid;
use App\Models\KurikulumProgram;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use App\Models\ProgramPendidikan;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AksesBerkasStoragePublikTest extends TestCase
{
    use RefreshDatabase;

    private const JPEG_MINIMAL = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00\xFF\xD9";

    private const PDF_MINIMAL = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF";

    private Pengguna $admin;

    private Pengguna $kepsek;

    private Pengguna $asesor;

    private Pengguna $tutorPembina;

    private Pengguna $tutorLain;

    private Pengguna $ortuPemilik;

    private Pengguna $ortuLain;

    private Pengguna $muridPemilikUser;

    private Pengguna $muridSekelasUser;

    private Pengguna $muridLainUser;

    private Murid $muridPemilik;

    private Murid $muridSekelas;

    private Murid $muridLain;

    private MataPelajaran $mapelPaketC;

    private MataPelajaran $mapelPaketA;

    private ProgramPendidikan $programC;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');

        foreach (['admin', 'kepala_sekolah', 'asesor', 'tutor', 'murid', 'orang_tua'] as $peran) {
            Role::firstOrCreate(['name' => $peran, 'guard_name' => 'web']);
        }

        $this->admin = $this->buatPengguna('Admin Utama', 'admin.uji', 'admin');
        $this->kepsek = $this->buatPengguna('Kepala Sekolah', 'kepsek.uji', 'kepala_sekolah');
        $this->asesor = $this->buatPengguna('Asesor BAN-PDM', 'asesor.uji', 'asesor');
        $this->tutorPembina = $this->buatPengguna('Tutor Pembina', 'tutor.pembina', 'tutor');
        $this->tutorLain = $this->buatPengguna('Tutor Lain', 'tutor.lain', 'tutor');
        $this->ortuPemilik = $this->buatPengguna('Orang Tua Pemilik', 'ortu.pemilik', 'orang_tua');
        $this->ortuLain = $this->buatPengguna('Orang Tua Lain', 'ortu.lain', 'orang_tua');
        $this->muridPemilikUser = $this->buatPengguna('Murid Pemilik', 'murid.pemilik', 'murid');
        $this->muridSekelasUser = $this->buatPengguna('Murid Sekelas', 'murid.sekelas', 'murid');
        $this->muridLainUser = $this->buatPengguna('Murid Beda Rombel', 'murid.lain', 'murid');

        $this->programC = ProgramPendidikan::create([
            'kode_program' => 'PAKET_C',
            'judul' => 'Paket C',
            'slug' => 'paket-c',
            'deskripsi_singkat' => 'Setara SMA',
            'deskripsi_lengkap' => 'Program kesetaraan Paket C.',
            'urutan' => 3,
            'is_aktif' => true,
        ]);

        $ta = TahunAjaran::create([
            'kode' => '2026/2027-GANJIL',
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'is_aktif' => true,
        ]);

        $rombelC = Rombel::create([
            'tahun_ajaran_id' => $ta->id,
            'nama_rombel' => 'Paket C Kelas 10 A',
            'program' => 'Paket C',
            'tingkat' => '10',
            'tutor_id' => $this->tutorPembina->id,
        ]);

        $rombelA = Rombel::create([
            'tahun_ajaran_id' => $ta->id,
            'nama_rombel' => 'Paket A Kelas 5 A',
            'program' => 'Paket A',
            'tingkat' => '5',
            'tutor_id' => $this->tutorLain->id,
        ]);

        $this->mapelPaketC = MataPelajaran::create([
            'kode_mapel' => 'BIN-C10',
            'nama_mapel' => 'Bahasa Indonesia Paket C',
            'program' => 'Paket C',
            'kkm' => 75,
        ]);

        $this->mapelPaketA = MataPelajaran::create([
            'kode_mapel' => 'MTK-A5',
            'nama_mapel' => 'Matematika Paket A',
            'program' => 'Paket A',
            'kkm' => 70,
        ]);

        DB::table('rombel_mata_pelajaran')->insert([
            [
                'rombel_id' => $rombelC->id,
                'mata_pelajaran_id' => $this->mapelPaketC->id,
                'tutor_id' => $this->tutorPembina->id,
            ],
            [
                'rombel_id' => $rombelA->id,
                'mata_pelajaran_id' => $this->mapelPaketA->id,
                'tutor_id' => $this->tutorLain->id,
            ],
        ]);

        $this->muridPemilik = $this->buatMurid(
            $this->muridPemilikUser,
            $this->ortuPemilik,
            $this->tutorPembina,
            'REG-2026-00001',
            '26070001',
            'Paket C',
            '10',
            'pasfoto/murid_pemilik.jpg'
        );

        $this->muridSekelas = $this->buatMurid(
            $this->muridSekelasUser,
            $this->ortuLain,
            $this->tutorPembina,
            'REG-2026-00002',
            '26070002',
            'Paket C',
            '10',
            'pasfoto/murid_sekelas.jpg'
        );

        $this->muridLain = $this->buatMurid(
            $this->muridLainUser,
            $this->ortuLain,
            $this->tutorLain,
            'REG-2026-00003',
            '26070003',
            'Paket A',
            '5',
            'pasfoto/murid_lain.jpg'
        );

        RaporAkademik::create([
            'murid_id' => $this->muridPemilik->id,
            'peserta_didik_id' => $this->muridPemilik->id,
            'tahun_ajaran_id' => $ta->id,
            'rombel_id' => $rombelC->id,
            'is_terbit' => false,
        ]);
        RaporAkademik::create([
            'murid_id' => $this->muridSekelas->id,
            'peserta_didik_id' => $this->muridSekelas->id,
            'tahun_ajaran_id' => $ta->id,
            'rombel_id' => $rombelC->id,
            'is_terbit' => false,
        ]);
        RaporAkademik::create([
            'murid_id' => $this->muridLain->id,
            'peserta_didik_id' => $this->muridLain->id,
            'tahun_ajaran_id' => $ta->id,
            'rombel_id' => $rombelA->id,
            'is_terbit' => false,
        ]);
    }

    private function buatPengguna(string $nama, string $username, string $peran): Pengguna
    {
        $user = Pengguna::create([
            'nama' => $nama,
            'nama_pengguna' => $username,
            'email' => $username.'@simpikat.test',
            'kata_sandi' => Hash::make('password123'),
            'peran' => $peran,
            'status' => 'aktif',
        ]);
        $user->assignRole($peran);

        return $user;
    }

    private function buatMurid(
        Pengguna $user,
        Pengguna $wali,
        Pengguna $tutor,
        string $reg,
        string $nis,
        string $program,
        string $tingkat,
        string $pasfoto
    ): Murid {
        return Murid::create([
            'pengguna_id' => $user->id,
            'wali_id' => $wali->id,
            'tutor_id' => $tutor->id,
            'nomor_register' => $reg,
            'nomor_induk' => $nis,
            'nama_lengkap' => $user->nama,
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2009-05-05',
            'alamat_lengkap' => 'Jl. Buah Batu Bandung',
            'nomor_wa' => '081234567890',
            'program_pendidikan' => $program,
            'tingkat_kelas' => $tingkat,
            'status_murid' => 'aktif',
            'pasfoto_url' => $pasfoto,
        ]);
    }

    public function test_aset_portal_publik_dan_kurikulum_publik_dapat_diakses_tamu(): void
    {
        Storage::disk('public')->put('pengaturan/banner_uji.jpg', self::JPEG_MINIMAL);
        Storage::disk('public')->put('galeri/kegiatan_uji.jpg', self::JPEG_MINIMAL);
        Storage::disk('public')->put('avatar/profil_uji.jpg', self::JPEG_MINIMAL);

        $kurikulumPath = 'akreditasi/kurikulum/kurikulum_paket_c.pdf';
        Storage::disk('local')->put($kurikulumPath, self::PDF_MINIMAL);
        KurikulumProgram::create([
            'program_pendidikan_id' => $this->programC->id,
            'nama_kurikulum' => 'Kurikulum Merdeka Paket C',
            'dokumen_url' => $kurikulumPath,
            'is_aktif' => true,
        ]);

        $this->get('/storage/pengaturan/banner_uji.jpg')->assertOk();
        $this->get('/storage/galeri/kegiatan_uji.jpg')->assertOk();
        $this->get('/storage/avatar/profil_uji.jpg')->assertOk();
        $this->get('/storage/'.$kurikulumPath)->assertOk();
    }

    public function test_otorisasi_bukti_tagihan_lintas_6_peran_dan_anti_idor(): void
    {
        $path = 'bukti_tagihan/bukti_bayar_TAG-202612-0008_uji.jpg';
        Storage::disk('local')->put($path, self::JPEG_MINIMAL);

        $tagihan = TagihanPembayaran::create([
            'nomor_tagihan' => 'TAG-202612-0008',
            'murid_id' => $this->muridPemilik->id,
            'peserta_didik_id' => $this->muridPemilik->id,
            'judul_tagihan' => 'SPP Desember 2026',
            'nominal_tagihan' => 500000,
            'total_terbayar' => 0,
            'sisa_tagihan' => 500000,
            'tanggal_tagihan' => '2026-12-01',
            'tanggal_jatuh_tempo' => '2026-12-10',
            'status' => 'menunggu_konfirmasi',
            'file_bukti_bayar' => $path,
        ]);

        TagihanRiwayatPembayaran::create([
            'nomor_transaksi_bayar' => 'BYR-202612-0008',
            'tagihan_pembayaran_id' => $tagihan->id,
            'cicilan_ke' => 1,
            'nominal_bayar' => 500000,
            'tanggal_bayar' => '2026-12-05',
            'bank_pengirim' => 'Bank BNI',
            'file_bukti_bayar' => $path,
            'status' => 'menunggu_konfirmasi',
            'created_by' => $this->ortuPemilik->id,
        ]);

        // Tamu wajib ditolak 403
        $this->get('/storage/'.$path)->assertForbidden();

        // Admin, Kepala Sekolah, dan Orang Tua pemilik sah mendapat 200 + private no-store
        $respAdmin = $this->actingAs($this->admin)->get('/storage/'.$path);
        $respAdmin->assertOk();
        $this->assertStringContainsString('no-store', (string) $respAdmin->headers->get('Cache-Control'));

        $this->actingAs($this->kepsek)->get('/storage/'.$path)->assertOk();
        $this->actingAs($this->ortuPemilik)->get('/storage/'.$path)->assertOk();

        // Orang tua lain (anti-IDOR), Murid, Tutor, dan Asesor wajib ditolak 403
        $this->actingAs($this->ortuLain)->get('/storage/'.$path)->assertForbidden();
        $this->actingAs($this->muridPemilikUser)->get('/storage/'.$path)->assertForbidden();
        $this->actingAs($this->tutorPembina)->get('/storage/'.$path)->assertForbidden();
        $this->actingAs($this->asesor)->get('/storage/'.$path)->assertForbidden();
    }

    public function test_otorisasi_bukti_kas_dan_jurnal_keuangan_hanya_admin_dan_kepsek(): void
    {
        $pathKas = 'bukti_kas/kuitansi_operasional.jpg';
        $pathJurnal = 'keuangan/bukti_transaksi/nota_jurnal.pdf';
        Storage::disk('local')->put($pathKas, self::JPEG_MINIMAL);
        Storage::disk('local')->put($pathJurnal, self::PDF_MINIMAL);

        foreach ([$pathKas, $pathJurnal] as $path) {
            $this->get('/storage/'.$path)->assertForbidden();
            $this->actingAs($this->admin)->get('/storage/'.$path)->assertOk();
            $this->actingAs($this->kepsek)->get('/storage/'.$path)->assertOk();
            $this->actingAs($this->asesor)->get('/storage/'.$path)->assertForbidden();
            $this->actingAs($this->tutorPembina)->get('/storage/'.$path)->assertForbidden();
            $this->actingAs($this->muridPemilikUser)->get('/storage/'.$path)->assertForbidden();
            $this->actingAs($this->ortuPemilik)->get('/storage/'.$path)->assertForbidden();
        }
    }

    public function test_otorisasi_bosp_dan_akreditasi_hanya_admin_kepsek_dan_asesor(): void
    {
        $pathBosp = 'bosp/lampiran/2026/rkas/lpj_bosp_uji.pdf';
        $pathAkreditasi = 'akreditasi/dokumen/bukti_butir_12.pdf';
        Storage::disk('local')->put($pathBosp, self::PDF_MINIMAL);
        Storage::disk('local')->put($pathAkreditasi, self::PDF_MINIMAL);

        foreach ([$pathBosp, $pathAkreditasi] as $path) {
            $this->get('/storage/'.$path)->assertForbidden();
            $this->actingAs($this->admin)->get('/storage/'.$path)->assertOk();
            $this->actingAs($this->kepsek)->get('/storage/'.$path)->assertOk();
            $this->actingAs($this->asesor)->get('/storage/'.$path)->assertOk();
            $this->actingAs($this->tutorPembina)->get('/storage/'.$path)->assertForbidden();
            $this->actingAs($this->muridPemilikUser)->get('/storage/'.$path)->assertForbidden();
            $this->actingAs($this->ortuPemilik)->get('/storage/'.$path)->assertForbidden();
        }
    }

    public function test_otorisasi_bahan_ajar_dan_modul_ajar_sesuai_hak_mapel_dan_status_penangguhan(): void
    {
        $pathModulC = 'modul_ajar/modul_paket_c.pdf';
        $pathBahanA = 'bahan_ajar/modul_paket_a.pdf';
        Storage::disk('local')->put($pathModulC, self::PDF_MINIMAL);
        Storage::disk('local')->put($pathBahanA, self::PDF_MINIMAL);

        BahanAjar::create([
            'mata_pelajaran_id' => $this->mapelPaketC->id,
            'judul' => 'Modul Bahasa Indonesia Paket C',
            'jenis' => 'modul',
            'dokumen_url' => '/storage/'.$pathModulC,
        ]);
        BahanAjar::create([
            'mata_pelajaran_id' => $this->mapelPaketA->id,
            'judul' => 'Modul Matematika Paket A',
            'jenis' => 'modul',
            'dokumen_url' => $pathBahanA,
        ]);

        // Tamu & Orang Tua ditolak
        $this->get('/storage/'.$pathModulC)->assertForbidden();
        $this->actingAs($this->ortuPemilik)->get('/storage/'.$pathModulC)->assertForbidden();

        // Admin, Kepala Sekolah, Asesor, dan Tutor diizinkan
        $this->actingAs($this->admin)->get('/storage/'.$pathModulC)->assertOk();
        $this->actingAs($this->kepsek)->get('/storage/'.$pathModulC)->assertOk();
        $this->actingAs($this->asesor)->get('/storage/'.$pathModulC)->assertOk();
        $this->actingAs($this->tutorPembina)->get('/storage/'.$pathModulC)->assertOk();

        // Murid Paket C boleh akses modul Paket C, tetapi ditolak akses modul Paket A
        $this->actingAs($this->muridPemilikUser)->get('/storage/'.$pathModulC)->assertOk();
        $this->actingAs($this->muridPemilikUser)->get('/storage/'.$pathBahanA)->assertForbidden();

        // Murid ditangguhkan akibat tunggakan 1 semester wajib ditolak akses bahan ajar
        $this->muridPemilik->update(['is_ditangguhkan_tagihan' => true]);
        $this->actingAs($this->muridPemilikUser)->get('/storage/'.$pathModulC)->assertForbidden();
    }

    public function test_otorisasi_pasfoto_dan_dokumen_kesiswaan_anti_idor_lintas_peran(): void
    {
        $pasfotoPemilik = 'pasfoto/murid_pemilik.jpg';
        $dokKesiswaan = 'dokumen_pmb/kk_murid_pemilik.pdf';
        $dokPmbSendiri = 'dokumen_pmb/akta_pendaftar_ortu.pdf';
        Storage::disk('local')->put($pasfotoPemilik, self::JPEG_MINIMAL);
        Storage::disk('local')->put($dokKesiswaan, self::PDF_MINIMAL);
        Storage::disk('local')->put($dokPmbSendiri, self::PDF_MINIMAL);

        DokumenMurid::create([
            'murid_id' => $this->muridPemilik->id,
            'jenis_dokumen' => 'kk',
            'nama_berkas' => 'KK Murid.pdf',
            'path_berkas' => $dokKesiswaan,
            'format_berkas' => 'pdf',
        ]);

        $pmbOrtu = PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-202612-0001',
            'nama_lengkap' => 'Calon Anak Ortu',
            'nomor_wa' => '081234567899',
            'kategori_pendaftar' => 'orang_tua',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Bandung',
            'domisili_saat_ini' => 'Bandung',
            'tanggal_lahir' => '2010-01-01',
            'status' => 'baru',
            'pengguna_id' => $this->ortuPemilik->id,
        ]);

        DokumenMurid::create([
            'pendaftaran_pmb_id' => $pmbOrtu->id,
            'jenis_dokumen' => 'akta',
            'nama_berkas' => 'Akta Calon.pdf',
            'path_berkas' => $dokPmbSendiri,
            'format_berkas' => 'pdf',
        ]);

        // 1. Pasfoto: Tamu wajib ditolak 403 sebelum login
        $this->get('/storage/'.$pasfotoPemilik)->assertForbidden();

        // Pasfoto: Admin, Kepsek, Murid sendiri, Teman 1 rombel, Ortu pemilik, Tutor pembina = 200
        $this->actingAs($this->admin)->get('/storage/'.$pasfotoPemilik)->assertOk();
        $this->actingAs($this->kepsek)->get('/storage/'.$pasfotoPemilik)->assertOk();
        $this->actingAs($this->muridPemilikUser)->get('/storage/'.$pasfotoPemilik)->assertOk();
        $this->actingAs($this->muridSekelasUser)->get('/storage/'.$pasfotoPemilik)->assertOk();
        $this->actingAs($this->ortuPemilik)->get('/storage/'.$pasfotoPemilik)->assertOk();
        $this->actingAs($this->tutorPembina)->get('/storage/'.$pasfotoPemilik)->assertOk();

        // Pasfoto: Asesor, Murid rombel lain, Ortu lain, Tutor lain = 403
        $this->actingAs($this->asesor)->get('/storage/'.$pasfotoPemilik)->assertForbidden();
        $this->actingAs($this->muridLainUser)->get('/storage/'.$pasfotoPemilik)->assertForbidden();
        $this->actingAs($this->ortuLain)->get('/storage/'.$pasfotoPemilik)->assertForbidden();
        $this->actingAs($this->tutorLain)->get('/storage/'.$pasfotoPemilik)->assertForbidden();

        // 2. Dokumen kesiswaan (KK): Tamu wajib 403
        auth()->logout();
        $this->get('/storage/'.$dokKesiswaan)->assertForbidden();

        // Dokumen kesiswaan (KK): Admin, Kepsek, Murid sendiri, Ortu pemilik, Tutor pembina = 200
        $this->actingAs($this->admin)->get('/storage/'.$dokKesiswaan)->assertOk();
        $this->actingAs($this->kepsek)->get('/storage/'.$dokKesiswaan)->assertOk();
        $this->actingAs($this->muridPemilikUser)->get('/storage/'.$dokKesiswaan)->assertOk();
        $this->actingAs($this->ortuPemilik)->get('/storage/'.$dokKesiswaan)->assertOk();
        $this->actingAs($this->tutorPembina)->get('/storage/'.$dokKesiswaan)->assertOk();

        // Dokumen kesiswaan (KK): Asesor, Teman sekelas, Murid lain, Ortu lain, Tutor lain = 403
        $this->actingAs($this->asesor)->get('/storage/'.$dokKesiswaan)->assertForbidden();
        $this->actingAs($this->muridSekelasUser)->get('/storage/'.$dokKesiswaan)->assertForbidden();
        $this->actingAs($this->muridLainUser)->get('/storage/'.$dokKesiswaan)->assertForbidden();
        $this->actingAs($this->ortuLain)->get('/storage/'.$dokKesiswaan)->assertForbidden();
        $this->actingAs($this->tutorLain)->get('/storage/'.$dokKesiswaan)->assertForbidden();

        // 3. Dokumen PMB belum diterima: Tamu = 403, Pemilik PMB = 200, Ortu lain = 403
        auth()->logout();
        $this->get('/storage/'.$dokPmbSendiri)->assertForbidden();
        $this->actingAs($this->ortuPemilik)->get('/storage/'.$dokPmbSendiri)->assertOk();
        $this->actingAs($this->ortuLain)->get('/storage/'.$dokPmbSendiri)->assertForbidden();
    }

    public function test_berkas_impor_kredensial_tidak_pernah_bisa_diakses_via_storage_url(): void
    {
        $pathKredensial = 'impor_buku_induk/kredensial_rahasia.xlsx';
        Storage::disk('local')->put($pathKredensial, 'PK-EXCEL-DATA');

        $this->get('/storage/'.$pathKredensial)->assertForbidden();
        $this->actingAs($this->admin)->get('/storage/'.$pathKredensial)->assertForbidden();
        $this->actingAs($this->kepsek)->get('/storage/'.$pathKredensial)->assertForbidden();
    }

    public function test_url_storage_menolak_path_traversal_dan_berkas_tersembunyi(): void
    {
        $this->get('/storage/.gitignore')->assertNotFound();
        $this->get('/storage/../.env')->assertNotFound();
        $this->get('/storage/bukti_tagihan/../../.env')->assertNotFound();
        $this->get('/storage/bukti_tagihan/berkas_tidak_ditemukan_12345.jpg')->assertForbidden();
        $this->actingAs($this->admin)->get('/storage/bukti_tagihan/berkas_tidak_ditemukan_12345.jpg')->assertNotFound();
    }

    public function test_public_storage_terhubung_ke_storage_app_public(): void
    {
        $publicStorage = public_path('storage');
        $targetResmi = realpath(storage_path('app/public'));

        $this->assertNotFalse($targetResmi);
        $this->assertTrue(
            is_link($publicStorage) || readlink($publicStorage) !== false,
            'Direktori public/storage harus berupa symbolic link/junction ke storage/app/public agar aset portal publik selalu sinkron.'
        );
        $this->assertSame($targetResmi, realpath($publicStorage));
    }
}

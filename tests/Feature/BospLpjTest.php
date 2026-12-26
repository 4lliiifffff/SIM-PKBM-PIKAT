<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\BospBundelTahunan;
use App\Models\BospKategori;
use App\Models\BospLampiranPdf;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BospLpjTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;

    protected Pengguna $tutor;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama' => 'Bendahara BOSP',
            'nama_pengguna' => 'bendahara_bosp',
            'email' => 'bendahara@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->tutor = Pengguna::create([
            'nama' => 'Tutor Budi',
            'nama_pengguna' => 'tutor_budi',
            'email' => 'tutor@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');
    }

    public function test_halaman_manajemen_bosp_dapat_diakses_oleh_admin(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.bosp.index'));
        $response->assertStatus(200);
        $response->assertSee('Kearsipan & Penggabung Bundel LPJ', false);
    }

    public function test_non_admin_tidak_dapat_mengakses_modul_bosp(): void
    {
        $response = $this->actingAs($this->tutor)->get(route('admin.bosp.index'));
        $response->assertStatus(403);
    }

    public function test_admin_dapat_mengunggah_lampiran_pdf(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $response = $this->actingAs($this->admin)->post(route('admin.bosp.lampiran.simpan'), [
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'sk_tim',
            'judul_dokumen' => 'SK Tim Pelaksana BOSP 2026',
            'nomor_surat_berkas' => '421.9/012/PKBM/2026',
            'tanggal_berkas' => '2026-01-15',
            'berkas_pdf' => UploadedFile::fake()->create('sk_tim.pdf', 500, 'application/pdf'),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('bosp_lampiran_pdf', [
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'sk_tim',
            'judul_dokumen' => 'SK Tim Pelaksana BOSP 2026',
            'urutan' => 1,
        ]);
    }

    public function test_admin_dapat_mengunggah_lampiran_kategori_kustom(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $response = $this->actingAs($this->admin)->post(route('admin.bosp.lampiran.simpan'), [
            'tahun_anggaran' => 2026,
            'tahap' => 'tahap_1',
            'kategori_lampiran' => 'kustom_baru',
            'kategori_kustom' => 'Rekonsiliasi Bank Tahap 1',
            'judul_dokumen' => 'Berita Acara Rekonsiliasi Bank Tahap 1',
            'urutan' => 10,
            'berkas_pdf' => UploadedFile::fake()->create('rekonsiliasi.pdf', 300, 'application/pdf'),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('bosp_lampiran_pdf', [
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'rekonsiliasi_bank_tahap_1',
            'judul_dokumen' => 'Berita Acara Rekonsiliasi Bank Tahap 1',
        ]);
    }

    public function test_upload_dengan_urutan_sama_otomatis_menggeser_dan_mencegah_duplikat(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        // Unggah Dokumen A pada urutan 1
        $this->actingAs($this->admin)->post(route('admin.bosp.lampiran.simpan'), [
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'sk_tim',
            'judul_dokumen' => 'Dokumen A',
            'urutan' => 1,
            'berkas_pdf' => UploadedFile::fake()->create('doc_a.pdf', 100, 'application/pdf'),
        ]);

        // Unggah Dokumen B juga pada urutan 1 (harus menyisip di 1, dan Dokumen A bergeser ke 2)
        $this->actingAs($this->admin)->post(route('admin.bosp.lampiran.simpan'), [
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'sptjm',
            'judul_dokumen' => 'Dokumen B',
            'urutan' => 1,
            'berkas_pdf' => UploadedFile::fake()->create('doc_b.pdf', 100, 'application/pdf'),
        ]);

        $docA = BospLampiranPdf::where('judul_dokumen', 'Dokumen A')->first();
        $docB = BospLampiranPdf::where('judul_dokumen', 'Dokumen B')->first();

        $this->assertEquals(1, $docB->urutan);
        $this->assertEquals(2, $docA->urutan);

        // Pastikan tidak ada urutan yang sama dan sekuensial 1..N
        $semuaUrutan = BospLampiranPdf::where('tahun_anggaran', 2026)->where('tahap', 'tahunan')->orderBy('urutan')->pluck('urutan')->toArray();
        $this->assertEquals([1, 2], $semuaUrutan);
    }

    public function test_admin_dapat_memperbarui_metadata_lampiran(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $lampiran = BospLampiranPdf::create([
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'sk_tim',
            'judul_dokumen' => 'SK Tim Judul Lama',
            'urutan' => 1,
            'file_pdf_path' => 'bosp/lampiran/sample.pdf',
            'diunggah_oleh' => $this->admin->id,
            'jumlah_halaman' => 2,
            'ukuran_file_byte' => 1024,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.bosp.lampiran.update', $lampiran), [
            'kategori_lampiran' => 'sk_tim',
            'judul_dokumen' => 'SK Tim Revisi Terbaru 2026',
            'nomor_surat_berkas' => 'SK/REV/2026',
            'tanggal_berkas' => '2026-02-01',
            'urutan' => 1,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $lampiran->refresh();
        $this->assertEquals('SK Tim Revisi Terbaru 2026', $lampiran->judul_dokumen);
        $this->assertEquals('SK/REV/2026', $lampiran->nomor_surat_berkas);
        $this->assertEquals(1, $lampiran->urutan);
    }

    public function test_admin_dapat_mengubah_urutan_lampiran(): void
    {
        $lampiran1 = BospLampiranPdf::create([
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'sk_tim',
            'judul_dokumen' => 'Dokumen 1',
            'urutan' => 1,
            'file_pdf_path' => 'bosp/lampiran/doc1.pdf',
            'diunggah_oleh' => $this->admin->id,
            'jumlah_halaman' => 1,
            'ukuran_file_byte' => 500,
        ]);

        $lampiran2 = BospLampiranPdf::create([
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'rkas',
            'judul_dokumen' => 'Dokumen 2',
            'urutan' => 2,
            'file_pdf_path' => 'bosp/lampiran/doc2.pdf',
            'diunggah_oleh' => $this->admin->id,
            'jumlah_halaman' => 1,
            'ukuran_file_byte' => 500,
        ]);

        // Geser Dokumen 1 ke bawah (turun)
        $response = $this->actingAs($this->admin)->post(route('admin.bosp.lampiran.urutan', $lampiran1), [
            'arah' => 'turun',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $lampiran1->refresh();
        $lampiran2->refresh();

        $this->assertEquals(2, $lampiran1->urutan);
        $this->assertEquals(1, $lampiran2->urutan);
    }

    public function test_admin_dapat_menghapus_lampiran_pdf(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $lampiran = BospLampiranPdf::create([
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'sptjm',
            'judul_dokumen' => 'SPTJM BOSP 2026',
            'urutan' => 1,
            'file_pdf_path' => 'bosp/lampiran/dummy.pdf',
            'diunggah_oleh' => $this->admin->id,
            'jumlah_halaman' => 1,
            'ukuran_file_byte' => 1024,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.bosp.lampiran.hapus', $lampiran));
        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $this->assertDatabaseMissing('bosp_lampiran_pdf', ['id' => $lampiran->id]);
    }

    public function test_admin_dapat_mengunduh_zip_lampiran_bosp(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $filePath = 'bosp/lampiran/sample.pdf';
        Storage::disk('public')->put($filePath, '%PDF-1.4 sample content');

        BospLampiranPdf::create([
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'rkas',
            'judul_dokumen' => 'RKAS BOSP 2026',
            'urutan' => 1,
            'file_pdf_path' => $filePath,
            'diunggah_oleh' => $this->admin->id,
            'jumlah_halaman' => 1,
            'ukuran_file_byte' => 1024,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.bosp.download_zip', [
            'tahun' => 2026,
            'tahap' => 'tahunan',
        ]));

        $response->assertStatus(200);
        $this->assertTrue(str_contains((string) $response->headers->get('content-type'), 'zip'));
    }

    public function test_admin_dapat_memindai_dan_mengonversi_scan_gambar_menjadi_pdf_bosp(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $img = imagecreatetruecolor(100, 100);
        $white = imagecolorallocate($img, 255, 255, 255);
        imagefill($img, 0, 0, $white);
        ob_start();
        imagejpeg($img);
        $rawJpeg = ob_get_clean();
        imagedestroy($img);
        $base64Image = 'data:image/jpeg;base64,'.base64_encode($rawJpeg);

        $response = $this->actingAs($this->admin)->post(route('admin.bosp.lampiran.scan'), [
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'kuitansi',
            'judul_dokumen' => 'Kuitansi Belanja ATK Hasil Scan',
            'daftar_gambar' => [$base64Image, $base64Image],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('bosp_lampiran_pdf', [
            'tahun_anggaran' => 2026,
            'tahap' => 'tahunan',
            'kategori_lampiran' => 'kuitansi',
            'judul_dokumen' => 'Kuitansi Belanja ATK Hasil Scan',
            'jumlah_halaman' => 2,
        ]);
    }

    public function test_admin_dapat_menambah_kategori_lampiran_bosp(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.bosp.kategori.simpan'), [
            'label' => '9. Berita Acara Rekonsiliasi Kas',
            'kode' => 'rekonsiliasi_kas',
            'deskripsi' => 'Dokumen berita acara hasil rekonsiliasi kas bank.',
            'wajib' => 1,
            'urutan' => 9,
            'icon' => 'receipt',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('bosp_kategori', [
            'kode' => 'rekonsiliasi_kas',
            'label' => '9. Berita Acara Rekonsiliasi Kas',
            'wajib' => 1,
            'urutan' => 9,
        ]);
    }

    public function test_admin_dapat_memperbarui_kategori_lampiran_bosp(): void
    {
        $kategori = BospKategori::create([
            'kode' => 'surat_hibah',
            'label' => 'Surat Hibah Lama',
            'deskripsi' => 'Deskripsi lama',
            'wajib' => false,
            'urutan' => 10,
            'icon' => 'folder',
            'is_bawaan' => false,
            'is_aktif' => true,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.bosp.kategori.update', $kategori), [
            'label' => 'Surat Hibah & Bantuan Sarpras',
            'deskripsi' => 'Bukti hibah sarpras penunjang.',
            'wajib' => 1,
            'urutan' => 11,
            'icon' => 'document',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $kategori->refresh();
        $this->assertEquals('Surat Hibah & Bantuan Sarpras', $kategori->label);
        $this->assertTrue($kategori->wajib);
        $this->assertEquals(11, $kategori->urutan);
    }

    public function test_admin_dapat_menghapus_kategori_kustom_bosp(): void
    {
        $kategori = BospKategori::create([
            'kode' => 'kategori_sementara',
            'label' => 'Kategori Sementara',
            'deskripsi' => 'Testing hapus',
            'wajib' => false,
            'urutan' => 99,
            'icon' => 'folder',
            'is_bawaan' => false,
            'is_aktif' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.bosp.kategori.hapus', $kategori));
        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $this->assertDatabaseMissing('bosp_kategori', ['id' => $kategori->id]);
    }

    public function test_admin_dapat_menggabungkan_bundel_lpj_dengan_cover_dinamis(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        // Buat dummy PDF
        $fpdf = new Fpdi;
        $fpdf->AddPage();
        $fpdf->SetFont('Helvetica', '', 12);
        $fpdf->Cell(0, 10, 'Isi Dokumen Uji Coba BOSP', 0, 1);
        $pdfContent = $fpdf->Output('S');

        $filePath = 'bosp/lampiran/2026/sk_tim/sk_dummy.pdf';
        Storage::disk('public')->put($filePath, $pdfContent);

        BospLampiranPdf::create([
            'tahun_anggaran' => 2026,
            'tahap' => 'tahap_1',
            'kategori_lampiran' => 'sk_tim',
            'judul_dokumen' => 'SK Tim Manajemen BOSP 2026',
            'urutan' => 1,
            'file_pdf_path' => $filePath,
            'diunggah_oleh' => $this->admin->id,
            'jumlah_halaman' => 1,
            'ukuran_file_byte' => strlen($pdfContent),
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.bosp.gabungkan_pdf', [
            'tahun' => 2026,
        ]), [
            'judul_cover' => 'BUNDEL SPJ RESMI TAHUNAN',
            'subjudul_cover' => 'BOP KESETARAAN PAKET A B C',
            'nomor_sptjm' => 'SPTJM-LPJ/2026/CUSTOM-001',
            'nama_kepala' => 'Drs. H. Ahmad Sudrajat, M.Pd.',
            'tempat_tanggal_pengesahan' => 'Bekasi, 30 Juni 2026',
            'catatan_kaki_cover' => 'Dokumen Disahkan untuk Audit BPK & BAN-PDM',
            'tampilkan_daftar_isi' => 1,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $bundel = BospBundelTahunan::where('tahun_anggaran', 2026)->first();
        $this->assertNotNull($bundel);
        $this->assertEquals('tahunan', $bundel->tahap);
        $this->assertEquals('BUNDEL SPJ RESMI TAHUNAN', $bundel->metadata_cover['judul_cover']);
        $this->assertEquals('SPTJM-LPJ/2026/CUSTOM-001', $bundel->metadata_cover['nomor_sptjm']);
        $this->assertEquals('Bekasi, 30 Juni 2026', $bundel->metadata_cover['tempat_tanggal_pengesahan']);
    }
}

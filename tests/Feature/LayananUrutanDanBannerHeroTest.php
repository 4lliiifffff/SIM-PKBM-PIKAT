<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\GaleriMedia;
use App\Models\MataPelajaran;
use App\Services\LayananUrutan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayananUrutanDanBannerHeroTest extends TestCase
{
    use RefreshDatabase;

    public function test_otomatisasi_urutan_berikutnya_dimulai_dari_satu_dan_bertambah_otomatis(): void
    {
        $this->assertSame(1, LayananUrutan::urutanBerikutnya(GaleriMedia::class, ['tipe' => 'hero_slide']));

        $urutan1 = LayananUrutan::siapkanUrutanSimpan(GaleriMedia::class, null, ['tipe' => 'hero_slide']);
        GaleriMedia::create([
            'judul' => 'Banner Pertama',
            'tipe' => 'hero_slide',
            'gambar_url' => '/storage/galeri/b1.webp',
            'urutan' => $urutan1,
            'is_aktif' => true,
        ]);

        $this->assertSame(1, $urutan1);
        $this->assertSame(2, LayananUrutan::urutanBerikutnya(GaleriMedia::class, ['tipe' => 'hero_slide']));

        $urutan2 = LayananUrutan::siapkanUrutanSimpan(GaleriMedia::class, null, ['tipe' => 'hero_slide']);
        GaleriMedia::create([
            'judul' => 'Banner Kedua',
            'tipe' => 'hero_slide',
            'gambar_url' => '/storage/galeri/b2.webp',
            'urutan' => $urutan2,
            'is_aktif' => false,
        ]);

        $this->assertSame(2, $urutan2);
        $this->assertSame(
            [1, 2],
            GaleriMedia::where('tipe', 'hero_slide')->orderBy('urutan')->pluck('urutan')->all()
        );
    }

    public function test_auto_shift_saat_tambah_banner_dengan_urutan_bentrok(): void
    {
        $b1 = GaleriMedia::create([
            'judul' => 'Banner A',
            'tipe' => 'hero_slide',
            'gambar_url' => '/storage/galeri/a.webp',
            'urutan' => 1,
            'is_aktif' => true,
        ]);
        $b2 = GaleriMedia::create([
            'judul' => 'Banner B',
            'tipe' => 'hero_slide',
            'gambar_url' => '/storage/galeri/b.webp',
            'urutan' => 2,
            'is_aktif' => true,
        ]);

        // Sisipkan banner baru pada urutan #1 -> Banner A harus geser ke #2, Banner B ke #3
        $urutanBaru = LayananUrutan::siapkanUrutanSimpan(GaleriMedia::class, 1, ['tipe' => 'hero_slide']);
        $b3 = GaleriMedia::create([
            'judul' => 'Banner C Prioritas',
            'tipe' => 'hero_slide',
            'gambar_url' => '/storage/galeri/c.webp',
            'urutan' => $urutanBaru,
            'is_aktif' => true,
        ]);

        $this->assertSame(1, $b3->urutan);
        $this->assertSame(2, $b1->fresh()->urutan);
        $this->assertSame(3, $b2->fresh()->urutan);
    }

    public function test_auto_shift_saat_edit_dan_reindex_saat_hapus_banner(): void
    {
        $b1 = GaleriMedia::create(['judul' => 'B1', 'tipe' => 'hero_slide', 'gambar_url' => '/1.webp', 'urutan' => 1, 'is_aktif' => true]);
        $b2 = GaleriMedia::create(['judul' => 'B2', 'tipe' => 'hero_slide', 'gambar_url' => '/2.webp', 'urutan' => 2, 'is_aktif' => true]);
        $b3 = GaleriMedia::create(['judul' => 'B3', 'tipe' => 'hero_slide', 'gambar_url' => '/3.webp', 'urutan' => 3, 'is_aktif' => true]);

        // Pindahkan B3 ke posisi #1
        $posisiTarget = LayananUrutan::siapkanUrutanSimpan(GaleriMedia::class, 1, ['tipe' => 'hero_slide'], $b3->id);
        $b3->update(['urutan' => $posisiTarget]);

        $this->assertSame(1, $b3->fresh()->urutan);
        $this->assertSame(2, $b1->fresh()->urutan);
        $this->assertSame(3, $b2->fresh()->urutan);

        // Hapus B1 (saat ini di posisi #2) -> B3 tetap #1, B2 naik menjadi #2 (tanpa celah)
        $b1->delete();
        LayananUrutan::rapikanUrutan(GaleriMedia::class, ['tipe' => 'hero_slide']);

        $this->assertSame(1, $b3->fresh()->urutan);
        $this->assertSame(2, $b2->fresh()->urutan);
    }

    public function test_scope_terpisah_tidak_saling_memengaruhi_dan_perbaikan_duplikat_eksisting(): void
    {
        // Simulasikan bug eksisting: 2 banner hero sama-sama urutan #1
        $h1 = GaleriMedia::create(['judul' => 'Hero 1', 'tipe' => 'hero_slide', 'gambar_url' => '/h1.webp', 'urutan' => 1, 'is_aktif' => true]);
        $h2 = GaleriMedia::create(['judul' => 'Hero 2', 'tipe' => 'hero_slide', 'gambar_url' => '/h2.webp', 'urutan' => 1, 'is_aktif' => true]);

        // Foto galeri dengan urutan #1 tidak boleh terganggu oleh hero_slide
        $g1 = GaleriMedia::create(['judul' => 'Galeri 1', 'tipe' => 'foto_galeri', 'gambar_url' => '/g1.webp', 'urutan' => 1, 'is_aktif' => true]);

        $diperbaiki = LayananUrutan::pastikanUnikDanRapat(GaleriMedia::class, ['tipe' => 'hero_slide']);
        $this->assertTrue($diperbaiki);
        $this->assertSame(1, $h1->fresh()->urutan);
        $this->assertSame(2, $h2->fresh()->urutan);
        $this->assertSame(1, $g1->fresh()->urutan);

        // Pastikan modul lain (FAQ & MataPelajaran per program) juga bekerja identik
        $f1 = Faq::create(['pertanyaan' => 'Q1', 'jawaban' => 'A1', 'kategori' => 'umum', 'is_aktif' => true, 'urutan' => 1]);
        $f2 = Faq::create(['pertanyaan' => 'Q2', 'jawaban' => 'A2', 'kategori' => 'umum', 'is_aktif' => true, 'urutan' => 1]);
        LayananUrutan::pastikanUnikDanRapat(Faq::class);
        $this->assertSame([1, 2], [$f1->fresh()->urutan, $f2->fresh()->urutan]);

        $m1 = MataPelajaran::create(['kode_mapel' => 'PA-01', 'nama_mapel' => 'Matematika', 'program' => 'Paket A', 'kkm' => 70, 'urutan' => 1]);
        $m2 = MataPelajaran::create(['kode_mapel' => 'PB-01', 'nama_mapel' => 'Matematika', 'program' => 'Paket B', 'kkm' => 70, 'urutan' => 1]);
        $this->assertSame(2, LayananUrutan::urutanBerikutnya(MataPelajaran::class, ['program' => 'Paket A']));
        $this->assertSame(2, LayananUrutan::urutanBerikutnya(MataPelajaran::class, ['program' => 'Paket B']));
        $this->assertSame(1, $m1->urutan);
        $this->assertSame(1, $m2->urutan);
    }
}

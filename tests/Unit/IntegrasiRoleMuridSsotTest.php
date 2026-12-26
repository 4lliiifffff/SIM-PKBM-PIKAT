<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\BahanAjar;
use App\Models\Murid;
use App\Models\NilaiAkademik;
use App\Services\Akademik\LayananBahanAjarMurid;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class IntegrasiRoleMuridSsotTest extends TestCase
{
    public function test_normalisasi_program_dasar_dan_tingkat_angka_mengatasi_format_pmb_panjang(): void
    {
        $this->assertSame('Paket A', Murid::normalisasiProgramDasar('Paket A'));
        $this->assertSame('Paket A', Murid::normalisasiProgramDasar('Paket A (Setara SD)'));
        $this->assertSame('Paket B', Murid::normalisasiProgramDasar('Paket B (Setara SMP)'));
        $this->assertSame('Paket C', Murid::normalisasiProgramDasar('Paket C (Setara SMA)'));
        $this->assertSame('Paket C', Murid::normalisasiProgramDasar('  paket c setara sma  '));
        $this->assertSame('', Murid::normalisasiProgramDasar(null));

        $this->assertSame('1', Murid::normalisasiTingkatAngka('I'));
        $this->assertSame('7', Murid::normalisasiTingkatAngka('VII'));
        $this->assertSame('10', Murid::normalisasiTingkatAngka('X'));
        $this->assertSame('11', Murid::normalisasiTingkatAngka('XI'));
        $this->assertSame('12', Murid::normalisasiTingkatAngka('XII'));
        $this->assertSame('12', Murid::normalisasiTingkatAngka('12'));
    }

    public function test_helper_fase_kurikulum_merdeka_mendukung_angka_arab_dan_romawi(): void
    {
        $this->assertSame('Fase A', fase_kurikulum_merdeka('1'));
        $this->assertSame('Fase A', fase_kurikulum_merdeka('II'));
        $this->assertSame('Fase B', fase_kurikulum_merdeka('4'));
        $this->assertSame('Fase C', fase_kurikulum_merdeka('6'));
        $this->assertSame('Fase D', fase_kurikulum_merdeka('VII'));
        $this->assertSame('Fase D', fase_kurikulum_merdeka('9'));
        $this->assertSame('Fase E', fase_kurikulum_merdeka('10'));
        $this->assertSame('Fase E', fase_kurikulum_merdeka('X'));
        $this->assertSame('Fase F', fase_kurikulum_merdeka('11'));
        $this->assertSame('Fase F', fase_kurikulum_merdeka('XII'));
        $this->assertSame('-', fase_kurikulum_merdeka(''));
    }

    public function test_accessor_efektif_sikap_nilai_akademik_seragam_lintas_peran(): void
    {
        $hanyaNilaiSikap = new NilaiAkademik([
            'nilai_sikap' => 'A',
            'sikap_dalam_mapel' => null,
            'sikap_antar_mapel' => null,
        ]);

        $this->assertSame('A', $hanyaNilaiSikap->sikap_dalam_mapel_efektif);
        $this->assertSame('A', $hanyaNilaiSikap->sikap_antar_mapel_efektif);

        $sikapLengkap = new NilaiAkademik([
            'nilai_sikap' => 'A',
            'sikap_dalam_mapel' => 'A',
            'sikap_antar_mapel' => 'B',
        ]);

        $this->assertSame('A', $sikapLengkap->sikap_dalam_mapel_efektif);
        $this->assertSame('B', $sikapLengkap->sikap_antar_mapel_efektif);
    }

    public function test_resolusi_sumber_unduh_bahan_ajar_mencegah_open_redirect_dan_path_traversal(): void
    {
        $layanan = new LayananBahanAjarMurid;

        $kosong = new BahanAjar(['dokumen_url' => '']);
        $this->assertSame('hilang', $layanan->resolusiSumberUnduh($kosong)['tipe']);

        $traversal = new BahanAjar(['dokumen_url' => '../../.env']);
        $this->assertSame('hilang', $layanan->resolusiSumberUnduh($traversal)['tipe']);

        $skemaBerbahaya = new BahanAjar(['dokumen_url' => 'javascript:alert(1)']);
        $this->assertSame('hilang', $layanan->resolusiSumberUnduh($skemaBerbahaya)['tipe']);

        $urlSah = new BahanAjar(['dokumen_url' => 'https://buku.kemdikbud.go.id/contoh.pdf']);
        $hasilUrl = $layanan->resolusiSumberUnduh($urlSah);
        $this->assertSame('url', $hasilUrl['tipe']);
        $this->assertSame('https://buku.kemdikbud.go.id/contoh.pdf', $hasilUrl['url']);
    }

    public function test_seluruh_rute_portal_murid_terdaftar_lengkap(): void
    {
        $ruteWajib = [
            'murid.dashboard',
            'murid.ditangguhkan',
            'murid.raport',
            'murid.raport.cetak',
            'murid.rombel',
            'murid.kartu',
            'murid.bahan_ajar.index',
            'murid.bahan_ajar.unduh',
            'murid.dokumen.index',
            'murid.dokumen.unggah',
            'murid.dokumen.unduh',
            'murid.dokumen.hapus',
            'murid.profil.index',
            'murid.profil.perbarui',
            'murid.profil.ganti-password',
        ];

        foreach ($ruteWajib as $namaRute) {
            $this->assertTrue(Route::has($namaRute), "Rute {$namaRute} wajib terdaftar.");
        }
    }

    public function test_seluruh_view_murid_dan_kartu_pelajar_bebas_pelanggaran_standar_ui(): void
    {
        $files = array_merge(
            glob(resource_path('views/murid/*.blade.php')) ?: [],
            glob(resource_path('views/murid/*/*.blade.php')) ?: [],
            [resource_path('views/komponen/ui/kartu-pelajar-id1.blade.php')]
        );

        $this->assertCount(9, $files, 'Harus terdapat 8 berkas view Portal Murid dan 1 komponen Kartu Pelajar Digital.');

        foreach ($files as $file) {
            $konten = (string) file_get_contents($file);
            $nama = basename($file);

            $this->assertStringNotContainsString("route('admin.", $konten, "View {$nama} dilarang merujuk route('admin.*')");
            $this->assertStringNotContainsString('route("admin.', $konten, "View {$nama} dilarang merujuk route(\"admin.*\")");
            $this->assertStringNotContainsString('<svg', $konten, "View {$nama} masih memakai raw <svg> manual");
            $this->assertStringNotContainsString('<select', $konten, "View {$nama} masih memakai raw <select> manual");
            $this->assertStringNotContainsString('backdrop-blur', $konten, "View {$nama} dilarang memakai backdrop-blur");
            $this->assertStringNotContainsString("\u{2014}", $konten, "View {$nama} mengandung karakter em-dash");
            $this->assertStringNotContainsString("\u{2013}", $konten, "View {$nama} mengandung karakter en-dash");
            $this->assertStringNotContainsString('confirm(', $konten, "View {$nama} masih memakai native confirm()");
            $this->assertStringNotContainsString('alert(', $konten, "View {$nama} masih memakai native alert()");
            $this->assertStringNotContainsString('qrcode', strtolower($konten), "View {$nama} melanggar aturan Zero QR Code");
            $this->assertStringNotContainsString('qr_code', strtolower($konten), "View {$nama} melanggar aturan Zero QR Code");
            $this->assertStringNotContainsString('75 / 100', $konten, "View {$nama} masih meng-hardcode KKM 75 / 100");
            $this->assertStringNotContainsString('$raporTerbaru->semester', $konten, "View {$nama} masih memakai atribut salah raporTerbaru->semester");
        }
    }
}

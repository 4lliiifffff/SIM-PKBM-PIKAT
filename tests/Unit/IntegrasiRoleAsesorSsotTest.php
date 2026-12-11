<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Http\Middleware\HanyaBacaAsesorMiddleware;
use App\Models\Pengguna;
use App\Services\Akreditasi\LayananAuditAkreditasi;
use App\Services\SsoService;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class IntegrasiRoleAsesorSsotTest extends TestCase
{
    public function test_model_pengguna_dan_sso_mengenali_peran_asesor_dengan_blokir_sso(): void
    {
        $asesor = new Pengguna([
            'nama' => 'Dr. Asesor BAN-PDM',
            'nama_pengguna' => 'asesor_banpdm',
            'peran' => 'asesor',
            'status' => 'aktif',
        ]);
        $asesor->setRelation('roles', collect());

        $this->assertTrue($asesor->isAsesor());
        $this->assertFalse($asesor->isAdmin());
        $this->assertFalse($asesor->isKepalaSekolah());
        $this->assertFalse($asesor->isTutor());
        $this->assertFalse($asesor->isMurid());
        $this->assertFalse($asesor->isOrangTua());
        $this->assertSame('Asesor Akreditasi', $asesor->label_peran);

        $sso = app(SsoService::class);
        $this->assertFalse($sso->canAccessApp($asesor, 'presensi'), 'Asesor wajib diblokir dari SSO Presensi Pikat.');
        $this->assertFalse($sso->canAccessApp($asesor, 'lapor'), 'Asesor wajib diblokir dari SSO Lapor Pikat.');
        $this->assertSame(route('asesor.dashboard'), $sso->getDashboardUrl($asesor));
    }

    public function test_seluruh_rute_portal_asesor_terdaftar_dan_seratus_persen_hanya_get(): void
    {
        $ruteWajib = [
            'asesor.dashboard',
            'asesor.butir',
            'asesor.kurikulum',
            'asesor.ptk_sarpras',
            'asesor.pengelolaan',
            'asesor.pembiayaan_penilaian',
            'asesor.cetak_audit',
            'asesor.dokumen.buka',
            'asesor.dokumen.unduh',
            'asesor.berkas.buka',
            'asesor.pencarian',
            'asesor.profil',
        ];

        foreach ($ruteWajib as $nama) {
            $this->assertTrue(Route::has($nama), "Rute {$nama} wajib terdaftar.");
        }

        $jumlahRuteAsesor = 0;
        foreach (Route::getRoutes() as $route) {
            $name = (string) ($route->getName() ?? '');
            $uri = (string) $route->uri();
            if (str_starts_with($name, 'asesor.') || str_starts_with($uri, 'asesor')) {
                $jumlahRuteAsesor++;
                $methods = array_values(array_diff($route->methods(), ['HEAD']));
                $this->assertSame(['GET'], $methods, "Rute {$name} ({$uri}) wajib murni GET tanpa metode mutasi.");

                $middlewares = $route->gatherMiddleware();
                $this->assertContains('role:asesor', $middlewares, "Rute {$name} wajib dilindungi role:asesor.");
                $this->assertContains('hanya_baca_asesor', $middlewares, "Rute {$name} wajib dilindungi hanya_baca_asesor.");
            }
        }

        $this->assertSame(12, $jumlahRuteAsesor, 'Harus terdapat tepat 12 rute GET pada Portal Asesor.');
    }

    public function test_peta_sub_modul_ssot_asesor_mencakup_72_butir_dan_bebas_url_admin(): void
    {
        $layanan = app(LayananAuditAkreditasi::class);
        $peta = $layanan->bangunPetaSubModul('asesor');

        $this->assertCount(72, $peta, 'Peta sub-modul Asesor wajib mencakup seluruh 72 butir.');

        for ($b = 1; $b <= 72; $b++) {
            $this->assertArrayHasKey($b, $peta);
            $url = (string) ($peta[$b]['url'] ?? '');
            $this->assertStringContainsString('/asesor', $url, "Butir #{$b} wajib mengarah ke /asesor.");
            $this->assertStringNotContainsString('/admin', $url, "Butir #{$b} dilarang mengarah ke /admin.");
            $this->assertStringNotContainsString('/kepala-sekolah', $url, "Butir #{$b} dilarang mengarah ke /kepala-sekolah.");
        }
    }

    public function test_seluruh_view_portal_asesor_read_only_mutlak_dan_bebas_pelanggaran_ui(): void
    {
        $files = glob(resource_path('views/asesor/*.blade.php')) ?: [];
        $this->assertCount(7, $files, 'Harus terdapat tepat 7 berkas view Portal Asesor.');

        foreach ($files as $file) {
            $nama = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file);
            $konten = (string) file_get_contents($file);

            $this->assertDoesNotMatchRegularExpression('/<form\b/i', $konten, "{$nama}: Portal Asesor wajib 0 tag <form>.");
            $this->assertDoesNotMatchRegularExpression('/<select\b/i', $konten, "{$nama}: Dilarang menggunakan <select> polos.");
            $this->assertDoesNotMatchRegularExpression('/<input[^>]+type=["\']file["\']/i', $konten, "{$nama}: Dilarang menggunakan <input type=file>.");
            $this->assertDoesNotMatchRegularExpression('/<svg\b/i', $konten, "{$nama}: Dilarang menggunakan <svg> mentah.");
            $this->assertStringNotContainsString('backdrop-blur', $konten, "{$nama}: Dilarang menggunakan backdrop-blur.");
            $this->assertStringNotContainsString('confirm(', $konten, "{$nama}: Dilarang menggunakan native confirm().");
            $this->assertStringNotContainsString('alert(', $konten, "{$nama}: Dilarang menggunakan native alert().");
            $this->assertStringNotContainsString("\u{2014}", $konten, "{$nama}: Dilarang menggunakan em-dash.");
            $this->assertStringNotContainsString("\u{2013}", $konten, "{$nama}: Dilarang menggunakan en-dash.");
            $this->assertStringNotContainsString('QR Code', $konten, "{$nama}: Sistem tidak menggunakan QR Code.");
        }
    }

    public function test_middleware_read_only_dan_integrasi_layout_global_terpasang(): void
    {
        $this->assertTrue(class_exists(HanyaBacaAsesorMiddleware::class));

        $bootstrap = (string) file_get_contents(base_path('bootstrap/app.php'));
        $this->assertStringContainsString('HanyaBacaAsesorMiddleware::class', $bootstrap);
        $this->assertStringContainsString("'hanya_baca_asesor'", $bootstrap);
        $this->assertStringContainsString('isAsesor()', $bootstrap);

        $sidebar = (string) file_get_contents(resource_path('views/layouts/partials/sidebar.blade.php'));
        $this->assertStringContainsString('@elseif(auth()->user()->isAsesor())', $sidebar);
        $this->assertStringContainsString('asesor.dashboard', $sidebar);
        $this->assertStringContainsString('!auth()->user()->isAsesor()', $sidebar);

        $navbar = (string) file_get_contents(resource_path('views/layouts/partials/navbar.blade.php'));
        $this->assertStringContainsString('isAsesor()', $navbar);
        $this->assertStringContainsString('Hanya Lihat (Read-Only)', $navbar);

        $spotlight = (string) file_get_contents(resource_path('views/komponen/ui/modal-spotlight-search.blade.php'));
        $this->assertStringContainsString("route('asesor.pencarian'", $spotlight);

        $cetakAudit = (string) file_get_contents(resource_path('views/admin/akreditasi/cetak_audit.blade.php'));
        $this->assertStringContainsString("route('asesor.dashboard')", $cetakAudit);
        $this->assertStringNotContainsString('$user->name', $cetakAudit);
    }
}

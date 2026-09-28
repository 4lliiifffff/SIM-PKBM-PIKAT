<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Controller Pusat Kendali / Hub CMS Admin & Administrator (Terpadu).
 */
class CmsDashboardAdminController extends Controller
{
    /**
     * Tampilkan halaman terpadu Pusat Kendali & Pengaturan CMS.
     */
    public function __invoke(): View
    {
        $data = PengaturanSitusAdminController::ambilDataCmsTerpadu();

        return view('admin.cms.pengaturan', $data);
    }
}

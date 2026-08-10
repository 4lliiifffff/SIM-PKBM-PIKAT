<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Actions\Kontak\ProsesFormKontakAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Publik\FormKontakRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller halaman kontak publik & widget chat WhatsApp.
 * Menangani dual submission: simpan ke DB + redirect WhatsApp URL.
 */
class KontakPublikController extends Controller
{
    public function __construct(
        private readonly ProsesFormKontakAction $prosesKontak
    ) {}

    /**
     * Tampilkan halaman formulir kontak.
     */
    public function index(): View
    {
        return view('publik.kontak');
    }

    /**
     * Proses pengiriman formulir kontak.
     * Mendukung AJAX (JSON) dan form biasa (redirect).
     */
    public function kirim(FormKontakRequest $request): JsonResponse|RedirectResponse
    {
        $hasil = $this->prosesKontak->execute($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'sukses' => true,
                'pesan'  => 'Pesan Anda berhasil dikirim dan direkam ke sistem.',
                'data'   => [
                    'id_pesan'       => $hasil['pesan_masuk']->id,
                    'url_redirect_wa'=> $hasil['url_wa'],
                ],
            ]);
        }

        return redirect()
            ->route('kontak')
            ->with('sukses', 'Pesan berhasil dikirim! Silakan lanjutkan ke WhatsApp Admin.')
            ->with('url_wa', $hasil['url_wa']);
    }
}

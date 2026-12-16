<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\TagihanPaketTahunan;
use App\Services\Keuangan\LayananPenangguhanMurid;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pemblokiran akses portal murid apabila akun murid ditangguhkan
 * karena belum membayar tagihan selama 1 semester penuh (Opsi A).
 * Data akademik (Buku Induk, Rombel, Rapor) tetap utuh dan tidak diubah statusnya.
 */
class CekPenangguhanMuridMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $pengguna = $request->user();

        if (! $pengguna instanceof Pengguna || ! $pengguna->isMurid()) {
            return $next($request);
        }

        // Bebaskan rute halaman pemberitahuan penangguhan dan autentikasi keluar
        if ($request->routeIs([
            'murid.ditangguhkan',
            'auth.keluar',
            'auth.ganti-kata-sandi-wajib',
            'auth.ganti-kata-sandi-wajib.proses',
        ])) {
            return $next($request);
        }

        $murid = $pengguna->murid ?: Murid::where('pengguna_id', $pengguna->id)->first();
        if (! $murid) {
            return $next($request);
        }

        // Evaluasi ringan secara on-demand bila ada paket semester melewati tanggal akhir yang belum dibayar sama sekali
        if (! $murid->sedangDispensasiTagihan()) {
            $perluEvaluasi = $murid->is_ditangguhkan_tagihan
                || TagihanPaketTahunan::where(function ($q) use ($murid) {
                    $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
                })
                    ->where('tipe_paket', 'semester')
                    ->where('status_paket', '!=', 'batal')
                    ->where('total_kewajiban', '>', 0)
                    ->where('total_terbayar', '<=', 0)
                    ->whereDate('tanggal_akhir_semester', '<', now()->toDateString())
                    ->exists();

            if ($perluEvaluasi) {
                app(LayananPenangguhanMurid::class)->evaluasiMurid($murid, null, true);
                $murid->refresh();
            }
        }

        if ($murid->sedangDitangguhkanTagihan()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akses akun belajar Anda sedang ditangguhkan sementara akibat tunggakan tagihan 1 semester.',
                    'alasan_penangguhan' => $murid->alasan_penangguhan,
                ], 403);
            }

            return redirect()->route('murid.ditangguhkan');
        }

        return $next($request);
    }
}

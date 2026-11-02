<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\PMB\KonversiPesanKePmbAction;
use App\Http\Controllers\Controller;
use App\Models\PesanMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

/**
 * Controller Manajemen Inbox Pesan Masuk Admin.
 */
class InboxPesanAdminController extends Controller
{
    /**
     * Tampilkan daftar pesan masuk dengan pencarian dan filter status.
     */
    public function index(Request $request): View
    {
        try {
            $query = PesanMasuk::query();

            // Filter Berdasarkan Status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter Berdasarkan Kategori
            if ($request->filled('kategori')) {
                $query->where('kategori', $request->kategori);
            }

            // Pencarian Kata Kunci
            if ($request->filled('q')) {
                $kataKunci = $request->q;
                $query->where(function ($q) use ($kataKunci) {
                    $q->where('nama_pengirim', 'like', "%{$kataKunci}%")
                        ->orWhere('nomor_wa', 'like', "%{$kataKunci}%")
                        ->orWhere('isi_pesan', 'like', "%{$kataKunci}%")
                        ->orWhere('daerah_asal', 'like', "%{$kataKunci}%");
                });
            }

            $pesanMasuk = $query->latest()->paginate(15)->withQueryString();

            $jumlahStat = [
                'semua' => PesanMasuk::count(),
                'belum_dibalas' => PesanMasuk::where('status', 'belum_dibalas')->count(),
                'sudah_dibalas' => PesanMasuk::where('status', 'sudah_dibalas')->count(),
                'diarsipkan' => PesanMasuk::where('status', 'diarsipkan')->count(),
            ];
        } catch (\Throwable $e) {
            $pesanMasuk = new LengthAwarePaginator([], 0, 15);
            $jumlahStat = ['semua' => 0, 'belum_dibalas' => 0, 'sudah_dibalas' => 0, 'diarsipkan' => 0];
        }

        return view('admin.inbox.index', compact('pesanMasuk', 'jumlahStat'));
    }

    /**
     * Tampilkan rincian pesan masuk.
     */
    public function tampil(PesanMasuk $pesan): View
    {
        return view('admin.inbox.tampil', compact('pesan'));
    }

    /**
     * Pembaruan status pesan atau catatan admin.
     */
    public function updateStatus(Request $request, PesanMasuk $pesan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:belum_dibalas,sudah_dibalas,dikonversi_pmb,diarsipkan'],
            'catatan_admin' => ['nullable', 'string'],
        ]);

        $pesan->update($validated);

        return back()->with('sukses', 'Status pesan berhasil diperbarui.');
    }

    /**
     * Generate URL WhatsApp untuk membalas pesan dan tandai sudah dibalas.
     */
    public function balasWa(PesanMasuk $pesan): RedirectResponse
    {
        $pesan->update(['status' => 'sudah_dibalas']);

        $nomorWa = preg_replace('/[^0-9]/', '', $pesan->nomor_wa);
        if (str_starts_with($nomorWa, '0')) {
            $nomorWa = '62'.substr($nomorWa, 1);
        }

        $sapaan = "Halo {$pesan->nama_pengirim}, terima kasih telah menghubungi PKBM Pintar Berbakat. Mengenai pertanyaan Anda:\n\n";
        $encoded = urlencode($sapaan);

        $urlWa = "https://api.whatsapp.com/send?phone={$nomorWa}&text={$encoded}";

        return redirect()->away($urlWa);
    }

    /**
     * Hapus pesan masuk.
     */
    public function hapus(PesanMasuk $pesan): RedirectResponse
    {
        $pesan->delete();

        return redirect()
            ->route('admin.inbox.index')
            ->with('sukses', 'Pesan masuk berhasil dihapus.');
    }

    /**
     * Konversi pesan masuk menjadi data Pendaftaran PMB.
     * Hanya berlaku untuk kategori 'calon_murid' dan 'orang_tua'.
     */
    public function konversiKePmb(PesanMasuk $pesan, KonversiPesanKePmbAction $action): RedirectResponse
    {
        if (! in_array($pesan->kategori, ['calon_murid', 'calon_siswa', 'orang_tua'], true)) {
            return back()->with('error', 'Konversi ke PMB hanya tersedia untuk pesan dari Calon Murid atau Orang Tua / Wali.');
        }

        if ($pesan->status === 'dikonversi_pmb') {
            return back()->with('error', 'Pesan ini sudah pernah dikonversi ke PMB sebelumnya.');
        }

        $pmb = $action->eksekusi($pesan);

        return redirect()
            ->route('admin.pmb.index')
            ->with('sukses', "Pesan dari {$pesan->nama_pengirim} berhasil dikonversi ke Pendaftaran PMB dengan No. Pendaftaran: {$pmb->nomor_pendaftaran}.");
    }
}

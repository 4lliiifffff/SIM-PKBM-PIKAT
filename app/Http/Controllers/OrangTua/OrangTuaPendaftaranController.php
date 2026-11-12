<?php

declare(strict_types=1);

namespace App\Http\Controllers\OrangTua;

use App\Actions\PMB\SimpanPendaftaranPmbAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\PMB\SimpanPendaftaranPmbRequest;
use App\Models\DokumenMurid;
use App\Models\PendaftaranPmb;
use App\Models\Murid;
use App\Models\ProgramPendidikan;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrangTuaPendaftaranController extends Controller
{
    public function dashboard(): View
    {
        $waliId = Auth::id();
        $anakList = Murid::with(['rombel', 'dokumen', 'rapor.tahunAjaran'])
            ->where('wali_id', $waliId)
            ->get();

        $anakIds = $anakList->pluck('id')->toArray();

        // Statistik Finansial Tagihan Anak
        $totalKewajiban = 0.0;
        $totalTerbayar = 0.0;
        $totalBelumDibayar = 0.0;
        $totalMenungguKonfirmasi = 0;
        $tagihanAktifList = collect();

        if (! empty($anakIds)) {
            $totalKewajiban = (float) TagihanPembayaran::where(function ($q) use ($anakIds) {
                $q->whereIn('murid_id', $anakIds)->orWhereIn('peserta_didik_id', $anakIds);
            })
                ->where('status', '!=', 'tidak_aktif')
                ->sum('nominal_tagihan');

            $totalTerbayar = (float) TagihanPembayaran::where(function ($q) use ($anakIds) {
                $q->whereIn('murid_id', $anakIds)->orWhereIn('peserta_didik_id', $anakIds);
            })
                ->where('status', '!=', 'tidak_aktif')
                ->sum('total_terbayar');

            $totalBelumDibayar = max(0.0, $totalKewajiban - $totalTerbayar);

            $totalMenungguKonfirmasi = TagihanRiwayatPembayaran::whereHas('tagihan', function ($q) use ($anakIds) {
                $q->whereIn('murid_id', $anakIds)->orWhereIn('peserta_didik_id', $anakIds);
            })->where('status', 'menunggu_konfirmasi')->count();

            $tagihanAktifList = TagihanPembayaran::with(['murid', 'kategoriLabel'])
                ->where(function ($q) use ($anakIds) {
                    $q->whereIn('murid_id', $anakIds)->orWhereIn('peserta_didik_id', $anakIds);
                })
                ->whereIn('status', ['belum_dibayar', 'dicicil', 'menunggu_konfirmasi'])
                ->orderBy('tanggal_jatuh_tempo')
                ->take(5)
                ->get();
        }

        $totalDokumen = $anakList->sum(fn ($a) => $a->dokumen->count());

        return view('orangtua.dashboard', compact(
            'anakList',
            'totalKewajiban',
            'totalTerbayar',
            'totalBelumDibayar',
            'totalMenungguKonfirmasi',
            'tagihanAktifList',
            'totalDokumen'
        ));
    }

    public function index(): View
    {
        $pmbList = PendaftaranPmb::where('pengguna_id', Auth::id())
            ->latest()
            ->get();

        $programs = ProgramPendidikan::where('is_aktif', true)->orderBy('urutan')->get();

        return view('orangtua.pendaftaran', compact('pmbList', 'programs'));
    }

    public function simpan(SimpanPendaftaranPmbRequest $request, SimpanPendaftaranPmbAction $action): RedirectResponse
    {
        $pmb = $action->execute($request, (int) Auth::id(), 'orang_tua');

        return redirect()->route('orangtua.pendaftaran')
            ->with('sukses', 'Pendaftaran anak Anda berhasil dikirim dengan Nomor: '.$pmb->nomor_pendaftaran.'.');
    }

    public function perkembangan(Request $request): View
    {
        $anakList = Murid::with(['rombel', 'rapor.tahunAjaran', 'rapor.nilaiAkademik.mataPelajaran'])
            ->where('wali_id', Auth::id())
            ->get();

        $selectedAnakId = $request->query('anak_id', $anakList->first()?->id);
        $selectedAnak = $anakList->firstWhere('id', (int) $selectedAnakId) ?? $anakList->first();

        $raporList = collect();
        $raporTerbaru = null;
        if ($selectedAnak) {
            $raporList = $selectedAnak->rapor()
                ->with(['tahunAjaran', 'rombel', 'nilaiAkademik.mataPelajaran', 'nilaiAkademik.tutor', 'pengesahKepsek'])
                ->latest()
                ->get();

            $selectedRaporId = $request->query('rapor_id');
            if ($selectedRaporId) {
                $raporTerbaru = $raporList->firstWhere('id', (int) $selectedRaporId);
            }
            if (! $raporTerbaru) {
                $raporTerbaru = $raporList->first();
            }
        }

        return view('orangtua.perkembangan', [
            'anakList' => $anakList,
            'selectedAnak' => $selectedAnak,
            'rapor' => $raporTerbaru,
            'raporList' => $raporList,
        ]);
    }

    public function kehadiran(Request $request): View
    {
        $anakList = Murid::with(['rombel', 'rapor.tahunAjaran'])
            ->where('wali_id', Auth::id())
            ->get();

        $selectedAnakId = $request->query('anak_id', $anakList->first()?->id);
        $selectedAnak = $anakList->firstWhere('id', (int) $selectedAnakId) ?? $anakList->first();

        $raporList = $selectedAnak ? $selectedAnak->rapor()->with('tahunAjaran')->latest()->get() : collect();

        return view('orangtua.kehadiran', [
            'anakList' => $anakList,
            'selectedAnak' => $selectedAnak,
            'raporList' => $raporList,
        ]);
    }

    public function unggahDokumen(Request $request, Murid $murid): RedirectResponse
    {
        // Pastikan murid ini memang anak dari orang tua yang login
        if ((int) $murid->wali_id !== (int) Auth::id()) {
            abort(403, 'Akses tidak sah.');
        }

        // Integrity Locking: Jika berkas sudah disahkan dan dikunci oleh Tata Usaha, dilarang modifikasi
        if ($murid->is_dikunci) {
            return back()->with('error', 'Berkas kesiswaan anak Anda telah disahkan dan dikunci oleh Bagian Tata Usaha. Dokumen tidak dapat diubah.');
        }

        $validJenis = implode(',', array_keys(DokumenMurid::DAFTAR_JENIS_DOKUMEN));

        $request->validate([
            'jenis_dokumen' => ['required', 'string', 'in:'.$validJenis],
            'berkas' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,docx', 'max:5120'],
        ]);

        $file = $request->file('berkas');
        $namaBerkas = $file->getClientOriginalName();
        $format = $file->getClientOriginalExtension();

        // Simpan file ke storage public
        $disk = ($request->jenis_dokumen === 'pasfoto') ? 'public' : 'local';
        $path = $file->store('dokumen_siswa', $disk);

        $dokumenBaru = DokumenMurid::create([
            'murid_id' => $murid->id,
            'jenis_dokumen' => $request->jenis_dokumen,
            'nama_berkas' => $namaBerkas,
            'path_berkas' => $path,
            'format_berkas' => $format,
        ]);

        return back()->with('sukses', 'Dokumen '.$dokumenBaru->label_jenis_dokumen.' berhasil diunggah.');
    }

    public function hapusDokumen(DokumenMurid $dokumen): RedirectResponse
    {
        // Pastikan dokumen milik murid yang diwalikan oleh orang tua yang login
        if (! $dokumen->murid || (int) $dokumen->murid->wali_id !== (int) Auth::id()) {
            abort(403, 'Akses tidak sah.');
        }

        // Integrity Locking
        if ($dokumen->murid && $dokumen->murid->is_dikunci) {
            return back()->with('error', 'Berkas kesiswaan anak Anda telah disahkan dan dikunci oleh Bagian Tata Usaha. Dokumen tidak dapat dihapus.');
        }

        // Hapus file fisik
        if ($dokumen->path_berkas) {
            if (Storage::disk('local')->exists($dokumen->path_berkas)) {
                Storage::disk('local')->delete($dokumen->path_berkas);
            } elseif (Storage::disk('public')->exists($dokumen->path_berkas)) {
                Storage::disk('public')->delete($dokumen->path_berkas);
            }
        }

        $dokumen->delete();

        return back()->with('sukses', 'Dokumen berhasil dihapus.');
    }
}

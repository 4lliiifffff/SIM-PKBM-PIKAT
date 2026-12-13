<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EksekusiImporBukuIndukRequest;
use App\Http\Requests\Admin\PratinjauImporBukuIndukRequest;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Services\BukuInduk\LayananImporBukuIndukExcel;
use App\Services\BukuInduk\PetaKolomBukuIndukExcel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Controller khusus Impor 3-Tahap & Ekspor Excel (.xlsx / .csv) Buku Induk Register Abadi.
 * Hanya dapat diakses oleh Administrator (middleware role:admin).
 */
class ImporBukuIndukAdminController extends Controller
{
    public function __construct(
        protected LayananImporBukuIndukExcel $layananImpor,
    ) {}

    /**
     * Tampilkan halaman Impor Excel 3-Tahap (Unduh Template -> Pratinjau -> Hasil).
     */
    public function index(Request $request): View
    {
        $adminId = (int) Auth::id();
        $staging = null;
        $tokenPratinjau = (string) $request->query('pratinjau', '');
        if ($tokenPratinjau !== '') {
            $staging = $this->layananImpor->ambilStaging($tokenPratinjau, $adminId);
        }

        $hasilEksekusi = session('hasil_impor_buku_induk');
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first();
        $jumlahRombelAktif = $tahunAjaranAktif
            ? Rombel::where('tahun_ajaran_id', $tahunAjaranAktif->id)->count()
            : 0;

        return view('admin.buku_induk.impor', [
            'staging' => $staging,
            'hasilEksekusi' => is_array($hasilEksekusi) ? $hasilEksekusi : null,
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'jumlahRombelAktif' => $jumlahRombelAktif,
            'batasBaris' => PetaKolomBukuIndukExcel::BATAS_BARIS_IMPOR,
            'jumlahKolomRingkas' => count(PetaKolomBukuIndukExcel::kolomUntukJenis('ringkas')),
            'jumlahKolomLengkap' => count(PetaKolomBukuIndukExcel::kolomUntukJenis('lengkap')),
        ]);
    }

    /**
     * Unduh Template Excel (.xlsx) 3-sheet dinamis ('ringkas' atau 'lengkap').
     */
    public function unduhTemplate(string $jenis = 'ringkas'): BinaryFileResponse
    {
        $hasil = $this->layananImpor->buatTemplateXlsx($jenis);

        return response()
            ->download($hasil['path'], $hasil['filename'], [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    /**
     * Tahap 2: Analisa berkas Excel/CSV unggahan & bangun pratinjau dry-run.
     */
    public function pratinjau(PratinjauImporBukuIndukRequest $request): RedirectResponse
    {
        try {
            $staging = $this->layananImpor->analisaDanPratinjau(
                $request->file('berkas_excel'),
                (string) $request->input('mode_impor', 'lewati_duplikat'),
                (int) Auth::id()
            );

            $ring = $staging['ringkasan'];

            return redirect()
                ->route('admin.buku_induk.impor.index', ['pratinjau' => $staging['token']])
                ->with('sukses', "Pratinjau berhasil dianalisis ({$ring['total_dibaca']} baris dibaca: {$ring['siap_tambah']} tambah baru, {$ring['siap_perbarui']} perbarui draft, {$ring['dilewati']} dilewati, {$ring['error']} error).");
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.buku_induk.impor.index')
                ->withInput()
                ->with('error', 'Gagal menganalisis berkas Excel: '.$e->getMessage());
        }
    }

    /**
     * Tahap 3: Eksekusi impor dari sesi staging tervalidasi.
     */
    public function eksekusi(EksekusiImporBukuIndukRequest $request): RedirectResponse
    {
        try {
            $hasil = $this->layananImpor->eksekusiDariStaging(
                (string) $request->input('staging_token'),
                [
                    'buat_akun_murid' => $request->boolean('buat_akun_murid', true),
                    'buat_akun_wali' => $request->boolean('buat_akun_wali', false),
                    'kelompokkan_wali_keluarga' => $request->boolean('kelompokkan_wali_keluarga', true),
                    'tempatkan_rombel' => $request->boolean('tempatkan_rombel', false),
                    'kebijakan_sandi' => (string) $request->input('kebijakan_sandi', 'tanggal_lahir'),
                    'sandi_default' => $request->input('sandi_default'),
                ],
                (int) Auth::id()
            );

            $st = $hasil['statistik'];

            return redirect()
                ->route('admin.buku_induk.impor.index')
                ->with('hasil_impor_buku_induk', $hasil)
                ->with('sukses', "Impor selesai: {$st['berhasil_tambah']} murid baru ditambahkan, {$st['berhasil_perbarui']} data draft diperbarui, {$st['dilewati']} dilewati, dan {$st['gagal']} gagal.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.buku_induk.impor.index')
                ->with('error', 'Gagal mengeksekusi impor: '.$e->getMessage());
        }
    }

    /**
     * Unduh Rekap Kredensial Akun Baru (.xlsx) dari private storage (khusus Admin pemilik sesi).
     */
    public function unduhKredensial(string $token): BinaryFileResponse
    {
        $berkas = $this->layananImpor->ambilBerkasHasil($token, 'kredensial', (int) Auth::id());
        if ($berkas === null) {
            abort(404, 'Berkas rekap kredensial tidak ditemukan atau sudah kedaluwarsa.');
        }

        return response()->download($berkas['path'], $berkas['filename'], [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Unduh Laporan Baris Gagal & Dilewati (.xlsx) siap perbaiki & unggah ulang.
     */
    public function unduhError(string $token): BinaryFileResponse
    {
        $berkas = $this->layananImpor->ambilBerkasHasil($token, 'error', (int) Auth::id());
        if ($berkas === null) {
            abort(404, 'Berkas laporan error tidak ditemukan atau sudah kedaluwarsa.');
        }

        return response()->download($berkas['path'], $berkas['filename'], [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Ekspor data Buku Induk ke Excel (.xlsx) mengikuti filter aktif pada /admin/buku-induk.
     */
    public function ekspor(Request $request): BinaryFileResponse
    {
        $jenis = $request->query('jenis') === 'ringkas' ? 'ringkas' : 'lengkap';
        $filter = $request->only(['program', 'status', 'status_kunci', 'kelengkapan', 'q']);

        $hasil = $this->layananImpor->eksporDataXlsx($filter, $jenis);

        return response()
            ->download($hasil['path'], $hasil['filename'], [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }
}

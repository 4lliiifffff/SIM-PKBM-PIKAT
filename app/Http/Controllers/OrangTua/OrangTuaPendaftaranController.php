<?php

declare(strict_types=1);

namespace App\Http\Controllers\OrangTua;

use App\Actions\PMB\SimpanPendaftaranPmbAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\PMB\SimpanPendaftaranPmbRequest;
use App\Models\DokumenMurid;
use App\Models\LogAudit;
use App\Models\Murid;
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use App\Models\ProgramPendidikan;
use App\Models\RaporAkademik;
use App\Notifications\NotifikasiSistem;
use App\Services\Keuangan\LayananRingkasanTagihanKeluarga;
use App\Services\LayananKartuPelajar;
use App\Services\LayananKonversiWebp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrangTuaPendaftaranController extends Controller
{
    public function __construct(
        protected LayananRingkasanTagihanKeluarga $layananTagihan,
    ) {}

    public function dashboard(): View
    {
        $waliId = (int) Auth::id();
        $anakList = Murid::with(['rombel.waliTutor', 'dokumen', 'rapor.tahunAjaran', 'kartuPelajar'])
            ->where('wali_id', $waliId)
            ->orderBy('nama_lengkap')
            ->get();

        $anakIds = $anakList->pluck('id')->all();

        // Statistik Finansial Tagihan Anak (100% SSOT dengan halaman Tagihan & Admin)
        $ringkasanTagihan = $this->layananTagihan->ringkasanKeluarga($anakIds);
        $totalKewajiban = $ringkasanTagihan['total_kewajiban'];
        $totalTerbayar = $ringkasanTagihan['total_terbayar'];
        $totalBelumDibayar = $ringkasanTagihan['total_belum_dibayar'];
        $totalTunggakanBerjalan = $ringkasanTagihan['total_tunggakan_berjalan'];
        $totalMenungguKonfirmasi = $ringkasanTagihan['menunggu_konfirmasi'];
        $totalTagihanDitolak = $ringkasanTagihan['total_ditolak'];
        $daftarAnakDitangguhkan = $ringkasanTagihan['daftar_anak_ditangguhkan'];

        $tagihanAktifList = ! empty($anakIds)
            ? $this->layananTagihan->queryTagihanAktifAnak($anakIds)
                ->with(['murid', 'kategoriLabel', 'entitasTujuan'])
                ->whereIn('status', ['belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'ditolak'])
                ->orderBy('tanggal_jatuh_tempo')
                ->take(5)
                ->get()
            : collect();

        $totalDokumen = $anakList->sum(fn ($a) => $a->dokumen->count());
        $opsiJenisDokumen = [
            'kk' => 'Kartu Keluarga (KK)',
            'akta' => 'Akta Kelahiran',
            'pasfoto' => 'Pasfoto Resmi (3x4 / 4x6)',
            'ijazah_terakhir' => 'Ijazah Terakhir / SKL',
            'rapor_sebelumnya' => 'Rapor / Transkrip Nilai Terakhir',
            'ktp_murid' => 'KTP / KIA Murid',
            'ktp_ayah' => 'KTP Ayah Kandung',
            'ktp_ibu' => 'KTP Ibu Kandung',
            'ktp_wali' => 'KTP Wali Murid',
            'surat_mutasi' => 'Surat Keterangan Pindah / Mutasi',
            'surat_psikolog' => 'Surat Keterangan / Asesmen Psikolog (ABK)',
            'keterangan_medis' => 'Surat Keterangan Riwayat Medis',
            'kartu_bantuan' => 'Kartu Bantuan (KIP / PKH / KKS)',
            'lainnya' => 'Dokumen Pendukung Lainnya',
        ];

        return view('orangtua.dashboard', compact(
            'anakList',
            'totalKewajiban',
            'totalTerbayar',
            'totalBelumDibayar',
            'totalTunggakanBerjalan',
            'totalMenungguKonfirmasi',
            'totalTagihanDitolak',
            'daftarAnakDitangguhkan',
            'tagihanAktifList',
            'totalDokumen',
            'opsiJenisDokumen'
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
        $anakList = Murid::with(['rombel.waliTutor', 'rapor.tahunAjaran', 'rapor.nilaiAkademik.mataPelajaran'])
            ->where('wali_id', Auth::id())
            ->orderBy('nama_lengkap')
            ->get();

        $selectedAnakId = $request->query('anak_id', $anakList->first()?->id);
        $selectedAnak = $anakList->firstWhere('id', (int) $selectedAnakId) ?? $anakList->first();

        $raporList = collect();
        $raporTerbaru = null;
        $rombelAktif = null;
        $daftarMapelRombel = collect();

        if ($selectedAnak) {
            $raporList = $selectedAnak->rapor()
                ->with(['tahunAjaran', 'rombel.waliTutor', 'nilaiAkademik.mataPelajaran', 'nilaiAkademik.tutor', 'pengesahKepsek'])
                ->latest('id')
                ->get();

            $selectedRaporId = $request->query('rapor_id');
            if ($selectedRaporId) {
                $raporTerbaru = $raporList->firstWhere('id', (int) $selectedRaporId);
            }
            if (! $raporTerbaru) {
                $raporTerbaru = $raporList->first();
            }

            $rombelAktif = $raporTerbaru?->rombel ?? $selectedAnak->rombelAktif();
            if ($rombelAktif) {
                $daftarMapelRombel = DB::table('rombel_mata_pelajaran')
                    ->join('mata_pelajaran', 'rombel_mata_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
                    ->leftJoin('pengguna', 'rombel_mata_pelajaran.tutor_id', '=', 'pengguna.id')
                    ->where('rombel_mata_pelajaran.rombel_id', $rombelAktif->id)
                    ->select(
                        'mata_pelajaran.kode_mapel',
                        'mata_pelajaran.nama_mapel',
                        'mata_pelajaran.kkm',
                        'pengguna.nama as nama_tutor'
                    )
                    ->orderBy('mata_pelajaran.nama_mapel')
                    ->get();
            }
        }

        return view('orangtua.perkembangan', [
            'anakList' => $anakList,
            'selectedAnak' => $selectedAnak,
            'rapor' => $raporTerbaru,
            'raporList' => $raporList,
            'rombelAktif' => $rombelAktif,
            'daftarMapelRombel' => $daftarMapelRombel,
        ]);
    }

    /**
     * Cetak Lembar e-Rapor Resmi Format A4 (Reuse template baku Buku Induk, khusus rapor yang telah disahkan Kepsek).
     */
    public function cetakRapor(RaporAkademik $rapor): View|RedirectResponse
    {
        $rapor->load(['murid', 'rombel.waliTutor', 'rombel.mataPelajaran', 'tahunAjaran', 'nilaiAkademik.mataPelajaran', 'nilaiAkademik.tutor', 'pengesahKepsek']);
        $murid = $rapor->murid;

        if (! $murid || (int) $murid->wali_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses terhadap e-Rapor ini.');
        }

        if (! $rapor->boleh_cetak_resmi) {
            return redirect()
                ->route('orangtua.perkembangan', ['anak_id' => $murid->id, 'rapor_id' => $rapor->id])
                ->with('peringatan', 'e-Rapor hanya dapat dicetak resmi setelah diterbitkan dan disahkan oleh Kepala Sekolah.');
        }

        $urlKembali = route('orangtua.perkembangan', ['anak_id' => $murid->id, 'rapor_id' => $rapor->id]);

        return view('admin.buku_induk.rapor_cetak', compact('murid', 'rapor', 'urlKembali'));
    }

    public function kehadiran(Request $request): View
    {
        $anakList = Murid::with(['rombel', 'rapor.tahunAjaran'])
            ->where('wali_id', Auth::id())
            ->orderBy('nama_lengkap')
            ->get();

        $selectedAnakId = $request->query('anak_id', $anakList->first()?->id);
        $selectedAnak = $anakList->firstWhere('id', (int) $selectedAnakId) ?? $anakList->first();

        $raporList = $selectedAnak
            ? $selectedAnak->rapor()->with(['tahunAjaran', 'rombel'])->latest('id')->get()
            : collect();

        return view('orangtua.kehadiran', [
            'anakList' => $anakList,
            'selectedAnak' => $selectedAnak,
            'raporList' => $raporList,
        ]);
    }

    /**
     * Tampilkan Kartu Pelajar Digital Standar ID-1 milik putra/putri (tanpa QR Code).
     */
    public function kartuPelajar(Request $request, LayananKartuPelajar $layananKartuPelajar): View
    {
        $anakList = Murid::with(['kartuPelajar', 'rombel'])
            ->where('wali_id', Auth::id())
            ->orderBy('nama_lengkap')
            ->get();

        $selectedAnakId = $request->query('anak_id', $anakList->first()?->id);
        $selectedAnak = $anakList->firstWhere('id', (int) $selectedAnakId) ?? $anakList->first();

        $kartu = null;
        if ($selectedAnak) {
            $kartu = $selectedAnak->kartuPelajar ?? $layananKartuPelajar->terbitkanKartu($selectedAnak);
        }

        return view('orangtua.kartu', [
            'anakList' => $anakList,
            'selectedAnak' => $selectedAnak,
            'kartu' => $kartu,
        ]);
    }

    public function unggahDokumen(Request $request, Murid $murid): RedirectResponse
    {
        if ((int) $murid->wali_id !== (int) Auth::id()) {
            abort(403, 'Akses tidak sah.');
        }

        if ($murid->is_dikunci) {
            return back()->with('error', 'Berkas kesiswaan anak Anda telah disahkan dan dikunci oleh Bagian Tata Usaha. Dokumen tidak dapat diubah.');
        }

        $validJenis = implode(',', array_keys(DokumenMurid::DAFTAR_JENIS_DOKUMEN));
        $jenisKode = DokumenMurid::normalisasiKodeJenis((string) $request->input('jenis_dokumen'));
        $adalahPasfoto = $jenisKode === 'pasfoto';

        $aturanBerkas = $adalahPasfoto
            ? ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
            : ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,docx', 'max:5120'];

        $request->validate([
            'jenis_dokumen' => ['required', 'string', 'in:'.$validJenis],
            'berkas' => $aturanBerkas,
        ], [
            'jenis_dokumen.required' => 'Pilih jenis dokumen terlebih dahulu.',
            'berkas.required' => 'Berkas dokumen wajib diunggah.',
            'berkas.image' => 'Pasfoto resmi wajib berupa berkas gambar (JPG, PNG, atau WebP).',
            'berkas.mimes' => $adalahPasfoto
                ? 'Format pasfoto resmi hanya menerima gambar JPG, PNG, atau WebP.'
                : 'Format berkas harus berupa JPG, PNG, WebP, PDF, atau DOCX.',
            'berkas.max' => $adalahPasfoto
                ? 'Ukuran pasfoto resmi maksimal 2 MB.'
                : 'Ukuran berkas maksimal 5 MB.',
        ]);

        $file = $request->file('berkas');
        $namaBerkas = $file->getClientOriginalName();
        $format = $file->getClientOriginalExtension();

        if ($adalahPasfoto) {
            $webpService = new LayananKonversiWebp;
            $path = $webpService->konversiDanSimpan($file, 'pasfoto');
            $format = 'webp';

            if ($murid->pasfoto_url && Storage::disk('public')->exists($murid->pasfoto_url)) {
                Storage::disk('public')->delete($murid->pasfoto_url);
            }
            $murid->update(['pasfoto_url' => $path]);
        } else {
            $path = $file->store('dokumen_siswa', 'local');
        }

        $dokumenBaru = DokumenMurid::create([
            'murid_id' => $murid->id,
            'jenis_dokumen' => $jenisKode,
            'nama_berkas' => $namaBerkas,
            'path_berkas' => $path,
            'format_berkas' => $format,
        ]);

        LogAudit::catat(
            tindakan: 'unggah_dokumen_orangtua',
            modul: 'buku_induk',
            targetId: $murid->id,
            baru: ['dokumen_id' => $dokumenBaru->id, 'jenis_dokumen' => $dokumenBaru->jenis_dokumen, 'nama_berkas' => $namaBerkas]
        );

        if ($murid->pengguna_id) {
            hapus_cache_badge_murid((int) $murid->pengguna_id);
        }

        try {
            $admins = Pengguna::where('peran', 'admin')->where('status', 'aktif')->get();
            foreach ($admins as $adminUser) {
                $adminUser->notify(new NotifikasiSistem(
                    judul: 'Berkas Kesiswaan Baru Diunggah Orang Tua',
                    pesan: Auth::user()->nama.' mengunggah '.$dokumenBaru->label_jenis_dokumen.' untuk murid '.$murid->nama_lengkap.'.',
                    tautan: route('admin.buku_induk.tampil', $murid->id),
                    kategori: 'buku_induk'
                ));
            }
        } catch (\Throwable) {
        }

        return back()->with('sukses', 'Dokumen '.$dokumenBaru->label_jenis_dokumen.' berhasil diunggah.');
    }

    public function hapusDokumen(DokumenMurid $dokumen): RedirectResponse
    {
        if (! $dokumen->murid || (int) $dokumen->murid->wali_id !== (int) Auth::id()) {
            abort(403, 'Akses tidak sah.');
        }

        $murid = $dokumen->murid;

        if ($murid->is_dikunci) {
            return back()->with('error', 'Berkas kesiswaan anak Anda telah disahkan dan dikunci oleh Bagian Tata Usaha. Dokumen tidak dapat dihapus.');
        }

        $pathLama = $dokumen->path_berkas;
        if ($pathLama) {
            if (Storage::disk('local')->exists($pathLama)) {
                Storage::disk('local')->delete($pathLama);
            } elseif (Storage::disk('public')->exists($pathLama)) {
                Storage::disk('public')->delete($pathLama);
            }

            if ($murid->pasfoto_url === $pathLama) {
                $murid->update(['pasfoto_url' => null]);
            }
        }

        $labelDok = $dokumen->label_jenis_dokumen;
        $dokId = $dokumen->id;
        $dokumen->delete();

        LogAudit::catat(
            tindakan: 'hapus_dokumen_orangtua',
            modul: 'buku_induk',
            targetId: $murid->id,
            lama: ['dokumen_id' => $dokId, 'jenis_dokumen' => $labelDok]
        );

        if ($murid->pengguna_id) {
            hapus_cache_badge_murid((int) $murid->pengguna_id);
        }

        return back()->with('sukses', 'Dokumen '.$labelDok.' berhasil dihapus.');
    }
}

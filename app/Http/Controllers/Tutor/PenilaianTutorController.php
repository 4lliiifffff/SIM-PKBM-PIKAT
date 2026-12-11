<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use App\Models\MataPelajaran;
use App\Models\NilaiAkademik;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Services\Akademik\LayananRuangLingkupTutor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenilaianTutorController extends Controller
{
    public function __construct(
        protected LayananRuangLingkupTutor $ruangLingkup
    ) {}

    public function index(): View
    {
        $user = auth()->user();

        $tugasMengajar = $this->ruangLingkup->tugasMengajar($user);
        $progressPenilaian = $this->ruangLingkup->hitungProgressPenilaian($user, $tugasMengajar);

        return view('tutor.nilai', [
            'tugasMengajar' => $tugasMengajar,
            'progressPenilaian' => $progressPenilaian,
        ]);
    }

    public function inputNilai(Rombel $rombel, MataPelajaran $mapel): View
    {
        $isAssigned = DB::table('rombel_mata_pelajaran')
            ->where('rombel_id', $rombel->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->where(function ($q) {
                $q->where('tutor_id', auth()->id())
                    ->orWhereExists(function ($sub) {
                        $sub->select(DB::raw(1))
                            ->from('rombel')
                            ->whereColumn('rombel.id', 'rombel_mata_pelajaran.rombel_id')
                            ->where('rombel.tutor_id', auth()->id());
                    });
            })
            ->exists();

        if (! $isAssigned) {
            abort(403, 'Anda tidak ditugaskan untuk mengajar mata pelajaran ini di kelas tersebut.');
        }

        $rombel->loadMissing('tahunAjaran');

        $raporMurid = RaporAkademik::with('murid')
            ->where('rombel_id', $rombel->id)
            ->where('tahun_ajaran_id', $rombel->tahun_ajaran_id)
            ->get()
            ->filter(fn (RaporAkademik $r) => $r->murid !== null)
            ->sortBy(fn (RaporAkademik $r) => mb_strtolower((string) $r->murid->nama_lengkap))
            ->values();
        $raporSiswa = $raporMurid;

        $existingNilai = NilaiAkademik::whereIn('rapor_akademik_id', $raporMurid->pluck('id'))
            ->where('mata_pelajaran_id', $mapel->id)
            ->get()
            ->keyBy('rapor_akademik_id');

        return view('tutor.nilai_input', [
            'rombel' => $rombel,
            'mapel' => $mapel,
            'raporMurid' => $raporMurid,
            'raporSiswa' => $raporSiswa,
            'existingNilai' => $existingNilai,
        ]);
    }

    public function simpanNilai(Rombel $rombel, MataPelajaran $mapel, Request $request): RedirectResponse
    {
        $isAssigned = DB::table('rombel_mata_pelajaran')
            ->where('rombel_id', $rombel->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->where(function ($q) {
                $q->where('tutor_id', auth()->id())
                    ->orWhereExists(function ($sub) {
                        $sub->select(DB::raw(1))
                            ->from('rombel')
                            ->whereColumn('rombel.id', 'rombel_mata_pelajaran.rombel_id')
                            ->where('rombel.tutor_id', auth()->id());
                    });
            })
            ->exists();

        if (! $isAssigned) {
            abort(403, 'Anda tidak ditugaskan untuk mengajar mata pelajaran ini di kelas tersebut.');
        }

        $request->validate([
            'nilai_pengetahuan' => ['nullable', 'array'],
            'nilai_pengetahuan.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai_keterampilan' => ['nullable', 'array'],
            'nilai_keterampilan.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai_sikap' => ['nullable', 'array'],
            'nilai_sikap.*' => ['nullable', 'string', 'in:A,B,C,D'],
            'deskripsi_capaian' => ['nullable', 'array'],
            'deskripsi_capaian.*' => ['nullable', 'string', 'max:1000'],
        ]);

        $validRaporIds = RaporAkademik::where('rombel_id', $rombel->id)
            ->where('tahun_ajaran_id', $rombel->tahun_ajaran_id)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $nilaiPengetahuan = $request->input('nilai_pengetahuan', []);
        $nilaiKeterampilan = $request->input('nilai_keterampilan', []);
        $nilaiSikap = $request->input('nilai_sikap', []);
        $deskripsiCapaian = $request->input('deskripsi_capaian', []);

        $jumlahTersimpan = 0;
        foreach ($nilaiPengetahuan as $raporId => $pengetahuan) {
            $raporIdInt = (int) $raporId;
            if (! in_array($raporIdInt, $validRaporIds, true)) {
                continue;
            }

            $keterampilan = $nilaiKeterampilan[$raporId] ?? 0;
            $sikap = $nilaiSikap[$raporId] ?? 'B';
            $deskripsi = $deskripsiCapaian[$raporId] ?? '';

            $predikatPengetahuan = NilaiAkademik::HitungPredikat((int) $pengetahuan, $mapel->kkm);
            $predikatKeterampilan = NilaiAkademik::HitungPredikat((int) $keterampilan, $mapel->kkm);

            NilaiAkademik::updateOrCreate(
                [
                    'rapor_akademik_id' => $raporIdInt,
                    'mata_pelajaran_id' => $mapel->id,
                ],
                [
                    'tutor_id' => auth()->id(),
                    'nilai_pengetahuan' => (int) $pengetahuan,
                    'predikat_pengetahuan' => $predikatPengetahuan,
                    'nilai_keterampilan' => (int) $keterampilan,
                    'predikat_keterampilan' => $predikatKeterampilan,
                    'nilai_sikap' => $sikap,
                    'sikap_dalam_mapel' => $sikap,
                    'sikap_antar_mapel' => $sikap,
                    'deskripsi_capaian' => $deskripsi,
                ]
            );
            $jumlahTersimpan++;
        }

        LogAudit::catat(
            tindakan: 'simpan_nilai_rombel_tutor',
            modul: 'akademik',
            targetId: $rombel->id,
            baru: [
                'rombel_id' => $rombel->id,
                'mata_pelajaran_id' => $mapel->id,
                'jumlah_murid_dinilai' => $jumlahTersimpan,
            ]
        );

        return redirect()->route('tutor.nilai')
            ->with('sukses', 'Nilai akhir untuk mata pelajaran '.$mapel->nama_mapel.' di '.$rombel->nama_rombel.' berhasil disimpan.');
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use App\Models\MataPelajaran;
use App\Models\NilaiAkademik;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenilaianTutorController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Ambil daftar kelas dan mapel yang diajar oleh tutor ini atau rombel yang diwalikan
        $tugasMengajar = DB::table('rombel_mata_pelajaran')
            ->join('rombel', 'rombel.id', '=', 'rombel_mata_pelajaran.rombel_id')
            ->join('mata_pelajaran', 'mata_pelajaran.id', '=', 'rombel_mata_pelajaran.mata_pelajaran_id')
            ->join('tahun_ajaran', 'tahun_ajaran.id', '=', 'rombel.tahun_ajaran_id')
            ->where(function ($q) use ($user) {
                $q->where('rombel_mata_pelajaran.tutor_id', $user->id)
                    ->orWhere('rombel.tutor_id', $user->id);
            })
            ->select(
                'rombel.id as rombel_id',
                'rombel.nama_rombel',
                'rombel.program',
                'rombel.tingkat',
                'tahun_ajaran.nama as tahun_ajaran_nama',
                'tahun_ajaran.semester as tahun_ajaran_semester',
                'mata_pelajaran.id as mapel_id',
                'mata_pelajaran.nama_mapel',
                'mata_pelajaran.kode_mapel',
                'mata_pelajaran.kkm'
            )
            ->distinct()
            ->get();

        return view('tutor.nilai', [
            'tugasMengajar' => $tugasMengajar,
        ]);
    }

    public function inputNilai(Rombel $rombel, MataPelajaran $mapel): View
    {
        // Cek penugasan tutor atau wali rombel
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

        // Ambil semua murid terdaftar di rombel tersebut
        $raporMurid = RaporAkademik::with('murid')
            ->where('rombel_id', $rombel->id)
            ->where('tahun_ajaran_id', $rombel->tahun_ajaran_id)
            ->get();
        $raporSiswa = $raporMurid;

        // Ambil nilai akademik yang sudah ada (jika sudah diinput sebelumnya)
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

        foreach ($nilaiPengetahuan as $raporId => $pengetahuan) {
            $raporIdInt = (int) $raporId;
            if (! in_array($raporIdInt, $validRaporIds, true)) {
                continue;
            }

            $keterampilan = $nilaiKeterampilan[$raporId] ?? 0;
            $sikap = $nilaiSikap[$raporId] ?? 'B';
            $deskripsi = $deskripsiCapaian[$raporId] ?? '';

            // Hitung predikat otomatis berdasarkan KKM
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
        }

        LogAudit::catat(
            tindakan: 'simpan_nilai_rombel_tutor',
            modul: 'akademik',
            targetId: $rombel->id,
            baru: [
                'rombel_id' => $rombel->id,
                'mata_pelajaran_id' => $mapel->id,
                'jumlah_murid_dinilai' => count($nilaiPengetahuan),
            ]
        );

        return redirect()->route('tutor.nilai')
            ->with('sukses', 'Nilai akhir untuk mata pelajaran '.$mapel->nama_mapel.' di '.$rombel->nama_rombel.' berhasil disimpan.');
    }
}

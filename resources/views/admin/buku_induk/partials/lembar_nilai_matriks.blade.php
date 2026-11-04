@php
    // Prioritaskan semester yang sedang aktif/dilihat jika $rapor disediakan
    $raporAktif = $rapor ?? null;
    
    // Rapor Ganjil & Genap
    if (!isset($raporGanjil) || !isset($raporGenap)) {
        if ($raporAktif) {
            $tahunAjaranId = $raporAktif->tahun_ajaran_id;
            $namaTahun = $raporAktif->tahunAjaran->nama ?? '';
            $semAktif = strtolower($raporAktif->tahunAjaran->semester ?? '');
            $isAktifGanjil = str_contains($semAktif, '1') || str_contains($semAktif, 'ganjil');

            $koleksiRapor = $murid->rapor ?? collect();
            
            $raporGanjil = $isAktifGanjil 
                ? $raporAktif 
                : $koleksiRapor->first(fn($r) => (str_contains(strtolower($r->tahunAjaran->semester ?? ''), '1') || str_contains(strtolower($r->tahunAjaran->semester ?? ''), 'ganjil')) && ($r->tahun_ajaran_id == $tahunAjaranId || ($r->tahunAjaran->nama ?? '') == $namaTahun));

            $raporGenap = !$isAktifGanjil 
                ? $raporAktif 
                : $koleksiRapor->first(fn($r) => (str_contains(strtolower($r->tahunAjaran->semester ?? ''), '2') || str_contains(strtolower($r->tahunAjaran->semester ?? ''), 'genap')) && ($r->tahun_ajaran_id == $tahunAjaranId || ($r->tahunAjaran->nama ?? '') == $namaTahun));
        } else {
            $raporGanjil = $murid->rapor?->filter(fn($r) => str_contains(strtolower($r->tahunAjaran->semester ?? ''), '1') || str_contains(strtolower($r->tahunAjaran->semester ?? ''), 'ganjil'))->first() ?? $murid->rapor?->first();
            $raporGenap  = $murid->rapor?->filter(fn($r) => str_contains(strtolower($r->tahunAjaran->semester ?? ''), '2') || str_contains(strtolower($r->tahunAjaran->semester ?? ''), 'genap'))->first();
        }
    }

    // Mapel Kelompok A & B disesuaikan dengan program atau rombel murid aktif
    $programMurid = $murid->program_pendidikan;
    $rombelMurid = $raporGanjil?->rombel ?? $raporGenap?->rombel ?? $murid->rombel;
    if ($rombelMurid && $rombelMurid->mataPelajaran->isNotEmpty()) {
        $listMapel = $rombelMurid->mataPelajaran;
    } else {
        $listMapel = \App\Models\MataPelajaran::where('program', $programMurid)->orderBy('urutan')->get();
        if ($listMapel->isEmpty()) {
            $listMapel = \App\Models\MataPelajaran::orderBy('urutan')->get();
        }
    }

    $mapelKelompokA = $listMapel->filter(fn($m) => ($m->kategori ?? 'A') === 'A' || str_contains(strtolower($m->nama_mapel), 'agama') || str_contains(strtolower($m->nama_mapel), 'pancasila') || str_contains(strtolower($m->nama_mapel), 'indonesia') || str_contains(strtolower($m->nama_mapel), 'matematika') || str_contains(strtolower($m->nama_mapel), 'alam') || str_contains(strtolower($m->nama_mapel), 'sosial') || str_contains(strtolower($m->nama_mapel), 'inggris'));
    $mapelKelompokB = $listMapel->filter(fn($m) => ! $mapelKelompokA->contains('id', $m->id));

    // Indikator apakah nilai asesmen riil sudah diinput (bukan 0/dummy)
    $isNilaiValid1 = $raporGanjil?->memiliki_nilai_valid ?? false;
    $isNilaiValid2 = $raporGenap?->memiliki_nilai_valid ?? false;

    // Data Wali Rombel & Pimpinan
    $waliRombel = $raporGanjil?->rombel?->waliTutor ?? $raporGenap?->rombel?->waliTutor ?? $murid->rombel?->waliTutor ?? null;
    $namaPimpinan = $pengaturan['kepala_sekolah'] ?? nama_kepala_sekolah();
    $nipPimpinan  = $pengaturan['nip_kepala'] ?? (nip_kepala_sekolah() ?: '-');
@endphp

<div class="page-sheet page-break">
    
    {{-- Header Lembar Data Nilai Murid Standar Baku Nasional --}}
    <div class="text-center mb-3">
        <h2 class="text-[12pt] font-bold uppercase tracking-tight font-serif">
            DATA NILAI MURID {{ strtoupper($murid->program_pendidikan) }}
        </h2>
        
        <div class="flex justify-between items-start mt-2 text-[9pt] leading-tight px-1 font-serif">
            <div class="text-left space-y-0.5 w-1/2">
                <div class="flex items-baseline">
                    <span class="w-24 font-normal">NAMA MURID</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nama_lengkap }}</span>
                </div>
                <div class="flex items-baseline">
                    <span class="w-24 font-normal">NO INDUK</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nomor_induk ?? $murid->nomor_register }}</span>
                </div>
            </div>
            <div class="text-left space-y-0.5 w-5/12">
                <div class="flex items-baseline">
                    <span class="w-48 font-normal">NO INDUK MURID NASIONAL</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nisn ?? '-' }}</span>
                </div>
                <div class="flex items-baseline">
                    <span class="w-48 font-normal">TAHUN PELAJARAN</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 px-1">{{ $raporGanjil->tahunAjaran->nama ?? ($raporGenap->tahunAjaran->nama ?? ($murid->rombel?->tahunAjaran?->nama ?? '-')) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL MATRIKS DATA NILAI MURID GANDA (SEMESTER 1 & SEMESTER 2) --}}
    <table class="table-matrix text-[7.5pt] leading-tight font-serif">
        <thead>
            <tr class="text-center font-bold bg-slate-50">
                <th class="w-6" rowspan="4">NO</th>
                <th class="text-left w-52" rowspan="4">MATA PELAJARAN</th>
                <th colspan="7" class="border-b">
                    <div class="flex justify-around items-center text-[8pt]">
                        <span>KELAS : {{ $raporGanjil->rombel->nama_rombel ?? ($murid->rombel?->nama_rombel ?? ('Kelas ' . ($murid->tingkat_kelas ?? '-'))) }}</span>
                        <span>SEMESTER : {{ $raporGanjil ? strtoupper($raporGanjil->tahunAjaran->semester ?? '1') : '1' }}</span>
                    </div>
                </th>
                <th colspan="7" class="border-b">
                    <div class="flex justify-around items-center text-[8pt]">
                        <span>KELAS : {{ $raporGenap->rombel->nama_rombel ?? ($raporGanjil->rombel->nama_rombel ?? ($murid->rombel?->nama_rombel ?? ('Kelas ' . ($murid->tingkat_kelas ?? '-')))) }}</span>
                        <span>SEMESTER : {{ $raporGenap ? strtoupper($raporGenap->tahunAjaran->semester ?? '2') : '2' }}</span>
                    </div>
                </th>
            </tr>
            <tr class="text-center font-bold bg-slate-50 text-[7pt]">
                <th colspan="3" class="w-24">NILAI RAPORT</th>
                <th colspan="2" class="w-24">SIKAP SPIRITUAL DAN SOSIAL (KI-1 DAN KI-2)</th>
                <th colspan="2" class="w-12">KET</th>
                <th colspan="3" class="w-24">NILAI RAPORT</th>
                <th colspan="2" class="w-24">SIKAP SPIRITUAL DAN SOSIAL (KI-1 DAN KI-2)</th>
                <th colspan="2" class="w-12">KET</th>
            </tr>
            <tr class="text-center text-[6.5pt] bg-slate-50">
                <th class="w-8" rowspan="2">KKM</th>
                <th class="w-8" rowspan="2">ANGKA</th>
                <th class="w-8" rowspan="2">PRED</th>
                <th class="w-12" rowspan="2">DALAM MAPEL</th>
                <th class="w-12" rowspan="2">ANTAR MAPEL</th>
                <th class="w-6" rowspan="2">S</th>
                <th class="w-6" rowspan="2">P</th>
                <th class="w-8" rowspan="2">KKM</th>
                <th class="w-8" rowspan="2">ANGKA</th>
                <th class="w-8" rowspan="2">PRED</th>
                <th class="w-12" rowspan="2">DALAM MAPEL</th>
                <th class="w-12" rowspan="2">ANTAR MAPEL</th>
                <th class="w-6" rowspan="2">S</th>
                <th class="w-6" rowspan="2">P</th>
            </tr>
        </thead>
        <tbody>
            
            {{-- KELOMPOK A --}}
            <tr class="font-bold bg-slate-100/70">
                <td class="text-center">NO</td>
                <td colspan="15" class="uppercase">KELOMPOK A</td>
            </tr>
            @php $noA = 1; @endphp
            @foreach($mapelKelompokA as $mapel)
                @php
                    $nilaiSmt1 = $raporGanjil?->nilaiAkademik?->firstWhere('mata_pelajaran_id', $mapel->id);
                    $nilaiSmt2 = $raporGenap?->nilaiAkademik?->firstWhere('mata_pelajaran_id', $mapel->id);

                    $adaNilaiSmt1 = $isNilaiValid1 && $nilaiSmt1 && (((float)$nilaiSmt1->nilai_pengetahuan > 0) || ((float)$nilaiSmt1->nilai_keterampilan > 0));
                    $adaNilaiSmt2 = $isNilaiValid2 && $nilaiSmt2 && (((float)$nilaiSmt2->nilai_pengetahuan > 0) || ((float)$nilaiSmt2->nilai_keterampilan > 0));
                @endphp
                <tr>
                    <td class="text-center font-semibold">{{ $noA++ }}</td>
                    <td class="font-medium">{{ $mapel->nama_mapel }}</td>
                    {{-- Smt 1 --}}
                    <td class="text-center">{{ $mapel->kkm ?? 75 }}</td>
                    <td class="text-center font-bold">{{ $adaNilaiSmt1 ? ($nilaiSmt1->nilai_pengetahuan ?: round(($nilaiSmt1->nilai_pengetahuan + $nilaiSmt1->nilai_keterampilan)/2)) : '-' }}</td>
                    <td class="text-center">{{ $adaNilaiSmt1 ? ($nilaiSmt1->predikat_pengetahuan ?: '-') : '-' }}</td>
                    <td class="text-center text-[6pt]">{{ $adaNilaiSmt1 ? ($nilaiSmt1->sikap_dalam_mapel ?: '-') : '-' }}</td>
                    <td class="text-center text-[6pt]">{{ $adaNilaiSmt1 ? ($nilaiSmt1->sikap_antar_mapel ?: '-') : '-' }}</td>
                    <td class="text-center">-</td>
                    <td class="text-center">-</td>
                    {{-- Smt 2 --}}
                    <td class="text-center">{{ $mapel->kkm ?? 75 }}</td>
                    <td class="text-center font-bold">{{ $adaNilaiSmt2 ? ($nilaiSmt2->nilai_pengetahuan ?: round(($nilaiSmt2->nilai_pengetahuan + $nilaiSmt2->nilai_keterampilan)/2)) : '-' }}</td>
                    <td class="text-center">{{ $adaNilaiSmt2 ? ($nilaiSmt2->predikat_pengetahuan ?: '-') : '-' }}</td>
                    <td class="text-center text-[6pt]">{{ $adaNilaiSmt2 ? ($nilaiSmt2->sikap_dalam_mapel ?: '-') : '-' }}</td>
                    <td class="text-center text-[6pt]">{{ $adaNilaiSmt2 ? ($nilaiSmt2->sikap_antar_mapel ?: '-') : '-' }}</td>
                    <td class="text-center">-</td>
                    <td class="text-center">-</td>
                </tr>
            @endforeach

            {{-- KELOMPOK B --}}
            <tr class="font-bold bg-slate-100/70">
                <td class="text-center">NO</td>
                <td colspan="15" class="uppercase">KELOMPOK B</td>
            </tr>
            @php $noB = 1; @endphp
            @foreach($mapelKelompokB as $mapel)
                @php
                    $nilaiSmt1 = $raporGanjil?->nilaiAkademik?->firstWhere('mata_pelajaran_id', $mapel->id);
                    $nilaiSmt2 = $raporGenap?->nilaiAkademik?->firstWhere('mata_pelajaran_id', $mapel->id);

                    $adaNilaiSmt1 = $isNilaiValid1 && $nilaiSmt1 && (((float)$nilaiSmt1->nilai_pengetahuan > 0) || ((float)$nilaiSmt1->nilai_keterampilan > 0));
                    $adaNilaiSmt2 = $isNilaiValid2 && $nilaiSmt2 && (((float)$nilaiSmt2->nilai_pengetahuan > 0) || ((float)$nilaiSmt2->nilai_keterampilan > 0));
                @endphp
                <tr>
                    <td class="text-center font-semibold">{{ $noB++ }}</td>
                    <td class="font-medium">{{ $mapel->nama_mapel }}</td>
                    {{-- Smt 1 --}}
                    <td class="text-center">{{ $mapel->kkm ?? 75 }}</td>
                    <td class="text-center font-bold">{{ $adaNilaiSmt1 ? ($nilaiSmt1->nilai_pengetahuan ?: round(($nilaiSmt1->nilai_pengetahuan + $nilaiSmt1->nilai_keterampilan)/2)) : '-' }}</td>
                    <td class="text-center">{{ $adaNilaiSmt1 ? ($nilaiSmt1->predikat_pengetahuan ?: '-') : '-' }}</td>
                    <td class="text-center text-[6pt]">{{ $adaNilaiSmt1 ? ($nilaiSmt1->sikap_dalam_mapel ?: '-') : '-' }}</td>
                    <td class="text-center text-[6pt]">{{ $adaNilaiSmt1 ? ($nilaiSmt1->sikap_antar_mapel ?: '-') : '-' }}</td>
                    <td class="text-center">-</td>
                    <td class="text-center">-</td>
                    {{-- Smt 2 --}}
                    <td class="text-center">{{ $mapel->kkm ?? 75 }}</td>
                    <td class="text-center font-bold">{{ $adaNilaiSmt2 ? ($nilaiSmt2->nilai_pengetahuan ?: round(($nilaiSmt2->nilai_pengetahuan + $nilaiSmt2->nilai_keterampilan)/2)) : '-' }}</td>
                    <td class="text-center">{{ $adaNilaiSmt2 ? ($nilaiSmt2->predikat_pengetahuan ?: '-') : '-' }}</td>
                    <td class="text-center text-[6pt]">{{ $adaNilaiSmt2 ? ($nilaiSmt2->sikap_dalam_mapel ?: '-') : '-' }}</td>
                    <td class="text-center text-[6pt]">{{ $adaNilaiSmt2 ? ($nilaiSmt2->sikap_antar_mapel ?: '-') : '-' }}</td>
                    <td class="text-center">-</td>
                    <td class="text-center">-</td>
                </tr>
            @endforeach

            {{-- EKSTRA KURIKULER --}}
            <tr class="font-bold bg-slate-100/70">
                <td class="text-center">NO</td>
                <td>EXTRA KURIKULER</td>
                <td colspan="3" class="text-center">NILAI</td>
                <td colspan="4" class="text-center">KETERANGAN</td>
                <td colspan="3" class="text-center">NILAI</td>
                <td colspan="4" class="text-center">KETERANGAN</td>
            </tr>
            @php
                $rawEkskul1 = is_array($raporGanjil?->ekstrakurikuler) ? $raporGanjil->ekstrakurikuler : [];
                $rawEkskul2 = is_array($raporGenap?->ekstrakurikuler) ? $raporGenap->ekstrakurikuler : [];
                $totalEkskul = max(count($rawEkskul1), count($rawEkskul2), 1);
            @endphp
            @for($i = 0; $i < $totalEkskul; $i++)
                @php
                    $eData1 = $rawEkskul1[$i] ?? null;
                    $eData2 = $rawEkskul2[$i] ?? null;
                    $namaEkskul = $eData1['nama'] ?? ($eData2['nama'] ?? '-');
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $namaEkskul }}</td>
                    <td colspan="3" class="text-center font-bold">{{ $eData1['nilai'] ?? '-' }}</td>
                    <td colspan="4" class="text-[6.5pt]">{{ $eData1['keterangan'] ?? '-' }}</td>
                    <td colspan="3" class="text-center font-bold">{{ $eData2['nilai'] ?? '-' }}</td>
                    <td colspan="4" class="text-[6.5pt]">{{ $eData2['keterangan'] ?? '-' }}</td>
                </tr>
            @endfor

            {{-- PRESTASI YANG PERNAH DIRAIH --}}
            <tr class="font-bold bg-slate-100/70">
                <td class="text-center">NO</td>
                <td>PRESTASI YANG PERNAH DI RAIH</td>
                <td colspan="3" class="text-center">NILAI</td>
                <td colspan="4" class="text-center">KETERANGAN</td>
                <td colspan="3" class="text-center">NILAI</td>
                <td colspan="4" class="text-center">KETERANGAN</td>
            </tr>
            @php
                $rawPrestasi1 = is_array($raporGanjil?->prestasi) ? $raporGanjil->prestasi : [];
                $rawPrestasi2 = is_array($raporGenap?->prestasi) ? $raporGenap->prestasi : [];
                $totalPrestasi = max(count($rawPrestasi1), count($rawPrestasi2), 1);
            @endphp
            @for($pr = 0; $pr < $totalPrestasi; $pr++)
                @php
                    $pr1 = $rawPrestasi1[$pr] ?? null;
                    $pr2 = $rawPrestasi2[$pr] ?? null;
                    $namaPrestasi = $pr1['nama'] ?? ($pr2['nama'] ?? '-');
                @endphp
                <tr>
                    <td class="text-center">{{ $pr + 1 }}</td>
                    <td>{{ $namaPrestasi }}</td>
                    <td colspan="3" class="text-center font-bold">{{ $pr1['nilai'] ?? '-' }}</td>
                    <td colspan="4" class="text-[6.5pt]">{{ $pr1['keterangan'] ?? '-' }}</td>
                    <td colspan="3" class="text-center font-bold">{{ $pr2['nilai'] ?? '-' }}</td>
                    <td colspan="4" class="text-[6.5pt]">{{ $pr2['keterangan'] ?? '-' }}</td>
                </tr>
            @endfor

            {{-- AKHLAK DAN KETERAMPILAN --}}
            <tr class="font-bold bg-slate-100/70">
                <td colspan="2" class="text-center">AKHLAK DAN KETERAMPILAN</td>
                <td colspan="3" class="text-center">NILAI</td>
                <td colspan="4" class="text-center">KETERANGAN</td>
                <td colspan="3" class="text-center">NILAI</td>
                <td colspan="4" class="text-center">KETERANGAN</td>
            </tr>
            <tr>
                <td class="text-center">1</td>
                <td>AKHLAK</td>
                <td colspan="3" class="text-center font-bold">{{ $raporGanjil?->akhlak_nilai ?? '-' }}</td>
                <td colspan="4" class="text-[6.5pt]">{{ $raporGanjil?->akhlak_keterangan ?? '-' }}</td>
                <td colspan="3" class="text-center font-bold">{{ $raporGenap?->akhlak_nilai ?? '-' }}</td>
                <td colspan="4" class="text-[6.5pt]">{{ $raporGenap?->akhlak_keterangan ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-center">2</td>
                <td>KETERAMPILAN</td>
                <td colspan="3" class="text-center font-bold">{{ $raporGanjil?->keterampilan_nilai ?? '-' }}</td>
                <td colspan="4" class="text-[6.5pt]">{{ $raporGanjil?->keterampilan_keterangan ?? '-' }}</td>
                <td colspan="3" class="text-center font-bold">{{ $raporGenap?->keterampilan_nilai ?? '-' }}</td>
                <td colspan="4" class="text-[6.5pt]">{{ $raporGenap?->keterampilan_keterangan ?? '-' }}</td>
            </tr>

            {{-- KETIDAKHADIRAN --}}
            <tr class="font-bold bg-slate-100/70">
                <td colspan="2" class="text-center">KETIDAKHADIRAN</td>
                <td colspan="7" class="text-center">SEMESTER I</td>
                <td colspan="7" class="text-center">SEMESTER II</td>
            </tr>
            <tr>
                <td class="text-center">1</td>
                <td>SAKIT</td>
                <td colspan="7" class="text-center font-bold">{{ $raporGanjil ? ($raporGanjil->sakit ?? 0).' HARI' : '- HARI' }}</td>
                <td colspan="7" class="text-center font-bold">{{ $raporGenap ? ($raporGenap->sakit ?? 0).' HARI' : '- HARI' }}</td>
            </tr>
            <tr>
                <td class="text-center">2</td>
                <td>IZIN</td>
                <td colspan="7" class="text-center font-bold">{{ $raporGanjil ? ($raporGanjil->izin ?? 0).' HARI' : '- HARI' }}</td>
                <td colspan="7" class="text-center font-bold">{{ $raporGenap ? ($raporGenap->izin ?? 0).' HARI' : '- HARI' }}</td>
            </tr>
            <tr>
                <td class="text-center">3</td>
                <td>TANPA KETERANGAN</td>
                <td colspan="7" class="text-center font-bold">{{ $raporGanjil ? ($raporGanjil->alpa ?? 0).' HARI' : '- HARI' }}</td>
                <td colspan="7" class="text-center font-bold">{{ $raporGenap ? ($raporGenap->alpa ?? 0).' HARI' : '- HARI' }}</td>
            </tr>

            {{-- KEPUTUSAN HASIL SEMESTER I DAN II --}}
            <tr class="font-bold bg-slate-100/70">
                <td colspan="16" class="text-center">KEPUTUSAN HASIL SEMESTER I DAN II</td>
            </tr>
            @php
                $tingkatAktif = (int) ($murid->tingkat_kelas ?? 0);
                $isTingkatAkhirJenjang = ($tingkatAktif === 12 || $tingkatAktif === 9 || $tingkatAktif === 6);
                
                $keputusanKenaikan = $raporGenap?->kenaikan_keputusan ?? ($raporGanjil?->kenaikan_keputusan ?? null);
                $tujuanKenaikan = $raporGenap?->kenaikan_kelas_tujuan ?? ($raporGanjil?->kenaikan_kelas_tujuan ?? null);

                $teksNaikKelas = '-';
                $teksTinggalKelas = '-';
                $teksKetetapan = 'BELUM DIPUTUSKAN (SEMESTER BERJALAN)';

                if ($isTingkatAkhirJenjang) {
                    if ($keputusanKenaikan === 'Lulus') {
                        $teksKetetapan = 'LULUS DARI SATUAN PENDIDIKAN (TAMAT BELAJAR ' . strtoupper($murid->program_pendidikan) . ')';
                    } elseif ($keputusanKenaikan === 'Belum Lulus') {
                        $teksKetetapan = 'BELUM LULUS';
                    } elseif ($raporGenap) {
                        $teksKetetapan = 'MENUNGGU KELULUSAN AKHIR JENJANG';
                    }
                } else {
                    if ($keputusanKenaikan === 'Naik ke Kelas') {
                        $kelasTujuan = $tujuanKenaikan ?: ($tingkatAktif > 0 ? 'Kelas ' . ($tingkatAktif + 1) : '-');
                        $teksNaikKelas = $kelasTujuan;
                        $teksKetetapan = 'NAIK KE KELAS ' . strtoupper($kelasTujuan);
                    } elseif ($keputusanKenaikan === 'Tinggal di Kelas') {
                        $teksTinggalKelas = $tingkatAktif > 0 ? 'Kelas ' . $tingkatAktif : '-';
                        $teksKetetapan = 'TINGGAL DI KELAS ' . ($tingkatAktif > 0 ? $tingkatAktif : '');
                    }
                }
            @endphp
            <tr>
                <td colspan="2" class="font-bold">KENAIKAN</td>
                <td colspan="14" class="p-2 space-y-1">
                    <div class="flex items-baseline gap-2">
                        <span>NAIK KE KELAS</span>
                        <span>:</span>
                        <span class="dot-fill flex-1 font-bold px-1">
                            {{ $teksNaikKelas }}
                        </span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span>TINGGAL DI KELAS</span>
                        <span>:</span>
                        <span class="dot-fill flex-1 px-1">
                            {{ $teksTinggalKelas }}
                        </span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span>Keputusan Berdasarkan hasil belajar yang dicapai pada semester I dan II Murid ditetapkan :</span>
                        <span class="dot-fill flex-1 font-bold px-1">
                            {{ $teksKetetapan }}
                        </span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <div class="flex items-baseline">
                            <span>Tinggal di kelas</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $teksTinggalKelas }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span>Nilai Ijazah</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">-</span>
                        </div>
                        <div class="flex items-baseline">
                            <span>No. Ijazah</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">-</span>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    {{-- FOOTER PENGESAHAN DOKUMEN NILAI RESMI --}}
    <div class="mt-4 flex justify-between items-end text-[8.5pt] leading-tight px-4 avoid-break font-serif">
        <div class="text-left space-y-1">
            <p>
                TANGGAL : <span class="dot-fill w-12 text-center font-bold">{{ date('d') }}</span>
                BULAN : <span class="dot-fill w-24 text-center font-bold">{{ \Carbon\Carbon::now()->translatedFormat('F') }}</span>
                TAHUN : <span class="dot-fill w-16 text-center font-bold">{{ date('Y') }}</span>
            </p>
            <div class="pt-3">
                <p class="font-bold">Wali Kelas / Rombel :</p>
                <div class="h-12 flex items-center">
                    <span class="text-[7pt] text-slate-400 italic">( Tanda Tangan )</span>
                </div>
                <p class="font-bold underline text-[9pt]">
                    {{ $waliRombel->nama ?? ($raporGanjil->rombel->waliTutor->nama ?? ($raporGenap->rombel->waliTutor->nama ?? '...........................................')) }}
                </p>
                <p class="font-mono-doc text-[8pt]">
                    NUPTK / NIP : {{ $waliRombel->nip ?? ($waliRombel->nuptk ?? '-') }}
                </p>
            </div>
        </div>
        <div class="text-center w-64 space-y-1">
            <p>Mengetahui,</p>
            <p class="font-bold uppercase">Kepala Sekolah :</p>
            <div class="h-14 flex items-center justify-center">
                <span class="text-[7pt] text-slate-400 italic">( Tanda Tangan & Cap Stempel )</span>
            </div>
            <p class="font-bold underline text-[9pt]">
                {{ $namaPimpinan }}
            </p>
            <p class="font-mono-doc text-[8pt]">
                NIP : {{ $nipPimpinan }}
            </p>
        </div>
    </div>

</div>


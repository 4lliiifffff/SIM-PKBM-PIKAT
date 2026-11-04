@php
    $raporItem = $raporItem ?? $rapor ?? null;
    $programMurid = $murid->program_pendidikan;
    
    // Rombel dari rapor item atau murid
    $rombelItem = $raporItem?->rombel ?? $murid->rombel;
    
    if ($rombelItem && $rombelItem->mataPelajaran->isNotEmpty()) {
        $listMapel = $rombelItem->mataPelajaran;
    } else {
        $listMapel = \App\Models\MataPelajaran::where('program', $programMurid)->orderBy('urutan')->get();
        if ($listMapel->isEmpty()) {
            $listMapel = \App\Models\MataPelajaran::orderBy('urutan')->get();
        }
    }

    $mapelKelompokA = $listMapel->filter(fn($m) => ($m->kategori ?? 'A') === 'A' || str_contains(strtolower($m->nama_mapel), 'agama') || str_contains(strtolower($m->nama_mapel), 'pancasila') || str_contains(strtolower($m->nama_mapel), 'indonesia') || str_contains(strtolower($m->nama_mapel), 'matematika') || str_contains(strtolower($m->nama_mapel), 'alam') || str_contains(strtolower($m->nama_mapel), 'sosial') || str_contains(strtolower($m->nama_mapel), 'inggris'));
    $mapelKelompokB = $listMapel->filter(fn($m) => ! $mapelKelompokA->contains('id', $m->id));

    $isNilaiValid = $raporItem?->memiliki_nilai_valid ?? false;

    $waliRombel = $raporItem?->rombel?->waliTutor ?? $murid->rombel?->waliTutor ?? null;
    $namaPimpinan = $pengaturan['kepala_sekolah'] ?? nama_kepala_sekolah();
    $nipPimpinan  = $pengaturan['nip_kepala'] ?? (nip_kepala_sekolah() ?: '-');

    $semesterStr = strtolower($raporItem?->tahunAjaran->semester ?? '1');
    $isGenap = str_contains($semesterStr, '2') || str_contains($semesterStr, 'genap');
    $labelSemester = $isGenap ? '2 (GENAP)' : '1 (GANJIL)';

    $tingkatAktif = (int) ($raporItem?->rombel->tingkat ?? ($murid->tingkat_kelas ?? 0));
    $isTingkatAkhirJenjang = ($tingkatAktif === 12 || $tingkatAktif === 9 || $tingkatAktif === 6);

    $keputusanKenaikan = $raporItem?->kenaikan_keputusan ?? null;
    $tujuanKenaikan = $raporItem?->kenaikan_kelas_tujuan ?? null;

    $teksKeputusan = '-';
    if ($isGenap) {
        if ($isTingkatAkhirJenjang) {
            if ($keputusanKenaikan === 'Lulus') {
                $teksKeputusan = 'LULUS DARI SATUAN PENDIDIKAN (TAMAT BELAJAR ' . strtoupper($murid->program_pendidikan) . ')';
            } elseif ($keputusanKenaikan === 'Belum Lulus') {
                $teksKeputusan = 'BELUM LULUS';
            } else {
                $teksKeputusan = 'MENUNGGU KELULUSAN AKHIR JENJANG';
            }
        } else {
            if ($keputusanKenaikan === 'Naik ke Kelas') {
                $kelasTujuan = $tujuanKenaikan ?: ($tingkatAktif > 0 ? 'Kelas ' . ($tingkatAktif + 1) : '-');
                $teksKeputusan = 'NAIK KE KELAS ' . strtoupper($kelasTujuan);
            } elseif ($keputusanKenaikan === 'Tinggal di Kelas') {
                $teksKeputusan = 'TINGGAL DI KELAS ' . ($tingkatAktif > 0 ? $tingkatAktif : '-');
            } else {
                $teksKeputusan = 'BELUM DIPUTUSKAN (SEMESTER BERJALAN)';
            }
        }
    } else {
        $teksKeputusan = 'Telah menyelesaikan semester I (Ganjil). Pembelajaran dilanjutkan ke semester II (Genap).';
    }
@endphp

<div class="page-sheet page-break">
    
    {{-- Header Lembar Data Nilai Murid Standar Baku Nasional --}}
    <div class="text-center mb-3">
        <h2 class="text-[12pt] font-bold uppercase tracking-tight font-serif">
            DATA NILAI HASIL BELAJAR MURID {{ strtoupper($murid->program_pendidikan) }}
        </h2>
        <p class="text-[8.5pt] font-serif text-slate-700 italic">
            Standar Baku Buku Induk Register Abadi Satuan Pendidikan
        </p>
        
        <div class="flex justify-between items-start mt-2.5 text-[9pt] leading-tight px-1 font-serif">
            <div class="text-left space-y-0.5 w-1/2">
                <div class="flex items-baseline">
                    <span class="w-28 font-normal">NAMA MURID</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nama_lengkap }}</span>
                </div>
                <div class="flex items-baseline">
                    <span class="w-28 font-normal">NO INDUK / REG</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nomor_induk ?? $murid->nomor_register }}</span>
                </div>
                <div class="flex items-baseline">
                    <span class="w-28 font-normal">NISN / NIK</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nisn ?? '-' }} / {{ $murid->nik ?? '-' }}</span>
                </div>
            </div>
            <div class="text-left space-y-0.5 w-5/12">
                <div class="flex items-baseline">
                    <span class="w-36 font-normal">KELAS / TINGKAT</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 font-bold px-1">{{ $raporItem?->rombel?->nama_rombel ?? ('Kelas ' . ($raporItem?->rombel?->tingkat ?? $murid->tingkat_kelas)) }}</span>
                </div>
                <div class="flex items-baseline">
                    <span class="w-36 font-normal">SEMESTER</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 font-bold px-1">{{ $labelSemester }}</span>
                </div>
                <div class="flex items-baseline">
                    <span class="w-36 font-normal">TAHUN PELAJARAN</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 px-1">{{ $raporItem?->tahunAjaran?->nama ?? ($murid->rombel?->tahunAjaran?->nama ?? '-') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL DATA NILAI MATA PELAJARAN SEMESTER TUNGGAL --}}
    <table class="table-matrix text-[7.5pt] leading-tight font-serif mb-2">
        <thead>
            <tr class="text-center font-bold bg-slate-50">
                <th class="w-7" rowspan="2">NO</th>
                <th class="text-left w-56" rowspan="2">MATA PELAJARAN</th>
                <th class="w-10" rowspan="2">KKM</th>
                <th colspan="2" class="w-24 border-b">PENGETAHUAN</th>
                <th colspan="2" class="w-24 border-b">KETERAMPILAN</th>
                <th colspan="2" class="w-28 border-b">SIKAP (KI-1 & KI-2)</th>
                <th class="w-36" rowspan="2">TUTOR PENGAMPU</th>
            </tr>
            <tr class="text-center font-bold bg-slate-50 text-[7pt]">
                <th class="w-12">ANGKA</th>
                <th class="w-12">PRED</th>
                <th class="w-12">ANGKA</th>
                <th class="w-12">PRED</th>
                <th class="w-14">DALAM MAPEL</th>
                <th class="w-14">ANTAR MAPEL</th>
            </tr>
        </thead>
        <tbody>
            
            {{-- KELOMPOK A --}}
            <tr class="font-bold bg-slate-100/70">
                <td class="text-center font-bold">A</td>
                <td colspan="9" class="uppercase">KELOMPOK A (MUATAN UMUM / WAJIB)</td>
            </tr>
            @php $noA = 1; @endphp
            @foreach($mapelKelompokA as $mapel)
                @php
                    $nilai = $raporItem?->nilaiAkademik?->firstWhere('mata_pelajaran_id', $mapel->id);
                    $adaNilai = $isNilaiValid && $nilai && (((float)$nilai->nilai_pengetahuan > 0) || ((float)$nilai->nilai_keterampilan > 0));
                    $namaTutor = $nilai?->tutor?->nama ?? ($mapel->tutor?->nama ?? '-');
                @endphp
                <tr>
                    <td class="text-center font-semibold">{{ $noA++ }}</td>
                    <td class="font-medium">{{ $mapel->nama_mapel }}</td>
                    <td class="text-center">{{ $mapel->kkm ?? 75 }}</td>
                    <td class="text-center font-bold">{{ $adaNilai ? ($nilai->nilai_pengetahuan ?: round(($nilai->nilai_pengetahuan + $nilai->nilai_keterampilan)/2)) : '-' }}</td>
                    <td class="text-center font-semibold">{{ $adaNilai ? ($nilai->predikat_pengetahuan ?: '-') : '-' }}</td>
                    <td class="text-center font-bold">{{ $adaNilai ? ($nilai->nilai_keterampilan ?: '-') : '-' }}</td>
                    <td class="text-center font-semibold">{{ $adaNilai ? ($nilai->predikat_keterampilan ?: '-') : '-' }}</td>
                    <td class="text-center text-[6.5pt]">{{ $adaNilai ? ($nilai->sikap_dalam_mapel ?: '-') : '-' }}</td>
                    <td class="text-center text-[6.5pt]">{{ $adaNilai ? ($nilai->sikap_antar_mapel ?: '-') : '-' }}</td>
                    <td class="text-[7pt] px-1.5">{{ $namaTutor }}</td>
                </tr>
            @endforeach

            {{-- KELOMPOK B --}}
            <tr class="font-bold bg-slate-100/70">
                <td class="text-center font-bold">B</td>
                <td colspan="9" class="uppercase">KELOMPOK B (MUATAN PILIHAN / LOKAL)</td>
            </tr>
            @php $noB = 1; @endphp
            @foreach($mapelKelompokB as $mapel)
                @php
                    $nilai = $raporItem?->nilaiAkademik?->firstWhere('mata_pelajaran_id', $mapel->id);
                    $adaNilai = $isNilaiValid && $nilai && (((float)$nilai->nilai_pengetahuan > 0) || ((float)$nilai->nilai_keterampilan > 0));
                    $namaTutor = $nilai?->tutor?->nama ?? ($mapel->tutor?->nama ?? '-');
                @endphp
                <tr>
                    <td class="text-center font-semibold">{{ $noB++ }}</td>
                    <td class="font-medium">{{ $mapel->nama_mapel }}</td>
                    <td class="text-center">{{ $mapel->kkm ?? 75 }}</td>
                    <td class="text-center font-bold">{{ $adaNilai ? ($nilai->nilai_pengetahuan ?: round(($nilai->nilai_pengetahuan + $nilai->nilai_keterampilan)/2)) : '-' }}</td>
                    <td class="text-center font-semibold">{{ $adaNilai ? ($nilai->predikat_pengetahuan ?: '-') : '-' }}</td>
                    <td class="text-center font-bold">{{ $adaNilai ? ($nilai->nilai_keterampilan ?: '-') : '-' }}</td>
                    <td class="text-center font-semibold">{{ $adaNilai ? ($nilai->predikat_keterampilan ?: '-') : '-' }}</td>
                    <td class="text-center text-[6.5pt]">{{ $adaNilai ? ($nilai->sikap_dalam_mapel ?: '-') : '-' }}</td>
                    <td class="text-center text-[6.5pt]">{{ $adaNilai ? ($nilai->sikap_antar_mapel ?: '-') : '-' }}</td>
                    <td class="text-[7pt] px-1.5">{{ $namaTutor }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- EVALUASI PENUNJANG: EKSTRAKURIKULER, PRESTASI, AKHLAK, KEHADIRAN --}}
    <div class="grid grid-cols-2 gap-2 text-[7.5pt] font-serif mb-2">
        
        {{-- Kolom Kiri: Ekstrakurikuler & Prestasi --}}
        <div class="space-y-2">
            {{-- Ekstrakurikuler --}}
            <table class="table-matrix">
                <thead>
                    <tr class="font-bold bg-slate-100/70">
                        <th class="w-6 text-center">NO</th>
                        <th class="text-left">KEGIATAN EKSTRAKURIKULER</th>
                        <th class="w-12 text-center">NILAI</th>
                        <th class="text-left">KETERANGAN</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $rawEkskul = is_array($raporItem?->ekstrakurikuler) ? $raporItem->ekstrakurikuler : [];
                    @endphp
                    @forelse($rawEkskul as $idx => $ek)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>{{ $ek['nama'] ?? '-' }}</td>
                            <td class="text-center font-bold">{{ $ek['nilai'] ?? '-' }}</td>
                            <td class="text-[6.5pt]">{{ $ek['keterangan'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center italic text-slate-500 py-1">Tidak mengikuti kegiatan ekstrakurikuler.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Prestasi --}}
            <table class="table-matrix">
                <thead>
                    <tr class="font-bold bg-slate-100/70">
                        <th class="w-6 text-center">NO</th>
                        <th class="text-left">PRESTASI YANG DIRAIH</th>
                        <th class="w-12 text-center">NILAI</th>
                        <th class="text-left">KETERANGAN</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $rawPrestasi = is_array($raporItem?->prestasi) ? $raporItem->prestasi : [];
                    @endphp
                    @forelse($rawPrestasi as $idx => $pr)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>{{ $pr['nama'] ?? '-' }}</td>
                            <td class="text-center font-bold">{{ $pr['nilai'] ?? '-' }}</td>
                            <td class="text-[6.5pt]">{{ $pr['keterangan'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center italic text-slate-500 py-1">Belum ada catatan prestasi pada semester ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Kolom Kanan: Akhlak, Keterampilan & Kehadiran --}}
        <div class="space-y-2">
            {{-- Akhlak dan Keterampilan --}}
            <table class="table-matrix">
                <thead>
                    <tr class="font-bold bg-slate-100/70">
                        <th class="text-left" colspan="2">ASPEK PERILAKU</th>
                        <th class="w-12 text-center">NILAI</th>
                        <th class="text-left">KETERANGAN</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center w-6">1</td>
                        <td class="font-semibold w-24">AKHLAK MULIA</td>
                        <td class="text-center font-bold">{{ $raporItem?->akhlak_nilai ?? '-' }}</td>
                        <td class="text-[6.5pt]">{{ $raporItem?->akhlak_keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-center w-6">2</td>
                        <td class="font-semibold w-24">KETERAMPILAN</td>
                        <td class="text-center font-bold">{{ $raporItem?->keterampilan_nilai ?? '-' }}</td>
                        <td class="text-[6.5pt]">{{ $raporItem?->keterampilan_keterangan ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- Rekapitulasi Kehadiran --}}
            <table class="table-matrix">
                <thead>
                    <tr class="font-bold bg-slate-100/70">
                        <th class="text-left" colspan="2">KETIDAKHADIRAN</th>
                        <th class="text-center w-28">JUMLAH HARI</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center w-6">1</td>
                        <td>Sakit</td>
                        <td class="text-center font-bold">{{ $raporItem ? ($raporItem->sakit ?? 0) : '-' }} Hari</td>
                    </tr>
                    <tr>
                        <td class="text-center w-6">2</td>
                        <td>Izin</td>
                        <td class="text-center font-bold">{{ $raporItem ? ($raporItem->izin ?? 0) : '-' }} Hari</td>
                    </tr>
                    <tr>
                        <td class="text-center w-6">3</td>
                        <td>Tanpa Keterangan (Alpa)</td>
                        <td class="text-center font-bold">{{ $raporItem ? ($raporItem->alpa ?? 0) : '-' }} Hari</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    {{-- CATATAN WALI KELAS & KEPUTUSAN HASIL BELAJAR --}}
    <div class="border border-black p-2 text-[7.5pt] font-serif space-y-1 mb-2">
        <div class="flex items-start gap-1">
            <span class="font-bold w-32 flex-shrink-0">CATATAN WALI KELAS:</span>
            <span class="italic flex-1">"{{ $raporItem?->catatan_wali ?: 'Tingkatkan terus ketekunan belajar, kedisiplinan beribadah, dan partisipasi aktif dalam kegiatan pembelajaran mandiri.' }}"</span>
        </div>
        <div class="flex items-start gap-1 pt-0.5 border-t border-black/40">
            <span class="font-bold w-32 flex-shrink-0">KEPUTUSAN HASIL:</span>
            <span class="font-bold uppercase flex-1">{{ $teksKeputusan }}</span>
        </div>
    </div>

    {{-- FOOTER PENGESAHAN DOKUMEN RESMI (3 KOLOM TANDA TANGAN) --}}
    <div class="mt-3 text-[8pt] leading-tight px-2 avoid-break font-serif">
        <div class="text-right mb-2">
            <span>Ditetapkan di: {{ $pengaturan['kota_sekolah'] ?? 'Bandung' }}, Tanggal: {{ $raporItem?->tanggal_terbit ? $raporItem->tanggal_terbit->translatedFormat('d F Y') : \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
        </div>

        <div class="grid grid-cols-3 gap-2 text-center">
            {{-- Kolom 1: Orang Tua / Wali --}}
            <div class="space-y-1">
                <p>Orang Tua / Wali Murid,</p>
                <div class="h-12 flex items-center justify-center">
                    <span class="text-[6.5pt] text-slate-400 italic">( Tanda Tangan )</span>
                </div>
                <p class="font-bold underline text-[8.5pt]">
                    {{ $murid->nama_wali ?? ($murid->nama_ayah ?? ($murid->nama_ibu ?? '...........................................')) }}
                </p>
                <p class="text-[7.5pt] text-slate-600">Orang Tua / Wali</p>
            </div>

            {{-- Kolom 2: Wali Kelas / Rombel --}}
            <div class="space-y-1">
                <p>Wali Kelas / Rombel,</p>
                <div class="h-12 flex items-center justify-center">
                    <span class="text-[6.5pt] text-slate-400 italic">( Tanda Tangan )</span>
                </div>
                <p class="font-bold underline text-[8.5pt]">
                    {{ $waliRombel->nama ?? '...........................................' }}
                </p>
                <p class="font-mono-doc text-[7pt]">
                    NUPTK / NIP: {{ $waliRombel->nip ?? ($waliRombel->nuptk ?? '-') }}
                </p>
            </div>

            {{-- Kolom 3: Kepala Satuan Pendidikan --}}
            <div class="space-y-1">
                <p>Mengetahui,</p>
                <p class="font-bold uppercase text-[7.5pt]">Kepala Satuan Pendidikan :</p>
                <div class="h-10 flex items-center justify-center">
                    <span class="text-[6.5pt] text-slate-400 italic">( Tanda Tangan & Cap Stempel )</span>
                </div>
                <p class="font-bold underline text-[8.5pt]">
                    {{ $namaPimpinan }}
                </p>
                <p class="font-mono-doc text-[7pt]">
                    NIP: {{ $nipPimpinan }}
                </p>
            </div>
        </div>
    </div>

</div>


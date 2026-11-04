@extends('layouts.admin')

@section('judul_halaman', 'e-Raport Hasil Belajar - ' . $murid->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-ink-900 transition-colors">Buku Induk</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.tampil', $murid->id) }}?tab=rapor" class="hover:text-ink-900 transition-colors">{{ $murid->nama_lengkap }}</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Lihat Rapor</span>
    </nav>
@endsection

@section('konten')
    {{-- Action Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 no-print">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-serif italic text-ink-900 tracking-tight">
                    Lembar e-Raport Hasil Belajar
                </h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $rapor->status_rapor === 'terbit' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($rapor->status_rapor === 'semester_berjalan' ? 'bg-sky-50 text-sky-800 border border-sky-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                    {{ $rapor->label_status_rapor }}
                </span>
            </div>
            <p class="text-xs text-muted-600 font-medium mt-1">
                Laporan capaian hasil belajar resmi untuk dicetak atau diunduh sebagai PDF.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-4 py-2 bg-ink-900 hover:bg-ink-800 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs inline-flex items-center gap-2">
                <x-komponen.ikon nama="printer" kelas="w-4 h-4" /> Cetak Rapor (PDF)
            </button>
            <a href="{{ route('admin.buku_induk.rapor.edit', [$murid->id, $rapor->id]) }}"
               class="px-4 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all">
                Edit Nilai Rapor
            </a>
            <a href="{{ route('admin.buku_induk.tampil', $murid->id) }}?tab=rapor"
               class="px-3 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all">
                ← Kembali
            </a>
        </div>
    </div>

    @if($rapor->status_rapor === 'semester_berjalan')
        <div class="p-4 bg-sky-50 border border-sky-200 rounded-2xl text-sky-950 text-xs flex items-start gap-3 max-w-4xl mx-auto mb-6 no-print">
            <span class="text-base flex-shrink-0">ℹ️</span>
            <div>
                <strong class="font-bold text-sky-900 block text-sm">Status: Semester Berjalan (Menunggu UAS)</strong>
                Murid baru atau semester aktif belum memiliki nilai asesmen sumatif / Ujian Akhir Semester (seluruh nilai masih 0). Lembar rapor ini berstatus draf internal dan belum diterbitkan ke portal murid hingga seluruh penilaian mata pelajaran diinput.
            </div>
        </div>
    @endif

    {{-- PRINT AREA / RAPORT TEMPLATE --}}
    <div class="bg-white p-8 sm:p-12 border border-surface-border rounded-2xl shadow-xs max-w-4xl mx-auto print:border-none print:p-0 print:shadow-none" id="rapor-cetak">
        {{-- Kop Surat Lembaga (Hanya muncul saat cetak jika dikehendaki, atau default tampil minimalis) --}}
        <div class="text-center pb-6 border-b-2 border-double border-ink-900 mb-8">
            <h2 class="text-lg font-bold text-ink-900 uppercase tracking-wide">{{ setting('nama_lembaga', 'PKBM PINTAR BERBAKAT') }}</h2>
            <p class="text-[10px] text-muted-600 font-semibold mt-0.5">{{ setting('alamat_lembaga', 'Jl. Pendidikan No. 1, Kota Adm. Jakarta Selatan') }}</p>
            <p class="text-[9px] text-muted-400 font-mono mt-0.5">Telepon: {{ setting('wa_admin_phone', '081234567890') }} | Email: info@simpikat.test</p>
        </div>

        {{-- Judul e-Raport --}}
        <div class="text-center mb-8">
            <h3 class="text-sm font-bold uppercase tracking-widest text-ink-900">LAPORAN CAPAIAN KOMPETENSI MURID</h3>
            <p class="text-xs text-muted-600 font-semibold mt-1">Tahun Pelajaran: {{ $rapor->tahunAjaran->nama }} - Semester {{ ucfirst($rapor->tahunAjaran->semester) }}</p>
        </div>

        {{-- Informasi Biodata --}}
        <div class="flex justify-between items-start gap-8 mb-8 pb-6 border-b border-surface-border">
            <div class="grid grid-cols-2 gap-x-8 gap-y-2.5 text-xs text-ink-900 flex-1">
                <div class="space-y-1.5">
                    <div class="flex"><span class="w-32 font-bold">Nama Lengkap</span><span class="mr-2">:</span><span class="font-semibold">{{ $murid->nama_lengkap }}</span></div>
                    <div class="flex"><span class="w-32 font-bold">Nomor Register</span><span class="mr-2">:</span><span class="font-mono">{{ $murid->nomor_register }}</span></div>
                    <div class="flex"><span class="w-32 font-bold">NISN / NIK</span><span class="mr-2">:</span><span class="font-mono">{{ $murid->nisn ?? '-' }} / {{ $murid->nik ?? '-' }}</span></div>
                </div>
                <div class="space-y-1.5">
                    <div class="flex"><span class="w-32 font-bold">Rombongan Belajar</span><span class="mr-2">:</span><span>{{ $rapor->rombel->nama_rombel }}</span></div>
                    <div class="flex"><span class="w-32 font-bold">Program Pendidikan</span><span class="mr-2">:</span><span>{{ $rapor->rombel->program }}</span></div>
                    <div class="flex"><span class="w-32 font-bold">Tingkat Kelas</span><span class="mr-2">:</span><span>Kelas {{ $murid->tingkat_kelas }}</span></div>
                </div>
            </div>
            @if($murid->pasfoto_url)
                <div class="w-18 h-24 border border-slate-300 p-0.5 rounded-sm bg-white flex-shrink-0 no-print-photo">
                    <img src="{{ asset('storage/' . $murid->pasfoto_url) }}" alt="Pasfoto" class="w-full h-full object-cover">
                </div>
            @endif
        </div>

        {{-- Tabel Capaian Nilai --}}
        <div class="mb-8">
            <h4 class="text-xs font-bold uppercase tracking-wider text-ink-900 mb-3">A. NILAI AKADEMIS MATA PELAJARAN</h4>
            {{-- Tampilan Desktop & Cetak: Format Tabular Standar Resmi --}}
            <div class="hidden md:block print:block overflow-x-auto">
                <table class="w-full text-left text-xs border border-slate-300 border-collapse">
                <thead class="bg-slate-50">
                    <tr class="divide-x divide-slate-300 border-b border-slate-300">
                        <th class="px-3 py-2 text-center w-8">No</th>
                        <th class="px-4 py-2">Mata Pelajaran</th>
                        <th class="px-3 py-2 text-center w-16">KKM</th>
                        <th class="px-3 py-2 text-center w-24" colspan="2">Pengetahuan</th>
                        <th class="px-3 py-2 text-center w-24" colspan="2">Keterampilan</th>
                        <th class="px-3 py-2 text-center w-28" colspan="2">Sikap KI-1 & KI-2</th>
                    </tr>
                    <tr class="divide-x divide-slate-300 border-b border-slate-300 text-[9px] font-bold uppercase tracking-wider text-muted-600">
                        <td colspan="3"></td>
                        <td class="px-2 py-1 text-center w-12">Angka</td>
                        <td class="px-2 py-1 text-center w-12">Pred</td>
                        <td class="px-2 py-1 text-center w-12">Angka</td>
                        <td class="px-2 py-1 text-center w-12">Pred</td>
                        <td class="px-2 py-1 text-center w-14">Dalam Mapel</td>
                        <td class="px-2 py-1 text-center w-14">Antar Mapel</td>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-300">
                    @forelse($rapor->nilaiAkademik as $idx => $nilai)
                        <tr class="divide-x divide-slate-300 hover:bg-slate-50/30">
                            <td class="px-3 py-2.5 text-center font-mono font-medium">{{ $idx + 1 }}</td>
                            <td class="px-4 py-2.5">
                                <div class="font-bold text-ink-900">{{ $nilai->mataPelajaran->nama_mapel }}</div>
                                <div class="text-[9px] text-muted-600 font-mono mt-0.5">Tutor: {{ $nilai->tutor->nama ?? 'Pengajar Rombel' }}</div>
                            </td>
                            <td class="px-3 py-2.5 text-center font-bold">{{ $nilai->mataPelajaran->kkm }}</td>
                            <td class="px-3 py-2.5 text-center font-semibold text-ink-900">{{ $nilai->nilai_pengetahuan }}</td>
                            <td class="px-3 py-2.5 text-center font-bold text-slate-800">{{ $nilai->predikat_pengetahuan }}</td>
                            <td class="px-3 py-2.5 text-center font-semibold text-ink-900">{{ $nilai->nilai_keterampilan }}</td>
                            <td class="px-3 py-2.5 text-center font-bold text-slate-800">{{ $nilai->predikat_keterampilan }}</td>
                            <td class="px-3 py-2.5 text-center font-bold">{{ $nilai->sikap_dalam_mapel }}</td>
                            <td class="px-3 py-2.5 text-center font-bold">{{ $nilai->sikap_antar_mapel }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-6 text-center text-muted-400 font-semibold">Belum ada nilai mata pelajaran yang diinput.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>

            {{-- Tampilan Mobile: Kartu Mata Pelajaran (Table-to-Card Pattern) --}}
            <div class="block md:hidden print:hidden space-y-3">
                @forelse($rapor->nilaiAkademik as $idx => $nilai)
                    <div class="p-4 bg-white rounded-2xl border border-slate-200 shadow-xs space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg bg-navy-50 text-navy-800 font-bold font-mono text-xs flex items-center justify-center border border-navy-100">
                                    {{ $idx + 1 }}
                                </span>
                                <div>
                                    <h5 class="font-bold text-slate-900 text-sm leading-snug">{{ $nilai->mataPelajaran->nama_mapel }}</h5>
                                    <div class="text-[10px] text-slate-400 font-mono">Tutor: {{ $nilai->tutor->nama ?? 'Pengajar Rombel' }}</div>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                KKM: {{ $nilai->mataPelajaran->kkm }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs py-2 px-3 bg-slate-50 rounded-xl border border-slate-100">
                            <div>
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Pengetahuan</span>
                                <div class="mt-0.5">
                                    <span class="font-black text-slate-900 text-sm font-mono">{{ $nilai->nilai_pengetahuan }}</span>
                                    <span class="text-[11px] font-bold text-slate-600 ml-1">({{ $nilai->predikat_pengetahuan }})</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Keterampilan</span>
                                <div class="mt-0.5">
                                    <span class="font-black text-slate-900 text-sm font-mono">{{ $nilai->nilai_keterampilan }}</span>
                                    <span class="text-[11px] font-bold text-slate-600 ml-1">({{ $nilai->predikat_keterampilan }})</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-100 text-slate-600">
                            <span>Sikap dalam Mapel: <strong class="text-slate-900">{{ $nilai->sikap_dalam_mapel }}</strong></span>
                            <span>Antar Mapel: <strong class="text-slate-900">{{ $nilai->sikap_antar_mapel }}</strong></span>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400 text-xs bg-white rounded-2xl border border-slate-200">
                        Belum ada nilai mata pelajaran yang diinput.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Ekstrakurikuler --}}
        <div class="mb-8">
            <h4 class="text-xs font-bold uppercase tracking-wider text-ink-900 mb-3">B. KEGIATAN EKSTRAKURIKULER</h4>
            {{-- Tampilan Desktop & Cetak: Format Tabular Standar Resmi --}}
            <div class="hidden md:block print:block overflow-x-auto">
                <table class="w-full text-left text-xs border border-slate-300 border-collapse">
                <thead class="bg-slate-50">
                    <tr class="divide-x divide-slate-300 border-b border-slate-300">
                        <th class="px-3 py-2 text-center w-8">No</th>
                        <th class="px-4 py-2 w-72">Kegiatan Ekstrakurikuler</th>
                        <th class="px-3 py-2 text-center w-24">Nilai</th>
                        <th class="px-4 py-2">Keterangan / Keterlibatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-300">
                    @if($rapor->ekstrakurikuler && is_array($rapor->ekstrakurikuler) && count($rapor->ekstrakurikuler) > 0)
                        @foreach($rapor->ekstrakurikuler as $idx => $ek)
                            <tr class="divide-x divide-slate-300">
                                <td class="px-3 py-2 text-center font-mono">{{ $idx + 1 }}</td>
                                <td class="px-4 py-2 font-semibold text-ink-900">{{ $ek['nama'] }}</td>
                                <td class="px-3 py-2 text-center font-bold">{{ $ek['nilai'] }}</td>
                                <td class="px-4 py-2 font-medium">{{ $ek['keterangan'] }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-muted-400 font-medium">Tidak mengikuti kegiatan ekstrakurikuler.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Prestasi Rapor --}}
        <div class="mb-8">
            <h4 class="text-xs font-bold uppercase tracking-wider text-ink-900 mb-3">C. PRESTASI YANG PERNAH DIRAIH</h4>
            {{-- Tampilan Desktop & Cetak: Format Tabular Standar Resmi --}}
            <div class="hidden md:block print:block overflow-x-auto">
                <table class="w-full text-left text-xs border border-slate-300 border-collapse">
                <thead class="bg-slate-50">
                    <tr class="divide-x divide-slate-300 border-b border-slate-300">
                        <th class="px-3 py-2 text-center w-8">No</th>
                        <th class="px-4 py-2 w-72">Prestasi yang Diraih</th>
                        <th class="px-3 py-2 text-center w-24">Nilai</th>
                        <th class="px-4 py-2">Keterangan / Tingkat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-300">
                    @if($rapor->prestasi && is_array($rapor->prestasi) && count($rapor->prestasi) > 0)
                        @foreach($rapor->prestasi as $idx => $pr)
                            <tr class="divide-x divide-slate-300">
                                <td class="px-3 py-2 text-center font-mono">{{ $idx + 1 }}</td>
                                <td class="px-4 py-2 font-semibold text-ink-900">{{ $pr['nama'] }}</td>
                                <td class="px-3 py-2 text-center font-bold">{{ $pr['nilai'] }}</td>
                                <td class="px-4 py-2 font-medium">{{ $pr['keterangan'] }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-muted-400 font-medium">Belum ada catatan prestasi untuk semester ini.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Akhlak, Keterampilan Non-Akademis, Kehadiran --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            {{-- Perilaku & Karakter --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border border-slate-300 border-collapse h-full">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-300">
                            <th class="px-4 py-2" colspan="3">D. PERILAKU & SIKAP MANDIRI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-300">
                        <tr class="divide-x divide-slate-300">
                            <td class="px-4 py-2.5 font-bold w-32 text-ink-900">1. Akhlak mulia</td>
                            <td class="px-3 py-2.5 text-center font-bold w-16">{{ $rapor->akhlak_nilai ?? 'B' }}</td>
                            <td class="px-4 py-2.5 text-muted-600 font-medium">{{ $rapor->akhlak_keterangan ?? 'Sangat baik dan sopan.' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-300">
                            <td class="px-4 py-2.5 font-bold w-32 text-ink-900">2. Keterampilan</td>
                            <td class="px-3 py-2.5 text-center font-bold w-16">{{ $rapor->keterampilan_nilai ?? 'B' }}</td>
                            <td class="px-4 py-2.5 text-muted-600 font-medium">{{ $rapor->keterampilan_keterangan ?? 'Aktif berpartisipasi.' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Rekap Absensi & Butir 16 BAN-PDM --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border border-slate-300 border-collapse h-full">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-300">
                            <th class="px-4 py-2" colspan="2">E. REKAPITULASI KEHADIRAN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-300">
                        <tr class="divide-x divide-slate-300 bg-emerald-50/40">
                            <td class="px-4 py-2 w-48 font-semibold text-ink-900">1. Hadir</td>
                            <td class="px-4 py-2 font-bold font-mono text-emerald-800">{{ $rapor->hadir ?? 0 }} Hari</td>
                        </tr>
                        <tr class="divide-x divide-slate-300">
                            <td class="px-4 py-2 w-48 font-semibold text-ink-900">2. Sakit</td>
                            <td class="px-4 py-2 font-bold font-mono">{{ $rapor->sakit ?? 0 }} Hari</td>
                        </tr>
                        <tr class="divide-x divide-slate-300">
                            <td class="px-4 py-2 w-48 font-semibold text-ink-900">3. Izin</td>
                            <td class="px-4 py-2 font-bold font-mono">{{ $rapor->izin ?? 0 }} Hari</td>
                        </tr>
                        <tr class="divide-x divide-slate-300">
                            <td class="px-4 py-2 w-48 font-semibold text-ink-900">4. Tanpa Keterangan (Alpa)</td>
                            <td class="px-4 py-2 font-bold font-mono text-rose-700">{{ $rapor->alpa ?? 0 }} Hari</td>
                        </tr>
                        <tr class="divide-x divide-slate-300 bg-slate-50 font-bold">
                            <td class="px-4 py-2 w-48 text-ink-900">Tingkat Kehadiran Murid</td>
                            <td class="px-4 py-2 font-mono text-indigo-900">
                                @if($rapor->total_hari_efektif > 0)
                                    {{ $rapor->persentase_kehadiran }}% 
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $rapor->persentase_kehadiran >= 85 ? 'bg-emerald-100 text-emerald-800' : ($rapor->persentase_kehadiran >= 70 ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800') }}">
                                        {{ $rapor->predikat_kehadiran }}
                                    </span>
                                @else
                                    <span class="text-muted-500 font-normal italic text-[11px]">- (Belum ada hari efektif)</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Catatan Wali & Kenaikan --}}
        <div class="border border-slate-300 p-5 rounded-lg text-xs space-y-4 mb-8">
            <div>
                <span class="font-bold text-ink-900 uppercase tracking-wider block mb-1">Catatan Wali Kelas:</span>
                <p class="text-slate-600 font-medium italic leading-relaxed">"{{ $rapor->catatan_wali ?? 'Pertahankan prestasi belajar Anda, tetap tekun, dan aktif berdiskusi.' }}"</p>
            </div>

            @if($rapor->kenaikan_keputusan)
                <div class="pt-4 border-t border-slate-200">
                    <span class="font-bold text-ink-900 uppercase tracking-wider block mb-1">Keputusan Akhir Semester / Tahun Ajaran:</span>
                    <p class="font-bold text-slate-800 text-sm">
                        {{ $rapor->kenaikan_keputusan }}
                        @if($rapor->kenaikan_kelas_tujuan)
                            <span class="underline">{{ $rapor->kenaikan_kelas_tujuan }}</span>
                        @endif
                    </p>
                    @if($rapor->kenaikan_tanggal)
                        <span class="text-[10px] text-muted-600 font-medium mt-0.5 block">Ditetapkan Tanggal: {{ $rapor->kenaikan_tanggal->translatedFormat('d F Y') }}</span>
                    @endif
                </div>
            @endif
        </div>

        {{-- Tanda Tangan --}}
        <div class="grid grid-cols-3 gap-4 text-xs text-ink-900 mt-12 text-center pt-6">
            <div>
                <p class="mb-16">Orang Tua / Wali Murid,</p>
                <p class="font-bold border-b border-ink-900 inline-block px-8">...........................................</p>
            </div>
            <div>
                <p class="mb-16">Wali Kelas / Rombel,</p>
                <p class="font-bold border-b border-ink-900 inline-block px-6">{{ $rapor->rombel->waliTutor->nama ?? '...........................................' }}</p>
            </div>
            <div>
                <p class="mb-16">Kepala PKBM,</p>
                <p class="font-bold border-b border-ink-900 inline-block px-6">Kepala PKBM Pintar Berbakat</p>
            </div>
        </div>
    </div>


@endsection

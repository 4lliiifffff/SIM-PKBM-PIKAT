@extends('layouts.admin')

@section('judul_halaman', 'Kehadiran & Absensi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Kehadiran</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
            Rekapitulasi Kehadiran
        </h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            Pantau riwayat presensi dan kehadiran belajar putra/putri Anda.
        </p>
    </div>

    {{-- Child Selector (Jika Ada Lebih Dari 1 Anak) --}}
    @if($anakList->count() > 1)
        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs mb-8 flex flex-wrap items-center gap-3">
            <span class="text-xs font-bold text-muted-400 uppercase tracking-wider">Pilih Anak:</span>
            <div class="flex flex-wrap gap-2">
                @foreach($anakList as $a)
                    <a href="{{ route('orangtua.kehadiran', ['anak_id' => $a->id]) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ ($selectedAnak && $selectedAnak->id === $a->id) ? 'bg-ink-900 text-white shadow-xs' : 'bg-surface-base text-ink-900 hover:bg-surface-muted border border-surface-border' }}">
                        {{ $a->nama_lengkap }} ({{ $a->program_pendidikan }})
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if(!$selectedAnak)
        <div class="bg-white rounded-2xl border border-surface-border p-12 text-center shadow-xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-4 text-muted-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <h2 class="text-lg font-bold text-ink-900 mb-2">Belum Ada Data Anak</h2>
            <p class="text-xs text-muted-600 leading-relaxed mb-6">
                Belum ada data anak aktif yang terhubung dengan akun Anda.
            </p>
            <a href="{{ route('orangtua.pendaftaran') }}" class="btn-primary w-full justify-center">
                <span>Daftarkan Anak Baru</span>
            </a>
        </div>
    @else
        @php
            $totalHadir = $raporList->sum('hadir');
            $totalSakit = $raporList->sum('sakit');
            $totalIzin  = $raporList->sum('izin');
            $totalAlpa  = $raporList->sum('alpa');
            $totalHari  = $totalHadir + $totalSakit + $totalIzin + $totalAlpa;
            $persentase = $totalHari > 0 ? round(($totalHadir / $totalHari) * 100) : 100;
        @endphp

        {{-- Kartu Ringkasan Metrik Presensi --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
                <div class="text-3xl sm:text-4xl font-black text-emerald-600 font-mono">{{ $persentase }}%</div>
                <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-2">Tingkat Kehadiran</div>
            </div>
            <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
                <div class="text-3xl sm:text-4xl font-black text-ink-900 font-mono">{{ $totalHadir }}</div>
                <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-2">Total Hari Hadir</div>
            </div>
            <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
                <div class="text-3xl sm:text-4xl font-black text-amber-600 font-mono">{{ $totalIzin + $totalSakit }}</div>
                <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-2">Izin & Sakit</div>
            </div>
            <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
                <div class="text-3xl sm:text-4xl font-black text-rose-600 font-mono">{{ $totalAlpa }}</div>
                <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-2">Tanpa Keterangan (Alpa)</div>
            </div>
        </div>

        {{-- Tabel Riwayat Kehadiran per Semester --}}
        <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
            <div class="px-6 py-5 border-b border-surface-border flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-ink-900 text-base">Riwayat Presensi per Semester</h3>
                    <p class="text-xs text-muted-600 mt-0.5">Siswa: {{ $selectedAnak->nama_lengkap }} ({{ $selectedAnak->program_pendidikan }})</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-muted-600 border-collapse">
                    <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                        <tr>
                            <th class="px-6 py-3.5">Tahun Ajaran</th>
                            <th class="px-6 py-3.5">Semester</th>
                            <th class="px-6 py-3.5 text-center">Hadir</th>
                            <th class="px-6 py-3.5 text-center">Sakit</th>
                            <th class="px-6 py-3.5 text-center">Izin</th>
                            <th class="px-6 py-3.5 text-center">Alpa</th>
                            <th class="px-6 py-3.5 text-right">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($raporList as $r)
                            @php
                                $subTotal = ($r->hadir ?? 0) + ($r->sakit ?? 0) + ($r->izin ?? 0) + ($r->alpa ?? 0);
                                $subPct   = $subTotal > 0 ? round((($r->hadir ?? 0) / $subTotal) * 100) : 100;
                            @endphp
                            <tr class="hover:bg-surface-subtle transition-colors">
                                <td class="px-6 py-4 font-bold text-ink-900">
                                    {{ $r->tahunAjaran->nama ?? '-' }}
                                </td>
                                <td class="px-6 py-4 capitalize font-medium text-ink-900">
                                    {{ $r->tahunAjaran->semester ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-emerald-600">
                                    {{ $r->hadir ?? 0 }}
                                </td>
                                <td class="px-6 py-4 text-center font-semibold text-amber-600">
                                    {{ $r->sakit ?? 0 }}
                                </td>
                                <td class="px-6 py-4 text-center font-semibold text-blue-600">
                                    {{ $r->izin ?? 0 }}
                                </td>
                                <td class="px-6 py-4 text-center font-semibold text-rose-600">
                                    {{ $r->alpa ?? 0 }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="inline-flex items-center gap-1 font-bold text-ink-900 font-mono text-xs">
                                        {{ $subPct }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-muted-400 font-medium">
                                    Belum ada catatan presensi semester untuk siswa ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

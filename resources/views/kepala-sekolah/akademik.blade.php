@extends('layouts.admin')

@section('judul_halaman', 'Pemantauan Akademik & Rombel')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Pemantauan Akademik</span>
    </nav>
@endsection

@section('konten')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-ink-900">Pemantauan Akademik & Rombongan Belajar</h2>
            <p class="text-xs text-muted-600 mt-0.5">
                Tahun Ajaran Aktif: <strong class="text-ink-900">{{ $tahunAjaranAktif->nama ?? 'Belum Ditentukan' }}</strong>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-800 border border-indigo-200">
                Total {{ $totalMurid }} Warga Belajar
            </span>
        </div>
    </div>

    {{-- Daftar Rombongan Belajar --}}
    <div class="space-y-4">
        {{-- Desktop Table --}}
        <div class="hidden md:block bg-white rounded-3xl border border-surface-border overflow-hidden shadow-xs">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-surface-border bg-slate-50/75 text-muted-500 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-4">Nama Rombel</th>
                        <th class="py-3.5 px-4">Program Pendidikan</th>
                        <th class="py-3.5 px-4">Tingkat Kelas</th>
                        <th class="py-3.5 px-4">Wali Kelas / Tutor</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Murid</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($rombelList as $rombel)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 font-bold text-ink-900">{{ $rombel->nama_rombel }}</td>
                            <td class="py-3.5 px-4 text-muted-600">{{ $rombel->programPendidikan->nama_program ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-mono font-medium">Kelas {{ $rombel->tingkat_kelas }}</td>
                            <td class="py-3.5 px-4 text-muted-600">{{ $rombel->waliKelas->nama ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-ink-900 font-mono">
                                    {{ $rombel->pesertaDidik->count() }} Murid
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-muted-500">Belum ada data rombongan belajar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden space-y-3">
            @forelse($rombelList as $rombel)
                <div class="p-4 bg-white border border-surface-border rounded-2xl shadow-xs space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-ink-900 text-sm">{{ $rombel->nama_rombel }}</span>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-ink-900 font-mono">
                            {{ $rombel->pesertaDidik->count() }} Murid
                        </span>
                    </div>
                    <div class="text-xs text-muted-600 space-y-1">
                        <div>Program: <span class="text-ink-900 font-medium">{{ $rombel->programPendidikan->nama_program ?? '-' }}</span></div>
                        <div>Tingkat: <span class="font-mono text-ink-900">Kelas {{ $rombel->tingkat_kelas }}</span></div>
                        <div>Wali Kelas: <span class="text-ink-900 font-medium">{{ $rombel->waliKelas->nama ?? '-' }}</span></div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center bg-white border border-surface-border rounded-2xl text-xs text-muted-500">
                    Belum ada data rombongan belajar.
                </div>
            @endforelse
        </div>
    </div>
@endsection

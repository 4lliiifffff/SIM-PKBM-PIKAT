@extends('layouts.admin')

@section('judul_halaman', 'Kelola Mapel Rombel')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.akademik.index') }}" class="hover:text-ink-900 transition-colors">Akademik & Rombel</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Kelola Mapel</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
            Kelola Mata Pelajaran Rombel
        </h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            Tentukan mata pelajaran aktif untuk kelas ini dan tunjuk tutor pengajarnya.
        </p>
    </div>

    {{-- Detail Rombel Card --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-surface-border p-6 shadow-xs">
                <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                    Informasi Kelas
                </h3>
                <div class="space-y-4">
                    <div>
                        <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Nama Rombongan Belajar</span>
                        <span class="text-sm font-semibold text-ink-900">{{ $rombel->nama_rombel }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Paket / Program</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info inline-block mt-1">{{ $rombel->program }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Tingkat Kelas</span>
                        <span class="text-sm font-semibold text-ink-900">Kelas {{ $rombel->tingkat }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Semester / Tahun Ajaran</span>
                        <span class="text-sm font-semibold text-muted-600">{{ $rombel->tahunAjaran->kode ?? '-' }} ({{ $rombel->tahunAjaran->semester }})</span>
                    </div>
                    @if($rombel->waliTutor)
                        <div>
                            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Wali Rombel</span>
                            <span class="text-sm font-semibold text-ink-900">{{ $rombel->waliTutor->nama }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Form Pemetaan Mapel --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
                <div class="px-6 py-5 border-b border-surface-border">
                    <h3 class="font-bold text-ink-900 text-base">Daftar Mata Pelajaran & Tutor Pengajar</h3>
                </div>

                <form action="{{ route('admin.akademik.rombel.mapel.save', $rombel->id) }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <div x-data="{ mapelStatus: {}, isMobile: window.innerWidth < 768 }" @resize.window="isMobile = window.innerWidth < 768">
                        {{-- TAMPILAN DESKTOP (TABEL) --}}
                        <fieldset :disabled="isMobile" class="hidden md:block overflow-x-auto -mx-6 border-0 p-0 m-0 min-w-0">
                            <table class="w-full text-left text-sm text-muted-600">
                                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                                    <tr>
                                        <th class="px-6 py-3.5 w-12 text-center">Aktif</th>
                                        <th class="px-6 py-3.5">Mata Pelajaran</th>
                                        <th class="px-6 py-3.5 w-64">Tutor Pengajar</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-surface-border">
                                    @forelse($mataPelajaran as $m)
                                        @php
                                            $isMapped = array_key_exists($m->id, $mappedMapel);
                                            $tutorId = $isMapped ? $mappedMapel[$m->id] : null;
                                        @endphp
                                        <tr class="hover:bg-surface-subtle transition-colors" x-init="mapelStatus[{{ $m->id }}] = {{ $isMapped ? 'true' : 'false' }}">
                                            <td class="px-6 py-4 text-center">
                                                <input type="checkbox" name="mapel[]" value="{{ $m->id }}" 
                                                       x-model="mapelStatus[{{ $m->id }}]"
                                                       class="w-4.5 h-4.5 text-navy-800 border-surface-border rounded focus:ring-navy-800">
                                            </td>
                                            <td class="px-6 py-4 font-semibold text-ink-900">
                                                <div>{{ $m->nama_mapel }}</div>
                                                <div class="text-[10px] text-muted-400 font-mono mt-0.5">{{ $m->kode_mapel }} · KKM: {{ $m->kkm }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <select name="tutor_{{ $m->id }}" 
                                                        :disabled="!mapelStatus[{{ $m->id }}]"
                                                        class="w-full px-3 py-2 border border-surface-border rounded-xl text-xs bg-white text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none disabled:bg-surface-muted disabled:text-muted-400 disabled:cursor-not-allowed transition-all duration-300 font-medium min-h-[44px]">
                                                    <option value="">-- Pilih Tutor Pengajar --</option>
                                                    @foreach($tutors as $tutor)
                                                        <option value="{{ $tutor->id }}" {{ $tutorId == $tutor->id ? 'selected' : '' }}>
                                                            {{ $tutor->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-8 text-center text-muted-400 font-medium">Belum ada mata pelajaran untuk program {{ $rombel->program }}.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </fieldset>

                        {{-- TAMPILAN MOBILE (CARD VIEW) --}}
                        <fieldset disabled :disabled="!isMobile" class="block md:hidden divide-y divide-surface-border -mx-6 -my-6 border-0 p-0 m-0 min-w-0">
                            @forelse($mataPelajaran as $m)
                                @php
                                    $isMapped = array_key_exists($m->id, $mappedMapel);
                                    $tutorId = $isMapped ? $mappedMapel[$m->id] : null;
                                @endphp
                                <div class="p-4 space-y-3 bg-white" x-init="mapelStatus[{{ $m->id }}] = {{ $isMapped ? 'true' : 'false' }}">
                                    <label class="flex items-start gap-3 cursor-pointer select-none">
                                        <input type="checkbox" name="mapel[]" value="{{ $m->id }}" 
                                               x-model="mapelStatus[{{ $m->id }}]"
                                               class="w-5 h-5 text-navy-800 border-surface-border rounded focus:ring-navy-800 mt-0.5 shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <div class="font-bold text-sm text-ink-900">{{ $m->nama_mapel }}</div>
                                            <div class="text-[11px] text-muted-500 font-mono mt-0.5">{{ $m->kode_mapel }} · KKM: <span class="font-bold text-emerald-700">{{ $m->kkm }}</span></div>
                                        </div>
                                    </label>

                                    <div class="pl-8">
                                        <label class="block text-[10px] font-bold uppercase text-muted-400 mb-1">Tutor Pengampu</label>
                                        <select name="tutor_{{ $m->id }}" 
                                                :disabled="!mapelStatus[{{ $m->id }}]"
                                                class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs bg-white text-ink-900 focus:border-navy-800 focus:ring-2 focus:ring-navy-800/10 outline-none disabled:bg-surface-muted disabled:text-muted-400 disabled:cursor-not-allowed transition-all font-medium min-h-[44px]">
                                            <option value="">-- Pilih Tutor Pengajar --</option>
                                            @foreach($tutors as $tutor)
                                                <option value="{{ $tutor->id }}" {{ $tutorId == $tutor->id ? 'selected' : '' }}>
                                                    {{ $tutor->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @empty
                                <div class="p-6 text-center text-muted-400 text-xs font-medium">Belum ada mata pelajaran untuk program {{ $rombel->program }}.</div>
                            @endforelse
                        </fieldset>
                    </div>

                    <div class="pt-4 border-t border-surface-border flex items-center justify-end gap-3">
                        <a href="{{ route('admin.akademik.index') }}" 
                           class="px-4 py-2 border border-surface-border hover:bg-surface-muted text-xs font-bold uppercase tracking-wider text-muted-600 rounded-xl transition-all duration-200">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-5 py-2.5 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-xs transition-colors">
                            Simpan Pengaturan Mapel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

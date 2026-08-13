@extends('layouts.admin')

@section('judul_halaman', 'Kelola Mapel Rombel')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.akademik.index') }}" class="hover:text-[#111111] transition-colors">Akademik & Rombel</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Kelola Mapel</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
            Kelola Mata Pelajaran Rombel
        </h1>
        <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
            Tentukan mata pelajaran aktif untuk kelas ini dan tunjuk tutor pengajarnya.
        </p>
    </div>

    {{-- Detail Rombel Card --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-[#EAEAEA] p-6 shadow-xs">
                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                    Informasi Kelas
                </h3>
                <div class="space-y-4">
                    <div>
                        <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Nama Rombongan Belajar</span>
                        <span class="text-sm font-semibold text-[#111111]">{{ $rombel->nama_rombel }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Paket / Program</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#E1F3FE] text-[#1F6C9F] inline-block mt-1">{{ $rombel->program }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Tingkat Kelas</span>
                        <span class="text-sm font-semibold text-[#111111]">Kelas {{ $rombel->tingkat }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Semester / Tahun Ajaran</span>
                        <span class="text-sm font-semibold text-[#787774]">{{ $rombel->tahunAjaran->kode ?? '-' }} ({{ $rombel->tahunAjaran->semester }})</span>
                    </div>
                    @if($rombel->waliTutor)
                        <div>
                            <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Wali Rombel</span>
                            <span class="text-sm font-semibold text-[#111111]">{{ $rombel->waliTutor->nama }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Form Pemetaan Mapel --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-[#EAEAEA] overflow-hidden shadow-xs">
                <div class="px-6 py-5 border-b border-[#EAEAEA]">
                    <h3 class="font-bold text-[#111111] text-base">Daftar Mata Pelajaran & Tutor Pengajar</h3>
                </div>

                <form action="{{ route('admin.akademik.rombel.mapel.save', $rombel->id) }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <div class="overflow-x-auto -mx-6">
                        <table class="w-full text-left text-sm text-[#787774]">
                            <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                                <tr>
                                    <th class="px-6 py-3.5 w-12 text-center">Aktif</th>
                                    <th class="px-6 py-3.5">Mata Pelajaran</th>
                                    <th class="px-6 py-3.5 w-64">Tutor Pengajar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EAEAEA]" x-data="{
                                mapelStatus: {}
                            }">
                                @forelse($mataPelajaran as $m)
                                    @php
                                        $isMapped = array_key_exists($m->id, $mappedMapel);
                                        $tutorId = $isMapped ? $mappedMapel[$m->id] : null;
                                    @endphp
                                    <tr class="hover:bg-[#F9F9F8] transition-colors" x-init="mapelStatus[{{ $m->id }}] = {{ $isMapped ? 'true' : 'false' }}">
                                        <td class="px-6 py-4 text-center">
                                            <input type="checkbox" name="mapel[]" value="{{ $m->id }}" 
                                                   x-model="mapelStatus[{{ $m->id }}]"
                                                   class="w-4.5 h-4.5 text-navy-800 border-[#EAEAEA] rounded focus:ring-navy-800">
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-[#111111]">
                                            <div>{{ $m->nama_mapel }}</div>
                                            <div class="text-[10px] text-[#A09F9C] font-mono mt-0.5">{{ $m->kode_mapel }} · KKM: {{ $m->kkm }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <select name="tutor_{{ $m->id }}" 
                                                    :disabled="!mapelStatus[{{ $m->id }}]"
                                                    class="w-full px-3 py-2 border border-[#EAEAEA] rounded-xl text-xs bg-white text-[#111111] focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none disabled:bg-[#F5F5F4] disabled:text-[#A09F9C] disabled:cursor-not-allowed transition-all duration-300 font-medium">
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
                                        <td colspan="3" class="px-6 py-8 text-center text-[#A09F9C] font-medium">Belum ada mata pelajaran untuk program {{ $rombel->program }}.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pt-4 border-t border-[#EAEAEA] flex items-center justify-end gap-3">
                        <a href="{{ route('admin.akademik.index') }}" 
                           class="px-4 py-2 border border-[#EAEAEA] hover:bg-[#F5F5F4] text-xs font-bold uppercase tracking-wider text-[#787774] rounded-xl transition-all duration-200">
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

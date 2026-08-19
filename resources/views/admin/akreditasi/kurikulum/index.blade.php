@extends('layouts.admin')

@section('judul_halaman', 'Kurikulum & Pembelajaran')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-ink-900">Akreditasi</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Kurikulum & Pembelajaran</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-serif italic text-ink-900">Kurikulum & Pembelajaran</h1>
            <p class="text-xs text-muted-600 mt-1">Standar 1, 2, & 3 BAN-PNF (Butir 1–15: SKL, Kurikulum, Kalender, Silabus, RPP, Desa Binaan)</p>
        </div>
    </div>

    <div x-data="{ tab: 'kurikulum' }" class="space-y-6">
        {{-- Status Kepatuhan & Checklist Standar 1, 2, & 3 --}}
        @php
            $cekKurikulum = [
                ['nama' => 'SKL Capaian Lulusan', 'status' => \App\Models\ProgramPendidikan::whereNotNull('skl')->exists() && \App\Models\ProgramPendidikan::whereNotNull('capaian_pembelajaran')->exists(), 'tab' => 'skl'],
                ['nama' => 'Kurikulum Program', 'status' => \App\Models\KurikulumProgram::exists(), 'tab' => 'kurikulum'],
                ['nama' => 'Regulasi Acuan Kurikulum', 'status' => \App\Models\KurikulumProgram::whereNotNull('acuan_regulasi')->exists(), 'tab' => 'kurikulum'],
                ['nama' => 'Peninjauan / Revisi Berkala', 'status' => \App\Models\KurikulumProgram::whereNotNull('tanggal_revisi')->exists(), 'tab' => 'kurikulum'],
                ['nama' => 'Alokasi Jam Belajar & Teori/Praktik', 'status' => \App\Models\KurikulumProgram::where('jam_tatap_muka', '>', 0)->exists(), 'tab' => 'kurikulum'],
                ['nama' => 'Kalender Pendidikan Aktif', 'status' => \App\Models\KalenderPendidikan::exists(), 'tab' => 'kalender'],
                ['nama' => 'Desa Binaan Lembaga', 'status' => \App\Models\DesaBinaan::exists(), 'tab' => 'desa'],
                ['nama' => 'Silabus Pembelajaran', 'status' => \App\Models\Silabus::exists(), 'tab' => 'silabus'],
                ['nama' => 'Modul Ajar / RPP Lengkap', 'status' => \App\Models\RencanaPembelajaran::exists(), 'tab' => 'rpp'],
                ['nama' => 'Metode Pembelajaran Interaktif', 'status' => \App\Models\RencanaPembelajaran::whereNotNull('metode_pembelajaran')->exists(), 'tab' => 'rpp'],
            ];
            $totalCekKurikulum = count($cekKurikulum);
            $terpenuhiCekKurikulum = collect($cekKurikulum)->where('status', true)->count();
            $persenCekKurikulum = round(($terpenuhiCekKurikulum / $totalCekKurikulum) * 100);
        @endphp

        <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full {{ $persenCekKurikulum === 100 ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                        Checklist Kepatuhan Dokumen Standar 1, 2, & 3
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pemantauan kelengkapan SKL, regulasi kurikulum, modul ajar RPP, kalender, dan desa binaan</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-mono font-bold px-3 py-1 rounded-full {{ $persenCekKurikulum >= 90 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        {{ $terpenuhiCekKurikulum }}/{{ $totalCekKurikulum }} Terpenuhi ({{ $persenCekKurikulum }}%)
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
                @foreach($cekKurikulum as $item)
                    <div @click="tab = '{{ $item['tab'] }}'" class="cursor-pointer p-2.5 rounded-xl border {{ $item['status'] ? 'border-emerald-100 bg-emerald-50/40 hover:bg-emerald-50' : 'border-amber-200 bg-amber-50/80 hover:bg-amber-100' }} transition-all flex items-start gap-2">
                        <div class="mt-0.5">
                            @if($item['status'])
                                <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            @else
                                <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-[11px] font-bold {{ $item['status'] ? 'text-slate-800' : 'text-amber-900 font-extrabold' }} truncate leading-tight">
                                {{ $item['nama'] }}
                            </div>
                            <div class="text-[10px] {{ $item['status'] ? 'text-emerald-700 font-semibold' : 'text-amber-700 font-bold underline' }} mt-0.5">
                                {{ $item['status'] ? 'Lengkap' : 'Belum Ada' }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        {{-- Navigation Tabs --}}
        <div class="flex border-b border-surface-border gap-2 overflow-x-auto pb-px">
            <button @click="tab = 'kurikulum'" :class="tab === 'kurikulum' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Kurikulum Program (Butir 5-9)
            </button>
            <button @click="tab = 'skl'" :class="tab === 'skl' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                SKL & Capaian (Butir 1-3)
            </button>
            <button @click="tab = 'silabus'" :class="tab === 'silabus' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Silabus (Butir 11)
            </button>
            <button @click="tab = 'rpp'" :class="tab === 'rpp' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                RPP (Butir 12-15)
            </button>
            <button @click="tab = 'kalender'" :class="tab === 'kalender' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Kalender Pendidikan (Butir 10)
            </button>
            <button @click="tab = 'desa'" :class="tab === 'desa' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Desa Binaan (Butir 4)
            </button>
        </div>

        {{-- TAB 1: KURIKULUM PROGRAM --}}
        <div x-show="tab === 'kurikulum'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Daftar kurikulum per program layanan beserta jam & proporsi teori-praktik</span>
                <button onclick="document.getElementById('modal-kurikulum').showModal()"
                    class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Kurikulum</span>
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-surface-subtle border-b border-surface-border">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Program</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Nama Kurikulum</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Acuan Regulasi</th>
                            <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Jam (TM/Tut/Man)</th>
                            <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Teori / Praktik</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Dokumen</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-alt">
                        @forelse($kurikulum as $k)
                            <tr class="hover:bg-surface-base">
                                <td class="px-4 py-3 font-semibold text-ink-900">{{ $k->programPendidikan->nama ?? '—' }}</td>
                                <td class="px-4 py-3 text-ink-900">{{ $k->nama_kurikulum }}</td>
                                <td class="px-4 py-3 text-xs text-muted-600">{{ $k->acuan_regulasi ?? '—' }}</td>
                                <td class="px-4 py-3 text-center text-xs font-mono text-ink-900">{{ $k->jam_tatap_muka }} / {{ $k->jam_tutorial }} / {{ $k->jam_mandiri }}</td>
                                <td class="px-4 py-3 text-center text-xs font-semibold text-ink-900">{{ $k->persen_teori }}% / {{ $k->persen_praktik }}%</td>
                                <td class="px-4 py-3">
                                    @if($k->dokumen_url)
                                        <a href="{{ asset('storage/'.$k->dokumen_url) }}" target="_blank" class="btn-action-download">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            <span>Unduh</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-muted-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                    <button onclick="editKurikulum({{ $k->toJson() }})" class="btn-action-edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </button>
                                    <form action="{{ route('admin.akreditasi.kurikulum.hapus', $k) }}" method="POST" onsubmit="return confirm('Hapus kurikulum ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action-delete">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada kurikulum.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TAB 2: SKL & CAPAIAN --}}
        <div x-show="tab === 'skl'" class="space-y-4">
            <span class="text-xs text-muted-600">Standar Kompetensi Lulusan (SKL) dan Capaian Pembelajaran per Program Layanan</span>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($program as $p)
                    <div class="bg-white border border-surface-border rounded-lg p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-bold text-sm text-ink-900">{{ $p->nama }}</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-surface-alt text-muted-600">{{ $p->jenis_program ?? 'kesetaraan' }}</span>
                        </div>
                        <form action="{{ route('admin.akreditasi.kurikulum.skl.update', $p) }}" method="POST" class="space-y-3">
                            @csrf @method('PUT')
                            <div>
                                <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Program</label>
                                <select name="jenis_program" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                                    @foreach(['kesetaraan','kursus','keaksaraan','paud','life_skill','tbm','lainnya'] as $j)
                                        <option value="{{ $j }}" @selected(($p->jenis_program ?? 'kesetaraan') === $j)>{{ ucfirst(str_replace('_', ' ', $j)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-muted-600 uppercase">Rumusan SKL (Butir 1-2)</label>
                                <textarea name="skl" rows="3" placeholder="Deskripsikan Standar Kompetensi Lulusan..."
                                    class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900">{{ $p->skl }}</textarea>
                            </div>
                            <button type="submit" class="w-full bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan SKL</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- TAB 3: SILABUS --}}
        <div x-show="tab === 'silabus'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Dokumen silabus mata pelajaran (Butir 11)</span>
                <button onclick="document.getElementById('modal-silabus').showModal()"
                    class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Silabus</span>
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-surface-subtle border-b border-surface-border">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Mata Pelajaran</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Judul Silabus</th>
                            <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Alokasi (Jam)</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Dokumen</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-alt">
                        @forelse($silabus as $s)
                            <tr class="hover:bg-surface-base">
                                <td class="px-4 py-3 font-semibold text-ink-900">{{ $s->mataPelajaran->nama ?? '—' }}</td>
                                <td class="px-4 py-3 text-ink-900">{{ $s->judul_silabus }}</td>
                                <td class="px-4 py-3 text-center font-mono text-xs">{{ $s->alokasi_waktu }} jam</td>
                                <td class="px-4 py-3">
                                    @if($s->dokumen_url)
                                        <a href="{{ asset('storage/'.$s->dokumen_url) }}" target="_blank" class="btn-action-download">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            <span>Unduh</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-muted-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                    <button onclick="editSilabus({{ $s->toJson() }})" class="btn-action-edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </button>
                                    <form action="{{ route('admin.akreditasi.silabus.hapus', $s) }}" method="POST" onsubmit="return confirm('Hapus silabus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action-delete">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada silabus.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $silabus->links() }}
        </div>

        {{-- TAB 4: RPP --}}
        <div x-show="tab === 'rpp'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Rencana Pelaksanaan Pembelajaran (Butir 12, 13, 15)</span>
                <button onclick="document.getElementById('modal-rpp').showModal()"
                    class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah RPP</span>
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-surface-subtle border-b border-surface-border">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Judul RPP</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Mapel</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Tutor / Rombel</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Dokumen</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-alt">
                        @forelse($rpp as $r)
                            <tr class="hover:bg-surface-base">
                                <td class="px-4 py-3 font-semibold text-ink-900">{{ $r->judul_rpp }}</td>
                                <td class="px-4 py-3 text-muted-600">{{ $r->mataPelajaran->nama ?? '—' }}</td>
                                <td class="px-4 py-3 text-xs text-muted-600">{{ $r->tutor->nama ?? 'Admin' }} | {{ $r->rombel->nama ?? 'Umum' }}</td>
                                <td class="px-4 py-3">
                                    @if($r->dokumen_url)
                                        <a href="{{ asset('storage/'.$r->dokumen_url) }}" target="_blank" class="btn-action-download">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            <span>Unduh</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-muted-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                    <button onclick="editRpp({{ $r->toJson() }})" class="btn-action-edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </button>
                                    <form action="{{ route('admin.akreditasi.rpp.hapus', $r) }}" method="POST" onsubmit="return confirm('Hapus RPP?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action-delete">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada RPP.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $rpp->links() }}
        </div>

        {{-- TAB 5: KALENDER --}}
        <div x-show="tab === 'kalender'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Kalender Pendidikan Akademik (Butir 10)</span>
                <button onclick="document.getElementById('modal-kalender').showModal()"
                    class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Agenda</span>
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-surface-subtle border-b border-surface-border">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Tanggal</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Kegiatan</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Jenis</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Tahun Ajaran</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-alt">
                        @forelse($kalender as $kal)
                            <tr class="hover:bg-surface-base">
                                <td class="px-4 py-3 font-mono text-xs text-ink-900">{{ $kal->tanggal_mulai->format('d/m/Y') }} {{ $kal->tanggal_selesai ? '— ' . $kal->tanggal_selesai->format('d/m/Y') : '' }}</td>
                                <td class="px-4 py-3 font-semibold text-ink-900">{{ $kal->nama_kegiatan }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-muted-600">{{ ucfirst($kal->jenis) }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs text-muted-600">{{ $kal->tahunAjaran->nama ?? '—' }}</td>
                                <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                    <button onclick="editKalender({{ $kal->toJson() }})" class="btn-action-edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </button>
                                    <form action="{{ route('admin.akreditasi.kalender.hapus', $kal) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action-delete">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada kalender pendidikan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TAB 6: DESA BINAAN --}}
        <div x-show="tab === 'desa'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Kepemilikan / Keberadaan Desa Binaan (Butir 4 & 37)</span>
                <button onclick="document.getElementById('modal-desa').showModal()"
                    class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Desa Binaan</span>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($desaBinaan as $d)
                    <div class="bg-white border border-surface-border rounded-lg p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-bold text-sm text-ink-900">{{ $d->nama_desa }}</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-status-success-bg text-status-success">Aktif</span>
                        </div>
                        <div class="text-xs text-muted-600 mb-3">{{ $d->kecamatan }}, {{ $d->kabupaten }}, {{ $d->provinsi }}</div>
                        @if($d->keterkaitan_visi_misi)
                            <p class="text-[11px] text-muted-400 mb-4 line-clamp-3"><span class="font-semibold text-ink-900">Keterkaitan Visi-Misi:</span> {{ $d->keterkaitan_visi_misi }}</p>
                        @endif
                        <div class="flex gap-2">
                            <button onclick="editDesa({{ $d->toJson() }})" class="btn-action-edit flex-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span>Edit</span>
                            </button>
                            <form action="{{ route('admin.akreditasi.desa_binaan.hapus', $d) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus desa binaan?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action-delete w-full">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-dashed border-surface-border rounded-lg p-8 text-center text-xs text-muted-400">
                        Belum ada desa binaan terdaftar.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH KURIKULUM --}}
    <dialog id="modal-kurikulum" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Kurikulum Program</h3>
            <form action="{{ route('admin.akreditasi.kurikulum.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Program Pendidikan *</label>
                    <select name="program_pendidikan_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        @foreach($program as $pr)
                            <option value="{{ $pr->id }}">{{ $pr->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Kurikulum *</label>
                    <input type="text" name="nama_kurikulum" placeholder="Kurikulum Merdeka Paket C..." required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Acuan Regulasi (Butir 6)</label>
                    <input type="text" name="acuan_regulasi" placeholder="Permendikbudristek No. X..." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tatap Muka (Jam)</label>
                        <input type="number" name="jam_tatap_muka" value="0" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tutorial (Jam)</label>
                        <input type="number" name="jam_tutorial" value="0" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Mandiri (Jam)</label>
                        <input type="number" name="jam_mandiri" value="0" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Proporsi Teori (%)</label>
                        <input type="number" name="persen_teori" value="60" min="0" max="100" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Proporsi Praktik (%)</label>
                        <input type="number" name="persen_praktik" value="40" min="0" max="100" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Peninjauan / Revisi Berkala (Butir 7)</label>
                    <input type="date" name="tanggal_revisi" value="{{ date('Y-m-d') }}" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Dokumen Struktur Kurikulum (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.doc,.docx" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-kurikulum').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT KURIKULUM --}}
    <dialog id="modal-edit-kurikulum" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Kurikulum Program</h3>
            <form id="form-edit-kurikulum" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Program Pendidikan *</label>
                    <select id="edit-k-program" name="program_pendidikan_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        @foreach($program as $pr)
                            <option value="{{ $pr->id }}">{{ $pr->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Kurikulum *</label>
                    <input type="text" id="edit-k-nama" name="nama_kurikulum" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Acuan Regulasi (Butir 6)</label>
                    <input type="text" id="edit-k-acuan" name="acuan_regulasi" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tatap Muka (Jam)</label>
                        <input type="number" id="edit-k-tm" name="jam_tatap_muka" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tutorial (Jam)</label>
                        <input type="number" id="edit-k-tut" name="jam_tutorial" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Mandiri (Jam)</label>
                        <input type="number" id="edit-k-man" name="jam_mandiri" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Proporsi Teori (%)</label>
                        <input type="number" id="edit-k-teori" name="persen_teori" min="0" max="100" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Proporsi Praktik (%)</label>
                        <input type="number" id="edit-k-praktik" name="persen_praktik" min="0" max="100" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Peninjauan / Revisi Berkala (Butir 7)</label>
                    <input type="date" id="edit-k-revisi" name="tanggal_revisi" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Ganti Dokumen (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.doc,.docx" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-kurikulum').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH SILABUS --}}
    <dialog id="modal-silabus" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Silabus</h3>
            <form action="{{ route('admin.akreditasi.silabus.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Mata Pelajaran *</label>
                    <select name="mata_pelajaran_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        @foreach($mataPelajaran as $mp)
                            <option value="{{ $mp->id }}">{{ $mp->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul Silabus *</label>
                    <input type="text" name="judul_silabus" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Alokasi Waktu (Jam)</label>
                    <input type="number" name="alokasi_waktu" value="36" min="1" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Dokumen Silabus (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.doc,.docx" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-silabus').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT SILABUS --}}
    <dialog id="modal-edit-silabus" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Silabus</h3>
            <form id="form-edit-silabus" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Mata Pelajaran *</label>
                    <select id="edit-s-mapel" name="mata_pelajaran_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        @foreach($mataPelajaran as $mp)
                            <option value="{{ $mp->id }}">{{ $mp->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul Silabus *</label>
                    <input type="text" id="edit-s-judul" name="judul_silabus" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Alokasi Waktu (Jam)</label>
                    <input type="number" id="edit-s-alokasi" name="alokasi_waktu" min="1" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Ganti Dokumen Silabus (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.doc,.docx" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-silabus').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH RPP --}}
    <dialog id="modal-rpp" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah RPP</h3>
            <form action="{{ route('admin.akreditasi.rpp.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Ajaran *</label>
                    <select name="tahun_ajaran_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        @foreach($tahunAjaran as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Mata Pelajaran *</label>
                    <select name="mata_pelajaran_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        @foreach($mataPelajaran as $mp)
                            <option value="{{ $mp->id }}">{{ $mp->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul RPP / Pertemuan *</label>
                    <input type="text" name="judul_rpp" required placeholder="RPP Pertemuan 1 - Konsep Dasar..." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Metode Pembelajaran Interaktif (Butir 15)</label>
                    <input type="text" name="metode_pembelajaran" placeholder="Contoh: Ceramah Interaktif, Diskusi Terbimbing, Praktik Langsung" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                    <span class="text-[10px] text-slate-400">Pisahkan dengan koma</span>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Dokumen RPP (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.doc,.docx" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-rpp').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT RPP --}}
    <dialog id="modal-edit-rpp" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit RPP</h3>
            <form id="form-edit-rpp" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Ajaran *</label>
                    <select id="edit-r-ta" name="tahun_ajaran_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        @foreach($tahunAjaran as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Mata Pelajaran *</label>
                    <select id="edit-r-mapel" name="mata_pelajaran_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        @foreach($mataPelajaran as $mp)
                            <option value="{{ $mp->id }}">{{ $mp->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul RPP / Pertemuan *</label>
                    <input type="text" id="edit-r-judul" name="judul_rpp" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Metode Pembelajaran Interaktif (Butir 15)</label>
                    <input type="text" id="edit-r-metode" name="metode_pembelajaran" placeholder="Contoh: Ceramah Interaktif, Diskusi, Praktik" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                    <span class="text-[10px] text-slate-400">Pisahkan dengan koma</span>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Ganti Dokumen RPP (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.doc,.docx" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-rpp').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH KALENDER --}}
    <dialog id="modal-kalender" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Agenda Kalender Pendidikan</h3>
            <form action="{{ route('admin.akreditasi.kalender.simpan') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Ajaran *</label>
                    <select name="tahun_ajaran_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        @foreach($tahunAjaran as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Kegiatan *</label>
                    <input type="text" name="nama_kegiatan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Mulai *</label>
                        <input type="date" name="tanggal_mulai" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Agenda</label>
                    <select name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        <option value="kegiatan">Kegiatan Akademik</option>
                        <option value="pembelajaran">Pembelajaran Efektif</option>
                        <option value="ujian">Ujian / Asesmen</option>
                        <option value="libur">Libur Semester/Nasional</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-kalender').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT KALENDER --}}
    <dialog id="modal-edit-kalender" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Agenda Kalender</h3>
            <form id="form-edit-kalender" method="POST" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Ajaran *</label>
                    <select id="edit-kal-ta" name="tahun_ajaran_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        @foreach($tahunAjaran as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Kegiatan *</label>
                    <input type="text" id="edit-kal-nama" name="nama_kegiatan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Mulai *</label>
                        <input type="date" id="edit-kal-mulai" name="tanggal_mulai" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Selesai</label>
                        <input type="date" id="edit-kal-selesai" name="tanggal_selesai" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Agenda</label>
                    <select id="edit-kal-jenis" name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                        <option value="kegiatan">Kegiatan Akademik</option>
                        <option value="pembelajaran">Pembelajaran Efektif</option>
                        <option value="ujian">Ujian / Asesmen</option>
                        <option value="libur">Libur Semester/Nasional</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-kalender').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH DESA BINAAN --}}
    <dialog id="modal-desa" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Desa Binaan</h3>
            <form action="{{ route('admin.akreditasi.desa_binaan.simpan') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Desa *</label>
                    <input type="text" name="nama_desa" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kecamatan</label>
                        <input type="text" name="kecamatan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kabupaten</label>
                        <input type="text" name="kabupaten" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Provinsi</label>
                        <input type="text" name="provinsi" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Keterkaitan dengan Visi Misi Lembaga (Butir 37)</label>
                    <textarea name="keterkaitan_visi_misi" rows="3" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-desa').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT DESA BINAAN --}}
    <dialog id="modal-edit-desa" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Desa Binaan</h3>
            <form id="form-edit-desa" method="POST" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Desa *</label>
                    <input type="text" id="edit-d-nama" name="nama_desa" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kecamatan</label>
                        <input type="text" id="edit-d-kec" name="kecamatan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kabupaten</label>
                        <input type="text" id="edit-d-kab" name="kabupaten" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Provinsi</label>
                        <input type="text" id="edit-d-prov" name="provinsi" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Keterkaitan dengan Visi Misi Lembaga (Butir 37)</label>
                    <textarea id="edit-d-visi" name="keterkaitan_visi_misi" rows="3" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-desa').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    @if(session('sukses'))
        <div x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)"
             class="fixed bottom-6 right-6 z-50 bg-ink-900 text-white text-sm font-semibold px-5 py-3 rounded-lg shadow-xl">
            {{ session('sukses') }}
        </div>
    @endif

    <script>
        function editKurikulum(data) {
            document.getElementById('form-edit-kurikulum').action = '/admin/akreditasi/kurikulum/' + data.id;
            document.getElementById('edit-k-program').value = data.program_pendidikan_id || '';
            document.getElementById('edit-k-nama').value = data.nama_kurikulum || '';
            document.getElementById('edit-k-acuan').value = data.acuan_regulasi || '';
            document.getElementById('edit-k-tm').value = data.jam_tatap_muka || 0;
            document.getElementById('edit-k-tut').value = data.jam_tutorial || 0;
            document.getElementById('edit-k-man').value = data.jam_mandiri || 0;
            document.getElementById('edit-k-teori').value = data.persen_teori || 60;
            document.getElementById('edit-k-praktik').value = data.persen_praktik || 40;
            document.getElementById('edit-k-revisi').value = data.tanggal_revisi ? data.tanggal_revisi.substring(0, 10) : '';
            document.getElementById('modal-edit-kurikulum').showModal();
        }

        function editSilabus(data) {
            document.getElementById('form-edit-silabus').action = '/admin/akreditasi/silabus/' + data.id;
            document.getElementById('edit-s-mapel').value = data.mata_pelajaran_id || '';
            document.getElementById('edit-s-judul').value = data.judul_silabus || '';
            document.getElementById('edit-s-alokasi').value = data.alokasi_waktu || 36;
            document.getElementById('modal-edit-silabus').showModal();
        }

        function editRpp(data) {
            document.getElementById('form-edit-rpp').action = '/admin/akreditasi/rpp/' + data.id;
            document.getElementById('edit-r-ta').value = data.tahun_ajaran_id || '';
            document.getElementById('edit-r-mapel').value = data.mata_pelajaran_id || '';
            document.getElementById('edit-r-judul').value = data.judul_rpp || '';
            document.getElementById('edit-r-metode').value = Array.isArray(data.metode_pembelajaran) ? data.metode_pembelajaran.join(', ') : (data.metode_pembelajaran || '');
            document.getElementById('modal-edit-rpp').showModal();
        }

        function editKalender(data) {
            document.getElementById('form-edit-kalender').action = '/admin/akreditasi/kalender/' + data.id;
            document.getElementById('edit-kal-ta').value = data.tahun_ajaran_id || '';
            document.getElementById('edit-kal-nama').value = data.nama_kegiatan || '';
            document.getElementById('edit-kal-mulai').value = data.tanggal_mulai ? data.tanggal_mulai.substring(0, 10) : '';
            document.getElementById('edit-kal-selesai').value = data.tanggal_selesai ? data.tanggal_selesai.substring(0, 10) : '';
            document.getElementById('edit-kal-jenis').value = data.jenis || 'kegiatan';
            document.getElementById('modal-edit-kalender').showModal();
        }

        function editDesa(data) {
            document.getElementById('form-edit-desa').action = '/admin/akreditasi/desa-binaan/' + data.id;
            document.getElementById('edit-d-nama').value = data.nama_desa || '';
            document.getElementById('edit-d-kec').value = data.kecamatan || '';
            document.getElementById('edit-d-kab').value = data.kabupaten || '';
            document.getElementById('edit-d-prov').value = data.provinsi || '';
            document.getElementById('edit-d-visi').value = data.keterkaitan_visi_misi || '';
            document.getElementById('modal-edit-desa').showModal();
        }
    </script>
@endsection

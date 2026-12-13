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
            <p class="text-xs text-muted-600 mt-1">Standar 1, 2, & 3 BAN-PNF (Butir 1-15: SKL, Kurikulum, Kalender, Silabus, RPP, Desa Binaan)</p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full md:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('admin.cms.program.index') }}" varian="secondary" ukuran="sm" ikon="book" kelas="w-full sm:w-auto justify-center">
                Pusat Program & CMS
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('admin.akademik.index') }}" varian="secondary" ukuran="sm" ikon="academic" kelas="w-full sm:w-auto justify-center">
                Akademik & Rombel
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('program.index') }}" target="_blank" varian="primary" ukuran="sm" ikon="external-link" posisiIkon="kanan" kelas="w-full sm:w-auto justify-center">
                Lihat di Web
            </x-komponen.ui.tombol>
        </div>
    </div>

    <div x-data="{ 
        tab: (new URLSearchParams(window.location.search)).get('tab') || '{{ request('tab', 'kurikulum') }}',
        pilihTab(namaTab) {
            this.tab = namaTab;
            const url = new URL(window.location);
            url.searchParams.set('tab', namaTab);
            window.history.replaceState({}, '', url);
        }
    }" class="space-y-6">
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
                    <div @click="pilihTab('{{ $item['tab'] }}')" class="cursor-pointer p-2.5 rounded-xl border {{ $item['status'] ? 'border-emerald-100 bg-emerald-50/40 hover:bg-emerald-50' : 'border-amber-200 bg-amber-50/80 hover:bg-amber-100' }} transition-all flex items-start gap-2">
                        <div class="mt-0.5">
                            @if($item['status'])
                                <x-komponen.ikon nama="check" kelas="w-4 h-4 text-emerald-600 flex-shrink-0" />
                            @else
                                <x-komponen.ikon nama="warning" kelas="w-4 h-4 text-amber-600 flex-shrink-0" />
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
            <button @click="pilihTab('kurikulum')" :class="tab === 'kurikulum' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Kurikulum Program (Butir 5-9)
            </button>
            <button @click="pilihTab('skl')" :class="tab === 'skl' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                SKL & Capaian (Butir 1-3)
            </button>
            <button @click="pilihTab('silabus')" :class="tab === 'silabus' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Silabus (Butir 11)
            </button>
            <button @click="pilihTab('rpp')" :class="tab === 'rpp' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                RPP (Butir 12-15)
            </button>
            <button @click="pilihTab('kalender')" :class="tab === 'kalender' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Kalender Pendidikan (Butir 10)
            </button>
            <button @click="pilihTab('desa')" :class="tab === 'desa' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Desa Binaan (Butir 4)
            </button>
        </div>

        {{-- TAB 1: KURIKULUM PROGRAM --}}
        <div x-show="tab === 'kurikulum'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Daftar kurikulum per program layanan beserta jam & proporsi teori-praktik</span>
                <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-kurikulum').showModal()" varian="primary" ukuran="sm" ikon="plus" label="Tambah Kurikulum" />
            </div>
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
                {{-- Desktop Table View --}}
                <div class="hidden md:block overflow-x-auto">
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
                                    <td class="px-4 py-3 font-semibold text-ink-900">{{ $k->programPendidikan->nama ?? '-' }}</td>
                                    <td class="px-4 py-3 text-ink-900">{{ $k->nama_kurikulum }}</td>
                                    <td class="px-4 py-3 text-xs text-muted-600">{{ $k->acuan_regulasi ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center text-xs font-mono text-ink-900">{{ $k->jam_tatap_muka }} / {{ $k->jam_tutorial }} / {{ $k->jam_mandiri }}</td>
                                    <td class="px-4 py-3 text-center text-xs font-semibold text-ink-900">{{ $k->persen_teori }}% / {{ $k->persen_praktik }}%</td>
                                    <td class="px-4 py-3">
                                        @if($k->dokumen_url)
                                            <x-komponen.ui.tombol tautan="{{ asset('storage/'.$k->dokumen_url) }}" target="_blank" varian="action-download" ukuran="xs" ikon="download" label="Unduh" />
                                        @else
                                            <span class="text-xs text-muted-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                        <x-komponen.ui.tombol tipe="button" onclick="editKurikulum({{ $k->toJson() }})" varian="action-edit" ukuran="xs" ikon="edit" label="Edit" />
                                        <form action="{{ route('admin.akreditasi.kurikulum.hapus', $k) }}" method="POST" onsubmit="return confirm('Hapus kurikulum ini?')">
                                            @csrf @method('DELETE')
                                            <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada kurikulum.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Card View --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($kurikulum as $k)
                        <div class="p-4 space-y-3 bg-white">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-brand-primary/10 text-brand-primary mb-1">
                                        {{ $k->programPendidikan->nama ?? 'Program' }}
                                    </span>
                                    <h4 class="text-sm font-bold text-ink-900 leading-snug">{{ $k->nama_kurikulum }}</h4>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-xs text-muted-600 bg-surface-base p-2.5 rounded-lg border border-surface-border/60">
                                <div>
                                    <span class="text-[10px] text-muted-400 block uppercase font-bold">Acuan Regulasi</span>
                                    <span class="text-ink-900 font-medium text-[11px]">{{ $k->acuan_regulasi ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-[10px] text-muted-400 block uppercase font-bold">Proporsi Teori/Praktik</span>
                                    <span class="text-ink-900 font-semibold text-[11px]">{{ $k->persen_teori }}% / {{ $k->persen_praktik }}%</span>
                                </div>
                                <div class="col-span-2 pt-1 border-t border-surface-border/50">
                                    <span class="text-[10px] text-muted-400 block uppercase font-bold">Alokasi Jam (TM / Tut / Man)</span>
                                    <span class="font-mono text-ink-900 font-medium text-[11px]">{{ $k->jam_tatap_muka }} / {{ $k->jam_tutorial }} / {{ $k->jam_mandiri }} Jam</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 pt-1">
                                @if($k->dokumen_url)
                                    <x-komponen.ui.tombol tautan="{{ asset('storage/'.$k->dokumen_url) }}" target="_blank" varian="action-download" ukuran="sm" ikon="download" label="Unduh" kelas="flex-1 justify-center min-h-[44px]" />
                                @endif
                                <x-komponen.ui.tombol tipe="button" onclick="editKurikulum({{ $k->toJson() }})" varian="action-edit" ukuran="sm" ikon="edit" label="Edit" kelas="flex-1 justify-center min-h-[44px]" />
                                <form action="{{ route('admin.akreditasi.kurikulum.hapus', $k) }}" method="POST" onsubmit="return confirm('Hapus kurikulum ini?')" class="flex-1">
                                    @csrf @method('DELETE')
                                    <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="sm" ikon="trash" label="Hapus" kelas="w-full justify-center min-h-[44px]" />
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-muted-400">Belum ada kurikulum.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- TAB 2: SKL & CAPAIAN --}}
        <div x-show="tab === 'skl'" class="space-y-4">
            <span class="text-xs text-muted-600">Standar Kompetensi Lulusan (SKL) dan Capaian Pembelajaran per Program Layanan</span>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($program as $p)
                    <div class="bg-white border border-surface-border rounded-lg p-5">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="font-bold text-sm text-ink-900">{{ $p->nama }}</h3>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <a href="{{ route('program.tampil', $p->slug) }}" target="_blank" class="text-[10px] text-navy-800 hover:underline font-semibold inline-flex items-center gap-1">
                                        <x-komponen.ikon nama="external-link" kelas="w-3 h-3" />
                                        <span>Lihat Web</span>
                                    </a>
                                    <span class="text-slate-300">•</span>
                                    <a href="{{ route('admin.cms.program.index') }}" class="text-[10px] text-slate-500 hover:text-ink-900 font-semibold">
                                        Kelola di CMS
                                    </a>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-surface-alt text-muted-600">{{ $p->jenis_program ?? 'kesetaraan' }}</span>
                        </div>
                        <form action="{{ route('admin.akreditasi.kurikulum.skl.update', $p) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf @method('PUT')
                            <div>
                                <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Program</label>
                                <select name="jenis_program" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs bg-slate-50 text-slate-800 font-medium">
                                    <option value="kesetaraan" selected>Pendidikan Kesetaraan (Paket A, B, dan C)</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-muted-600 uppercase">Rumusan SKL (Butir 1-2)</label>
                                <textarea name="skl" rows="3" placeholder="Deskripsikan Standar Kompetensi Lulusan..."
                                    class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900">{{ $p->skl }}</textarea>
                            </div>
                            @if($p->dokumen_skl_url)
                                <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 px-3 py-2 flex items-center justify-between gap-2 text-xs">
                                    <span class="font-semibold text-emerald-800 truncate">Dokumen SKL / CP terpasang</span>
                                    <a href="{{ asset('storage/'.$p->dokumen_skl_url) }}" target="_blank" class="font-bold text-navy-900 underline shrink-0">Unduh Berkas</a>
                                </div>
                            @endif
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'id' => 'dokumen_skl_program_'.$p->id,
                                    'name' => 'dokumen_skl',
                                    'label' => $p->dokumen_skl_url ? 'Ganti Dokumen SKL / CP (Opsional)' : 'Unggah Dokumen SKL / CP (Opsional)',
                                    'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png,.webp,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/jpeg,image/png,image/webp',
                                    'hint' => 'Format: PDF, DOC, DOCX, JPG, PNG, WebP (Maks. 10MB)',
                                    'maxSize' => 10,
                                    'crop' => false,
                                    'compress' => false,
                                    'height' => 'h-24'
                                ])
                            </div>
                            <button type="submit" class="w-full min-h-[44px] bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan SKL</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- TAB 3: SILABUS --}}
        <div x-show="tab === 'silabus'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Dokumen silabus mata pelajaran (Butir 11)</span>
                <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-silabus').showModal()" varian="primary" ukuran="sm" ikon="plus" label="Tambah Silabus" />
            </div>
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
                {{-- Desktop Table View --}}
                <div class="hidden md:block overflow-x-auto">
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
                                    <td class="px-4 py-3 font-semibold text-ink-900">{{ $s->mataPelajaran->nama ?? '-' }}</td>
                                    <td class="px-4 py-3 text-ink-900">{{ $s->judul_silabus }}</td>
                                    <td class="px-4 py-3 text-center font-mono text-xs">{{ $s->alokasi_waktu }} jam</td>
                                    <td class="px-4 py-3">
                                        @if($s->dokumen_url)
                                            <x-komponen.ui.tombol tautan="{{ asset('storage/'.$s->dokumen_url) }}" target="_blank" varian="action-download" ukuran="xs" ikon="download" label="Unduh" />
                                        @else
                                            <span class="text-xs text-muted-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                        <x-komponen.ui.tombol tipe="button" onclick="editSilabus({{ $s->toJson() }})" varian="action-edit" ukuran="xs" ikon="edit" label="Edit" />
                                        <form action="{{ route('admin.akreditasi.silabus.hapus', $s) }}" method="POST" onsubmit="return confirm('Hapus silabus?')">
                                            @csrf @method('DELETE')
                                            <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada silabus.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Card View --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($silabus as $s)
                        <div class="p-4 space-y-3 bg-white">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-surface-alt text-muted-600 mb-1">
                                        {{ $s->mataPelajaran->nama ?? 'Umum' }}
                                    </span>
                                    <h4 class="text-sm font-bold text-ink-900 leading-snug">{{ $s->judul_silabus }}</h4>
                                </div>
                                <span class="text-xs font-mono font-bold text-ink-900 px-2 py-1 bg-surface-base rounded border border-surface-border whitespace-nowrap">
                                    {{ $s->alokasi_waktu }} jam
                                </span>
                            </div>
                            <div class="flex items-center gap-2 pt-1">
                                @if($s->dokumen_url)
                                    <x-komponen.ui.tombol tautan="{{ asset('storage/'.$s->dokumen_url) }}" target="_blank" varian="action-download" ukuran="sm" ikon="download" label="Unduh" kelas="flex-1 justify-center min-h-[44px]" />
                                @endif
                                <x-komponen.ui.tombol tipe="button" onclick="editSilabus({{ $s->toJson() }})" varian="action-edit" ukuran="sm" ikon="edit" label="Edit" kelas="flex-1 justify-center min-h-[44px]" />
                                <form action="{{ route('admin.akreditasi.silabus.hapus', $s) }}" method="POST" onsubmit="return confirm('Hapus silabus?')" class="flex-1">
                                    @csrf @method('DELETE')
                                    <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="sm" ikon="trash" label="Hapus" kelas="w-full justify-center min-h-[44px]" />
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-muted-400">Belum ada silabus.</div>
                    @endforelse
                </div>
            </div>
            {{ $silabus->links() }}
        </div>

        {{-- TAB 4: RPP --}}
        <div x-show="tab === 'rpp'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Rencana Pelaksanaan Pembelajaran (Butir 12, 13, 15)</span>
                <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-rpp').showModal()" varian="primary" ukuran="sm" ikon="plus" label="Tambah RPP" />
            </div>
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
                {{-- Desktop Table View --}}
                <div class="hidden md:block overflow-x-auto">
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
                                    <td class="px-4 py-3 text-muted-600">{{ $r->mataPelajaran->nama ?? '-' }}</td>
                                    <td class="px-4 py-3 text-xs text-muted-600">{{ $r->tutor->nama ?? 'Admin' }} | {{ $r->rombel->nama ?? 'Umum' }}</td>
                                    <td class="px-4 py-3">
                                        @if($r->dokumen_url)
                                            <x-komponen.ui.tombol tautan="{{ asset('storage/'.$r->dokumen_url) }}" target="_blank" varian="action-download" ukuran="xs" ikon="download" label="Unduh" />
                                        @else
                                            <span class="text-xs text-muted-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                        <x-komponen.ui.tombol tipe="button" onclick="editRpp({{ $r->toJson() }})" varian="action-edit" ukuran="xs" ikon="edit" label="Edit" />
                                        <form action="{{ route('admin.akreditasi.rpp.hapus', $r) }}" method="POST" onsubmit="return confirm('Hapus RPP?')">
                                            @csrf @method('DELETE')
                                            <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada RPP.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Card View --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($rpp as $r)
                        <div class="p-4 space-y-3 bg-white">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-surface-alt text-muted-600 mb-1">
                                        {{ $r->mataPelajaran->nama ?? 'Mapel' }}
                                    </span>
                                    <h4 class="text-sm font-bold text-ink-900 leading-snug">{{ $r->judul_rpp }}</h4>
                                </div>
                            </div>
                            <div class="text-xs text-muted-600 bg-surface-base p-2.5 rounded-lg border border-surface-border/60">
                                <span class="text-[10px] text-muted-400 block uppercase font-bold">Tutor & Rombel</span>
                                <span class="text-ink-900 font-medium text-[11px]">{{ $r->tutor->nama ?? 'Admin' }} | {{ $r->rombel->nama ?? 'Umum' }}</span>
                            </div>
                            <div class="flex items-center gap-2 pt-1">
                                @if($r->dokumen_url)
                                    <x-komponen.ui.tombol tautan="{{ asset('storage/'.$r->dokumen_url) }}" target="_blank" varian="action-download" ukuran="sm" ikon="download" label="Unduh" kelas="flex-1 justify-center min-h-[44px]" />
                                @endif
                                <x-komponen.ui.tombol tipe="button" onclick="editRpp({{ $r->toJson() }})" varian="action-edit" ukuran="sm" ikon="edit" label="Edit" kelas="flex-1 justify-center min-h-[44px]" />
                                <form action="{{ route('admin.akreditasi.rpp.hapus', $r) }}" method="POST" onsubmit="return confirm('Hapus RPP?')" class="flex-1">
                                    @csrf @method('DELETE')
                                    <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="sm" ikon="trash" label="Hapus" kelas="w-full justify-center min-h-[44px]" />
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-muted-400">Belum ada RPP.</div>
                    @endforelse
                </div>
            </div>
            {{ $rpp->links() }}
        </div>

        {{-- TAB 5: KALENDER --}}
        <div x-show="tab === 'kalender'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Kalender Pendidikan Akademik (Butir 10)</span>
                <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-kalender').showModal()" varian="primary" ukuran="sm" ikon="plus" label="Tambah Agenda" />
            </div>
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
                {{-- Desktop Table View --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-subtle border-b border-surface-border">
                            <tr>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Tanggal</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Kegiatan</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Jenis</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Tahun Ajaran</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Dokumen</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-alt">
                            @forelse($kalender as $kal)
                                <tr class="hover:bg-surface-base">
                                    <td class="px-4 py-3 font-mono text-xs text-ink-900">{{ $kal->tanggal_mulai->format('d/m/Y') }} {{ $kal->tanggal_selesai ? '- ' . $kal->tanggal_selesai->format('d/m/Y') : '' }}</td>
                                    <td class="px-4 py-3 font-semibold text-ink-900">{{ $kal->nama_kegiatan }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-muted-600">{{ ucfirst($kal->jenis) }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-muted-600">{{ $kal->tahunAjaran->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        @if($kal->dokumen_url)
                                            <x-komponen.ui.tombol tautan="{{ asset('storage/'.$kal->dokumen_url) }}" target="_blank" varian="action-download" ukuran="xs" ikon="download" label="Unduh" />
                                        @else
                                            <span class="text-xs text-muted-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                        <x-komponen.ui.tombol tipe="button" onclick="editKalender({{ $kal->toJson() }})" varian="action-edit" ukuran="xs" ikon="edit" label="Edit" />
                                        <form action="{{ route('admin.akreditasi.kalender.hapus', $kal) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini?')">
                                            @csrf @method('DELETE')
                                            <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada kalender pendidikan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Card View --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($kalender as $kal)
                        <div class="p-4 space-y-3 bg-white">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-surface-alt text-muted-600 mb-1">
                                        {{ ucfirst($kal->jenis) }}
                                    </span>
                                    <h4 class="text-sm font-bold text-ink-900 leading-snug">{{ $kal->nama_kegiatan }}</h4>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-xs text-muted-600 bg-surface-base p-2.5 rounded-lg border border-surface-border/60">
                                <div>
                                    <span class="text-[10px] text-muted-400 block uppercase font-bold">Tanggal</span>
                                    <span class="font-mono text-ink-900 font-medium text-[11px]">{{ $kal->tanggal_mulai->format('d/m/Y') }} {{ $kal->tanggal_selesai ? '- ' . $kal->tanggal_selesai->format('d/m/Y') : '' }}</span>
                                </div>
                                <div>
                                    <span class="text-[10px] text-muted-400 block uppercase font-bold">Tahun Ajaran</span>
                                    <span class="text-ink-900 font-medium text-[11px]">{{ $kal->tahunAjaran->nama ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 pt-1">
                                @if($kal->dokumen_url)
                                    <x-komponen.ui.tombol tautan="{{ asset('storage/'.$kal->dokumen_url) }}" target="_blank" varian="action-download" ukuran="sm" ikon="download" label="Unduh" kelas="flex-1 justify-center min-h-[44px]" />
                                @endif
                                <x-komponen.ui.tombol tipe="button" onclick="editKalender({{ $kal->toJson() }})" varian="action-edit" ukuran="sm" ikon="edit" label="Edit" kelas="flex-1 justify-center min-h-[44px]" />
                                <form action="{{ route('admin.akreditasi.kalender.hapus', $kal) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini?')" class="flex-1">
                                    @csrf @method('DELETE')
                                    <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="sm" ikon="trash" label="Hapus" kelas="w-full justify-center min-h-[44px]" />
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-muted-400">Belum ada kalender pendidikan.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- TAB 6: DESA BINAAN --}}
        <div x-show="tab === 'desa'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Kepemilikan / Keberadaan Desa Binaan (Butir 4 & 37)</span>
                <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-desa').showModal()" varian="primary" ukuran="sm" ikon="plus" label="Tambah Desa Binaan" />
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
                        <div class="flex flex-wrap gap-2">
                            @if($d->dokumen_url)
                                <x-komponen.ui.tombol tautan="{{ asset('storage/'.$d->dokumen_url) }}" target="_blank" varian="action-download" ukuran="xs" ikon="download" label="Bukti" />
                            @endif
                            <x-komponen.ui.tombol tipe="button" onclick="editDesa({{ $d->toJson() }})" varian="action-edit" ukuran="xs" ikon="edit" label="Edit" />
                            <form action="{{ route('admin.akreditasi.desa_binaan.hapus', $d) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus desa binaan?')">
                                @csrf @method('DELETE')
                                <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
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
    <dialog id="modal-kurikulum" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-lg bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen',
                        'label' => 'Dokumen Struktur Kurikulum (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-kurikulum').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT KURIKULUM --}}
    <dialog id="modal-edit-kurikulum" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-lg bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen',
                        'label' => 'Ganti Dokumen Kurikulum (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-kurikulum').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH SILABUS --}}
    <dialog id="modal-silabus" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen',
                        'label' => 'Dokumen Silabus (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-silabus').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT SILABUS --}}
    <dialog id="modal-edit-silabus" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen',
                        'label' => 'Ganti Dokumen Silabus (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-silabus').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH RPP --}}
    <dialog id="modal-rpp" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen',
                        'label' => 'Dokumen RPP (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-rpp').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT RPP --}}
    <dialog id="modal-edit-rpp" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen',
                        'label' => 'Ganti Dokumen RPP (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-rpp').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH KALENDER --}}
    <dialog id="modal-kalender" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Agenda Kalender Pendidikan</h3>
            <form action="{{ route('admin.akreditasi.kalender.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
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
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'dokumen_kalender_tambah',
                        'name' => 'dokumen',
                        'label' => 'Unggah Dokumen / Lampiran Kalender (Opsional)',
                        'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png,.webp,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/jpeg,image/png,image/webp',
                        'hint' => 'Format: PDF, DOC, DOCX, JPG, PNG, WebP (Maks. 10MB)',
                        'maxSize' => 10,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-kalender').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT KALENDER --}}
    <dialog id="modal-edit-kalender" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Agenda Kalender</h3>
            <form id="form-edit-kalender" method="POST" enctype="multipart/form-data" class="space-y-3">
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
                <div id="edit-kal-dokumen-wrap" class="hidden rounded-xl border border-emerald-200 bg-emerald-50/70 px-3 py-2 flex items-center justify-between gap-2 text-xs">
                    <span class="font-semibold text-emerald-800 truncate">Dokumen kalender sudah terpasang</span>
                    <a id="edit-kal-dokumen-link" href="#" target="_blank" class="font-bold text-navy-900 underline shrink-0">Lihat Berkas</a>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'dokumen_kalender_edit',
                        'name' => 'dokumen',
                        'label' => 'Ganti Dokumen / Lampiran Kalender (Opsional)',
                        'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png,.webp,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/jpeg,image/png,image/webp',
                        'hint' => 'Format: PDF, DOC, DOCX, JPG, PNG, WebP (Maks. 10MB)',
                        'maxSize' => 10,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-kalender').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH DESA BINAAN --}}
    <dialog id="modal-desa" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Desa Binaan</h3>
            <form action="{{ route('admin.akreditasi.desa_binaan.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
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
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'dokumen_desa_tambah',
                        'name' => 'dokumen',
                        'label' => 'Unggah SK / Surat Keterangan / Dokumentasi Desa Binaan (Opsional)',
                        'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png,.webp,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/jpeg,image/png,image/webp',
                        'hint' => 'Format: PDF, DOC, DOCX, JPG, PNG, WebP (Maks. 10MB)',
                        'maxSize' => 10,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-desa').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT DESA BINAAN --}}
    <dialog id="modal-edit-desa" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Desa Binaan</h3>
            <form id="form-edit-desa" method="POST" enctype="multipart/form-data" class="space-y-3">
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
                <div id="edit-d-dokumen-wrap" class="hidden rounded-xl border border-emerald-200 bg-emerald-50/70 px-3 py-2 flex items-center justify-between gap-2 text-xs">
                    <span class="font-semibold text-emerald-800 truncate">Dokumen desa binaan sudah terpasang</span>
                    <a id="edit-d-dokumen-link" href="#" target="_blank" class="font-bold text-navy-900 underline shrink-0">Lihat Berkas</a>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'dokumen_desa_edit',
                        'name' => 'dokumen',
                        'label' => 'Ganti SK / Surat Keterangan / Dokumentasi Desa Binaan (Opsional)',
                        'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png,.webp,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/jpeg,image/png,image/webp',
                        'hint' => 'Format: PDF, DOC, DOCX, JPG, PNG, WebP (Maks. 10MB)',
                        'maxSize' => 10,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-desa').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>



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

        const storageBaseUrlKurikulum = @json(asset('storage'));

        function resetDropzoneKurikulum(id) {
            window.dispatchEvent(new CustomEvent('reset-dropzone', { detail: { id } }));
        }

        function setPreviewLinkKurikulum(wrapId, linkId, path) {
            const wrap = document.getElementById(wrapId);
            const link = document.getElementById(linkId);
            if (!wrap || !link) return;
            if (path) {
                link.href = storageBaseUrlKurikulum + '/' + String(path).replace(/^\/+/, '');
                wrap.classList.remove('hidden');
            } else {
                link.href = '#';
                wrap.classList.add('hidden');
            }
        }

        function editKalender(data) {
            document.getElementById('form-edit-kalender').action = '/admin/akreditasi/kalender/' + data.id;
            document.getElementById('edit-kal-ta').value = data.tahun_ajaran_id || '';
            document.getElementById('edit-kal-nama').value = data.nama_kegiatan || '';
            document.getElementById('edit-kal-mulai').value = data.tanggal_mulai ? data.tanggal_mulai.substring(0, 10) : '';
            document.getElementById('edit-kal-selesai').value = data.tanggal_selesai ? data.tanggal_selesai.substring(0, 10) : '';
            document.getElementById('edit-kal-jenis').value = data.jenis || 'kegiatan';
            resetDropzoneKurikulum('dokumen_kalender_edit');
            setPreviewLinkKurikulum('edit-kal-dokumen-wrap', 'edit-kal-dokumen-link', data.dokumen_url);
            document.getElementById('modal-edit-kalender').showModal();
        }

        function editDesa(data) {
            document.getElementById('form-edit-desa').action = '/admin/akreditasi/desa-binaan/' + data.id;
            document.getElementById('edit-d-nama').value = data.nama_desa || '';
            document.getElementById('edit-d-kec').value = data.kecamatan || '';
            document.getElementById('edit-d-kab').value = data.kabupaten || '';
            document.getElementById('edit-d-prov').value = data.provinsi || '';
            document.getElementById('edit-d-visi').value = data.keterkaitan_visi_misi || '';
            resetDropzoneKurikulum('dokumen_desa_edit');
            setPreviewLinkKurikulum('edit-d-dokumen-wrap', 'edit-d-dokumen-link', data.dokumen_url);
            document.getElementById('modal-edit-desa').showModal();
        }
    </script>
@endsection

@extends('layouts.admin')

@section('judul_halaman', 'Sarana & Prasarana')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-ink-900">Akreditasi</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Sarana & Prasarana</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-serif italic text-ink-900">Sarana & Prasarana</h1>
            <p class="text-xs text-muted-600 mt-1">Standar 5 BAN-PNF (Butir 24-29: Inventaris Peralatan, Bahan Ajar, Ruangan, & Status Gedung)</p>
        </div>
    </div>

    {{-- Ringkasan Metrik --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-surface-border rounded-lg p-4">
            <div class="text-xs text-muted-600 uppercase font-bold tracking-wider">Total Alat</div>
            <div class="text-2xl font-bold font-mono text-ink-900 mt-1">{{ $statistik['total_peralatan'] }} <span class="text-xs font-normal text-status-success">({{ $statistik['kondisi_baik'] }} baik)</span></div>
        </div>
        <div class="bg-white border border-surface-border rounded-lg p-4">
            <div class="text-xs text-muted-600 uppercase font-bold tracking-wider">Judul Bahan Ajar</div>
            <div class="text-2xl font-bold font-mono text-ink-900 mt-1">{{ $statistik['total_bahan_ajar'] }}</div>
        </div>
        <div class="bg-white border border-surface-border rounded-lg p-4">
            <div class="text-xs text-muted-600 uppercase font-bold tracking-wider">Total Ruangan</div>
            <div class="text-2xl font-bold font-mono text-ink-900 mt-1">{{ $statistik['total_ruangan'] }}</div>
        </div>
        <div class="bg-white border border-surface-border rounded-lg p-4">
            <div class="text-xs text-muted-600 uppercase font-bold tracking-wider">Total Luas Ruangan</div>
            <div class="text-2xl font-bold font-mono text-ink-900 mt-1">{{ $statistik['total_luas_m2'] }} <span class="text-xs font-normal text-muted-600">m²</span></div>
        </div>
    </div>

    {{-- Status Kepatuhan & Checklist Standar 5 (Sarpras) --}}
    @php
        $cekSarpras = [
            ['nama' => 'Peralatan Pembelajaran', 'status' => \App\Models\InventarisPeralatan::where('jenis', 'pembelajaran')->exists(), 'tab' => 'inventaris'],
            ['nama' => 'Peralatan Praktik Belajar & Lab IT', 'status' => \App\Models\InventarisPeralatan::where('jenis', 'praktik')->exists(), 'tab' => 'inventaris'],
            ['nama' => 'Bahan Ajar & Modul (>=5 judul)', 'status' => \App\Models\BahanAjar::count() >= 5, 'tab' => 'bahan'],
            ['nama' => 'Ruang Teori & Praktik', 'status' => \App\Models\Ruangan::exists(), 'tab' => 'ruangan'],
            ['nama' => 'Status Kepemilikan Gedung (SHM)', 'status' => \App\Models\KepemilikanGedung::exists(), 'tab' => 'gedung'],
        ];
        $totalCekSarpras = count($cekSarpras);
        $terpenuhiCekSarpras = collect($cekSarpras)->where('status', true)->count();
        $persenCekSarpras = round(($terpenuhiCekSarpras / $totalCekSarpras) * 100);
    @endphp

    <div x-data="{ 
        tab: (new URLSearchParams(window.location.search)).get('tab') || '{{ request('tab', 'inventaris') }}',
        pilihTab(namaTab) {
            this.tab = namaTab;
            const url = new URL(window.location);
            url.searchParams.set('tab', namaTab);
            window.history.replaceState({}, '', url);
        }
    }" class="space-y-6">
        <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full {{ $persenCekSarpras === 100 ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                        Checklist Kepatuhan Standar 5 (Sarana &amp; Prasarana)
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pemantauan inventaris peralatan praktik, bahan ajar, ruangan belajar, dan bukti kepemilikan gedung</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-mono font-bold px-3 py-1 rounded-full {{ $persenCekSarpras >= 90 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        {{ $terpenuhiCekSarpras }}/{{ $totalCekSarpras }} Terpenuhi ({{ $persenCekSarpras }}%)
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
                @foreach($cekSarpras as $item)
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
        {{-- Tabs --}}
        <div class="flex border-b border-surface-border gap-2 overflow-x-auto pb-px">
            <button @click="pilihTab('inventaris')" :class="tab === 'inventaris' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Inventaris Peralatan (Butir 24, 27)
            </button>
            <button @click="pilihTab('bahan')" :class="tab === 'bahan' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Bahan Ajar & Modul (Butir 25, 26)
            </button>
            <button @click="pilihTab('ruangan')" :class="tab === 'ruangan' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Ruangan Lembaga (Butir 28)
            </button>
            <button @click="pilihTab('gedung')" :class="tab === 'gedung' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Kepemilikan Gedung (Butir 29)
            </button>
        </div>

        {{-- TAB 1: INVENTARIS --}}
        <div x-show="tab === 'inventaris'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Daftar peralatan pembelajaran teori & praktik</span>
                <button onclick="document.getElementById('modal-inventaris').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    Tambah Peralatan
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
                {{-- TAMPILAN DESKTOP (TABEL) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-subtle border-b border-surface-border">
                            <tr>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Nama Alat</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Jenis</th>
                                <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Jumlah</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Kondisi</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Pengadaan</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Bukti / Foto</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-alt">
                            @forelse($inventaris as $inv)
                                <tr class="hover:bg-surface-base">
                                    <td class="px-4 py-3 font-semibold text-ink-900">
                                        {{ $inv->nama_alat }}
                                        @if($inv->kode_alat)<span class="text-xs font-mono text-muted-600 block">{{ $inv->kode_alat }}</span>@endif
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $inv->jenis === 'praktik' ? 'bg-status-purple-bg text-status-purple' : 'bg-status-info-bg text-status-info' }}">
                                            {{ ucfirst($inv->jenis) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center font-mono font-bold">{{ $inv->jumlah }}</td>
                                    <td class="px-4 py-3 text-xs">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $inv->kondisi === 'baik' ? 'bg-status-success-bg text-status-success' : 'bg-status-danger-bg text-status-danger' }}">
                                            {{ ucfirst(str_replace('_', ' ', $inv->kondisi)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-muted-600">{{ $inv->sumber_pengadaan ?? '-' }} ({{ $inv->tahun_pengadaan ?? '-' }})</td>
                                    <td class="px-4 py-3">
                                        @if($inv->dokumen_url)
                                            <a href="{{ asset('storage/'.$inv->dokumen_url) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-status-info hover:underline">
                                                <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                                <span>Lihat</span>
                                            </a>
                                        @else
                                            <span class="text-xs text-muted-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                        <button onclick="editInventaris({{ $inv->toJson() }})" class="text-xs font-bold text-muted-600 hover:text-ink-900">Edit</button>
                                        <form action="{{ route('admin.akreditasi.sarpras.inventaris.hapus', $inv) }}" method="POST" onsubmit="return confirm('Hapus peralatan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-status-danger hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada peralatan terdaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- TAMPILAN MOBILE (CARD VIEW) --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($inventaris as $inv)
                        <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="font-bold text-sm text-ink-900">{{ $inv->nama_alat }}</h4>
                                    @if($inv->kode_alat)
                                        <span class="text-[11px] font-mono text-muted-500 block mt-0.5">{{ $inv->kode_alat }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $inv->jenis === 'praktik' ? 'bg-status-purple-bg text-status-purple' : 'bg-status-info-bg text-status-info' }}">
                                        {{ ucfirst($inv->jenis) }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $inv->kondisi === 'baik' ? 'bg-status-success-bg text-status-success' : 'bg-status-danger-bg text-status-danger' }}">
                                        {{ ucfirst(str_replace('_', ' ', $inv->kondisi)) }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs py-2 px-3 bg-surface-base rounded-xl border border-surface-border">
                                <div>
                                    <span class="text-[10px] font-bold uppercase text-muted-400 block">Jumlah Unit</span>
                                    <span class="font-black text-slate-900 font-mono text-sm">{{ $inv->jumlah }} unit</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold uppercase text-muted-400 block">Sumber & Thn</span>
                                    <span class="font-semibold text-slate-700">{{ $inv->sumber_pengadaan ?? '-' }} ({{ $inv->tahun_pengadaan ?? '-' }})</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                @if($inv->dokumen_url)
                                    <a href="{{ asset('storage/'.$inv->dokumen_url) }}" target="_blank"
                                       class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">
                                        <x-komponen.ikon nama="eye" kelas="w-4 h-4 text-slate-600" />
                                        <span>Bukti</span>
                                    </a>
                                @endif
                                <button type="button" onclick="editInventaris({{ $inv->toJson() }})"
                                        class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-bold border border-sky-200 transition-colors">
                                    <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.akreditasi.sarpras.inventaris.hapus', $inv) }}" method="POST"
                                      onsubmit="return confirm('Hapus peralatan ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-muted-400 font-medium">Belum ada peralatan terdaftar.</div>
                    @endforelse
                </div>
            </div>
            {{ $inventaris->links() }}
        </div>

        {{-- TAB 2: BAHAN AJAR --}}
        <div x-show="tab === 'bahan'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Daftar buku teks, modul pembelajaran, dan LKS (Butir 25, 26)</span>
                <button onclick="document.getElementById('modal-bahan').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    Tambah Bahan Ajar
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
                {{-- TAMPILAN DESKTOP (TABEL) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-subtle border-b border-surface-border">
                            <tr>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Judul Bahan Ajar</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Mapel</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Jenis</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Pengarang / Penerbit</th>
                                <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Eks.</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Berkas</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-alt">
                            @forelse($bahanAjar as $b)
                                <tr class="hover:bg-surface-base">
                                    <td class="px-4 py-3 font-semibold text-ink-900">{{ $b->judul }}</td>
                                    <td class="px-4 py-3 text-xs text-muted-600">{{ $b->mataPelajaran->nama ?? 'Umum' }}</td>
                                    <td class="px-4 py-3 text-xs"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-muted-600">{{ ucfirst($b->jenis) }}</span></td>
                                    <td class="px-4 py-3 text-xs text-muted-600">{{ $b->pengarang ?? '-' }} ({{ $b->penerbit ?? '-' }})</td>
                                    <td class="px-4 py-3 text-center font-mono">{{ $b->jumlah_eksemplar }}</td>
                                    <td class="px-4 py-3">
                                        @if($b->dokumen_url)
                                            <a href="{{ asset('storage/'.$b->dokumen_url) }}" target="_blank" class="text-xs text-status-info hover:underline">Unduh</a>
                                        @else
                                            <span class="text-xs text-muted-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                        <button onclick="editBahanAjar({{ $b->toJson() }})" class="text-xs font-bold text-muted-600 hover:text-ink-900">Edit</button>
                                        <form action="{{ route('admin.akreditasi.sarpras.bahan_ajar.hapus', $b) }}" method="POST" onsubmit="return confirm('Hapus bahan ajar ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-status-danger hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada bahan ajar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- TAMPILAN MOBILE (CARD VIEW) --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($bahanAjar as $b)
                        <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="font-bold text-sm text-ink-900">{{ $b->judul }}</h4>
                                    <span class="text-[11px] text-muted-500">{{ $b->mataPelajaran->nama ?? 'Umum' }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-muted-600 shrink-0">
                                    {{ ucfirst($b->jenis) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs py-2 px-3 bg-surface-base rounded-xl border border-surface-border">
                                <div>
                                    <span class="text-[10px] font-bold uppercase text-muted-400 block">Pengarang/Penerbit</span>
                                    <span class="font-semibold text-slate-700 truncate block">{{ $b->pengarang ?? '-' }} ({{ $b->penerbit ?? '-' }})</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] font-bold uppercase text-muted-400 block">Eksemplar</span>
                                    <span class="font-mono font-black text-slate-900">{{ $b->jumlah_eksemplar }} eks</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                @if($b->dokumen_url)
                                    <a href="{{ asset('storage/'.$b->dokumen_url) }}" target="_blank"
                                       class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">
                                        <x-komponen.ikon nama="download" kelas="w-4 h-4 text-slate-600" />
                                        <span>Unduh Berkas</span>
                                    </a>
                                @endif
                                <button type="button" onclick="editBahanAjar({{ $b->toJson() }})"
                                        class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-bold border border-sky-200 transition-colors">
                                    <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.akreditasi.sarpras.bahan_ajar.hapus', $b) }}" method="POST"
                                      onsubmit="return confirm('Hapus bahan ajar ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-muted-400 font-medium">Belum ada bahan ajar.</div>
                    @endforelse
                </div>
            </div>
            {{ $bahanAjar->links() }}
        </div>

        {{-- TAB 3: RUANGAN --}}
        <div x-show="tab === 'ruangan'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Kondisi dan ketersediaan ruangan (Butir 28)</span>
                <button onclick="document.getElementById('modal-ruangan').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    Tambah Ruangan
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($ruangan as $rng)
                    <div class="bg-white border border-surface-border rounded-lg p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-bold text-sm text-ink-900">{{ $rng->nama_ruangan }}</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-muted-600">{{ ucfirst($rng->jenis) }}</span>
                        </div>
                        <div class="space-y-1 text-xs text-muted-600 mb-4">
                            <div><span class="font-semibold text-ink-900">Luas:</span> {{ $rng->luas_m2 ?? '-' }} m²</div>
                            <div><span class="font-semibold text-ink-900">Kapasitas:</span> {{ $rng->kapasitas ?? '-' }} orang</div>
                            <div><span class="font-semibold text-ink-900">Kondisi:</span> <span class="font-bold text-status-success">{{ ucfirst($rng->kondisi) }}</span></div>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="editRuangan({{ $rng->toJson() }})" class="flex-1 min-h-[44px] text-center text-xs font-bold text-muted-600 border border-surface-border rounded-lg py-1.5 hover:bg-surface-muted">Edit</button>
                            @if($rng->dokumen_url)
                                <a href="{{ asset('storage/'.$rng->dokumen_url) }}" target="_blank" class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1 text-center text-xs font-bold text-status-info border border-blue-200 rounded-lg py-1.5 hover:bg-blue-50">
                                    <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                    <span>Bukti</span>
                                </a>
                            @endif
                            <form action="{{ route('admin.akreditasi.sarpras.ruangan.hapus', $rng) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus ruangan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full min-h-[44px] text-xs font-bold text-status-danger border border-status-danger-border rounded-lg py-1.5 hover:bg-status-danger-bg">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-dashed border-surface-border rounded-lg p-8 text-center text-xs text-muted-400">
                        Belum ada ruangan terdaftar.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TAB 4: KEPEMILIKAN GEDUNG --}}
        <div x-show="tab === 'gedung'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Status kepemilikan lahan dan gedung PKBM (Butir 29)</span>
                <button onclick="document.getElementById('modal-gedung').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    Tambah Gedung / Lahan
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($gedung as $gd)
                    <div class="bg-white border border-surface-border rounded-lg p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-bold text-sm text-ink-900">{{ $gd->nama_gedung }}</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-status-success-bg text-status-success">{{ ucfirst(str_replace('_', ' ', $gd->status)) }}</span>
                        </div>
                        <p class="text-xs text-muted-600 mb-3">{{ $gd->alamat ?? 'Alamat lembaga' }}</p>
                        <div class="space-y-1 text-xs text-muted-600 mb-4">
                            <div><span class="font-semibold text-ink-900">Luas Tanah:</span> {{ $gd->luas_tanah_m2 ?? '-' }} m² | <span class="font-semibold text-ink-900">Bangunan:</span> {{ $gd->luas_bangunan_m2 ?? '-' }} m²</div>
                            @if($gd->nomor_sertifikat)<div><span class="font-semibold text-ink-900">No. Sertifikat:</span> {{ $gd->nomor_sertifikat }}</div>@endif
                        </div>
                        <div class="flex gap-2">
                            <button onclick="editGedung({{ $gd->toJson() }})" class="flex-1 text-center text-xs font-bold text-muted-600 border border-surface-border rounded-lg py-1.5 hover:bg-surface-muted">Edit</button>
                            @if($gd->dokumen_url)
                                <a href="{{ asset('storage/'.$gd->dokumen_url) }}" target="_blank" class="flex-1 text-center text-xs font-bold text-status-info border border-blue-200 rounded-lg py-1.5 hover:bg-blue-50">Bukti</a>
                            @endif
                            <form action="{{ route('admin.akreditasi.sarpras.gedung.hapus', $gd) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus data gedung ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full text-xs font-bold text-status-danger border border-status-danger-border rounded-lg py-1.5 hover:bg-status-danger-bg">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-dashed border-surface-border rounded-lg p-8 text-center text-xs text-muted-400">
                        Belum ada data kepemilikan gedung / lahan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH INVENTARIS --}}
    <dialog id="modal-inventaris" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Inventaris Peralatan</h3>
            <form action="{{ route('admin.akreditasi.sarpras.inventaris.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Peralatan *</label>
                    <input type="text" name="nama_alat" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kode Alat</label>
                        <input type="text" name="kode_alat" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis *</label>
                        <select name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="pembelajaran">Pembelajaran Teori (Butir 24)</option>
                            <option value="praktik">Peralatan Praktik (Butir 27)</option>
                            <option value="kantor">Kantor / Administrasi</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah *</label>
                        <input type="number" name="jumlah" value="1" min="1" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kondisi *</label>
                        <select name="kondisi" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="baik">Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Pengadaan</label>
                        <input type="number" name="tahun_pengadaan" min="1900" max="2100" value="{{ date('Y') }}" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Sumber</label>
                        <input type="text" name="sumber_pengadaan" placeholder="APBN/BOP/Swadana" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'dokumen_inventaris_tambah',
                        'name' => 'dokumen',
                        'label' => 'Unggah Foto / Bukti Inventaris (Opsional)',
                        'accept' => '.pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp',
                        'hint' => 'Format: JPG, PNG, WebP, PDF (Maks. 10MB)',
                        'maxSize' => 10,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-inventaris').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT INVENTARIS --}}
    <dialog id="modal-edit-inventaris" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Inventaris Peralatan</h3>
            <form id="form-edit-inventaris" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Peralatan *</label>
                    <input type="text" id="edit-inv-nama" name="nama_alat" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kode Alat</label>
                        <input type="text" id="edit-inv-kode" name="kode_alat" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis *</label>
                        <select id="edit-inv-jenis" name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="pembelajaran">Pembelajaran Teori (Butir 24)</option>
                            <option value="praktik">Peralatan Praktik (Butir 27)</option>
                            <option value="kantor">Kantor / Administrasi</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah *</label>
                        <input type="number" id="edit-inv-jumlah" name="jumlah" min="1" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kondisi *</label>
                        <select id="edit-inv-kondisi" name="kondisi" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="baik">Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Pengadaan</label>
                        <input type="number" id="edit-inv-tahun" name="tahun_pengadaan" min="1900" max="2100" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Sumber</label>
                        <input type="text" id="edit-inv-sumber" name="sumber_pengadaan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div id="edit-inv-dokumen-wrap" class="hidden rounded-xl border border-emerald-200 bg-emerald-50/70 px-3 py-2 flex items-center justify-between gap-2 text-xs">
                    <span class="font-semibold text-emerald-800 truncate">Bukti / foto sudah terpasang</span>
                    <a id="edit-inv-dokumen-link" href="#" target="_blank" class="font-bold text-navy-900 underline shrink-0">Lihat Berkas</a>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'dokumen_inventaris_edit',
                        'name' => 'dokumen',
                        'label' => 'Ganti Foto / Bukti Inventaris (Opsional)',
                        'accept' => '.pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp',
                        'hint' => 'Format: JPG, PNG, WebP, PDF (Maks. 10MB)',
                        'maxSize' => 10,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-inventaris').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH BAHAN AJAR --}}
    <dialog id="modal-bahan" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Bahan Ajar / Modul</h3>
            <form action="{{ route('admin.akreditasi.sarpras.bahan_ajar.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul Bahan Ajar *</label>
                    <input type="text" name="judul" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis</label>
                        <select name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="buku">Buku Teks</option>
                            <option value="modul">Modul Pembelajaran</option>
                            <option value="lks">LKS</option>
                            <option value="digital">Bahan Ajar Digital</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah Eksemplar</label>
                        <input type="number" name="jumlah_eksemplar" value="1" min="1" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Pengarang</label>
                        <input type="text" name="pengarang" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Penerbit</label>
                        <input type="text" name="penerbit" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'file_dokumen_bahan_ajar_tambah',
                        'name' => 'file_dokumen',
                        'label' => 'Upload Berkas Bahan Ajar (PDF / DOCX / PPTX)',
                        'accept' => '.pdf,.epub,.doc,.docx,.ppt,.pptx,.zip,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'hint' => 'Format: PDF, DOC, DOCX, PPT, PPTX, EPUB, ZIP (Maks. 25MB)',
                        'maxSize' => 25,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-bahan').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT BAHAN AJAR --}}
    <dialog id="modal-edit-bahan" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Bahan Ajar / Modul</h3>
            <form id="form-edit-bahan" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul Bahan Ajar *</label>
                    <input type="text" id="edit-b-judul" name="judul" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis</label>
                        <select id="edit-b-jenis" name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="buku">Buku Teks</option>
                            <option value="modul">Modul Pembelajaran</option>
                            <option value="lks">LKS</option>
                            <option value="digital">Bahan Ajar Digital</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah Eksemplar</label>
                        <input type="number" id="edit-b-jumlah" name="jumlah_eksemplar" min="1" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Pengarang</label>
                        <input type="text" id="edit-b-pengarang" name="pengarang" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Penerbit</label>
                        <input type="text" id="edit-b-penerbit" name="penerbit" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'file_dokumen_bahan_ajar_edit',
                        'name' => 'file_dokumen',
                        'label' => 'Ganti Berkas Bahan Ajar (PDF / DOCX / PPTX)',
                        'accept' => '.pdf,.epub,.doc,.docx,.ppt,.pptx,.zip,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'hint' => 'Format: PDF, DOC, DOCX, PPT, PPTX, EPUB, ZIP (Maks. 25MB)',
                        'maxSize' => 25,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-bahan').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH RUANGAN --}}
    <dialog id="modal-ruangan" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Ruangan</h3>
            <form action="{{ route('admin.akreditasi.sarpras.ruangan.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Ruangan *</label>
                    <input type="text" name="nama_ruangan" placeholder="Ruang Belajar Paket C..." required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis</label>
                        <select name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="belajar">Ruang Belajar / Kelas</option>
                            <option value="kantor">Ruang Kantor / Pimpinan</option>
                            <option value="praktik">Ruang Praktik / Komputer</option>
                            <option value="perpustakaan">Perpustakaan / TBM</option>
                            <option value="toilet">Toilet</option>
                            <option value="gudang">Gudang</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kondisi</label>
                        <select name="kondisi" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="baik">Baik</option>
                            <option value="cukup">Cukup</option>
                            <option value="kurang">Kurang</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Luas (m²)</label>
                        <input type="number" step="0.1" name="luas_m2" min="0" placeholder="48" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kapasitas (Orang)</label>
                        <input type="number" name="kapasitas" min="0" placeholder="30" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'dokumen_ruangan_tambah',
                        'name' => 'dokumen',
                        'label' => 'Unggah Foto / Denah Ruangan (Opsional)',
                        'accept' => '.pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp',
                        'hint' => 'Format: JPG, PNG, WebP, PDF (Maks. 10MB)',
                        'maxSize' => 10,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-ruangan').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT RUANGAN --}}
    <dialog id="modal-edit-ruangan" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Ruangan</h3>
            <form id="form-edit-ruangan" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Ruangan *</label>
                    <input type="text" id="edit-rng-nama" name="nama_ruangan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis</label>
                        <select id="edit-rng-jenis" name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="belajar">Ruang Belajar / Kelas</option>
                            <option value="kantor">Ruang Kantor / Pimpinan</option>
                            <option value="praktik">Ruang Praktik / Komputer</option>
                            <option value="perpustakaan">Perpustakaan / TBM</option>
                            <option value="toilet">Toilet</option>
                            <option value="gudang">Gudang</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kondisi</label>
                        <select id="edit-rng-kondisi" name="kondisi" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="baik">Baik</option>
                            <option value="cukup">Cukup</option>
                            <option value="kurang">Kurang</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Luas (m²)</label>
                        <input type="number" step="0.1" id="edit-rng-luas" name="luas_m2" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kapasitas (Orang)</label>
                        <input type="number" id="edit-rng-kapasitas" name="kapasitas" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div id="edit-rng-dokumen-wrap" class="hidden rounded-xl border border-emerald-200 bg-emerald-50/70 px-3 py-2 flex items-center justify-between gap-2 text-xs">
                    <span class="font-semibold text-emerald-800 truncate">Foto / denah ruangan sudah terpasang</span>
                    <a id="edit-rng-dokumen-link" href="#" target="_blank" class="font-bold text-navy-900 underline shrink-0">Lihat Berkas</a>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'dokumen_ruangan_edit',
                        'name' => 'dokumen',
                        'label' => 'Ganti Foto / Denah Ruangan (Opsional)',
                        'accept' => '.pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp',
                        'hint' => 'Format: JPG, PNG, WebP, PDF (Maks. 10MB)',
                        'maxSize' => 10,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-ruangan').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH GEDUNG --}}
    <dialog id="modal-gedung" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Kepemilikan Gedung / Lahan</h3>
            <form action="{{ route('admin.akreditasi.sarpras.gedung.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Gedung / Lokasi *</label>
                    <input type="text" name="nama_gedung" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Status Kepemilikan *</label>
                    <select name="status" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                        <option value="milik_sendiri">Milik Sendiri</option>
                        <option value="pemerintah">Pemerintah</option>
                        <option value="sewa">Sewa</option>
                        <option value="pinjam">Pinjam Pakai</option>
                        <option value="wakaf">Wakaf</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Luas Tanah (m²)</label>
                        <input type="number" step="0.1" name="luas_tanah_m2" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Luas Bangunan (m²)</label>
                        <input type="number" step="0.1" name="luas_bangunan_m2" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nomor Sertifikat / Akta</label>
                    <input type="text" name="nomor_sertifikat" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'dokumen_gedung_tambah',
                        'name' => 'dokumen',
                        'label' => 'Unggah Bukti Sertifikat / Surat (PDF / Gambar)',
                        'accept' => '.pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp',
                        'hint' => 'Format: PDF, JPG, PNG, WebP (Maks. 10MB)',
                        'maxSize' => 10,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-gedung').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT GEDUNG --}}
    <dialog id="modal-edit-gedung" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Kepemilikan Gedung / Lahan</h3>
            <form id="form-edit-gedung" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Gedung / Lokasi *</label>
                    <input type="text" id="edit-gd-nama" name="nama_gedung" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Status Kepemilikan *</label>
                    <select id="edit-gd-status" name="status" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                        <option value="milik_sendiri">Milik Sendiri</option>
                        <option value="pemerintah">Pemerintah</option>
                        <option value="sewa">Sewa</option>
                        <option value="pinjam">Pinjam Pakai</option>
                        <option value="wakaf">Wakaf</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Luas Tanah (m²)</label>
                        <input type="number" step="0.1" id="edit-gd-tanah" name="luas_tanah_m2" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Luas Bangunan (m²)</label>
                        <input type="number" step="0.1" id="edit-gd-bangunan" name="luas_bangunan_m2" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nomor Sertifikat / Akta</label>
                    <input type="text" id="edit-gd-nomor" name="nomor_sertifikat" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'id' => 'dokumen_gedung_edit',
                        'name' => 'dokumen',
                        'label' => 'Ganti Bukti Dokumen (PDF / Gambar)',
                        'accept' => '.pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp',
                        'hint' => 'Format: PDF, JPG, PNG, WebP (Maks. 10MB)',
                        'maxSize' => 10,
                        'crop' => false,
                        'compress' => false,
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-gedung').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>



    <script>
        const storageBaseUrlSarpras = @json(asset('storage'));

        function resetDropzoneSarpras(id) {
            window.dispatchEvent(new CustomEvent('reset-dropzone', { detail: { id } }));
        }

        function setPreviewLinkSarpras(wrapId, linkId, path) {
            const wrap = document.getElementById(wrapId);
            const link = document.getElementById(linkId);
            if (!wrap || !link) return;
            if (path) {
                link.href = storageBaseUrlSarpras + '/' + String(path).replace(/^\/+/, '');
                wrap.classList.remove('hidden');
            } else {
                link.href = '#';
                wrap.classList.add('hidden');
            }
        }

        function editInventaris(data) {
            document.getElementById('form-edit-inventaris').action = '/admin/akreditasi/sarpras/inventaris/' + data.id;
            document.getElementById('edit-inv-nama').value = data.nama_alat || '';
            document.getElementById('edit-inv-kode').value = data.kode_alat || '';
            document.getElementById('edit-inv-jenis').value = data.jenis || 'pembelajaran';
            document.getElementById('edit-inv-jumlah').value = data.jumlah || 1;
            document.getElementById('edit-inv-kondisi').value = data.kondisi || 'baik';
            document.getElementById('edit-inv-tahun').value = data.tahun_pengadaan || '';
            document.getElementById('edit-inv-sumber').value = data.sumber_pengadaan || '';
            resetDropzoneSarpras('dokumen_inventaris_edit');
            setPreviewLinkSarpras('edit-inv-dokumen-wrap', 'edit-inv-dokumen-link', data.dokumen_url);
            document.getElementById('modal-edit-inventaris').showModal();
        }

        function editBahanAjar(data) {
            document.getElementById('form-edit-bahan').action = '/admin/akreditasi/sarpras/bahan-ajar/' + data.id;
            document.getElementById('edit-b-judul').value = data.judul || '';
            document.getElementById('edit-b-jenis').value = data.jenis || 'buku';
            document.getElementById('edit-b-jumlah').value = data.jumlah_eksemplar || 1;
            document.getElementById('edit-b-pengarang').value = data.pengarang || '';
            document.getElementById('edit-b-penerbit').value = data.penerbit || '';
            resetDropzoneSarpras('file_dokumen_bahan_ajar_edit');
            document.getElementById('modal-edit-bahan').showModal();
        }

        function editRuangan(data) {
            document.getElementById('form-edit-ruangan').action = '/admin/akreditasi/sarpras/ruangan/' + data.id;
            document.getElementById('edit-rng-nama').value = data.nama_ruangan || '';
            document.getElementById('edit-rng-jenis').value = data.jenis || 'belajar';
            document.getElementById('edit-rng-kondisi').value = data.kondisi || 'baik';
            document.getElementById('edit-rng-luas').value = data.luas_m2 || '';
            document.getElementById('edit-rng-kapasitas').value = data.kapasitas || '';
            resetDropzoneSarpras('dokumen_ruangan_edit');
            setPreviewLinkSarpras('edit-rng-dokumen-wrap', 'edit-rng-dokumen-link', data.dokumen_url);
            document.getElementById('modal-edit-ruangan').showModal();
        }

        function editGedung(data) {
            document.getElementById('form-edit-gedung').action = '/admin/akreditasi/sarpras/gedung/' + data.id;
            document.getElementById('edit-gd-nama').value = data.nama_gedung || '';
            document.getElementById('edit-gd-status').value = data.status || 'milik_sendiri';
            document.getElementById('edit-gd-tanah').value = data.luas_tanah_m2 || '';
            document.getElementById('edit-gd-bangunan').value = data.luas_bangunan_m2 || '';
            document.getElementById('edit-gd-nomor').value = data.nomor_sertifikat || '';
            resetDropzoneSarpras('dokumen_gedung_edit');
            document.getElementById('modal-edit-gedung').showModal();
        }
    </script>
@endsection

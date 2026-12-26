@extends('layouts.admin')

@section('judul_halaman', 'Buku Induk Murid Lengkap')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Buku Induk</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Buku Induk Murid Lengkap
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Arsip buku induk murid lengkap, penguncian berkas sah, dan nilai hasil belajar (e-Rapor).
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2 sm:gap-2.5 w-full md:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.buat') }}" varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Tambah Murid Baru
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.impor.index') }}" varian="emerald" ukuran="sm" ikon="upload" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Impor Excel
            </x-komponen.ui.tombol>
            <div x-data="{ menuEkspor: false }" class="relative w-full sm:w-auto">
                <x-komponen.ui.tombol tipe="button" @click="menuEkspor = !menuEkspor" @click.outside="menuEkspor = false" varian="secondary" ukuran="sm" ikon="download" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Ekspor Excel
                </x-komponen.ui.tombol>
                <div
                    x-show="menuEkspor"
                    x-transition
                    style="display: none;"
                    class="sm:absolute sm:right-0 mt-2 w-full sm:w-64 rounded-2xl bg-white border border-slate-200 shadow-lg p-1.5 z-30 space-y-1"
                >
                    <a
                        href="{{ route('admin.buku_induk.ekspor', array_merge(request()->only(['program', 'status', 'status_kunci', 'kelengkapan', 'q']), ['jenis' => 'lengkap'])) }}"
                        @click="menuEkspor = false"
                        class="flex items-start gap-2.5 p-2.5 rounded-xl hover:bg-slate-50 transition-colors"
                    >
                        <x-komponen.ikon nama="document-arrow-down" kelas="w-4 h-4 text-emerald-700 shrink-0 mt-0.5" />
                        <div>
                            <div class="text-xs font-bold text-ink-900">Ekspor Lengkap (Bagian A-L)</div>
                            <div class="text-[11px] text-muted-500">Siap edit massal &amp; impor balik (round-trip)</div>
                        </div>
                    </a>
                    <a
                        href="{{ route('admin.buku_induk.ekspor', array_merge(request()->only(['program', 'status', 'status_kunci', 'kelengkapan', 'q']), ['jenis' => 'ringkas'])) }}"
                        @click="menuEkspor = false"
                        class="flex items-start gap-2.5 p-2.5 rounded-xl hover:bg-slate-50 transition-colors"
                    >
                        <x-komponen.ikon nama="document" kelas="w-4 h-4 text-indigo-700 shrink-0 mt-0.5" />
                        <div>
                            <div class="text-xs font-bold text-ink-900">Ekspor Ringkas (Kolom Inti)</div>
                            <div class="text-[11px] text-muted-500">Identitas, Program, NIK/NISN, &amp; Ortu</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Statistik Pemantauan Buku Induk --}}
    @php
        $stat = $jumlahStat ?? [];
        $totalMurid = (int) ($stat['total'] ?? 0);
        $aktifMurid = (int) ($stat['aktif'] ?? 0);
        $lulusMurid = (int) ($stat['lulus'] ?? 0);
        $dikunciMurid = (int) ($stat['dikunci'] ?? 0);
        $drafMurid = (int) ($stat['draf'] ?? 0);
        $identitasLengkap = (int) ($stat['identitas_lengkap'] ?? 0);
        $identitasBelumLengkap = (int) ($stat['identitas_belum_lengkap'] ?? 0);
        $persenLengkap = (float) ($stat['persen_lengkap'] ?? 0);
        $persenDikunci = (float) ($stat['persen_dikunci'] ?? 0);

        $opsiProgram = [];
        foreach($programList as $prog) {
            $opsiProgram[$prog->judul] = $prog->judul;
        }

        $opsiStatusMurid = [
            'aktif' => 'Murid Aktif',
            'lulus' => 'Lulus / Alumni',
            'pindah' => 'Pindah Satuan',
            'keluar' => 'Mengundurkan Diri',
        ];

        $opsiStatusKunci = [
            'dikunci' => 'Dikunci & Sah',
            'draf' => 'Draft (Belum Dikunci)',
        ];

        $opsiKelengkapan = [
            'lengkap' => 'Identitas Utama Lengkap (NIK, NISN, NIS, Foto)',
            'belum_lengkap' => 'Identitas Belum Lengkap',
            'tanpa_nik' => 'Belum Ada NIK (16 Digit)',
            'tanpa_nisn' => 'Belum Ada NISN (10 Digit)',
            'tanpa_nis' => 'Belum Ada NIS Lokal PKBM',
            'tanpa_pasfoto' => 'Belum Ada Pasfoto Resmi',
            'tanpa_ortu' => 'Data Orang Tua Belum Lengkap',
        ];

        $filterAktif = request()->filled('q')
            || request()->filled('program')
            || request()->filled('status')
            || request()->filled('status_kunci')
            || request()->filled('kelengkapan');
    @endphp

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5 mb-6">
        <x-komponen.ui.kartu-statistik
            judul="Total Register"
            :nilai="number_format($totalMurid)"
            subteks="Seluruh arsip buku induk"
            warna="slate"
            icon="users"
            :url="route('admin.buku_induk.index')"
        />
        <x-komponen.ui.kartu-statistik
            judul="Murid Aktif"
            :nilai="number_format($aktifMurid)"
            subteks="{{ number_format($lulusMurid) }} alumni lulus"
            warna="sky"
            icon="check-circle"
            :url="route('admin.buku_induk.index', ['status' => 'aktif'])"
        />
        <x-komponen.ui.kartu-statistik
            judul="Dikunci & Sah"
            :nilai="number_format($dikunciMurid)"
            subteks="{{ $persenDikunci }}% tervalidasi kunci"
            warna="emerald"
            icon="lock"
            :url="route('admin.buku_induk.index', ['status_kunci' => 'dikunci'])"
        />
        <x-komponen.ui.kartu-statistik
            judul="Status Draft"
            :nilai="number_format($drafMurid)"
            subteks="Perlu penguncian berkas"
            warna="amber"
            icon="edit"
            :url="route('admin.buku_induk.index', ['status_kunci' => 'draf'])"
        />
        <x-komponen.ui.kartu-statistik
            judul="Identitas Lengkap"
            :nilai="number_format($identitasLengkap)"
            subteks="{{ $persenLengkap }}% siap Dapodik"
            warna="indigo"
            icon="shield-check"
            :url="route('admin.buku_induk.index', ['kelengkapan' => 'lengkap'])"
        />
        <x-komponen.ui.kartu-statistik
            judul="Perlu Dilengkapi"
            :nilai="number_format($identitasBelumLengkap)"
            subteks="NIK / NISN / NIS / Foto"
            warna="rose"
            icon="alert-circle"
            :url="route('admin.buku_induk.index', ['kelengkapan' => 'belum_lengkap'])"
        />
    </div>

    {{-- Chart Visual & Matriks Pemantauan Kelengkapan Buku Induk --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        {{-- Chart 1: Komposisi Penguncian & Validitas Register --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-1">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Grafik Penguncian & Keabsahan</h2>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $persenDikunci }}% Sah
                    </span>
                </div>
                <p class="text-xs text-slate-500 mb-4">Proporsi buku induk yang telah dikunci permanen terhadap draf.</p>

                {{-- Stacked Progress Bar Chart --}}
                <div class="w-full h-4 rounded-full bg-slate-100 overflow-hidden flex border border-slate-200/80 mb-3">
                    <div class="bg-emerald-600 h-full transition-all duration-500" style="width: {{ $persenDikunci }}%" title="Dikunci & Sah: {{ $dikunciMurid }}"></div>
                    <div class="bg-amber-400 h-full transition-all duration-500" style="width: {{ max(0, 100 - $persenDikunci) }}%" title="Draft: {{ $drafMurid }}"></div>
                </div>

                <div class="grid grid-cols-2 gap-2.5 text-xs mt-3">
                    <a href="{{ route('admin.buku_induk.index', ['status_kunci' => 'dikunci']) }}" class="p-2.5 rounded-xl border border-emerald-200/80 bg-emerald-50/50 hover:bg-emerald-50 transition-colors flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-900">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span> Dikunci
                        </span>
                        <span class="font-mono font-bold text-emerald-800">{{ number_format($dikunciMurid) }}</span>
                    </a>
                    <a href="{{ route('admin.buku_induk.index', ['status_kunci' => 'draf']) }}" class="p-2.5 rounded-xl border border-amber-200/80 bg-amber-50/50 hover:bg-amber-50 transition-colors flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-amber-900">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Draft
                        </span>
                        <span class="font-mono font-bold text-amber-800">{{ number_format($drafMurid) }}</span>
                    </a>
                </div>
            </div>

            {{-- Distribusi per Program Pendidikan --}}
            <div class="mt-4 pt-3.5 border-t border-slate-100">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-2">Distribusi Program Kesetaraan</span>
                <div class="space-y-2">
                    @forelse(($distribusiProgram ?? []) as $namaProg => $jmlProg)
                        @php
                            $persenProg = $totalMurid > 0 ? round(($jmlProg / $totalMurid) * 100, 1) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <a href="{{ route('admin.buku_induk.index', ['program' => $namaProg]) }}" class="font-semibold text-slate-700 hover:text-ink-900 truncate">{{ $namaProg }}</a>
                                <span class="font-mono text-[11px] font-bold text-slate-600">{{ number_format($jmlProg) }} ({{ $persenProg }}%)</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-navy-700 rounded-full" style="width: {{ $persenProg }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada distribusi program.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Chart 2: Grafik Kelengkapan Atribut Identitas (NIK, NISN, NIS, Foto, Ortu) --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Grafik Kelengkapan Identitas Buku Induk & Dapodik</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Klik indikator atribut di bawah untuk memfilter murid yang datanya masih kosong.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 self-start sm:self-auto">
                        Skor Kelengkapan: {{ $persenLengkap }}%
                    </span>
                </div>

                @php
                    $barisKelengkapan = [
                        [
                            'label' => 'NIK Kependudukan (16 Digit)',
                            'terisi' => (int) ($stat['ada_nik'] ?? 0),
                            'kosong' => (int) ($stat['tanpa_nik'] ?? 0),
                            'filter_kosong' => 'tanpa_nik',
                            'warna_bar' => 'bg-emerald-600',
                        ],
                        [
                            'label' => 'NISN Nasional Dapodik (10 Digit)',
                            'terisi' => (int) ($stat['ada_nisn'] ?? 0),
                            'kosong' => (int) ($stat['tanpa_nisn'] ?? 0),
                            'filter_kosong' => 'tanpa_nisn',
                            'warna_bar' => 'bg-sky-600',
                        ],
                        [
                            'label' => 'NIS Lokal Satuan PKBM',
                            'terisi' => (int) ($stat['ada_nis'] ?? 0),
                            'kosong' => (int) ($stat['tanpa_nis'] ?? 0),
                            'filter_kosong' => 'tanpa_nis',
                            'warna_bar' => 'bg-indigo-600',
                        ],
                        [
                            'label' => 'Pasfoto Resmi Buku Induk & Kartu',
                            'terisi' => (int) ($stat['ada_pasfoto'] ?? 0),
                            'kosong' => (int) ($stat['tanpa_pasfoto'] ?? 0),
                            'filter_kosong' => 'tanpa_pasfoto',
                            'warna_bar' => 'bg-amber-500',
                        ],
                        [
                            'label' => 'Identitas Orang Tua (Ayah & Ibu)',
                            'terisi' => (int) ($stat['ada_ortu'] ?? 0),
                            'kosong' => (int) ($stat['tanpa_ortu'] ?? 0),
                            'filter_kosong' => 'tanpa_ortu',
                            'warna_bar' => 'bg-teal-600',
                        ],
                    ];
                @endphp

                <div class="space-y-3">
                    @foreach($barisKelengkapan as $itemBar)
                        @php
                            $persenBar = $totalMurid > 0 ? round(($itemBar['terisi'] / $totalMurid) * 100, 1) : 0;
                        @endphp
                        <div class="p-2.5 rounded-xl border border-slate-100 hover:border-slate-200 bg-slate-50/50 transition-colors">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs mb-1.5">
                                <span class="font-semibold text-slate-800">{{ $itemBar['label'] }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-[11px] font-bold text-slate-700">
                                        {{ number_format($itemBar['terisi']) }}/{{ number_format($totalMurid) }} ({{ $persenBar }}%)
                                    </span>
                                    @if($itemBar['kosong'] > 0)
                                        <a href="{{ route('admin.buku_induk.index', ['kelengkapan' => $itemBar['filter_kosong']]) }}"
                                           class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition-colors">
                                            {{ number_format($itemBar['kosong']) }} Belum Terisi
                                        </a>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            100% Lengkap
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="w-full h-2 bg-slate-200/80 rounded-full overflow-hidden">
                                <div class="h-full {{ $itemBar['warna_bar'] }} rounded-full transition-all duration-500" style="width: {{ $persenBar }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Panel Filter Multi-Dimensi & Pencarian --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-6 shadow-xs">
        <form method="GET" action="{{ route('admin.buku_induk.index') }}" class="space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3">
                {{-- Kotak Pencarian Kata Kunci --}}
                <div class="relative lg:col-span-1">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                        <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                    </span>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari Nama, No. Reg, NIK, NISN..."
                           class="w-full pl-9 pr-4 py-2 text-xs border border-slate-200 rounded-xl bg-white text-slate-900 focus:outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10 placeholder-slate-400 min-h-[44px] transition-all">
                </div>

                {{-- Filter Program Pendidikan --}}
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="program"
                        :value="request('program')"
                        placeholder="Semua Program"
                        :opsi="$opsiProgram"
                        :clearable="true"
                        searchPlaceholder="Cari program..."
                        ukuran="sm"
                    />
                </div>

                {{-- Filter Status Kelengkapan Identitas --}}
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="kelengkapan"
                        :value="request('kelengkapan')"
                        placeholder="Semua Kelengkapan Identitas"
                        :opsi="$opsiKelengkapan"
                        :clearable="true"
                        searchPlaceholder="Filter NIK, NISN, NIS..."
                        ukuran="sm"
                    />
                </div>

                {{-- Filter Status Penguncian --}}
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="status_kunci"
                        :value="request('status_kunci')"
                        placeholder="Semua Status Penguncian"
                        :opsi="$opsiStatusKunci"
                        :clearable="true"
                        searchPlaceholder="Pilih status kunci..."
                        ukuran="sm"
                    />
                </div>

                {{-- Filter Status Keaktifan Murid --}}
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="status"
                        :value="request('status')"
                        placeholder="Semua Status Murid"
                        :opsi="$opsiStatusMurid"
                        :clearable="true"
                        searchPlaceholder="Pilih status murid..."
                        ukuran="sm"
                    />
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 pt-2 border-t border-slate-100">
                <div class="flex items-center gap-2 flex-wrap text-xs">
                    @if($filterAktif)
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-amber-50 border border-amber-200 text-amber-700 rounded-full text-[10px] font-bold uppercase tracking-wider">
                            <x-komponen.ikon nama="filter" kelas="w-3 h-3" />
                            Filter Aktif
                        </span>
                    @endif
                    <span class="text-slate-500 font-medium">
                        Menampilkan <strong class="text-slate-900 font-bold">{{ number_format($daftarMurid->total()) }}</strong> data murid
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full sm:w-auto">
                    <x-komponen.ui.tombol
                        tipe="submit"
                        varian="primary"
                        ukuran="sm"
                        ikon="search"
                        label="Terapkan Filter"
                        kelas="w-full sm:w-auto justify-center min-h-[44px]"
                    />
                    @if($filterAktif)
                        <x-komponen.ui.tombol
                            tautan="{{ route('admin.buku_induk.index') }}"
                            varian="secondary"
                            ukuran="sm"
                            ikon="rotate-ccw"
                            label="Reset Filter"
                            kelas="w-full sm:w-auto justify-center min-h-[44px]"
                        />
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Tabel & Kartu Mobile Buku Induk --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden shadow-xs">
        {{-- Tampilan Desktop (Tabel Standar) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">No. Register Murid</th>
                        <th class="px-6 py-3.5">Identitas (NIS / NIK / NISN)</th>
                        <th class="px-6 py-3.5">Nama Lengkap</th>
                        <th class="px-6 py-3.5">Program</th>
                        <th class="px-6 py-3.5">Status Penguncian</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($daftarMurid as $s)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-ink-900 text-xs">
                                <a href="{{ route('admin.buku_induk.tampil', $s->id) }}" class="hover:underline">
                                    {{ $s->nomor_register }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <div class="font-mono text-ink-900 font-semibold flex items-center gap-1.5">
                                    <span class="text-[10px] font-sans uppercase font-bold text-muted-500">NIS:</span>
                                    <span>{{ $s->nomor_induk ?: '-' }}</span>
                                </div>
                                <div class="font-mono text-[11px] text-muted-600 mt-0.5 flex items-center gap-1.5">
                                    <span class="text-[10px] font-sans uppercase font-bold text-muted-400">NIK:</span>
                                    <span>{{ $s->nik ?: '-' }}</span>
                                </div>
                                <div class="mt-1">
                                    @if($s->nisn)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            NISN: {{ $s->nisn }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                            Belum Ada NISN
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    @if($s->pasfoto_url)
                                        <img src="{{ asset('storage/' . $s->pasfoto_url) }}" alt="Pasfoto" class="w-8 h-8 object-cover rounded-full border border-surface-border flex-shrink-0 shadow-3xs">
                                    @else
                                        <div class="w-8 h-8 rounded-full border border-surface-border bg-surface-muted flex items-center justify-center text-xs flex-shrink-0 text-muted-400">
                                            <x-komponen.ikon nama="user" kelas="w-4 h-4" />
                                        </div>
                                    @endif
                                    <span class="font-semibold text-ink-900">{{ $s->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info">
                                    {{ $s->program_pendidikan }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($s->is_dikunci)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-success-bg text-status-success border border-status-success-border">
                                        <span class="inline-flex items-center gap-1"><x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" /> Dikunci & Sah</span>
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-warning-bg text-status-warning border border-status-warning-border">
                                        <span class="inline-flex items-center gap-1"><x-komponen.ikon nama="edit" kelas="w-3 h-3" /> Draft</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.cetak', $s->id) }}" target="_blank" varian="action-print" ukuran="xs" hanyaIkon title="Cetak Lembar Buku Induk" />
                                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.tampil', $s->id) }}" varian="action-view" ukuran="xs" hanyaIkon title="Detail Murid" />
                                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.edit', $s->id) }}" varian="action-edit" ukuran="xs" hanyaIkon title="Edit Data" />
                                    <x-komponen.ui.tombol
                                        tipe="button"
                                        varian="action-delete"
                                        ukuran="xs"
                                        hanyaIkon
                                        title="Hapus Data"
                                        @click="$dispatch('buka-modal-konfirmasi-global-konfirmasi', {
                                            url: '{{ route('admin.buku_induk.hapus', $s->id) }}',
                                            method: 'DELETE',
                                            judul: 'Hapus Data Buku Induk',
                                            pesan: 'Apakah Anda yakin ingin menghapus data murid {{ addslashes($s->nama_lengkap) }} secara permanen dari Buku Induk?',
                                            tipe: 'bahaya',
                                            teksKonfirm: 'Ya, Hapus Permanen'
                                        })"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-muted-400 font-medium">Belum ada murid terdaftar di Buku Induk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Kartu Stacked) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($daftarMurid as $s)
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    {{-- Header Kartu: Pasfoto, Nama, No. Register --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if($s->pasfoto_url)
                                <img src="{{ asset('storage/' . $s->pasfoto_url) }}" alt="Pasfoto" class="w-10 h-10 object-cover rounded-full border border-surface-border flex-shrink-0 shadow-3xs">
                            @else
                                <div class="w-10 h-10 rounded-full border border-surface-border bg-surface-muted flex items-center justify-center text-xs flex-shrink-0 text-muted-400">
                                    <x-komponen.ikon nama="user" kelas="w-5 h-5" />
                                </div>
                            @endif
                            <div>
                                <h3 class="text-sm font-semibold text-ink-900 leading-tight">
                                    <a href="{{ route('admin.buku_induk.tampil', $s->id) }}" class="hover:underline">
                                        {{ $s->nama_lengkap }}
                                    </a>
                                </h3>
                                <p class="text-[11px] font-mono font-medium text-muted-600 mt-0.5">
                                    {{ $s->nomor_register }}
                                </p>
                            </div>
                        </div>
                        <div>
                            @if($s->is_dikunci)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-success-bg text-status-success border border-status-success-border inline-flex items-center gap-1">
                                    <x-komponen.ikon nama="lock" kelas="w-3 h-3" /> Sah
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-warning-bg text-status-warning border border-status-warning-border inline-flex items-center gap-1">
                                    <x-komponen.ikon nama="edit" kelas="w-2.5 h-2.5" /> Draft
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Info Grid --}}
                    <div class="grid grid-cols-2 gap-2 text-xs bg-surface-base p-2.5 rounded-lg border border-surface-border">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">NIS Lokal PKBM</span>
                            <span class="font-mono text-ink-900 font-bold">{{ $s->nomor_induk ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Program Pendidikan</span>
                            <span class="text-ink-900 font-medium">{{ $s->program_pendidikan }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">NIK 16 Digit</span>
                            <span class="font-mono text-ink-900 font-medium">{{ $s->nik ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Status NISN</span>
                            @if($s->nisn)
                                <span class="font-mono font-bold text-emerald-700 text-[11px]">{{ $s->nisn }}</span>
                            @else
                                <span class="text-amber-700 font-semibold text-[10px]">Antrean Approval</span>
                            @endif
                        </div>
                    </div>

                    {{-- Aksi Mobile: Tombol Ramah Sentuh --}}
                    <div class="flex flex-wrap items-center gap-2 pt-1 border-t border-slate-100">
                        <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.cetak', $s->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="printer" kelas="flex-1 min-w-[80px] justify-center min-h-[44px]">
                            Cetak
                        </x-komponen.ui.tombol>
                        <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.tampil', $s->id) }}" varian="secondary" ukuran="sm" ikon="eye" kelas="flex-1 min-w-[80px] justify-center min-h-[44px]">
                            Detail
                        </x-komponen.ui.tombol>
                        <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.edit', $s->id) }}" varian="secondary" ukuran="sm" ikon="edit" kelas="flex-1 min-w-[80px] justify-center min-h-[44px]">
                            Edit
                        </x-komponen.ui.tombol>
                        <x-komponen.ui.tombol
                            tipe="button"
                            varian="danger"
                            ukuran="sm"
                            ikon="trash"
                            hanyaIkon
                            title="Hapus"
                            kelas="min-h-[44px] min-w-[44px]"
                            @click="$dispatch('buka-modal-konfirmasi-global-konfirmasi', {
                                url: '{{ route('admin.buku_induk.hapus', $s->id) }}',
                                method: 'DELETE',
                                judul: 'Hapus Data Buku Induk',
                                pesan: 'Apakah Anda yakin ingin menghapus data murid {{ addslashes($s->nama_lengkap) }} secara permanen dari Buku Induk?',
                                tipe: 'bahaya',
                                teksKonfirm: 'Ya, Hapus Permanen'
                            })"
                        />
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-400 font-medium text-xs">
                    Belum ada murid terdaftar di Buku Induk.
                </div>
            @endforelse
        </div>

        @if($daftarMurid->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $daftarMurid->links() }}
            </div>
        @endif
    </div>
@endsection

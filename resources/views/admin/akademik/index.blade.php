@extends('layouts.admin')

@section('judul_halaman', 'Master Data Akademik & Rombel')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Akademik & Rombel</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Master Data Akademik & Rombel
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Kelola paket, rombongan belajar, tahun ajaran aktif, dan mata pelajaran kesetaraan.
            </p>
        </div>
        <div>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                Lihat Website →
            </a>
        </div>
    </div>

    @if(session('sukses'))
        <div class="alert alert-sukses mb-6 flex items-center gap-2 p-4 rounded-2xl bg-status-success-bg border border-status-success-border text-status-success text-sm">
            <span>✓</span>
            <p class="font-semibold">{{ session('sukses') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-bahaya mb-6 flex flex-col gap-1 p-4 rounded-2xl bg-merah-50 border border-merah-100 text-merah-700 text-sm">
            @foreach ($errors->all() as $error)
                <p class="font-semibold">• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Main Container with AlpineJS state --}}
    <div x-data="{
        activeTab: 'paket', // 'paket', 'kelas', 'mapel', 'tahun_ajaran'

        // Filter States
        activeRombelFilter: 'semua',
        activeMapelFilter: 'semua',
        rombelSearch: '',
        mapelSearch: '',

        // Paket Modal
        showPaketModal: false,
        paketMode: 'tambah',
        paketAction: '{{ route('admin.akademik.paket.tambah') }}',
        paketJudul: '',
        paketDeskripsi: '',

        // Rombel Modal
        showRombelModal: false,
        rombelMode: 'tambah',
        rombelAction: '{{ route('admin.akademik.rombel.tambah') }}',
        namaRombel: '',
        rombelProgram: '',
        rombelTingkat: '',
        rombelTahunAjaran: '',
        rombelTutor: '',

        // Mapel Modal
        showMapelModal: false,
        mapelMode: 'tambah',
        mapelAction: '{{ route('admin.akademik.mapel.tambah') }}',
        kodeMapel: '',
        namaMapel: '',
        mapelProgram: '',
        mapelKkm: 75,
        mapelUrutan: 1,

        // Tahun Ajaran Modal
        showTaModal: false,
        taMode: 'tambah',
        taAction: '{{ route('admin.akademik.tahun_ajaran.tambah') }}',
        taKode: '',
        taNama: '',
        taSemester: 'ganjil',
        taTanggalMulai: '',
        taTanggalSelesai: '',

        // Delete Modal
        showDeleteModal: false,
        deleteAction: '',
        deleteMessage: '',

        bukaTambahPaket() {
            this.paketMode = 'tambah';
            this.paketAction = '{{ route('admin.akademik.paket.tambah') }}';
            this.paketJudul = '';
            this.paketDeskripsi = '';
            this.showPaketModal = true;
        },
        bukaEditPaket(p) {
            this.paketMode = 'edit';
            this.paketAction = '/admin/akademik/paket/' + p.id;
            this.paketJudul = p.judul;
            this.paketDeskripsi = p.deskripsi_singkat;
            this.showPaketModal = true;
        },

        bukaTambahRombel() {
            this.rombelMode = 'tambah';
            this.rombelAction = '{{ route('admin.akademik.rombel.tambah') }}';
            this.namaRombel = '';
            this.rombelProgram = '';
            this.rombelTingkat = '';
            this.rombelTahunAjaran = '{{ $tahunAjaran->first()->id ?? '' }}';
            this.rombelTutor = '';
            this.showRombelModal = true;
        },
        bukaEditRombel(r) {
            this.rombelMode = 'edit';
            this.rombelAction = '/admin/akademik/rombel/' + r.id;
            this.namaRombel = r.nama_rombel;
            this.rombelProgram = r.program;
            this.rombelTingkat = r.tingkat;
            this.rombelTahunAjaran = r.tahun_ajaran_id;
            this.rombelTutor = r.tutor_id || '';
            this.showRombelModal = true;
        },

        bukaTambahMapel() {
            this.mapelMode = 'tambah';
            this.mapelAction = '{{ route('admin.akademik.mapel.tambah') }}';
            this.kodeMapel = '';
            this.namaMapel = '';
            this.mapelProgram = '';
            this.mapelKkm = 75;
            this.mapelUrutan = 1;
            this.showMapelModal = true;
        },
        bukaEditMapel(m) {
            this.mapelMode = 'edit';
            this.mapelAction = '/admin/akademik/mapel/' + m.id;
            this.kodeMapel = m.kode_mapel;
            this.namaMapel = m.nama_mapel;
            this.mapelProgram = m.program;
            this.mapelKkm = m.kkm;
            this.mapelUrutan = m.urutan;
            this.showMapelModal = true;
        },

        bukaTambahTa() {
            this.taMode = 'tambah';
            this.taAction = '{{ route('admin.akademik.tahun_ajaran.tambah') }}';
            this.taKode = '';
            this.taNama = '';
            this.taSemester = 'ganjil';
            this.taTanggalMulai = '';
            this.taTanggalSelesai = '';
            this.showTaModal = true;
        },
        bukaEditTa(t) {
            this.taMode = 'edit';
            this.taAction = '/admin/akademik/tahun-ajaran/' + t.id;
            this.taKode = t.kode;
            this.taNama = t.nama;
            this.taSemester = t.semester;
            this.taTanggalMulai = t.tanggal_mulai ? t.tanggal_mulai.substring(0, 10) : '';
            this.taTanggalSelesai = t.tanggal_selesai ? t.tanggal_selesai.substring(0, 10) : '';
            this.showTaModal = true;
        },

        konfirmasiHapus(actionUrl, message) {
            this.deleteAction = actionUrl;
            this.deleteMessage = message;
            this.showDeleteModal = true;
        }
    }">

        {{-- MAIN NAVIGATION TABS --}}
        <div class="flex items-center gap-1 border-b border-surface-border mb-8 overflow-x-auto pb-px">
            <button @click="activeTab = 'paket'" 
                    :class="activeTab === 'paket' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-5 py-3 text-xs uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg> 1. Paket & Program</span>
            </button>
            <button @click="activeTab = 'kelas'" 
                    :class="activeTab === 'kelas' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-5 py-3 text-xs uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg> 2. Kelas & Rombel</span>
            </button>
            <button @click="activeTab = 'mapel'" 
                    :class="activeTab === 'mapel' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-5 py-3 text-xs uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg> 3. Mata Pelajaran</span>
            </button>
            <button @click="activeTab = 'tahun_ajaran'" 
                    :class="activeTab === 'tahun_ajaran' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-5 py-3 text-xs uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> 4. Tahun Ajaran</span>
            </button>
        </div>


        {{-- ============================================================
             TAB 1: PAKET & PROGRAM
             ============================================================ --}}
        <div x-show="activeTab === 'paket'" x-transition class="space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-ink-900">Kelola Paket Pendidikan</h3>
                <button @click="bukaTambahPaket()"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                    + Tambah Paket
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($paketList as $p)
                    <div class="bg-white rounded-2xl border border-surface-border p-6 shadow-xs flex flex-col justify-between hover:border-navy-800/30 transition-colors">
                        <div>
                            <div class="flex items-start justify-between gap-4 mb-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-mono font-bold uppercase tracking-wider bg-slate-100 text-slate-800 border border-slate-200">
                                    {{ $p->kode_program }}
                                </span>
                                <div class="flex gap-1.5">
                                    <button @click="bukaEditPaket({{ $p }})" class="text-xs text-sky-600 hover:underline font-bold uppercase tracking-wider">Edit</button>
                                    <span class="text-surface-border">|</span>
                                    <button @click="konfirmasiHapus('/admin/akademik/paket/{{ $p->id }}', 'Apakah Anda yakin ingin menghapus paket {{ $p->judul }}?')" class="text-xs text-rose-600 hover:underline font-bold uppercase tracking-wider">Hapus</button>
                                </div>
                            </div>
                            <h4 class="font-bold text-ink-900 text-lg mb-2">{{ $p->judul }}</h4>
                            <p class="text-xs text-muted-600 leading-relaxed mb-6">{{ $p->deskripsi_singkat }}</p>
                        </div>
                        <div class="border-t border-surface-border pt-4 mt-auto flex items-center justify-between">
                            <span class="text-[11px] text-muted-400 font-semibold">
                                {{ $rombel->where('program', $p->judul)->count() }} Kelas Aktif
                            </span>
                            <button @click="activeRombelFilter = '{{ $p->judul }}'; activeTab = 'kelas'"
                                    class="text-xs font-bold text-navy-800 hover:text-navy-700 uppercase tracking-wider flex items-center gap-1">
                                Lihat Kelas →
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 bg-white rounded-2xl border border-surface-border p-12 text-center text-muted-400 font-medium">
                        Belum ada paket program pendidikan terdaftar.
                    </div>
                @endforelse
            </div>
        </div>


        {{-- ============================================================
             TAB 2: KELAS & ROMBEL
             ============================================================ --}}
        <div x-show="activeTab === 'kelas'" x-transition class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-1 overflow-x-auto pb-px">
                    <button @click="activeRombelFilter = 'semua'" 
                            :class="activeRombelFilter === 'semua' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                            class="px-3.5 py-2 text-[10px] uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                        Semua Paket
                    </button>
                    @foreach($paketList as $p)
                        <button @click="activeRombelFilter = '{{ $p->judul }}'" 
                                :class="activeRombelFilter === '{{ $p->judul }}' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                                class="px-3.5 py-2 text-[10px] uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                            {{ $p->judul }}
                        </button>
                    @endforeach
                </div>
                <button @click="bukaTambahRombel()"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                    + Tambah Rombel
                </button>
            </div>

            <div class="flex justify-end">
                <div class="relative w-full max-w-xs">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" x-model="rombelSearch" placeholder="Cari rombel atau wali..." class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-slate-400">
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-muted-600 border-collapse">
                        <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                            <tr>
                                <th class="px-6 py-3.5">Nama Rombel / Kelas</th>
                                <th class="px-6 py-3.5">Paket</th>
                                <th class="px-6 py-3.5">Tingkat</th>
                                <th class="px-6 py-3.5">Tahun Ajaran / Semester</th>
                                <th class="px-6 py-3.5 text-center">Mapel</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @forelse($rombel as $r)
                                <tr x-show="(activeRombelFilter === 'semua' || activeRombelFilter === '{{ $r->program }}') && ('{{ strtolower($r->nama_rombel) }} {{ strtolower($r->waliTutor->nama ?? '') }}'.includes(rombelSearch.toLowerCase()))"
                                    class="hover:bg-surface-subtle transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-ink-900">{{ $r->nama_rombel }}</div>
                                        <div class="text-[10px] text-muted-400 font-semibold mt-0.5">Wali: {{ $r->waliTutor->nama ?? 'Belum Ditunjuk' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info">{{ $r->program }}</span>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-slate-600">Kelas {{ $r->tingkat }}</td>
                                    <td class="px-6 py-4 text-xs font-semibold text-muted-600">
                                        <div>{{ $r->tahunAjaran->nama ?? '-' }}</div>
                                        <div class="text-[10px] text-muted-400 uppercase font-mono mt-0.5">{{ $r->tahunAjaran->semester ?? '' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center bg-slate-100 text-slate-600 font-bold px-2 py-0.5 rounded-full border border-slate-200 text-[10px]">{{ $r->mataPelajaran->count() }} Mapel</span>
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-1 whitespace-nowrap">
                                        <a href="{{ route('admin.akademik.rombel.mapel', $r->id) }}"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-surface-base hover:bg-surface-muted text-muted-600 hover:text-ink-900 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-surface-border transition-all duration-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg> Mapel
                                        </a>
                                        <button @click="bukaEditRombel({{ $r }})"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-sky-200 transition-all duration-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit
                                        </button>
                                        <button @click="konfirmasiHapus('/admin/akademik/rombel/{{ $r->id }}', 'Apakah Anda yakin ingin menghapus rombongan belajar {{ $r->nama_rombel }}?')"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-rose-200 transition-all duration-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-muted-400 font-medium">Belum ada rombel terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        {{-- ============================================================
             TAB 3: MATA PELAJARAN
             ============================================================ --}}
        <div x-show="activeTab === 'mapel'" x-transition class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-1 overflow-x-auto pb-px">
                    <button @click="activeMapelFilter = 'semua'" 
                            :class="activeMapelFilter === 'semua' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                            class="px-3.5 py-2 text-[10px] uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                        Semua Paket
                    </button>
                    @foreach($paketList as $p)
                        <button @click="activeMapelFilter = '{{ $p->judul }}'" 
                                :class="activeMapelFilter === '{{ $p->judul }}' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                                class="px-3.5 py-2 text-[10px] uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                            {{ $p->judul }}
                        </button>
                    @endforeach
                </div>
                <button @click="bukaTambahMapel()"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                    + Tambah Mapel
                </button>
            </div>

            <div class="flex justify-end">
                <div class="relative w-full max-w-xs">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" x-model="mapelSearch" placeholder="Cari kode atau nama mapel..." class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-slate-400">
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-muted-600 border-collapse">
                        <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                            <tr>
                                <th class="px-6 py-3.5">Kode Mapel</th>
                                <th class="px-6 py-3.5">Nama Mata Pelajaran</th>
                                <th class="px-6 py-3.5">Paket</th>
                                <th class="px-6 py-3.5 text-center">KKM</th>
                                <th class="px-6 py-3.5 text-center">Urutan Tampil</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @forelse($mataPelajaran as $m)
                                <tr x-show="(activeMapelFilter === 'semua' || activeMapelFilter === '{{ $m->program }}') && ('{{ strtolower($m->kode_mapel) }} {{ strtolower($m->nama_mapel) }}'.includes(mapelSearch.toLowerCase()))"
                                    class="hover:bg-surface-subtle transition-colors">
                                    <td class="px-6 py-4 font-mono font-bold text-ink-900">{{ $m->kode_mapel }}</td>
                                    <td class="px-6 py-4 font-semibold text-ink-900">{{ $m->nama_mapel }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-800 border border-slate-200">{{ $m->program }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-center font-bold text-navy-800">{{ $m->kkm }}</td>
                                    <td class="px-6 py-4 text-center font-medium">{{ $m->urutan }}</td>
                                    <td class="px-6 py-4 text-right space-x-1 whitespace-nowrap">
                                        <button @click="bukaEditMapel({{ $m }})"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-sky-200 transition-all duration-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit
                                        </button>
                                        <button @click="konfirmasiHapus('/admin/akademik/mapel/{{ $m->id }}', 'Apakah Anda yakin ingin menghapus mata pelajaran {{ $m->nama_mapel }}?')"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-rose-200 transition-all duration-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-muted-400 font-medium">Belum ada mata pelajaran terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        {{-- ============================================================
             TAB 4: PENGELOLAAN TAHUN AJARAN
             ============================================================ --}}
        <div x-show="activeTab === 'tahun_ajaran'" x-transition class="space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-ink-900">Tahun Ajaran & Semester Sistem</h3>
                <button @click="bukaTambahTa()"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                    + Tambah Tahun Ajaran
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-muted-600 border-collapse">
                        <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                            <tr>
                                <th class="px-6 py-3.5">Kode TA</th>
                                <th class="px-6 py-3.5">Nama Tahun Ajaran</th>
                                <th class="px-6 py-3.5">Semester</th>
                                <th class="px-6 py-3.5">Rentang Tanggal</th>
                                <th class="px-6 py-3.5 text-center">Status Aktif</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @forelse($tahunAjaran as $t)
                                <tr class="hover:bg-surface-subtle transition-colors">
                                    <td class="px-6 py-4 font-mono font-bold text-ink-900">{{ $t->kode }}</td>
                                    <td class="px-6 py-4 font-semibold text-ink-900">{{ $t->nama }}</td>
                                    <td class="px-6 py-4 font-medium uppercase text-xs">{{ $t->semester }}</td>
                                    <td class="px-6 py-4 text-xs">
                                        {{ $t->tanggal_mulai?->format('d/m/Y') ?? '-' }} s/d {{ $t->tanggal_selesai?->format('d/m/Y') ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($t->is_aktif)
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Aktif Global
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-surface-muted text-muted-400 border border-surface-border">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-1 whitespace-nowrap">
                                        @if(!$t->is_aktif)
                                            <form action="{{ route('admin.akademik.tahun_ajaran.aktifkan', $t->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                <button type="submit" 
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-emerald-200 transition-all duration-200">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Aktifkan
                                                </button>
                                            </form>
                                        @endif
                                        <button @click="bukaEditTa({{ $t }})"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-sky-200 transition-all duration-200">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit
                                        </button>
                                        @if(!$t->is_aktif)
                                            <button @click="konfirmasiHapus('/admin/akademik/tahun-ajaran/{{ $t->id }}', 'Apakah Anda yakin ingin menghapus Tahun Ajaran {{ $t->kode }}?')"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-rose-200 transition-all duration-200">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Hapus
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-muted-400 font-medium">Belum ada Tahun Ajaran terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        {{-- ============================================================
             MODALS
             ============================================================ --}}

        {{-- 1. PAKET MODAL --}}
        <div x-show="showPaketModal" x-transition
             class="fixed inset-0 z-[500] flex items-center justify-center p-4 bg-black/50"
             style="display: none;" x-cloak>
            <div class="bg-white rounded-3xl border border-surface-border shadow-2xl w-full max-w-lg overflow-hidden" @click.away="showPaketModal = false">
                <div class="px-6 py-4 border-b border-surface-border flex items-center justify-between">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-ink-900" x-text="paketMode === 'tambah' ? 'Tambah Paket Baru' : 'Edit Paket Pendidikan'"></h3>
                    <button type="button" @click="showPaketModal = false" class="text-muted-600 hover:text-ink-900">✕</button>
                </div>
                <form :action="paketAction" method="POST" class="p-6 space-y-4">
                    @csrf
                    <template x-if="paketMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Nama Paket / Program</label>
                        <input type="text" name="judul" x-model="paketJudul" required placeholder="Contoh: Paket A, Paket B, Paket C, Vokasi"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Deskripsi Singkat</label>
                        <textarea name="deskripsi_singkat" x-model="paketDeskripsi" required rows="3" placeholder="Tulis deskripsi paket secara singkat..."
                                  class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium resize-none"></textarea>
                    </div>

                    <div class="pt-4 border-t border-surface-border flex gap-3 justify-end">
                        <button type="button" @click="showPaketModal = false" 
                                class="px-4 py-2 border border-surface-border text-xs uppercase tracking-wider font-bold rounded-xl hover:bg-surface-muted transition-colors">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-5 py-2 bg-navy-800 text-white text-xs uppercase tracking-wider font-bold rounded-xl hover:bg-navy-700 transition-colors">
                            Simpan Paket
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- 2. ROMBEL MODAL --}}
        <div x-show="showRombelModal" x-transition
             class="fixed inset-0 z-[500] flex items-center justify-center p-4 bg-black/50"
             style="display: none;" x-cloak>
            <div class="bg-white rounded-3xl border border-surface-border shadow-2xl w-full max-w-lg overflow-hidden" @click.away="showRombelModal = false">
                <div class="px-6 py-4 border-b border-surface-border flex items-center justify-between">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-ink-900" x-text="rombelMode === 'tambah' ? 'Tambah Rombel Baru' : 'Edit Rombongan Belajar'"></h3>
                    <button type="button" @click="showRombelModal = false" class="text-muted-600 hover:text-ink-900">✕</button>
                </div>
                <form :action="rombelAction" method="POST" class="p-6 space-y-4">
                    @csrf
                    <template x-if="rombelMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Nama Rombel</label>
                        <input type="text" name="nama_rombel" x-model="namaRombel" required placeholder="Contoh: Paket C Kelas 10 A"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Paket Program</label>
                            <select name="program" x-model="rombelProgram" required
                                    class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                                <option value="">-- Pilih Paket --</option>
                                @foreach($paketList as $paketItem)
                                    <option value="{{ $paketItem->judul }}">{{ $paketItem->judul }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Tingkat Kelas</label>
                            <input type="text" name="tingkat" x-model="rombelTingkat" required placeholder="Contoh: 10, 11, 12"
                                   class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Tahun Ajaran</label>
                            <select name="tahun_ajaran_id" x-model="rombelTahunAjaran" required
                                    class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                                <option value="">-- Pilih --</option>
                                @foreach($tahunAjaran as $ta)
                                    <option value="{{ $ta->id }}">{{ $ta->nama }} - {{ strtoupper($ta->semester) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Wali Kelas (Tutor)</label>
                            <select name="tutor_id" x-model="rombelTutor"
                                    class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                                <option value="">-- Tanpa Wali Kelas --</option>
                                @foreach($tutors as $tutor)
                                    <option value="{{ $tutor->id }}">{{ $tutor->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-surface-border flex gap-3 justify-end">
                        <button type="button" @click="showRombelModal = false" 
                                class="px-4 py-2 border border-surface-border text-xs uppercase tracking-wider font-bold rounded-xl hover:bg-surface-muted transition-colors">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-5 py-2 bg-navy-800 text-white text-xs uppercase tracking-wider font-bold rounded-xl hover:bg-navy-700 transition-colors">
                            Simpan Rombel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- 3. MAPEL MODAL --}}
        <div x-show="showMapelModal" x-transition
             class="fixed inset-0 z-[500] flex items-center justify-center p-4 bg-black/50"
             style="display: none;" x-cloak>
            <div class="bg-white rounded-3xl border border-surface-border shadow-2xl w-full max-w-lg overflow-hidden" @click.away="showMapelModal = false">
                <div class="px-6 py-4 border-b border-surface-border flex items-center justify-between">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-ink-900" x-text="mapelMode === 'tambah' ? 'Tambah Mapel Baru' : 'Edit Mata Pelajaran'"></h3>
                    <button type="button" @click="showMapelModal = false" class="text-muted-600 hover:text-ink-900">✕</button>
                </div>
                <form :action="mapelAction" method="POST" class="p-6 space-y-4">
                    @csrf
                    <template x-if="mapelMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-3 gap-4">
                        <div class="col-span-1">
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Kode Mapel</label>
                            <input type="text" name="kode_mapel" x-model="kodeMapel" required placeholder="IND-PC"
                                   class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Nama Pelajaran</label>
                            <input type="text" name="nama_mapel" x-model="namaMapel" required placeholder="Bahasa & Sastra Indonesia"
                                   class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Paket Kurikulum</label>
                        <select name="program" x-model="mapelProgram" required
                                class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                            <option value="">-- Pilih Paket --</option>
                            @foreach($paketList as $paketItem)
                                <option value="{{ $paketItem->judul }}">{{ $paketItem->judul }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">KKM Kelulusan</label>
                            <input type="number" name="kkm" x-model="mapelKkm" required min="0" max="100"
                                   class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Urutan Tampil</label>
                            <input type="number" name="urutan" x-model="mapelUrutan" required min="1"
                                   class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-surface-border flex gap-3 justify-end">
                        <button type="button" @click="showMapelModal = false" 
                                class="px-4 py-2 border border-surface-border text-xs uppercase tracking-wider font-bold rounded-xl hover:bg-surface-muted transition-colors">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-5 py-2 bg-navy-800 text-white text-xs uppercase tracking-wider font-bold rounded-xl hover:bg-navy-700 transition-colors">
                            Simpan Mapel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- 4. TAHUN AJARAN MODAL --}}
        <div x-show="showTaModal" x-transition
             class="fixed inset-0 z-[500] flex items-center justify-center p-4 bg-black/50"
             style="display: none;" x-cloak>
            <div class="bg-white rounded-3xl border border-surface-border shadow-2xl w-full max-w-lg overflow-hidden" @click.away="showTaModal = false">
                <div class="px-6 py-4 border-b border-surface-border flex items-center justify-between">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-ink-900" x-text="taMode === 'tambah' ? 'Tambah Tahun Ajaran Baru' : 'Edit Tahun Ajaran'"></h3>
                    <button type="button" @click="showTaModal = false" class="text-muted-600 hover:text-ink-900">✕</button>
                </div>
                <form :action="taAction" method="POST" class="p-6 space-y-4">
                    @csrf
                    <template x-if="taMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Kode Tahun Ajaran</label>
                        <input type="text" name="kode" x-model="taKode" required placeholder="Contoh: 2025/2026-GANJIL"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Nama Tahun Ajaran</label>
                            <input type="text" name="nama" x-model="taNama" required placeholder="Contoh: 2025/2026"
                                   class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Semester</label>
                            <select name="semester" x-model="taSemester" required
                                    class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                                <option value="ganjil">GANJIL</option>
                                <option value="genap">GENAP</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" x-model="taTanggalMulai"
                                   class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" x-model="taTanggalSelesai"
                                   class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-surface-border flex gap-3 justify-end">
                        <button type="button" @click="showTaModal = false" 
                                class="px-4 py-2 border border-surface-border text-xs uppercase tracking-wider font-bold rounded-xl hover:bg-surface-muted transition-colors">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-5 py-2 bg-navy-800 text-white text-xs uppercase tracking-wider font-bold rounded-xl hover:bg-navy-700 transition-colors">
                            Simpan Tahun Ajaran
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- 5. DELETE CONFIRMATION MODAL --}}
        <div x-show="showDeleteModal" x-transition
             class="fixed inset-0 z-[500] flex items-center justify-center p-4 bg-black/50"
             style="display: none;" x-cloak>
            <div class="bg-white rounded-3xl border border-surface-border shadow-2xl w-full max-w-md overflow-hidden" @click.away="showDeleteModal = false">
                <div class="px-6 py-4 border-b border-surface-border flex items-center justify-between">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-rose-600">Konfirmasi Hapus Data</h3>
                    <button type="button" @click="showDeleteModal = false" class="text-muted-600 hover:text-ink-900">✕</button>
                </div>
                <div class="p-6">
                    <p class="text-sm font-medium text-slate-600 leading-relaxed" x-text="deleteMessage"></p>
                    <div class="pt-6 mt-6 border-t border-surface-border flex gap-3 justify-end">
                        <button type="button" @click="showDeleteModal = false" 
                                class="px-4 py-2 border border-surface-border text-xs uppercase tracking-wider font-bold rounded-xl hover:bg-surface-muted transition-colors">
                            Batal
                        </button>
                        <form :action="deleteAction" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-5 py-2 bg-rose-600 text-white text-xs uppercase tracking-wider font-bold rounded-xl hover:bg-rose-500 transition-colors">
                                Ya, Hapus Data
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

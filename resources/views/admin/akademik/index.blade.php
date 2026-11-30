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



    {{-- Main Container with AlpineJS state --}}
    <div x-data="{
        activeTab: (new URLSearchParams(window.location.search)).get('tab') || '{{ request('tab', 'paket') }}',
        pilihTab(namaTab) {
            this.activeTab = namaTab;
            const url = new URL(window.location);
            url.searchParams.set('tab', namaTab);
            window.history.replaceState({}, '', url);
        },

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
            document.getElementById('modal-akademik-paket').showModal();
        },
        bukaEditPaket(p) {
            this.paketMode = 'edit';
            this.paketAction = '/admin/akademik/paket/' + p.id;
            this.paketJudul = p.judul;
            this.paketDeskripsi = p.deskripsi_singkat;
            document.getElementById('modal-akademik-paket').showModal();
        },

        bukaTambahRombel() {
            this.rombelMode = 'tambah';
            this.rombelAction = '{{ route('admin.akademik.rombel.tambah') }}';
            this.namaRombel = '';
            this.rombelProgram = '';
            this.rombelTingkat = '';
            this.rombelTahunAjaran = '{{ $tahunAjaran->first()->id ?? '' }}';
            this.rombelTutor = '';
            document.getElementById('modal-akademik-rombel').showModal();
        },
        bukaEditRombel(r) {
            this.rombelMode = 'edit';
            this.rombelAction = '/admin/akademik/rombel/' + r.id;
            this.namaRombel = r.nama_rombel;
            this.rombelProgram = r.program;
            this.rombelTingkat = r.tingkat;
            this.rombelTahunAjaran = r.tahun_ajaran_id;
            this.rombelTutor = r.tutor_id || '';
            document.getElementById('modal-akademik-rombel').showModal();
        },

        bukaTambahMapel() {
            this.mapelMode = 'tambah';
            this.mapelAction = '{{ route('admin.akademik.mapel.tambah') }}';
            this.kodeMapel = '';
            this.namaMapel = '';
            this.mapelProgram = '';
            this.mapelKkm = 75;
            this.mapelUrutan = 1;
            document.getElementById('modal-akademik-mapel').showModal();
        },
        bukaEditMapel(m) {
            this.mapelMode = 'edit';
            this.mapelAction = '/admin/akademik/mapel/' + m.id;
            this.kodeMapel = m.kode_mapel;
            this.namaMapel = m.nama_mapel;
            this.mapelProgram = m.program;
            this.mapelKkm = m.kkm;
            this.mapelUrutan = m.urutan;
            document.getElementById('modal-akademik-mapel').showModal();
        },

        bukaTambahTa() {
            this.taMode = 'tambah';
            this.taAction = '{{ route('admin.akademik.tahun_ajaran.tambah') }}';
            this.taKode = '';
            this.taNama = '';
            this.taSemester = 'ganjil';
            this.taTanggalMulai = '';
            this.taTanggalSelesai = '';
            document.getElementById('modal-akademik-ta').showModal();
        },
        bukaEditTa(t) {
            this.taMode = 'edit';
            this.taAction = '/admin/akademik/tahun-ajaran/' + t.id;
            this.taKode = t.kode;
            this.taNama = t.nama;
            this.taSemester = t.semester;
            this.taTanggalMulai = t.tanggal_mulai ? t.tanggal_mulai.substring(0, 10) : '';
            this.taTanggalSelesai = t.tanggal_selesai ? t.tanggal_selesai.substring(0, 10) : '';
            document.getElementById('modal-akademik-ta').showModal();
        },

        konfirmasiHapus(actionUrl, message) {
            this.deleteAction = actionUrl;
            this.deleteMessage = message;
            document.getElementById('modal-akademik-hapus').showModal();
        }
    }">

        {{-- MAIN NAVIGATION TABS --}}
        <div class="flex items-center gap-1 border-b border-surface-border mb-8 overflow-x-auto pb-px">
            <button @click="pilihTab('paket')" 
                    :class="activeTab === 'paket' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-5 py-3 text-xs uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5"><x-komponen.ikon nama="book" kelas="w-3.5 h-3.5" /> 1. Paket & Program</span>
            </button>
            <button @click="pilihTab('kelas')" 
                    :class="activeTab === 'kelas' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-5 py-3 text-xs uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5"><x-komponen.ikon nama="users" kelas="w-3.5 h-3.5" /> 2. Kelas & Rombel</span>
            </button>
            <button @click="pilihTab('mapel')" 
                    :class="activeTab === 'mapel' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-5 py-3 text-xs uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5"><x-komponen.ikon nama="academic" kelas="w-3.5 h-3.5" /> 3. Mata Pelajaran</span>
            </button>
            <button @click="pilihTab('tahun_ajaran')" 
                    :class="activeTab === 'tahun_ajaran' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                    class="px-5 py-3 text-xs uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5"><x-komponen.ikon nama="calendar" kelas="w-3.5 h-3.5" /> 4. Tahun Ajaran</span>
            </button>
        </div>


        {{-- ============================================================
             TAB 1: PAKET & PROGRAM
             ============================================================ --}}
        <div x-show="activeTab === 'paket'" x-transition class="space-y-6">
            {{-- Banner Sinkronisasi Terpadu --}}
            <div class="bg-gradient-to-r from-navy-800/5 via-sky-500/5 to-emerald-500/5 border border-navy-800/15 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-navy-800 text-white flex items-center justify-center shrink-0 mt-0.5">
                        <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-ink-900">Paket Pendidikan Terintegrasi</h4>
                        <p class="text-xs text-muted-600 mt-0.5 leading-relaxed">
                            Master Paket Pendidikan ini tersinkronisasi langsung dengan modul CMS Program Publik dan Akreditasi Kurikulum (Standar 1, 2, & 3 BAN-PDM).
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.cms.program.index') }}" class="px-3 py-1.5 rounded-xl border border-surface-border bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-2xs">
                        Pusat CMS Program
                    </a>
                    <a href="{{ route('admin.akreditasi.kurikulum.index') }}" class="px-3 py-1.5 rounded-xl border border-navy-800/20 bg-navy-800 text-white text-xs font-bold hover:bg-navy-700 shadow-2xs">
                        Akreditasi Kurikulum
                    </a>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-ink-900">Master Paket Layanan Pendidikan</h3>
                    <p class="text-xs text-muted-500 mt-0.5">Daftar program kesetaraan aktif yang menaungi rombel dan mata pelajaran.</p>
                </div>
                <button @click="bukaTambahPaket()"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                    <x-komponen.ikon nama="plus" kelas="w-3.5 h-3.5" />
                    <span>Tambah Paket</span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse($paketList as $p)
                    <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs flex flex-col justify-between hover:border-navy-800/30 transition-colors">
                        <div>
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-mono font-bold uppercase tracking-wider bg-slate-100 text-slate-800 border border-slate-200">
                                    {{ $p->kode_program }}
                                </span>
                                <div class="flex items-center gap-1.5">
                                    <button @click="bukaEditPaket({{ $p }})" class="text-xs text-sky-600 hover:underline font-bold uppercase tracking-wider">Edit</button>
                                    <span class="text-surface-border">|</span>
                                    <button @click="konfirmasiHapus('/admin/akademik/paket/{{ $p->id }}', 'Apakah Anda yakin ingin menghapus paket {{ $p->judul }}?')" class="text-xs text-rose-600 hover:underline font-bold uppercase tracking-wider">Hapus</button>
                                </div>
                            </div>
                            <h4 class="font-bold text-ink-900 text-base mb-1.5">{{ $p->judul }}</h4>
                            <p class="text-xs text-muted-600 leading-relaxed mb-4 line-clamp-2">{{ $p->deskripsi_singkat }}</p>

                            {{-- Tautan Integrasi Cepat --}}
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1 mb-4 text-[11px]">
                                <div class="flex items-center justify-between text-slate-600">
                                    <span>Kurikulum:</span>
                                    <span class="font-semibold text-navy-800">Kurikulum Merdeka</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Tampilan Web:</span>
                                    <a href="{{ route('program.tampil', $p->slug) }}" target="_blank" class="text-sky-700 font-bold hover:underline inline-flex items-center gap-0.5">
                                        <span>Buka Halaman</span>
                                        <x-komponen.ikon nama="external-link" kelas="w-3 h-3" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-surface-border pt-3 mt-auto flex items-center justify-between">
                            @php
                                $jumlahRombelPaket = $rombel->filter(fn($r) => $r->program === $p->judul || $r->program === $p->nama_singkat || str_starts_with($p->judul, (string)$r->program))->count();
                            @endphp
                            <span class="text-[11px] text-muted-500 font-bold">
                                {{ $jumlahRombelPaket }} Rombel Aktif
                            </span>
                            <button @click="activeRombelFilter = '{{ $p->nama_singkat }}'; pilihTab('kelas')"
                                    class="text-xs font-bold text-navy-800 hover:text-navy-700 uppercase tracking-wider flex items-center gap-1">
                                <span>Lihat Rombel &rarr;</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white rounded-2xl border border-surface-border p-12 text-center text-muted-400 font-medium">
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
                        <button @click="activeRombelFilter = '{{ $p->nama_singkat }}'" 
                                :class="activeRombelFilter === '{{ $p->nama_singkat }}' ? 'border-navy-800 text-navy-800 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                                class="px-3.5 py-2 text-[10px] uppercase tracking-wider border-b-2 font-bold transition-all duration-200 whitespace-nowrap">
                            {{ $p->judul }}
                        </button>
                    @endforeach
                </div>
                <button @click="bukaTambahRombel()"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                    Tambah Rombel
                </button>
            </div>

            <div class="flex justify-end">
                <div class="relative w-full max-w-xs">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                        <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                    </span>
                    <input type="text" x-model="rombelSearch" placeholder="Cari rombel atau wali..." class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-slate-400">
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
                {{-- TAMPILAN DESKTOP (TABEL) --}}
                <div class="hidden md:block overflow-x-auto">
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
                                <tr x-show="(activeRombelFilter === 'semua' || activeRombelFilter === '{{ $r->program }}' || '{{ $r->program }}'.includes(activeRombelFilter) || activeRombelFilter.includes('{{ $r->program }}')) && ('{{ strtolower($r->nama_rombel) }} {{ strtolower($r->waliTutor->nama ?? '') }}'.includes(rombelSearch.toLowerCase()))"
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
                                            <x-komponen.ikon nama="cog" kelas="w-3 h-3" /> Mapel
                                        </a>
                                        <button @click="bukaEditRombel({{ $r }})"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-sky-200 transition-all duration-200">
                                            <x-komponen.ikon nama="edit" kelas="w-3 h-3" /> Edit
                                        </button>
                                        <button @click="konfirmasiHapus('/admin/akademik/rombel/{{ $r->id }}', 'Apakah Anda yakin ingin menghapus rombongan belajar {{ $r->nama_rombel }}?')"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-rose-200 transition-all duration-200">
                                            <x-komponen.ikon nama="trash" kelas="w-3 h-3" /> Hapus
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

                {{-- TAMPILAN MOBILE (CARD VIEW) --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($rombel as $r)
                        <div x-show="(activeRombelFilter === 'semua' || activeRombelFilter === '{{ $r->program }}' || '{{ $r->program }}'.includes(activeRombelFilter) || activeRombelFilter.includes('{{ $r->program }}')) && ('{{ strtolower($r->nama_rombel) }} {{ strtolower($r->waliTutor->nama ?? '') }}'.includes(rombelSearch.toLowerCase()))"
                             class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="font-bold text-sm text-ink-900">{{ $r->nama_rombel }}</h4>
                                    <p class="text-[11px] text-muted-500 mt-0.5">Wali: <span class="font-semibold text-slate-700">{{ $r->waliTutor->nama ?? 'Belum Ditunjuk' }}</span></p>
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info">{{ $r->program }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">Kls {{ $r->tingkat }}</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs py-2 px-3 bg-surface-base rounded-xl border border-surface-border">
                                <div>
                                    <span class="text-[10px] font-bold uppercase text-muted-400 block">Tahun Ajaran</span>
                                    <span class="font-semibold text-slate-800">{{ $r->tahunAjaran->nama ?? '-' }} ({{ strtoupper($r->tahunAjaran->semester ?? '') }})</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold uppercase text-muted-400 block">Mata Pelajaran</span>
                                    <span class="font-bold text-navy-800">{{ $r->mataPelajaran->count() }} Mapel Aktif</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                <a href="{{ route('admin.akademik.rombel.mapel', $r->id) }}"
                                   class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-surface-base hover:bg-surface-muted text-ink-900 rounded-xl text-xs font-bold border border-surface-border transition-colors">
                                    <x-komponen.ikon nama="cog" kelas="w-4 h-4 text-slate-600" />
                                    <span>Kelola Mapel</span>
                                </a>
                                <button type="button" @click="bukaEditRombel({{ $r }})"
                                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-sky-50 text-sky-700 rounded-xl text-xs font-bold border border-sky-200 hover:bg-sky-100 transition-colors">
                                    <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                </button>
                                <button type="button" @click="konfirmasiHapus('/admin/akademik/rombel/{{ $r->id }}', 'Apakah Anda yakin ingin menghapus rombongan belajar {{ $r->nama_rombel }}?')"
                                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-rose-50 text-rose-700 rounded-xl text-xs font-bold border border-rose-200 hover:bg-rose-100 transition-colors">
                                    <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-muted-400 text-xs font-medium">Belum ada rombel terdaftar.</div>
                    @endforelse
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
                    Tambah Mapel
                </button>
            </div>

            <div class="flex justify-end">
                <div class="relative w-full max-w-xs">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                        <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                    </span>
                    <input type="text" x-model="mapelSearch" placeholder="Cari kode atau nama mapel..." class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-slate-400">
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
                {{-- TAMPILAN DESKTOP (TABEL) --}}
                <div class="hidden md:block overflow-x-auto">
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
                                            <x-komponen.ikon nama="edit" kelas="w-3 h-3" /> Edit
                                        </button>
                                        <button @click="konfirmasiHapus('/admin/akademik/mapel/{{ $m->id }}', 'Apakah Anda yakin ingin menghapus mata pelajaran {{ $m->nama_mapel }}?')"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-rose-200 transition-all duration-200">
                                            <x-komponen.ikon nama="trash" kelas="w-3 h-3" /> Hapus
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

                {{-- TAMPILAN MOBILE (CARD VIEW) --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($mataPelajaran as $m)
                        <div x-show="(activeMapelFilter === 'semua' || activeMapelFilter === '{{ $m->program }}') && ('{{ strtolower($m->kode_mapel) }} {{ strtolower($m->nama_mapel) }}'.includes(mapelSearch.toLowerCase()))"
                             class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-mono text-xs font-bold text-navy-800 bg-navy-50 px-2 py-0.5 rounded-md border border-navy-100">{{ $m->kode_mapel }}</span>
                                    <h4 class="font-bold text-sm text-ink-900 mt-1">{{ $m->nama_mapel }}</h4>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-800 border border-slate-200 shrink-0">{{ $m->program }}</span>
                            </div>

                            <div class="flex items-center gap-3 text-xs py-2 px-3 bg-surface-base rounded-xl border border-surface-border">
                                <div class="flex-1">
                                    <span class="text-[10px] font-bold uppercase text-muted-400 block">Batas KKM</span>
                                    <span class="font-black text-emerald-700">{{ $m->kkm }}</span>
                                </div>
                                <div class="flex-1">
                                    <span class="text-[10px] font-bold uppercase text-muted-400 block">Urutan Rapor</span>
                                    <span class="font-semibold text-slate-700">Ke-{{ $m->urutan }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                <button type="button" @click="bukaEditMapel({{ $m }})"
                                        class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-bold border border-sky-200 transition-colors">
                                    <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                    <span>Ubah Mapel</span>
                                </button>
                                <button type="button" @click="konfirmasiHapus('/admin/akademik/mapel/{{ $m->id }}', 'Apakah Anda yakin ingin menghapus mata pelajaran {{ $m->nama_mapel }}?')"
                                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                    <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-muted-400 text-xs font-medium">Belum ada mata pelajaran terdaftar.</div>
                    @endforelse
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
                    Tambah Tahun Ajaran
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
                {{-- TAMPILAN DESKTOP (TABEL) --}}
                <div class="hidden md:block overflow-x-auto">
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
                                                    <x-komponen.ikon nama="check" kelas="w-3 h-3" /> Aktifkan
                                                </button>
                                            </form>
                                        @endif
                                        <button @click="bukaEditTa({{ $t }})"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-sky-200 transition-all duration-200">
                                            <x-komponen.ikon nama="edit" kelas="w-3 h-3" /> Edit
                                        </button>
                                        @if(!$t->is_aktif)
                                            <button @click="konfirmasiHapus('/admin/akademik/tahun-ajaran/{{ $t->id }}', 'Apakah Anda yakin ingin menghapus Tahun Ajaran {{ $t->kode }}?')"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-rose-200 transition-all duration-200">
                                                <x-komponen.ikon nama="trash" kelas="w-3 h-3" /> Hapus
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

                {{-- TAMPILAN MOBILE (CARD VIEW) --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($tahunAjaran as $t)
                        <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-mono text-xs font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded-md border border-slate-200">{{ $t->kode }}</span>
                                    <h4 class="font-bold text-sm text-ink-900 mt-1">{{ $t->nama }}</h4>
                                    <span class="text-[11px] font-semibold text-muted-500 uppercase">Semester {{ $t->semester }}</span>
                                </div>
                                <div>
                                    @if($t->is_aktif)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aktif Global
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-surface-muted text-muted-400 border border-surface-border">
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="text-xs py-2 px-3 bg-surface-base rounded-xl border border-surface-border">
                                <span class="text-[10px] font-bold uppercase text-muted-400 block">Rentang Periode</span>
                                <span class="font-mono font-medium text-slate-700">{{ $t->tanggal_mulai?->format('d/m/Y') ?? '-' }} s/d {{ $t->tanggal_selesai?->format('d/m/Y') ?? '-' }}</span>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                @if(!$t->is_aktif)
                                    <form action="{{ route('admin.akademik.tahun_ajaran.aktifkan', $t->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-xl text-xs font-bold border border-emerald-200 transition-colors">
                                            <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                                            <span>Aktifkan</span>
                                        </button>
                                    </form>
                                @endif
                                <button type="button" @click="bukaEditTa({{ $t }})"
                                        class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-bold border border-sky-200 transition-colors">
                                    <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                    <span>Ubah TA</span>
                                </button>
                                @if(!$t->is_aktif)
                                    <button type="button" @click="konfirmasiHapus('/admin/akademik/tahun-ajaran/{{ $t->id }}', 'Apakah Anda yakin ingin menghapus Tahun Ajaran {{ $t->kode }}?')"
                                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-muted-400 text-xs font-medium">Belum ada Tahun Ajaran terdaftar.</div>
                    @endforelse
                </div>
            </div>
        </div>


        {{-- ============================================================
             MODALS
             ============================================================ --}}

        {{-- 1. PAKET MODAL (STANDAR MODAL OPERASIONAL) --}}
        <x-komponen.ui.modal-operasional
            id="modal-akademik-paket"
            judul="Formulir Paket Pendidikan"
            subjudul="Tambah atau perbarui program kesetaraan Paket A, B, atau C"
            ikon="academic"
            warnaIkon="navy"
            lebar="lg"
            formActionDinamis="paketAction"
            formMethod="POST"
            teksSubmit="Simpan Paket"
            varianSubmit="primary">

            <template x-if="paketMode === 'edit'">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Nama Paket / Program *</label>
                <input type="text" name="judul" x-model="paketJudul" required placeholder="Contoh: Paket A, Paket B, Paket C"
                       class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Deskripsi Singkat *</label>
                <textarea name="deskripsi_singkat" x-model="paketDeskripsi" required rows="3" placeholder="Tulis deskripsi paket secara singkat..."
                          class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium resize-none"></textarea>
            </div>
        </x-komponen.ui.modal-operasional>

        {{-- 2. ROMBEL MODAL (STANDAR MODAL OPERASIONAL) --}}
        <x-komponen.ui.modal-operasional
            id="modal-akademik-rombel"
            judul="Formulir Rombongan Belajar"
            subjudul="Atur nama rombel, program kesetaraan, tingkat, tahun ajaran, dan wali tutor"
            ikon="users"
            warnaIkon="navy"
            lebar="lg"
            formActionDinamis="rombelAction"
            formMethod="POST"
            teksSubmit="Simpan Rombel"
            varianSubmit="primary">

            <template x-if="rombelMode === 'edit'">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Nama Rombel *</label>
                <input type="text" name="nama_rombel" x-model="namaRombel" required placeholder="Contoh: Paket C Kelas 10 A"
                       class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Paket Program *</label>
                    <select name="program" x-model="rombelProgram" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        <option value="">-- Pilih Paket --</option>
                        @foreach($paketList as $paketItem)
                            <option value="{{ $paketItem->nama_singkat }}">{{ $paketItem->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Tingkat Kelas *</label>
                    <input type="text" name="tingkat" x-model="rombelTingkat" required placeholder="Contoh: 10, 11, 12"
                           class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Tahun Ajaran *</label>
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
        </x-komponen.ui.modal-operasional>

        {{-- 3. MAPEL MODAL (STANDAR MODAL OPERASIONAL) --}}
        <x-komponen.ui.modal-operasional
            id="modal-akademik-mapel"
            judul="Formulir Mata Pelajaran"
            subjudul="Tambah atau perbarui mata pelajaran, KKM, dan urutan tampil rapor"
            ikon="book"
            warnaIkon="navy"
            lebar="lg"
            formActionDinamis="mapelAction"
            formMethod="POST"
            teksSubmit="Simpan Mapel"
            varianSubmit="primary">

            <template x-if="mapelMode === 'edit'">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-1">
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Kode Mapel *</label>
                    <input type="text" name="kode_mapel" x-model="kodeMapel" required placeholder="IND-PC"
                           class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Nama Pelajaran *</label>
                    <input type="text" name="nama_mapel" x-model="namaMapel" required placeholder="Bahasa & Sastra Indonesia"
                           class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Paket Kurikulum *</label>
                <select name="program" x-model="mapelProgram" required
                        class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    <option value="">-- Pilih Paket --</option>
                    @foreach($paketList as $paketItem)
                        <option value="{{ $paketItem->nama_singkat }}">{{ $paketItem->judul }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">KKM Kelulusan *</label>
                    <input type="number" name="kkm" x-model="mapelKkm" required min="0" max="100"
                           class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Urutan Tampil *</label>
                    <input type="number" name="urutan" x-model="mapelUrutan" required min="1"
                           class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                </div>
            </div>
        </x-komponen.ui.modal-operasional>

        {{-- 4. TAHUN AJARAN MODAL (STANDAR MODAL OPERASIONAL) --}}
        <x-komponen.ui.modal-operasional
            id="modal-akademik-ta"
            judul="Formulir Tahun Ajaran"
            subjudul="Kelola periode tahun ajaran dan semester akademik"
            ikon="calendar"
            warnaIkon="navy"
            lebar="lg"
            formActionDinamis="taAction"
            formMethod="POST"
            teksSubmit="Simpan Tahun Ajaran"
            varianSubmit="primary">

            <template x-if="taMode === 'edit'">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Kode Tahun Ajaran *</label>
                <input type="text" name="kode" x-model="taKode" required placeholder="Contoh: 2025/2026-GANJIL"
                       class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Nama Tahun Ajaran *</label>
                    <input type="text" name="nama" x-model="taNama" required placeholder="Contoh: 2025/2026"
                           class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Semester *</label>
                    <select name="semester" x-model="taSemester" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        <option value="ganjil">GANJIL</option>
                        <option value="genap">GENAP</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
        </x-komponen.ui.modal-operasional>

        {{-- 5. DELETE CONFIRMATION MODAL (STANDAR MODAL OPERASIONAL) --}}
        <x-komponen.ui.modal-operasional
            id="modal-akademik-hapus"
            judul="Konfirmasi Hapus Data"
            subjudul="Tindakan penghapusan tidak dapat dibatalkan"
            ikon="trash"
            warnaIkon="rose"
            lebar="md"
            formActionDinamis="deleteAction"
            formMethod="DELETE"
            teksSubmit="Ya, Hapus Data"
            varianSubmit="danger">

            <p class="text-sm font-medium text-slate-600 leading-relaxed" x-text="deleteMessage"></p>
        </x-komponen.ui.modal-operasional>

    </div>
@endsection

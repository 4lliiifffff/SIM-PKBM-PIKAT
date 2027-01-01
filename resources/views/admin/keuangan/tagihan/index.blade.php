@extends('layouts.admin')

@section('judul_halaman', 'Manajemen Tagihan Murid')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.keuangan.index') }}" class="hover:text-ink-900 transition-colors">Keuangan</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Tagihan Murid</span>
    </nav>
@endsection

@section('konten')
@php
    $opsiTahunAjaranFilter = ['' => 'Semua Tahun Ajaran'];
    $opsiTahunAjaranModal = [];
    foreach ($daftarTahunAjaran as $ta) {
        $lbl = $ta->nama . ($ta->is_aktif ? ' (Aktif)' : '');
        $opsiTahunAjaranFilter[(string) $ta->id] = $lbl;
        $opsiTahunAjaranModal[(string) $ta->id] = $lbl;
    }

    $opsiJenisPaketFilter = [
        'semua' => 'Semua Jenis Paket',
        'semester' => 'Tagihan Semester (3 Bln: 50/25/25)',
        'spp' => 'Tagihan SPP (6 Bln)',
    ];

    $opsiSemesterFilter = [
        'semua' => 'Semua Semester',
        'ganjil' => 'Ganjil',
        'genap' => 'Genap',
    ];

    $opsiRombelFilter = ['' => 'Semua Rombel'];
    $opsiRombelModal = [];
    foreach ($daftarRombel as $r) {
        $opsiRombelFilter[(string) $r->id] = $r->nama_rombel . ' (' . $r->program . ')';
        $opsiRombelModal[(string) $r->id] = [
            'value' => (string) $r->id,
            'label' => $r->nama_rombel,
            'subtext' => $r->program . ' - Kelas ' . $r->tingkat,
        ];
    }

    $opsiEntitasModal = [];
    foreach ($daftarEntitas as $e) {
        $opsiEntitasModal[(string) $e->id] = [
            'value' => (string) $e->id,
            'label' => $e->nama_entitas . ' - ' . $e->nama_bank,
            'subtext' => $e->nomor_rekening,
        ];
    }

    $opsiMuridModal = $daftarMurid->mapWithKeys(fn ($m) => [
        (string) $m->id => [
            'value' => (string) $m->id,
            'label' => $m->nama_lengkap,
            'subtext' => ($m->program_pendidikan ?? 'Kesetaraan') . ' Kls ' . ($m->tingkat_kelas ?? '-'),
        ],
    ])->all();

    $opsiWaliModal = $daftarWali->mapWithKeys(fn ($w) => [
        (string) $w->id => [
            'value' => (string) $w->id,
            'label' => $w->nama,
            'subtext' => $w->anakWali->count() . ' anak aktif',
        ],
    ])->all();

    $entitasDefaultId = $daftarEntitas->first()?->id ? (string) $daftarEntitas->first()->id : '';
    $taAktifId = $tahunAjaranAktif?->id ? (string) $tahunAjaranAktif->id : '';
@endphp

<div x-data="{
    verifItem: null,
    verifNominalSah: 0,
    verifCatatan: '',
    verifModeTolak: false,
    verifAlasanTolak: '',
    verifModeKelebihan: 'perpanjang_periode',
    verifKonfirmasiGanda: false,
    verifCatatanRefund: '',
    refundItem: null,
    refundTanggal: '{{ date('Y-m-d') }}',
    refundCatatan: '',
    semTipePaket: 'semester',
    semTarget: 'murid',
    semJenis: 'ganjil',
    semModeNominal: 'per_bulan',
    semNominalTotal3Bln: 3000000,
    semNominalBulan: 500000,
    semNominalTotal: 3000000,
    semKustom: [500000, 500000, 500000, 500000, 500000, 500000],
    dispMuridNama: '',
    dispUrl: '#',
    entitasEditId: null,
    entitasNama: '',
    entitasBank: '',
    entitasNorek: '',
    entitasAtasNama: '',
    entitasMasukKas: true,
    entitasAktif: true,
    entitasUrutan: '',
    entitasUrl: @js(route('admin.keuangan.tagihan.entitas.store')),

    bukaVerifikasi(item) {
        this.verifItem = item;
        this.verifNominalSah = Math.round(Number(item.nominal_bayar || 0));
        this.verifCatatan = '';
        this.verifModeTolak = false;
        this.verifAlasanTolak = '';
        this.verifModeKelebihan = (item?.proyeksi_berikutnya?.refund_only || item?.proyeksi_berikutnya?.is_kelas_akhir) ? 'refund' : 'perpanjang_periode';
        this.verifKonfirmasiGanda = false;
        this.verifCatatanRefund = '';
        this.$nextTick(() => {
            window.dispatchEvent(new CustomEvent('set-dropdown-value', { detail: { id: 'verif-kantong-kas', value: String(item.kantong_kas_id || '') } }));
        });
        document.getElementById('modal-verifikasi-cicilan')?.showModal();
    },
    tutupVerifikasi() {
        this.verifItem = null;
        document.getElementById('modal-verifikasi-cicilan')?.close();
    },
    bukaModalRefund(item) {
        this.refundItem = item;
        this.refundTanggal = '{{ date('Y-m-d') }}';
        this.refundCatatan = item.refund_catatan || '';
        document.getElementById('modal-selesaikan-refund')?.showModal();
    },
    tutupModalRefund() {
        this.refundItem = null;
        document.getElementById('modal-selesaikan-refund')?.close();
    },
    get verifRefundOnly() {
        return Boolean(this.verifItem?.proyeksi_berikutnya?.refund_only);
    },
    get verifKelebihanNominal() {
        if (!this.verifItem) return 0;
        return Math.max(0, Math.round(Number(this.verifNominalSah || 0) - Number(this.verifItem.batas_maksimal || 0)));
    },
    get verifAdaKelebihan() {
        return this.verifKelebihanNominal > 0;
    },
    get verifLompatanEkstrem() {
        const diajukan = Number(this.verifItem?.nominal_bayar || 0);
        const sah = Number(this.verifNominalSah || 0);
        return diajukan > 0 && sah >= diajukan * 2;
    },
    get verifButuhKonfirmasiGanda() {
        return this.verifAdaKelebihan || this.verifLompatanEkstrem;
    },
    get verifBisaDisetujui() {
        if (Number(this.verifNominalSah || 0) <= 0) return false;
        if (this.verifButuhKonfirmasiGanda && !this.verifKonfirmasiGanda) return false;
        return true;
    },
    get labelBulanSemester() {
        return this.semJenis === 'genap'
            ? ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni']
            : ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    },
    get labelBulan3Bln() {
        return this.semJenis === 'genap'
            ? ['Januari', 'Februari', 'Maret']
            : ['Juli', 'Agustus', 'September'];
    },
    get rincianNominal3Bln() {
        const tot = Math.max(0, Math.round(Number(this.semNominalTotal3Bln || 0)));
        const b1 = Math.round(tot * 0.50);
        const b2 = Math.round(tot * 0.25);
        const b3 = Math.max(0, tot - b1 - b2);
        return [b1, b2, b3];
    },
    get rincianNominalSemester() {
        if (this.semModeNominal === 'kustom') return this.semKustom.map(v => Math.max(0, Math.round(Number(v || 0))));
        if (this.semModeNominal === 'total_semester') {
            const total = Math.max(0, Math.round(Number(this.semNominalTotal || 0)));
            const dasar = Math.floor(total / 6);
            return [dasar, dasar, dasar, dasar, dasar, total - dasar * 5];
        }
        const perBln = Math.max(0, Math.round(Number(this.semNominalBulan || 0)));
        return [perBln, perBln, perBln, perBln, perBln, perBln];
    },
    get totalEstimasiSemester() {
        return this.rincianNominalSemester.reduce((acc, v) => acc + v, 0);
    },
    bukaDispensasi(nama, url) {
        this.dispMuridNama = nama;
        this.dispUrl = url;
        document.getElementById('modal-dispensasi-murid')?.showModal();
    },
    resetFormEntitas() {
        this.entitasEditId = null;
        this.entitasNama = '';
        this.entitasBank = '';
        this.entitasNorek = '';
        this.entitasAtasNama = '';
        this.entitasMasukKas = true;
        this.entitasAktif = true;
        this.entitasUrl = @js(route('admin.keuangan.tagihan.entitas.store'));
        window.dispatchEvent(new CustomEvent('set-dropdown-value', { detail: { id: 'entitas-kantong-kas', value: '' } }));
    },
    editEntitas(ent) {
        this.entitasEditId = ent.id;
        this.entitasNama = ent.nama_entitas;
        this.entitasBank = ent.nama_bank;
        this.entitasNorek = ent.nomor_rekening;
        this.entitasAtasNama = ent.atas_nama;
        this.entitasMasukKas = Boolean(ent.masuk_kas_sekolah);
        this.entitasAktif = Boolean(ent.is_aktif);
        this.entitasUrl = ent.url_update;
        this.$nextTick(() => {
            window.dispatchEvent(new CustomEvent('set-dropdown-value', { detail: { id: 'entitas-kantong-kas', value: String(ent.kantong_kas_id || '') } }));
        });
    },
    formatRp(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }
}" class="space-y-5">

    {{-- Header Bersih --}}
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Tagihan Murid (Semester &amp; SPP)</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Kelola Tagihan Semester (angsuran 3 bulan: 50%/25%/25%), Tagihan SPP (6 bulan), verifikasi bukti transfer, dan status akses murid.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 w-full xl:w-auto shrink-0">
            <x-komponen.ui.tombol varian="primary" ukuran="md" ikon="plus" kelas="w-full sm:w-auto" onclick="document.getElementById('modal-terbitkan-semester').showModal()">
                Terbitkan Paket Tagihan
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol varian="secondary" ukuran="md" ikon="document" kelas="w-full sm:w-auto" onclick="document.getElementById('modal-tagihan-personal').showModal()">
                Tagihan Personal
            </x-komponen.ui.tombol>
            <form action="{{ route('admin.keuangan.tagihan.evaluasi_penangguhan') }}" method="POST" class="w-full sm:w-auto">
                @csrf
                <x-komponen.ui.tombol tipe="submit" varian="amber" ukuran="md" ikon="refresh" kelas="w-full sm:w-auto">
                    Evaluasi Penangguhan
                </x-komponen.ui.tombol>
            </form>
            <x-komponen.ui.tombol varian="secondary" ukuran="md" ikon="building" kelas="w-full sm:w-auto" onclick="document.getElementById('modal-kelola-entitas').showModal()">
                Rekening Tujuan
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- 4 KPI Ringkas & Fokus Tindakan --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Tagihan Aktif</span>
            <div class="text-lg sm:text-xl font-black font-mono text-slate-900 mt-1.5">Rp {{ number_format($totalTagihanSemester, 0, ',', '.') }}</div>
            <p class="text-[11px] text-slate-500 mt-0.5">{{ $totalMuridTertagih }} murid tertagih</p>
        </div>
        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Telah Terbayar Sah</span>
            <div class="text-lg sm:text-xl font-black font-mono text-emerald-700 mt-1.5">Rp {{ number_format($nominalTerbayar, 0, ',', '.') }}</div>
            <p class="text-[11px] text-slate-500 mt-0.5">{{ $totalLunas }} pos bulan lunas</p>
        </div>
        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Tunggakan Jatuh Tempo</span>
            <div class="text-lg sm:text-xl font-black font-mono text-rose-700 mt-1.5">Rp {{ number_format($totalTunggakanBerjalan, 0, ',', '.') }}</div>
            <p class="text-[11px] text-slate-500 mt-0.5">Sisa keseluruhan Rp {{ number_format($nominalTertunggak, 0, ',', '.') }}</p>
        </div>
        <div class="p-4 sm:p-5 rounded-2xl {{ ($totalMenungguVerifikasi + $totalMuridDitangguhkan) > 0 ? 'bg-amber-50 border-amber-200' : 'bg-white border-slate-200' }} border shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Perlu Tindakan</span>
            <div class="text-lg sm:text-xl font-black font-mono text-slate-900 mt-1.5">
                {{ $totalMenungguVerifikasi }} Bukti · {{ $totalMuridDitangguhkan }} Tangguh
            </div>
            <p class="text-[11px] text-slate-600 mt-0.5">
                {{ $totalRefundMenunggu > 0 ? $totalRefundMenunggu . ' refund menunggu proses' : 'Antrean verifikasi & akses murid' }}
            </p>
        </div>
    </div>

    {{-- Navigasi 3 Tab Utama --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-1.5 shadow-xs flex flex-wrap gap-1.5">
        <a href="{{ route('admin.keuangan.tagihan.index', array_merge(request()->except('page_rekap', 'page'), ['tab' => 'rekap_murid'])) }}"
           class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] inline-flex items-center justify-center gap-2 {{ $tab === 'rekap_murid' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>Rekap Per Murid</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $tab === 'rekap_murid' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $rekapMurid->total() }}</span>
        </a>
        <a href="{{ route('admin.keuangan.tagihan.index', array_merge(request()->except('page_rekap', 'page'), ['tab' => 'antrean'])) }}"
           class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] inline-flex items-center justify-center gap-2 {{ $tab === 'antrean' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>Antrean Verifikasi &amp; Refund</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ ($totalMenungguVerifikasi + $totalRefundMenunggu) > 0 ? 'bg-rose-500 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $totalMenungguVerifikasi + $totalRefundMenunggu }}</span>
        </a>
        <a href="{{ route('admin.keuangan.tagihan.index', array_merge(request()->except('page_rekap', 'page'), ['tab' => 'rincian'])) }}"
           class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] inline-flex items-center justify-center gap-2 {{ $tab === 'rincian' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>Rincian Pos Tagihan</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $tab === 'rincian' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $daftarTagihan->total() }}</span>
        </a>
    </div>

    {{-- Filter Ringkas + Chips Cepat (100% dropdown-searchable) --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs space-y-3">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach(['semua' => 'Semua', 'ditangguhkan' => 'Ditangguhkan', 'menunggak' => 'Menunggak', 'dicicil' => 'Diangsur', 'belum_dibayar' => 'Belum Bayar', 'lunas' => 'Lunas'] as $stK => $stL)
                <a href="{{ route('admin.keuangan.tagihan.index', array_merge(request()->except('page_rekap', 'page'), ['status' => $stK])) }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold transition-colors {{ $status === $stK ? 'bg-navy-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ $stL }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.keuangan.tagihan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="relative">
                <input type="text" name="q" value="{{ $cari }}" placeholder="Cari nama murid, NISN, wali..." class="w-full text-xs rounded-xl border-slate-200 pl-8 pr-3 py-2.5 min-h-[44px]">
                <span class="absolute inset-y-0 left-2.5 flex items-center text-slate-400 pointer-events-none"><x-komponen.ikon nama="search" kelas="w-3.5 h-3.5" /></span>
            </div>

            <x-komponen.ui.dropdown-searchable name="jenis_paket" id="filter-tagihan-jenis" :opsi="$opsiJenisPaketFilter" :value="$jenisPaketFilter ?? 'semua'" :autoSubmit="true" ukuran="md" />
            <x-komponen.ui.dropdown-searchable name="tahun_ajaran_id" id="filter-tagihan-ta" :opsi="$opsiTahunAjaranFilter" :value="(string) ($tahunAjaranId ?? '')" :autoSubmit="true" ukuran="md" />
            <x-komponen.ui.dropdown-searchable name="semester" id="filter-tagihan-sem" :opsi="$opsiSemesterFilter" :value="$semesterFilter" :autoSubmit="true" ukuran="md" />
            <x-komponen.ui.dropdown-searchable name="rombel_id" id="filter-tagihan-rombel" :opsi="$opsiRombelFilter" :value="(string) ($rombelId ?? '')" :autoSubmit="true" ukuran="md" />
        </form>
    </div>

    {{-- Konten Tab Terpilih --}}
    @if($tab === 'rekap_murid')
        @include('admin.keuangan.tagihan.partials._tab_rekap')
    @elseif($tab === 'antrean')
        @include('admin.keuangan.tagihan.partials._tab_antrean')
    @else
        @include('admin.keuangan.tagihan.partials._tab_rincian')
    @endif

    {{-- Seluruh Modal Operasional --}}
    @include('admin.keuangan.tagihan.partials._modals')
</div>
@endsection

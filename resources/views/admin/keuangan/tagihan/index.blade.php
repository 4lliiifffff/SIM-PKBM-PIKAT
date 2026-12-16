@extends('layouts.admin')

@section('judul_halaman', 'Manajemen Tagihan Semester & Verifikasi Pembayaran')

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

    $opsiSemesterFilter = [
        'semua' => 'Semua Semester',
        'ganjil' => 'Semester Ganjil (Jul - Des)',
        'genap' => 'Semester Genap (Jan - Jun)',
    ];

    $opsiRombelFilter = ['' => 'Semua Rombel'];
    $opsiRombelModal = [];
    foreach ($daftarRombel as $r) {
        $lblR = $r->nama_rombel . ' (' . $r->program . ' Kls ' . $r->tingkat . ')';
        $opsiRombelFilter[(string) $r->id] = $lblR;
        $opsiRombelModal[(string) $r->id] = [
            'value' => (string) $r->id,
            'label' => $r->nama_rombel,
            'subtext' => $r->program . ' - Kelas ' . $r->tingkat,
        ];
    }

    $opsiStatusFilter = [
        'semua' => 'Semua Status',
        'ditangguhkan' => 'Murid Ditangguhkan (1 Semester)',
        'menunggak' => 'Menunggak Jatuh Tempo',
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'dicicil' => 'Dibayar Sebagian / Dicicil',
        'belum_dibayar' => 'Belum Dibayar',
        'lunas' => 'Lunas',
    ];

    $opsiEntitasFilter = ['' => 'Semua Rekening'];
    $opsiEntitasModal = [];
    foreach ($daftarEntitas as $e) {
        $opsiEntitasFilter[(string) $e->id] = $e->nama_entitas . ' (' . $e->nama_bank . ')';
        $opsiEntitasModal[(string) $e->id] = [
            'value' => (string) $e->id,
            'label' => $e->nama_entitas . ' - ' . $e->nama_bank,
            'subtext' => $e->nomor_rekening . ' | ' . ($e->masuk_kas_sekolah ? 'Masuk Kas BKU' : 'Arsip Non-Kas'),
        ];
    }

    $opsiMuridModal = $daftarMurid->mapWithKeys(fn ($m) => [
        (string) $m->id => [
            'value' => (string) $m->id,
            'label' => $m->nama_lengkap,
            'subtext' => ($m->program_pendidikan ?? 'Kesetaraan') . ' Kls ' . ($m->tingkat_kelas ?? '-') . ($m->nisn ? ' | NISN ' . $m->nisn : ''),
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
    // State Modal Verifikasi Nominal & Bukti Orang Tua
    verifItem: null,
    verifNominalSah: 0,
    verifCatatan: '',
    verifModeTolak: false,
    verifAlasanTolak: '',
    verifModeKelebihan: 'perpanjang_periode',
    verifKonfirmasiGanda: false,
    verifCatatanRefund: '',

    // State Modal Selesaikan Refund
    refundItem: null,
    refundTanggal: '{{ date('Y-m-d') }}',
    refundCatatan: '',

    // State Modal Terbitkan Semester
    semTarget: 'murid',
    semJenis: 'ganjil',
    semModeNominal: 'per_bulan',
    semNominalBulan: 500000,
    semNominalTotal: 3000000,
    semKustom: [500000, 500000, 500000, 500000, 500000, 500000],

    // State Modal Dispensasi
    dispMuridNama: '',
    dispUrl: '#',

    // State Modal Kelola Entitas Rekening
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
        this.verifModeKelebihan = item?.proyeksi_berikutnya?.is_kelas_akhir ? 'refund' : 'perpanjang_periode';
        this.verifKonfirmasiGanda = false;
        this.verifCatatanRefund = '';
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
    get verifKelebihanNominal() {
        if (!this.verifItem) return 0;
        return Math.max(0, Math.round(Number(this.verifNominalSah || 0) - Number(this.verifItem.batas_maksimal || 0)));
    },
    get verifAdaKelebihan() {
        return this.verifKelebihanNominal > 0;
    },
    get verifMaksPerpanjangan() {
        return Math.round(Number(this.verifItem?.proyeksi_berikutnya?.maks_nominal_perpanjangan || 0));
    },
    get verifMelebihiBatasSemester() {
        return this.verifAdaKelebihan && this.verifMaksPerpanjangan > 0 && this.verifKelebihanNominal > this.verifMaksPerpanjangan;
    },
    get verifIsKelasAkhir() {
        return Boolean(this.verifItem?.proyeksi_berikutnya?.is_kelas_akhir);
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
        if (this.verifAdaKelebihan && this.verifModeKelebihan === 'perpanjang_periode' && this.verifMelebihiBatasSemester) {
            return false;
        }
        if (this.verifButuhKonfirmasiGanda && !this.verifKonfirmasiGanda) {
            return false;
        }
        return true;
    },
    get simulasiVerifFifo() {
        if (!this.verifItem || !Array.isArray(this.verifItem.kandidat_fifo)) return [];
        let sisa = Number(this.verifNominalSah || 0);
        if (sisa <= 0) return [];
        const hasil = [];
        const namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        for (const pos of this.verifItem.kandidat_fifo) {
            if (sisa <= 0) break;
            const butuh = Number(pos.sisa || 0);
            if (butuh <= 0) continue;
            const potong = Math.min(sisa, butuh);
            const sisaAkhir = Math.max(0, butuh - potong);
            hasil.push({
                id: 'pos-' + pos.id,
                periode: pos.periode,
                potong: potong,
                sisaAkhir: sisaAkhir,
                lunas: sisaAkhir <= 0,
                otomatis: false
            });
            sisa = Math.max(0, sisa - potong);
        }

        // Jika mode perpanjang_periode aktif dan nominal sah melebihi seluruh sisa terbuka,
        // proyeksikan bulan berikutnya yang otomatis ditambahkan (maks +1 semester / +6 bulan)
        const proyeksi = this.verifItem.proyeksi_berikutnya;
        if (sisa > 0 && this.verifModeKelebihan === 'perpanjang_periode' && proyeksi && Number(proyeksi.tarif_per_bulan || 0) > 0) {
            const tarif = Math.round(Number(proyeksi.tarif_per_bulan));
            const maksBulan = Number(proyeksi.maks_bulan_otomatis || 6);
            let bln = Number(proyeksi.bulan_berikutnya || 1);
            let thn = Number(proyeksi.tahun_berikutnya || new Date().getFullYear());
            let batas = 0;
            while (sisa > 0 && batas < maksBulan) {
                batas++;
                const potong = Math.min(sisa, tarif);
                const sisaAkhir = Math.max(0, tarif - potong);
                hasil.push({
                    id: 'auto-' + thn + '-' + bln + '-' + batas,
                    periode: (namaBulan[bln] || ('Bulan ' + bln)) + ' ' + thn,
                    potong: potong,
                    sisaAkhir: sisaAkhir,
                    lunas: sisaAkhir <= 0,
                    otomatis: true
                });
                sisa = Math.max(0, sisa - potong);
                bln++;
                if (bln > 12) {
                    bln = 1;
                    thn++;
                }
            }
        }

        return hasil;
    },
    get jumlahBulanOtomatisVerif() {
        return this.simulasiVerifFifo.filter(x => x.otomatis).length;
    },
    get labelBulanSemester() {
        return this.semJenis === 'genap'
            ? ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni']
            : ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    },
    get rincianNominalSemester() {
        if (this.semModeNominal === 'kustom') {
            return this.semKustom.map(v => Math.max(0, Math.round(Number(v || 0))));
        }
        if (this.semModeNominal === 'total_semester') {
            const total = Math.max(0, Math.round(Number(this.semNominalTotal || 0)));
            const dasar = Math.floor(total / 6);
            const sisa = total - (dasar * 6);
            return [dasar, dasar, dasar, dasar, dasar, dasar + sisa];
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
        this.entitasUrutan = '';
        this.entitasUrl = @js(route('admin.keuangan.tagihan.entitas.store'));
    },
    editEntitas(ent) {
        this.entitasEditId = ent.id;
        this.entitasNama = ent.nama_entitas;
        this.entitasBank = ent.nama_bank;
        this.entitasNorek = ent.nomor_rekening;
        this.entitasAtasNama = ent.atas_nama;
        this.entitasMasukKas = Boolean(ent.masuk_kas_sekolah);
        this.entitasAktif = Boolean(ent.is_aktif);
        this.entitasUrutan = ent.urutan || '';
        this.entitasUrl = ent.url_update;
    },
    formatRp(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }
}" class="space-y-6">

    {{-- Header Halaman & Toolbar Aksi Utama --}}
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-ink-900 tracking-tight flex items-center gap-2.5">
                <span class="p-2 rounded-xl bg-navy-50 text-navy-800 border border-navy-100">
                    <x-komponen.ikon nama="wallet" kelas="w-6 h-6" />
                </span>
                <span>Tagihan Semester &amp; Pembayaran Murid</span>
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 mt-1">
                Kelola tagihan semester dibagi per bulan, akumulasi tunggakan otomatis, pemotongan kelebihan bayar (FIFO), konfirmasi bukti transfer, dan penangguhan murid 1 semester.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5 w-full xl:w-auto shrink-0">
            <x-komponen.ui.tombol varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto justify-center min-h-[44px]" onclick="document.getElementById('modal-terbitkan-semester').showModal()">
                Terbitkan Tagihan Semester
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol varian="secondary" ukuran="sm" ikon="document" kelas="w-full sm:w-auto justify-center min-h-[44px]" onclick="document.getElementById('modal-tagihan-personal').showModal()">
                Tagihan Personal
            </x-komponen.ui.tombol>
            <form action="{{ route('admin.keuangan.tagihan.evaluasi_penangguhan') }}" method="POST" class="w-full sm:w-auto">
                @csrf
                <x-komponen.ui.tombol tipe="submit" varian="amber" ukuran="sm" ikon="refresh" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Evaluasi Penangguhan
                </x-komponen.ui.tombol>
            </form>
            <x-komponen.ui.tombol varian="secondary" ukuran="sm" ikon="building" kelas="w-full sm:w-auto justify-center min-h-[44px]" onclick="document.getElementById('modal-kelola-entitas').showModal()">
                Rekening Bank
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- 6 Bento KPI Statistik --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3.5">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Murid Tertagih',
            'nilai'   => number_format($totalMuridTertagih, 0, ',', '.'),
            'subteks' => number_format($totalDiterbitkan, 0, ',', '.') . ' pos aktif',
            'warna'   => 'navy',
            'icon'    => 'users',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Tagihan Aktif',
            'nilai'   => 'Rp ' . number_format($totalTagihanSemester, 0, ',', '.'),
            'subteks' => number_format($totalLunas, 0, ',', '.') . ' pos sudah lunas',
            'warna'   => 'sky',
            'icon'    => 'document',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Terbayar Sah',
            'nilai'   => 'Rp ' . number_format($nominalTerbayar, 0, ',', '.'),
            'subteks' => 'Terverifikasi TU & BKU',
            'warna'   => 'emerald',
            'icon'    => 'check-circle',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Tunggakan Jatuh Tempo',
            'nilai'   => 'Rp ' . number_format($totalTunggakanBerjalan, 0, ',', '.'),
            'subteks' => 'Sisa piutang Rp ' . number_format($nominalTertunggak, 0, ',', '.'),
            'warna'   => $totalTunggakanBerjalan > 0 ? 'rose' : 'emerald',
            'icon'    => 'alert',
            'url'     => route('admin.keuangan.tagihan.index', ['tab' => 'rekap_murid', 'status' => 'menunggak']),
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Antrean Konfirmasi',
            'nilai'   => number_format($totalMenungguVerifikasi, 0, ',', '.'),
            'subteks' => 'Bukti transfer menunggu cek',
            'warna'   => $totalMenungguVerifikasi > 0 ? 'amber' : 'slate',
            'icon'    => 'clock',
            'url'     => route('admin.keuangan.tagihan.index', ['tab' => 'antrean']),
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Murid Ditangguhkan',
            'nilai'   => number_format($totalMuridDitangguhkan, 0, ',', '.'),
            'subteks' => 'Belum bayar 1 semester',
            'warna'   => $totalMuridDitangguhkan > 0 ? 'rose' : 'emerald',
            'icon'    => 'lock',
            'url'     => route('admin.keuangan.tagihan.index', ['tab' => 'rekap_murid', 'status' => 'ditangguhkan']),
        ])
    </div>

    {{-- Navigasi 3 Tab Kerja Utama --}}
    <div class="bg-white border border-surface-border rounded-2xl p-2 shadow-xs flex flex-col sm:flex-row gap-1.5">
        <a href="{{ route('admin.keuangan.tagihan.index', array_merge(request()->except(['page', 'page_rekap']), ['tab' => 'rekap_murid'])) }}"
           class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === 'rekap_murid' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <x-komponen.ikon nama="users" kelas="w-4 h-4 shrink-0" />
            <span>Rekap Per Murid (Matriks 6 Bulan)</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $tab === 'rekap_murid' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $rekapMurid->total() }}</span>
        </a>
        <a href="{{ route('admin.keuangan.tagihan.index', array_merge(request()->except(['page', 'page_rekap']), ['tab' => 'antrean'])) }}"
           class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === 'antrean' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <x-komponen.ikon nama="clock" kelas="w-4 h-4 shrink-0" />
            <span>Antrean Konfirmasi Bukti</span>
            @if($totalMenungguVerifikasi > 0)
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $tab === 'antrean' ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-900' }}">{{ $totalMenungguVerifikasi }}</span>
            @endif
            @if(($totalRefundMenunggu ?? 0) > 0)
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $tab === 'antrean' ? 'bg-rose-500 text-white' : 'bg-rose-100 text-rose-800' }}">Refund {{ $totalRefundMenunggu }}</span>
            @endif
        </a>
        <a href="{{ route('admin.keuangan.tagihan.index', array_merge(request()->except(['page', 'page_rekap']), ['tab' => 'rincian'])) }}"
           class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === 'rincian' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <x-komponen.ikon nama="document" kelas="w-4 h-4 shrink-0" />
            <span>Rincian Pos &amp; Riwayat Ledger</span>
        </a>
    </div>

    {{-- Bilah Filter Terpadu (100% Komponen dropdown-searchable) --}}
    <form action="{{ route('admin.keuangan.tagihan.index') }}" method="GET" class="bg-white border border-surface-border rounded-2xl p-4 shadow-xs space-y-3">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            <div class="sm:col-span-2 lg:col-span-2">
                <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Cari Murid / Wali / Nomor Tagihan</label>
                <input type="text" name="q" value="{{ $cari }}" placeholder="Ketik nama murid, NISN, nama wali, atau nomor..."
                       class="w-full px-3.5 py-2 min-h-[40px] rounded-xl border border-slate-200 text-xs focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10">
            </div>
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="tahun_ajaran_id"
                    label="Tahun Ajaran"
                    :opsi="$opsiTahunAjaranFilter"
                    :value="$tahunAjaranId ? (string) $tahunAjaranId : ''"
                    placeholder="Semua TA"
                />
            </div>
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="semester"
                    label="Semester"
                    :opsi="$opsiSemesterFilter"
                    :value="$semesterFilter"
                    placeholder="Semua Semester"
                />
            </div>
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="rombel_id"
                    label="Rombel"
                    :opsi="$opsiRombelFilter"
                    :value="$rombelId ? (string) $rombelId : ''"
                    placeholder="Semua Rombel"
                />
            </div>
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="status"
                    label="Status Tagihan"
                    :opsi="$opsiStatusFilter"
                    :value="$status"
                    placeholder="Semua Status"
                />
            </div>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pt-1 border-t border-slate-100">
            <div class="w-full sm:w-64">
                <x-komponen.ui.dropdown-searchable
                    name="entitas"
                    :opsi="$opsiEntitasFilter"
                    :value="$entitasFilter ? (string) $entitasFilter : ''"
                    placeholder="Filter Rekening Tujuan..."
                />
            </div>
            <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="filter" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Terapkan Filter
                </x-komponen.ui.tombol>
                @if($cari !== '' || $tahunAjaranId || $semesterFilter !== 'semua' || $rombelId || $status !== 'semua' || $entitasFilter)
                    <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.index', ['tab' => $tab]) }}" varian="secondary" ukuran="sm" ikon="refresh" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Reset
                    </x-komponen.ui.tombol>
                @endif
            </div>
        </div>
    </form>

    {{-- =======================================================================
         TAB 1: REKAP PER MURID (MATRIKS 6 BULAN SEMESTER + STATUS PENANGGUHAN)
         ======================================================================= --}}
    @if($tab === 'rekap_murid')
        <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden">
            <div class="p-5 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-black text-slate-900">Daftar Tagihan Murid &amp; Matriks Pembayaran 6 Bulan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Legenda warna bulan: <span class="text-emerald-700 font-bold">Hijau = Lunas</span>, <span class="text-sky-700 font-bold">Biru = Terpotong Muka/Dicicil</span>, <span class="text-amber-700 font-bold">Kuning = Menunggu Cek</span>, <span class="text-rose-700 font-bold">Merah = Menunggak</span>, <span class="text-slate-500 font-bold">Abu = Belum Jatuh Tempo</span>.
                    </p>
                </div>
            </div>

            @if($rekapMurid->isEmpty())
                <div class="p-10 text-center space-y-3">
                    <p class="text-sm font-bold text-slate-800">Belum ada data tagihan murid yang sesuai filter.</p>
                    <x-komponen.ui.tombol varian="primary" ukuran="md" ikon="plus" onclick="document.getElementById('modal-terbitkan-semester').showModal()" kelas="min-h-[44px]">
                        Terbitkan Tagihan Semester
                    </x-komponen.ui.tombol>
                </div>
            @else
                {{-- DESKTOP TABLE --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50/80 text-[10px] font-bold uppercase text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3">Murid &amp; Wali</th>
                                <th class="px-4 py-3">Status Akun</th>
                                <th class="px-4 py-3">Matriks 6 Bulan Semester</th>
                                <th class="px-4 py-3 text-right">Total / Terbayar</th>
                                <th class="px-4 py-3 text-right">Sisa / Tunggakan</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($rekapMurid as $row)
                                @php
                                    $m = $row['murid'];
                                    $sem = $row['rincian_semester'];
                                    $pkt = $row['paket_utama'];
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors {{ $row['sedang_ditangguhkan'] ? 'bg-rose-50/30' : '' }}">
                                    <td class="px-5 py-3.5">
                                        <a href="{{ route('admin.keuangan.tagihan.detail_murid', $m->id) }}" class="font-bold text-slate-900 hover:text-navy-800 hover:underline">
                                            {{ $m->nama_lengkap }}
                                        </a>
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            {{ $m->program_pendidikan }} (Kls {{ $m->tingkat_kelas ?? '-' }}) | Wali: <strong>{{ $m->wali?->nama ?? '-' }}</strong>
                                        </div>
                                        @if($pkt)
                                            <div class="text-[10px] font-semibold text-navy-800 mt-0.5">{{ $pkt->label_semester }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if($row['sedang_ditangguhkan'])
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-200">
                                                <x-komponen.ikon nama="lock" kelas="w-3 h-3" />
                                                <span>Ditangguhkan</span>
                                            </span>
                                        @elseif($row['sedang_dispensasi'])
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                <x-komponen.ikon nama="clock" kelas="w-3 h-3" />
                                                <span>Dispensasi s.d. {{ $m->dispensasi_hingga?->format('d/m') }}</span>
                                            </span>
                                        @elseif($row['status_ringkas'] === 'lunas')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Aktif (Lunas)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                                Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if($sem)
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($sem['daftar_bulan'] as $bln)
                                                    @php
                                                        $selCls = match($bln['status_visual']) {
                                                            'lunas' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                                            'menunggak' => 'bg-rose-100 text-rose-800 border-rose-300',
                                                            'menunggu_konfirmasi' => 'bg-amber-100 text-amber-900 border-amber-300',
                                                            'terpotong_muka', 'dicicil' => 'bg-sky-100 text-sky-800 border-sky-300',
                                                            'aktif_bulan_ini' => 'bg-amber-50 text-amber-800 border-amber-300',
                                                            default => 'bg-slate-100 text-slate-500 border-slate-200',
                                                        };
                                                    @endphp
                                                    <span title="{{ $bln['nama_bulan'] }}: {{ $bln['label_visual'] }} (Terbayar Rp {{ number_format($bln['terbayar'], 0, ',', '.') }} / Pokok Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }})"
                                                          class="px-2 py-1 rounded-lg border text-[10px] font-bold {{ $selCls }}">
                                                        {{ $bln['singkat'] }}
                                                    </span>
                                                @endforeach
                                            </div>
                                            <div class="text-[10px] text-slate-500 mt-1">{{ $sem['bulan_lunas'] }}/{{ $sem['total_bulan_aktif'] }} bulan lunas ({{ number_format($sem['persen_lunas'], 0) }}%)</div>
                                        @else
                                            <span class="text-[11px] text-slate-500">{{ $row['jumlah_pos'] }} pos tagihan non-semester</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono">
                                        <div class="font-bold text-slate-900">Rp {{ number_format($row['total_kewajiban'], 0, ',', '.') }}</div>
                                        <div class="text-[11px] font-bold text-emerald-700">Bayar: Rp {{ number_format($row['total_terbayar'], 0, ',', '.') }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono">
                                        <div class="font-black {{ $row['sisa_kewajiban'] > 0 ? 'text-slate-900' : 'text-emerald-700' }}">
                                            Rp {{ number_format($row['sisa_kewajiban'], 0, ',', '.') }}
                                        </div>
                                        @if($row['tunggakan_berjalan'] > 0)
                                            <div class="text-[11px] font-bold text-rose-600">Tunggak: Rp {{ number_format($row['tunggakan_berjalan'], 0, ',', '.') }}</div>
                                        @else
                                            <div class="text-[10px] text-slate-400">Tidak menunggak</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.detail_murid', $m->id) }}" varian="primary" ukuran="xs" ikon="eye">
                                                Detail
                                            </x-komponen.ui.tombol>
                                            @if($pkt && $pkt->isPaketSemester())
                                                <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.paket_semester.cetak', $pkt->id) }}" target="_blank" varian="secondary" ukuran="xs" ikon="printer" hanyaIkon title="Cetak Kartu Semester" />
                                            @endif
                                            @if($row['sedang_ditangguhkan'])
                                                <x-komponen.ui.tombol varian="amber" ukuran="xs" ikon="unlock" hanyaIkon title="Berikan Dispensasi"
                                                    data-nama="{{ $m->nama_lengkap }}"
                                                    data-url="{{ route('admin.keuangan.tagihan.dispensasi.store', $m->id) }}"
                                                    @click="bukaDispensasi($el.dataset.nama, $el.dataset.url)" />
                                            @endif
                                            @if($m->wali && $row['sisa_kewajiban'] > 0)
                                                <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.wa_pengingat_keluarga', $m->wali->id) }}" target="_blank" varian="emerald" ukuran="xs" ikon="whatsapp" hanyaIkon title="Kirim Pengingat WA Wali" />
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE CARDS (MANDATORY TABLE-TO-CARD) --}}
                <div class="block md:hidden p-4 space-y-3.5 bg-slate-50/50">
                    @foreach($rekapMurid as $row)
                        @php
                            $m = $row['murid'];
                            $sem = $row['rincian_semester'];
                            $pkt = $row['paket_utama'];
                        @endphp
                        <div class="bg-white rounded-2xl border {{ $row['sedang_ditangguhkan'] ? 'border-rose-300' : 'border-slate-200' }} p-4 space-y-3 shadow-2xs text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <a href="{{ route('admin.keuangan.tagihan.detail_murid', $m->id) }}" class="font-black text-slate-900 text-sm block truncate">
                                        {{ $m->nama_lengkap }}
                                    </a>
                                    <div class="text-[11px] text-slate-500">{{ $m->program_pendidikan }} Kls {{ $m->tingkat_kelas ?? '-' }} | Wali: {{ $m->wali?->nama ?? '-' }}</div>
                                </div>
                                @if($row['sedang_ditangguhkan'])
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-black shrink-0">Ditangguhkan</span>
                                @elseif($row['sedang_dispensasi'])
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold shrink-0">Dispensasi</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold shrink-0">Aktif</span>
                                @endif
                            </div>

                            @if($sem)
                                <div class="space-y-1">
                                    <div class="text-[10px] font-bold text-navy-800">{{ $pkt->label_semester }} ({{ $sem['bulan_lunas'] }}/{{ $sem['total_bulan_aktif'] }} Lunas)</div>
                                    <div class="grid grid-cols-6 gap-1">
                                        @foreach($sem['daftar_bulan'] as $bln)
                                            @php
                                                $selCls = match($bln['status_visual']) {
                                                    'lunas' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                                    'menunggak' => 'bg-rose-100 text-rose-800 border-rose-300',
                                                    'menunggu_konfirmasi' => 'bg-amber-100 text-amber-900 border-amber-300',
                                                    'terpotong_muka', 'dicicil' => 'bg-sky-100 text-sky-800 border-sky-300',
                                                    default => 'bg-slate-100 text-slate-500 border-slate-200',
                                                };
                                            @endphp
                                            <span class="text-center py-1 rounded-lg border text-[10px] font-bold {{ $selCls }}">{{ $bln['singkat'] }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="grid grid-cols-2 gap-2 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <div>
                                    <span class="text-[10px] text-slate-500 block">Terbayar</span>
                                    <span class="font-mono font-bold text-emerald-700">Rp {{ number_format($row['total_terbayar'], 0, ',', '.') }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] text-slate-500 block">Sisa Kewajiban</span>
                                    <span class="font-mono font-black {{ $row['sisa_kewajiban'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($row['sisa_kewajiban'], 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-2">
                                <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.detail_murid', $m->id) }}" varian="primary" ukuran="md" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Buka Buku Tagihan Murid
                                </x-komponen.ui.tombol>
                                @if($row['sedang_ditangguhkan'])
                                    <x-komponen.ui.tombol varian="amber" ukuran="md" ikon="unlock" kelas="w-full justify-center min-h-[44px]"
                                        data-nama="{{ $m->nama_lengkap }}"
                                        data-url="{{ route('admin.keuangan.tagihan.dispensasi.store', $m->id) }}"
                                        @click="bukaDispensasi($el.dataset.nama, $el.dataset.url)">
                                        Beri Dispensasi
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($rekapMurid->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $rekapMurid->links() }}
                    </div>
                @endif
            @endif
        </div>
    @endif

    {{-- =======================================================================
         TAB 2: ANTREAN KONFIRMASI NOMINAL & BUKTI TRANSFER ORANG TUA
         ======================================================================= --}}
    @if($tab === 'antrean')
        <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden">
            <div class="p-5 bg-amber-50/70 border-b border-amber-200">
                <h2 class="text-sm font-black text-amber-950">Antrean Konfirmasi Nominal &amp; Bukti Pembayaran Orang Tua</h2>
                <p class="text-xs text-amber-900 mt-0.5">
                    Periksa foto/PDF bukti transfer, pastikan atau sesuaikan nominal riil yang masuk rekening, lalu setujui agar alokasi FIFO per bulan, BKU, dan aktivasi ulang akun murid berjalan otomatis.
                </p>
            </div>

            @if($antreanCicilan->isEmpty())
                <div class="p-10 text-center space-y-2">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                        <x-komponen.ikon nama="check-circle" kelas="w-6 h-6" />
                    </div>
                    <p class="text-sm font-bold text-slate-900">Tidak Ada Antrean Menunggu Verifikasi</p>
                    <p class="text-xs text-slate-500">Seluruh bukti transfer yang dikirim orang tua telah selesai diperiksa.</p>
                </div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 text-[10px] font-bold uppercase text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3">Transaksi &amp; Pengirim</th>
                                <th class="px-4 py-3">Murid &amp; Pos Awal</th>
                                <th class="px-4 py-3">Rekening Tujuan</th>
                                <th class="px-4 py-3 text-right">Nominal Diajukan</th>
                                <th class="px-4 py-3">Estimasi Potong Bulan</th>
                                <th class="px-5 py-3 text-right">Aksi Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($antreanCicilan as $antrean)
                                @php
                                    $payloadVerif = [
                                        'id' => $antrean->id,
                                        'nomor_transaksi' => $antrean->nomor_transaksi_bayar,
                                        'nama_murid' => $antrean->tagihan?->murid?->nama_lengkap ?? 'Murid',
                                        'nama_wali' => $antrean->nama_pengirim ?? ($antrean->tagihan?->murid?->wali?->nama ?? 'Wali'),
                                        'judul_tagihan' => $antrean->tagihan?->judul_tagihan ?? '-',
                                        'tanggal_bayar' => $antrean->tanggal_bayar?->translatedFormat('d F Y') ?? '-',
                                        'bank_pengirim' => $antrean->bank_pengirim ?? '-',
                                        'rek_tujuan' => $antrean->tagihan?->entitasTujuan ? ($antrean->tagihan->entitasTujuan->nama_bank . ' ' . $antrean->tagihan->entitasTujuan->nomor_rekening) : '-',
                                        'nominal_bayar' => (float) $antrean->nominal_bayar,
                                        'batas_maksimal' => (float) ($antrean->batas_maksimal_fifo ?? $antrean->nominal_bayar),
                                        'catatan_pembayar' => $antrean->catatan_pembayar,
                                        'bukti_url' => $antrean->bukti_url,
                                        'is_pdf' => (bool) $antrean->is_bukti_pdf,
                                        'kandidat_fifo' => $antrean->kandidat_fifo_json ?? [],
                                        'proyeksi_berikutnya' => $antrean->proyeksi_berikutnya,
                                        'url_konfirmasi' => route('admin.keuangan.tagihan.cicilan.konfirmasi', $antrean->id),
                                        'url_tolak' => route('admin.keuangan.tagihan.cicilan.tolak', $antrean->id),
                                    ];
                                    $jmlBulanEst = count($antrean->simulasi_awal_alokasi ?? []);
                                @endphp
                                <tr class="hover:bg-amber-50/30">
                                    <td class="px-5 py-3.5">
                                        <div class="font-mono font-bold text-slate-900">#{{ $antrean->nomor_transaksi_bayar }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $antrean->nama_pengirim ?? '-' }} | {{ $antrean->tanggal_bayar?->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-slate-900">{{ $antrean->tagihan?->murid?->nama_lengkap ?? '-' }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $antrean->tagihan?->judul_tagihan ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-[11px] text-slate-700">
                                        <div class="font-semibold">{{ $antrean->tagihan?->entitasTujuan?->nama_bank ?? '-' }}</div>
                                        <div class="text-slate-500">{{ $antrean->bank_pengirim ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono font-black text-navy-900">
                                        Rp {{ number_format((float) $antrean->nominal_bayar, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $jmlBulanEst > 1 ? 'bg-sky-100 text-sky-800 border border-sky-200' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $jmlBulanEst > 1 ? "Lintas {$jmlBulanEst} Bulan (FIFO)" : '1 Pos Bulan' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <x-komponen.ui.tombol varian="emerald" ukuran="xs" ikon="check" data-payload="{{ json_encode($payloadVerif) }}" @click="bukaVerifikasi(JSON.parse($el.dataset.payload))">
                                            Periksa &amp; Konfirmasi
                                        </x-komponen.ui.tombol>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE CARDS ANTREAN --}}
                <div class="block md:hidden p-4 space-y-3 bg-slate-50/50">
                    @foreach($antreanCicilan as $antrean)
                        @php
                            $payloadVerif = [
                                'id' => $antrean->id,
                                'nomor_transaksi' => $antrean->nomor_transaksi_bayar,
                                'nama_murid' => $antrean->tagihan?->murid?->nama_lengkap ?? 'Murid',
                                'nama_wali' => $antrean->nama_pengirim ?? ($antrean->tagihan?->murid?->wali?->nama ?? 'Wali'),
                                'judul_tagihan' => $antrean->tagihan?->judul_tagihan ?? '-',
                                'tanggal_bayar' => $antrean->tanggal_bayar?->translatedFormat('d F Y') ?? '-',
                                'bank_pengirim' => $antrean->bank_pengirim ?? '-',
                                'rek_tujuan' => $antrean->tagihan?->entitasTujuan ? ($antrean->tagihan->entitasTujuan->nama_bank . ' ' . $antrean->tagihan->entitasTujuan->nomor_rekening) : '-',
                                'nominal_bayar' => (float) $antrean->nominal_bayar,
                                'batas_maksimal' => (float) ($antrean->batas_maksimal_fifo ?? $antrean->nominal_bayar),
                                'catatan_pembayar' => $antrean->catatan_pembayar,
                                'bukti_url' => $antrean->bukti_url,
                                'is_pdf' => (bool) $antrean->is_bukti_pdf,
                                'kandidat_fifo' => $antrean->kandidat_fifo_json ?? [],
                                'proyeksi_berikutnya' => $antrean->proyeksi_berikutnya,
                                'url_konfirmasi' => route('admin.keuangan.tagihan.cicilan.konfirmasi', $antrean->id),
                                'url_tolak' => route('admin.keuangan.tagihan.cicilan.tolak', $antrean->id),
                            ];
                        @endphp
                        <div class="bg-white rounded-2xl border border-amber-200 p-4 space-y-3 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="font-black text-slate-900 text-sm">{{ $antrean->tagihan?->murid?->nama_lengkap ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500">#{{ $antrean->nomor_transaksi_bayar }} | {{ $antrean->tanggal_bayar?->format('d/m/Y') }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-bold shrink-0">Menunggu</span>
                            </div>
                            <div class="flex justify-between items-center p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-slate-600">Nominal Diajukan</span>
                                <span class="font-mono font-black text-navy-900 text-sm">Rp {{ number_format((float) $antrean->nominal_bayar, 0, ',', '.') }}</span>
                            </div>
                            <x-komponen.ui.tombol varian="emerald" ukuran="md" ikon="check" kelas="w-full justify-center min-h-[44px]" data-payload="{{ json_encode($payloadVerif) }}" @click="bukaVerifikasi(JSON.parse($el.dataset.payload))">
                                Periksa Bukti &amp; Konfirmasi
                            </x-komponen.ui.tombol>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- PANEL ANTREAN PENGEMBALIAN KELEBIHAN DANA (REFUND) --}}
        @if(($antreanRefund ?? collect())->isNotEmpty())
            <div class="bg-white border border-rose-200 rounded-3xl shadow-xs overflow-hidden mt-5">
                <div class="p-5 bg-rose-50/80 border-b border-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-black text-rose-950">Antrean Pengembalian Kelebihan Dana (Refund) ke Orang Tua</h2>
                        <p class="text-xs text-rose-900 mt-0.5">
                            Daftar pembayaran terverifikasi yang memiliki selisih kelebihan transfer dan perlu dikembalikan. Menyelesaikan refund akan otomatis membukukan Kas Keluar BKU agar saldo kas bersih klop.
                        </p>
                    </div>
                    <div class="px-3.5 py-2 rounded-2xl bg-white border border-rose-200 text-right shrink-0">
                        <span class="text-[10px] font-bold uppercase text-rose-700 block">Total Wajib Dikembalikan</span>
                        <span class="font-mono font-black text-rose-900 text-sm">Rp {{ number_format((float) ($nominalRefundMenunggu ?? 0), 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Desktop Table Refund --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 text-[10px] font-bold uppercase text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3">Transaksi &amp; Murid</th>
                                <th class="px-4 py-3">Orang Tua / Wali</th>
                                <th class="px-4 py-3 text-right">Diterima Bank</th>
                                <th class="px-4 py-3 text-right">Kelebihan (Refund)</th>
                                <th class="px-4 py-3">Catatan Refund</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($antreanRefund as $ref)
                                @php
                                    $payloadRefund = [
                                        'id' => $ref->id,
                                        'nomor_transaksi' => $ref->nomor_transaksi_bayar,
                                        'nama_murid' => $ref->tagihan?->murid?->nama_lengkap ?? '-',
                                        'nama_wali' => $ref->nama_pengirim ?? ($ref->tagihan?->murid?->wali?->nama ?? '-'),
                                        'nominal_bayar' => (float) $ref->nominal_bayar,
                                        'nominal_refund' => (float) $ref->nominal_kelebihan_refund,
                                        'refund_catatan' => $ref->refund_catatan,
                                        'url_selesai' => route('admin.keuangan.tagihan.cicilan.selesaikan_refund', $ref->id),
                                    ];
                                @endphp
                                <tr class="hover:bg-rose-50/30">
                                    <td class="px-5 py-3.5">
                                        <div class="font-mono font-bold text-slate-900">#{{ $ref->nomor_transaksi_bayar }}</div>
                                        <div class="font-bold text-slate-800">{{ $ref->tagihan?->murid?->nama_lengkap ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-semibold text-slate-800">{{ $ref->nama_pengirim ?? ($ref->tagihan?->murid?->wali?->nama ?? '-') }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $ref->bank_pengirim ?? '-' }} {{ $ref->nomor_rekening_pengirim ? '('.$ref->nomor_rekening_pengirim.')' : '' }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono font-bold text-slate-700">
                                        Rp {{ number_format((float) $ref->nominal_bayar, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono font-black text-rose-700">
                                        Rp {{ number_format((float) $ref->nominal_kelebihan_refund, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-[11px] text-slate-600 max-w-xs">
                                        {{ $ref->refund_catatan ?: 'Menunggu proses pengembalian dana oleh staf TU.' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <x-komponen.ui.tombol varian="primary" ukuran="xs" ikon="check" data-payload="{{ json_encode($payloadRefund) }}" @click="bukaModalRefund(JSON.parse($el.dataset.payload))">
                                            Selesaikan Refund
                                        </x-komponen.ui.tombol>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards Refund --}}
                <div class="block md:hidden p-4 space-y-3 bg-rose-50/30">
                    @foreach($antreanRefund as $ref)
                        @php
                            $payloadRefund = [
                                'id' => $ref->id,
                                'nomor_transaksi' => $ref->nomor_transaksi_bayar,
                                'nama_murid' => $ref->tagihan?->murid?->nama_lengkap ?? '-',
                                'nama_wali' => $ref->nama_pengirim ?? ($ref->tagihan?->murid?->wali?->nama ?? '-'),
                                'nominal_bayar' => (float) $ref->nominal_bayar,
                                'nominal_refund' => (float) $ref->nominal_kelebihan_refund,
                                'refund_catatan' => $ref->refund_catatan,
                                'url_selesai' => route('admin.keuangan.tagihan.cicilan.selesaikan_refund', $ref->id),
                            ];
                        @endphp
                        <div class="bg-white rounded-2xl border border-rose-200 p-4 space-y-3 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="font-black text-slate-900 text-sm">{{ $ref->tagihan?->murid?->nama_lengkap ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500">#{{ $ref->nomor_transaksi_bayar }} | Wali: {{ $ref->nama_pengirim ?? '-' }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold shrink-0">Perlu Refund</span>
                            </div>
                            <div class="flex justify-between items-center p-2.5 rounded-xl bg-rose-50 border border-rose-100">
                                <span class="text-rose-800 font-semibold">Nominal Dikembalikan</span>
                                <span class="font-mono font-black text-rose-800 text-sm">Rp {{ number_format((float) $ref->nominal_kelebihan_refund, 0, ',', '.') }}</span>
                            </div>
                            <x-komponen.ui.tombol varian="primary" ukuran="md" ikon="check" kelas="w-full justify-center min-h-[44px]" data-payload="{{ json_encode($payloadRefund) }}" @click="bukaModalRefund(JSON.parse($el.dataset.payload))">
                                Tandai Sudah Dikembalikan
                            </x-komponen.ui.tombol>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif

    {{-- =======================================================================
         TAB 3: RINCIAN POS TAGIHAN & RIWAYAT LEDGER
         ======================================================================= --}}
    @if($tab === 'rincian')
        <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden">
            <div class="p-5 bg-slate-50 border-b border-slate-200">
                <h2 class="text-sm font-black text-slate-900">Rincian Seluruh Pos Tagihan Bulanan &amp; Personal</h2>
                <p class="text-xs text-slate-500 mt-0.5">Menampilkan seluruh baris tagihan individu beserta status pelunasan dan tautan BKU.</p>
            </div>

            @if($daftarTagihan->isEmpty())
                <div class="p-10 text-center text-xs text-slate-500">Tidak ada pos tagihan ditemukan.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50/80 text-[10px] font-bold uppercase text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3">Nomor &amp; Judul Pos</th>
                                <th class="px-4 py-3">Murid</th>
                                <th class="px-4 py-3">Jatuh Tempo</th>
                                <th class="px-4 py-3 text-right">Nominal</th>
                                <th class="px-4 py-3 text-right">Terbayar / Sisa</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($daftarTagihan as $t)
                                @php $sisaPos = \App\Services\Keuangan\LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t); @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-900">{{ $t->judul_tagihan }}</div>
                                        <div class="text-[10px] font-mono text-slate-500">#{{ $t->nomor_tagihan }} | {{ $t->entitasTujuan?->nama_bank ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if($t->murid)
                                            <a href="{{ route('admin.keuangan.tagihan.detail_murid', $t->murid->id) }}" class="font-bold text-navy-900 hover:underline">{{ $t->murid->nama_lengkap }}</a>
                                        @else
                                            <span>-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 font-mono text-[11px]">{{ $t->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="px-4 py-3.5 text-right font-mono font-semibold">Rp {{ number_format((float) $t->nominal_tagihan, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3.5 text-right font-mono">
                                        <div class="text-emerald-700 font-bold">Rp {{ number_format((float) $t->total_terbayar, 0, ',', '.') }}</div>
                                        <div class="text-[10px] {{ $sisaPos > 0 ? 'text-rose-600' : 'text-slate-400' }}">Sisa: Rp {{ number_format($sisaPos, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $t->status === 'lunas' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($t->status === 'menunggu_konfirmasi' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-700') }}">
                                            {{ $t->label_status }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            @if($t->murid)
                                                <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.detail_murid', $t->murid->id) }}" varian="secondary" ukuran="xs" ikon="eye" hanyaIkon title="Detail Murid" />
                                            @endif
                                            @if($t->status !== 'lunas')
                                                <form action="{{ route('admin.keuangan.tagihan.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus pos tagihan {{ $t->nomor_tagihan }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="xs" ikon="trash" hanyaIkon title="Hapus Pos Tagihan" />
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE CARDS RINCIAN POS --}}
                <div class="block md:hidden p-4 space-y-3 bg-slate-50/50">
                    @foreach($daftarTagihan as $t)
                        @php $sisaPos = \App\Services\Keuangan\LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t); @endphp
                        <div class="bg-white rounded-2xl border border-slate-200 p-4 space-y-2.5 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="font-bold text-slate-900">{{ $t->judul_tagihan }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $t->murid?->nama_lengkap ?? '-' }} | #{{ $t->nomor_tagihan }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 shrink-0">{{ $t->label_status }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Sisa Pos</span>
                                <span class="font-mono font-black {{ $sisaPos > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($sisaPos, 0, ',', '.') }}</span>
                            </div>
                            @if($t->murid)
                                <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.detail_murid', $t->murid->id) }}" varian="secondary" ukuran="md" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Lihat Buku Murid
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if($daftarTagihan->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $daftarTagihan->links() }}
                    </div>
                @endif
            @endif
        </div>
    @endif

    {{-- =======================================================================
         MODAL 1: TERBITKAN TAGIHAN SEMESTER (DIBAGI PER BULAN)
         ======================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-terbitkan-semester"
        judul="Terbitkan Tagihan Semester (Dibagi Per Bulan)"
        subjudul="Nominal per bulan ditentukan admin; sistem otomatis membuat 6 pos bulanan"
        ikon="calendar"
        warnaIkon="navy"
        lebar="2xl"
    >
        <form action="{{ route('admin.keuangan.tagihan.paket_semester.store') }}" method="POST" class="p-5 sm:p-6 space-y-5">
            @csrf

            {{-- Pilih Sasaran Penerbitan --}}
            <div class="space-y-2">
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700">Sasaran Penerbitan *</label>
                <input type="hidden" name="mode_target" :value="semTarget">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach(['murid' => 'Murid Tertentu', 'keluarga' => 'Keluarga / Wali', 'rombel' => 'Satu Rombel', 'semua_aktif' => 'Semua Murid Aktif'] as $k => $lbl)
                        <button type="button" @click="semTarget = '{{ $k }}'"
                            :class="semTarget === '{{ $k }}' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                            class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] transition-colors cursor-pointer">
                            {{ $lbl }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Dropdown Target Kondisional (100% dropdown-searchable) --}}
            <div x-show="semTarget === 'murid'">
                <x-komponen.ui.dropdown-searchable
                    name="murid_id"
                    label="Pilih Murid Sasaran"
                    :opsi="$opsiMuridModal"
                    placeholder="Cari nama atau NISN murid..."
                    ukuran="md"
                />
            </div>
            <div x-show="semTarget === 'keluarga'">
                <x-komponen.ui.dropdown-searchable
                    name="wali_id"
                    label="Pilih Orang Tua / Wali Keluarga"
                    :opsi="$opsiWaliModal"
                    placeholder="Cari nama orang tua / wali..."
                    ukuran="md"
                />
            </div>
            <div x-show="semTarget === 'rombel'">
                <x-komponen.ui.dropdown-searchable
                    name="rombel_id"
                    label="Pilih Rombongan Belajar (Rombel)"
                    :opsi="$opsiRombelModal"
                    placeholder="Pilih rombel..."
                    ukuran="md"
                />
            </div>
            <div x-show="semTarget === 'semua_aktif'" class="p-3.5 rounded-2xl bg-sky-50 border border-sky-200 text-xs text-sky-900">
                Sistem akan menerbitkan tagihan semester untuk seluruh murid berstatus aktif ({{ $daftarMurid->count() }} murid). Murid yang sudah memiliki paket pada semester &amp; tahun ajaran yang sama otomatis dilewati.
            </div>

            {{-- Tahun Ajaran, Semester, Rekening --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="tahun_ajaran_id"
                        label="Tahun Ajaran"
                        :opsi="$opsiTahunAjaranModal"
                        :value="$taAktifId"
                        placeholder="Pilih Tahun Ajaran..."
                        ukuran="md"
                    />
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 mb-1">Semester *</label>
                    <input type="hidden" name="semester" :value="semJenis">
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" @click="semJenis = 'ganjil'"
                            :class="semJenis === 'ganjil' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'"
                            class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                            Ganjil (Jul-Des)
                        </button>
                        <button type="button" @click="semJenis = 'genap'"
                            :class="semJenis === 'genap' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'"
                            class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                            Genap (Jan-Jun)
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div class="sm:col-span-2">
                    <x-komponen.ui.dropdown-searchable
                        name="entitas_tujuan_id"
                        label="Rekening Bank Tujuan"
                        :opsi="$opsiEntitasModal"
                        :value="$entitasDefaultId"
                        placeholder="Pilih Rekening Tujuan..."
                        ukuran="md"
                        :required="true"
                    />
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 mb-1">Jatuh Tempo (Tgl 1-28)</label>
                    <input type="number" name="hari_jatuh_tempo" value="10" min="1" max="28"
                           class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-bold">
                </div>
            </div>

            {{-- Mode Penentuan Nominal oleh Admin --}}
            <div class="space-y-3 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700">Penentuan Nominal Tagihan *</label>
                <input type="hidden" name="mode_nominal" :value="semModeNominal">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <button type="button" @click="semModeNominal = 'per_bulan'"
                        :class="semModeNominal === 'per_bulan' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200'"
                        class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                        Tetap Per Bulan
                    </button>
                    <button type="button" @click="semModeNominal = 'total_semester'"
                        :class="semModeNominal === 'total_semester' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200'"
                        class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                        Total Semester (Bagi 6)
                    </button>
                    <button type="button" @click="semModeNominal = 'kustom'"
                        :class="semModeNominal === 'kustom' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200'"
                        class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                        Kustom Tiap Bulan
                    </button>
                </div>

                <div x-show="semModeNominal === 'per_bulan'">
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Nominal Per Bulan (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-slate-500">Rp</span>
                        <input type="hidden" name="nominal_per_bulan" :value="semNominalBulan">
                        <input type="text" inputmode="numeric" autocomplete="off"
                               :value="window.formatAngkaId(semNominalBulan)"
                               @input="semNominalBulan = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(semNominalBulan)"
                               placeholder="500.000"
                               class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white font-mono text-sm font-black">
                    </div>
                </div>

                <div x-show="semModeNominal === 'total_semester'">
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Total Tagihan 1 Semester (Rp) - Otomatis Dibagi 6 Bulan</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-slate-500">Rp</span>
                        <input type="hidden" name="nominal_total_semester" :value="semNominalTotal">
                        <input type="text" inputmode="numeric" autocomplete="off"
                               :value="window.formatAngkaId(semNominalTotal)"
                               @input="semNominalTotal = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(semNominalTotal)"
                               placeholder="3.000.000"
                               class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white font-mono text-sm font-black">
                    </div>
                </div>

                <div x-show="semModeNominal === 'kustom'" class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    <template x-for="(nmBulan, idx) in labelBulanSemester" :key="idx">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 mb-1" x-text="nmBulan"></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-[10px] font-mono font-bold text-slate-500">Rp</span>
                                <input type="hidden" :name="'nominal_bulan[' + idx + ']'" :value="semKustom[idx]">
                                <input type="text" inputmode="numeric" autocomplete="off"
                                       :value="window.formatAngkaId(semKustom[idx])"
                                       @input="semKustom[idx] = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(semKustom[idx])"
                                       placeholder="500.000"
                                       class="w-full pl-8 pr-2.5 py-2 min-h-[40px] rounded-xl border border-slate-300 bg-white font-mono text-xs font-bold">
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Pratinjau Pembagian 6 Bulan --}}
                <div class="pt-3 border-t border-slate-200 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-700">Pratinjau 6 Pos Bulanan Per Murid</span>
                        <span class="font-mono font-black text-navy-900" x-text="'Total: ' + formatRp(totalEstimasiSemester)"></span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5">
                        <template x-for="(nmBulan, idx) in labelBulanSemester" :key="idx">
                            <div class="px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 flex items-center justify-between text-[11px]">
                                <span class="font-semibold text-slate-700" x-text="nmBulan"></span>
                                <span class="font-mono font-bold text-slate-900" x-text="formatRp(rincianNominalSemester[idx])"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 mb-1">Judul Awalan Pos</label>
                    <input type="text" name="judul_prefix" value="Tagihan Bulanan"
                           class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 mb-1">Catatan (Opsional)</label>
                    <input type="text" name="catatan" placeholder="Catatan tagihan semester..."
                           class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                <x-komponen.ui.tombol varian="secondary" ukuran="md" onclick="document.getElementById('modal-terbitkan-semester').close()" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="check" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Terbitkan Tagihan Semester
                </x-komponen.ui.tombol>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

    {{-- =======================================================================
         MODAL 2: KONFIRMASI NOMINAL & BUKTI TRANSFER ORANG TUA (IMAGE + PDF + FIFO)
         ======================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-verifikasi-cicilan"
        judul="Verifikasi Nominal & Bukti Pembayaran"
        subjudul="Periksa bukti transfer, konfirmasi nominal riil, dan tinjau alokasi FIFO otomatis"
        ikon="check-circle"
        warnaIkon="emerald"
        lebar="2xl"
    >
        <div class="p-5 sm:p-6 space-y-4">
            {{-- Ringkasan Bukti Pengajuan --}}
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                <div>
                    <span class="text-slate-500 block text-[10px] uppercase font-bold">Murid &amp; Pengirim</span>
                    <div class="font-black text-slate-900" x-text="verifItem?.nama_murid || '-'"></div>
                    <div class="text-slate-600" x-text="(verifItem?.nama_wali || '-') + ' | ' + (verifItem?.bank_pengirim || '-')"></div>
                </div>
                <div class="sm:text-right">
                    <span class="text-slate-500 block text-[10px] uppercase font-bold">Transaksi &amp; Rekening Tujuan</span>
                    <div class="font-mono font-bold text-slate-900" x-text="'#' + (verifItem?.nomor_transaksi || '-')"></div>
                    <div class="text-slate-600" x-text="(verifItem?.tanggal_bayar || '-') + ' | ' + (verifItem?.rek_tujuan || '-')"></div>
                </div>
                <div class="sm:col-span-2 pt-2 border-t border-slate-200 flex items-center justify-between">
                    <span class="font-semibold text-slate-600">Nominal Diajukan Orang Tua</span>
                    <span class="font-mono font-black text-base text-navy-900" x-text="formatRp(verifItem?.nominal_bayar || 0)"></span>
                </div>
                <template x-if="verifItem?.catatan_pembayar">
                    <div class="sm:col-span-2 text-[11px] text-slate-700 bg-white p-2.5 rounded-xl border border-slate-200">
                        <strong>Catatan Orang Tua:</strong> <span x-text="verifItem.catatan_pembayar"></span>
                    </div>
                </template>
            </div>

            {{-- Pratinjau Bukti Transfer (Mendukung Gambar & PDF) --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-100 p-3 space-y-2">
                <div class="flex items-center justify-between gap-2 text-xs">
                    <span class="font-bold text-slate-700">Lampiran Bukti Transfer</span>
                    <a :href="verifItem?.bukti_url || '#'" target="_blank" class="text-navy-800 hover:underline font-bold">
                        Buka Ukuran Penuh
                    </a>
                </div>
                <template x-if="verifItem?.bukti_url && !verifItem?.is_pdf">
                    <img :src="verifItem.bukti_url" alt="Bukti Transfer" class="w-full max-h-72 object-contain rounded-xl bg-white border border-slate-200">
                </template>
                <template x-if="verifItem?.bukti_url && verifItem?.is_pdf">
                    <iframe :src="verifItem.bukti_url" class="w-full h-72 rounded-xl bg-white border border-slate-200"></iframe>
                </template>
            </div>

            {{-- Form Setujui (Dengan Koreksi Nominal + Live FIFO Preview) --}}
            <form x-show="!verifModeTolak" :action="verifItem?.url_konfirmasi || '#'" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Nominal Dikonfirmasi Sah (Rp) *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-emerald-700">Rp</span>
                            <input type="hidden" name="nominal_dikonfirmasi" :value="verifNominalSah">
                            <input type="text" inputmode="numeric" autocomplete="off" required
                                   :value="window.formatAngkaId(verifNominalSah)"
                                   @input="verifNominalSah = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(verifNominalSah)"
                                   placeholder="500.000"
                                   class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-emerald-400 bg-emerald-50/30 font-mono text-sm font-black text-slate-900">
                        </div>
                        <p class="text-[10px] text-slate-500 mt-1">
                            Sisa tagihan terbuka saat ini: <span class="font-mono font-bold text-slate-800" x-text="formatRp(verifItem?.batas_maksimal || 0)"></span>.
                            Jika berlebih, Anda dapat memilih alokasi ke bulan/semester berikutnya (maks. +1 semester) atau catat sebagai Pengembalian Dana (Refund).
                        </p>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Catatan Admin (Opsional)</label>
                        <input type="text" name="catatan_admin" x-model="verifCatatan" placeholder="Contoh: Mutasi masuk sesuai bukti..."
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
                    </div>
                </div>

                {{-- MITIGASI LAPIS 1 & 3: Panel Penanganan Kelebihan Dana (tampil bila nominal > sisa terbuka) --}}
                <div x-show="verifAdaKelebihan" class="p-4 rounded-2xl bg-amber-50/90 border border-amber-300 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs font-black text-amber-950">
                            Terdeteksi Kelebihan Pembayaran Sebesar <span class="font-mono text-rose-700" x-text="formatRp(verifKelebihanNominal)"></span>
                        </div>
                        <template x-if="verifIsKelasAkhir">
                            <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-900 border border-rose-300 text-[10px] font-black">
                                Perhatian: Murid Tingkat Akhir (<span x-text="verifItem?.proyeksi_berikutnya?.tingkat_kelas || 'Akhir'"></span>)
                            </span>
                        </template>
                    </div>

                    <template x-if="verifIsKelasAkhir">
                        <div class="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-[11px] text-rose-900">
                            Murid tercatat pada tingkat kelas akhir (Paket A Kelas 6 / Paket B Kelas 9 / Paket C Kelas 12) atau mendekati kelulusan. Direkomendasikan memilih <strong>Kembalikan Kelebihan Dana (Refund)</strong> agar tidak menerbitkan tagihan semester baru yang tidak diperlukan.
                        </div>
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <label class="flex items-start gap-2.5 p-3 rounded-xl border cursor-pointer transition-colors"
                               :class="verifModeKelebihan === 'perpanjang_periode' ? 'bg-white border-indigo-500 ring-1 ring-indigo-500' : 'bg-white/60 border-amber-200 hover:bg-white'">
                            <input type="radio" name="mode_kelebihan" value="perpanjang_periode" x-model="verifModeKelebihan" class="mt-0.5 text-indigo-600 focus:ring-indigo-500">
                            <div class="text-xs">
                                <div class="font-black text-slate-900">Potong Bulan/Semester Berikutnya</div>
                                <p class="text-[11px] text-slate-600 mt-0.5">
                                    Otomatis terbitkan maksimal <strong>+1 semester (+6 bulan)</strong> ke depan (maks. <span class="font-mono font-bold" x-text="formatRp(verifMaksPerpanjangan)"></span>).
                                </p>
                            </div>
                        </label>
                        <label class="flex items-start gap-2.5 p-3 rounded-xl border cursor-pointer transition-colors"
                               :class="verifModeKelebihan === 'refund' ? 'bg-white border-rose-500 ring-1 ring-rose-500' : 'bg-white/60 border-amber-200 hover:bg-white'">
                            <input type="radio" name="mode_kelebihan" value="refund" x-model="verifModeKelebihan" class="mt-0.5 text-rose-600 focus:ring-rose-500">
                            <div class="text-xs">
                                <div class="font-black text-slate-900">Kembalikan Kelebihan Dana (Refund)</div>
                                <p class="text-[11px] text-slate-600 mt-0.5">
                                    Lunasi pas sisa tagihan aktif tanpa membuat semester baru. Selisih <span class="font-mono font-bold text-rose-700" x-text="formatRp(verifKelebihanNominal)"></span> masuk daftar Refund.
                                </p>
                            </div>
                        </label>
                    </div>

                    <template x-if="verifModeKelebihan === 'perpanjang_periode' && verifMelebihiBatasSemester">
                        <div class="p-3 rounded-xl bg-rose-100 border border-rose-300 text-xs text-rose-950 font-semibold">
                            Kelebihan (<span class="font-mono font-black" x-text="formatRp(verifKelebihanNominal)"></span>) melampaui batas pengaman maksimal +1 semester (<span class="font-mono font-black" x-text="formatRp(verifMaksPerpanjangan)"></span>). Periksa kemungkinan salah ketik angka nol, atau alihkan ke mode <strong>Kembalikan Kelebihan Dana (Refund)</strong>.
                        </div>
                    </template>

                    <div x-show="verifModeKelebihan === 'refund'" class="pt-1">
                        <label class="block text-[10px] font-bold uppercase text-rose-900 mb-1">Catatan Rencana Pengembalian Dana / Rekening Orang Tua (Opsional)</label>
                        <input type="text" name="catatan_refund" x-model="verifCatatanRefund" placeholder="Contoh: Akan ditransfer kembali ke BCA a.n. wali murid..."
                               class="w-full px-3.5 py-2 min-h-[42px] rounded-xl border border-rose-300 bg-white text-xs text-slate-900">
                    </div>
                </div>

                {{-- Preview Alokasi FIFO Otomatis --}}
                <div x-show="simulasiVerifFifo.length > 0" class="p-4 rounded-2xl bg-sky-50 border border-sky-200 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-black text-sky-950">Rencana Alokasi Otomatis Per Bulan (FIFO)</span>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="px-2 py-0.5 rounded-full bg-sky-100 text-sky-900 text-[10px] font-bold" x-text="simulasiVerifFifo.length + ' bulan terdampak'"></span>
                            <template x-if="verifModeKelebihan === 'perpanjang_periode' && jumlahBulanOtomatisVerif > 0">
                                <span class="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-900 text-[10px] font-bold" x-text="'+' + jumlahBulanOtomatisVerif + ' bulan baru otomatis'"></span>
                            </template>
                            <template x-if="verifAdaKelebihan && verifModeKelebihan === 'refund'">
                                <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-900 text-[10px] font-bold" x-text="'Refund ' + formatRp(verifKelebihanNominal)"></span>
                            </template>
                        </div>
                    </div>
                    <div class="space-y-1.5 max-h-60 overflow-y-auto scrollbar-hidden">
                        <template x-for="(al, i) in simulasiVerifFifo" :key="al.id">
                            <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl border text-xs"
                                 :class="al.otomatis ? 'bg-indigo-50/70 border-indigo-200' : 'bg-white border-sky-100'">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="font-bold text-slate-900" x-text="(i + 1) + '. ' + al.periode"></span>
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold"
                                          :class="al.lunas ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                                          x-text="al.lunas ? 'Lunas' : ('Sisa ' + formatRp(al.sisaAkhir))"></span>
                                    <template x-if="al.otomatis">
                                        <span class="px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-800 text-[10px] font-bold">Otomatis Ditambahkan</span>
                                    </template>
                                </div>
                                <span class="font-mono font-black text-emerald-700 shrink-0" x-text="formatRp(al.potong)"></span>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- MITIGASI LAPIS 2: Konfirmasi Ganda Anti-Typo (wajib dicentang saat berisiko tinggi) --}}
                <div x-show="verifButuhKonfirmasiGanda" class="p-3.5 rounded-2xl bg-rose-50 border border-rose-300 space-y-2">
                    <div class="text-xs font-black text-rose-950">Konfirmasi Ganda Anti-Kesalahan Nominal (Wajib Dicentang)</div>
                    <p class="text-[11px] text-rose-900 leading-relaxed">
                        <template x-if="verifLompatanEkstrem">
                            <span>Nominal yang Anda masukkan (<strong class="font-mono" x-text="formatRp(verifNominalSah)"></strong>) melonjak 2x lipat atau lebih dibandingkan pengajuan awal orang tua (<strong class="font-mono" x-text="formatRp(verifItem?.nominal_bayar || 0)"></strong>). </span>
                        </template>
                        <template x-if="verifAdaKelebihan">
                            <span>Transaksi ini memproses kelebihan sebesar <strong class="font-mono" x-text="formatRp(verifKelebihanNominal)"></strong> dengan mode <strong x-text="verifModeKelebihan === 'refund' ? 'Pengembalian Dana (Refund)' : 'Penerbitan Otomatis Bulan/Semester Berikutnya'"></strong>.</span>
                        </template>
                    </p>
                    <label class="flex items-start gap-2.5 cursor-pointer pt-1">
                        <input type="checkbox" name="konfirmasi_kelebihan" value="1" x-model="verifKonfirmasiGanda" class="mt-0.5 rounded border-rose-400 text-rose-600 focus:ring-rose-500">
                        <span class="text-xs font-bold text-rose-950">
                            Saya sudah memeriksa mutasi rekening bank dan memastikan nominal <span class="font-mono underline" x-text="formatRp(verifNominalSah)"></span> beserta tindakan kelebihannya sudah benar.
                        </span>
                    </label>
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-2.5">
                    <x-komponen.ui.tombol varian="danger" ukuran="md" ikon="x" @click="verifModeTolak = true" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Tolak Bukti Ini
                    </x-komponen.ui.tombol>
                    <div class="flex flex-col-reverse sm:flex-row gap-2.5 w-full sm:w-auto">
                        <x-komponen.ui.tombol varian="secondary" ukuran="md" @click="tutupVerifikasi()" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                            Batal
                        </x-komponen.ui.tombol>
                        <button type="submit" :disabled="!verifBisaDisetujui"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[44px] w-full sm:w-auto rounded-xl text-xs font-bold text-white transition-all cursor-pointer disabled:opacity-45 disabled:cursor-not-allowed"
                                :class="verifAdaKelebihan && verifModeKelebihan === 'refund' ? 'bg-rose-600 hover:bg-rose-700' : 'bg-emerald-600 hover:bg-emerald-700'">
                            <x-komponen.ikon nama="check" kelas="w-4 h-4 shrink-0" />
                            <span x-text="verifAdaKelebihan && verifModeKelebihan === 'refund' ? 'Setujui & Catat Refund' : 'Setujui & Alokasikan'"></span>
                        </button>
                    </div>
                </div>
            </form>

            {{-- Form Tolak Inline di dalam Modal --}}
            <form x-show="verifModeTolak" :action="verifItem?.url_tolak || '#'" method="POST" class="space-y-4 p-4 rounded-2xl bg-rose-50 border border-rose-200">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold uppercase text-rose-900 mb-1">Alasan Penolakan Bukti Transfer *</label>
                    <textarea name="alasan_penolakan" x-model="verifAlasanTolak" rows="3" required
                              placeholder="Contoh: Foto struk buram / nominal transfer tidak ditemukan pada mutasi rekening bank..."
                              class="w-full px-3.5 py-2.5 rounded-xl border border-rose-300 bg-white text-xs text-slate-900"></textarea>
                </div>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                    <x-komponen.ui.tombol varian="secondary" ukuran="md" @click="verifModeTolak = false" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Kembali ke Verifikasi
                    </x-komponen.ui.tombol>
                    <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="md" ikon="x" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Konfirmasi Tolak Bukti
                    </x-komponen.ui.tombol>
                </div>
            </form>
        </div>
    </x-komponen.ui.modal-operasional>

    {{-- =======================================================================
         MODAL 2B: SELESAIKAN PENGEMBALIAN KELEBIHAN DANA (REFUND)
         ======================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-selesaikan-refund"
        judul="Selesaikan Pengembalian Dana (Refund)"
        subjudul="Catat pengembalian kelebihan transfer ke orang tua dan bukukan Kas Keluar BKU secara otomatis"
        ikon="wallet"
        warnaIkon="rose"
        lebar="md"
    >
        <form :action="refundItem?.url_selesai || '#'" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 space-y-1.5 text-xs">
                <div class="flex justify-between gap-2">
                    <span class="text-rose-800">Transaksi / Murid</span>
                    <strong class="text-rose-950" x-text="'#' + (refundItem?.nomor_transaksi || '-') + ' | ' + (refundItem?.nama_murid || '-')"></strong>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-rose-800">Orang Tua / Wali</span>
                    <strong class="text-rose-950" x-text="refundItem?.nama_wali || '-'"></strong>
                </div>
                <div class="flex justify-between gap-2 pt-1.5 border-t border-rose-200">
                    <span class="font-bold text-rose-900">Nominal Kelebihan Dikembalikan</span>
                    <strong class="font-mono text-sm font-black text-rose-700" x-text="formatRp(refundItem?.nominal_refund || 0)"></strong>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Tanggal Pengembalian *</label>
                <input type="date" name="tanggal_refund" x-model="refundTanggal" max="{{ date('Y-m-d') }}" required
                       class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs font-semibold">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Catatan / Bukti Transfer Pengembalian *</label>
                <textarea name="catatan_refund" x-model="refundCatatan" rows="3" required
                          placeholder="Contoh: Ditransfer kembali via BNI ke rekening BCA 123456789 a.n. Wali Murid (No. Ref 88219)"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                <x-komponen.ui.tombol varian="secondary" ukuran="md" @click="tutupModalRefund()" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="md" ikon="check" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Konfirmasi Refund &amp; Catat Kas Keluar
                </x-komponen.ui.tombol>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

    {{-- =======================================================================
         MODAL 3: BERIKAN DISPENSASI MURID TERTANGGUHKAN
         ======================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-dispensasi-murid"
        judul="Berikan Dispensasi Akses Murid"
        subjudul="Membuka sementara akses portal belajar murid yang ditangguhkan"
        ikon="unlock"
        warnaIkon="amber"
        lebar="md"
    >
        <form :action="dispUrl" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf
            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-950">
                Murid: <strong x-text="dispMuridNama"></strong>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Dispensasi Berlaku Hingga *</label>
                <input type="date" name="dispensasi_hingga" value="{{ now()->addDays(14)->toDateString() }}" min="{{ date('Y-m-d') }}" required
                       class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs font-semibold">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Alasan Dispensasi *</label>
                <textarea name="dispensasi_catatan" rows="3" required placeholder="Tuliskan kesepakatan pelunasan dengan orang tua..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
            </div>
            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                <x-komponen.ui.tombol varian="secondary" ukuran="md" onclick="document.getElementById('modal-dispensasi-murid').close()" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="check" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Aktifkan Dispensasi
                </x-komponen.ui.tombol>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

    {{-- =======================================================================
         MODAL 4: TAGIHAN PERSONAL TUNGGAL (100% dropdown-searchable)
         ======================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-tagihan-personal"
        judul="Buat Tagihan Personal Murid"
        subjudul="Untuk tagihan tambahan di luar paket semester bulanan"
        ikon="document"
        warnaIkon="sky"
        lebar="lg"
        :formAction="route('admin.keuangan.tagihan.store')"
        teksSubmit="Terbitkan Tagihan Personal"
        varianSubmit="primary"
    >
        <div class="p-5 sm:p-6 space-y-4">
            <x-komponen.ui.dropdown-searchable
                name="murid_id"
                label="Pilih Murid"
                :opsi="$opsiMuridModal"
                placeholder="Cari murid..."
                ukuran="md"
                :required="true"
            />
            <x-komponen.ui.dropdown-searchable
                name="entitas_tujuan_id"
                label="Rekening Tujuan"
                :opsi="$opsiEntitasModal"
                :value="$entitasDefaultId"
                ukuran="md"
                :required="true"
            />
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Judul Tagihan *</label>
                <input type="text" name="judul_tagihan" required placeholder="Contoh: Biaya Ujian Kesetaraan / Modul Cetak"
                       class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Nominal (Rp) *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-slate-500">Rp</span>
                        <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal_tagihan" placeholder="500.000" required
                               class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-black">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Tanggal Terbit *</label>
                    <input type="date" name="tanggal_tagihan" value="{{ date('Y-m-d') }}" required
                           class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Jatuh Tempo *</label>
                    <input type="date" name="tanggal_jatuh_tempo" value="{{ now()->addDays(14)->toDateString() }}" required
                           class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
                </div>
            </div>
        </div>
    </x-komponen.ui.modal-operasional>

    {{-- =======================================================================
         MODAL 5: KELOLA REKENING ENTITAS TUJUAN BANK
         ======================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-kelola-entitas"
        judul="Kelola Rekening Entitas Tujuan"
        subjudul="Atur rekening bank sekolah (masuk kas BKU) maupun rekening yayasan"
        ikon="building"
        warnaIkon="slate"
        lebar="2xl"
    >
        <div class="p-5 sm:p-6 space-y-5">
            <div class="space-y-2">
                @foreach($semuaEntitas as $ent)
                    @php
                        $entPayload = [
                            'id' => $ent->id,
                            'nama_entitas' => $ent->nama_entitas,
                            'nama_bank' => $ent->nama_bank,
                            'nomor_rekening' => $ent->nomor_rekening,
                            'atas_nama' => $ent->atas_nama,
                            'masuk_kas_sekolah' => (bool) $ent->masuk_kas_sekolah,
                            'is_aktif' => (bool) $ent->is_aktif,
                            'urutan' => $ent->urutan,
                            'url_update' => route('admin.keuangan.tagihan.entitas.update', $ent->id),
                        ];
                    @endphp
                    <div class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                        <div>
                            <div class="font-bold text-slate-900">
                                {{ $ent->nama_entitas }} ({{ $ent->nama_bank }})
                                @if(! $ent->is_aktif)
                                    <span class="ml-1 px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[10px]">Nonaktif</span>
                                @endif
                            </div>
                            <div class="font-mono text-slate-600">{{ $ent->nomor_rekening }} a.n. {{ $ent->atas_nama }}</div>
                            <div class="text-[10px] {{ $ent->masuk_kas_sekolah ? 'text-emerald-700 font-bold' : 'text-sky-700 font-bold' }}">
                                {{ $ent->masuk_kas_sekolah ? 'Otomatis Masuk Kas Sekolah (BKU & Jurnal)' : 'Arsip Pembayaran Yayasan (Non-Kas BKU)' }}
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <x-komponen.ui.tombol varian="secondary" ukuran="xs" ikon="edit" data-payload="{{ json_encode($entPayload) }}" @click="editEntitas(JSON.parse($el.dataset.payload))">
                                Ubah
                            </x-komponen.ui.tombol>
                            <form action="{{ route('admin.keuangan.tagihan.entitas.destroy', $ent->id) }}" method="POST" onsubmit="return confirm('Hapus atau nonaktifkan rekening ini?')">
                                @csrf
                                @method('DELETE')
                                <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="xs" ikon="trash" hanyaIkon title="Hapus Rekening" />
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <form :action="entitasUrl" method="POST" class="p-4 rounded-2xl border border-slate-200 bg-white space-y-3.5">
                @csrf
                <template x-if="entitasEditId">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-black uppercase text-slate-800" x-text="entitasEditId ? 'Ubah Rekening Terpilih' : 'Tambah Rekening Baru'"></h4>
                    <button type="button" x-show="entitasEditId" @click="resetFormEntitas()" class="text-[11px] font-bold text-rose-600 hover:underline cursor-pointer">Batal Ubah</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-700 mb-1">Nama Entitas *</label>
                        <input type="text" name="nama_entitas" x-model="entitasNama" required placeholder="Contoh: Rekening Operasional PKBM"
                               class="w-full px-3 py-2 min-h-[40px] rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-700 mb-1">Nama Bank *</label>
                        <input type="text" name="nama_bank" x-model="entitasBank" required placeholder="Contoh: Bank BNI"
                               class="w-full px-3 py-2 min-h-[40px] rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-700 mb-1">Nomor Rekening *</label>
                        <input type="text" name="nomor_rekening" x-model="entitasNorek" required
                               class="w-full px-3 py-2 min-h-[40px] rounded-xl border border-slate-300 font-mono text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-700 mb-1">Atas Nama *</label>
                        <input type="text" name="atas_nama" x-model="entitasAtasNama" required
                               class="w-full px-3 py-2 min-h-[40px] rounded-xl border border-slate-300 text-xs">
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-4 text-xs">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="masuk_kas_sekolah" value="1" x-model="entitasMasukKas" class="rounded border-slate-300">
                        <span class="font-semibold text-slate-700">Otomatis Masuk Kas BKU Sekolah</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_aktif" value="1" x-model="entitasAktif" class="rounded border-slate-300">
                        <span class="font-semibold text-slate-700">Aktif Ditampilkan</span>
                    </label>
                </div>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2">
                    <x-komponen.ui.tombol varian="secondary" ukuran="sm" onclick="document.getElementById('modal-kelola-entitas').close()" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Tutup
                    </x-komponen.ui.tombol>
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Simpan Rekening
                    </x-komponen.ui.tombol>
                </div>
            </form>
        </div>
    </x-komponen.ui.modal-operasional>

</div>
@endsection

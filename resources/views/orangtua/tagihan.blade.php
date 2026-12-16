@extends('layouts.admin')

@section('judul_halaman', 'Tagihan & Administrasi Pembayaran')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-muted-600">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Tagihan &amp; Pembayaran</span>
    </nav>
@endsection

@section('konten')
@php
    $opsiBankPengirim = [
        'Bank BNI' => 'Bank BNI',
        'Bank Mandiri' => 'Bank Mandiri',
        'Bank BCA' => 'Bank BCA',
        'Bank BRI' => 'Bank BRI',
        'Bank BSI' => 'Bank BSI',
        'Bank BJB' => 'Bank BJB',
        'Bank CIMB Niaga' => 'Bank CIMB Niaga',
        'Bank Permata' => 'Bank Permata',
        'Bank Muamalat' => 'Bank Muamalat',
        'Dompet Digital (QRIS / GoPay / OVO / DANA / ShopeePay)' => 'Dompet Digital (QRIS / GoPay / OVO / DANA)',
        'Transfer Bank Lainnya' => 'Transfer Bank Lainnya',
    ];
@endphp

<div x-data="{
    tagihanDipilih: null,
    nominalPilihan: 'bulan_ini',
    nominalBayar: 0,
    nominalTagihanIni: 0,
    sisaMaksimal: 0,
    kandidatFifo: [],
    bukaModalBayar(payload) {
        this.tagihanDipilih = payload;
        this.nominalTagihanIni = Math.round(Number(payload.saran_bayar || payload.sisa_pos || 0));
        this.sisaMaksimal = Math.round(Number(payload.batas_maksimal || payload.sisa_pos || 0));
        this.kandidatFifo = Array.isArray(payload.kandidat_fifo) ? payload.kandidat_fifo : [];
        if (this.nominalTagihanIni > this.sisaMaksimal) {
            this.nominalTagihanIni = this.sisaMaksimal;
        }
        this.nominalBayar = this.nominalTagihanIni > 0 ? this.nominalTagihanIni : this.sisaMaksimal;
        this.nominalPilihan = this.nominalBayar === this.sisaMaksimal ? 'lunas_semester' : 'bulan_ini';

        const dlg = document.getElementById('modal-konfirmasi-bayar');
        if (dlg && typeof dlg.showModal === 'function') {
            dlg.showModal();
        }
    },
    tutupModalBayar() {
        this.tagihanDipilih = null;
        const dlg = document.getElementById('modal-konfirmasi-bayar');
        if (dlg && typeof dlg.close === 'function') {
            dlg.close();
        }
    },
    pilihPreset(mode) {
        this.nominalPilihan = mode;
        if (mode === 'bulan_ini') {
            this.nominalBayar = this.nominalTagihanIni;
        } else if (mode === 'lunas_semester') {
            this.nominalBayar = this.sisaMaksimal;
        }
    },
    get simulasiFifo() {
        let sisa = Number(this.nominalBayar || 0);
        if (sisa <= 0 || !this.kandidatFifo.length) return [];
        const hasil = [];
        for (const pos of this.kandidatFifo) {
            if (sisa <= 0) break;
            const butuh = Number(pos.sisa || 0);
            if (butuh <= 0) continue;
            const potong = Math.min(sisa, butuh);
            const sisaAkhir = Math.max(0, butuh - potong);
            hasil.push({
                id: pos.id,
                periode: pos.periode,
                judul: pos.judul,
                potong: potong,
                sisaAkhir: sisaAkhir,
                lunas: sisaAkhir <= 0
            });
            sisa = Math.max(0, sisa - potong);
        }
        return hasil;
    },
    formatRupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    },
    salinRekening(nomor, bank) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(nomor);
        }
        if (window.notifikasi && typeof window.notifikasi.sukses === 'function') {
            window.notifikasi.sukses('Nomor rekening ' + bank + ' (' + nomor + ') berhasil disalin.', 'Rekening Disalin');
        }
    }
}" class="space-y-6">

    {{-- Header Sambutan & Aksi Rekap Keluarga --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-ink-900 tracking-tight flex items-center gap-2.5">
                <span class="p-2 rounded-xl bg-navy-50 text-navy-800 border border-navy-100">
                    <x-komponen.ikon nama="wallet" kelas="w-6 h-6" />
                </span>
                <span>Tagihan Semester &amp; Pembayaran Keluarga</span>
            </h1>
            <p class="text-sm text-muted-600 mt-1">
                Tagihan semester dibagi per bulan. Tunggakan bulan lalu terakumulasi otomatis, dan kelebihan bayar otomatis memotong tagihan bulan berikutnya.
            </p>
        </div>
        @if($daftarAnak->isNotEmpty())
            <div class="w-full sm:w-auto">
                <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.rekap_keluarga') }}" target="_blank" varian="secondary" ukuran="md" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Cetak Rekap Keluarga (A4)
                </x-komponen.ui.tombol>
            </div>
        @endif
    </div>

    {{-- Banner Peringatan Penangguhan Akun Murid (Tunggakan 1 Semester) --}}
    @if($daftarAnakDitangguhkan->isNotEmpty())
        <div class="p-5 rounded-3xl bg-rose-600 text-white shadow-sm border border-rose-700 space-y-3">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-2xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                    <x-komponen.ikon nama="lock" kelas="w-5 h-5 text-white" />
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-base font-black">
                        Perhatian: {{ $daftarAnakDitangguhkan->count() }} Akun Murid Sedang Ditangguhkan (Tunggakan 1 Semester)
                    </h2>
                    <p class="text-xs text-rose-100 mt-0.5 leading-relaxed">
                        Akses portal belajar ananda berikut ditangguhkan sementara karena belum ada pembayaran pada periode 1 semester penuh. Segera lakukan transfer dan unggah bukti di bawah ini; akun belajar akan aktif kembali otomatis setelah diverifikasi Tata Usaha.
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2 border-t border-white/20">
                @foreach($daftarAnakDitangguhkan as $anakTangguh)
                    <div class="p-3 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <div class="font-bold truncate">{{ $anakTangguh->nama_lengkap }}</div>
                            <div class="text-[11px] text-rose-100">{{ $anakTangguh->alasan_penangguhan ?: 'Tunggakan 1 semester belum terbayar.' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Bento Grid Statistik 4 Kolom --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Sisa Kewajiban Aktif',
            'nilai'   => 'Rp ' . number_format($totalBelumDibayar, 0, ',', '.'),
            'subteks' => $totalBelumDibayar > 0 ? 'Total sisa seluruh semester aktif' : 'Seluruh tagihan keluarga lunas',
            'warna'   => $totalBelumDibayar > 0 ? 'amber' : 'emerald',
            'icon'    => 'wallet',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Tunggakan Jatuh Tempo',
            'nilai'   => 'Rp ' . number_format($totalTunggakanBerjalan, 0, ',', '.'),
            'subteks' => $totalTunggakanBerjalan > 0 ? 'Terakumulasi ke bulan berjalan' : 'Tidak ada tunggakan lewat tempo',
            'warna'   => $totalTunggakanBerjalan > 0 ? 'rose' : 'emerald',
            'icon'    => 'alert',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Telah Terbayar',
            'nilai'   => 'Rp ' . number_format($totalTerbayarKeluarga, 0, ',', '.'),
            'subteks' => "Disetujui sah ({$totalLunas} pos bulan lunas)",
            'warna'   => 'emerald',
            'icon'    => 'check-circle',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Menunggu Verifikasi TU',
            'nilai'   => number_format($totalMenungguVerifikasi, 0, ',', '.') . ' Bukti',
            'subteks' => ($totalDitolak ?? 0) > 0 ? "{$totalDitolak} bukti ditolak, unggah ulang" : 'Diproses oleh staf Tata Usaha',
            'warna'   => ($totalDitolak ?? 0) > 0 ? 'rose' : ($totalMenungguVerifikasi > 0 ? 'indigo' : 'slate'),
            'icon'    => 'clock',
        ])
    </div>

    {{-- Informasi Rekening Resmi Lembaga --}}
    @if($rekeningResmi->isNotEmpty())
        <div class="bg-gradient-to-br from-navy-950 via-navy-900 to-slate-900 text-white rounded-3xl p-5 sm:p-6 shadow-md border border-navy-800">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-1.5 max-w-xl">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-400 bg-amber-400/10 px-2.5 py-1 rounded-full border border-amber-400/20">
                        Rekening Resmi Pembayaran
                    </span>
                    <h3 class="text-lg font-bold text-white">Tujuan Transfer Pembayaran Pendidikan</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Pastikan transfer dikirim ke rekening sesuai pos tagihan ananda. Apabila nominal transfer melebihi tagihan bulan ini, kelebihannya otomatis memotong tagihan bulan berikutnya setelah dikonfirmasi Tata Usaha.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 flex-1">
                    @foreach($rekeningResmi as $rek)
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-amber-400">{{ $rek->nama_bank }}</span>
                                <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $rek->masuk_kas_sekolah ? 'bg-emerald-500/20 text-emerald-300' : 'bg-sky-500/20 text-sky-200' }}">
                                    {{ $rek->masuk_kas_sekolah ? 'Kas Sekolah' : 'Yayasan' }}
                                </span>
                            </div>
                            <div class="font-mono text-base sm:text-lg font-black text-white tracking-wider flex items-center justify-between gap-2">
                                <span class="truncate">{{ $rek->nomor_rekening }}</span>
                                <button
                                    type="button"
                                    @click="salinRekening('{{ $rek->nomor_rekening }}', '{{ $rek->nama_bank }}')"
                                    class="px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-[11px] font-sans font-bold text-white transition-colors shrink-0 min-h-[36px] cursor-pointer"
                                >
                                    Salin
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-300">a.n. <strong class="text-white">{{ $rek->atas_nama }}</strong></p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Filter Anak & Status --}}
    @if($daftarAnak->count() > 1)
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('orangtua.tagihan.index', array_filter(['status' => $status !== 'semua' ? $status : null])) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-bold min-h-[40px] inline-flex items-center transition-colors {{ ! $anakDipilihId ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                Semua Anak ({{ $daftarAnak->count() }})
            </a>
            @foreach($daftarAnak as $anak)
                <a href="{{ route('orangtua.tagihan.index', array_filter(['anak_id' => $anak->id, 'status' => $status !== 'semua' ? $status : null])) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold min-h-[40px] inline-flex items-center gap-1.5 transition-colors {{ $anakDipilihId === $anak->id ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                    <span>{{ $anak->nama_lengkap }}</span>
                    @if($anak->sedangDitangguhkanTagihan())
                        <span class="px-1.5 py-0.5 rounded-md bg-rose-500 text-white text-[9px] font-black">Ditangguhkan</span>
                    @endif
                </a>
            @endforeach
        </div>
    @endif

    {{-- =======================================================================
         BAGIAN UTAMA: RINCIAN TAGIHAN SEMESTER PER BULAN (CARRY-OVER & FIFO)
         ======================================================================= --}}
    @if($paketSemesterAnak->isNotEmpty())
        <div class="space-y-5">
            @foreach($paketSemesterAnak as $sem)
                @php
                    $pkt = $sem['paket'];
                    $anakPkt = $pkt->murid;
                    $entPkt = $pkt->entitasTujuan;
                    $pemicu = $sem['tagihan_pemicu'];
                    $saranBayarPaket = $sem['total_harus_bayar_saat_ini'] > 0
                        ? $sem['total_harus_bayar_saat_ini']
                        : ($pemicu ? \App\Services\Keuangan\LayananRingkasanTagihanKeluarga::hitungSisaEfektif($pemicu) : 0);
                @endphp
                <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden">
                    {{-- Header Paket Semester --}}
                    <div class="p-5 sm:p-6 bg-slate-50 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-navy-100 text-navy-900">
                                    {{ $pkt->label_semester }}
                                </span>
                                <span class="font-mono text-[11px] font-bold text-slate-500">#{{ $pkt->nomor_surat }}</span>
                                @if($anakPkt?->sedangDitangguhkanTagihan())
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                        Akun Murid Ditangguhkan
                                    </span>
                                @elseif($sem['sisa_semester'] <= 0)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Semester Lunas
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-base sm:text-lg font-black text-ink-900">
                                {{ $anakPkt?->nama_lengkap ?? 'Murid' }}
                                <span class="text-xs font-medium text-muted-600">({{ $anakPkt?->program_pendidikan }} - Kelas {{ $anakPkt?->tingkat_kelas ?? '-' }})</span>
                            </h2>
                            <p class="text-xs text-muted-600">
                                Rekening Tujuan: <strong class="text-ink-900">{{ $entPkt ? "{$entPkt->nama_bank} {$entPkt->nomor_rekening} (a.n. {$entPkt->atas_nama})" : 'Rekening Resmi PKBM' }}</strong>
                                | Terbayar {{ $sem['bulan_lunas'] }}/{{ $sem['total_bulan_aktif'] }} bulan ({{ number_format($sem['persen_lunas'], 0) }}%)
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto shrink-0">
                            @if($pemicu && $sem['batas_maksimal'] > 0)
                                @php
                                    $payloadBayarPaket = [
                                        'id' => $pemicu->id,
                                        'nomor_tagihan' => $pemicu->nomor_tagihan,
                                        'judul_tagihan' => $pkt->label_semester . ' - ' . $pemicu->judul_tagihan,
                                        'nama_murid' => $anakPkt?->nama_lengkap ?? 'Murid',
                                        'entitas_label' => $entPkt ? ($entPkt->nama_bank . ' ' . $entPkt->nomor_rekening . ' a.n. ' . $entPkt->atas_nama) : 'Rekening Resmi PKBM',
                                        'sisa_pos' => \App\Services\Keuangan\LayananRingkasanTagihanKeluarga::hitungSisaEfektif($pemicu),
                                        'saran_bayar' => $saranBayarPaket,
                                        'batas_maksimal' => $sem['batas_maksimal'],
                                        'kandidat_fifo' => $sem['kandidat_fifo'],
                                        'url_bayar' => route('orangtua.tagihan.bayar', $pemicu->id),
                                    ];
                                @endphp
                                <x-komponen.ui.tombol
                                    varian="emerald"
                                    ukuran="md"
                                    ikon="upload"
                                    kelas="w-full sm:w-auto justify-center min-h-[44px]"
                                    data-payload="{{ json_encode($payloadBayarPaket) }}"
                                    @click="bukaModalBayar(JSON.parse($el.dataset.payload))"
                                >
                                    Bayar Tagihan Semester
                                </x-komponen.ui.tombol>
                            @elseif($pemicu && $sem['sisa_semester'] > 0)
                                <span class="px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold text-center">
                                    Menunggu Verifikasi TU
                                </span>
                            @endif
                            <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kartu_spp', $pkt->id) }}" target="_blank" varian="secondary" ukuran="md" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                                Cetak Kartu Semester
                            </x-komponen.ui.tombol>
                        </div>
                    </div>

                    {{-- Ringkasan Angka 1 Semester --}}
                    <div class="px-5 sm:px-6 py-4 bg-white border-b border-slate-100 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-500 block">Total 1 Semester</span>
                            <span class="font-mono text-sm font-black text-slate-900">Rp {{ number_format($sem['total_semester'], 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-500 block">Telah Terbayar</span>
                            <span class="font-mono text-sm font-black text-emerald-700">Rp {{ number_format($sem['total_terbayar'], 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-500 block">Tunggakan Jatuh Tempo</span>
                            <span class="font-mono text-sm font-black {{ $sem['tunggakan_berjalan'] > 0 ? 'text-rose-600' : 'text-slate-700' }}">Rp {{ number_format($sem['tunggakan_berjalan'], 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-500 block">Sisa Kewajiban Semester</span>
                            <span class="font-mono text-sm font-black {{ $sem['sisa_semester'] > 0 ? 'text-amber-700' : 'text-emerald-700' }}">Rp {{ number_format($sem['sisa_semester'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- TAMPILAN DESKTOP: Tabel 6 Bulan Carry-Over & Potongan Kelebihan Bayar --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-slate-50/80 text-slate-600 uppercase text-[10px] font-bold border-b border-slate-200">
                                <tr>
                                    <th class="px-5 py-3">Bulan / Periode</th>
                                    <th class="px-4 py-3">Jatuh Tempo</th>
                                    <th class="px-4 py-3 text-right">Tagihan Pokok</th>
                                    <th class="px-4 py-3 text-right">Tunggakan Lalu</th>
                                    <th class="px-4 py-3 text-right">Total Tagihan</th>
                                    <th class="px-4 py-3 text-right">Terbayar / Potongan</th>
                                    <th class="px-4 py-3 text-right">Sisa Bulan Ini</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($sem['daftar_bulan'] as $bln)
                                    @php
                                        $pos = $bln['tagihan'];
                                        $badgeWarna = match($bln['status_visual']) {
                                            'lunas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'menunggak' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'menunggu_konfirmasi' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            'terpotong_muka' => 'bg-sky-50 text-sky-700 border-sky-200',
                                            'dicicil' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            'aktif_bulan_ini' => 'bg-amber-50 text-amber-900 border-amber-300',
                                            'tidak_aktif' => 'bg-slate-100 text-slate-400 border-slate-200',
                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50/70 transition-colors {{ $bln['is_bulan_berjalan'] ? 'bg-amber-50/25' : '' }}">
                                        <td class="px-5 py-3.5">
                                            <div class="font-bold text-slate-900">{{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}</div>
                                            <div class="text-[10px] text-slate-500">Bulan ke-{{ $bln['nomor_urut'] }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 font-mono text-[11px] {{ $bln['is_lewat_tempo'] ? 'text-rose-600 font-bold' : 'text-slate-600' }}">
                                            {{ $pos->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3.5 text-right font-mono font-semibold text-slate-800">
                                            Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3.5 text-right font-mono">
                                            @if($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0)
                                                <span class="text-rose-600 font-bold">+ Rp {{ number_format($bln['tunggakan_sebelumnya'], 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-slate-400">Rp 0</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 text-right font-mono font-bold text-slate-900">
                                            @if($bln['sisa_bulan_ini'] > 0)
                                                Rp {{ number_format($bln['total_harus_dibayar'], 0, ',', '.') }}
                                            @else
                                                <span class="text-emerald-700">Rp 0</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 text-right font-mono">
                                            <span class="{{ $bln['terbayar'] > 0 ? 'text-emerald-700 font-bold' : 'text-slate-400' }}">
                                                Rp {{ number_format($bln['terbayar'], 0, ',', '.') }}
                                            </span>
                                            @if($bln['terpotong_kelebihan_bayar'])
                                                <div class="text-[10px] font-sans font-bold text-sky-700">Terpotong Kelebihan</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 text-right font-mono font-bold {{ $bln['sisa_bulan_ini'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">
                                            Rp {{ number_format($bln['sisa_bulan_ini'], 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeWarna }}">
                                                {{ $bln['label_visual'] }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            @if($bln['aktif'] && $bln['sisa_bulan_ini'] > 0 && $sem['batas_maksimal'] > 0)
                                                @php
                                                    $payloadBayarBulan = [
                                                        'id' => $pos->id,
                                                        'nomor_tagihan' => $pos->nomor_tagihan,
                                                        'judul_tagihan' => $pos->judul_tagihan,
                                                        'nama_murid' => $anakPkt?->nama_lengkap ?? 'Murid',
                                                        'entitas_label' => $entPkt ? ($entPkt->nama_bank . ' ' . $entPkt->nomor_rekening . ' a.n. ' . $entPkt->atas_nama) : 'Rekening Resmi PKBM',
                                                        'sisa_pos' => $bln['sisa_bulan_ini'],
                                                        'saran_bayar' => $bln['total_harus_dibayar'],
                                                        'batas_maksimal' => $sem['batas_maksimal'],
                                                        'kandidat_fifo' => $sem['kandidat_fifo'],
                                                        'url_bayar' => route('orangtua.tagihan.bayar', $pos->id),
                                                    ];
                                                @endphp
                                                <x-komponen.ui.tombol
                                                    varian="primary"
                                                    ukuran="xs"
                                                    ikon="cash"
                                                    data-payload="{{ json_encode($payloadBayarBulan) }}"
                                                    @click="bukaModalBayar(JSON.parse($el.dataset.payload))"
                                                >
                                                    Bayar
                                                </x-komponen.ui.tombol>
                                            @elseif($bln['status_visual'] === 'lunas')
                                                <span class="text-[11px] font-bold text-emerald-700">Lunas</span>
                                            @elseif($bln['aktif'] && $bln['sisa_bulan_ini'] > 0)
                                                <span class="text-[11px] font-bold text-amber-700">Menunggu Cek TU</span>
                                            @else
                                                <span class="text-[11px] text-slate-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- TAMPILAN MOBILE (MANDATORY TABLE-TO-CARD): Kartu Vertikal Per Bulan --}}
                    <div class="block md:hidden p-4 space-y-3 bg-slate-50/50">
                        @foreach($sem['daftar_bulan'] as $bln)
                            @php
                                $pos = $bln['tagihan'];
                                $badgeWarna = match($bln['status_visual']) {
                                    'lunas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'menunggak' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'menunggu_konfirmasi' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'terpotong_muka' => 'bg-sky-50 text-sky-700 border-sky-200',
                                    'dicicil' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'aktif_bulan_ini' => 'bg-amber-50 text-amber-900 border-amber-300',
                                    default => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                            @endphp
                            <div class="bg-white rounded-2xl border border-slate-200 p-4 space-y-3 shadow-2xs">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="font-black text-slate-900 text-sm">{{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}</div>
                                        <div class="text-[11px] text-slate-500">Jatuh tempo: {{ $pos->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeWarna }} shrink-0">
                                        {{ $bln['label_visual'] }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 p-3 rounded-xl border border-slate-100">
                                    <div>
                                        <span class="text-[10px] text-slate-500 block">Tagihan Pokok</span>
                                        <span class="font-mono font-bold text-slate-900">Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[10px] text-slate-500 block">Terbayar / Potongan</span>
                                        <span class="font-mono font-bold text-emerald-700">Rp {{ number_format($bln['terbayar'], 0, ',', '.') }}</span>
                                    </div>
                                    @if($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0)
                                        <div class="col-span-2 pt-1.5 border-t border-slate-200 flex items-center justify-between text-rose-700">
                                            <span class="text-[11px] font-bold">Akumulasi Tunggakan Lalu</span>
                                            <span class="font-mono font-black">+ Rp {{ number_format($bln['tunggakan_sebelumnya'], 0, ',', '.') }}</span>
                                        </div>
                                        <div class="col-span-2 flex items-center justify-between text-slate-900">
                                            <span class="text-[11px] font-bold">Total Harus Dibayar</span>
                                            <span class="font-mono font-black">Rp {{ number_format($bln['total_harus_dibayar'], 0, ',', '.') }}</span>
                                        </div>
                                    @else
                                        <div class="col-span-2 pt-1.5 border-t border-slate-200 flex items-center justify-between">
                                            <span class="text-[11px] font-bold text-slate-600">Sisa Bulan Ini</span>
                                            <span class="font-mono font-black {{ $bln['sisa_bulan_ini'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">
                                                Rp {{ number_format($bln['sisa_bulan_ini'], 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                @if($bln['aktif'] && $bln['sisa_bulan_ini'] > 0 && $sem['batas_maksimal'] > 0)
                                    @php
                                        $payloadBayarBulanMob = [
                                            'id' => $pos->id,
                                            'nomor_tagihan' => $pos->nomor_tagihan,
                                            'judul_tagihan' => $pos->judul_tagihan,
                                            'nama_murid' => $anakPkt?->nama_lengkap ?? 'Murid',
                                            'entitas_label' => $entPkt ? ($entPkt->nama_bank . ' ' . $entPkt->nomor_rekening . ' a.n. ' . $entPkt->atas_nama) : 'Rekening Resmi PKBM',
                                            'sisa_pos' => $bln['sisa_bulan_ini'],
                                            'saran_bayar' => $bln['total_harus_dibayar'],
                                            'batas_maksimal' => $sem['batas_maksimal'],
                                            'kandidat_fifo' => $sem['kandidat_fifo'],
                                            'url_bayar' => route('orangtua.tagihan.bayar', $pos->id),
                                        ];
                                    @endphp
                                    <x-komponen.ui.tombol
                                        varian="primary"
                                        ukuran="md"
                                        ikon="cash"
                                        kelas="w-full justify-center min-h-[44px]"
                                        data-payload="{{ json_encode($payloadBayarBulanMob) }}"
                                        @click="bukaModalBayar(JSON.parse($el.dataset.payload))"
                                    >
                                        Bayar {{ $bln['nama_bulan'] }}
                                    </x-komponen.ui.tombol>
                                @elseif($bln['aktif'] && $bln['sisa_bulan_ini'] > 0)
                                    <div class="w-full text-center py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
                                        Menunggu Verifikasi TU
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @elseif($daftarTagihan->isEmpty())
        <div class="bg-white border border-surface-border rounded-3xl p-8 text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                <x-komponen.ikon nama="wallet" kelas="w-6 h-6" />
            </div>
            <h3 class="text-sm font-bold text-slate-900">Belum Ada Tagihan Diterbitkan</h3>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                Saat ini belum terdapat tagihan pendidikan yang diterbitkan untuk putra/putri Anda.
            </p>
        </div>
    @endif

    {{-- Bagian Tagihan Tambahan / Paket Tahunan Lainnya (jika ada pos di luar paket semester) --}}
    @php
        $tagihanNonSemester = $daftarTagihan->getCollection()->filter(fn ($t) => ! $t->paketTahunan || ! $t->paketTahunan->isPaketSemester());
    @endphp
    @if($tagihanNonSemester->isNotEmpty())
        <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-200 bg-slate-50">
                <h3 class="text-sm font-black text-slate-900">Daftar Tagihan Lainnya / Paket Tahunan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pos tagihan di luar paket semester bulanan.</p>
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3">Tagihan &amp; Murid</th>
                            <th class="px-4 py-3">Jatuh Tempo</th>
                            <th class="px-4 py-3 text-right">Nominal</th>
                            <th class="px-4 py-3 text-right">Terbayar</th>
                            <th class="px-4 py-3 text-right">Sisa</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($tagihanNonSemester as $tagihan)
                            @php
                                $sisaT = \App\Services\Keuangan\LayananRingkasanTagihanKeluarga::hitungSisaEfektif($tagihan);
                                $meta = $metaBayarPos[$tagihan->id] ?? null;
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ $tagihan->judul_tagihan }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $tagihan->murid?->nama_lengkap }} | #{{ $tagihan->nomor_tagihan }}</div>
                                </td>
                                <td class="px-4 py-3.5 font-mono">{{ $tagihan->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-right font-mono">Rp {{ number_format((float) $tagihan->nominal_tagihan, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5 text-right font-mono text-emerald-700 font-bold">Rp {{ number_format((float) $tagihan->total_terbayar, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5 text-right font-mono text-rose-700 font-bold">Rp {{ number_format($sisaT, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">{{ $tagihan->label_status }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @if($tagihan->status === 'lunas')
                                        <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kuitansi', $tagihan->id) }}" target="_blank" varian="secondary" ukuran="xs" ikon="printer">
                                            Kuitansi
                                        </x-komponen.ui.tombol>
                                    @elseif($meta && $meta['batas_maksimal'] > 0)
                                        @php
                                            $payloadBayarPos = [
                                                'id' => $tagihan->id,
                                                'nomor_tagihan' => $tagihan->nomor_tagihan,
                                                'judul_tagihan' => $tagihan->judul_tagihan,
                                                'nama_murid' => $tagihan->murid?->nama_lengkap ?? 'Murid',
                                                'entitas_label' => $tagihan->entitasTujuan ? ($tagihan->entitasTujuan->nama_bank . ' ' . $tagihan->entitasTujuan->nomor_rekening) : 'Rekening Resmi PKBM',
                                                'sisa_pos' => $sisaT,
                                                'saran_bayar' => $sisaT,
                                                'batas_maksimal' => $meta['batas_maksimal'],
                                                'kandidat_fifo' => $meta['kandidat_fifo'],
                                                'url_bayar' => route('orangtua.tagihan.bayar', $tagihan->id),
                                            ];
                                        @endphp
                                        <x-komponen.ui.tombol
                                            varian="primary"
                                            ukuran="xs"
                                            ikon="cash"
                                            data-payload="{{ json_encode($payloadBayarPos) }}"
                                            @click="bukaModalBayar(JSON.parse($el.dataset.payload))"
                                        >
                                            Bayar
                                        </x-komponen.ui.tombol>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="block md:hidden p-4 space-y-3">
                @foreach($tagihanNonSemester as $tagihan)
                    @php
                        $sisaT = \App\Services\Keuangan\LayananRingkasanTagihanKeluarga::hitungSisaEfektif($tagihan);
                        $meta = $metaBayarPos[$tagihan->id] ?? null;
                    @endphp
                    <div class="p-4 rounded-2xl border border-slate-200 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="font-bold text-slate-900 text-sm">{{ $tagihan->judul_tagihan }}</div>
                                <div class="text-[11px] text-slate-500">{{ $tagihan->murid?->nama_lengkap }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">{{ $tagihan->label_status }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">Sisa Kewajiban</span>
                            <span class="font-mono font-black text-rose-700">Rp {{ number_format($sisaT, 0, ',', '.') }}</span>
                        </div>
                        @if($tagihan->status === 'lunas')
                            <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kuitansi', $tagihan->id) }}" target="_blank" varian="secondary" ukuran="md" ikon="printer" kelas="w-full justify-center min-h-[44px]">
                                Cetak Kuitansi
                            </x-komponen.ui.tombol>
                        @elseif($meta && $meta['batas_maksimal'] > 0)
                            @php
                                $payloadBayarPosMob = [
                                    'id' => $tagihan->id,
                                    'nomor_tagihan' => $tagihan->nomor_tagihan,
                                    'judul_tagihan' => $tagihan->judul_tagihan,
                                    'nama_murid' => $tagihan->murid?->nama_lengkap ?? 'Murid',
                                    'entitas_label' => $tagihan->entitasTujuan ? ($tagihan->entitasTujuan->nama_bank . ' ' . $tagihan->entitasTujuan->nomor_rekening) : 'Rekening Resmi PKBM',
                                    'sisa_pos' => $sisaT,
                                    'saran_bayar' => $sisaT,
                                    'batas_maksimal' => $meta['batas_maksimal'],
                                    'kandidat_fifo' => $meta['kandidat_fifo'],
                                    'url_bayar' => route('orangtua.tagihan.bayar', $tagihan->id),
                                ];
                            @endphp
                            <x-komponen.ui.tombol
                                varian="primary"
                                ukuran="md"
                                ikon="cash"
                                kelas="w-full justify-center min-h-[44px]"
                                data-payload="{{ json_encode($payloadBayarPosMob) }}"
                                @click="bukaModalBayar(JSON.parse($el.dataset.payload))"
                            >
                                Bayar Tagihan
                            </x-komponen.ui.tombol>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Riwayat Bukti Pembayaran & Rincian Alokasi FIFO --}}
    @if($riwayatPembayaranKeluarga->isNotEmpty())
        <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-200 bg-slate-50">
                <h3 class="text-sm font-black text-slate-900">Riwayat Pengajuan &amp; Verifikasi Pembayaran</h3>
                <p class="text-xs text-slate-500 mt-0.5">Rekam jejak bukti transfer yang dikirim, status konfirmasi Tata Usaha, dan rincian pemotongan bulan otomatis.</p>
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50/80 text-[10px] font-bold uppercase text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3">Transaksi &amp; Tanggal</th>
                            <th class="px-4 py-3">Murid &amp; Alokasi Bulan</th>
                            <th class="px-4 py-3 text-right">Nominal</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Kuitansi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($riwayatPembayaranKeluarga as $rw)
                            @php
                                $rwBadge = match($rw->status) {
                                    'diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-amber-50 text-amber-800 border-amber-200',
                                };
                                $rwLabel = match($rw->status) {
                                    'diterima' => 'Disetujui Sah',
                                    'ditolak' => 'Ditolak TU',
                                    default => 'Menunggu Konfirmasi',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-mono font-bold text-slate-900">#{{ $rw->nomor_transaksi_bayar }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $rw->tanggal_bayar?->translatedFormat('d M Y') ?? '-' }} | {{ $rw->bank_pengirim ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-bold text-slate-900">{{ $rw->tagihan?->murid?->nama_lengkap ?? '-' }}</div>
                                    @if($rw->alokasiPembayaran->isNotEmpty())
                                        <div class="flex flex-wrap gap-1 mt-1">
                                            @foreach($rw->alokasiPembayaran->sortBy('urutan_alokasi') as $al)
                                                <span class="px-2 py-0.5 rounded-md bg-sky-50 border border-sky-200 text-sky-800 text-[10px] font-semibold">
                                                    {{ $al->tagihan?->judul_tagihan ?? 'Bulan' }}: Rp {{ number_format((float) $al->nominal_dialokasikan, 0, ',', '.') }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-[11px] text-slate-500">{{ $rw->tagihan?->judul_tagihan }}</div>
                                    @endif
                                    @if($rw->status === 'diterima' && (float) ($rw->nominal_kelebihan_refund ?? 0) > 0)
                            <div class="p-2.5 rounded-xl border text-[11px] {{ $rw->status_refund === 'sudah_dikembalikan' ? 'bg-sky-50 text-sky-900 border-sky-200' : 'bg-rose-50 text-rose-900 border-rose-200' }}">
                                <span class="font-bold">{{ $rw->status_refund === 'sudah_dikembalikan' ? 'Kelebihan Dana Telah Dikembalikan (Refund)' : 'Kelebihan Dana Sedang Diproses Pengembalian (Refund)' }}:</span>
                                <span class="font-mono font-black">Rp {{ number_format((float) $rw->nominal_kelebihan_refund, 0, ',', '.') }}</span>
                                @if($rw->refund_catatan)
                                    <div class="text-[10px] mt-0.5 opacity-90">{{ $rw->refund_catatan }}</div>
                                @endif
                            </div>
                        @endif
                        @if($rw->catatan_admin)
                                        <div class="text-[11px] {{ $rw->status === 'ditolak' ? 'text-rose-700 font-semibold' : 'text-slate-500' }} mt-1">
                                            Catatan TU: {{ $rw->catatan_admin }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right font-mono font-black text-slate-900">
                                    Rp {{ number_format((float) $rw->nominal_bayar, 0, ',', '.') }}
                                    @if($rw->nominal_diajukan && abs((float) $rw->nominal_diajukan - (float) $rw->nominal_bayar) >= 1)
                                        <div class="text-[10px] font-normal text-amber-700">Diajukan: Rp {{ number_format((float) $rw->nominal_diajukan, 0, ',', '.') }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $rwBadge }}">{{ $rwLabel }}</span>
                                    @if($rw->status === 'diterima' && (float) ($rw->nominal_kelebihan_refund ?? 0) > 0)
                                        @if($rw->status_refund === 'sudah_dikembalikan')
                                            <div class="mt-1 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-800 border border-sky-200">
                                                Refund Dikembalikan: Rp {{ number_format((float) $rw->nominal_kelebihan_refund, 0, ',', '.') }}
                                            </div>
                                        @else
                                            <div class="mt-1 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-200">
                                                Kelebihan Refund: Rp {{ number_format((float) $rw->nominal_kelebihan_refund, 0, ',', '.') }} (Diproses TU)
                                            </div>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @if($rw->status === 'diterima')
                                        <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.cicilan.kuitansi', $rw->id) }}" target="_blank" varian="secondary" ukuran="xs" ikon="printer">
                                            Kuitansi
                                        </x-komponen.ui.tombol>
                                    @else
                                        <span class="text-[11px] text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="block md:hidden p-4 space-y-3">
                @foreach($riwayatPembayaranKeluarga as $rw)
                    @php
                        $rwBadge = match($rw->status) {
                            'diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-amber-50 text-amber-800 border-amber-200',
                        };
                        $rwLabel = match($rw->status) {
                            'diterima' => 'Disetujui Sah',
                            'ditolak' => 'Ditolak TU',
                            default => 'Menunggu Konfirmasi',
                        };
                    @endphp
                    <div class="p-4 rounded-2xl border border-slate-200 space-y-2.5 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="font-mono font-bold text-slate-900">#{{ $rw->nomor_transaksi_bayar }}</div>
                                <div class="text-[11px] text-slate-500">{{ $rw->tagihan?->murid?->nama_lengkap }} | {{ $rw->tanggal_bayar?->format('d/m/Y') }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $rwBadge }} shrink-0">{{ $rwLabel }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Nominal</span>
                            <span class="font-mono font-black text-slate-900">Rp {{ number_format((float) $rw->nominal_bayar, 0, ',', '.') }}</span>
                        </div>
                        @if($rw->alokasiPembayaran->isNotEmpty())
                            <div class="flex flex-wrap gap-1 pt-1">
                                @foreach($rw->alokasiPembayaran->sortBy('urutan_alokasi') as $al)
                                    <span class="px-2 py-0.5 rounded-md bg-sky-50 border border-sky-200 text-sky-800 text-[10px] font-semibold">
                                        {{ $al->tagihan?->judul_tagihan ?? 'Bulan' }}: Rp {{ number_format((float) $al->nominal_dialokasikan, 0, ',', '.') }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                        @if($rw->status === 'diterima' && (float) ($rw->nominal_kelebihan_refund ?? 0) > 0)
                            <div class="p-2.5 rounded-xl border text-[11px] {{ $rw->status_refund === 'sudah_dikembalikan' ? 'bg-sky-50 text-sky-900 border-sky-200' : 'bg-rose-50 text-rose-900 border-rose-200' }}">
                                <span class="font-bold">{{ $rw->status_refund === 'sudah_dikembalikan' ? 'Kelebihan Dana Telah Dikembalikan (Refund)' : 'Kelebihan Dana Sedang Diproses Pengembalian (Refund)' }}:</span>
                                <span class="font-mono font-black">Rp {{ number_format((float) $rw->nominal_kelebihan_refund, 0, ',', '.') }}</span>
                                @if($rw->refund_catatan)
                                    <div class="text-[10px] mt-0.5 opacity-90">{{ $rw->refund_catatan }}</div>
                                @endif
                            </div>
                        @endif
                        @if($rw->catatan_admin)
                            <div class="p-2.5 rounded-xl {{ $rw->status === 'ditolak' ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-slate-50 text-slate-600 border border-slate-200' }} text-[11px]">
                                {{ $rw->catatan_admin }}
                            </div>
                        @endif
                        @if($rw->status === 'diterima')
                            <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.cicilan.kuitansi', $rw->id) }}" target="_blank" varian="secondary" ukuran="md" ikon="printer" kelas="w-full justify-center min-h-[44px]">
                                Cetak Kuitansi A4
                            </x-komponen.ui.tombol>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- =======================================================================
         MODAL KONFIRMASI PEMBAYARAN DENGAN SIMULATOR ALOKASI FIFO OTOMATIS
         ======================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-konfirmasi-bayar"
        judul="Kirim Bukti Transfer Pembayaran"
        subjudul="Kelebihan pembayaran otomatis memotong tagihan bulan berikutnya"
        ikon="upload"
        warnaIkon="emerald"
        lebar="xl"
    >
        <form :action="tagihanDipilih ? tagihanDipilih.url_bayar : '#'" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-4">
            @csrf

            {{-- Info Tagihan Terpilih --}}
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-500">Murid</span>
                    <span class="font-bold text-slate-900" x-text="tagihanDipilih?.nama_murid || '-'"></span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-500">Pos Tagihan</span>
                    <span class="font-bold text-slate-900 text-right" x-text="tagihanDipilih?.judul_tagihan || '-'"></span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-500">Rekening Tujuan</span>
                    <span class="font-semibold text-navy-900 text-right" x-text="tagihanDipilih?.entitas_label || '-'"></span>
                </div>
                <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-slate-200">
                    <span class="text-slate-600 font-semibold">Batas Maksimal Bayar (Sisa Aktif)</span>
                    <span class="font-mono font-black text-emerald-700" x-text="formatRupiah(sisaMaksimal)"></span>
                </div>
            </div>

            {{-- Pilihan Cepat Nominal --}}
            <div class="space-y-2">
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700">Pilihan Cepat Nominal</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <button type="button" @click="pilihPreset('bulan_ini')"
                        :class="nominalPilihan === 'bulan_ini' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                        class="px-3 py-2.5 rounded-xl border text-left transition-colors min-h-[44px] cursor-pointer">
                        <span class="block text-[10px] font-bold uppercase opacity-80">Bulan Ini + Tunggakan</span>
                        <span class="font-mono text-xs font-black" x-text="formatRupiah(nominalTagihanIni)"></span>
                    </button>
                    <button type="button" @click="pilihPreset('lunas_semester')"
                        :class="nominalPilihan === 'lunas_semester' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                        class="px-3 py-2.5 rounded-xl border text-left transition-colors min-h-[44px] cursor-pointer">
                        <span class="block text-[10px] font-bold uppercase opacity-80">Lunas Sisa Semester</span>
                        <span class="font-mono text-xs font-black" x-text="formatRupiah(sisaMaksimal)"></span>
                    </button>
                    <button type="button" @click="nominalPilihan = 'bebas'"
                        :class="nominalPilihan === 'bebas' ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                        class="px-3 py-2.5 rounded-xl border text-left transition-colors min-h-[44px] cursor-pointer">
                        <span class="block text-[10px] font-bold uppercase opacity-80">Nominal Bebas / Lebih</span>
                        <span class="text-xs font-bold">Ketik sesuai transfer</span>
                    </button>
                </div>
            </div>

            {{-- Input Nominal Transfer & Tanggal --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nominal Ditransfer (Rp) <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-emerald-700">Rp</span>
                        <input type="hidden" name="nominal_dibayar" :value="nominalBayar">
                        <input
                            type="text"
                            inputmode="numeric"
                            autocomplete="off"
                            :value="window.formatAngkaId(nominalBayar)"
                            @input="nominalPilihan = 'bebas'; let v = window.parseAngkaId($event.target.value); if (sisaMaksimal > 0 && v > sisaMaksimal) { v = sisaMaksimal; } nominalBayar = v; $event.target.value = window.formatAngkaId(nominalBayar)"
                            placeholder="500.000"
                            required
                            class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-black text-slate-900 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                        >
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Maksimal <span class="font-mono font-bold" x-text="formatRupiah(sisaMaksimal)"></span>. Kelebihan bayar otomatis memotong bulan berikutnya. Jika terlanjur mentransfer melebihi total sisa 1 semester di bank, isi nominal maksimal di atas lalu cantumkan nominal transfer asli pada kolom Catatan agar staf TU memproses ke semester berikutnya atau pengembalian dana (Refund).
                    </p>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Tanggal Transfer <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="date"
                        name="tanggal_bayar"
                        value="{{ date('Y-m-d') }}"
                        max="{{ date('Y-m-d') }}"
                        required
                        class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs font-semibold text-slate-900 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                    >
                </div>
            </div>

            {{-- Live Simulator Alokasi FIFO --}}
            <div x-show="simulasiFifo.length > 0" class="p-4 rounded-2xl bg-sky-50 border border-sky-200 space-y-2">
                <div class="flex items-center justify-between gap-2 text-xs">
                    <span class="font-black text-sky-950">Simulasi Pemotongan Otomatis Per Bulan</span>
                    <span class="px-2 py-0.5 rounded-full bg-sky-100 text-sky-800 text-[10px] font-bold" x-text="simulasiFifo.length + ' bulan terdampak'"></span>
                </div>
                <div class="space-y-1.5">
                    <template x-for="(item, idx) in simulasiFifo" :key="item.id">
                        <div class="flex items-center justify-between gap-2 text-xs bg-white px-3 py-2 rounded-xl border border-sky-100">
                            <div class="min-w-0">
                                <span class="font-bold text-slate-900" x-text="(idx + 1) + '. ' + item.periode"></span>
                                <span class="ml-1.5 px-1.5 py-0.5 rounded text-[10px] font-bold"
                                      :class="item.lunas ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                                      x-text="item.lunas ? 'Lunas' : ('Sisa ' + formatRupiah(item.sisaAkhir))"></span>
                            </div>
                            <span class="font-mono font-black text-emerald-700 shrink-0" x-text="formatRupiah(item.potong)"></span>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Bank Pengirim & Nomor Rekening --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="bank_pengirim"
                        label="Bank / Metode Pengirim"
                        :opsi="$opsiBankPengirim"
                        value="Bank BNI"
                        placeholder="Pilih Bank Pengirim..."
                        ukuran="md"
                        :required="true"
                    />
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Nomor Rekening Pengirim (Opsional)
                    </label>
                    <input
                        type="text"
                        name="nomor_rekening_pengirim"
                        placeholder="Contoh: 1234567890"
                        class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs text-slate-900 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                    >
                </div>
            </div>

            {{-- Upload Bukti Transfer (Standar Reusable Drag-and-Drop) --}}
            <div>
                <x-komponen.ui.drag-drop-upload
                    name="file_bukti_bayar"
                    label="Unggah Bukti Transfer (Foto / PDF)"
                    accept="image/jpeg,image/png,image/webp,application/pdf,.pdf"
                    hint="Format: JPG, PNG, WebP, atau PDF (Maks. 5MB)"
                    maxSize="5"
                    :required="true"
                    :crop="false"
                />
            </div>

            {{-- Catatan Opsional --}}
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Catatan Tambahan (Opsional)
                </label>
                <textarea
                    name="catatan_pembayar"
                    rows="2"
                    placeholder="Contoh: Pembayaran sekaligus untuk 2 bulan..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-900 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                ></textarea>
            </div>

            {{-- Footer Aksi Modal (Mobile-First Terbalik) --}}
            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                <x-komponen.ui.tombol varian="secondary" ukuran="md" @click="tutupModalBayar()" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="md" ikon="check" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Kirim Bukti Pembayaran
                </x-komponen.ui.tombol>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

</div>
@endsection

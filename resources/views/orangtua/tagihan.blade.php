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
<div x-data="{
    tagihanDipilih: null,
    nominalPilihan: 'lunas',
    nominalBayar: 0,
    sisaMaksimal: 0,
    bukaModalBayar(item) {
        this.tagihanDipilih = item;
        let sisa = Number(item.sisa_efektif ?? Math.max(0, Number(item.nominal_tagihan || 0) - Number(item.total_terbayar || 0)));
        this.sisaMaksimal = sisa;
        this.nominalBayar = sisa;
        this.nominalPilihan = 'lunas';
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
                <span>Tagihan Administrasi Pendidikan Keluarga</span>
            </h1>
            <p class="text-sm text-muted-600 mt-1">
                Pantau kewajiban pendidikan ananda, bayar lunas atau dicicil, lacak riwayat verifikasi, dan cetak kuitansi resmi.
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

    {{-- Bento Grid Statistik Orang Tua (Prop Resmi kartu-statistik) --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Sisa Kewajiban Belum Lunas',
            'nilai'   => 'Rp ' . number_format($totalBelumDibayar, 0, ',', '.'),
            'subteks' => $totalBelumDibayar > 0 ? 'Dapat dicicil bertahap sesuai kemampuan' : 'Seluruh tagihan keluarga telah lunas',
            'warna'   => $totalBelumDibayar > 0 ? 'rose' : 'emerald',
            'icon'    => 'wallet',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Telah Terbayar',
            'nilai'   => 'Rp ' . number_format($totalTerbayarKeluarga, 0, ',', '.'),
            'subteks' => "Akumulasi disetujui ({$totalLunas} pos lunas)",
            'warna'   => 'emerald',
            'icon'    => 'check-circle',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Menunggu Verifikasi TU',
            'nilai'   => number_format($totalMenungguVerifikasi, 0, ',', '.') . ' Pembayaran',
            'subteks' => ($totalDitolak ?? 0) > 0 ? "{$totalDitolak} bukti ditolak, perlu unggah ulang" : 'Bukti transfer sedang diproses tata usaha',
            'warna'   => ($totalDitolak ?? 0) > 0 ? 'rose' : ($totalMenungguVerifikasi > 0 ? 'amber' : 'slate'),
            'icon'    => 'arrow-path',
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
                    <p class="text-xs text-slate-300">
                        Mohon perhatikan tujuan transfer: pos SPP bulanan ditujukan ke rekening <strong>Sekolah (BNI)</strong>, sedangkan pos Semester ditujukan ke rekening <strong>Yayasan (Mandiri)</strong>.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 flex-1">
                    @foreach($rekeningResmi as $rek)
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-amber-400">{{ $rek->nama_bank }}</span>
                                <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $rek->masuk_kas_sekolah ? 'bg-emerald-500/20 text-emerald-300' : 'bg-purple-500/20 text-purple-300' }}">
                                    {{ $rek->masuk_kas_sekolah ? 'SPP & Operasional' : 'Biaya Semester' }}
                                </span>
                            </div>
                            <div class="font-mono text-lg font-black text-white tracking-wider flex items-center justify-between gap-2">
                                <span class="truncate">{{ $rek->nomor_rekening }}</span>
                                <button
                                    type="button"
                                    @click="salinRekening('{{ $rek->nomor_rekening }}', '{{ $rek->nama_bank }}')"
                                    class="p-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs transition-colors min-h-[36px] min-w-[36px] flex items-center justify-center shrink-0"
                                    title="Salin Nomor Rekening"
                                >
                                    <x-komponen.ikon nama="clipboard-document" kelas="w-4 h-4" />
                                </button>
                            </div>
                            <div class="text-[11px] text-slate-300">a.n. {{ $rek->atas_nama }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Surat Rincian Kewajiban Tahunan & Kartu SPP --}}
    @if($paketTahunanAnak->isNotEmpty())
        <div class="p-4 sm:p-5 bg-white border border-surface-border rounded-2xl shadow-xs space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-muted-600">Surat Rincian Kewajiban Tahunan &amp; Kartu SPP</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($paketTahunanAnak as $paket)
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                        <div class="flex items-center justify-between text-xs gap-2">
                            <span class="font-bold text-navy-950 truncate">{{ $paket->murid?->nama_lengkap }}</span>
                            <span class="text-muted-500 font-mono shrink-0">Kelas {{ $paket->murid?->tingkat_kelas }}</span>
                        </div>
                        <p class="text-xs text-muted-600">No. Surat: <span class="font-mono font-bold">{{ $paket->nomor_surat }}</span></p>
                        <div class="pt-2 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <span class="text-xs font-mono font-bold text-ink-900">Total: Rp {{ number_format((float) $paket->total_kewajiban, 0, ',', '.') }}</span>
                            <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kartu_spp', $paket) }}" target="_blank" varian="primary" ukuran="xs" ikon="document-text" kelas="w-full sm:w-auto justify-center min-h-[38px]">
                                Buka Kartu SPP
                            </x-komponen.ui.tombol>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Filter Berdasarkan Anak & Status --}}
    <div class="bg-white border border-surface-border rounded-2xl p-4 shadow-xs space-y-4">
        @if($daftarAnak->count() > 1)
            <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-surface-border">
                <span class="text-xs font-bold text-muted-500 uppercase tracking-wider mr-1 shrink-0">Pilih Ananda:</span>
                <a href="{{ request()->fullUrlWithQuery(['anak_id' => null, 'page' => 1]) }}"
                   @class([
                       'px-3.5 py-2 text-xs font-bold rounded-xl transition-all whitespace-nowrap min-h-[38px] inline-flex items-center',
                       'bg-navy-950 text-white shadow-xs' => empty($anakDipilihId),
                       'bg-surface-muted text-muted-600 hover:text-ink-900' => !empty($anakDipilihId),
                   ])>
                    Semua Anak ({{ $daftarAnak->count() }})
                </a>
                @foreach($daftarAnak as $a)
                    <a href="{{ request()->fullUrlWithQuery(['anak_id' => $a->id, 'page' => 1]) }}"
                       @class([
                           'px-3.5 py-2 text-xs font-bold rounded-xl transition-all whitespace-nowrap min-h-[38px] inline-flex items-center',
                           'bg-navy-950 text-white shadow-xs' => $anakDipilihId === $a->id,
                           'bg-surface-muted text-muted-600 hover:text-ink-900' => $anakDipilihId !== $a->id,
                       ])>
                        {{ $a->nama_lengkap }} (Kelas {{ $a->tingkat_kelas ?? '-' }})
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Tab Status (Termasuk Tab Bukti Ditolak) --}}
        <div class="flex flex-wrap items-center gap-2">
            @php
                $tabStatus = [
                    'semua'               => 'Semua Tagihan',
                    'belum_dibayar'       => 'Belum Dibayar',
                    'dicicil'             => 'Sedang Dicicil',
                    'menunggu_konfirmasi' => 'Menunggu Verifikasi',
                    'ditolak'             => 'Bukti Ditolak',
                    'lunas'               => 'Lunas',
                ];
            @endphp
            @foreach($tabStatus as $k => $v)
                <a href="{{ request()->fullUrlWithQuery(['status' => $k, 'page' => 1]) }}"
                   @class([
                       'px-3.5 py-2 text-xs font-bold rounded-xl transition-all whitespace-nowrap min-h-[38px] inline-flex items-center gap-1.5',
                       'bg-slate-900 text-white shadow-xs' => $status === $k,
                       'text-muted-600 hover:text-ink-900 bg-slate-50 hover:bg-slate-100 border border-slate-200' => $status !== $k,
                   ])>
                    <span>{{ $v }}</span>
                    @if($k === 'ditolak' && ($totalDitolak ?? 0) > 0)
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono bg-rose-600 text-white">{{ $totalDitolak }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    {{-- Daftar Tagihan (Desktop Table & Mobile Card) --}}
    <div class="bg-white border border-surface-border rounded-2xl shadow-xs overflow-hidden">

        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-surface-muted border-b border-surface-border text-muted-600 font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3.5 px-4">Ananda &amp; Nomor</th>
                        <th class="py-3.5 px-4">Pos Tagihan &amp; Riwayat Angsuran</th>
                        <th class="py-3.5 px-4">Rekening Tujuan</th>
                        <th class="py-3.5 px-4 text-right">Kewajiban</th>
                        <th class="py-3.5 px-4 text-right">Sudah Dibayar</th>
                        <th class="py-3.5 px-4 text-right">Sisa Tagihan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border text-ink-900">
                    @forelse($daftarTagihan as $item)
                        @php
                            $murid = $item->murid;
                            $entitas = $item->entitasTujuan;
                            $isSekolah = $entitas ? $entitas->masuk_kas_sekolah : true;
                            $sisa = $item->sisa_efektif;
                            $payloadModal = [
                                'id' => $item->id,
                                'nomor_tagihan' => $item->nomor_tagihan,
                                'judul_tagihan' => $item->judul_tagihan,
                                'nominal_tagihan' => (float) $item->nominal_tagihan,
                                'total_terbayar' => (float) $item->total_terbayar,
                                'sisa_efektif' => $sisa,
                                'entitas_tujuan' => $entitas ? [
                                    'nama_bank' => $entitas->nama_bank,
                                    'nomor_rekening' => $entitas->nomor_rekening,
                                    'atas_nama' => $entitas->atas_nama,
                                ] : null,
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors align-top">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-ink-900">{{ $murid?->nama_lengkap }}</div>
                                <span class="font-mono text-[10px] text-muted-500">#{{ $item->nomor_tagihan }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-ink-900">{{ $item->judul_tagihan }}</div>
                                @if($item->uraian)
                                    <div class="text-[11px] text-muted-500 italic">{{ $item->uraian }}</div>
                                @endif
                                <div class="text-[10px] text-muted-500 mt-0.5">
                                    Tenggat: {{ $item->tanggal_jatuh_tempo ? $item->tanggal_jatuh_tempo->translatedFormat('d F Y') : '-' }}
                                </div>

                                {{-- Rincian Riwayat Angsuran & Kuitansi Cicilan --}}
                                @if($item->riwayatPembayaran && $item->riwayatPembayaran->isNotEmpty())
                                    <div class="mt-2.5 space-y-1.5 border-t border-slate-100 pt-2">
                                        @foreach($item->riwayatPembayaran as $riw)
                                            <div class="p-2 rounded-lg border text-[11px] flex flex-wrap items-center justify-between gap-2 {{ $riw->status === 'ditolak' ? 'bg-rose-50/70 border-rose-200' : ($riw->status === 'diterima' ? 'bg-emerald-50/60 border-emerald-200' : 'bg-amber-50/60 border-amber-200') }}">
                                                <div>
                                                    <span class="font-bold text-ink-900">Angsuran #{{ $riw->cicilan_ke }}</span>
                                                    <span class="font-mono font-bold ml-1">Rp {{ number_format((float) $riw->nominal_bayar, 0, ',', '.') }}</span>
                                                    <span class="ml-1 uppercase text-[10px] font-bold">({{ str_replace('_', ' ', (string) $riw->status) }})</span>
                                                    @if($riw->status === 'ditolak' && !empty($riw->catatan_admin))
                                                        <div class="text-[10px] text-rose-800 mt-0.5 font-medium">Alasan ditolak: {{ $riw->catatan_admin }}</div>
                                                    @endif
                                                </div>
                                                @if($riw->status === 'diterima')
                                                    <a href="{{ route('orangtua.tagihan.cicilan.kuitansi', $riw->id) }}" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-white border border-emerald-300 text-emerald-800 hover:bg-emerald-50 text-[10px] font-bold">
                                                        <x-komponen.ikon nama="printer" kelas="w-3 h-3" />
                                                        <span>Kuitansi #{{ $riw->cicilan_ke }}</span>
                                                    </a>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($isSekolah)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        {{ $entitas ? ($entitas->nama_bank . ' - ' . $entitas->atas_nama) : 'BNI - PKBM Pintar Berbakat' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-purple-50 text-purple-800 border border-purple-200">
                                        {{ $entitas ? ($entitas->nama_bank . ' - ' . $entitas->atas_nama) : 'Mandiri - Mitra Sauyunan' }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold whitespace-nowrap">
                                Rp {{ number_format((float) $item->nominal_tagihan, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-700 whitespace-nowrap">
                                Rp {{ number_format((float) $item->total_terbayar, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold whitespace-nowrap {{ $sisa > 0 ? 'text-rose-700' : 'text-emerald-700' }}">
                                Rp {{ number_format($sisa, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <x-komponen.ui.badge-status
                                    tipe="{{ $item->warna_badge }}"
                                    teks="{{ $item->label_status }}"
                                />
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($item->status !== 'lunas' && $sisa > 0)
                                        <x-komponen.ui.tombol tipe="button" @click="bukaModalBayar(@js($payloadModal))" varian="primary" ukuran="xs" ikon="banknotes">
                                            {{ $item->total_terbayar > 0 ? 'Cicil Lanjutan' : 'Bayar / Cicil' }}
                                        </x-komponen.ui.tombol>
                                    @endif

                                    @if($item->status === 'lunas')
                                        <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kuitansi', $item) }}" target="_blank" varian="action-download" ukuran="xs" ikon="document-arrow-down">
                                            Kuitansi Lunas
                                        </x-komponen.ui.tombol>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-muted-500">
                                <div class="max-w-xs mx-auto text-center space-y-2">
                                    <x-komponen.ikon nama="wallet" kelas="w-8 h-8 mx-auto text-muted-400" />
                                    <p class="font-bold text-ink-900 text-sm">Tidak Ada Tagihan</p>
                                    <p class="text-xs text-muted-500">Semua kewajiban administrasi pendidikan telah diselesaikan dengan baik.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden p-4 space-y-3.5">
            @forelse($daftarTagihan as $item)
                @php
                    $murid = $item->murid;
                    $entitas = $item->entitasTujuan;
                    $sisa = $item->sisa_efektif;
                    $payloadModal = [
                        'id' => $item->id,
                        'nomor_tagihan' => $item->nomor_tagihan,
                        'judul_tagihan' => $item->judul_tagihan,
                        'nominal_tagihan' => (float) $item->nominal_tagihan,
                        'total_terbayar' => (float) $item->total_terbayar,
                        'sisa_efektif' => $sisa,
                        'entitas_tujuan' => $entitas ? [
                            'nama_bank' => $entitas->nama_bank,
                            'nomor_rekening' => $entitas->nomor_rekening,
                            'atas_nama' => $entitas->atas_nama,
                        ] : null,
                    ];
                @endphp
                <div class="border border-surface-border rounded-2xl p-4 bg-white shadow-2xs space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="font-bold text-sm text-navy-950">{{ $murid?->nama_lengkap }}</span>
                            <div class="text-[10px] font-mono text-muted-500">Tagihan #{{ $item->nomor_tagihan }}</div>
                        </div>
                        <x-komponen.ui.badge-status
                            tipe="{{ $item->warna_badge }}"
                            teks="{{ $item->label_status }}"
                        />
                    </div>

                    <div>
                        <p class="font-bold text-xs text-ink-900">{{ $item->judul_tagihan }}</p>
                        @if($item->uraian)
                            <p class="text-[11px] text-muted-500 italic">{{ $item->uraian }}</p>
                        @endif
                        <p class="text-[10px] text-muted-500 mt-0.5">Tenggat: {{ $item->tanggal_jatuh_tempo ? $item->tanggal_jatuh_tempo->translatedFormat('d F Y') : '-' }}</p>
                    </div>

                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <span class="text-[10px] text-muted-500 block">Kewajiban:</span>
                            <span class="font-mono font-bold text-ink-900">Rp {{ number_format((float) $item->nominal_tagihan, 0, ',', '.') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-muted-500 block">Sisa Tagihan:</span>
                            <span class="font-mono font-bold {{ $sisa > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($sisa, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Riwayat Angsuran di Kartu Mobile --}}
                    @if($item->riwayatPembayaran && $item->riwayatPembayaran->isNotEmpty())
                        <div class="space-y-2 pt-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Riwayat Angsuran ({{ $item->riwayatPembayaran->count() }})</span>
                            @foreach($item->riwayatPembayaran as $riw)
                                <div class="p-2.5 rounded-xl border text-[11px] space-y-1.5 {{ $riw->status === 'ditolak' ? 'bg-rose-50/70 border-rose-200' : ($riw->status === 'diterima' ? 'bg-emerald-50/60 border-emerald-200' : 'bg-amber-50/60 border-amber-200') }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold text-ink-900">Angsuran #{{ $riw->cicilan_ke }} (Rp {{ number_format((float) $riw->nominal_bayar, 0, ',', '.') }})</span>
                                        <span class="uppercase text-[10px] font-bold">{{ str_replace('_', ' ', (string) $riw->status) }}</span>
                                    </div>
                                    @if($riw->status === 'ditolak' && !empty($riw->catatan_admin))
                                        <p class="text-[10px] text-rose-800 font-medium">Alasan ditolak: {{ $riw->catatan_admin }}</p>
                                    @endif
                                    @if($riw->status === 'diterima')
                                        <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.cicilan.kuitansi', $riw->id) }}" target="_blank" varian="secondary" ukuran="xs" ikon="printer" kelas="w-full justify-center min-h-[38px]">
                                            Cetak Kuitansi Angsuran #{{ $riw->cicilan_ke }}
                                        </x-komponen.ui.tombol>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="pt-2 border-t border-surface-border flex flex-col gap-2">
                        @if($item->status !== 'lunas' && $sisa > 0)
                            <x-komponen.ui.tombol tipe="button" @click="bukaModalBayar(@js($payloadModal))" varian="primary" ukuran="md" ikon="banknotes" kelas="w-full justify-center min-h-[44px]">
                                {{ $item->total_terbayar > 0 ? 'Cicil Lanjutan' : 'Bayar / Cicil' }}
                            </x-komponen.ui.tombol>
                        @endif
                        @if($item->status === 'lunas')
                            <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kuitansi', $item) }}" target="_blank" varian="emerald" ukuran="md" ikon="document-arrow-down" kelas="w-full justify-center min-h-[44px]">
                                Unduh Kuitansi Lunas
                            </x-komponen.ui.tombol>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-muted-500">
                    <p class="font-bold text-sm">Tidak ada tagihan pada filter ini.</p>
                </div>
            @endforelse
        </div>

        @if($daftarTagihan->hasPages())
            <div class="p-4 border-t border-surface-border">
                {{ $daftarTagihan->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL PEMBAYARAN & PENCICILAN --}}
    <x-komponen.ui.modal-operasional
        id="modal-konfirmasi-bayar"
        judul="Konfirmasi Pembayaran / Cicilan"
        subjudul="Kirimkan bukti transfer bank sesuai rekening tujuan resmi."
        ikon="banknotes"
        warnaIkon="emerald"
    >
        <template x-if="tagihanDipilih">
            <form method="POST" :action="'/orang-tua/tagihan/' + tagihanDipilih.id + '/bayar'" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="p-3 bg-navy-50 border border-navy-200 rounded-xl space-y-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-navy-800 block">Rekening Resmi Tujuan Transfer:</span>
                    <p class="font-mono font-bold text-sm text-navy-950" x-text="tagihanDipilih.entitas_tujuan ? (tagihanDipilih.entitas_tujuan.nama_bank + ' - ' + tagihanDipilih.entitas_tujuan.nomor_rekening) : 'Bank BNI - 8402584026'"></p>
                    <p class="text-xs text-navy-700" x-text="'a.n. ' + (tagihanDipilih.entitas_tujuan ? tagihanDipilih.entitas_tujuan.atas_nama : 'PKBM Pintar Berbakat')"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Opsi Pembayaran</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-surface-border cursor-pointer min-h-[44px]" :class="nominalPilihan === 'lunas' ? 'bg-emerald-50 border-emerald-300 font-bold text-emerald-950' : 'text-muted-600'">
                            <input type="radio" name="opsi_pembayaran" value="lunas" x-model="nominalPilihan" @change="nominalBayar = sisaMaksimal" class="text-emerald-600 focus:ring-emerald-500">
                            <span class="text-xs">Bayar Lunas</span>
                        </label>

                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-surface-border cursor-pointer min-h-[44px]" :class="nominalPilihan === 'cicil' ? 'bg-emerald-50 border-emerald-300 font-bold text-emerald-950' : 'text-muted-600'">
                            <input type="radio" name="opsi_pembayaran" value="cicil" x-model="nominalPilihan" class="text-emerald-600 focus:ring-emerald-500">
                            <span class="text-xs">Bayar Dicicil</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Nominal yang Ditransfer (Rp) <span class="text-rose-500">*</span></label>
                    <input
                        type="number"
                        name="nominal_dibayar"
                        x-model="nominalBayar"
                        :readonly="nominalPilihan === 'lunas'"
                        required
                        min="1000"
                        :max="sisaMaksimal"
                        class="w-full px-3 py-2.5 text-xs rounded-xl border border-surface-border font-mono font-bold focus:ring-2 focus:ring-navy-600 focus:outline-none min-h-[44px]"
                    >
                    <p class="text-[10px] text-muted-500 mt-1" x-text="'Maksimal sisa kewajiban: Rp ' + Number(sisaMaksimal).toLocaleString('id-ID')"></p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">Bank Pengirim <span class="text-rose-500">*</span></label>
                        <input
                            type="text"
                            name="bank_pengirim"
                            required
                            placeholder="Contoh: BCA, BNI, Mandiri"
                            class="w-full px-3 py-2.5 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none min-h-[44px]"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">Tanggal Transfer <span class="text-rose-500">*</span></label>
                        <input
                            type="date"
                            name="tanggal_bayar"
                            value="{{ date('Y-m-d') }}"
                            max="{{ date('Y-m-d') }}"
                            required
                            class="w-full px-3 py-2.5 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none min-h-[44px]"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">Nomor Rekening Pengirim (Opsional)</label>
                        <input
                            type="text"
                            name="nomor_rekening_pengirim"
                            placeholder="Contoh: 1234567890"
                            class="w-full px-3 py-2.5 text-xs rounded-xl border border-surface-border font-mono focus:ring-2 focus:ring-navy-600 focus:outline-none min-h-[44px]"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">Catatan Pembayar (Opsional)</label>
                        <input
                            type="text"
                            name="catatan_pembayar"
                            placeholder="Contoh: Cicilan tahap 1 ananda..."
                            class="w-full px-3 py-2.5 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none min-h-[44px]"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Unggah Foto / Struk Bukti Transfer <span class="text-rose-500">*</span></label>
                    <x-komponen.ui.drag-drop-upload
                        name="file_bukti_bayar"
                        :crop="false"
                        :required="true"
                        accept="image/*,application/pdf"
                        hint="Format JPG, PNG, WebP, atau PDF (Maks. 5MB)"
                    />
                </div>

                <div class="pt-3 border-t border-surface-border flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 sticky bottom-0 bg-white/95 py-2">
                    <x-komponen.ui.tombol tipe="button" varian="netral" ukuran="md" @click="tutupModalBayar()" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Batal
                    </x-komponen.ui.tombol>

                    <x-komponen.ui.tombol tipe="submit" varian="primer" ikon="paper-airplane" ukuran="md" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Kirim Konfirmasi Pembayaran
                    </x-komponen.ui.tombol>
                </div>
            </form>
        </template>
    </x-komponen.ui.modal-operasional>

</div>
@endsection

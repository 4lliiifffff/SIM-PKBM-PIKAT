@extends('layouts.admin')

@section('judul_halaman', 'Buku Tagihan Murid - ' . $murid->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.keuangan.tagihan.index') }}" class="hover:text-ink-900 transition-colors">Tagihan Murid</a>
        <span>/</span>
        <span class="font-medium text-ink-900 truncate max-w-[200px]">{{ $murid->nama_lengkap }}</span>
    </nav>
@endsection

@section('konten')
@php
    $opsiPosTerbuka = $posTerbuka->mapWithKeys(fn (array $item) => [
        (string) $item['tagihan']->id => [
            'value' => (string) $item['tagihan']->id,
            'label' => $item['tagihan']->judul_tagihan,
            'subtext' => 'Sisa Rp ' . number_format($item['sisa_pos'], 0, ',', '.') . ' | Maks FIFO Rp ' . number_format($item['total_sisa_fifo'], 0, ',', '.'),
        ],
    ])->all();

    $opsiTahunAjaran = $daftarTahunAjaran->mapWithKeys(fn ($ta) => [
        (string) $ta->id => $ta->nama . ($ta->is_aktif ? ' (Aktif)' : ''),
    ])->all();

    $opsiEntitas = $daftarEntitas->mapWithKeys(fn ($e) => [
        (string) $e->id => [
            'value' => (string) $e->id,
            'label' => $e->nama_entitas . ' - ' . $e->nama_bank,
            'subtext' => $e->nomor_rekening . ' (' . ($e->masuk_kas_sekolah ? 'Masuk Kas BKU' : 'Non-Kas / Yayasan') . ')',
        ],
    ])->all();

    $posTerbukaPertama = $posTerbuka->first();
    $muridIsKelasAkhir = \App\Services\Keuangan\LayananTagihanSemester::deteksiTingkatAkhir($murid);
    $petaMaksPerpanjangan = $posTerbuka->mapWithKeys(fn (array $item) => [
        route('admin.keuangan.tagihan.bayar_manual', $item['tagihan']->id) => (float) ($item['proyeksi_berikutnya']['maks_nominal_perpanjangan'] ?? 0),
    ])->all();
@endphp

<div x-data="{
    posBayarUrl: @js($posTerbukaPertama ? route('admin.keuangan.tagihan.bayar_manual', $posTerbukaPertama['tagihan']->id) : '#'),
    posBayarNominal: {{ $posTerbukaPertama ? (int) $posTerbukaPertama['sisa_pos'] : 0 }},
    posBayarMaks: {{ $posTerbukaPertama ? (int) $posTerbukaPertama['total_sisa_fifo'] : 0 }},
    posBayarMaksPerpanjangan: {{ $posTerbukaPertama ? (int) ($posTerbukaPertama['proyeksi_berikutnya']['maks_nominal_perpanjangan'] ?? 0) : 0 }},
    posBayarJudul: @js($posTerbukaPertama ? $posTerbukaPertama['tagihan']->judul_tagihan : ''),
    muridIsKelasAkhir: {{ $muridIsKelasAkhir ? 'true' : 'false' }},
    petaMaksPerpanjangan: @js($petaMaksPerpanjangan),
    posBayarModeKelebihan: '{{ $muridIsKelasAkhir ? 'refund' : 'perpanjang_periode' }}',
    posBayarKonfirmasiGanda: false,
    posBayarCatatanRefund: '',
    refundItem: null,
    refundTanggal: '{{ date('Y-m-d') }}',
    refundCatatan: '',
    bukaBayarLangsung(url, judul, sisaPos, totalFifo) {
        this.posBayarUrl = url;
        this.posBayarJudul = judul;
        this.posBayarNominal = Math.round(Number(sisaPos || 0));
        this.posBayarMaks = Math.round(Number(totalFifo || sisaPos || 0));
        this.posBayarMaksPerpanjangan = Math.round(Number(this.petaMaksPerpanjangan[url] || 0));
        this.posBayarModeKelebihan = this.muridIsKelasAkhir ? 'refund' : 'perpanjang_periode';
        this.posBayarKonfirmasiGanda = false;
        this.posBayarCatatanRefund = '';
        document.getElementById('modal-bayar-langsung')?.showModal();
    },
    bukaModalRefund(item) {
        this.refundItem = item;
        this.refundTanggal = '{{ date('Y-m-d') }}';
        this.refundCatatan = item.refund_catatan || '';
        document.getElementById('modal-selesaikan-refund-detail')?.showModal();
    },
    get posBayarKelebihan() {
        return Math.max(0, Math.round(Number(this.posBayarNominal || 0) - Number(this.posBayarMaks || 0)));
    },
    get posBayarAdaKelebihan() {
        return this.posBayarKelebihan > 0;
    },
    get posBayarMelebihiBatasSemester() {
        return this.posBayarAdaKelebihan && this.posBayarMaksPerpanjangan > 0 && this.posBayarKelebihan > this.posBayarMaksPerpanjangan;
    },
    get posBayarBisaSimpan() {
        if (Number(this.posBayarNominal || 0) <= 0) return false;
        if (this.posBayarAdaKelebihan && this.posBayarModeKelebihan === 'perpanjang_periode' && this.posBayarMelebihiBatasSemester) {
            return false;
        }
        if (this.posBayarAdaKelebihan && !this.posBayarKonfirmasiGanda) {
            return false;
        }
        return true;
    },
    formatRp(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }
}" class="space-y-6">

    {{-- Header Identitas Murid & Aksi Cepat --}}
    <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-navy-50 text-navy-900 border border-navy-100 flex items-center justify-center font-black text-lg shrink-0 overflow-hidden">
                @if(!empty($murid->pasfoto_url))
                    <img src="{{ asset('storage/' . ltrim((string) $murid->pasfoto_url, '/')) }}" alt="{{ $murid->nama_lengkap }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($murid->nama_lengkap, 0, 1)) }}
                @endif
            </div>
            <div class="space-y-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl font-black text-slate-900 tracking-tight">{{ $murid->nama_lengkap }}</h1>
                    @if($murid->sedangDitangguhkanTagihan())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-200">
                            <x-komponen.ikon nama="lock" kelas="w-3 h-3" />
                            <span>Akun Ditangguhkan (1 Semester)</span>
                        </span>
                    @elseif($murid->sedangDispensasiTagihan())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-200">
                            <x-komponen.ikon nama="clock" kelas="w-3 h-3" />
                            <span>Dispensasi s.d. {{ $murid->dispensasi_hingga?->format('d/m/Y') }}</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <x-komponen.ikon nama="check" kelas="w-3 h-3" />
                            <span>Akses Portal Aktif</span>
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-600">
                    {{ $murid->program_pendidikan }} (Kelas {{ $murid->tingkat_kelas ?? '-' }}) | NISN: <strong class="font-mono">{{ $murid->nisn ?? '-' }}</strong> | Wali: <strong>{{ $murid->wali?->nama ?? 'Belum ditautkan' }}</strong>
                </p>
                @if($murid->sedangDitangguhkanTagihan() && $murid->alasan_penangguhan)
                    <p class="text-xs text-rose-700 font-semibold mt-1">{{ $murid->alasan_penangguhan }}</p>
                @elseif($murid->sedangDispensasiTagihan())
                    <p class="text-xs text-amber-800 mt-1">Catatan Dispensasi: {{ $murid->dispensasi_catatan }} (oleh {{ $murid->pemberiDispensasi?->nama ?? 'Admin' }})</p>
                @endif
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 w-full lg:w-auto shrink-0">
            <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.index', ['tab' => 'rekap_murid']) }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Kembali
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto justify-center min-h-[44px]" onclick="document.getElementById('modal-terbitkan-semester-murid').showModal()">
                Terbitkan Semester
            </x-komponen.ui.tombol>
            @if($posTerbukaPertama)
                <x-komponen.ui.tombol
                    varian="emerald"
                    ukuran="sm"
                    ikon="cash"
                    kelas="w-full sm:w-auto justify-center min-h-[44px]"
                    data-url="{{ route('admin.keuangan.tagihan.bayar_manual', $posTerbukaPertama['tagihan']->id) }}"
                    data-judul="{{ $posTerbukaPertama['tagihan']->judul_tagihan }}"
                    data-sisa="{{ $posTerbukaPertama['sisa_pos'] }}"
                    data-maks="{{ $posTerbukaPertama['total_sisa_fifo'] }}"
                    @click="bukaBayarLangsung($el.dataset.url, $el.dataset.judul, $el.dataset.sisa, $el.dataset.maks)"
                >
                    Catat Bayar TU
                </x-komponen.ui.tombol>
            @endif
            @if($murid->sedangDitangguhkanTagihan())
                <x-komponen.ui.tombol varian="amber" ukuran="sm" ikon="unlock" kelas="w-full sm:w-auto justify-center min-h-[44px]" onclick="document.getElementById('modal-dispensasi-detail').showModal()">
                    Beri Dispensasi
                </x-komponen.ui.tombol>
            @elseif($murid->sedangDispensasiTagihan())
                <form action="{{ route('admin.keuangan.tagihan.dispensasi.destroy', $murid->id) }}" method="POST" class="w-full sm:w-auto" onsubmit="return confirm('Cabut dispensasi dan evaluasi ulang status penangguhan murid ini?')">
                    @csrf
                    @method('DELETE')
                    <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="sm" ikon="lock" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Cabut Dispensasi
                    </x-komponen.ui.tombol>
                </form>
            @endif
            @if($murid->wali)
                <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.wa_pengingat_keluarga', $murid->wali->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="whatsapp" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    WA Wali
                </x-komponen.ui.tombol>
            @endif
        </div>
    </div>

    {{-- 4 KPI Murid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Kewajiban',
            'nilai'   => 'Rp ' . number_format($ringkasanMurid['total_kewajiban'], 0, ',', '.'),
            'subteks' => 'Akumulasi seluruh pos aktif',
            'warna'   => 'navy',
            'icon'    => 'document',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Telah Terbayar Sah',
            'nilai'   => 'Rp ' . number_format($ringkasanMurid['total_terbayar'], 0, ',', '.'),
            'subteks' => $ringkasanMurid['total_lunas'] . ' pos bulan berstatus lunas',
            'warna'   => 'emerald',
            'icon'    => 'check-circle',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Tunggakan Jatuh Tempo',
            'nilai'   => 'Rp ' . number_format($ringkasanMurid['total_tunggakan_berjalan'], 0, ',', '.'),
            'subteks' => $ringkasanMurid['total_tunggakan_berjalan'] > 0 ? 'Melewati tanggal jatuh tempo' : 'Tidak ada tunggakan lewat tempo',
            'warna'   => $ringkasanMurid['total_tunggakan_berjalan'] > 0 ? 'rose' : 'emerald',
            'icon'    => 'alert',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Sisa Kewajiban',
            'nilai'   => 'Rp ' . number_format($ringkasanMurid['total_belum_dibayar'], 0, ',', '.'),
            'subteks' => $ringkasanMurid['menunggu_konfirmasi'] . ' bukti menunggu verifikasi',
            'warna'   => $ringkasanMurid['total_belum_dibayar'] > 0 ? 'amber' : 'emerald',
            'icon'    => 'wallet',
        ])
    </div>

    {{-- Daftar Paket Tagihan Semester (Rincian 6 Bulan Carry-Over) --}}
    @forelse($daftarPaketSemester as $sem)
        @php $pkt = $sem['paket']; @endphp
        <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden">
            <div class="p-5 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-navy-100 text-navy-900 text-[10px] font-black uppercase">{{ $pkt->label_semester }}</span>
                        <span class="font-mono text-xs font-bold text-slate-500">#{{ $pkt->nomor_surat }}</span>
                        <span class="text-xs font-semibold text-slate-600">({{ $sem['bulan_lunas'] }}/{{ $sem['total_bulan_aktif'] }} bulan lunas)</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Periode: {{ $pkt->tanggal_mulai_semester?->translatedFormat('d M Y') ?? '-' }} s.d. {{ $pkt->tanggal_akhir_semester?->translatedFormat('d M Y') ?? '-' }}
                        | Rekening: <strong>{{ $pkt->entitasTujuan?->nama_bank ?? '-' }} {{ $pkt->entitasTujuan?->nomor_rekening ?? '' }}</strong>
                    </p>
                </div>
                <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.paket_semester.cetak', $pkt->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Cetak Kartu Semester
                </x-komponen.ui.tombol>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50/80 text-[10px] font-bold uppercase text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3">Bulan</th>
                            <th class="px-4 py-3">Jatuh Tempo</th>
                            <th class="px-4 py-3 text-right">Tagihan Pokok</th>
                            <th class="px-4 py-3 text-right">Tunggakan Lalu</th>
                            <th class="px-4 py-3 text-right">Total Tagihan</th>
                            <th class="px-4 py-3 text-right">Terbayar</th>
                            <th class="px-4 py-3 text-right">Sisa Bulan</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($sem['daftar_bulan'] as $bln)
                            @php
                                $pos = $bln['tagihan'];
                                $badgeW = match($bln['status_visual']) {
                                    'lunas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'menunggak' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'menunggu_konfirmasi' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'terpotong_muka' => 'bg-sky-50 text-sky-700 border-sky-200',
                                    'dicicil' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    default => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-bold text-slate-900">
                                    {{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}
                                    <span class="block text-[10px] font-mono text-slate-400">#{{ $pos->nomor_tagihan }}</span>
                                </td>
                                <td class="px-4 py-3 font-mono {{ $bln['is_lewat_tempo'] ? 'text-rose-600 font-bold' : 'text-slate-600' }}">{{ $pos->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-mono {{ ($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0) ? 'text-rose-600 font-bold' : 'text-slate-400' }}">
                                    {{ ($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0) ? '+ Rp ' . number_format($bln['tunggakan_sebelumnya'], 0, ',', '.') : 'Rp 0' }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold">
                                    Rp {{ number_format($bln['sisa_bulan_ini'] > 0 ? $bln['total_harus_dibayar'] : 0, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-emerald-700">Rp {{ number_format($bln['terbayar'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-mono font-bold {{ $bln['sisa_bulan_ini'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($bln['sisa_bulan_ini'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeW }}">{{ $bln['label_visual'] }}</span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    @if($bln['aktif'] && $bln['sisa_bulan_ini'] > 0)
                                        <x-komponen.ui.tombol
                                            varian="emerald"
                                            ukuran="xs"
                                            ikon="cash"
                                            data-url="{{ route('admin.keuangan.tagihan.bayar_manual', $pos->id) }}"
                                            data-judul="{{ $pos->judul_tagihan }}"
                                            data-sisa="{{ $bln['total_harus_dibayar'] }}"
                                            data-maks="{{ $sem['sisa_semester'] }}"
                                            @click="bukaBayarLangsung($el.dataset.url, $el.dataset.judul, $el.dataset.sisa, $el.dataset.maks)"
                                        >
                                            Bayar TU
                                        </x-komponen.ui.tombol>
                                    @else
                                        <span class="text-[11px] font-bold text-emerald-700">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards (Mandatory Table-to-Card) --}}
            <div class="block md:hidden p-4 space-y-3 bg-slate-50/50">
                @foreach($sem['daftar_bulan'] as $bln)
                    @php
                        $pos = $bln['tagihan'];
                        $badgeW = match($bln['status_visual']) {
                            'lunas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'menunggak' => 'bg-rose-50 text-rose-700 border-rose-200',
                            'menunggu_konfirmasi' => 'bg-amber-50 text-amber-800 border-amber-200',
                            'terpotong_muka' => 'bg-sky-50 text-sky-700 border-sky-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 space-y-2.5 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="font-bold text-slate-900 text-sm">{{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}</div>
                                <div class="text-[11px] text-slate-500">Jatuh tempo: {{ $pos->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $badgeW }} shrink-0">{{ $bln['label_visual'] }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                            <div>
                                <span class="text-[10px] text-slate-500 block">Pokok</span>
                                <span class="font-mono font-bold">Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] text-slate-500 block">Terbayar</span>
                                <span class="font-mono font-bold text-emerald-700">Rp {{ number_format($bln['terbayar'], 0, ',', '.') }}</span>
                            </div>
                            @if($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0)
                                <div class="col-span-2 flex justify-between text-rose-700 font-bold pt-1 border-t border-slate-200">
                                    <span>Tunggakan Lalu</span>
                                    <span class="font-mono">+ Rp {{ number_format($bln['tunggakan_sebelumnya'], 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="col-span-2 flex justify-between pt-1 border-t border-slate-200">
                                <span class="font-semibold text-slate-600">Sisa Bulan</span>
                                <span class="font-mono font-black {{ $bln['sisa_bulan_ini'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($bln['sisa_bulan_ini'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                        @if($bln['aktif'] && $bln['sisa_bulan_ini'] > 0)
                            <x-komponen.ui.tombol
                                varian="emerald"
                                ukuran="md"
                                ikon="cash"
                                kelas="w-full justify-center min-h-[44px]"
                                data-url="{{ route('admin.keuangan.tagihan.bayar_manual', $pos->id) }}"
                                data-judul="{{ $pos->judul_tagihan }}"
                                data-sisa="{{ $bln['total_harus_dibayar'] }}"
                                data-maks="{{ $sem['sisa_semester'] }}"
                                @click="bukaBayarLangsung($el.dataset.url, $el.dataset.judul, $el.dataset.sisa, $el.dataset.maks)"
                            >
                                Catat Bayar TU
                            </x-komponen.ui.tombol>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="bg-white border border-surface-border rounded-3xl p-8 text-center space-y-3">
            <p class="text-sm font-bold text-slate-900">Murid ini belum memiliki paket tagihan semester.</p>
            <x-komponen.ui.tombol varian="primary" ukuran="md" ikon="plus" onclick="document.getElementById('modal-terbitkan-semester-murid').showModal()" kelas="min-h-[44px]">
                Terbitkan Tagihan Semester Sekarang
            </x-komponen.ui.tombol>
        </div>
    @endforelse

    {{-- Riwayat Transaksi Pembayaran & Alokasi FIFO --}}
    <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden">
        <div class="p-5 bg-slate-50 border-b border-slate-200">
            <h2 class="text-sm font-black text-slate-900">Riwayat Pembayaran &amp; Alokasi Lintas Bulan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Seluruh bukti transfer orang tua, pembayaran langsung TU, rincian potongan bulan otomatis, dan tautan BKU.</p>
        </div>

        @if($riwayatPembayaran->isEmpty())
            <div class="p-8 text-center text-xs text-slate-500">Belum ada riwayat transaksi pembayaran untuk murid ini.</div>
        @else
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50/80 text-[10px] font-bold uppercase text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3">Transaksi</th>
                            <th class="px-4 py-3">Rincian Alokasi Bulan (FIFO)</th>
                            <th class="px-4 py-3 text-right">Nominal Sah</th>
                            <th class="px-4 py-3">Status &amp; BKU</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($riwayatPembayaran as $rw)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-mono font-bold text-slate-900">#{{ $rw->nomor_transaksi_bayar }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $rw->tanggal_bayar?->translatedFormat('d M Y') }} | {{ $rw->bank_pengirim ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($rw->alokasiPembayaran->isNotEmpty())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($rw->alokasiPembayaran->sortBy('urutan_alokasi') as $al)
                                                <span class="px-2 py-0.5 rounded-md bg-sky-50 border border-sky-200 text-sky-900 text-[10px] font-bold">
                                                    {{ $al->tagihan?->judul_tagihan ?? 'Bulan' }}: Rp {{ number_format((float) $al->nominal_dialokasikan, 0, ',', '.') }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-slate-700">{{ $rw->tagihan?->judul_tagihan }}</span>
                                    @endif
                                    @if($rw->catatan_admin)
                                        <div class="text-[11px] text-slate-500 mt-1">{{ $rw->catatan_admin }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right font-mono font-black text-slate-900">
                                    Rp {{ number_format((float) $rw->nominal_bayar, 0, ',', '.') }}
                                    @if($rw->nominal_diajukan && abs((float) $rw->nominal_diajukan - (float) $rw->nominal_bayar) >= 1)
                                        <div class="text-[10px] font-normal text-amber-700">Diajukan: Rp {{ number_format((float) $rw->nominal_diajukan, 0, ',', '.') }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($rw->status === 'diterima')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui Sah</span>
                                        @if($rw->transaksiKas)
                                            <div class="text-[10px] font-mono text-slate-500 mt-0.5">Kas #{{ $rw->transaksiKas->nomor_transaksi }}</div>
                                        @endif
                                        @if((float) ($rw->nominal_kelebihan_refund ?? 0) > 0)
                                            @if($rw->status_refund === 'sudah_dikembalikan')
                                                <div class="mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-800 border border-sky-200">
                                                    Refund Lunas: Rp {{ number_format((float) $rw->nominal_kelebihan_refund, 0, ',', '.') }}
                                                </div>
                                                @if($rw->transaksiKasRefund)
                                                    <div class="text-[10px] font-mono text-slate-500">Kas Keluar #{{ $rw->transaksiKasRefund->nomor_transaksi }}</div>
                                                @endif
                                            @else
                                                <div class="mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-200">
                                                    Perlu Refund: Rp {{ number_format((float) $rw->nominal_kelebihan_refund, 0, ',', '.') }}
                                                </div>
                                            @endif
                                        @endif
                                    @elseif($rw->status === 'ditolak')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Menunggu Verifikasi</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @php
                                        $payloadRefundRw = [
                                            'id' => $rw->id,
                                            'nomor_transaksi' => $rw->nomor_transaksi_bayar,
                                            'nominal_refund' => (float) ($rw->nominal_kelebihan_refund ?? 0),
                                            'refund_catatan' => $rw->refund_catatan,
                                            'url_selesai' => route('admin.keuangan.tagihan.cicilan.selesaikan_refund', $rw->id),
                                        ];
                                    @endphp
                                    <div class="inline-flex flex-wrap justify-end items-center gap-1.5">
                                        @if($rw->status === 'diterima' && $rw->status_refund === 'perlu_dikembalikan' && (float) ($rw->nominal_kelebihan_refund ?? 0) > 0)
                                            <x-komponen.ui.tombol varian="primary" ukuran="xs" ikon="check" data-payload="{{ json_encode($payloadRefundRw) }}" @click="bukaModalRefund(JSON.parse($el.dataset.payload))">
                                                Selesaikan Refund
                                            </x-komponen.ui.tombol>
                                        @endif
                                        @if($rw->file_bukti_bayar && ! str_contains($rw->file_bukti_bayar, 'manual'))
                                            <x-komponen.ui.tombol tautan="{{ asset('storage/' . $rw->file_bukti_bayar) }}" target="_blank" varian="secondary" ukuran="xs" ikon="eye">
                                                Bukti
                                            </x-komponen.ui.tombol>
                                        @endif
                                        @if($rw->status === 'diterima')
                                            <form action="{{ route('admin.keuangan.tagihan.cicilan.batalkan', $rw->id) }}" method="POST" onsubmit="return confirm('Batalkan persetujuan pembayaran ini? Seluruh alokasi bulan, paket otomatis, dan jurnal kas akan direversi.')">
                                                @csrf
                                                <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="xs" ikon="refresh">
                                                    Batalkan
                                                </x-komponen.ui.tombol>
                                            </form>
                                        @elseif($rw->status === 'menunggu_konfirmasi')
                                            <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.index', ['tab' => 'antrean']) }}" varian="primary" ukuran="xs" ikon="check">
                                                Verifikasi
                                            </x-komponen.ui.tombol>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="block md:hidden p-4 space-y-3 bg-slate-50/50">
                @foreach($riwayatPembayaran as $rw)
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 space-y-2.5 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="font-mono font-bold text-slate-900">#{{ $rw->nomor_transaksi_bayar }}</div>
                                <div class="text-[11px] text-slate-500">{{ $rw->tanggal_bayar?->format('d/m/Y') }} | {{ $rw->bank_pengirim ?? '-' }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $rw->status === 'diterima' ? 'bg-emerald-50 text-emerald-700' : ($rw->status === 'ditolak' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-800') }}">
                                {{ ucfirst(str_replace('_', ' ', $rw->status)) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Nominal Sah</span>
                            <span class="font-mono font-black">Rp {{ number_format((float) $rw->nominal_bayar, 0, ',', '.') }}</span>
                        </div>
                        @if($rw->alokasiPembayaran->isNotEmpty())
                            <div class="flex flex-wrap gap-1">
                                @foreach($rw->alokasiPembayaran->sortBy('urutan_alokasi') as $al)
                                    <span class="px-2 py-0.5 rounded-md bg-sky-50 border border-sky-200 text-sky-900 text-[10px] font-bold">
                                        {{ $al->tagihan?->judul_tagihan ?? 'Bulan' }}: Rp {{ number_format((float) $al->nominal_dialokasikan, 0, ',', '.') }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                        @if((float) ($rw->nominal_kelebihan_refund ?? 0) > 0)
                            <div class="p-2.5 rounded-xl border text-[11px] {{ $rw->status_refund === 'sudah_dikembalikan' ? 'bg-sky-50 border-sky-200 text-sky-900' : 'bg-rose-50 border-rose-200 text-rose-900' }}">
                                <span class="font-bold">{{ $rw->status_refund === 'sudah_dikembalikan' ? 'Refund Sudah Dikembalikan' : 'Kelebihan Perlu Dikembalikan (Refund)' }}:</span>
                                <span class="font-mono font-black">Rp {{ number_format((float) $rw->nominal_kelebihan_refund, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($rw->status === 'diterima')
                            @php
                                $payloadRefundMob = [
                                    'id' => $rw->id,
                                    'nomor_transaksi' => $rw->nomor_transaksi_bayar,
                                    'nominal_refund' => (float) ($rw->nominal_kelebihan_refund ?? 0),
                                    'refund_catatan' => $rw->refund_catatan,
                                    'url_selesai' => route('admin.keuangan.tagihan.cicilan.selesaikan_refund', $rw->id),
                                ];
                            @endphp
                            <div class="flex flex-col gap-2">
                                @if($rw->status_refund === 'perlu_dikembalikan' && (float) ($rw->nominal_kelebihan_refund ?? 0) > 0)
                                    <x-komponen.ui.tombol varian="primary" ukuran="md" ikon="check" kelas="w-full justify-center min-h-[44px]" data-payload="{{ json_encode($payloadRefundMob) }}" @click="bukaModalRefund(JSON.parse($el.dataset.payload))">
                                        Selesaikan Refund
                                    </x-komponen.ui.tombol>
                                @endif
                                <form action="{{ route('admin.keuangan.tagihan.cicilan.batalkan', $rw->id) }}" method="POST" onsubmit="return confirm('Batalkan persetujuan pembayaran ini? Seluruh alokasi bulan, paket otomatis, dan jurnal kas akan direversi.')">
                                    @csrf
                                    <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="md" ikon="refresh" kelas="w-full justify-center min-h-[44px]">
                                        Batalkan &amp; Rollback
                                    </x-komponen.ui.tombol>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Modal Catat Pembayaran Langsung TU --}}
    <x-komponen.ui.modal-operasional
        id="modal-bayar-langsung"
        judul="Catat Pembayaran Langsung Tata Usaha"
        subjudul="Otomatis terverifikasi sah, alokasi FIFO lintas bulan, dan masuk BKU"
        ikon="cash"
        warnaIkon="emerald"
        lebar="lg"
    >
        <form :action="posBayarUrl" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs space-y-1">
                <div class="flex justify-between">
                    <span class="text-slate-500">Pos Awal</span>
                    <span class="font-bold text-slate-900" x-text="posBayarJudul"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Total Sisa Terbuka Saat Ini</span>
                    <span class="font-mono font-black text-emerald-700" x-text="'Rp ' + Number(posBayarMaks || 0).toLocaleString('id-ID')"></span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Nominal Diterima (Rp) *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-emerald-700">Rp</span>
                        <input type="hidden" name="nominal_dibayar" :value="posBayarNominal">
                        <input type="text" inputmode="numeric" autocomplete="off" required
                               :value="window.formatAngkaId(posBayarNominal)"
                               @input="posBayarNominal = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(posBayarNominal)"
                               placeholder="500.000"
                               class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-black">
                    </div>
                    <p class="text-[10px] text-slate-500 mt-1">Jika melebihi sisa saat ini, pilih perpanjang maks. +1 semester atau catat sebagai Pengembalian Dana (Refund).</p>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Tanggal Bayar *</label>
                    <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required
                           class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs font-semibold">
                </div>
            </div>

            {{-- Panel Mitigasi Kelebihan Pembayaran Langsung TU --}}
            <div x-show="posBayarAdaKelebihan" class="p-4 rounded-2xl bg-amber-50 border border-amber-300 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="font-black text-amber-950">Kelebihan Pembayaran: <span class="font-mono text-rose-700" x-text="formatRp(posBayarKelebihan)"></span></span>
                    <template x-if="muridIsKelasAkhir">
                        <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-900 text-[10px] font-black">Murid Tingkat Akhir</span>
                    </template>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <label class="flex items-start gap-2.5 p-3 rounded-xl border cursor-pointer"
                           :class="posBayarModeKelebihan === 'perpanjang_periode' ? 'bg-white border-indigo-500 ring-1 ring-indigo-500' : 'bg-white/60 border-amber-200'">
                        <input type="radio" name="mode_kelebihan" value="perpanjang_periode" x-model="posBayarModeKelebihan" class="mt-0.5 text-indigo-600">
                        <div class="text-xs">
                            <div class="font-black text-slate-900">Potong Bulan Berikutnya</div>
                            <p class="text-[11px] text-slate-600 mt-0.5">Otomatis maks. +1 semester (maks. <span class="font-mono font-bold" x-text="formatRp(posBayarMaksPerpanjangan)"></span>).</p>
                        </div>
                    </label>
                    <label class="flex items-start gap-2.5 p-3 rounded-xl border cursor-pointer"
                           :class="posBayarModeKelebihan === 'refund' ? 'bg-white border-rose-500 ring-1 ring-rose-500' : 'bg-white/60 border-amber-200'">
                        <input type="radio" name="mode_kelebihan" value="refund" x-model="posBayarModeKelebihan" class="mt-0.5 text-rose-600">
                        <div class="text-xs">
                            <div class="font-black text-slate-900">Catat Refund (Dikembalikan)</div>
                            <p class="text-[11px] text-slate-600 mt-0.5">Lunasi pas sisa tagihan tanpa semester baru; selisih masuk antrean Refund.</p>
                        </div>
                    </label>
                </div>

                <template x-if="posBayarModeKelebihan === 'perpanjang_periode' && posBayarMelebihiBatasSemester">
                    <div class="p-2.5 rounded-xl bg-rose-100 border border-rose-300 text-[11px] text-rose-950 font-semibold">
                        Kelebihan melampaui batas maksimal +1 semester (<span class="font-mono font-black" x-text="formatRp(posBayarMaksPerpanjangan)"></span>). Alihkan ke mode <strong>Refund</strong> atau periksa nominal.
                    </div>
                </template>

                <div x-show="posBayarModeKelebihan === 'refund'">
                    <label class="block text-[10px] font-bold uppercase text-rose-900 mb-1">Catatan Refund (Opsional)</label>
                    <input type="text" name="catatan_refund" x-model="posBayarCatatanRefund" placeholder="Misal: Kembalikan tunai / transfer balik ke wali..."
                           class="w-full px-3 py-2 min-h-[40px] rounded-xl border border-rose-300 bg-white text-xs">
                </div>

                <label class="flex items-start gap-2.5 p-2.5 rounded-xl bg-rose-50 border border-rose-200 cursor-pointer">
                    <input type="checkbox" name="konfirmasi_kelebihan" value="1" x-model="posBayarKonfirmasiGanda" class="mt-0.5 rounded border-rose-400 text-rose-600">
                    <span class="text-xs font-bold text-rose-950">
                        Saya mengonfirmasi nominal <span class="font-mono underline" x-text="formatRp(posBayarNominal)"></span> dan penanganan kelebihannya sudah sesuai uang yang diterima.
                    </span>
                </label>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Metode Pembayaran</label>
                <input type="text" name="bank_pengirim" value="Tunai di Kantor TU"
                       class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Catatan Verifikasi (Opsional)</label>
                <textarea name="catatan_admin" rows="2" placeholder="Contoh: Dibayar tunai oleh orang tua di ruang TU..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                <x-komponen.ui.tombol varian="secondary" ukuran="md" onclick="document.getElementById('modal-bayar-langsung').close()" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Batal
                </x-komponen.ui.tombol>
                <button type="submit" :disabled="!posBayarBisaSimpan"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[44px] w-full sm:w-auto rounded-xl text-xs font-bold text-white transition-all cursor-pointer disabled:opacity-45 disabled:cursor-not-allowed"
                        :class="posBayarAdaKelebihan && posBayarModeKelebihan === 'refund' ? 'bg-rose-600 hover:bg-rose-700' : 'bg-emerald-600 hover:bg-emerald-700'">
                    <x-komponen.ikon nama="check" kelas="w-4 h-4 shrink-0" />
                    <span x-text="posBayarAdaKelebihan && posBayarModeKelebihan === 'refund' ? 'Simpan & Catat Refund' : 'Simpan & Alokasi FIFO'"></span>
                </button>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

    {{-- Modal Selesaikan Refund pada Detail Murid --}}
    <x-komponen.ui.modal-operasional
        id="modal-selesaikan-refund-detail"
        judul="Selesaikan Pengembalian Dana (Refund)"
        subjudul="Otomatis mencatat Kas Keluar BKU dan mengirim notifikasi ke orang tua"
        ikon="wallet"
        warnaIkon="rose"
        lebar="md"
    >
        <form :action="refundItem?.url_selesai || '#'" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf
            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs space-y-1">
                <div class="flex justify-between">
                    <span class="text-rose-800">No. Transaksi</span>
                    <strong class="font-mono text-rose-950" x-text="'#' + (refundItem?.nomor_transaksi || '-')"></strong>
                </div>
                <div class="flex justify-between pt-1 border-t border-rose-200">
                    <span class="font-bold text-rose-900">Nominal Refund</span>
                    <strong class="font-mono text-sm font-black text-rose-700" x-text="formatRp(refundItem?.nominal_refund || 0)"></strong>
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Tanggal Pengembalian *</label>
                <input type="date" name="tanggal_refund" x-model="refundTanggal" max="{{ date('Y-m-d') }}" required
                       class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs font-semibold">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Catatan / Bukti Transfer Balik *</label>
                <textarea name="catatan_refund" x-model="refundCatatan" rows="3" required
                          placeholder="Contoh: Ditransfer kembali ke rekening orang tua..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
            </div>
            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                <x-komponen.ui.tombol varian="secondary" ukuran="md" onclick="document.getElementById('modal-selesaikan-refund-detail').close()" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="md" ikon="check" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Konfirmasi Refund &amp; Catat Kas Keluar
                </x-komponen.ui.tombol>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

    {{-- Modal Beri Dispensasi --}}
    <x-komponen.ui.modal-operasional
        id="modal-dispensasi-detail"
        judul="Berikan Dispensasi Akses Sementara"
        subjudul="Murid dapat kembali mengakses portal belajar hingga tanggal batas dispensasi"
        ikon="unlock"
        warnaIkon="amber"
        lebar="md"
        :formAction="route('admin.keuangan.tagihan.dispensasi.store', $murid->id)"
        teksSubmit="Aktifkan Dispensasi"
        varianSubmit="primary"
    >
        <div class="p-5 sm:p-6 space-y-4">
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Berlaku Hingga Tanggal *</label>
                <input type="date" name="dispensasi_hingga" value="{{ now()->addDays(14)->toDateString() }}" min="{{ date('Y-m-d') }}" required
                       class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs font-semibold">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Alasan / Kesepakatan Dispensasi *</label>
                <textarea name="dispensasi_catatan" rows="3" required placeholder="Contoh: Orang tua berkomitmen melunasi pada tanggal gajian akhir bulan..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
            </div>
        </div>
    </x-komponen.ui.modal-operasional>

    {{-- Modal Terbitkan Semester Khusus Murid Ini --}}
    <x-komponen.ui.modal-operasional
        id="modal-terbitkan-semester-murid"
        judul="Terbitkan Tagihan Semester Murid"
        subjudul="{{ $murid->nama_lengkap }} (Dibagi otomatis menjadi 6 bulan)"
        ikon="calendar"
        warnaIkon="navy"
        lebar="lg"
        :formAction="route('admin.keuangan.tagihan.paket_semester.store')"
        teksSubmit="Terbitkan 6 Pos Bulanan"
        varianSubmit="primary"
    >
        <div class="p-5 sm:p-6 space-y-4">
            <input type="hidden" name="mode_target" value="murid">
            <input type="hidden" name="murid_id" value="{{ $murid->id }}">
            <input type="hidden" name="mode_nominal" value="per_bulan">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <x-komponen.ui.dropdown-searchable
                    name="tahun_ajaran_id"
                    label="Tahun Ajaran"
                    :opsi="$opsiTahunAjaran"
                    :value="$tahunAjaranAktif ? (string) $tahunAjaranAktif->id : ''"
                    ukuran="md"
                />
                <x-komponen.ui.dropdown-searchable
                    name="semester"
                    label="Semester"
                    :opsi="['ganjil' => 'Semester Ganjil (Jul - Des)', 'genap' => 'Semester Genap (Jan - Jun)']"
                    value="ganjil"
                    ukuran="md"
                    :required="true"
                />
            </div>

            <x-komponen.ui.dropdown-searchable
                name="entitas_tujuan_id"
                label="Rekening Tujuan Pembayaran"
                :opsi="$opsiEntitas"
                :value="$daftarEntitas->first()?->id ? (string) $daftarEntitas->first()->id : ''"
                ukuran="md"
                :required="true"
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Nominal Per Bulan (Rp) *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-slate-500">Rp</span>
                        <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal_per_bulan" value="500.000" placeholder="500.000" required
                               class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-black">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Tanggal Jatuh Tempo (1-28)</label>
                    <input type="number" name="hari_jatuh_tempo" value="10" min="1" max="28"
                           class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-bold">
                </div>
            </div>
        </div>
    </x-komponen.ui.modal-operasional>

</div>
@endsection

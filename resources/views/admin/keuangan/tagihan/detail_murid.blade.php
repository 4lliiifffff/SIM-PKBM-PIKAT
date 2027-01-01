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
    $opsiTahunAjaran = $daftarTahunAjaran->mapWithKeys(fn ($ta) => [(string) $ta->id => $ta->nama . ($ta->is_aktif ? ' (Aktif)' : '')])->all();
    $opsiEntitas = $daftarEntitas->mapWithKeys(fn ($e) => [
        (string) $e->id => [
            'value' => (string) $e->id,
            'label' => $e->nama_entitas . ' - ' . $e->nama_bank,
            'subtext' => $e->nomor_rekening,
        ],
    ])->all();
    $opsiKantongOpsional = [['value' => '', 'label' => 'Otomatis Sesuai Rekening / Default Kas', 'subtext' => 'Pemetaan otomatis']];
    foreach ($daftarKantongKas ?? collect() as $ktg) {
        $opsiKantongOpsional[] = [
            'value' => (string) $ktg->id,
            'label' => $ktg->nama,
            'subtext' => $ktg->nomor_rekening ? ($ktg->label_kelompok . ' - ' . $ktg->nomor_rekening) : $ktg->label_kelompok,
        ];
    }

    $posTerbukaPertama = $posTerbuka->first();
    $muridIsKelasAkhir = \App\Services\Keuangan\LayananTagihanSemester::deteksiTingkatAkhir($murid);
    $petaMetaPos = $posTerbuka->mapWithKeys(fn (array $item) => [
        route('admin.keuangan.tagihan.bayar_manual', $item['tagihan']->id) => [
            'maks_perpanjangan' => (float) ($item['proyeksi_berikutnya']['maks_nominal_perpanjangan'] ?? 0),
            'refund_only' => (bool) ($item['proyeksi_berikutnya']['refund_only'] ?? false),
        ],
    ])->all();
    $tabDefault = ($daftarPaketSemester3Bln ?? collect())->isNotEmpty() ? 'semester' : (($daftarPaketSpp6Bln ?? collect())->isNotEmpty() ? 'spp' : 'riwayat');
@endphp

<div x-data="{
    tabAktif: '{{ $tabDefault }}',
    terbitTipe: 'semester',
    posBayarUrl: @js($posTerbukaPertama ? route('admin.keuangan.tagihan.bayar_manual', $posTerbukaPertama['tagihan']->id) : '#'),
    posBayarNominal: {{ $posTerbukaPertama ? (int) $posTerbukaPertama['sisa_pos'] : 0 }},
    posBayarMaks: {{ $posTerbukaPertama ? (int) $posTerbukaPertama['total_sisa_fifo'] : 0 }},
    posBayarMaksPerpanjangan: {{ $posTerbukaPertama ? (int) ($posTerbukaPertama['proyeksi_berikutnya']['maks_nominal_perpanjangan'] ?? 0) : 0 }},
    posBayarRefundOnly: {{ $posTerbukaPertama && !empty($posTerbukaPertama['proyeksi_berikutnya']['refund_only']) ? 'true' : 'false' }},
    posBayarJudul: @js($posTerbukaPertama ? $posTerbukaPertama['tagihan']->judul_tagihan : ''),
    muridIsKelasAkhir: {{ $muridIsKelasAkhir ? 'true' : 'false' }},
    petaMetaPos: @js($petaMetaPos),
    posBayarModeKelebihan: '{{ $muridIsKelasAkhir ? 'refund' : 'perpanjang_periode' }}',
    posBayarKonfirmasiGanda: false,
    posBayarCatatanRefund: '',
    refundItem: null,
    refundTanggal: '{{ date('Y-m-d') }}',
    refundCatatan: '',
    bukaBayarLangsung(url, judul, sisaPos, totalFifo) {
        const meta = this.petaMetaPos[url] || { maks_perpanjangan: 0, refund_only: false };
        this.posBayarUrl = url;
        this.posBayarJudul = judul;
        this.posBayarNominal = Math.round(Number(sisaPos || 0));
        this.posBayarMaks = Math.round(Number(totalFifo || sisaPos || 0));
        this.posBayarMaksPerpanjangan = Math.round(Number(meta.maks_perpanjangan || 0));
        this.posBayarRefundOnly = Boolean(meta.refund_only);
        this.posBayarModeKelebihan = (this.posBayarRefundOnly || this.muridIsKelasAkhir) ? 'refund' : 'perpanjang_periode';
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
    get posBayarKelebihan() { return Math.max(0, Math.round(Number(this.posBayarNominal || 0) - Number(this.posBayarMaks || 0))); },
    get posBayarAdaKelebihan() { return this.posBayarKelebihan > 0; },
    get posBayarBisaSimpan() {
        if (Number(this.posBayarNominal || 0) <= 0) return false;
        if (this.posBayarAdaKelebihan && !this.posBayarKonfirmasiGanda) return false;
        return true;
    },
    formatRp(angka) { return 'Rp ' + Number(angka || 0).toLocaleString('id-ID'); }
}" class="space-y-5">

    {{-- Header Murid --}}
    <div class="bg-white border border-slate-200 rounded-3xl p-5 sm:p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-xl font-black text-slate-900">{{ $murid->nama_lengkap }}</h1>
                @if($murid->sedangDitangguhkanTagihan())
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-200">Akun Ditangguhkan</span>
                @elseif($murid->sedangDispensasiTagihan())
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-200">Dispensasi s.d. {{ $murid->dispensasi_hingga?->format('d/m/Y') }}</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Akses Aktif</span>
                @endif
            </div>
            <p class="text-xs text-slate-600">{{ $murid->program_pendidikan }} (Kls {{ $murid->tingkat_kelas ?? '-' }}) | NISN: <strong class="font-mono">{{ $murid->nisn ?? '-' }}</strong> | Wali: <strong>{{ $murid->wali?->nama ?? '-' }}</strong></p>
            @if($murid->sedangDitangguhkanTagihan() && $murid->alasan_penangguhan)
                <p class="text-xs text-rose-700 font-semibold">{{ $murid->alasan_penangguhan }}</p>
            @endif
        </div>

        <div class="flex flex-col sm:flex-row sm:flex-wrap gap-2 w-full lg:w-auto shrink-0">
            <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.index', ['tab' => 'rekap_murid']) }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto">Kembali</x-komponen.ui.tombol>
            <x-komponen.ui.tombol varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto" onclick="document.getElementById('modal-terbitkan-semester-murid').showModal()">Terbitkan Paket</x-komponen.ui.tombol>
            @if($posTerbukaPertama)
                <x-komponen.ui.tombol varian="emerald" ukuran="sm" ikon="cash" kelas="w-full sm:w-auto"
                    data-url="{{ route('admin.keuangan.tagihan.bayar_manual', $posTerbukaPertama['tagihan']->id) }}"
                    data-judul="{{ $posTerbukaPertama['tagihan']->judul_tagihan }}"
                    data-sisa="{{ $posTerbukaPertama['sisa_pos'] }}"
                    data-maks="{{ $posTerbukaPertama['total_sisa_fifo'] }}"
                    @click="bukaBayarLangsung($el.dataset.url, $el.dataset.judul, $el.dataset.sisa, $el.dataset.maks)">
                    Catat Bayar TU
                </x-komponen.ui.tombol>
            @endif
            @if($murid->sedangDitangguhkanTagihan())
                <x-komponen.ui.tombol varian="amber" ukuran="sm" ikon="unlock" kelas="w-full sm:w-auto" onclick="document.getElementById('modal-dispensasi-detail').showModal()">Beri Dispensasi</x-komponen.ui.tombol>
            @elseif($murid->sedangDispensasiTagihan())
                <form action="{{ route('admin.keuangan.tagihan.dispensasi.destroy', $murid->id) }}" method="POST" class="w-full sm:w-auto">
                    @csrf @method('DELETE')
                    <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="sm" ikon="lock" kelas="w-full sm:w-auto">Cabut Dispensasi</x-komponen.ui.tombol>
                </form>
            @endif
        </div>
    </div>

    {{-- 4 KPI Ringkas --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div class="p-4 rounded-2xl bg-white border border-slate-200"><span class="text-[10px] font-bold uppercase text-slate-500 block">Total Kewajiban</span><span class="text-lg font-black font-mono text-slate-900">Rp {{ number_format($ringkasanMurid['total_kewajiban'], 0, ',', '.') }}</span></div>
        <div class="p-4 rounded-2xl bg-white border border-slate-200"><span class="text-[10px] font-bold uppercase text-emerald-600 block">Terbayar Sah</span><span class="text-lg font-black font-mono text-emerald-700">Rp {{ number_format($ringkasanMurid['total_terbayar'], 0, ',', '.') }}</span></div>
        <div class="p-4 rounded-2xl bg-white border border-slate-200"><span class="text-[10px] font-bold uppercase text-rose-600 block">Tunggakan Jatuh Tempo</span><span class="text-lg font-black font-mono text-rose-700">Rp {{ number_format($ringkasanMurid['total_tunggakan_berjalan'], 0, ',', '.') }}</span></div>
        <div class="p-4 rounded-2xl bg-white border border-slate-200"><span class="text-[10px] font-bold uppercase text-slate-500 block">Sisa Kewajiban</span><span class="text-lg font-black font-mono text-slate-900">Rp {{ number_format($ringkasanMurid['total_belum_dibayar'], 0, ',', '.') }}</span></div>
    </div>

    {{-- Navigasi 3 Tab Bersih --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-1.5 shadow-xs flex flex-wrap gap-1.5">
        <button type="button" @click="tabAktif = 'semester'" :class="tabAktif === 'semester' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] cursor-pointer">
            Tagihan Semester (3 Bln: 50/25/25) ({{ ($daftarPaketSemester3Bln ?? collect())->count() }})
        </button>
        <button type="button" @click="tabAktif = 'spp'" :class="tabAktif === 'spp' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] cursor-pointer">
            Tagihan SPP (6 Bln) ({{ ($daftarPaketSpp6Bln ?? collect())->count() }})
        </button>
        <button type="button" @click="tabAktif = 'riwayat'" :class="tabAktif === 'riwayat' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] cursor-pointer">
            Riwayat &amp; Pembayaran ({{ $riwayatPembayaran->count() }})
        </button>
    </div>

    {{-- TAB 1: TAGIHAN SEMESTER 3 BULAN (50% / 25% / 25%) --}}
    <div x-show="tabAktif === 'semester'" class="space-y-4">
        @forelse($daftarPaketSemester3Bln ?? collect() as $sem)
            @php $pkt = $sem['paket']; @endphp
            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-navy-50 text-navy-900 border border-navy-200">50% / 25% / 25%</span>
                            <h2 class="text-sm font-black text-slate-900">{{ $pkt->label_semester }} <span class="font-mono font-normal text-slate-500">#{{ $pkt->nomor_surat }}</span></h2>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $sem['bulan_lunas'] }}/{{ $sem['total_bulan_aktif'] }} angsuran lunas | Sisa Rp {{ number_format($sem['sisa_semester'], 0, ',', '.') }}</p>
                    </div>
                    <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.paket_semester.cetak', $pkt->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto">Cetak Kartu</x-komponen.ui.tombol>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                    @foreach($sem['daftar_bulan'] as $bln)
                        @php $tPos = $bln['tagihan']; @endphp
                        <div class="p-4 rounded-2xl border {{ $bln['status_visual'] === 'lunas' ? 'border-emerald-200 bg-emerald-50/30' : ($bln['status_visual'] === 'menunggak' ? 'border-rose-300 bg-rose-50/30' : 'border-slate-200 bg-slate-50/50') }} flex flex-col justify-between gap-3 text-xs">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="font-black text-slate-900">Bulan {{ $bln['nomor_urut'] }}: {{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}</span>
                                    <span class="px-2 py-0.5 rounded bg-navy-900 text-white text-[10px] font-black">{{ (int) ($bln['persentase_angsuran'] ?? 0) }}%</span>
                                </div>
                                <div class="text-[11px] text-slate-500">Jatuh tempo {{ $tPos->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</div>
                                <div class="font-mono space-y-0.5 pt-2 border-t border-slate-200/70">
                                    <div class="flex justify-between"><span class="font-sans text-slate-500">Pokok:</span><span class="font-bold">Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</span></div>
                                    @if($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0)
                                        <div class="flex justify-between text-rose-700"><span class="font-sans">Tumpukan Lalu:</span><span class="font-bold">+Rp {{ number_format($bln['tunggakan_sebelumnya'], 0, ',', '.') }}</span></div>
                                    @endif
                                    <div class="flex justify-between text-emerald-700"><span class="font-sans">Terbayar:</span><span class="font-bold">Rp {{ number_format($bln['terbayar'], 0, ',', '.') }}</span></div>
                                    <div class="flex justify-between"><span class="font-sans font-bold">Sisa:</span><span class="font-black {{ $bln['sisa_bulan_ini'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($bln['sisa_bulan_ini'], 0, ',', '.') }}</span></div>
                                </div>
                            </div>
                            @if($bln['sisa_bulan_ini'] > 0)
                                <x-komponen.ui.tombol varian="emerald" ukuran="sm" ikon="cash" kelas="w-full"
                                    data-url="{{ route('admin.keuangan.tagihan.bayar_manual', $tPos->id) }}"
                                    data-judul="{{ $tPos->judul_tagihan }}"
                                    data-sisa="{{ $bln['total_harus_dibayar'] }}"
                                    data-maks="{{ $sem['sisa_semester'] }}"
                                    @click="bukaBayarLangsung($el.dataset.url, $el.dataset.judul, $el.dataset.sisa, $el.dataset.maks)">
                                    Bayar Angsuran
                                </x-komponen.ui.tombol>
                            @else
                                <div class="text-center py-2 rounded-xl bg-emerald-100 text-emerald-800 font-bold">Lunas</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-3xl p-8 text-center text-xs text-slate-400">Belum ada Tagihan Semester (3 Bulan) untuk murid ini.</div>
        @endforelse
    </div>

    {{-- TAB 2: TAGIHAN SPP 6 BULAN --}}
    <div x-show="tabAktif === 'spp'" x-cloak class="space-y-4">
        @forelse($daftarPaketSpp6Bln ?? collect() as $sem)
            @php $pkt = $sem['paket']; @endphp
            <div class="bg-white border border-slate-200 rounded-3xl shadow-xs overflow-hidden">
                <div class="p-5 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-black text-slate-900">Tagihan SPP {{ $pkt->label_semester }} <span class="font-mono font-normal text-slate-500">#{{ $pkt->nomor_surat }}</span></h2>
                        <p class="text-xs text-slate-500">{{ $sem['bulan_lunas'] }}/{{ $sem['total_bulan_aktif'] }} bulan lunas | Sisa Rp {{ number_format($sem['sisa_semester'], 0, ',', '.') }}</p>
                    </div>
                    <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.paket_semester.cetak', $pkt->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto">Cetak Kartu SPP</x-komponen.ui.tombol>
                </div>

                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50/70 border-b border-slate-200 text-[10px] font-bold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Bulan</th>
                                <th class="px-4 py-3 text-right">Pokok &amp; Tumpukan</th>
                                <th class="px-4 py-3 text-right">Terbayar</th>
                                <th class="px-4 py-3 text-right">Sisa</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($sem['daftar_bulan'] as $bln)
                                @php $tPos = $bln['tagihan']; @endphp
                                <tr>
                                    <td class="px-5 py-3 font-bold text-slate-900">{{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }} <div class="text-[10px] font-normal text-slate-500">JT {{ $tPos->tanggal_jatuh_tempo?->format('d/m/Y') }}</div></td>
                                    <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }} @if($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0)<div class="text-[10px] text-rose-700 font-bold">+Rp {{ number_format($bln['tunggakan_sebelumnya'], 0, ',', '.') }}</div>@endif</td>
                                    <td class="px-4 py-3 text-right font-mono text-emerald-700 font-bold">Rp {{ number_format($bln['terbayar'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-bold {{ $bln['sisa_bulan_ini'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($bln['sisa_bulan_ini'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">{{ $bln['label_visual'] }}</span></td>
                                    <td class="px-5 py-3 text-right">
                                        @if($bln['sisa_bulan_ini'] > 0)
                                            <x-komponen.ui.tombol varian="emerald" ukuran="xs" ikon="cash"
                                                data-url="{{ route('admin.keuangan.tagihan.bayar_manual', $tPos->id) }}"
                                                data-judul="{{ $tPos->judul_tagihan }}"
                                                data-sisa="{{ $bln['total_harus_dibayar'] }}"
                                                data-maks="{{ $sem['sisa_semester'] }}"
                                                @click="bukaBayarLangsung($el.dataset.url, $el.dataset.judul, $el.dataset.sisa, $el.dataset.maks)">
                                                Bayar TU
                                            </x-komponen.ui.tombol>
                                        @else
                                            <span class="text-emerald-700 font-bold">Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards SPP --}}
                <div class="block md:hidden divide-y divide-slate-100">
                    @foreach($sem['daftar_bulan'] as $bln)
                        @php $tPos = $bln['tagihan']; @endphp
                        <div class="p-4 space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="font-bold text-slate-900">{{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100">{{ $bln['label_visual'] }}</span>
                            </div>
                            <div class="flex justify-between font-mono">
                                <span>Pokok: Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</span>
                                <span class="font-bold {{ $bln['sisa_bulan_ini'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Sisa: Rp {{ number_format($bln['sisa_bulan_ini'], 0, ',', '.') }}</span>
                            </div>
                            @if($bln['sisa_bulan_ini'] > 0)
                                <x-komponen.ui.tombol varian="emerald" ukuran="md" ikon="cash" kelas="w-full"
                                    data-url="{{ route('admin.keuangan.tagihan.bayar_manual', $tPos->id) }}"
                                    data-judul="{{ $tPos->judul_tagihan }}"
                                    data-sisa="{{ $bln['total_harus_dibayar'] }}"
                                    data-maks="{{ $sem['sisa_semester'] }}"
                                    @click="bukaBayarLangsung($el.dataset.url, $el.dataset.judul, $el.dataset.sisa, $el.dataset.maks)">
                                    Catat Bayar TU
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-3xl p-8 text-center text-xs text-slate-400">Belum ada Tagihan SPP (6 Bulan) untuk murid ini.</div>
        @endforelse
    </div>

    {{-- TAB 3: RIWAYAT PEMBAYARAN & ROLLBACK --}}
    <div x-show="tabAktif === 'riwayat'" x-cloak class="bg-white border border-slate-200 rounded-3xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100"><h2 class="text-sm font-black text-slate-900">Riwayat Pembayaran &amp; Alokasi FIFO</h2></div>
        <div class="divide-y divide-slate-100">
            @forelse($riwayatPembayaran as $rw)
                @php
                    $payloadRf = [
                        'id' => $rw->id,
                        'nomor_transaksi' => $rw->nomor_transaksi_bayar,
                        'nominal_refund' => (float) ($rw->nominal_kelebihan_refund ?? 0),
                        'refund_catatan' => $rw->refund_catatan,
                        'url_selesai' => route('admin.keuangan.tagihan.cicilan.selesaikan_refund', $rw->id),
                    ];
                @endphp
                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono font-bold text-slate-900">#{{ $rw->nomor_transaksi_bayar }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $rw->status === 'diterima' ? 'bg-emerald-50 text-emerald-700' : ($rw->status === 'ditolak' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-800') }}">{{ ucfirst(str_replace('_', ' ', $rw->status)) }}</span>
                            <span class="text-slate-500">{{ $rw->tanggal_bayar?->format('d/m/Y') }}</span>
                        </div>
                        @if($rw->alokasiPembayaran->isNotEmpty())
                            <div class="flex flex-wrap gap-1">
                                @foreach($rw->alokasiPembayaran->sortBy('urutan_alokasi') as $al)
                                    <span class="px-2 py-0.5 rounded bg-sky-50 border border-sky-200 text-sky-900 text-[10px] font-bold">{{ $al->tagihan?->judul_tagihan }}: Rp {{ number_format((float) $al->nominal_dialokasikan, 0, ',', '.') }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 shrink-0">
                        <span class="font-mono text-sm font-black text-slate-900">Rp {{ number_format((float) $rw->nominal_bayar, 0, ',', '.') }}</span>
                        @if($rw->status === 'diterima' && $rw->status_refund === 'perlu_dikembalikan' && (float) ($rw->nominal_kelebihan_refund ?? 0) > 0)
                            <x-komponen.ui.tombol varian="primary" ukuran="xs" ikon="check" data-payload="{{ json_encode($payloadRf) }}" @click="bukaModalRefund(JSON.parse($el.dataset.payload))">Refund</x-komponen.ui.tombol>
                        @endif
                        @if($rw->status === 'diterima')
                            <form action="{{ route('admin.keuangan.tagihan.cicilan.batalkan', $rw->id) }}" method="POST" onsubmit="return confirm('Batalkan persetujuan pembayaran ini?')">
                                @csrf
                                <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="xs" ikon="refresh">Batalkan</x-komponen.ui.tombol>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">Belum ada riwayat pembayaran untuk murid ini.</div>
            @endforelse
        </div>
    </div>

    {{-- MODAL BAYAR LANGSUNG TU (+ SUMBER DANA KANTONG KAS) --}}
    <x-komponen.ui.modal-operasional id="modal-bayar-langsung" judul="Catat Pembayaran Langsung TU" subjudul="Langsung terverifikasi sah, alokasi FIFO, dan masuk sumber dana terpilih" ikon="cash" warnaIkon="emerald" lebar="lg">
        <form :action="posBayarUrl" method="POST" class="space-y-4">
            @csrf
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs flex justify-between">
                <span class="font-bold text-slate-900" x-text="posBayarJudul"></span>
                <span class="font-mono font-black text-emerald-700" x-text="'Sisa: ' + formatRp(posBayarMaks)"></span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Nominal Diterima (Rp) *</label>
                    <input type="hidden" name="nominal_dibayar" :value="posBayarNominal">
                    <input type="text" inputmode="numeric" autocomplete="off" required :value="window.formatAngkaId(posBayarNominal)" @input="posBayarNominal = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(posBayarNominal)" class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-black">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Tanggal Bayar *</label>
                    <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
                </div>
            </div>
            <x-komponen.ui.dropdown-searchable name="kantong_kas_id" id="bayar-langsung-kantong" label="Masuk ke Sumber Dana (Cash / Bank)" :opsi="$opsiKantongOpsional" value="" ukuran="md" />

            <div x-show="posBayarAdaKelebihan" class="p-3.5 rounded-2xl bg-amber-50 border border-amber-300 space-y-2.5 text-xs">
                <div class="font-black text-amber-950">Kelebihan: <span class="font-mono text-rose-700" x-text="formatRp(posBayarKelebihan)"></span></div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <label x-show="!posBayarRefundOnly" class="flex items-center gap-2 p-2.5 rounded-xl bg-white border cursor-pointer"><input type="radio" name="mode_kelebihan" value="perpanjang_periode" x-model="posBayarModeKelebihan"><span class="font-bold">Potong Bulan Berikutnya</span></label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl bg-white border cursor-pointer"><input type="radio" name="mode_kelebihan" value="refund" x-model="posBayarModeKelebihan"><span class="font-bold">Catat Refund</span></label>
                </div>
                <label class="flex items-start gap-2 cursor-pointer"><input type="checkbox" name="konfirmasi_kelebihan" value="1" x-model="posBayarKonfirmasiGanda" class="mt-0.5"><span class="font-bold text-rose-900">Saya mengonfirmasi nominal kelebihan sudah benar.</span></label>
            </div>

            <input type="text" name="bank_pengirim" value="Tunai di Kantor TU" class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs" placeholder="Metode Pembayaran">
            <textarea name="catatan_admin" rows="2" placeholder="Catatan opsional..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2 border-t border-slate-100">
                <x-komponen.ui.tombol varian="secondary" ukuran="md" onclick="document.getElementById('modal-bayar-langsung').close()" kelas="w-full sm:w-auto">Batal</x-komponen.ui.tombol>
                <button type="submit" :disabled="!posBayarBisaSimpan" class="px-5 py-2.5 min-h-[44px] w-full sm:w-auto rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 disabled:opacity-45 cursor-pointer">Simpan Pembayaran</button>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

    {{-- MODAL SELESAIKAN REFUND --}}
    <x-komponen.ui.modal-operasional id="modal-selesaikan-refund-detail" judul="Selesaikan Refund" subjudul="Catat pengembalian kelebihan dana dan Kas Keluar BKU" ikon="wallet" warnaIkon="rose" lebar="md">
        <form :action="refundItem?.url_selesai || '#'" method="POST" class="space-y-4">
            @csrf
            <x-komponen.ui.dropdown-searchable name="kantong_kas_id" id="refund-detail-kantong" label="Keluar dari Sumber Dana" :opsi="$opsiKantongOpsional" value="" ukuran="md" />
            <input type="date" name="tanggal_refund" x-model="refundTanggal" max="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
            <textarea name="catatan_refund" x-model="refundCatatan" rows="2" required placeholder="Catatan pengembalian..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2">
                <x-komponen.ui.tombol varian="secondary" ukuran="md" onclick="document.getElementById('modal-selesaikan-refund-detail').close()" kelas="w-full sm:w-auto">Batal</x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="md" ikon="check" kelas="w-full sm:w-auto">Konfirmasi Refund</x-komponen.ui.tombol>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

    {{-- MODAL DISPENSASI --}}
    <x-komponen.ui.modal-operasional id="modal-dispensasi-detail" judul="Berikan Dispensasi Akses" subjudul="Membuka sementara akses portal murid" ikon="unlock" warnaIkon="amber" lebar="md" :formAction="route('admin.keuangan.tagihan.dispensasi.store', $murid->id)" teksSubmit="Aktifkan Dispensasi" varianSubmit="primary">
        <input type="date" name="dispensasi_hingga" value="{{ now()->addDays(14)->toDateString() }}" min="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
        <textarea name="dispensasi_catatan" rows="2" required placeholder="Alasan / kesepakatan dispensasi..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
    </x-komponen.ui.modal-operasional>

    {{-- MODAL TERBITKAN PAKET KHUSUS MURID INI (SEMESTER 3 BLN 50/25/25 ATAU SPP 6 BLN) --}}
    <x-komponen.ui.modal-operasional id="modal-terbitkan-semester-murid" judul="Terbitkan Paket Tagihan Murid" subjudul="{{ $murid->nama_lengkap }}" ikon="calendar" warnaIkon="navy" lebar="lg" :formAction="route('admin.keuangan.tagihan.paket_semester.store')" teksSubmit="Terbitkan Paket" varianSubmit="primary">
        <input type="hidden" name="mode_target" value="murid">
        <input type="hidden" name="murid_id" value="{{ $murid->id }}">
        <input type="hidden" name="tipe_paket" :value="terbitTipe">

        <div class="grid grid-cols-2 gap-2">
            <button type="button" @click="terbitTipe = 'semester'" :class="terbitTipe === 'semester' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'" class="p-3 rounded-xl border text-xs font-bold cursor-pointer">
                Tagihan Semester (3 Bln: 50/25/25)
            </button>
            <button type="button" @click="terbitTipe = 'spp'" :class="terbitTipe === 'spp' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-slate-700 border-slate-200'" class="p-3 rounded-xl border text-xs font-bold cursor-pointer">
                Tagihan SPP (6 Bln)
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-komponen.ui.dropdown-searchable name="tahun_ajaran_id" label="Tahun Ajaran" :opsi="$opsiTahunAjaran" :value="$tahunAjaranAktif ? (string) $tahunAjaranAktif->id : ''" ukuran="md" />
            <x-komponen.ui.dropdown-searchable name="semester" label="Semester *" :opsi="['ganjil' => 'Ganjil', 'genap' => 'Genap']" value="ganjil" ukuran="md" :required="true" />
        </div>

        <x-komponen.ui.dropdown-searchable name="entitas_tujuan_id" label="Rekening Tujuan *" :opsi="$opsiEntitas" :value="$daftarEntitas->first()?->id ? (string) $daftarEntitas->first()->id : ''" ukuran="md" :required="true" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div x-show="terbitTipe === 'semester'">
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Total Tagihan Semester (Rp) *</label>
                <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal_total_semester" :disabled="terbitTipe !== 'semester'" value="3.000.000" class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-black">
            </div>
            <div x-show="terbitTipe === 'spp'" x-cloak>
                <input type="hidden" name="mode_nominal" value="per_bulan" :disabled="terbitTipe !== 'spp'">
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Nominal SPP Per Bulan (Rp) *</label>
                <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal_per_bulan" :disabled="terbitTipe !== 'spp'" value="500.000" class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-black">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Tgl Jatuh Tempo (1-28)</label>
                <input type="number" name="hari_jatuh_tempo" value="10" min="1" max="28" class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-bold">
            </div>
        </div>
    </x-komponen.ui.modal-operasional>
</div>
@endsection

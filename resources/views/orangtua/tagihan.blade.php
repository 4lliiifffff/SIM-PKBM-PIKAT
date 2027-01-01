@extends('layouts.admin')

@section('judul_halaman', 'Tagihan & Pembayaran')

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
        'Bank BJB' => 'Bank BJB',
        'Bank Mandiri' => 'Bank Mandiri',
        'Bank BCA' => 'Bank BCA',
        'Bank BRI' => 'Bank BRI',
        'Bank BSI' => 'Bank BSI',
        'Dompet Digital (GoPay / OVO / DANA / ShopeePay)' => 'Dompet Digital (GoPay / OVO / DANA)',
        'Transfer Bank Lainnya' => 'Transfer Bank Lainnya',
    ];

    $buildPayPayload = function (\App\Models\TagihanPembayaran $t, float $saranBayar, float $batasMaks, array $kandidatFifo): array {
        return [
            'id' => $t->id,
            'nama_murid' => $t->murid?->nama_lengkap ?? 'Ananda',
            'judul_tagihan' => $t->judul_tagihan,
            'entitas_label' => $t->entitasTujuan ? ($t->entitasTujuan->nama_bank . ' ' . $t->entitasTujuan->nomor_rekening . ' a.n. ' . $t->entitasTujuan->atas_nama) : '-',
            'saran_bayar' => $saranBayar,
            'sisa_pos' => (float) $t->sisa_tagihan,
            'batas_maksimal' => $batasMaks,
            'kandidat_fifo' => $kandidatFifo,
            'url_bayar' => route('orangtua.tagihan.bayar', $t->id),
        ];
    };
@endphp

<div x-data="{
    tabAktif: '{{ $tab ?? 'semester' }}',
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
        document.getElementById('modal-konfirmasi-bayar')?.showModal();
    },
    tutupModalBayar() {
        this.tagihanDipilih = null;
        document.getElementById('modal-konfirmasi-bayar')?.close();
    },
    pilihPreset(mode) {
        this.nominalPilihan = mode;
        if (mode === 'bulan_ini') this.nominalBayar = this.nominalTagihanIni;
        else if (mode === 'lunas_semester') this.nominalBayar = this.sisaMaksimal;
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
            hasil.push({ id: pos.id, periode: pos.periode, potong, sisaAkhir, lunas: sisaAkhir <= 0 });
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
            window.notifikasi.sukses('Nomor rekening ' + bank + ' (' + nomor + ') disalin.', 'Rekening Disalin');
        }
    }
}" class="space-y-5">

    {{-- Header Sederhana --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Tagihan &amp; Pembayaran</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Pantau angsuran Tagihan Semester (3 bulan: 50%/25%/25%), Tagihan SPP (6 bulan), dan kuitansi pembayaran Anda.
            </p>
        </div>
        @if($daftarAnak->isNotEmpty())
            <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.rekap_keluarga') }}" target="_blank" varian="secondary" ukuran="md" ikon="printer" kelas="w-full sm:w-auto">
                Cetak Rekap Keluarga
            </x-komponen.ui.tombol>
        @endif
    </div>

    {{-- Banner Penangguhan (Hanya muncul bila ada anak ditangguhkan) --}}
    @if($daftarAnakDitangguhkan->isNotEmpty())
        <div class="p-4 sm:p-5 rounded-2xl bg-rose-600 text-white space-y-2">
            <div class="flex items-start gap-3">
                <x-komponen.ikon nama="lock" kelas="w-5 h-5 text-white shrink-0 mt-0.5" />
                <div class="text-xs leading-relaxed">
                    <div class="font-black text-sm">{{ $daftarAnakDitangguhkan->count() }} Akun Murid Sedang Ditangguhkan</div>
                    <p class="text-rose-100 mt-0.5">
                        Akses belajar ananda ({{ $daftarAnakDitangguhkan->pluck('nama_lengkap')->implode(', ') }}) ditangguhkan sementara hingga pembayaran tertunggak diverifikasi Tata Usaha. Segera selesaikan pembayaran di bawah ini agar akun aktif kembali secara otomatis.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- Hero Card Action-First: 1 Fokus Utama ("Tagihan Perlu Dibayar Saat Ini") --}}
    <div class="bg-white border border-slate-200 rounded-3xl p-5 sm:p-6 shadow-xs space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            @if(!empty($aksiMendesak))
                @php
                    $payloadHero = $buildPayPayload(
                        $aksiMendesak['tagihan'],
                        $aksiMendesak['nominal_wajib_sekarang'],
                        $aksiMendesak['batas_maksimal'],
                        $aksiMendesak['kandidat_fifo']
                    );
                @endphp
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase {{ $aksiMendesak['is_terlambat'] ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-navy-50 text-navy-800 border border-navy-200' }}">
                            {{ $aksiMendesak['is_terlambat'] ? 'Segera Selesaikan (Jatuh Tempo)' : 'Tagihan Aktif Saat Ini' }}
                        </span>
                        <span class="text-xs font-semibold text-slate-500">{{ $aksiMendesak['nama_murid'] }} | {{ $aksiMendesak['jenis_label'] }}</span>
                    </div>
                    <div class="text-2xl sm:text-3xl font-black font-mono text-slate-900 tracking-tight">
                        Rp {{ number_format($aksiMendesak['nominal_wajib_sekarang'], 0, ',', '.') }}
                    </div>
                    <p class="text-xs text-slate-600">
                        {{ $aksiMendesak['judul'] }}
                        @if($aksiMendesak['jatuh_tempo'])
                            | Jatuh tempo <strong>{{ $aksiMendesak['jatuh_tempo']->translatedFormat('d F Y') }}</strong>
                        @endif
                    </p>
                </div>
                <div class="w-full lg:w-auto shrink-0">
                    <x-komponen.ui.tombol
                        varian="emerald"
                        ukuran="lg"
                        ikon="upload"
                        kelas="w-full lg:w-auto"
                        data-payload="{{ json_encode($payloadHero) }}"
                        @click="bukaModalBayar(JSON.parse($el.dataset.payload))"
                    >
                        Bayar &amp; Unggah Bukti
                    </x-komponen.ui.tombol>
                </div>
            @else
                <div class="space-y-1">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Status Administrasi Aman</span>
                    <div class="text-xl font-black text-slate-900">Tidak Ada Tagihan Terbuka Saat Ini</div>
                    <p class="text-xs text-slate-500">Seluruh kewajiban aktif ananda telah lunas atau sedang menunggu verifikasi Tata Usaha.</p>
                </div>
            @endif
        </div>

        {{-- Ringkasan 3 Angka Kunci + Strip Rekening Tujuan Ringkas --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-4 border-t border-slate-100 text-xs">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                <span class="text-slate-500 font-semibold">Sisa Kewajiban</span>
                <span class="font-mono font-black text-slate-900">Rp {{ number_format($totalBelumDibayar, 0, ',', '.') }}</span>
            </div>
            <div class="p-3 rounded-xl {{ $totalTunggakanBerjalan > 0 ? 'bg-rose-50 border-rose-200' : 'bg-slate-50 border-slate-200/80' }} border flex items-center justify-between">
                <span class="{{ $totalTunggakanBerjalan > 0 ? 'text-rose-700' : 'text-slate-500' }} font-semibold">Tunggakan Lewat Tempo</span>
                <span class="font-mono font-black {{ $totalTunggakanBerjalan > 0 ? 'text-rose-700' : 'text-slate-900' }}">Rp {{ number_format($totalTunggakanBerjalan, 0, ',', '.') }}</span>
            </div>
            <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80 flex items-center justify-between">
                <span class="text-emerald-700 font-semibold">Total Terbayar Sah</span>
                <span class="font-mono font-black text-emerald-800">Rp {{ number_format($totalTerbayarKeluarga, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($rekeningResmi->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2 pt-1 text-xs">
                <span class="text-[11px] font-bold uppercase text-slate-400 mr-1">Rekening Resmi:</span>
                @foreach($rekeningResmi as $rek)
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="font-bold text-navy-900">{{ $rek->nama_bank }}</span>
                        <span class="font-mono font-semibold text-slate-800">{{ $rek->nomor_rekening }}</span>
                        <span class="text-slate-500 hidden sm:inline">a.n. {{ $rek->atas_nama }}</span>
                        <button type="button" @click="salinRekening('{{ $rek->nomor_rekening }}', '{{ $rek->nama_bank }}')" class="text-[11px] font-bold text-navy-800 hover:underline cursor-pointer">
                            Salin
                        </button>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Pilihan Anak (Muncul bila lebih dari 1 anak) --}}
    @if($daftarAnak->count() > 1)
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('orangtua.tagihan.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold min-h-[40px] inline-flex items-center {{ ! $anakDipilihId ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                Semua Anak ({{ $daftarAnak->count() }})
            </a>
            @foreach($daftarAnak as $anak)
                <a href="{{ route('orangtua.tagihan.index', ['anak_id' => $anak->id]) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold min-h-[40px] inline-flex items-center gap-1.5 {{ $anakDipilihId === $anak->id ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                    <span>{{ $anak->nama_lengkap }}</span>
                    @if($anak->sedangDitangguhkanTagihan())
                        <span class="px-1.5 py-0.5 rounded bg-rose-500 text-white text-[9px]">Ditangguhkan</span>
                    @endif
                </a>
            @endforeach
        </div>
    @endif

    {{-- Navigasi 3 Tab Bersih (Tanpa Duplikasi Daftar Pos!) --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-1.5 shadow-xs flex flex-wrap gap-1.5">
        <button type="button" @click="tabAktif = 'semester'"
                :class="tabAktif === 'semester' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] inline-flex items-center justify-center gap-2 transition-colors cursor-pointer">
            <span>Tagihan Semester (3 Bln)</span>
            <span class="px-2 py-0.5 rounded-full text-[10px]" :class="tabAktif === 'semester' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">{{ $paketSemesterTigaBulan->count() }}</span>
        </button>

        <button type="button" @click="tabAktif = 'spp'"
                :class="tabAktif === 'spp' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] inline-flex items-center justify-center gap-2 transition-colors cursor-pointer">
            <span>Tagihan SPP (6 Bln)</span>
            <span class="px-2 py-0.5 rounded-full text-[10px]" :class="tabAktif === 'spp' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">{{ $paketSppEnamBulan->count() }}</span>
        </button>

        <button type="button" @click="tabAktif = 'riwayat'"
                :class="tabAktif === 'riwayat' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] inline-flex items-center justify-center gap-2 transition-colors cursor-pointer">
            <span>Riwayat &amp; Kuitansi</span>
            <span class="px-2 py-0.5 rounded-full text-[10px]" :class="tabAktif === 'riwayat' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">{{ $riwayatPembayaranKeluarga->count() }}</span>
        </button>
    </div>

    {{-- TAB 1: TAGIHAN SEMESTER (MAKS. 3 BULAN: 50% / 25% / 25%) --}}
    <div x-show="tabAktif === 'semester'" class="space-y-4">
        @forelse($paketSemesterTigaBulan as $rSem)
            @php $pkt = $rSem['paket']; @endphp
            <div class="bg-white border border-slate-200 rounded-3xl p-5 sm:p-6 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-navy-50 text-navy-900 border border-navy-200">Skema 50% / 25% / 25%</span>
                            <h2 class="text-sm sm:text-base font-black text-slate-900">{{ $pkt->murid?->nama_lengkap }} - {{ $pkt->label_semester }}</h2>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Total: <strong class="font-mono text-slate-900">Rp {{ number_format($rSem['total_semester'], 0, ',', '.') }}</strong> |
                            Terbayar: <strong class="font-mono text-emerald-700">Rp {{ number_format($rSem['total_terbayar'], 0, ',', '.') }}</strong> |
                            Sisa: <strong class="font-mono text-rose-700">Rp {{ number_format($rSem['sisa_semester'], 0, ',', '.') }}</strong>
                        </p>
                    </div>
                    <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kartu_spp', $pkt->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto">
                        Cetak Kartu
                    </x-komponen.ui.tombol>
                </div>

                {{-- 3 Kartu Angsuran Visual (Bulan 1: 50%, Bulan 2: 25%, Bulan 3: 25%) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                    @foreach($rSem['daftar_bulan'] as $bln)
                        @php
                            $tPos = $bln['tagihan'];
                            $bisaBayar = $bln['sisa_bulan_ini'] > 0 && ($rSem['batas_maksimal'] ?? 0) > 0;
                            $payloadBln = $bisaBayar ? $buildPayPayload($tPos, (float) $bln['total_harus_dibayar'], (float) $rSem['batas_maksimal'], $rSem['kandidat_fifo']) : null;
                        @endphp
                        <div class="p-4 rounded-2xl border {{ $bln['status_visual'] === 'lunas' ? 'border-emerald-200 bg-emerald-50/30' : ($bln['status_visual'] === 'menunggak' ? 'border-rose-300 bg-rose-50/30' : 'border-slate-200 bg-slate-50/40') }} flex flex-col justify-between gap-3">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-black text-slate-900">Angsuran ke-{{ $bln['nomor_urut'] }} ({{ $bln['nama_bulan'] }})</span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black bg-navy-900 text-white">{{ (int) ($bln['persentase_angsuran'] ?? 0) }}%</span>
                                </div>
                                <div class="text-[11px] text-slate-500">Jatuh tempo: {{ $tPos->tanggal_jatuh_tempo?->translatedFormat('d M Y') ?? '-' }}</div>
                                <div class="space-y-1 text-xs font-mono pt-2 border-t border-slate-200/70">
                                    <div class="flex justify-between"><span class="font-sans text-slate-500">Pokok:</span><span class="font-bold">Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</span></div>
                                    @if($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0)
                                        <div class="flex justify-between text-rose-700"><span class="font-sans font-semibold">Tumpukan Lalu:</span><span class="font-bold">+Rp {{ number_format($bln['tunggakan_sebelumnya'], 0, ',', '.') }}</span></div>
                                    @endif
                                    <div class="flex justify-between text-emerald-700"><span class="font-sans">Terbayar:</span><span class="font-bold">Rp {{ number_format($bln['terbayar'], 0, ',', '.') }}</span></div>
                                    <div class="flex justify-between pt-1 border-t border-slate-200/70"><span class="font-sans font-bold text-slate-700">Harus Dibayar:</span><span class="font-black {{ $bln['sisa_bulan_ini'] > 0 ? 'text-slate-900' : 'text-emerald-700' }}">Rp {{ number_format($bln['total_harus_dibayar'], 0, ',', '.') }}</span></div>
                                </div>
                            </div>

                            <div class="pt-1">
                                @if($bln['status_visual'] === 'lunas')
                                    <div class="w-full py-2 text-center rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold">Lunas</div>
                                @elseif($bln['status_visual'] === 'menunggu_konfirmasi')
                                    <div class="w-full py-2 text-center rounded-xl bg-amber-100 text-amber-900 text-xs font-bold">Menunggu Verifikasi TU</div>
                                @elseif($payloadBln)
                                    <x-komponen.ui.tombol varian="primary" ukuran="sm" ikon="upload" kelas="w-full min-h-[42px]" data-payload="{{ json_encode($payloadBln) }}" @click="bukaModalBayar(JSON.parse($el.dataset.payload))">
                                        Bayar Angsuran Ini
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <p class="text-[11px] text-slate-500 bg-slate-50 p-3 rounded-xl border border-slate-200/70">
                    Ketentuan: Kekurangan angsuran bulan sebelumnya menumpuk ke bulan berikutnya. Apabila belum lunas melewati batas jatuh tempo angsuran ke-3, akses portal belajar murid ditangguhkan otomatis hingga lunas 100%.
                </p>
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-3xl p-8 text-center text-xs text-slate-500">
                Belum ada Tagihan Semester (3 Bulan) yang diterbitkan untuk ananda.
            </div>
        @endforelse
    </div>

    {{-- TAB 2: TAGIHAN SPP (JANGKA WAKTU 6 BULAN) --}}
    <div x-show="tabAktif === 'spp'" x-cloak class="space-y-4">
        @forelse($paketSppEnamBulan as $rSpp)
            @php $pkt = $rSpp['paket']; @endphp
            <div class="bg-white border border-slate-200 rounded-3xl shadow-xs overflow-hidden">
                <div class="p-5 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm sm:text-base font-black text-slate-900">{{ $pkt->murid?->nama_lengkap }} - Tagihan SPP {{ $pkt->label_semester }}</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $rSpp['bulan_lunas'] }}/{{ $rSpp['total_bulan_aktif'] }} bulan lunas |
                            Sisa: <strong class="font-mono text-rose-700">Rp {{ number_format($rSpp['sisa_semester'], 0, ',', '.') }}</strong>
                        </p>
                    </div>
                    <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kartu_spp', $pkt->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto">
                        Cetak Kartu SPP
                    </x-komponen.ui.tombol>
                </div>

                {{-- Desktop Table 5 Kolom Ringkas --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50/70 border-b border-slate-200 text-[10px] font-bold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Bulan</th>
                                <th class="px-4 py-3 text-right">Tagihan &amp; Tumpukan</th>
                                <th class="px-4 py-3 text-right">Terbayar</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($rSpp['daftar_bulan'] as $bln)
                                @php
                                    $tPos = $bln['tagihan'];
                                    $bisaBayar = $bln['sisa_bulan_ini'] > 0 && ($rSpp['batas_maksimal'] ?? 0) > 0;
                                    $payloadBln = $bisaBayar ? $buildPayPayload($tPos, (float) $bln['total_harus_dibayar'], (float) $rSpp['batas_maksimal'], $rSpp['kandidat_fifo']) : null;
                                @endphp
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-5 py-3">
                                        <div class="font-bold text-slate-900">{{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}</div>
                                        <div class="text-[11px] text-slate-500">Jatuh tempo {{ $tPos->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono">
                                        <div class="font-bold text-slate-900">Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</div>
                                        @if($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0)
                                            <div class="text-[10px] text-rose-700 font-bold">+Rp {{ number_format($bln['tunggakan_sebelumnya'], 0, ',', '.') }} lalu</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono font-bold text-emerald-700">
                                        Rp {{ number_format($bln['terbayar'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $bln['status_visual'] === 'lunas' ? 'bg-emerald-50 text-emerald-700' : ($bln['status_visual'] === 'menunggak' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-700') }}">
                                            {{ $bln['label_visual'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        @if($bln['status_visual'] === 'lunas')
                                            <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kuitansi', $tPos->id) }}" target="_blank" varian="secondary" ukuran="xs" ikon="printer">
                                                Kuitansi
                                            </x-komponen.ui.tombol>
                                        @elseif($payloadBln)
                                            <x-komponen.ui.tombol varian="emerald" ukuran="xs" ikon="upload" data-payload="{{ json_encode($payloadBln) }}" @click="bukaModalBayar(JSON.parse($el.dataset.payload))">
                                                Bayar
                                            </x-komponen.ui.tombol>
                                        @else
                                            <span class="text-slate-400">Diproses</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards (Mandatory Table-to-Card) --}}
                <div class="block md:hidden divide-y divide-slate-100">
                    @foreach($rSpp['daftar_bulan'] as $bln)
                        @php
                            $tPos = $bln['tagihan'];
                            $bisaBayar = $bln['sisa_bulan_ini'] > 0 && ($rSpp['batas_maksimal'] ?? 0) > 0;
                            $payloadBln = $bisaBayar ? $buildPayPayload($tPos, (float) $bln['total_harus_dibayar'], (float) $rSpp['batas_maksimal'], $rSpp['kandidat_fifo']) : null;
                        @endphp
                        <div class="p-4 space-y-2.5 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="font-bold text-slate-900">{{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}</div>
                                    <div class="text-[11px] text-slate-500">Jatuh tempo {{ $tPos->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $bln['status_visual'] === 'lunas' ? 'bg-emerald-50 text-emerald-700' : ($bln['status_visual'] === 'menunggak' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $bln['label_visual'] }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between font-mono">
                                <span>Pokok: Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</span>
                                <span class="font-bold text-slate-900">Sisa: Rp {{ number_format($bln['sisa_bulan_ini'], 0, ',', '.') }}</span>
                            </div>
                            @if($bln['status_visual'] === 'lunas')
                                <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kuitansi', $tPos->id) }}" target="_blank" varian="secondary" ukuran="md" ikon="printer" kelas="w-full">
                                    Cetak Kuitansi
                                </x-komponen.ui.tombol>
                            @elseif($payloadBln)
                                <x-komponen.ui.tombol varian="emerald" ukuran="md" ikon="upload" kelas="w-full" data-payload="{{ json_encode($payloadBln) }}" @click="bukaModalBayar(JSON.parse($el.dataset.payload))">
                                    Bayar SPP Bulan Ini
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-3xl p-8 text-center text-xs text-slate-500">
                Belum ada Tagihan SPP (6 Bulan) yang diterbitkan untuk ananda.
            </div>
        @endforelse
    </div>

    {{-- TAB 3: RIWAYAT PEMBAYARAN & KUITANSI (+ POS TAGIHAN PERSONAL JIKA ADA) --}}
    <div x-show="tabAktif === 'riwayat'" x-cloak class="space-y-4">
        @php
            $posMandiri = $daftarTagihan->filter(fn ($t) => empty($t->paket_tahunan_id));
        @endphp
        @if($posMandiri->isNotEmpty())
            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs space-y-3">
                <h2 class="text-sm font-black text-slate-900">Tagihan Personal / Tambahan</h2>
                <div class="space-y-2.5">
                    @foreach($posMandiri as $pm)
                        @php
                            $metaPm = $metaBayarPos[$pm->id] ?? null;
                            $payloadPm = ($pm->status !== 'lunas' && $metaPm && $metaPm['batas_maksimal'] > 0)
                                ? $buildPayPayload($pm, (float) $pm->sisa_tagihan, (float) $metaPm['batas_maksimal'], $metaPm['kandidat_fifo'])
                                : null;
                        @endphp
                        <div class="p-3.5 rounded-2xl border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div>
                                <div class="font-bold text-slate-900">{{ $pm->judul_tagihan }} ({{ $pm->murid?->nama_lengkap }})</div>
                                <div class="text-[11px] text-slate-500"><span class="font-mono font-semibold text-slate-700">{{ $pm->nomor_tagihan }}</span> | Sisa Rp {{ number_format((float) $pm->sisa_tagihan, 0, ',', '.') }} | Status: {{ $pm->label_status }}</div>
                            </div>
                            @if($payloadPm)
                                <x-komponen.ui.tombol varian="emerald" ukuran="sm" ikon="upload" kelas="w-full sm:w-auto" data-payload="{{ json_encode($payloadPm) }}" @click="bukaModalBayar(JSON.parse($el.dataset.payload))">
                                    Bayar
                                </x-komponen.ui.tombol>
                            @elseif($pm->status === 'lunas')
                                <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.kuitansi', $pm->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto">
                                    Kuitansi
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-3xl shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <h2 class="text-sm font-black text-slate-900">Riwayat Pembayaran &amp; Kuitansi Keluarga</h2>
            </div>

            @if($riwayatPembayaranKeluarga->isNotEmpty())
                <div class="divide-y divide-slate-100">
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
                        <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono font-bold text-slate-900">#{{ $rw->nomor_transaksi_bayar }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $rwBadge }}">{{ $rwLabel }}</span>
                                    <span class="text-slate-500">{{ $rw->tanggal_bayar?->format('d/m/Y') }}</span>
                                </div>
                                <div class="font-semibold text-slate-800">{{ $rw->tagihan?->murid?->nama_lengkap }} - {{ $rw->tagihan?->judul_tagihan }}</div>
                                @if($rw->alokasiPembayaran->isNotEmpty())
                                    <div class="flex flex-wrap gap-1 pt-0.5">
                                        @foreach($rw->alokasiPembayaran->sortBy('urutan_alokasi') as $al)
                                            <span class="px-2 py-0.5 rounded bg-sky-50 border border-sky-200 text-sky-900 text-[10px] font-semibold">
                                                {{ $al->tagihan?->judul_tagihan }}: Rp {{ number_format((float) $al->nominal_dialokasikan, 0, ',', '.') }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                                @if($rw->status === 'diterima' && (float) ($rw->nominal_kelebihan_refund ?? 0) > 0)
                                    <div class="inline-block px-2 py-0.5 rounded text-[10px] font-bold {{ $rw->status_refund === 'sudah_dikembalikan' ? 'bg-sky-50 text-sky-800 border border-sky-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                                        {{ $rw->status_refund === 'sudah_dikembalikan' ? 'Refund Dikembalikan' : 'Kelebihan Refund Diproses TU' }}: Rp {{ number_format((float) $rw->nominal_kelebihan_refund, 0, ',', '.') }}
                                    </div>
                                @endif
                                @if($rw->catatan_admin)
                                    <p class="text-[11px] {{ $rw->status === 'ditolak' ? 'text-rose-700 font-semibold' : 'text-slate-500' }}">Catatan TU: {{ $rw->catatan_admin }}</p>
                                @endif
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2 shrink-0">
                                <span class="font-mono text-sm font-black text-slate-900">Rp {{ number_format((float) $rw->nominal_bayar, 0, ',', '.') }}</span>
                                @if($rw->status === 'diterima')
                                    <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.cicilan.kuitansi', $rw->id) }}" target="_blank" varian="secondary" ukuran="xs" ikon="printer">
                                        Kuitansi A4
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center text-xs text-slate-400">
                    Belum ada riwayat pembayaran yang tercatat.
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL KONFIRMASI PEMBAYARAN DENGAN SIMULATOR FIFO --}}
    <x-komponen.ui.modal-operasional
        id="modal-konfirmasi-bayar"
        judul="Kirim Bukti Transfer Pembayaran"
        subjudul="Kelebihan pembayaran otomatis memotong tagihan bulan berikutnya secara berurutan"
        ikon="upload"
        warnaIkon="emerald"
        lebar="xl"
    >
        <form :action="tagihanDipilih ? tagihanDipilih.url_bayar : '#'" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5 text-xs">
                <div class="flex justify-between gap-2"><span class="text-slate-500">Murid</span><span class="font-bold text-slate-900" x-text="tagihanDipilih?.nama_murid || '-'"></span></div>
                <div class="flex justify-between gap-2"><span class="text-slate-500">Tagihan</span><span class="font-bold text-slate-900 text-right" x-text="tagihanDipilih?.judul_tagihan || '-'"></span></div>
                <div class="flex justify-between gap-2"><span class="text-slate-500">Rekening Tujuan</span><span class="font-semibold text-navy-900 text-right" x-text="tagihanDipilih?.entitas_label || '-'"></span></div>
                <div class="flex justify-between gap-2 pt-1.5 border-t border-slate-200"><span class="font-semibold text-slate-600">Batas Maksimal Bayar</span><span class="font-mono font-black text-emerald-700" x-text="formatRupiah(sisaMaksimal)"></span></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                <button type="button" @click="pilihPreset('bulan_ini')" :class="nominalPilihan === 'bulan_ini' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-2.5 rounded-xl border text-left min-h-[44px] cursor-pointer">
                    <span class="block text-[10px] font-bold uppercase opacity-80">Bayar Tagihan Ini</span>
                    <span class="font-mono text-xs font-black" x-text="formatRupiah(nominalTagihanIni)"></span>
                </button>
                <button type="button" @click="pilihPreset('lunas_semester')" :class="nominalPilihan === 'lunas_semester' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-2.5 rounded-xl border text-left min-h-[44px] cursor-pointer">
                    <span class="block text-[10px] font-bold uppercase opacity-80">Lunas Sisa Paket</span>
                    <span class="font-mono text-xs font-black" x-text="formatRupiah(sisaMaksimal)"></span>
                </button>
                <button type="button" @click="nominalPilihan = 'bebas'" :class="nominalPilihan === 'bebas' ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-2.5 rounded-xl border text-left min-h-[44px] cursor-pointer">
                    <span class="block text-[10px] font-bold uppercase opacity-80">Nominal Bebas</span>
                    <span class="text-xs font-bold">Ketik sesuai transfer</span>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Nominal Ditransfer (Rp) *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-emerald-700">Rp</span>
                        <input type="hidden" name="nominal_dibayar" :value="nominalBayar">
                        <input type="text" inputmode="numeric" autocomplete="off" required
                               :value="window.formatAngkaId(nominalBayar)"
                               @input="nominalPilihan = 'bebas'; let v = window.parseAngkaId($event.target.value); if (sisaMaksimal > 0 && v > sisaMaksimal) { v = sisaMaksimal; } nominalBayar = v; $event.target.value = window.formatAngkaId(nominalBayar)"
                               placeholder="500.000"
                               class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-black">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Tanggal Transfer *</label>
                    <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs font-semibold">
                </div>
            </div>

            <div x-show="simulasiFifo.length > 0" class="p-3.5 rounded-2xl bg-sky-50 border border-sky-200 space-y-1.5 text-xs">
                <div class="font-black text-sky-950">Simulasi Pemotongan Otomatis (<span x-text="simulasiFifo.length"></span> periode)</div>
                <template x-for="(item, idx) in simulasiFifo" :key="item.id">
                    <div class="flex items-center justify-between bg-white px-3 py-1.5 rounded-xl border border-sky-100">
                        <span class="font-bold text-slate-900" x-text="(idx + 1) + '. ' + item.periode + (item.lunas ? ' (Lunas)' : ' (Sisa ' + formatRupiah(item.sisaAkhir) + ')')"></span>
                        <span class="font-mono font-black text-emerald-700" x-text="formatRupiah(item.potong)"></span>
                    </div>
                </template>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <x-komponen.ui.dropdown-searchable name="bank_pengirim" label="Bank Pengirim *" :opsi="$opsiBankPengirim" value="Bank BNI" ukuran="md" :required="true" />
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">No. Rekening Pengirim (Opsional)</label>
                    <input type="text" name="nomor_rekening_pengirim" placeholder="Nomor rekening pengirim..." class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
                </div>
            </div>

            <x-komponen.ui.drag-drop-upload name="file_bukti_bayar" label="Unggah Bukti Transfer (Foto / PDF)" accept="image/jpeg,image/png,image/webp,application/pdf,.pdf" hint="Format: JPG, PNG, WebP, PDF (Maks. 5MB)" maxSize="5" :required="true" :crop="false" />

            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                <textarea name="catatan_pembayar" rows="2" placeholder="Catatan opsional untuk Tata Usaha..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                <x-komponen.ui.tombol varian="secondary" ukuran="md" @click="tutupModalBayar()" kelas="w-full sm:w-auto">Batal</x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="md" ikon="check" kelas="w-full sm:w-auto">Kirim Bukti Pembayaran</x-komponen.ui.tombol>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>
</div>
@endsection

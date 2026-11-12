@extends('layouts.auth')
@section('judul', 'Bantuan & Status Pengajuan Lupa Kata Sandi')

@section('konten-auth')
<div>
    {{-- Header --}}
    <div class="mb-5 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-200/80 mb-3 shadow-xs">
            <x-komponen.ikon nama="shield" kelas="w-6 h-6" />
        </div>
        <h1 style="font-size:1.4rem; font-weight:700; color:var(--text-primary); letter-spacing:-0.02em; margin-bottom:0.375rem;">
            Bantuan Pengajuan Lupa Kata Sandi
        </h1>
        <p style="font-size:0.8125rem; color:var(--text-secondary); line-height:1.5; max-width:25rem; margin:0 auto;">
            Periksa status pengajuan reset kata sandi yang telah Anda ajukan ke sistem {{ $namaLembaga }} dan dapatkan bantuan tindak lanjut.
        </p>
    </div>

    {{-- Form Pencarian Status Tiket --}}
    <form method="GET" action="{{ route('auth.lupa-kata-sandi.status') }}" class="bg-surface-base p-4 rounded-2xl border border-surface-border mb-5">
        <label for="identitas" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">
            Cek Status Berdasarkan Identitas Akun
        </label>
        <div class="flex flex-col sm:flex-row gap-2">
            <input type="text"
                   id="identitas"
                   name="identitas"
                   value="{{ $identitas }}"
                   placeholder="Username, NISN, NIS, Email, atau No. WA..."
                   required
                   class="flex-1 px-3 py-2.5 text-xs rounded-xl border border-surface-border bg-white text-ink-900 focus:outline-none focus:border-navy-700 focus:ring-1 focus:ring-navy-700 min-h-[44px]">
            <button type="submit"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white font-bold text-xs transition-all min-h-[44px] w-full sm:w-auto">
                <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                <span>Cek Pengajuan</span>
            </button>
        </div>
        <p class="text-[11px] text-slate-500 mt-2">
            Masukkan identitas yang sama saat Anda mengirimkan permohonan lupa kata sandi.
        </p>
    </form>

    {{-- Hasil Pencarian Pengajuan --}}
    @if($identitas !== '')
        <div class="mb-5">
            <div class="flex items-center justify-between mb-2.5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                    Riwayat Pengajuan ({{ $daftarTiket->count() }})
                </h2>
                <span class="text-[11px] font-mono text-slate-500">{{ $identitas }}</span>
            </div>

            @if($daftarTiket->isNotEmpty())
                <div class="space-y-3">
                    @foreach($daftarTiket as $tiket)
                        @php
                            $pesanFollowUp = "Halo Admin SIMPIKAT {$namaLembaga},\n\n"
                                . "Saya ingin menanyakan tindak lanjut pengajuan lupa kata sandi yang sudah saya ajukan:\n"
                                . "• ID Tiket: #RST-{$tiket->id}\n"
                                . "• Nama Pemohon: " . ($tiket->nama_pemohon ?: '-') . "\n"
                                . "• Identitas Akun: {$tiket->identitas_input}\n"
                                . "• Status Saat Ini: " . strtoupper($tiket->status) . "\n\n"
                                . "Mohon bantuannya untuk verifikasi dan informasi kata sandi sementara. Terima kasih.";
                            $waLinkTiket = 'https://api.whatsapp.com/send?phone=' . $nomorWaAdmin . '&text=' . urlencode($pesanFollowUp);
                        @endphp
                        <div class="p-4 rounded-2xl border border-slate-200 bg-white shadow-2xs space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-[10px] font-mono font-bold text-slate-500 block">
                                        TIKET #RST-{{ $tiket->id }} • {{ $tiket->created_at?->translatedFormat('d M Y, H:i') }}
                                    </span>
                                    <h3 class="text-xs font-bold text-ink-900 mt-0.5">
                                        {{ $tiket->nama_pemohon ?: 'Pemohon Portal' }}
                                        <span class="text-[10px] font-normal text-slate-500">({{ ucfirst((string) $tiket->peran_pemohon) }})</span>
                                    </h3>
                                </div>
                                @if($tiket->status === 'menunggu')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                        Menunggu Verifikasi
                                    </span>
                                @elseif($tiket->status === 'diselesaikan')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        Selesai Diproses
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-50 text-rose-800 border border-rose-200">
                                        Ditolak
                                    </span>
                                @endif
                            </div>

                            @if($tiket->status === 'menunggu')
                                <p class="text-[11px] text-slate-600 leading-relaxed bg-amber-50/60 border border-amber-200/70 rounded-xl p-2.5">
                                    Pengajuan Anda sudah masuk ke antrean Admin Satuan Pendidikan. Silakan klik tombol WhatsApp di bawah untuk mempercepat verifikasi identitas dan menerima kata sandi sementara.
                                </p>
                            @elseif($tiket->status === 'diselesaikan')
                                <div class="text-[11px] text-emerald-900 leading-relaxed bg-emerald-50/70 border border-emerald-200 rounded-xl p-2.5 space-y-1">
                                    <p class="font-bold">Kata sandi sementara telah diterbitkan oleh Admin pada {{ $tiket->diproses_pada?->translatedFormat('d M Y, H:i') ?? '-' }}.</p>
                                    @if($tiket->catatan_admin)
                                        <p>Catatan Admin: {{ $tiket->catatan_admin }}</p>
                                    @endif
                                    <p>Jika Anda belum menerima kode kata sandi sementara, hubungi Admin melalui tombol WhatsApp di bawah dengan menyertakan nomor tiket <strong>#RST-{{ $tiket->id }}</strong>.</p>
                                </div>
                            @else
                                <div class="text-[11px] text-rose-900 leading-relaxed bg-rose-50/70 border border-rose-200 rounded-xl p-2.5 space-y-1">
                                    <p class="font-bold">Permohonan belum dapat disetujui.</p>
                                    @if($tiket->catatan_admin)
                                        <p>Alasan: {{ $tiket->catatan_admin }}</p>
                                    @endif
                                </div>
                            @endif

                            <div class="pt-1 flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                <a href="{{ $waLinkTiket }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-bold text-xs transition-all min-h-[44px] w-full sm:w-auto flex-1">
                                    <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4 text-white shrink-0" />
                                    <span>Tindak Lanjut Tiket #RST-{{ $tiket->id }} via WhatsApp</span>
                                </a>
                                @if($tiket->status === 'diselesaikan')
                                    <a href="{{ route('auth.masuk') }}"
                                       class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-navy-700 hover:bg-navy-800 text-white font-bold text-xs transition-all min-h-[44px] w-full sm:w-auto">
                                        <span>Masuk Sekarang</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50 text-center space-y-2">
                    <p class="text-xs font-bold text-slate-800">Belum ditemukan pengajuan untuk identitas "{{ $identitas }}"</p>
                    <p class="text-[11px] text-slate-600">Pastikan penulisan Username, NISN, NIS, atau Email sudah sesuai, atau buat pengajuan baru.</p>
                    <a href="{{ route('auth.lupa-kata-sandi') }}"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white font-bold text-xs transition-all min-h-[44px] w-full sm:w-auto mt-1">
                        <span>Buat Pengajuan Baru</span>
                    </a>
                </div>
            @endif
        </div>
    @endif

    {{-- Navigasi Bawah --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-2 pt-3 border-t border-slate-200 text-xs">
        <a href="{{ route('auth.lupa-kata-sandi') }}"
           class="inline-flex items-center gap-1.5 text-navy-700 hover:text-navy-900 font-bold">
            <x-komponen.ikon nama="chevron-left" kelas="w-3.5 h-3.5" />
            <span>Formulir Pengajuan Baru</span>
        </a>
        <a href="{{ route('auth.masuk') }}"
           class="inline-flex items-center gap-1.5 text-slate-600 hover:text-slate-900 font-semibold">
            <span>Kembali ke Halaman Masuk</span>
        </a>
    </div>
</div>
@endsection

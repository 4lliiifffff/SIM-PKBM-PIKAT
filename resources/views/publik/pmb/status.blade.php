@extends('layouts.publik')

@section('judul', 'Cek Status Pendaftaran PMB - ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Pantau status verifikasi berkas dan penerimaan Pendaftaran Murid Baru (PMB) secara daring.')

@section('konten')
<section class="py-12 sm:py-16 bg-surface-base border-b border-surface-border min-h-[65vh]">
    <div class="wadah max-w-2xl mx-auto">
        <div class="text-center mb-8 sm:mb-10">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-navy-50 border border-navy-200 text-[11px] font-bold uppercase tracking-wider text-navy-800">
                Penerimaan Murid Baru (PMB)
            </span>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 mt-3 tracking-tight">
                Cek Status Pendaftaran
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 mt-2 font-medium max-w-md mx-auto leading-relaxed">
                Masukkan Nomor Pendaftaran resmi Anda (contoh: <span class="font-mono font-bold text-ink-900">PMB-{{ date('Y') }}-XXXX</span>) untuk melihat perkembangan verifikasi berkas.
            </p>
        </div>

        {{-- Form Pencarian Nomor Pendaftaran --}}
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-surface-border p-5 sm:p-7 shadow-xs mb-6">
            <form method="GET" action="{{ route('pmb.status') }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                <div class="flex-1">
                    <label for="nomor_pendaftaran" class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                        Nomor Pendaftaran PMB
                    </label>
                    <input type="text"
                           id="nomor_pendaftaran"
                           name="nomor_pendaftaran"
                           value="{{ $nomor }}"
                           required
                           placeholder="Contoh: PMB-2026-0001"
                           class="w-full px-4 py-3 text-sm font-mono uppercase rounded-xl border border-surface-border bg-surface-base text-ink-900 focus:outline-none focus:ring-2 focus:ring-navy-800 min-h-[46px]">
                </div>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="lg" ikon="search" kelas="w-full sm:w-auto justify-center min-h-[46px]">
                    Cek Status
                </x-komponen.ui.tombol>
            </form>
        </div>

        {{-- Hasil Pencarian --}}
        @if($nomor !== '')
            @if($pmb)
                @php
                    $statusLabel = match($pmb->status) {
                        'diterima' => 'Diterima Resmi',
                        'ditolak' => 'Belum Dapat Diterima',
                        'menunggu', 'verifikasi' => 'Dalam Verifikasi Berkas',
                        default => 'Pendaftaran Baru Diterima Sistem',
                    };
                    $statusClass = match($pmb->status) {
                        'diterima' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'ditolak' => 'bg-rose-50 text-rose-800 border-rose-200',
                        default => 'bg-amber-50 text-amber-800 border-amber-200',
                    };
                @endphp
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-surface-border p-6 sm:p-8 shadow-xs space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-surface-border">
                        <div>
                            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Nomor Pendaftaran</span>
                            <span class="text-xl font-mono font-bold text-ink-900">{{ $pmb->nomor_pendaftaran }}</span>
                        </div>
                        <span class="inline-flex items-center self-start sm:self-auto px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Nama Calon Murid</span>
                            <span class="text-sm font-bold text-ink-900 mt-0.5 block">{{ $pmb->nama_lengkap }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Program Tujuan</span>
                            <span class="text-sm font-bold text-navy-900 mt-0.5 block">{{ $pmb->tujuan_program }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Tanggal Pendaftaran</span>
                            <span class="text-xs font-semibold text-slate-700 mt-0.5 block">{{ $pmb->created_at?->translatedFormat('d F Y, H:i') }} WIB</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Berkas Diunggah</span>
                            <span class="text-xs font-semibold text-slate-700 mt-0.5 block">{{ $pmb->dokumen_count ?? 0 }} dokumen pendukung</span>
                        </div>
                    </div>

                    @if($pmb->catatan_admin)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                            <span class="font-bold text-slate-900 block mb-1">Catatan Panitia PMB:</span>
                            {{ $pmb->catatan_admin }}
                        </div>
                    @endif

                    <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                        @php
                            $waPmbPhone = preg_replace('/[^0-9]/', '', setting('wa_admin_phone', '6281234567890'));
                            $waPmbText = urlencode("Halo Admin PKBM Pintar Berbakat, saya ingin menanyakan perkembangan pendaftaran PMB dengan Nomor: " . $pmb->nomor_pendaftaran . " atas nama " . $pmb->nama_lengkap);
                        @endphp
                        <a href="https://api.whatsapp.com/send?phone={{ $waPmbPhone }}&text={{ $waPmbText }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold min-h-[44px] w-full sm:w-auto">
                            <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                            <span>Hubungi Panitia PMB via WhatsApp</span>
                        </a>
                        <a href="{{ route('pmb.daftar') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-surface-border hover:bg-surface-muted text-xs font-bold text-muted-600 hover:text-ink-900 min-h-[44px] w-full sm:w-auto">
                            <span>Kembali ke Formulir PMB</span>
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-rose-200 p-6 sm:p-8 text-center shadow-xs">
                    <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-3">
                        <x-komponen.ikon nama="alert" kelas="w-6 h-6" />
                    </div>
                    <h2 class="text-base font-bold text-ink-900">Nomor Pendaftaran Tidak Ditemukan</h2>
                    <p class="text-xs text-muted-600 mt-1 max-w-md mx-auto">
                        Nomor pendaftaran <span class="font-mono font-bold text-ink-900">{{ $nomor }}</span> belum terdaftar di sistem. Pastikan penulisan nomor sudah sesuai dengan bukti pendaftaran Anda.
                    </p>
                </div>
            @endif
        @endif
    </div>
</section>
@endsection

@extends('layouts.publik')

@section('judul', 'Pendaftaran Berhasil - ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))

@section('konten')
<section class="py-12 sm:py-20 bg-surface-base border-b border-surface-border flex items-center justify-center min-h-[60vh] sm:min-h-[70vh]">
    <div class="wadah max-w-md mx-auto text-center">
        {{-- Success Icon --}}
        <div class="w-20 h-20 bg-emerald-50 text-emerald-600 rounded-full border border-emerald-100 flex items-center justify-center mx-auto mb-6 shadow-2xs">
            <x-komponen.ikon nama="centang" kelas="w-10 h-10" />
        </div>

        {{-- Success Header --}}
        <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
            Pendaftaran Berhasil!
        </h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-3 leading-relaxed">
            Terima kasih, pendaftaran Anda telah berhasil direkam oleh sistem SIMPIKAT. Silakan simpan nomor pendaftaran Anda di bawah ini:
        </p>

        {{-- Ticket / Reg Number Card --}}
        <div class="bg-white rounded-3xl border border-surface-border p-6 my-8 shadow-2xs">
            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Nomor Pendaftaran</span>
            <span class="text-2xl font-mono font-bold text-ink-900 block mt-1 tracking-wider">{{ $pmb->nomor_pendaftaran }}</span>
            
            <div class="border-t border-surface-border pt-4 mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 text-left">
                <div>
                    <span class="text-[9px] font-bold text-muted-400 uppercase tracking-wider block">Pendaftar</span>
                    <span class="text-xs font-bold text-ink-900 block truncate">{{ $pmb->nama_lengkap }}</span>
                </div>
                <div>
                    <span class="text-[9px] font-bold text-muted-400 uppercase tracking-wider block">Program Tujuan</span>
                    <span class="text-xs font-bold text-ink-900 block truncate">{{ $pmb->tujuan_program }}</span>
                </div>
            </div>
        </div>

        {{-- Next Steps --}}
        <p class="text-xs text-muted-600 leading-relaxed mb-8">
            Langkah selanjutnya: Silakan hubungi admin WhatsApp PKBM Pintar Berbakat untuk verifikasi berkas pendukung (KK, Akta Kelahiran, Ijazah Terakhir, dan Rapor Terakhir).
        </p>

        <div class="flex flex-col gap-3">
            @php
                $waPmbPhone = preg_replace('/[^0-9]/', '', setting('wa_admin_phone', '6281234567890'));
                $waPmbText  = urlencode("Halo Admin PKBM Pintar Berbakat, saya telah mendaftar PMB dengan Nomor Pendaftaran: " . $pmb->nomor_pendaftaran . " atas nama " . $pmb->nama_lengkap);
            @endphp
            <a href="https://api.whatsapp.com/send?phone={{ $waPmbPhone }}&text={{ $waPmbText }}" 
               target="_blank" rel="noopener noreferrer"
               class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold uppercase tracking-wider text-xs sm:text-sm rounded-xl sm:rounded-2xl transition-all shadow-md active:scale-[0.99] min-h-[46px] flex items-center justify-center gap-2">
                <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                <span>Konfirmasi via WhatsApp</span>
            </a>
            <a href="{{ route('pmb.status', ['nomor_pendaftaran' => $pmb->nomor_pendaftaran]) }}" 
               class="w-full py-3.5 bg-navy-900 hover:bg-navy-950 text-white font-bold uppercase tracking-wider text-xs sm:text-sm rounded-xl sm:rounded-2xl transition-all duration-200 min-h-[46px] flex items-center justify-center gap-2">
                <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                <span>Pantau Status Pendaftaran</span>
            </a>
            <a href="{{ route('beranda') }}" 
               class="w-full py-3.5 bg-transparent border border-surface-border hover:bg-surface-muted text-muted-600 hover:text-ink-900 font-bold uppercase tracking-wider text-xs sm:text-sm rounded-xl sm:rounded-2xl transition-all duration-200 min-h-[46px] flex items-center justify-center">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</section>
@endsection

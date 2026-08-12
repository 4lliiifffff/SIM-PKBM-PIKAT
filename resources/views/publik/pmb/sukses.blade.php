@extends('layouts.publik')

@section('judul', 'Pendaftaran Berhasil — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))

@section('konten')
<section class="py-20 bg-[#FBFBFA] border-b border-[#EAEAEA] flex items-center justify-center min-h-[70vh]">
    <div class="wadah max-w-md mx-auto text-center">
        {{-- Success Icon --}}
        <div class="w-20 h-20 bg-emerald-50 text-emerald-600 rounded-full border border-emerald-100 flex items-center justify-center mx-auto mb-6 text-4xl shadow-2xs">
            ✓
        </div>

        {{-- Success Header --}}
        <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
            Pendaftaran Berhasil!
        </h1>
        <p class="text-xs sm:text-sm text-[#787774] font-medium mt-3 leading-relaxed">
            Terima kasih, pendaftaran Anda telah berhasil direkam oleh sistem SIMPIKAT. Silakan simpan nomor pendaftaran Anda di bawah ini:
        </p>

        {{-- Ticket / Reg Number Card --}}
        <div class="bg-white rounded-3xl border border-[#EAEAEA] p-6 my-8 shadow-2xs">
            <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Nomor Pendaftaran</span>
            <span class="text-2xl font-mono font-bold text-[#111111] block mt-1 tracking-wider">{{ $pmb->nomor_pendaftaran }}</span>
            
            <div class="border-t border-[#EAEAEA] pt-4 mt-4 grid grid-cols-2 gap-4 text-left">
                <div>
                    <span class="text-[9px] font-bold text-[#A09F9C] uppercase tracking-wider block">Pendaftar</span>
                    <span class="text-xs font-bold text-[#111111] block truncate">{{ $pmb->nama_lengkap }}</span>
                </div>
                <div>
                    <span class="text-[9px] font-bold text-[#A09F9C] uppercase tracking-wider block">Program Tujuan</span>
                    <span class="text-xs font-bold text-[#111111] block truncate">{{ $pmb->tujuan_program }}</span>
                </div>
            </div>
        </div>

        {{-- Next Steps --}}
        <p class="text-xs text-[#787774] leading-relaxed mb-8">
            Langkah selanjutnya: Silakan hubungi admin WhatsApp PKBM Pintar Berbakat untuk verifikasi berkas pendukung (KK, Akta Kelahiran, dan Ijazah Terakhir).
        </p>

        <div class="flex flex-col gap-3">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('nomor_telepon', '08123456789')) }}?text=Halo%20Admin%20PKBM,%20saya%20telah%20mendaftar%20PMB%20dengan%20Nomor%3A%20{{ $pmb->nomor_pendaftaran }}" 
               target="_blank"
               class="w-full py-3 bg-[#25D366] hover:bg-[#20BA5A] text-white font-bold uppercase tracking-wider text-xs rounded-2xl transition-colors shadow-2xs flex items-center justify-center gap-2">
                💬 Hubungi Admin via WhatsApp
            </a>
            <a href="{{ route('beranda') }}" 
               class="w-full py-3 bg-transparent border border-[#EAEAEA] hover:bg-[#F5F5F4] text-[#787774] hover:text-[#111111] font-bold uppercase tracking-wider text-xs rounded-2xl transition-all duration-200">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</section>
@endsection

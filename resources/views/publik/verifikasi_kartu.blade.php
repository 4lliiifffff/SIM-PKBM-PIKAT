@extends('layouts.publik')

@section('judul', 'Verifikasi Keabsahan Kartu Pelajar Digital — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Halaman publik verifikasi keabsahan identitas Kartu Pelajar Digital terdaftar resmi di PKBM Pintar Berbakat')

@section('konten')

<section class="py-12 md:py-16">
    <div class="wadah max-w-[32rem] mx-auto text-center">

        @if($kartu && $kartu->status === 'aktif')
            <div class="kartu aniamsi-masuk p-10 text-center bg-[radial-gradient(ellipse_at_top_right,rgba(16,185,129,0.01),rgba(59,130,246,0.01))]">
                <div class="w-16 h-16 rounded-full bg-status-success-bg color-status-success flex items-center justify-center mx-auto mb-6 border border-status-success-border">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>

                <h1 class="text-2xl font-extrabold text-ink-900 mb-2 tracking-tight">KARTU VALID & SAH</h1>
                <p class="text-muted-600 text-[15px] mb-8 leading-relaxed">Identitas warga belajar ini terdaftar secara resmi pada basis data Buku Induk Register Abadi {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}.</p>

                <div class="bg-surface-base border border-surface-border rounded-lg p-6 text-left flex flex-col gap-3.5">
                    @if($kartu->pesertaDidik && $kartu->pesertaDidik->pasfoto_url)
                        <div class="flex justify-center mb-3">
                            <div class="w-20 h-26 rounded border border-surface-border p-0.5 bg-white shadow-xs flex-shrink-0">
                                <img src="{{ asset('storage/' . $kartu->pesertaDidik->pasfoto_url) }}" alt="Pasfoto" class="w-full h-full object-cover rounded-xs">
                            </div>
                        </div>
                    @endif
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">Nomor Kartu</span>
                        <span class="text-sm font-bold font-mono text-ink-900">{{ $kartu->nomor_kartu }}</span>
                    </div>
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">Nama Lengkap</span>
                        <span class="text-sm font-bold text-ink-900">{{ $kartu->pesertaDidik->nama_lengkap }}</span>
                    </div>
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">No. Induk</span>
                        <span class="text-sm font-semibold font-mono text-ink-900">{{ $kartu->pesertaDidik->nomor_register }}</span>
                    </div>
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">Program</span>
                        <span class="lencana lencana-biru text-[10px]">{{ $kartu->pesertaDidik->program_pendidikan }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">Tanggal Terbit</span>
                        <span class="text-sm text-muted-600">{{ $kartu->tanggal_terbit->translatedFormat('d F Y') }}</span>
                    </div>
                </div>

                <a href="{{ route('beranda') }}" class="btn btn-kaca btn-lg w-full justify-center mt-8">
                    ← Kembali ke Beranda
                </a>
            </div>
        @else
            <div class="kartu aniamsi-masuk p-10 text-center">
                <div class="w-16 h-16 rounded-full bg-status-crimson-bg color-status-crimson flex items-center justify-center mx-auto mb-6 border border-rose-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                </div>

                <h1 class="text-xl font-extrabold text-ink-900 mb-2 tracking-tight">KARTU TIDAK VALID</h1>
                <p class="text-muted-600 text-[15px] mb-8 leading-relaxed">Kode identitas kartu yang Anda pindaikan tidak terdaftar atau telah dicabut dari sistem resmi {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}.</p>

                <a href="{{ route('beranda') }}" class="btn btn-kaca btn-lg w-full justify-center">
                    ← Kembali ke Beranda
                </a>
            </div>
        @endif

    </div>
</section>

@endsection

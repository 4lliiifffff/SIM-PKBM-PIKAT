@extends('layouts.publik')

@section('judul', 'Verifikasi Keabsahan Kartu Pelajar Digital - ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Halaman publik verifikasi keabsahan identitas Kartu Pelajar Digital terdaftar resmi di PKBM Pintar Berbakat')

@section('konten')

<section class="py-8 sm:py-12 md:py-16">
    <div class="wadah max-w-[32rem] mx-auto text-center">

        @if($kartu && $kartu->status === 'aktif')
            <div class="kartu animasi-masuk p-5 sm:p-8 md:p-10 text-center bg-[radial-gradient(ellipse_at_top_right,rgba(16,185,129,0.01),rgba(59,130,246,0.01))]">
                <div class="w-16 h-16 rounded-full bg-status-success-bg color-status-success flex items-center justify-center mx-auto mb-6 border border-status-success-border">
                    <x-komponen.ikon nama="check-circle" kelas="w-8 h-8" strokeWidth="2.5" />
                </div>

                <h1 class="text-2xl font-extrabold text-ink-900 mb-2 tracking-tight">KARTU VALID & SAH</h1>
                <p class="text-muted-600 text-[15px] mb-8 leading-relaxed">
                    Identitas murid ini terdaftar secara resmi pada basis data Buku Induk Register Abadi {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}.
                </p>

                <div class="bg-surface-base border border-surface-border rounded-xl p-4 sm:p-6 text-left flex flex-col gap-3">
                    @if($kartu->murid && $kartu->murid->pasfoto_url)
                        <div class="flex justify-center mb-3">
                            <div class="w-20 h-26 rounded border border-surface-border p-0.5 bg-white shadow-xs flex-shrink-0">
                                <img src="{{ asset('storage/' . $kartu->murid->pasfoto_url) }}" alt="Pasfoto" class="w-full h-full object-cover rounded-xs">
                            </div>
                        </div>
                    @endif
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">Nomor Kartu</span>
                        <span class="text-sm font-bold font-mono text-navy-800">{{ $kartu->nomor_kartu }}</span>
                    </div>
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">Nama Lengkap</span>
                        <span class="text-sm font-bold text-ink-900 uppercase">{{ $kartu->murid->nama_lengkap ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">NIS (Nomor Induk Siswa)</span>
                        <span class="text-sm font-bold font-mono text-ink-900">{{ $kartu->murid->nomor_induk ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">NISN (Nasional)</span>
                        <span class="text-sm font-semibold font-mono text-ink-900">{{ $kartu->murid->nisn ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">No. Register Buku Induk</span>
                        <span class="text-sm font-mono text-muted-600">{{ $kartu->murid->nomor_register ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">Program Pendidikan</span>
                        <span class="lencana lencana-biru text-[10px]">{{ $kartu->murid->program_pendidikan ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-surface-border pb-3 items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">Tanggal Terbit</span>
                        <span class="text-sm text-muted-600">{{ $kartu->tanggal_terbit->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-bold text-muted-400 tracking-widest uppercase">Masa Berlaku</span>
                        <span class="text-sm font-semibold text-emerald-700">
                            {{ $kartu->tanggal_kadaluarsa ? $kartu->tanggal_kadaluarsa->translatedFormat('d F Y') : 'Aktif' }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('beranda') }}" class="btn btn-kaca btn-lg w-full justify-center mt-6 sm:mt-8 min-h-[44px]">
                    Kembali ke Beranda
                </a>
            </div>
        @else
            <div class="kartu animasi-masuk p-5 sm:p-8 md:p-10 text-center">
                <div class="w-16 h-16 rounded-full bg-status-crimson-bg color-status-crimson flex items-center justify-center mx-auto mb-6 border border-rose-200">
                    <x-komponen.ikon nama="alert" kelas="w-8 h-8" />
                </div>

                <h1 class="text-xl font-extrabold text-ink-900 mb-2 tracking-tight">KARTU TIDAK VALID</h1>
                <p class="text-muted-600 text-[15px] mb-8 leading-relaxed">
                    Kode identitas kartu yang Anda pindaikan tidak terdaftar atau telah dicabut dari sistem resmi {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}.
                </p>

                <a href="{{ route('beranda') }}" class="btn btn-kaca btn-lg w-full justify-center min-h-[44px]">
                    Kembali ke Beranda
                </a>
            </div>
        @endif

    </div>
</section>

@endsection

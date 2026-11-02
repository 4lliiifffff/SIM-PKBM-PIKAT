@extends('layouts.publik')

@section('judul', $program->judul . ' - ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', $program->deskripsi_singkat)

@section('konten')

{{-- Header --}}
<section class="py-8 sm:py-12 md:py-16 border-b border-surface-border relative overflow-hidden" aria-label="Detail Program">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(30,58,138,0.02)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    <div class="wadah relative z-2">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-6">
            <ol class="flex flex-wrap items-center gap-2 list-none text-xs text-muted-400">
                <li><a href="{{ route('beranda') }}" class="text-muted-400 hover:text-ink-900 transition-colors">Beranda</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('program.index') }}" class="text-muted-400 hover:text-ink-900 transition-colors">Program</a></li>
                <li aria-hidden="true">/</li>
                <li class="text-muted-600" aria-current="page">{{ $program->judul }}</li>
            </ol>
        </nav>

        <h1 class="h-hero aniamsi-masuk delay-100 text-ink-900 font-extrabold tracking-tight">
            {{ $program->judul }}
        </h1>
        <div class="aniamsi-masuk delay-300 flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-3.5 mt-6 sm:mt-8 w-full sm:w-auto">
            <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode('Halo Admin PKBM, saya tertarik mendaftar program ' . $program->judul . ' di PKBM Pintar Berbakat.') }}"
               target="_blank" rel="noopener noreferrer" class="btn btn-primer btn-xl w-full sm:w-auto justify-center">
                Daftar Program Ini
                <span class="btn-icon-trail" aria-hidden="true">↗</span>
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-kaca btn-xl w-full sm:w-auto justify-center">Tanya Admin</a>
        </div>
    </div>
</section>

<section class="py-10 sm:py-16" aria-label="Detail Program">
    <div class="wadah">
        <div class="grid grid-cols-1 lg:grid-cols-[1.6fr_1fr] gap-8 lg:gap-12 items-start">

            {{-- Konten Utama --}}
            <div class="space-y-6">
                {{-- Deskripsi --}}
                <div class="kartu aniamsi-masuk p-5 sm:p-8 md:p-10">
                    <h2 class="h-card mb-5 text-ink-900">Tentang Program</h2>
                    <div class="text-muted-600 leading-relaxed text-[15px] space-y-4">
                        {!! $program->deskripsi_lengkap !!}
                    </div>
                </div>

                {{-- Persyaratan --}}
                @if($program->syarat_json)
                    <div class="kartu aniamsi-masuk delay-200 p-5 sm:p-8 md:p-10">
                        <h2 class="h-card mb-6 text-ink-900">Persyaratan Pendaftaran</h2>
                        <ul class="flex flex-col gap-3.5 list-none">
                            @foreach($program->syarat_json as $syarat)
                                <li class="flex items-start gap-3.5">
                                    <span class="w-6 h-6 rounded-lg bg-status-success-bg border border-status-success-border flex items-center justify-center shrink-0 text-status-success mt-0.5">
                                        <x-komponen.ikon nama="check" kelas="w-3 h-3" />
                                    </span>
                                    <span class="text-[15px] text-muted-600 leading-relaxed">{{ $syarat }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:sticky lg:top-28 flex flex-col gap-5">
                {{-- CTA Card --}}
                <div class="kartu animasi-masuk-kanan p-5 sm:p-8 text-center bg-[radial-gradient(ellipse_at_top_right,rgba(59,130,246,0.01),rgba(16,185,129,0.01))]">
                    <div class="w-12 h-12 mx-auto mb-4 rounded-lg bg-surface-base border border-surface-border flex items-center justify-center text-ink-900">
                        <x-komponen.ikon nama="academic" kelas="w-6 h-6" />
                    </div>
                    <h3 class="h-card text-ink-900 mb-2">Siap Daftar?</h3>
                    <p class="text-xs text-muted-600 leading-relaxed mb-6">
                        Konsultasi gratis dengan tim admin kami. Tanpa biaya, tanpa komitmen.
                    </p>
                    <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode('Halo Admin PKBM, saya ingin mendaftar program ' . $program->judul . '.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-emerald btn-lg w-full justify-center">
                        Hubungi via WhatsApp
                        <span class="btn-icon-trail" aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ route('kontak') }}" class="btn btn-kaca btn-sm w-full justify-center mt-3">
                        Isi Formulir Online
                    </a>
                </div>

                {{-- Program Lain --}}
                @if($programLain->count() > 0)
                    <div class="kartu animasi-masuk-kanan delay-200 p-4.5 sm:p-6">
                        <h3 class="text-[10px] font-bold text-muted-400 tracking-widest uppercase mb-4">Program Lainnya</h3>
                        <div class="flex flex-col gap-2">
                            @foreach($programLain as $lain)
                                <a href="{{ route('program.tampil', $lain->slug) }}"
                                   class="flex items-center gap-3 p-2.5 rounded-lg text-decoration-none hover:bg-surface-subtle transition-colors group">
                                    <div class="w-8 h-8 rounded-lg bg-surface-base border border-surface-border text-ink-900 flex items-center justify-center shrink-0">
                                        <x-komponen.ikon nama="book" kelas="w-4 h-4 text-muted-600 group-hover:text-ink-900 transition-colors" />
                                    </div>
                                    <span class="text-sm font-semibold text-muted-600 group-hover:text-ink-900 transition-colors">{{ $lain->judul }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection

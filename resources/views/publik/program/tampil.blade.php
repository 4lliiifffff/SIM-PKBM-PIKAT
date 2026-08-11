@extends('layouts.publik')

@section('judul', $program->judul . ' — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', $program->deskripsi_singkat)

@section('konten')

{{-- Header --}}
<section class="py-20 md:py-24 border-b border-[#EAEAEA] relative overflow-hidden" aria-label="Detail Program">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(30,58,138,0.02)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    <div class="wadah relative z-2">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-6">
            <ol class="flex flex-wrap items-center gap-2 list-none text-xs text-[#A09F9C]">
                <li><a href="{{ route('beranda') }}" class="text-[#A09F9C] hover:text-[#111111] transition-colors">Beranda</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('program.index') }}" class="text-[#A09F9C] hover:text-[#111111] transition-colors">Program</a></li>
                <li aria-hidden="true">/</li>
                <li class="text-[#787774]" aria-current="page">{{ $program->judul }}</li>
            </ol>
        </nav>

        <h1 class="h-hero aniamsi-masuk delay-100 text-[#111111] font-extrabold tracking-tight">
            {{ $program->judul }}
        </h1>
        <p class="aniamsi-masuk delay-200 text-[#787774] text-lg leading-relaxed mt-4 max-w-[42rem]">
            {{ $program->deskripsi_singkat }}
        </p>
        <div class="aniamsi-masuk delay-300 flex flex-wrap gap-3.5 mt-8">
            <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode('Halo Admin PKBM, saya tertarik mendaftar program ' . $program->judul . ' di PKBM Pintar Berbakat.') }}"
               target="_blank" rel="noopener noreferrer" class="btn btn-primer btn-xl">
                Daftar Program Ini
                <span class="btn-icon-trail" aria-hidden="true">↗</span>
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-kaca btn-xl">Tanya Admin</a>
        </div>
    </div>
</section>

<section class="py-16" aria-label="Detail Program">
    <div class="wadah">
        <div class="grid grid-cols-1 lg:grid-cols-[1.6fr_1fr] gap-12 items-start">

            {{-- Konten Utama --}}
            <div class="space-y-6">
                {{-- Deskripsi --}}
                <div class="kartu aniamsi-masuk p-10">
                    <h2 class="h-card mb-5 text-[#111111]">Tentang Program</h2>
                    <div class="text-[#787774] leading-relaxed text-[15px] space-y-4">
                        {!! $program->deskripsi_lengkap !!}
                    </div>
                </div>

                {{-- Persyaratan --}}
                @if($program->syarat_json)
                    <div class="kartu aniamsi-masuk delay-200 p-10">
                        <h2 class="h-card mb-6 text-[#111111]">Persyaratan Pendaftaran</h2>
                        <ul class="flex flex-col gap-3.5 list-none">
                            @foreach($program->syarat_json as $syarat)
                                <li class="flex items-start gap-3.5">
                                    <span class="w-6 h-6 rounded-lg bg-[#EDF3EC] border border-[#A7F3D0] flex items-center justify-center shrink-0 text-[#346538] mt-0.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span class="text-[15px] text-[#787774] leading-relaxed">{{ $syarat }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:sticky lg:top-28 flex flex-col gap-5">
                {{-- CTA Card --}}
                <div class="kartu animasi-masuk-kanan p-8 text-center bg-[radial-gradient(ellipse_at_top_right,rgba(59,130,246,0.01),rgba(16,185,129,0.01))]">
                    <div class="w-12 h-12 mx-auto mb-4 rounded-lg bg-[#FBFBFA] border border-[#EAEAEA] flex items-center justify-center text-[#111111]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84 50.58 50.58 0 00-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
                    </div>
                    <h3 class="h-card text-[#111111] mb-2">Siap Daftar?</h3>
                    <p class="text-xs text-[#787774] leading-relaxed mb-6">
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
                    <div class="kartu animasi-masuk-kanan delay-200 p-6">
                        <h3 class="text-[10px] font-bold text-[#A09F9C] tracking-widest uppercase mb-4">Program Lainnya</h3>
                        <div class="flex flex-col gap-2">
                            @foreach($programLain as $lain)
                                <a href="{{ route('program.tampil', $lain->slug) }}"
                                   class="flex items-center gap-3 p-2.5 rounded-lg text-decoration-none hover:bg-[#F9F9F8] transition-colors group">
                                    <div class="w-8 h-8 rounded-lg bg-[#FBFBFA] border border-[#EAEAEA] text-[#111111] flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#787774] group-hover:text-[#111111] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    </div>
                                    <span class="text-sm font-semibold text-[#787774] group-hover:text-[#111111] transition-colors">{{ $lain->judul }}</span>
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

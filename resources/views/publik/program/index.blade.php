@extends('layouts.publik')

@section('judul', 'Program Pendidikan - ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Tersedia Program Pendidikan Kesetaraan Paket A (setara SD), Paket B (setara SMP), dan Paket C (setara SMA) di ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))

@section('konten')

{{-- Header --}}
<section class="py-8 sm:py-12 md:py-16 border-b border-surface-border relative overflow-hidden" aria-label="Program Pendidikan">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(5,150,105,0.02)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    <div class="wadah relative z-2">
        <h1 class="h-hero animasi-masuk delay-100 text-ink-900 font-extrabold tracking-tight">
            Pilih Program <span class="font-serif text-muted-600 italic font-normal tracking-normal">yang Tepat</span>
        </h1>
    </div>
</section>

<section class="py-10 sm:py-16" aria-label="Daftar Program">
    <div class="wadah">
        {{-- Pencarian Program --}}
        <div class="flex justify-end mb-8 sm:mb-12 animasi-masuk">
            <form action="{{ route('program.index') }}" method="GET" class="relative max-w-full sm:max-w-xs w-full">
                <input type="text" name="cari" value="{{ $cari ?? '' }}" placeholder="Cari program..." class="w-full px-3.5 py-2 pl-9 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-navy-800 focus:ring-1 focus:ring-navy-800">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <x-komponen.ikon nama="search" kelas="w-4 h-4" strokeWidth="2.5" />
                </span>
                @if(!empty($cari))
                    <a href="{{ route('program.index') }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-muted-600 hover:text-ink-900 font-bold p-1"><x-komponen.ikon nama="silang" kelas="w-3.5 h-3.5" /></a>
                @endif
            </form>
        </div>

        @php
            $programIconNames = ['book', 'academic', 'briefcase', 'star'];
        @endphp

        @if(count($program) > 0)
            @php
                $countP = count($program);
                if ($countP === 1) {
                    $pGridClass = 'max-w-xl mx-auto';
                } elseif ($countP === 2) {
                    $pGridClass = 'grid grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto gap-8';
                } elseif ($countP === 3) {
                    $pGridClass = 'grid grid-cols-1 md:grid-cols-3 gap-8';
                } else {
                    $pGridClass = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6';
                }
            @endphp
            <div class="{{ $pGridClass }}">
                @foreach($program as $index => $p)
                    <article class="kartu animasi-masuk delay-{{ ($index+1)*150 }} p-5 sm:p-7 md:p-9 flex flex-col gap-5 sm:gap-6 justify-between h-full">
                        {{-- Icon --}}
                        <!-- <div class="w-10 h-10 rounded-lg bg-surface-base border border-surface-border flex items-center justify-center text-ink-900 shrink-0">
                            <x-komponen.ikon :nama="$programIconNames[$index % 4]" kelas="w-5 h-5" strokeWidth="1.75" />
                        </div> -->

                        {{-- Content --}}
                        <div class="flex-1 mt-2">
                            <div class="flex items-center justify-between gap-4 mb-2.5">
                                <h2 class="h-card text-ink-900">{{ $p->judul }}</h2>
                                @if($p->is_aktif)
                                    <span class="lencana lencana-emerald text-[10px] shrink-0">Buka</span>
                                @else
                                    <span class="lencana lencana-abu text-[10px] shrink-0">Segera</span>
                                @endif
                            </div>
                            <p class="text-muted-600 text-[14px] leading-relaxed">
                                {{ $p->deskripsi_singkat }}
                            </p>

                            {{-- Syarat Singkat --}}
                            @if($p->syarat_json)
                                <ul class="mt-5 flex flex-col gap-2 list-none">
                                    @foreach(array_slice($p->syarat_json, 0, 2) as $syarat)
                                        <li class="flex items-start gap-2 text-xs text-muted-600">
                                            <span class="inline-block w-1.5 h-1.5 bg-ink-900 rounded-full mt-1.5 shrink-0"></span>
                                            {{ $syarat }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        {{-- CTA --}}
                        <a href="{{ route('program.tampil', $p->slug) }}"
                           class="btn btn-kaca btn-sm w-full sm:w-auto justify-center sm:self-start">
                            Pelajari Selengkapnya →
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-20 px-6 animasi-masuk w-full">
                <div class="w-14 h-14 mx-auto mb-5 rounded-lg bg-surface-base border border-surface-border flex items-center justify-center text-muted-400">
                    <x-komponen.ikon nama="search" kelas="w-6 h-6" strokeWidth="1.5" />
                </div>
                <h2 class="text-lg font-semibold text-ink-900 mb-2">Program Tidak Ditemukan</h2>
                <p class="text-xs text-muted-600 mb-6 max-w-[24rem] mx-auto leading-relaxed">
                    Tidak ada program pendidikan yang cocok dengan kata kunci pencarian Anda. Coba gunakan kata kunci lain.
                </p>
                <a href="{{ route('program.index') }}" class="btn btn-kaca btn-sm">Lihat Semua Program</a>
            </div>
        @endif

        {{-- CTA Banner --}}
        <div class="kartu animasi-masuk mt-12 sm:mt-16 p-6 sm:p-8 md:p-10 bg-[radial-gradient(ellipse_at_top_right,rgba(16,185,129,0.01),rgba(59,130,246,0.01))]">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-xl">
                    <h2 class="h-card text-ink-900 mb-2">Bingung Memilih Program?</h2>
                    <p class="text-muted-600 text-sm leading-relaxed">Konsultasikan kebutuhan Anda dengan tim admin kami - gratis dan tanpa komitmen.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-3.5 w-full md:w-auto shrink-0">
                    <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode('Halo Admin PKBM, saya ingin berkonsultasi mengenai pemilihan program pendidikan.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-emerald btn-lg w-full sm:w-auto justify-center text-center">
                        Konsultasi via WA
                        <span class="btn-icon-trail" aria-hidden="true">&nearr;</span>
                    </a>
                    <a href="{{ route('kontak') }}" class="btn btn-kaca btn-lg w-full sm:w-auto justify-center text-center">
                        Formulir Online
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

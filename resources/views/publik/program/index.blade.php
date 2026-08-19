@extends('layouts.publik')

@section('judul', 'Program Pendidikan — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Tersedia Program Paket A (setara SD), Paket B (setara SMP), Paket C (setara SMA), dan Kursus Vokasi di ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))

@section('konten')

{{-- Header --}}
<section class="py-12 md:py-16 border-b border-surface-border relative overflow-hidden" aria-label="Program Pendidikan">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(5,150,105,0.02)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    <div class="wadah relative z-2">
        <h1 class="h-hero aniamsi-masuk delay-100 text-ink-900 font-extrabold tracking-tight">
            Pilih Program <span class="font-serif text-muted-600 italic font-normal tracking-normal">yang Tepat</span>
        </h1>
    </div>
</section>

<section class="py-16" aria-label="Daftar Program">
    <div class="wadah">
        {{-- Pencarian Program --}}
        <div class="flex justify-end mb-12 aniamsi-masuk">
            <form action="{{ route('program.index') }}" method="GET" class="relative max-w-xs w-full">
                <input type="text" name="cari" value="{{ $cari ?? '' }}" placeholder="Cari program..." class="w-full px-3.5 py-2 pl-9 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-navy-800 focus:ring-1 focus:ring-navy-800">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                @if(!empty($cari))
                    <a href="{{ route('program.index') }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-muted-600 hover:text-ink-900 font-bold">✕</a>
                @endif
            </form>
        </div>

        @php
            $programIcons = [
                '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.904a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z M12 14v6.5"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l5.654-4.654m0 0l3.03-2.496c.385-.317.627-.74.767-1.208M9.833 9.833l5.877-5.877a2.652 2.652 0 013.75 3.75l-5.877 5.877"/>'
            ];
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
                    <article class="kartu aniamsi-masuk delay-{{ ($index+1)*150 }} p-9 flex flex-col gap-6 justify-between h-full">
                        {{-- Icon --}}
                        <div class="w-10 h-10 rounded-lg bg-surface-base border border-surface-border flex items-center justify-center text-ink-900 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">{!! $programIcons[$index % 4] !!}</svg>
                        </div>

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
                           class="btn btn-kaca btn-sm self-start">
                            Pelajari Selengkapnya →
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-20 px-6 aniamsi-masuk w-full">
                <div class="w-14 h-14 mx-auto mb-5 rounded-lg bg-surface-base border border-surface-border flex items-center justify-center text-muted-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                <h2 class="text-lg font-semibold text-ink-900 mb-2">Program Tidak Ditemukan</h2>
                <p class="text-xs text-muted-600 mb-6 max-w-[24rem] mx-auto leading-relaxed">
                    Tidak ada program pendidikan yang cocok dengan kata kunci pencarian Anda. Coba gunakan kata kunci lain.
                </p>
                <a href="{{ route('program.index') }}" class="btn btn-kaca btn-sm">Lihat Semua Program</a>
            </div>
        @endif

        {{-- CTA Banner --}}
        <div class="kartu aniamsi-masuk mt-16 p-12 bg-[radial-gradient(ellipse_at_top_right,rgba(16,185,129,0.01),rgba(59,130,246,0.01))]">
            <div class="flex items-center justify-between gap-10 flex-wrap">
                <div>
                    <h2 class="h-card text-ink-900 mb-2">Bingung Memilih Program?</h2>
                    <p class="text-muted-600 text-sm leading-relaxed">Konsultasikan kebutuhan Anda dengan tim admin kami — gratis dan tanpa komitmen.</p>
                </div>
                <div class="flex gap-3.5 flex-wrap shrink-0">
                    <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode('Halo Admin PKBM, saya ingin berkonsultasi mengenai pemilihan program pendidikan.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-emerald btn-lg">
                        Konsultasi via WA ↗
                    </a>
                    <a href="{{ route('kontak') }}" class="btn btn-kaca btn-lg">
                        Formulir Online
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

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

                {{-- Kurikulum Resmi & Regulasi (Integrasi Data Akreditasi BAN-PDM) --}}
                @if($kurikulumUtama)
                    <div class="kartu aniamsi-masuk delay-100 p-5 sm:p-8 md:p-10 border-navy-800/15 bg-gradient-to-br from-white via-surface-subtle/50 to-navy-800/5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-surface-border">
                            <div>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-mono font-bold uppercase tracking-wider bg-navy-800/10 text-navy-800 border border-navy-800/20">
                                    Kurikulum Resmi Terakreditasi
                                </span>
                                <h2 class="h-card text-ink-900 mt-2">{{ $kurikulumUtama->nama_kurikulum }}</h2>
                            </div>
                            @if($kurikulumUtama->dokumen_url)
                                <a href="{{ asset('storage/'.$kurikulumUtama->dokumen_url) }}" target="_blank"
                                   class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-navy-800 bg-white border border-navy-800/20 hover:bg-navy-800 hover:text-white transition-all shadow-2xs">
                                    <x-komponen.ikon nama="download" kelas="w-3.5 h-3.5" />
                                    <span>Unduh Dokumen Kurikulum</span>
                                </a>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                            <div class="p-4 rounded-xl bg-white border border-surface-border">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-400 block mb-1">Acuan Regulasi</span>
                                <p class="text-xs font-semibold text-ink-900 leading-relaxed">
                                    {{ $kurikulumUtama->acuan_regulasi ?? 'Permendikbudristek No. 12 Tahun 2024' }}
                                </p>
                            </div>
                            <div class="p-4 rounded-xl bg-white border border-surface-border">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-400 block mb-1">Komposisi Pembelajaran</span>
                                <p class="text-xs font-semibold text-ink-900">
                                    Teori: <span class="text-navy-800 font-bold">{{ $kurikulumUtama->persen_teori ?? 60 }}%</span> |
                                    Praktik & Mandiri: <span class="text-emerald-700 font-bold">{{ $kurikulumUtama->persen_praktik ?? 40 }}%</span>
                                </p>
                            </div>
                        </div>

                        {{-- Proporsi Jam Belajar Kesetaraan --}}
                        <div class="bg-white rounded-xl p-4 border border-surface-border">
                            <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider mb-3">
                                Alokasi Waktu Pembelajaran Kesetaraan (Jam Pelajaran)
                            </h3>
                            <div class="grid grid-cols-3 gap-2.5 text-center">
                                <div class="p-2.5 rounded-lg bg-surface-subtle">
                                    <span class="block text-lg font-mono font-bold text-navy-800">{{ $kurikulumUtama->jam_tatap_muka ?? 0 }}</span>
                                    <span class="text-[10px] text-muted-600 font-medium">Tatap Muka</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-surface-subtle">
                                    <span class="block text-lg font-mono font-bold text-sky-700">{{ $kurikulumUtama->jam_tutorial ?? 0 }}</span>
                                    <span class="text-[10px] text-muted-600 font-medium">Tutorial</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-surface-subtle">
                                    <span class="block text-lg font-mono font-bold text-emerald-700">{{ $kurikulumUtama->jam_mandiri ?? 0 }}</span>
                                    <span class="text-[10px] text-muted-600 font-medium">Belajar Mandiri</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Standar Kompetensi Lulusan (SKL) --}}
                @if(!empty($program->skl))
                    <div class="kartu aniamsi-masuk delay-150 p-5 sm:p-8 md:p-10 border-surface-border">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-muted-400">Standar 1 BAN-PDM</span>
                        </div>
                        <h2 class="h-card mb-4 text-ink-900">Standar Kompetensi Lulusan (SKL)</h2>
                        <div class="p-4.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs sm:text-sm text-slate-700 leading-relaxed font-normal">
                            {{ $program->skl }}
                        </div>
                    </div>
                @endif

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

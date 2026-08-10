@extends('layouts.publik')

@section('judul', $program->judul . ' — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', $program->deskripsi_singkat)

@section('konten')

{{-- Header --}}
<section class="seksi-xl" style="padding-bottom:3rem;" aria-label="Detail Program">
    <div class="orb orb-biru"    aria-hidden="true"></div>
    <div class="orb orb-emerald" aria-hidden="true"></div>
    <div class="wadah" style="position:relative; z-index:2;">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" style="margin-bottom:1.5rem;">
            <ol style="display:flex; align-items:center; gap:0.5rem; list-style:none; font-size:0.8125rem; color:var(--text-muted);">
                <li><a href="{{ route('beranda') }}" style="color:var(--text-muted); text-decoration:none;">Beranda</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('program.index') }}" style="color:var(--text-muted); text-decoration:none;">Program</a></li>
                <li aria-hidden="true">/</li>
                <li style="color:var(--text-secondary);" aria-current="page">{{ $program->judul }}</li>
            </ol>
        </nav>

        <div class="aniamsi-masuk" style="margin-bottom:1rem;">
            <span class="eyebrow eyebrow-emerald">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Program Pendidikan
            </span>
        </div>
        <h1 class="h-hero aniamsi-masuk delay-100" style="margin-bottom:1.25rem;">
            {{ $program->judul }}
        </h1>
        <p class="aniamsi-masuk delay-200" style="font-size:1.0625rem; color:var(--text-secondary); line-height:1.7; max-width:42rem;">
            {{ $program->deskripsi_singkat }}
        </p>
        <div class="aniamsi-masuk delay-300" style="display:flex; gap:1rem; flex-wrap:wrap; margin-top:2rem;">
            <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode('Halo, saya tertarik mendaftar program ' . $program->judul . ' di PKBM Pintar Berbakat.') }}"
               target="_blank" rel="noopener noreferrer" class="btn btn-primer btn-xl">
                Daftar Program Ini
                <span class="btn-icon-trail" aria-hidden="true">↗</span>
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-kaca btn-xl">Tanya Admin</a>
        </div>
    </div>
</section>

<section class="seksi" style="padding-top:0;" aria-label="Detail Program">
    <div class="wadah">
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:3rem; align-items:flex-start;">

            {{-- Konten Utama --}}
            <div>
                {{-- Deskripsi --}}
                <div class="kartu aniamsi-masuk" style="padding:2rem; margin-bottom:1.5rem;">
                    <h2 class="h-card" style="margin-bottom:1rem;">Tentang Program</h2>
                    <div style="color:var(--text-secondary); line-height:1.8; font-size:0.9375rem;">
                        {!! $program->deskripsi_lengkap !!}
                    </div>
                </div>

                {{-- Persyaratan --}}
                @if($program->syarat_json)
                    <div class="kartu aniamsi-masuk delay-200" style="padding:2rem;">
                        <h2 class="h-card" style="margin-bottom:1.25rem;">Persyaratan Pendaftaran</h2>
                        <ul style="display:flex; flex-direction:column; gap:0.75rem; list-style:none;">
                            @foreach($program->syarat_json as $syarat)
                                <li style="display:flex; align-items:flex-start; gap:0.875rem;">
                                    <span style="width:1.5rem; height:1.5rem; border-radius:50%; background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.2); display:flex; align-items:center; justify-content:center; flex-shrink:0; color:var(--text-emerald); margin-top:0.1rem;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span style="font-size:0.9375rem; color:var(--text-secondary); line-height:1.6;">{{ $syarat }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div style="position:sticky; top:7rem; display:flex; flex-direction:column; gap:1rem;">
                {{-- CTA Card --}}
                <div class="kartu-shell animasi-masuk-kanan">
                    <div class="kartu-inti" style="padding:1.75rem; text-align:center; background:linear-gradient(135deg, rgba(59,130,246,0.06), rgba(16,185,129,0.03));">
                        <div style="width:3rem; height:3rem; margin:0 auto 0.875rem; border-radius:0.875rem; background:rgba(59,130,246,0.1); border:1px solid rgba(59,130,246,0.2); display:flex; align-items:center; justify-content:center; color:var(--text-accent);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84 50.58 50.58 0 00-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
                        </div>
                        <h3 class="h-card" style="margin-bottom:0.5rem; color:var(--text-primary);">Siap Daftar?</h3>
                        <p style="font-size:0.875rem; color:var(--text-secondary); line-height:1.6; margin-bottom:1.5rem;">
                            Konsultasi gratis dengan tim admin kami. Tanpa biaya, tanpa komitmen.
                        </p>
                        <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode('Halo, saya ingin mendaftar program ' . $program->judul . '.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="btn btn-emerald btn-lg" style="width:100%; justify-content:center;">
                            Hubungi via WhatsApp
                            <span class="btn-icon-trail" aria-hidden="true">↗</span>
                        </a>
                        <a href="{{ route('kontak') }}" class="btn btn-kaca btn-sm" style="width:100%; justify-content:center; margin-top:0.75rem;">
                            Isi Formulir Online
                        </a>
                    </div>
                </div>

                {{-- Program Lain --}}
                @if($programLain->count() > 0)
                    <div class="kartu animasi-masuk-kanan delay-200" style="padding:1.5rem;">
                        <h3 style="font-size:0.875rem; font-weight:600; color:var(--text-muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:1rem;">Program Lainnya</h3>
                        <div style="display:flex; flex-direction:column; gap:0.5rem;">
                            @foreach($programLain as $lain)
                                <a href="{{ route('program.tampil', $lain->slug) }}"
                                   style="display:flex; align-items:center; gap:0.75rem; padding:0.75rem; border-radius:0.75rem; text-decoration:none; transition:background 200ms ease;"
                                   onmouseover="this.style.background='var(--surface-card-hover)'"
                                   onmouseout="this.style.background='transparent'">
                                    <div style="width:2rem; height:2rem; border-radius:0.5rem; background:rgba(59,130,246,0.1); color:var(--text-accent); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    </div>
                                    <span style="font-size:0.875rem; font-weight:500; color:var(--text-secondary);">{{ $lain->judul }}</span>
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

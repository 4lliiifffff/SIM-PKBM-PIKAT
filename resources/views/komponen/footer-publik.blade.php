<footer class="footer" role="contentinfo">
    <div class="wadah">
        <div class="footer-grid">
            {{-- Brand Column --}}
            <div>
                <a href="{{ route('beranda') }}" class="nav-logo"
                    aria-label="{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}">
                    <img src="{{ asset('storage/PKBM Pintar Berbakat.jpg.jpeg') }}"
                        alt="Logo {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}" 
                        class="h-12 w-auto object-contain rounded-md">
                    <span style="font-weight:700; font-size:1rem;">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</span>
                </a>
                <p class="footer-brand-desc">
                    {{ setting('deskripsi_singkat', 'Pusat Kegiatan Belajar Masyarakat yang berkomitmen menghadirkan pendidikan berkualitas, inklusif, dan terjangkau bagi seluruh lapisan masyarakat.') }}
                </p>

                {{-- Social Media --}}
                <div style="display:flex; gap:0.75rem; margin-top:1.25rem; flex-wrap:wrap;">
                    @if(setting('sosmed_instagram'))
                        <a href="{{ setting('sosmed_instagram') }}" target="_blank" rel="noopener noreferrer"
                            class="footer-sosmed-btn" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: currentColor; flex-shrink: 0;">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                            Instagram
                        </a>
                    @endif
                    @if(setting('sosmed_facebook'))
                        <a href="{{ setting('sosmed_facebook') }}" target="_blank" rel="noopener noreferrer"
                            class="footer-sosmed-btn" aria-label="Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: currentColor; flex-shrink: 0;">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                            Facebook
                        </a>
                    @endif
                    @if(setting('sosmed_youtube'))
                        <a href="{{ setting('sosmed_youtube') }}" target="_blank" rel="noopener noreferrer"
                            class="footer-sosmed-btn" aria-label="YouTube">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: currentColor; flex-shrink: 0;">
                                <path
                                    d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                            </svg>
                            YouTube
                        </a>
                    @endif
                </div>
            </div>

            {{-- Program Links (Dinamis dari Database) --}}
            <div>
                <p class="footer-judul-kolom">Program</p>
                @php
                    $footerProgramList = \App\Models\ProgramPendidikan::where('is_aktif', true)->orderBy('urutan')->get();
                @endphp
                @forelse($footerProgramList as $fp)
                    <a href="{{ route('program.tampil', $fp->slug) }}" class="footer-link">{{ $fp->judul }}</a>
                @empty
                    <a href="{{ route('program.index') }}" class="footer-link">Semua Program</a>
                @endforelse
            </div>

            {{-- Info Links --}}
            <div>
                <p class="footer-judul-kolom">Informasi</p>
                <a href="{{ route('beranda') }}" class="footer-link">Beranda</a>
                <a href="{{ route('berita.index') }}" class="footer-link">Berita & Pengumuman</a>
                <a href="{{ route('kontak') }}" class="footer-link">Hubungi Kami</a>
                <a href="{{ route('auth.masuk') }}" class="footer-link">Portal Pengguna</a>
            </div>

            {{-- Contact Info --}}
            <div>
                <p class="footer-judul-kolom">Kontak</p>
                @if(setting('alamat_lembaga'))
                    <p style="font-size:0.875rem; color:var(--text-secondary); line-height:1.6; margin-bottom:0.75rem;">
                        {{ setting('alamat_lembaga') }}
                    </p>
                @endif
                @if(setting('jam_operasional'))
                    <p
                        style="font-size:0.8125rem; color:var(--text-secondary); margin-bottom:0.5rem; display:flex; align-items:center; gap:0.375rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.5" style="width: 14px; height: 14px; stroke: var(--text-secondary); flex-shrink: 0;">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ setting('jam_operasional') }}
                    </p>
                @endif
                @if(setting('telepon_lembaga'))
                    <a href="tel:{{ setting('telepon_lembaga') }}" class="footer-link"
                        style="display:flex; align-items:center; gap:0.375rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.5" style="width: 14px; height: 14px; stroke: currentColor; flex-shrink: 0;">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.828-1.415-5.12-3.707-6.535-6.535l1.293-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                        {{ setting('telepon_lembaga') }}
                    </a>
                @endif
                @if(setting('email_lembaga'))
                    <a href="mailto:{{ setting('email_lembaga') }}" class="footer-link"
                        style="display:flex; align-items:center; gap:0.375rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.5" style="width: 14px; height: 14px; stroke: currentColor; flex-shrink: 0;">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                        {{ setting('email_lembaga') }}
                    </a>
                @endif
                @if(setting('wa_admin_phone'))
                    <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone') }}&text={{ urlencode(setting('wa_message_template', 'Halo, saya ingin bertanya tentang program PKBM.')) }}"
                        target="_blank" rel="noopener noreferrer" class="btn btn-emerald btn-sm"
                        style="margin-top:1rem; display:inline-flex;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: currentColor; flex-shrink: 0; margin-right: 0.25rem;">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                            <path
                                d="M12 0C5.373 0 0 5.373 0 12c0 2.116.553 4.104 1.523 5.825L0 24l6.335-1.652A11.954 11.954 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.893 0-3.668-.516-5.194-1.416l-.372-.22-3.854 1.006 1.03-3.745-.243-.386A9.937 9.937 0 0 1 2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z" />
                        </svg>
                        WhatsApp Admin
                    </a>
                @endif
            </div>
        </div>

        {{-- Footer Bottom --}}
        <div class="footer-bottom">
            <p style="font-size:0.8125rem; color:var(--text-muted);">
                &copy; {{ date('Y') }} {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}. Hak Cipta Dilindungi.
            </p>
            <p style="font-size:0.8125rem; color:var(--text-muted);">
                NPSN: {{ setting('npsn', '-') }} &middot; Terakreditasi Kemendikbudristek
            </p>
        </div>
    </div>
</footer>

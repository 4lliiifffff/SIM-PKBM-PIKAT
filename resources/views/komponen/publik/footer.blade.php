<footer class="footer" role="contentinfo">
    <div class="wadah">
        {{-- Pre-Footer Soft CTA Card --}}
        <div class="footer-pre-banner">
            <div class="footer-pre-banner-content">
                <div class="footer-pre-banner-text">
                    <h3 class="footer-pre-banner-title">Siap Melanjutkan Pendidikan Anda?</h3>
                    <p class="footer-pre-banner-desc">Dapatkan ijazah kesetaraan resmi Kemendikbudristek dengan jadwal belajar fleksibel.</p>
                </div>
                <div class="footer-pre-banner-actions">
                    <a href="{{ route('pmb.daftar') }}" class="footer-btn-primary">
                        Daftar PMB Online
                        <x-komponen.ikon nama="arrow-right" kelas="w-3.5 h-3.5" strokeWidth="2.5" />
                    </a>
                    @if(setting('wa_admin_phone'))
                        <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone') }}&text={{ urlencode(setting('wa_message_template', 'Halo, saya ingin bertanya tentang pendaftaran PKBM.')) }}"
                           target="_blank" rel="noopener noreferrer" class="footer-btn-secondary">
                            <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4 mr-1.5" />
                            Tanya CS
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Main Footer Grid --}}
        <div class="footer-grid">
            {{-- Brand Column --}}
            <div class="footer-brand-col">
                <a href="{{ route('beranda') }}" class="footer-brand-logo" aria-label="{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}">
                    <div class="footer-logo-bg">
                        <img src="{{ logo_situs() }}"
                            alt="Logo {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}" 
                            class="h-10 w-auto object-contain rounded">
                    </div>
                    <span class="footer-brand-name">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</span>
                </a>
                <p class="footer-brand-desc">
                    {{ setting('deskripsi_singkat', 'Pusat Kegiatan Belajar Masyarakat yang berkomitmen menghadirkan pendidikan berkualitas, inklusif, dan terjangkau bagi seluruh lapisan masyarakat.') }}
                </p>

                {{-- Social Media Pills --}}
                <div class="footer-sosmed-wrapper">
                    @if(setting('sosmed_instagram'))
                        <a href="{{ setting('sosmed_instagram') }}" target="_blank" rel="noopener noreferrer"
                            class="footer-sosmed-btn" aria-label="Instagram">
                            <x-komponen.ikon nama="instagram" kelas="w-4 h-4 mr-1.5 text-pink-500" />
                            Instagram
                        </a>
                    @endif
                    @if(setting('sosmed_facebook'))
                        <a href="{{ setting('sosmed_facebook') }}" target="_blank" rel="noopener noreferrer"
                            class="footer-sosmed-btn" aria-label="Facebook">
                            <x-komponen.ikon nama="facebook" kelas="w-4 h-4 mr-1.5 text-blue-600" />
                            Facebook
                        </a>
                    @endif
                    @if(setting('sosmed_youtube'))
                        <a href="{{ setting('sosmed_youtube') }}" target="_blank" rel="noopener noreferrer"
                            class="footer-sosmed-btn" aria-label="YouTube">
                            <x-komponen.ikon nama="youtube" kelas="w-4 h-4 mr-1.5 text-red-600" />
                            YouTube
                        </a>
                    @endif
                </div>
            </div>

            {{-- Program Links --}}
            <div>
                <p class="footer-judul-kolom">
                    <span class="footer-kolom-dot"></span>
                    Program Pendidikan
                </p>
                <div class="footer-nav-list">
                    @php
                        $footerProgramList = cache_koleksi_aman(
                            'footer_program_list',
                            3600,
                            \App\Models\ProgramPendidikan::class,
                            fn () => \App\Models\ProgramPendidikan::where('is_aktif', true)->orderBy('urutan')->get()
                        );
                    @endphp
                    @forelse($footerProgramList as $fp)
                        <a href="{{ route('program.tampil', $fp->slug) }}" class="footer-link">
                            <span class="footer-link-arrow">›</span>
                            {{ $fp->judul }}
                        </a>
                    @empty
                        <a href="{{ route('program.index') }}" class="footer-link">
                            <span class="footer-link-arrow">›</span>
                            Semua Program
                        </a>
                    @endforelse
                </div>
            </div>

            {{-- Info Links --}}
            <div>
                <p class="footer-judul-kolom">
                    <span class="footer-kolom-dot"></span>
                    Informasi & Navigasi
                </p>
                <div class="footer-nav-list">
                    <a href="{{ route('beranda') }}" class="footer-link"><span class="footer-link-arrow">›</span> Beranda</a>
                    <a href="{{ route('program.index') }}" class="footer-link"><span class="footer-link-arrow">›</span> Program Kesetaraan</a>
                    <a href="{{ route('berita.index') }}" class="footer-link"><span class="footer-link-arrow">›</span> Berita & Pengumuman</a>
                    <a href="{{ route('galeri.index') }}" class="footer-link"><span class="footer-link-arrow">›</span> Galeri Foto Kegiatan</a>
                    <a href="{{ route('kontak') }}" class="footer-link"><span class="footer-link-arrow">›</span> Hubungi Kami</a>
                    <a href="{{ route('pmb.daftar') }}" class="footer-link"><span class="footer-link-arrow">›</span> Pendaftaran PMB</a>
                    <a href="{{ route('auth.masuk') }}" class="footer-link"><span class="footer-link-arrow">›</span> Portal Murid / Tutor</a>
                </div>
            </div>

            {{-- Contact Info --}}
            <div>
                <p class="footer-judul-kolom">
                    <span class="footer-kolom-dot"></span>
                    Hubungi Kami
                </p>
                <div class="footer-contact-list">
                    @if(setting('alamat_lembaga'))
                        <div class="footer-contact-item">
                            <x-komponen.ikon nama="location" kelas="w-4 h-4 footer-contact-icon" />
                            <span class="footer-contact-text">{{ setting('alamat_lembaga') }}</span>
                        </div>
                    @endif

                    @if(setting('jam_operasional'))
                        <div class="footer-contact-item">
                            <x-komponen.ikon nama="clock" kelas="w-4 h-4 footer-contact-icon" />
                            <span class="footer-contact-text">{{ setting('jam_operasional') }}</span>
                        </div>
                    @endif

                    @if(setting('telepon_lembaga'))
                        <a href="tel:{{ setting('telepon_lembaga') }}" class="footer-contact-item footer-contact-link">
                            <x-komponen.ikon nama="phone" kelas="w-4 h-4 footer-contact-icon" />
                            <span class="footer-contact-text">{{ setting('telepon_lembaga') }}</span>
                        </a>
                    @endif

                    @if(setting('email_lembaga'))
                        <a href="mailto:{{ setting('email_lembaga') }}" class="footer-contact-item footer-contact-link">
                            <x-komponen.ikon nama="mail" kelas="w-4 h-4 footer-contact-icon" />
                            <span class="footer-contact-text">{{ setting('email_lembaga') }}</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Footer Bottom Bar --}}
        <div class="footer-bottom">
            <p class="footer-bottom-copy">
                &copy; {{ date('Y') }} {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}. Hak Cipta Dilindungi.
            </p>
            <div class="footer-bottom-badges">
                <span class="footer-badge">
                    NPSN: {{ setting('npsn', 'Terdaftar') }}
                </span>
                <span class="footer-badge">
                    <x-komponen.ikon nama="centang" kelas="w-3.5 h-3.5 text-emerald-600 inline-block mr-1" />Terakreditasi Kemendikbudristek
                </span>
            </div>
        </div>
    </div>
</footer>


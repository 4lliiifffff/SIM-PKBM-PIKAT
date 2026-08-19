@extends('layouts.admin')

@section('judul_halaman', 'Kartu Pelajar Digital')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('siswa.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Kartu Pelajar</span>
    </nav>
@endsection

@push('head')
    {{-- Client-side PDF generation --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


@endpush

@section('konten')
    <div class="flex flex-col items-center justify-center p-4">
                
                @if($kartu && $kartu->status === 'aktif')
                    {{-- Interactive 3D Flip Card --}}
                    <div class="preview-wrapper" id="card-click-trigger">
                        <div class="card-rotator" id="card-interactive-element">
                            
                            {{-- ==========================================
                                 CARD FRONT
                                 ========================================== --}}
                            <div class="card-face-layout card-face-front">
                                {{-- Header --}}
                                <header class="card-header-bar">
                                    <div class="header-logo-shield">
                                        <img src="{{ asset('storage/PKBM Pintar Berbakat.jpg.jpeg') }}" alt="Logo PKBM" class="w-full h-full object-cover">
                                    </div>
                                    <div class="text-center flex-1 px-3 leading-tight">
                                        <h2 class="text-[9.5px] font-black uppercase text-white tracking-wide mt-0.5">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</h2>
                                        <p class="text-[5.5px] text-slate-200 tracking-wide mt-0.5">{{ setting('alamat_lembaga', 'Jl. Pendidikan No. 1, Kota Jakarta Pusat') }} | Telp: {{ setting('telepon_lembaga', '(021) 1234-5678') }}</p>
                                    </div>
                                    <div class="w-[38px]"></div>
                                </header>
                                
                                {{-- Body --}}
                                <div class="card-body-section">
                                    {{-- Photo --}}
                                    <div class="w-[95px] h-[125px] rounded border border-navy-800 overflow-hidden bg-slate-200 shrink-0 flex items-center justify-center">
                                        @if($siswa->pasfoto_url)
                                            <img src="{{ asset('storage/' . $siswa->pasfoto_url) }}" alt="Foto Siswa" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-navy-800 text-white flex flex-col items-center justify-center font-extrabold tracking-wider select-none">
                                                <span class="text-3xl font-mono uppercase">{{ mb_substr($siswa->nama_lengkap, 0, 2, 'UTF-8') }}</span>
                                                <span class="text-[8px] opacity-75 font-sans mt-1 uppercase">SIMPIKAT</span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    {{-- Info fields --}}
                                    <div class="flex-1 min-w-0">
                                        <h3 class="card-front-title">KARTU PELAJAR SISWA</h3>
                                        
                                        <table class="card-info-table">
                                            <tr>
                                                <td class="card-info-label">Nama Lengkap</td>
                                                <td class="card-info-sep">:</td>
                                                <td class="card-info-value uppercase">{{ $siswa->nama_lengkap }}</td>
                                            </tr>
                                            <tr>
                                                <td class="card-info-label">NISN</td>
                                                <td class="card-info-sep">:</td>
                                                <td class="card-info-value font-mono">{{ $siswa->nisn ?? '0012345678' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="card-info-label">T.T.L</td>
                                                <td class="card-info-sep">:</td>
                                                <td class="card-info-value font-semibold">
                                                    {{ $siswa->tempat_lahir ?? 'Jakarta' }}, {{ $siswa->tanggal_lahir?->translatedFormat('d F Y') ?? '12 Mei 2008' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-info-label">Kelas</td>
                                                <td class="card-info-sep">:</td>
                                                <td class="card-info-value font-semibold">{{ $siswa->program_pendidikan }}</td>
                                            </tr>
                                            <tr>
                                                <td class="card-info-label">Alamat</td>
                                                <td class="card-info-sep">:</td>
                                                <td class="card-info-value font-medium text-slate-600 leading-tight">{{ $siswa->alamat_lengkap }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                
                                {{-- Footer --}}
                                <footer class="card-footer-bar">
                                    <span class="footer-text-link">Register Buku Induk Abadi | {{ request()->getHost() }}</span>
                                </footer>
                            </div>
                            
                            {{-- ==========================================
                                 CARD BACK
                                 ========================================== --}}
                            <div class="card-face-layout card-face-back">
                                {{-- Header --}}
                                <header class="card-header-bar">
                                    <div class="header-logo-shield">
                                        <img src="{{ asset('storage/PKBM Pintar Berbakat.jpg.jpeg') }}" alt="Logo PKBM" class="w-full h-full object-cover">
                                    </div>
                                    <div class="text-center flex-1 px-3 leading-tight">
                                        <h2 class="text-[9.5px] font-black uppercase text-white tracking-wide mt-0.5">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</h2>
                                        <p class="text-[5.5px] text-slate-200 tracking-wide mt-0.5">{{ setting('alamat_lembaga', 'Jl. Pendidikan No. 1, Kota Jakarta Pusat') }} | Telp: {{ setting('telepon_lembaga', '(021) 1234-5678') }}</p>
                                    </div>
                                    <div class="w-[38px]"></div>
                                </header>
                                
                                {{-- Body --}}
                                <div class="card-body-section gap-4">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="card-terms-title">SYARAT DAN KETENTUAN</h3>
                                        <ul class="card-terms-list">
                                            <li>Kartu ini merupakan identitas resmi pemegang kartu selama menjadi siswa aktif dan tidak dapat dipindahtangankan kepada pihak lain.</li>
                                            <li>Pemegang kartu wajib membawa dan menunjukkan kartu ini saat menggunakan fasilitas sekolah atau mengikuti kegiatan resmi kependidikan.</li>
                                            <li>Apabila kartu ini hilang atau rusak, pemegang kartu segera melapor ke bagian tata usaha, dan bagi yang menemukan harap mengembalikan ke alamat sekolah yang tertera.</li>
                                        </ul>
                                    </div>
                                    
                                    {{-- Official Seal & Badge frame --}}
                                    <div class="shrink-0 text-center flex flex-col items-center justify-center gap-1 self-center w-24 p-2 bg-slate-50/80 rounded-xl border border-slate-200/80">
                                        <div class="w-10 h-10 rounded-full border-2 border-dashed border-navy-800 flex items-center justify-center text-navy-800 mb-0.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        </div>
                                        <p class="text-[6px] text-navy-800 font-black uppercase tracking-wider leading-tight">DOKUMEN RESMI</p>
                                        <p class="text-[5px] text-slate-500 font-bold uppercase tracking-wider font-mono">TERVALIDASI</p>
                                    </div>
                                </div>
                                
                                {{-- Footer --}}
                                <footer class="card-footer-bar">
                                    <span class="footer-text-link">Register Buku Induk Abadi | {{ request()->getHost() }}</span>
                                </footer>
                            </div>
                            
                        </div>
                    </div>

                    {{-- Dynamic PDF Export Container (Positioned off-screen so html2canvas renders correctly and fully opaque to preserve ClearType/font-smoothing) --}}
                    <div style="position: absolute; left: -9999px; top: -9999px; pointer-events: none; width: 85.6mm;">
                        <div id="pdf-print-container">
                        {{-- Front --}}
                        <div class="print-card-face" id="print-front">
                            <header class="print-header">
                                <div style="width: 8.5mm; height: 8.5mm; border-radius: 50%; background-color: #FFFFFF; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                    <img src="{{ asset('storage/PKBM Pintar Berbakat.jpg.jpeg') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div style="text-align: center; flex: 1; padding: 0 3mm; line-height: 1.1;">
                                    <h2 style="font-size: 1.8mm; font-weight: 900; margin: 0.1mm 0 0 0; text-transform: uppercase; color: #FFFFFF; letter-spacing: 0.03mm;">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</h2>
                                    <p style="font-size: 1.0mm; margin: 0.1mm 0 0 0; color: #E2E8F0; letter-spacing: 0.01mm;">{{ setting('alamat_lembaga', 'Jl. Pendidikan No. 1, Kota Jakarta Pusat') }} | Telp: {{ setting('telepon_lembaga', '(021) 1234-5678') }}</p>
                                </div>
                                <div style="width: 8.5mm; height: 8.5mm;"></div>
                            </header>
                            
                            <div class="print-body" style="align-items: center;">
                                <div style="width: 20mm; height: 26mm; border-radius: 1.2mm; border: 0.25mm solid #1B3A78; overflow: hidden; background-color: #F1F5F9; flex-shrink: 0; display: flex; align-items: center; justify-content: center; box-sizing: border-box;">
                                    @if($siswa->pasfoto_url)
                                        <img src="{{ asset('storage/' . $siswa->pasfoto_url) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div style="width: 100%; height: 100%; background-color: #1B3A78; color: #FFFFFF; display: flex; flex-direction: column; align-items: center; justify-content: center; font-weight: 900; text-transform: uppercase;">
                                            <span style="font-size: 6.5mm; line-height: 1;">{{ mb_substr($siswa->nama_lengkap, 0, 2, 'UTF-8') }}</span>
                                            <span style="font-size: 1.6mm; opacity: 0.75; margin-top: 1mm; letter-spacing: 0.1mm;">SIMPIKAT</span>
                                        </div>
                                    @endif
                                </div>
                                <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between; height: 26mm;">
                                    <h3 style="font-size: 2.7mm; font-weight: 900; color: #1B3A78; margin: 0 0 1.2mm 0; letter-spacing: 0.15mm; text-transform: uppercase;">KARTU PELAJAR SISWA</h3>
                                    
                                    <table style="width: 100%; text-align: left; font-size: 1.8mm; line-height: 1.35; border-collapse: collapse; margin-bottom: 0.5mm;">
                                        <tr style="vertical-align: top;">
                                            <td style="width: 14mm; font-weight: bold; color: #1B3A78;">Nama Lengkap</td>
                                            <td style="width: 2mm; font-weight: bold; color: #1B3A78;">:</td>
                                            <td style="font-weight: 800; color: #1E293B; text-transform: uppercase;">{{ $siswa->nama_lengkap }}</td>
                                        </tr>
                                        <tr style="vertical-align: top;">
                                            <td style="font-weight: bold; color: #1B3A78;">NISN</td>
                                            <td style="font-weight: bold; color: #1B3A78;">:</td>
                                            <td style="font-weight: 800; color: #1E293B;">{{ $siswa->nisn ?? '0012345678' }}</td>
                                        </tr>
                                        <tr style="vertical-align: top;">
                                            <td style="font-weight: bold; color: #1B3A78;">T.T.L</td>
                                            <td style="font-weight: bold; color: #1B3A78;">:</td>
                                            <td style="font-weight: 800; color: #1E293B;">{{ $siswa->tempat_lahir ?? 'Jakarta' }}, {{ $siswa->tanggal_lahir?->translatedFormat('d F Y') ?? '12 Mei 2008' }}</td>
                                        </tr>
                                        <tr style="vertical-align: top;">
                                            <td style="font-weight: bold; color: #1B3A78;">Kelas</td>
                                            <td style="font-weight: bold; color: #1B3A78;">:</td>
                                            <td style="font-weight: 800; color: #1E293B;">{{ $siswa->program_pendidikan }}</td>
                                        </tr>
                                        <tr style="vertical-align: top;">
                                            <td style="font-weight: bold; color: #1B3A78;">Alamat</td>
                                            <td style="font-weight: bold; color: #1B3A78;">:</td>
                                            <td style="color: #475569; font-weight: 500; font-size: 1.5mm; line-height: 1.15;">{{ $siswa->alamat_lengkap }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <footer class="print-footer">
                                <span style="font-size: 1.6mm; font-weight: 500;">Register Buku Induk Abadi | {{ request()->getHost() }}</span>
                            </footer>
                        </div>
                        
                        {{-- Back --}}
                        <div class="print-card-face print-card-face-back" id="print-back" style="page-break-before: always;">
                             <header class="print-header">
                                  <div style="width: 8.5mm; height: 8.5mm; border-radius: 50%; background-color: #FFFFFF; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                      <img src="{{ asset('storage/PKBM Pintar Berbakat.jpg.jpeg') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                                  </div>
                                  <div style="text-align: center; flex: 1; padding: 0 3mm; line-height: 1.1;">
                                      <h2 style="font-size: 1.8mm; font-weight: 900; margin: 0.1mm 0 0 0; text-transform: uppercase; color: #FFFFFF; letter-spacing: 0.03mm;">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</h2>
                                      <p style="font-size: 1.0mm; margin: 0.1mm 0 0 0; color: #E2E8F0; letter-spacing: 0.01mm;">{{ setting('alamat_lembaga', 'Jl. Pendidikan No. 1, Kota Jakarta Pusat') }} | Telp: {{ setting('telepon_lembaga', '(021) 1234-5678') }}</p>
                                  </div>
                                  <div style="width: 8.5mm; height: 8.5mm;"></div>
                             </header>
                             
                             <div class="print-body" style="padding: 3mm 4mm;">
                                 <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between; height: 26mm;">
                                     <div>
                                         <h3 style="font-size: 2.2mm; font-weight: 900; color: #1B3A78; margin: 0 0 1.5mm 0; letter-spacing: 0.05mm; text-transform: uppercase;">SYARAT DAN KETENTUAN</h3>
                                         <ul style="font-size: 1.55mm; color: #475569; padding-left: 3mm; margin: 0; line-height: 1.35; list-style-type: disc;">
                                             <li style="margin-bottom: 0.8mm;">Kartu ini merupakan identitas resmi pemegang kartu selama menjadi siswa aktif dan tidak dapat dipindahtangankan kepada pihak lain.</li>
                                             <li style="margin-bottom: 0.8mm;">Pemegang kartu wajib membawa dan menunjukkan kartu ini saat menggunakan fasilitas sekolah atau mengikuti kegiatan resmi kependidikan.</li>
                                             <li style="margin-bottom: 0;">Apabila kartu ini hilang atau rusak, pemegang kartu segera melapor ke bagian tata usaha, dan bagi yang menemukan harap mengembalikan ke alamat sekolah yang tertera.</li>
                                         </ul>
                                     </div>
                                 </div>
                                 <div style="width: 20mm; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1mm;">
                                     <div style="background-color: #FFFFFF; padding: 2mm 1.5mm; border-radius: 1.5mm; border: 0.3mm solid #1B3A78; display: inline-block; text-align: center; width: 18mm;">
                                         <p style="font-size: 1.5mm; font-weight: 900; margin: 0; color: #1B3A78; text-transform: uppercase; letter-spacing: 0.05mm; line-height: 1.2;">DOKUMEN RESMI</p>
                                         <p style="font-size: 1.2mm; font-weight: bold; margin: 0.5mm 0 0 0; color: #64748B; font-family: monospace; text-transform: uppercase;">TERVALIDASI</p>
                                     </div>
                                </div>
                            </div>
                            
                            <footer class="print-footer">
                                 <span style="font-size: 1.6mm; font-weight: 500;">Register Buku Induk Abadi | {{ request()->getHost() }}</span>
                             </footer>
                        </div>
                    </div>
                    </div>

                    {{-- Actions Controls --}}
                    <div class="card-controls mt-8 flex flex-col items-center gap-4 w-full max-w-[600px]">
                        <div class="flex items-center gap-2">
                            <button id="btn-card-rotate" class="btn-secondary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                <span>Putar Kartu</span>
                            </button>
                            <button id="btn-download-pdf" class="btn-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                <span>Unduh PDF Kartu</span>
                            </button>
                        </div>
                        <p class="info-note text-xs text-muted-600 text-center leading-relaxed">
                            <strong>Petunjuk:</strong> Ketuk kartu di atas atau klik tombol <em>Putar Kartu</em> untuk membalik sisi kartu. Klik <em>Unduh PDF Kartu</em> untuk mengunduh dokumen kartu pelajar standar ID-1 (85.6 x 53.98 mm).
                        </p>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            const cardTrigger = document.getElementById('card-click-trigger');
                            const cardElement = document.getElementById('card-interactive-element');
                            const btnFlip = document.getElementById('btn-card-rotate');
                            const btnPdf = document.getElementById('btn-download-pdf');

                            // Toggle flip
                            const performFlip = () => {
                                cardElement.classList.toggle('flipped');
                            };

                            cardTrigger.addEventListener('click', performFlip);
                            btnFlip.addEventListener('click', (e) => {
                                e.stopPropagation();
                                performFlip();
                            });

                            // Generate and download PDF using html2pdf
                            btnPdf.addEventListener('click', (e) => {
                                e.stopPropagation();
                                const opt = {
                                    margin:       0,
                                    filename:     "kartu_pelajar_{{ Str::slug($siswa->nama_lengkap, '_') }}.pdf",
                                    image:        { type: 'jpeg', quality: 0.98 },
                                    html2canvas:  { 
                                        scale: 3, 
                                        useCORS: true, 
                                        letterRendering: true,
                                        scrollX: 0,
                                        scrollY: 0
                                    },
                                    jsPDF:        { unit: 'mm', format: [85.6, 53.98], orientation: 'landscape' },
                                    pagebreak:    { mode: 'before', before: '#print-back' }
                                };

                                // Load print element
                                const element = document.getElementById('pdf-print-container');
                                
                                // Show loading feedback
                                const originalText = btnPdf.innerHTML;
                                btnPdf.innerHTML = "<span>Sedang Membuat PDF...</span>";
                                btnPdf.disabled = true;

                                html2pdf().set(opt).from(element).save().then(() => {
                                    btnPdf.innerHTML = originalText;
                                    btnPdf.disabled = false;
                                }).catch((err) => {
                                    console.error("PDF generation error: ", err);
                                    btnPdf.innerHTML = originalText;
                                    btnPdf.disabled = false;
                                    alert("Gagal mengunduh PDF. Silakan coba kembali.");
                                });
                            });
                        });
                    </script>
                @else
                    {{-- Warning if not issued yet --}}
                    <div class="bg-white rounded-2xl border border-surface-border p-10 max-w-[28rem] text-center shadow-xs">
                        <div class="w-16 h-16 rounded-full bg-status-warning-bg text-status-warning border border-status-warning-border flex items-center justify-center mx-auto mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        </div>
                        <h2 class="text-lg font-bold text-ink-900 mb-2">Kartu Belum Diterbitkan</h2>
                        <p class="text-xs text-muted-600 leading-relaxed mb-6">
                            Kartu pelajar digital Anda belum diterbitkan oleh bagian administrasi. Silakan hubungi admin PKBM Pintar Berbakat untuk meminta penerbitan kartu identitas resmi Anda.
                        </p>
                        <a href="{{ route('siswa.dashboard') }}" class="btn-secondary w-full justify-center">
                            <span>Kembali ke Dashboard</span>
                        </a>
                    </div>
                @endif
                
    </div>
@endsection

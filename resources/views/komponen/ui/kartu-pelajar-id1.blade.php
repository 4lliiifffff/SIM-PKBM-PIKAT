@props([
    'kartu' => null,
    'murid' => null,
    'mode' => 'flip', // 'flip', 'depan', 'belakang'
    'idWrapper' => null,
])

@php
    $m = $murid ?? ($kartu ? $kartu->murid : null);
    $k = $kartu ?? ($m ? $m->kartuPelajar : null);
    $wrapperId = $idWrapper ?? ('kartu-id1-' . ($k ? $k->id : ($m ? $m->id : uniqid())));
    $namaLembaga = setting('nama_lembaga', 'PKBM Pintar Berbakat');
    $alamatLembaga = setting('alamat_lembaga', 'Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat');
    $telpLembaga = setting('telepon_lembaga', '(022) 730-1234');
    $namaKepsekKartu = nama_kepala_sekolah('Kepala Satuan PKBM');
    $logoCms = setting('logo_lembaga');
    $logoUrl = null;
    if (! empty($logoCms) && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoCms)) {
        $logoUrl = asset('storage/' . $logoCms);
    } elseif (file_exists(storage_path('app/public/PKBM Pintar Berbakat.jpg.jpeg'))) {
        $logoUrl = asset('storage/PKBM Pintar Berbakat.jpg.jpeg');
    }
    $labelProgramKelas = $m
        ? trim(\App\Models\Murid::normalisasiProgramDasar($m->program_pendidikan) . ($m->tingkat_kelas ? ' - Kelas ' . $m->tingkat_kelas : ''))
        : '-';
    $berlakuSampai = ($k && $k->tanggal_kadaluarsa)
        ? \Illuminate\Support\Carbon::parse($k->tanggal_kadaluarsa)->translatedFormat('d M Y')
        : null;
@endphp

@once
<style>
    /* Wrapper Interaktif Layar (Rasio Kartu Pelajar: 85.60 x 53.98 mm) */
    .id1-preview-wrapper {
        width: 100%;
        max-width: 440px;
        aspect-ratio: 85.60 / 53.98;
        perspective: 1200px;
        user-select: none;
    }

    .id1-preview-rotator {
        position: relative;
        width: 100%;
        height: 100%;
        text-align: left;
        transition: transform 0.75s cubic-bezier(0.19, 1, 0.22, 1);
        transform-style: preserve-3d;
        cursor: pointer;
    }

    .id1-preview-rotator.flipped {
        transform: rotateY(180deg);
    }

    /* Muka Kartu di Layar (Screen View) */
    .id1-card-face-screen {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 12px 30px -5px rgba(27, 58, 120, 0.16), 0 4px 10px -2px rgba(0, 0, 0, 0.06);
        background-color: #F8FAFC;
        border: 1px solid #CBD5E1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-sizing: border-box;
    }

    .id1-card-face-screen.back-face {
        transform: rotateY(180deg);
    }

    /* Header Biru Navy Resmi PKBM di Layar */
    .id1-navy-header-screen {
        background-color: #1B3A78;
        padding: 8px 14px;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #F5A017;
        height: 24%;
        box-sizing: border-box;
        flex-shrink: 0;
    }

    /* Footer Biru Navy Resmi PKBM di Layar */
    .id1-navy-footer-screen {
        background-color: #1B3A78;
        height: 12%;
        padding: 0 14px;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-sizing: border-box;
        flex-shrink: 0;
    }

    /* Badan Kartu di Layar */
    .id1-navy-body-screen {
        flex: 1;
        padding: 10px 16px;
        display: flex;
        gap: 14px;
        align-items: center;
        position: relative;
        background-color: #F8FAFC;
        background-image: radial-gradient(rgba(27, 58, 120, 0.04) 1px, transparent 0);
        background-size: 8px 8px;
        overflow: hidden;
        box-sizing: border-box;
    }

    /* Versi Fisik Cetak Presisi (Ukuran Cetak Kartu Pelajar: 85.6mm x 53.98mm) */
    .id1-card-print-box {
        width: 85.6mm !important;
        height: 53.98mm !important;
        margin: 0 !important;
        padding: 0 !important;
        background-color: #F8FAFC !important;
        border-radius: 3.2mm !important;
        border: 0.3mm solid #94A3B8 !important;
        overflow: hidden !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        position: relative !important;
        box-sizing: border-box !important;
        font-family: Arial, Helvetica, sans-serif !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
    }

    .id1-navy-header-print {
        background-color: #1B3A78 !important;
        padding: 1.6mm 2.8mm !important;
        color: #FFFFFF !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        height: 11.5mm !important;
        box-sizing: border-box !important;
        flex-shrink: 0 !important;
        border-bottom: 0.4mm solid #F5A017 !important;
    }

    .id1-navy-footer-print {
        background-color: #1B3A78 !important;
        height: 5.5mm !important;
        padding: 0 3mm !important;
        color: #FFFFFF !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        box-sizing: border-box !important;
        flex-shrink: 0 !important;
    }

    .id1-navy-body-print {
        flex: 1 !important;
        min-height: 0 !important;
        padding: 2mm 3.2mm !important;
        display: flex !important;
        gap: 3mm !important;
        align-items: center !important;
        box-sizing: border-box !important;
        overflow: hidden !important;
        background-color: #F8FAFC !important;
        background-image: radial-gradient(rgba(27, 58, 120, 0.05) 0.25mm, transparent 0) !important;
        background-size: 2mm 2mm !important;
    }
</style>
@endonce

@if($mode === 'flip')
    {{-- ============================================================
         TAMPILAN KARTU SEBELUM CETAK (INTERACTIVE 3D FLIP)
         ============================================================ --}}
    <div class="id1-preview-wrapper" id="{{ $wrapperId }}-wrapper">
        <div class="id1-preview-rotator" id="{{ $wrapperId }}-rotator" onclick="this.classList.toggle('flipped')">
            
            {{-- TAMPAK DEPAN (SEBELUM CETAK) --}}
            <div class="id1-card-face-screen">
                {{-- Header Navy --}}
                <header class="id1-navy-header-screen">
                    <div class="w-[38px] h-[38px] rounded-full bg-white p-0.5 shrink-0 flex items-center justify-center overflow-hidden shadow-xs border border-white/50">
                        @if($logoUrl)
                            <img src="{{ $logoUrl }}" alt="Logo PKBM" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-navy-800 text-white flex items-center justify-center font-black text-xs">PKBM</div>
                        @endif
                    </div>
                    <div class="text-center flex-1 px-3 leading-tight min-w-0">
                        <h2 class="text-[10px] font-black uppercase text-white tracking-wide truncate">
                            {{ $namaLembaga }}
                        </h2>
                        <p class="text-[6px] text-slate-200 tracking-wide mt-0.5 truncate">
                            {{ $alamatLembaga }} | Telp: {{ $telpLembaga }}
                        </p>
                    </div>
                    <div class="w-[38px] shrink-0"></div>
                </header>

                {{-- Badan Kartu Depan --}}
                <div class="id1-navy-body-screen">
                    {{-- Pasfoto Murid --}}
                    <div class="w-[92px] h-[122px] rounded border-2 border-navy-800 overflow-hidden bg-slate-200 shrink-0 flex items-center justify-center shadow-xs">
                        @if($m && $m->pasfoto_url)
                            <img src="{{ asset('storage/' . $m->pasfoto_url) }}" alt="Foto Murid" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-navy-800 text-white flex flex-col items-center justify-center font-extrabold tracking-wider select-none p-1 text-center">
                                <span class="text-3xl font-mono uppercase leading-tight">{{ $m ? mb_substr($m->nama_lengkap, 0, 2, 'UTF-8') : 'MB' }}</span>
                                <span class="text-[7.5px] opacity-75 font-sans mt-1 uppercase tracking-widest">SIMPIKAT</span>
                            </div>
                        @endif
                    </div>

                    {{-- Data Identitas Murid --}}
                    <div class="flex-1 min-w-0">
                        <h3 class="text-[13px] font-black text-navy-800 uppercase tracking-wide mb-1 leading-tight">
                            KARTU PELAJAR MURID
                        </h3>

                        <table class="w-full border-collapse text-[8.5px] leading-tight text-left">
                            <tbody>
                                <tr class="align-top">
                                    <td class="font-bold text-navy-800 w-[68px] py-[1.5px]">Nama Lengkap</td>
                                    <td class="font-bold text-navy-800 w-2 py-[1.5px]">:</td>
                                    <td class="font-extrabold text-slate-900 uppercase py-[1.5px] truncate">{{ $m ? $m->nama_lengkap : '-' }}</td>
                                </tr>
                                <tr class="align-top">
                                    <td class="font-bold text-navy-800 py-[1.5px]">NIS</td>
                                    <td class="font-bold text-navy-800 py-[1.5px]">:</td>
                                    <td class="font-mono font-bold text-slate-900 py-[1.5px]">{{ $m && $m->nomor_induk ? $m->nomor_induk : '-' }}</td>
                                </tr>
                                <tr class="align-top">
                                    <td class="font-bold text-navy-800 py-[1.5px]">NISN</td>
                                    <td class="font-bold text-navy-800 py-[1.5px]">:</td>
                                    <td class="font-mono font-bold text-slate-900 py-[1.5px]">{{ $m && $m->nisn ? $m->nisn : '-' }}</td>
                                </tr>
                                <tr class="align-top">
                                    <td class="font-bold text-navy-800 py-[1.5px]">T.T.L</td>
                                    <td class="font-bold text-navy-800 py-[1.5px]">:</td>
                                    <td class="font-semibold text-slate-800 py-[1.5px] truncate">
                                        {{ $m ? ($m->tempat_lahir ?? '-') : '-' }}, {{ $m && $m->tanggal_lahir ? $m->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                                    </td>
                                </tr>
                                <tr class="align-top">
                                    <td class="font-bold text-navy-800 py-[1.5px]">Kelas / Program</td>
                                    <td class="font-bold text-navy-800 py-[1.5px]">:</td>
                                    <td class="font-bold text-slate-900 py-[1.5px]">{{ $labelProgramKelas }}</td>
                                </tr>
                                <tr class="align-top">
                                    <td class="font-bold text-navy-800 py-[1.5px]">Alamat</td>
                                    <td class="font-bold text-navy-800 py-[1.5px]">:</td>
                                    <td class="font-medium text-slate-600 py-[1.5px] leading-tight line-clamp-2">{{ $m ? $m->alamat_lengkap : '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Footer Navy --}}
                <footer class="id1-navy-footer-screen">
                    <span class="text-[7.5px] font-mono font-bold text-slate-200">
                        No. Reg: {{ $m && $m->nomor_register ? $m->nomor_register : '-' }}
                    </span>
                    <span class="text-[8px] font-medium text-white tracking-wide">
                        Buku Induk Murid Lengkap
                    </span>
                </footer>
            </div>

            {{-- TAMPAK BELAKANG (SEBELUM CETAK) --}}
            <div class="id1-card-face-screen back-face">
                {{-- Header Navy --}}
                <header class="id1-navy-header-screen">
                    <div class="w-[38px] h-[38px] rounded-full bg-white p-0.5 shrink-0 flex items-center justify-center overflow-hidden shadow-xs border border-white/50">
                        @if($logoUrl)
                            <img src="{{ $logoUrl }}" alt="Logo PKBM" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-navy-800 text-white flex items-center justify-center font-black text-xs">PKBM</div>
                        @endif
                    </div>
                    <div class="text-center flex-1 px-3 leading-tight min-w-0">
                        <h2 class="text-[10px] font-black uppercase text-white tracking-wide truncate">
                            {{ $namaLembaga }}
                        </h2>
                        <p class="text-[6px] text-slate-200 tracking-wide mt-0.5 truncate">
                            {{ $alamatLembaga }} | Telp: {{ $telpLembaga }}
                        </p>
                    </div>
                    <div class="w-[38px] shrink-0"></div>
                </header>

                {{-- Badan Kartu Belakang --}}
                <div class="id1-navy-body-screen gap-4">
                    {{-- Ketentuan --}}
                    <div class="flex-1 min-w-0">
                        <h3 class="text-[10px] font-black text-navy-800 uppercase tracking-wide mb-1.5">
                            SYARAT DAN KETENTUAN
                        </h3>
                        <ol class="list-decimal pl-3 space-y-1.5 text-[7.5px] leading-relaxed text-slate-600">
                            <li>Kartu ini merupakan tanda pengenal resmi murid selama terdaftar aktif di PKBM Pintar Berbakat.</li>
                            <li>Wajib dibawa dan ditunjukkan saat proses belajar mandiri, tutorial, maupun asesmen berkala.</li>
                            <li>Jika kartu hilang atau rusak, segera hubungi Tata Usaha. Penemu kartu harap mengembalikan ke alamat sekolah.</li>
                        </ol>
                    </div>

                    {{-- Stempel Validasi Resmi Lembaga (Tanpa QR) --}}
                    <div class="shrink-0 flex flex-col items-center justify-center gap-1 w-28 p-2.5 bg-white rounded-xl border border-slate-200 text-center shadow-2xs">
                        <div class="w-11 h-11 rounded-full border-2 border-dashed border-navy-800 flex items-center justify-center text-navy-800 mb-0.5">
                            <x-komponen.ikon nama="shield" kelas="w-6 h-6 text-[#1B3A78]" />
                        </div>
                        <p class="text-[7px] text-navy-800 font-black uppercase tracking-wider leading-tight">
                            DOKUMEN RESMI
                        </p>
                        <p class="text-[6px] text-slate-500 font-bold uppercase tracking-wider font-mono">
                            TERVALIDASI
                        </p>
                        <p class="text-[5.5px] text-slate-500 font-semibold mt-0.5 truncate max-w-full" title="{{ $namaKepsekKartu }}">
                            {{ $namaKepsekKartu }}
                        </p>
                        @if($berlakuSampai)
                            <p class="text-[5px] text-slate-400 font-mono">
                                s.d. {{ $berlakuSampai }}
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Footer Navy --}}
                <footer class="id1-navy-footer-screen">
                    <span class="text-[7.5px] font-mono font-bold text-slate-200">
                        No. Kartu: {{ $k && $k->nomor_kartu ? $k->nomor_kartu : '-' }}
                    </span>
                    <span class="text-[8px] font-medium text-white tracking-wide">
                        Buku Induk Murid Lengkap
                    </span>
                </footer>
            </div>

        </div>
    </div>

@elseif($mode === 'depan')
    {{-- ============================================================
         TAMPILAN TAMPAK DEPAN SETELAH CETAK (STATIC PRINT KARTU PELAJAR)
         ============================================================ --}}
    <div class="id1-card-print-box">
        {{-- Header Navy --}}
        <header class="id1-navy-header-print">
            <div style="width: 8mm; height: 8mm; border-radius: 50%; background-color: #FFFFFF; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.15);">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo PKBM" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; background: #1B3A78; color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 2.2mm; font-weight: 900;">PKBM</div>
                @endif
            </div>
            <div style="text-align: center; flex: 1; padding: 0 1.5mm; line-height: 1.15; min-width: 0;">
                <h2 style="font-size: 2.1mm; font-weight: 900; margin: 0; text-transform: uppercase; color: #FFFFFF; letter-spacing: 0.04mm; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    {{ $namaLembaga }}
                </h2>
                <p style="font-size: 1.2mm; margin: 0.3mm 0 0 0; color: #E2E8F0; letter-spacing: 0.01mm; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    {{ $alamatLembaga }} | Telp: {{ $telpLembaga }}
                </p>
            </div>
            <div style="width: 8mm; height: 8mm; flex-shrink: 0;"></div>
        </header>

        {{-- Badan Kartu Depan Cetak --}}
        <div class="id1-navy-body-print">
            {{-- Foto Murid --}}
            <div style="width: 20mm; height: 26mm; border-radius: 1mm; border: 0.35mm solid #1B3A78; overflow: hidden; background-color: #F1F5F9; flex-shrink: 0; display: flex; align-items: center; justify-content: center; box-sizing: border-box; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                @if($m && $m->pasfoto_url)
                    <img src="{{ asset('storage/' . $m->pasfoto_url) }}" alt="Foto" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; background-color: #1B3A78; color: #FFFFFF; display: flex; flex-direction: column; align-items: center; justify-content: center; font-weight: 900; text-transform: uppercase;">
                        <span style="font-size: 6mm; line-height: 1;">{{ $m ? mb_substr($m->nama_lengkap, 0, 2, 'UTF-8') : 'MB' }}</span>
                        <span style="font-size: 1.4mm; opacity: 0.85; margin-top: 1mm; letter-spacing: 0.1mm;">SIMPIKAT</span>
                    </div>
                @endif
            </div>

            {{-- Info Fields --}}
            <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: center; height: 26mm; box-sizing: border-box;">
                <h3 style="font-size: 2.3mm; font-weight: 900; color: #1B3A78; margin: 0 0 0.8mm 0; letter-spacing: 0.08mm; text-transform: uppercase; line-height: 1;">
                    KARTU PELAJAR MURID
                </h3>

                <table style="width: 100%; text-align: left; font-size: 1.7mm; line-height: 1.25; border-collapse: collapse;">
                    <tr style="vertical-align: top;">
                        <td style="width: 13.5mm; font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">Nama Lengkap</td>
                        <td style="width: 1.5mm; font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">:</td>
                        <td style="font-weight: 800; color: #0F172A; text-transform: uppercase; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding: 0.2mm 0;">{{ $m ? $m->nama_lengkap : '-' }}</td>
                    </tr>
                    <tr style="vertical-align: top;">
                        <td style="font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">NIS</td>
                        <td style="width: 1.5mm; font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">:</td>
                        <td style="font-weight: 800; font-family: monospace; color: #0F172A; padding: 0.2mm 0;">{{ $m && $m->nomor_induk ? $m->nomor_induk : '-' }}</td>
                    </tr>
                    <tr style="vertical-align: top;">
                        <td style="font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">NISN</td>
                        <td style="width: 1.5mm; font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">:</td>
                        <td style="font-weight: 800; font-family: monospace; color: #0F172A; padding: 0.2mm 0;">{{ $m && $m->nisn ? $m->nisn : '-' }}</td>
                    </tr>
                    <tr style="vertical-align: top;">
                        <td style="font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">T.T.L</td>
                        <td style="width: 1.5mm; font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">:</td>
                        <td style="font-weight: 700; color: #1E293B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding: 0.2mm 0;">
                            {{ $m ? ($m->tempat_lahir ?? '-') : '-' }}, {{ $m && $m->tanggal_lahir ? $m->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                        </td>
                    </tr>
                    <tr style="vertical-align: top;">
                        <td style="font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">Kelas</td>
                        <td style="width: 1.5mm; font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">:</td>
                        <td style="font-weight: 800; color: #1B3A78; padding: 0.2mm 0;">{{ $labelProgramKelas }}</td>
                    </tr>
                    <tr style="vertical-align: top;">
                        <td style="font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">Alamat</td>
                        <td style="width: 1.5mm; font-weight: bold; color: #1B3A78; padding: 0.2mm 0;">:</td>
                        <td style="color: #475569; font-weight: 600; font-size: 1.45mm; line-height: 1.15; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding: 0.2mm 0;">
                            {{ $m ? $m->alamat_lengkap : '-' }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Footer Navy --}}
        <footer class="id1-navy-footer-print">
            <span style="font-size: 1.4mm; font-family: monospace; font-weight: bold; color: #CBD5E1;">
                No. Reg: {{ $m && $m->nomor_register ? $m->nomor_register : '-' }}
            </span>
            <span style="font-size: 1.45mm; font-weight: 600; color: #FFFFFF;">
                Buku Induk Murid Lengkap
            </span>
        </footer>
    </div>

@elseif($mode === 'belakang')
    {{-- ============================================================
         TAMPILAN TAMPAK BELAKANG SETELAH CETAK (STATIC PRINT KARTU PELAJAR)
         ============================================================ --}}
    <div class="id1-card-print-box">
        {{-- Header Navy --}}
        <header class="id1-navy-header-print">
            <div style="width: 8mm; height: 8mm; border-radius: 50%; background-color: #FFFFFF; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.15);">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo PKBM" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; background: #1B3A78; color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 2.2mm; font-weight: 900;">PKBM</div>
                @endif
            </div>
            <div style="text-align: center; flex: 1; padding: 0 1.5mm; line-height: 1.15; min-width: 0;">
                <h2 style="font-size: 2.1mm; font-weight: 900; margin: 0; text-transform: uppercase; color: #FFFFFF; letter-spacing: 0.04mm; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    {{ $namaLembaga }}
                </h2>
                <p style="font-size: 1.2mm; margin: 0.3mm 0 0 0; color: #E2E8F0; letter-spacing: 0.01mm; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    {{ $alamatLembaga }} | Telp: {{ $telpLembaga }}
                </p>
            </div>
            <div style="width: 8mm; height: 8mm; flex-shrink: 0;"></div>
        </header>

        {{-- Badan Kartu Belakang Cetak --}}
        <div class="id1-navy-body-print" style="gap: 2.5mm;">
            {{-- Syarat dan Ketentuan --}}
            <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: center; height: 26mm;">
                <h3 style="font-size: 1.9mm; font-weight: 900; color: #1B3A78; margin: 0 0 1mm 0; letter-spacing: 0.04mm; text-transform: uppercase;">
                    SYARAT DAN KETENTUAN
                </h3>
                <ol style="font-size: 1.45mm; color: #334155; padding-left: 2.6mm; margin: 0; line-height: 1.35; list-style-type: decimal;">
                    <li style="margin-bottom: 0.6mm;">Kartu ini merupakan tanda pengenal resmi murid selama terdaftar aktif di PKBM Pintar Berbakat.</li>
                    <li style="margin-bottom: 0.6mm;">Wajib dibawa dan ditunjukkan saat proses belajar mandiri, tutorial, maupun asesmen berkala.</li>
                    <li style="margin-bottom: 0;">Jika kartu hilang atau rusak, segera hubungi Tata Usaha. Penemu kartu harap mengembalikan ke alamat sekolah.</li>
                </ol>
            </div>

            {{-- Stempel Validasi Resmi (Tanpa QR) --}}
            <div style="width: 22mm; height: 26mm; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.6mm; background: #FFFFFF; padding: 1.5mm 1mm; border-radius: 1.5mm; border: 0.35mm solid #1B3A78; box-sizing: border-box; flex-shrink: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div style="width: 7.5mm; height: 7.5mm; border: 0.35mm dashed #1B3A78; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #1B3A78; margin-bottom: 0.3mm; flex-shrink: 0;">
                    <x-komponen.ikon nama="shield" kelas="w-4 h-4 text-[#1B3A78]" />
                </div>
                <p style="font-size: 1.35mm; font-weight: 900; margin: 0; color: #1B3A78; text-transform: uppercase; letter-spacing: 0.04mm; line-height: 1.1;">
                    DOKUMEN RESMI
                </p>
                <p style="font-size: 1.15mm; font-weight: 800; margin: 0; color: #475569; font-family: monospace; text-transform: uppercase;">
                    TERVALIDASI
                </p>
                <p style="font-size: 1mm; margin: 0.2mm 0 0 0; color: #475569; font-weight: 700; max-width: 20mm; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    {{ $namaKepsekKartu }}
                </p>
                @if($berlakuSampai)
                    <p style="font-size: 0.9mm; margin: 0; color: #64748B; font-family: monospace;">
                        s.d. {{ $berlakuSampai }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Footer Navy --}}
        <footer class="id1-navy-footer-print">
            <span style="font-size: 1.4mm; font-family: monospace; font-weight: bold; color: #CBD5E1;">
                No. Kartu: {{ $k && $k->nomor_kartu ? $k->nomor_kartu : '-' }}
            </span>
            <span style="font-size: 1.45mm; font-weight: 600; color: #FFFFFF;">
                Buku Induk Murid Lengkap
            </span>
        </footer>
    </div>
@endif

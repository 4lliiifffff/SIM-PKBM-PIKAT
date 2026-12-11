@extends('layouts.admin')

@section('judul_halaman', 'Kartu Pelajar Digital')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('murid.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Kartu Pelajar</span>
    </nav>
@endsection

@push('head')
    {{-- Client-side PDF generation --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endpush

@section('konten')
    <div class="flex flex-col items-center justify-center p-2 sm:p-4">

        @if(!$murid)
            <div class="bg-white rounded-2xl border border-surface-border p-8 sm:p-10 max-w-[28rem] text-center shadow-xs">
                <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center mx-auto mb-6">
                    <x-komponen.ikon nama="information-circle" kelas="w-8 h-8" />
                </div>
                <h2 class="text-lg font-bold text-ink-900 mb-2">Data Buku Induk Belum Terhubung</h2>
                <p class="text-xs text-muted-600 leading-relaxed mb-6">
                    Kartu pelajar digital hanya dapat diterbitkan setelah akun Anda ditautkan ke data Buku Induk Murid oleh Bagian Tata Usaha.
                </p>
                <x-komponen.ui.tombol tautan="{{ route('murid.dashboard') }}" varian="secondary" ukuran="md" kelas="w-full justify-center min-h-[44px]">
                    Kembali ke Dashboard
                </x-komponen.ui.tombol>
            </div>
        @elseif($kartu && $kartu->status === 'aktif')
            {{-- Header Teks Ringkas --}}
            <div class="text-center mb-6 max-w-lg">
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-navy-50 text-navy-800 border border-navy-200">
                    Standar ID-1 ISO/IEC 7810
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-ink-900 tracking-tight mt-2">
                    Kartu Pelajar Digital
                </h1>
                <p class="text-xs sm:text-sm text-muted-600 mt-1">
                    Ketuk kartu di bawah untuk melihat sisi sebaliknya (tampak depan dan belakang).
                </p>
            </div>

            {{-- Kartu Interaktif 3D Flip Menggunakan Komponen Terpusat --}}
            <div class="w-full flex justify-center">
                <x-komponen.kartu-pelajar-id1 :kartu="$kartu" :murid="$murid" mode="flip" idWrapper="murid-preview-card" />
            </div>

            {{-- Dynamic PDF Export Container (Off-Screen untuk html2pdf) --}}
            <div style="position: absolute; left: -9999px; top: -9999px; pointer-events: none; width: 85.6mm;">
                <div id="pdf-print-container">
                    <div id="print-front" style="width: 85.6mm; height: 53.98mm; overflow: hidden; margin: 0; padding: 0;">
                        <x-komponen.kartu-pelajar-id1 :kartu="$kartu" :murid="$murid" mode="depan" />
                    </div>
                    <div id="print-back" style="width: 85.6mm; height: 53.98mm; overflow: hidden; margin: 0; padding: 0; page-break-before: always;">
                        <x-komponen.kartu-pelajar-id1 :kartu="$kartu" :murid="$murid" mode="belakang" />
                    </div>
                </div>
            </div>

            {{-- Panel Kontrol Aksi --}}
            <div class="mt-8 flex flex-col items-center gap-4 w-full max-w-[500px]">
                <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full justify-center">
                    <x-komponen.ui.tombol id="btn-card-rotate" varian="secondary" ukuran="md" ikon="refresh" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Putar Sisi Kartu
                    </x-komponen.ui.tombol>
                    <x-komponen.ui.tombol id="btn-download-pdf" varian="primary" ukuran="md" ikon="download" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Unduh PDF Kartu
                    </x-komponen.ui.tombol>
                </div>
                <div class="bg-surface-base border border-surface-border rounded-xl p-3.5 text-center text-xs text-muted-600 leading-relaxed max-w-md">
                    <p>
                        <strong>Informasi:</strong> Kartu ini dilengkapi Nomor Induk Siswa (NIS), NISN Dapodik, Nomor Register Buku Induk Abadi, serta stempel pengesahan dokumen resmi PKBM Pintar Berbakat.
                    </p>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const rotator = document.getElementById('murid-preview-card-rotator');
                    const btnFlip = document.getElementById('btn-card-rotate');
                    const btnPdf = document.getElementById('btn-download-pdf');

                    const toggleFlip = () => {
                        if (rotator) {
                            rotator.classList.toggle('flipped');
                        }
                    };

                    if (btnFlip) {
                        btnFlip.addEventListener('click', (e) => {
                            e.stopPropagation();
                            toggleFlip();
                        });
                    }

                    if (btnPdf) {
                        btnPdf.addEventListener('click', (e) => {
                            e.stopPropagation();

                            const opt = {
                                margin: 0,
                                filename: "kartu_pelajar_{{ Str::slug($murid->nama_lengkap ?? 'murid', '_') }}.pdf",
                                image: { type: 'jpeg', quality: 0.98 },
                                html2canvas: {
                                    scale: 3,
                                    useCORS: true,
                                    letterRendering: true,
                                    scrollX: 0,
                                    scrollY: 0
                                },
                                jsPDF: { unit: 'mm', format: [85.6, 53.98], orientation: 'landscape' },
                                pagebreak: { mode: 'before', before: '#print-back' }
                            };

                            const element = document.getElementById('pdf-print-container');
                            const originalContent = btnPdf.innerHTML;

                            btnPdf.innerHTML = '<span>Sedang Menyiapkan Dokumen PDF</span>';
                            btnPdf.disabled = true;

                            html2pdf().set(opt).from(element).save().then(() => {
                                btnPdf.innerHTML = originalContent;
                                btnPdf.disabled = false;
                            }).catch((err) => {
                                console.error('Kesalahan pembuatan PDF:', err);
                                btnPdf.innerHTML = originalContent;
                                btnPdf.disabled = false;
                                window.dispatchEvent(new CustomEvent('notifikasi', {
                                    detail: {
                                        tipe: 'error',
                                        pesan: 'Terjadi kendala saat mengunduh PDF kartu pelajar. Silakan coba kembali.'
                                    }
                                }));
                            });
                        });
                    }
                });
            </script>
        @else
            <div class="bg-white rounded-2xl border border-surface-border p-8 sm:p-10 max-w-[28rem] text-center shadow-xs">
                <div class="w-16 h-16 rounded-full bg-status-warning-bg text-status-warning border border-status-warning-border flex items-center justify-center mx-auto mb-6">
                    <x-komponen.ikon nama="alert" kelas="w-8 h-8" />
                </div>
                <h2 class="text-lg font-bold text-ink-900 mb-2">
                    {{ $kartu ? 'Status Kartu Pelajar Nonaktif' : 'Kartu Belum Diterbitkan' }}
                </h2>
                <p class="text-xs text-muted-600 leading-relaxed mb-6">
                    @if($kartu)
                        Kartu pelajar digital Anda ({{ $kartu->nomor_kartu }}) saat ini berstatus <strong>{{ ucfirst((string) $kartu->status) }}</strong>. Silakan hubungi bagian tata usaha PKBM Pintar Berbakat untuk pembaruan status kartu Anda.
                    @else
                        Kartu pelajar digital Anda saat ini belum diterbitkan oleh bagian tata usaha. Silakan hubungi bagian administrasi PKBM Pintar Berbakat untuk penerbitan kartu identitas resmi Anda.
                    @endif
                </p>
                <x-komponen.ui.tombol tautan="{{ route('murid.dashboard') }}" varian="secondary" ukuran="md" kelas="w-full justify-center min-h-[44px]">
                    Kembali ke Dashboard
                </x-komponen.ui.tombol>
            </div>
        @endif

    </div>
@endsection

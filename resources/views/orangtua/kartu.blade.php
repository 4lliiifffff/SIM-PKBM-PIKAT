@extends('layouts.admin')

@section('judul_halaman', 'Kartu Pelajar Digital Anak')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Kartu Pelajar Anak</span>
    </nav>
@endsection

@push('head')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endpush

@section('konten')
    {{-- Child Selector (Jika Ada Lebih Dari 1 Anak) --}}
    @if($anakList->count() > 1)
        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs mb-6 flex flex-wrap items-center gap-3">
            <span class="text-xs font-bold text-muted-400 uppercase tracking-wider">Pilih Anak:</span>
            <div class="flex flex-wrap gap-2">
                @foreach($anakList as $a)
                    <a href="{{ route('orangtua.kartu', ['anak_id' => $a->id]) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all min-h-[40px] inline-flex items-center {{ ($selectedAnak && $selectedAnak->id === $a->id) ? 'bg-ink-900 text-white shadow-xs' : 'bg-surface-base text-ink-900 hover:bg-surface-muted border border-surface-border' }}">
                        {{ $a->nama_lengkap }} ({{ $a->program_pendidikan }})
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <div class="flex flex-col items-center justify-center p-2 sm:p-4">
        @if(!$selectedAnak)
            <div class="bg-white rounded-2xl border border-surface-border p-12 text-center shadow-xs max-w-lg mx-auto">
                <div class="w-16 h-16 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-4 text-muted-400">
                    <x-komponen.ikon nama="card" kelas="w-8 h-8" />
                </div>
                <h2 class="text-lg font-bold text-ink-900 mb-2">Belum Ada Data Anak</h2>
                <p class="text-xs text-muted-600 leading-relaxed mb-6">
                    Belum ada data anak aktif yang terhubung dengan akun Anda.
                </p>
                <x-komponen.ui.tombol tautan="{{ route('orangtua.pendaftaran') }}" varian="primary" ukuran="md" ikon="plus" label="Daftarkan Anak Baru" kelas="w-full justify-center min-h-[44px]" />
            </div>
        @elseif($kartu && $kartu->status === 'aktif')
            <div class="text-center mb-6 max-w-lg">
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-navy-50 text-navy-800 border border-navy-200">
                    Standar ID-1 ISO/IEC 7810
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-ink-900 tracking-tight mt-2">
                    Kartu Pelajar Digital Anak
                </h1>
                <p class="text-xs sm:text-sm text-muted-600 mt-1">
                    Atas nama <strong>{{ $selectedAnak->nama_lengkap }}</strong>. Ketuk kartu untuk membalik sisi depan dan belakang.
                </p>
            </div>

            {{-- Kartu Interaktif 3D Flip Menggunakan Komponen Terpusat --}}
            <div class="w-full flex justify-center">
                <x-komponen.kartu-pelajar-id1 :kartu="$kartu" :murid="$selectedAnak" mode="flip" idWrapper="ortu-preview-card" />
            </div>

            {{-- Off-screen Container PDF 2 Sisi --}}
            <div style="position: absolute; left: -9999px; top: -9999px; pointer-events: none; width: 85.6mm;">
                <div id="ortu-pdf-print-container">
                    <div style="width: 85.6mm; height: 53.98mm; overflow: hidden; margin: 0; padding: 0;">
                        <x-komponen.kartu-pelajar-id1 :kartu="$kartu" :murid="$selectedAnak" mode="depan" />
                    </div>
                    <div style="width: 85.6mm; height: 53.98mm; overflow: hidden; margin: 0; padding: 0; page-break-before: always;">
                        <x-komponen.kartu-pelajar-id1 :kartu="$kartu" :murid="$selectedAnak" mode="belakang" />
                    </div>
                </div>
            </div>

            {{-- Panel Kontrol Aksi --}}
            <div class="mt-8 flex flex-col items-center gap-4 w-full max-w-[500px]">
                <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full justify-center">
                    <x-komponen.ui.tombol id="btn-ortu-card-rotate" varian="secondary" ukuran="md" ikon="refresh" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Putar Sisi Kartu
                    </x-komponen.ui.tombol>
                    <x-komponen.ui.tombol id="btn-ortu-download-pdf" varian="primary" ukuran="md" ikon="download" kelas="w-full sm:w-auto justify-center min-h-[44px]">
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
                    const rotator = document.getElementById('ortu-preview-card-rotator');
                    const btnFlip = document.getElementById('btn-ortu-card-rotate');
                    const btnPdf = document.getElementById('btn-ortu-download-pdf');

                    if (btnFlip && rotator) {
                        btnFlip.addEventListener('click', (e) => {
                            e.stopPropagation();
                            rotator.classList.toggle('flipped');
                        });
                    }

                    if (btnPdf) {
                        btnPdf.addEventListener('click', (e) => {
                            e.stopPropagation();
                            if (typeof html2pdf === 'undefined') {
                                window.print();
                                return;
                            }
                            const opt = {
                                margin: 0,
                                filename: "kartu_pelajar_{{ \Illuminate\Support\Str::slug($selectedAnak->nama_lengkap ?? 'murid', '_') }}.pdf",
                                image: { type: 'jpeg', quality: 0.98 },
                                html2canvas: { scale: 3, useCORS: true, logging: false },
                                jsPDF: { unit: 'mm', format: [85.6, 53.98], orientation: 'landscape' }
                            };
                            const el = document.getElementById('ortu-pdf-print-container');
                            if (el) {
                                html2pdf().set(opt).from(el).save();
                            }
                        });
                    }
                });
            </script>
        @else
            <div class="bg-white rounded-2xl border border-surface-border p-10 text-center shadow-xs max-w-lg mx-auto">
                <h2 class="text-lg font-bold text-ink-900 mb-2">Kartu Pelajar Belum Aktif</h2>
                <p class="text-xs text-muted-600 leading-relaxed">
                    Kartu Pelajar Digital untuk {{ $selectedAnak->nama_lengkap }} saat ini belum berstatus aktif. Silakan hubungi Bagian Tata Usaha PKBM Pintar Berbakat.
                </p>
            </div>
        @endif
    </div>
@endsection

@extends('layouts.admin')

@section('judul_halaman', 'e-Raport Hasil Belajar — ' . $siswa->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.beranda') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-[#111111] transition-colors">Buku Induk</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.tampil', $siswa->id) }}?tab=rapor" class="hover:text-[#111111] transition-colors">{{ $siswa->nama_lengkap }}</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Lihat Rapor</span>
    </nav>
@endsection

@section('konten')
    {{-- Action Bar --}}
    <div class="flex items-center justify-between gap-4 mb-8 no-print">
        <div>
            <h1 class="text-2xl font-serif italic text-[#111111] tracking-tight">
                Lembar e-Raport Hasil Belajar
            </h1>
            <p class="text-xs text-[#787774] font-medium mt-1">
                Laporan capaian hasil belajar resmi untuk dicetak atau diunduh sebagai PDF.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-4 py-2 bg-[#111111] hover:bg-[#222222] text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs">
                🖨 Cetak Rapor (PDF)
            </button>
            <a href="{{ route('admin.buku_induk.rapor.edit', [$siswa->id, $rapor->id]) }}"
               class="px-4 py-2 bg-white hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all">
                Edit Nilai Rapor
            </a>
            <a href="{{ route('admin.buku_induk.tampil', $siswa->id) }}?tab=rapor"
               class="px-3 py-2 bg-white hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all">
                ← Kembali
            </a>
        </div>
    </div>

    {{-- PRINT AREA / RAPORT TEMPLATE --}}
    <div class="bg-white p-8 sm:p-12 border border-[#EAEAEA] rounded-2xl shadow-xs max-w-4xl mx-auto print:border-none print:p-0 print:shadow-none" id="rapor-cetak">
        {{-- Kop Surat Lembaga (Hanya muncul saat cetak jika dikehendaki, atau default tampil minimalis) --}}
        <div class="text-center pb-6 border-b-2 border-double border-[#111111] mb-8">
            <h2 class="text-lg font-bold text-[#111111] uppercase tracking-wide">{{ setting('nama_lembaga', 'PKBM PINTAR BERBAKAT') }}</h2>
            <p class="text-[10px] text-[#787774] font-semibold mt-0.5">{{ setting('alamat_lembaga', 'Jl. Pendidikan No. 1, Kota Adm. Jakarta Selatan') }}</p>
            <p class="text-[9px] text-[#A09F9C] font-mono mt-0.5">Telepon: {{ setting('wa_admin_phone', '081234567890') }} | Email: info@simpikat.test</p>
        </div>

        {{-- Judul e-Raport --}}
        <div class="text-center mb-8">
            <h3 class="text-sm font-bold uppercase tracking-widest text-[#111111]">LAPORAN CAPAIAN KOMPETENSI PESERTA DIDIK</h3>
            <p class="text-xs text-[#787774] font-semibold mt-1">Tahun Pelajaran: {{ $rapor->tahunAjaran->nama }} — Semester {{ ucfirst($rapor->tahunAjaran->semester) }}</p>
        </div>

        {{-- Informasi Biodata --}}
        <div class="flex justify-between items-start gap-8 mb-8 pb-6 border-b border-[#EAEAEA]">
            <div class="grid grid-cols-2 gap-x-8 gap-y-2.5 text-xs text-[#111111] flex-1">
                <div class="space-y-1.5">
                    <div class="flex"><span class="w-32 font-bold">Nama Lengkap</span><span class="mr-2">:</span><span class="font-semibold">{{ $siswa->nama_lengkap }}</span></div>
                    <div class="flex"><span class="w-32 font-bold">Nomor Register</span><span class="mr-2">:</span><span class="font-mono">{{ $siswa->nomor_register }}</span></div>
                    <div class="flex"><span class="w-32 font-bold">NISN / NIK</span><span class="mr-2">:</span><span class="font-mono">{{ $siswa->nisn ?? '-' }} / {{ $siswa->nik ?? '-' }}</span></div>
                </div>
                <div class="space-y-1.5">
                    <div class="flex"><span class="w-32 font-bold">Rombongan Belajar</span><span class="mr-2">:</span><span>{{ $rapor->rombel->nama_rombel }}</span></div>
                    <div class="flex"><span class="w-32 font-bold">Program Pendidikan</span><span class="mr-2">:</span><span>{{ $rapor->rombel->program }}</span></div>
                    <div class="flex"><span class="w-32 font-bold">Tingkat Kelas</span><span class="mr-2">:</span><span>Kelas {{ $siswa->tingkat_kelas }}</span></div>
                </div>
            </div>
            @if($siswa->pasfoto_url)
                <div class="w-18 h-24 border border-[#CBD5E1] p-0.5 rounded-sm bg-white flex-shrink-0 no-print-photo">
                    <img src="{{ asset('storage/' . $siswa->pasfoto_url) }}" alt="Pasfoto" class="w-full h-full object-cover">
                </div>
            @endif
        </div>

        {{-- Tabel Capaian Nilai --}}
        <div class="mb-8">
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#111111] mb-3">A. NILAI AKADEMIS MATA PELAJARAN</h4>
            <table class="w-full text-left text-xs border border-[#CBD5E1] border-collapse">
                <thead class="bg-[#F8FAFC]">
                    <tr class="divide-x divide-[#CBD5E1] border-b border-[#CBD5E1]">
                        <th class="px-3 py-2 text-center w-8">No</th>
                        <th class="px-4 py-2">Mata Pelajaran</th>
                        <th class="px-3 py-2 text-center w-16">KKM</th>
                        <th class="px-3 py-2 text-center w-24" colspan="2">Pengetahuan</th>
                        <th class="px-3 py-2 text-center w-24" colspan="2">Keterampilan</th>
                        <th class="px-3 py-2 text-center w-28" colspan="2">Sikap KI-1 & KI-2</th>
                    </tr>
                    <tr class="divide-x divide-[#CBD5E1] border-b border-[#CBD5E1] text-[9px] font-bold uppercase tracking-wider text-[#787774]">
                        <td colspan="3"></td>
                        <td class="px-2 py-1 text-center w-12">Angka</td>
                        <td class="px-2 py-1 text-center w-12">Pred</td>
                        <td class="px-2 py-1 text-center w-12">Angka</td>
                        <td class="px-2 py-1 text-center w-12">Pred</td>
                        <td class="px-2 py-1 text-center w-14">Dalam Mapel</td>
                        <td class="px-2 py-1 text-center w-14">Antar Mapel</td>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#CBD5E1]">
                    @forelse($rapor->nilaiAkademik as $idx => $nilai)
                        <tr class="divide-x divide-[#CBD5E1] hover:bg-slate-50/30">
                            <td class="px-3 py-2.5 text-center font-mono font-medium">{{ $idx + 1 }}</td>
                            <td class="px-4 py-2.5">
                                <div class="font-bold text-[#111111]">{{ $nilai->mataPelajaran->nama_mapel }}</div>
                                <div class="text-[9px] text-[#787774] font-mono mt-0.5">Tutor: {{ $nilai->tutor->nama ?? 'Pengajar Rombel' }}</div>
                            </td>
                            <td class="px-3 py-2.5 text-center font-bold">{{ $nilai->mataPelajaran->kkm }}</td>
                            <td class="px-3 py-2.5 text-center font-semibold text-[#111111]">{{ $nilai->nilai_pengetahuan }}</td>
                            <td class="px-3 py-2.5 text-center font-bold text-slate-800">{{ $nilai->predikat_pengetahuan }}</td>
                            <td class="px-3 py-2.5 text-center font-semibold text-[#111111]">{{ $nilai->nilai_keterampilan }}</td>
                            <td class="px-3 py-2.5 text-center font-bold text-slate-800">{{ $nilai->predikat_keterampilan }}</td>
                            <td class="px-3 py-2.5 text-center font-bold">{{ $nilai->sikap_dalam_mapel }}</td>
                            <td class="px-3 py-2.5 text-center font-bold">{{ $nilai->sikap_antar_mapel }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-6 text-center text-[#A09F9C] font-semibold">Belum ada nilai mata pelajaran yang diinput.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Ekstrakurikuler --}}
        <div class="mb-8">
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#111111] mb-3">B. KEGIATAN EKSTRAKURIKULER</h4>
            <table class="w-full text-left text-xs border border-[#CBD5E1] border-collapse">
                <thead class="bg-[#F8FAFC]">
                    <tr class="divide-x divide-[#CBD5E1] border-b border-[#CBD5E1]">
                        <th class="px-3 py-2 text-center w-8">No</th>
                        <th class="px-4 py-2 w-72">Kegiatan Ekstrakurikuler</th>
                        <th class="px-3 py-2 text-center w-24">Nilai</th>
                        <th class="px-4 py-2">Keterangan / Keterlibatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#CBD5E1]">
                    @if($rapor->ekstrakurikuler && is_array($rapor->ekstrakurikuler) && count($rapor->ekstrakurikuler) > 0)
                        @foreach($rapor->ekstrakurikuler as $idx => $ek)
                            <tr class="divide-x divide-[#CBD5E1]">
                                <td class="px-3 py-2 text-center font-mono">{{ $idx + 1 }}</td>
                                <td class="px-4 py-2 font-semibold text-[#111111]">{{ $ek['nama'] }}</td>
                                <td class="px-3 py-2 text-center font-bold">{{ $ek['nilai'] }}</td>
                                <td class="px-4 py-2 font-medium">{{ $ek['keterangan'] }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-[#A09F9C] font-medium">Tidak mengikuti kegiatan ekstrakurikuler.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Prestasi Rapor --}}
        <div class="mb-8">
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#111111] mb-3">C. PRESTASI YANG PERNAH DIRAIH</h4>
            <table class="w-full text-left text-xs border border-[#CBD5E1] border-collapse">
                <thead class="bg-[#F8FAFC]">
                    <tr class="divide-x divide-[#CBD5E1] border-b border-[#CBD5E1]">
                        <th class="px-3 py-2 text-center w-8">No</th>
                        <th class="px-4 py-2 w-72">Prestasi yang Diraih</th>
                        <th class="px-3 py-2 text-center w-24">Nilai</th>
                        <th class="px-4 py-2">Keterangan / Tingkat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#CBD5E1]">
                    @if($rapor->prestasi && is_array($rapor->prestasi) && count($rapor->prestasi) > 0)
                        @foreach($rapor->prestasi as $idx => $pr)
                            <tr class="divide-x divide-[#CBD5E1]">
                                <td class="px-3 py-2 text-center font-mono">{{ $idx + 1 }}</td>
                                <td class="px-4 py-2 font-semibold text-[#111111]">{{ $pr['nama'] }}</td>
                                <td class="px-3 py-2 text-center font-bold">{{ $pr['nilai'] }}</td>
                                <td class="px-4 py-2 font-medium">{{ $pr['keterangan'] }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-[#A09F9C] font-medium">Belum ada catatan prestasi untuk semester ini.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Akhlak, Keterampilan Non-Akademis, Kehadiran --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            {{-- Perilaku & Karakter --}}
            <table class="w-full text-left text-xs border border-[#CBD5E1] border-collapse">
                <thead class="bg-[#F8FAFC]">
                    <tr class="border-b border-[#CBD5E1]">
                        <th class="px-4 py-2" colspan="3">D. PERILAKU & SIKAP MANDIRI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#CBD5E1]">
                    <tr class="divide-x divide-[#CBD5E1]">
                        <td class="px-4 py-2.5 font-bold w-32 text-[#111111]">1. Akhlak mulia</td>
                        <td class="px-3 py-2.5 text-center font-bold w-16">{{ $rapor->akhlak_nilai ?? 'B' }}</td>
                        <td class="px-4 py-2.5 text-[#787774] font-medium">{{ $rapor->akhlak_keterangan ?? 'Sangat baik dan sopan.' }}</td>
                    </tr>
                    <tr class="divide-x divide-[#CBD5E1]">
                        <td class="px-4 py-2.5 font-bold w-32 text-[#111111]">2. Keterampilan</td>
                        <td class="px-3 py-2.5 text-center font-bold w-16">{{ $rapor->keterampilan_nilai ?? 'B' }}</td>
                        <td class="px-4 py-2.5 text-[#787774] font-medium">{{ $rapor->keterampilan_keterangan ?? 'Aktif berpartisipasi.' }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- Rekap Absensi --}}
            <table class="w-full text-left text-xs border border-[#CBD5E1] border-collapse h-fit">
                <thead class="bg-[#F8FAFC]">
                    <tr class="border-b border-[#CBD5E1]">
                        <th class="px-4 py-2" colspan="2">E. REKAPITULASI KEHADIRAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#CBD5E1]">
                    <tr class="divide-x divide-[#CBD5E1]">
                        <td class="px-4 py-2 w-48 font-semibold text-[#111111]">1. Sakit</td>
                        <td class="px-4 py-2 font-bold font-mono">{{ $rapor->sakit }} Hari</td>
                    </tr>
                    <tr class="divide-x divide-[#CBD5E1]">
                        <td class="px-4 py-2 w-48 font-semibold text-[#111111]">2. Izin</td>
                        <td class="px-4 py-2 font-bold font-mono">{{ $rapor->izin }} Hari</td>
                    </tr>
                    <tr class="divide-x divide-[#CBD5E1]">
                        <td class="px-4 py-2 w-48 font-semibold text-[#111111]">3. Tanpa Keterangan (Alpa)</td>
                        <td class="px-4 py-2 font-bold font-mono">{{ $rapor->alpa }} Hari</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Catatan Wali & Kenaikan --}}
        <div class="border border-[#CBD5E1] p-5 rounded-lg text-xs space-y-4 mb-8">
            <div>
                <span class="font-bold text-[#111111] uppercase tracking-wider block mb-1">Catatan Wali Kelas:</span>
                <p class="text-[#475569] font-medium italic leading-relaxed">"{{ $rapor->catatan_wali ?? 'Pertahankan prestasi belajar Anda, tetap tekun, dan aktif berdiskusi.' }}"</p>
            </div>

            @if($rapor->kenaikan_keputusan)
                <div class="pt-4 border-t border-[#E2E8F0]">
                    <span class="font-bold text-[#111111] uppercase tracking-wider block mb-1">Keputusan Akhir Semester / Tahun Ajaran:</span>
                    <p class="font-bold text-slate-800 text-sm">
                        {{ $rapor->kenaikan_keputusan }}
                        @if($rapor->kenaikan_kelas_tujuan)
                            <span class="underline">{{ $rapor->kenaikan_kelas_tujuan }}</span>
                        @endif
                    </p>
                    @if($rapor->kenaikan_tanggal)
                        <span class="text-[10px] text-[#787774] font-medium mt-0.5 block">Ditetapkan Tanggal: {{ $rapor->kenaikan_tanggal->translatedFormat('d F Y') }}</span>
                    @endif
                </div>
            @endif
        </div>

        {{-- Tanda Tangan --}}
        <div class="grid grid-cols-3 gap-4 text-xs text-[#111111] mt-12 text-center pt-6">
            <div>
                <p class="mb-16">Orang Tua / Wali Murid,</p>
                <p class="font-bold border-b border-[#111111] inline-block px-8">...........................................</p>
            </div>
            <div>
                <p class="mb-16">Wali Kelas / Rombel,</p>
                <p class="font-bold border-b border-[#111111] inline-block px-6">{{ $rapor->rombel->waliTutor->nama ?? '...........................................' }}</p>
            </div>
            <div>
                <p class="mb-16">Kepala PKBM,</p>
                <p class="font-bold border-b border-[#111111] inline-block px-6">Kepala PKBM Pintar Berbakat</p>
            </div>
        </div>
    </div>

    {{-- Print Layout CSS --}}
    <style>
        @media print {
            body {
                background: #FFFFFF !important;
                color: #000000 !important;
                font-size: 11px !important;
            }
            .no-print, aside, header, .sidebar, .topbar-admin {
                display: none !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
            }
            #rapor-cetak {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-w-full: 100% !important;
                width: 100% !important;
            }
            table {
                border: 1px solid #000000 !important;
            }
            th, td {
                border-bottom: 1px solid #000000 !important;
                border-right: 1px solid #000000 !important;
            }
            th {
                background-color: #F1F5F9 !important;
                color: #000000 !important;
            }
        }
    </style>
@endsection

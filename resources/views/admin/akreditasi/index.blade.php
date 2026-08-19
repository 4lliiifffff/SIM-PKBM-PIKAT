@extends('layouts.admin')

@section('judul_halaman', 'Akreditasi BAN-PNF')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <span>Utama</span>
        <span>/</span>
        <span class="font-medium text-[#111111]">Akreditasi BAN-PNF</span>
    </nav>
@endsection

@section('konten')
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-serif italic text-[#111111] tracking-tight">Dashboard Akreditasi</h1>
            <p class="text-xs text-[#787774] font-medium mt-1">Pemantauan pemenuhan 72 Butir — 8 Standar BAN-PNF</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="bg-white border border-[#EAEAEA] rounded-lg px-4 py-2.5 text-center">
                <div class="text-2xl font-bold font-mono text-[#111111]">{{ $totalTerpenuhi }}<span class="text-sm text-[#A09F9C] font-normal">/{{ $totalButir }}</span></div>
                <div class="text-[10px] text-[#787774] font-bold uppercase tracking-wider">Butir Terpenuhi</div>
            </div>
            <div class="bg-white border border-[#EAEAEA] rounded-lg px-4 py-2.5 text-center">
                <div class="text-2xl font-bold font-mono {{ round($totalTerpenuhi/$totalButir*100) >= 75 ? 'text-[#346538]' : (round($totalTerpenuhi/$totalButir*100) >= 50 ? 'text-[#956400]' : 'text-[#C0392B]') }}">
                    {{ round($totalTerpenuhi / $totalButir * 100) }}%
                </div>
                <div class="text-[10px] text-[#787774] font-bold uppercase tracking-wider">Kesiapan</div>
            </div>
        </div>
    </div>

    {{-- Progress Bar Global --}}
    <div class="bg-white border border-[#EAEAEA] rounded-lg p-6 mb-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-[#111111] uppercase tracking-wider">Progress Keseluruhan</span>
            <span class="text-xs text-[#787774]">{{ $totalTerpenuhi }} dari {{ $totalButir }} butir</span>
        </div>
        <div class="w-full bg-[#F1F1F0] rounded-full h-3">
            <div class="h-3 rounded-full transition-all duration-700 {{ round($totalTerpenuhi/$totalButir*100) >= 75 ? 'bg-[#346538]' : (round($totalTerpenuhi/$totalButir*100) >= 50 ? 'bg-[#956400]' : 'bg-[#C0392B]') }}"
                 style="width: {{ round($totalTerpenuhi / $totalButir * 100) }}%"></div>
        </div>
        <div class="flex justify-between text-[10px] text-[#A09F9C] mt-1.5 font-medium">
            <span>0%</span><span>25%</span><span>50%</span><span>75%</span><span>100%</span>
        </div>
    </div>

    {{-- Grid Per Standar --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        @php
            $standarLinks = [
                1 => ['url' => route('admin.akreditasi.kurikulum.index'), 'label' => 'Kelola Kurikulum'],
                2 => ['url' => route('admin.akreditasi.kurikulum.index'), 'label' => 'Kelola Kurikulum'],
                3 => ['url' => route('admin.akreditasi.kurikulum.index'), 'label' => 'Kelola Kurikulum'],
                4 => ['url' => route('admin.pengguna.index'),             'label' => 'Kelola SDM'],
                5 => ['url' => route('admin.akreditasi.sarpras.index'),   'label' => 'Kelola Sarpras'],
                6 => ['url' => route('admin.akreditasi.profil_pimpinan'), 'label' => 'Kelola Pengelolaan'],
                7 => ['url' => route('admin.akreditasi.keuangan.index'),  'label' => 'Kelola Keuangan'],
                8 => ['url' => route('admin.buku_induk.index'),           'label' => 'Kelola Penilaian'],
            ];
        @endphp

        @foreach($progressStandar as $nomor => $standar)
            @php
                $persen = $standar['persen'];
                $warna = $persen >= 75 ? 'bg-[#EDF3EC] text-[#346538] border-[#A7F3D0]'
                       : ($persen >= 40 ? 'bg-[#FBF3DB] text-[#956400] border-[#FDE68A]'
                       : 'bg-[#FEE2E2] text-[#C0392B] border-[#FECACA]');
                $warnaBar = $persen >= 75 ? 'bg-[#346538]' : ($persen >= 40 ? 'bg-[#956400]' : 'bg-[#C0392B]');
            @endphp
            <div class="bg-white border border-[#EAEAEA] rounded-lg p-5 hover:border-[#D5D5D5] transition-all duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#A09F9C]">Standar {{ $nomor }}</span>
                        <h3 class="text-xs font-bold text-[#111111] mt-0.5 leading-tight">{{ $standar['label'] }}</h3>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $warna }}">{{ $persen }}%</span>
                </div>
                <div class="w-full bg-[#F1F1F0] rounded-full h-1.5 mb-2">
                    <div class="h-1.5 rounded-full {{ $warnaBar }}" style="width: {{ $persen }}%"></div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] text-[#787774]">{{ $standar['terpenuhi'] }}/{{ $standar['total'] }} butir</span>
                    <a href="{{ $standarLinks[$nomor]['url'] }}" class="text-[10px] font-semibold text-[#787774] hover:text-[#111111] hover:underline">
                        {{ $standarLinks[$nomor]['label'] }} →
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Detail Per Standar — Checklist Butir --}}
    @php
        $butirLabel = [
            1 => 'Rumusan SKL Program Utama', 2 => 'Capaian Pembelajaran Keaksaraan/PAUD/Life Skill',
            3 => 'Jenis Program Layanan', 4 => 'Desa Binaan', 5 => 'Struktur Kurikulum',
            6 => 'Acuan Kurikulum', 7 => 'Peninjauan Kurikulum Berkala', 8 => 'Alokasi Jam Belajar',
            9 => 'Proporsi Jam Teori vs Praktik', 10 => 'Kalender Pendidikan',
            11 => 'Silabus Mata Pelajaran', 12 => 'RPP Per Program', 13 => 'Penyusunan RPP oleh Tutor',
            14 => 'Pola Pengelolaan Kelas', 15 => 'Metode Pembelajaran',
            16 => 'Kehadiran Rata-rata Peserta Didik', 17 => 'Kehadiran Rata-rata Pendidik',
            18 => 'Kualifikasi Akademik Pendidik', 19 => 'Sertifikasi & Diklat Pendidik',
            20 => 'Pengalaman Mengajar', 21 => 'Kualifikasi Akademik Tendik',
            22 => 'Pelatihan Tendik', 23 => 'Pengalaman Kerja Tendik',
            24 => 'Kondisi Peralatan Belajar', 25 => 'Ketersediaan Bahan Ajar',
            26 => 'Daftar Judul Buku/Modul', 27 => 'Peralatan Praktik',
            28 => 'Jenis & Luas Ruangan', 29 => 'Status Kepemilikan Gedung',
            30 => 'Latar Belakang Pimpinan', 31 => 'Diklat Kepemimpinan Pimpinan',
            32 => 'Forum Perwakilan Masyarakat', 33 => 'Pemilihan Kepengurusan oleh Forum',
            34 => 'Rumusan Visi', 35 => 'Rumusan Misi', 36 => 'Rumusan Tujuan',
            37 => 'Kesesuaian Desa Binaan dengan Visi-Misi', 38 => 'Rencana Strategis 5 Tahun',
            39 => 'Rencana Operasional Tahunan', 40 => 'Rencana Pengembangan Dana',
            41 => 'Pelaksanaan IKBM', 42 => 'Penggunaan Hasil IKBM',
            43 => 'Keterlibatan Masyarakat dalam Program', 44 => 'Papan Nama Lembaga',
            45 => 'Struktur Organisasi', 46 => 'Uraian Tugas Pengurus',
            47 => 'Kerjasama Mitra / MoU', 48 => 'Jadwal Kegiatan Rutin',
            49 => 'Jumlah Kelompok Belajar', 50 => 'Kesinambungan Program',
            51 => 'Monev Internal', 52 => 'Laporan Hasil Monev', 53 => 'Teknis Monev',
            54 => 'Laporan Kegiatan Periodik', 55 => 'Laporan Keuangan Periodik',
            56 => 'Dokumen Pendukung Keuangan', 57 => 'Pihak Penerima Laporan',
            58 => 'Sumber Dana', 59 => 'Pola Penggunaan Dana', 60 => 'Rencana Pengembangan Dana Pendidikan',
            61 => 'Staf Admin Keuangan', 62 => 'Pengadministrasian Keuangan',
            63 => 'Pedoman Penilaian & KKM', 64 => 'Jenis Penilaian (Tugas/UTS/UAS)',
            65 => 'Keikutsertaan Ujian Nasional', 66 => 'Evaluasi Akhir Program',
            67 => 'Dokumentasi Penilaian Proses & Akhir', 68 => 'Dokumentasi Data Lulusan',
            69 => 'Penghargaan Pendidik', 70 => 'Penghargaan Peserta Didik',
            71 => 'Penghargaan Tendik', 72 => 'Penghargaan Lembaga',
        ];
    @endphp

    <div class="space-y-4">
        @foreach($progressStandar as $nomor => $standar)
            <div class="bg-white border border-[#EAEAEA] rounded-lg overflow-hidden" x-data="{ buka: {{ $standar['persen'] < 100 ? 'true' : 'false' }} }">
                <button @click="buka = !buka"
                    class="w-full flex items-center justify-between px-6 py-4 hover:bg-[#F9F9F8] transition-colors text-left">
                    <div class="flex items-center gap-4">
                        <span class="w-7 h-7 rounded-full bg-[#111111] text-white text-[10px] font-bold flex items-center justify-center flex-shrink-0">{{ $nomor }}</span>
                        <div>
                            <div class="text-sm font-bold text-[#111111]">{{ $standar['label'] }}</div>
                            <div class="text-[10px] text-[#787774] mt-0.5">{{ $standar['terpenuhi'] }}/{{ $standar['total'] }} butir terpenuhi</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        @php
                            $persen = $standar['persen'];
                            $warnaPersen = $persen >= 75 ? 'text-[#346538]' : ($persen >= 40 ? 'text-[#956400]' : 'text-[#C0392B]');
                        @endphp
                        <span class="text-sm font-bold {{ $warnaPersen }}">{{ $persen }}%</span>
                        <svg class="w-4 h-4 text-[#787774] transition-transform" :class="buka ? 'rotate-180' : ''"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </button>

                <div x-show="buka" x-collapse class="border-t border-[#EAEAEA]">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-0 divide-x-0">
                        @foreach($standar['butir_list'] as $butir)
                            @php
                                $terpenuhi = $cekData[$butir] ?? false;
                                $adaDok = in_array($butir, $dokumenAda);
                                $status = $terpenuhi ? 'terpenuhi' : ($adaDok ? 'dokumen' : 'gap');
                            @endphp
                            <div class="flex items-center gap-3 px-5 py-3 border-b border-[#F1F1F0] hover:bg-[#FBFBFA] transition-colors group">
                                <div class="flex-shrink-0 w-5 h-5 rounded-full flex items-center justify-center
                                    {{ $status === 'terpenuhi' ? 'bg-[#EDF3EC] text-[#346538]' : ($status === 'dokumen' ? 'bg-[#E1F3FE] text-[#1F6C9F]' : 'bg-[#FEE2E2] text-[#C0392B]') }}">
                                    @if($status !== 'gap')
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="text-[11px] font-semibold text-[#111111]">Butir {{ $butir }}</span>
                                    <span class="text-[10px] text-[#787774] ml-1.5">{{ $butirLabel[$butir] ?? '' }}</span>
                                </div>
                                {{-- Quick upload dokumen --}}
                                <button onclick="document.getElementById('modal-upload-{{ $butir }}').showModal()"
                                    class="flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity text-[10px] text-[#787774] hover:text-[#111111] font-semibold">
                                    + Dok
                                </button>
                            </div>

                            {{-- Modal Upload Dokumen Per Butir --}}
                            <dialog id="modal-upload-{{ $butir }}" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
                                <div class="p-6">
                                    <h3 class="font-bold text-[#111111] mb-1">Upload Dokumen — Butir {{ $butir }}</h3>
                                    <p class="text-xs text-[#787774] mb-4">{{ $butirLabel[$butir] ?? '' }}</p>
                                    <form action="{{ route('admin.akreditasi.dokumen.upload') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="standar" value="{{ $nomor }}">
                                        <input type="hidden" name="butir_ke" value="{{ $butir }}">
                                        <input type="hidden" name="status" value="ada">
                                        <div class="space-y-3">
                                            <input type="text" name="judul" required placeholder="Judul dokumen..."
                                                class="w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                                            <textarea name="deskripsi" rows="2" placeholder="Deskripsi (opsional)..."
                                                class="w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]"></textarea>
                                            <input type="file" name="file_dokumen"
                                                accept=".pdf,.jpg,.jpeg,.png,.webp,.xlsx,.docx"
                                                class="w-full text-xs text-[#787774] file:mr-3 file:py-1.5 file:px-3 file:border file:border-[#EAEAEA] file:rounded file:text-xs file:font-semibold file:bg-[#F9F9F8] file:text-[#111111] hover:file:bg-[#F1F1F0]">
                                        </div>
                                        <div class="flex gap-3 mt-5">
                                            <button type="submit"
                                                class="flex-1 bg-[#111111] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-[#333333] transition-colors">
                                                Simpan Dokumen
                                            </button>
                                            <button type="button" onclick="document.getElementById('modal-upload-{{ $butir }}').close()"
                                                class="px-4 py-2.5 border border-[#EAEAEA] rounded-lg text-xs font-semibold text-[#787774] hover:bg-[#F5F5F4] transition-colors">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </dialog>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Sub-modul Quick Navigation --}}
    <div class="mt-8 bg-[#FBFBFA] border border-[#EAEAEA] rounded-lg p-6">
        <h3 class="font-bold text-[#111111] text-sm mb-4">Kelola Sub-Modul Akreditasi</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            @php
                $subModul = [
                    ['label' => 'Profil Pimpinan', 'url' => route('admin.akreditasi.profil_pimpinan'), 'butir' => '30-31'],
                    ['label' => 'Struktur Org.', 'url' => route('admin.akreditasi.struktur_organisasi'), 'butir' => '45-46'],
                    ['label' => 'Forum Masyarakat', 'url' => route('admin.akreditasi.forum_masyarakat'), 'butir' => '32-33'],
                    ['label' => 'Mitra Kerjasama', 'url' => route('admin.akreditasi.mitra_kerjasama'), 'butir' => '47'],
                    ['label' => 'Kurikulum & RPP', 'url' => route('admin.akreditasi.kurikulum.index'), 'butir' => '1-15'],
                    ['label' => 'Sarpras', 'url' => route('admin.akreditasi.sarpras.index'), 'butir' => '24-29'],
                    ['label' => 'Pengelolaan', 'url' => route('admin.akreditasi.pengelolaan.index'), 'butir' => '37-54'],
                    ['label' => 'Keuangan & Penghargaan', 'url' => route('admin.akreditasi.keuangan.index'), 'butir' => '55-72'],
                    ['label' => 'Manajemen SDM', 'url' => route('admin.pengguna.index'), 'butir' => '18-23'],
                    ['label' => 'CMS Visi-Misi', 'url' => route('admin.cms.pengaturan.index'), 'butir' => '34-36'],
                ];
            @endphp
            @foreach($subModul as $modul)
                <a href="{{ $modul['url'] }}"
                   class="flex flex-col items-center justify-center gap-1.5 p-3 bg-white border border-[#EAEAEA] rounded-lg hover:border-[#111111] hover:bg-[#F9F9F8] transition-all text-center group">
                    <span class="text-[10px] font-bold text-[#A09F9C] group-hover:text-[#111111]">Butir {{ $modul['butir'] }}</span>
                    <span class="text-xs font-semibold text-[#111111] leading-tight">{{ $modul['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    @if(session('sukses'))
        <div x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)"
             class="fixed bottom-6 right-6 z-50 bg-[#111111] text-white text-sm font-semibold px-5 py-3 rounded-lg shadow-xl">
            ✓ {{ session('sukses') }}
        </div>
    @endif
@endsection

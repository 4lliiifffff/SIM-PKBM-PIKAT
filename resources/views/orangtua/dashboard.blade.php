@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Orang Tua')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <span class="font-medium text-[#111111]">Dashboard</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Selamat Datang --}}
    <div class="kartu-shell mb-8">
        <div class="kartu bg-white border border-[#EAEAEA] p-8 rounded-3xl shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6" 
             style="background: linear-gradient(135deg, rgba(30,58,138,0.02) 0%, transparent 60%);">
             <div>
                 <h2 class="text-2xl font-bold text-[#111111] mb-2">
                     Selamat Datang, {{ Auth::user()->nama }}!
                 </h2>
                 <p class="text-[#787774] text-sm leading-relaxed max-w-lg font-medium">
                     Pantau perkembangan akademis, absensi, dan laporan e-Raport putra/putri Anda secara langsung dari portal orang tua.
                 </p>
             </div>
             <div>
                 <a href="{{ route('orangtua.pendaftaran') }}" 
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                     + Daftarkan Anak Baru
                 </a>
             </div>
        </div>
    </div>

    {{-- Section Anak Aktif Bersekolah --}}
    <div class="mb-6">
        <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider mb-4">Putra/Putri Anda yang Aktif Bersekolah</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($anakList as $anak)
                <div class="bg-white rounded-2xl border border-[#EAEAEA] p-6 shadow-xs flex flex-col justify-between hover:border-navy-800/30 transition-all duration-300">
                    <div>
                        <div class="flex items-center justify-between gap-4 mb-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#E1F3FE] text-[#1F6C9F] border border-[#BEE3FA]">
                                {{ $anak->program_pendidikan }}
                            </span>
                            <span class="text-[10px] text-[#A09F9C] font-mono">NIS: {{ $anak->nomor_induk ?? '-' }}</span>
                        </div>
                        <h4 class="font-bold text-[#111111] text-base mb-1">{{ $anak->nama_lengkap }}</h4>
                        <p class="text-xs text-[#787774] font-medium">Kelas/Rombel: <span class="text-[#111111] font-bold">{{ $anak->rombel->nama_rombel ?? 'Belum Diatur Kelas' }}</span></p>
                        <p class="text-xs text-[#787774] font-medium mt-0.5">NISN: {{ $anak->nisn ?? '-' }}</p>
                    </div>

                    <div x-data="{ showDocs: false }" class="border-t border-[#EAEAEA] pt-4 mt-6">
                        <div class="flex items-center justify-between gap-4">
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider {{ $anak->status_siswa == 'aktif' ? 'text-emerald-600' : 'text-[#787774]' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $anak->status_siswa == 'aktif' ? 'bg-emerald-500' : 'bg-[#787774]' }}"></span>
                                {{ $anak->status_siswa }}
                            </span>
                            
                            <div class="flex gap-2">
                                <button @click="showDocs = !showDocs" type="button"
                                        class="px-3 py-1.5 border border-[#EAEAEA] hover:bg-[#F5F5F4] text-[10px] font-bold uppercase tracking-wider text-[#787774] rounded-lg transition-colors">
                                    📂 Dokumen ({{ $anak->dokumen->count() }})
                                </button>
                                <a href="{{ route('orangtua.perkembangan') }}"
                                   class="px-3 py-1.5 border border-[#EAEAEA] hover:bg-[#F5F5F4] text-[10px] font-bold uppercase tracking-wider text-[#787774] rounded-lg transition-colors">
                                    📊 Laporan
                                </a>
                            </div>
                        </div>

                        {{-- Pengelola Dokumen Collapsible --}}
                        <div x-show="showDocs" x-collapse x-cloak class="mt-4 pt-4 border-t border-[#F1F1F0] space-y-4">
                            <h5 class="text-[10px] font-bold text-[#111111] uppercase tracking-wider">Dokumen Buku Induk / Akademik</h5>
                            
                            {{-- Daftar Dokumen --}}
                            @if($anak->dokumen->count() > 0)
                                <div class="space-y-2">
                                    @foreach($anak->dokumen as $dok)
                                        <div class="flex items-center justify-between p-2.5 bg-[#FBFBFA] border border-[#EAEAEA] rounded-xl text-xs">
                                            <div class="min-w-0">
                                                <span class="font-bold text-[#111111] block uppercase text-[8px] tracking-wider">
                                                    {{ str_replace('_', ' ', $dok->jenis_dokumen) }}
                                                </span>
                                                <a href="{{ asset('storage/' . $dok->path_berkas) }}" target="_blank" class="text-navy-800 hover:underline truncate block mt-0.5 max-w-[180px] font-semibold">
                                                    {{ $dok->nama_berkas }}
                                                </a>
                                            </div>
                                            <form action="{{ route('orangtua.dokumen.hapus', $dok->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs p-1">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-[11px] text-[#787774] italic">Belum ada berkas KK, Akte, atau Ijazah yang diunggah.</p>
                            @endif

                            {{-- Form Unggah Dokumen --}}
                            <form action="{{ route('orangtua.dokumen.unggah', $anak->id) }}" method="POST" enctype="multipart/form-data" class="bg-[#FBFBFA] p-3 rounded-xl border border-[#EAEAEA] space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-[9px] font-bold text-[#787774] uppercase tracking-wider mb-1">Jenis Dokumen</label>
                                    <select name="jenis_dokumen" required class="w-full px-2.5 py-1.5 border border-[#EAEAEA] rounded-lg text-xs text-[#111111] bg-white outline-none">
                                        <option value="kk">Kartu Keluarga (KK)</option>
                                        <option value="akte_kelahiran">Akte Kelahiran</option>
                                        <option value="ijazah_terakhir">Ijazah Terakhir</option>
                                        <option value="lainnya">Dokumen Lainnya</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-[#787774] uppercase tracking-wider mb-1">File Berkas (PDF, JPG, PNG)</label>
                                    <input type="file" name="berkas" required class="w-full text-xs text-[#787774] file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-[#111111] file:text-white hover:file:bg-black cursor-pointer">
                                </div>
                                <button type="submit" class="w-full py-2 bg-navy-800 hover:bg-navy-700 text-white font-bold uppercase tracking-wider text-[9px] rounded-lg transition-colors">
                                    Unggah Dokumen Baru
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white rounded-2xl border border-[#EAEAEA] p-12 text-center text-[#A09F9C] font-medium">
                    <div class="w-12 h-12 rounded-full bg-[#F5F5F4] flex items-center justify-center mx-auto mb-3 text-[#787774]">
                        👥
                    </div>
                    Belum ada anak aktif yang terhubung dengan akun Anda. Silakan lakukan pendaftaran anak baru terlebih dahulu.
                </div>
            @endforelse
        </div>
    </div>
@endsection

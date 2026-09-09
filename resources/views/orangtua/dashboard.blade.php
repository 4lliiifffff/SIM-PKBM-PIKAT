@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Orang Tua')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard Orang Tua</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Selamat Datang --}}
    <div class="kartu-shell mb-8">
        <div class="kartu bg-white border border-surface-border p-6 sm:p-8 rounded-3xl shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6">
             <div>
                 <div class="inline-flex items-center gap-2 px-3 py-1 bg-sky-50 text-sky-800 text-[11px] font-bold rounded-full mb-3 border border-sky-200">
                     <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                     Portal Pengawasan Orang Tua / Wali
                 </div>
                 <h2 class="text-2xl font-bold text-ink-900 mb-2">
                     Selamat Datang, {{ Auth::user()->nama }}!
                 </h2>
                 <p class="text-muted-600 text-sm leading-relaxed max-w-lg font-medium">
                     Pantau perkembangan akademis, absensi, dan laporan e-Raport putra/putri Anda secara langsung dari portal orang tua.
                 </p>
             </div>
             <div class="w-full md:w-auto">
                 <a href="{{ route('orangtua.pendaftaran') }}" class="btn-primary w-full md:w-auto justify-center">
                     <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                     </svg>
                     <span>Daftarkan Anak Baru</span>
                 </a>
             </div>
        </div>
    </div>

    {{-- Section Anak Aktif Bersekolah --}}
    <div class="mb-6">
        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider mb-4">Putra/Putri Anda yang Aktif Bersekolah</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($anakList as $anak)
                <div class="bg-white rounded-2xl border border-surface-border p-6 shadow-xs flex flex-col justify-between hover:border-slate-300 transition-all duration-300">
                    <div>
                        <div class="flex items-center justify-between gap-4 mb-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info border border-sky-200">
                                {{ $anak->program_pendidikan }}
                            </span>
                            <span class="text-[10px] text-muted-400 font-mono">NIS: {{ $anak->nomor_induk ?? '-' }}</span>
                        </div>
                        <h4 class="font-bold text-ink-900 text-base mb-1">{{ $anak->nama_lengkap }}</h4>
                        <p class="text-xs text-muted-600 font-medium">Kelas/Rombel: <span class="text-ink-900 font-bold">{{ $anak->rombel->nama_rombel ?? 'Belum Diatur Kelas' }}</span></p>
                        <p class="text-xs text-muted-600 font-medium mt-0.5">NISN: {{ $anak->nisn ?? '-' }}</p>
                    </div>

                    <div x-data="{ showDocs: false }" class="border-t border-surface-border pt-4 mt-6">
                        <div class="flex items-center justify-between gap-4">
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider {{ $anak->status_siswa == 'aktif' ? 'text-emerald-600' : 'text-muted-600' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $anak->status_siswa == 'aktif' ? 'bg-emerald-500' : 'bg-muted-600' }}"></span>
                                {{ $anak->status_siswa }}
                            </span>
                            
                            <div class="flex gap-2">
                                <button @click="showDocs = !showDocs" type="button" class="btn-secondary text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                                    </svg>
                                    <span>Dokumen ({{ $anak->dokumen->count() }})</span>
                                </button>
                                <a href="{{ route('orangtua.perkembangan', ['anak_id' => $anak->id]) }}" class="btn-secondary text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    <span>Rapor</span>
                                </a>
                            </div>
                        </div>

                        {{-- Pengelola Dokumen Collapsible --}}
                        <div x-show="showDocs" x-collapse x-cloak class="mt-4 pt-4 border-t border-surface-alt space-y-4">
                            <h5 class="text-[10px] font-bold text-ink-900 uppercase tracking-wider">Dokumen Buku Induk / Persyaratan</h5>
                            
                            {{-- Daftar Dokumen --}}
                            @if($anak->dokumen->count() > 0)
                                <div class="space-y-2">
                                    @foreach($anak->dokumen as $dok)
                                        <div class="flex items-center justify-between p-2.5 bg-surface-base border border-surface-border rounded-xl text-xs">
                                            <div class="min-w-0">
                                                <span class="font-bold text-ink-900 block uppercase text-[8px] tracking-wider">
                                                    {{ str_replace('_', ' ', $dok->jenis_dokumen) }}
                                                </span>
                                                <a href="{{ asset('storage/' . $dok->path_berkas) }}" target="_blank" class="text-slate-800 hover:underline truncate block mt-0.5 max-w-[180px] font-semibold">
                                                    {{ $dok->nama_berkas }}
                                                </a>
                                            </div>
                                            <form action="{{ route('orangtua.dokumen.hapus', $dok->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete text-xs">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-[11px] text-muted-600 italic">Belum ada berkas KK, Akte, atau Ijazah yang diunggah.</p>
                            @endif

                            {{-- Form Unggah Dokumen --}}
                            <form action="{{ route('orangtua.dokumen.unggah', $anak->id) }}" method="POST" enctype="multipart/form-data" class="bg-surface-base p-3 rounded-xl border border-surface-border space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-[9px] font-bold text-muted-600 uppercase tracking-wider mb-1">Jenis Dokumen</label>
                                    <select name="jenis_dokumen" required class="w-full px-2.5 py-1.5 border border-surface-border rounded-lg text-xs text-ink-900 bg-white outline-none">
                                        <option value="kk">Kartu Keluarga (KK)</option>
                                        <option value="akte_kelahiran">Akte Kelahiran</option>
                                        <option value="ijazah_terakhir">Ijazah Terakhir</option>
                                        <option value="lainnya">Dokumen Lainnya</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-muted-600 uppercase tracking-wider mb-1">File Berkas (PDF, JPG, PNG)</label>
                                    <input type="file" name="berkas" required class="w-full text-xs text-muted-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-slate-900 file:text-white hover:file:bg-black cursor-pointer">
                                </div>
                                <button type="submit" class="btn-primary w-full justify-center">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                    <span>Unggah Dokumen</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white rounded-2xl border border-surface-border p-12 text-center text-muted-400 font-medium">
                    <div class="w-12 h-12 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-3 text-muted-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    Belum ada anak aktif yang terhubung dengan akun Anda. Silakan lakukan pendaftaran anak baru terlebih dahulu.
                </div>
            @endforelse
        </div>
    </div>
@endsection

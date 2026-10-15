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
                 <x-komponen.ui.tombol tautan="{{ route('orangtua.pendaftaran') }}" varian="primary" ukuran="sm" ikon="plus" label="Daftarkan Anak Baru" class="w-full md:w-auto justify-center" />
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
                                <x-komponen.ui.tombol tipe="button" @click="showDocs = !showDocs" varian="secondary" ukuran="xs" ikon="document" label="Dokumen ({{ $anak->dokumen->count() }})" />
                                <x-komponen.ui.tombol tautan="{{ route('orangtua.perkembangan', ['anak_id' => $anak->id]) }}" varian="secondary" ukuran="xs" ikon="chart" label="Rapor" />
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
                                                <span class="font-bold text-ink-900 block text-[9px] tracking-wider">
                                                    {{ $dok->label_jenis_dokumen }}
                                                </span>
                                                <a href="{{ asset('storage/' . $dok->path_berkas) }}" target="_blank" class="text-slate-800 hover:underline truncate block mt-0.5 max-w-[180px] font-semibold">
                                                    {{ $dok->nama_berkas }}
                                                </a>
                                            </div>
                                            <form action="{{ route('orangtua.dokumen.hapus', $dok->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-[11px] text-muted-600 italic">Belum ada berkas pendukung yang diunggah.</p>
                            @endif

                            {{-- Form Unggah Dokumen --}}
                            <form action="{{ route('orangtua.dokumen.unggah', $anak->id) }}" method="POST" enctype="multipart/form-data" class="bg-surface-base p-3 rounded-xl border border-surface-border space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-[9px] font-bold text-muted-600 uppercase tracking-wider mb-1">Jenis Dokumen</label>
                                    <select name="jenis_dokumen" required class="w-full px-2.5 py-1.5 border border-surface-border rounded-lg text-xs text-ink-900 bg-white outline-none">
                                        <optgroup label="Identitas & Kependudukan">
                                            <option value="kk">Kartu Keluarga (KK)</option>
                                            <option value="akta">Akta Kelahiran</option>
                                            <option value="ktp_siswa">KTP / KIA Murid (Opsional jika belum punya)</option>
                                            <option value="ktp_ayah">KTP Ayah Kandung</option>
                                            <option value="ktp_ibu">KTP Ibu Kandung</option>
                                            <option value="ktp_wali">KTP Wali Murid</option>
                                        </optgroup>
                                        <optgroup label="Akademik & Layanan Khusus">
                                            <option value="pasfoto">Pasfoto Resmi (3x4 / 4x6)</option>
                                            <option value="ijazah_terakhir">Ijazah Terakhir / SKL</option>
                                            <option value="rapor_sebelumnya">Rapor / Transkrip Nilai Terakhir</option>
                                            <option value="surat_mutasi">Surat Keterangan Pindah / Mutasi</option>
                                            <option value="surat_psikolog">Surat Keterangan / Asesmen Psikolog (ABK)</option>
                                            <option value="keterangan_medis">Surat Keterangan Riwayat Medis</option>
                                            <option value="kartu_bantuan">Kartu Bantuan (KIP / PKH / KKS / SKTM)</option>
                                            <option value="paspor_visa">Paspor / Dokumen Domisili Luar Negeri</option>
                                            <option value="lainnya">Dokumen Pendukung Lainnya</option>
                                        </optgroup>
                                    </select>
                                </div>
                                <div>
                                    @include('komponen.ui.drag-drop-upload', [
                                        'name' => 'berkas',
                                        'label' => 'File Berkas (PDF, JPG, PNG)',
                                        'accept' => 'image/*,application/pdf',
                                        'height' => 'h-28'
                                    ])
                                </div>
                                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="upload" label="Unggah Dokumen" class="w-full justify-center" />
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white rounded-2xl border border-surface-border p-12 text-center text-muted-400 font-medium">
                    <div class="w-12 h-12 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-3 text-muted-400">
                        <x-komponen.ikon nama="users" kelas="w-6 h-6" />
                    </div>
                    Belum ada anak aktif yang terhubung dengan akun Anda. Silakan lakukan pendaftaran anak baru terlebih dahulu.
                </div>
            @endforelse
        </div>
    </div>
@endsection

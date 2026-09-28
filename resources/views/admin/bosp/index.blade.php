@extends('layouts.admin')

@section('judul_halaman', 'Kearsipan & Penggabung Lampiran PDF BOSP')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mb-3">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition-colors">Admin</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-bold">BOSP & LPJ Kesetaraan</span>
    </nav>
@endsection

@section('konten')
<div class="space-y-6">

    {{-- Header Modul --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Kearsipan & Penggabung Lampiran BOSP</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pusat kearsipan bukti fisik digital BOSP kesetaraan & compiler otomatis 1 berkas bundel LPJ tahunan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            {{-- Filter Tahun & Tahap --}}
            <form method="GET" action="{{ route('admin.bosp.index') }}" class="flex items-center gap-2">
                <select name="tahun" onchange="this.form.submit()"
                        class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 shadow-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    @for($y = date('Y') + 1; $y >= 2023; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun Anggaran {{ $y }}</option>
                    @endfor
                </select>
                <select name="tahap" onchange="this.form.submit()"
                        class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 shadow-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="tahunan" {{ $tahap == 'tahunan' ? 'selected' : '' }}>Tahunan (1 Tahun Penuh)</option>
                    <option value="tahap_1" {{ $tahap == 'tahap_1' ? 'selected' : '' }}>Tahap I (Jan - Jun)</option>
                    <option value="tahap_2" {{ $tahap == 'tahap_2' ? 'selected' : '' }}>Tahap II (Jul - Des)</option>
                </select>
            </form>

            {{-- Tombol Unduh ZIP --}}
            @if($totalBerkas > 0)
                <a href="{{ route('admin.bosp.download_zip', ['tahun' => $tahun, 'tahap' => $tahap]) }}"
                   class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors flex items-center gap-1.5"
                   title="Unduh semua berkas dalam format ZIP">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                    <span>Unduh ZIP</span>
                </a>
            @endif

            {{-- Tombol Eksekusi Penggabungan PDF --}}
            <form action="{{ route('admin.bosp.gabungkan_pdf', ['tahun' => $tahun, 'tahap' => $tahap]) }}" method="POST"
                  onsubmit="return confirm('Gabungkan seluruh {{ $totalBerkas }} lampiran PDF menjadi 1 File Bundel LPJ BOSP {{ $tahun }}?')">
                @csrf
                <button type="submit" {{ $totalBerkas === 0 ? 'disabled' : '' }}
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm shadow-emerald-600/20 transition-all flex items-center gap-2 disabled:opacity-50 disabled:pointer-events-none">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    <span>⚡ Gabungkan Menjadi 1 File PDF LPJ</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Banner Hasil Bundel Kompilasi PDF (Jika Sudah Dibuat) --}}
    @if($bundelAktif && $bundelAktif->file_bundel_pdf_path)
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-3xl p-6 shadow-xl border border-slate-700 relative overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider bg-emerald-500 text-slate-900 px-2 py-0.5 rounded-full">
                                Bundel PDF Resmi Tersedia
                            </span>
                            <span class="text-xs text-slate-400 font-medium">Tahun Anggaran {{ $tahun }} ({{ strtoupper(str_replace('_', ' ', $tahap)) }})</span>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-white mt-1.5">{{ $bundelAktif->nama_bundel }}</h3>
                        <p class="text-xs text-slate-300 mt-1 flex flex-wrap items-center gap-3">
                            <span>📄 Total: <strong>{{ $bundelAktif->total_halaman }} Halaman</strong></span>
                            <span>•</span>
                            <span>📎 Terdiri dari: <strong>{{ $bundelAktif->total_lampiran_digabung }} Berkas PDF</strong></span>
                            <span>•</span>
                            <span>💾 Ukuran: <strong>{{ $bundelAktif->ukuran_formatted }}</strong></span>
                            <span>•</span>
                            <span>🕒 Terakhir Digabung: <strong>{{ \Carbon\Carbon::parse($bundelAktif->tanggal_kompilasi)->translatedFormat('d M Y H:i') }}</strong></span>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ asset('storage/' . $bundelAktif->file_bundel_pdf_path) }}" target="_blank"
                       class="px-4 py-2.5 bg-slate-700 hover:bg-slate-600 text-white text-xs font-bold rounded-xl transition-all flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Pratinjau PDF</span>
                    </a>
                    <a href="{{ route('admin.bosp.unduh_bundel', $bundelAktif) }}"
                       class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold rounded-xl shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.5V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        <span>Unduh 1 Bundel Utuh PDF</span>
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- Status Kepatuhan Kategori Lampiran Wajib --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
            <div>
                <h4 class="text-sm font-bold text-slate-900">Kelengkapan 7 Kategori Lampiran Resmi BOSP</h4>
                <p class="text-xs text-slate-500">Standar pemeriksaan audit Badan Akreditasi Nasional (BAN-PDM) & Inspektorat Daerah.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold text-slate-700">Kategori Terisi: <strong>{{ $terisiWajib }} / {{ $totalWajib }} Wajib</strong></span>
                <span class="px-2.5 py-1 rounded-full text-xs font-black {{ $persenKelengkapan === 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $persenKelengkapan }}%
                </span>
            </div>
        </div>

        {{-- Progress Bar --}}
        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
            <div class="bg-emerald-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $persenKelengkapan }}%"></div>
        </div>
    </div>

    {{-- Grid 8 Slot Kategori Lampiran PDF --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($kategoriList as $key => $config)
            @php
                $berkasKategori = $lampiranPerKategori[$key] ?? collect();
                $sudahAda = $berkasKategori->count() > 0;
            @endphp
            <div class="bg-white border {{ $sudahAda ? 'border-slate-200' : 'border-dashed border-slate-300' }} rounded-3xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    {{-- Header Kategori --}}
                    <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-slate-900">{{ $config['label'] }}</h3>
                                @if($config['wajib'])
                                    <span class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-700 text-[9px] font-extrabold uppercase border border-rose-200">
                                        Wajib
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $config['deskripsi'] }}</p>
                        </div>

                        <button type="button"
                                onclick="bukaModalUpload('{{ $key }}', '{{ addslashes($config['label']) }}')"
                                class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shrink-0 flex items-center gap-1">
                            <span>+ Unggah</span>
                        </button>
                    </div>

                    {{-- Daftar Berkas PDF di Kategori Ini --}}
                    <div class="mt-3 space-y-2">
                        @forelse($berkasKategori as $item)
                            <div class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800 truncate" title="{{ $item->judul_dokumen }}">
                                            {{ $item->judul_dokumen }}
                                        </p>
                                        <p class="text-[10px] text-slate-400 mt-0.5 flex items-center gap-2">
                                            <span>📄 {{ $item->jumlah_halaman }} Halaman</span>
                                            <span>•</span>
                                            <span>💾 {{ $item->ukuran_formatted }}</span>
                                            @if($item->tanggal_berkas)
                                                <span>•</span>
                                                <span>📅 {{ \Carbon\Carbon::parse($item->tanggal_berkas)->format('d/m/Y') }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a href="{{ $item->url_download }}" target="_blank"
                                       class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-emerald-700 hover:border-emerald-300" title="Buka / Unduh Berkas PDF">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.bosp.lampiran.hapus', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus lampiran PDF {{ addslashes($item->judul_dokumen) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50" title="Hapus Lampiran">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="py-4 text-center text-slate-400 text-xs italic">
                                Belum ada berkas PDF yang diunggah pada slot kategori ini.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                    <span>Jumlah Berkas: <strong class="text-slate-700">{{ $berkasKategori->count() }} PDF</strong></span>
                    <span>Total: <strong class="text-slate-700">{{ $berkasKategori->sum('jumlah_halaman') }} Halaman</strong></span>
                </div>
            </div>
        @endforeach
    </div>

</div>

{{-- =========================================================================
     MODAL UNGGAH BERKAS LAMPIRAN PDF
     ========================================================================= --}}
<dialog id="modal-upload-lampiran" class="modal rounded-3xl p-0 shadow-2xl backdrop:bg-slate-900/70 border border-slate-200 max-w-lg w-full">
    <div class="bg-white p-6 sm:p-8 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base font-black text-slate-900" id="modal-upload-judul">Unggah Lampiran PDF</h3>
                <p class="text-xs text-slate-500">Tahun Anggaran {{ $tahun }} ({{ strtoupper(str_replace('_', ' ', $tahap)) }})</p>
            </div>
            <button onclick="document.getElementById('modal-upload-lampiran').close()" class="p-1 text-slate-400 hover:text-slate-800">✕</button>
        </div>

        <form action="{{ route('admin.bosp.lampiran.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="tahun_anggaran" value="{{ $tahun }}">
            <input type="hidden" name="tahap" value="{{ $tahap }}">
            <input type="hidden" name="kategori_lampiran" id="form-kategori-lampiran" value="sk_tim">

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul / Keterangan Dokumen <span class="text-rose-500">*</span></label>
                <input type="text" name="judul_dokumen" id="form-judul-dokumen" placeholder="e.g. SK Kepala PKBM tentang Tim Manajemen BOSP 2026" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Surat / Berkas</label>
                    <input type="text" name="nomor_surat_berkas" placeholder="e.g. 421.9/SK-BOP/2026"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Berkas</label>
                    <input type="date" name="tanggal_berkas" value="{{ date('Y-m-d') }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Pilih Berkas PDF <span class="text-rose-500">* (Maks 25MB)</span></label>
                <input type="file" name="berkas_pdf" accept="application/pdf" required
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white hover:file:bg-slate-800">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-upload-lampiran').close()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
                    Unggah Berkas PDF
                </button>
            </div>
        </form>
    </div>
</dialog>

<script>
    function bukaModalUpload(kategoriKey, kategoriLabel) {
        document.getElementById('form-kategori-lampiran').value = kategoriKey;
        document.getElementById('modal-upload-judul').innerText = 'Unggah: ' + kategoriLabel;
        document.getElementById('form-judul-dokumen').value = kategoriLabel;
        document.getElementById('modal-upload-lampiran').showModal();
    }
</script>

@endsection

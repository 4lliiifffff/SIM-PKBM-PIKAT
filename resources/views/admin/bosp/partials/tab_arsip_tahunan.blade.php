{{-- TAB 7: ARSIP DOKUMEN SCAN BOSP TAHUNAN --}}
<div x-show="tab === 'arsip_tahunan'" class="space-y-6">
    {{-- Header & Aksi Arsip --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
        <div>
            <div class="flex items-center gap-2">
                <span class="p-2 rounded-xl bg-blue-50 text-blue-600 border border-blue-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" /></svg>
                </span>
                <div>
                    <h3 class="text-base font-bold text-ink-900">Arsip Dokumen Scan BOSP Tahunan — {{ $tahun }}</h3>
                    <p class="text-xs text-muted-500 mt-0.5">Repositori berkas scan fisik bermaterai, bertanda tangan Kepala Sekolah & Bendahara, serta cap basah instansi</p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            {{-- Tombol Unduh ZIP --}}
            @if($arsipTahunan->isNotEmpty())
                <a href="{{ route('admin.bosp.arsip.download_zip', $tahun) }}" class="px-3.5 py-2 bg-white border border-surface-border text-ink-900 text-xs font-bold rounded-xl hover:bg-surface-muted shadow-xs flex items-center gap-1.5 transition-all">
                    <svg class="w-4 h-4 text-muted-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Unduh Bundel ZIP ({{ $tahun }})</span>
                </a>
            @endif

            {{-- Tombol Unggah Scan --}}
            <button onclick="bukaModalUploadArsip('', '')" class="px-4 py-2 bg-ink-900 text-white text-xs font-bold rounded-xl hover:bg-ink-700 shadow-xs flex items-center gap-1.5 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>+ Unggah Dokumen Scan</span>
            </button>
        </div>
    </div>

    {{-- Indikator Kepatuhan & Kelengkapan Arsip --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        {{-- Status Card 1: Skor Kelengkapan --}}
        <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider">Status Kepatuhan Arsip</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $persenKelengkapanArsip === 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $persenKelengkapanArsip === 100 ? 'Lengkap 100%' : 'Belum Lengkap' }}
                </span>
            </div>
            <div class="mt-2">
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold font-mono text-ink-900">{{ $kategoriTerisiWajib }}</span>
                    <span class="text-xs text-muted-500 font-semibold">dari {{ $totalKategoriWajib }} Dokumen Wajib Terarsip</span>
                </div>
                {{-- Progress Bar --}}
                <div class="w-full bg-slate-100 h-2 rounded-full mt-2 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500 {{ $persenKelengkapanArsip === 100 ? 'bg-emerald-500' : 'bg-amber-500' }}" style="width: {{ $persenKelengkapanArsip }}%"></div>
                </div>
            </div>
        </div>

        {{-- Status Card 2: Total File & Ukuran Penyimpanan --}}
        <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider">Total Berkas & Kapasitas</span>
            <div class="mt-2">
                <div class="text-2xl font-bold font-mono text-ink-900">{{ $arsipTahunan->count() }} <span class="text-xs font-sans text-muted-500 font-medium">File Digital</span></div>
                @php
                    $totalBytes = $arsipTahunan->sum('ukuran_file');
                    $totalFormatted = $totalBytes >= 1048576 ? number_format($totalBytes / 1048576, 2) . ' MB' : number_format($totalBytes / 1024, 1) . ' KB';
                @endphp
                <span class="text-xs text-muted-500 block mt-1">Total ukuran arsip tahun {{ $tahun }}: <strong>{{ $totalFormatted }}</strong></span>
            </div>
        </div>

        {{-- Status Card 3: Integrasi Kesiapan Akreditasi --}}
        <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider">Kesiapan Audit / Akreditasi</span>
            <div class="mt-2">
                <div class="text-xs font-bold text-ink-900 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>Standar 6: Pembiayaan & Pengelolaan</span>
                </div>
                <span class="text-[11px] text-muted-500 block mt-1">Terhubung langsung ke instrumen audit Asesor BAN-PDM / Pengawas Dinas Pendidikan.</span>
            </div>
        </div>
    </div>

    {{-- Navigasi Pilihan Tahun Cepat --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        <span class="text-xs font-bold text-muted-500 mr-1 whitespace-nowrap">Pilih Tahun Anggaran:</span>
        @for($y = date('Y') + 1; $y >= 2024; $y--)
            <a href="{{ route('admin.bosp.index', ['tahun' => $y, 'tab' => 'arsip_tahunan']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors whitespace-nowrap {{ $tahun == $y ? 'bg-ink-900 text-white shadow-xs' : 'bg-white border border-surface-border text-muted-600 hover:bg-surface-muted hover:text-ink-900' }}">
                Tahun {{ $y }}
            </a>
        @endfor
    </div>

    {{-- Grid 9 Kategori Dokumen Scan Tahunan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($kategoriArsip as $kodeKat => $infoKat)
            @php
                $berkasItem = $arsipTahunan->where('kategori_dokumen', $kodeKat)->first();
            @endphp
            <div class="bg-white border {{ $berkasItem ? 'border-emerald-300 bg-emerald-50/10' : ($infoKat['wajib'] ? 'border-dashed border-amber-300 bg-amber-50/20' : 'border-dashed border-surface-border') }} rounded-xl p-4 shadow-xs flex flex-col justify-between transition-all hover:shadow-sm">
                <div>
                    {{-- Header Kategori --}}
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <span class="text-xs font-bold text-ink-900 leading-snug">{{ $infoKat['label'] }}</span>
                        <span class="text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full {{ $berkasItem ? 'bg-emerald-100 text-emerald-800' : ($infoKat['wajib'] ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600') }} whitespace-nowrap">
                            {{ $berkasItem ? 'Tersedia' : ($infoKat['wajib'] ? 'Wajib' : 'Opsional') }}
                        </span>
                    </div>

                    <p class="text-[11px] text-muted-500 leading-relaxed">{{ $infoKat['deskripsi'] }}</p>

                    {{-- Informasi Berkas Jika Sudah Diunggah --}}
                    @if($berkasItem)
                        <div class="mt-3 p-2.5 rounded-lg bg-surface-base border border-surface-border text-xs space-y-1">
                            <div class="font-bold text-ink-900 flex items-center gap-1.5" title="{{ $berkasItem->judul_dokumen }}">
                                <svg class="w-3.5 h-3.5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span class="truncate">{{ $berkasItem->judul_dokumen }}</span>
                            </div>
                            @if($berkasItem->nomor_dokumen)
                                <div class="text-[10px] text-muted-600 font-mono">No: {{ $berkasItem->nomor_dokumen }}</div>
                            @endif
                            <div class="text-[10px] text-muted-500 flex items-center justify-between pt-1 border-t border-surface-border">
                                <span>Ukuran: <strong>{{ $berkasItem->ukuran_formatted }}</strong></span>
                                <span>{{ $berkasItem->created_at->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Action Footer --}}
                <div class="pt-3 border-t border-surface-border mt-3 flex items-center justify-between">
                    @if($berkasItem)
                        <div class="flex items-center gap-2">
                            {{-- Tombol Preview In-Browser --}}
                            <button type="button" onclick="bukaPreviewScan('{{ asset('storage/' . $berkasItem->file_url) }}', '{{ addslashes($berkasItem->judul_dokumen) }}', '{{ $berkasItem->isPdf() ? 'pdf' : 'image' }}')"
                                    class="text-xs text-blue-600 font-bold hover:underline flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>Lihat Scan</span>
                            </button>
                            <a href="{{ asset('storage/' . $berkasItem->file_url) }}" download class="text-xs text-muted-600 hover:text-ink-900 font-medium">Unduh</a>
                        </div>

                        <form action="{{ route('admin.bosp.arsip.hapus', $berkasItem) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas scan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-status-danger font-bold hover:underline">Hapus</button>
                        </form>
                    @else
                        <button type="button" onclick="bukaModalUploadArsip('{{ $kodeKat }}', '{{ addslashes($infoKat['label']) }}')"
                                class="text-xs text-ink-900 font-bold hover:underline flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>+ Unggah Scan</span>
                        </button>
                        <span class="text-[10px] text-muted-400 italic">Belum diunggah</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- MODAL UNGGAH BERKAS SCAN ARSIP TAHUNAN --}}
    <dialog id="modal-upload-arsip" class="rounded-2xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/40 max-w-lg w-full">
        <div class="p-6">
            <div class="flex items-center justify-between pb-3 border-b border-surface-border mb-4">
                <h3 class="font-bold text-sm text-ink-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <span>Unggah Dokumen Scan BOSP Tahunan</span>
                </h3>
                <button type="button" onclick="document.getElementById('modal-upload-arsip').close()" class="text-muted-400 hover:text-ink-900 p-1 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.bosp.arsip.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <input type="hidden" name="tahun_anggaran" value="{{ $tahun }}">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Anggaran</label>
                        <input type="text" value="Tahun {{ $tahun }}" readonly class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-bold bg-slate-50 text-ink-900 font-mono">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tahapan / Periode *</label>
                        <select name="tahap" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-semibold">
                            <option value="tahunan">1 Tahun Penuh (Tahunan)</option>
                            <option value="tahap_1">Tahap I (Jan - Jun)</option>
                            <option value="tahap_2">Tahap II (Jul - Des)</option>
                            <option value="semua">Semua Periode</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Kategori Dokumen Scan *</label>
                    <select id="select-kategori-arsip" name="kategori_dokumen" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs font-bold">
                        @foreach($kategoriArsip as $kKey => $kVal)
                            <option value="{{ $kKey }}">{{ $kVal['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul / Keterangan Berkas Scan *</label>
                    <input type="text" id="input-judul-arsip" name="judul_dokumen" placeholder="Scan LPJ BOSP Lengkap Tahun 2026..." required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Nomor Surat / SK / Rekening</label>
                        <input type="text" name="nomor_dokumen" placeholder="421.9/088/PKBM/2026" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Dokumen / Pengesahan</label>
                        <input type="date" name="tanggal_dokumen" value="{{ date('Y-m-d') }}" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">File Berkas Scan (PDF / JPG / PNG / WebP, Maks. 25MB) *</label>
                    <div class="mt-1 border-2 border-dashed border-surface-border rounded-xl p-3 text-center bg-slate-50/50 hover:bg-slate-50 transition-colors">
                        <input type="file" name="berkas" accept=".pdf,image/*" required class="w-full text-xs text-muted-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-ink-900 file:text-white hover:file:bg-ink-700">
                        <p class="text-[10px] text-muted-400 mt-1.5">Pastikan dokumen terbaca dengan jelas (resolusi minimal 150-300 DPI) dan telah memuat tanda tangan/cap basah.</p>
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Catatan Tambahan (Opsional)</label>
                    <textarea name="keterangan" rows="2" placeholder="Catatan khusus terkait pengesahan dokumen ini..." class="mt-1 w-full border border-surface-border rounded-lg p-2 text-xs"></textarea>
                </div>

                <div class="flex gap-3 pt-3 border-t border-surface-border">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2.5 rounded-xl hover:bg-ink-700 shadow-xs">
                        Simpan ke Arsip Tahunan
                    </button>
                    <button type="button" onclick="document.getElementById('modal-upload-arsip').close()" class="px-4 py-2.5 border border-surface-border text-xs font-semibold text-muted-600 rounded-xl hover:bg-surface-muted">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL IN-BROWSER PREVIEW VIEWER (PDF & IMAGE) --}}
    <dialog id="modal-preview-scan" class="rounded-2xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/60 max-w-4xl w-full">
        <div class="p-4 flex flex-col h-[85vh]">
            <div class="flex items-center justify-between pb-3 border-b border-surface-border mb-2">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-ink-900" id="preview-scan-title">Pratinjau Dokumen Scan</span>
                </div>
                <div class="flex items-center gap-2">
                    <a id="preview-scan-download-btn" href="#" target="_blank" class="px-3 py-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold rounded-lg hover:bg-blue-100">
                        Buka di Tab Baru ↗
                    </a>
                    <button type="button" onclick="document.getElementById('modal-preview-scan').close()" class="text-muted-400 hover:text-ink-900 p-1 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <div class="flex-1 bg-slate-100 rounded-xl overflow-hidden flex items-center justify-center relative">
                <iframe id="preview-scan-iframe" class="w-full h-full border-0 hidden" src=""></iframe>
                <img id="preview-scan-img" class="max-w-full max-h-full object-contain hidden p-2" src="" alt="Scan Preview">
            </div>
        </div>
    </dialog>
</div>

<script>
    function bukaModalUploadArsip(kategori, judul) {
        if (kategori) {
            document.getElementById('select-kategori-arsip').value = kategori;
        }
        if (judul) {
            document.getElementById('input-judul-arsip').value = judul;
        }
        document.getElementById('modal-upload-arsip').showModal();
    }

    function bukaPreviewScan(url, judul, tipe) {
        document.getElementById('preview-scan-title').innerText = judul;
        document.getElementById('preview-scan-download-btn').href = url;

        const iframe = document.getElementById('preview-scan-iframe');
        const img = document.getElementById('preview-scan-img');

        if (tipe === 'pdf') {
            iframe.src = url;
            iframe.classList.remove('hidden');
            img.classList.add('hidden');
        } else {
            img.src = url;
            img.classList.remove('hidden');
            iframe.classList.add('hidden');
        }

        document.getElementById('modal-preview-scan').showModal();
    }
</script>

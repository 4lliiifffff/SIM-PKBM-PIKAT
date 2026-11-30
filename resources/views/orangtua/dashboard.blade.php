@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Orang Tua')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard Orang Tua</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Sambutan Orang Tua / Wali --}}
    <div class="kartu-shell mb-8">
        <div class="kartu bg-white border border-surface-border p-6 sm:p-8 rounded-3xl shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-sky-50 text-sky-800 text-[11px] font-bold rounded-full mb-3 border border-sky-200">
                    <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                    Portal Pemantauan Orang Tua dan Wali Murid
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-ink-900 mb-2">
                    Selamat Datang, {{ Auth::user()->nama }}!
                </h2>
                <p class="text-muted-600 text-xs sm:text-sm leading-relaxed max-w-2xl font-medium">
                    Pantau kemajuan belajar putra/putri Anda, capaian lembar e-Rapor, kelengkapan berkas kesiswaan, serta kemudahan pembayaran administrasi sekolah secara terpadu.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto shrink-0">
                <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.index') }}" varian="secondary" ukuran="md" ikon="cash" kelas="w-full sm:w-auto justify-center">
                    Tagihan & SPP
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('orangtua.pendaftaran') }}" varian="primary" ukuran="md" ikon="plus" kelas="w-full sm:w-auto justify-center">
                    Daftar Murid Baru
                </x-komponen.ui.tombol>
            </div>
        </div>
    </div>

    {{-- Grid Statistik Bento 4 Kolom --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        {{-- Anak Terdaftar --}}
        <div class="bg-white border border-surface-border p-5 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted-500 uppercase tracking-wider">Putra / Putri</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-ink-900 mt-1">{{ $anakList->count() }}</h3>
                <p class="text-[11px] text-muted-400 mt-1 font-medium">Murid terdaftar aktif</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="users" kelas="w-6 h-6" />
            </div>
        </div>

        {{-- Tagihan Belum Lunas --}}
        <div class="bg-white border border-surface-border p-5 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted-500 uppercase tracking-wider">Tanggungan SPP</p>
                <h3 class="text-lg sm:text-xl font-bold {{ $totalBelumDibayar > 0 ? 'text-amber-700' : 'text-emerald-700' }} mt-1">
                    Rp {{ number_format($totalBelumDibayar, 0, ',', '.') }}
                </h3>
                <p class="text-[11px] {{ $totalBelumDibayar > 0 ? 'text-amber-600' : 'text-emerald-600' }} mt-1 font-medium">
                    {{ $totalBelumDibayar > 0 ? 'Perlu diselesaikan' : 'Seluruh tagihan lunas' }}
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl {{ $totalBelumDibayar > 0 ? 'bg-amber-50 text-amber-600' : 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="cash" kelas="w-6 h-6" />
            </div>
        </div>

        {{-- Menunggu Verifikasi Pembayaran --}}
        <div class="bg-white border border-surface-border p-5 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted-500 uppercase tracking-wider">Verifikasi Bayar</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-ink-900 mt-1">{{ $totalMenungguKonfirmasi }}</h3>
                <p class="text-[11px] text-muted-400 mt-1 font-medium">Bukti transfer diproses TU</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="clock" kelas="w-6 h-6" />
            </div>
        </div>

        {{-- Dokumen Persyaratan --}}
        <div class="bg-white border border-surface-border p-5 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted-500 uppercase tracking-wider">Dokumen Murid</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-ink-900 mt-1">{{ $totalDokumen }}</h3>
                <p class="text-[11px] text-muted-400 mt-1 font-medium">Berkas Buku Induk diunggah</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="document" kelas="w-6 h-6" />
            </div>
        </div>
    </div>

    {{-- Konten Utama 2 Kolom: Kartu Anak & Tagihan Terkini --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Kolom Kiri (2 Kolom di Desktop): Daftar Putra/Putri Aktif --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-ink-900 text-base sm:text-lg">Putra/Putri Anda yang Aktif Bersekolah</h3>
                    <p class="text-xs text-muted-500 mt-0.5">Pantau status belajar, rombel kelas, dan capaian e-Rapor</p>
                </div>
            </div>

            <div class="space-y-4">
                @forelse($anakList as $anak)
                    <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs hover:border-slate-300 transition-all duration-300" x-data="{ modalUpload: false }">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-surface-border">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-800 font-bold text-base flex items-center justify-center shrink-0 border border-sky-100">
                                    {{ strtoupper(substr($anak->nama_lengkap, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-ink-900 text-base">{{ $anak->nama_lengkap }}</h4>
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-sky-100 text-sky-800">
                                            {{ $anak->program_pendidikan }}
                                        </span>
                                        <span class="text-xs text-muted-500 font-medium">
                                            Kelas {{ $anak->tingkat_kelas }} ({{ $anak->rombel->nama_rombel ?? 'Belum Diatur Rombel' }})
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ ($anak->status_murid == 'aktif') ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ ($anak->status_murid == 'aktif') ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ ucfirst($anak->status_murid) }}
                                </span>
                            </div>
                        </div>

                        {{-- Metadata Murid --}}
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 py-4 text-xs">
                            <div class="p-2.5 bg-surface-base rounded-xl border border-surface-border">
                                <span class="text-[10px] text-muted-400 font-bold uppercase tracking-wider block">Nomor Register</span>
                                <span class="font-mono font-bold text-ink-900 mt-0.5 block">{{ $anak->nomor_register ?: '-' }}</span>
                            </div>
                            <div class="p-2.5 bg-surface-base rounded-xl border border-surface-border">
                                <span class="text-[10px] text-muted-400 font-bold uppercase tracking-wider block">NISN / NIK</span>
                                <span class="font-mono font-bold text-ink-900 mt-0.5 block">{{ $anak->nisn ?: '-' }}</span>
                            </div>
                            <div class="p-2.5 bg-surface-base rounded-xl border border-surface-border col-span-2 sm:col-span-1">
                                <span class="text-[10px] text-muted-400 font-bold uppercase tracking-wider block">Dokumen Berkas</span>
                                <span class="font-bold text-ink-900 mt-0.5 block">{{ $anak->dokumen->count() }} Berkas Terunggah</span>
                            </div>
                        </div>

                        {{-- Indikator Kelengkapan Dokumen Wajib & Status e-Rapor (REC-08) --}}
                        @php
                            $jenisTerunggah = $anak->dokumen->pluck('jenis_dokumen')->toArray();
                            $dokWajib = [
                                'kk' => 'Kartu Keluarga (KK)',
                                'akta' => 'Akta Kelahiran',
                                'pasfoto' => 'Pasfoto Resmi',
                                'ijazah_terakhir' => 'Ijazah / SKL',
                            ];
                            $raporAnakTerbaru = $anak->rapor->sortByDesc('created_at')->first();
                        @endphp
                        <div class="mb-4 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Kelengkapan Dokumen Pokok</span>
                                @if($raporAnakTerbaru)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ ($raporAnakTerbaru->status_pengesahan_kepsek === 'disahkan') ? 'bg-emerald-100 text-emerald-800' : 'bg-indigo-100 text-indigo-800' }}">
                                        e-Rapor: {{ ($raporAnakTerbaru->status_pengesahan_kepsek === 'disahkan') ? 'Disahkan Kepsek' : ($raporAnakTerbaru->is_terbit ? 'Terbit Semester' : 'Proses Penilaian') }}
                                    </span>
                                @endif
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                @foreach($dokWajib as $kodeDok => $labelDok)
                                    @php $sudahAda = in_array($kodeDok, $jenisTerunggah, true); @endphp
                                    <div class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border text-[11px] font-semibold {{ $sudahAda ? 'bg-emerald-50/70 border-emerald-200 text-emerald-900' : 'bg-amber-50/70 border-amber-200 text-amber-900' }}">
                                        <span class="w-2 h-2 rounded-full shrink-0 {{ $sudahAda ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        <span class="truncate">{{ $labelDok }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Aksi Cepat Kartu --}}
                        <div class="pt-4 border-t border-surface-border flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <x-komponen.ui.tombol tipe="button" @click="modalUpload = true" varian="secondary" ukuran="sm" ikon="upload" label="Kelola Berkas" />
                            </div>
                            <div class="flex items-center gap-2">
                                <x-komponen.ui.tombol tautan="{{ route('orangtua.kehadiran', ['anak_id' => $anak->id]) }}" varian="secondary" ukuran="sm" ikon="calendar" label="Presensi" />
                                <x-komponen.ui.tombol tautan="{{ route('orangtua.perkembangan', ['anak_id' => $anak->id]) }}" varian="primary" ukuran="sm" ikon="chart" label="e-Rapor" />
                            </div>
                        </div>

                        {{-- Modal Bottom Sheet Kelola Berkas --}}
                        <div x-show="modalUpload" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true">
                            <div class="fixed inset-0 bg-black/60 transition-opacity" @click="modalUpload = false"></div>
                            
                            <div class="relative bg-white w-full max-w-xl rounded-t-3xl sm:rounded-3xl shadow-xl overflow-hidden z-10 flex flex-col max-h-[90vh]">
                                <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto mt-3 mb-1 sm:hidden"></div>
                                <div class="p-5 border-b border-surface-border flex items-center justify-between">
                                    <div>
                                        <h4 class="font-bold text-ink-900 text-base">Kelola Berkas: {{ $anak->nama_lengkap }}</h4>
                                        <p class="text-xs text-muted-500 mt-0.5">Unggah dan kelola berkas kesiswaan resmi</p>
                                    </div>
                                    <button type="button" @click="modalUpload = false" class="p-2 text-muted-400 hover:text-ink-900 rounded-xl hover:bg-surface-subtle transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center">
                                        <x-komponen.ikon nama="x" kelas="w-5 h-5" />
                                    </button>
                                </div>

                                <div class="p-5 overflow-y-auto overflow-x-hidden scrollbar-hidden space-y-5">
                                    {{-- Daftar Berkas Aktif --}}
                                    <div>
                                        <h5 class="text-xs font-bold text-ink-900 uppercase tracking-wider mb-3">Daftar Dokumen Tersimpan ({{ $anak->dokumen->count() }})</h5>
                                        @if($anak->dokumen->count() > 0)
                                            <div class="space-y-2">
                                                @foreach($anak->dokumen as $dok)
                                                    <div class="flex items-center justify-between p-3 bg-surface-base border border-surface-border rounded-xl text-xs gap-3">
                                                        <div class="min-w-0">
                                                            <span class="font-bold text-ink-900 block text-[10px] uppercase tracking-wider">
                                                                {{ $dok->label_jenis_dokumen }}
                                                            </span>
                                                            <a href="{{ $dok->urlBuka() }}" target="_blank" class="text-slate-800 hover:underline truncate block mt-0.5 font-semibold">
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
                                            <div class="p-4 rounded-xl bg-surface-subtle border border-surface-border text-center text-xs text-muted-500">
                                                Belum ada berkas pendukung yang diunggah untuk murid ini.
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Form Unggah Berkas Baru --}}
                                    <form action="{{ route('orangtua.dokumen.unggah', $anak->id) }}" method="POST" enctype="multipart/form-data" class="p-4 bg-surface-base rounded-2xl border border-surface-border space-y-4">
                                        @csrf
                                        <div>
                                            <x-komponen.ui.dropdown-searchable
                                                name="jenis_dokumen"
                                                label="Pilih Jenis Dokumen"
                                                placeholder="Cari dan pilih jenis dokumen..."
                                                :required="true"
                                                :options="[
                                                    'kk' => 'Kartu Keluarga (KK)',
                                                    'akta' => 'Akta Kelahiran',
                                                    'ktp_murid' => 'KTP / KIA Murid',
                                                    'ktp_ayah' => 'KTP Ayah Kandung',
                                                    'ktp_ibu' => 'KTP Ibu Kandung',
                                                    'ktp_wali' => 'KTP Wali Murid',
                                                    'pasfoto' => 'Pasfoto Resmi (3x4 / 4x6)',
                                                    'ijazah_terakhir' => 'Ijazah Terakhir / SKL',
                                                    'rapor_sebelumnya' => 'Rapor / Transkrip Nilai Terakhir',
                                                    'surat_mutasi' => 'Surat Keterangan Pindah / Mutasi',
                                                    'surat_psikolog' => 'Surat Keterangan / Asesmen Psikolog (ABK)',
                                                    'keterangan_medis' => 'Surat Keterangan Riwayat Medis',
                                                    'kartu_bantuan' => 'Kartu Bantuan (KIP / PKH / KKS / SKTM)',
                                                    'lainnya' => 'Dokumen Pendukung Lainnya',
                                                ]"
                                            />
                                        </div>

                                        <div>
                                            @include('komponen.ui.drag-drop-upload', [
                                                'name' => 'berkas',
                                                'label' => 'Unggah File (PDF, JPG, PNG maks 5MB)',
                                                'accept' => 'image/*,application/pdf',
                                                'height' => 'h-24'
                                            ])
                                        </div>

                                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="upload" label="Simpan Berkas" class="w-full justify-center" />
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-3xl border border-surface-border p-12 text-center text-muted-500 shadow-xs">
                        <div class="w-14 h-14 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center mx-auto mb-3">
                            <x-komponen.ikon nama="users" kelas="w-7 h-7" />
                        </div>
                        <h4 class="font-bold text-ink-900 text-base mb-1">Belum Ada Data Anak Terdaftar</h4>
                        <p class="text-xs text-muted-500 max-w-md mx-auto mb-5">
                            Akun Anda belum memiliki data murid aktif yang terhubung. Silakan lakukan pendaftaran baru untuk putra/putri Anda.
                        </p>
                        <x-komponen.ui.tombol tautan="{{ route('orangtua.pendaftaran') }}" varian="primary" ukuran="sm" ikon="plus" label="Daftarkan Anak Sekarang" />
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom Kanan (1 Kolom): Tagihan & Administrasi Aktif --}}
        <div class="space-y-6">
            <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden flex flex-col">
                <div class="p-5 border-b border-surface-border flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-ink-900 text-sm sm:text-base">Tagihan & SPP Aktif</h3>
                        <p class="text-xs text-muted-500 mt-0.5">Kewajiban administrasi semester ini</p>
                    </div>
                    <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.index') }}" varian="secondary" ukuran="xs" ikon="arrow-right">
                        Semua
                    </x-komponen.ui.tombol>
                </div>

                <div class="divide-y divide-surface-border overflow-y-auto max-h-[380px]">
                    @forelse($tagihanAktifList as $tagihan)
                        <div class="p-4 hover:bg-surface-subtle transition-colors flex flex-col gap-2">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h4 class="font-bold text-xs text-ink-900 truncate">{{ $tagihan->judul_tagihan }}</h4>
                                    <p class="text-[11px] text-muted-500 mt-0.5">
                                        {{ $tagihan->murid->nama_lengkap ?? 'Murid' }}
                                    </p>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $tagihan->status == 'menunggu_konfirmasi' ? 'bg-amber-100 text-amber-800' : ($tagihan->status == 'dicicil' ? 'bg-sky-100 text-sky-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ str_replace('_', ' ', $tagihan->status) }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-xs pt-1">
                                <div>
                                    <span class="text-[10px] text-muted-400 block">Sisa Pembayaran:</span>
                                    <span class="font-mono font-bold text-ink-900">Rp {{ number_format($tagihan->sisa_tagihan, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('orangtua.tagihan.index', ['anak_id' => $tagihan->murid_id]) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-navy-800 hover:underline">
                                    Bayar Sekarang
                                    <x-komponen.ikon nama="arrow-right" kelas="w-3 h-3" />
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-muted-400">
                            <x-komponen.ikon nama="check-circle" kelas="w-8 h-8 mx-auto mb-2 text-emerald-500 opacity-80" />
                            <p class="text-xs font-semibold text-ink-900">Tidak Ada Tagihan Tertunggak</p>
                            <p class="text-[11px] text-muted-400 mt-0.5">Semua kewajiban administrasi keluarga telah terselesaikan.</p>
                        </div>
                    @endforelse
                </div>

                @if($totalBelumDibayar > 0)
                    <div class="p-4 bg-surface-base border-t border-surface-border">
                        <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.index') }}" varian="primary" ukuran="sm" ikon="cash" label="Buka Halaman Pembayaran SPP" class="w-full justify-center" />
                    </div>
                @endif
            </div>

            {{-- Kartu Bantuan Layanan Informasi --}}
            <div class="p-5 rounded-3xl bg-surface-base border border-surface-border">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-navy-100 text-navy-800 flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="chat" kelas="w-5 h-5" />
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-ink-900">Butuh Konsultasi Tata Usaha?</h4>
                        <p class="text-[11px] text-muted-600 mt-1 leading-relaxed">
                            Hubungi layanan Tata Usaha PKBM Pintar Berbakat untuk konsultasi berkas Dapodik atau kendala teknis administrasi.
                        </p>
                        <a href="https://wa.me/{{ setting('wa_admin_phone', '6281234567890') }}?text={{ urlencode('Halo Admin PKBM Pintar Berbakat, saya orang tua murid ingin berkonsultasi.') }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:underline mt-2">
                            <x-komponen.ikon nama="whatsapp" kelas="w-3.5 h-3.5" />
                            WhatsApp Layanan Orang Tua
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

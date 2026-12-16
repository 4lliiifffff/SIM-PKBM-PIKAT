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
                    <span>Portal Pemantauan Orang Tua dan Wali Murid</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-ink-900 mb-2">
                    Selamat Datang, {{ Auth::user()->nama }}!
                </h2>
                <p class="text-muted-600 text-xs sm:text-sm leading-relaxed max-w-2xl font-medium">
                    Pantau kemajuan belajar putra/putri Anda, capaian lembar e-Rapor, Kartu Pelajar Digital, kelengkapan berkas kesiswaan, serta kemudahan pembayaran administrasi sekolah secara terpadu.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2.5 w-full md:w-auto shrink-0">
                <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.index') }}" varian="secondary" ukuran="md" ikon="cash" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Tagihan &amp; SPP
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('orangtua.pendaftaran') }}" varian="primary" ukuran="md" ikon="plus" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Daftar Murid Baru
                </x-komponen.ui.tombol>
            </div>
        </div>
    </div>

    {{-- Banner Peringatan Jika Ada Putra/Putri yang Ditangguhkan Akibat Tunggakan 1 Semester --}}
    @if(isset($daftarAnakDitangguhkan) && $daftarAnakDitangguhkan->isNotEmpty())
        <div class="mb-6 p-5 rounded-2xl bg-rose-600 text-white shadow-sm border border-rose-700 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="lock" kelas="w-5 h-5 text-white" />
                    </div>
                    <div>
                        <div class="font-black text-sm">
                            Pemberitahuan Penting: {{ $daftarAnakDitangguhkan->count() }} Akun Murid Ditangguhkan Sementara
                        </div>
                        <p class="text-xs text-rose-100 mt-0.5 leading-relaxed">
                            Akun belajar ananda berikut ditangguhkan sementara karena belum terdapat pembayaran selama 1 semester penuh. Akun akan kembali aktif otomatis segera setelah pembayaran diverifikasi oleh Tata Usaha.
                        </p>
                    </div>
                </div>
                <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.index', ['anak_id' => $daftarAnakDitangguhkan->first()->id]) }}" varian="secondary" ukuran="sm" ikon="cash" kelas="w-full sm:w-auto justify-center min-h-[44px] shrink-0">
                    Selesaikan Tagihan
                </x-komponen.ui.tombol>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2 border-t border-white/20">
                @foreach($daftarAnakDitangguhkan as $anakTangguh)
                    <div class="px-3.5 py-2.5 rounded-xl bg-white/10 border border-white/15 flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <div class="font-bold truncate">{{ $anakTangguh->nama_lengkap }}</div>
                            <div class="text-[11px] text-rose-100 truncate">{{ $anakTangguh->alasan_penangguhan ?: 'Tunggakan tagihan 1 semester' }}</div>
                        </div>
                        <a href="{{ route('orangtua.tagihan.index', ['anak_id' => $anakTangguh->id]) }}" class="px-2.5 py-1.5 rounded-lg bg-white text-rose-700 font-bold text-[11px] hover:bg-rose-50 shrink-0">
                            Bayar
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Banner Peringatan Jika Ada Bukti Pembayaran Ditolak --}}
    @if(($totalTagihanDitolak ?? 0) > 0)
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-2.5">
                <x-komponen.ikon nama="alert" kelas="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                <div>
                    <div class="font-bold">Perlu Perhatian: {{ $totalTagihanDitolak }} Bukti Pembayaran Ditolak Tata Usaha</div>
                    <p class="text-rose-800 mt-0.5">Silakan periksa catatan penolakan pada halaman Tagihan &amp; Pembayaran lalu unggah ulang bukti transfer yang sesuai.</p>
                </div>
            </div>
            <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.index', ['status' => 'ditolak']) }}" varian="danger" ukuran="xs" kelas="w-full sm:w-auto justify-center min-h-[40px] shrink-0">
                Periksa Bukti Ditolak
            </x-komponen.ui.tombol>
        </div>
    @endif

    {{-- Grid Statistik Bento 4 Kolom (Standar Komponen Terpusat) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5 mb-8">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Putra / Putri',
            'nilai'   => number_format($anakList->count(), 0, ',', '.'),
            'subteks' => 'Murid terdaftar di perwalian Anda',
            'warna'   => 'sky',
            'icon'    => 'users',
        ])

        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Tanggungan SPP',
            'nilai'   => 'Rp ' . number_format($totalBelumDibayar, 0, ',', '.'),
            'subteks' => $totalBelumDibayar > 0 ? 'Sisa kewajiban aktif' : 'Seluruh tagihan lunas',
            'warna'   => $totalBelumDibayar > 0 ? 'amber' : 'emerald',
            'icon'    => 'cash',
            'url'     => route('orangtua.tagihan.index'),
        ])

        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Verifikasi Bayar',
            'nilai'   => number_format($totalMenungguKonfirmasi, 0, ',', '.'),
            'subteks' => 'Bukti transfer diproses TU',
            'warna'   => 'indigo',
            'icon'    => 'clock',
            'url'     => route('orangtua.tagihan.index', ['status' => 'menunggu_konfirmasi']),
        ])

        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Dokumen Murid',
            'nilai'   => number_format($totalDokumen, 0, ',', '.'),
            'subteks' => 'Berkas Buku Induk tersimpan',
            'warna'   => 'emerald',
            'icon'    => 'document',
        ])
    </div>

    {{-- Konten Utama 2 Kolom: Kartu Anak & Tagihan Terkini --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Kolom Kiri (2 Kolom di Desktop): Daftar Putra/Putri Aktif --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-ink-900 text-base sm:text-lg">Putra/Putri Anda yang Aktif Bersekolah</h3>
                    <p class="text-xs text-muted-500 mt-0.5">Pantau status belajar, rombel kelas, kelengkapan dokumen, dan capaian e-Rapor</p>
                </div>
            </div>

            <div class="space-y-4">
                @forelse($anakList as $anak)
                    @php
                        $statusDokWajib = $anak->statusKelengkapanDokumenWajib();
                        $raporAnakTerbaru = $anak->rapor->sortByDesc('id')->first();
                        $rombelAnak = $anak->rombelAktif();
                    @endphp
                    <div class="bg-white rounded-3xl border border-surface-border p-5 sm:p-6 shadow-xs hover:border-slate-300 transition-all duration-300" x-data="{ modalUpload: false }">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-surface-border">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-800 font-bold text-base flex items-center justify-center shrink-0 border border-sky-100 overflow-hidden">
                                    @if(!empty($anak->pasfoto_url))
                                        <img src="{{ asset('storage/' . ltrim((string) $anak->pasfoto_url, '/')) }}" alt="Pasfoto {{ $anak->nama_lengkap }}" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr($anak->nama_lengkap, 0, 1)) }}
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-ink-900 text-base truncate">{{ $anak->nama_lengkap }}</h4>
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-sky-100 text-sky-800">
                                            {{ $anak->program_pendidikan }}
                                        </span>
                                        <span class="text-xs text-muted-500 font-medium">
                                            Kelas {{ $anak->tingkat_kelas }} ({{ $rombelAnak?->nama_rombel ?? 'Belum Diatur Rombel' }})
                                        </span>
                                    </div>
                                    @if($rombelAnak?->waliTutor)
                                        <p class="text-[11px] text-muted-500 mt-0.5">
                                            Wali Kelas: <strong class="text-ink-900">{{ $rombelAnak->waliTutor->nama }}</strong>
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ ($anak->status_murid == 'aktif') ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ ($anak->status_murid == 'aktif') ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ ucfirst($anak->status_murid) }}
                                </span>
                                @if($anak->sedangDitangguhkanTagihan())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                        <x-komponen.ikon nama="lock" kelas="w-3 h-3" />
                                        <span>Akun Ditangguhkan</span>
                                    </span>
                                @elseif($anak->sedangDispensasiTagihan())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        <x-komponen.ikon nama="clock" kelas="w-3 h-3" />
                                        <span>Dispensasi s.d. {{ $anak->dispensasi_hingga?->format('d/m/Y') }}</span>
                                    </span>
                                @endif
                                @if($anak->is_dikunci)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                                        <x-komponen.ikon nama="lock" kelas="w-3 h-3" />
                                        <span>Berkas Terkunci</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Metadata Murid --}}
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 py-4 text-xs">
                            <div class="p-2.5 bg-surface-base rounded-xl border border-surface-border">
                                <span class="text-[10px] text-muted-400 font-bold uppercase tracking-wider block">Nomor Register</span>
                                <span class="font-mono font-bold text-ink-900 mt-0.5 block">{{ $anak->nomor_register ?: '-' }}</span>
                            </div>
                            <div class="p-2.5 bg-surface-base rounded-xl border border-surface-border">
                                <span class="text-[10px] text-muted-400 font-bold uppercase tracking-wider block">NISN / NIS</span>
                                <span class="font-mono font-bold text-ink-900 mt-0.5 block">{{ $anak->nisn ?: '-' }} / {{ $anak->nomor_induk ?: '-' }}</span>
                            </div>
                            <div class="p-2.5 bg-surface-base rounded-xl border border-surface-border col-span-2 sm:col-span-1">
                                <span class="text-[10px] text-muted-400 font-bold uppercase tracking-wider block">Dokumen Berkas</span>
                                <span class="font-bold text-ink-900 mt-0.5 block">{{ $anak->dokumen->count() }} Berkas Terunggah</span>
                            </div>
                        </div>

                        {{-- Indikator Kelengkapan Dokumen Wajib SSOT & Status e-Rapor --}}
                        <div class="mb-4 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Kelengkapan Dokumen Pokok</span>
                                @if($raporAnakTerbaru)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $raporAnakTerbaru->badge_class_pengesahan }}">
                                        e-Rapor: {{ $raporAnakTerbaru->label_pengesahan_kepsek }}
                                    </span>
                                @endif
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                @foreach($statusDokWajib as $dokInfo)
                                    <div class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border text-[11px] font-semibold {{ $dokInfo['lengkap'] ? 'bg-emerald-50/70 border-emerald-200 text-emerald-900' : 'bg-amber-50/70 border-amber-200 text-amber-900' }}">
                                        <span class="w-2 h-2 rounded-full shrink-0 {{ $dokInfo['lengkap'] ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        <span class="truncate">{{ $dokInfo['label'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Aksi Cepat Kartu (Mobile-First 100% Responsif) --}}
                        <div class="pt-4 border-t border-surface-border flex flex-col sm:flex-row sm:flex-wrap sm:items-center justify-between gap-2.5">
                            <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                                <x-komponen.ui.tombol tipe="button" @click="modalUpload = true" varian="secondary" ukuran="sm" ikon="upload" label="Kelola Berkas" kelas="w-full sm:w-auto justify-center min-h-[44px]" />
                                <x-komponen.ui.tombol tautan="{{ route('orangtua.kartu', ['anak_id' => $anak->id]) }}" varian="secondary" ukuran="sm" ikon="card" label="Kartu Pelajar" kelas="w-full sm:w-auto justify-center min-h-[44px]" />
                            </div>
                            <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                                <x-komponen.ui.tombol tautan="{{ route('orangtua.kehadiran', ['anak_id' => $anak->id]) }}" varian="secondary" ukuran="sm" ikon="calendar" label="Presensi" kelas="w-full sm:w-auto justify-center min-h-[44px]" />
                                <x-komponen.ui.tombol tautan="{{ route('orangtua.perkembangan', ['anak_id' => $anak->id]) }}" varian="primary" ukuran="sm" ikon="chart" label="e-Rapor" kelas="w-full sm:w-auto justify-center min-h-[44px]" />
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
                                        <p class="text-xs text-muted-500 mt-0.5">Unggah dan pantau berkas kesiswaan resmi</p>
                                    </div>
                                    <button type="button" @click="modalUpload = false" class="p-2 text-muted-400 hover:text-ink-900 rounded-xl hover:bg-surface-subtle transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center">
                                        <x-komponen.ikon nama="x" kelas="w-5 h-5" />
                                    </button>
                                </div>

                                <div class="p-5 overflow-y-auto overflow-x-hidden scrollbar-hidden space-y-5">
                                    @if($anak->is_dikunci)
                                        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 flex items-start gap-2.5">
                                            <x-komponen.ikon nama="lock" kelas="w-4 h-4 text-emerald-700 shrink-0 mt-0.5" />
                                            <div>
                                                <div class="font-bold">Berkas Kesiswaan Terkunci Permanen</div>
                                                <p class="text-emerald-800 mt-0.5">Dokumen ananda telah disahkan oleh Bagian Tata Usaha. Pengunggahan dan penghapusan dinonaktifkan demi integritas Buku Induk.</p>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Daftar Berkas Aktif --}}
                                    <div>
                                        <h5 class="text-xs font-bold text-ink-900 uppercase tracking-wider mb-3">Daftar Dokumen Tersimpan ({{ $anak->dokumen->count() }})</h5>
                                        @if($anak->dokumen->count() > 0)
                                            <div class="space-y-2">
                                                @foreach($anak->dokumen as $dok)
                                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-3 bg-surface-base border border-surface-border rounded-xl text-xs gap-2.5">
                                                        <div class="min-w-0">
                                                            <span class="font-bold text-ink-900 block text-[10px] uppercase tracking-wider">
                                                                {{ $dok->label_jenis_dokumen }}
                                                            </span>
                                                            <a href="{{ $dok->urlBuka() }}" target="_blank" class="text-slate-800 hover:underline truncate block mt-0.5 font-semibold">
                                                                {{ $dok->nama_berkas }}
                                                            </a>
                                                        </div>
                                                        <div class="flex items-center gap-1.5 shrink-0">
                                                            <x-komponen.ui.tombol tautan="{{ $dok->urlBuka() }}" target="_blank" varian="action-view" ukuran="xs" ikon="eye" label="Buka" />
                                                            <x-komponen.ui.tombol tautan="{{ $dok->urlUnduh() }}" varian="action-download" ukuran="xs" ikon="download" label="Unduh" />
                                                            @if(!$anak->is_dikunci)
                                                                <form action="{{ route('orangtua.dokumen.hapus', $dok->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="p-4 rounded-xl bg-surface-subtle border border-surface-border text-center text-xs text-muted-500">
                                                Belum ada berkas pendukung yang diunggah untuk murid ini.
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Form Unggah Berkas Baru (Hanya tampil bila tidak dikunci) --}}
                                    @if(!$anak->is_dikunci)
                                        <form action="{{ route('orangtua.dokumen.unggah', $anak->id) }}" method="POST" enctype="multipart/form-data" class="p-4 bg-surface-base rounded-2xl border border-surface-border space-y-4">
                                            @csrf
                                            <div>
                                                <x-komponen.ui.dropdown-searchable
                                                    name="jenis_dokumen"
                                                    id="ortu_jenis_dokumen_{{ $anak->id }}"
                                                    label="Pilih Jenis Dokumen"
                                                    placeholder="Cari dan pilih jenis dokumen..."
                                                    :required="true"
                                                    :opsi="$opsiJenisDokumen"
                                                />
                                            </div>

                                            <div>
                                                @include('komponen.ui.drag-drop-upload', [
                                                    'name' => 'berkas',
                                                    'id' => 'ortu_berkas_anak_' . $anak->id,
                                                    'label' => 'Unggah File (PDF, JPG, PNG, WebP maks 5MB)',
                                                    'accept' => 'image/*,application/pdf,.docx',
                                                    'required' => true,
                                                    'height' => 'h-24'
                                                ])
                                            </div>

                                            <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="upload" label="Simpan Berkas" kelas="w-full justify-center min-h-[44px]" />
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-3xl border border-surface-border p-10 sm:p-12 text-center text-muted-500 shadow-xs">
                        <div class="w-14 h-14 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center mx-auto mb-3">
                            <x-komponen.ikon nama="users" kelas="w-7 h-7" />
                        </div>
                        <h4 class="font-bold text-ink-900 text-base mb-1">Belum Ada Data Anak Terdaftar</h4>
                        <p class="text-xs text-muted-500 max-w-md mx-auto mb-5">
                            Akun Anda belum memiliki data murid aktif yang terhubung. Silakan lakukan pendaftaran baru untuk putra/putri Anda atau hubungi Tata Usaha untuk penautan akun wali.
                        </p>
                        <x-komponen.ui.tombol tautan="{{ route('orangtua.pendaftaran') }}" varian="primary" ukuran="md" ikon="plus" label="Daftarkan Anak Sekarang" kelas="w-full sm:w-auto justify-center min-h-[44px]" />
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom Kanan (1 Kolom): Tagihan & Administrasi Aktif --}}
        <div class="space-y-6">
            <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden flex flex-col">
                <div class="p-5 border-b border-surface-border flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-ink-900 text-sm sm:text-base">Tagihan &amp; SPP Aktif</h3>
                        <p class="text-xs text-muted-500 mt-0.5">Kewajiban administrasi berjalan</p>
                    </div>
                    <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.index') }}" varian="secondary" ukuran="xs" ikon="arrow-right" posisiIkon="kanan">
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
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider shrink-0 {{ $tagihan->status == 'menunggu_konfirmasi' ? 'bg-amber-100 text-amber-800' : ($tagihan->status == 'dicicil' ? 'bg-sky-100 text-sky-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ $tagihan->label_status }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-xs pt-1">
                                <div>
                                    <span class="text-[10px] text-muted-400 block">Sisa Pembayaran:</span>
                                    <span class="font-mono font-bold text-ink-900">Rp {{ number_format($tagihan->sisa_efektif, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('orangtua.tagihan.index', ['anak_id' => $tagihan->murid_id]) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-navy-800 hover:underline min-h-[36px]">
                                    <span>Bayar Sekarang</span>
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
                        <x-komponen.ui.tombol tautan="{{ route('orangtua.tagihan.index') }}" varian="primary" ukuran="md" ikon="cash" label="Buka Halaman Pembayaran SPP" kelas="w-full justify-center min-h-[44px]" />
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
                        <a href="https://wa.me/{{ setting('wa_admin_phone', '6281234567890') }}?text={{ urlencode('Halo Admin PKBM Pintar Berbakat, saya orang tua murid ingin berkonsultasi.') }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:underline mt-2 min-h-[36px]">
                            <x-komponen.ikon nama="whatsapp" kelas="w-3.5 h-3.5" />
                            <span>WhatsApp Layanan Orang Tua</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

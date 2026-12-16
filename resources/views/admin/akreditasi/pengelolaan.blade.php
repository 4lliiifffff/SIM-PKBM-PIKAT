@extends('layouts.admin')

@section('judul_halaman', 'Pengelolaan Lembaga')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-ink-900">Akreditasi</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Pengelolaan Lembaga</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-serif italic text-ink-900">Pengelolaan Lembaga</h1>
            <p class="text-xs text-muted-600 mt-1">Standar 6 BAN-PNF (Butir 37-54: Rencana Kerja, IKBM, Jadwal Kegiatan, & Monev Internal)</p>
        </div>
    </div>

    <div x-data="{ 
        tab: (new URLSearchParams(window.location.search)).get('tab') || '{{ request('tab', 'rencana') }}',
        pilihTab(namaTab) {
            this.tab = namaTab;
            const url = new URL(window.location);
            url.searchParams.set('tab', namaTab);
            window.history.replaceState({}, '', url);
        }
    }" class="space-y-6">
        {{-- Status Kepatuhan & Checklist Standar 6 (Pengelolaan) --}}
        @php
            $cekPengelolaan = [
                ['nama' => 'RKT Rencana Kerja Tahunan', 'status' => \App\Models\RencanaKerja::where('jenis', 'tahunan')->exists(), 'tab' => 'rencana'],
                ['nama' => 'Renstra Rencana Strategis 5 Tahun', 'status' => \App\Models\RencanaKerja::where('jenis', '5_tahun')->exists(), 'tab' => 'rencana'],
                ['nama' => 'Identifikasi Kebutuhan Belajar (IKBM)', 'status' => \App\Models\IdentifikasiKebutuhanBelajar::exists(), 'tab' => 'ikbm'],
                ['nama' => 'Jadwal Operasional Kegiatan', 'status' => \App\Models\JadwalKegiatan::exists(), 'tab' => 'jadwal'],
                ['nama' => 'Instrumen Monev Internal', 'status' => \App\Models\MonevInternal::exists(), 'tab' => 'monev'],
                ['nama' => 'Laporan Hasil & Rekomendasi Monev', 'status' => \App\Models\MonevInternal::whereNotNull('rekomendasi')->exists(), 'tab' => 'monev'],
            ];
            $totalCekPengelolaan = count($cekPengelolaan);
            $terpenuhiCekPengelolaan = collect($cekPengelolaan)->where('status', true)->count();
            $persenCekPengelolaan = round(($terpenuhiCekPengelolaan / $totalCekPengelolaan) * 100);
        @endphp

        <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full {{ $persenCekPengelolaan === 100 ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                        Checklist Kepatuhan Standar 6 (Pengelolaan Lembaga)
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pemantauan RKT tahunan, renstra 5 tahun, survei IKBM, jadwal program, dan monev internal</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-mono font-bold px-3 py-1 rounded-full {{ $persenCekPengelolaan >= 90 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        {{ $terpenuhiCekPengelolaan }}/{{ $totalCekPengelolaan }} Terpenuhi ({{ $persenCekPengelolaan }}%)
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
                @foreach($cekPengelolaan as $item)
                    <div @click="pilihTab('{{ $item['tab'] }}')" class="cursor-pointer p-2.5 rounded-xl border {{ $item['status'] ? 'border-emerald-100 bg-emerald-50/40 hover:bg-emerald-50' : 'border-amber-200 bg-amber-50/80 hover:bg-amber-100' }} transition-all flex items-start gap-2">
                        <div class="mt-0.5">
                            @if($item['status'])
                                <x-komponen.ikon nama="check" kelas="w-4 h-4 text-emerald-600 flex-shrink-0" />
                            @else
                                <x-komponen.ikon nama="warning" kelas="w-4 h-4 text-amber-600 flex-shrink-0" />
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-[11px] font-bold {{ $item['status'] ? 'text-slate-800' : 'text-amber-900 font-extrabold' }} truncate leading-tight">
                                {{ $item['nama'] }}
                            </div>
                            <div class="text-[10px] {{ $item['status'] ? 'text-emerald-700 font-semibold' : 'text-amber-700 font-bold underline' }} mt-0.5">
                                {{ $item['status'] ? 'Lengkap' : 'Belum Ada' }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        {{-- Tabs --}}
        <div class="flex border-b border-surface-border gap-2 overflow-x-auto pb-px">
            <button @click="pilihTab('rencana')" :class="tab === 'rencana' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Rencana Kerja Tahunan & 5-Tahunan (Butir 38, 39)
            </button>
            <button @click="pilihTab('ikbm')" :class="tab === 'ikbm' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Identifikasi Kebutuhan Belajar / IKBM (Butir 40, 41)
            </button>
            <button @click="pilihTab('jadwal')" :class="tab === 'jadwal' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Jadwal & Pelaksanaan Kegiatan (Butir 49)
            </button>
            <button @click="pilihTab('monev')" :class="tab === 'monev' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Monitoring & Evaluasi Internal (Butir 51-54)
            </button>
        </div>

        {{-- TAB 1: RENCANA KERJA --}}
        <div x-show="tab === 'rencana'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Dokumen Rencana Kerja Tahunan (RKT) dan Rencana Kerja 5 Tahunan (Renstra)</span>
                <button onclick="document.getElementById('modal-rencana').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    Tambah Rencana Kerja
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($rencanaKerja as $rk)
                    <div class="bg-white border border-surface-border rounded-lg p-5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $rk->jenis === 'tahunan' ? 'bg-status-info-bg text-status-info' : 'bg-status-purple-bg text-status-purple' }}">
                                {{ $rk->jenis === 'tahunan' ? 'Rencana Tahunan (RKT)' : 'Renstra 5 Tahunan' }}
                            </span>
                            <span class="font-mono text-xs font-bold text-ink-900">{{ $rk->tahun }}</span>
                        </div>
                        <h3 class="font-bold text-sm text-ink-900 mb-2">{{ $rk->judul }}</h3>
                        @if($rk->anggaran_total)
                            <div class="text-xs text-muted-600 mb-3">Estimasi Anggaran: <span class="font-mono font-bold text-ink-900">Rp {{ number_format($rk->anggaran_total, 0, ',', '.') }}</span></div>
                        @endif
                        <div class="flex gap-2">
                            <button onclick="editRencana({{ $rk->toJson() }})" class="flex-1 text-center text-xs font-bold text-muted-600 border border-surface-border rounded-lg py-1.5 hover:bg-surface-muted">Edit</button>
                            @if($rk->dokumen_url)
                                <a href="{{ asset('storage/'.$rk->dokumen_url) }}" target="_blank" class="flex-1 text-center text-xs font-bold text-status-info border border-blue-200 rounded-lg py-1.5 hover:bg-blue-50">Dokumen</a>
                            @endif
                            <form action="{{ route('admin.akreditasi.pengelolaan.rencana_kerja.hapus', $rk) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus rencana kerja ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full text-xs font-bold text-status-danger border border-status-danger-border rounded-lg py-1.5 hover:bg-status-danger-bg">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-dashed border-surface-border rounded-lg p-8 text-center text-xs text-muted-400">
                        Belum ada dokumen rencana kerja.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TAB 2: IKBM --}}
        <div x-show="tab === 'ikbm'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Dokumen Identifikasi Kebutuhan Belajar Masyarakat beserta tindak lanjut penetapan program</span>
                <button onclick="document.getElementById('modal-ikbm').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    Tambah Kegiatan IKBM
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
                {{-- TAMPILAN DESKTOP (TABEL) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-subtle border-b border-surface-border">
                            <tr>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Tanggal</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Wilayah & Metode</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Hasil Identifikasi</th>
                                <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Peserta</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Bukti</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-alt">
                            @forelse($ikbm as $item)
                                <tr class="hover:bg-surface-base">
                                    <td class="px-4 py-3 font-mono text-xs text-ink-900">{{ $item->tanggal_pelaksanaan->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-ink-900">{{ $item->wilayah ?? 'Lingkungan PKBM' }}</div>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-muted-600">{{ ucfirst($item->metode) }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-muted-600 max-w-xs truncate">{{ $item->hasil_identifikasi ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center font-mono text-xs">{{ $item->jumlah_peserta_masyarakat ?? '-' }} orang</td>
                                    <td class="px-4 py-3">
                                        @if($item->dokumen_url)
                                            <a href="{{ asset('storage/'.$item->dokumen_url) }}" target="_blank" class="text-xs text-status-info hover:underline">Unduh</a>
                                        @else
                                            <span class="text-xs text-muted-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                        <button onclick="editIkbm({{ $item->toJson() }})" class="text-xs font-bold text-muted-600 hover:text-ink-900">Edit</button>
                                        <form action="{{ route('admin.akreditasi.pengelolaan.ikbm.hapus', $item) }}" method="POST" onsubmit="return confirm('Hapus data IKBM ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-status-danger hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada kegiatan IKBM.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- TAMPILAN MOBILE (CARD VIEW) --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($ikbm as $item)
                        <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="font-bold text-sm text-ink-900">{{ $item->wilayah ?? 'Lingkungan PKBM' }}</h4>
                                    <span class="text-[11px] font-mono text-muted-500">{{ $item->tanggal_pelaksanaan->format('d/m/Y') }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-muted-600 shrink-0">
                                    {{ ucfirst($item->metode) }}
                                </span>
                            </div>

                            <p class="text-xs text-slate-700 bg-surface-base p-2.5 rounded-xl border border-surface-border">
                                {{ $item->hasil_identifikasi ?? 'Belum ada catatan hasil identifikasi kebutuhan.' }}
                            </p>

                            <div class="flex items-center justify-between text-xs px-1 text-muted-600">
                                <span>Peserta Masyarakat: <strong class="text-slate-900 font-mono">{{ $item->jumlah_peserta_masyarakat ?? '-' }} orang</strong></span>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                @if($item->dokumen_url)
                                    <a href="{{ asset('storage/'.$item->dokumen_url) }}" target="_blank"
                                       class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">
                                        <x-komponen.ikon nama="download" kelas="w-4 h-4 text-slate-600" />
                                        <span>Unduh Bukti</span>
                                    </a>
                                @endif
                                <button type="button" onclick="editIkbm({{ $item->toJson() }})"
                                        class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-bold border border-sky-200 transition-colors">
                                    <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.akreditasi.pengelolaan.ikbm.hapus', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus data IKBM ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-muted-400 font-medium">Belum ada kegiatan IKBM.</div>
                    @endforelse
                </div>
            </div>
            {{ $ikbm->links() }}
        </div>

        {{-- TAB 3: JADWAL KEGIATAN --}}
        <div x-show="tab === 'jadwal'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Jadwal dan dokumentasi kegiatan pembelajaran dan non-pembelajaran</span>
                <button onclick="document.getElementById('modal-jadwal').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    Tambah Jadwal Kegiatan
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
                {{-- TAMPILAN DESKTOP (TABEL) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-subtle border-b border-surface-border">
                            <tr>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Waktu Pelaksanaan</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Nama Kegiatan</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">PJ & Lokasi</th>
                                <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Dokumentasi</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-alt">
                            @forelse($jadwal as $jdw)
                                <tr class="hover:bg-surface-base">
                                    <td class="px-4 py-3 font-mono text-xs text-ink-900">{{ $jdw->tanggal_mulai->format('d/m/Y') }} {{ $jdw->tanggal_selesai ? '- ' . $jdw->tanggal_selesai->format('d/m/Y') : '' }}</td>
                                    <td class="px-4 py-3 font-semibold text-ink-900">{{ $jdw->nama_kegiatan }}</td>
                                    <td class="px-4 py-3 text-xs text-muted-600">{{ $jdw->penanggung_jawab ?? '-' }} ({{ $jdw->lokasi ?? 'PKBM' }})</td>
                                    <td class="px-4 py-3">
                                        @if($jdw->dokumentasi_url)
                                            <a href="{{ asset('storage/'.$jdw->dokumentasi_url) }}" target="_blank" class="text-xs text-status-info hover:underline">Lihat</a>
                                        @else
                                            <span class="text-xs text-muted-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                        <button onclick="editJadwal({{ $jdw->toJson() }})" class="text-xs font-bold text-muted-600 hover:text-ink-900">Edit</button>
                                        <form action="{{ route('admin.akreditasi.pengelolaan.jadwal.hapus', $jdw) }}" method="POST" onsubmit="return confirm('Hapus jadwal kegiatan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-status-danger hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada jadwal kegiatan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- TAMPILAN MOBILE (CARD VIEW) --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @forelse($jadwal as $jdw)
                        <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="font-bold text-sm text-ink-900">{{ $jdw->nama_kegiatan }}</h4>
                                    <span class="text-[11px] font-mono text-muted-500">
                                        {{ $jdw->tanggal_mulai->format('d/m/Y') }} {{ $jdw->tanggal_selesai ? '- ' . $jdw->tanggal_selesai->format('d/m/Y') : '' }}
                                    </span>
                                </div>
                            </div>

                            <div class="text-xs py-2 px-3 bg-surface-base rounded-xl border border-surface-border flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase text-muted-400">PJ & Lokasi</span>
                                <span class="font-semibold text-slate-700">{{ $jdw->penanggung_jawab ?? '-' }} ({{ $jdw->lokasi ?? 'PKBM' }})</span>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                @if($jdw->dokumentasi_url)
                                    <a href="{{ asset('storage/'.$jdw->dokumentasi_url) }}" target="_blank"
                                       class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">
                                        <x-komponen.ikon nama="eye" kelas="w-4 h-4 text-slate-600" />
                                        <span>Dokumentasi</span>
                                    </a>
                                @endif
                                <button type="button" onclick="editJadwal({{ $jdw->toJson() }})"
                                        class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-bold border border-sky-200 transition-colors">
                                    <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.akreditasi.pengelolaan.jadwal.hapus', $jdw) }}" method="POST"
                                      onsubmit="return confirm('Hapus jadwal kegiatan ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-muted-400 font-medium">Belum ada jadwal kegiatan.</div>
                    @endforelse
                </div>
            </div>
            {{ $jadwal->links() }}
        </div>

        {{-- TAB 4: MONEV INTERNAL --}}
        <div x-show="tab === 'monev'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Dokumen Monev Internal, instrumen, temuan, dan tindak lanjut</span>
                <button onclick="document.getElementById('modal-monev').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    Tambah Laporan Monev
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($monev as $mnv)
                    <div class="bg-white border border-surface-border rounded-lg p-5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-mono text-xs font-bold text-ink-900">{{ $mnv->tanggal->translatedFormat('d M Y') }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-muted-600">{{ ucfirst($mnv->metode) }}</span>
                        </div>
                        <div class="text-xs text-muted-600 mb-2"><span class="font-semibold text-ink-900">Petugas:</span> {{ $mnv->petugas_monev ?? 'Tim Penjamin Mutu' }}</div>
                        @if($mnv->temuan)
                            <div class="bg-surface-base border border-surface-border rounded p-2 text-xs text-ink-900 mb-2">
                                <div class="font-bold text-[10px] uppercase text-muted-600">Temuan:</div>
                                {{ $mnv->temuan }}
                            </div>
                        @endif
                        @if($mnv->rekomendasi)
                            <div class="bg-status-success-bg rounded p-2 text-xs text-status-success mb-3">
                                <div class="font-bold text-[10px] uppercase">Rekomendasi:</div>
                                {{ $mnv->rekomendasi }}
                            </div>
                        @endif
                        <div class="flex gap-2">
                            <button onclick="editMonev({{ $mnv->toJson() }})" class="flex-1 text-center text-xs font-bold text-muted-600 border border-surface-border rounded-lg py-1.5 hover:bg-surface-muted">Edit</button>
                            @if($mnv->laporan_url)
                                <a href="{{ asset('storage/'.$mnv->laporan_url) }}" target="_blank" class="flex-1 text-center text-xs font-bold text-status-info border border-blue-200 rounded-lg py-1.5 hover:bg-blue-50">Laporan</a>
                            @endif
                            <form action="{{ route('admin.akreditasi.pengelolaan.monev.hapus', $mnv) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus laporan monev ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full text-xs font-bold text-status-danger border border-status-danger-border rounded-lg py-1.5 hover:bg-status-danger-bg">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-dashed border-surface-border rounded-lg p-8 text-center text-xs text-muted-400">
                        Belum ada data monitoring dan evaluasi internal.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH RENCANA --}}
    <dialog id="modal-rencana" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Rencana Kerja</h3>
            <form action="{{ route('admin.akreditasi.pengelolaan.rencana_kerja.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Rencana Kerja *</label>
                    <select name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                        <option value="tahunan">Rencana Kerja Tahunan (RKT - Butir 38)</option>
                        <option value="5_tahun">Rencana Strategis 5 Tahunan (Renstra - Butir 39)</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun *</label>
                    <input type="number" name="tahun" min="1900" max="2100" value="{{ date('Y') }}" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul Dokumen *</label>
                    <input type="text" name="judul" required placeholder="Rencana Kerja Tahunan 2026/2027" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Total Anggaran (Rp)</label>
                    <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="anggaran_total" placeholder="150.000.000" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen',
                        'label' => 'Dokumen Rencana Kerja (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-rencana').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT RENCANA --}}
    <dialog id="modal-edit-rencana" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Rencana Kerja</h3>
            <form id="form-edit-rencana" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Rencana Kerja *</label>
                    <select id="edit-rk-jenis" name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                        <option value="tahunan">Rencana Kerja Tahunan (RKT - Butir 38)</option>
                        <option value="5_tahun">Rencana Strategis 5 Tahunan (Renstra - Butir 39)</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun *</label>
                    <input type="number" id="edit-rk-tahun" name="tahun" min="1900" max="2100" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul Dokumen *</label>
                    <input type="text" id="edit-rk-judul" name="judul" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Total Anggaran (Rp)</label>
                    <input type="text" inputmode="numeric" autocomplete="off" data-rupiah id="edit-rk-anggaran" name="anggaran_total" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs font-mono">
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen',
                        'label' => 'Ganti Dokumen Rencana Kerja (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-rencana').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH IKBM --}}
    <dialog id="modal-ikbm" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Kegiatan IKBM</h3>
            <form action="{{ route('admin.akreditasi.pengelolaan.ikbm.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Pelaksanaan *</label>
                    <input type="date" name="tanggal_pelaksanaan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Wilayah Sasaran</label>
                        <input type="text" name="wilayah" placeholder="Desa X..." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Metode *</label>
                        <select name="metode" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="survei">Survei Angket</option>
                            <option value="wawancara">Wawancara</option>
                            <option value="fgd">FGD Tokoh Warga</option>
                            <option value="observasi">Observasi</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah Peserta Warga</label>
                    <input type="number" name="jumlah_peserta_masyarakat" min="0" placeholder="50" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Hasil Identifikasi & Kebutuhan (Butir 40)</label>
                    <textarea name="hasil_identifikasi" rows="2" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen',
                        'label' => 'Dokumen Laporan IKBM (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-ikbm').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT IKBM --}}
    <dialog id="modal-edit-ikbm" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Kegiatan IKBM</h3>
            <form id="form-edit-ikbm" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Pelaksanaan *</label>
                    <input type="date" id="edit-ikbm-tgl" name="tanggal_pelaksanaan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Wilayah Sasaran</label>
                        <input type="text" id="edit-ikbm-wilayah" name="wilayah" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Metode *</label>
                        <select id="edit-ikbm-metode" name="metode" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="survei">Survei Angket</option>
                            <option value="wawancara">Wawancara</option>
                            <option value="fgd">FGD Tokoh Warga</option>
                            <option value="observasi">Observasi</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah Peserta Warga</label>
                    <input type="number" id="edit-ikbm-peserta" name="jumlah_peserta_masyarakat" min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Hasil Identifikasi & Kebutuhan (Butir 40)</label>
                    <textarea id="edit-ikbm-hasil" name="hasil_identifikasi" rows="2" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen',
                        'label' => 'Ganti Dokumen IKBM (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-ikbm').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH JADWAL --}}
    <dialog id="modal-jadwal" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Jadwal Kegiatan</h3>
            <form action="{{ route('admin.akreditasi.pengelolaan.jadwal.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Kegiatan *</label>
                    <input type="text" name="nama_kegiatan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Mulai *</label>
                        <input type="date" name="tanggal_mulai" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Penanggung Jawab</label>
                        <input type="text" name="penanggung_jawab" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Lokasi</label>
                        <input type="text" name="lokasi" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumentasi',
                        'label' => 'Dokumentasi / Foto Kegiatan',
                        'accept' => 'image/*,.pdf',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-jadwal').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT JADWAL --}}
    <dialog id="modal-edit-jadwal" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Jadwal Kegiatan</h3>
            <form id="form-edit-jadwal" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Kegiatan *</label>
                    <input type="text" id="edit-jdw-nama" name="nama_kegiatan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Mulai *</label>
                        <input type="date" id="edit-jdw-mulai" name="tanggal_mulai" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Selesai</label>
                        <input type="date" id="edit-jdw-selesai" name="tanggal_selesai" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Penanggung Jawab</label>
                        <input type="text" id="edit-jdw-pj" name="penanggung_jawab" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Lokasi</label>
                        <input type="text" id="edit-jdw-lokasi" name="lokasi" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumentasi',
                        'label' => 'Ganti Dokumentasi / Foto Kegiatan',
                        'accept' => 'image/*,.pdf',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-jadwal').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH MONEV --}}
    <dialog id="modal-monev" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Laporan Monev Internal</h3>
            <form action="{{ route('admin.akreditasi.pengelolaan.monev.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                        @foreach($tahunAjaran as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Monev *</label>
                        <input type="date" name="tanggal" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Metode *</label>
                        <select name="metode" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="kunjungan">Kunjungan Kelas</option>
                            <option value="laporan">Telaah Laporan</option>
                            <option value="diskusi">Diskusi / Rapat Evaluasi</option>
                            <option value="angket">Angket / Kuesioner</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Petugas Monev</label>
                    <input type="text" name="petugas_monev" placeholder="Nama petugas / tim monev" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Temuan Monev (Butir 53)</label>
                    <textarea name="temuan" rows="2" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Rekomendasi / Tindak Lanjut (Butir 54)</label>
                    <textarea name="rekomendasi" rows="2" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'laporan',
                        'label' => 'Upload Laporan Monev (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-monev').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT MONEV --}}
    <dialog id="modal-edit-monev" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Laporan Monev Internal</h3>
            <form id="form-edit-monev" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Ajaran</label>
                    <select id="edit-mnv-ta" name="tahun_ajaran_id" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                        @foreach($tahunAjaran as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Monev *</label>
                        <input type="date" id="edit-mnv-tgl" name="tanggal" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Metode *</label>
                        <select id="edit-mnv-metode" name="metode" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="kunjungan">Kunjungan Kelas</option>
                            <option value="laporan">Telaah Laporan</option>
                            <option value="diskusi">Diskusi / Rapat Evaluasi</option>
                            <option value="angket">Angket / Kuesioner</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Petugas Monev</label>
                    <input type="text" id="edit-mnv-petugas" name="petugas_monev" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Temuan Monev (Butir 53)</label>
                    <textarea id="edit-mnv-temuan" name="temuan" rows="2" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Rekomendasi / Tindak Lanjut (Butir 54)</label>
                    <textarea id="edit-mnv-rekomendasi" name="rekomendasi" rows="2" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'laporan',
                        'label' => 'Ganti Dokumen Laporan Monev (PDF)',
                        'accept' => '.pdf,.doc,.docx',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit-monev').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>



    <script>
        function editRencana(data) {
            document.getElementById('form-edit-rencana').action = '/admin/akreditasi/pengelolaan/rencana-kerja/' + data.id;
            document.getElementById('edit-rk-jenis').value = data.jenis || 'tahunan';
            document.getElementById('edit-rk-tahun').value = data.tahun || '';
            document.getElementById('edit-rk-judul').value = data.judul || '';
            document.getElementById('edit-rk-anggaran').value = data.anggaran_total ? window.formatAngkaId(data.anggaran_total) : '';
            document.getElementById('modal-edit-rencana').showModal();
        }

        function editIkbm(data) {
            document.getElementById('form-edit-ikbm').action = '/admin/akreditasi/pengelolaan/ikbm/' + data.id;
            document.getElementById('edit-ikbm-tgl').value = data.tanggal_pelaksanaan ? data.tanggal_pelaksanaan.substring(0, 10) : '';
            document.getElementById('edit-ikbm-wilayah').value = data.wilayah || '';
            document.getElementById('edit-ikbm-metode').value = data.metode || 'survei';
            document.getElementById('edit-ikbm-peserta').value = data.jumlah_peserta_masyarakat || '';
            document.getElementById('edit-ikbm-hasil').value = data.hasil_identifikasi || '';
            document.getElementById('modal-edit-ikbm').showModal();
        }

        function editJadwal(data) {
            document.getElementById('form-edit-jadwal').action = '/admin/akreditasi/pengelolaan/jadwal/' + data.id;
            document.getElementById('edit-jdw-nama').value = data.nama_kegiatan || '';
            document.getElementById('edit-jdw-mulai').value = data.tanggal_mulai ? data.tanggal_mulai.substring(0, 10) : '';
            document.getElementById('edit-jdw-selesai').value = data.tanggal_selesai ? data.tanggal_selesai.substring(0, 10) : '';
            document.getElementById('edit-jdw-pj').value = data.penanggung_jawab || '';
            document.getElementById('edit-jdw-lokasi').value = data.lokasi || '';
            document.getElementById('modal-edit-jadwal').showModal();
        }

        function editMonev(data) {
            document.getElementById('form-edit-monev').action = '/admin/akreditasi/pengelolaan/monev/' + data.id;
            document.getElementById('edit-mnv-ta').value = data.tahun_ajaran_id || '';
            document.getElementById('edit-mnv-tgl').value = data.tanggal ? data.tanggal.substring(0, 10) : '';
            document.getElementById('edit-mnv-metode').value = data.metode || 'kunjungan';
            document.getElementById('edit-mnv-petugas').value = data.petugas_monev || '';
            document.getElementById('edit-mnv-temuan').value = data.temuan || '';
            document.getElementById('edit-mnv-rekomendasi').value = data.rekomendasi || '';
            document.getElementById('modal-edit-monev').showModal();
        }
    </script>
@endsection

@extends('layouts.admin')

@section('judul_halaman', 'Keuangan & Pembiayaan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-ink-900">Akreditasi</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Keuangan & Pembiayaan</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-serif italic text-ink-900">Keuangan, Penghargaan & Penilaian</h1>
            <p class="text-xs text-muted-600 mt-1">Standar 7 & 8 BAN-PNF (Butir 55–62: Keuangan, Butir 65: Penghargaan, Butir 69–72: UN/AN)</p>
        </div>
    </div>

    {{-- Ringkasan Metrik --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-surface-border rounded-lg p-4">
            <div class="text-xs text-muted-600 uppercase font-bold tracking-wider">Total Kas Masuk</div>
            <div class="text-xl font-bold font-mono text-status-success mt-1">Rp {{ number_format($ringkasan['total_kas_masuk'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white border border-surface-border rounded-lg p-4">
            <div class="text-xs text-muted-600 uppercase font-bold tracking-wider">Total Kas Keluar</div>
            <div class="text-xl font-bold font-mono text-status-danger mt-1">Rp {{ number_format($ringkasan['total_kas_keluar'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white border border-surface-border rounded-lg p-4">
            <div class="text-xs text-muted-600 uppercase font-bold tracking-wider">Saldo Terakhir</div>
            <div class="text-xl font-bold font-mono text-ink-900 mt-1">Rp {{ number_format($ringkasan['saldo_terakhir'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white border border-surface-border rounded-lg p-4">
            <div class="text-xs text-muted-600 uppercase font-bold tracking-wider">Penghargaan</div>
            <div class="text-xl font-bold font-mono text-ink-900 mt-1">{{ $ringkasan['total_penghargaan'] }} <span class="text-xs font-normal text-muted-600">Prestasi</span></div>
        </div>
    </div>

    {{-- Status Kepatuhan & Checklist Standar 7 (Pembiayaan) & Standar 8 (Penilaian) --}}
    @php
        $cekKeuangan = [
            ['nama' => 'Sumber Dana BOP / Pemerintah', 'status' => \App\Models\SumberDana::whereIn('jenis', ['pemerintah_pusat', 'pemerintah_daerah'])->exists(), 'tab' => 'sumber'],
            ['nama' => 'Sumber Dana Swadana & CSR', 'status' => \App\Models\SumberDana::whereIn('jenis', ['swadana', 'csr'])->exists(), 'tab' => 'sumber'],
            ['nama' => 'Buku Kas Umum & Transaksi', 'status' => \App\Models\BukuKas::exists(), 'tab' => 'kas'],
            ['nama' => 'Laporan Pertanggungjawaban (LPJ)', 'status' => \App\Models\LaporanKeuangan::exists(), 'tab' => 'laporan'],
            ['nama' => 'Prestasi & Penghargaan Lembaga/PTK', 'status' => \App\Models\Penghargaan::exists(), 'tab' => 'penghargaan'],
            ['nama' => 'Kelulusan Ujian UPK / ANBK', 'status' => \App\Models\KeikutsertaanUjianNasional::exists(), 'tab' => 'ujian'],
        ];
        $totalCekKeuangan = count($cekKeuangan);
        $terpenuhiCekKeuangan = collect($cekKeuangan)->where('status', true)->count();
        $persenCekKeuangan = round(($terpenuhiCekKeuangan / $totalCekKeuangan) * 100);
    @endphp

    <div class="bg-white border border-surface-border rounded-2xl p-5 mb-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full {{ $persenCekKeuangan === 100 ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                    Checklist Kepatuhan Standar 7 (Pembiayaan) & Standar 8 (Penilaian)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Pemantauan sumber dana BOP/swadana, pembukuan kas, LPJ periodik, penghargaan, dan asesmen kelulusan</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-mono font-bold px-3 py-1 rounded-full {{ $persenCekKeuangan >= 90 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                    {{ $terpenuhiCekKeuangan }}/{{ $totalCekKeuangan }} Terpenuhi ({{ $persenCekKeuangan }}%)
                </span>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
            @foreach($cekKeuangan as $item)
                <div @click="tab = '{{ $item['tab'] }}'" class="cursor-pointer p-2.5 rounded-xl border {{ $item['status'] ? 'border-emerald-100 bg-emerald-50/40 hover:bg-emerald-50' : 'border-amber-200 bg-amber-50/80 hover:bg-amber-100' }} transition-all flex items-start gap-2">
                    <div class="mt-0.5">
                        @if($item['status'])
                            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        @else
                            <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-[11px] font-bold {{ $item['status'] ? 'text-slate-800' : 'text-amber-900 font-extrabold' }} truncate leading-tight">
                            {{ $item['nama'] }}
                        </div>
                        <div class="text-[10px] {{ $item['status'] ? 'text-emerald-700 font-semibold' : 'text-amber-700 font-bold underline' }} mt-0.5">
                            {{ $item['status'] ? '✓ Lengkap' : '⚠ Belum Ada' }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div x-data="{ tab: 'sumber' }" class="space-y-6">
        {{-- Tabs --}}
        <div class="flex border-b border-surface-border gap-2 overflow-x-auto pb-px">
            <button @click="tab = 'sumber'" :class="tab === 'sumber' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Sumber Dana (Butir 55-58)
            </button>
            <button @click="tab = 'kas'" :class="tab === 'kas' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Buku Kas Umum (Butir 59)
            </button>
            <button @click="tab = 'laporan'" :class="tab === 'laporan' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Laporan Keuangan (Butir 60-62)
            </button>
            <button @click="tab = 'penghargaan'" :class="tab === 'penghargaan' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Penghargaan & Prestasi (Butir 65)
            </button>
            <button @click="tab = 'un'" :class="tab === 'un' ? 'border-ink-900 text-ink-900 font-bold' : 'border-transparent text-muted-600 hover:text-ink-900'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Keikutsertaan UN / AN (Butir 69-72)
            </button>
        </div>

        {{-- TAB 1: SUMBER DANA --}}
        <div x-show="tab === 'sumber'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Struktur penerimaan dana lembaga dari pemerintah, swadana, hibah & CSR</span>
                <button onclick="document.getElementById('modal-sumber').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    + Tambah Sumber Dana
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-surface-subtle border-b border-surface-border">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Tahun</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Sumber & Kategori</th>
                            <th class="text-right px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Jumlah (Rp)</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Keterangan</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Bukti</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-alt">
                        @forelse($sumberDana as $sd)
                            <tr class="hover:bg-surface-base">
                                <td class="px-4 py-3 font-mono font-bold text-xs text-ink-900">{{ $sd->tahun }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-ink-900">{{ $sd->nama_sumber }}</div>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-surface-alt text-muted-600">{{ ucfirst(str_replace('_', ' ', $sd->jenis)) }}</span>
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-ink-900">Rp {{ number_format($sd->jumlah, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-xs text-muted-600">{{ $sd->keterangan ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    @if($sd->dokumen_url)
                                        <a href="{{ asset('storage/'.$sd->dokumen_url) }}" target="_blank" class="text-xs text-status-info hover:underline">Unduh</a>
                                    @else
                                        <span class="text-xs text-muted-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                    <button onclick="editSumber({{ $sd->toJson() }})" class="text-xs font-bold text-muted-600 hover:text-ink-900">Edit</button>
                                    <form action="{{ route('admin.akreditasi.keuangan.sumber_dana.hapus', $sd) }}" method="POST" onsubmit="return confirm('Hapus sumber dana ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-status-danger hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada data sumber dana.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TAB 2: BUKU KAS --}}
        <div x-show="tab === 'kas'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Catatan transaksi pembukuan kas masuk dan kas keluar lembaga</span>
                <button onclick="document.getElementById('modal-kas').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    + Catat Transaksi Kas
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-surface-subtle border-b border-surface-border">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Tanggal</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Uraian & Akun</th>
                            <th class="text-right px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Masuk (Rp)</th>
                            <th class="text-right px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Keluar (Rp)</th>
                            <th class="text-right px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Saldo (Rp)</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-alt">
                        @forelse($bukuKas as $kas)
                            <tr class="hover:bg-surface-base">
                                <td class="px-4 py-3 font-mono text-xs text-ink-900">{{ $kas->tanggal->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-ink-900">{{ $kas->keterangan }}</div>
                                    @if($kas->kode_akun)<span class="text-[10px] font-mono text-muted-600">Kode: {{ $kas->kode_akun }}</span>@endif
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-xs text-status-success">
                                    {{ $kas->jenis === 'masuk' ? number_format($kas->jumlah, 0, ',', '.') : '—' }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-xs text-status-danger">
                                    {{ $kas->jenis === 'keluar' ? number_format($kas->jumlah, 0, ',', '.') : '—' }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-xs text-ink-900">
                                    {{ number_format($kas->saldo, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                    <button onclick="editKas({{ $kas->toJson() }})" class="text-xs font-bold text-muted-600 hover:text-ink-900">Edit</button>
                                    @if($kas->bukti_url)
                                        <a href="{{ asset('storage/'.$kas->bukti_url) }}" target="_blank" class="text-xs text-status-info hover:underline">Bukti</a>
                                    @endif
                                    <form action="{{ route('admin.akreditasi.keuangan.buku_kas.hapus', $kas) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-status-danger hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada catatan buku kas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $bukuKas->links() }}
        </div>

        {{-- TAB 3: LAPORAN KEUANGAN --}}
        <div x-show="tab === 'laporan'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Dokumen Laporan Pertanggungjawaban (LPJ) Keuangan berkala</span>
                <button onclick="document.getElementById('modal-laporan').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    + Tambah LPJ Keuangan
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($laporanKeuangan as $lpj)
                    <div class="bg-white border border-surface-border rounded-lg p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-bold text-sm text-ink-900">{{ $lpj->judul_laporan }}</h3>
                            <span class="font-mono text-xs text-muted-600">{{ $lpj->periode_mulai->format('d/m/Y') }} — {{ $lpj->periode_selesai->format('d/m/Y') }}</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2 bg-surface-base border border-surface-border rounded p-2 text-xs font-mono mb-3">
                            <div>
                                <span class="text-[10px] text-muted-600 block uppercase">Pemasukan</span>
                                <span class="text-status-success font-bold">Rp {{ number_format($lpj->total_pemasukan ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-muted-600 block uppercase">Pengeluaran</span>
                                <span class="text-status-danger font-bold">Rp {{ number_format($lpj->total_pengeluaran ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-muted-600 block uppercase">Saldo Akhir</span>
                                <span class="text-ink-900 font-bold">Rp {{ number_format($lpj->saldo_akhir ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="editLaporan({{ $lpj->toJson() }})" class="flex-1 text-center text-xs font-bold text-muted-600 border border-surface-border rounded-lg py-1.5 hover:bg-surface-muted">Edit</button>
                            @if($lpj->dokumen_url)
                                <a href="{{ asset('storage/'.$lpj->dokumen_url) }}" target="_blank" class="flex-1 text-center text-xs font-bold text-status-info border border-blue-200 rounded-lg py-1.5 hover:bg-blue-50">LPJ</a>
                            @endif
                            <form action="{{ route('admin.akreditasi.keuangan.laporan.hapus', $lpj) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus laporan keuangan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full text-xs font-bold text-status-danger border border-status-danger-border rounded-lg py-1.5 hover:bg-status-danger-bg">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-dashed border-surface-border rounded-lg p-8 text-center text-xs text-muted-400">
                        Belum ada laporan pertanggungjawaban keuangan.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TAB 4: PENGHARGAAN --}}
        <div x-show="tab === 'penghargaan'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Penghargaan dan prestasi pendidik, peserta didik, tendik & lembaga (Butir 65)</span>
                <button onclick="document.getElementById('modal-penghargaan').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    + Tambah Penghargaan
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-surface-subtle border-b border-surface-border">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Penghargaan</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Penerima & Kategori</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Pemberi & Tingkat</th>
                            <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Tahun</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Piagam</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-alt">
                        @forelse($penghargaan as $pgh)
                            <tr class="hover:bg-surface-base">
                                <td class="px-4 py-3 font-semibold text-ink-900">{{ $pgh->nama_penghargaan }}</td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="font-bold text-ink-900">{{ $pgh->nama_penerima ?? 'Lembaga' }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-surface-alt text-muted-600 block w-fit mt-0.5">{{ $pgh->penerima_tipe }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs text-muted-600">
                                    {{ $pgh->pemberi }}
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-status-info-bg text-status-info block w-fit mt-0.5">{{ ucfirst($pgh->tingkat) }}</span>
                                </td>
                                <td class="px-4 py-3 text-center font-mono font-bold text-xs">{{ $pgh->tahun }}</td>
                                <td class="px-4 py-3">
                                    @if($pgh->dokumen_url)
                                        <a href="{{ asset('storage/'.$pgh->dokumen_url) }}" target="_blank" class="text-xs text-status-info hover:underline">Sertifikat</a>
                                    @else
                                        <span class="text-xs text-muted-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                    <button onclick="editPenghargaan({{ $pgh->toJson() }})" class="text-xs font-bold text-muted-600 hover:text-ink-900">Edit</button>
                                    <form action="{{ route('admin.akreditasi.keuangan.penghargaan.hapus', $pgh) }}" method="POST" onsubmit="return confirm('Hapus data penghargaan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-status-danger hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada penghargaan terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $penghargaan->links() }}
        </div>

        {{-- TAB 5: UJIAN NASIONAL --}}
        <div x-show="tab === 'un'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-600">Rekap keikutsertaan Asesmen Nasional / Ujian Pendidikan Kesetaraan (Butir 69–72)</span>
                <button onclick="document.getElementById('modal-un').showModal()"
                    class="px-3 py-1.5 bg-ink-900 text-white text-xs font-bold rounded-lg hover:bg-ink-700">
                    + Tambah Rekap Ujian
                </button>
            </div>
            <div class="bg-white border border-surface-border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-surface-subtle border-b border-surface-border">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Tahun Ajaran</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Jenis Evaluasi</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Program</th>
                            <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Peserta</th>
                            <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-muted-600">Lulus</th>
                            <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-muted-600">% Kelulusan</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-alt">
                        @forelse($ujianNasional as $un)
                            @php
                                $persenLulus = $un->jumlah_peserta > 0 ? round(($un->jumlah_lulus / $un->jumlah_peserta) * 100, 1) : 0;
                            @endphp
                            <tr class="hover:bg-surface-base">
                                <td class="px-4 py-3 font-semibold text-ink-900">{{ $un->tahunAjaran->nama ?? '—' }}</td>
                                <td class="px-4 py-3 font-semibold text-ink-900">{{ str_replace('_', ' ', $un->jenis) }}</td>
                                <td class="px-4 py-3 text-xs text-muted-600">{{ $un->program_pendidikan ?? 'Kesetaraan' }}</td>
                                <td class="px-4 py-3 text-center font-mono">{{ $un->jumlah_peserta }}</td>
                                <td class="px-4 py-3 text-center font-mono text-status-success font-bold">{{ $un->jumlah_lulus }}</td>
                                <td class="px-4 py-3 text-center font-mono font-bold text-xs text-ink-900">{{ $persenLulus }}%</td>
                                <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                    <button onclick="editUn({{ $un->toJson() }})" class="text-xs font-bold text-muted-600 hover:text-ink-900">Edit</button>
                                    @if($un->dokumen_url)
                                        <a href="{{ asset('storage/'.$un->dokumen_url) }}" target="_blank" class="text-xs text-status-info hover:underline">Daftar</a>
                                    @endif
                                    <form action="{{ route('admin.akreditasi.keuangan.ujian_nasional.hapus', $un) }}" method="POST" onsubmit="return confirm('Hapus data ujian ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-status-danger hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-xs text-muted-400">Belum ada rekap keikutsertaan ujian nasional.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH SUMBER DANA --}}
    <dialog id="modal-sumber" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Sumber Dana Lembaga</h3>
            <form action="{{ route('admin.akreditasi.keuangan.sumber_dana.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Anggaran *</label>
                        <input type="number" name="tahun" value="{{ date('Y') }}" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Sumber *</label>
                        <select name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="pemerintah_pusat">Pemerintah Pusat (BOP Kesetaraan)</option>
                            <option value="pemerintah_daerah">Pemerintah Daerah (APBD)</option>
                            <option value="swadana">Swadana / Iuran Masyarakat</option>
                            <option value="csr">Corporate Social Responsibility (CSR)</option>
                            <option value="hibah">Hibah / Yayasan</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Sumber Dana *</label>
                    <input type="text" name="nama_sumber" placeholder="BOP Kesetaraan Tahap 1..." required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah Nominal (Rp) *</label>
                    <input type="number" name="jumlah" placeholder="75000000" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Keterangan</label>
                    <input type="text" name="keterangan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Upload Dokumen SK / Bukti Transfer</label>
                    <input type="file" name="dokumen" accept=".pdf,.jpg,.png" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-sumber').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT SUMBER DANA --}}
    <dialog id="modal-edit-sumber" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Sumber Dana Lembaga</h3>
            <form id="form-edit-sumber" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Anggaran *</label>
                        <input type="number" id="edit-sd-tahun" name="tahun" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Sumber *</label>
                        <select id="edit-sd-jenis" name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="pemerintah_pusat">Pemerintah Pusat (BOP Kesetaraan)</option>
                            <option value="pemerintah_daerah">Pemerintah Daerah (APBD)</option>
                            <option value="swadana">Swadana / Iuran Masyarakat</option>
                            <option value="csr">Corporate Social Responsibility (CSR)</option>
                            <option value="hibah">Hibah / Yayasan</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Sumber Dana *</label>
                    <input type="text" id="edit-sd-nama" name="nama_sumber" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah Nominal (Rp) *</label>
                    <input type="number" id="edit-sd-jumlah" name="jumlah" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Keterangan</label>
                    <input type="text" id="edit-sd-ket" name="keterangan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Ganti Dokumen SK / Bukti</label>
                    <input type="file" name="dokumen" accept=".pdf,.jpg,.png" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-sumber').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH BUKU KAS --}}
    <dialog id="modal-kas" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Catat Transaksi Buku Kas</h3>
            <form action="{{ route('admin.akreditasi.keuangan.buku_kas.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Transaksi *</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis *</label>
                        <select name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="masuk">Kas Masuk (Penerimaan)</option>
                            <option value="keluar">Kas Keluar (Pengeluaran)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Uraian Transaksi *</label>
                    <textarea name="keterangan" rows="2" required placeholder="Pembelian ATK modul kesetaraan..." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kode Akun / No Bukti</label>
                        <input type="text" name="kode_akun" placeholder="BKM-01 / BKK-01" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Nominal (Rp) *</label>
                        <input type="number" name="jumlah" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Upload Bukti Nota / Kuitansi</label>
                    <input type="file" name="bukti" accept="image/*,.pdf" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan Transaksi</button>
                    <button type="button" onclick="document.getElementById('modal-kas').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT BUKU KAS --}}
    <dialog id="modal-edit-kas" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Transaksi Buku Kas</h3>
            <form id="form-edit-kas" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tanggal Transaksi *</label>
                        <input type="date" id="edit-kas-tgl" name="tanggal" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis *</label>
                        <select id="edit-kas-jenis" name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="masuk">Kas Masuk (Penerimaan)</option>
                            <option value="keluar">Kas Keluar (Pengeluaran)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Uraian Transaksi *</label>
                    <textarea id="edit-kas-ket" name="keterangan" rows="2" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kode Akun / No Bukti</label>
                        <input type="text" id="edit-kas-kode" name="kode_akun" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Nominal (Rp) *</label>
                        <input type="number" id="edit-kas-jumlah" name="jumlah" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Ganti Bukti Nota / Kuitansi</label>
                    <input type="file" name="bukti" accept="image/*,.pdf" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-kas').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH LAPORAN --}}
    <dialog id="modal-laporan" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah LPJ Keuangan</h3>
            <form action="{{ route('admin.akreditasi.keuangan.laporan.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul LPJ *</label>
                    <input type="text" name="judul_laporan" required placeholder="LPJ BOP Kesetaraan Semester Ganjil..." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Periode Mulai *</label>
                        <input type="date" name="periode_mulai" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Periode Selesai *</label>
                        <input type="date" name="periode_selesai" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Pemasukan (Rp)</label>
                        <input type="number" name="total_pemasukan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Pengeluaran (Rp)</label>
                        <input type="number" name="total_pengeluaran" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Saldo Akhir (Rp)</label>
                        <input type="number" name="saldo_akhir" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Dokumen LPJ Keuangan (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.doc,.docx" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-laporan').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT LAPORAN --}}
    <dialog id="modal-edit-laporan" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit LPJ Keuangan</h3>
            <form id="form-edit-laporan" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Judul LPJ *</label>
                    <input type="text" id="edit-lpj-judul" name="judul_laporan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Periode Mulai *</label>
                        <input type="date" id="edit-lpj-mulai" name="periode_mulai" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Periode Selesai *</label>
                        <input type="date" id="edit-lpj-selesai" name="periode_selesai" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Pemasukan (Rp)</label>
                        <input type="number" id="edit-lpj-masuk" name="total_pemasukan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Pengeluaran (Rp)</label>
                        <input type="number" id="edit-lpj-keluar" name="total_pengeluaran" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Saldo Akhir (Rp)</label>
                        <input type="number" id="edit-lpj-saldo" name="saldo_akhir" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Ganti Dokumen LPJ (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.doc,.docx" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-laporan').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH PENGHARGAAN --}}
    <dialog id="modal-penghargaan" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Penghargaan & Prestasi</h3>
            <form action="{{ route('admin.akreditasi.keuangan.penghargaan.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kategori Penerima *</label>
                        <select name="penerima_tipe" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="peserta_didik">Peserta Didik</option>
                            <option value="pendidik">Pendidik / Tutor</option>
                            <option value="tendik">Tenaga Kependidikan</option>
                            <option value="lembaga">Lembaga PKBM</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Penerima</label>
                        <input type="text" name="nama_penerima" placeholder="Nama siswa/guru/lembaga" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Penghargaan / Kejuaraan *</label>
                    <input type="text" name="nama_penghargaan" required placeholder="Juara 1 Lomba Apresiasi GTK PNF..." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Penyelenggara / Pemberi *</label>
                        <input type="text" name="pemberi" required placeholder="Dinas Pendidikan / Kemdikbud" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tingkat *</label>
                        <select name="tingkat" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="lokal">Lokal / Kabupaten</option>
                            <option value="regional">Regional / Provinsi</option>
                            <option value="nasional">Nasional</option>
                            <option value="internasional">Internasional</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Perolehan *</label>
                    <input type="number" name="tahun" value="{{ date('Y') }}" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Upload Sertifikat / Piagam (PDF/Gambar)</label>
                    <input type="file" name="dokumen" accept=".pdf,image/*" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-penghargaan').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT PENGHARGAAN --}}
    <dialog id="modal-edit-penghargaan" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Penghargaan & Prestasi</h3>
            <form id="form-edit-penghargaan" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Kategori Penerima *</label>
                        <select id="edit-pgh-tipe" name="penerima_tipe" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="peserta_didik">Peserta Didik</option>
                            <option value="pendidik">Pendidik / Tutor</option>
                            <option value="tendik">Tenaga Kependidikan</option>
                            <option value="lembaga">Lembaga PKBM</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Penerima</label>
                        <input type="text" id="edit-pgh-penerima" name="nama_penerima" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Nama Penghargaan / Kejuaraan *</label>
                    <input type="text" id="edit-pgh-nama" name="nama_penghargaan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Penyelenggara / Pemberi *</label>
                        <input type="text" id="edit-pgh-pemberi" name="pemberi" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Tingkat *</label>
                        <select id="edit-pgh-tingkat" name="tingkat" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="lokal">Lokal / Kabupaten</option>
                            <option value="regional">Regional / Provinsi</option>
                            <option value="nasional">Nasional</option>
                            <option value="internasional">Internasional</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Perolehan *</label>
                    <input type="number" id="edit-pgh-tahun" name="tahun" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Ganti Sertifikat / Piagam</label>
                    <input type="file" name="dokumen" accept=".pdf,image/*" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-penghargaan').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH UN --}}
    <dialog id="modal-un" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Rekap Ujian / Asesmen</h3>
            <form action="{{ route('admin.akreditasi.keuangan.ujian_nasional.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Ajaran *</label>
                    <select name="tahun_ajaran_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                        @foreach($tahunAjaran as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Evaluasi *</label>
                        <select name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="Asesmen_Nasional">Asesmen Nasional (ANBK)</option>
                            <option value="UNPK">Ujian Pendidikan Kesetaraan (UPK)</option>
                            <option value="Evaluasi_Akhir">Evaluasi Akhir Lembaga</option>
                            <option value="UN">Ujian Nasional</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Program Pendidikan</label>
                        <input type="text" name="program_pendidikan" placeholder="Paket C..." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah Peserta *</label>
                        <input type="number" name="jumlah_peserta" required min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah Lulus *</label>
                        <input type="number" name="jumlah_lulus" required min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Upload Bukti Daftar Peserta & Kelulusan (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.doc,.docx" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-un').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT UN --}}
    <dialog id="modal-edit-un" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Rekap Ujian / Asesmen</h3>
            <form id="form-edit-un" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Tahun Ajaran *</label>
                    <select id="edit-un-ta" name="tahun_ajaran_id" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                        @foreach($tahunAjaran as $ta)
                            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jenis Evaluasi *</label>
                        <select id="edit-un-jenis" name="jenis" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                            <option value="Asesmen_Nasional">Asesmen Nasional (ANBK)</option>
                            <option value="UNPK">Ujian Pendidikan Kesetaraan (UPK)</option>
                            <option value="Evaluasi_Akhir">Evaluasi Akhir Lembaga</option>
                            <option value="UN">Ujian Nasional</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Program Pendidikan</label>
                        <input type="text" id="edit-un-prog" name="program_pendidikan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah Peserta *</label>
                        <input type="number" id="edit-un-peserta" name="jumlah_peserta" required min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase">Jumlah Lulus *</label>
                        <input type="number" id="edit-un-lulus" name="jumlah_lulus" required min="0" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase">Ganti Bukti Daftar Peserta & Kelulusan</label>
                    <input type="file" name="dokumen" accept=".pdf,.doc,.docx" class="mt-1 w-full text-xs text-muted-600">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2 rounded-lg hover:bg-ink-700">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-un').close()" class="px-4 py-2 border border-surface-border text-xs font-semibold text-muted-600 rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    @if(session('sukses'))
        <div x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)"
             class="fixed bottom-6 right-6 z-50 bg-ink-900 text-white text-sm font-semibold px-5 py-3 rounded-lg shadow-xl">
            ✓ {{ session('sukses') }}
        </div>
    @endif

    <script>
        function editSumber(data) {
            document.getElementById('form-edit-sumber').action = '/admin/akreditasi/keuangan/sumber-dana/' + data.id;
            document.getElementById('edit-sd-tahun').value = data.tahun || '';
            document.getElementById('edit-sd-jenis').value = data.jenis || 'pemerintah_pusat';
            document.getElementById('edit-sd-nama').value = data.nama_sumber || '';
            document.getElementById('edit-sd-jumlah').value = data.jumlah || '';
            document.getElementById('edit-sd-ket').value = data.keterangan || '';
            document.getElementById('modal-edit-sumber').showModal();
        }

        function editKas(data) {
            document.getElementById('form-edit-kas').action = '/admin/akreditasi/keuangan/buku-kas/' + data.id;
            document.getElementById('edit-kas-tgl').value = data.tanggal ? data.tanggal.substring(0, 10) : '';
            document.getElementById('edit-kas-jenis').value = data.jenis || 'masuk';
            document.getElementById('edit-kas-ket').value = data.keterangan || '';
            document.getElementById('edit-kas-kode').value = data.kode_akun || '';
            document.getElementById('edit-kas-jumlah').value = data.jumlah || '';
            document.getElementById('modal-edit-kas').showModal();
        }

        function editLaporan(data) {
            document.getElementById('form-edit-laporan').action = '/admin/akreditasi/keuangan/laporan/' + data.id;
            document.getElementById('edit-lpj-judul').value = data.judul_laporan || '';
            document.getElementById('edit-lpj-mulai').value = data.periode_mulai ? data.periode_mulai.substring(0, 10) : '';
            document.getElementById('edit-lpj-selesai').value = data.periode_selesai ? data.periode_selesai.substring(0, 10) : '';
            document.getElementById('edit-lpj-masuk').value = data.total_pemasukan || '';
            document.getElementById('edit-lpj-keluar').value = data.total_pengeluaran || '';
            document.getElementById('edit-lpj-saldo').value = data.saldo_akhir || '';
            document.getElementById('modal-edit-laporan').showModal();
        }

        function editPenghargaan(data) {
            document.getElementById('form-edit-penghargaan').action = '/admin/akreditasi/keuangan/penghargaan/' + data.id;
            document.getElementById('edit-pgh-tipe').value = data.penerima_tipe || 'lembaga';
            document.getElementById('edit-pgh-penerima').value = data.nama_penerima || '';
            document.getElementById('edit-pgh-nama').value = data.nama_penghargaan || '';
            document.getElementById('edit-pgh-pemberi').value = data.pemberi || '';
            document.getElementById('edit-pgh-tingkat').value = data.tingkat || 'nasional';
            document.getElementById('edit-pgh-tahun').value = data.tahun || '';
            document.getElementById('modal-edit-penghargaan').showModal();
        }

        function editUn(data) {
            document.getElementById('form-edit-un').action = '/admin/akreditasi/keuangan/ujian-nasional/' + data.id;
            document.getElementById('edit-un-ta').value = data.tahun_ajaran_id || '';
            document.getElementById('edit-un-jenis').value = data.jenis || 'Asesmen_Nasional';
            document.getElementById('edit-un-prog').value = data.program_pendidikan || '';
            document.getElementById('edit-un-peserta').value = data.jumlah_peserta || 0;
            document.getElementById('edit-un-lulus').value = data.jumlah_lulus || 0;
            document.getElementById('modal-edit-un').showModal();
        }
    </script>
@endsection

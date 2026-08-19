@extends('layouts.admin')

@section('judul_halaman', 'Sarana & Prasarana')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-[#111111]">Akreditasi</a>
        <span>/</span>
        <span class="font-medium text-[#111111]">Sarana & Prasarana</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-serif italic text-[#111111]">Sarana & Prasarana</h1>
            <p class="text-xs text-[#787774] mt-1">Standar 5 BAN-PNF (Butir 24–29: Inventaris Peralatan, Bahan Ajar, Ruangan, & Status Gedung)</p>
        </div>
    </div>

    {{-- Ringkasan Metrik --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-[#EAEAEA] rounded-lg p-4">
            <div class="text-xs text-[#787774] uppercase font-bold tracking-wider">Total Alat</div>
            <div class="text-2xl font-bold font-mono text-[#111111] mt-1">{{ $statistik['total_peralatan'] }} <span class="text-xs font-normal text-[#346538]">({{ $statistik['kondisi_baik'] }} baik)</span></div>
        </div>
        <div class="bg-white border border-[#EAEAEA] rounded-lg p-4">
            <div class="text-xs text-[#787774] uppercase font-bold tracking-wider">Judul Bahan Ajar</div>
            <div class="text-2xl font-bold font-mono text-[#111111] mt-1">{{ $statistik['total_bahan_ajar'] }}</div>
        </div>
        <div class="bg-white border border-[#EAEAEA] rounded-lg p-4">
            <div class="text-xs text-[#787774] uppercase font-bold tracking-wider">Total Ruangan</div>
            <div class="text-2xl font-bold font-mono text-[#111111] mt-1">{{ $statistik['total_ruangan'] }}</div>
        </div>
        <div class="bg-white border border-[#EAEAEA] rounded-lg p-4">
            <div class="text-xs text-[#787774] uppercase font-bold tracking-wider">Total Luas Ruangan</div>
            <div class="text-2xl font-bold font-mono text-[#111111] mt-1">{{ $statistik['total_luas_m2'] }} <span class="text-xs font-normal text-[#787774]">m²</span></div>
        </div>
    </div>

    {{-- Status Kepatuhan & Checklist Standar 5 (Sarpras) --}}
    @php
        $cekSarpras = [
            ['nama' => 'Peralatan Pembelajaran', 'status' => \App\Models\InventarisPeralatan::where('jenis', 'pembelajaran')->exists(), 'tab' => 'inventaris'],
            ['nama' => 'Peralatan Praktik / Vokasi', 'status' => \App\Models\InventarisPeralatan::where('jenis', 'praktik')->exists(), 'tab' => 'inventaris'],
            ['nama' => 'Bahan Ajar & Modul (≥5 judul)', 'status' => \App\Models\BahanAjar::count() >= 5, 'tab' => 'bahan_ajar'],
            ['nama' => 'Ruang Teori & Praktik', 'status' => \App\Models\Ruangan::exists(), 'tab' => 'ruangan'],
            ['nama' => 'Status Kepemilikan Gedung (SHM)', 'status' => \App\Models\KepemilikanGedung::exists(), 'tab' => 'gedung'],
        ];
        $totalCekSarpras = count($cekSarpras);
        $terpenuhiCekSarpras = collect($cekSarpras)->where('status', true)->count();
        $persenCekSarpras = round(($terpenuhiCekSarpras / $totalCekSarpras) * 100);
    @endphp

    <div class="bg-white border border-[#EAEAEA] rounded-2xl p-5 mb-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full {{ $persenCekSarpras === 100 ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                    Checklist Kepatuhan Standar 5 (Sarana & Prasarana)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Pemantauan inventaris peralatan praktik, bahan ajar, ruangan belajar, dan bukti kepemilikan gedung</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-mono font-bold px-3 py-1 rounded-full {{ $persenCekSarpras >= 90 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                    {{ $terpenuhiCekSarpras }}/{{ $totalCekSarpras }} Terpenuhi ({{ $persenCekSarpras }}%)
                </span>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
            @foreach($cekSarpras as $item)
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

    <div x-data="{ tab: 'inventaris' }" class="space-y-6">
        {{-- Tabs --}}
        <div class="flex border-b border-[#EAEAEA] gap-2 overflow-x-auto pb-px">
            <button @click="tab = 'inventaris'" :class="tab === 'inventaris' ? 'border-[#111111] text-[#111111] font-bold' : 'border-transparent text-[#787774] hover:text-[#111111]'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Inventaris Peralatan (Butir 24, 27)
            </button>
            <button @click="tab = 'bahan'" :class="tab === 'bahan' ? 'border-[#111111] text-[#111111] font-bold' : 'border-transparent text-[#787774] hover:text-[#111111]'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Bahan Ajar & Modul (Butir 25, 26)
            </button>
            <button @click="tab = 'ruangan'" :class="tab === 'ruangan' ? 'border-[#111111] text-[#111111] font-bold' : 'border-transparent text-[#787774] hover:text-[#111111]'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Ruangan Lembaga (Butir 28)
            </button>
            <button @click="tab = 'gedung'" :class="tab === 'gedung' ? 'border-[#111111] text-[#111111] font-bold' : 'border-transparent text-[#787774] hover:text-[#111111]'"
                class="px-4 py-2.5 text-xs border-b-2 transition-colors whitespace-nowrap">
                Kepemilikan Gedung (Butir 29)
            </button>
        </div>

        {{-- TAB 1: INVENTARIS --}}
        <div x-show="tab === 'inventaris'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-[#787774]">Daftar peralatan pembelajaran teori & praktik</span>
                <button onclick="document.getElementById('modal-inventaris').showModal()"
                    class="px-3 py-1.5 bg-[#111111] text-white text-xs font-bold rounded-lg hover:bg-[#333333]">
                    + Tambah Peralatan
                </button>
            </div>
            <div class="bg-white border border-[#EAEAEA] rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-[#F9F9F8] border-b border-[#EAEAEA]">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Nama Alat</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Jenis</th>
                            <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Jumlah</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Kondisi</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Pengadaan</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F1F0]">
                        @forelse($inventaris as $inv)
                            <tr class="hover:bg-[#FBFBFA]">
                                <td class="px-4 py-3 font-semibold text-[#111111]">
                                    {{ $inv->nama_alat }}
                                    @if($inv->kode_alat)<span class="text-xs font-mono text-[#787774] block">{{ $inv->kode_alat }}</span>@endif
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $inv->jenis === 'praktik' ? 'bg-[#EDE9FE] text-[#6D28D9]' : 'bg-[#E1F3FE] text-[#1F6C9F]' }}">
                                        {{ ucfirst($inv->jenis) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center font-mono font-bold">{{ $inv->jumlah }}</td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $inv->kondisi === 'baik' ? 'bg-[#EDF3EC] text-[#346538]' : 'bg-[#FEE2E2] text-[#C0392B]' }}">
                                        {{ ucfirst(str_replace('_', ' ', $inv->kondisi)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-[#787774]">{{ $inv->sumber_pengadaan ?? '—' }} ({{ $inv->tahun_pengadaan ?? '-' }})</td>
                                <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                    <button onclick="editInventaris({{ $inv->toJson() }})" class="text-xs font-bold text-[#787774] hover:text-[#111111]">Edit</button>
                                    <form action="{{ route('admin.akreditasi.sarpras.inventaris.hapus', $inv) }}" method="POST" onsubmit="return confirm('Hapus peralatan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-[#C0392B] hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-[#A09F9C]">Belum ada peralatan terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $inventaris->links() }}
        </div>

        {{-- TAB 2: BAHAN AJAR --}}
        <div x-show="tab === 'bahan'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-[#787774]">Daftar buku teks, modul pembelajaran, dan LKS (Butir 25, 26)</span>
                <button onclick="document.getElementById('modal-bahan').showModal()"
                    class="px-3 py-1.5 bg-[#111111] text-white text-xs font-bold rounded-lg hover:bg-[#333333]">
                    + Tambah Bahan Ajar
                </button>
            </div>
            <div class="bg-white border border-[#EAEAEA] rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-[#F9F9F8] border-b border-[#EAEAEA]">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Judul Bahan Ajar</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Mapel</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Jenis</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Pengarang / Penerbit</th>
                            <th class="text-center px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Eks.</th>
                            <th class="text-left px-4 py-3 text-[10px] font-bold uppercase text-[#787774]">Berkas</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F1F0]">
                        @forelse($bahanAjar as $b)
                            <tr class="hover:bg-[#FBFBFA]">
                                <td class="px-4 py-3 font-semibold text-[#111111]">{{ $b->judul }}</td>
                                <td class="px-4 py-3 text-xs text-[#787774]">{{ $b->mataPelajaran->nama ?? 'Umum' }}</td>
                                <td class="px-4 py-3 text-xs"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#F1F1F0] text-[#787774]">{{ ucfirst($b->jenis) }}</span></td>
                                <td class="px-4 py-3 text-xs text-[#787774]">{{ $b->pengarang ?? '—' }} ({{ $b->penerbit ?? '-' }})</td>
                                <td class="px-4 py-3 text-center font-mono">{{ $b->jumlah_eksemplar }}</td>
                                <td class="px-4 py-3">
                                    @if($b->dokumen_url)
                                        <a href="{{ asset('storage/'.$b->dokumen_url) }}" target="_blank" class="text-xs text-[#1F6C9F] hover:underline">Unduh</a>
                                    @else
                                        <span class="text-xs text-[#A09F9C]">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                    <button onclick="editBahanAjar({{ $b->toJson() }})" class="text-xs font-bold text-[#787774] hover:text-[#111111]">Edit</button>
                                    <form action="{{ route('admin.akreditasi.sarpras.bahan_ajar.hapus', $b) }}" method="POST" onsubmit="return confirm('Hapus bahan ajar ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-[#C0392B] hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-xs text-[#A09F9C]">Belum ada bahan ajar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $bahanAjar->links() }}
        </div>

        {{-- TAB 3: RUANGAN --}}
        <div x-show="tab === 'ruangan'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-[#787774]">Kondisi dan ketersediaan ruangan (Butir 28)</span>
                <button onclick="document.getElementById('modal-ruangan').showModal()"
                    class="px-3 py-1.5 bg-[#111111] text-white text-xs font-bold rounded-lg hover:bg-[#333333]">
                    + Tambah Ruangan
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($ruangan as $rng)
                    <div class="bg-white border border-[#EAEAEA] rounded-lg p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-bold text-sm text-[#111111]">{{ $rng->nama_ruangan }}</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#F1F1F0] text-[#787774]">{{ ucfirst($rng->jenis) }}</span>
                        </div>
                        <div class="space-y-1 text-xs text-[#787774] mb-4">
                            <div><span class="font-semibold text-[#111111]">Luas:</span> {{ $rng->luas_m2 ?? '—' }} m²</div>
                            <div><span class="font-semibold text-[#111111]">Kapasitas:</span> {{ $rng->kapasitas ?? '—' }} orang</div>
                            <div><span class="font-semibold text-[#111111]">Kondisi:</span> <span class="font-bold text-[#346538]">{{ ucfirst($rng->kondisi) }}</span></div>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="editRuangan({{ $rng->toJson() }})" class="flex-1 text-center text-xs font-bold text-[#787774] border border-[#EAEAEA] rounded-lg py-1.5 hover:bg-[#F5F5F4]">Edit</button>
                            <form action="{{ route('admin.akreditasi.sarpras.ruangan.hapus', $rng) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus ruangan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full text-xs font-bold text-[#C0392B] border border-[#FECACA] rounded-lg py-1.5 hover:bg-[#FEE2E2]">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-dashed border-[#EAEAEA] rounded-lg p-8 text-center text-xs text-[#A09F9C]">
                        Belum ada ruangan terdaftar.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TAB 4: KEPEMILIKAN GEDUNG --}}
        <div x-show="tab === 'gedung'" class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-[#787774]">Status kepemilikan lahan dan gedung PKBM (Butir 29)</span>
                <button onclick="document.getElementById('modal-gedung').showModal()"
                    class="px-3 py-1.5 bg-[#111111] text-white text-xs font-bold rounded-lg hover:bg-[#333333]">
                    + Tambah Gedung / Lahan
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($gedung as $gd)
                    <div class="bg-white border border-[#EAEAEA] rounded-lg p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-bold text-sm text-[#111111]">{{ $gd->nama_gedung }}</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#EDF3EC] text-[#346538]">{{ ucfirst(str_replace('_', ' ', $gd->status)) }}</span>
                        </div>
                        <p class="text-xs text-[#787774] mb-3">{{ $gd->alamat ?? 'Alamat lembaga' }}</p>
                        <div class="space-y-1 text-xs text-[#787774] mb-4">
                            <div><span class="font-semibold text-[#111111]">Luas Tanah:</span> {{ $gd->luas_tanah_m2 ?? '-' }} m² | <span class="font-semibold text-[#111111]">Bangunan:</span> {{ $gd->luas_bangunan_m2 ?? '-' }} m²</div>
                            @if($gd->nomor_sertifikat)<div><span class="font-semibold text-[#111111]">No. Sertifikat:</span> {{ $gd->nomor_sertifikat }}</div>@endif
                        </div>
                        <div class="flex gap-2">
                            <button onclick="editGedung({{ $gd->toJson() }})" class="flex-1 text-center text-xs font-bold text-[#787774] border border-[#EAEAEA] rounded-lg py-1.5 hover:bg-[#F5F5F4]">Edit</button>
                            @if($gd->dokumen_url)
                                <a href="{{ asset('storage/'.$gd->dokumen_url) }}" target="_blank" class="flex-1 text-center text-xs font-bold text-[#1F6C9F] border border-[#BFDBFE] rounded-lg py-1.5 hover:bg-[#EFF6FF]">Bukti</a>
                            @endif
                            <form action="{{ route('admin.akreditasi.sarpras.gedung.hapus', $gd) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus data gedung ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full text-xs font-bold text-[#C0392B] border border-[#FECACA] rounded-lg py-1.5 hover:bg-[#FEE2E2]">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-dashed border-[#EAEAEA] rounded-lg p-8 text-center text-xs text-[#A09F9C]">
                        Belum ada data kepemilikan gedung / lahan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH INVENTARIS --}}
    <dialog id="modal-inventaris" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Tambah Inventaris Peralatan</h3>
            <form action="{{ route('admin.akreditasi.sarpras.inventaris.simpan') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Nama Peralatan *</label>
                    <input type="text" name="nama_alat" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Kode Alat</label>
                        <input type="text" name="kode_alat" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Jenis *</label>
                        <select name="jenis" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                            <option value="pembelajaran">Pembelajaran Teori (Butir 24)</option>
                            <option value="praktik">Peralatan Praktik (Butir 27)</option>
                            <option value="kantor">Kantor / Administrasi</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Jumlah *</label>
                        <input type="number" name="jumlah" value="1" min="1" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Kondisi *</label>
                        <select name="kondisi" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                            <option value="baik">Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Tahun Pengadaan</label>
                        <input type="number" name="tahun_pengadaan" value="{{ date('Y') }}" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Sumber</label>
                        <input type="text" name="sumber_pengadaan" placeholder="APBN/BOP/Swadana" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2 rounded-lg hover:bg-[#333333]">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-inventaris').close()" class="px-4 py-2 border border-[#EAEAEA] text-xs font-semibold text-[#787774] rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT INVENTARIS --}}
    <dialog id="modal-edit-inventaris" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Edit Inventaris Peralatan</h3>
            <form id="form-edit-inventaris" method="POST" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Nama Peralatan *</label>
                    <input type="text" id="edit-inv-nama" name="nama_alat" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Kode Alat</label>
                        <input type="text" id="edit-inv-kode" name="kode_alat" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Jenis *</label>
                        <select id="edit-inv-jenis" name="jenis" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                            <option value="pembelajaran">Pembelajaran Teori (Butir 24)</option>
                            <option value="praktik">Peralatan Praktik (Butir 27)</option>
                            <option value="kantor">Kantor / Administrasi</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Jumlah *</label>
                        <input type="number" id="edit-inv-jumlah" name="jumlah" min="1" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Kondisi *</label>
                        <select id="edit-inv-kondisi" name="kondisi" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                            <option value="baik">Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Tahun Pengadaan</label>
                        <input type="number" id="edit-inv-tahun" name="tahun_pengadaan" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Sumber</label>
                        <input type="text" id="edit-inv-sumber" name="sumber_pengadaan" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2 rounded-lg hover:bg-[#333333]">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-inventaris').close()" class="px-4 py-2 border border-[#EAEAEA] text-xs font-semibold text-[#787774] rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH BAHAN AJAR --}}
    <dialog id="modal-bahan" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Tambah Bahan Ajar / Modul</h3>
            <form action="{{ route('admin.akreditasi.sarpras.bahan_ajar.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Judul Bahan Ajar *</label>
                    <input type="text" name="judul" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Jenis</label>
                        <select name="jenis" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                            <option value="buku">Buku Teks</option>
                            <option value="modul">Modul Pembelajaran</option>
                            <option value="lks">LKS</option>
                            <option value="digital">Bahan Ajar Digital</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Jumlah Eksemplar</label>
                        <input type="number" name="jumlah_eksemplar" value="1" min="1" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Pengarang</label>
                        <input type="text" name="pengarang" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Penerbit</label>
                        <input type="text" name="penerbit" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Upload Berkas / Sampul</label>
                    <input type="file" name="file_dokumen" class="mt-1 w-full text-xs text-[#787774]">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2 rounded-lg hover:bg-[#333333]">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-bahan').close()" class="px-4 py-2 border border-[#EAEAEA] text-xs font-semibold text-[#787774] rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT BAHAN AJAR --}}
    <dialog id="modal-edit-bahan" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Edit Bahan Ajar / Modul</h3>
            <form id="form-edit-bahan" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Judul Bahan Ajar *</label>
                    <input type="text" id="edit-b-judul" name="judul" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Jenis</label>
                        <select id="edit-b-jenis" name="jenis" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                            <option value="buku">Buku Teks</option>
                            <option value="modul">Modul Pembelajaran</option>
                            <option value="lks">LKS</option>
                            <option value="digital">Bahan Ajar Digital</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Jumlah Eksemplar</label>
                        <input type="number" id="edit-b-jumlah" name="jumlah_eksemplar" min="1" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Pengarang</label>
                        <input type="text" id="edit-b-pengarang" name="pengarang" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Penerbit</label>
                        <input type="text" id="edit-b-penerbit" name="penerbit" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Ganti Berkas / Sampul</label>
                    <input type="file" name="file_dokumen" class="mt-1 w-full text-xs text-[#787774]">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2 rounded-lg hover:bg-[#333333]">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-bahan').close()" class="px-4 py-2 border border-[#EAEAEA] text-xs font-semibold text-[#787774] rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH RUANGAN --}}
    <dialog id="modal-ruangan" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Tambah Ruangan</h3>
            <form action="{{ route('admin.akreditasi.sarpras.ruangan.simpan') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Nama Ruangan *</label>
                    <input type="text" name="nama_ruangan" placeholder="Ruang Belajar Paket C..." required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Jenis</label>
                        <select name="jenis" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                            <option value="belajar">Ruang Belajar / Kelas</option>
                            <option value="kantor">Ruang Kantor / Pimpinan</option>
                            <option value="praktik">Ruang Praktik / Komputer</option>
                            <option value="perpustakaan">Perpustakaan / TBM</option>
                            <option value="toilet">Toilet</option>
                            <option value="gudang">Gudang</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Kondisi</label>
                        <select name="kondisi" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                            <option value="baik">Baik</option>
                            <option value="cukup">Cukup</option>
                            <option value="kurang">Kurang</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Luas (m²)</label>
                        <input type="number" step="0.1" name="luas_m2" placeholder="48" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Kapasitas (Orang)</label>
                        <input type="number" name="kapasitas" placeholder="30" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2 rounded-lg hover:bg-[#333333]">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-ruangan').close()" class="px-4 py-2 border border-[#EAEAEA] text-xs font-semibold text-[#787774] rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT RUANGAN --}}
    <dialog id="modal-edit-ruangan" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Edit Ruangan</h3>
            <form id="form-edit-ruangan" method="POST" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Nama Ruangan *</label>
                    <input type="text" id="edit-rng-nama" name="nama_ruangan" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Jenis</label>
                        <select id="edit-rng-jenis" name="jenis" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                            <option value="belajar">Ruang Belajar / Kelas</option>
                            <option value="kantor">Ruang Kantor / Pimpinan</option>
                            <option value="praktik">Ruang Praktik / Komputer</option>
                            <option value="perpustakaan">Perpustakaan / TBM</option>
                            <option value="toilet">Toilet</option>
                            <option value="gudang">Gudang</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Kondisi</label>
                        <select id="edit-rng-kondisi" name="kondisi" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                            <option value="baik">Baik</option>
                            <option value="cukup">Cukup</option>
                            <option value="kurang">Kurang</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Luas (m²)</label>
                        <input type="number" step="0.1" id="edit-rng-luas" name="luas_m2" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Kapasitas (Orang)</label>
                        <input type="number" id="edit-rng-kapasitas" name="kapasitas" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2 rounded-lg hover:bg-[#333333]">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-ruangan').close()" class="px-4 py-2 border border-[#EAEAEA] text-xs font-semibold text-[#787774] rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL TAMBAH GEDUNG --}}
    <dialog id="modal-gedung" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Tambah Kepemilikan Gedung / Lahan</h3>
            <form action="{{ route('admin.akreditasi.sarpras.gedung.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Nama Gedung / Lokasi *</label>
                    <input type="text" name="nama_gedung" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Status Kepemilikan *</label>
                    <select name="status" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                        <option value="milik_sendiri">Milik Sendiri</option>
                        <option value="pemerintah">Pemerintah</option>
                        <option value="sewa">Sewa</option>
                        <option value="pinjam">Pinjam Pakai</option>
                        <option value="wakaf">Wakaf</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Luas Tanah (m²)</label>
                        <input type="number" step="0.1" name="luas_tanah_m2" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Luas Bangunan (m²)</label>
                        <input type="number" step="0.1" name="luas_bangunan_m2" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Nomor Sertifikat / Akta</label>
                    <input type="text" name="nomor_sertifikat" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Upload Bukti Sertifikat / Surat (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.jpg,.png" class="mt-1 w-full text-xs text-[#787774]">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2 rounded-lg hover:bg-[#333333]">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-gedung').close()" class="px-4 py-2 border border-[#EAEAEA] text-xs font-semibold text-[#787774] rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT GEDUNG --}}
    <dialog id="modal-edit-gedung" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Edit Kepemilikan Gedung / Lahan</h3>
            <form id="form-edit-gedung" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Nama Gedung / Lokasi *</label>
                    <input type="text" id="edit-gd-nama" name="nama_gedung" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Status Kepemilikan *</label>
                    <select id="edit-gd-status" name="status" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                        <option value="milik_sendiri">Milik Sendiri</option>
                        <option value="pemerintah">Pemerintah</option>
                        <option value="sewa">Sewa</option>
                        <option value="pinjam">Pinjam Pakai</option>
                        <option value="wakaf">Wakaf</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Luas Tanah (m²)</label>
                        <input type="number" step="0.1" id="edit-gd-tanah" name="luas_tanah_m2" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase">Luas Bangunan (m²)</label>
                        <input type="number" step="0.1" id="edit-gd-bangunan" name="luas_bangunan_m2" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Nomor Sertifikat / Akta</label>
                    <input type="text" id="edit-gd-nomor" name="nomor_sertifikat" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase">Ganti Bukti Dokumen (PDF)</label>
                    <input type="file" name="dokumen" accept=".pdf,.jpg,.png" class="mt-1 w-full text-xs text-[#787774]">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2 rounded-lg hover:bg-[#333333]">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit-gedung').close()" class="px-4 py-2 border border-[#EAEAEA] text-xs font-semibold text-[#787774] rounded-lg">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    @if(session('sukses'))
        <div x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)"
             class="fixed bottom-6 right-6 z-50 bg-[#111111] text-white text-sm font-semibold px-5 py-3 rounded-lg shadow-xl">
            ✓ {{ session('sukses') }}
        </div>
    @endif

    <script>
        function editInventaris(data) {
            document.getElementById('form-edit-inventaris').action = '/admin/akreditasi/sarpras/inventaris/' + data.id;
            document.getElementById('edit-inv-nama').value = data.nama_alat || '';
            document.getElementById('edit-inv-kode').value = data.kode_alat || '';
            document.getElementById('edit-inv-jenis').value = data.jenis || 'pembelajaran';
            document.getElementById('edit-inv-jumlah').value = data.jumlah || 1;
            document.getElementById('edit-inv-kondisi').value = data.kondisi || 'baik';
            document.getElementById('edit-inv-tahun').value = data.tahun_pengadaan || '';
            document.getElementById('edit-inv-sumber').value = data.sumber_pengadaan || '';
            document.getElementById('modal-edit-inventaris').showModal();
        }

        function editBahanAjar(data) {
            document.getElementById('form-edit-bahan').action = '/admin/akreditasi/sarpras/bahan-ajar/' + data.id;
            document.getElementById('edit-b-judul').value = data.judul || '';
            document.getElementById('edit-b-jenis').value = data.jenis || 'buku';
            document.getElementById('edit-b-jumlah').value = data.jumlah_eksemplar || 1;
            document.getElementById('edit-b-pengarang').value = data.pengarang || '';
            document.getElementById('edit-b-penerbit').value = data.penerbit || '';
            document.getElementById('modal-edit-bahan').showModal();
        }

        function editRuangan(data) {
            document.getElementById('form-edit-ruangan').action = '/admin/akreditasi/sarpras/ruangan/' + data.id;
            document.getElementById('edit-rng-nama').value = data.nama_ruangan || '';
            document.getElementById('edit-rng-jenis').value = data.jenis || 'belajar';
            document.getElementById('edit-rng-kondisi').value = data.kondisi || 'baik';
            document.getElementById('edit-rng-luas').value = data.luas_m2 || '';
            document.getElementById('edit-rng-kapasitas').value = data.kapasitas || '';
            document.getElementById('modal-edit-ruangan').showModal();
        }

        function editGedung(data) {
            document.getElementById('form-edit-gedung').action = '/admin/akreditasi/sarpras/gedung/' + data.id;
            document.getElementById('edit-gd-nama').value = data.nama_gedung || '';
            document.getElementById('edit-gd-status').value = data.status || 'milik_sendiri';
            document.getElementById('edit-gd-tanah').value = data.luas_tanah_m2 || '';
            document.getElementById('edit-gd-bangunan').value = data.luas_bangunan_m2 || '';
            document.getElementById('edit-gd-nomor').value = data.nomor_sertifikat || '';
            document.getElementById('modal-edit-gedung').showModal();
        }
    </script>
@endsection

{{-- PARTIAL TAB 1: REKAP PER MURID (SEMESTER 3 BLN 50/25/25 & SPP 6 BLN) --}}
<div class="bg-white border border-slate-200 rounded-3xl shadow-xs overflow-hidden">
    {{-- Desktop Table --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-600">
                <tr>
                    <th class="px-5 py-3.5">Murid &amp; Status Akun</th>
                    <th class="px-4 py-3.5">Tagihan Semester (3 Bln: 50/25/25)</th>
                    <th class="px-4 py-3.5">Tagihan SPP (6 Bln)</th>
                    <th class="px-4 py-3.5 text-right">Terbayar / Sisa</th>
                    <th class="px-4 py-3.5 text-right">Tunggakan</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rekapMurid as $row)
                    @php
                        $m = $row['murid'];
                        $rSem = $row['rincian_semester_3bln'] ?? null;
                        $rSpp = $row['rincian_spp_6bln'] ?? null;
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5">
                            <a href="{{ route('admin.keuangan.tagihan.detail_murid', $m->id) }}" class="font-bold text-slate-900 hover:text-navy-800 hover:underline">
                                {{ $m->nama_lengkap }}
                            </a>
                            <div class="text-[11px] text-slate-500 mt-0.5">{{ $m->program_pendidikan }} (Kls {{ $m->tingkat_kelas ?? '-' }}) | Wali: {{ $m->wali?->nama ?? '-' }}</div>
                            <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                @if($row['sedang_ditangguhkan'])
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditangguhkan</span>
                                @elseif($row['sedang_dispensasi'])
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Dispensasi</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                @endif
                                @if($row['menunggu_count'] > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">{{ $row['menunggu_count'] }} Bukti Baru</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            @if($rSem)
                                <div class="font-bold text-slate-900">{{ $rSem['bulan_lunas'] }}/{{ $rSem['total_bulan_aktif'] }} Angsuran Lunas</div>
                                <div class="flex items-center gap-1 mt-1">
                                    @foreach($rSem['daftar_bulan'] as $b)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold {{ $b['status_visual'] === 'lunas' ? 'bg-emerald-100 text-emerald-800' : ($b['status_visual'] === 'menunggak' ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-600') }}" title="{{ $b['nama_bulan'] }}: {{ $b['label_visual'] }}">
                                            {{ (int) ($b['persentase_angsuran'] ?? 0) }}%
                                        </span>
                                    @endforeach
                                </div>
                                <div class="text-[10px] font-mono text-slate-500 mt-0.5">Sisa Rp {{ number_format($rSem['sisa_semester'], 0, ',', '.') }}</div>
                            @else
                                <span class="text-slate-400">Belum ada</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            @if($rSpp)
                                <div class="font-bold text-slate-900">{{ $rSpp['bulan_lunas'] }}/{{ $rSpp['total_bulan_aktif'] }} Bulan Lunas</div>
                                <div class="flex items-center gap-0.5 mt-1">
                                    @foreach($rSpp['daftar_bulan'] as $b)
                                        <span class="w-4 h-2 rounded-xs {{ $b['status_visual'] === 'lunas' ? 'bg-emerald-500' : ($b['status_visual'] === 'menunggak' ? 'bg-rose-500' : ($b['status_visual'] === 'menunggu_konfirmasi' ? 'bg-amber-400' : 'bg-slate-200')) }}" title="{{ $b['nama_bulan'] }}: {{ $b['label_visual'] }}"></span>
                                    @endforeach
                                </div>
                                <div class="text-[10px] font-mono text-slate-500 mt-0.5">Sisa Rp {{ number_format($rSpp['sisa_semester'], 0, ',', '.') }}</div>
                            @else
                                <span class="text-slate-400">Belum ada</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right font-mono">
                            <div class="font-bold text-emerald-700">Rp {{ number_format($row['total_terbayar'], 0, ',', '.') }}</div>
                            <div class="text-[11px] text-slate-500">Sisa Rp {{ number_format($row['sisa_kewajiban'], 0, ',', '.') }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-right font-mono font-bold {{ $row['tunggakan_berjalan'] > 0 ? 'text-rose-700' : 'text-slate-400' }}">
                            Rp {{ number_format($row['tunggakan_berjalan'], 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.detail_murid', $m->id) }}" varian="primary" ukuran="xs" ikon="eye">
                                    Buku Tagihan
                                </x-komponen.ui.tombol>
                                @if($row['sedang_ditangguhkan'])
                                    <x-komponen.ui.tombol varian="amber" ukuran="xs" ikon="unlock" @click="bukaDispensasi(@js($m->nama_lengkap), @js(route('admin.keuangan.tagihan.dispensasi.store', $m->id)))">
                                        Dispensasi
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">Belum ada murid dengan tagihan yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards (Mandatory Table-to-Card) --}}
    <div class="block md:hidden divide-y divide-slate-100">
        @forelse($rekapMurid as $row)
            @php
                $m = $row['murid'];
                $rSem = $row['rincian_semester_3bln'] ?? null;
                $rSpp = $row['rincian_spp_6bln'] ?? null;
            @endphp
            <div class="p-4 space-y-3 text-xs">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <h4 class="text-sm font-bold text-slate-900">{{ $m->nama_lengkap }}</h4>
                        <p class="text-[11px] text-slate-500">{{ $m->program_pendidikan }} (Kls {{ $m->tingkat_kelas ?? '-' }})</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ $row['sedang_ditangguhkan'] ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($row['tunggakan_berjalan'] > 0 ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200') }}">
                        {{ $row['sedang_ditangguhkan'] ? 'Ditangguhkan' : ($row['tunggakan_berjalan'] > 0 ? 'Menunggak' : 'Aktif') }}
                    </span>
                </div>
                <div class="grid grid-cols-2 gap-2 p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Semester (3 Bln)</span>
                        <span class="font-bold text-slate-900">{{ $rSem ? $rSem['bulan_lunas'] . '/' . $rSem['total_bulan_aktif'] . ' Lunas' : '-' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">SPP (6 Bln)</span>
                        <span class="font-bold text-slate-900">{{ $rSpp ? $rSpp['bulan_lunas'] . '/' . $rSpp['total_bulan_aktif'] . ' Lunas' : '-' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Sisa Kewajiban</span>
                        <span class="font-mono font-bold text-slate-900">Rp {{ number_format($row['sisa_kewajiban'], 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Tunggakan</span>
                        <span class="font-mono font-bold {{ $row['tunggakan_berjalan'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($row['tunggakan_berjalan'], 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                    <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.detail_murid', $m->id) }}" varian="primary" ukuran="md" ikon="eye" kelas="w-full">
                        Buka Buku Tagihan
                    </x-komponen.ui.tombol>
                    @if($row['sedang_ditangguhkan'])
                        <x-komponen.ui.tombol varian="amber" ukuran="md" ikon="unlock" kelas="w-full" @click="bukaDispensasi(@js($m->nama_lengkap), @js(route('admin.keuangan.tagihan.dispensasi.store', $m->id)))">
                            Beri Dispensasi
                        </x-komponen.ui.tombol>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-xs text-slate-400">Belum ada murid tertagih yang cocok dengan filter.</div>
        @endforelse
    </div>

    @if($rekapMurid->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $rekapMurid->links() }}</div>
    @endif
</div>

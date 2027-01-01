{{-- PARTIAL TAB 3: RINCIAN POS TAGIHAN & RIWAYAT LEDGER --}}
<div class="bg-white border border-slate-200 rounded-3xl shadow-xs overflow-hidden">
    {{-- Desktop Table --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-600">
                <tr>
                    <th class="px-5 py-3.5">Nomor &amp; Murid</th>
                    <th class="px-4 py-3.5">Pos &amp; Jenis Paket</th>
                    <th class="px-4 py-3.5">Jatuh Tempo</th>
                    <th class="px-4 py-3.5 text-right">Tagihan</th>
                    <th class="px-4 py-3.5 text-right">Sisa</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($daftarTagihan as $t)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3">
                            <div class="font-bold text-slate-900">{{ $t->murid?->nama_lengkap ?? '-' }}</div>
                            <div class="text-[11px] font-mono text-slate-500">{{ $t->nomor_tagihan }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-slate-900">{{ $t->judul_tagihan }}</div>
                            <div class="text-[10px] text-slate-500">
                                {{ $t->paketTahunan?->label_jenis_paket ?? 'Tagihan Personal' }}
                                @if($t->persentase_angsuran)
                                    ({{ (int) $t->persentase_angsuran }}%)
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 font-mono text-slate-700">{{ $t->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-3 text-right font-mono">Rp {{ number_format((float) $t->nominal_tagihan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-mono font-bold {{ $t->sisa_tagihan > 0 ? 'text-rose-700' : 'text-emerald-700' }}">
                            Rp {{ number_format((float) $t->sisa_tagihan, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $t->status === 'lunas' ? 'bg-emerald-50 text-emerald-700' : ($t->status === 'menunggu_konfirmasi' ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-700') }}">
                                {{ $t->label_status }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.detail_murid', $t->murid_id ?? $t->peserta_didik_id) }}" varian="secondary" ukuran="xs" ikon="eye">
                                    Detail
                                </x-komponen.ui.tombol>
                                @if($t->status !== 'lunas')
                                    <form action="{{ route('admin.keuangan.tagihan.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus pos tagihan {{ $t->nomor_tagihan }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" hanyaIkon title="Hapus Tagihan" />
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">Tidak ada pos tagihan yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards --}}
    <div class="block md:hidden divide-y divide-slate-100">
        @forelse($daftarTagihan as $t)
            <div class="p-4 space-y-2 text-xs">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <div class="font-bold text-slate-900">{{ $t->murid?->nama_lengkap ?? '-' }}</div>
                        <div class="text-[11px] text-slate-600">{{ $t->judul_tagihan }}</div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 shrink-0">{{ $t->label_status }}</span>
                </div>
                <div class="flex justify-between font-mono">
                    <span>JT: {{ $t->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</span>
                    <span class="font-bold {{ $t->sisa_tagihan > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Sisa Rp {{ number_format((float) $t->sisa_tagihan, 0, ',', '.') }}</span>
                </div>
                <x-komponen.ui.tombol tautan="{{ route('admin.keuangan.tagihan.detail_murid', $t->murid_id ?? $t->peserta_didik_id) }}" varian="secondary" ukuran="md" ikon="eye" kelas="w-full">
                    Lihat Buku Tagihan
                </x-komponen.ui.tombol>
            </div>
        @empty
            <div class="p-8 text-center text-xs text-slate-400">Tidak ada pos tagihan ditemukan.</div>
        @endforelse
    </div>

    @if($daftarTagihan->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $daftarTagihan->links() }}</div>
    @endif
</div>

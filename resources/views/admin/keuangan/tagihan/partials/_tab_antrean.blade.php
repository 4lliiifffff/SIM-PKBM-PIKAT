{{-- PARTIAL TAB 2: ANTREAN VERIFIKASI BUKTI TRANSFER & ANTREAN REFUND --}}
<div class="space-y-5">
    <div class="bg-white border border-slate-200 rounded-3xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-black text-slate-900">Antrean Verifikasi Bukti Transfer Orang Tua</h2>
                <p class="text-xs text-slate-500 mt-0.5">Periksa bukti transfer, sesuaikan nominal riil &amp; sumber dana, lalu sistem otomatis memotong bulan secara FIFO.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">{{ $antreanCicilan->count() }} Menunggu</span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($antreanCicilan as $item)
                @php
                    $t = $item->tagihan;
                    $payloadVerif = [
                        'id' => $item->id,
                        'nomor_transaksi' => $item->nomor_transaksi_bayar,
                        'nama_murid' => $t?->murid?->nama_lengkap ?? '-',
                        'nama_wali' => $item->nama_pengirim ?? ($t?->murid?->wali?->nama ?? '-'),
                        'bank_pengirim' => $item->bank_pengirim ?? '-',
                        'tanggal_bayar' => $item->tanggal_bayar?->format('d/m/Y') ?? '-',
                        'rek_tujuan' => $t?->entitasTujuan ? ($t->entitasTujuan->nama_bank . ' ' . $t->entitasTujuan->nomor_rekening) : '-',
                        'kantong_kas_id' => $t?->entitasTujuan?->kantong_kas_id ? (string) $t->entitasTujuan->kantong_kas_id : '',
                        'nominal_bayar' => (float) $item->nominal_bayar,
                        'batas_maksimal' => (float) ($item->batas_maksimal_fifo ?? 0),
                        'kandidat_fifo' => $item->kandidat_fifo_json ?? [],
                        'proyeksi_berikutnya' => $item->proyeksi_berikutnya ?? null,
                        'catatan_pembayar' => $item->catatan_pembayar,
                        'bukti_url' => $item->bukti_url,
                        'is_pdf' => (bool) $item->is_bukti_pdf,
                        'url_konfirmasi' => route('admin.keuangan.tagihan.cicilan.konfirmasi', $item->id),
                        'url_tolak' => route('admin.keuangan.tagihan.cicilan.tolak', $item->id),
                    ];
                @endphp
                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs hover:bg-slate-50/60">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono font-bold text-slate-900">#{{ $item->nomor_transaksi_bayar }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">{{ $t?->paketTahunan?->label_jenis_paket ?? 'Tagihan' }}</span>
                            <span class="text-slate-500">{{ $item->tanggal_bayar?->format('d/m/Y') }}</span>
                        </div>
                        <div class="font-bold text-slate-900 text-sm">{{ $t?->murid?->nama_lengkap ?? '-' }} <span class="font-normal text-slate-500">({{ $t?->judul_tagihan }})</span></div>
                        <div class="text-[11px] text-slate-500">Pengirim: <strong>{{ $item->nama_pengirim }}</strong> ({{ $item->bank_pengirim ?: '-' }}) | Tujuan: {{ $t?->entitasTujuan?->nama_bank ?? '-' }}</div>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 shrink-0">
                        <div class="sm:text-right">
                            <div class="font-mono text-base font-black text-emerald-700">Rp {{ number_format((float) $item->nominal_bayar, 0, ',', '.') }}</div>
                            <div class="text-[10px] text-slate-500">Diajukan Orang Tua</div>
                        </div>
                        <x-komponen.ui.tombol varian="emerald" ukuran="md" ikon="check-circle" kelas="w-full sm:w-auto" data-payload="{{ json_encode($payloadVerif) }}" @click="bukaVerifikasi(JSON.parse($el.dataset.payload))">
                            Periksa &amp; Verifikasi
                        </x-komponen.ui.tombol>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-xs text-slate-400">
                    Tidak ada antrean bukti pembayaran yang menunggu konfirmasi.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Antrean Refund Kelebihan Dana --}}
    @if($antreanRefund->isNotEmpty())
        <div class="bg-white border border-rose-200 rounded-3xl shadow-xs overflow-hidden">
            <div class="p-5 bg-rose-50/70 border-b border-rose-200 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-black text-rose-950">Antrean Pengembalian Kelebihan Dana (Refund)</h2>
                    <p class="text-xs text-rose-800 mt-0.5">Total Rp {{ number_format($nominalRefundMenunggu, 0, ',', '.') }} dari {{ $totalRefundMenunggu }} transaksi.</p>
                </div>
            </div>
            <div class="divide-y divide-rose-100">
                @foreach($antreanRefund as $rf)
                    @php
                        $payloadRf = [
                            'id' => $rf->id,
                            'nomor_transaksi' => $rf->nomor_transaksi_bayar,
                            'nama_murid' => $rf->tagihan?->murid?->nama_lengkap ?? '-',
                            'nama_wali' => $rf->nama_pengirim ?? ($rf->tagihan?->murid?->wali?->nama ?? '-'),
                            'nominal_refund' => (float) $rf->nominal_kelebihan_refund,
                            'refund_catatan' => $rf->refund_catatan,
                            'url_selesai' => route('admin.keuangan.tagihan.cicilan.selesaikan_refund', $rf->id),
                        ];
                    @endphp
                    <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div>
                            <div class="font-bold text-slate-900">{{ $rf->tagihan?->murid?->nama_lengkap }} (#{{ $rf->nomor_transaksi_bayar }})</div>
                            <div class="text-slate-600">Wali: {{ $rf->nama_pengirim }} | {{ $rf->refund_catatan ?: 'Menunggu transfer pengembalian' }}</div>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                            <span class="font-mono text-sm font-black text-rose-700">Rp {{ number_format((float) $rf->nominal_kelebihan_refund, 0, ',', '.') }}</span>
                            <x-komponen.ui.tombol varian="danger" ukuran="sm" ikon="check" kelas="w-full sm:w-auto" data-payload="{{ json_encode($payloadRf) }}" @click="bukaModalRefund(JSON.parse($el.dataset.payload))">
                                Selesaikan Refund
                            </x-komponen.ui.tombol>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

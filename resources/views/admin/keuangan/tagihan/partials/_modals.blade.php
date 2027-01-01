@php
    $opsiKantongTagihan = [];
    foreach ($daftarKantongKas ?? collect() as $ktg) {
        $opsiKantongTagihan[] = [
            'value' => (string) $ktg->id,
            'label' => $ktg->nama,
            'subtext' => $ktg->nomor_rekening ? ($ktg->label_kelompok . ' - ' . $ktg->nomor_rekening) : $ktg->label_kelompok,
        ];
    }
    $opsiKantongOpsional = array_merge(
        [['value' => '', 'label' => 'Otomatis Sesuai Rekening Tujuan / Default Kas', 'subtext' => 'Pemetaan otomatis']],
        $opsiKantongTagihan
    );
@endphp

{{-- MODAL 1: TERBITKAN TAGIHAN SEMESTER (3 BLN: 50/25/25) ATAU TAGIHAN SPP (6 BLN) --}}
<x-komponen.ui.modal-operasional
    id="modal-terbitkan-semester"
    judul="Terbitkan Paket Tagihan Pendidikan"
    subjudul="Pilih Tagihan Semester (3 bulan: 50% / 25% / 25%) atau Tagihan SPP (6 bulan)"
    ikon="calendar"
    warnaIkon="navy"
    lebar="2xl"
>
    <form action="{{ route('admin.keuangan.tagihan.paket_semester.store') }}" method="POST" class="space-y-5">
        @csrf

        {{-- Pilihan Jenis Paket Utama --}}
        <div class="space-y-2">
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700">Jenis Paket Tagihan *</label>
            <input type="hidden" name="tipe_paket" :value="semTipePaket">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <button type="button" @click="semTipePaket = 'semester'"
                    :class="semTipePaket === 'semester' ? 'bg-navy-900 text-white border-navy-900 ring-2 ring-navy-900/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                    class="p-3.5 rounded-2xl border text-left transition-all cursor-pointer">
                    <div class="text-xs font-black">Tagihan Semester (Maks. 3 Bulan)</div>
                    <div class="text-[11px] mt-0.5" :class="semTipePaket === 'semester' ? 'text-slate-200' : 'text-slate-500'">
                        Angsuran 50% Bulan 1, 25% Bulan 2, 25% Bulan 3. Belum lunas lewat bulan ke-3 menangguhkan akun murid.
                    </div>
                </button>
                <button type="button" @click="semTipePaket = 'spp'"
                    :class="semTipePaket === 'spp' ? 'bg-emerald-700 text-white border-emerald-700 ring-2 ring-emerald-700/20' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                    class="p-3.5 rounded-2xl border text-left transition-all cursor-pointer">
                    <div class="text-xs font-black">Tagihan SPP (Jangka Waktu 6 Bulan)</div>
                    <div class="text-[11px] mt-0.5" :class="semTipePaket === 'spp' ? 'text-emerald-100' : 'text-slate-500'">
                        Pembayaran rutin 6 bulan (Ganjil Jul-Des / Genap Jan-Jun) tetap per bulan, bagi 6, atau kustom.
                    </div>
                </button>
            </div>
        </div>

        {{-- Sasaran Penerbitan --}}
        <div class="space-y-2">
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700">Sasaran Penerbitan *</label>
            <input type="hidden" name="mode_target" :value="semTarget">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @foreach(['murid' => 'Murid Tertentu', 'keluarga' => 'Keluarga / Wali', 'rombel' => 'Satu Rombel', 'semua_aktif' => 'Semua Murid Aktif'] as $k => $lbl)
                    <button type="button" @click="semTarget = '{{ $k }}'"
                        :class="semTarget === '{{ $k }}' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                        class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                        {{ $lbl }}
                    </button>
                @endforeach
            </div>
        </div>

        <div x-show="semTarget === 'murid'">
            <x-komponen.ui.dropdown-searchable name="murid_id" label="Pilih Murid Sasaran" :opsi="$opsiMuridModal" placeholder="Cari nama atau NISN murid..." ukuran="md" />
        </div>
        <div x-show="semTarget === 'keluarga'" x-cloak>
            <x-komponen.ui.dropdown-searchable name="wali_id" label="Pilih Orang Tua / Wali Keluarga" :opsi="$opsiWaliModal" placeholder="Cari nama wali..." ukuran="md" />
        </div>
        <div x-show="semTarget === 'rombel'" x-cloak>
            <x-komponen.ui.dropdown-searchable name="rombel_id" label="Pilih Rombel" :opsi="$opsiRombelModal" placeholder="Pilih rombel..." ukuran="md" />
        </div>
        <div x-show="semTarget === 'semua_aktif'" x-cloak class="p-3 rounded-xl bg-sky-50 border border-sky-200 text-xs text-sky-900">
            Menerbitkan untuk seluruh murid aktif ({{ $daftarMurid->count() }} murid). Murid yang sudah memiliki paket dengan jenis &amp; semester yang sama dilewati otomatis.
        </div>

        {{-- Periode & Rekening --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <x-komponen.ui.dropdown-searchable name="tahun_ajaran_id" label="Tahun Ajaran" :opsi="$opsiTahunAjaranModal" :value="$taAktifId" ukuran="md" />
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 mb-1">Semester *</label>
                <input type="hidden" name="semester" :value="semJenis">
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="semJenis = 'ganjil'" :class="semJenis === 'ganjil' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                        Ganjil
                    </button>
                    <button type="button" @click="semJenis = 'genap'" :class="semJenis === 'genap' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                        Genap
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            <div class="sm:col-span-2">
                <x-komponen.ui.dropdown-searchable name="entitas_tujuan_id" label="Rekening Tujuan *" :opsi="$opsiEntitasModal" :value="$entitasDefaultId" ukuran="md" :required="true" />
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 mb-1">Jatuh Tempo (Tgl 1-28)</label>
                <input type="number" name="hari_jatuh_tempo" value="10" min="1" max="28" class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-bold">
            </div>
        </div>

        {{-- PENENTUAN NOMINAL: MODE TAGIHAN SEMESTER 3 BULAN (50% / 25% / 25%) --}}
        <div x-show="semTipePaket === 'semester'" class="space-y-3 p-4 rounded-2xl bg-navy-50/40 border border-navy-200">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-800 mb-1">Total Tagihan Semester (Rp) *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-slate-500">Rp</span>
                        <input type="hidden" name="nominal_total_semester" :disabled="semTipePaket !== 'semester'" :value="semNominalTotal3Bln">
                        <input type="text" inputmode="numeric" autocomplete="off"
                               :value="window.formatAngkaId(semNominalTotal3Bln)"
                               @input="semNominalTotal3Bln = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(semNominalTotal3Bln)"
                               placeholder="3.000.000"
                               class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white font-mono text-sm font-black">
                    </div>
                </div>
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="bulan_mulai"
                        id="terbit-bulan-mulai-3bln"
                        label="Bulan Mulai Angsuran (Opsional)"
                        :opsi="[
                            '' => 'Otomatis Awal Semester (Jul / Jan)',
                            '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
                            '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
                            '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                        ]"
                        value=""
                        ukuran="md"
                    />
                </div>
            </div>

            {{-- Live Preview 3 Angsuran (50% - 25% - 25%) --}}
            <div class="pt-2 border-t border-navy-200/70 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-navy-950">Pratinjau 3 Angsuran Otomatis (50% / 25% / 25%)</span>
                    <span class="font-mono font-black text-navy-900" x-text="'Total: ' + formatRp(semNominalTotal3Bln)"></span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <template x-for="(p, idx) in [50, 25, 25]" :key="idx">
                        <div class="p-3 rounded-xl bg-white border border-navy-200 flex items-center justify-between text-xs">
                            <div>
                                <div class="font-black text-navy-900" x-text="'Bulan ' + (idx + 1) + ' (' + p + '%)'"></div>
                                <div class="text-[10px] text-slate-500" x-text="labelBulan3Bln[idx]"></div>
                            </div>
                            <span class="font-mono font-black text-slate-900" x-text="formatRp(rincianNominal3Bln[idx])"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- PENENTUAN NOMINAL: MODE TAGIHAN SPP 6 BULAN --}}
        <div x-show="semTipePaket === 'spp'" x-cloak class="space-y-3 p-4 rounded-2xl bg-slate-50 border border-slate-200">
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700">Skema Nominal SPP 6 Bulan *</label>
            <input type="hidden" name="mode_nominal" :disabled="semTipePaket !== 'spp'" :value="semModeNominal">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                <button type="button" @click="semModeNominal = 'per_bulan'" :class="semModeNominal === 'per_bulan' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                    Tetap Per Bulan
                </button>
                <button type="button" @click="semModeNominal = 'total_semester'" :class="semModeNominal === 'total_semester' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                    Total SPP (Bagi 6)
                </button>
                <button type="button" @click="semModeNominal = 'kustom'" :class="semModeNominal === 'kustom' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-2.5 rounded-xl border text-xs font-bold min-h-[44px] cursor-pointer">
                    Kustom Tiap Bulan
                </button>
            </div>

            <div x-show="semModeNominal === 'per_bulan'">
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Nominal SPP Per Bulan (Rp)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-slate-500">Rp</span>
                    <input type="hidden" name="nominal_per_bulan" :disabled="semTipePaket !== 'spp' || semModeNominal !== 'per_bulan'" :value="semNominalBulan">
                    <input type="text" inputmode="numeric" autocomplete="off"
                           :value="window.formatAngkaId(semNominalBulan)"
                           @input="semNominalBulan = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(semNominalBulan)"
                           placeholder="500.000"
                           class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white font-mono text-sm font-black">
                </div>
            </div>

            <div x-show="semModeNominal === 'total_semester'">
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Total SPP 6 Bulan (Rp)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-slate-500">Rp</span>
                    <input type="hidden" name="nominal_total_semester" :disabled="semTipePaket !== 'spp' || semModeNominal !== 'total_semester'" :value="semNominalTotal">
                    <input type="text" inputmode="numeric" autocomplete="off"
                           :value="window.formatAngkaId(semNominalTotal)"
                           @input="semNominalTotal = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(semNominalTotal)"
                           placeholder="3.000.000"
                           class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white font-mono text-sm font-black">
                </div>
            </div>

            <div x-show="semModeNominal === 'kustom'" class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                <template x-for="(nmBulan, idx) in labelBulanSemester" :key="idx">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 mb-1" x-text="nmBulan"></label>
                        <input type="hidden" :name="'nominal_bulan[' + idx + ']'" :disabled="semTipePaket !== 'spp' || semModeNominal !== 'kustom'" :value="semKustom[idx]">
                        <input type="text" inputmode="numeric" autocomplete="off"
                               :value="window.formatAngkaId(semKustom[idx])"
                               @input="semKustom[idx] = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(semKustom[idx])"
                               class="w-full px-3 py-2 min-h-[40px] rounded-xl border border-slate-300 bg-white font-mono text-xs font-bold">
                    </div>
                </template>
            </div>

            <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-700">Estimasi Total SPP 6 Bulan Per Murid</span>
                <span class="font-mono font-black text-emerald-700" x-text="formatRp(totalEstimasiSemester)"></span>
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 mb-1">Catatan (Opsional)</label>
            <input type="text" name="catatan" placeholder="Catatan tagihan..." class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
        </div>

        <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
            <x-komponen.ui.tombol varian="secondary" ukuran="md" onclick="document.getElementById('modal-terbitkan-semester').close()" kelas="w-full sm:w-auto">Batal</x-komponen.ui.tombol>
            <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="check" kelas="w-full sm:w-auto">
                <span x-text="semTipePaket === 'semester' ? 'Terbitkan Tagihan Semester (3 Bln)' : 'Terbitkan Tagihan SPP (6 Bln)'"></span>
            </x-komponen.ui.tombol>
        </div>
    </form>
</x-komponen.ui.modal-operasional>

{{-- MODAL 2: VERIFIKASI BUKTI TRANSFER + KANTONG KAS + MITIGASI KELEBIHAN --}}
<x-komponen.ui.modal-operasional
    id="modal-verifikasi-cicilan"
    judul="Verifikasi Nominal & Bukti Pembayaran"
    subjudul="Periksa bukti transfer, tentukan sumber dana (Cash/Bank), dan tinjau alokasi FIFO"
    ikon="check-circle"
    warnaIkon="emerald"
    lebar="2xl"
>
    <div class="space-y-4">
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
            <div>
                <div class="font-black text-slate-900" x-text="verifItem?.nama_murid || '-'"></div>
                <div class="text-slate-600" x-text="(verifItem?.nama_wali || '-') + ' | ' + (verifItem?.bank_pengirim || '-')"></div>
            </div>
            <div class="sm:text-right">
                <div class="font-mono font-bold text-slate-900" x-text="'#' + (verifItem?.nomor_transaksi || '-')"></div>
                <div class="text-slate-600" x-text="(verifItem?.tanggal_bayar || '-') + ' | ' + (verifItem?.rek_tujuan || '-')"></div>
            </div>
            <div class="sm:col-span-2 pt-2 border-t border-slate-200 flex items-center justify-between">
                <span class="font-semibold text-slate-600">Nominal Diajukan Orang Tua</span>
                <span class="font-mono font-black text-base text-navy-900" x-text="formatRp(verifItem?.nominal_bayar || 0)"></span>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-slate-100 p-3 space-y-2">
            <div class="flex items-center justify-between text-xs">
                <span class="font-bold text-slate-700">Lampiran Bukti Transfer</span>
                <a :href="verifItem?.bukti_url || '#'" target="_blank" class="text-navy-800 hover:underline font-bold">Buka Penuh</a>
            </div>
            <template x-if="verifItem?.bukti_url && !verifItem?.is_pdf">
                <img :src="verifItem.bukti_url" alt="Bukti Transfer" class="w-full max-h-64 object-contain rounded-xl bg-white border border-slate-200">
            </template>
            <template x-if="verifItem?.bukti_url && verifItem?.is_pdf">
                <iframe :src="verifItem.bukti_url" class="w-full h-64 rounded-xl bg-white border border-slate-200"></iframe>
            </template>
        </div>

        <form x-show="!verifModeTolak" :action="verifItem?.url_konfirmasi || '#'" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Nominal Dikonfirmasi Sah (Rp) *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-bold text-emerald-700">Rp</span>
                        <input type="hidden" name="nominal_dikonfirmasi" :value="verifNominalSah">
                        <input type="text" inputmode="numeric" autocomplete="off" required
                               :value="window.formatAngkaId(verifNominalSah)"
                               @input="verifNominalSah = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(verifNominalSah)"
                               class="w-full pl-10 pr-3.5 py-2.5 min-h-[44px] rounded-xl border border-emerald-400 bg-emerald-50/30 font-mono text-sm font-black">
                    </div>
                </div>
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="kantong_kas_id"
                        id="verif-kantong-kas"
                        label="Masuk ke Sumber Dana (Cash / Bank)"
                        :opsi="$opsiKantongOpsional"
                        value=""
                        ukuran="md"
                    />
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Catatan Admin (Opsional)</label>
                <input type="text" name="catatan_admin" x-model="verifCatatan" placeholder="Contoh: Mutasi masuk sesuai rekening..." class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
            </div>

            {{-- Mitigasi Kelebihan Bayar --}}
            <div x-show="verifAdaKelebihan" class="p-4 rounded-2xl bg-amber-50 border border-amber-300 space-y-3 text-xs">
                <div class="font-black text-amber-950">Kelebihan Pembayaran: <span class="font-mono text-rose-700" x-text="formatRp(verifKelebihanNominal)"></span></div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <label x-show="!verifRefundOnly" class="flex items-start gap-2 p-3 rounded-xl border bg-white cursor-pointer">
                        <input type="radio" name="mode_kelebihan" value="perpanjang_periode" x-model="verifModeKelebihan" class="mt-0.5">
                        <div>
                            <div class="font-black">Potong Bulan Berikutnya</div>
                            <p class="text-[11px] text-slate-600">Maksimal +1 semester (+6 bulan).</p>
                        </div>
                    </label>
                    <label class="flex items-start gap-2 p-3 rounded-xl border bg-white cursor-pointer">
                        <input type="radio" name="mode_kelebihan" value="refund" x-model="verifModeKelebihan" class="mt-0.5">
                        <div>
                            <div class="font-black">Kembalikan Kelebihan (Refund)</div>
                            <p class="text-[11px] text-slate-600">Lunasi pas 100%, selisih masuk daftar Refund.</p>
                        </div>
                    </label>
                </div>
                <div x-show="verifModeKelebihan === 'refund'">
                    <input type="text" name="catatan_refund" x-model="verifCatatanRefund" placeholder="Catatan rencana pengembalian dana..." class="w-full px-3 py-2 rounded-xl border border-rose-300 bg-white text-xs">
                </div>
            </div>

            <div x-show="verifButuhKonfirmasiGanda" class="p-3.5 rounded-2xl bg-rose-50 border border-rose-300 text-xs">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" name="konfirmasi_kelebihan" value="1" x-model="verifKonfirmasiGanda" class="mt-0.5 rounded border-rose-400 text-rose-600">
                    <span class="font-bold text-rose-950">Saya sudah memeriksa mutasi rekening bank dan mengonfirmasi nominal <span class="font-mono underline" x-text="formatRp(verifNominalSah)"></span> sudah benar.</span>
                </label>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-2.5">
                <x-komponen.ui.tombol varian="danger" ukuran="md" ikon="x" @click="verifModeTolak = true" kelas="w-full sm:w-auto">Tolak Bukti</x-komponen.ui.tombol>
                <div class="flex flex-col-reverse sm:flex-row gap-2 w-full sm:w-auto">
                    <x-komponen.ui.tombol varian="secondary" ukuran="md" @click="tutupVerifikasi()" kelas="w-full sm:w-auto">Batal</x-komponen.ui.tombol>
                    <button type="submit" :disabled="!verifBisaDisetujui" class="px-5 py-2.5 min-h-[44px] w-full sm:w-auto rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 disabled:opacity-45 cursor-pointer">
                        Setujui &amp; Alokasikan
                    </button>
                </div>
            </div>
        </form>

        <form x-show="verifModeTolak" :action="verifItem?.url_tolak || '#'" method="POST" class="space-y-3 p-4 rounded-2xl bg-rose-50 border border-rose-200">
            @csrf
            <textarea name="alasan_penolakan" x-model="verifAlasanTolak" rows="3" required placeholder="Alasan penolakan bukti transfer..." class="w-full px-3.5 py-2.5 rounded-xl border border-rose-300 bg-white text-xs"></textarea>
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2">
                <x-komponen.ui.tombol varian="secondary" ukuran="md" @click="verifModeTolak = false" kelas="w-full sm:w-auto">Kembali</x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="md" ikon="x" kelas="w-full sm:w-auto">Konfirmasi Tolak</x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 3: SELESAIKAN REFUND + SUMBER DANA --}}
<x-komponen.ui.modal-operasional id="modal-selesaikan-refund" judul="Selesaikan Pengembalian Dana (Refund)" subjudul="Catat pengembalian kelebihan dana dan bukukan Kas Keluar BKU" ikon="wallet" warnaIkon="rose" lebar="md">
    <form :action="refundItem?.url_selesai || '#'" method="POST" class="space-y-4">
        @csrf
        <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs flex justify-between">
            <span class="font-bold text-rose-900" x-text="(refundItem?.nama_murid || '-') + ' (#' + (refundItem?.nomor_transaksi || '-') + ')'"></span>
            <strong class="font-mono text-rose-700" x-text="formatRp(refundItem?.nominal_refund || 0)"></strong>
        </div>
        <x-komponen.ui.dropdown-searchable name="kantong_kas_id" id="refund-kantong-kas" label="Keluar dari Sumber Dana (Cash / Bank)" :opsi="$opsiKantongOpsional" value="" ukuran="md" />
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Tanggal Pengembalian *</label>
            <input type="date" name="tanggal_refund" x-model="refundTanggal" max="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Catatan Pengembalian *</label>
            <textarea name="catatan_refund" x-model="refundCatatan" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
        </div>
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2 border-t border-slate-100">
            <x-komponen.ui.tombol varian="secondary" ukuran="md" @click="tutupModalRefund()" kelas="w-full sm:w-auto">Batal</x-komponen.ui.tombol>
            <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="md" ikon="check" kelas="w-full sm:w-auto">Konfirmasi Refund</x-komponen.ui.tombol>
        </div>
    </form>
</x-komponen.ui.modal-operasional>

{{-- MODAL 4: DISPENSASI MURID --}}
<x-komponen.ui.modal-operasional id="modal-dispensasi-murid" judul="Berikan Dispensasi Akses Murid" subjudul="Membuka sementara akses portal belajar murid yang ditangguhkan" ikon="unlock" warnaIkon="amber" lebar="md">
    <form :action="dispUrl" method="POST" class="space-y-4">
        @csrf
        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-950">Murid: <strong x-text="dispMuridNama"></strong></div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Berlaku Hingga *</label>
            <input type="date" name="dispensasi_hingga" value="{{ now()->addDays(14)->toDateString() }}" min="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Alasan Dispensasi *</label>
            <textarea name="dispensasi_catatan" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs"></textarea>
        </div>
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2 border-t border-slate-100">
            <x-komponen.ui.tombol varian="secondary" ukuran="md" onclick="document.getElementById('modal-dispensasi-murid').close()" kelas="w-full sm:w-auto">Batal</x-komponen.ui.tombol>
            <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="check" kelas="w-full sm:w-auto">Aktifkan Dispensasi</x-komponen.ui.tombol>
        </div>
    </form>
</x-komponen.ui.modal-operasional>

{{-- MODAL 5: TAGIHAN PERSONAL --}}
<x-komponen.ui.modal-operasional id="modal-tagihan-personal" judul="Buat Tagihan Personal Murid" subjudul="Tagihan tambahan di luar paket Semester 3 Bulan & SPP 6 Bulan" ikon="document" warnaIkon="sky" lebar="lg" :formAction="route('admin.keuangan.tagihan.store')" teksSubmit="Terbitkan Tagihan" varianSubmit="primary">
    <x-komponen.ui.dropdown-searchable name="murid_id" label="Pilih Murid *" :opsi="$opsiMuridModal" placeholder="Cari murid..." ukuran="md" :required="true" />
    <x-komponen.ui.dropdown-searchable name="entitas_tujuan_id" label="Rekening Tujuan *" :opsi="$opsiEntitasModal" :value="$entitasDefaultId" ukuran="md" :required="true" />
    <div>
        <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Judul Tagihan *</label>
        <input type="text" name="judul_tagihan" required placeholder="Contoh: Biaya Ujian Kesetaraan / Modul Cetak" class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Nominal (Rp) *</label>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal_tagihan" placeholder="500.000" required class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 font-mono text-sm font-black">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Tgl Terbit *</label>
            <input type="date" name="tanggal_tagihan" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-700 mb-1">Jatuh Tempo *</label>
            <input type="date" name="tanggal_jatuh_tempo" value="{{ now()->addDays(14)->toDateString() }}" required class="w-full px-3 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-xs">
        </div>
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 6: KELOLA REKENING ENTITAS TUJUAN + TAUTAN KANTONG KAS --}}
<x-komponen.ui.modal-operasional id="modal-kelola-entitas" judul="Kelola Rekening Entitas Tujuan" subjudul="Tautkan rekening penerimaan tagihan ke Sumber Dana (Bank BNI, Bank BJB, dll.)" ikon="building" warnaIkon="slate" lebar="2xl">
    <div class="space-y-4">
        <div class="space-y-2 max-h-60 overflow-y-auto">
            @foreach($semuaEntitas as $ent)
                @php
                    $entPayload = [
                        'id' => $ent->id,
                        'nama_entitas' => $ent->nama_entitas,
                        'nama_bank' => $ent->nama_bank,
                        'nomor_rekening' => $ent->nomor_rekening,
                        'atas_nama' => $ent->atas_nama,
                        'kantong_kas_id' => $ent->kantong_kas_id ? (string) $ent->kantong_kas_id : '',
                        'masuk_kas_sekolah' => (bool) $ent->masuk_kas_sekolah,
                        'is_aktif' => (bool) $ent->is_aktif,
                        'urutan' => $ent->urutan,
                        'url_update' => route('admin.keuangan.tagihan.entitas.update', $ent->id),
                    ];
                @endphp
                <div class="p-3 rounded-2xl border border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                    <div>
                        <div class="font-bold text-slate-900">{{ $ent->nama_entitas }} ({{ $ent->nama_bank }})</div>
                        <div class="font-mono text-slate-600">{{ $ent->nomor_rekening }} a.n. {{ $ent->atas_nama }}</div>
                        <div class="text-[10px] text-navy-800 font-semibold">
                            Kantong Kas: {{ $ent->kantongKas?->nama ?? ($ent->masuk_kas_sekolah ? 'Otomatis Default' : 'Non-Kas Yayasan') }}
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <x-komponen.ui.tombol varian="secondary" ukuran="xs" ikon="edit" data-payload="{{ json_encode($entPayload) }}" @click="editEntitas(JSON.parse($el.dataset.payload))">Ubah</x-komponen.ui.tombol>
                        <form action="{{ route('admin.keuangan.tagihan.entitas.destroy', $ent->id) }}" method="POST" onsubmit="return confirm('Hapus atau nonaktifkan rekening ini?')">
                            @csrf
                            @method('DELETE')
                            <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="xs" ikon="trash" hanyaIkon title="Hapus" />
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <form :action="entitasUrl" method="POST" class="p-4 rounded-2xl border border-slate-200 bg-white space-y-3">
            @csrf
            <template x-if="entitasEditId"><input type="hidden" name="_method" value="PUT"></template>
            <div class="flex items-center justify-between">
                <h4 class="text-xs font-black uppercase text-slate-800" x-text="entitasEditId ? 'Ubah Rekening Terpilih' : 'Tambah Rekening Baru'"></h4>
                <button type="button" x-show="entitasEditId" @click="resetFormEntitas()" class="text-[11px] font-bold text-rose-600 hover:underline cursor-pointer">Batal Ubah</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="text" name="nama_entitas" x-model="entitasNama" required placeholder="Nama Entitas *" class="w-full px-3 py-2 min-h-[42px] rounded-xl border border-slate-300 text-xs">
                <input type="text" name="nama_bank" x-model="entitasBank" required placeholder="Nama Bank (BNI/BJB) *" class="w-full px-3 py-2 min-h-[42px] rounded-xl border border-slate-300 text-xs">
                <input type="text" name="nomor_rekening" x-model="entitasNorek" required placeholder="Nomor Rekening *" class="w-full px-3 py-2 min-h-[42px] rounded-xl border border-slate-300 font-mono text-xs">
                <input type="text" name="atas_nama" x-model="entitasAtasNama" required placeholder="Atas Nama *" class="w-full px-3 py-2 min-h-[42px] rounded-xl border border-slate-300 text-xs">
            </div>
            <div>
                <x-komponen.ui.dropdown-searchable name="kantong_kas_id" id="entitas-kantong-kas" label="Tautkan ke Sumber Dana Keuangan (Opsional)" :opsi="$opsiKantongOpsional" value="" ukuran="md" />
                <p class="mt-1 text-[11px] text-slate-500">
                    Jika dibiarkan kosong dan centang <strong>Masuk Kas Sekolah (BKU)</strong> aktif, sistem otomatis membuatkan atau menautkan kantong Bank tersebut di BKU beserta akun COA-nya.
                </p>
            </div>
            <div class="flex flex-wrap gap-4 text-xs">
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="masuk_kas_sekolah" value="1" x-model="entitasMasukKas" class="rounded"><span>Masuk Kas Sekolah (BKU)</span></label>
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="is_aktif" value="1" x-model="entitasAktif" class="rounded"><span>Aktif</span></label>
            </div>
            <div class="flex justify-end">
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto">Simpan Rekening</x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</x-komponen.ui.modal-operasional>

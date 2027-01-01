@php
    $opsiKantongAktif = [];
    foreach ($daftarKantongKas as $ktg) {
        $opsiKantongAktif[] = [
            'value' => (string) $ktg->id,
            'label' => $ktg->nama,
            'subtext' => $ktg->nomor_rekening ? ($ktg->label_kelompok . ' - ' . $ktg->nomor_rekening) : $ktg->label_kelompok,
        ];
    }

    $opsiKantongFilter = [['value' => '', 'label' => 'Semua Sumber Dana (Kas Kecil, Kas Besar, Bank)', 'subtext' => 'Gabungan seluruh kantong']];
    foreach ($opsiKantongAktif as $ok) {
        $opsiKantongFilter[] = $ok;
    }

    $opsiKatMasuk = [];
    foreach ($kategoriMasuk as $km) {
        $opsiKatMasuk[(string) $km->id] = $km->nama_label;
    }

    $opsiKatKeluar = [];
    foreach ($kategoriKeluar as $kk) {
        $opsiKatKeluar[(string) $kk->id] = $kk->nama_label;
    }

    $opsiSemuaKatFilter = [['value' => '', 'label' => 'Semua Kategori Kas (Lengkap)', 'subtext' => null]];
    foreach ($kategoriMasuk as $km) {
        $opsiSemuaKatFilter[] = ['value' => (string) $km->id, 'label' => $km->nama_label, 'subtext' => 'Pemasukan (+)'];
    }
    foreach ($kategoriKeluar as $kk) {
        $opsiSemuaKatFilter[] = ['value' => (string) $kk->id, 'label' => $kk->nama_label, 'subtext' => 'Pengeluaran (-)'];
    }

    $opsiCoaPemetaan = [['value' => '', 'label' => 'Otomatis Dipetakan ke Akun Lain-Lain', 'subtext' => 'Default aman (4199 / 5199)']];
    foreach ($daftarAkun as $ak) {
        $opsiCoaPemetaan[] = [
            'value' => (string) $ak->kode_akun,
            'label' => '[' . $ak->kode_akun . '] ' . $ak->nama_akun,
            'subtext' => strtoupper((string) $ak->kategori),
        ];
    }

    $opsiBulanCetak = [
        '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
        '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
        '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
    ];
    $opsiTahunCetak = [];
    for ($th = (int) date('Y') + 1; $th >= (int) date('Y') - 3; $th--) {
        $opsiTahunCetak[(string) $th] = 'Tahun ' . $th;
    }

    $defaultKantongId = $kantongDefault ? (string) $kantongDefault->id : '';
@endphp

{{-- MODAL 1: CATAT UANG MASUK --}}
<x-komponen.ui.modal-operasional
    id="modal-catat-masuk"
    judul="Catat Uang Masuk"
    subjudul="Penerimaan kas harian beserta sumber dana (Cash / Bank BNI / Bank BJB)"
    ikon="plus"
    warnaIkon="emerald"
    lebar="lg"
    :formAction="route('admin.keuangan.kas_sederhana.simpan')"
    formMethod="POST"
    enctype="multipart/form-data"
    teksSubmit="Simpan Pemasukan"
    varianSubmit="emerald">

    <input type="hidden" name="jenis" value="masuk">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 py-2.5 min-h-[44px]">
        </div>
        <div>
            <x-komponen.ui.dropdown-searchable
                name="kantong_kas_id"
                id="masuk-kantong-kas"
                label="Masuk ke Sumber Dana *"
                :opsi="$opsiKantongAktif"
                :value="$defaultKantongId"
                :required="true"
                ukuran="md"
                placeholder="Pilih Cash / Bank..."
                searchPlaceholder="Cari Kas Kecil, Kas Besar, BNI, BJB..."
            />
        </div>
    </div>

    <div>
        <x-komponen.ui.dropdown-searchable
            name="kategori_label_id"
            id="pilih-kategori-masuk"
            label="Kategori Pemasukan *"
            :opsi="$opsiKatMasuk"
            :required="true"
            ukuran="md"
            placeholder="Pilih Kategori Pemasukan..."
            searchPlaceholder="Ketik nama kategori..."
        />
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Penerimaan (Rp) <span class="text-rose-500">*</span></label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-400">Rp</span>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal" placeholder="0" required class="w-full text-sm font-mono font-bold rounded-xl border-slate-200 pl-10 pr-3 py-2.5 focus:border-emerald-600 focus:ring-emerald-600 min-h-[44px]">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Diterima Dari (Pihak Pembayar / Instansi)</label>
        <input type="text" name="nama_pihak" placeholder="Contoh: Orang Tua Murid / Kemendikbudristek" class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 py-2.5 min-h-[44px]">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Uraian Singkat</label>
        <textarea name="keterangan" rows="2" placeholder="Catatan transaksi..." class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 p-2.5"></textarea>
    </div>

    <div>
        <x-komponen.ui.drag-drop-upload
            name="file_bukti"
            label="Unggah Bukti Kuitansi / Transfer (Opsional)"
            accept="image/jpeg,image/png,application/pdf"
            :required="false"
            hint="Format: JPG, PNG, PDF (Maksimal 5MB)"
            height="h-28"
            :crop="false"
        />
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 2: CATAT UANG KELUAR --}}
<x-komponen.ui.modal-operasional
    id="modal-catat-keluar"
    judul="Catat Uang Keluar"
    subjudul="Pengeluaran operasional beserta sumber dana (Cash / Bank BNI / Bank BJB)"
    ikon="minus"
    warnaIkon="rose"
    lebar="lg"
    :formAction="route('admin.keuangan.kas_sederhana.simpan')"
    formMethod="POST"
    enctype="multipart/form-data"
    teksSubmit="Simpan Pengeluaran"
    varianSubmit="danger">

    <input type="hidden" name="jenis" value="keluar">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 focus:border-rose-600 focus:ring-rose-600 py-2.5 min-h-[44px]">
        </div>
        <div>
            <x-komponen.ui.dropdown-searchable
                name="kantong_kas_id"
                id="keluar-kantong-kas"
                label="Keluar dari Sumber Dana *"
                :opsi="$opsiKantongAktif"
                :value="$defaultKantongId"
                :required="true"
                ukuran="md"
                placeholder="Pilih Cash / Bank..."
                searchPlaceholder="Cari Kas Kecil, Kas Besar, BNI, BJB..."
            />
        </div>
    </div>

    <div>
        <x-komponen.ui.dropdown-searchable
            name="kategori_label_id"
            id="pilih-kategori-keluar"
            label="Kategori Pengeluaran *"
            :opsi="$opsiKatKeluar"
            :required="true"
            ukuran="md"
            placeholder="Pilih Kategori Pengeluaran..."
            searchPlaceholder="Ketik nama kategori..."
        />
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Belanja / Biaya (Rp) <span class="text-rose-500">*</span></label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-400">Rp</span>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal" placeholder="0" required class="w-full text-sm font-mono font-bold rounded-xl border-slate-200 pl-10 pr-3 py-2.5 focus:border-rose-600 focus:ring-rose-600 min-h-[44px]">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Diserahkan Kepada (Penerima / Toko / Vendor)</label>
        <input type="text" name="nama_pihak" placeholder="Contoh: Toko ATK Sinar Jaya / PLN / Nama Tutor" class="w-full text-xs rounded-xl border-slate-200 focus:border-rose-600 focus:ring-rose-600 py-2.5 min-h-[44px]">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Uraian Belanja</label>
        <textarea name="keterangan" rows="2" placeholder="Rincian belanja barang atau jasa..." class="w-full text-xs rounded-xl border-slate-200 focus:border-rose-600 focus:ring-rose-600 p-2.5"></textarea>
    </div>

    <div>
        <x-komponen.ui.drag-drop-upload
            name="file_bukti"
            label="Unggah Bukti Struk / Nota / Faktur (Opsional)"
            accept="image/jpeg,image/png,application/pdf"
            :required="false"
            hint="Format: JPG, PNG, PDF (Maksimal 5MB)"
            height="h-28"
            :crop="false"
        />
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 3: EDIT TRANSAKSI KAS (UBAH KATEGORI & SUMBER DANA + DETAIL MANUAL) --}}
<x-komponen.ui.modal-operasional
    id="modal-edit-kas"
    judul="Edit Transaksi Kas"
    subjudul="Ubah kategori, sumber dana (Cash/Bank), atau rincian transaksi dan sinkronkan jurnal otomatis"
    ikon="edit"
    warnaIkon="amber"
    lebar="lg">

    <div x-data="{
        kas: {
            id: null,
            nomor: '',
            jenis: 'masuk',
            tanggal: '',
            kantong_kas_id: '',
            kategori_label_id: '',
            nominal: 0,
            nama_pihak: '',
            keterangan: '',
            is_sub_ledger: false
        },
        muatData(detail) {
            this.kas = { ...detail };
            this.$nextTick(() => {
                window.dispatchEvent(new CustomEvent('set-dropdown-value', { detail: { id: 'edit-kas-kantong', value: String(detail.kantong_kas_id || '') } }));
                if (detail.jenis === 'masuk') {
                    window.dispatchEvent(new CustomEvent('set-dropdown-value', { detail: { id: 'edit-kas-kat-masuk', value: String(detail.kategori_label_id || '') } }));
                } else {
                    window.dispatchEvent(new CustomEvent('set-dropdown-value', { detail: { id: 'edit-kas-kat-keluar', value: String(detail.kategori_label_id || '') } }));
                }
                const inpNom = document.getElementById('edit-kas-nominal');
                if (inpNom && typeof window.formatAngkaId === 'function') {
                    inpNom.value = window.formatAngkaId(detail.nominal);
                }
            });
            document.getElementById('modal-edit-kas').showModal();
        }
    }" @buka-edit-kas.window="muatData($event.detail)">
        <form method="POST" :action="'/admin/keuangan/kas-sederhana/' + kas.id" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2 text-xs">
                <div>
                    <span class="text-slate-500">No. Transaksi:</span>
                    <strong class="font-mono text-slate-900 ml-1" x-text="kas.nomor"></strong>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold"
                      :class="kas.jenis === 'masuk' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'"
                      x-text="kas.jenis === 'masuk' ? 'Uang Masuk' : 'Uang Keluar'"></span>
            </div>

            <div x-show="kas.is_sub_ledger" x-cloak class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900">
                Transaksi ini berasal dari modul terintegrasi (Tagihan Murid / Penggajian Tutor). Anda dapat mengubah ulang <strong>Kategori</strong> dan <strong>Sumber Dana (Cash/Bank)</strong>; nominal &amp; tanggal dikunci demi kecocokan sub-ledger.
            </div>

            <div>
                <x-komponen.ui.dropdown-searchable
                    name="kantong_kas_id"
                    id="edit-kas-kantong"
                    label="Sumber Dana / Kantong Kas *"
                    :opsi="$opsiKantongAktif"
                    :required="true"
                    ukuran="md"
                    placeholder="Pilih Cash / Bank..."
                    searchPlaceholder="Cari Kas Kecil, Kas Besar, BNI, BJB..."
                />
            </div>

            <div x-show="kas.jenis === 'masuk'">
                <x-komponen.ui.dropdown-searchable
                    name="kategori_label_id"
                    id="edit-kas-kat-masuk"
                    label="Kategori Pemasukan *"
                    :opsi="$opsiKatMasuk"
                    ukuran="md"
                    placeholder="Pilih Kategori Pemasukan..."
                    searchPlaceholder="Ketik nama kategori..."
                />
            </div>

            <div x-show="kas.jenis === 'keluar'">
                <x-komponen.ui.dropdown-searchable
                    name="kategori_label_id"
                    id="edit-kas-kat-keluar"
                    label="Kategori Pengeluaran *"
                    :opsi="$opsiKatKeluar"
                    ukuran="md"
                    placeholder="Pilih Kategori Pengeluaran..."
                    searchPlaceholder="Ketik nama kategori..."
                />
            </div>

            <template x-if="!kas.is_sub_ledger">
                <div class="space-y-3.5 pt-1">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                            <input type="date" name="tanggal" x-model="kas.tanggal" required class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-navy-800 py-2.5 min-h-[44px]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nominal (Rp) <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                                <input type="text" id="edit-kas-nominal" inputmode="numeric" autocomplete="off" data-rupiah name="nominal" required class="w-full text-sm font-mono font-bold rounded-xl border-slate-200 pl-9 pr-3 py-2.5 focus:border-navy-800 focus:ring-navy-800 min-h-[44px]">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pihak Terkait</label>
                        <input type="text" name="nama_pihak" x-model="kas.nama_pihak" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-navy-800 py-2.5 min-h-[44px]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Uraian</label>
                        <textarea name="keterangan" x-model="kas.keterangan" rows="2" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-navy-800 p-2.5"></textarea>
                    </div>
                </div>
            </template>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-edit-kas').close()" class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        @click="$el.closest('form').querySelectorAll('div[x-show]').forEach(d => { if (d.style.display === 'none') d.querySelectorAll('input[name=kategori_label_id]').forEach(i => i.disabled = true); else d.querySelectorAll('input[name=kategori_label_id]').forEach(i => i.disabled = false); })"
                        class="w-full sm:w-auto min-h-[44px] px-5 py-2.5 text-xs font-bold text-white bg-navy-800 hover:bg-navy-900 rounded-xl cursor-pointer">
                    Simpan Perubahan &amp; Sinkronkan Jurnal
                </button>
            </div>
        </form>
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 4: TRANSFER / PINDAH BUKU ANTAR-KANTONG --}}
<x-komponen.ui.modal-operasional
    id="modal-transfer-kantong"
    judul="Transfer Antar-Kantong Dana"
    subjudul="Pindah buku antar Kas Kecil, Kas Besar, Bank BNI, atau Bank BJB tanpa menggelembungkan pendapatan/beban"
    ikon="refresh"
    warnaIkon="sky"
    lebar="lg"
    :formAction="route('admin.keuangan.transfer_kantong.simpan')"
    formMethod="POST"
    teksSubmit="Catat Pindah Buku"
    varianSubmit="primary">

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transfer <span class="text-rose-500">*</span></label>
        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-navy-800 py-2.5 min-h-[44px]">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div>
            <x-komponen.ui.dropdown-searchable
                name="kantong_asal_id"
                id="transfer-asal"
                label="Dari Sumber Dana (Asal) *"
                :opsi="$opsiKantongAktif"
                :required="true"
                ukuran="md"
                placeholder="Pilih Kantong Asal..."
                searchPlaceholder="Cari sumber dana..."
            />
        </div>
        <div>
            <x-komponen.ui.dropdown-searchable
                name="kantong_tujuan_id"
                id="transfer-tujuan"
                label="Ke Sumber Dana (Tujuan) *"
                :opsi="$opsiKantongAktif"
                :required="true"
                ukuran="md"
                placeholder="Pilih Kantong Tujuan..."
                searchPlaceholder="Cari sumber dana..."
            />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Transfer (Rp) <span class="text-rose-500">*</span></label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-400">Rp</span>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal" placeholder="0" required class="w-full text-sm font-mono font-bold rounded-xl border-slate-200 pl-10 pr-3 py-2.5 focus:border-navy-800 focus:ring-navy-800 min-h-[44px]">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Pindah Buku (Opsional)</label>
        <input type="text" name="keterangan" placeholder="Contoh: Tarik tunai Bank BNI untuk pengisian Kas Kecil harian" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-navy-800 py-2.5 min-h-[44px]">
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 5: KELOLA SUMBER DANA / KANTONG KAS & BANK (CASH, BANK BNI, BANK BJB, DST.) --}}
<x-komponen.ui.modal-operasional
    id="modal-kelola-kantong"
    judul="Kelola Sumber Dana (Kas & Bank)"
    subjudul="Atur Kas Kecil, Kas Besar, Bank BNI, Bank BJB, atau tambah sumber dana baru"
    ikon="wallet"
    warnaIkon="navy"
    lebar="3xl">

    <div x-data="{
        tabKantong: 'daftar',
        editForm: {
            id: null,
            nama: '',
            kelompok: 'bank',
            nama_bank: '',
            nomor_rekening: '',
            atas_nama: '',
            saldo_awal: 0,
            deskripsi: '',
            is_default: false,
            is_aktif: true
        },
        kelompokTambah: 'bank',
        bukaEditKantong(k) {
            this.editForm = {
                id: k.id,
                nama: k.nama,
                kelompok: k.kelompok,
                nama_bank: k.nama_bank || '',
                nomor_rekening: k.nomor_rekening || '',
                atas_nama: k.atas_nama || '',
                saldo_awal: k.saldo_awal || 0,
                deskripsi: k.deskripsi || '',
                is_default: Boolean(k.is_default),
                is_aktif: Boolean(k.is_aktif)
            };
            this.tabKantong = 'edit';
            this.$nextTick(() => {
                const inpSaldo = document.getElementById('edit-kantong-saldo-awal');
                if (inpSaldo && typeof window.formatAngkaId === 'function') {
                    inpSaldo.value = window.formatAngkaId(k.saldo_awal || 0);
                }
            });
        }
    }" class="space-y-4">

        <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-2.5">
            <button type="button" @click="tabKantong = 'daftar'"
                    :class="tabKantong === 'daftar' ? 'bg-navy-900 text-white font-bold' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3.5 py-2 min-h-[40px] rounded-xl text-xs transition-all cursor-pointer">
                Daftar Sumber Dana ({{ count($semuaKantongKas) }})
            </button>
            <button type="button" @click="tabKantong = 'tambah'"
                    :class="tabKantong === 'tambah' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3.5 py-2 min-h-[40px] rounded-xl text-xs transition-all cursor-pointer">
                Tambah Sumber Dana
            </button>
            <button type="button" x-show="tabKantong === 'edit'" x-cloak
                    class="px-3.5 py-2 min-h-[40px] rounded-xl text-xs bg-amber-600 text-white font-bold">
                Edit Sumber Dana
            </button>
        </div>

        {{-- SUB-TAB DAFTAR KANTONG --}}
        <div x-show="tabKantong === 'daftar'" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[400px] overflow-y-auto pr-1">
                @foreach($semuaKantongKas as $ktg)
                    <div class="p-3.5 rounded-2xl border {{ $ktg->is_aktif ? 'border-slate-200 bg-white' : 'border-slate-200 bg-slate-50 opacity-75' }} space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h4 class="text-xs font-black text-slate-900">{{ $ktg->nama }}</h4>
                                    @if($ktg->is_default)
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-navy-50 text-navy-800 border border-navy-200">Default</span>
                                    @endif
                                    @if(!$ktg->is_aktif)
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-200 text-slate-600">Nonaktif</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $ktg->label_kelompok }}
                                    @if($ktg->akunKeuangan)
                                        | COA <span class="font-mono font-bold text-slate-700">{{ $ktg->akunKeuangan->kode_akun }}</span>
                                    @endif
                                </p>
                                @if($ktg->nomor_rekening)
                                    <p class="text-[11px] font-mono text-slate-600 mt-0.5">{{ $ktg->nama_bank }} {{ $ktg->nomor_rekening }}</p>
                                @endif
                            </div>
                            <span class="text-[11px] font-mono font-bold text-slate-700 shrink-0">
                                Awal: Rp {{ number_format($ktg->saldo_awal, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                            <button type="button" @click="bukaEditKantong({{ json_encode($ktg) }})"
                                    class="min-h-[40px] px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold cursor-pointer">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('admin.keuangan.kantong.hapus', $ktg->id) }}" onsubmit="return confirm('Hapus atau nonaktifkan sumber dana {{ $ktg->nama }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full min-h-[40px] px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold cursor-pointer">
                                    Hapus / Nonaktif
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- SUB-TAB TAMBAH KANTONG --}}
        <div x-show="tabKantong === 'tambah'" x-cloak>
            <form method="POST" action="{{ route('admin.keuangan.kantong.simpan') }}" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Sumber Dana <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" required placeholder="Contoh: Bank BRI Operasional / Cash Petty" class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kelompok Laporan <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-3 gap-1.5">
                            <label :class="kelompokTambah === 'kas_kecil' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'" class="flex items-center justify-center p-2 rounded-xl border text-[11px] font-bold cursor-pointer min-h-[44px] text-center">
                                <input type="radio" name="kelompok" value="kas_kecil" x-model="kelompokTambah" class="sr-only">
                                Kas Kecil
                            </label>
                            <label :class="kelompokTambah === 'kas_besar' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'" class="flex items-center justify-center p-2 rounded-xl border text-[11px] font-bold cursor-pointer min-h-[44px] text-center">
                                <input type="radio" name="kelompok" value="kas_besar" x-model="kelompokTambah" class="sr-only">
                                Kas Besar
                            </label>
                            <label :class="kelompokTambah === 'bank' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'" class="flex items-center justify-center p-2 rounded-xl border text-[11px] font-bold cursor-pointer min-h-[44px] text-center">
                                <input type="radio" name="kelompok" value="bank" x-model="kelompokTambah" class="sr-only">
                                Bank
                            </label>
                        </div>
                    </div>
                </div>

                <div x-show="kelompokTambah === 'bank'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Bank</label>
                        <input type="text" name="nama_bank" placeholder="BNI / BJB / BRI" class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Rekening</label>
                        <input type="text" name="nomor_rekening" placeholder="Nomor rekening..." class="w-full text-xs font-mono rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Atas Nama</label>
                        <input type="text" name="atas_nama" placeholder="PKBM Pintar Berbakat" class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Saldo Awal (Rp)</label>
                        <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="saldo_awal" value="0" class="w-full text-xs font-mono rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-200 w-full min-h-[44px] cursor-pointer">
                            <input type="checkbox" name="is_default" value="1" class="rounded border-slate-300 text-navy-800">
                            <span class="text-xs font-semibold text-slate-700">Jadikan Sumber Dana Default</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan</label>
                    <input type="text" name="deskripsi" placeholder="Peruntukan kantong dana..." class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="tabKantong = 'daftar'" class="w-full sm:w-auto min-h-[44px] px-4 py-2 text-xs font-bold text-slate-700 bg-slate-100 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl cursor-pointer">Simpan Sumber Dana</button>
                </div>
            </form>
        </div>

        {{-- SUB-TAB EDIT KANTONG --}}
        <div x-show="tabKantong === 'edit'" x-cloak>
            <form method="POST" :action="'/admin/keuangan/kantong-kas/' + editForm.id" class="space-y-3.5">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Sumber Dana <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" x-model="editForm.nama" required class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kelompok Laporan <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-3 gap-1.5">
                            <label :class="editForm.kelompok === 'kas_kecil' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'" class="flex items-center justify-center p-2 rounded-xl border text-[11px] font-bold cursor-pointer min-h-[44px] text-center">
                                <input type="radio" name="kelompok" value="kas_kecil" x-model="editForm.kelompok" class="sr-only">
                                Kas Kecil
                            </label>
                            <label :class="editForm.kelompok === 'kas_besar' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'" class="flex items-center justify-center p-2 rounded-xl border text-[11px] font-bold cursor-pointer min-h-[44px] text-center">
                                <input type="radio" name="kelompok" value="kas_besar" x-model="editForm.kelompok" class="sr-only">
                                Kas Besar
                            </label>
                            <label :class="editForm.kelompok === 'bank' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200'" class="flex items-center justify-center p-2 rounded-xl border text-[11px] font-bold cursor-pointer min-h-[44px] text-center">
                                <input type="radio" name="kelompok" value="bank" x-model="editForm.kelompok" class="sr-only">
                                Bank
                            </label>
                        </div>
                    </div>
                </div>

                <div x-show="editForm.kelompok === 'bank'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Bank</label>
                        <input type="text" name="nama_bank" x-model="editForm.nama_bank" class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Rekening</label>
                        <input type="text" name="nomor_rekening" x-model="editForm.nomor_rekening" class="w-full text-xs font-mono rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Atas Nama</label>
                        <input type="text" name="atas_nama" x-model="editForm.atas_nama" class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Saldo Awal (Rp)</label>
                        <input type="text" id="edit-kantong-saldo-awal" inputmode="numeric" autocomplete="off" data-rupiah name="saldo_awal" class="w-full text-xs font-mono rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 min-h-[44px] cursor-pointer mt-auto">
                        <input type="checkbox" name="is_default" value="1" x-model="editForm.is_default" class="rounded border-slate-300 text-navy-800">
                        <span class="text-xs font-semibold text-slate-700">Default</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 min-h-[44px] cursor-pointer mt-auto">
                        <input type="checkbox" name="is_aktif" value="1" x-model="editForm.is_aktif" class="rounded border-slate-300 text-navy-800">
                        <span class="text-xs font-semibold text-slate-700">Status Aktif</span>
                    </label>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="tabKantong = 'daftar'" class="w-full sm:w-auto min-h-[44px] px-4 py-2 text-xs font-bold text-slate-700 bg-slate-100 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] px-5 py-2 text-xs font-bold text-white bg-navy-800 hover:bg-navy-900 rounded-xl cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 6: CETAK PDF A4 & EKSPOR EXCEL (.XLSX) LAPORAN KEUANGAN --}}
<x-komponen.ui.modal-operasional
    id="modal-cetak-keuangan"
    judul="Cetak & Ekspor Laporan Keuangan"
    subjudul="Laporan lengkap mencakup Kas Kecil, Kas Besar, Bank BNI, Bank BJB, Kategori, BKU, Laba Rugi, & Neraca"
    ikon="dokumen"
    warnaIkon="navy"
    lebar="xl">

    <form id="form-ekspor-keuangan" method="GET" action="{{ route('admin.keuangan.cetak_laporan') }}" target="_blank" x-data="{ modeCetak: 'bulan' }" class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="jenis"
                    id="cetak-jenis-laporan"
                    label="Jenis Laporan *"
                    :opsi="[
                        'bku' => 'Buku Kas Umum (BKU) + Rangkuman Kas & Bank',
                        'masuk' => 'Rekap Penerimaan Kas Masuk',
                        'keluar' => 'Rekap Pengeluaran Kas Keluar',
                        'arus_kas' => 'Laporan Arus Kas & Likuiditas',
                        'laba_rugi' => 'Laporan Laba Rugi / Surplus-Defisit',
                        'neraca_saldo' => 'Neraca Saldo (Trial Balance)',
                    ]"
                    value="bku"
                    :required="true"
                    ukuran="md"
                />
            </div>
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="kantong_kas_id"
                    id="cetak-kantong-kas"
                    label="Filter Sumber Dana / Kantong"
                    :opsi="$opsiKantongFilter"
                    value=""
                    ukuran="md"
                />
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-2">Periode Laporan <span class="text-rose-500">*</span></label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <label :class="modeCetak === 'setengah_bulan' ? 'border-navy-600 bg-navy-50 text-navy-900 ring-1 ring-navy-600' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                       class="flex flex-col items-center justify-center p-2.5 rounded-xl border cursor-pointer transition-all text-center min-h-[52px]">
                    <input type="radio" name="mode" value="setengah_bulan" x-model="modeCetak" class="sr-only">
                    <span class="text-xs font-bold">Setengah Bulan</span>
                    <span class="text-[10px] text-slate-500">Tgl 1-15 / 16-akhir</span>
                </label>
                <label :class="modeCetak === 'rentang_hari' ? 'border-navy-600 bg-navy-50 text-navy-900 ring-1 ring-navy-600' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                       class="flex flex-col items-center justify-center p-2.5 rounded-xl border cursor-pointer transition-all text-center min-h-[52px]">
                    <input type="radio" name="mode" value="rentang_hari" x-model="modeCetak" class="sr-only">
                    <span class="text-xs font-bold">Rentang Hari</span>
                    <span class="text-[10px] text-slate-500">Bebas pilih tanggal</span>
                </label>
                <label :class="modeCetak === 'bulan' ? 'border-navy-600 bg-navy-50 text-navy-900 ring-1 ring-navy-600' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                       class="flex flex-col items-center justify-center p-2.5 rounded-xl border cursor-pointer transition-all text-center min-h-[52px]">
                    <input type="radio" name="mode" value="bulan" x-model="modeCetak" class="sr-only">
                    <span class="text-xs font-bold">1 Bulan Penuh</span>
                    <span class="text-[10px] text-slate-500">Bulan &amp; tahun</span>
                </label>
                <label :class="modeCetak === 'tahun' ? 'border-navy-600 bg-navy-50 text-navy-900 ring-1 ring-navy-600' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                       class="flex flex-col items-center justify-center p-2.5 rounded-xl border cursor-pointer transition-all text-center min-h-[52px]">
                    <input type="radio" name="mode" value="tahun" x-model="modeCetak" class="sr-only">
                    <span class="text-xs font-bold">1 Tahun Penuh</span>
                    <span class="text-[10px] text-slate-500">Tahun anggaran</span>
                </label>
            </div>
        </div>

        <div x-show="modeCetak === 'rentang_hari'" x-cloak class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_awal" :disabled="modeCetak !== 'rentang_hari'" value="{{ date('Y-m-01') }}" class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai</label>
                <input type="date" name="tanggal_akhir" :disabled="modeCetak !== 'rentang_hari'" value="{{ date('Y-m-d') }}" class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
            </div>
        </div>

        <div x-show="modeCetak !== 'rentang_hari'" class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div x-show="modeCetak === 'setengah_bulan' || modeCetak === 'bulan'">
                <x-komponen.ui.dropdown-searchable
                    name="bulan"
                    id="cetak-bulan"
                    label="Bulan"
                    :opsi="$opsiBulanCetak"
                    :value="(string) date('n')"
                    ukuran="md"
                />
            </div>
            <div x-show="modeCetak === 'setengah_bulan'">
                <x-komponen.ui.dropdown-searchable
                    name="paruh"
                    id="cetak-paruh"
                    label="Paruh Waktu"
                    :opsi="['1' => 'Paruh 1 (Tgl 01-15)', '2' => 'Paruh 2 (Tgl 16-Akhir)']"
                    :value="(int) date('j') <= 15 ? '1' : '2'"
                    ukuran="md"
                />
            </div>
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="tahun"
                    id="cetak-tahun"
                    label="Tahun Anggaran"
                    :opsi="$opsiTahunCetak"
                    :value="(string) $tahun"
                    ukuran="md"
                />
            </div>
        </div>

        <div>
            <x-komponen.ui.dropdown-searchable
                name="kategori_id"
                id="cetak-kategori-kas"
                label="Filter Kategori Kas (Opsional)"
                :opsi="$opsiSemuaKatFilter"
                value=""
                ukuran="md"
            />
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 pt-3 border-t border-slate-100">
            <button type="button" onclick="document.getElementById('modal-cetak-keuangan').close()" class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl cursor-pointer">
                Tutup
            </button>
            <button type="submit"
                    formaction="{{ route('admin.keuangan.ekspor_excel') }}"
                    formtarget="_self"
                    class="w-full sm:w-auto min-h-[44px] px-5 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl inline-flex items-center justify-center gap-1.5 cursor-pointer">
                <x-komponen.ikon nama="download" kelas="w-4 h-4" />
                <span>Ekspor Excel (.xlsx)</span>
            </button>
            <button type="submit"
                    formaction="{{ route('admin.keuangan.cetak_laporan') }}"
                    formtarget="_blank"
                    class="w-full sm:w-auto min-h-[44px] px-5 py-2.5 text-xs font-bold text-white bg-navy-800 hover:bg-navy-900 rounded-xl inline-flex items-center justify-center gap-1.5 cursor-pointer">
                <x-komponen.ikon nama="printer" kelas="w-4 h-4" />
                <span>Cetak / PDF (A4)</span>
            </button>
        </div>
    </form>
</x-komponen.ui.modal-operasional>

{{-- MODAL 7: KELOLA MASTER KATEGORI KAS --}}
<x-komponen.ui.modal-operasional
    id="modal-kelola-kategori"
    judul="Kelola Master Kategori Kas"
    subjudul="Atur kategori pemasukan & pengeluaran operasional serta pemetaan akun akuntansi"
    ikon="cog"
    warnaIkon="navy"
    lebar="3xl">

    <div x-data="{
        tabKategori: 'daftar',
        searchKategori: '',
        filterJenis: 'semua',
        formEdit: { id: null, nama_label: '', jenis: 'keluar', kode_akun_pemetaan: '', deskripsi: '', is_aktif: true, urutan: 1 },
        bukaEdit(kat) {
            this.formEdit = {
                id: kat.id,
                nama_label: kat.nama_label,
                jenis: kat.jenis,
                kode_akun_pemetaan: kat.kode_akun_pemetaan || '',
                deskripsi: kat.deskripsi || '',
                is_aktif: Boolean(kat.is_aktif),
                urutan: kat.urutan || 1
            };
            this.tabKategori = 'edit';
            this.$nextTick(() => {
                window.dispatchEvent(new CustomEvent('set-dropdown-value', { detail: { id: 'edit-kat-coa', value: String(kat.kode_akun_pemetaan || '') } }));
            });
        }
    }" class="space-y-4">

        <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-2.5">
            <button type="button" @click="tabKategori = 'daftar'"
                    :class="tabKategori === 'daftar' ? 'bg-navy-900 text-white font-bold' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3.5 py-2 min-h-[40px] rounded-xl text-xs transition-all cursor-pointer">
                Daftar Kategori ({{ count($daftarSemuaKategori) }})
            </button>
            <button type="button" @click="tabKategori = 'tambah'"
                    :class="tabKategori === 'tambah' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-3.5 py-2 min-h-[40px] rounded-xl text-xs transition-all cursor-pointer">
                Tambah Kategori
            </button>
            <button type="button" x-show="tabKategori === 'edit'" x-cloak
                    class="px-3.5 py-2 min-h-[40px] rounded-xl text-xs bg-amber-600 text-white font-bold">
                Edit Kategori
            </button>
        </div>

        <div x-show="tabKategori === 'daftar'" class="space-y-3">
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="text" x-model="searchKategori" placeholder="Cari kategori atau kode akun..." class="flex-1 text-xs rounded-xl border-slate-200 py-2 px-3 min-h-[40px]">
                <div class="flex items-center gap-1 p-1 bg-slate-100 rounded-xl shrink-0">
                    <button type="button" @click="filterJenis = 'semua'" :class="filterJenis === 'semua' ? 'bg-white text-slate-900 font-bold' : 'text-slate-600'" class="px-3 py-1.5 rounded-lg text-xs cursor-pointer">Semua</button>
                    <button type="button" @click="filterJenis = 'masuk'" :class="filterJenis === 'masuk' ? 'bg-emerald-600 text-white font-bold' : 'text-slate-600'" class="px-3 py-1.5 rounded-lg text-xs cursor-pointer">Masuk</button>
                    <button type="button" @click="filterJenis = 'keluar'" :class="filterJenis === 'keluar' ? 'bg-rose-600 text-white font-bold' : 'text-slate-600'" class="px-3 py-1.5 rounded-lg text-xs cursor-pointer">Keluar</button>
                </div>
            </div>

            <div class="max-h-[360px] overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl">
                @foreach($daftarSemuaKategori as $kat)
                    <div x-show="(filterJenis === 'semua' || filterJenis === '{{ $kat->jenis }}') && ('{{ strtolower(addslashes($kat->nama_label . ' ' . $kat->kode_akun_pemetaan)) }}'.includes(searchKategori.toLowerCase().trim()))"
                         class="p-3 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-xs font-bold text-slate-900">{{ $kat->nama_label }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $kat->jenis === 'masuk' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $kat->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}
                                </span>
                                @if(!$kat->is_aktif)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Nonaktif</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                COA: <span class="font-mono font-bold text-slate-700">{{ $kat->akunPemetaan ? $kat->akunPemetaan->kode_akun . ' - ' . $kat->akunPemetaan->nama_akun : ($kat->kode_akun_pemetaan ?: 'Otomatis') }}</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" @click="bukaEdit({{ json_encode($kat) }})" class="min-h-[38px] px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold cursor-pointer">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('admin.keuangan.kategori.hapus', $kat->id) }}" onsubmit="return confirm('Hapus atau nonaktifkan kategori {{ $kat->nama_label }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="min-h-[38px] px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div x-show="tabKategori === 'tambah'" x-cloak>
            <form method="POST" action="{{ route('admin.keuangan.kategori.simpan') }}" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_label" required placeholder="Contoh: Biaya Wisuda Murid" class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                    <div x-data="{ selectedJenis: 'keluar' }">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Aliran <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-2 gap-2">
                            <label :class="selectedJenis === 'masuk' ? 'bg-emerald-50 border-emerald-500 text-emerald-800 font-bold' : 'bg-white border-slate-200 text-slate-600'" class="flex items-center justify-center p-2.5 rounded-xl border cursor-pointer min-h-[44px] text-xs">
                                <input type="radio" name="jenis" value="masuk" x-model="selectedJenis" class="sr-only">
                                Uang Masuk
                            </label>
                            <label :class="selectedJenis === 'keluar' ? 'bg-rose-50 border-rose-500 text-rose-800 font-bold' : 'bg-white border-slate-200 text-slate-600'" class="flex items-center justify-center p-2.5 rounded-xl border cursor-pointer min-h-[44px] text-xs">
                                <input type="radio" name="jenis" value="keluar" x-model="selectedJenis" class="sr-only">
                                Uang Keluar
                            </label>
                        </div>
                    </div>
                </div>
                <x-komponen.ui.dropdown-searchable
                    name="kode_akun_pemetaan"
                    id="tambah-kat-coa"
                    label="Pemetaan Akun Akuntansi / COA (Opsional)"
                    :opsi="$opsiCoaPemetaan"
                    value=""
                    ukuran="md"
                />
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" class="w-full text-xs rounded-xl border-slate-200 p-2.5"></textarea>
                </div>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="tabKategori = 'daftar'" class="w-full sm:w-auto min-h-[44px] px-4 py-2 text-xs font-bold text-slate-700 bg-slate-100 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl cursor-pointer">Simpan Kategori</button>
                </div>
            </form>
        </div>

        <div x-show="tabKategori === 'edit'" x-cloak>
            <form method="POST" :action="'/admin/keuangan/kategori/' + formEdit.id" class="space-y-3.5">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_label" x-model="formEdit.nama_label" required class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Aliran <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-2 gap-2">
                            <label :class="formEdit.jenis === 'masuk' ? 'bg-emerald-50 border-emerald-500 text-emerald-800 font-bold' : 'bg-white border-slate-200 text-slate-600'" class="flex items-center justify-center p-2.5 rounded-xl border cursor-pointer min-h-[44px] text-xs">
                                <input type="radio" name="jenis" value="masuk" x-model="formEdit.jenis" class="sr-only">
                                Uang Masuk
                            </label>
                            <label :class="formEdit.jenis === 'keluar' ? 'bg-rose-50 border-rose-500 text-rose-800 font-bold' : 'bg-white border-slate-200 text-slate-600'" class="flex items-center justify-center p-2.5 rounded-xl border cursor-pointer min-h-[44px] text-xs">
                                <input type="radio" name="jenis" value="keluar" x-model="formEdit.jenis" class="sr-only">
                                Uang Keluar
                            </label>
                        </div>
                    </div>
                </div>
                <x-komponen.ui.dropdown-searchable
                    name="kode_akun_pemetaan"
                    id="edit-kat-coa"
                    label="Pemetaan Akun Akuntansi / COA (Opsional)"
                    :opsi="$opsiCoaPemetaan"
                    value=""
                    ukuran="md"
                />
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" x-model="formEdit.deskripsi" rows="2" class="w-full text-xs rounded-xl border-slate-200 p-2.5"></textarea>
                </div>
                <label class="flex items-center gap-2.5 p-3 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                    <input type="checkbox" name="is_aktif" value="1" x-model="formEdit.is_aktif" class="rounded border-slate-300 text-navy-800">
                    <span class="text-xs font-semibold text-slate-700">Aktifkan Kategori</span>
                </label>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="tabKategori = 'daftar'" class="w-full sm:w-auto min-h-[44px] px-4 py-2 text-xs font-bold text-slate-700 bg-slate-100 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] px-5 py-2 text-xs font-bold text-white bg-navy-800 hover:bg-navy-900 rounded-xl cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 8: TAMBAH AKUN COA --}}
<x-komponen.ui.modal-operasional
    id="modal-tambah-akun"
    judul="Tambah Bagan Akun Perkiraan (COA)"
    subjudul="Tambah akun buku besar baru untuk perluasan klasifikasi akuntansi"
    ikon="plus"
    warnaIkon="navy"
    lebar="lg"
    :formAction="route('admin.keuangan.akun.simpan')"
    formMethod="POST"
    teksSubmit="Simpan Akun Perkiraan"
    varianSubmit="primary">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Kode Akun <span class="text-rose-500">*</span></label>
            <input type="text" name="kode_akun" required placeholder="Misal: 1110 / 5208" class="w-full text-xs font-mono rounded-xl border-slate-200 py-2.5 min-h-[44px]">
        </div>
        <div>
            <x-komponen.ui.dropdown-searchable
                name="kategori"
                id="tambah-akun-kategori"
                label="Kategori Akun *"
                :opsi="[
                    'aset' => 'Aset / Harta (1xxx)',
                    'kewajiban' => 'Kewajiban / Utang (2xxx)',
                    'ekuitas' => 'Ekuitas / Modal (3xxx)',
                    'pendapatan' => 'Pendapatan (4xxx)',
                    'beban' => 'Beban Operasional (5xxx)',
                ]"
                value="beban"
                :required="true"
                ukuran="md"
            />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Akun Perkiraan <span class="text-rose-500">*</span></label>
        <input type="text" name="nama_akun" required placeholder="Misal: Bank BRI Operasional PKBM" class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <x-komponen.ui.dropdown-searchable
                name="saldo_normal"
                id="tambah-akun-saldo-normal"
                label="Saldo Normal *"
                :opsi="['debit' => 'Debit (Bertambah di Debit)', 'kredit' => 'Kredit (Bertambah di Kredit)']"
                value="debit"
                :required="true"
                ukuran="md"
            />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Saldo Awal (Rp)</label>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="saldo_awal" value="0" class="w-full text-xs font-mono rounded-xl border-slate-200 py-2.5 min-h-[44px]">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Akun</label>
        <textarea name="deskripsi" rows="2" class="w-full text-xs rounded-xl border-slate-200 p-2.5"></textarea>
    </div>
    <input type="hidden" name="is_aktif" value="1">
</x-komponen.ui.modal-operasional>

{{-- MODAL 9: JURNAL PENYESUAIAN MANUAL --}}
<x-komponen.ui.modal-operasional
    id="modal-tambah-jurnal"
    judul="Jurnal Penyesuaian & Umum Manual"
    subjudul="Pencatatan penyesuaian akuntansi berimbang (Debit & Kredit Seimbang)"
    ikon="document"
    warnaIkon="navy"
    lebar="3xl"
    :formAction="route('admin.keuangan.jurnal.simpan')"
    formMethod="POST"
    enctype="multipart/form-data"
    teksSubmit="Posting Jurnal Umum"
    varianSubmit="primary">

    <div x-data="{
        rows: [
            { akun_id: '', debit: 0, kredit: 0, keterangan_baris: '' },
            { akun_id: '', debit: 0, kredit: 0, keterangan_baris: '' }
        ],
        tambahBaris() { this.rows.push({ akun_id: '', debit: 0, kredit: 0, keterangan_baris: '' }); },
        hapusBaris(idx) { if (this.rows.length > 2) this.rows.splice(idx, 1); },
        get totalDebit() { return this.rows.reduce((s, r) => s + (parseFloat(r.debit) || 0), 0); },
        get totalKredit() { return this.rows.reduce((s, r) => s + (parseFloat(r.kredit) || 0), 0); },
        get selisih() { return Math.abs(this.totalDebit - this.totalKredit); },
        get isBalanced() { return this.totalDebit > 0 && Math.abs(this.totalDebit - this.totalKredit) < 0.01; }
    }" class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Referensi (Opsional)</label>
                <input type="text" name="nomor_referensi" placeholder="ADJ-2027-01" class="w-full text-xs font-mono rounded-xl border-slate-200 py-2.5 min-h-[44px]">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Jurnal <span class="text-rose-500">*</span></label>
            <input type="text" name="uraian" required placeholder="Contoh: Penyesuaian saldo akhir periode..." class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
        </div>
        <div class="border border-slate-200 rounded-xl overflow-hidden">
            <div class="p-2.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <span class="text-xs font-bold text-slate-700">Rincian Akun Berimbang</span>
                <button type="button" @click="tambahBaris()" class="text-xs font-bold text-navy-800 hover:underline cursor-pointer">Tambah Baris</button>
            </div>
            <div class="p-3 space-y-2 max-h-[260px] overflow-y-auto">
                <template x-for="(row, idx) in rows" :key="idx">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center p-2 rounded-lg bg-slate-50 border border-slate-100">
                        <div class="sm:col-span-5">
                            <input type="hidden" :name="'akun_id[' + idx + ']'" :value="row.akun_id">
                            <div x-data="{ cariAk: '', bukaAk: false, labelAk: '', opsiAk: @js($daftarAkun->map(fn($a) => ['id' => (string)$a->id, 'label' => '['.$a->kode_akun.'] '.$a->nama_akun])->values()) }" class="relative" @click.away="bukaAk = false">
                                <button type="button" @click="bukaAk = !bukaAk" class="w-full text-left text-xs bg-white border border-slate-200 rounded-lg px-2.5 py-2 truncate cursor-pointer">
                                    <span x-text="labelAk || 'Pilih Akun Perkiraan...'" :class="labelAk ? 'text-slate-900 font-semibold' : 'text-slate-400'"></span>
                                </button>
                                <div x-show="bukaAk" x-cloak class="absolute z-50 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-lg p-1.5 space-y-1">
                                    <input type="text" x-model="cariAk" placeholder="Cari akun..." class="w-full text-xs border-slate-200 rounded-lg px-2 py-1">
                                    <div class="max-h-40 overflow-y-auto">
                                        <template x-for="opt in opsiAk.filter(o => o.label.toLowerCase().includes(cariAk.toLowerCase()))" :key="opt.id">
                                            <button type="button" @click="row.akun_id = opt.id; labelAk = opt.label; bukaAk = false;" class="w-full text-left px-2 py-1.5 text-xs hover:bg-slate-100 rounded-lg truncate cursor-pointer" x-text="opt.label"></button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sm:col-span-3">
                            <input type="hidden" :name="'debit[' + idx + ']'" :value="row.debit">
                            <input type="text" inputmode="numeric" autocomplete="off"
                                   :value="row.debit ? Number(row.debit).toLocaleString('id-ID') : ''"
                                   @input="row.debit = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(row.debit)"
                                   placeholder="Debit (0)" class="w-full text-xs font-mono rounded-lg border-slate-200 px-2.5 py-2">
                        </div>
                        <div class="sm:col-span-3">
                            <input type="hidden" :name="'kredit[' + idx + ']'" :value="row.kredit">
                            <input type="text" inputmode="numeric" autocomplete="off"
                                   :value="row.kredit ? Number(row.kredit).toLocaleString('id-ID') : ''"
                                   @input="row.kredit = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(row.kredit)"
                                   placeholder="Kredit (0)" class="w-full text-xs font-mono rounded-lg border-slate-200 px-2.5 py-2">
                        </div>
                        <div class="sm:col-span-1 text-center">
                            <button type="button" @click="hapusBaris(idx)" x-show="rows.length > 2" class="text-rose-500 hover:text-rose-700 p-1 cursor-pointer">
                                <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5" />
                            </button>
                        </div>
                    </div>
                </template>
            </div>
            <div class="p-3 bg-slate-100 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-4">
                    <span>Debit: <strong class="font-mono" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(totalDebit)"></strong></span>
                    <span>Kredit: <strong class="font-mono" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(totalKredit)"></strong></span>
                </div>
                <span x-show="isBalanced" class="px-2.5 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 font-bold">SEIMBANG</span>
                <span x-show="!isBalanced" class="px-2.5 py-0.5 rounded-lg bg-rose-100 text-rose-800 font-bold" x-text="'Selisih Rp ' + new Intl.NumberFormat('id-ID').format(selisih)"></span>
            </div>
        </div>
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 10: IMPOR KAS PEGAWAI PRESENSI PIKAT --}}
<x-komponen.ui.modal-operasional
    id="modal-impor-kas-pegawai"
    judul="Impor Rekap Kas Honor Pegawai"
    subjudul="Integrasi otomatis pembukuan honor kehadiran & lembur pegawai dari Presensi Pikat"
    ikon="download"
    warnaIkon="navy"
    lebar="lg"
    :formAction="route('admin.keuangan.kas_pegawai_presensi.import')"
    formMethod="POST"
    enctype="multipart/form-data"
    teksSubmit="Proses & Catat ke Buku Kas"
    varianSubmit="primary">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div>
            <x-komponen.ui.dropdown-searchable
                name="mode_pembukuan"
                id="impor-mode-pembukuan"
                label="Mode Pembukuan Kas *"
                :opsi="[
                    'per_role' => 'Terpisah per Peran (Admin & Kepsek)',
                    'per_pegawai' => 'Terpisah per Pegawai',
                    'gabungan' => 'Gabungan (1 Transaksi Total)',
                ]"
                value="per_role"
                :required="true"
                ukuran="md"
            />
        </div>
        <div>
            <x-komponen.ui.dropdown-searchable
                name="kantong_kas_id"
                id="impor-kantong-kas"
                label="Dibayar dari Sumber Dana *"
                :opsi="$opsiKantongAktif"
                :value="$defaultKantongId"
                :required="true"
                ukuran="md"
            />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pembukuan Kas <span class="text-rose-500">*</span></label>
        <input type="date" name="tanggal_pembukuan" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 py-2.5 min-h-[44px]">
    </div>

    <div>
        <x-komponen.ui.drag-drop-upload
            name="file_rekap_pegawai"
            label="Berkas Rekapitulasi Pegawai (JSON / CSV)"
            accept=".json,.csv,text/csv,application/json"
            :required="true"
            hint="Format: JSON atau CSV hasil ekspor Presensi Pikat (Maks. 5MB)"
            height="h-28"
            :crop="false"
        />
    </div>
</x-komponen.ui.modal-operasional>

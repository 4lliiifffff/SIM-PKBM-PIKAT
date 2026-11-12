@php
    $modePanel = $mode ?? 'buat';
    $apiKeyTersedia = !empty(\App\Services\LayananEkstraksiDokumen::ambilApiKey());
    $modelAktif = \App\Services\LayananEkstraksiDokumen::ambilModel();
    $targetNamaAwal = isset($murid) ? (string) ($murid->nama_lengkap ?? '') : '';
    $targetNikAwal = isset($murid) ? (string) ($murid->nik ?? '') : '';
@endphp

<div x-data="{
    mode: @js($modePanel),
    targetNamaAwal: @js($targetNamaAwal),
    targetNikAwal: @js($targetNikAwal),
    memindai: false,
    pesanNotif: null,
    tipeNotif: 'sukses',
    ringkasan: null,
    peringatanValidasi: null,
    peringatanDewasa: false,
    peringatanBedaMurid: null,
    fileDokumen: null,
    hasilData: null,
    daftarAnggota: [],
    anggotaTerpilihIndex: null,
    perluPilihAnggota: false,
    fieldDiisiOlehScan: [],
    pilihBerkas(e) {
        if (e.target.files && e.target.files[0]) {
            this.fileDokumen = e.target.files[0];
        }
    },
    normalisasiTeks(v) {
        return String(v || '').toLowerCase().replace(/[^a-z0-9\s]/g, ' ').replace(/\s+/g, ' ').trim();
    },
    normalisasiNik(v) {
        return String(v || '').replace(/\D/g, '');
    },
    bersihkanFieldScanSebelumnya() {
        this.fieldDiisiOlehScan.forEach((selector) => {
            const el = document.querySelector(selector);
            if (el) {
                el.value = el.dataset.nilaiAwalSebelumScan ?? '';
                el.classList.remove('ring-2', 'ring-emerald-400', 'bg-emerald-50/50');
            }
        });
        this.fieldDiisiOlehScan = [];
    },
    setVal(selector, val) {
        const el = document.querySelector(selector);
        if (!el || val === undefined || val === null || val === '') {
            return;
        }
        if (el.dataset.nilaiAwalSebelumScan === undefined) {
            el.dataset.nilaiAwalSebelumScan = el.value ?? '';
        }
        el.value = val;
        if (!this.fieldDiisiOlehScan.includes(selector)) {
            this.fieldDiisiOlehScan.push(selector);
        }
        el.classList.add('ring-2', 'ring-emerald-400', 'bg-emerald-50/50');
        setTimeout(() => {
            el.classList.remove('ring-2', 'ring-emerald-400', 'bg-emerald-50/50');
        }, 4000);
    },
    terapkanDataKeForm(d, dariGantiAnggota = false) {
        if (dariGantiAnggota) {
            this.bersihkanFieldScanSebelumnya();
        }

        // Tab Identitas & Tinggal (A-B)
        this.setVal('input[name=nama_lengkap]', d.nama_lengkap);
        this.setVal('input[name=nama_panggilan]', d.nama_panggilan);
        this.setVal('input[name=nik]', d.nik);
        this.setVal('input[name=nisn]', d.nisn);
        this.setVal('select[name=jenis_kelamin]', d.jenis_kelamin);
        this.setVal('input[name=tempat_lahir]', d.tempat_lahir);
        this.setVal('input[name=tanggal_lahir]', d.tanggal_lahir);
        this.setVal('input[name=agama]', d.agama);
        this.setVal('input[name=kewarganegaraan]', d.kewarganegaraan);
        this.setVal('input[name=anak_keberapa]', d.anak_keberapa);
        this.setVal('textarea[name=alamat_lengkap]', d.alamat_gabungan || d.alamat_lengkap);

        // Tab Pendidikan (D)
        this.setVal('input[name=pendidikan_sebelumnya_lulusan]', d.pendidikan_sebelumnya_lulusan);
        this.setVal('input[name=pendidikan_sebelumnya_nomor_sttb]', d.pendidikan_sebelumnya_nomor_sttb);
        this.setVal('input[name=pendidikan_sebelumnya_tanggal_sttb]', d.pendidikan_sebelumnya_tanggal_sttb);

        // Tab Orang Tua & Wali (E-G)
        this.setVal('input[name=nama_ayah]', d.nama_ayah);
        this.setVal('input[name=tempat_lahir_ayah]', d.tempat_lahir_ayah);
        this.setVal('input[name=tanggal_lahir_ayah]', d.tanggal_lahir_ayah);
        this.setVal('input[name=agama_ayah]', d.agama_ayah);
        this.setVal('input[name=pekerjaan_ayah]', d.pekerjaan_ayah);
        this.setVal('input[name=pendidikan_ayah]', d.pendidikan_ayah);

        this.setVal('input[name=nama_ibu]', d.nama_ibu);
        this.setVal('input[name=tempat_lahir_ibu]', d.tempat_lahir_ibu);
        this.setVal('input[name=tanggal_lahir_ibu]', d.tanggal_lahir_ibu);
        this.setVal('input[name=agama_ibu]', d.agama_ibu);
        this.setVal('input[name=pekerjaan_ibu]', d.pekerjaan_ibu);
        this.setVal('input[name=pendidikan_ibu]', d.pendidikan_ibu);

        this.setVal('input[name=nama_wali]', d.nama_wali);

        // Usulkan Username & Email pada mode buat jika masih kosong
        if (this.mode === 'buat') {
            const elUser = document.querySelector('input[name=nama_pengguna]');
            if (elUser && (!elUser.value || dariGantiAnggota)) {
                if (d.nisn) {
                    this.setVal('input[name=nama_pengguna]', d.nisn);
                } else if (d.nik) {
                    this.setVal('input[name=nama_pengguna]', d.nik);
                } else if (d.nama_lengkap) {
                    const slug = d.nama_lengkap.toLowerCase().replace(/[^a-z0-9]/g, '.').replace(/\.+/g, '.').replace(/^\.|\.$/g, '');
                    this.setVal('input[name=nama_pengguna]', slug.slice(0, 25));
                }
            }

            const elEmail = document.querySelector('input[name=email]');
            if (elEmail && (!elEmail.value || dariGantiAnggota) && elUser && elUser.value) {
                this.setVal('input[name=email]', elUser.value + '@simpikat.sch.id');
            }
        }

        this.peringatanDewasa = Boolean(d.adalah_orang_tua_atau_dewasa);
        this.cekKecocokanEdit(d);
    },
    cekKecocokanEdit(d) {
        this.peringatanBedaMurid = null;
        if (this.mode !== 'edit') {
            return;
        }
        const nikAwal = this.normalisasiNik(this.targetNikAwal);
        const nikBaru = this.normalisasiNik(d.nik);
        if (nikAwal && nikBaru && nikAwal !== nikBaru) {
            this.peringatanBedaMurid = 'Perhatian: NIK anggota terpilih (' + nikBaru + ') berbeda dengan NIK murid di Buku Induk (' + nikAwal + '). Pastikan pilihan sudah tepat sebelum menekan Simpan Perubahan.';
            return;
        }
        const namaAwal = this.normalisasiTeks(this.targetNamaAwal);
        const namaBaru = this.normalisasiTeks(d.nama_lengkap);
        if (namaAwal && namaBaru && namaAwal !== namaBaru && !namaBaru.includes(namaAwal) && !namaAwal.includes(namaBaru)) {
            this.peringatanBedaMurid = 'Perhatian: Nama anggota terpilih (' + (d.nama_lengkap || '-') + ') berbeda dengan nama murid di Buku Induk (' + this.targetNamaAwal + '). Pastikan pilihan sudah tepat sebelum menekan Simpan Perubahan.';
        }
    },
    pilihAnggota(idx) {
        const anggota = this.daftarAnggota[idx];
        if (!anggota || !anggota.profil_form) {
            return;
        }
        const sudahPernahTerpilih = this.anggotaTerpilihIndex !== null;
        this.anggotaTerpilihIndex = idx;
        this.perluPilihAnggota = false;
        this.peringatanValidasi = null;

        const payload = Object.assign({}, this.hasilData || {}, anggota.profil_form);
        this.terapkanDataKeForm(payload, sudahPernahTerpilih);

        this.tipeNotif = 'sukses';
        this.pesanNotif = 'Data anggota KK (' + (anggota.nama_lengkap || 'Tanpa Nama') + ' - ' + (anggota.status_hubungan || 'Anggota') + ') telah diisikan ke formulir.';
    },
    prosesScan() {
        if (!this.fileDokumen) {
            alert('Silakan pilih foto atau pindaian Kartu Keluarga / Akta / Ijazah terlebih dahulu.');
            return;
        }
        this.memindai = true;
        this.pesanNotif = null;
        this.ringkasan = null;
        this.peringatanValidasi = null;
        this.peringatanDewasa = false;
        this.peringatanBedaMurid = null;
        this.daftarAnggota = [];
        this.anggotaTerpilihIndex = null;
        this.perluPilihAnggota = false;
        this.hasilData = null;

        const fd = new FormData();
        fd.append('dokumen', this.fileDokumen);

        const targetNama = document.querySelector('input[name=nama_lengkap]')?.value?.trim() || this.targetNamaAwal || '';
        const targetNik = document.querySelector('input[name=nik]')?.value?.trim() || this.targetNikAwal || '';
        const targetTgl = document.querySelector('input[name=tanggal_lahir]')?.value?.trim() || '';

        if (targetNama) fd.append('target_nama', targetNama);
        if (targetNik) fd.append('target_nik', targetNik);
        if (targetTgl) fd.append('target_tanggal_lahir', targetTgl);

        fetch('{{ route('admin.buku_induk.ekstrak_dokumen') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: fd
        })
        .then(res => window.parseJsonResponAman(res))
        .then(res => {
            this.memindai = false;
            if (res.status === 200 && res.body.sukses) {
                const d = res.body.data || {};
                this.hasilData = d;
                this.ringkasan = d.ringkasan_ekstraksi || null;
                this.daftarAnggota = Array.isArray(d.daftar_anggota_keluarga) ? d.daftar_anggota_keluarga : [];
                this.anggotaTerpilihIndex = (d.anggota_terpilih_index !== undefined && d.anggota_terpilih_index !== null) ? d.anggota_terpilih_index : null;
                this.perluPilihAnggota = Boolean(d.perlu_pilih_anggota);
                this.peringatanValidasi = d.peringatan_validasi || null;

                if (this.perluPilihAnggota) {
                    this.tipeNotif = 'peringatan';
                    this.pesanNotif = res.body.pesan || 'Silakan pilih anggota keluarga yang menjadi peserta didik di bawah ini.';
                    return;
                }

                this.terapkanDataKeForm(d, false);

                if (this.peringatanValidasi) {
                    this.tipeNotif = 'peringatan';
                    this.pesanNotif = this.peringatanValidasi;
                } else {
                    this.tipeNotif = 'sukses';
                    this.pesanNotif = this.mode === 'edit'
                        ? 'Dokumen berhasil dipindai dan kolom-kolom Buku Induk telah diperbarui otomatis.'
                        : 'Dokumen berhasil dipindai dan formulir telah otomatis terisi.';
                }
            } else {
                this.tipeNotif = 'gagal';
                this.pesanNotif = res.body.pesan || 'Gagal memproses dokumen.';
            }
        })
        .catch(err => {
            this.memindai = false;
            this.tipeNotif = 'gagal';
            this.pesanNotif = 'Terjadi kesalahan jaringan: ' + err.message;
        });
    }
}" class="rounded-2xl border p-5 bg-gradient-to-br from-amber-50/60 via-white to-surface-base border-amber-200/80 shadow-xs space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-amber-200/60">
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-700 border border-amber-300 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="sparkles" kelas="w-5 h-5" />
            </div>
            <div>
                <h3 class="text-sm font-bold text-ink-900 flex flex-wrap items-center gap-1.5">
                    <span>{{ $modePanel === 'edit' ? 'Lengkapi Buku Induk Otomatis (Vision AI Auto-Fill)' : 'Pindai Dokumen Otomatis (Vision AI Auto-Fill)' }}</span>
                    <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800 border border-amber-200">Vision AI</span>
                </h3>
                <p class="text-xs text-muted-600">
                    Unggah foto Kartu Keluarga (KK), Akta Kelahiran, atau Ijazah. Sistem mendukung pemilihan anggota keluarga (anak ke-N maupun orang tua/kepala keluarga).
                </p>
            </div>
        </div>

        @if($apiKeyTersedia)
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0 self-start sm:self-auto">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                AI Siap ({{ $modelAktif }})
            </span>
        @else
            <a href="{{ route('admin.pengaturan', ['tab' => 'ai']) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300 hover:bg-amber-200 transition-colors shrink-0 self-start sm:self-auto">
                <x-komponen.ikon nama="cog" kelas="w-3 h-3 text-amber-700" />
                Kunci API Belum Diatur (Klik di sini)
            </a>
        @endif
    </div>

    {{-- Baris Aksi Unggah & Tombol Pindai --}}
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
        <div class="sm:col-span-8">
            <input type="file"
                   @change="pilihBerkas($event)"
                   accept="image/jpeg,image/png,image/webp,application/pdf"
                   class="block w-full text-xs text-muted-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border file:border-amber-300 file:text-xs file:font-bold file:bg-white file:text-ink-900 hover:file:bg-amber-50 cursor-pointer border border-surface-border rounded-lg bg-white p-1">
            <span class="text-[10px] text-muted-400 mt-1 block">Format: Foto JPG, PNG, WebP atau berkas PDF (Maks. 5MB)</span>
        </div>

        <div class="sm:col-span-4">
            <button type="button"
                    @click="prosesScan()"
                    :disabled="memindai || !fileDokumen"
                    class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-ink-900 hover:bg-ink-800 text-white text-xs font-bold transition-all shadow-xs disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                <x-komponen.ikon nama="sparkles" kelas="w-4 h-4 text-amber-400" ::class="memindai ? 'animate-spin' : ''" />
                <span x-text="memindai ? 'Memindai Dokumen...' : 'Pindai & Isi Otomatis'"></span>
            </button>
        </div>
    </div>

    {{-- Indikator Notifikasi Hasil --}}
    <div x-show="pesanNotif" x-cloak class="p-3 rounded-xl text-xs border"
         :class="tipeNotif === 'sukses'
            ? 'bg-emerald-50 text-emerald-950 border-emerald-200'
            : (tipeNotif === 'peringatan' ? 'bg-amber-50 text-amber-950 border-amber-300' : 'bg-rose-50 text-rose-950 border-rose-200')">
        <div class="flex items-start gap-2">
            <template x-if="tipeNotif === 'sukses'"><x-komponen.ikon nama="centang" kelas="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" /></template>
            <template x-if="tipeNotif === 'peringatan'"><x-komponen.ikon nama="warning" kelas="w-4 h-4 text-amber-600 shrink-0 mt-0.5" /></template>
            <template x-if="tipeNotif === 'gagal'"><x-komponen.ikon nama="silang" kelas="w-4 h-4 text-rose-600 shrink-0 mt-0.5" /></template>
            <div class="space-y-1">
                <p class="font-bold" x-text="pesanNotif"></p>
                <p x-show="ringkasan" x-text="ringkasan" class="text-[11px] opacity-85 italic"></p>
                <p x-show="peringatanDewasa" class="text-[11px] font-medium text-amber-900 bg-amber-100/80 border border-amber-200 rounded-lg px-2.5 py-1.5 mt-1">
                    Peserta didik terpilih berstatus orang tua / dewasa di KK. Data Ayah dan Ibu diambil dari kolom Orang Tua milik anggota tersebut (bukan dari Kepala Keluarga/pasangannya).
                    <span x-show="mode === 'buat'">Jika mendaftar mandiri tanpa akun wali, hapus centang opsi "Buat Akun Orang Tua / Wali" di bawah.</span>
                </p>
                <p x-show="peringatanBedaMurid" x-text="peringatanBedaMurid" class="text-[11px] font-semibold text-rose-800 bg-rose-50 border border-rose-200 rounded-lg px-2.5 py-1.5 mt-1"></p>
            </div>
        </div>
    </div>

    {{-- Pemilih Anggota Keluarga KK (Multi-Anggota / Validasi Anak ke-N / Orang Tua sebagai Murid) --}}
    <div x-show="daftarAnggota.length > 0" x-cloak class="rounded-xl border border-amber-300/80 bg-white p-4 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-2 border-b border-surface-border">
            <div class="flex items-center gap-2">
                <x-komponen.ikon nama="users" kelas="w-4 h-4 text-ink-900 shrink-0" />
                <div>
                    <h4 class="text-xs font-bold text-ink-900">
                        Pilih Peserta Didik dari Daftar Anggota Kartu Keluarga (<span x-text="daftarAnggota.length"></span> Orang)
                    </h4>
                    <p class="text-[11px] text-muted-600">
                        Klik salah satu anggota untuk mengisi data murid beserta orang tua kandung yang sesuai pada formulir.
                    </p>
                </div>
            </div>
            <span x-show="perluPilihAnggota" class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300 self-start sm:self-auto">
                Menunggu Pilihan Anda
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <template x-for="(anggota, idx) in daftarAnggota" :key="idx">
                <button type="button"
                        @click="pilihAnggota(idx)"
                        class="w-full min-h-[44px] text-left p-3 rounded-xl border transition-all cursor-pointer flex flex-col justify-between gap-2"
                        :class="anggotaTerpilihIndex === idx
                            ? 'border-ink-900 bg-ink-900/5 ring-2 ring-ink-900/20'
                            : 'border-surface-border bg-surface-base/40 hover:border-amber-400 hover:bg-amber-50/40'">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full border"
                                      :class="anggota.adalah_orang_tua_atau_dewasa
                                        ? 'bg-sky-50 text-sky-900 border-sky-200'
                                        : 'bg-emerald-50 text-emerald-900 border-emerald-200'"
                                      x-text="anggota.urutan_anak ? (anggota.status_hubungan + ' #' + anggota.urutan_anak) : anggota.status_hubungan">
                                </span>
                                <span x-show="anggota.jenis_kelamin" class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-700"
                                      x-text="anggota.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'"></span>
                            </div>
                            <p class="text-xs font-bold text-ink-900 break-words" x-text="anggota.nama_lengkap || '(Nama tidak terbaca)'"></p>
                        </div>

                        <span class="shrink-0 inline-flex items-center gap-1 text-[10px] font-bold px-2 py-1 rounded-lg"
                              :class="anggotaTerpilihIndex === idx
                                ? 'bg-ink-900 text-white'
                                : 'bg-white text-ink-900 border border-surface-border'">
                            <template x-if="anggotaTerpilihIndex === idx">
                                <x-komponen.ikon nama="centang" kelas="w-3 h-3" />
                            </template>
                            <span x-text="anggotaTerpilihIndex === idx ? 'Terpilih' : 'Pilih'"></span>
                        </span>
                    </div>

                    <div class="text-[11px] text-muted-600 space-y-0.5 border-t border-surface-border/60 pt-2">
                        <p class="font-mono">
                            NIK: <span class="text-ink-900" x-text="anggota.nik || '-'"></span>
                        </p>
                        <p>
                            Lahir: <span x-text="(anggota.tempat_lahir || '-') + (anggota.tanggal_lahir ? (', ' + anggota.tanggal_lahir) : '')"></span>
                        </p>
                        <p x-show="anggota.nama_ayah || anggota.nama_ibu" class="truncate">
                            Ortu di KK: <span x-text="(anggota.nama_ayah || '-') + ' / ' + (anggota.nama_ibu || '-')"></span>
                        </p>
                    </div>
                </button>
            </template>
        </div>
    </div>
</div>

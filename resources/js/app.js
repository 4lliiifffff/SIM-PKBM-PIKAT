/**
 * SIMPIKAT — Sistem Informasi Manajemen PKBM Pintar Berbakat
 * JavaScript Application Core (app.js)
 *
 * MODUL:
 * 1. IntersectionObserver — Scroll Entry Animations
 * 2. Floating Navbar — Mobile Menu Toggle + Hamburger Morph
 * 3. Admin Sidebar — Mobile Toggle + Overlay
 * 4. Flash Notification — Auto-dismiss Alerts
 * 5. Form Kontak — Dynamic Field Toggle by Kategori
 * 6. Konfirmasi Hapus — Native Dialog
 * 7. Countdown & Utils
 * 8. Input File Preview (WebP Upload Preview)
 * 9. Smooth Anchor Scroll
 * 10. Alpine.js Lightweight Reaktivitas (Inline x-data patterns)
 */

/* ============================================================
   0. ALPINE.JS — Reactive UI Framework (Admin Panel)
   ============================================================ */
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);
window.Alpine = Alpine;

// Daftarkan Komponen Dropdown Searchable Terstandarisasi
Alpine.data('dropdownSearchable', (config = {}) => ({
    buka: false,
    cari: '',
    terpilihValue: config.selectedVal !== undefined && config.selectedVal !== null ? String(config.selectedVal) : '',
    terpilihLabel: config.initialLabel ? String(config.initialLabel) : '',
    terpilihSubtext: config.initialSubtext ? String(config.initialSubtext) : '',
    daftarOpsi: Array.isArray(config.daftarOpsi) ? config.daftarOpsi : [],
    fokusIndex: -1,
    autoSubmit: Boolean(config.autoSubmit),

    get opsiDifilter() {
        if (!this.cari || !this.cari.trim()) return this.daftarOpsi;
        const query = this.cari.toLowerCase();
        return this.daftarOpsi.filter(item => {
            const labelMatch = item.label && String(item.label).toLowerCase().includes(query);
            const valMatch = item.value && String(item.value).toLowerCase().includes(query);
            const subMatch = item.subtext && String(item.subtext).toLowerCase().includes(query);
            return labelMatch || valMatch || subMatch;
        });
    },

    pilih(item) {
        if (!item) return;
        this.terpilihValue = String(item.value);
        this.terpilihLabel = String(item.label);
        this.terpilihSubtext = item.subtext ? String(item.subtext) : '';
        this.buka = false;
        this.cari = '';
        this.fokusIndex = -1;

        this.$nextTick(() => {
            const hiddenInput = this.$refs.inputHidden;
            if (hiddenInput) {
                hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                if (this.autoSubmit && hiddenInput.form) {
                    hiddenInput.form.submit();
                }
            }
        });
    },

    setNilai(val) {
        const strVal = val !== undefined && val !== null ? String(val) : '';
        const cocok = this.daftarOpsi.find(item => String(item.value) === strVal);
        if (cocok) {
            this.terpilihValue = String(cocok.value);
            this.terpilihLabel = String(cocok.label);
            this.terpilihSubtext = cocok.subtext ? String(cocok.subtext) : '';
        } else {
            this.terpilihValue = '';
            this.terpilihLabel = '';
            this.terpilihSubtext = '';
        }
        this.buka = false;
        this.cari = '';
    },

    bersihkan() {
        this.terpilihValue = '';
        this.terpilihLabel = '';
        this.terpilihSubtext = '';
        this.buka = false;
        this.cari = '';
        this.fokusIndex = -1;

        this.$nextTick(() => {
            const hiddenInput = this.$refs.inputHidden;
            if (hiddenInput) {
                hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                if (this.autoSubmit && hiddenInput.form) {
                    hiddenInput.form.submit();
                }
            }
        });
    },

    fokusKeInputCari() {
        this.$nextTick(() => {
            if (this.$refs.inputCari) {
                this.$refs.inputCari.focus();
            }
        });
    },

    navigasiKeyboard(arah) {
        const list = this.opsiDifilter;
        if (!list || !list.length) return;
        if (arah === 'bawah') {
            this.fokusIndex = (this.fokusIndex + 1) % list.length;
        } else if (arah === 'atas') {
            this.fokusIndex = (this.fokusIndex - 1 + list.length) % list.length;
        }
        this.scrollKeItemFokus();
    },

    pilihFokus() {
        const list = this.opsiDifilter;
        if (this.fokusIndex >= 0 && this.fokusIndex < list.length) {
            this.pilih(list[this.fokusIndex]);
        }
    },

    scrollKeItemFokus() {
        this.$nextTick(() => {
            const listEl = this.$refs.listOpsi;
            if (!listEl) return;
            const items = listEl.querySelectorAll('[role="option"]');
            if (items[this.fokusIndex]) {
                items[this.fokusIndex].scrollIntoView({ block: 'nearest' });
            }
        });
    }
}));

window.parseAngkaId = function (nilai) {
    let v = String(nilai ?? '').trim();
    if (/^-?\d+\.\d{1,2}$/.test(v)) v = v.split('.')[0];
    const digit = v.replace(/\D/g, '').replace(/^0+(?=\d)/, '');
    return digit === '' ? 0 : parseInt(digit, 10);
};

window.formatAngkaId = function (nilai) {
    const num = typeof nilai === 'number' ? Math.round(nilai) : window.parseAngkaId(nilai);
    if (!Number.isFinite(num) || num <= 0) return '';
    return String(num).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
};

window.formatRupiah = function (nilai) {
    const num = typeof nilai === 'number' ? Math.round(nilai) : window.parseAngkaId(nilai);
    const neg = num < 0;
    const absStr = String(Math.abs(Number.isFinite(num) ? num : 0)).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    return (neg ? '-Rp ' : 'Rp ') + absStr;
};

Alpine.start();

/* ============================================================
   0b. INPUT RUPIAH - Format Ribuan Titik Indonesia (5.000.000)
   Pakai: <input type="text" inputmode="numeric" data-rupiah name="nominal">
   Tampilan memakai pemisah titik, nilai yang dikirim ke server tetap angka murni.
   Helper global: window.formatAngkaId(), window.parseAngkaId(), window.formatRupiah().
   ============================================================ */
(function initInputRupiah() {
    const SELEKTOR = 'input[data-rupiah]';

    // Nilai mentah dari basis data (contoh: "1200000.00") dibuang desimalnya, lalu ambil digit saja
    const angkaMurni = (nilai) => {
        let v = String(nilai ?? '').trim();
        if (/^\d+\.\d{1,2}$/.test(v)) v = v.split('.')[0];
        return v.replace(/\D/g, '').replace(/^0+(?=\d)/, '');
    };

    const formatTitik = (digit) => digit.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    const terapkanFormat = (input) => {
        const posisi = input.selectionStart ?? input.value.length;
        const digitSebelumKursor = input.value.slice(0, posisi).replace(/\D/g, '').length;
        const hasil = formatTitik(angkaMurni(input.value));
        if (hasil === input.value) return;
        input.value = hasil;

        // Kembalikan kursor ke posisi digit yang sama
        if (document.activeElement === input) {
            let hitung = 0;
            let kursor = 0;
            while (kursor < hasil.length && hitung < digitSebelumKursor) {
                if (/\d/.test(hasil[kursor])) hitung++;
                kursor++;
            }
            input.setSelectionRange(kursor, kursor);
        }
    };

    document.addEventListener('input', (e) => {
        if (e.target.matches?.(SELEKTOR)) terapkanFormat(e.target);
    });
    document.addEventListener('focusin', (e) => {
        if (e.target.matches?.(SELEKTOR)) terapkanFormat(e.target);
    });

    // Fase capture: ubah ke angka murni sebelum handler submit lain berjalan
    document.addEventListener('submit', (e) => {
        e.target.querySelectorAll?.(SELEKTOR).forEach((input) => {
            input.value = angkaMurni(input.value);
        });
    }, true);

    const formatSemua = () => document.querySelectorAll(SELEKTOR).forEach((input) => {
        if (input.value) input.value = formatTitik(angkaMurni(input.value));
    });
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', formatSemua);
    } else {
        formatSemua();
    }
})();

'use strict';

/* ============================================================
   1. INTERSECTION OBSERVER — Rich Scroll Animation Engine
   ============================================================ */
function initScrollAnimations() {
    const SELECTORS = [
        '.animasi-masuk',
        '.aniamsi-masuk',
        '.animasi-masuk-kiri',
        '.animasi-masuk-kanan',
        '.animasi-skala-masuk',
        '.anim-fade-up',
        '.anim-fade-down',
        '.anim-fade-left',
        '.anim-fade-right',
        '.anim-scale-in',
        '.anim-blur-up',
        '.anim-flip',
        '.anim-slide-reveal',
        '.anim-bounce',
        '.anim-wave',
        '.anim-line-grow',
        '.stagger-children',
    ];

    const toObserve = document.querySelectorAll(SELECTORS.join(','));
    if (!toObserve.length) return;

    // Track scroll direction for smarter reverse-entry effects
    let lastScrollY = window.scrollY;
    let scrollDir   = 'down';
    window.addEventListener('scroll', () => {
        scrollDir  = window.scrollY > lastScrollY ? 'down' : 'up';
        lastScrollY = window.scrollY;
    }, { passive: true });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const el = entry.target;

                // Stagger containers: trigger child cascade
                if (el.classList.contains('stagger-children')) {
                    el.classList.add('terlihat');
                    observer.unobserve(el);
                    return;
                }

                // Normal reveal
                el.classList.add('terlihat');
                observer.unobserve(el); // Fire once only
            }
        });
    }, {
        threshold: 0.02,
        rootMargin: '50px 0px 50px 0px',
    });

    toObserve.forEach((el) => {
        // Jika elemen sudah berada dalam viewport saat halaman dimuat, tampilkan langsung
        const rect = el.getBoundingClientRect();
        if (rect.top < (window.innerHeight || document.documentElement.clientHeight) + 100 && rect.bottom > -50) {
            el.classList.add('terlihat');
        } else {
            observer.observe(el);
        }
    });

    // Subtle parallax for hero decorative elements
    const parallaxEls = document.querySelectorAll('[data-parallax]');
    if (parallaxEls.length) {
        window.addEventListener('scroll', () => {
            const sy = window.scrollY;
            parallaxEls.forEach((el) => {
                const speed = parseFloat(el.dataset.parallax) || 0.15;
                el.style.transform = `translateY(${sy * speed}px)`;
            });
        }, { passive: true });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initScrollAnimations);
} else {
    initScrollAnimations();
}



/* ============================================================
   2. FLOATING NAVBAR — Mobile Menu Toggle & Hamburger Morph
   ============================================================ */
(function initNavbar() {
    const hamburger     = document.getElementById('nav-hamburger');
    const overlayMobile = document.getElementById('nav-overlay-mobile');
    if (!hamburger || !overlayMobile) return;

    let isOpen = false;

    function bukaMenu() {
        isOpen = true;
        hamburger.classList.add('terbuka');
        hamburger.setAttribute('aria-expanded', 'true');
        hamburger.setAttribute('aria-label', 'Tutup menu');
        overlayMobile.classList.add('terbuka');
        document.body.style.overflow = 'hidden';
    }

    function tutupMenu() {
        isOpen = false;
        hamburger.classList.remove('terbuka');
        hamburger.setAttribute('aria-expanded', 'false');
        hamburger.setAttribute('aria-label', 'Buka menu navigasi');
        overlayMobile.classList.remove('terbuka');
        document.body.style.overflow = '';
    }

    hamburger.addEventListener('click', () => {
        isOpen ? tutupMenu() : bukaMenu();
    });

    // Close when any overlay link is clicked
    overlayMobile.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', tutupMenu);
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isOpen) tutupMenu();
    });

    // Close on overlay backdrop click
    overlayMobile.addEventListener('click', (e) => {
        if (e.target === overlayMobile) tutupMenu();
    });
})();

/* ============================================================
   3. ADMIN SIDEBAR — Mobile Toggle + Overlay
   ============================================================ */
(function initAdminSidebar() {
    const toggleBtn         = document.getElementById('sidebar-toggle');
    const sidebar           = document.getElementById('admin-sidebar');
    const overlayBackdrop   = document.getElementById('sidebar-overlay');
    if (!toggleBtn || !sidebar) return;

    function bukaSidebar() {
        sidebar.classList.add('terbuka');
        if (overlayBackdrop) {
            overlayBackdrop.classList.add('terbuka');
            overlayBackdrop.style.display = 'block';
        }
        document.body.style.overflow = 'hidden';
    }

    function tutupSidebar() {
        sidebar.classList.remove('terbuka');
        if (overlayBackdrop) {
            overlayBackdrop.classList.remove('terbuka');
            overlayBackdrop.style.display = 'none';
        }
        document.body.style.overflow = '';
    }

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.contains('terbuka') ? tutupSidebar() : bukaSidebar();
    });

    if (overlayBackdrop) {
        overlayBackdrop.addEventListener('click', tutupSidebar);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') tutupSidebar();
    });
})();

/* ============================================================
   4. FLASH NOTIFICATION — Auto-dismiss Alerts
   ============================================================ */
(function initFlashNotifications() {
    const DURASI_TAMPIL_MS = 5000; // 5 detik

    document.querySelectorAll('[data-notifikasi-auto]').forEach((el) => {
        // Tombol tutup manual
        const btnTutup = el.querySelector('[data-tutup-notifikasi]');
        if (btnTutup) {
            btnTutup.addEventListener('click', () => sembunyikanNotifikasi(el));
        }

        // Auto-dismiss
        setTimeout(() => sembunyikanNotifikasi(el), DURASI_TAMPIL_MS);
    });

    function sembunyikanNotifikasi(el) {
        el.style.transition = 'opacity 400ms ease, transform 400ms ease';
        el.style.opacity    = '0';
        el.style.transform  = 'translateY(-8px)';
        setTimeout(() => el.remove(), 420);
    }
})();

/* ============================================================
   5. FORM KONTAK — Dynamic Field Toggle by Kategori Pengirim
   ============================================================ */
(function initFormKontak() {
    const selectKategori = document.getElementById('kategori');
    if (!selectKategori) return;

    const GRUP_FIELD = {
        // Field IDs yang hanya tampil untuk kategori tertentu
        calon_siswa: [
            'grup-nama-calon',
            'grup-daerah-asal',
            'grup-domisili',
            'grup-tanggal-lahir',
            'grup-luar-negeri',
            'grup-program',
            'grup-tujuan',
        ],
        orang_tua: [
            'grup-nama-calon',
            'grup-daerah-asal',
            'grup-domisili',
            'grup-tanggal-lahir',
            'grup-luar-negeri',
            'grup-program',
            'grup-tujuan',
        ],
        lembaga: [
            'grup-nama-instansi',
            'grup-isi-pesan',
        ],
        umum: [
            'grup-nama-instansi',
            'grup-isi-pesan',
        ],
    };

    const SEMUA_GRUP = new Set(Object.values(GRUP_FIELD).flat());

    function perbaruiField(kategori) {
        // Sembunyikan semua grup opsional
        SEMUA_GRUP.forEach((id) => {
            const el = document.getElementById(id);
            if (el) {
                el.style.display = 'none';
                el.querySelectorAll('input, select, textarea').forEach((input) => {
                    input.disabled = true;
                    input.required = false;
                });
            }
        });

        // Tampilkan grup untuk kategori yang dipilih
        const grupAktif = GRUP_FIELD[kategori] || [];
        grupAktif.forEach((id) => {
            const el = document.getElementById(id);
            if (el) {
                el.style.display = '';
                el.querySelectorAll('input, select, textarea').forEach((input) => {
                    input.disabled = false;
                    if (input.dataset.wajib !== undefined) {
                        input.required = true;
                    }
                });
            }
        });
    }

    // Inisialisasi saat halaman dimuat
    perbaruiField(selectKategori.value);

    // Update saat kategori berubah
    selectKategori.addEventListener('change', (e) => {
        perbaruiField(e.target.value);
    });
})();

/* ============================================================
   6. KONFIRMASI HAPUS & OPERASIONAL — Standardized SIMPIKAT Modal
   Menggantikan dialog browser default (confirm) dengan UI Modal SIMPIKAT
   ============================================================ */
(function initKonfirmasiHapus() {
    const bindKonfirmasiForm = (form) => {
        if (form.dataset.konfirmasiTerikat === 'true') return;

        let pesan = form.dataset.formHapus || form.dataset.konfirmasi || '';
        const onsubmitAttr = form.getAttribute('onsubmit');

        if (!pesan && onsubmitAttr && onsubmitAttr.includes('confirm(')) {
            const match = onsubmitAttr.match(/confirm\s*\(\s*['"]([^'"]+)['"]\s*\)/);
            if (match && match[1]) {
                pesan = match[1];
            }
            form.removeAttribute('onsubmit');
        }

        if (!pesan) return;

        form.dataset.konfirmasiTerikat = 'true';
        form.addEventListener('submit', (e) => {
            if (form.dataset.dikonfirmasi === 'true') {
                return;
            }

            e.preventDefault();
            e.stopImmediatePropagation();

            if (typeof window.bukaKonfirmasiGlobal === 'function') {
                window.bukaKonfirmasiGlobal({
                    judul: 'Konfirmasi Tindakan',
                    pesan: pesan,
                    tipe: 'bahaya',
                    form: form
                });
            } else if (window.confirm(pesan)) {
                form.dataset.dikonfirmasi = 'true';
                form.submit();
            }
        });
    };

    const attachAll = () => {
        // Element-based action triggers
        document.querySelectorAll('[data-konfirmasi-hapus]').forEach((el) => {
            if (el.dataset.konfirmasiTerikat === 'true') return;
            el.dataset.konfirmasiTerikat = 'true';

            el.addEventListener('click', (e) => {
                const pesan = el.dataset.konfirmasiHapus
                    || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
                const form = el.closest('form');

                if (typeof window.bukaKonfirmasiGlobal === 'function') {
                    e.preventDefault();
                    e.stopPropagation();
                    window.bukaKonfirmasiGlobal({
                        judul: 'Konfirmasi Tindakan',
                        pesan: pesan,
                        tipe: 'bahaya',
                        form: form,
                        url: el.getAttribute('href') || (form ? form.action : '#')
                    });
                } else if (!window.confirm(pesan)) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            });
        });

        // Form-based confirmations (both data-form-hapus and inline onsubmit confirm)
        document.querySelectorAll('form[data-form-hapus], form[data-konfirmasi], form[onsubmit*="confirm("]').forEach(bindKonfirmasiForm);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', attachAll);
    } else {
        attachAll();
    }

    // Observer untuk form yang dimuat secara dinamis atau modal
    const observer = new MutationObserver(() => attachAll());
    observer.observe(document.body, { childList: true, subtree: true });
})();

/* ============================================================
   7. INPUT FILE PREVIEW — Preview Gambar Sebelum Unggah
   ============================================================ */
(function initPreviewGambar() {
    document.querySelectorAll('[data-preview-gambar]').forEach((input) => {
        const targetId  = input.dataset.previewGambar;
        const targetEl  = document.getElementById(targetId);
        if (!targetEl) return;

        input.addEventListener('change', (e) => {
            const berkas = e.target.files[0];
            if (!berkas) return;

            // Validasi tipe
            const TIPE_VALID = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!TIPE_VALID.includes(berkas.type)) {
                tampilkanError(input, 'Hanya berkas gambar (JPG, PNG, GIF, WebP) yang diizinkan.');
                input.value = '';
                return;
            }

            // Validasi ukuran (max 5MB)
            if (berkas.size > 5 * 1024 * 1024) {
                tampilkanError(input, 'Ukuran berkas maksimal 5 MB.');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (ev) => {
                targetEl.src = ev.target.result;
                targetEl.style.display = 'block';
            };
            reader.readAsDataURL(berkas);
        });
    });

    function tampilkanError(input, pesan) {
        const elError = input.parentElement.querySelector('.teks-error');
        if (elError) {
            elError.textContent = pesan;
        } else {
            const div = document.createElement('p');
            div.className = 'teks-error';
            div.textContent = pesan;
            input.parentElement.appendChild(div);
            setTimeout(() => div.remove(), 4000);
        }
    }
})();

/* ============================================================
   8. SMOOTH ANCHOR SCROLL — Override Default Jump
   ============================================================ */
(function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const id = anchor.getAttribute('href').slice(1);
            if (!id) return;

            const target = document.getElementById(id);
            if (!target) return;

            e.preventDefault();
            const offset = 100; // Account for fixed navbar height
            const top = target.getBoundingClientRect().top + window.scrollY - offset;

            window.scrollTo({ top, behavior: 'smooth' });
        });
    });
})();

/* ============================================================
   9. FORM AJAX KONTAK — Submit dengan Fetch API
   ============================================================ */
(function initFormAjaxKontak() {
    const form = document.getElementById('form-kontak-publik');
    if (!form) return;

    const btnKirim       = form.querySelector('[data-btn-kirim]');
    const teksBtn        = btnKirim?.querySelector('[data-teks-btn]');
    const spinnerBtn     = btnKirim?.querySelector('[data-spinner-btn]');
    const divNotifikasi  = document.getElementById('notifikasi-kontak');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Reset error states
        form.querySelectorAll('.teks-error').forEach((el) => el.remove());
        form.querySelectorAll('.input-form.error').forEach((el) => el.classList.remove('error'));

        // Loading state
        setLoading(true);

        const formData = new FormData(form);

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            const data = await res.json();

            if (res.ok && data.sukses) {
                // Success — show message then open WA
                tampilkanNotifikasi('sukses', data.pesan || 'Pesan berhasil dikirim!');
                form.reset();

                // Open WhatsApp in new tab after short delay
                if (data.data?.url_redirect_wa) {
                    setTimeout(() => {
                        window.open(data.data.url_redirect_wa, '_blank', 'noopener,noreferrer');
                    }, 1200);
                }
            } else if (res.status === 422 && data.kesalahan) {
                // Validation errors
                tampilkanNotifikasi('error', 'Mohon periksa kembali isian formulir Anda.');
                Object.entries(data.kesalahan).forEach(([field, msgs]) => {
                    const input = form.querySelector(`[name="${field}"]`);
                    if (input) {
                        input.classList.add('error');
                        const elError = document.createElement('p');
                        elError.className = 'teks-error';
                        elError.textContent = msgs[0];
                        input.parentElement.appendChild(elError);
                    }
                });
            } else {
                tampilkanNotifikasi('error', data.pesan || 'Terjadi kesalahan. Silakan coba lagi.');
            }
        } catch (err) {
            console.error('[SIMPIKAT] Kesalahan pengiriman formulir:', err);
            tampilkanNotifikasi('error', 'Koneksi gagal. Pastikan internet Anda stabil dan coba lagi.');
        } finally {
            setLoading(false);
        }
    });

    function setLoading(state) {
        if (!btnKirim) return;
        btnKirim.disabled = state;
        if (teksBtn)   teksBtn.textContent = state ? 'Mengirim...' : 'Kirim Pesan';
        if (spinnerBtn) spinnerBtn.style.display = state ? 'inline-block' : 'none';
    }

    function tampilkanNotifikasi(tipe, pesan) {
        // Trigger popup toast mengambang secara terpadu
        window.dispatchEvent(new CustomEvent('notifikasi', {
            detail: {
                tipe: tipe === 'sukses' ? 'sukses' : 'error',
                pesan: pesan,
                judul: tipe === 'sukses' ? 'Berhasil Terkirim!' : 'Gagal Mengirim'
            }
        }));

        if (!divNotifikasi) return;
        const kelas = tipe === 'sukses' ? 'notifikasi-sukses' : 'notifikasi-error';
        divNotifikasi.className = `notifikasi ${kelas} mb-4`;
        divNotifikasi.textContent = pesan;
        divNotifikasi.style.display = 'flex';
        divNotifikasi.style.opacity = '1';

        // Auto-hide after 6s
        setTimeout(() => {
            divNotifikasi.style.opacity = '0';
            setTimeout(() => {
                divNotifikasi.style.display = 'none';
                divNotifikasi.className = 'notifikasi hidden mb-4';
                divNotifikasi.textContent = '';
                divNotifikasi.style.opacity = '1';
            }, 400);
        }, 6000);
    }
})();

/* ============================================================
   10. TABS / ACCORDION — Generic
   ============================================================ */
(function initTabs() {
    document.querySelectorAll('[data-tab-group]').forEach((container) => {
        const tombolTab = container.querySelectorAll('[data-tab]');
        const panelTab  = container.querySelectorAll('[data-panel]');

        tombolTab.forEach((tombol) => {
            tombol.addEventListener('click', () => {
                const target = tombol.dataset.tab;

                // Deactivate all
                tombolTab.forEach((t) => {
                    t.classList.remove('aktif');
                    t.setAttribute('aria-selected', 'false');
                });
                panelTab.forEach((p) => {
                    p.style.display  = 'none';
                    p.setAttribute('aria-hidden', 'true');
                });

                // Activate selected
                tombol.classList.add('aktif');
                tombol.setAttribute('aria-selected', 'true');
                const panel = container.querySelector(`[data-panel="${target}"]`);
                if (panel) {
                    panel.style.display = '';
                    panel.setAttribute('aria-hidden', 'false');
                }
            });
        });

        // Activate first by default if none are active
        if (!container.querySelector('[data-tab].aktif') && tombolTab.length) {
            tombolTab[0].click();
        }
    });
})();

/* ============================================================
   11. FAQ ACCORDION
   ============================================================ */
(function initFaqAccordion() {
    document.querySelectorAll('[data-faq-item]').forEach((item) => {
        const tombol = item.querySelector('[data-faq-tombol]');
        const jawaban = item.querySelector('[data-faq-jawaban]');
        const ikonChevron = item.querySelector('[data-faq-chevron]');
        if (!tombol || !jawaban) return;

        // Set initial state
        jawaban.style.maxHeight = '0px';
        jawaban.style.overflow  = 'hidden';
        jawaban.style.transition = 'max-height 400ms cubic-bezier(0.32, 0.72, 0, 1)';

        tombol.addEventListener('click', () => {
            const terbuka = item.classList.contains('faq-terbuka');

            // Close all other FAQs
            document.querySelectorAll('[data-faq-item].faq-terbuka').forEach((el) => {
                el.classList.remove('faq-terbuka');
                const j = el.querySelector('[data-faq-jawaban]');
                const c = el.querySelector('[data-faq-chevron]');
                if (j) j.style.maxHeight = '0px';
                if (c) c.style.transform = '';
            });

            if (!terbuka) {
                item.classList.add('faq-terbuka');
                jawaban.style.maxHeight = jawaban.scrollHeight + 'px';
                if (ikonChevron) ikonChevron.style.transform = 'rotate(180deg)';
            }
        });
    });
})();

/* ============================================================
   12. COPY-TO-CLIPBOARD
   ============================================================ */
(function initCopyToClipboard() {
    document.querySelectorAll('[data-salin]').forEach((tombol) => {
        tombol.addEventListener('click', async () => {
            const teks = tombol.dataset.salin;
            if (!teks) return;

            try {
                await navigator.clipboard.writeText(teks);
                const teksAsli = tombol.textContent;
                tombol.textContent = 'Tersalin!';
                tombol.classList.add('btn-emerald');
                setTimeout(() => {
                    tombol.textContent = teksAsli;
                    tombol.classList.remove('btn-emerald');
                }, 2000);
            } catch (err) {
                console.warn('[SIMPIKAT] Gagal menyalin:', err);
            }
        });
    });
})();

/* ============================================================
   13. NUMBER COUNTER ANIMATION — For Stats/Dashboard
   ============================================================ */
(function initCounterAnimation() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;

            const el     = entry.target;
            const target = parseFloat(el.dataset.counter);
            const durasi = parseInt(el.dataset.counterDurasi || '1500', 10);
            const suffix = el.dataset.counterSuffix || '';
            const prefix = el.dataset.counterPrefix || '';
            const mulai  = Date.now();

            function animasi() {
                const elapsed  = Date.now() - mulai;
                const progress = Math.min(elapsed / durasi, 1);
                // Ease-out cubic
                const eased = 1 - Math.pow(1 - progress, 3);
                const nilai  = Math.floor(eased * target);

                el.textContent = prefix + nilai.toLocaleString('id-ID') + suffix;

                if (progress < 1) {
                    requestAnimationFrame(animasi);
                } else {
                    el.textContent = prefix + target.toLocaleString('id-ID') + suffix;
                    el.classList.add('counter-pop');
                    setTimeout(() => el.classList.remove('counter-pop'), 450);
                }
            }

            requestAnimationFrame(animasi);
            observer.unobserve(el);
        });
    }, { threshold: 0.5 });

    counters.forEach((el) => observer.observe(el));
})();

/* ============================================================
   14. STICKY NAVBAR SCROLL TRANSITION
   ============================================================ */
(function initStickyNavbar() {
    const nav = document.querySelector('.nav-publik');
    const backToTopBtn = document.getElementById('back-to-top');
    const hamburger = document.getElementById('nav-hamburger');

    // Set --navbar-h to actual rendered height so main padding-top is exact
    function setNavbarHeight() {
        if (nav) {
            const h = nav.offsetHeight || nav.getBoundingClientRect().height;
            if (h > 0) {
                document.documentElement.style.setProperty('--navbar-h', h + 'px');
            }
        }
    }

    function checkScroll() {
        // Abaikan perubahan scrolled jika menu navigasi mobile sedang dibuka
        if (hamburger && hamburger.classList.contains('terbuka')) {
            return;
        }

        if (window.scrollY > 25) {
            if (nav) nav.classList.add('nav-scrolled');
        } else {
            if (nav) nav.classList.remove('nav-scrolled');
        }

        if (backToTopBtn) {
            if (window.scrollY > 400) {
                backToTopBtn.classList.add('tampil');
            } else {
                backToTopBtn.classList.remove('tampil');
            }
        }
    }

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    window.addEventListener('scroll', checkScroll, { passive: true });
    window.addEventListener('resize', setNavbarHeight, { passive: true });
    document.addEventListener('DOMContentLoaded', setNavbarHeight);
    window.addEventListener('load', setNavbarHeight);
    setNavbarHeight();
    checkScroll();
})();

/* ============================================================
   15. ADMIN SIDEBAR RESPONSIVE HANDLER
   ============================================================ */
(function initAdminSidebarResponsive() {
    // Auto-close sidebar on desktop resize
    let lastW = window.innerWidth;
    window.addEventListener('resize', () => {
        const w = window.innerWidth;
        if (w !== lastW && w >= 1024) {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (sidebar) sidebar.classList.remove('terbuka');
            if (overlay) { overlay.classList.remove('terbuka'); overlay.style.display = 'none'; }
            document.body.style.overflow = '';
        }
        lastW = w;
    });
})();

/* ============================================================
   15. GLOBAL UTILITY FUNCTIONS
   ============================================================ */
window.SIMPIKAT = window.SIMPIKAT || {
    /**
     * Format angka ke format Rupiah
     * @param {number} angka
     * @returns {string}
     */
    formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
        }).format(angka);
    },

    /**
     * Format tanggal ke format Indonesia
     * @param {string} tanggalStr
     * @returns {string}
     */
    formatTanggal(tanggalStr) {
        return new Date(tanggalStr).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });
    },

    /**
     * Debounce function
     * @param {Function} fn
     * @param {number} delay
     * @returns {Function}
     */
    debounce(fn, delay = 300) {
        let timeout;
        return (...args) => {
            clearTimeout(timeout);
            timeout = setTimeout(() => fn(...args), delay);
        };
    },

    /**
     * Truncate text
     * @param {string} teks
     * @param {number} panjangMaks
     * @returns {string}
     */
    potongTeks(teks, panjangMaks = 100) {
        if (teks.length <= panjangMaks) return teks;
        return teks.slice(0, panjangMaks).trimEnd() + '…';
    },
};

/* ============================================================
   16. INIT LOG
   ============================================================ */
console.log(
    '%cSIMPIKAT%c v1.0 — Sistem Informasi Manajemen PKBM Pintar Berbakat',
    'color:#3B82F6;font-weight:700;font-size:16px;',
    'color:#94A3B8;font-size:12px;'
);

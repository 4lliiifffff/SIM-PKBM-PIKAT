#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""
Sinkronkan laporan implementasi sistem dan Dokumentasi Progres Proyek dengan
subbab Rule-Based System dan Rencana Pengujian pada Bab III.
"""

import re
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))
import sisip_bab3_rulebased_uat as sumber  # noqa: E402

LAPORAN = Path("docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md")
PROGRES = Path("DOKUMENTASI_PROGRES_PROYEK.md")


def baca(path: Path) -> str:
    return path.read_text(encoding="utf-8").replace("\r\n", "\n")


def tulis(path: Path, teks: str) -> None:
    path.write_text(teks.replace("\n", "\r\n"), encoding="utf-8", newline="")


def ganti(teks: str, lama: str, baru: str, label: str) -> str:
    if lama not in teks:
        raise SystemExit(f"[GAGAL] Anchor tidak ditemukan: {label}")
    return teks.replace(lama, baru, 1)


def blok_bernomor() -> str:
    blok = sumber.BLOK
    blok = blok.replace("### 3.4 Rencana Pengujian Sistem", "### 3.5 Rencana Pengujian Sistem")
    blok = blok.replace("#### 3.4.1", "#### 3.5.1").replace("#### 3.4.2", "#### 3.5.2").replace("#### 3.4.3", "#### 3.5.3")
    blok = blok.replace("### 3.3 Skema Logika Rule-Based System", "### 3.4 Skema Logika Rule-Based System")
    blok = blok.replace("#### 3.3.1", "#### 3.4.1").replace("#### 3.3.2", "#### 3.4.2").replace("#### 3.3.3", "#### 3.4.3")
    return blok


def main() -> None:
    laporan = baca(LAPORAN)
    laporan = laporan.replace("REG-YYYY-XXXX", "REG-YYYY-NNNNN")
    laporan = ganti(
        laporan,
        "Penerbitan nomor register otomatis (`REG-YYYY-NNNNN`), validasi NIK/NISN, dan *Integrity Locking*.",
        "Penerbitan nomor register otomatis 5 digit urut (`REG-YYYY-NNNNN`), validasi format NIK 16 digit dan NISN 10 digit, indeks unik basis data untuk NIK, NISN, nomor induk, dan nomor register, serta penguncian status berkas Buku Induk yang tercatat pada log audit.",
        "Baris changelog v1.2.0",
    )
    baris_baru = (
        "| **16 November 2026** | v2.1.0 | Sinkronisasi Dokumen Bab III | Penambahan subbab Skema Logika Rule-Based System "
        "(arsitektur rule base, basis aturan validasi kesiswaan R-KS-01 s.d. R-KS-14, dan basis aturan perhitungan honorarium "
        "R-HN-01 s.d. R-HN-16) serta Rencana Pengujian Sistem (Black Box Testing lima peran dan instrumen User Acceptance Testing). "
        "Penyelarasan nomor register menjadi lima digit urut dan struktur tabel `murid` sesuai basis data aktual. |\n"
    )
    laporan = ganti(
        laporan,
        "| **Oktober 2026** | v1.9.0 |",
        baris_baru + "| **Oktober 2026** | v1.9.0 |",
        "Sisip changelog laporan implementasi",
    )
    laporan = ganti(
        laporan,
        "---\n\n## BAB IV HASIL DAN PEMBAHASAN",
        blok_bernomor() + "---\n\n## BAB IV HASIL DAN PEMBAHASAN",
        "Sisip Bab III laporan implementasi",
    )
    tulis(LAPORAN, laporan)
    print(f"[OK] {LAPORAN} diperbarui")

    progres = baca(PROGRES)
    progres = progres.replace("| **Terakhir Diperbarui** | 2026-11-11 |", "| **Terakhir Diperbarui** | 2026-11-16 |")
    bagian = """### 5.26 Penyelarasan Bab III Dokumen Formal: Skema Rule-Based System dan Rencana Pengujian (2026-11-16)

Penyesuaian ini menjawab catatan reviewer Seminar Proposal Proyek Akhir yang meminta penjabaran skema logika *Rule-Based System* pada Bab III, khususnya untuk validasi kesiswaan dan perhitungan honorarium tutor, serta penambahan instrumen *User Acceptance Testing* di samping *Black Box Testing*.

- **Subbab Baru Bab III (3.3 dan 3.4)**: Dokumen `docs/Seminar/SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md`, `docs/Sidang/LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md`, dan `docs/laporan/LAPORAN_PROYEK_AKHIR_IMPLEMENTASI_SISTEM.md` kini memuat Skema Logika Rule-Based System (arsitektur komponen, basis aturan validasi kesiswaan R-KS-01 s.d. R-KS-14, basis aturan perhitungan honorarium R-HN-01 s.d. R-HN-16) serta Rencana Pengujian Sistem (Black Box Testing per lima peran pengguna dan instrumen UAT skala Likert empat tingkat untuk 20 responden).
- **Sumber Aturan yang Diverifikasi**: `app/Http/Requests/PMB/SimpanPendaftaranPmbRequest.php`, `app/Http/Requests/Admin/UpdateBukuIndukRequest.php`, `app/Actions/PMB/TerimaPmbKeBukuIndukAction.php`, `app/Models/Murid.php` (`buatNomorRegisterAbadi()` dan `buatNomorInduk()`), `app/Services/PenggajianTutorService.php`, `app/Models/PenggajianTutor.php` (`hitungUlangTotal()`), `app/Models/SkPenggajianTutor.php` (`getSkAktif()`), serta `database/seeders/SkPenggajianTutorSeeder.php`.
- **Penyelarasan Fakta Dokumen**: nomor register diselaraskan menjadi `REG-YYYY-NNNNN` (lima digit urut sesuai `Murid::buatNomorRegisterAbadi()`), batas unggah berkas PMB diselaraskan menjadi 5 MB dengan pasfoto Buku Induk 2 MB, klaim validasi keunikan NIK/NISN diperbaiki menjadi jaminan indeks unik basis data, dan struktur Tabel 4.6 diperbaiki dari `buku_induk_register` menjadi tabel `murid` beserta kolom aktual.
- **Berkas Pendukung**: `scripts/sisip_bab3_rulebased_uat.py` (penyisipan subbab dan penyelarasan fakta) serta `scripts/md_ke_docx.py` (regenerasi berkas `.docx` dari markdown). Versi `.docx` kedua dokumen utama telah diregenerasi pada tanggal yang sama.

---

"""
    progres = ganti(progres, "---\n\n## 6. Panduan Penggunaan Dokumen Ini", bagian + "## 6. Panduan Penggunaan Dokumen Ini", "Sisip changelog progres")
    tulis(PROGRES, progres)
    print(f"[OK] {PROGRES} diperbarui")


if __name__ == "__main__":
    main()

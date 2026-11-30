#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""
Sinkronkan format Nomor Register Buku Induk pada seluruh dokumen `docs/`.

Sumber kebenaran tunggal adalah kode `app/Models/Murid.php::buatNomorRegisterAbadi()`,
yaitu awalan tetap, pemisah, pemakaian tahun berjalan, dan jumlah digit urutan.
Skrip membaca kode tersebut, lalu mengganti seluruh sebutan format pada berkas
markdown dan meregenerasi berkas `.docx` padanannya.

Penggunaan:
    python scripts/sinkron_format_register.py            # uji coba, hitung dampak
    python scripts/sinkron_format_register.py --terapkan  # tulis perubahan + docx
"""

from __future__ import annotations

import re
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))
from md_ke_docx import konversi  # noqa: E402

SUMBER_KODE = Path("app/Models/Murid.php")
AKAR_DOKUMEN = Path("docs")

ANGKA_KATA = {
    3: "tiga",
    4: "empat",
    5: "lima",
    6: "enam",
    7: "tujuh",
    8: "delapan",
}


def baca_format_kode() -> tuple[str, str, int]:
    kode = SUMBER_KODE.read_text(encoding="utf-8")

    awalan = re.search(r"\$prefix\s*=\s*'([^']*)'\.date\('Y'\)\.'([^']*)'", kode)
    if not awalan:
        raise SystemExit("[GAGAL] Pola $prefix pada buatNomorRegisterAbadi() tidak dikenali.")

    digit = re.search(r"str_pad\(\(string\) \$urutan,\s*(\d+),\s*'0'", kode)
    if not digit:
        raise SystemExit("[GAGAL] Jumlah digit str_pad pada buatNomorRegisterAbadi() tidak dikenali.")

    return awalan.group(1), awalan.group(2), int(digit.group(1))


def main() -> None:
    terapkan = "--terapkan" in sys.argv
    awalan, pemisah, digit = baca_format_kode()

    pola_baru = f"{awalan}YYYY{pemisah}{'N' * digit}"
    pola_contoh = f"{awalan}2026{pemisah}{'0' * (digit - 1)}1"
    kata_digit = ANGKA_KATA.get(digit, str(digit))

    # Seluruh ragam penulisan format lama yang mungkin tersisa di dokumen.
    # Batas (?!N) mencegah "REG-YYYY-NNNN" memotong "REG-YYYY-NNNNN" yang sudah benar.
    pola_label = re.compile(
        re.escape(f"{awalan}YYYY{pemisah}") + r"(X{2,8}|N{2,8})(?!N|X)"
    )

    total_berkas = 0
    total_ganti = 0
    berkas_berubah: list[Path] = []

    for path in sorted(AKAR_DOKUMEN.rglob("*.md")):
        teks = path.read_text(encoding="utf-8")
        asli = teks

        jumlah_awal = len(pola_label.findall(teks))

        def ganti_label(cocok: re.Match) -> str:
            return f"{awalan}YYYY{pemisah}{'N' * digit}"

        teks = pola_label.sub(ganti_label, teks)
        if pola_baru not in asli and jumlah_awal:
            total_ganti += jumlah_awal
            print(f"  {path} :: label format diselaraskan menjadi {pola_baru} ({jumlah_awal}x)")

        # Contoh nomor konkret, misalnya REG-2026-0001, diselaraskan jumlah digitnya.
        pola_contoh_lama = re.compile(re.escape(awalan) + r"(\d{4})" + re.escape(pemisah) + r"(\d+)")

        def selaraskan(cocok: re.Match) -> str:
            tahun = cocok.group(1)
            urutan = cocok.group(2).lstrip("0") or "1"
            return f"{awalan}{tahun}{pemisah}{urutan.zfill(digit)}"

        contoh_baru = pola_contoh_lama.sub(selaraskan, teks)
        total_ganti += sum(
            1 for m in pola_contoh_lama.finditer(teks) if selaraskan(m) != m.group(0)
        )
        teks = contoh_baru

        # Kalimat naratif yang menyebut jumlah digit urutan.
        teks = re.sub(r"\b(?:empat|lima|enam|tujuh)\s+digit\s+urut", f"{kata_digit} digit urut", teks)
        teks = re.sub(r"\b[4-7]\s+digit\s+urut", f"{kata_digit} digit urut", teks)

        if teks != asli:
            total_berkas += 1
            berkas_berubah.append(path)
            if terapkan:
                path.write_text(teks, encoding="utf-8", newline="")
                docx = path.with_suffix(".docx")
                if docx.exists():
                    konversi(path)
                    print(f"  [DOCX] {docx}")

    print()
    print(f"Format aktif menurut {SUMBER_KODE}: {pola_baru} (contoh {pola_contoh})")
    print(f"Berkas terdampak: {total_berkas}, penggantian teks: {total_ganti}")
    if not terapkan:
        print("Uji coba saja. Jalankan dengan --terapkan untuk menulis perubahan dan meregenerasi docx.")
    else:
        print("Perubahan diterapkan.")
        for path in berkas_berubah:
            print(f"  - {path}")


if __name__ == "__main__":
    main()

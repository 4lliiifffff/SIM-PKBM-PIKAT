#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""
Konversi dokumen markdown SIMPIKAT menjadi berkas .docx terformat.

Penggunaan:
    python scripts/md_ke_docx.py docs/Seminar/SEMINAR_PROPOSAL_PROYEK_AKHIR_SIMPIKAT.md
    python scripts/md_ke_docx.py docs/Sidang/LAPORAN_SIDANG_PROYEK_AKHIR_SIMPIKAT.md

Mendukung judul, heading bertingkat, paragraf dengan penebalan, pemiringan,
kode sebaris, daftar butir, daftar bernomor, tabel pipa, blok kode, dan
pemisah halaman. Gaya tabel memakai Table Grid dengan baris tajuk ditebalkan.
"""

from __future__ import annotations

import re
import sys
from pathlib import Path

from docx import Document
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml.ns import qn
from docx.shared import Cm, Pt

POLA_INLINE = re.compile(r"(\*\*[^*]+\*\*|\*[^*]+\*|`[^`]+`)")
POLA_PEMISAH_TABEL = re.compile(r"^\|?[\s:\-|]+\|[\s:\-|]*$")


def bersihkan_inline(teks: str) -> str:
    teks = re.sub(r"\[([^\]]+)\]\([^)]+\)", r"\1", teks)
    return teks.replace("**", "").replace("`", "").replace("*", "").strip()


def tambah_runs(paragraf, teks: str) -> None:
    posisi = 0
    for cocok in POLA_INLINE.finditer(teks):
        if cocok.start() > posisi:
            paragraf.add_run(teks[posisi:cocok.start()])
        potongan = cocok.group(0)
        if potongan.startswith("**"):
            run = paragraf.add_run(potongan[2:-2])
            run.bold = True
        elif potongan.startswith("`"):
            run = paragraf.add_run(potongan[1:-1])
            run.font.name = "Consolas"
            run.font.size = Pt(9.5)
        else:
            run = paragraf.add_run(potongan[1:-1])
            run.italic = True
        posisi = cocok.end()
    if posisi < len(teks):
        paragraf.add_run(teks[posisi:])


def pecah_sel(baris: str) -> list[str]:
    isi = baris.strip()
    if isi.startswith("|"):
        isi = isi[1:]
    if isi.endswith("|"):
        isi = isi[:-1]
    return [sel.strip() for sel in isi.split("|")]


def tambah_tabel(dokumen: Document, baris_tabel: list[str]) -> None:
    baris_data = [b for b in baris_tabel if not POLA_PEMISAH_TABEL.match(b)]
    if not baris_data:
        return

    jumlah_kolom = max(len(pecah_sel(b)) for b in baris_data)
    tabel = dokumen.add_table(rows=0, cols=jumlah_kolom)
    tabel.style = "Table Grid"
    tabel.alignment = WD_TABLE_ALIGNMENT.CENTER
    tabel.autofit = True

    for indeks, baris in enumerate(baris_data):
        sel_baris = tabel.add_row().cells
        nilai = pecah_sel(baris)
        for kolom in range(jumlah_kolom):
            teks = nilai[kolom] if kolom < len(nilai) else ""
            sel = sel_baris[kolom]
            paragraf = sel.paragraphs[0]
            paragraf.paragraph_format.space_after = Pt(2)
            paragraf.paragraph_format.space_before = Pt(2)
            tambah_runs(paragraf, teks)
            for run in paragraf.runs:
                run.font.size = Pt(9)
                if indeks == 0:
                    run.bold = True

    # Beri jeda setelah tabel agar tidak menempel pada paragraf berikutnya.
    jeda = dokumen.add_paragraph()
    jeda.paragraph_format.space_after = Pt(4)


def atur_halaman(dokumen: Document) -> None:
    for bagian in dokumen.sections:
        bagian.top_margin = Cm(3)
        bagian.bottom_margin = Cm(3)
        bagian.left_margin = Cm(4)
        bagian.right_margin = Cm(3)

    gaya_normal = dokumen.styles["Normal"]
    gaya_normal.font.name = "Times New Roman"
    gaya_normal.font.size = Pt(12)
    gaya_normal.element.rPr.rFonts.set(qn("w:eastAsia"), "Times New Roman")
    gaya_normal.paragraph_format.line_spacing = 1.5
    gaya_normal.paragraph_format.space_after = Pt(6)

    for nama in ("Heading 1", "Heading 2", "Heading 3", "Heading 4"):
        gaya = dokumen.styles[nama]
        gaya.font.name = "Times New Roman"
        gaya.element.rPr.rFonts.set(qn("w:eastAsia"), "Times New Roman")
        gaya.font.color.rgb = None
        gaya.font.size = Pt({"Heading 1": 14, "Heading 2": 12.5, "Heading 3": 12, "Heading 4": 11.5}[nama])
        gaya.font.bold = True
        gaya.paragraph_format.space_before = Pt(12)
        gaya.paragraph_format.space_after = Pt(6)
        gaya.paragraph_format.line_spacing = 1.3


def konversi(path_md: Path) -> Path:
    teks = path_md.read_text(encoding="utf-8").replace("\r\n", "\n")
    baris = teks.split("\n")

    dokumen = Document()
    atur_halaman(dokumen)

    i = 0
    dalam_kode = False
    baris_kode: list[str] = []
    judul_pertama = True

    while i < len(baris):
        baris_ini = baris[i]
        bersih = baris_ini.strip()

        if bersih.startswith("```"):
            if dalam_kode:
                paragraf = dokumen.add_paragraph()
                run = paragraf.add_run("\n".join(baris_kode))
                run.font.name = "Consolas"
                run.font.size = Pt(9)
                paragraf.paragraph_format.line_spacing = 1.0
                paragraf.paragraph_format.left_indent = Cm(0.8)
                baris_kode = []
                dalam_kode = False
            else:
                dalam_kode = True
            i += 1
            continue

        if dalam_kode:
            baris_kode.append(baris_ini)
            i += 1
            continue

        if not bersih:
            i += 1
            continue

        if bersih in {"---", "***", "___"}:
            berikutnya = ""
            for kandidat in baris[i + 1:]:
                if kandidat.strip():
                    berikutnya = kandidat.strip()
                    break
            if berikutnya.startswith("## "):
                dokumen.add_page_break()
            i += 1
            continue

        if bersih.startswith("|"):
            kumpulan = []
            while i < len(baris) and baris[i].strip().startswith("|"):
                kumpulan.append(baris[i].strip())
                i += 1
            if any(POLA_PEMISAH_TABEL.match(b) for b in kumpulan[:2]):
                tambah_tabel(dokumen, kumpulan)
            else:
                # Blok berpipa tanpa baris pemisah adalah gambar teks (ASCII art),
                # bukan tabel. Pertahankan sebagai blok monospace agar tidak rusak.
                paragraf = dokumen.add_paragraph()
                run = paragraf.add_run("\n".join(kumpulan))
                run.font.name = "Consolas"
                run.font.size = Pt(8)
                paragraf.paragraph_format.line_spacing = 1.0
            continue

        if bersih.startswith("#"):
            level = len(bersih) - len(bersih.lstrip("#"))
            isi = bersih[level:].strip()
            if level == 1 and judul_pertama:
                paragraf = dokumen.add_paragraph()
                run = paragraf.add_run(bersihkan_inline(isi).upper())
                run.bold = True
                run.font.size = Pt(14)
                paragraf.alignment = WD_ALIGN_PARAGRAPH.CENTER
                paragraf.paragraph_format.space_after = Pt(4)
                judul_pertama = False
            else:
                level_gaya = min(max(level - 1, 1), 4)
                dokumen.add_heading(bersihkan_inline(isi), level=level_gaya)
            i += 1
            continue

        if bersih.startswith("> "):
            paragraf = dokumen.add_paragraph()
            paragraf.paragraph_format.left_indent = Cm(1)
            tambah_runs(paragraf, bersih[2:])
            for run in paragraf.runs:
                run.italic = True
            i += 1
            continue

        cocok_butir = re.match(r"^(\s*)-\s+(.*)$", baris_ini)
        if cocok_butir:
            indentasi = len(cocok_butir.group(1))
            gaya = "List Bullet 2" if indentasi >= 2 else "List Bullet"
            paragraf = dokumen.add_paragraph(style=gaya)
            tambah_runs(paragraf, cocok_butir.group(2).strip())
            i += 1
            continue

        cocok_nomor = re.match(r"^\s*(\d+)\.\s+(.*)$", baris_ini)
        if cocok_nomor:
            paragraf = dokumen.add_paragraph(style="List Number")
            tambah_runs(paragraf, cocok_nomor.group(2).strip())
            i += 1
            continue

        paragraf = dokumen.add_paragraph()
        teks_paragraf = bersih
        if re.match(r"^\*\*Tabel\s", teks_paragraf):
            paragraf.alignment = WD_ALIGN_PARAGRAPH.CENTER
        tambah_runs(paragraf, teks_paragraf)
        i += 1

    path_docx = path_md.with_suffix(".docx")
    dokumen.save(path_docx)
    return path_docx


def main() -> None:
    if len(sys.argv) < 2:
        raise SystemExit("Sebutkan berkas markdown yang akan dikonversi.")
    for argumen in sys.argv[1:]:
        hasil = konversi(Path(argumen))
        print(f"[OK] {hasil}")


if __name__ == "__main__":
    main()

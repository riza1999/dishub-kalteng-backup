#!/usr/bin/env python3
"""Ekstrak workbook DATA NATARU 2025_26.xlsx ke database/data/nataru-2025-26.json.

Pemakaian (butuh `pip install openpyxl`):
    python3 scripts/ekstrak_nataru_2025_26.py "/path/DATA NATARU 2025_26.xlsx"

JSON hasilnya dibaca DatabaseSeeder\\RiwayatNataru202526Seeder; server produksi tidak butuh Excel maupun Python.
Sumber angka: lembar ANGKUTAN PESAWAT / KAPAL LAUT / ANGKUTAN BUS (penumpang, kargo, armada per hari)
dan lembar OD PESAWAT / OD KAPAL LAUT / OD BUS Update (pembagian penumpang per Rute).
"""
import json
import re
import sys
from datetime import date, datetime
from pathlib import Path

import openpyxl

if len(sys.argv) < 2:
    sys.exit(__doc__)

wb = openpyxl.load_workbook(sys.argv[1], data_only=True)
KELUAR = Path(__file__).resolve().parent.parent / "database" / "data" / "nataru-2025-26.json"
PERINGATAN = []


def angka(v):
    if isinstance(v, (int, float)):
        return float(v)
    if isinstance(v, str):
        v = v.strip().replace(",", ".")
        try:
            return float(v)
        except ValueError:
            return 0.0
    return 0.0


def tgl(v):
    return v.date() if isinstance(v, datetime) else None


def teks(r, i):
    return r[i].strip() if i < len(r) and isinstance(r[i], str) else ""


# Simpul: (kunci judul di lembar, moda, kode Tempat Simpul)
PESAWAT = [
    ("BANDARA TJILIK RIWUT", "udara", "PKY"),
    ("BANDARA H. ASAN", "udara", "SMQ"),
    ("BANDARA ISKANDAR", "udara", "PKN"),
    ("BANDARA H. MUHAMAD SIDIK", "udara", "HMS"),
]
KAPAL = [
    ("PELABUHAN P. UTAR KUMAI", "laut_sungai", "KUMAI"),
    ("PELABUHAN SAMPIT", "laut_sungai", "SAMPIT"),
    ("PELABUHAN BAHAUR", "laut_sungai", "BAHAUR"),
]
BUS = [
    ("TERMINAL W.A. GARA", "darat", "PKY"),
    ("TERMINAL NATAI SUKA", "darat", "P.BUN"),
    ("TERMINAL SANGGU BUNTOK", "darat", "BUNTOK"),
    ("TERMINAL PATIH RUMBIH", "darat", "SMPT"),
]
ALIAS = {"PONTI": "PONTIANAK", "BTK": "BUNTOK", "BHR": "BAHAUR"}
ABAIKAN = {"T.KNLN"}  # tujuan yang belum ada di daftar Tempat; penumpangnya tidak diimpor


def norm(t):
    """Samakan ejaan judul antar lembar: tanpa titik/spasi ganda, 'H.' = 'HAJI'."""
    t = re.sub(r"[.\s]+", " ", t.upper()).strip()
    return t.replace("HAJI MUHAMAD", "H MUHAMAD")


def kode(k):
    k = k.strip().upper()
    return ALIAS.get(k, k)


def baca_agregat(nama_lembar, daftar, kol):
    """kol: indeks kolom (tanggal, pax_b, pax_d, kargo_b, kargo_d, armada_b, armada_d, ket)."""
    hasil = {}
    rows = list(wb[nama_lembar].iter_rows(values_only=True))
    judul = {}
    for i, r in enumerate(rows):
        for c in r[:3]:
            if isinstance(c, str):
                for j, (kunci, moda, k) in enumerate(daftar):
                    if norm(c).startswith(norm(kunci)):
                        judul[i] = (moda, k)
    for i, (moda, k) in judul.items():
        hari = {}
        for r in rows[i + 1:]:
            if tgl(r[kol["tanggal"]]) is None:
                if hari and any(isinstance(x, str) and x.strip().upper() == "TOTAL" for x in r[:3]):
                    break
                continue
            d = tgl(r[kol["tanggal"]])
            hari[d.isoformat()] = {
                "berangkat": {"penumpang": angka(r[kol["pax_b"]]), "kargo": angka(r[kol["kargo_b"]]) if kol.get("kargo_b") is not None else None, "armada": int(angka(r[kol["armada_b"]]))},
                "datang": {"penumpang": angka(r[kol["pax_d"]]), "kargo": angka(r[kol["kargo_d"]]) if kol.get("kargo_d") is not None else None, "armada": int(angka(r[kol["armada_d"]]))},
                "ket": teks(r, kol["ket"]) if kol.get("ket") is not None else "",
            }
        hasil[(moda, k)] = hari
    return hasil


def baca_od(nama_lembar, daftar):
    """Hasil: {(moda,kode): {arah: {tanggal: [(lawan, via, pax)]}}} untuk bagian yang punya rute."""
    rows = list(wb[nama_lembar].iter_rows(values_only=True))
    hasil = {}
    simpul = None
    arah = None
    kolom_tgl = None
    for r in rows:
        sel = [c for c in r if isinstance(c, str) and c.strip()]
        awal = sel[0].strip().upper() if sel else ""
        cocok = next(((m, k) for (kunci, m, k) in daftar if norm(awal).startswith(norm(kunci))), None)
        if cocok and not awal.startswith(("KEBERANGKATAN", "KEDATANGAN")):
            simpul = cocok
            hasil.setdefault(simpul, {"berangkat": {}, "datang": {}})
            continue
        if awal.startswith("KEBERANGKATAN"):
            arah = "berangkat"
            continue
        if awal.startswith("KEDATANGAN"):
            arah = "datang"
            continue
        if awal.startswith("ASAL/TUJUAN"):
            idx = next(i for i, c in enumerate(r) if isinstance(c, str) and c.strip().upper().startswith("ASAL/TUJUAN"))
            kolom_tgl = [(i, tgl(c)) for i, c in enumerate(r) if tgl(c)]
            kolom_total = next((i for i, c in enumerate(r) if isinstance(c, str) and c.strip().upper() == "TOTAL"), None)
            continue
        if simpul is None or arah is None or not kolom_tgl:
            continue
        label = next((c for c in r[:3] if isinstance(c, str) and c.strip()), "")
        if not label or label.strip().upper() in ("TOTAL", "JUMLAH ARMADA") or "-" not in label:
            continue
        potong = [kode(p) for p in re.split(r"\s*-\s*", label.strip())]
        if len(potong) < 2:
            continue
        if arah == "berangkat":
            lawan, via = potong[-1], potong[1:-1]
        else:
            lawan, via = potong[0], list(reversed(potong[1:-1]))
        if lawan in ABAIKAN:
            continue
        nilai = {d: angka(r[i]) for i, d in kolom_tgl}
        total_sumber = angka(r[kolom_total]) if kolom_total is not None else None
        for d, v in nilai.items():
            hasil[simpul][arah].setdefault(d.isoformat(), []).append({"lawan": lawan, "via": via, "penumpang": v, "_total": total_sumber, "_label": label.strip(), "_nilai": nilai})
    return hasil


agregat = {}
agregat.update(baca_agregat("ANGKUTAN PESAWAT", PESAWAT, dict(tanggal=1, pax_b=2, pax_d=3, kargo_b=5, kargo_d=6, armada_b=7, armada_d=8, ket=9)))
agregat.update(baca_agregat("KAPAL LAUT", KAPAL, dict(tanggal=1, pax_b=2, pax_d=3, kargo_b=6, kargo_d=7, armada_b=8, armada_d=9, ket=10)))
agregat.update(baca_agregat("ANGKUTAN BUS", BUS, dict(tanggal=2, pax_b=3, pax_d=4, kargo_b=None, kargo_d=None, armada_b=8, armada_d=9, ket=None)))

od = {}
od.update(baca_od("OD PESAWAT", PESAWAT))
od.update(baca_od("OD KAPAL LAUT", KAPAL))
od.update(baca_od("OD BUS Update", BUS))

simpuls = []
for (moda, k), hari in agregat.items():
    out = {"moda": moda, "kode": k, "hari": {}}
    for tanggal, h in sorted(hari.items()):
        rec = {}
        for arah in ("berangkat", "datang"):
            a = h[arah]
            rute = od.get((moda, k), {}).get(arah, {}).get(tanggal, [])
            bersih = []
            for x in rute:
                v = x["penumpang"]
                # Salah ketik di sel (angka melebihi total penumpang hari itu): pakai sisa TOTAL baris.
                if v > max(a["penumpang"], 1) * 1.05 and x["_total"]:
                    lain = sum(n for d2, n in x["_nilai"].items() if d2.isoformat() != tanggal)
                    perbaikan = x["_total"] - lain
                    PERINGATAN.append(f"{moda}:{k} {tanggal} {arah} {x['_label']}: {v:.0f} > total hari {a['penumpang']:.0f}; diganti {perbaikan:.0f} (TOTAL baris - hari lain)")
                    v = max(perbaikan, 0)
                if v > 0:
                    bersih.append({"lawan": x["lawan"], "via": x["via"], "penumpang": int(round(v))})
            selisih = a["penumpang"] - sum(x["penumpang"] for x in bersih)
            if bersih and abs(selisih) > max(5, a["penumpang"] * 0.05):
                PERINGATAN.append(f"{moda}:{k} {tanggal} {arah}: penumpang agregat {a['penumpang']:.0f} vs jumlah OD {sum(x['penumpang'] for x in bersih)}")
            rec[arah] = {
                "penumpang": int(round(a["penumpang"])),
                "kargo": None if a["kargo"] is None or a["kargo"] == 0 else int(round(a["kargo"])),
                "armada": a["armada"],
                "rute": bersih,
            }
        if "Carter" in h["ket"]:
            rec["catatan"] = h["ket"]
        out["hari"][tanggal] = rec
    simpuls.append(out)

data = {
    "periode": {"nama": "Nataru 2025/26", "tanggal_mulai": "2025-12-18", "tanggal_selesai": "2026-01-05", "hari_h": "2025-12-25"},
    "simpuls": simpuls,
}
KELUAR.parent.mkdir(parents=True, exist_ok=True)
KELUAR.write_text(json.dumps(data, ensure_ascii=False, indent=1))
print("tulis", KELUAR)
for s in simpuls:
    h = s["hari"]
    print(s["moda"], s["kode"], len(h), "hari;",
          "pax B/D", sum(x["berangkat"]["penumpang"] for x in h.values()), sum(x["datang"]["penumpang"] for x in h.values()),
          "armada", sum(x["berangkat"]["armada"] for x in h.values()), sum(x["datang"]["armada"] for x in h.values()),
          "hari ber-OD", sum(1 for x in h.values() if x["berangkat"]["rute"] or x["datang"]["rute"]))
print("\nPERINGATAN:")
print("\n".join(PERINGATAN) or "-")

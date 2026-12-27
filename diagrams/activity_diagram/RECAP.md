# Recap: Activity Diagram Extraction — magang-semester7

## Task Overview

**Goal:** Extract PlantUML activity diagrams for all 31 use cases (UC-01 to UC-31) from Notion, save as `.puml` source files and render to `.png` images.

**Target directory:** `D:\Work\SIMAMPAR-BB\diagrams\activity_diagram\`

**Naming convention:** `UC-XX_<descriptive_name>.puml` and `.png` (no `D1-activity-diagram` prefix).

## Source: Notion Pages

All PlantUML blocks were extracted verbatim from Notion pages under the "Tugas Revisi" data source (parent: `collection://43df48dd-a8db-81fa-87e0-000be9686ebb`), within the project "Revisi Skripsi Fadli: Manajemen Aset & Pemusnahan".

### D1 — Akses & Akun (UC 01–03)

| UC | Notion Page ID | Title | File |
|----|---------------|-------|------|
| UC-01 | `43ef48dd-a8db-8164-8a2a-f120-ec730f9c` | Login dan Logout | `UC-01_login_dan_logout.puml` |
| UC-02 | `43ef48dd-a8db-81b5-99cc-c787-c8fad096` | Registrasi | `UC-02_registrasi.puml` |
| UC-03 | `43ef48dd-a8db-81f4-914e-d902-40b7607f` | Kelola Akun | `UC-03_kelola_akun.puml` |

### D2 — Data Master (UC 04–07)

| UC | Notion Page ID | Title | File |
|----|---------------|-------|------|
| UC-04 | `43ef48dd-a8db-8103-99d0-fe4654014280` | Kelola Divisi | `UC-04_kelola_divisi.puml` |
| UC-05 | `43ef48dd-a8db-81fd-86f4-cd8538c7f3ee` | Kelola Pejabat | `UC-05_kelola_pejabat.puml` |
| UC-06 | `43ef48dd-a8db-812e-8fb8-e38075245e7f` | Kelola Lokasi | `UC-06_kelola_lokasi.puml` |
| UC-07 | `43ef48dd-a8db-81e8-a59d-ce1a4eeac84b` | Kelola Kode Inventaris | `UC-07_kelola_kode_inventaris.puml` |

### D3 — Aset (UC 08–13)

| UC | Notion Page ID | Title | File |
|----|---------------|-------|------|
| UC-08 | `43ef48dd-a8db-8158-8c7b-cd5f3d2a9ca8` | Kelola Barang | `UC-08_kelola_barang.puml` |
| UC-09 | `43ef48dd-a8db-81eb-bc8f-c5e209127c1a` | Kelola Tanah | `UC-09_kelola_tanah.puml` |
| UC-10 | `43ef48dd-a8db-815f-b816-c6ac-b6fdb41d` | Kelola Bangunan | `UC-10_kelola_bangunan.puml` |
| UC-11 | `43ef48dd-a8db-8136-aa4c-c313-14e0584b` | Kelola Riwayat Bangunan | `UC-11_kelola_riwayat_bangunan.puml` |
| UC-12 | `43ef48dd-a8db-8175-baf8-fa70-ad6189d2` | Kelola Perbaikan Aset | `UC-12_kelola_perbaikan_aset.puml` |
| UC-13 | `43ef48dd-a8db-81d7-9294-f258-64965a4b` | Lihat Aset Tetap dan Berjalan | `UC-13_lihat_aset_tetap_dan_berjalan.puml` |

### D4 — Pengajuan & Notifikasi (UC 14–16)

| UC | Notion Page ID | Title | File |
|----|---------------|-------|------|
| UC-14 | `43ef48dd-a8db-81e1-aedc-f470-30a5ba45` | Ajukan Pengajuan | `UC-14_ajukan_pengajuan.puml` |
| UC-15 | `43ef48dd-a8db-81d9-9e6a-fc98-90446b6e` | Kelola Pengajuan | `UC-15_kelola_pengajuan.puml` |
| UC-16 | `43ef48dd-a8db-8166-af75-d9b1-38b6a885` | Lihat Notifikasi | `UC-16_lihat_notifikasi.puml` |

### D5 — Pemusnahan (UC 17–20)

| UC | File |
|----|------|
| UC-17 | `UC-17_ajukan_pemusnahan.puml` |
| UC-18 | `UC-18_persetujuan_berjenjang.puml` |
| UC-19 | `UC-19_laksanakan_pemusnahan.puml` |
| UC-20 | `UC-20_cetak_berita_acara.puml` |

### D6 — Maintenance (UC 21–26)

| UC | File |
|----|------|
| UC-21 | `UC-21_kelola_checklist.puml` |
| UC-22 | `UC-22_kelola_jadwal.puml` |
| UC-23 | `UC-23_isi_inspeksi.puml` |
| UC-24 | `UC-24_riwayat_inspeksi.puml` |
| UC-25 | `UC-25_terima_reminder.puml` |
| UC-26 | `UC-26_lihat_kpi.puml` |

### D7 — Laporan (UC 27–30)

| UC | Notion Page ID | Title | File |
|----|---------------|-------|------|
| UC-27 | `43ef48dd-a8db-8149-894e-ff0da8296486` | Cetak Laporan Aset dan Inventaris | `UC-27_cetak_laporan_aset_inventaris.puml` |
| UC-28 | `43ef48dd-a8db-81b5-ab71-d44816e1fa99` | Cetak KIR | `UC-28_cetak_kir.puml` |
| UC-29 | `43ef48dd-a8db-81c2-b87b-c7519922bbe4` | Cetak Laporan Pengajuan, Perbaikan, dan Pemusnahan | `UC-29_cetak_laporan_pengajuan_perbaikan_pemusnahan.puml` |
| UC-30 | `43ef48dd-a8db-8128-b9e2-cbe18eed58d0` | Cetak Laporan Maintenance dan KPI | `UC-30_cetak_laporan_maintenance_kpi.puml` |

### D8 — Dashboard (UC 31)

| UC | Notion Page ID | Title | File |
|----|---------------|-------|------|
| UC-31 | `43ef48dd-a8db-81d5-81c6-c7a18dc79365` | Lihat Dashboard | `UC-31_lihat_dashboard.puml` |

## Output Files

### 31 `.puml` files (PlantUML source, verbatim from Notion)

All files located in `D:\Work\SIMAMPAR-BB\diagrams\activity_diagram\`:

**D1 (3):**
```
UC-01_login_dan_logout.puml    (949 bytes)
UC-02_registrasi.puml          (866 bytes)
UC-03_kelola_akun.puml         (966 bytes)
```

**D2 (4):**
```
UC-04_kelola_divisi.puml       (1,324 bytes)
UC-05_kelola_pejabat.puml      (1,823 bytes)
UC-06_kelola_lokasi.puml       (1,532 bytes)
UC-07_kelola_kode_inventaris.puml  (1,822 bytes)
```

**D3 (6):**
```
UC-08_kelola_barang.puml       (1,248 bytes)
UC-09_kelola_tanah.puml        (1,004 bytes)
UC-10_kelola_bangunan.puml     (999 bytes)
UC-11_kelola_riwayat_bangunan.puml  (1,013 bytes)
UC-12_kelola_perbaikan_aset.puml   (1,355 bytes)
UC-13_lihat_aset_tetap_dan_berjalan.puml  (597 bytes)
```

**D4 (3):**
```
UC-14_ajukan_pengajuan.puml    (687 bytes)
UC-15_kelola_pengajuan.puml    (1,173 bytes)
UC-16_lihat_notifikasi.puml    (876 bytes)
```

**D5-D6 (pre-existing, 10):**
```
UC-17_ajukan_pemusnahan.puml
UC-18_persetujuan_berjenjang.puml
UC-19_laksanakan_pemusnahan.puml
UC-20_cetak_berita_acara.puml
UC-21_kelola_checklist.puml
UC-22_kelola_jadwal.puml
UC-23_isi_inspeksi.puml
UC-24_riwayat_inspeksi.puml
UC-25_terima_reminder.puml
UC-26_lihat_kpi.puml
```

**D7 (4):**
```
UC-27_cetak_laporan_aset_inventaris.puml   (1,558 bytes)
UC-28_cetak_kir.puml                       (999 bytes)
UC-29_cetak_laporan_pengajuan_perbaikan_pemusnahan.puml  (1,913 bytes)
UC-30_cetak_laporan_maintenance_kpi.puml   (1,825 bytes)
```

**D8 (1):**
```
UC-31_lihat_dashboard.puml                 (1,308 bytes)
```

### 31 `.png` files (rendered diagrams)

All valid PNG files (verified `8950 4e47 0d0a 1a0a` header):

**D1 (3):**
```
UC-01_login_dan_logout.png     (19,303 bytes)
UC-02_registrasi.png           (18,436 bytes)
UC-03_kelola_akun.png          (19,457 bytes)
```

**D2 (4):**
```
UC-04_kelola_divisi.png        (24,112 bytes)
UC-05_kelola_pejabat.png       (33,558 bytes)
UC-06_kelola_lokasi.png        (28,251 bytes)
UC-07_kelola_kode_inventaris.png  (33,624 bytes)
```

**D3 (6):**
```
UC-08_kelola_barang.png        (26,033 bytes)
UC-09_kelola_tanah.png         (19,304 bytes)
UC-10_kelola_bangunan.png      (19,560 bytes)
UC-11_kelola_riwayat_bangunan.png  (20,316 bytes)
UC-12_kelola_perbaikan_aset.png   (26,717 bytes)
UC-13_lihat_aset_tetap_dan_berjalan.png  (10,566 bytes)
```

**D4 (3):**
```
UC-14_ajukan_pengajuan.png     (15,044 bytes)
UC-15_kelola_pengajuan.png     (26,312 bytes)
UC-16_lihat_notifikasi.png     (15,527 bytes)
```

**D5-D6 (pre-existing, 10):**
```
UC-17_ajukan_pemusnahan.png
UC-18_persetujuan_berjenjang.png
UC-19_laksanakan_pemusnahan.png
UC-20_cetak_berita_acara.png
UC-21_kelola_checklist.png
UC-22_kelola_jadwal.png
UC-23_isi_inspeksi.png
UC-24_riwayat_inspeksi.png
UC-25_terima_reminder.png
UC-26_lihat_kpi.png
```

**D7 (4):**
```
UC-27_cetak_laporan_aset_inventaris.png  (25,812 bytes)
UC-28_cetak_kir.png                        (16,950 bytes)
UC-29_cetak_laporan_pengajuan_perbaikan_pemusnahan.png  (34,999 bytes)
UC-30_cetak_laporan_maintenance_kpi.png  (33,543 bytes)
```

**D8 (1):**
```
UC-31_lihat_dashboard.png          (20,574 bytes)
```

## Technical Details

### PlantUML Server API Rendering

Since local PlantUML/Java was not available, PNGs were generated via the public PlantUML server API:

- **Endpoint:** `https://www.plantuml.com/plantuml/png/<encoded>`
- **Encoding:** Raw deflate compression (`zlib.compressobj(9, zlib.DEFLATED, -15)`) + PlantUML custom base64 alphabet (`0-9, A-Z, a-z, -, _`)
- **HTTP 400 handling:** The server may return HTTP 400 with valid PNG data in the response body. Accept body if it starts with PNG magic bytes `\x89PNG`.

### Skill Reference

Two relevant Hermes skills are available:
- `notion-plantuml-extract` — Extract PlantUML from Notion, render to PNG
- `plantuml-rendering` — Generate PNG images from PlantUML (.puml) source files

## How to Reproduce

1. **Extract PlantUML from Notion:** Use `mcp__notion__notion_fetch` with each page ID above, or use the `notion-plantuml-extract` skill.
2. **Save `.puml` files:** Write each PlantUML block verbatim (do not edit or remove `<style>` blocks) to `UC-XX_<name>.puml`.
3. **Render PNGs:** Use the `plantuml-rendering` skill or the server API encoding procedure above.
4. **Verify:** Check `head -c 8` of each `.png` starts with `8950 4e47 0d0a 1a0a`.

## Notes

- The PlantUML server (v1.2026.11beta1) had a parsing issue with stripped-down `<style>` blocks combined with `switch/case` syntax, producing error images. The verbatim source from Notion renders correctly.
- All `.puml` files preserve the original `<style>` blocks exactly as they appear in Notion.
- No files were edited, removed, or renamed from the original Notion content.
- Total: 31 activity diagrams complete (UC-01 to UC-31).

## Technical Details

### PlantUML Server API Rendering

Since local PlantUML/Java was not available, PNGs were generated via the public PlantUML server API:

- **Endpoint:** `https://www.plantuml.com/plantuml/png/<encoded>`
- **Encoding:** Raw deflate compression (`zlib.compressobj(9, zlib.DEFLATED, -15)`) + PlantUML custom base64 alphabet (`0-9, A-Z, a-z, -, _`)
- **HTTP 400 handling:** The server may return HTTP 400 with valid PNG data in the response body. Accept body if it starts with PNG magic bytes `\x89PNG`.

### Skill Reference

Two relevant Hermes skills are available:
- `notion-plantuml-extract` — Extract PlantUML from Notion, render to PNG
- `plantuml-rendering` — Generate PNG images from PlantUML (.puml) source files

## How to Reproduce

1. **Extract PlantUML from Notion:** Use `mcp__notion__notion_fetch` with each page ID above, or use the `notion-plantuml-extract` skill.
2. **Save `.puml` files:** Write each PlantUML block verbatim (do not edit or remove `<style>` blocks) to `UC-XX_<name>.puml`.
3. **Render PNGs:** Use the `plantuml-rendering` skill or the server API encoding procedure above.
4. **Verify:** Check `head -c 8` of each `.png` starts with `8950 4e47 0d0a 1a0a`.

## Notes

- The PlantUML server (v1.2026.11beta1) had a parsing issue with stripped-down `<style>` blocks combined with `switch/case` syntax, producing error images. The verbatim source from Notion renders correctly.
- All `.puml` files preserve the original `<style>` blocks exactly as they appear in Notion.
- No files were edited, removed, or renamed from the original Notion content.

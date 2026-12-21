# Dokumen Blackbox Testing — S10 (Maintenance, Checklist, Reminder & KPI)

**Aplikasi:** SIMAMPAR-BB  
**Modul:** Fase 2 (S10: Maintenance Berkala, Checklist Inspeksi, Reminder & KPI)  
**Metode:** Blackbox Testing (Equivalence Partitioning & Boundary/Negative Testing)

---

## 1. Persiapan Data Uji (Pre-condition)
1. Pastikan migrasi `migrations/001_s9_s10.sql` (termasuk bagian Fase 2) sudah dijalankan.
2. Siapkan akun uji:
   - **Akun Admin:** `level = admin`
   - **Akun User:** `level = user`
3. Siapkan minimal:
   - 1 data barang aktif (`deleted_at IS NULL`, `status_barang = Aktif`, `kondisi_barang = B`).
   - 1 data barang yang sudah `Dimusnahkan` atau dihapus (`deleted_at IS NOT NULL`).
   - 1 data `perbaikan_aset` selesai (`tgl_mulai` dan `tgl_selesai` terisi) untuk menguji KPI rata-rata lama perbaikan.

---

## 2. Skenario Pengujian Fungsional (Happy Path)

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| **BB-S10-01** | Kelola Master Checklist Item | Login Admin → buka **Maintenance Berkala** → klik **Master Checklist** → pilih jenis inventaris, isi uraian (mis. *Cek filter & tekanan freon*) → klik **Tambah**. | Item checklist tersimpan dengan status `Aktif` dan tampil di tabel. | [ ] |
| **BB-S10-02** | Tambah Jadwal Maintenance | Buka **Maintenance Berkala** → klik **Tambah Jadwal** → pilih barang aktif, isi nama kegiatan, interval `30` hari, tanggal berikutnya `hari ini` (atau `H-7`/`H-1`), penanggung jawab → klik **Simpan Jadwal**. | Jadwal tersimpan dengan status `Aktif` dan badge pengingat (`H-7` / `H-1` / `Terlambat`) tampil sesuai sisa hari. | [ ] |
| **BB-S10-03** | Reminder Otomatis Tanpa Duplikat | Buka `dashboard_admin.php` sebanyak 2 kali berturut-turut untuk jadwal pada `BB-S10-02`. | Notifikasi reminder masuk ke tabel `notifikasi` dan `reminder_log` **hanya 1 kali** (tidak terduplikasi saat refresh). | [ ] |
| **BB-S10-04** | Isi Checklist Inspeksi (`baik`) | Buka **Maintenance Berkala** → klik **Inspeksi** pada jadwal `BB-S10-02` → pilih hasil `Baik`, isi kondisi tiap item checklist → klik **Simpan Inspeksi**. | `inspeksi` dan `inspeksi_detail` (salinan teks uraian) tersimpan; `tanggal_berikutnya` pada jadwal maju menjadi `tanggal_pelaksanaan + 30 hari`. | [ ] |
| **BB-S10-05** | Isi Checklist Inspeksi (`rusak`) | Lakukan inspeksi dengan hasil akhir `Rusak` → klik **Simpan Inspeksi**. | Inspeksi tersimpan, jadwal tetap maju sesuai interval, status barang **tidak berubah otomatis**, dan muncul tautan langsung ke **Ajukan Perbaikan Aset** dan **Ajukan Pemusnahan Aset**. | [ ] |
| **BB-S10-06** | Riwayat Inspeksi | Buka **Maintenance Berkala** → klik **Riwayat Inspeksi**. | Menampilkan seluruh riwayat inspeksi beserta tanggal jadwal, tanggal pelaksanaan, petugas, hasil, dan catatan. | [ ] |
| **BB-S10-07** | KPI Maintenance & Aset | Buka **KPI Maintenance** → pilih filter periode → klik **Terapkan Filter**. | Menampilkan nilai **Kepatuhan Jadwal**, **Rata-rata Lama Perbaikan**, dan **Persentase Aset Baik** (tanpa filter periode) sesuai hitungan manual. | [ ] |
| **BB-S10-08** | Nonaktif Jadwal saat Hapus / Musnah | Hapus barang (soft delete) di **Data Barang** atau laksanakan pemusnahan barang yang memiliki jadwal aktif. | `jadwal_maintenance.aktif` untuk barang tersebut otomatis berubah menjadi `0` (nonaktif). | [ ] |

---

## 3. Skenario Pengujian Negatif & Batasan (Negative & Boundary Testing)

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| **BB-S10-N01** | KPI Penyebut Nol (Kosong) | Pada **KPI Maintenance**, pilih rentang periode yang tidak memiliki data inspeksi maupun perbaikan (mis. tahun `2020-01-01` s.d. `2020-01-31`). | KPI Kepatuhan Jadwal dan Rata-rata Lama Perbaikan menampilkan teks **`tidak ada data`** (tidak muncul error *Division by zero*). | [ ] |
| **BB-S10-N02** | Akses Halaman Maintenance oleh User Biasa | Login sebagai **Akun User** (`level = user`) → akses langsung `/data_master/maintenance/jadwal.php`, `tambah_jadwal.php`, `checklist.php`, `inspeksi.php`, atau `kpi.php`. | Server mengembalikan HTTP **`403 Forbidden`** (*Akses ditolak*). | [ ] |
| **BB-S10-N03** | Buat Jadwal dengan Interval <= 0 | Pada form **Tambah Jadwal**, isi `interval_hari = 0` atau `-5` (atau manipulasi POST). | Ditolak validasi server (`Interval hari harus lebih dari 0`). | [ ] |
| **BB-S10-N04** | Buat Jadwal untuk Barang Dihapus / Dimusnahkan | Pilih/manipulasi `id_barang` pada `tambah_jadwal.php` dengan ID barang yang sudah di-soft-delete atau berstatus `Dimusnahkan`. | Barang tidak muncul di dropdown; jika dipaksa via POST, ditolak server. | [ ] |
| **BB-S10-N05** | Inspeksi Jadwal Nonaktif | Akses `inspeksi.php?id_jadwal=...` untuk jadwal berstatus nonaktif atau barang sudah dimusnahkan. | Ditolak (`Jadwal tidak aktif atau barang sudah dihapus/dimusnahkan`) dan diarahkan kembali ke `jadwal.php`. | [ ] |
| **BB-S10-N06** | Aksi POST Tanpa CSRF Token | Kirim request POST langsung ke `jadwal.php` (toggle aktif) atau `inspeksi.php` tanpa `csrf_token` valid. | Server mengembalikan HTTP **`403 Forbidden`** (*Token CSRF tidak valid*). | [ ] |

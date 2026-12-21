# Dokumen Blackbox Testing — S9 (Pemusnahan Aset)

**Aplikasi:** SIMAMPAR-BB  
**Modul:** Fase 0 (Fondasi) & Fase 1 (S9: Pemusnahan Aset)  
**Metode:** Blackbox Testing (Equivalence Partitioning & Boundary/Negative Testing)

---

## 1. Persiapan Data Uji (Pre-condition)
1. Pastikan migrasi `migrations/001_s9_s10.sql` sudah dijalankan.
2. Siapkan minimal 3 akun di menu **Data Akun**:
   - **Akun A (Pengaju):** `level = user`, `peran_approval = NULL`
   - **Akun B (Approver L1):** `level = user` (atau `admin`), `peran_approval = l1`
   - **Akun C (Approver L2):** `level = admin` (atau `user`), `peran_approval = l2`
   - **Akun D (Admin Pelaksana):** `level = admin`
3. Siapkan minimal 1 data barang dengan `kondisi_barang = RB` (Rusak Berat) dan `status_barang = Aktif`, serta 1 data barang dengan `kondisi_barang = B` (Baik).
4. Siapkan file uji:
   - `foto_valid.jpg` (< 2 MB)
   - `foto_besar.jpg` (> 2 MB)
   - `exploit.php` (file non-gambar)

---

## 2. Skenario Pengujian Fungsional (Happy Path)

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| **BB-S9-01** | Pengaturan Peran Approval | Login sebagai Admin → buka **Data Akun** → Edit Akun B (`peran_approval = l1`) dan Akun C (`peran_approval = l2`). | Data tersimpan, kolom Peran Approval menampilkan `L1` dan `L2`. | [ ] |
| **BB-S9-02** | Pengajuan Pemusnahan | Login sebagai Akun A → buka **Pemusnahan Aset** → klik **Ajukan Pemusnahan** → pilih barang `RB`, isi metode & alasan, unggah `foto_valid.jpg` → klik **Kirim Pengajuan**. | Pengajuan tersimpan dengan status `DIAJUKAN`, redirect ke halaman Detail, foto tampil. | [ ] |
| **BB-S9-03** | Persetujuan Tingkat 1 (L1) | Login sebagai Akun B (`l1`) → buka Detail pengajuan `BB-S9-02` → isi catatan → klik **Setujui**. | Status berubah menjadi `DISETUJUI L1`, riwayat persetujuan mencatat L1 oleh Akun B. | [ ] |
| **BB-S9-04** | Persetujuan Tingkat 2 (L2) | Login sebagai Akun C (`l2`) → buka Detail pengajuan `BB-S9-03` → isi `Nomor Keputusan` (mis. `KEP-PMS/001/12/2026`) → klik **Setujui**. | Status berubah menjadi `DISETUJUI L2`, Nomor Keputusan tersimpan, riwayat mencatat L2 oleh Akun C. | [ ] |
| **BB-S9-05** | Pelaksanaan Pemusnahan | Login sebagai Akun D (`admin`) → buka Detail pengajuan `BB-S9-04` → isi tanggal, metode, unggah `foto_valid.jpg` → klik **Catat Pelaksanaan & Terbitkan BA**. | Status menjadi `DIMUSNAHKAN`, `nomor_ba` terbit dengan format `BA-PMS/001/{bulan}/{tahun}`, `status_barang` berubah menjadi `Dimusnahkan`. | [ ] |
| **BB-S9-06** | Cetak Berita Acara (BA) | Pada halaman Detail / Daftar pengajuan berstatus `DIMUSNAHKAN` → klik **Cetak BA**. | File PDF terbuka menampilkan identitas barang, No. Keputusan, No. BA, nama penyetuju L1 & L2, lampiran foto, dan kolom tanda tangan. | [ ] |
| **BB-S9-07** | Penguncian Barang Dimusnahkan | Buka **Data Barang** & **Tambah Perbaikan Aset** untuk barang yang sudah `Dimusnahkan`. | Di Data Barang muncul badge `Terkunci (Dimusnahkan)` tanpa tombol Edit/Hapus; di form perbaikan barang tidak muncul / ditolak jika dipaksa. | [ ] |
| **BB-S9-08** | Soft Delete Barang | Login Admin → buka **Data Barang** → klik **Hapus** pada barang non-dimusnahkan. | Barang hilang dari daftar (`deleted_at` terisi di DB), `no_register` barang lain tidak berubah/tidak dinomori ulang. | [ ] |

---

## 3. Skenario Pengujian Negatif & Keamanan (Negative & Security Testing)

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| **BB-S9-N01** | Lompat Tingkat (L2 sebelum L1) | Login Akun C (`l2`) → buka pengajuan berstatus `DIAJUKAN` atau kirim POST langsung ke `proses_approval.php` dengan `tingkat=2`. | Ditolak oleh server (`Persetujuan L2 tidak dapat mendahului L1`), status tetap `DIAJUKAN`. | [ ] |
| **BB-S9-N02** | Setujui Pengajuan Sendiri | Login Akun yang mengajukan pemusnahan (meski punya `peran_approval = l1`) → coba setujui pengajuan sendiri. | Ditolak oleh server (`Pengaju tidak boleh menyetujui pengajuannya sendiri`). | [ ] |
| **BB-S9-N03** | Penyetuju L1 dan L2 Sama | Ubah/gunakan user yang sama untuk L1 dan L2 via manipulasi request. | Ditolak oleh server (`Penyetuju L1 dan L2 harus orang yang berbeda`). | [ ] |
| **BB-S9-N04** | User Tanpa Peran Akses URL Langsung | Login Akun A (`peran_approval = NULL`) → kirim POST langsung ke `proses_approval.php`. | HTTP `403 Forbidden` (`Anda tidak memiliki peran approval`). | [ ] |
| **BB-S9-N05** | Penolakan Tanpa Alasan | Login Akun B (`l1`) → klik **Tolak** dengan kolom catatan kosong. | Ditolak (`Penolakan wajib disertai alasan pada kolom catatan`), status tetap `DIAJUKAN`. | [ ] |
| **BB-S9-N06** | Unggah File `.php` / Bukan Gambar | Pada form **Ajukan Pemusnahan** atau **Pelaksanaan**, unggah `exploit.php`. | Ditolak oleh validasi `finfo` MIME (`Format foto harus JPG atau PNG`). | [ ] |
| **BB-S9-N07** | Unggah Foto > 2 MB | Unggah `foto_besar.jpg` (> 2 MB). | Ditolak (`Ukuran foto maksimal 2 MB`). | [ ] |
| **BB-S9-N08** | Akses Hapus Barang via GET tanpa Login | Akses langsung `data_master/data_barang/hapus_data.php?id=1` tanpa login atau via GET. | Redirect ke halaman login / HTTP `405 Method Not Allowed`. | [ ] |
| **BB-S9-N09** | Pengajuan Ganda Barang yang Sama | Ajukan pemusnahan untuk barang yang masih memiliki pengajuan aktif (`diajukan`/`disetujui_l1`/`disetujui_l2`). | Barang tidak muncul di pilihan; jika dipaksa via POST, ditolak server. | [ ] |

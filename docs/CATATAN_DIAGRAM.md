# Catatan Diagram & Arsitektur — SIMAMPAR-BB (S9 & S10)

> **Catatan Arsitektur:** Seluruh kode aplikasi bersifat **prosedural** (PHP native, satu file per halaman/aksi, tanpa class OOP/MVC selain library eksternal `FPDF`).

---

## 1. Daftar Use Case & Aktor

| Kode | Use Case | Aktor | Ringkasan Alur |
|---|---|---|---|
| **UC-01** | Kelola Peran Approval Akun | Admin (`level = admin`) | Admin membuka `data_akun` → tambah/edit akun → mengatur `user.peran_approval` (`NULL`, `l1`, atau `l2`). |
| **UC-02** | Ajukan Pemusnahan Aset | Admin, User (`level = admin` / `user`) | Aktor membuka `pemusnahan/ajukan.php` → memilih barang rusak (`RB`, belum dihapus/dimusnahkan, tidak ada pengajuan aktif; untuk `user` dibatasi `barang.id_lokasi = user.id_lokasi`) → mengisi metode & alasan, unggah minimal 1 foto (JPG/PNG ≤ 2 MB) → sistem menyimpan status `diajukan` dan mengirim notifikasi ke L1 yang memenuhi syarat. |
| **UC-03** | Persetujuan Pemusnahan L1 | Approver L1 (`peran_approval = l1`) | Approver L1 (bukan pengaju) membuka `pemusnahan/detail.php` → menyetujui (`disetujui_l1`) atau menolak (`ditolak`, wajib catatan) via `proses_approval.php` dalam transaksi `FOR UPDATE` → sistem mengirim notifikasi ke pengaju dan (jika setuju) ke L2 yang memenuhi syarat. |
| **UC-04** | Persetujuan Pemusnahan L2 | Approver L2 (`peran_approval = l2`) | Approver L2 (bukan pengaju & bukan penyetuju L1) membuka `pemusnahan/detail.php` saat status `disetujui_l1` → mengisi `nomor_keputusan` (jika setuju) atau alasan (jika tolak) → status menjadi `disetujui_l2` / `ditolak` → sistem mengirim notifikasi ke pengaju. |
| **UC-05** | Pelaksanaan & Cetak Berita Acara | Admin (`level = admin`), Pengaju/Approver (cetak BA) | Admin membuka `pemusnahan/detail.php` saat status `disetujui_l2` → mengisi tanggal, metode, dan foto bukti di `laksanakan.php` → sistem membuat `nomor_ba` (`BA-PMS/{urut}/{bulan}/{tahun}`), mengubah `barang.status_barang = 'Dimusnahkan'`, menonaktifkan `jadwal_maintenance` terkait, dan mengirim notifikasi. BA dicetak via `cetak_ba.php` (FPDF). |
| **UC-06** | Kelola Jadwal & Checklist Maintenance | Admin (`level = admin`) | Admin mengelola `checklist_item` per `id_inventaris` (`checklist.php`), membuat/mengaktifkan/menonaktifkan `jadwal_maintenance` (`jadwal.php`, `tambah_jadwal.php`). |
| **UC-07** | Reminder Maintenance Otomatis | Sistem (dipicu Admin / User saat buka dashboard) | Saat `dashboard_admin.php` atau `dashboard_user.php` dibuka, `prosesReminderMaintenance()` memeriksa jadwal aktif (`H-7`, `H-1`, terlambat) → mencatat `reminder_log` (`INSERT IGNORE` untuk cegah duplikat) dan mengirim ke tabel `notifikasi`. |
| **UC-08** | Isi Checklist Inspeksi | Admin (`level = admin`) | Admin membuka `inspeksi.php?id_jadwal=...` → mengisi kondisi tiap item checklist & hasil akhir (`baik`/`perlu_perbaikan`/`rusak`) → sistem menyimpan `inspeksi` + `inspeksi_detail`, memajukan `jadwal_maintenance.tanggal_berikutnya = tanggal_pelaksanaan + interval_hari`. Jika `rusak`, sistem menampilkan tautan ke perbaikan atau pemusnahan. |
| **UC-09** | Lihat KPI Maintenance & Aset | Admin (`level = admin`) | Admin membuka `kpi.php` dan memfilter periode → sistem menghitung Kepatuhan Jadwal, Rata-rata Lama Perbaikan, dan Persentase Aset Baik (tanpa filter periode). |

---

## 2. Tabel Baru/Diubah & Relasi

- `user`: ditambah kolom `peran_approval ENUM('l1','l2') NULL`.
- `barang`: ditambah kolom `deleted_at TIMESTAMP NULL` (soft delete).
- `perbaikan_aset`: ditambah kolom `id_barang INT(11) NULL` (merujuk unit `barang.id`).
- `pemusnahan`: `id_barang → barang.id`, `diajukan_oleh → user.id`, `nomor_keputusan` (UNIQUE), `nomor_ba` (UNIQUE).
- `pemusnahan_foto`: `id_pemusnahan → pemusnahan.id` (`ON DELETE CASCADE`).
- `pemusnahan_approval`: `id_pemusnahan → pemusnahan.id` (`ON DELETE CASCADE`), `id_user → user.id`, `UNIQUE(id_pemusnahan, tingkat)`.
- `jadwal_maintenance`: `id_barang → barang.id`.
- `checklist_item`: `id_inventaris → inventaris.id`.
- `inspeksi`: `id_jadwal → jadwal_maintenance.id` (`ON DELETE CASCADE`), `id_petugas → user.id`.
- `inspeksi_detail`: `id_inspeksi → inspeksi.id` (`ON DELETE CASCADE`).
- `reminder_log`: `id_jadwal → jadwal_maintenance.id` (`ON DELETE CASCADE`), `user_id → user.id` (`ON DELETE CASCADE`), `UNIQUE(id_jadwal, tanggal_jadwal, jenis, user_id)`.

---

## 3. Daftar Fungsi per Modul (Prosedural)

- **`project/setting/keamanan.php`**:
  - `e($value): string` — sanitasi output HTML (`htmlspecialchars`).
  - `requireLogin(string $redirectUrl)` — cek sesi login.
  - `requireRole(array $allowedLevels, string $redirectUrl)` — cek sesi login dan role `$_SESSION['level']` (HTTP 403 jika tidak sesuai).
  - `requirePost()` — validasi metode HTTP POST.
  - `csrfToken(): string`, `csrfField(): string`, `verifyCsrf()` — proteksi CSRF pada form POST.
  - `getUserInfo(mysqli $konek, int $idUser): ?array` — membaca `id`, `nama`, `level`, `id_lokasi`, `peran_approval` dari DB.
  - `getUserPeranApproval(mysqli $konek, int $idUser): ?string` — membaca `peran_approval` dari DB.
  - `kirimNotifikasi(mysqli $konek, int $userId, string $pesan): bool` — insert prepared statement ke tabel `notifikasi`.
  - `uploadFotoAman(array $file, string $targetDir, string $relativePrefix): array` — validasi ukuran ≤ 2 MB, MIME JPG/PNG via `finfo`, nama file acak.
  - `prosesReminderMaintenance(mysqli $konek, int $userId): void` — generator reminder H-7, H-1, dan terlambat dengan deduplikasi `reminder_log`.
  - `tglIndo(?string $tanggal): string` — pemformatan tanggal ke bahasa Indonesia (dipakai bersama oleh laporan cetak).
  - `validasiTanggalYmd(string $tanggal): bool` & `validasiRentangTanggal(string $dari, string $sampai, bool $wajib = true): ?string` — validasi format `Y-m-d` dan rentang `dari <= sampai`.
- **`project/setting/aturan.php`**:
  - Konstanta aturan bisnis (`KONDISI_BARANG_RUSAK`, `MAX_FOTO_BYTES`, `PREFIX_NO_BA_PEMUSNAHAN`, `BATASI_LOKASI_USER_PEMUSNAHAN`) serta identitas instansi (`INSTANSI_NAMA`, `INSTANSI_SUBNAMA`, `INSTANSI_DAERAH`, `INSTANSI_ALAMAT`, `INSTANSI_TELEPON`, `INSTANSI_KOTA_TTD`).
- **`project/setting/kpi.php`**:
  - `hitungKpiMaintenance(mysqli $konek, string $dari, string $sampai): array` — menghitung 3 indikator KPI (Kepatuhan Jadwal, Rata-rata Lama Perbaikan, Persentase Aset Baik) beserta pembilang, penyebut, dan rumus untuk dipakai bersama oleh `kpi.php` dan `cetak_kpi.php`.
- **`project/template/` (Partial Laporan Cetak)**:
  - `laporan_kop.php`, `laporan_ttd.php`, `laporan_cetak.css` — partial kop surat, tanda tangan pejabat aktif (dengan fallback garis kosong jika pejabat tidak ditemukan), dan gaya cetak A4.
- **`project/log_aktivitas.php`**:
  - `catatAktivitas($aktivitas)` — mencatat log aktivitas user ke tabel `aktivitas`.
- **`project/data_master/pemusnahan/`**:
  - Prosedural per halaman: `pemusnahan.php`, `ajukan.php`, `detail.php`, `proses_approval.php`, `laksanakan.php`, `cetak_ba.php` (menggunakan `FPDF`), `laporan_pemusnahan.php`.
- **`project/data_master/maintenance/`**:
  - Prosedural per halaman: `jadwal.php`, `tambah_jadwal.php`, `checklist.php`, `inspeksi.php`, `riwayat_inspeksi.php`, `kpi.php`, `laporan_maintenance.php`.
- **`project/cetak_laporan/` (Laporan Cetak S9 & S10)**:
  - `cetak_pemusnahan.php`, `cetak_jadwal_maintenance.php`, `cetak_inspeksi.php`, `cetak_kpi.php`.

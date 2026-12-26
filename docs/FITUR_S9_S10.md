# Penjelasan Fitur Baru S9 & S10 — SIMAMPAR-BB

Dokumen ini menjelaskan ringkasan fitur baru yang ditambahkan pada sistem **SIMAMPAR-BB** untuk memenuhi kebutuhan **S9 (Pemusnahan Aset)** dan **S10 (Maintenance Berkala, Checklist, Reminder & KPI)**, beserta fondasi pendukungnya.

---

## 1. Fondasi Sistem (Fase 0)

Sebelum S9 dan S10 berjalan, beberapa penyesuaian fondasi diterapkan pada struktur database dan keamanan:

1. **Peran Approval Berjenjang (`user.peran_approval`)**
   - Kolom `peran_approval` (`ENUM('l1','l2') NULL`) ditambahkan pada tabel `user` tanpa mengubah `user.level` (`admin`/`user`).
   - Pengaturan peran approval dilakukan oleh Admin melalui menu **Data Akun** (`data_akun/tambah_data.php` & `data_akun/edit_data.php`).
2. **Soft Delete & Penguncian Barang (`barang.deleted_at`)**
   - Penghapusan barang di `data_barang/hapus_data.php` kini menggunakan *soft delete* (`deleted_at = NOW()`) lewat metode `POST` + token CSRF, dan tidak lagi menomori ulang `no_register` barang lain.
   - Barang berstatus `Dimusnahkan` terkunci (tidak dapat diedit, dihapus, maupun diajukan perbaikan).
3. **Relasi Unit Barang pada Perbaikan (`perbaikan_aset.id_barang`)**
   - Form tambah perbaikan (`data_aset/tambah_perbaikan_aset.php`) kini memilih unit barang spesifik (`id_barang`) yang aktif dan belum dimusnahkan.
4. **Keamanan & Aturan Bisnis Terpusat**
   - Helper keamanan bersama di `project/setting/keamanan.php`: pengecekan login (`requireLogin`), pembatasan role (`requireRole`), proteksi CSRF (`csrfField`, `verifyCsrf`), sanitasi output (`e`), validasi unggah foto JPG/PNG maksimal 2 MB dengan `finfo` (`uploadFotoAman`), notifikasi (`kirimNotifikasi`), dan generator reminder (`prosesReminderMaintenance`).
   - Aturan bisnis bertanda `[ASUMSI]` dipisahkan di `project/setting/aturan.php` (misalnya kondisi barang rusak `KONDISI_BARANG_RUSAK = ['RB']` dan pembatasan lokasi user `BATASI_LOKASI_USER_PEMUSNAHAN = true`).

---

## 2. Fitur S9: Pemusnahan Aset

Fitur ini mengelola siklus pemusnahan aset rusak mulai dari pengajuan hingga penerbitan Berita Acara (BA) resmi.

### Alur Status
```text
diajukan ──► disetujui_l1 ──► disetujui_l2 ──► dimusnahkan
   │               │
   └───────────────┴──► ditolak
```

### Kemampuan Utama
1. **Pengajuan Pemusnahan (`data_master/pemusnahan/ajukan.php`)**
   - Dapat diajukan oleh `admin` maupun `user`.
   - Khusus `user` biasa, sistem membatasi pilihan dan validasi server hanya untuk barang di lokasinya sendiri (`barang.id_lokasi = user.id_lokasi`).
   - Hanya barang berkondisi rusak (`RB`), belum dihapus/dimusnahkan, dan tidak memiliki pengajuan aktif yang dapat diajukan.
   - Wajib melampirkan minimal 1 foto kondisi barang (JPG/PNG, maks 2 MB).
2. **Persetujuan 2 Tingkat (`data_master/pemusnahan/detail.php` & `proses_approval.php`)**
   - **Pemisahan tugas:** pengaju tidak boleh menyetujui pengajuannya sendiri; penyetuju L2 tidak boleh mendahului L1 dan harus berbeda orang dari pengaju maupun penyetuju L1.
   - **Nomor Keputusan:** penyetuju L2 wajib mengisi `nomor_keputusan` saat menyetujui.
   - **Penolakan:** wajib menyertakan alasan pada kolom catatan.
   - **Transaksi aman:** seluruh transisi status menggunakan transaksi database (`SELECT ... FOR UPDATE`) untuk mencegah klik ganda.
   - **Peringatan penyetuju:** jika belum ada penyetuju L1 atau L2 yang memenuhi syarat, sistem menampilkan peringatan *"Menunggu penyetuju lain"* beserta alasannya.
3. **Pelaksanaan & Berita Acara (`laksanakan.php` & `cetak_ba.php`)**
   - Hanya `admin` yang dapat mencatat pelaksanaan (tanggal, metode, dan foto bukti).
   - Saat pelaksanaan dicatat, sistem menerbitkan `nomor_ba` berformat `BA-PMS/{urut}/{bulan}/{tahun}`, mengubah `status_barang` menjadi `Dimusnahkan`, serta menonaktifkan jadwal maintenance barang tersebut.
   - **Cetak BA (`cetak_ba.php`):** menghasilkan PDF FPDF berisi kop surat resmi PERUMDA Pasar Bauntung Batuah, identitas barang, nomor keputusan, nomor BA, nama penyetuju L1 & L2, lampiran foto (grid 2 kolom rata tengah), dan kolom tanda tangan.
4. **Daftar, Filter Penyetuju, Laporan & Notifikasi**
   - Di `pemusnahan.php`, `user` tanpa `peran_approval` hanya melihat pengajuannya sendiri (akses `detail.php`/`cetak_ba.php` milik orang lain ditolak `403`).
   - Penyetuju (`l1`/`l2`) memiliki tombol filter **Menunggu persetujuan saya** beserta jumlah pengajuan yang siap diproses.
   - Notifikasi otomatis dikirim ke penyetuju yang memenuhi syarat saat giliran approval tiba, serta ke pengaju saat disetujui, ditolak, atau selesai dimusnahkan.
   - Laporan rekap pengajuan tersedia di `laporan_pemusnahan.php` dengan filter tanggal.

---

## 3. Fitur S10: Maintenance Berkala, Checklist, Reminder & KPI

Fitur ini membantu penjadwalan pemeliharaan rutin aset, pencatatan inspeksi berbasis checklist, pengingat jatuh tempo, dan pemantauan KPI.

### Kemampuan Utama
1. **Jadwal Maintenance Berkala (`data_master/maintenance/jadwal.php` & `tambah_jadwal.php`)**
   - Admin dapat membuat jadwal perawatan rutin per unit barang (`nama_kegiatan`, `interval_hari`, `tanggal_berikutnya`, `penanggung_jawab`) dan mengaktifkan/menonaktifkan jadwal.
   - Daftar jadwal menampilkan badge status pengingat (`H-7`, `H-1`, atau `Terlambat`).
   - Jika barang dihapus (*soft delete*) atau dimusnahkan, jadwal maintenance terkait otomatis dinonaktifkan (`aktif = 0`).
2. **Master Checklist Item (`data_master/maintenance/checklist.php`)**
   - Admin dapat mengelola daftar item pemeriksaan per jenis inventaris (`id_inventaris`) yang bersifat aktif/nonaktif.
3. **Inspeksi Berbasis Checklist (`data_master/maintenance/inspeksi.php` & `riwayat_inspeksi.php`)**
   - Saat mengisi inspeksi, sistem memuat item checklist aktif sesuai jenis inventaris barang dan menyimpan salinan teks uraiannya ke `inspeksi_detail` (sehingga riwayat inspeksi tetap akurat meskipun master checklist diubah di kemudian hari).
   - Setelah inspeksi disimpan, `tanggal_berikutnya` pada `jadwal_maintenance` otomatis dimajukan menjadi `tanggal_pelaksanaan + interval_hari`.
   - Jika hasil inspeksi adalah `rusak`, sistem tidak mengubah status barang secara otomatis, melainkan menampilkan tautan langsung untuk **Ajukan Perbaikan Aset** atau **Ajukan Pemusnahan Aset**.
4. **Reminder Dalam Aplikasi (`reminder_log` & `notifikasi`)**
   - Setiap kali `dashboard_admin.php` atau `dashboard_user.php` dibuka, fungsi `prosesReminderMaintenance()` memeriksa jadwal aktif yang jatuh tempo pada **H-7**, **H-1**, atau **terlambat**.
   - Deduplikasi dijamin oleh `UNIQUE(id_jadwal, tanggal_jadwal, jenis, user_id)` pada tabel `reminder_log`, sehingga reminder tidak muncul berulang kali pada dashboard refresh. *(Catatan: karena berjalan tanpa cron, reminder baru terpicu saat ada pengguna yang membuka dashboard).*
5. **KPI Maintenance & Aset (`data_master/maintenance/kpi.php`)**
   - Menyediakan filter periode (`dari` – `sampai`) dengan penanganan aman (menampilkan `"tidak ada data"` apabila penyebut bernilai nol):
     - **Kepatuhan Jadwal:** `jumlah inspeksi tepat/sebelum jadwal ÷ total inspeksi jatuh tempo (termasuk jadwal aktif yang sudah lewat namun belum dilaksanakan)`.
     - **Rata-rata Lama Perbaikan:** `rata-rata (tgl_selesai - tgl_mulai)` untuk perbaikan yang sudah selesai dalam periode filter.
     - **Persentase Aset Baik:** `jumlah barang aktif berkondisi Baik ('B') ÷ seluruh barang aktif` (dihitung dari kondisi saat ini tanpa filter periode).

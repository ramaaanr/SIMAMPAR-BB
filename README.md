# SIMAMPAR-BB

Aplikasi web untuk **Sistem Informasi Manajemen Aset, Maintenance, dan Pemusnahan Aset Rusak** di Perumda Pasar Bauntung Batuah. Source yang ditinjau menyediakan pengelolaan inventaris dan aset tetap, pengajuan pengguna, pemeliharaan, riwayat aktivitas, notifikasi, serta laporan yang dapat dicetak melalui browser.

> Source aplikasi berada di direktori `project/`. Konfigurasi Docker dan dokumentasi pengembangan berada di root repository.

## Daftar isi

- [Gambaran aplikasi](#gambaran-aplikasi)
- [Fitur dan hak akses](#fitur-dan-hak-akses)
- [Alur pengajuan](#alur-pengajuan)
- [Teknologi](#teknologi)
- [Struktur repository](#struktur-repository)
- [Model data](#model-data)
- [Menjalankan dengan Docker](#menjalankan-dengan-docker)
- [Menjalankan secara lokal tanpa Docker](#menjalankan-secara-lokal-tanpa-docker)
- [Konfigurasi database](#konfigurasi-database)
- [Laporan dan pencetakan](#laporan-dan-pencetakan)
- [Pengembangan frontend](#pengembangan-frontend)
- [Catatan audit dan keamanan](#catatan-audit-dan-keamanan)
- [Status pengujian](#status-pengujian)

## Gambaran aplikasi

SIMAMPAR-BB adalah aplikasi PHP native yang berfokus pada pencatatan inventaris dan aset organisasi. Berdasarkan navigasi aplikasi, dashboard, dan format laporan, ruang lingkup bisnis yang tersedia meliputi:

- Aset bergerak/barang inventaris.
- Aset tetap berupa tanah dan bangunan.
- Master kode dan kategori inventaris.
- Lokasi penyimpanan atau penempatan aset.
- Data divisi dan pejabat/jabatan.
- Pengajuan penambahan, maintenance, dan kerusakan aset.
- Catatan perbaikan aset dan riwayat bangunan.
- Pelaporan inventaris dan aktivitas.

Aplikasi menggunakan dua level akun utama: `admin` dan `user`.

Deskripsi repository mencantumkan pemusnahan aset rusak sebagai bagian dari cakupan proyek. Namun, pada navigasi utama dan halaman operasional yang ditinjau, belum terlihat modul/alur pemusnahan aset yang berdiri sendiri. Karena itu, daftar fitur di README ini membatasi diri pada kemampuan yang dapat diverifikasi dari source saat ini.

## Fitur dan hak akses

### Administrator

| Area | Kemampuan yang tersedia |
|---|---|
| Dashboard | Ringkasan jumlah barang, status aktif/nonaktif, kelompok nilai barang, tanah, dan bangunan. |
| Master organisasi | Mengelola divisi, jabatan/pejabat, dan lokasi. |
| Master inventaris | Mengelola kode, nama, dan kategori inventaris. |
| Barang | Mengelola barang, nomor register, merek, cara dan tanggal perolehan, satuan, kondisi, harga, lokasi, umur ekonomis, gambar, dan status. |
| Aset tetap | Mengelola data tanah dan bangunan beserta informasi perolehan, luas, nilai, kondisi/kepemilikan, dan dokumen terkait. |
| Pemeliharaan | Mencatat dan mengelola perbaikan aset, biaya, tanggal, serta keterangan. |
| Riwayat bangunan | Mencatat tanggal, pekerjaan/keterangan, biaya, dan foto riwayat bangunan. |
| Pengajuan | Melihat pengajuan pengguna, kemudian menyetujui, menolak, atau menghapus pengajuan. |
| Akun | Mengelola data akun pengguna. |
| Aktivitas dan notifikasi | Melihat aktivitas aplikasi dan notifikasi yang terkait dengan perubahan data/pengajuan. |
| Laporan | Membuka laporan inventaris, barang, aset tetap/berjalan, tanah, bangunan, riwayat bangunan, perbaikan, pengajuan, dan KIR. |

### Pengguna

| Area | Kemampuan yang tersedia |
|---|---|
| Dashboard | Melihat ringkasan informasi pada dashboard pengguna. |
| Pengajuan | Mengirim pengajuan penambahan, maintenance, atau kerusakan aset; gambar dapat dilampirkan. |
| Riwayat pengajuan | Melihat daftar pengajuan sendiri dan statusnya. |
| Laporan | Mengakses laporan KIR dan laporan pengajuan yang disediakan untuk pengguna. |

**Catatan:** handler registrasi tersedia di `project/login/aksi_register.php`, tetapi tautan pendaftaran pada halaman login saat ini dikomentari. Alur provisioning akun perlu ditetapkan oleh administrator sebelum aplikasi digunakan oleh pengguna baru.

## Alur pengajuan

Alur utama pengajuan yang terlihat dari implementasi:

1. Pengguna login dan membuka formulir pengajuan.
2. Pengguna memilih jenis pengajuan: `penambahan`, `maintenance`, atau `kerusakan`.
3. Pengguna memilih jenis aset, menulis deskripsi, dan dapat melampirkan gambar.
4. Pengajuan disimpan dengan status awal `pending`.
5. Administrator meninjau pengajuan dan mengubah status menjadi disetujui atau ditolak.
6. Aplikasi membuat notifikasi untuk pengguna terkait perubahan status.
7. Pengguna dapat melihat status pengajuan pada daftar pengajuannya.

## Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | PHP native (prosedural dan helper class sederhana) |
| Web server | Apache |
| Database | MariaDB / MySQL |
| Akses database | MySQLi sebagai akses utama; tersedia helper PDO |
| UI | HTML, CSS, JavaScript, SB Admin 2 |
| CSS framework | Bootstrap 4 pada basis tema, dengan sejumlah halaman memakai Bootstrap 5 |
| Tabel | DataTables |
| Grafik | Chart.js |
| JavaScript | jQuery dan jQuery Easing |
| Ikon | Font Awesome |
| Runtime Docker | PHP 8.2.12 Apache dan MariaDB 10.4.32 |

Library frontend dan library PHP yang dibutuhkan sebagian besar sudah disimpan di `project/vendor/`. Tidak ditemukan manifest Composer untuk dependency backend PHP.

## Struktur repository

```text
SIMAMPAR-BB/
├── Dockerfile                 # Image PHP + Apache
├── docker-compose.yml         # App dan MariaDB
├── docker/
│   └── php.ini                # Konfigurasi runtime PHP untuk Docker
├── .env.example               # Contoh konfigurasi Docker
├── DOCKER.md                  # Petunjuk Docker lebih lengkap
├── README.md                  # Dokumentasi utama repository
└── project/
    ├── index.php              # Entry point dan redirect berdasarkan role
    ├── dashboard_admin.php    # Dashboard administrator
    ├── dashboard_user.php     # Dashboard pengguna
    ├── login/                 # Login, logout, dan handler registrasi
    ├── setting/               # Koneksi MySQLi dan helper PDO
    ├── data_master/           # Modul data master, aset, dan pengajuan
    ├── cetak_laporan/         # Halaman laporan siap cetak
    ├── data_master/cetak_kir/ # Laporan KIR
    ├── template/              # Sidebar, header, dan footer
    ├── img/                   # Asset UI dan gambar unggahan
    ├── dokumen/               # Dokumen aset
    ├── vendor/                # Library frontend/PHP yang disertakan
    └── magang-semester7.sql   # Dump database awal
```

Beberapa file lain seperti `dashboard1.php`, `template/sidebar2.php`, `DUMP/`, dan file HTML hasil ekspor juga ada di repository. File tersebut tampak sebagai artefak/implementasi lama atau referensi; entry point dan navigasi utama yang didokumentasikan di sini adalah `index.php`, `dashboard_admin.php`, `dashboard_user.php`, dan `template/sidebar.php`. Jangan menghapus artefak tersebut tanpa memeriksa dependensi dan riwayat penggunaannya terlebih dahulu.

## Model data

Dump `project/magang-semester7.sql` mendefinisikan 13 tabel utama.

| Tabel | Fungsi |
|---|---|
| `user` | Akun, profil ringkas, lokasi, dan level akses pengguna. |
| `divisi` | Master divisi organisasi. |
| `jabatan` | Data pejabat/jabatan dan relasinya ke divisi. |
| `lokasi` | Master lokasi. |
| `inventaris` | Kode, nama, dan kategori inventaris sebagai referensi jenis aset. |
| `barang` | Barang/aset bergerak, register, kondisi, nilai perolehan, lokasi, status, dan gambar. |
| `tanah` | Data aset tanah, sertifikat, luas, nilai, kepemilikan, dan dokumen. |
| `bangunan` | Data aset bangunan, tahun perolehan, luas, nilai, kondisi, dan kepemilikan. |
| `perbaikan_aset` | Catatan perbaikan aset, biaya, periode, dan keterangan. |
| `riwayat_bangunan` | Riwayat pekerjaan/renovasi bangunan dan biayanya. |
| `pengajuan` | Pengajuan yang dibuat pengguna dan status prosesnya. |
| `notifikasi` | Pesan notifikasi yang ditujukan kepada pengguna. |
| `aktivitas` | Catatan aktivitas pengguna di aplikasi. |

Relasi penting dalam schema antara lain:

- `inventaris` menjadi referensi bagi `barang`, `tanah`, `bangunan`, `perbaikan_aset`, dan `riwayat_bangunan`.
- `lokasi` direferensikan oleh `user` dan `barang`.
- `divisi` direferensikan oleh `jabatan`.
- `user` direferensikan oleh `aktivitas`, `pengajuan`, dan `notifikasi`.

Dump database juga berisi data awal. Periksa dan sanitasi data tersebut sebelum dibagikan atau digunakan di lingkungan selain lokal.

## Menjalankan dengan Docker

### Persyaratan

- Docker Engine atau Docker Desktop.
- Docker Compose plugin (perintah `docker compose`).
- Port host yang tersedia, default `8080`.

### Langkah menjalankan

Dari root repository:

```bash
cp .env.example .env
```

Pada Windows PowerShell, perintah salin yang setara:

```powershell
Copy-Item .env.example .env
```

Edit file `.env` dan ganti password lokal. Kemudian jalankan:

```bash
docker compose config
docker compose up -d --build
docker compose ps
```

Buka aplikasi pada:

- Aplikasi: [http://localhost:8080](http://localhost:8080)
- Database: hanya dapat diakses dari jaringan internal Docker Compose, tidak dipublikasikan ke port host.

### Versi runtime dan ekstensi PHP

- PHP: `8.2.12`
- MariaDB: `10.4.32`
- Ekstensi PHP yang dipasang oleh Dockerfile: `mysqli`, `pdo_mysql`, dan `gd`.
- Apache modules: `headers` dan `rewrite`.

### Environment variable

| Variable | Default lokal | Keterangan |
|---|---|---|
| `APP_PORT` | `8080` | Port HTTP di host. |
| `DB_HOST` | `db` pada Compose | Host database dari container aplikasi. |
| `DB_PORT` | `3306` | Port MariaDB internal. |
| `DB_NAME` | `magang-semester7` | Nama database aplikasi. |
| `DB_USER` | `simampar` | User database aplikasi. |
| `DB_PASSWORD` | Nilai di `.env.example` | Password user database aplikasi; ganti sebelum menjalankan. |
| `MARIADB_ROOT_PASSWORD` | Nilai di `.env.example` | Password root MariaDB; ganti sebelum menjalankan. |

`.env` tidak boleh di-commit. File tersebut sudah masuk ke `.gitignore`.

### Inisialisasi database

Compose memasang `project/magang-semester7.sql` ke direktori inisialisasi image MariaDB. Dump akan diimpor saat volume database pertama kali dibuat dan direktori data masih kosong.

Perlu diingat:

- Restart container tidak mengimpor dump kembali.
- Mengubah file SQL setelah database sudah terinisialisasi tidak otomatis mengubah database yang sedang berjalan.
- `docker compose down` menghentikan dan menghapus container, tetapi mempertahankan named volume.
- `docker compose down -v` menghapus named volume database, gambar, dan dokumen. Gunakan hanya jika memang ingin reset total; semua data pada volume tersebut akan hilang.

### Penyimpanan persisten

Compose menyediakan named volume berikut:

| Volume | Isi |
|---|---|
| `db_data` | Data MariaDB. |
| `app_images` | Direktori `project/img/`, termasuk gambar UI dan gambar yang diunggah. |
| `app_documents` | Direktori `project/dokumen/`, termasuk dokumen aset yang diunggah. |

### Perintah operasional

```bash
# Status container
docker compose ps

# Log aplikasi dan database
docker compose logs -f app db

# Masuk ke database
docker compose exec db mariadb -u simampar -p magang-semester7

# Restart layanan
docker compose restart

# Stop container tanpa menghapus data
docker compose down

# Build ulang image aplikasi setelah source berubah
docker compose up -d --build
```

Untuk opsi konfigurasi dan troubleshooting Docker lainnya, lihat [DOCKER.md](DOCKER.md).

## Menjalankan secara lokal tanpa Docker

Panduan ini dapat digunakan untuk XAMPP atau Apache + MariaDB/MySQL lokal.

1. Jalankan Apache dan MariaDB/MySQL.
2. Buat database dengan nama `magang-semester7`.
3. Impor `project/magang-semester7.sql` melalui phpMyAdmin atau client MariaDB.
4. Pastikan PHP mengaktifkan ekstensi `mysqli` dan `pdo_mysql`. Ekstensi `gd` juga disarankan.
5. Tempatkan repository pada document root Apache, lalu buka folder `project/`.

Contoh URL jika repository diletakkan di `htdocs/SIMAMPAR-BB`:

```text
http://localhost/SIMAMPAR-BB/project/
```

Secara default, file koneksi menggunakan:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `magang-semester7`
- User: `root`
- Password: kosong

Nilai tersebut cocok dengan konfigurasi XAMPP lokal yang masih menggunakan user root tanpa password. Jika instalasi database kamu memakai kredensial lain, set environment variable `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD` pada lingkungan Apache/PHP, atau sesuaikan fallback konfigurasi di `project/setting/koneksi.php` dan `project/setting/db.php`.

> File `.env` hanya dibaca otomatis oleh Docker Compose. Instalasi Apache/XAMPP biasa tidak memuat `.env` secara otomatis.

## Konfigurasi database

Kedua file koneksi aplikasi membaca variable berikut:

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`

`project/setting/koneksi.php` menyediakan koneksi MySQLi yang dipakai mayoritas halaman. `project/setting/db.php` menyediakan helper class PDO; beberapa halaman/form lama meng-include file tersebut, tetapi mayoritas query yang ditinjau tetap menggunakan MySQLi.

Untuk aplikasi baru atau pengembangan lanjutan, gunakan satu jalur konfigurasi dan satu pola akses database secara konsisten. Jangan menaruh kredensial database ke source control.

## Laporan dan pencetakan

Menu laporan pada aplikasi menyediakan halaman untuk:

- Buku induk inventaris.
- Barang inventaris dan barang berdasarkan status aktif/nonaktif.
- Data barang berdasarkan kelompok nilai yang digunakan aplikasi.
- Aset berjalan dan aset tetap.
- Data tanah dan bangunan.
- Riwayat bangunan.
- Pengajuan pengguna.
- Perbaikan aset.
- Laporan KIR.

Halaman laporan utama yang diperiksa menggunakan HTML/CSS dan fungsi print browser (`window.print()`). Gunakan dialog cetak browser untuk memilih printer atau menyimpan hasil sebagai PDF. Library FPDF juga ada di direktori vendor, tetapi keberadaannya tidak berarti seluruh laporan menggunakan FPDF.

## Pengembangan frontend

File `project/package.json` berasal dari workflow asset SB Admin 2 dan menyediakan script:

```bash
cd project
npm install
npm start
```

Script `npm start` menjalankan Gulp watch untuk workflow asset frontend; script tersebut **bukan** server backend PHP. Untuk penggunaan normal, CSS, JavaScript, dan vendor frontend sudah tersedia di repository sehingga proses npm tidak diperlukan untuk sekadar menjalankan aplikasi.

## Catatan audit dan keamanan

Catatan berikut berasal dari peninjauan source dan schema saat dokumentasi ini disusun. Ini adalah temuan awal, bukan audit penetrasi atau jaminan bahwa seluruh file telah diperiksa secara menyeluruh.

1. **Otorisasi belum konsisten.** Beberapa halaman memeriksa role secara eksplisit, sementara halaman lain hanya memeriksa session login. Terdapat pula kondisi pemeriksaan session dengan operator logika yang kurang tepat. Menyembunyikan menu di sidebar tidak cukup sebagai kontrol akses.
2. **Query SQL belum konsisten memakai prepared statement.** Login/registrasi menggunakan prepared statement, tetapi sebagian operasi CRUD masih menyisipkan nilai input langsung ke string SQL.
3. **Validasi upload perlu diperkuat.** Beberapa handler memindahkan file dari request tanpa validasi MIME/ekstensi, ukuran, dan nama file yang konsisten. Direktori upload berada di dalam document root web.
4. **Output perlu escaping konsisten.** Data database yang dirender ke HTML perlu menggunakan escaping sesuai konteks untuk mengurangi risiko stored/reflected XSS.
5. **Perlindungan CSRF perlu ditambahkan** pada operasi yang mengubah data, termasuk persetujuan pengajuan dan operasi CRUD.
6. **Session security perlu diperkuat.** Terapkan regenerasi session ID setelah autentikasi dan konfigurasi cookie session yang sesuai.
7. **Secret konfigurasi eksternal perlu dipindahkan.** Fitur proxy cuaca memiliki konfigurasi API key di source; pindahkan secret tersebut ke environment variable dan lakukan rotasi key jika pernah digunakan di lingkungan publik.
8. **Data seed harus diperlakukan sebagai data sensitif.** Dump memuat akun dan data aplikasi yang telah diisi. Ganti kredensial, tinjau isi data, dan sanitasi sebelum digunakan di luar development.

### Dukungan versi runtime

Versi di Docker sengaja mengikuti baseline yang diminta/tercatat pada dump lama untuk kompatibilitas, bukan rekomendasi versi produksi terbaru.

- MariaDB 10.4 telah berakhir masa pemeliharaannya sejak Juni 2024. Versi 10.4.32 lebih lama daripada rilis terakhir seri 10.4 (10.4.34). Lihat [catatan siklus hidup MariaDB 10.4](https://mariadb.com/docs/release-notes/community-server/old-releases/10.4/what-is-mariadb-104).
- PHP 8.2.12 adalah patch lama pada cabang PHP 8.2. Cabang PHP 8.2 dijadwalkan mengakhiri dukungan keamanan pada 31 Desember 2026. Rilis PHP 8.2.35 pada Oktober 2026 memperbaiki dua kerentanan kritis; lihat [daftar versi PHP yang didukung](https://www.php.net/supported-versions.php) dan [pengumuman PHP 8.2.35](https://www.php.net/news/2026-10-21-1/php-8-2-35-released).

Gunakan stack yang dipatok tersebut hanya untuk compatibility testing/development terisolasi. Sebelum deployment publik, rencanakan peningkatan PHP dan MariaDB, audit keamanan, backup, HTTPS, serta pengelolaan secret yang benar.

## Status pengujian

- Struktur fitur dan jalur utama ditinjau dari file navigasi, halaman dashboard, handler login/pengajuan, halaman master, halaman aset, dan laporan.
- Schema SQL ditinjau: 13 tabel utama dan relasi foreign key.
- Docker Compose dan Dockerfile didokumentasikan, tetapi build image serta pengujian end-to-end harus dijalankan pada mesin yang memiliki Docker.
- Tidak ditemukan automated PHP test suite atau konfigurasi PHPUnit pada source yang ditinjau.

Kontribusi yang menyentuh query, akses role, upload, atau status workflow sebaiknya disertai pengujian manual untuk role admin dan user.

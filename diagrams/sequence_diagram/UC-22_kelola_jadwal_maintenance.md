## Sequence Diagram — Kelola Jadwal Maintenance

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Jadwal Maintenance
    participant Form as Halaman Tambah Jadwal
    participant Sistem as Pengelola Jadwal
    participant Data as Data Jadwal dan Barang

    Admin->>Daftar: Membuka menu Jadwal Maintenance
    Daftar->>Sistem: Meminta daftar seluruh jadwal
    Sistem->>Data: Mengambil jadwal beserta informasi barang
    Data-->>Sistem: Mengembalikan daftar jadwal
    Sistem-->>Daftar: Mengirim data jadwal
    Daftar-->>Admin: Menampilkan jadwal, interval, penanggung jawab, dan status

    alt Admin menambah jadwal
        Admin->>Form: Memilih Tambah Jadwal
        Form->>Sistem: Meminta daftar barang yang masih dapat dijadwalkan
        Sistem->>Data: Mengambil barang yang belum dihapus dan belum dimusnahkan
        Data-->>Sistem: Mengembalikan daftar barang yang memenuhi syarat
        Sistem-->>Form: Mengirim pilihan barang
        Form-->>Admin: Menampilkan formulir jadwal

        Admin->>Form: Memilih barang dan mengisi kegiatan, interval, tanggal, serta penanggung jawab
        Admin->>Form: Menyimpan jadwal
        Form->>Sistem: Mengirim data jadwal
        Sistem->>Data: Memeriksa keberadaan dan kelayakan barang
        Data-->>Sistem: Mengembalikan status barang

        alt Data wajib lengkap dan barang masih dapat dijadwalkan
            Sistem->>Data: Menyimpan jadwal dengan status Aktif
            Data-->>Sistem: Mengonfirmasi jadwal tersimpan
            Sistem-->>Form: Mengirim konfirmasi jadwal berhasil dibuat
            Form-->>Admin: Menampilkan konfirmasi dan kembali ke daftar jadwal
        else Data tidak lengkap atau barang tidak memenuhi syarat
            Sistem-->>Form: Mengirim informasi bahwa jadwal belum dapat disimpan
            Form-->>Admin: Menampilkan formulir beserta informasi kesalahan
        end
    else Admin mengaktifkan atau menonaktifkan jadwal
        Admin->>Daftar: Memilih jadwal dan tindakan Aktifkan atau Nonaktifkan
        Daftar->>Sistem: Mengirim identitas jadwal dan status baru
        Sistem->>Data: Memperbarui status jadwal
        Data-->>Sistem: Mengonfirmasi perubahan status
        Sistem-->>Daftar: Mengirim konfirmasi perubahan
        Daftar-->>Admin: Menampilkan daftar dengan status terbaru
    end
```
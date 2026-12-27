## Sequence Diagram — Lihat KPI Maintenance dan Aset

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Halaman as Halaman KPI Maintenance dan Aset
    participant Sistem as Penghitung KPI
    participant Inspeksi as Data Inspeksi
    participant Jadwal as Data Jadwal dan Barang
    participant Perbaikan as Data Perbaikan Aset
    participant Aset as Data Aset Aktif

    Admin->>Halaman: Membuka menu KPI Maintenance dan Aset
    Halaman->>Sistem: Meminta KPI untuk periode bawaan bulan berjalan
    Note over Halaman,Sistem: Admin dapat mengganti tanggal awal dan tanggal akhir periode melalui filter.
    Sistem->>Inspeksi: Mengambil inspeksi dengan tanggal jadwal dalam periode
    Inspeksi-->>Sistem: Mengembalikan jumlah inspeksi dan jumlah yang dilaksanakan tepat waktu atau lebih awal
    Sistem->>Jadwal: Mengambil jadwal aktif yang jatuh tempo dalam periode dan belum dilaksanakan
    Jadwal-->>Sistem: Mengembalikan jumlah jadwal jatuh tempo yang belum dilaksanakan
    Sistem->>Sistem: Menghitung kepatuhan jadwal dari inspeksi tepat waktu dibagi seluruh inspeksi dan jadwal jatuh tempo belum dilaksanakan

    Sistem->>Perbaikan: Mengambil perbaikan yang selesai dalam periode
    Perbaikan-->>Sistem: Mengembalikan jumlah perbaikan dan rata-rata selisih hari mulai sampai selesai
    Sistem->>Sistem: Menyiapkan nilai rata-rata lama perbaikan

    Sistem->>Aset: Mengambil seluruh barang aktif yang belum dihapus tanpa filter periode
    Aset-->>Sistem: Mengembalikan jumlah barang aktif dan jumlah dengan kondisi Baik
    Sistem->>Sistem: Menghitung persentase aset baik dari barang berkondisi Baik dibanding seluruh barang aktif

    alt Salah satu indikator tidak memiliki data pembagi
        Sistem-->>Halaman: Mengirim nilai indikator yang tersedia dan keterangan tidak ada data
    else Seluruh indikator memiliki data
        Sistem-->>Halaman: Mengirim nilai ketiga indikator
    end
    Halaman-->>Admin: Menampilkan kepatuhan jadwal, rata-rata lama perbaikan, dan persentase aset baik

    opt Admin mengubah rentang periode
        Admin->>Halaman: Mengisi tanggal Dari dan Sampai lalu menerapkan filter
        Halaman->>Sistem: Meminta ulang KPI dengan rentang periode baru
        Sistem->>Inspeksi: Mengambil ulang data inspeksi untuk periode baru
        Inspeksi-->>Sistem: Mengembalikan data inspeksi
        Sistem->>Jadwal: Mengambil ulang jadwal jatuh tempo yang belum dilaksanakan
        Jadwal-->>Sistem: Mengembalikan data jadwal
        Sistem->>Perbaikan: Mengambil ulang perbaikan yang selesai pada periode baru
        Perbaikan-->>Sistem: Mengembalikan data perbaikan
        Note over Sistem,Aset: Data persentase aset baik tetap dihitung berdasarkan kondisi saat ini, tanpa filter periode.
        Sistem-->>Halaman: Mengirim hasil KPI untuk rentang baru
        Halaman-->>Admin: Memperbarui tampilan ketiga indikator
    end
```
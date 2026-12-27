## Sequence Diagram — Kelola Checklist Maintenance

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Halaman as Halaman Master Checklist
    participant Sistem as Pengelola Checklist
    participant Data as Data Inventaris dan Checklist

    Admin->>Halaman: Membuka Master Checklist
    Halaman->>Sistem: Meminta daftar jenis inventaris dan seluruh item checklist
    Sistem->>Data: Mengambil inventaris dan item checklist
    Data-->>Sistem: Mengembalikan daftar inventaris dan checklist
    Sistem-->>Halaman: Mengirim data untuk ditampilkan
    Halaman-->>Admin: Menampilkan item checklist beserta statusnya

    alt Admin menambah item checklist
        Admin->>Halaman: Memilih jenis inventaris dan mengisi uraian pemeriksaan
        Admin->>Halaman: Menekan Tambah
        Halaman->>Sistem: Mengirim jenis inventaris dan uraian item
        alt Jenis inventaris dan uraian tersedia
            Sistem->>Data: Menyimpan item checklist dengan status Aktif
            Data-->>Sistem: Mengonfirmasi item tersimpan
            Sistem-->>Halaman: Mengarahkan kembali ke daftar checklist
            Halaman->>Sistem: Meminta daftar checklist terbaru
            Sistem->>Data: Mengambil ulang seluruh item checklist
            Data-->>Sistem: Mengembalikan daftar terbaru
            Sistem-->>Halaman: Mengirim daftar terbaru
            Halaman-->>Admin: Menampilkan item baru dengan status Aktif
        else Data belum lengkap
            Sistem-->>Halaman: Mengembalikan halaman checklist tanpa menambah item
            Halaman-->>Admin: Menampilkan kembali daftar checklist
        end
    else Admin mengubah status item
        Admin->>Halaman: Memilih item dan Aktifkan atau Nonaktifkan
        Halaman->>Sistem: Mengirim identitas item dan status baru
        Sistem->>Data: Memperbarui status aktif item checklist
        Data-->>Sistem: Mengonfirmasi perubahan status
        Sistem-->>Halaman: Mengarahkan kembali ke daftar checklist
        Halaman->>Sistem: Meminta daftar checklist terbaru
        Sistem->>Data: Mengambil ulang seluruh item checklist
        Data-->>Sistem: Mengembalikan daftar terbaru
        Sistem-->>Halaman: Mengirim daftar terbaru
        Halaman-->>Admin: Menampilkan status item yang telah diperbarui
    end
```
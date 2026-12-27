## Sequence Diagram — Kelola Pengajuan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant DaftarPengajuan as Daftar Pengajuan
    participant Sistem as Proses Pengajuan
    participant DataPengajuan as Data Pengajuan
    participant Notifikasi as Data Notifikasi

    Admin->>DaftarPengajuan: Membuka daftar pengajuan
    DaftarPengajuan->>Sistem: Meminta daftar pengajuan
    Sistem->>DataPengajuan: Mengambil pengajuan beserta status dan pemohonnya
    DataPengajuan-->>Sistem: Mengembalikan daftar pengajuan
    Sistem-->>DaftarPengajuan: Mengirim daftar pengajuan
    DaftarPengajuan-->>Admin: Menampilkan pengajuan beserta status dan pemohonnya

    Admin->>DaftarPengajuan: Memilih pengajuan dan tindakan
    alt Setujui atau tolak
        alt Status pengajuan masih Menunggu
            Admin->>DaftarPengajuan: Memilih Setujui atau Tolak
            alt Disetujui
                DaftarPengajuan->>Sistem: Mengubah status menjadi Disetujui
                Sistem->>DataPengajuan: Memperbarui status pengajuan
                DataPengajuan-->>Sistem: Konfirmasi pembaruan status
                Sistem->>Notifikasi: Memberi tahu User tentang perubahan status
                Notifikasi-->>Sistem: Konfirmasi notifikasi terkirim
            else Ditolak
                DaftarPengajuan->>Sistem: Mengubah status menjadi Ditolak
                Sistem->>DataPengajuan: Memperbarui status pengajuan
                DataPengajuan-->>Sistem: Konfirmasi pembaruan status
                Sistem->>Notifikasi: Memberi tahu User tentang perubahan status
                Notifikasi-->>Sistem: Konfirmasi notifikasi terkirim
            end
            Sistem-->>DaftarPengajuan: Menampilkan status terbaru
            DaftarPengajuan-->>Admin: Menampilkan status terbaru
        else Status pengajuan sudah diproses
            Sistem-->>DaftarPengajuan: Menampilkan bahwa pengajuan sudah diproses
            DaftarPengajuan-->>Admin: Menampilkan bahwa pengajuan sudah diproses
        end
    else Hapus
        Admin->>DaftarPengajuan: Memilih pengajuan yang akan dihapus
        DaftarPengajuan->>Sistem: Menghapus pengajuan
        Sistem->>DataPengajuan: Menghapus data pengajuan
        DataPengajuan-->>Sistem: Konfirmasi penghapusan
        Sistem->>Notifikasi: Memberi tahu User bahwa pengajuannya dihapus
        Notifikasi-->>Sistem: Konfirmasi notifikasi terkirim
        Sistem->>DataPengajuan: Memperbarui daftar pengajuan
        DataPengajuan-->>Sistem: Mengirim daftar terbaru
        Sistem-->>DaftarPengajuan: Mengirim daftar pengajuan terbaru
        DaftarPengajuan-->>Admin: Menampilkan daftar pengajuan terbaru
    end
```
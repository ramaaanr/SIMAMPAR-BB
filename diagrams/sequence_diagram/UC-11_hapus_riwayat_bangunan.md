## Sequence Diagram — Hapus Riwayat Bangunan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Riwayat Bangunan
    participant Sistem as Proses Hapus Riwayat
    participant Riwayat as Data Riwayat Bangunan
    participant Inventaris as Data Inventaris

    Admin->>Daftar: Memilih Hapus pada riwayat
    Daftar-->>Admin: Meminta konfirmasi penghapusan
    Admin->>Daftar: Mengonfirmasi penghapusan
    Daftar->>Sistem: Mengirim permintaan hapus riwayat
    Sistem->>Riwayat: Mengambil data riwayat sebelum dihapus
    Riwayat-->>Sistem: Mengembalikan tanggal, keterangan, biaya, nama inventaris, dan nama foto

    opt Catatan ditemukan untuk pencatatan aktivitas
        Sistem->>Inventaris: Mengambil nama inventaris terkait
        Inventaris-->>Sistem: Mengembalikan nama inventaris
    end
    Sistem->>Riwayat: Menghapus catatan berdasarkan identitas terpilih
    Riwayat-->>Sistem: Mengembalikan hasil permintaan penghapusan
    Note over Sistem,Riwayat: File foto fisik tidak dihapus oleh proses hapus riwayat saat ini.
    Sistem-->>Daftar: Mengarahkan kembali ke daftar dan menetapkan pesan berhasil
    Daftar-->>Admin: Menampilkan daftar riwayat
```
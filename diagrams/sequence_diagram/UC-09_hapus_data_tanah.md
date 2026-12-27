## Sequence Diagram — Hapus Data Tanah

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Data Tanah
    participant Sistem as Proses Hapus Tanah
    participant Tanah as Data Tanah
    participant Berkas as Penyimpanan Dokumen Tanah

    Admin->>Daftar: Memilih Hapus pada data tanah
    Daftar-->>Admin: Meminta konfirmasi penghapusan
    Admin->>Daftar: Mengonfirmasi penghapusan
    Daftar->>Sistem: Mengirim permintaan hapus data tanah
    Sistem->>Tanah: Mengambil data tanah dan nama dokumen terkait
    Tanah-->>Sistem: Mengembalikan data tanah

    alt Data tanah ditemukan
        opt Dokumen terdaftar dan berkas tersedia
            Sistem->>Berkas: Menghapus dokumen tanah
            Berkas-->>Sistem: Mengonfirmasi penghapusan berkas
        end
        Sistem->>Tanah: Menghapus catatan tanah
        alt Catatan berhasil dihapus
            Tanah-->>Sistem: Mengonfirmasi penghapusan
            Sistem-->>Daftar: Mengirim konfirmasi berhasil
            Daftar-->>Admin: Menampilkan daftar tanah terbaru
        else Penghapusan catatan gagal
            Tanah-->>Sistem: Mengembalikan kegagalan penghapusan
            Sistem-->>Daftar: Mengirim pemberitahuan gagal
            Daftar-->>Admin: Menampilkan pemberitahuan kegagalan
        end
    else Data tanah tidak ditemukan
        Sistem-->>Daftar: Mengirim informasi data tidak ditemukan
        Daftar-->>Admin: Menampilkan daftar tanah
    end
```
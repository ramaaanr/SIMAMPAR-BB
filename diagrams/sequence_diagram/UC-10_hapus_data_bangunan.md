## Sequence Diagram — Hapus Data Bangunan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Data Bangunan
    participant Sistem as Proses Hapus Bangunan
    participant Bangunan as Data Bangunan
    participant Inventaris as Data Inventaris

    Admin->>Daftar: Memilih Hapus pada bangunan
    Daftar-->>Admin: Meminta konfirmasi penghapusan
    Admin->>Daftar: Mengonfirmasi penghapusan
    Daftar->>Sistem: Mengirim permintaan hapus bangunan
    Sistem->>Bangunan: Mengambil data bangunan terpilih
    Bangunan-->>Sistem: Mengembalikan data bangunan

    opt Data bangunan ditemukan untuk pencatatan aktivitas
        Sistem->>Inventaris: Mengambil nama inventaris terkait
        Inventaris-->>Sistem: Mengembalikan nama inventaris
    end
    Sistem->>Bangunan: Menghapus catatan bangunan berdasarkan identitas terpilih
    Bangunan-->>Sistem: Mengembalikan hasil permintaan penghapusan
    Sistem-->>Daftar: Mengarahkan kembali ke daftar dan menetapkan pesan berhasil
    Daftar-->>Admin: Menampilkan daftar bangunan
```
## Sequence Diagram — Ubah Data Bangunan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Data Bangunan
    participant Form as Form Edit Bangunan
    participant Sistem as Proses Perubahan Bangunan
    participant Bangunan as Data Bangunan
    participant Inventaris as Data Inventaris

    Admin->>Daftar: Memilih Edit pada bangunan
    Daftar->>Form: Membuka form berdasarkan data terpilih
    Form->>Sistem: Meminta data bangunan
    Sistem->>Bangunan: Mengambil data bangunan
    Bangunan-->>Sistem: Mengembalikan data bangunan
    Sistem->>Inventaris: Meminta inventaris kategori Bangunan
    Inventaris-->>Sistem: Mengembalikan pilihan inventaris
    Sistem-->>Form: Mengirim data saat ini dan pilihan inventaris
    Form-->>Admin: Menampilkan form edit

    Admin->>Form: Memperbarui informasi bangunan
    Admin->>Form: Menyimpan perubahan
    Form->>Sistem: Mengirim data bangunan terbaru
    Sistem->>Bangunan: Memperbarui catatan bangunan
    alt Perubahan berhasil
        Bangunan-->>Sistem: Mengonfirmasi perubahan tersimpan
        Sistem-->>Form: Mengirim konfirmasi berhasil
        Form-->>Admin: Menampilkan daftar bangunan terbaru
    else Perubahan gagal
        Bangunan-->>Sistem: Mengembalikan kegagalan perubahan
        Sistem-->>Form: Mengirim pemberitahuan gagal
        Form-->>Admin: Menampilkan pemberitahuan kegagalan
    end
```
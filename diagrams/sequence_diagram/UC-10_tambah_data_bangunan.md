## Sequence Diagram — Tambah Data Bangunan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Data Bangunan
    participant Form as Form Tambah Bangunan
    participant Sistem as Proses Data Bangunan
    participant Inventaris as Data Inventaris
    participant Bangunan as Data Bangunan

    Admin->>Daftar: Memilih Tambah Data
    Daftar->>Form: Membuka form bangunan baru
    Form->>Inventaris: Meminta inventaris kategori Bangunan
    Inventaris-->>Form: Mengirim daftar inventaris bangunan
    Form-->>Admin: Menampilkan form tambah bangunan

    Admin->>Form: Memilih inventaris dan mengisi alamat, tahun, cara perolehan, luas, nilai aset, kondisi, kepemilikan, dan keterangan
    Admin->>Form: Menyimpan data bangunan
    Form->>Sistem: Mengirim data bangunan
    Sistem->>Bangunan: Menyimpan data bangunan
    alt Data berhasil disimpan
        Bangunan-->>Sistem: Mengonfirmasi data tersimpan
        Sistem-->>Form: Mengirim konfirmasi berhasil
        Form-->>Admin: Menampilkan daftar bangunan terbaru
    else Data gagal disimpan
        Bangunan-->>Sistem: Mengembalikan kegagalan penyimpanan
        Sistem-->>Form: Mengirim pemberitahuan gagal
        Form-->>Admin: Menampilkan pemberitahuan kegagalan
    end
```
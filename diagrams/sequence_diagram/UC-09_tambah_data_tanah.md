## Sequence Diagram — Tambah Data Tanah

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Data Tanah
    participant Form as Form Tambah Tanah
    participant Sistem as Proses Data Tanah
    participant Inventaris as Data Inventaris
    participant Tanah as Data Tanah

    Admin->>Daftar: Memilih Tambah Data
    Daftar->>Form: Membuka form tanah baru
    Form->>Inventaris: Meminta inventaris kategori Tanah
    Inventaris-->>Form: Mengirim daftar inventaris tanah
    Form-->>Admin: Menampilkan form tambah tanah

    Admin->>Form: Memilih inventaris dan mengisi alamat, tahun, cara perolehan, sertifikat, luas, nilai aset, kepemilikan, dan keterangan
    opt Admin memilih dokumen tanah
        Admin->>Form: Melampirkan file dokumen
    end
    Admin->>Form: Menyimpan data tanah
    Form->>Sistem: Mengirim data tanah dan nama file dokumen
    Sistem->>Tanah: Menyimpan data tanah beserta nama file dokumen
    alt Data tanah berhasil disimpan
        Tanah-->>Sistem: Mengonfirmasi data tersimpan
        Sistem-->>Form: Mengirim konfirmasi berhasil
        Form-->>Admin: Menampilkan data tanah terbaru
    else Data tanah gagal disimpan
        Tanah-->>Sistem: Mengembalikan kegagalan penyimpanan
        Sistem-->>Form: Mengirim pemberitahuan gagal
        Form-->>Admin: Menampilkan pemberitahuan kegagalan
    end
```
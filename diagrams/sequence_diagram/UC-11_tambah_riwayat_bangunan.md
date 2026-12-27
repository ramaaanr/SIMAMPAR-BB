## Sequence Diagram — Tambah Riwayat Bangunan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Riwayat Bangunan
    participant Form as Form Tambah Riwayat
    participant Sistem as Proses Riwayat Bangunan
    participant Inventaris as Data Inventaris
    participant Berkas as Penyimpanan Foto
    participant Riwayat as Data Riwayat Bangunan

    Admin->>Daftar: Memilih Tambah Data
    Daftar->>Form: Membuka form riwayat bangunan
    Form->>Inventaris: Meminta inventaris kategori Bangunan
    Inventaris-->>Form: Mengembalikan daftar inventaris bangunan
    Form-->>Admin: Menampilkan form riwayat

    Admin->>Form: Memilih inventaris dan mengisi tanggal, keterangan, serta biaya
    opt Admin memilih foto dokumentasi
        Admin->>Form: Melampirkan foto
    end
    Admin->>Form: Menyimpan riwayat
    Form->>Sistem: Mengirim data riwayat dan foto
    opt Foto dilampirkan
        Sistem->>Berkas: Memindahkan foto ke folder gambar
        Berkas-->>Sistem: Mengembalikan nama foto
    end
    Sistem->>Riwayat: Menyimpan catatan riwayat beserta nama foto
    alt Data berhasil disimpan
        Riwayat-->>Sistem: Mengonfirmasi catatan tersimpan
        Sistem-->>Form: Mengirim konfirmasi berhasil
        Form-->>Admin: Menampilkan riwayat terbaru
    else Data gagal disimpan
        Riwayat-->>Sistem: Mengembalikan kegagalan penyimpanan
        Sistem-->>Form: Mengirim pemberitahuan gagal
        Form-->>Admin: Menampilkan pemberitahuan kegagalan
    end
```
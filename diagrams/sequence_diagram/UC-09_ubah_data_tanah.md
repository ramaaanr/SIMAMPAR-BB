## Sequence Diagram — Ubah Data Tanah

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Data Tanah
    participant Form as Form Edit Tanah
    participant Sistem as Proses Perubahan Tanah
    participant Tanah as Data Tanah
    participant Inventaris as Data Inventaris
    participant Berkas as Penyimpanan Dokumen Tanah

    Admin->>Daftar: Memilih Edit pada data tanah
    Daftar->>Form: Membuka form berdasarkan data terpilih
    Form->>Sistem: Meminta data tanah
    Sistem->>Tanah: Mengambil data tanah
    Tanah-->>Sistem: Mengembalikan data tanah dan nama dokumen lama
    Sistem->>Inventaris: Meminta daftar inventaris kategori Tanah
    Inventaris-->>Sistem: Mengembalikan pilihan inventaris
    Sistem-->>Form: Mengirim data saat ini dan pilihan inventaris
    Form-->>Admin: Menampilkan form edit

    Admin->>Form: Mengubah data tanah
    alt Admin memilih Hapus Dokumen
        Form->>Sistem: Mengirim pilihan menghapus dokumen lama
        Sistem->>Berkas: Menghapus dokumen lama jika tersedia
        Berkas-->>Sistem: Mengonfirmasi penghapusan dokumen
    else Admin memilih dokumen baru
        Admin->>Form: Melampirkan dokumen pengganti
        Form->>Sistem: Mengirim dokumen baru
        Sistem->>Berkas: Menyimpan dokumen baru
        Berkas-->>Sistem: Mengembalikan nama dokumen baru
    else Dokumen tidak diubah
        Sistem->>Sistem: Mempertahankan nama dokumen lama
    end

    Admin->>Form: Menyimpan perubahan tanah
    Form->>Sistem: Mengirim rincian tanah terbaru
    Sistem->>Tanah: Memperbarui data tanah dan referensi dokumen
    alt Perubahan berhasil
        Tanah-->>Sistem: Mengonfirmasi perubahan tersimpan
        Sistem-->>Form: Mengirim konfirmasi berhasil
        Form-->>Admin: Menampilkan data tanah terbaru
    else Perubahan gagal
        Tanah-->>Sistem: Mengembalikan kegagalan perubahan
        Sistem-->>Form: Mengirim pemberitahuan gagal
        Form-->>Admin: Menampilkan pemberitahuan kegagalan
    end
```
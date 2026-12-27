## Sequence Diagram — Ubah Riwayat Bangunan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Riwayat Bangunan
    participant Form as Form Edit Riwayat
    participant Sistem as Proses Perubahan Riwayat
    participant Riwayat as Data Riwayat Bangunan
    participant Inventaris as Data Inventaris
    participant Berkas as Penyimpanan Foto

    Admin->>Daftar: Memilih Edit pada riwayat
    Daftar->>Form: Membuka form berdasarkan catatan terpilih
    Form->>Sistem: Meminta data riwayat
    Sistem->>Riwayat: Mengambil catatan dan nama foto saat ini
    Riwayat-->>Sistem: Mengembalikan data riwayat
    Sistem->>Inventaris: Meminta inventaris kategori Bangunan
    Inventaris-->>Sistem: Mengembalikan pilihan inventaris
    Sistem-->>Form: Mengirim data saat ini dan pilihan inventaris
    Form-->>Admin: Menampilkan form edit

    Admin->>Form: Memperbarui inventaris, tanggal, keterangan, atau biaya
    alt Admin memilih Hapus Gambar
        Form->>Sistem: Mengirim pilihan menghapus gambar lama
        Sistem->>Berkas: Menghapus gambar lama jika tersedia
        Berkas-->>Sistem: Mengonfirmasi penghapusan gambar
    else Admin melampirkan gambar baru
        Admin->>Form: Memilih gambar pengganti
        Form->>Sistem: Mengirim gambar baru
        Sistem->>Berkas: Menyimpan gambar baru
        Berkas-->>Sistem: Mengembalikan nama gambar baru
    else Gambar tidak diubah
        Sistem->>Sistem: Mempertahankan nama gambar lama
    end

    Admin->>Form: Menyimpan perubahan riwayat
    Form->>Sistem: Mengirim data riwayat terbaru
    Sistem->>Riwayat: Memperbarui catatan dan nama gambar
    alt Perubahan berhasil
        Riwayat-->>Sistem: Mengonfirmasi perubahan tersimpan
        Sistem-->>Form: Mengirim konfirmasi berhasil
        Form-->>Admin: Menampilkan riwayat terbaru
    else Perubahan gagal
        Riwayat-->>Sistem: Mengembalikan kegagalan perubahan
        Sistem-->>Form: Mengirim pemberitahuan gagal
        Form-->>Admin: Menampilkan pemberitahuan kegagalan
    end
```
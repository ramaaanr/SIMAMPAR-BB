## Sequence Diagram — Ubah Data Barang

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Data Barang
    participant Form as Form Edit Barang
    participant Sistem as Proses Perubahan Barang
    participant Barang as Data Barang
    participant Referensi as Data Inventaris dan Lokasi
    participant Berkas as Penyimpanan Foto Barang

    Admin->>Daftar: Memilih Edit pada barang
    Daftar->>Form: Membuka form berdasarkan barang terpilih
    Form->>Sistem: Meminta data barang
    Sistem->>Barang: Mengambil barang yang belum dihapus
    Barang-->>Sistem: Mengembalikan data barang dan status

    alt Barang tidak ditemukan atau sudah dihapus
        Sistem-->>Form: Mengirim informasi barang tidak tersedia
        Form-->>Admin: Menampilkan pemberitahuan dan kembali ke daftar
    else Barang ditemukan
        alt Status barang Dimusnahkan
            Sistem-->>Form: Mengirim informasi barang terkunci
            Form-->>Admin: Menampilkan pemberitahuan barang tidak dapat diedit
        else Barang masih dapat diubah
            Sistem->>Referensi: Mengambil pilihan inventaris dan lokasi
            Referensi-->>Sistem: Mengembalikan pilihan referensi
            Sistem-->>Form: Mengirim data barang dan pilihan referensi
            Form-->>Admin: Menampilkan form edit

            Admin->>Form: Memperbarui informasi barang
            opt Admin menghapus foto lama
                Admin->>Form: Memilih Hapus Foto
                Form->>Sistem: Mengirim permintaan penghapusan foto lama
                Sistem->>Berkas: Menghapus foto lama
                Berkas-->>Sistem: Mengonfirmasi penghapusan foto
            end
            opt Admin memilih foto pengganti
                Admin->>Form: Memilih foto baru
                Form->>Sistem: Mengirim foto baru
                Sistem->>Berkas: Menyimpan foto baru
                Berkas-->>Sistem: Mengembalikan nama foto baru
            end
            Admin->>Form: Menyimpan perubahan barang
            Form->>Sistem: Mengirim rincian barang terbaru
            Sistem->>Barang: Memperbarui data barang
            alt Perubahan berhasil
                Barang-->>Sistem: Mengonfirmasi data terbaru tersimpan
                Sistem-->>Form: Mengirim konfirmasi berhasil
                Form-->>Admin: Menampilkan data barang terbaru
            else Perubahan gagal
                Barang-->>Sistem: Mengembalikan kegagalan perubahan
                Sistem-->>Form: Mengirim pemberitahuan gagal
                Form-->>Admin: Menampilkan pemberitahuan kegagalan
            end
        end
    end
```
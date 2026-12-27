## Sequence Diagram — Tambah Data Barang

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Data Barang
    participant Form as Form Tambah Barang
    participant Sistem as Proses Data Barang
    participant Inventaris as Data Inventaris dan Lokasi
    participant Berkas as Penyimpanan Foto Barang
    participant Barang as Data Barang

    Admin->>Daftar: Memilih Tambah Data
    Daftar->>Form: Membuka form barang baru
    Form->>Inventaris: Meminta daftar inventaris kategori Barang dan lokasi
    Inventaris-->>Form: Mengirim pilihan inventaris dan lokasi
    Form-->>Admin: Menampilkan form barang

    Admin->>Form: Memilih inventaris
    Form->>Sistem: Meminta nomor register berikutnya
    Sistem->>Barang: Memeriksa nomor register terakhir untuk inventaris
    Barang-->>Sistem: Mengembalikan nomor register terakhir
    Sistem-->>Form: Mengirim nomor register berikutnya
    Form-->>Admin: Menampilkan nomor register

    Admin->>Form: Mengisi merk, perolehan, tanggal, satuan, kondisi, harga, lokasi, umur ekonomis, status, keterangan, dan foto
    Admin->>Form: Menyimpan data barang
    Form->>Sistem: Mengirim data barang dan foto
    opt Foto dipilih
        Sistem->>Berkas: Memindahkan foto ke penyimpanan gambar
        Berkas-->>Sistem: Mengembalikan nama foto
    end
    Sistem->>Barang: Menghitung nomor register terbaru berdasarkan inventaris
    Barang-->>Sistem: Mengembalikan nomor register
    Sistem->>Barang: Menyimpan unit barang beserta nomor register
    alt Data barang berhasil disimpan
        Barang-->>Sistem: Mengonfirmasi barang tersimpan
        Sistem-->>Form: Mengirim konfirmasi berhasil
        Form-->>Admin: Menampilkan data barang terbaru
    else Data barang gagal disimpan
        Barang-->>Sistem: Mengembalikan kegagalan penyimpanan
        Sistem-->>Form: Mengirim pemberitahuan gagal
        Form-->>Admin: Menampilkan pemberitahuan kegagalan
    end
```
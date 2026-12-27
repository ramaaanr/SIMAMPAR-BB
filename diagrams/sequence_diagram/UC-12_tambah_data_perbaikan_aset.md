## Sequence Diagram — Tambah Data Perbaikan Aset

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Perbaikan Aset
    participant Form as Form Tambah Perbaikan
    participant Sistem as Proses Perbaikan Aset
    participant Barang as Data Unit Barang
    participant Inventaris as Data Inventaris dan Perbaikan

    Admin->>Daftar: Membuka daftar perbaikan aset
    Daftar-->>Admin: Menampilkan riwayat perbaikan dan pilihan Tambah Data
    Admin->>Form: Membuka form tambah perbaikan
    Form->>Inventaris: Meminta pilihan jenis inventaris yang dapat diperbaiki
    Inventaris-->>Form: Mengirim daftar jenis inventaris
    Form->>Barang: Meminta daftar unit barang yang masih tercatat
    Barang-->>Form: Mengirim unit barang yang belum dihapus atau dimusnahkan
    Form-->>Admin: Menampilkan pilihan unit dan form perbaikan

    Admin->>Form: Memilih unit dan mengisi jenis, biaya, tanggal mulai, tanggal selesai, serta keterangan
    Admin->>Form: Menyimpan data perbaikan
    Form->>Sistem: Mengirim identitas unit dan rincian perbaikan
    Sistem->>Barang: Memeriksa unit barang yang dipilih
    Barang-->>Sistem: Mengembalikan data inventaris, nomor unit, dan status barang

    alt Unit tidak ditemukan, sudah dihapus, atau sudah dimusnahkan
        Sistem-->>Form: Mengirim informasi unit tidak dapat digunakan
        Form-->>Admin: Menampilkan pesan bahwa unit tidak valid
    else Unit masih dapat diperbaiki
        Sistem->>Inventaris: Menghitung urutan nomor perbaikan untuk jenis inventaris tersebut
        Inventaris-->>Sistem: Mengembalikan jumlah perbaikan sebelumnya
        Sistem->>Inventaris: Menyimpan perbaikan beserta hubungan ke unit barang
        Inventaris-->>Sistem: Mengonfirmasi data perbaikan tersimpan
        Sistem-->>Form: Mengirim konfirmasi berhasil
        Form-->>Admin: Menampilkan keberhasilan dan kembali ke daftar perbaikan
    end
```
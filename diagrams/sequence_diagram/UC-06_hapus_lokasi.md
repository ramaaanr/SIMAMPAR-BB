## Sequence Diagram — Hapus Lokasi

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanLokasi as Halaman Lokasi
    participant ProsesHapus as Proses Hapus Lokasi
    participant DataLokasi as Data Lokasi
    participant DataAkun as Data Pengguna
    participant DataBarang as Data Barang
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanLokasi: Memilih lokasi untuk dihapus
    HalamanLokasi->>ProsesHapus: Mengirim ID lokasi
    ProsesHapus->>DataLokasi: Mengambil nama lokasi
    DataLokasi-->>ProsesHapus: Nama lokasi
    ProsesHapus->>DataAkun: Memeriksa jumlah pengguna yang memakai lokasi
    DataAkun-->>ProsesHapus: Jumlah pengguna
    alt Masih digunakan oleh pengguna
        ProsesHapus-->>Admin: Menolak penghapusan dan menampilkan alasan
    else Tidak digunakan oleh pengguna
        ProsesHapus->>DataLokasi: Mencoba menghapus lokasi
        DataLokasi-->>ProsesHapus: Hasil operasi penghapusan
        ProsesHapus->>Aktivitas: Mencatat penghapusan lokasi
        Aktivitas-->>ProsesHapus: Catatan tersimpan
        ProsesHapus-->>Admin: Mengarahkan kembali dengan pesan sukses
    end
    Note over ProsesHapus,DataBarang: Pengecekan pada handler hanya menghitung pengguna. Foreign key Barang juga memakai lokasi, tetapi kegagalan akibat referensi Barang tidak ditangani oleh handler.
```
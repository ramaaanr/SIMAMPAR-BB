## Sequence Diagram — Hapus Akun

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanAkun as Halaman Akun
    participant ProsesHapus as Proses Hapus Akun
    participant DataAkun as Data Akun
    participant DataLokasi as Data Lokasi
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanAkun: Memilih akun untuk dihapus
    HalamanAkun->>ProsesHapus: Meminta penghapusan akun
    ProsesHapus->>DataAkun: Mengambil data akun sebelum dihapus
    DataAkun-->>ProsesHapus: Data akun atau hasil kosong
    opt Akun ditemukan
        ProsesHapus->>DataLokasi: Mengambil nama lokasi akun
        DataLokasi-->>ProsesHapus: Nama lokasi
    end
    ProsesHapus->>DataAkun: Menghapus akun terpilih
    DataAkun-->>ProsesHapus: Hasil operasi penghapusan
    opt Data akun sebelumnya ditemukan
        ProsesHapus->>Aktivitas: Mencatat penghapusan akun
        Aktivitas-->>ProsesHapus: Catatan tersimpan
    end
    Note over ProsesHapus,DataAkun: Handler tidak memeriksa hasil query hapus sebelum menampilkan pesan sukses.
    ProsesHapus-->>Admin: Mengatur pesan sukses dan kembali ke daftar akun
```
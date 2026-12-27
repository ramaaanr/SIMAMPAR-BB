## Sequence Diagram — Ubah Lokasi

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanLokasi as Halaman Lokasi
    participant ProsesUbah as Proses Ubah Lokasi
    participant DataLokasi as Data Lokasi
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanLokasi: Memilih lokasi yang akan diubah
    HalamanLokasi->>DataLokasi: Meminta data lokasi
    DataLokasi-->>HalamanLokasi: Mengirim nama lokasi saat ini
    HalamanLokasi-->>Admin: Menampilkan formulir perubahan nama
    Admin->>HalamanLokasi: Mengubah nama lokasi dan menyimpan
    HalamanLokasi->>ProsesUbah: Mengirim ID dan nama baru
    ProsesUbah->>DataLokasi: Memperbarui nama lokasi
    DataLokasi-->>ProsesUbah: Operasi pembaruan dijalankan
    ProsesUbah->>Aktivitas: Mencatat nama lokasi lama dan baru
    Aktivitas-->>ProsesUbah: Catatan tersimpan
    Note over ProsesUbah,DataLokasi: Kode tidak memeriksa hasil query UPDATE sebelum menampilkan pemberitahuan perubahan.
    ProsesUbah-->>Admin: Menampilkan pemberitahuan perubahan
```
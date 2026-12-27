## Sequence Diagram — Tambah Lokasi

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanLokasi as Halaman Lokasi
    participant ProsesTambah as Proses Tambah Lokasi
    participant DataLokasi as Data Lokasi
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanLokasi: Membuka formulir tambah lokasi
    HalamanLokasi-->>Admin: Menampilkan formulir nama lokasi
    Admin->>HalamanLokasi: Mengisi nama lokasi dan menyimpan
    HalamanLokasi->>ProsesTambah: Mengirim nama lokasi
    ProsesTambah->>DataLokasi: Menyimpan lokasi baru
    DataLokasi-->>ProsesTambah: Hasil penyimpanan
    alt Penyimpanan berhasil
        ProsesTambah->>Aktivitas: Mencatat penambahan lokasi
        Aktivitas-->>ProsesTambah: Catatan tersimpan
        ProsesTambah-->>Admin: Menampilkan pemberitahuan berhasil
    else Penyimpanan gagal
        ProsesTambah-->>Admin: Menampilkan pemberitahuan gagal
    end
```
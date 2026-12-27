## Sequence Diagram — Tambah Kode Inventaris

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanKode as Halaman Kode Inventaris
    participant ProsesTambah as Proses Tambah Kode
    participant DataInventaris as Data Inventaris
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanKode: Membuka formulir tambah kode inventaris
    HalamanKode-->>Admin: Menampilkan formulir kode, nama, dan kategori
    Admin->>HalamanKode: Mengisi kode, nama, kategori dan menyimpan
    HalamanKode->>ProsesTambah: Mengirim data inventaris
    ProsesTambah->>ProsesTambah: Mengubah kategori menjadi label untuk catatan
    ProsesTambah->>DataInventaris: Menyimpan kode inventaris
    DataInventaris-->>ProsesTambah: Hasil penyimpanan
    alt Penyimpanan berhasil
        ProsesTambah->>Aktivitas: Mencatat penambahan kode inventaris
        Aktivitas-->>ProsesTambah: Catatan tersimpan
        ProsesTambah-->>Admin: Menampilkan pemberitahuan berhasil
    else Penyimpanan gagal
        ProsesTambah-->>Admin: Menampilkan pemberitahuan gagal
    end
```
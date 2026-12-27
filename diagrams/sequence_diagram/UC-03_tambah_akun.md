## Sequence Diagram — Tambah Akun

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanAkun as Halaman Akun
    participant ProsesTambah as Proses Tambah Akun
    participant DataLokasi as Data Lokasi
    participant DataAkun as Data Akun
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanAkun: Membuka formulir tambah akun
    HalamanAkun->>DataLokasi: Meminta daftar lokasi
    DataLokasi-->>HalamanAkun: Mengirim daftar lokasi
    HalamanAkun-->>Admin: Menampilkan formulir akun
    Admin->>HalamanAkun: Mengisi profil, username, password, lokasi, level, dan peran approval
    Admin->>HalamanAkun: Menyimpan akun
    HalamanAkun->>ProsesTambah: Mengirim data akun
    ProsesTambah->>ProsesTambah: Mengenkripsi password dan membatasi peran approval pada L1/L2 atau kosong
    ProsesTambah->>DataLokasi: Mengambil nama lokasi untuk catatan aktivitas
    DataLokasi-->>ProsesTambah: Mengirim nama lokasi
    ProsesTambah->>DataAkun: Menyimpan akun baru
    DataAkun-->>ProsesTambah: Hasil penyimpanan
    alt Akun berhasil disimpan
        ProsesTambah->>Aktivitas: Mencatat penambahan akun
        Aktivitas-->>ProsesTambah: Catatan tersimpan
        ProsesTambah-->>Admin: Menampilkan pemberitahuan berhasil dan daftar akun
    else Penyimpanan gagal
        ProsesTambah-->>Admin: Menampilkan pemberitahuan gagal
    end
```
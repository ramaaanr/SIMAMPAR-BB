## Sequence Diagram — Tambah Divisi

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanDivisi as Halaman Divisi
    participant ProsesTambah as Proses Tambah Divisi
    participant DataDivisi as Data Divisi
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanDivisi: Membuka formulir tambah divisi
    HalamanDivisi-->>Admin: Menampilkan formulir nama divisi
    Admin->>HalamanDivisi: Mengisi nama divisi dan menyimpan
    HalamanDivisi->>ProsesTambah: Mengirim nama divisi
    ProsesTambah->>DataDivisi: Menyimpan divisi baru
    DataDivisi-->>ProsesTambah: Hasil penyimpanan
    alt Penyimpanan berhasil
        ProsesTambah->>Aktivitas: Mencatat penambahan divisi
        Aktivitas-->>ProsesTambah: Catatan tersimpan
        ProsesTambah-->>Admin: Menampilkan pemberitahuan berhasil
    else Penyimpanan gagal
        ProsesTambah-->>Admin: Menampilkan pemberitahuan gagal
    end
```
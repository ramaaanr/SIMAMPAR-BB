## Sequence Diagram — Tambah Pejabat

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanPejabat as Halaman Pejabat
    participant ProsesTambah as Proses Tambah Pejabat
    participant DataDivisi as Data Divisi
    participant DataPejabat as Data Pejabat
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanPejabat: Membuka formulir tambah pejabat
    HalamanPejabat->>DataDivisi: Meminta daftar divisi
    DataDivisi-->>HalamanPejabat: Mengirim daftar divisi
    HalamanPejabat-->>Admin: Menampilkan formulir pejabat
    Admin->>HalamanPejabat: Mengisi nama, NIK, jabatan, divisi, dan status
    Admin->>HalamanPejabat: Menyimpan data pejabat
    HalamanPejabat->>ProsesTambah: Mengirim data pejabat
    ProsesTambah->>DataDivisi: Mengambil nama divisi terpilih
    DataDivisi-->>ProsesTambah: Nama divisi
    ProsesTambah->>DataPejabat: Menyimpan data pejabat
    DataPejabat-->>ProsesTambah: Hasil penyimpanan
    alt Penyimpanan berhasil
        ProsesTambah->>Aktivitas: Mencatat penambahan pejabat
        Aktivitas-->>ProsesTambah: Catatan tersimpan
        ProsesTambah-->>Admin: Menampilkan pemberitahuan berhasil
    else Penyimpanan gagal
        ProsesTambah-->>Admin: Menampilkan pemberitahuan gagal
    end
```
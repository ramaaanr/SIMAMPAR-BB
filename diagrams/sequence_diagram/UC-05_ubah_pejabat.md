## Sequence Diagram — Ubah Pejabat

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanPejabat as Halaman Pejabat
    participant ProsesUbah as Proses Ubah Pejabat
    participant DataPejabat as Data Pejabat
    participant DataDivisi as Data Divisi
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanPejabat: Memilih pejabat yang akan diubah
    HalamanPejabat->>DataPejabat: Meminta data pejabat
    DataPejabat-->>HalamanPejabat: Mengirim data saat ini
    HalamanPejabat->>DataDivisi: Meminta daftar divisi
    DataDivisi-->>HalamanPejabat: Mengirim daftar divisi
    HalamanPejabat-->>Admin: Menampilkan formulir perubahan
    Admin->>HalamanPejabat: Mengubah nama, NIK, jabatan, divisi, atau status
    Admin->>HalamanPejabat: Menyimpan perubahan
    HalamanPejabat->>ProsesUbah: Mengirim data terbaru
    ProsesUbah->>DataDivisi: Mengambil nama divisi pilihan
    DataDivisi-->>ProsesUbah: Nama divisi
    ProsesUbah->>DataPejabat: Memperbarui data pejabat
    DataPejabat-->>ProsesUbah: Hasil pembaruan
    alt Pembaruan berhasil
        ProsesUbah->>Aktivitas: Mencatat perubahan pejabat
        Aktivitas-->>ProsesUbah: Catatan tersimpan
        ProsesUbah-->>Admin: Menampilkan pemberitahuan berhasil
    else Pembaruan gagal
        ProsesUbah-->>Admin: Menampilkan pemberitahuan gagal
    end
```
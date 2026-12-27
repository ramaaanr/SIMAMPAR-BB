## Sequence Diagram — Ubah Divisi

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanDivisi as Halaman Divisi
    participant ProsesUbah as Proses Ubah Divisi
    participant DataDivisi as Data Divisi
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanDivisi: Memilih divisi yang akan diubah
    HalamanDivisi->>DataDivisi: Meminta data divisi
    DataDivisi-->>HalamanDivisi: Mengirim data divisi saat ini
    HalamanDivisi-->>Admin: Menampilkan formulir perubahan nama
    Admin->>HalamanDivisi: Mengubah nama divisi dan menyimpan
    HalamanDivisi->>ProsesUbah: Mengirim ID dan nama baru
    ProsesUbah->>DataDivisi: Memperbarui nama divisi
    DataDivisi-->>ProsesUbah: Operasi pembaruan dijalankan
    ProsesUbah->>Aktivitas: Mencatat nama lama dan nama baru
    Aktivitas-->>ProsesUbah: Catatan tersimpan
    Note over ProsesUbah,DataDivisi: Kode tidak memeriksa hasil query UPDATE sebelum mencatat aktivitas dan menampilkan pesan berhasil.
    ProsesUbah-->>Admin: Menampilkan pemberitahuan perubahan
```
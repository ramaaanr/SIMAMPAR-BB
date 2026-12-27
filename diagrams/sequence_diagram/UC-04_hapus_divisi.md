## Sequence Diagram — Hapus Divisi

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanDivisi as Halaman Divisi
    participant ProsesHapus as Proses Hapus Divisi
    participant DataDivisi as Data Divisi
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanDivisi: Memilih divisi untuk dihapus
    HalamanDivisi->>ProsesHapus: Mengirim ID divisi
    ProsesHapus->>DataDivisi: Mengambil nama divisi untuk catatan
    DataDivisi-->>ProsesHapus: Data nama divisi
    ProsesHapus->>DataDivisi: Menghapus divisi
    DataDivisi-->>ProsesHapus: Operasi penghapusan dijalankan
    ProsesHapus->>Aktivitas: Mencatat penghapusan divisi
    Aktivitas-->>ProsesHapus: Catatan tersimpan
    Note over ProsesHapus,DataDivisi: Handler tidak memeriksa hasil query DELETE sebelum menetapkan pesan sukses.
    ProsesHapus-->>Admin: Mengarahkan kembali ke daftar divisi dengan pesan sukses
```
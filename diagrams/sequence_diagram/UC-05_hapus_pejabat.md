## Sequence Diagram — Hapus Pejabat

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanPejabat as Halaman Pejabat
    participant ProsesHapus as Proses Hapus Pejabat
    participant DataPejabat as Data Pejabat
    participant DataDivisi as Data Divisi
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanPejabat: Memilih pejabat untuk dihapus
    HalamanPejabat->>ProsesHapus: Mengirim ID pejabat
    ProsesHapus->>DataPejabat: Mengambil data pejabat dan divisinya
    DataPejabat->>DataDivisi: Meminta nama divisi terkait
    DataDivisi-->>DataPejabat: Mengirim nama divisi
    DataPejabat-->>ProsesHapus: Data pejabat dan nama divisi
    alt Data pejabat ditemukan
        ProsesHapus->>DataPejabat: Menghapus pejabat
        DataPejabat-->>ProsesHapus: Hasil penghapusan
        alt Penghapusan berhasil
            ProsesHapus->>Aktivitas: Mencatat penghapusan pejabat
            Aktivitas-->>ProsesHapus: Catatan tersimpan
            ProsesHapus-->>Admin: Menampilkan pemberitahuan berhasil
        else Penghapusan gagal
            ProsesHapus-->>Admin: Menampilkan pemberitahuan gagal
        end
    else Data pejabat tidak ditemukan
        ProsesHapus-->>Admin: Mengarahkan kembali tanpa menghapus data
    end
```
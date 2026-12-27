## Sequence Diagram — Hapus Kode Inventaris

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanKode as Halaman Kode Inventaris
    participant ProsesHapus as Proses Hapus Kode
    participant DataInventaris as Data Inventaris
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanKode: Memilih kode inventaris untuk dihapus
    HalamanKode->>ProsesHapus: Mengirim ID inventaris
    ProsesHapus->>DataInventaris: Mengambil data kode inventaris
    DataInventaris-->>ProsesHapus: Data inventaris atau hasil kosong
    alt Data tidak ditemukan
        ProsesHapus-->>Admin: Menampilkan pesan data tidak ditemukan
    else Data ditemukan
        ProsesHapus->>DataInventaris: Menghapus kode inventaris
        DataInventaris-->>ProsesHapus: Hasil penghapusan
        alt Penghapusan berhasil
            ProsesHapus->>Aktivitas: Mencatat penghapusan kode inventaris
            Aktivitas-->>ProsesHapus: Catatan tersimpan
            ProsesHapus-->>Admin: Menampilkan pemberitahuan berhasil
        else Penghapusan gagal
            ProsesHapus-->>Admin: Menampilkan pemberitahuan gagal
        end
    end
```
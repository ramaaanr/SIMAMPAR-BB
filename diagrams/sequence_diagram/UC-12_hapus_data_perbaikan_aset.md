## Sequence Diagram — Hapus Data Perbaikan Aset

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Perbaikan Aset
    participant Sistem as Proses Hapus Perbaikan
    participant Data as Data Perbaikan dan Inventaris

    Admin->>Daftar: Memilih Hapus pada catatan perbaikan
    Daftar-->>Admin: Meminta konfirmasi penghapusan
    Admin->>Daftar: Mengonfirmasi penghapusan
    Daftar->>Sistem: Mengirim permintaan hapus catatan
    Sistem->>Data: Mengambil catatan sebelum dihapus
    Data-->>Sistem: Mengembalikan rincian catatan perbaikan

    Sistem->>Data: Menghapus catatan perbaikan
    alt Penghapusan berhasil
        Data-->>Sistem: Mengonfirmasi penghapusan
        Sistem->>Data: Mengambil catatan lain pada jenis inventaris yang sama
        Data-->>Sistem: Mengembalikan catatan yang masih tersisa
        loop Setiap catatan perbaikan yang tersisa
            Sistem->>Data: Menetapkan ulang nomor urut mulai dari 0001
            Data-->>Sistem: Mengonfirmasi nomor urut diperbarui
        end
        Sistem-->>Daftar: Mengarahkan kembali ke daftar dan menetapkan pesan berhasil
        Daftar-->>Admin: Menampilkan daftar perbaikan terbaru
    else Penghapusan gagal
        Data-->>Sistem: Mengembalikan kegagalan penghapusan
        Note over Sistem,Daftar: Kode saat ini tidak menyediakan penanganan khusus untuk hasil gagal.
    end
```
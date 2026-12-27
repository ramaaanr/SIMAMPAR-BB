## Sequence Diagram — Perbarui Waktu Perbaikan Aset

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Perbaikan Aset
    participant Sistem as Proses Perpanjangan Waktu
    participant Data as Data Perbaikan

    Admin->>Daftar: Memilih Perbarui pada catatan perbaikan
    Daftar->>Sistem: Meminta pembaruan periode berdasarkan catatan terpilih
    Sistem->>Data: Mengambil tanggal mulai dan tanggal selesai saat ini
    Data-->>Sistem: Mengembalikan periode perbaikan

    alt Catatan perbaikan tidak ditemukan
        Sistem-->>Daftar: Mengirim informasi data tidak ditemukan
        Daftar-->>Admin: Menampilkan pemberitahuan kegagalan
    else Catatan perbaikan ditemukan
        Sistem->>Sistem: Menghitung durasi dari tanggal mulai sampai tanggal selesai lama
        Sistem->>Sistem: Menetapkan tanggal mulai baru pada tanggal selesai lama
        Sistem->>Sistem: Menghitung tanggal selesai baru dengan menambahkan durasi lama
        Sistem->>Data: Memperbarui tanggal mulai dan tanggal selesai
        alt Pembaruan berhasil
            Data-->>Sistem: Mengonfirmasi periode baru tersimpan
            Sistem-->>Daftar: Mengirim pemberitahuan berhasil
            Daftar-->>Admin: Menampilkan daftar dengan periode terbaru
        else Pembaruan gagal
            Data-->>Sistem: Mengembalikan kegagalan pembaruan
            Sistem-->>Daftar: Mengirim pemberitahuan gagal
            Daftar-->>Admin: Menampilkan pesan kegagalan
        end
    end
```
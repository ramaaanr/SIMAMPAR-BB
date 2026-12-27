## Sequence Diagram — Hapus Data Barang

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Data Barang
    participant Sistem as Proses Hapus Barang
    participant Barang as Data Barang
    participant Jadwal as Data Jadwal Maintenance

    Admin->>Daftar: Memilih Hapus pada barang
    Daftar-->>Admin: Meminta konfirmasi penghapusan
    Admin->>Daftar: Mengonfirmasi penghapusan
    Daftar->>Sistem: Mengirim permintaan hapus barang
    Sistem->>Barang: Mengambil data dan status barang
    Barang-->>Sistem: Mengembalikan informasi barang

    alt Barang tidak ditemukan atau sudah dihapus
        Sistem-->>Daftar: Mengirim informasi barang tidak tersedia
        Daftar-->>Admin: Menampilkan daftar barang
    else Barang ditemukan
        alt Status barang Dimusnahkan
            Sistem-->>Daftar: Mengirim informasi barang terkunci
            Daftar-->>Admin: Menampilkan pemberitahuan tidak dapat dihapus
        else Barang belum dimusnahkan
            Sistem->>Barang: Menandai barang sebagai dihapus tanpa menghilangkan riwayatnya
            alt Penandaan berhasil
                Barang-->>Sistem: Mengonfirmasi penghapusan barang
                Sistem->>Jadwal: Menonaktifkan seluruh jadwal maintenance unit
                Jadwal-->>Sistem: Mengonfirmasi jadwal dinonaktifkan
                Sistem-->>Daftar: Mengirim konfirmasi penghapusan berhasil
                Daftar-->>Admin: Menampilkan daftar barang tanpa unit tersebut
            else Penandaan gagal
                Barang-->>Sistem: Mengembalikan kegagalan penghapusan
                Sistem-->>Daftar: Mengirim pemberitahuan gagal
                Daftar-->>Admin: Menampilkan pemberitahuan kegagalan
            end
        end
    end
```
## Sequence Diagram — Laksanakan Pemusnahan

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Admin Pelaksana
    participant Detail as Halaman Detail Pemusnahan
    participant Sistem as Proses Pelaksanaan
    participant Foto as Penyimpanan Foto
    participant Data as Data Pemusnahan dan Aset
    actor Pengaju as Pengaju

    Admin->>Detail: Membuka detail pengajuan pemusnahan
    Detail->>Sistem: Meminta detail dan status persetujuan
    Sistem->>Data: Mengambil data pengajuan dan status terkini
    Data-->>Sistem: Mengembalikan detail dan status
    Sistem-->>Detail: Mengirim informasi pengajuan

    alt Pengguna bukan Admin atau status belum Disetujui L2
        Detail-->>Admin: Tidak menampilkan form pelaksanaan
    else Admin berwenang dan status Disetujui L2
        Detail-->>Admin: Menampilkan form tanggal, metode, dan foto bukti
        Admin->>Detail: Mengisi tanggal dan metode pelaksanaan
        Admin->>Detail: Melampirkan foto bukti pelaksanaan
        Admin->>Detail: Mengirim data pelaksanaan
        Detail->>Sistem: Meneruskan tanggal, metode, dan foto bukti

        alt Tanggal atau metode belum diisi
            Sistem-->>Detail: Mengirim informasi bahwa tanggal dan metode wajib diisi
            Detail-->>Admin: Meminta kelengkapan data
        else Data tanggal dan metode lengkap
            alt Foto bukti tidak dilampirkan
                Sistem-->>Detail: Mengirim informasi bahwa foto bukti wajib dilampirkan
                Detail-->>Admin: Meminta foto bukti
            else Foto bukti dilampirkan
                Sistem->>Foto: Memeriksa dan menyimpan foto bukti yang sesuai
                alt Foto gagal divalidasi atau disimpan
                    Foto-->>Sistem: Mengembalikan informasi kegagalan
                    Sistem-->>Detail: Mengirim informasi foto tidak dapat diproses
                    Detail-->>Admin: Meminta foto JPG/PNG yang sesuai
                else Foto berhasil disimpan
                    Foto-->>Sistem: Mengembalikan lokasi foto
                    Sistem->>Data: Memeriksa kembali status pengajuan
                    Data-->>Sistem: Mengembalikan status pengajuan
                    alt Status bukan Disetujui L2
                        Sistem-->>Detail: Mengirim informasi bahwa pengajuan belum dapat dilaksanakan
                        Detail-->>Admin: Menampilkan pesan bahwa persetujuan L2 belum terpenuhi
                    else Status masih Disetujui L2
                        Sistem->>Data: Menetapkan nomor Berita Acara
                        Sistem->>Data: Mencatat tanggal, metode, dan status pemusnahan
                        Sistem->>Data: Mengubah status barang menjadi Dimusnahkan
                        Sistem->>Data: Menonaktifkan jadwal maintenance barang
                        Sistem->>Data: Mencatat foto bukti pelaksanaan
                        Data-->>Sistem: Mengonfirmasi seluruh data pelaksanaan tersimpan
                        Sistem-)Pengaju: Memberi tahu pemusnahan telah dilaksanakan beserta nomor BA
                        Sistem-->>Detail: Mengirim konfirmasi pelaksanaan dan nomor BA
                        Detail-->>Admin: Menampilkan pelaksanaan berhasil
                    end
                end
            end
        end
    end
```
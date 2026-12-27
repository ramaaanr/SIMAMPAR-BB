## Sequence Diagram — Persetujuan Level 1

```mermaid
sequenceDiagram
    autonumber
    actor L1 as Penyetuju L1
    participant Daftar as Daftar Pengajuan
    participant Detail as Halaman Detail Pemusnahan
    participant Sistem as Proses Persetujuan
    participant Data as Data Pemusnahan
    actor Pengaju as Pengaju
    actor L2 as Penyetuju L2

    Note over Pengaju,L2: Pengaju, L1, dan L2 harus merupakan orang yang berbeda.

    L1->>Daftar: Membuka daftar pengajuan yang menunggu persetujuan saya
    Daftar->>Sistem: Meminta pengajuan berstatus Diajukan
    Sistem->>Data: Mengambil pengajuan yang bukan milik L1
    Data-->>Sistem: Daftar pengajuan yang dapat ditinjau
    Sistem-->>Daftar: Mengirim daftar pengajuan
    Daftar-->>L1: Menampilkan daftar pengajuan

    L1->>Detail: Membuka salah satu pengajuan
    Detail->>Sistem: Meminta informasi barang, pengajuan, foto, dan riwayat persetujuan
    Sistem->>Data: Mengambil detail pengajuan dan lampiran
    Data-->>Sistem: Mengembalikan detail dan foto
    Sistem-->>Detail: Mengirim detail pengajuan
    Detail-->>L1: Menampilkan informasi untuk ditinjau

    alt L1 menyetujui
        L1->>Detail: Memilih Setujui
        Detail->>Sistem: Mengirim keputusan persetujuan L1
        Sistem->>Data: Mencatat persetujuan L1 dan mengubah status menjadi Disetujui L1
        Data-->>Sistem: Mengonfirmasi persetujuan tersimpan
        Sistem-)Pengaju: Memberi tahu bahwa pengajuan disetujui L1 dan menunggu L2
        Sistem->>Data: Mengambil penyetuju L2 selain Pengaju dan L1
        Data-->>Sistem: Daftar penyetuju L2 yang memenuhi syarat
        loop
            Sistem-)L2: Memberi tahu bahwa pengajuan menunggu persetujuan L2
        end
        Sistem-->>Detail: Mengirim konfirmasi persetujuan berhasil
        Detail-->>L1: Menampilkan status Disetujui L1
        Sistem-->>Detail: Menyampaikan bahwa penyetuju L2 yang berbeda belum tersedia
        Detail-->>L1: Menampilkan peringatan pengajuan tetap menunggu L2
    else L1 menolak
        L1->>Detail: Mengisi alasan dan memilih Tolak
        alt Alasan penolakan kosong
            Detail-->>L1: Meminta alasan penolakan
        else
            Detail->>Sistem: Mengirim keputusan Tolak beserta alasan
            Sistem->>Data: Mencatat penolakan L1 dan mengubah status menjadi Ditolak
            Data-->>Sistem: Mengonfirmasi penolakan tersimpan
            Sistem-)Pengaju: Memberi tahu penolakan beserta alasannya
            Sistem-->>Detail: Mengirim konfirmasi penolakan
            Detail-->>L1: Menampilkan status Ditolak
        end
    end
```
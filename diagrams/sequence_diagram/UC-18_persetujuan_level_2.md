## Sequence Diagram — Persetujuan Level 2

```mermaid
sequenceDiagram
    autonumber
    actor L2 as Penyetuju L2
    participant Daftar as Daftar Pengajuan
    participant Detail as Halaman Detail Pemusnahan
    participant Sistem as Proses Persetujuan
    participant Data as Data Pemusnahan
    actor Pengaju as Pengaju

    Note over Pengaju,L2: L2 harus berbeda dari Pengaju dan penyetuju L1.

    L2->>Daftar: Membuka daftar pengajuan yang menunggu persetujuan saya
    Daftar->>Sistem: Meminta pengajuan berstatus Disetujui L1
    Sistem->>Data: Mengambil pengajuan yang bukan milik L2 dan tidak disetujui L1 oleh L2
    Data-->>Sistem: Daftar pengajuan yang dapat ditinjau L2
    Sistem-->>Daftar: Mengirim daftar pengajuan
    Daftar-->>L2: Menampilkan daftar pengajuan

    L2->>Detail: Membuka pengajuan
    Detail->>Sistem: Meminta detail pengajuan dan riwayat persetujuan
    Sistem->>Data: Mengambil barang, Pengaju, foto, dan identitas penyetuju L1
    Data-->>Sistem: Mengembalikan detail dan riwayat
    Sistem-->>Detail: Mengirim detail pengajuan
    Detail-->>L2: Menampilkan detail untuk persetujuan akhir

    alt L2 menyetujui
        L2->>Detail: Mengisi nomor keputusan dan memilih Setujui
        alt Nomor keputusan belum diisi
            Detail-->>L2: Meminta nomor keputusan
        else Nomor keputusan tersedia
            Detail->>Sistem: Mengirim keputusan Setujui dan nomor keputusan
            Sistem->>Data: Memastikan status Disetujui L1 serta L2 berbeda dari Pengaju dan L1
            Data-->>Sistem: Hasil pemeriksaan persetujuan
            alt Persyaratan persetujuan terpenuhi
                Sistem->>Data: Mencatat persetujuan L2, nomor keputusan, dan status Disetujui L2
                Data-->>Sistem: Mengonfirmasi persetujuan akhir tersimpan
                Sistem-)Pengaju: Memberi tahu persetujuan L2 dan nomor keputusan
                Sistem-->>Detail: Mengirim konfirmasi persetujuan akhir
                Detail-->>L2: Menampilkan status Disetujui L2
            else Status atau penyetuju tidak sesuai
                Sistem-->>Detail: Mengirim informasi bahwa persetujuan tidak dapat diproses
                Detail-->>L2: Menampilkan alasan kegagalan
            end
        end
    else L2 menolak
        L2->>Detail: Mengisi alasan penolakan dan memilih Tolak
        alt Alasan penolakan kosong
            Detail-->>L2: Meminta alasan penolakan
        else Alasan penolakan tersedia
            Detail->>Sistem: Mengirim keputusan Tolak beserta alasan
            Sistem->>Data: Memastikan status Disetujui L1 dan L2 berbeda dari Pengaju serta L1
            Data-->>Sistem: Hasil pemeriksaan persetujuan
            alt Persyaratan penolakan terpenuhi
                Sistem->>Data: Mencatat penolakan L2 dan mengubah status menjadi Ditolak
                Data-->>Sistem: Mengonfirmasi penolakan tersimpan
                Sistem-)Pengaju: Memberi tahu penolakan beserta alasannya
                Sistem-->>Detail: Mengirim konfirmasi penolakan
                Detail-->>L2: Menampilkan status Ditolak
            else Status atau penyetuju tidak sesuai
                Sistem-->>Detail: Mengirim informasi bahwa penolakan tidak dapat diproses
                Detail-->>L2: Menampilkan alasan kegagalan
            end
        end
    end
```
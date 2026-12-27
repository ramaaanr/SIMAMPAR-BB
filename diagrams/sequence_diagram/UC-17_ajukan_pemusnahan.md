## Sequence Diagram — Ajukan Pemusnahan

```mermaid
sequenceDiagram
    autonumber
    actor Pengaju as Pengaju (Admin/User)
    participant Halaman as Halaman Ajukan Pemusnahan
    participant Sistem as Proses Pengajuan
    participant DB as Data Aset dan Pemusnahan
    actor L1 as Penyetuju L1

    Note over Pengaju,DB: User hanya dapat mengajukan barang di lokasinya sendiri.
    Note over Sistem,DB: Barang harus berkondisi rusak, belum dihapus, belum dimusnahkan, dan tidak memiliki pengajuan aktif.

    Pengaju->>Halaman: Membuka menu pemusnahan
    Halaman->>Sistem: Meminta daftar barang yang dapat diajukan
    Sistem->>DB: Mengambil barang yang memenuhi syarat
    DB-->>Sistem: Daftar barang yang dapat diajukan
    Sistem-->>Halaman: Mengirim daftar barang
    Halaman-->>Pengaju: Menampilkan daftar barang

    Pengaju->>Halaman: Memilih barang dan mengisi alasan serta metode
    Pengaju->>Halaman: Melampirkan foto kondisi barang
    Pengaju->>Halaman: Mengirim pengajuan
    Halaman->>Sistem: Memproses data pengajuan

    Sistem->>DB: Memeriksa kondisi, lokasi, status, dan pengajuan aktif
    DB-->>Sistem: Hasil pemeriksaan barang

    alt Barang tidak memenuhi syarat
        Sistem-->>Halaman: Mengirim informasi barang tidak dapat diajukan
        Halaman-->>Pengaju: Menampilkan alasan penolakan pengajuan
    else Barang memenuhi syarat
        Sistem->>Sistem: Memeriksa kelengkapan dan format foto
        alt Foto tidak tersedia atau tidak sesuai
            Sistem-->>Halaman: Mengirim informasi kesalahan foto
            Halaman-->>Pengaju: Meminta foto yang sesuai
        else Foto valid
            Sistem->>DB: Menyimpan pengajuan dengan status diajukan
            DB-->>Sistem: Mengembalikan ID pengajuan
            Sistem->>DB: Menyimpan foto pengajuan
            DB-->>Sistem: Mengonfirmasi foto tersimpan
            Sistem->>DB: Mengambil penyetuju L1 selain pengaju
            DB-->>Sistem: Mengembalikan daftar penyetuju L1
            loop Setiap penyetuju L1 yang memenuhi syarat
                Sistem-)L1: Mengirim notifikasi pengajuan baru
            end
            Sistem-->>Halaman: Mengirim konfirmasi pengajuan berhasil
            Halaman-->>Pengaju: Menampilkan detail pengajuan
        end
    end
```
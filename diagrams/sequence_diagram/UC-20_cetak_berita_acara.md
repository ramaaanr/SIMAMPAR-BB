## Sequence Diagram — Cetak Berita Acara Pemusnahan

```mermaid
sequenceDiagram
    autonumber
    actor Peminta as Peminta AdminPengajuPenyetuju
    participant Detail as HalamanDetailPemusnahan
    participant Sistem as ProsesCetakBeritaAcara
    participant Data as DataPemusnahanAsetdanPersetujuan
    participant Dokumen as PenyusunDokumenBA

    Note over Peminta,Sistem: Admin dan penyetuju dapat melihat BA yang selesai Pengaju hanya dapat melihat BA miliknya

    Peminta->>Detail: Membuka pengajuan yang telah selesai
    Detail->>Sistem: Meminta Berita Acara untuk pengajuan
    Sistem->>Data: Memeriksa pengajuan dan status pemusnahan
    Data-->>Sistem: Mengembalikan status dan data pengajuan

    alt Pengajuan tidak ditemukan atau belum berstatus Dimusnahkan
        Sistem-->>Detail: Mengirim informasi BA belum tersedia
        Detail-->>Peminta: Menampilkan informasi BA belum dapat diberikan
    else
        Sistem->>Data: Memeriksa peran peminta dan kepemilikan pengajuan
        Data-->>Sistem: Mengembalikan peran peminta dan identitas Pengaju
        alt Peminta tidak memiliki hak akses
            Sistem-->>Detail: Mengirim informasi akses ditolak
            Detail-->>Peminta: Menampilkan informasi tidak berhak mengakses BA
        else
            Sistem->>Data: Mengambil data aset lokasi Pengaju nomor BA nomor keputusan dan pelaksanaan
            Data-->>Sistem: Mengembalikan data untuk dokumen
            Sistem->>Data: Mengambil nama penyetuju L1 dan L2 serta foto dokumentasi
            Data-->>Sistem: Mengembalikan riwayat persetujuan dan daftar foto
            Sistem->>Dokumen: Menyusun Berita Acara beserta identitas nomor dan lampiran foto
            Dokumen-->>Sistem: Mengembalikan dokumen BA dalam format PDF
            Sistem-->>Detail: Menyediakan dokumen PDF
            Detail-->>Peminta: Menampilkan Berita Acara di browser
            Note over Peminta,Dokumen: Peminta dapat mengunduh atau mencetak PDF melalui penampil dokumen
        end
    end
```
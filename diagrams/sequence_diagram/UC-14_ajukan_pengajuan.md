## Sequence Diagram — Ajukan Pengajuan

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant FormPengajuan as Halaman Form Pengajuan
    participant Sistem as Proses Pengajuan
    participant DataPengajuan as Data Pengajuan
    participant Notifikasi as Data Notifikasi

    User->>FormPengajuan: Membuka formulir pengajuan
    FormPengajuan-->>User: Menampilkan formulir pengajuan
    User->>FormPengajuan: Memilih jenis pengajuan dan jenis aset
    User->>FormPengajuan: Mengisi deskripsi pengajuan
    opt Lampiran foto diperlukan
        User->>FormPengajuan: Melampirkan foto
    end
    User->>FormPengajuan: Mengirim pengajuan
    FormPengajuan->>Sistem: Meneruskan data pengajuan
    Sistem->>DataPengajuan: Mencatat pengajuan dengan status Menunggu
    DataPengajuan-->>Sistem: Konfirmasi pencatatan
    Sistem-->>FormPengajuan: Mengirim konfirmasi pengajuan berhasil
    FormPengajuan-->>User: Menampilkan konfirmasi pengajuan berhasil
    Sistem->>DataPengajuan: Menampilkan riwayat pengajuan beserta statusnya
    DataPengajuan-->>Sistem: Mengirim riwayat pengajuan
    Sistem-->>User: Menampilkan riwayat pengajuan dan statusnya
```
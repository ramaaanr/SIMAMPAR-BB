## Sequence Diagram — Ubah Kode Inventaris

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanKode as Halaman Kode Inventaris
    participant ProsesUbah as Proses Ubah Kode
    participant DataInventaris as Data Inventaris
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanKode: Memilih kode inventaris yang akan diubah
    HalamanKode->>DataInventaris: Meminta data kode inventaris
    DataInventaris-->>HalamanKode: Mengirim kode, nama, dan kategori saat ini
    HalamanKode-->>Admin: Menampilkan formulir perubahan
    Admin->>HalamanKode: Mengubah kode, nama, atau kategori
    Admin->>HalamanKode: Menyimpan perubahan
    HalamanKode->>ProsesUbah: Mengirim data terbaru
    ProsesUbah->>ProsesUbah: Menyiapkan label kategori lama dan baru
    ProsesUbah->>DataInventaris: Memperbarui kode inventaris
    DataInventaris-->>ProsesUbah: Hasil pembaruan
    alt Pembaruan berhasil
        ProsesUbah->>Aktivitas: Mencatat perubahan kode, nama, dan kategori
        Aktivitas-->>ProsesUbah: Catatan tersimpan
        ProsesUbah-->>Admin: Menampilkan pemberitahuan berhasil
    else Pembaruan gagal
        ProsesUbah-->>Admin: Menampilkan pemberitahuan gagal
    end
```
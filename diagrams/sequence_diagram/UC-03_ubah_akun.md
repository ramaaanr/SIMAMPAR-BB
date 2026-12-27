## Sequence Diagram — Ubah Akun

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant HalamanAkun as Halaman Akun
    participant ProsesUbah as Proses Ubah Akun
    participant DataAkun as Data Akun
    participant DataLokasi as Data Lokasi
    participant Aktivitas as Catatan Aktivitas

    Admin->>HalamanAkun: Memilih akun yang akan diubah
    HalamanAkun->>DataAkun: Meminta detail akun
    DataAkun-->>HalamanAkun: Mengirim data akun saat ini
    HalamanAkun->>DataLokasi: Meminta pilihan lokasi
    DataLokasi-->>HalamanAkun: Mengirim daftar lokasi
    HalamanAkun-->>Admin: Menampilkan formulir berisi data akun
    Admin->>HalamanAkun: Mengubah profil, lokasi, level, peran approval, atau password
    Admin->>HalamanAkun: Menyimpan perubahan
    HalamanAkun->>ProsesUbah: Mengirim perubahan akun
    alt Password baru tidak diisi
        ProsesUbah->>ProsesUbah: Mempertahankan password lama
    else Password baru diisi
        ProsesUbah->>ProsesUbah: Mengenkripsi password baru
    end
    ProsesUbah->>ProsesUbah: Membatasi peran approval pada L1/L2 atau kosong
    ProsesUbah->>DataLokasi: Mengambil nama lokasi lama dan lokasi baru
    DataLokasi-->>ProsesUbah: Mengirim nama lokasi
    ProsesUbah->>DataAkun: Memperbarui data akun
    DataAkun-->>ProsesUbah: Hasil pembaruan
    alt Pembaruan berhasil
        ProsesUbah->>Aktivitas: Mencatat perubahan akun
        Aktivitas-->>ProsesUbah: Catatan tersimpan
        ProsesUbah-->>Admin: Menampilkan pemberitahuan berhasil
    else Pembaruan gagal
        ProsesUbah-->>Admin: Menampilkan pemberitahuan gagal
    end
```
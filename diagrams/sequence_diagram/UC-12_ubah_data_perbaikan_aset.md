## Sequence Diagram — Ubah Data Perbaikan Aset

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Perbaikan Aset
    participant Form as Form Edit Perbaikan
    participant Sistem as Proses Perubahan Perbaikan
    participant Data as Data Perbaikan dan Inventaris

    Admin->>Daftar: Memilih Edit pada catatan perbaikan
    Daftar->>Form: Membuka form berdasarkan catatan terpilih
    Form->>Sistem: Meminta data perbaikan
    Sistem->>Data: Mengambil catatan perbaikan
    Data-->>Sistem: Mengembalikan data perbaikan
    alt Catatan tidak ditemukan
        Sistem-->>Form: Mengirim informasi data tidak ditemukan
        Form-->>Admin: Menampilkan pemberitahuan dan kembali ke daftar
    else Catatan ditemukan
        Sistem->>Data: Mengambil pilihan inventaris yang tersedia
        Data-->>Sistem: Mengembalikan daftar inventaris
        Sistem-->>Form: Mengirim data lama dan pilihan inventaris
        Form-->>Admin: Menampilkan form dengan nilai saat ini

        Admin->>Form: Mengubah inventaris, jenis perbaikan, biaya, tanggal, atau keterangan
        Admin->>Form: Menyimpan perubahan
        Form->>Sistem: Mengirim data perbaikan yang diperbarui
        alt Jenis inventaris berubah
            Sistem->>Data: Menghitung ulang nomor urut perbaikan untuk inventaris baru
            Data-->>Sistem: Mengembalikan nomor urut berikutnya
        else Jenis inventaris tetap
            Sistem->>Data: Mempertahankan nomor urut perbaikan saat ini
            Data-->>Sistem: Mengembalikan nomor urut lama
        end
        Sistem->>Data: Memperbarui rincian perbaikan
        Note over Sistem,Data: Hubungan ke unit barang tidak diubah oleh form edit saat ini.
        alt Perubahan berhasil
            Data-->>Sistem: Mengonfirmasi perubahan tersimpan
            Sistem-->>Form: Mengirim konfirmasi berhasil
            Form-->>Admin: Menampilkan pemberitahuan dan kembali ke daftar
        else Perubahan gagal
            Data-->>Sistem: Mengembalikan kegagalan penyimpanan
            Sistem-->>Form: Mengirim informasi gagal diperbarui
            Form-->>Admin: Menampilkan pemberitahuan kegagalan
        end
    end
```
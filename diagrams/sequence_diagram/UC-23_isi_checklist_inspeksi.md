## Sequence Diagram — Isi Checklist Inspeksi

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Daftar as Halaman Jadwal Maintenance
    participant Halaman as Halaman Inspeksi
    participant Sistem as Proses Inspeksi
    participant Data as Data Jadwal, Checklist, dan Inspeksi

    Admin->>Daftar: Memilih Inspeksi pada salah satu jadwal
    Daftar->>Halaman: Membuka form inspeksi untuk jadwal terpilih
    Halaman->>Sistem: Meminta detail jadwal dan checklist aktif
    Sistem->>Data: Mengambil jadwal dan informasi barang
    Data-->>Sistem: Mengembalikan detail jadwal dan status barang

    alt Jadwal tidak aktif, barang dihapus, atau barang dimusnahkan
        Sistem-->>Halaman: Mengirim informasi jadwal atau barang tidak dapat diperiksa
        Halaman-->>Admin: Menampilkan pemberitahuan dan kembali ke daftar jadwal
    else Jadwal aktif dan barang dapat diperiksa
        Sistem->>Data: Mengambil item checklist aktif sesuai jenis inventaris
        Data-->>Sistem: Mengembalikan daftar item checklist
        Sistem-->>Halaman: Mengirim detail jadwal dan checklist
        alt Belum ada item checklist aktif
            Halaman-->>Admin: Menampilkan form inspeksi umum tanpa rincian item
            Note over Admin,Data: Hasil inspeksi umum tetap dapat disimpan walaupun belum ada item checklist.
        else Item checklist tersedia
            Halaman-->>Admin: Menampilkan item pemeriksaan, pilihan kondisi, dan catatan per item
        end

        Admin->>Halaman: Mengisi tanggal, hasil keseluruhan, dan catatan inspeksi
        opt Item checklist tersedia
            Admin->>Halaman: Mengisi kondisi dan catatan setiap item
        end
        Admin->>Halaman: Menyimpan hasil inspeksi
        Halaman->>Sistem: Mengirim hasil umum dan rincian pemeriksaan

        alt Tanggal kosong atau hasil keseluruhan tidak valid
            Sistem-->>Halaman: Mengirim informasi bahwa data inspeksi belum lengkap atau tidak valid
            Halaman-->>Admin: Meminta perbaikan data inspeksi
        else Data inspeksi valid
            Sistem->>Data: Mencatat inspeksi dengan tanggal jadwal, tanggal pelaksanaan, petugas, hasil, dan catatan
            Data-->>Sistem: Mengembalikan identitas inspeksi
            opt Rincian item checklist dikirim
                Sistem->>Data: Menyimpan kondisi dan catatan setiap item inspeksi
                Data-->>Sistem: Mengonfirmasi rincian inspeksi tersimpan
            end
            Sistem->>Data: Memajukan tanggal jadwal berdasarkan tanggal pelaksanaan ditambah interval
            Data-->>Sistem: Mengonfirmasi jadwal berikutnya diperbarui
            Sistem-->>Halaman: Mengirim konfirmasi inspeksi berhasil dan tanggal berikutnya
            Halaman-->>Admin: Menampilkan hasil inspeksi dan jadwal berikutnya

            opt Hasil keseluruhan adalah Rusak
                Halaman-->>Admin: Menampilkan pilihan tindak lanjut Perbaikan Aset atau Pemusnahan Aset
                alt Admin memilih perbaikan
                    Admin->>Halaman: Memilih Ajukan Perbaikan Aset
                    Halaman-->>Admin: Membuka halaman pengajuan perbaikan
                else Admin memilih pemusnahan
                    Admin->>Halaman: Memilih Ajukan Pemusnahan Aset
                    Halaman-->>Admin: Membuka halaman pengajuan pemusnahan
                end
            end
        end
    end
```
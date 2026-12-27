## Sequence Diagram — Cetak Laporan Maintenance dan KPI

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant MenuLaporan as Menu Laporan Maintenance
    participant ProsesLaporan as Proses Laporan Maintenance
    participant Validator as Validasi Periode dan Filter
    participant DataJadwal as Data Jadwal Maintenance
    participant DataInspeksi as Data Inspeksi
    participant HitungKPI as Perhitungan KPI
    participant Template as Template Kop dan Tanda Tangan
    participant Dokumen as Laporan Siap Cetak

    Admin->>MenuLaporan: Membuka menu Laporan Maintenance
    MenuLaporan-->>Admin: Menampilkan pilihan Jadwal, Inspeksi, dan KPI
    Admin->>MenuLaporan: Memilih jenis laporan

    alt Laporan Jadwal Maintenance
        Admin->>MenuLaporan: Memilih status Semua, Terlambat, H-7, atau Terjadwal
        MenuLaporan->>ProsesLaporan: Mengirim pilihan status jadwal
        ProsesLaporan->>Validator: Memeriksa status pilihan
        alt Status tidak valid
            Validator-->>Admin: Menampilkan pesan status tidak valid
        else Status valid
            ProsesLaporan->>DataJadwal: Mengambil jadwal aktif sesuai status dan aset yang masih berlaku
            DataJadwal-->>ProsesLaporan: Data jadwal dan ringkasan status
            ProsesLaporan->>Template: Menyiapkan kop dan penandatangan
            Template-->>ProsesLaporan: Template siap
            ProsesLaporan->>Dokumen: Menyusun laporan jadwal
            Dokumen-->>Admin: Menampilkan laporan siap cetak
        end
    else Laporan Realisasi Inspeksi
        Admin->>MenuLaporan: Mengisi tanggal awal dan tanggal akhir
        MenuLaporan->>ProsesLaporan: Mengirim rentang periode
        ProsesLaporan->>Validator: Memvalidasi rentang tanggal
        alt Periode tidak lengkap atau tidak valid
            Validator-->>Admin: Menampilkan pesan perbaikan periode
        else Periode valid
            ProsesLaporan->>DataInspeksi: Mengambil inspeksi dan temuan checklist pada periode
            DataInspeksi-->>ProsesLaporan: Hasil inspeksi, ketepatan waktu, dan temuan
            ProsesLaporan->>Template: Menyiapkan kop dan penandatangan
            Template-->>ProsesLaporan: Template siap
            ProsesLaporan->>Dokumen: Menyusun laporan realisasi inspeksi
            Dokumen-->>Admin: Menampilkan laporan siap cetak
        end
    else Ringkasan KPI
        Admin->>MenuLaporan: Mengisi tanggal awal dan tanggal akhir
        MenuLaporan->>ProsesLaporan: Mengirim rentang periode
        ProsesLaporan->>Validator: Memvalidasi rentang tanggal
        alt Periode tidak lengkap atau tidak valid
            Validator-->>Admin: Menampilkan pesan perbaikan periode
        else Periode valid
            ProsesLaporan->>HitungKPI: Menghitung indikator pada periode dan kondisi aset terkini
            HitungKPI-->>ProsesLaporan: Kepatuhan jadwal, rata-rata lama perbaikan, dan persentase aset baik
            ProsesLaporan->>Template: Menyiapkan kop dan penandatangan
            Template-->>ProsesLaporan: Template siap
            ProsesLaporan->>Dokumen: Menyusun laporan ringkasan KPI
            Dokumen-->>Admin: Menampilkan laporan siap cetak
        end
    end
    opt Laporan berhasil disiapkan
        Admin->>Dokumen: Memilih Cetak
        Dokumen-->>Admin: Menghasilkan cetakan laporan
    end
```
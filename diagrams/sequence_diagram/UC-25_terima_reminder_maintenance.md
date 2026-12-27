## Sequence Diagram — Terima Reminder Maintenance

```mermaid
sequenceDiagram
    autonumber
    actor Pengguna as Pengguna AdminUser
    participant Dashboard as DashboardAdminatauUser
    participant Sistem as ProsesReminderMaintenance
    participant Data as DataJawaldanBarang
    participant Log as CatatanPengirimanReminder
    participant Notifikasi as DataNotifikasi

    Pengguna->>Dashboard: Membuka dashboard
    Dashboard->>Sistem: Memproses reminder untuk akun yang sedang masuk
    Sistem->>Data: Mengambil seluruh jadwal aktif dengan tanggal berikutnya maksimal tujuh hari lagi
    Note over Sistem,Data: Barang yang sudah dihapus atau dimusnahkan tidak disertakan Jadwal lewat jatuh tempo tetap masuk pemeriksaan
    Data-->>Sistem: Mengembalikan jadwal tanggal berikutnya dan identitas barang

    loop
        alt Tanggal jadwal hari ini atau sudah lewat
            Sistem->>Sistem: Menentukan jenis terlambat
            Note over Sistem: Hari jatuh tempo diberi label jatuh tempo hari ini tanggal yang lewat diberi jumlah hari keterlambatan
        else
            alt Jadwal jatuh tempo besok
                Sistem->>Sistem: Menentukan jenis H-1
            else
                alt Jadwal berada pada rentang H-2 sampai H-7
                    Sistem->>Sistem: Menentukan jenis H-7 dan label sesuai sisa hari
                end
            end
        end

        Sistem->>Log: Mencatat jadwal tanggal jadwal jenis reminder dan akun penerima
        alt Catatan reminder baru berhasil dibuat
            Log-->>Sistem: Mengonfirmasi reminder belum pernah dikirim untuk kombinasi tersebut
            Sistem->>Notifikasi: Menyimpan pesan reminder untuk akun penerima
            alt Pesan notifikasi berhasil disimpan
                Notifikasi-->>Sistem: Mengonfirmasi pesan tersimpan
            else
                Notifikasi-->>Sistem: Mengembalikan kegagalan penyimpanan
                Note over Sistem: Kegagalan notifikasi tidak menghentikan proses dashboard
            end
        else
            Log-->>Sistem: Menandai reminder sebagai duplikat
            Note over Sistem,Log: Reminder yang sama tidak dikirim ulang kepada akun tersebut
        end
    end

    Sistem-->>Dashboard: Menyelesaikan pemrosesan reminder
    Dashboard-->>Pengguna: Melanjutkan pemuatan halaman dashboard
    Note over Dashboard,Notifikasi: Proses ini mencatat pesan pada tabel notifikasi Penayangan pesan reminder di panel dashboard belum didukung oleh pembacaan tabel tersebut pada kode dashboard yang diperiksa
```
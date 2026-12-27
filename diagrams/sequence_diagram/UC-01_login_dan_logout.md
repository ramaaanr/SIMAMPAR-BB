## Sequence Diagram — Login dan Logout

```mermaid
sequenceDiagram
    autonumber
    actor Pengguna
    participant FormLogin as Halaman Login
    participant ProsesLogin as Proses Login
    participant DataAkun as Data Akun
    participant Sesi as Sesi Pengguna
    participant ProsesLogout as Proses Logout

    alt Masuk
        Pengguna->>FormLogin: Membuka halaman dan mengisi username serta kata sandi
        FormLogin->>ProsesLogin: Mengirim data login
        ProsesLogin->>ProsesLogin: Memeriksa kelengkapan field
        alt Username atau kata sandi kosong
            ProsesLogin-->>FormLogin: Mengarahkan kembali dengan pesan field kosong
        else Data login lengkap
            ProsesLogin->>DataAkun: Mencari akun berdasarkan username
            DataAkun-->>ProsesLogin: Data akun atau hasil tidak ditemukan
            alt Username tidak ditemukan
                ProsesLogin-->>FormLogin: Mengarahkan kembali dengan pesan username tidak ditemukan
            else Akun ditemukan
                ProsesLogin->>ProsesLogin: Memverifikasi kata sandi dengan hash tersimpan
                alt Kata sandi salah
                    ProsesLogin-->>FormLogin: Mengarahkan kembali dengan pesan kata sandi salah
                else Kata sandi benar
                    ProsesLogin->>Sesi: Menyimpan ID, username, nama, dan level pengguna
                    Sesi-->>ProsesLogin: Sesi pengguna tersimpan
                    alt Level Admin
                        ProsesLogin-->>Pengguna: Menampilkan login berhasil dan dashboard Admin
                    else Level selain Admin
                        ProsesLogin-->>Pengguna: Menampilkan login berhasil dan dashboard User
                    end
                end
            end
        end
    else Keluar
        Pengguna->>ProsesLogout: Memilih menu Keluar
        ProsesLogout->>Sesi: Menghapus variabel dan mengakhiri sesi
        Sesi-->>ProsesLogout: Sesi berakhir
        ProsesLogout-->>Pengguna: Mengarahkan ke halaman awal
    end
```
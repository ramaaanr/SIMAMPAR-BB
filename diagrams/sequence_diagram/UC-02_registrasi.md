## Sequence Diagram — Registrasi

```mermaid
sequenceDiagram
    autonumber
    actor CalonUser as Calon User
    participant FormRegistrasi as Halaman Registrasi
    participant ProsesRegistrasi as Proses Registrasi
    participant DataAkun as Data Akun

    CalonUser->>FormRegistrasi: Membuka halaman registrasi
    FormRegistrasi-->>CalonUser: Menampilkan formulir
    CalonUser->>FormRegistrasi: Mengisi username, nama, password, email, dan data profil
    CalonUser->>FormRegistrasi: Mengirim pendaftaran
    FormRegistrasi->>ProsesRegistrasi: Meneruskan data pendaftaran
    ProsesRegistrasi->>ProsesRegistrasi: Memeriksa field wajib
    alt Ada field wajib yang kosong
        ProsesRegistrasi-->>FormRegistrasi: Mengarahkan kembali dengan pesan data belum lengkap
    else Data wajib lengkap
        ProsesRegistrasi->>ProsesRegistrasi: Memeriksa panjang password minimal 6 karakter
        alt Password kurang dari 6 karakter
            ProsesRegistrasi-->>FormRegistrasi: Mengarahkan kembali dengan pesan password terlalu pendek
        else Password memenuhi batas
            ProsesRegistrasi->>ProsesRegistrasi: Memvalidasi format email
            alt Format email tidak valid
                ProsesRegistrasi-->>FormRegistrasi: Mengarahkan kembali dengan pesan email tidak valid
            else Email valid
                ProsesRegistrasi->>DataAkun: Memeriksa apakah username sudah digunakan
                DataAkun-->>ProsesRegistrasi: Hasil pencarian username
                alt Username sudah digunakan
                    ProsesRegistrasi-->>FormRegistrasi: Mengarahkan kembali dengan pesan username sudah ada
                else Username tersedia
                    ProsesRegistrasi->>ProsesRegistrasi: Mengenkripsi password dan menetapkan level User
                    ProsesRegistrasi->>DataAkun: Menyimpan akun baru
                    DataAkun-->>ProsesRegistrasi: Hasil penyimpanan
                    alt Penyimpanan berhasil
                        ProsesRegistrasi-->>CalonUser: Menampilkan registrasi berhasil dan mengarahkan ke login
                    else Penyimpanan gagal
                        ProsesRegistrasi-->>CalonUser: Menampilkan registrasi gagal dan meminta mencoba kembali
                    end
                end
            end
        end
    end
```
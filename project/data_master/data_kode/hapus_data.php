<?php
session_start();
include '../../setting/koneksi.php';
include '../../log_aktivitas.php'; // penting untuk mencatat aktivitas

// Cek login
if (!isset($_SESSION['id_user']) || $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
    exit();
}

$id = $_GET['id'];

// Ambil data inventaris sebelum dihapus
$query = mysqli_query($konek, "SELECT * FROM inventaris WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $delete = mysqli_query($konek, "DELETE FROM inventaris WHERE id = '$id'");

    if ($delete) {
        // Konversi kategori angka ke teks
        function kategoriNama($kode) {
            switch ((int)$kode) {
                case 1:
                    return 'Barang';
                case 2:
                    return 'Tanah';
                case 3:
                    return 'Bangunan';
                default:
                    return 'Tidak Diketahui';
            }
        }

        catatAktivitas("Menghapus Kode Inventaris: 
            Kode: '{$data['kode_inventaris']}', 
            Nama: '{$data['nama_inventaris']}', 
            Kategori: " . kategoriNama($data['kategori'])
        );

        $_SESSION["sukses"] = 'Data Berhasil Dihapus';
    } else {
        $_SESSION["gagal"] = 'Gagal Menghapus Data';
    }
} else {
    $_SESSION["gagal"] = 'Data Tidak Ditemukan';
}

header('Location: data_kode.php');
exit();

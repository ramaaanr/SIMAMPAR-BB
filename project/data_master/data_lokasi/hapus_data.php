<?php
include_once '../../setting/keamanan.php';
requireRole(['admin']);
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';
$id = $_GET['id'];

// Ambil data lokasi sebelum dihapus untuk log
$result = mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '$id'");
$data = mysqli_fetch_assoc($result);
$nama_lokasi = $data['nama_lokasi'];

// Cek apakah lokasi masih digunakan di tabel user
$check_user = mysqli_query($konek, "SELECT COUNT(*) AS jumlah FROM user WHERE id_lokasi = '$id'");
$data_user = mysqli_fetch_assoc($check_user);

if ($data_user['jumlah'] > 0) {
    $_SESSION["gagal"] = "Lokasi tidak bisa dihapus karena masih digunakan oleh user.";
    header('Location: data_lokasi.php');
    exit;
}

// Hapus data
$q = mysqli_query($konek, "DELETE FROM lokasi WHERE id='$id'");

// Catat aktivitas
catatAktivitas("Menghapus Lokasi: '$nama_lokasi'");

$_SESSION["sukses"] = 'Data Berhasil Dihapus';
header('Location: data_lokasi.php');
?>
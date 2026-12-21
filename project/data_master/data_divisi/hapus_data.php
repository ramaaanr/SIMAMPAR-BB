<?php
include_once '../../setting/keamanan.php';
requireRole(['admin']);
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';
$id = $_GET['id'];

// Ambil data divisi sebelum dihapus untuk log
$result = mysqli_query($konek, "SELECT nama_divisi FROM divisi WHERE id = '$id'");
$data = mysqli_fetch_assoc($result);
$nama_divisi = $data['nama_divisi'];

// Hapus data
$q = mysqli_query($konek, "DELETE FROM divisi WHERE id='$id'");

// Catat aktivitas
catatAktivitas("Menghapus Divisi: '$nama_divisi'");

$_SESSION["sukses"] = 'Data Berhasil Dihapus';
header('Location: data_divisi.php');
?>
<?php
include_once '../../setting/keamanan.php';
requireRole(['admin']);
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

$id = $_GET['id'];

// Ambil data akun sebelum dihapus
$q_user = mysqli_query($konek, "SELECT * FROM user WHERE id = '$id'");
$data_user = mysqli_fetch_assoc($q_user);

// Ambil nama lokasi dari id_lokasi
$nama_lokasi = '-';
if ($data_user && $data_user['id_lokasi']) {
    $q_lokasi = mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '{$data_user['id_lokasi']}'");
    $lokasi_data = mysqli_fetch_assoc($q_lokasi);
    $nama_lokasi = $lokasi_data['nama_lokasi'] ?? '-';
}

// Hapus data akun
$q = mysqli_query($konek, "DELETE FROM user WHERE id='$id'");

// Catat aktivitas
if ($data_user) {
    catatAktivitas("Menghapus Akun: 
        (Nama: {$data_user['nama']} - Lokasi: $nama_lokasi - Level: {$data_user['level']})");
}

$_SESSION["sukses"] = 'Data Berhasil Dihapus';
header('Location: data_akun.php');

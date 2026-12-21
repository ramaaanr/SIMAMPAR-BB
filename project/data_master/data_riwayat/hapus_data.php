<?php
include_once '../../setting/keamanan.php';
requireRole(['admin']);
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';
$id = $_GET['id'];

// Ambil data sebelum dihapus
$query = mysqli_query($konek, "SELECT rb.*, i.nama_inventaris FROM riwayat_bangunan rb 
    LEFT JOIN inventaris i ON rb.id_inventaris = i.id
    WHERE rb.id = '$id'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $nama = $data['nama_inventaris'];
    $tanggal = $data['tanggal'];
    $keterangan = $data['keterangan'];
    $biaya = $data['biaya'];

    // Catat aktivitas
    catatAktivitas("Menghapus Riwayat Bangunan: ($nama, Tanggal: $tanggal, Biaya: $biaya, Keterangan: $keterangan)");
}

// Hapus data dari database
$q = mysqli_query($konek, "DELETE FROM riwayat_bangunan WHERE id='$id'");

$_SESSION["sukses"] = 'Data Berhasil Dihapus';
header('Location: data_riwayat_bangunan.php');
?>
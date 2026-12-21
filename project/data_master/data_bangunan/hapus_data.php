<?php
include_once '../../setting/keamanan.php';
requireRole(['admin']);
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';
$id = $_GET['id'];

// Ambil data sebelum dihapus untuk log
$query = mysqli_query($konek, "SELECT * FROM bangunan WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    // Ambil nama inventaris
    $nama_inventaris = '';
    $getNama = mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$data[id_inventaris]'");
    if ($row = mysqli_fetch_assoc($getNama)) {
        $nama_inventaris = $row['nama_inventaris'];
    }

    // Catat log aktivitas
    catatAktivitas("Menghapus Data Bangunan: $nama_inventaris, Alamat: $data[alamat], Tahun: $data[tahun_perolehan],
                    Cara Perolehan: $data[cara_perolehan], Luas: $data[luas], Nilai Aset: $data[nilai_aset],
                    Status Kepemilikan: $data[status_kepemilikan], Kondisi: $data[kondisi]");
}

// Hapus data dari database
$q = mysqli_query($konek, "DELETE FROM bangunan WHERE id='$id'");

$_SESSION["sukses"] = 'Data Berhasil Dihapus';
header('Location: data_bangunan.php');
?>

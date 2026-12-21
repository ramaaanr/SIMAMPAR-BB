<?php
session_start();
include '../../setting/db.php';
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

if (!isset($_SESSION['id_user']) || $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data sebelum dihapus untuk dicatat ke log
    $query = mysqli_query($konek, "SELECT * FROM perbaikan_aset WHERE id = '$id'");
    $data = mysqli_fetch_array($query);

    // Ambil nama inventaris
    $nama_inventaris = mysqli_fetch_array(
        mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '{$data['id_inventaris']}'")
    )['nama_inventaris'];

    // Lakukan penghapusan data
    $hapus = mysqli_query($konek, "DELETE FROM perbaikan_aset WHERE id = '$id'");

    if ($hapus) {
    // Ambil id_inventaris dari data yang dihapus
    $id_inventaris = $data['id_inventaris'];

    // Ambil semua data perbaikan dengan id_inventaris yang sama
    $result = mysqli_query($konek, "SELECT id FROM perbaikan_aset WHERE id_inventaris = '$id_inventaris' ORDER BY id ASC");
    $urutan = 1;

    // Update ulang no_register mulai dari 0001
    while ($row = mysqli_fetch_array($result)) {
        $regBaru = str_pad($urutan, 4, '0', STR_PAD_LEFT); // tanpa "REG"
        mysqli_query($konek, "UPDATE perbaikan_aset SET no_register = '$regBaru' WHERE id = '{$row['id']}'");
        $urutan++;
    }

    // Catat aktivitas penghapusan
    catatAktivitas("Menghapus Perbaikan Aset:
    {$nama_inventaris}, No.Register: {$data['no_register']}, Jenis Perbaikan: {$data['jenis_perbaikan']}, Biaya: Rp.{$data['biaya']}, 
    Tanggal Mulai: {$data['tgl_mulai']}, Tanggal Selesai: {$data['tgl_selesai']}, Keterangan: {$data['keterangan']}");

    $_SESSION["sukses"] = 'Data Berhasil Dihapus';
    header('Location: perbaikan_aset.php');
    }
}
?>

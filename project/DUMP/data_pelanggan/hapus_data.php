<?php
include '../../setting/koneksi.php';
$id = $_GET['id'];
session_start();
$q = mysqli_query($konek, "DELETE FROM pelanggan WHERE id_pelanggan='$id'");
$_SESSION["sukses"] = 'Data Berhasil Dihapus';
header('Location: data_akun.php');

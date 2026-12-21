<?php
session_start();
include '../setting/koneksi.php';

if ($_SESSION['level'] === 'user') {
    $id_user = $_SESSION['id_user'];
    mysqli_query($konek, "UPDATE pengajuan SET seen = 1 WHERE user_id = '$id_user' AND status IN ('disetujui', 'ditolak')");
}
?>

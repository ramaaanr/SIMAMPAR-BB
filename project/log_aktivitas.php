<?php
include 'setting/koneksi.php';

function catatAktivitas($aktivitas) {
    global $konek;
    if (!isset($_SESSION['id_user'])) return;

    $id_user = $_SESSION['id_user'];
    $nama = $_SESSION['nama'];
    $level = $_SESSION['level'];

    $stmt = $konek->prepare("INSERT INTO aktivitas (id_user, nama, level, aktivitas) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $id_user, $nama, $level, $aktivitas);
    $stmt->execute();
}
?>

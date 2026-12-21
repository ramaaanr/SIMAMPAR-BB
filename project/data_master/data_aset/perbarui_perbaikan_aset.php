<?php
session_start();
include '../../setting/koneksi.php';
include '../../log_aktivitas.php'; // jika menggunakan catatAktivitas()

if (!isset($_SESSION['id_user'])) {
    header("location:../../login/halaman_login.php");
    exit();
}

$id = $_GET['id']; // ID perbaikan_aset
$id_user = $_SESSION['id_user'];

// Ambil data lama
$query = mysqli_query($konek, "SELECT * FROM perbaikan_aset WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $tgl_mulai_lama = new DateTime($data['tgl_mulai']);
    $tgl_selesai_lama = new DateTime($data['tgl_selesai']);

    // Hitung selisih hari (total durasi)
    $interval = $tgl_mulai_lama->diff($tgl_selesai_lama);
    $totalHari = $interval->days;

    $tgl_mulai_baru = clone $tgl_selesai_lama;
    $tgl_selesai_baru = clone $tgl_selesai_lama;
    $tgl_selesai_baru->add(new DateInterval("P{$totalHari}D"));

    // Format jadi string
    $tgl_mulai_new_str = $tgl_mulai_baru->format('Y-m-d');
    $tgl_selesai_new_str = $tgl_selesai_baru->format('Y-m-d');

    // Simpan perubahan
    $update = mysqli_query($konek, "UPDATE perbaikan_aset SET 
        tgl_mulai = '$tgl_mulai_new_str',
        tgl_selesai = '$tgl_selesai_new_str'
        WHERE id = '$id'
    ");

    // Catat aktivitas (jika digunakan)
    if ($update) {
        $nama_barang_log = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'"))['nama_inventaris'];
        $aktivitas = "dari {$data['tgl_mulai']} - {$data['tgl_selesai']} → $tgl_mulai_new_str - $tgl_selesai_new_str";
        catatAktivitas("Memperbarui Waktu Perbaikan Aset: $nama_barang_log, No Register: $no_register, $aktivitas");

        $_SESSION['perbarui'] = 'Tanggal perbaikan berhasil diperbarui.';
    } else {
        $_SESSION['gagal'] = 'Gagal memperbarui data.';
    }
} else {
    $_SESSION['gagal'] = 'Data tidak ditemukan.';
}

header("Location:perbaikan_aset.php");
exit();
?>

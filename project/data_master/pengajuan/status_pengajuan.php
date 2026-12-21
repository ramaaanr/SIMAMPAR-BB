<?php
session_start();
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['id_user']) || $_SESSION['level'] != 'admin') {
    header("Location: ../../login/halaman_login.php");
    exit();
}

// Ambil ID dan status dari parameter URL
$id = $_GET['id'];
$status = strtolower($_GET['status']);

// Validasi status hanya boleh disetujui atau ditolak
if (!in_array($status, ['disetujui', 'ditolak'])) {
    header("Location: kelola_pengajuan.php?error=Status tidak valid");
    exit();
}

// Ambil data pengajuan sebelum diubah
$getData = mysqli_query($konek, "SELECT pengajuan.*, user.nama FROM pengajuan JOIN user ON pengajuan.user_id = user.id WHERE pengajuan.id = '$id'");
$data = mysqli_fetch_assoc($getData);

if (!$data) {
    header("Location: kelola_pengajuan.php?error=Data tidak ditemukan");
    exit();
}

// Update status pengajuan di database
$query = "UPDATE pengajuan SET status='$status' WHERE id='$id'";
if (mysqli_query($konek, $query)) {
    // Catat aktivitas
    $nama = $data['nama'];
    $jenis = $data['jenis_pengajuan'];
    $deskripsi = $data['deskripsi'];
    $statusBaru = ucfirst($status);

    catatAktivitas("Mengubah Status Pengajuan: ($nama - Jenis: $jenis - Deskripsi: $deskripsi) menjadi $statusBaru");
    // Simpan notifikasi ke user
    $id_user = $data['user_id'];
    $pesan = "Status pengajuan Anda ($jenis - $deskripsi) telah $status.";
    
    mysqli_query($konek, "INSERT INTO notifikasi (user_id, pesan) VALUES ('$id_user', '$pesan')");
    

    header("Location: kelola_pengajuan.php?success=Status berhasil diperbarui");
} else {
    header("Location: kelola_pengajuan.php?error=Gagal memperbarui status");
}
?>

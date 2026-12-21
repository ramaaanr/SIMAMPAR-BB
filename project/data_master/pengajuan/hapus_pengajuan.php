<?php
include_once '../../setting/keamanan.php';
requireRole(['admin']);
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['id_user']) || $_SESSION['level'] != 'admin') {
    header("Location: ../../login/halaman_login.php");
    exit();
}

// Pastikan ada parameter ID di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data sebelum hapus untuk log
    $query_data = mysqli_query($konek, "SELECT pengajuan.*, user.nama FROM pengajuan JOIN user ON pengajuan.user_id = user.id WHERE pengajuan.id = '$id'");
    $data = mysqli_fetch_assoc($query_data);

    if ($data) {
        $nama = $data['nama'];
        $jenis = $data['jenis_pengajuan'];
        $deskripsi = $data['deskripsi'];

        // Hapus gambar jika ada
        if (!empty($data['gambar'])) {
            $gambar_path = "../../img/" . $data['gambar'];
            if (file_exists($gambar_path)) {
                unlink($gambar_path);
            }
        }

        // Hapus data pengajuan
        mysqli_query($konek, "DELETE FROM pengajuan WHERE id = '$id'");

        catatAktivitas("Menghapus Data Pengajuan: ($nama - Jenis: $jenis - Deskripsi: $deskripsi)");
        $_SESSION["sukses"] = 'Data Berhasil Dihapus';
    } else {
        $_SESSION["gagal"] = 'Data tidak ditemukan';
    }

    // Tambahkan notifikasi jika data dihapus
    $id_user = $data['user_id'];
    $pesan = "Pengajuan Anda ($jenis - $deskripsi) telah dihapus oleh admin.";
    mysqli_query($konek, "INSERT INTO notifikasi (user_id, pesan) VALUES ('$id_user', '$pesan')");
    
    header("Location: kelola_pengajuan.php");
}
?>

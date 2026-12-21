<?php
include_once '../../setting/keamanan.php';
requireRole(['admin']);
include '../../setting/koneksi.php';
include '../../log_aktivitas.php'; // Fungsi catatAktivitas()

// Cek login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
    exit();
}

$id = $_GET['id'];

// Ambil data sebelum dihapus
$query = mysqli_query($konek, "SELECT j.*, d.nama_divisi 
                            FROM jabatan j 
                            LEFT JOIN divisi d ON j.id_divisi = d.id 
                            WHERE j.id = '$id'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $nama_pejabat  = $data['nama_pejabat'];
    $nik           = $data['nik'];
    $nama_jabatan  = $data['nama_jabatan'];
    $nama_divisi   = $data['nama_divisi'];
    $status        = $data['status'];

    // Lakukan penghapusan
    $hapus = mysqli_query($konek, "DELETE FROM jabatan WHERE id='$id'");

    if ($hapus) {
        // Catat aktivitas lengkap
        catatAktivitas("Menghapus Data Jabatan: $nama_jabatan, NIK: $nik, Nama Pejabat: $nama_pejabat, Divisi: $nama_divisi, Status: $status");

        $_SESSION["sukses"] = 'Data Berhasil Dihapus';
    } else {
        $_SESSION["gagal"] = 'Data Gagal Dihapus';
    }
} else {
    $_SESSION["gagal"] = 'Data Tidak Ditemukan';
}

header('Location: data_jabatan.php');
exit();
?>

<?php
include_once '../../setting/keamanan.php';
requireRole(['admin']);
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';
$id = $_GET['id']; // ID tanah yang akan dihapus

// Ambil data lengkap sebelum dihapus
$query_get = "SELECT t.*, i.nama_inventaris 
            FROM tanah t 
            LEFT JOIN inventaris i ON t.id_inventaris = i.id 
            WHERE t.id = '$id'";
$result = mysqli_query($konek, $query_get);

if ($data = mysqli_fetch_assoc($result)) {
    $file_dokumen = $data['file_dokumen'];

    // Hapus file dokumen jika ada
    if (!empty($file_dokumen)) {
        $file_path = '../../dokumen/' . $file_dokumen;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    // Hapus dari database
    $q = mysqli_query($konek, "DELETE FROM tanah WHERE id='$id'");

    if ($q) {
        // Catat aktivitas penghapusan
        $log = "Menghapus Data Tanah: {$data['nama_inventaris']}, Alamat: {$data['alamat']}, Tahun Perolehan: {$data['tahun_perolehan']},
                Cara Perolehan: {$data['cara_perolehan']}, No.Sertifikat: {$data['no_sertifikat']}, Luas(m²): {$data['luas']}, 
                Nilai Aset: {$data['nilai_aset']}, Status Kepemilikan: {$data['status_kepemilikan']}";
        catatAktivitas($log);

        $_SESSION["sukses"] = 'Data Berhasil Dihapus';
    } else {
        $_SESSION["error"] = 'Data Gagal Dihapus';
    }
} else {
    $_SESSION["error"] = 'Data tidak ditemukan';
}

// Redirect
header('Location: data_tanah.php');
?>

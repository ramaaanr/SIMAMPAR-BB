<?php
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';
session_start();

$id = $_GET['id']; // ID barang yang akan dihapus

// Ambil id_inventaris dari barang yang akan dihapus
$query_get_inventaris = "
    SELECT b.*, i.nama_inventaris 
    FROM barang b 
    JOIN inventaris i ON b.id_inventaris = i.id 
    WHERE b.id = '$id'";
$result_inventaris = mysqli_query($konek, $query_get_inventaris);
$data_inventaris = mysqli_fetch_assoc($result_inventaris);

$id_inventaris = $data_inventaris['id_inventaris'];
$nama = $data_inventaris['nama_inventaris'];
$merk = $data_inventaris['merk'];
$reg = $data_inventaris['no_register'];
$cara_perolehan = $data_inventaris['cara_perolehan']; 
$tgl_perolehan = $data_inventaris['tgl_perolehan']; 
$satuan = $data_inventaris['satuan']; 
$harga_perolehan = $data_inventaris['harga_perolehan']; 
$id_lokasi = $data_inventaris['id_lokasi']; 
$umur_ekonomis = $data_inventaris['umur_ekonomis'];
$kondisi_barang = $data_inventaris['kondisi_barang']; 
$status_barang = $data_inventaris['status_barang']; 
$keterangan = $data_inventaris['keterangan'];

// Hapus data barang berdasarkan ID
$q = mysqli_query($konek, "DELETE FROM barang WHERE id='$id'");
    // Ambil nama lokasi berdasarkan ID
    $nama_lokasi_log = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '$id_lokasi'"))['nama_lokasi'];

if ($q) {
    catatAktivitas("Menghapus Data Barang: $nama, No.Register: $reg, Merk: $merk, Cara Perolehan: $cara_perolehan, 
    Tgl Perolehan: $tgl_perolehan, Satuan: $satuan, Harga Perolehan: Rp.$harga_perolehan, Lokasi: $nama_lokasi_log, 
    Umur Ekonomis: $umur_ekonomis, Kondisi Barang: $kondisi_barang, Status: $status_barang, Keterangan: $keterangan");
    
    // Setelah penghapusan, lakukan update nomor registrasi
    // Ambil semua data barang yang tersisa berdasarkan id_inventaris dan urutkan berdasarkan no_register
    $query_update_register = "SELECT * FROM barang WHERE id_inventaris = '$id_inventaris' ORDER BY no_register ASC";
    $result_update_register = mysqli_query($konek, $query_update_register);

    // Inisialisasi nomor register baru
    $new_no_register = 1;

    // Loop untuk mengupdate no_register berdasarkan urutan
    while ($row = mysqli_fetch_assoc($result_update_register)) {
        // Format no_register menjadi 4 digit
        $new_register = sprintf("%04d", $new_no_register);
        $id_barang = $row['id'];

        // Update no_register di database
        $query_update = "UPDATE barang SET no_register = '$new_register' WHERE id = '$id_barang'";
        mysqli_query($konek, $query_update);

        // Increment nomor register
        $new_no_register++;
    }

    $_SESSION["sukses"] = 'Data Berhasil Dihapus dan No Register Diupdate';
} else {
    $_SESSION["error"] = 'Data Gagal Dihapus';
}

// Redirect kembali ke halaman data_barang.php
header('Location: data_barang.php');
?>

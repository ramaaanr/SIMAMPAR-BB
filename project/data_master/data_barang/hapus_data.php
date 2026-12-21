<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
include '../../log_aktivitas.php';

requireRole(['admin']);
requirePost();
verifyCsrf();

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($id <= 0) {
    header('Location: data_barang.php');
    exit();
}

$stmt = $konek->prepare("
    SELECT b.id, b.no_register, b.merk, b.cara_perolehan, b.tgl_perolehan, b.satuan,
           b.harga_perolehan, b.id_lokasi, b.umur_ekonomis, b.kondisi_barang,
           b.status_barang, b.keterangan, b.deleted_at,
           i.nama_inventaris, l.nama_lokasi
    FROM barang b
    JOIN inventaris i ON b.id_inventaris = i.id
    LEFT JOIN lokasi l ON b.id_lokasi = l.id
    WHERE b.id = ?
    LIMIT 1
");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data || $data['deleted_at'] !== null) {
    header('Location: data_barang.php');
    exit();
}

if ($data['status_barang'] === 'Dimusnahkan') {
    echo "<script>alert('Barang berstatus Dimusnahkan terkunci dan tidak dapat dihapus.'); window.location='data_barang.php';</script>";
    exit();
}

$upd = $konek->prepare("UPDATE barang SET deleted_at = NOW() WHERE id = ? AND deleted_at IS NULL");
$upd->bind_param('i', $id);

if ($upd->execute()) {
    $stmtNonaktifJadwal = $konek->prepare("UPDATE jadwal_maintenance SET aktif = 0 WHERE id_barang = ?");
    $stmtNonaktifJadwal->bind_param('i', $id);
    $stmtNonaktifJadwal->execute();

    $nama_lokasi_log = $data['nama_lokasi'] ?? '-';
    catatAktivitas("Menghapus Data Barang (Soft Delete): {$data['nama_inventaris']}, No.Register: {$data['no_register']}, Merk: {$data['merk']}, Lokasi: $nama_lokasi_log");
    echo "<script>alert('Data barang berhasil dihapus!'); window.location='data_barang.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data barang!'); window.location='data_barang.php';</script>";
}

<?php
include '../../setting/koneksi.php';
include '../../setting/aturan.php';
include '../../setting/keamanan.php';
include '../../log_aktivitas.php';

requireRole(['admin']);
requirePost();
verifyCsrf();

$idPemusnahan = isset($_POST['id_pemusnahan']) ? (int) $_POST['id_pemusnahan'] : 0;
$tanggal = trim($_POST['tanggal_pemusnahan'] ?? '');
$metode = trim($_POST['metode'] ?? '');

if ($idPemusnahan <= 0 || $tanggal === '' || $metode === '') {
    echo "<script>alert('Tanggal dan metode pelaksanaan wajib diisi.'); window.location='detail.php?id=$idPemusnahan';</script>";
    exit();
}

if (!isset($_FILES['foto_bukti']) || $_FILES['foto_bukti']['error'] === UPLOAD_ERR_NO_FILE) {
    echo "<script>alert('Foto bukti pelaksanaan wajib diunggah.'); window.location='detail.php?id=$idPemusnahan';</script>";
    exit();
}

$uploadDir = __DIR__ . '/../../img/pemusnahan';
$uploadRes = uploadFotoAman($_FILES['foto_bukti'], $uploadDir, 'img/pemusnahan');
if (!$uploadRes['ok']) {
    $err = addslashes($uploadRes['error']);
    echo "<script>alert('$err'); window.location='detail.php?id=$idPemusnahan';</script>";
    exit();
}

$konek->begin_transaction();
try {
    $stmtLock = $konek->prepare("SELECT id, id_barang, diajukan_oleh, status FROM pemusnahan WHERE id = ? FOR UPDATE");
    $stmtLock->bind_param('i', $idPemusnahan);
    $stmtLock->execute();
    $row = $stmtLock->get_result()->fetch_assoc();

    if (!$row || $row['status'] !== 'disetujui_l2') {
        throw new RuntimeException('Pengajuan harus berstatus disetujui_l2 sebelum dilaksanakan.');
    }

    $ts = strtotime($tanggal) ?: time();
    $bulan = date('m', $ts);
    $tahun = date('Y', $ts);

    $stmtCount = $konek->prepare("SELECT COUNT(*) AS jml FROM pemusnahan WHERE YEAR(tanggal_pemusnahan) = ? AND nomor_ba IS NOT NULL");
    $stmtCount->bind_param('s', $tahun);
    $stmtCount->execute();
    $urut = ((int) $stmtCount->get_result()->fetch_assoc()['jml']) + 1;
    $prefix = defined('PREFIX_NO_BA_PEMUSNAHAN') ? PREFIX_NO_BA_PEMUSNAHAN : 'BA-PMS';
    $nomorBa = sprintf('%s/%03d/%s/%s', $prefix, $urut, $bulan, $tahun);

    $stmtUpd = $konek->prepare("UPDATE pemusnahan SET status = 'dimusnahkan', metode = ?, tanggal_pemusnahan = ?, nomor_ba = ? WHERE id = ? AND status = 'disetujui_l2'");
    $stmtUpd->bind_param('sssi', $metode, $tanggal, $nomorBa, $idPemusnahan);
    $stmtUpd->execute();
    if ($stmtUpd->affected_rows !== 1) {
        throw new RuntimeException('Gagal memperbarui status pemusnahan.');
    }

    $stmtBrg = $konek->prepare("UPDATE barang SET status_barang = 'Dimusnahkan' WHERE id = ?");
    $stmtBrg->bind_param('i', $row['id_barang']);
    $stmtBrg->execute();

    $stmtNonaktifJadwal = $konek->prepare("UPDATE jadwal_maintenance SET aktif = 0 WHERE id_barang = ?");
    $stmtNonaktifJadwal->bind_param('i', $row['id_barang']);
    $stmtNonaktifJadwal->execute();

    $ketBukti = 'Foto bukti pelaksanaan pemusnahan';
    $stmtFoto = $konek->prepare("INSERT INTO pemusnahan_foto (id_pemusnahan, path, keterangan) VALUES (?, ?, ?)");
    $stmtFoto->bind_param('iss', $idPemusnahan, $uploadRes['path'], $ketBukti);
    $stmtFoto->execute();

    $konek->commit();
    kirimNotifikasi($konek, (int) $row['diajukan_oleh'], "Pemusnahan aset #$idPemusnahan telah dilaksanakan (No. BA: $nomorBa).");
    catatAktivitas("Melaksanakan pemusnahan ID: $idPemusnahan, No BA: $nomorBa");
    echo "<script>alert('Pelaksanaan pemusnahan berhasil dicatat. No BA: $nomorBa'); window.location='detail.php?id=$idPemusnahan';</script>";
} catch (Throwable $ex) {
    $konek->rollback();
    $msg = addslashes($ex->getMessage());
    echo "<script>alert('Gagal mencatat pelaksanaan: $msg'); window.location='detail.php?id=$idPemusnahan';</script>";
}

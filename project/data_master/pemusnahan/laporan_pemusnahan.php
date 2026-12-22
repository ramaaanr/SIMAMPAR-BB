<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
requireLogin();

$idUser = (int) $_SESSION['id_user'];
$userInfo = getUserInfo($konek, $idUser);
$lihatSemua = ($userInfo && $userInfo['level'] === 'admin') || in_array($userInfo['peran_approval'] ?? null, ['l1', 'l2'], true);

$dari = trim($_GET['dari'] ?? '');
$sampai = trim($_GET['sampai'] ?? '');
$statusFilter = trim($_GET['status'] ?? 'dimusnahkan');

$allowedStatus = ['dimusnahkan', 'semua', 'diajukan', 'disetujui_l1', 'disetujui_l2', 'ditolak'];
if (!in_array($statusFilter, $allowedStatus, true)) {
    $statusFilter = 'dimusnahkan';
}

$errTanggal = validasiRentangTanggal($dari, $sampai, false);

$sql = "
    SELECT p.*, b.no_register, b.merk, i.nama_inventaris, u.nama AS nama_pengaju
    FROM pemusnahan p
    JOIN barang b ON p.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    JOIN user u ON p.diajukan_oleh = u.id
    WHERE 1=1
";
$params = [];
$types = '';
if (!$lihatSemua) {
    $sql .= " AND p.diajukan_oleh = ?";
    $types .= 'i';
    $params[] = $idUser;
}
if ($statusFilter !== 'semua') {
    $sql .= " AND p.status = ?";
    $types .= 's';
    $params[] = $statusFilter;
}
if ($errTanggal === null && $dari !== '' && $sampai !== '') {
    $sql .= " AND COALESCE(p.tanggal_pemusnahan, DATE(p.created_at)) BETWEEN ? AND ?";
    $types .= 'ss';
    $params[] = $dari;
    $params[] = $sampai;
}
$sql .= " ORDER BY COALESCE(p.tanggal_pemusnahan, DATE(p.created_at)) DESC, p.id DESC";

$stmt = $konek->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$cetakQuery = http_build_query([
    'dari'   => ($errTanggal === null) ? $dari : '',
    'sampai' => ($errTanggal === null) ? $sampai : '',
    'status' => $statusFilter,
]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pemusnahan Aset - SIMAMPAR-BB</title>
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" type="text/css">
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../../css/sb-admin-2.css" rel="stylesheet">
    <link href="../../css/style.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css">
</head>
<body id="page-top">
<div id="wrapper">
    <?php include '../../template/sidebar.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include '../../template/header.php'; ?>
            <div class="container-fluid">
                <h1 class="h3 mb-4 text-gray-800">Laporan Pemusnahan Aset</h1>
                <?php if ($errTanggal !== null): ?>
                    <div class="alert alert-danger"><?php echo e($errTanggal); ?></div>
                <?php endif; ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <form method="GET" class="form-inline flex-wrap" style="gap: 6px;">
                            <label class="mr-1">Dari:</label>
                            <input type="date" name="dari" value="<?php echo e($dari); ?>" class="form-control form-control-sm mr-2">
                            <label class="mr-1">Sampai:</label>
                            <input type="date" name="sampai" value="<?php echo e($sampai); ?>" class="form-control form-control-sm mr-2">
                            <label class="mr-1">Status:</label>
                            <select name="status" class="form-control form-control-sm mr-2">
                                <option value="dimusnahkan" <?php echo $statusFilter === 'dimusnahkan' ? 'selected' : ''; ?>>Dimusnahkan (Default)</option>
                                <option value="semua" <?php echo $statusFilter === 'semua' ? 'selected' : ''; ?>>Semua Status</option>
                                <option value="diajukan" <?php echo $statusFilter === 'diajukan' ? 'selected' : ''; ?>>Diajukan</option>
                                <option value="disetujui_l1" <?php echo $statusFilter === 'disetujui_l1' ? 'selected' : ''; ?>>Disetujui L1</option>
                                <option value="disetujui_l2" <?php echo $statusFilter === 'disetujui_l2' ? 'selected' : ''; ?>>Disetujui L2</option>
                                <option value="ditolak" <?php echo $statusFilter === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm mr-2">Filter</button>
                            <a href="laporan_pemusnahan.php" class="btn btn-secondary btn-sm mr-2">Reset</a>
                            <a href="../../cetak_laporan/cetak_pemusnahan.php?<?php echo e($cetakQuery); ?>" target="_blank" class="btn btn-success btn-sm">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                        </form>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tabel" width="100%" cellspacing="0">
                                <thead style="background-color: #4e73df; color: white;">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Barang</th>
                                    <th>No. Register</th>
                                    <th>Pengaju</th>
                                    <th>Status</th>
                                    <th>No. Keputusan</th>
                                    <th>No. BA</th>
                                    <th>Tgl Pemusnahan</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $no = 1; while ($r = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo e($r['created_at']); ?></td>
                                        <td><?php echo e($r['nama_inventaris'] . ' (' . $r['merk'] . ')'); ?></td>
                                        <td><?php echo e($r['no_register']); ?></td>
                                        <td><?php echo e($r['nama_pengaju']); ?></td>
                                        <td><?php echo e(strtoupper(str_replace('_', ' ', $r['status']))); ?></td>
                                        <td><?php echo e($r['nomor_keputusan'] ?: '-'); ?></td>
                                        <td><?php echo e($r['nomor_ba'] ?: '-'); ?></td>
                                        <td><?php echo e($r['tanggal_pemusnahan'] ?: '-'); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../../template/footer.php'; ?>
</body>
</html>

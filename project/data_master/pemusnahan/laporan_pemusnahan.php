<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
requireLogin();

$idUser = (int) $_SESSION['id_user'];
$userInfo = getUserInfo($konek, $idUser);
$lihatSemua = ($userInfo && $userInfo['level'] === 'admin') || in_array($userInfo['peran_approval'] ?? null, ['l1', 'l2'], true);

$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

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
if ($dari !== '' && $sampai !== '') {
    $sql .= " AND DATE(p.created_at) BETWEEN ? AND ?";
    $types .= 'ss';
    $params[] = $dari;
    $params[] = $sampai;
}
$sql .= " ORDER BY p.created_at DESC";

$stmt = $konek->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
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
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <form method="GET" class="form-inline">
                            <label class="mr-2">Dari:</label>
                            <input type="date" name="dari" value="<?php echo e($dari); ?>" class="form-control form-control-sm mr-2">
                            <label class="mr-2">Sampai:</label>
                            <input type="date" name="sampai" value="<?php echo e($sampai); ?>" class="form-control form-control-sm mr-2">
                            <button type="submit" class="btn btn-primary btn-sm mr-2">Filter</button>
                            <a href="laporan_pemusnahan.php" class="btn btn-secondary btn-sm">Reset</a>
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

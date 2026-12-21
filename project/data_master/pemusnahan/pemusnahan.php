<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
requireLogin();

$idUser = (int) $_SESSION['id_user'];
$userInfo = getUserInfo($konek, $idUser);
$peranApproval = $userInfo['peran_approval'] ?? null;
$isApprover = in_array($peranApproval, ['l1', 'l2'], true);
$lihatSemua = ($userInfo && $userInfo['level'] === 'admin') || $isApprover;

$statusFilter = $_GET['status'] ?? '';
$filterSaya = isset($_GET['filter']) && $_GET['filter'] === 'menunggu_saya' && $isApprover;
$allowedStatus = ['diajukan', 'disetujui_l1', 'disetujui_l2', 'dimusnahkan', 'ditolak'];

// Hitung jumlah pengajuan yang benar-benar bisa diproses oleh penyetuju ini
$jumlahMenungguSaya = 0;
if ($peranApproval === 'l1') {
    $stmtCnt = $konek->prepare("SELECT COUNT(*) AS jml FROM pemusnahan WHERE status = 'diajukan' AND diajukan_oleh != ?");
    $stmtCnt->bind_param('i', $idUser);
    $stmtCnt->execute();
    $jumlahMenungguSaya = (int) $stmtCnt->get_result()->fetch_assoc()['jml'];
} elseif ($peranApproval === 'l2') {
    $stmtCnt = $konek->prepare("
        SELECT COUNT(*) AS jml
        FROM pemusnahan p
        WHERE p.status = 'disetujui_l1'
          AND p.diajukan_oleh != ?
          AND NOT EXISTS (
              SELECT 1 FROM pemusnahan_approval pa
              WHERE pa.id_pemusnahan = p.id AND pa.tingkat = 1 AND pa.id_user = ?
          )
    ");
    $stmtCnt->bind_param('ii', $idUser, $idUser);
    $stmtCnt->execute();
    $jumlahMenungguSaya = (int) $stmtCnt->get_result()->fetch_assoc()['jml'];
}

$sql = "
    SELECT p.*, b.no_register, b.merk, b.kondisi_barang, i.nama_inventaris, u.nama AS nama_pengaju
    FROM pemusnahan p
    JOIN barang b ON p.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    JOIN user u ON p.diajukan_oleh = u.id
    WHERE 1=1
";
$types = '';
$params = [];

if (!$lihatSemua) {
    $sql .= " AND p.diajukan_oleh = ?";
    $types .= 'i';
    $params[] = $idUser;
}

if ($filterSaya) {
    if ($peranApproval === 'l1') {
        $sql .= " AND p.status = 'diajukan' AND p.diajukan_oleh != ?";
        $types .= 'i';
        $params[] = $idUser;
    } elseif ($peranApproval === 'l2') {
        $sql .= " AND p.status = 'disetujui_l1' AND p.diajukan_oleh != ? AND NOT EXISTS (SELECT 1 FROM pemusnahan_approval pa WHERE pa.id_pemusnahan = p.id AND pa.tingkat = 1 AND pa.id_user = ?)";
        $types .= 'ii';
        $params[] = $idUser;
        $params[] = $idUser;
    }
} elseif (in_array($statusFilter, $allowedStatus, true)) {
    $sql .= " AND p.status = ?";
    $types .= 's';
    $params[] = $statusFilter;
}

$sql .= " ORDER BY p.created_at DESC";
$stmt = $konek->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$badgeMap = [
    'diajukan' => 'badge-warning',
    'disetujui_l1' => 'badge-info',
    'disetujui_l2' => 'badge-primary',
    'dimusnahkan' => 'badge-dark',
    'ditolak' => 'badge-danger',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pemusnahan Aset - SIMAMPAR-BB</title>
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
                <section id="main-content">
                    <section class="wrapper">
                        <div class="mb-2 d-flex flex-wrap gap-2">
                            <a href="ajukan.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajukan Pemusnahan</a>
                            <a href="laporan_pemusnahan.php" class="btn btn-info btn-sm"><i class="fas fa-file-alt"></i> Laporan</a>
                            <?php if ($isApprover): ?>
                                <a href="pemusnahan.php?filter=menunggu_saya" class="btn btn-<?php echo $filterSaya ? 'warning' : 'outline-warning'; ?> btn-sm">
                                    <i class="fas fa-user-check"></i> Menunggu persetujuan saya
                                    <span class="badge bg-danger text-white"><?php echo $jumlahMenungguSaya; ?></span>
                                </a>
                                <?php if ($filterSaya): ?>
                                    <a href="pemusnahan.php" class="btn btn-secondary btn-sm">Semua Pengajuan</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <?php echo $filterSaya ? 'Menunggu Persetujuan Saya' : 'Daftar Pengajuan Pemusnahan'; ?>
                        </h6>
                        <form method="GET" class="form-inline">
                            <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                                <option value="">-- Semua Status --</option>
                                <?php foreach ($allowedStatus as $st): ?>
                                    <option value="<?php echo e($st); ?>" <?php echo $statusFilter === $st ? 'selected' : ''; ?>>
                                        <?php echo e(strtoupper(str_replace('_', ' ', $st))); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tabel" width="100%" cellspacing="0">
                                <thead style="background-color: #4e73df; color: white;">
                                <tr>
                                    <th>No</th>
                                    <th>Barang</th>
                                    <th>No. Register</th>
                                    <th>Pengaju</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>No. Keputusan</th>
                                    <th>No. BA</th>
                                    <th>Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo e($row['nama_inventaris'] . ' (' . $row['merk'] . ')'); ?></td>
                                        <td><?php echo e($row['no_register']); ?></td>
                                        <td><?php echo e($row['nama_pengaju']); ?></td>
                                        <td><?php echo e($row['metode']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $badgeMap[$row['status']] ?? 'badge-secondary'; ?>">
                                                <?php echo e(strtoupper(str_replace('_', ' ', $row['status']))); ?>
                                            </span>
                                        </td>
                                        <td><?php echo e($row['nomor_keputusan'] ?: '-'); ?></td>
                                        <td><?php echo e($row['nomor_ba'] ?: '-'); ?></td>
                                        <td>
                                            <a href="detail.php?id=<?php echo (int) $row['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                                            <?php if ($row['status'] === 'dimusnahkan'): ?>
                                                <a href="cetak_ba.php?id=<?php echo (int) $row['id']; ?>" target="_blank" class="btn btn-secondary btn-sm">Cetak BA</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                    </section>
                </section>
            </div>
        </div>
        <?php include '../../template/footer.php'; ?>
</body>
</html>

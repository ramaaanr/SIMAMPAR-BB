<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
requireLogin();

$statusFilter = $_GET['status'] ?? '';
$allowedStatus = ['diajukan', 'disetujui_l1', 'disetujui_l2', 'dimusnahkan', 'ditolak'];

$sql = "
    SELECT p.*, b.no_register, b.merk, b.kondisi_barang, i.nama_inventaris, u.nama AS nama_pengaju
    FROM pemusnahan p
    JOIN barang b ON p.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    JOIN user u ON p.diajukan_oleh = u.id
";
if (in_array($statusFilter, $allowedStatus, true)) {
    $sql .= " WHERE p.status = ? ORDER BY p.created_at DESC";
    $stmt = $konek->prepare($sql);
    $stmt->bind_param('s', $statusFilter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql .= " ORDER BY p.created_at DESC";
    $result = $konek->query($sql);
}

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
                        <div class="mb-2">
                            <a href="ajukan.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajukan Pemusnahan</a>
                            <a href="laporan_pemusnahan.php" class="btn btn-info btn-sm"><i class="fas fa-file-alt"></i> Laporan</a>
                        </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Daftar Pengajuan Pemusnahan</h6>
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

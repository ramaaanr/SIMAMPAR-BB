<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
include '../../log_aktivitas.php';
requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_aktif'])) {
    verifyCsrf();
    $idJadwal = (int) ($_POST['id_jadwal'] ?? 0);
    $newStatus = (int) ($_POST['aktif'] ?? 0) === 1 ? 1 : 0;
    if ($idJadwal > 0) {
        $stmt = $konek->prepare("UPDATE jadwal_maintenance SET aktif = ? WHERE id = ?");
        $stmt->bind_param('ii', $newStatus, $idJadwal);
        $stmt->execute();
        catatAktivitas("Mengubah status jadwal maintenance ID: $idJadwal menjadi " . ($newStatus ? 'Aktif' : 'Nonaktif'));
    }
    header('Location: jadwal.php');
    exit();
}

$sql = "
    SELECT j.*, b.no_register, b.merk, b.status_barang, b.deleted_at, i.nama_inventaris, i.kode_inventaris
    FROM jadwal_maintenance j
    JOIN barang b ON j.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    ORDER BY j.aktif DESC, j.tanggal_berikutnya ASC
";
$result = $konek->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Jadwal Maintenance - SIMAMPAR-BB</title>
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
                            <a href="tambah_jadwal.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Jadwal</a>
                            <a href="checklist.php" class="btn btn-info btn-sm"><i class="fas fa-tasks"></i> Master Checklist</a>
                            <a href="riwayat_inspeksi.php" class="btn btn-secondary btn-sm"><i class="fas fa-history"></i> Riwayat Inspeksi</a>
                            <a href="kpi.php" class="btn btn-success btn-sm"><i class="fas fa-chart-line"></i> KPI Maintenance</a>
                        </div>

                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Jadwal Maintenance Berkala</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="tabel" width="100%" cellspacing="0">
                                        <thead style="background-color: #4e73df; color: white;">
                                        <tr>
                                            <th>No</th>
                                            <th>Barang</th>
                                            <th>No. Register</th>
                                            <th>Kegiatan</th>
                                            <th>Interval</th>
                                            <th>Jadwal Berikutnya</th>
                                            <th>Penanggung Jawab</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $no = 1; while ($row = $result->fetch_assoc()):
                                            $sisa = (int) floor((strtotime($row['tanggal_berikutnya']) - strtotime(date('Y-m-d'))) / 86400);
                                            $nonAktifBarang = ($row['deleted_at'] !== null || $row['status_barang'] === 'Dimusnahkan');
                                        ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo e($row['nama_inventaris'] . ' (' . $row['merk'] . ')'); ?></td>
                                                <td><?php echo e($row['no_register']); ?></td>
                                                <td><?php echo e($row['nama_kegiatan']); ?></td>
                                                <td><?php echo (int) $row['interval_hari']; ?> hari</td>
                                                <td>
                                                    <?php echo e($row['tanggal_berikutnya']); ?>
                                                    <?php if ((int) $row['aktif'] === 1 && !$nonAktifBarang): ?>
                                                        <?php if ($sisa < 0): ?>
                                                            <span class="badge bg-danger">Terlambat <?php echo abs($sisa); ?> hr</span>
                                                        <?php elseif ($sisa <= 1): ?>
                                                            <span class="badge bg-warning text-dark">H-<?php echo max(0, $sisa); ?></span>
                                                        <?php elseif ($sisa <= 7): ?>
                                                            <span class="badge bg-info">H-<?php echo $sisa; ?></span>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo e($row['penanggung_jawab']); ?></td>
                                                <td>
                                                    <?php if ($nonAktifBarang): ?>
                                                        <span class="badge bg-dark">Barang Dihapus/Dimusnahkan</span>
                                                    <?php elseif ((int) $row['aktif'] === 1): ?>
                                                        <span class="badge bg-success">Aktif</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Nonaktif</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ((int) $row['aktif'] === 1 && !$nonAktifBarang): ?>
                                                        <a href="inspeksi.php?id_jadwal=<?php echo (int) $row['id']; ?>" class="btn btn-primary btn-sm mb-1">
                                                            <i class="fas fa-clipboard-check"></i> Inspeksi
                                                        </a>
                                                    <?php endif; ?>
                                                    <?php if (!$nonAktifBarang): ?>
                                                        <form method="POST" style="display:inline;">
                                                            <?php echo csrfField(); ?>
                                                            <input type="hidden" name="id_jadwal" value="<?php echo (int) $row['id']; ?>">
                                                            <input type="hidden" name="aktif" value="<?php echo (int) $row['aktif'] === 1 ? 0 : 1; ?>">
                                                            <button type="submit" name="toggle_aktif" class="btn btn-<?php echo (int) $row['aktif'] === 1 ? 'warning' : 'success'; ?> btn-sm mb-1">
                                                                <?php echo (int) $row['aktif'] === 1 ? 'Nonaktifkan' : 'Aktifkan'; ?>
                                                            </button>
                                                        </form>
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

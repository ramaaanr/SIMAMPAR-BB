<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
requireRole(['admin']);

$rows = $konek->query("
    SELECT ins.*, j.nama_kegiatan, b.no_register, b.merk, i.nama_inventaris, u.nama AS nama_petugas
    FROM inspeksi ins
    JOIN jadwal_maintenance j ON ins.id_jadwal = j.id
    JOIN barang b ON j.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    JOIN user u ON ins.id_petugas = u.id
    ORDER BY ins.tanggal_pelaksanaan DESC, ins.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Riwayat Inspeksi Maintenance - SIMAMPAR-BB</title>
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
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h3 mb-0 text-gray-800">Riwayat Inspeksi</h1>
                    <a href="jadwal.php" class="btn btn-secondary btn-sm">Kembali ke Jadwal</a>
                </div>
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tabel" width="100%" cellspacing="0">
                                <thead style="background-color: #4e73df; color: white;">
                                <tr>
                                    <th>No</th>
                                    <th>Kegiatan</th>
                                    <th>Barang</th>
                                    <th>Tgl Jadwal</th>
                                    <th>Tgl Pelaksanaan</th>
                                    <th>Petugas</th>
                                    <th>Hasil</th>
                                    <th>Catatan</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $no = 1; while ($r = $rows->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo e($r['nama_kegiatan']); ?></td>
                                        <td><?php echo e($r['nama_inventaris'] . ' - Reg ' . $r['no_register'] . ' (' . $r['merk'] . ')'); ?></td>
                                        <td><?php echo e($r['tanggal_jadwal']); ?></td>
                                        <td><?php echo e($r['tanggal_pelaksanaan']); ?></td>
                                        <td><?php echo e($r['nama_petugas']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $r['hasil'] === 'baik' ? 'success' : ($r['hasil'] === 'rusak' ? 'danger' : 'warning text-dark'); ?>">
                                                <?php echo e(strtoupper(str_replace('_', ' ', $r['hasil']))); ?>
                                            </span>
                                        </td>
                                        <td><?php echo e($r['catatan'] ?: '-'); ?></td>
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

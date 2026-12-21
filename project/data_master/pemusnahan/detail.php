<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
requireLogin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: pemusnahan.php');
    exit();
}

$stmt = $konek->prepare("
    SELECT p.*, b.no_register, b.merk, b.kondisi_barang, b.status_barang, b.harga_perolehan, b.tgl_perolehan,
           i.kode_inventaris, i.nama_inventaris, l.nama_lokasi, u.nama AS nama_pengaju
    FROM pemusnahan p
    JOIN barang b ON p.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    LEFT JOIN lokasi l ON b.id_lokasi = l.id
    JOIN user u ON p.diajukan_oleh = u.id
    WHERE p.id = ?
    LIMIT 1
");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header('Location: pemusnahan.php');
    exit();
}

$idUser = (int) $_SESSION['id_user'];
$userInfo = getUserInfo($konek, $idUser);
$peranApproval = $userInfo['peran_approval'] ?? null;
$isAdmin = ($userInfo && $userInfo['level'] === 'admin');
$isApprover = in_array($peranApproval, ['l1', 'l2'], true);

if (!$isAdmin && !$isApprover && (int) $data['diajukan_oleh'] !== $idUser) {
    http_response_code(403);
    die('Akses ditolak: Anda hanya dapat melihat pengajuan pemusnahan milik Anda sendiri.');
}

$stmtFoto = $konek->prepare("SELECT * FROM pemusnahan_foto WHERE id_pemusnahan = ? ORDER BY id ASC");
$stmtFoto->bind_param('i', $id);
$stmtFoto->execute();
$fotos = $stmtFoto->get_result();

$stmtApp = $konek->prepare("
    SELECT a.*, u.nama AS nama_approver
    FROM pemusnahan_approval a
    JOIN user u ON a.id_user = u.id
    WHERE a.id_pemusnahan = ?
    ORDER BY a.tingkat ASC
");
$stmtApp->bind_param('i', $id);
$stmtApp->execute();
$approvals = $stmtApp->get_result();

$l1UserId = 0;
$approvalRows = [];
while ($ap = $approvals->fetch_assoc()) {
    if ((int) $ap['tingkat'] === 1) {
        $l1UserId = (int) $ap['id_user'];
    }
    $approvalRows[] = $ap;
}

$pengajuId = (int) $data['diajukan_oleh'];
$bisaApproveL1 = ($data['status'] === 'diajukan' && $peranApproval === 'l1' && $idUser !== $pengajuId);
$bisaApproveL2 = ($data['status'] === 'disetujui_l1' && $peranApproval === 'l2' && $idUser !== $pengajuId && $idUser !== $l1UserId);
$bisaLaksanakan = ($data['status'] === 'disetujui_l2' && $isAdmin);

// Cek ketersediaan penyetuju yang memenuhi syarat pada tahap berjalan
$peringatanPenyetuju = '';
if ($data['status'] === 'diajukan') {
    $stmtCekL1 = $konek->prepare("SELECT COUNT(*) AS jml FROM user WHERE peran_approval = 'l1' AND id != ?");
    $stmtCekL1->bind_param('i', $pengajuId);
    $stmtCekL1->execute();
    if ((int) $stmtCekL1->get_result()->fetch_assoc()['jml'] === 0) {
        $peringatanPenyetuju = 'Menunggu penyetuju lain: belum ada user dengan peran L1 selain pengaju.';
    }
} elseif ($data['status'] === 'disetujui_l1') {
    $stmtCekL2 = $konek->prepare("SELECT COUNT(*) AS jml FROM user WHERE peran_approval = 'l2' AND id != ? AND id != ?");
    $stmtCekL2->bind_param('ii', $pengajuId, $l1UserId);
    $stmtCekL2->execute();
    if ((int) $stmtCekL2->get_result()->fetch_assoc()['jml'] === 0) {
        $peringatanPenyetuju = 'Menunggu penyetuju lain: belum ada user dengan peran L2 yang berbeda dari pengaju dan penyetuju L1.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Detail Pemusnahan #<?php echo (int) $data['id']; ?> - SIMAMPAR-BB</title>
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" type="text/css">
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../../css/sb-admin-2.css" rel="stylesheet">
    <link href="../../css/style.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">
    <?php include '../../template/sidebar.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include '../../template/header.php'; ?>
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Detail Pemusnahan Aset #<?php echo (int) $data['id']; ?></h1>
                    <div>
                        <a href="pemusnahan.php" class="btn btn-secondary btn-sm">Kembali</a>
                        <?php if ($data['status'] === 'dimusnahkan'): ?>
                            <a href="cetak_ba.php?id=<?php echo (int) $data['id']; ?>" target="_blank" class="btn btn-primary btn-sm">
                                <i class="fas fa-print"></i> Cetak Berita Acara
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($peringatanPenyetuju !== ''): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo e($peringatanPenyetuju); ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Informasi Pengajuan & Barang</h6></div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr><th width="38%">Status</th><td><span class="badge badge-info"><?php echo e(strtoupper(str_replace('_', ' ', $data['status']))); ?></span></td></tr>
                                    <tr><th>Nama Barang</th><td><?php echo e($data['nama_inventaris'] . ' (' . $data['merk'] . ')'); ?></td></tr>
                                    <tr><th>Kode / No. Reg</th><td><?php echo e($data['kode_inventaris'] . ' / ' . $data['no_register']); ?></td></tr>
                                    <tr><th>Lokasi</th><td><?php echo e($data['nama_lokasi'] ?: '-'); ?></td></tr>
                                    <tr><th>Kondisi / Status</th><td><?php echo e($data['kondisi_barang'] . ' / ' . $data['status_barang']); ?></td></tr>
                                    <tr><th>Pengaju</th><td><?php echo e($data['nama_pengaju']); ?></td></tr>
                                    <tr><th>Metode</th><td><?php echo e($data['metode']); ?></td></tr>
                                    <tr><th>Alasan</th><td><?php echo e($data['alasan']); ?></td></tr>
                                    <tr><th>No. Keputusan</th><td><?php echo e($data['nomor_keputusan'] ?: '-'); ?></td></tr>
                                    <tr><th>No. Berita Acara</th><td><?php echo e($data['nomor_ba'] ?: '-'); ?></td></tr>
                                    <tr><th>Tgl Pemusnahan</th><td><?php echo e($data['tanggal_pemusnahan'] ?: '-'); ?></td></tr>
                                </table>
                            </div>
                        </div>

                        <div class="card shadow mb-4">
                            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Riwayat Persetujuan</h6></div>
                            <div class="card-body">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                    <tr><th>Tingkat</th><th>Penyetuju</th><th>Keputusan</th><th>Catatan</th><th>Waktu</th></tr>
                                    </thead>
                                    <tbody>
                                    <?php if (empty($approvalRows)): ?>
                                        <tr><td colspan="5" class="text-center text-muted">Belum ada persetujuan.</td></tr>
                                    <?php else: foreach ($approvalRows as $ap): ?>
                                        <tr>
                                            <td>L<?php echo (int) $ap['tingkat']; ?></td>
                                            <td><?php echo e($ap['nama_approver']); ?></td>
                                            <td><?php echo e(strtoupper($ap['keputusan'])); ?></td>
                                            <td><?php echo e($ap['catatan'] ?: '-'); ?></td>
                                            <td><?php echo e($ap['waktu']); ?></td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Lampiran Foto</h6></div>
                            <div class="card-body">
                                <div class="row">
                                    <?php while ($f = $fotos->fetch_assoc()): ?>
                                        <div class="col-md-6 mb-3">
                                            <img src="../../<?php echo e($f['path']); ?>" class="img-fluid rounded border" alt="Foto Pemusnahan">
                                            <small class="d-block text-muted mt-1"><?php echo e($f['keterangan'] ?: 'Foto lampiran'); ?></small>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        </div>

                        <?php if ($bisaApproveL1 || $bisaApproveL2): ?>
                            <div class="card shadow mb-4 border-left-primary">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        Persetujuan <?php echo $bisaApproveL1 ? 'Tingkat 1 (L1)' : 'Tingkat 2 (L2)'; ?>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="proses_approval.php">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="id_pemusnahan" value="<?php echo (int) $data['id']; ?>">
                                        <input type="hidden" name="tingkat" value="<?php echo $bisaApproveL1 ? '1' : '2'; ?>">
                                        <?php if ($bisaApproveL2): ?>
                                            <div class="form-group">
                                                <label for="nomor_keputusan">Nomor Keputusan (wajib jika disetujui)</label>
                                                <input type="text" name="nomor_keputusan" id="nomor_keputusan" class="form-control" placeholder="Contoh: KEP-PMS/001/XII/2026">
                                            </div>
                                        <?php endif; ?>
                                        <div class="form-group">
                                            <label for="catatan">Catatan / Alasan Penolakan</label>
                                            <textarea name="catatan" id="catatan" class="form-control" rows="2"></textarea>
                                        </div>
                                        <button type="submit" name="keputusan" value="disetujui" class="btn btn-success btn-sm">Setujui</button>
                                        <button type="submit" name="keputusan" value="ditolak" class="btn btn-danger btn-sm">Tolak</button>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($bisaLaksanakan): ?>
                            <div class="card shadow mb-4 border-left-success">
                                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-success">Pelaksanaan Pemusnahan (Admin)</h6></div>
                                <div class="card-body">
                                    <form method="POST" action="laksanakan.php" enctype="multipart/form-data">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="id_pemusnahan" value="<?php echo (int) $data['id']; ?>">
                                        <div class="form-group">
                                            <label for="tanggal_pemusnahan">Tanggal Pemusnahan</label>
                                            <input type="date" name="tanggal_pemusnahan" id="tanggal_pemusnahan" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="metode_pelaksanaan">Metode Pelaksanaan</label>
                                            <input type="text" name="metode" id="metode_pelaksanaan" class="form-control" value="<?php echo e($data['metode']); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="foto_bukti">Foto Bukti Pelaksanaan (JPG/PNG, maks 2 MB)</label>
                                            <input type="file" name="foto_bukti" id="foto_bukti" class="form-control-file" accept=".jpg,.jpeg,.png" required>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-sm">Catat Pelaksanaan & Terbitkan BA</button>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../../template/footer.php'; ?>
</body>
</html>

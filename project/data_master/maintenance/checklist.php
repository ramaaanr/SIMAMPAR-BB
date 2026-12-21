<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
include '../../log_aktivitas.php';
requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    if (isset($_POST['tambah_item'])) {
        $idInv = (int) ($_POST['id_inventaris'] ?? 0);
        $uraian = trim($_POST['uraian'] ?? '');
        if ($idInv > 0 && $uraian !== '') {
            $stmt = $konek->prepare("INSERT INTO checklist_item (id_inventaris, uraian, aktif) VALUES (?, ?, 1)");
            $stmt->bind_param('is', $idInv, $uraian);
            $stmt->execute();
            catatAktivitas("Menambah item checklist inventaris ID $idInv: $uraian");
        }
    } elseif (isset($_POST['toggle_item'])) {
        $idItem = (int) ($_POST['id_item'] ?? 0);
        $aktif = (int) ($_POST['aktif'] ?? 0) === 1 ? 1 : 0;
        if ($idItem > 0) {
            $stmt = $konek->prepare("UPDATE checklist_item SET aktif = ? WHERE id = ?");
            $stmt->bind_param('ii', $aktif, $idItem);
            $stmt->execute();
        }
    }
    header('Location: checklist.php');
    exit();
}

$invList = $konek->query("SELECT id, kode_inventaris, nama_inventaris FROM inventaris ORDER BY nama_inventaris ASC");
$items = $konek->query("
    SELECT c.*, i.kode_inventaris, i.nama_inventaris
    FROM checklist_item c
    JOIN inventaris i ON c.id_inventaris = i.id
    ORDER BY i.nama_inventaris ASC, c.id ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Master Checklist Maintenance - SIMAMPAR-BB</title>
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
                    <h1 class="h3 mb-0 text-gray-800">Master Checklist Item</h1>
                    <a href="jadwal.php" class="btn btn-secondary btn-sm">Kembali ke Jadwal</a>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Tambah Item Checklist</h6></div>
                    <div class="card-body">
                        <form method="POST" class="row g-2">
                            <?php echo csrfField(); ?>
                            <div class="col-md-4">
                                <select name="id_inventaris" class="form-control" required>
                                    <option value="">-- Pilih Jenis Inventaris --</option>
                                    <?php while ($inv = $invList->fetch_assoc()): ?>
                                        <option value="<?php echo (int) $inv['id']; ?>">
                                            <?php echo e($inv['kode_inventaris'] . ' - ' . $inv['nama_inventaris']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="uraian" class="form-control" placeholder="Uraian pemeriksaan (contoh: Cek filter & tekanan freon)" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="tambah_item" class="btn btn-primary w-100">Tambah</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tabel" width="100%" cellspacing="0">
                                <thead style="background-color: #4e73df; color: white;">
                                <tr><th>No</th><th>Inventaris</th><th>Uraian Checklist</th><th>Status</th><th>Aksi</th></tr>
                                </thead>
                                <tbody>
                                <?php $no = 1; while ($it = $items->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo e($it['kode_inventaris'] . ' - ' . $it['nama_inventaris']); ?></td>
                                        <td><?php echo e($it['uraian']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo (int) $it['aktif'] === 1 ? 'success' : 'secondary'; ?>">
                                                <?php echo (int) $it['aktif'] === 1 ? 'Aktif' : 'Nonaktif'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display:inline;">
                                                <?php echo csrfField(); ?>
                                                <input type="hidden" name="id_item" value="<?php echo (int) $it['id']; ?>">
                                                <input type="hidden" name="aktif" value="<?php echo (int) $it['aktif'] === 1 ? 0 : 1; ?>">
                                                <button type="submit" name="toggle_item" class="btn btn-<?php echo (int) $it['aktif'] === 1 ? 'warning' : 'success'; ?> btn-sm">
                                                    <?php echo (int) $it['aktif'] === 1 ? 'Nonaktifkan' : 'Aktifkan'; ?>
                                                </button>
                                            </form>
                                        </td>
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

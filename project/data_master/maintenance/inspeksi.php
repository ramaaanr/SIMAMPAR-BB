<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
include '../../log_aktivitas.php';
requireRole(['admin']);

$idJadwal = isset($_GET['id_jadwal']) ? (int) $_GET['id_jadwal'] : (int) ($_POST['id_jadwal'] ?? 0);
if ($idJadwal <= 0) {
    header('Location: jadwal.php');
    exit();
}

$stmtJ = $konek->prepare("
    SELECT j.*, b.id_inventaris, b.no_register, b.merk, b.status_barang, b.deleted_at, i.nama_inventaris
    FROM jadwal_maintenance j
    JOIN barang b ON j.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    WHERE j.id = ?
    LIMIT 1
");
$stmtJ->bind_param('i', $idJadwal);
$stmtJ->execute();
$jadwal = $stmtJ->get_result()->fetch_assoc();

if (!$jadwal || (int) $jadwal['aktif'] !== 1 || $jadwal['deleted_at'] !== null || $jadwal['status_barang'] === 'Dimusnahkan') {
    echo "<script>alert('Jadwal tidak aktif atau barang sudah dihapus/dimusnahkan.'); window.location='jadwal.php';</script>";
    exit();
}

$stmtItems = $konek->prepare("SELECT id, uraian FROM checklist_item WHERE id_inventaris = ? AND aktif = 1 ORDER BY id ASC");
$stmtItems->bind_param('i', $jadwal['id_inventaris']);
$stmtItems->execute();
$checklistItems = $stmtItems->get_result()->fetch_all(MYSQLI_ASSOC);

$errors = [];
$savedHasil = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $tglPelaksanaan = trim($_POST['tanggal_pelaksanaan'] ?? '');
    $hasil = $_POST['hasil'] ?? '';
    $catatan = trim($_POST['catatan'] ?? '');
    $idPetugas = (int) $_SESSION['id_user'];

    if ($tglPelaksanaan === '') $errors[] = 'Tanggal pelaksanaan wajib diisi.';
    if (!in_array($hasil, ['baik', 'perlu_perbaikan', 'rusak'], true)) $errors[] = 'Hasil inspeksi tidak valid.';

    $detailUraian = $_POST['detail_uraian'] ?? [];
    $detailKondisi = $_POST['detail_kondisi'] ?? [];
    $detailCatatan = $_POST['detail_catatan'] ?? [];

    if (empty($errors)) {
        $konek->begin_transaction();
        try {
            $tglJadwal = $jadwal['tanggal_berikutnya'];
            $stmtIns = $konek->prepare("INSERT INTO inspeksi (id_jadwal, tanggal_jadwal, tanggal_pelaksanaan, id_petugas, hasil, catatan) VALUES (?, ?, ?, ?, ?, ?)");
            $stmtIns->bind_param('ississ', $idJadwal, $tglJadwal, $tglPelaksanaan, $idPetugas, $hasil, $catatan);
            $stmtIns->execute();
            $idInspeksi = $konek->insert_id;

            if (is_array($detailUraian)) {
                $stmtDet = $konek->prepare("INSERT INTO inspeksi_detail (id_inspeksi, uraian_item, kondisi, catatan) VALUES (?, ?, ?, ?)");
                foreach ($detailUraian as $idx => $uraianTxt) {
                    $uTxt = trim((string) $uraianTxt);
                    $kond = $detailKondisi[$idx] ?? 'baik';
                    if (!in_array($kond, ['baik', 'perlu_perbaikan', 'rusak'], true)) {
                        $kond = 'baik';
                    }
                    $catDet = trim((string) ($detailCatatan[$idx] ?? ''));
                    if ($uTxt !== '') {
                        $stmtDet->bind_param('isss', $idInspeksi, $uTxt, $kond, $catDet);
                        $stmtDet->execute();
                    }
                }
            }

            // Majukan tanggal_berikutnya = tanggal_pelaksanaan + interval_hari
            $interval = (int) $jadwal['interval_hari'];
            $stmtUpd = $konek->prepare("UPDATE jadwal_maintenance SET tanggal_berikutnya = DATE_ADD(?, INTERVAL ? DAY) WHERE id = ?");
            $stmtUpd->bind_param('sii', $tglPelaksanaan, $interval, $idJadwal);
            $stmtUpd->execute();

            $konek->commit();
            catatAktivitas("Menyimpan inspeksi jadwal ID: $idJadwal (Hasil: $hasil)");
            $savedHasil = $hasil;

            // Refresh jadwal setelah tanggal dimajukan
            $stmtJ->execute();
            $jadwal = $stmtJ->get_result()->fetch_assoc();
        } catch (Throwable $ex) {
            $konek->rollback();
            $errors[] = 'Gagal menyimpan hasil inspeksi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Inspeksi Maintenance - SIMAMPAR-BB</title>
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
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h3 mb-0 text-gray-800">Isi Checklist Inspeksi</h1>
                    <a href="jadwal.php" class="btn btn-secondary btn-sm">Kembali ke Jadwal</a>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
                <?php endif; ?>

                <?php if ($savedHasil !== null): ?>
                    <div class="alert alert-success">
                        Inspeksi berhasil disimpan. Jadwal berikutnya dimajukan ke <strong><?php echo e($jadwal['tanggal_berikutnya']); ?></strong>.
                        <?php if ($savedHasil === 'rusak'): ?>
                            <hr>
                            <strong>Tindak lanjut hasil RUSAK:</strong>
                            <div class="mt-2">
                                <a href="../data_aset/tambah_perbaikan_aset.php" class="btn btn-warning btn-sm">Ajukan Perbaikan Aset</a>
                                <a href="../pemusnahan/ajukan.php" class="btn btn-danger btn-sm">Ajukan Pemusnahan Aset</a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <?php echo e($jadwal['nama_kegiatan'] . ' — ' . $jadwal['nama_inventaris'] . ' (Reg ' . $jadwal['no_register'] . ')'); ?>
                        </h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Jadwal Saat Ini:</strong> <?php echo e($jadwal['tanggal_berikutnya']); ?> | <strong>Interval:</strong> <?php echo (int) $jadwal['interval_hari']; ?> hari</p>
                        <form method="POST">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="id_jadwal" value="<?php echo (int) $idJadwal; ?>">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="tanggal_pelaksanaan">Tanggal Pelaksanaan</label>
                                    <input type="date" name="tanggal_pelaksanaan" id="tanggal_pelaksanaan" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="hasil">Hasil Keseluruhan</label>
                                    <select name="hasil" id="hasil" class="form-control" required>
                                        <option value="baik">Baik</option>
                                        <option value="perlu_perbaikan">Perlu Perbaikan</option>
                                        <option value="rusak">Rusak</option>
                                    </select>
                                </div>
                            </div>

                            <h6 class="font-weight-bold">Detail Checklist</h6>
                            <?php if (empty($checklistItems)): ?>
                                <p class="text-muted">Belum ada item checklist untuk jenis inventaris ini. Anda tetap dapat menyimpan hasil inspeksi umum.</p>
                            <?php else: ?>
                                <table class="table table-bordered">
                                    <thead><tr><th>Uraian Pemeriksaan</th><th width="200">Kondisi</th><th>Catatan Item</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($checklistItems as $idx => $ci): ?>
                                        <tr>
                                            <td>
                                                <?php echo e($ci['uraian']); ?>
                                                <input type="hidden" name="detail_uraian[<?php echo $idx; ?>]" value="<?php echo e($ci['uraian']); ?>">
                                            </td>
                                            <td>
                                                <select name="detail_kondisi[<?php echo $idx; ?>]" class="form-control form-control-sm">
                                                    <option value="baik">Baik</option>
                                                    <option value="perlu_perbaikan">Perlu Perbaikan</option>
                                                    <option value="rusak">Rusak</option>
                                                </select>
                                            </td>
                                            <td><input type="text" name="detail_catatan[<?php echo $idx; ?>]" class="form-control form-control-sm"></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>

                            <div class="form-group mb-3">
                                <label for="catatan">Catatan Umum Inspeksi</label>
                                <textarea name="catatan" id="catatan" class="form-control" rows="2"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan Inspeksi</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../../template/footer.php'; ?>
</body>
</html>

<?php
include '../../setting/koneksi.php';
include '../../setting/aturan.php';
include '../../setting/keamanan.php';
include '../../log_aktivitas.php';
requireLogin();

$idUser = (int) $_SESSION['id_user'];
$userInfo = getUserInfo($konek, $idUser);
if (!$userInfo) {
    http_response_code(403);
    die('Akun pengguna tidak ditemukan.');
}
$batasiLokasi = defined('BATASI_LOKASI_USER_PEMUSNAHAN') && BATASI_LOKASI_USER_PEMUSNAHAN && $userInfo['level'] === 'user';
$userLokasi = (int) ($userInfo['id_lokasi'] ?? 0);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $idBarang = isset($_POST['id_barang']) ? (int) $_POST['id_barang'] : 0;
    $alasan = trim($_POST['alasan'] ?? '');
    $metode = trim($_POST['metode'] ?? '');
    $ketFoto = trim($_POST['keterangan_foto'] ?? '');

    if ($idBarang <= 0) {
        $errors[] = 'Pilih barang yang akan dimusnahkan.';
    }
    if ($alasan === '') {
        $errors[] = 'Alasan pemusnahan wajib diisi.';
    }
    if ($metode === '') {
        $errors[] = 'Metode pemusnahan wajib diisi.';
    }

    // Cek kondisi barang, lokasi user, & apakah ada pengajuan aktif
    if ($idBarang > 0) {
        $stmtBrg = $konek->prepare("SELECT id, id_lokasi, kondisi_barang, status_barang, deleted_at FROM barang WHERE id = ? LIMIT 1");
        $stmtBrg->bind_param('i', $idBarang);
        $stmtBrg->execute();
        $brg = $stmtBrg->get_result()->fetch_assoc();

        if (!$brg || $brg['deleted_at'] !== null) {
            $errors[] = 'Barang tidak ditemukan atau sudah dihapus.';
        } elseif ($batasiLokasi && (int) $brg['id_lokasi'] !== $userLokasi) {
            $errors[] = 'Anda hanya dapat mengajukan pemusnahan untuk barang di lokasi Anda sendiri.';
        } elseif ($brg['status_barang'] === 'Dimusnahkan') {
            $errors[] = 'Barang ini sudah berstatus Dimusnahkan.';
        } elseif (!in_array($brg['kondisi_barang'], KONDISI_BARANG_RUSAK, true)) {
            $errors[] = 'Hanya barang dengan kondisi rusak (' . implode(', ', KONDISI_BARANG_RUSAK) . ') yang dapat diajukan pemusnahan.';
        }

        $stmtAktif = $konek->prepare("SELECT id FROM pemusnahan WHERE id_barang = ? AND status IN ('diajukan', 'disetujui_l1', 'disetujui_l2') LIMIT 1");
        $stmtAktif->bind_param('i', $idBarang);
        $stmtAktif->execute();
        if ($stmtAktif->get_result()->fetch_assoc()) {
            $errors[] = 'Barang ini sudah memiliki pengajuan pemusnahan yang masih aktif.';
        }
    }

    // Validasi minimal 1 foto
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Minimal 1 foto kondisi barang wajib diunggah.';
    }

    if (empty($errors)) {
        $uploadDir = __DIR__ . '/../../img/pemusnahan';
        $uploadRes = uploadFotoAman($_FILES['foto'], $uploadDir, 'img/pemusnahan');
        if (!$uploadRes['ok']) {
            $errors[] = $uploadRes['error'];
        } else {
            $konek->begin_transaction();
            try {
                $stmtIns = $konek->prepare("INSERT INTO pemusnahan (id_barang, diajukan_oleh, alasan, metode, status) VALUES (?, ?, ?, ?, 'diajukan')");
                $stmtIns->bind_param('iiss', $idBarang, $idUser, $alasan, $metode);
                $stmtIns->execute();
                $idPemusnahan = $konek->insert_id;

                $stmtFoto = $konek->prepare("INSERT INTO pemusnahan_foto (id_pemusnahan, path, keterangan) VALUES (?, ?, ?)");
                $stmtFoto->bind_param('iss', $idPemusnahan, $uploadRes['path'], $ketFoto);
                $stmtFoto->execute();

                $konek->commit();

                // Kirim notifikasi ke semua L1 yang memenuhi syarat (bukan pengaju)
                $stmtL1Users = $konek->prepare("SELECT id FROM user WHERE peran_approval = 'l1' AND id != ?");
                $stmtL1Users->bind_param('i', $idUser);
                $stmtL1Users->execute();
                $resL1 = $stmtL1Users->get_result();
                while ($u = $resL1->fetch_assoc()) {
                    kirimNotifikasi($konek, (int) $u['id'], "Pengajuan pemusnahan baru (#$idPemusnahan) menunggu persetujuan L1 Anda.");
                }

                catatAktivitas("Mengajukan pemusnahan aset ID Barang: $idBarang (ID Pengajuan: $idPemusnahan)");
                echo "<script>alert('Pengajuan pemusnahan berhasil dikirim.'); window.location='detail.php?id=$idPemusnahan';</script>";
                exit();
            } catch (Throwable $ex) {
                $konek->rollback();
                $errors[] = 'Terjadi kesalahan saat menyimpan pengajuan.';
            }
        }
    }
}

$placeholders = implode(',', array_fill(0, count(KONDISI_BARANG_RUSAK), '?'));
$types = str_repeat('s', count(KONDISI_BARANG_RUSAK));
$params = KONDISI_BARANG_RUSAK;

$lokasiClause = '';
if ($batasiLokasi) {
    $lokasiClause = ' AND b.id_lokasi = ?';
    $types .= 'i';
    $params[] = $userLokasi;
}

$stmtList = $konek->prepare("
    SELECT b.id, b.no_register, b.merk, b.kondisi_barang, i.nama_inventaris
    FROM barang b
    JOIN inventaris i ON b.id_inventaris = i.id
    WHERE b.deleted_at IS NULL
      AND b.status_barang != 'Dimusnahkan'
      AND b.kondisi_barang IN ($placeholders)
      $lokasiClause
      AND b.id NOT IN (SELECT id_barang FROM pemusnahan WHERE status IN ('diajukan', 'disetujui_l1', 'disetujui_l2'))
    ORDER BY i.nama_inventaris ASC, b.no_register ASC
");
$stmtList->bind_param($types, ...$params);
$stmtList->execute();
$barangList = $stmtList->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Ajukan Pemusnahan Aset - SIMAMPAR-BB</title>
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
                <h1 class="h3 mb-4 text-gray-800">Ajukan Pemusnahan Aset</h1>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo e($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <?php echo csrfField(); ?>
                            <div class="form-group">
                                <label for="id_barang">Barang Rusak</label>
                                <select name="id_barang" id="id_barang" class="form-control" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php while ($b = $barangList->fetch_assoc()): ?>
                                        <option value="<?php echo (int) $b['id']; ?>">
                                            <?php echo e($b['nama_inventaris'] . ' - Reg ' . $b['no_register'] . ' (' . $b['merk'] . ') [' . $b['kondisi_barang'] . ']'); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="metode">Usulan Metode Pemusnahan</label>
                                <input type="text" name="metode" id="metode" class="form-control" placeholder="Contoh: Dibakar / Dihancurkan / Dilelang" required>
                            </div>
                            <div class="form-group">
                                <label for="alasan">Alasan Pemusnahan</label>
                                <textarea name="alasan" id="alasan" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="foto">Foto Kondisi Barang (JPG/PNG, maks 2 MB)</label>
                                <input type="file" name="foto" id="foto" class="form-control-file" accept=".jpg,.jpeg,.png" required>
                            </div>
                            <div class="form-group">
                                <label for="keterangan_foto">Keterangan Foto</label>
                                <input type="text" name="keterangan_foto" id="keterangan_foto" class="form-control" placeholder="Opsional">
                            </div>
                            <a href="pemusnahan.php" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../../template/footer.php'; ?>
</body>
</html>

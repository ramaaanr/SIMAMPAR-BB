<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
include '../../log_aktivitas.php';
requireRole(['admin']);

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $idBarang = isset($_POST['id_barang']) ? (int) $_POST['id_barang'] : 0;
    $namaKegiatan = trim($_POST['nama_kegiatan'] ?? '');
    $intervalHari = isset($_POST['interval_hari']) ? (int) $_POST['interval_hari'] : 0;
    $tglBerikutnya = trim($_POST['tanggal_berikutnya'] ?? '');
    $pj = trim($_POST['penanggung_jawab'] ?? '');

    if ($idBarang <= 0) $errors[] = 'Pilih unit barang.';
    if ($namaKegiatan === '') $errors[] = 'Nama kegiatan wajib diisi.';
    if ($intervalHari <= 0) $errors[] = 'Interval hari harus lebih dari 0.';
    if ($tglBerikutnya === '') $errors[] = 'Tanggal berikutnya wajib diisi.';
    if ($pj === '') $errors[] = 'Penanggung jawab wajib diisi.';

    if ($idBarang > 0) {
        $stmtBrg = $konek->prepare("SELECT id, status_barang, deleted_at FROM barang WHERE id = ? LIMIT 1");
        $stmtBrg->bind_param('i', $idBarang);
        $stmtBrg->execute();
        $brg = $stmtBrg->get_result()->fetch_assoc();
        if (!$brg || $brg['deleted_at'] !== null || $brg['status_barang'] === 'Dimusnahkan') {
            $errors[] = 'Barang tidak ditemukan, sudah dihapus, atau sudah dimusnahkan.';
        }
    }

    if (empty($errors)) {
        $stmt = $konek->prepare("INSERT INTO jadwal_maintenance (id_barang, nama_kegiatan, interval_hari, tanggal_berikutnya, penanggung_jawab, aktif) VALUES (?, ?, ?, ?, ?, 1)");
        $stmt->bind_param('isiss', $idBarang, $namaKegiatan, $intervalHari, $tglBerikutnya, $pj);
        if ($stmt->execute()) {
            catatAktivitas("Menambah jadwal maintenance: $namaKegiatan (ID Barang: $idBarang)");
            echo "<script>alert('Jadwal maintenance berhasil ditambahkan.'); window.location='jadwal.php';</script>";
            exit();
        }
        $errors[] = 'Gagal menyimpan jadwal maintenance.';
    }
}

$barangList = $konek->query("
    SELECT b.id, b.no_register, b.merk, i.nama_inventaris
    FROM barang b
    JOIN inventaris i ON b.id_inventaris = i.id
    WHERE b.deleted_at IS NULL AND b.status_barang != 'Dimusnahkan'
    ORDER BY i.nama_inventaris ASC, b.no_register ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tambah Jadwal Maintenance - SIMAMPAR-BB</title>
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
                <h1 class="h3 mb-4 text-gray-800">Tambah Jadwal Maintenance</h1>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="POST">
                            <?php echo csrfField(); ?>
                            <div class="form-group mb-3">
                                <label for="id_barang">Unit Barang</label>
                                <select name="id_barang" id="id_barang" class="form-control" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php while ($b = $barangList->fetch_assoc()): ?>
                                        <option value="<?php echo (int) $b['id']; ?>">
                                            <?php echo e($b['nama_inventaris'] . ' - Reg ' . $b['no_register'] . ' (' . $b['merk'] . ')'); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="nama_kegiatan">Nama Kegiatan</label>
                                <input type="text" name="nama_kegiatan" id="nama_kegiatan" class="form-control" placeholder="Contoh: Servis Rutin AC" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="interval_hari">Interval (Hari)</label>
                                <input type="number" name="interval_hari" id="interval_hari" class="form-control" min="1" value="30" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="tanggal_berikutnya">Tanggal Jadwal Berikutnya</label>
                                <input type="date" name="tanggal_berikutnya" id="tanggal_berikutnya" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="penanggung_jawab">Penanggung Jawab</label>
                                <input type="text" name="penanggung_jawab" id="penanggung_jawab" class="form-control" required>
                            </div>
                            <a href="jadwal.php" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../../template/footer.php'; ?>
</body>
</html>

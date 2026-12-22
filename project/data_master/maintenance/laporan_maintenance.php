<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
requireRole(['admin']);

$errors = [];
$jenis = $_GET['cetak'] ?? '';
$dariInspeksi = trim($_GET['dari_inspeksi'] ?? date('Y-m-01'));
$sampaiInspeksi = trim($_GET['sampai_inspeksi'] ?? date('Y-m-t'));
$dariKpi = trim($_GET['dari_kpi'] ?? date('Y-m-01'));
$sampaiKpi = trim($_GET['sampai_kpi'] ?? date('Y-m-t'));
$statusJadwal = trim($_GET['status_jadwal'] ?? 'semua');

if ($jenis === 'jadwal') {
    $allowedJadwal = ['semua', 'terlambat', 'h7', 'terjadwal'];
    if (!in_array($statusJadwal, $allowedJadwal, true)) {
        http_response_code(400);
        $errors[] = 'Status jadwal tidak valid.';
    } else {
        header('Location: ../../cetak_laporan/cetak_jadwal_maintenance.php?' . http_build_query(['status' => $statusJadwal]));
        exit();
    }
} elseif ($jenis === 'inspeksi') {
    $d = trim($_GET['dari'] ?? '');
    $s = trim($_GET['sampai'] ?? '');
    $dariInspeksi = $d;
    $sampaiInspeksi = $s;
    $err = validasiRentangTanggal($d, $s, true);
    if ($err !== null) {
        http_response_code(400);
        $errors[] = 'Laporan Realisasi Inspeksi: ' . $err;
    } else {
        header('Location: ../../cetak_laporan/cetak_inspeksi.php?' . http_build_query(['dari' => $d, 'sampai' => $s]));
        exit();
    }
} elseif ($jenis === 'kpi') {
    $d = trim($_GET['dari'] ?? '');
    $s = trim($_GET['sampai'] ?? '');
    $dariKpi = $d;
    $sampaiKpi = $s;
    $err = validasiRentangTanggal($d, $s, true);
    if ($err !== null) {
        http_response_code(400);
        $errors[] = 'Laporan Ringkasan KPI: ' . $err;
    } else {
        header('Location: ../../cetak_laporan/cetak_kpi.php?' . http_build_query(['dari' => $d, 'sampai' => $s]));
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Laporan Maintenance - SIMAMPAR-BB</title>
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
                <h1 class="h3 mb-4 text-gray-800">Data Laporan Maintenance</h1>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $er): ?>
                                <li><?php echo e($er); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <!-- Kartu 1: Jadwal Maintenance -->
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-primary shadow h-100">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Laporan Jadwal Maintenance</h6>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <p class="text-muted small">Posisi jadwal maintenance aktif per tanggal cetak beserta status keterlambatan.</p>
                                <form method="GET" action="laporan_maintenance.php" target="_blank" class="mt-auto">
                                    <input type="hidden" name="cetak" value="jadwal">
                                    <div class="form-group mb-3">
                                        <label for="status_jadwal">Filter Status</label>
                                        <select name="status_jadwal" id="status_jadwal" class="form-control form-control-sm">
                                            <option value="semua" <?php echo $statusJadwal === 'semua' ? 'selected' : ''; ?>>Semua Status Aktif</option>
                                            <option value="terlambat" <?php echo $statusJadwal === 'terlambat' ? 'selected' : ''; ?>>Terlambat</option>
                                            <option value="h7" <?php echo $statusJadwal === 'h7' ? 'selected' : ''; ?>>H-7 (Mendekati Jatuh Tempo)</option>
                                            <option value="terjadwal" <?php echo $statusJadwal === 'terjadwal' ? 'selected' : ''; ?>>Terjadwal (&gt; 7 Hari)</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                        <i class="fas fa-print"></i> Cetak Jadwal
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu 2: Realisasi Inspeksi -->
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-info shadow h-100">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-info">Laporan Realisasi Inspeksi</h6>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <p class="text-muted small">Daftar realisasi inspeksi, ketepatan waktu, rekap hasil, dan temuan checklist bukan baik.</p>
                                <form method="GET" action="laporan_maintenance.php" target="_blank" class="mt-auto">
                                    <input type="hidden" name="cetak" value="inspeksi">
                                    <div class="form-group mb-2">
                                        <label for="ins_dari">Periode Dari</label>
                                        <input type="date" name="dari" id="ins_dari" value="<?php echo e($dariInspeksi); ?>" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="ins_sampai">Periode Sampai</label>
                                        <input type="date" name="sampai" id="ins_sampai" value="<?php echo e($sampaiInspeksi); ?>" class="form-control form-control-sm" required>
                                    </div>
                                    <button type="submit" class="btn btn-info btn-sm w-100 text-white">
                                        <i class="fas fa-print"></i> Cetak Realisasi Inspeksi
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu 3: Ringkasan KPI -->
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-success shadow h-100">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-success">Laporan Ringkasan KPI</h6>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <p class="text-muted small">Ringkasan 3 indikator KPI beserta rumus perhitungan dan pembilang/penyebut.</p>
                                <form method="GET" action="laporan_maintenance.php" target="_blank" class="mt-auto">
                                    <input type="hidden" name="cetak" value="kpi">
                                    <div class="form-group mb-2">
                                        <label for="kpi_dari">Periode Dari</label>
                                        <input type="date" name="dari" id="kpi_dari" value="<?php echo e($dariKpi); ?>" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="kpi_sampai">Periode Sampai</label>
                                        <input type="date" name="sampai" id="kpi_sampai" value="<?php echo e($sampaiKpi); ?>" class="form-control form-control-sm" required>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-sm w-100">
                                        <i class="fas fa-print"></i> Cetak Ringkasan KPI
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../../template/footer.php'; ?>
</body>
</html>

<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
requireRole(['admin']);

$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-t');

// 1. Kepatuhan jadwal: inspeksi tepat/sebelum jadwal ÷ inspeksi jatuh tempo (termasuk belum dilaksanakan)
$stmtDone = $konek->prepare("
    SELECT COUNT(*) AS total_done,
           SUM(CASE WHEN tanggal_pelaksanaan <= tanggal_jadwal THEN 1 ELSE 0 END) AS tepat_waktu
    FROM inspeksi
    WHERE tanggal_jadwal BETWEEN ? AND ?
");
$stmtDone->bind_param('ss', $dari, $sampai);
$stmtDone->execute();
$resDone = $stmtDone->get_result()->fetch_assoc();
$totalDone = (int) ($resDone['total_done'] ?? 0);
$tepatWaktu = (int) ($resDone['tepat_waktu'] ?? 0);

$stmtDue = $konek->prepare("
    SELECT COUNT(*) AS belum_laksana
    FROM jadwal_maintenance j
    JOIN barang b ON j.id_barang = b.id
    WHERE j.aktif = 1
      AND b.deleted_at IS NULL
      AND b.status_barang != 'Dimusnahkan'
      AND j.tanggal_berikutnya BETWEEN ? AND ?
      AND j.tanggal_berikutnya <= CURDATE()
");
$stmtDue->bind_param('ss', $dari, $sampai);
$stmtDue->execute();
$belumLaksana = (int) ($stmtDue->get_result()->fetch_assoc()['belum_laksana'] ?? 0);

$penyebutKepatuhan = $totalDone + $belumLaksana;
$nilaiKepatuhan = $penyebutKepatuhan > 0
    ? number_format(($tepatWaktu / $penyebutKepatuhan) * 100, 1) . '% (' . $tepatWaktu . '/' . $penyebutKepatuhan . ')'
    : 'tidak ada data';

// 2. Rata-rata lama perbaikan: AVG(tgl_selesai - tgl_mulai) untuk perbaikan selesai dalam periode
$stmtPerb = $konek->prepare("
    SELECT COUNT(*) AS jml, AVG(DATEDIFF(tgl_selesai, tgl_mulai)) AS rata_hari
    FROM perbaikan_aset
    WHERE tgl_selesai IS NOT NULL AND tgl_selesai BETWEEN ? AND ?
");
$stmtPerb->bind_param('ss', $dari, $sampai);
$stmtPerb->execute();
$resPerb = $stmtPerb->get_result()->fetch_assoc();
$jmlPerb = (int) ($resPerb['jml'] ?? 0);
$nilaiLamaPerbaikan = $jmlPerb > 0
    ? number_format((float) $resPerb['rata_hari'], 1) . ' hari (' . $jmlPerb . ' perbaikan)'
    : 'tidak ada data';

// 3. Persentase aset baik (kondisi saat ini, tanpa filter periode)
$resAset = $konek->query("
    SELECT COUNT(*) AS total_aktif,
           SUM(CASE WHEN kondisi_barang = 'B' THEN 1 ELSE 0 END) AS total_baik
    FROM barang
    WHERE deleted_at IS NULL AND status_barang = 'Aktif'
")->fetch_assoc();
$totalAktif = (int) ($resAset['total_aktif'] ?? 0);
$totalBaik = (int) ($resAset['total_baik'] ?? 0);
$nilaiAsetBaik = $totalAktif > 0
    ? number_format(($totalBaik / $totalAktif) * 100, 1) . '% (' . $totalBaik . '/' . $totalAktif . ')'
    : 'tidak ada data';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>KPI Maintenance & Aset - SIMAMPAR-BB</title>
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
                    <h1 class="h3 mb-0 text-gray-800">KPI Maintenance & Aset</h1>
                    <a href="jadwal.php" class="btn btn-secondary btn-sm">Kembali ke Jadwal</a>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label>Periode Dari</label>
                                <input type="date" name="dari" value="<?php echo e($dari); ?>" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>Periode Sampai</label>
                                <input type="date" name="sampai" value="<?php echo e($sampai); ?>" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">Terapkan Filter</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Kepatuhan Jadwal</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($nilaiKepatuhan); ?></div>
                                <small class="text-muted">Inspeksi tepat/sebelum jadwal ÷ jatuh tempo</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Rata-rata Lama Perbaikan</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($nilaiLamaPerbaikan); ?></div>
                                <small class="text-muted">Rata-rata (tgl_selesai - tgl_mulai)</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Persentase Aset Baik</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($nilaiAsetBaik); ?></div>
                                <small class="text-muted">Kondisi saat ini (tanpa filter periode)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../../template/footer.php'; ?>
</body>
</html>

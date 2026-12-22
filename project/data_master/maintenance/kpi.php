<?php
include '../../setting/koneksi.php';
include '../../setting/keamanan.php';
include '../../setting/kpi.php';
requireRole(['admin']);

$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-t');

$kpi = hitungKpiMaintenance($konek, $dari, $sampai);
$nilaiKepatuhan = $kpi['kepatuhan_jadwal']['nilai_teks'];
$nilaiLamaPerbaikan = $kpi['rata_lama_perbaikan']['nilai_teks'];
$nilaiAsetBaik = $kpi['persentase_aset_baik']['nilai_teks'];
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

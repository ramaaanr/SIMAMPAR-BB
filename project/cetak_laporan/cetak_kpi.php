<?php
include '../setting/koneksi.php';
include '../setting/keamanan.php';
include '../setting/aturan.php';
include '../setting/kpi.php';
include '../log_aktivitas.php';
requireRole(['admin'], '../login/halaman_login.php');

$dari = trim($_GET['dari'] ?? '');
$sampai = trim($_GET['sampai'] ?? '');

$errTanggal = validasiRentangTanggal($dari, $sampai, true);
if ($errTanggal !== null) {
    http_response_code(400);
    die(e($errTanggal));
}

$kpi = hitungKpiMaintenance($konek, $dari, $sampai);

catatAktivitas("Mencetak Laporan Ringkasan KPI Maintenance ($dari s.d. $sampai)");
$userInfo = getUserInfo($konek, (int) $_SESSION['id_user']);
$namaPencetak = $userInfo['nama'] ?? ($_SESSION['nama'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Ringkasan KPI Maintenance</title>
    <link rel="stylesheet" href="../template/laporan_cetak.css">
</head>
<body>
<div class="print-toolbar no-print">
    <div>
        <strong>Pratinjau Cetak:</strong> Laporan Ringkasan KPI Maintenance
    </div>
    <div>
        <button type="button" class="btn-cetak" onclick="window.print()">Cetak Ulang</button>
        <button type="button" class="btn-tutup" onclick="window.close()">Tutup</button>
    </div>
</div>

<?php include '../template/laporan_kop.php'; ?>

<div class="judul-laporan">
    <h3>LAPORAN RINGKASAN KPI MAINTENANCE &amp; ASET</h3>
    <p class="subjudul">Periode: <?php echo e(tglIndo($dari)); ?> s.d. <?php echo e(tglIndo($sampai)); ?></p>
</div>

<table class="demo">
    <thead>
        <tr>
            <th>No</th>
            <th>Indikator KPI</th>
            <th>Nilai</th>
            <th>Pembilang / Penyebut</th>
            <th>Rumus Perhitungan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($kpi as $item): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td class="text-left"><strong><?php echo e($item['nama']); ?></strong></td>
                <td><strong><?php echo e($item['nilai_teks']); ?></strong></td>
                <td><?php echo (int) $item['pembilang']; ?> / <?php echo (int) $item['penyebut']; ?></td>
                <td class="text-left"><?php echo e($item['rumus']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="ringkasan-box">
    <p><strong>Catatan:</strong> Indikator <em>Persentase Aset Baik</em> dihitung berdasarkan kondisi barang aktif saat dokumen dicetak (<?php echo e(tglIndo(date('Y-m-d'))); ?>), bukan berdasarkan filter periode.</p>
</div>

<?php include '../template/laporan_ttd.php'; ?>

<div class="print-footer">
    <span>Dicetak oleh <?php echo e($namaPencetak); ?> pada <?php echo e(tglIndo(date('Y-m-d')) . ' ' . date('H:i')); ?></span>
    <span>SIMAMPAR-BB</span>
</div>

<script>
window.addEventListener('load', function () {
    window.print();
});
</script>
</body>
</html>

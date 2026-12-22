<?php
include '../setting/koneksi.php';
include '../setting/keamanan.php';
include '../setting/aturan.php';
include '../log_aktivitas.php';
requireRole(['admin'], '../login/halaman_login.php');

$statusFilter = trim($_GET['status'] ?? 'semua');
$allowedStatus = ['semua', 'terlambat', 'h7', 'terjadwal'];
if (!in_array($statusFilter, $allowedStatus, true)) {
    http_response_code(400);
    die('Parameter status jadwal tidak valid.');
}

$sql = "
    SELECT j.*,
           b.no_register, b.merk,
           i.nama_inventaris,
           DATEDIFF(j.tanggal_berikutnya, CURDATE()) AS sisa_hari
    FROM jadwal_maintenance j
    JOIN barang b ON j.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    WHERE j.aktif = 1
      AND b.deleted_at IS NULL
      AND b.status_barang != 'Dimusnahkan'
";

if ($statusFilter === 'terlambat') {
    $sql .= " AND DATEDIFF(j.tanggal_berikutnya, CURDATE()) < 0";
} elseif ($statusFilter === 'h7') {
    $sql .= " AND DATEDIFF(j.tanggal_berikutnya, CURDATE()) BETWEEN 0 AND 7";
} elseif ($statusFilter === 'terjadwal') {
    $sql .= " AND DATEDIFF(j.tanggal_berikutnya, CURDATE()) > 7";
}

$sql .= " ORDER BY j.tanggal_berikutnya ASC, j.id ASC";

$stmt = $konek->prepare($sql);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$rekap = [
    'Terlambat' => 0,
    'H-7'       => 0,
    'Terjadwal' => 0,
];
foreach ($rows as $r) {
    $sisa = (int) $r['sisa_hari'];
    if ($sisa < 0) {
        $rekap['Terlambat']++;
    } elseif ($sisa <= 7) {
        $rekap['H-7']++;
    } else {
        $rekap['Terjadwal']++;
    }
}

$labelStatus = [
    'semua'     => 'Semua Status Aktif',
    'terlambat' => 'Terlambat',
    'h7'        => 'Mendekati Jatuh Tempo (H-7)',
    'terjadwal' => 'Terjadwal (> 7 Hari)',
][$statusFilter];

catatAktivitas("Mencetak Laporan Jadwal Maintenance (Status: $statusFilter)");
$userInfo = getUserInfo($konek, (int) $_SESSION['id_user']);
$namaPencetak = $userInfo['nama'] ?? ($_SESSION['nama'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Jadwal Maintenance</title>
    <link rel="stylesheet" href="../template/laporan_cetak.css">
</head>
<body>
<div class="print-toolbar no-print">
    <div>
        <strong>Pratinjau Cetak:</strong> Laporan Jadwal Maintenance
    </div>
    <div>
        <button type="button" class="btn-cetak" onclick="window.print()">Cetak Ulang</button>
        <button type="button" class="btn-tutup" onclick="window.close()">Tutup</button>
    </div>
</div>

<?php include '../template/laporan_kop.php'; ?>

<div class="judul-laporan">
    <h3>LAPORAN JADWAL MAINTENANCE</h3>
    <p class="subjudul">Posisi per tanggal <?php echo e(tglIndo(date('Y-m-d'))); ?> | Filter: <?php echo e($labelStatus); ?></p>
</div>

<table class="demo">
    <thead>
        <tr>
            <th>No</th>
            <th>Aset</th>
            <th>No. Register</th>
            <th>Kegiatan</th>
            <th>Interval</th>
            <th>Tanggal Berikutnya</th>
            <th>Penanggung Jawab</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr>
                <td colspan="8">Tidak ada data pada periode ini.</td>
            </tr>
        <?php else: ?>
            <?php $no = 1; foreach ($rows as $r): ?>
                <?php
                $sisa = (int) $r['sisa_hari'];
                if ($sisa < 0) {
                    $statusTeks = 'Terlambat ' . abs($sisa) . ' hari';
                } elseif ($sisa === 0) {
                    $statusTeks = 'H-0 (Hari ini)';
                } elseif ($sisa <= 7) {
                    $statusTeks = 'H-' . $sisa;
                } else {
                    $statusTeks = 'Terjadwal';
                }
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td class="text-left"><?php echo e($r['nama_inventaris'] . ' (' . $r['merk'] . ')'); ?></td>
                    <td><?php echo e($r['no_register']); ?></td>
                    <td class="text-left"><?php echo e($r['nama_kegiatan']); ?></td>
                    <td><?php echo (int) $r['interval_hari']; ?> hari</td>
                    <td><?php echo e(tglIndo($r['tanggal_berikutnya'])); ?></td>
                    <td class="text-left"><?php echo e($r['penanggung_jawab']); ?></td>
                    <td><?php echo e($statusTeks); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="ringkasan-box">
    <h4>Ringkasan Status Jadwal</h4>
    <table class="demo" style="width: auto; min-width: 300px;">
        <thead>
            <tr>
                <th>Status</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rekap as $k => $v): ?>
                <tr>
                    <td class="text-left"><?php echo e($k); ?></td>
                    <td><?php echo (int) $v; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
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

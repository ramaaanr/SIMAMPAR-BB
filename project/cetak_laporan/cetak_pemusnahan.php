<?php
include '../setting/koneksi.php';
include '../setting/keamanan.php';
include '../setting/aturan.php';
include '../log_aktivitas.php';
requireLogin('../login/halaman_login.php');

$idUser = (int) $_SESSION['id_user'];
$userInfo = getUserInfo($konek, $idUser);
$lihatSemua = ($userInfo && $userInfo['level'] === 'admin')
    || in_array($userInfo['peran_approval'] ?? null, ['l1', 'l2'], true);

$dari = trim($_GET['dari'] ?? '');
$sampai = trim($_GET['sampai'] ?? '');
$statusFilter = trim($_GET['status'] ?? 'dimusnahkan');

$allowedStatus = ['dimusnahkan', 'diajukan', 'disetujui_l1', 'disetujui_l2', 'ditolak', 'semua'];
if (!in_array($statusFilter, $allowedStatus, true)) {
    http_response_code(400);
    die('Parameter status tidak valid.');
}

$errTanggal = validasiRentangTanggal($dari, $sampai, false);
if ($errTanggal !== null) {
    http_response_code(400);
    die(e($errTanggal));
}

$tampilkanKolomStatus = ($statusFilter !== 'dimusnahkan');

$sql = "
    SELECT p.*,
           b.no_register, b.merk, b.tgl_perolehan, b.harga_perolehan, b.deleted_at,
           i.kode_inventaris, i.nama_inventaris,
           u.nama AS nama_pengaju
    FROM pemusnahan p
    JOIN barang b ON p.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    JOIN user u ON p.diajukan_oleh = u.id
    WHERE 1=1
";
$types = '';
$params = [];

if (!$lihatSemua) {
    $sql .= " AND p.diajukan_oleh = ?";
    $types .= 'i';
    $params[] = $idUser;
}

if ($statusFilter !== 'semua') {
    $sql .= " AND p.status = ?";
    $types .= 's';
    $params[] = $statusFilter;
}

if ($dari !== '' && $sampai !== '') {
    $sql .= " AND COALESCE(p.tanggal_pemusnahan, DATE(p.created_at)) BETWEEN ? AND ?";
    $types .= 'ss';
    $params[] = $dari;
    $params[] = $sampai;
}

$sql .= " ORDER BY COALESCE(p.tanggal_pemusnahan, DATE(p.created_at)) ASC, p.id ASC";

$stmt = $konek->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$totalHarga = 0.0;
$rekapStatus = [];
foreach ($rows as $r) {
    $totalHarga += (float) ($r['harga_perolehan'] ?? 0);
    $st = $r['status'];
    $rekapStatus[$st] = ($rekapStatus[$st] ?? 0) + 1;
}

$labelPeriode = ($dari !== '' && $sampai !== '')
    ? 'Periode: ' . tglIndo($dari) . ' s.d. ' . tglIndo($sampai)
    : 'Semua Periode';

$labelStatus = $statusFilter === 'semua'
    ? 'Semua Status'
    : ucwords(str_replace('_', ' ', $statusFilter));

catatAktivitas("Mencetak Laporan Pemusnahan Aset ($labelPeriode, Status: $statusFilter)");
$namaPencetak = $userInfo['nama'] ?? ($_SESSION['nama'] ?? 'Pengguna');
$totalKolom = $tampilkanKolomStatus ? 13 : 12;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pemusnahan Aset</title>
    <link rel="stylesheet" href="../template/laporan_cetak.css">
    <style>@page { size: A4 landscape; margin: 12mm; }</style>
</head>
<body class="landscape">
<div class="print-toolbar no-print">
    <div>
        <strong>Pratinjau Cetak:</strong> Laporan Pemusnahan Aset
    </div>
    <div>
        <button type="button" class="btn-cetak" onclick="window.print()">Cetak Ulang</button>
        <button type="button" class="btn-tutup" onclick="window.close()">Tutup</button>
    </div>
</div>

<?php include '../template/laporan_kop.php'; ?>

<div class="judul-laporan">
    <h3>LAPORAN PEMUSNAHAN ASET</h3>
    <p class="subjudul"><?php echo e($labelPeriode); ?> | Status: <?php echo e($labelStatus); ?></p>
</div>

<table class="demo">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Inventaris</th>
            <th>Nama Inventaris</th>
            <th>No. Register</th>
            <th>Merk</th>
            <th>Tahun Perolehan</th>
            <th>Harga Perolehan</th>
            <th>Alasan</th>
            <th>Metode</th>
            <th>No. Keputusan</th>
            <th>No. BA</th>
            <th>Tgl Pemusnahan</th>
            <?php if ($tampilkanKolomStatus): ?>
                <th>Status</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr>
                <td colspan="<?php echo $totalKolom; ?>">Tidak ada data pada periode ini.</td>
            </tr>
        <?php else: ?>
            <?php $no = 1; foreach ($rows as $r): ?>
                <?php
                $tahunPerolehan = !empty($r['tgl_perolehan']) ? substr((string) $r['tgl_perolehan'], 0, 4) : '-';
                $harga = (float) ($r['harga_perolehan'] ?? 0);
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo e($r['kode_inventaris']); ?></td>
                    <td class="text-left"><?php echo e($r['nama_inventaris']); ?></td>
                    <td><?php echo e($r['no_register']); ?></td>
                    <td><?php echo e($r['merk']); ?></td>
                    <td><?php echo e($tahunPerolehan); ?></td>
                    <td class="text-right">Rp <?php echo number_format($harga, 0, ',', '.'); ?></td>
                    <td class="text-left"><?php echo e($r['alasan']); ?></td>
                    <td class="text-left"><?php echo e($r['metode']); ?></td>
                    <td><?php echo e($r['nomor_keputusan'] ?: '-'); ?></td>
                    <td><?php echo e($r['nomor_ba'] ?: '-'); ?></td>
                    <td><?php echo e(!empty($r['tanggal_pemusnahan']) ? tglIndo($r['tanggal_pemusnahan']) : '-'); ?></td>
                    <?php if ($tampilkanKolomStatus): ?>
                        <td><?php echo e(strtoupper(str_replace('_', ' ', $r['status']))); ?></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="6" class="text-right"><strong>Total Harga Perolehan</strong></td>
            <td class="text-right"><strong>Rp <?php echo number_format($totalHarga, 0, ',', '.'); ?></strong></td>
            <td colspan="<?php echo $totalKolom - 7; ?>"></td>
        </tr>
    </tfoot>
</table>

<div class="ringkasan-box">
    <h4>Ringkasan Jumlah per Status</h4>
    <?php if (empty($rekapStatus)): ?>
        <p>Total data: 0</p>
    <?php else: ?>
        <table class="demo" style="width: auto; min-width: 320px;">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rekapStatus as $stKey => $jml): ?>
                    <tr>
                        <td class="text-left"><?php echo e(strtoupper(str_replace('_', ' ', $stKey))); ?></td>
                        <td><?php echo (int) $jml; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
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

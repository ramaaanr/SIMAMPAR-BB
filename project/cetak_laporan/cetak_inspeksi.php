<?php
include '../setting/koneksi.php';
include '../setting/keamanan.php';
include '../setting/aturan.php';
include '../log_aktivitas.php';
requireRole(['admin'], '../login/halaman_login.php');

$dari = trim($_GET['dari'] ?? '');
$sampai = trim($_GET['sampai'] ?? '');

$errTanggal = validasiRentangTanggal($dari, $sampai, true);
if ($errTanggal !== null) {
    http_response_code(400);
    die(e($errTanggal));
}

$stmt = $konek->prepare("
    SELECT ins.*,
           DATEDIFF(ins.tanggal_pelaksanaan, ins.tanggal_jadwal) AS selisih_hari,
           j.nama_kegiatan,
           b.no_register, b.merk,
           i.nama_inventaris,
           u.nama AS nama_petugas
    FROM inspeksi ins
    JOIN jadwal_maintenance j ON ins.id_jadwal = j.id
    JOIN barang b ON j.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    JOIN user u ON ins.id_petugas = u.id
    WHERE ins.tanggal_pelaksanaan BETWEEN ? AND ?
    ORDER BY ins.tanggal_pelaksanaan ASC, ins.id ASC
");
$stmt->bind_param('ss', $dari, $sampai);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$rekapHasil = [
    'baik'            => 0,
    'perlu_perbaikan' => 0,
    'rusak'           => 0,
];
foreach ($rows as $r) {
    $h = $r['hasil'];
    if (isset($rekapHasil[$h])) {
        $rekapHasil[$h]++;
    }
}

$stmtTemuan = $konek->prepare("
    SELECT d.uraian_item, d.kondisi, d.catatan,
           ins.tanggal_pelaksanaan,
           j.nama_kegiatan,
           b.no_register,
           i.nama_inventaris
    FROM inspeksi_detail d
    JOIN inspeksi ins ON d.id_inspeksi = ins.id
    JOIN jadwal_maintenance j ON ins.id_jadwal = j.id
    JOIN barang b ON j.id_barang = b.id
    JOIN inventaris i ON b.id_inventaris = i.id
    WHERE ins.tanggal_pelaksanaan BETWEEN ? AND ?
      AND d.kondisi != 'baik'
    ORDER BY ins.tanggal_pelaksanaan ASC, d.id ASC
");
$stmtTemuan->bind_param('ss', $dari, $sampai);
$stmtTemuan->execute();
$temuanRows = $stmtTemuan->get_result()->fetch_all(MYSQLI_ASSOC);

catatAktivitas("Mencetak Laporan Realisasi Inspeksi ($dari s.d. $sampai)");
$userInfo = getUserInfo($konek, (int) $_SESSION['id_user']);
$namaPencetak = $userInfo['nama'] ?? ($_SESSION['nama'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Realisasi Inspeksi</title>
    <link rel="stylesheet" href="../template/laporan_cetak.css">
    <style>@page { size: A4 landscape; margin: 12mm; }</style>
</head>
<body class="landscape">
<div class="print-toolbar no-print">
    <div>
        <strong>Pratinjau Cetak:</strong> Laporan Realisasi Inspeksi
    </div>
    <div>
        <button type="button" class="btn-cetak" onclick="window.print()">Cetak Ulang</button>
        <button type="button" class="btn-tutup" onclick="window.close()">Tutup</button>
    </div>
</div>

<?php include '../template/laporan_kop.php'; ?>

<div class="judul-laporan">
    <h3>LAPORAN REALISASI INSPEKSI MAINTENANCE</h3>
    <p class="subjudul">Periode: <?php echo e(tglIndo($dari)); ?> s.d. <?php echo e(tglIndo($sampai)); ?></p>
</div>

<table class="demo">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal Jadwal</th>
            <th>Tanggal Pelaksanaan</th>
            <th>Ketepatan</th>
            <th>Aset &amp; Kegiatan</th>
            <th>Petugas</th>
            <th>Hasil</th>
            <th>Catatan</th>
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
                $selisih = (int) $r['selisih_hari'];
                if ($selisih === 0) {
                    $ketepatan = 'Tepat waktu (0 hr)';
                } elseif ($selisih < 0) {
                    $ketepatan = 'Lebih cepat ' . abs($selisih) . ' hr';
                } else {
                    $ketepatan = 'Terlambat ' . $selisih . ' hr';
                }
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo e(tglIndo($r['tanggal_jadwal'])); ?></td>
                    <td><?php echo e(tglIndo($r['tanggal_pelaksanaan'])); ?></td>
                    <td><?php echo e($ketepatan); ?></td>
                    <td class="text-left">
                        <?php echo e($r['nama_inventaris'] . ' - Reg ' . $r['no_register'] . ' (' . $r['merk'] . ')'); ?><br>
                        <small><?php echo e($r['nama_kegiatan']); ?></small>
                    </td>
                    <td class="text-left"><?php echo e($r['nama_petugas']); ?></td>
                    <td><?php echo e(strtoupper(str_replace('_', ' ', $r['hasil']))); ?></td>
                    <td class="text-left"><?php echo e($r['catatan'] ?: '-'); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="ringkasan-box">
    <h4>Rekapitulasi Hasil Inspeksi</h4>
    <table class="demo" style="width: auto; min-width: 300px;">
        <thead>
            <tr>
                <th>Hasil</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-left">Baik</td>
                <td><?php echo (int) $rekapHasil['baik']; ?></td>
            </tr>
            <tr>
                <td class="text-left">Perlu Perbaikan</td>
                <td><?php echo (int) $rekapHasil['perlu_perbaikan']; ?></td>
            </tr>
            <tr>
                <td class="text-left">Rusak</td>
                <td><?php echo (int) $rekapHasil['rusak']; ?></td>
            </tr>
        </tbody>
    </table>
</div>

<div class="ringkasan-box">
    <h4>Temuan Checklist (Kondisi Bukan Baik)</h4>
    <table class="demo">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Pelaksanaan</th>
                <th>Aset &amp; Kegiatan</th>
                <th>Item Checklist</th>
                <th>Kondisi</th>
                <th>Catatan Temuan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($temuanRows)): ?>
                <tr>
                    <td colspan="6">Tidak ada temuan pada periode ini.</td>
                </tr>
            <?php else: ?>
                <?php $nt = 1; foreach ($temuanRows as $t): ?>
                    <tr>
                        <td><?php echo $nt++; ?></td>
                        <td><?php echo e(tglIndo($t['tanggal_pelaksanaan'])); ?></td>
                        <td class="text-left"><?php echo e($t['nama_inventaris'] . ' (Reg ' . $t['no_register'] . ') - ' . $t['nama_kegiatan']); ?></td>
                        <td class="text-left"><?php echo e($t['uraian_item']); ?></td>
                        <td><?php echo e(strtoupper(str_replace('_', ' ', $t['kondisi']))); ?></td>
                        <td class="text-left"><?php echo e($t['catatan'] ?: '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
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

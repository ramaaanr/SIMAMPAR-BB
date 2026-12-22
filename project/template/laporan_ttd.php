<?php
/**
 * Partial blok tanda tangan resmi laporan cetak.
 * Membutuhkan $konek (mysqli), setting/aturan.php, dan setting/keamanan.php (e(), tglIndo()).
 */
$ambilPejabatAktif = static function (mysqli $db, string $namaJabatan): ?array {
    $stmt = $db->prepare("SELECT nama_jabatan, nama_pejabat, nik FROM jabatan WHERE nama_jabatan = ? AND status = 'Aktif' LIMIT 1");
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param('s', $namaJabatan);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row ?: null;
};

$pejabatKetatausahaan = $ambilPejabatAktif($konek, 'Kepala Bidang Ketatausahaan');
$pejabatDirektur      = $ambilPejabatAktif($konek, 'Direktur');
$bendaharaBarang      = $ambilPejabatAktif($konek, 'Bendahara Barang');

$jabatanKosong = [];
if (!$pejabatKetatausahaan) {
    $jabatanKosong[] = 'Kepala Bidang Ketatausahaan';
}
if (!$pejabatDirektur) {
    $jabatanKosong[] = 'Direktur';
}
if (!$bendaharaBarang) {
    $jabatanKosong[] = 'Bendahara Barang';
}
?>

<?php if (!empty($jabatanKosong)): ?>
    <div class="no-print alert-pejabat">
        <strong>Peringatan:</strong> Pejabat aktif untuk jabatan
        <em><?php echo e(implode(', ', $jabatanKosong)); ?></em>
        belum tersedia di data jabatan. Dokumen dicetak dengan garis kosong untuk tanda tangan manual.
    </div>
<?php endif; ?>

<div class="ttd-footer">
    <table width="100%">
        <tr>
            <td class="ttd-col">
                <p><strong>Menyetujui,</strong></p>
                <p><strong><?php echo e($pejabatKetatausahaan['nama_jabatan'] ?? 'Kepala Bidang Ketatausahaan'); ?></strong></p>
                <div class="ttd-space"></div>
                <?php if ($pejabatKetatausahaan): ?>
                    <p><u><strong><?php echo e(strtoupper($pejabatKetatausahaan['nama_pejabat'])); ?></strong></u></p>
                    <p>NIK. <?php echo e($pejabatKetatausahaan['nik']); ?></p>
                <?php else: ?>
                    <p class="ttd-garis">&nbsp;</p>
                    <p>NIK. ................................</p>
                <?php endif; ?>
            </td>
            <td class="ttd-col">
                <p>&nbsp;</p>
                <p><strong><?php echo e($pejabatDirektur['nama_jabatan'] ?? 'Direktur'); ?></strong></p>
                <div class="ttd-space"></div>
                <?php if ($pejabatDirektur): ?>
                    <p><u><strong><?php echo e(strtoupper($pejabatDirektur['nama_pejabat'])); ?></strong></u></p>
                    <p>NIK. <?php echo e($pejabatDirektur['nik']); ?></p>
                <?php else: ?>
                    <p class="ttd-garis">&nbsp;</p>
                    <p>NIK. ................................</p>
                <?php endif; ?>
            </td>
            <td class="ttd-col">
                <p><strong><?php echo e(INSTANSI_KOTA_TTD); ?>, <?php echo e(tglIndo(date('Y-m-d'))); ?></strong></p>
                <p><strong>Pembuat,</strong></p>
                <p><strong><?php echo e($bendaharaBarang['nama_jabatan'] ?? 'Bendahara Barang'); ?></strong></p>
                <div class="ttd-space"></div>
                <?php if ($bendaharaBarang): ?>
                    <p><u><strong><?php echo e(strtoupper($bendaharaBarang['nama_pejabat'])); ?></strong></u></p>
                    <p>NIK. <?php echo e($bendaharaBarang['nik']); ?></p>
                <?php else: ?>
                    <p class="ttd-garis">&nbsp;</p>
                    <p>NIK. ................................</p>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</div>

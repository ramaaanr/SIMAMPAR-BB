<?php
/**
 * Partial kop surat resmi laporan cetak.
 * Membutuhkan setting/aturan.php dan fungsi e() dari setting/keamanan.php.
 */
$kopImgBase = $kopImgBase ?? '../img';
?>
<div class="kop-surat">
    <img src="<?php echo e($kopImgBase); ?>/logo-perumda.png" alt="Logo Perusahaan" class="logo-kiri">
    <div class="judul">
        <h2><?php echo e(INSTANSI_NAMA); ?><br><?php echo e(INSTANSI_SUBNAMA); ?></h2>
        <p>
            <i><?php echo e(INSTANSI_DAERAH); ?></i><br>
            <i><?php echo e(INSTANSI_ALAMAT); ?></i><br>
            <i><?php echo e(INSTANSI_TELEPON); ?></i>
        </p>
    </div>
    <img src="<?php echo e($kopImgBase); ?>/logo-kab-banjar.png" alt="Logo Kabupaten" class="logo-kanan">
</div>
<div class="line"></div>

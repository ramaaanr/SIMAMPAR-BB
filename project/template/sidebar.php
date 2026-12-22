<!-- Custom styles for this template-->
<link href="css/sb-admin-2.min.css" rel="stylesheet">

<?php
function isActive($pageName) {
    return basename($_SERVER['PHP_SELF']) == $pageName ? 'active' : '';
}

$currentPage = basename($_SERVER['PHP_SELF']);

// Untuk collapse menu
$isAset = in_array($currentPage, ['aset_tetap.php', 'aset_berjalan.php', 'perbaikan_aset.php', 'pemusnahan.php', 'ajukan.php', 'detail.php', 'jadwal.php', 'tambah_jadwal.php', 'checklist.php', 'inspeksi.php', 'riwayat_inspeksi.php', 'kpi.php']);
$isLaporanAdmin = in_array($currentPage, [
    'cetak_buku_induk_inventaris.php', 'cetak_barang_inventaris.php', 'cetak_barang.php',
    'cetak_barang_aktif.php', 'cetak_barang_nonaktif.php', 'kir.php', 'cetak_tanah.php',
    'cetak_bangunan.php', 'cetak_riwayat_bangunan.php', 'cetak_pengajuan.php',
    'laporan_pemusnahan.php', 'laporan_maintenance.php'
]);
$isLaporanUser = in_array($currentPage, ['kir_user.php', 'cetak_pengajuan_user.php', 'laporan_pemusnahan.php']);
?>

<ul class="navbar-nav bg-gradient-custom sidebar sidebar-dark accordion " id="accordionSidebar">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" 
        href=" <?php 
            if ($_SESSION['level'] == 'admin') {
                echo '../../dashboard_admin.php';
            } elseif ($_SESSION['level'] == 'user') {
                echo '../../dashboard_user.php'; // ganti dengan halaman user jika berbeda
            } 
            ?> ">

            <div class="sidebar-brand-icon ">
                <img src="../../img/logo-perumda.png" alt="Logo" width="80" height="80" class="mt-3" id="sidebar-logo">
            </div>

            <div class="sidebar-brand-text text-custom1 mt-3">DATA INVENTARIS</div>
            <!-- <div class="sidebar-brand-text mx-1">EVOLUTION STORE BJB</div> -->
        </a>
    <!-- Divider -->
    <hr class="sidebar-divider my-3">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item <?php echo isActive('index.php'); ?>">
        <a class="nav-link" href="../../index.php">
            <i class="fas fa-fw fa-home"></i>
            <span>Beranda</span></a>
    </li>

    <!-- Pengecekan Level User ADMIN -->
    <?php if ($_SESSION['level'] == 'admin'): ?>
        <!-- Admin Items -->
    <li class="nav-item <?php echo isActive('data_divisi.php'); ?>">
        <a class="nav-link" href="../../data_master/data_divisi/data_divisi.php">
            <i class="fas fa-fw fa-building"></i>
            <span>Divisi</span></a>
    </li>

    <li class="nav-item <?php echo isActive('data_jabatan.php'); ?>">
        <a class="nav-link" href="../../data_master/data_jabatan/data_jabatan.php">
            <i class="fas fa-fw fa-users"></i>
            <span>Data Pejabat</span></a>
    </li>

    <li class="nav-item <?php echo isActive('data_lokasi.php'); ?>">
        <a class="nav-link" href="../../data_master/data_lokasi/data_lokasi.php">
            <i class="fas fa-fw fa-map-marker-alt"></i>
            <span>Lokasi</span></a>
    </li>

    <li class="nav-item <?php echo isActive('data_kode.php'); ?>">
        <a class="nav-link" href="../../data_master/data_kode/data_kode.php">
            <i class="fas fa-fw fa-list-ol"></i>
            <span>Kode Inventaris</span></a>
    </li>

    <li class="nav-item">
    <a class="nav-link <?php echo $isAset ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseAset"
        aria-expanded="<?php echo $isAset ? 'true' : 'false'; ?>" aria-controls="collapseAset">
        <i class="fas fa-fw fa-file"></i>
        <span>Data Aset</span>
    </a>
    <div id="collapseAset" class="collapse <?php echo $isAset ? 'show' : ''; ?>" aria-labelledby="headingTwo"
        data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item <?php echo isActive('aset_tetap.php'); ?>" href="../../data_master/data_aset/aset_tetap.php">Aset Tetap</a>
            <a class="collapse-item <?php echo isActive('aset_berjalan.php'); ?>" href="../../data_master/data_aset/aset_berjalan.php">Aset Berjalan</a>
            <a class="collapse-item <?php echo isActive('perbaikan_aset.php'); ?>" href="../../data_master/data_aset/perbaikan_aset.php">Perbaikan Aset</a>
            <a class="collapse-item <?php echo isActive('pemusnahan.php'); ?>" href="../../data_master/pemusnahan/pemusnahan.php">Pemusnahan Aset</a>
            <a class="collapse-item <?php echo isActive('jadwal.php'); ?>" href="../../data_master/maintenance/jadwal.php">Maintenance Berkala</a>
            <a class="collapse-item <?php echo isActive('kpi.php'); ?>" href="../../data_master/maintenance/kpi.php">KPI Maintenance</a>
        </div>
    </div>
</li>

    <li class="nav-item <?php echo isActive('data_barang.php'); ?>">
        <a class="nav-link" href="../../data_master/data_barang/data_barang.php">
            <i class="fas fa-fw fa-cubes"></i>
            <span>Data Barang</span></a>
    </li>

    <li class="nav-item <?php echo isActive('data_tanah.php'); ?>">
        <a class="nav-link" href="../../data_master/data_tanah/data_tanah.php">
            <i class="fas fa-fw fa-tree"></i>
            <span>Data Tanah</span></a>
    </li>

    <li class="nav-item <?php echo isActive('data_bangunan.php'); ?>">
        <a class="nav-link" href="../../data_master/data_bangunan/data_bangunan.php">
            <i class="far fa-fw fa-building"></i>
            <span>Data Bangunan</span></a>
    </li>

    <li class="nav-item <?php echo isActive('data_riwayat_bangunan.php'); ?>">
        <a class="nav-link" href="../../data_master/data_riwayat/data_riwayat_bangunan.php">
            <i class="fas fa-fw fa-history"></i>
            <span>Riwayat Bangunan</span></a>
    </li>

    <li class="nav-item <?php echo isActive('kelola_pengajuan.php'); ?>">
        <a class="nav-link" href="../../data_master/pengajuan/kelola_pengajuan.php">
            <i class="fas fa-fw fa-cubes"></i>
            <span>Kelola Pengajuan</span></a>
    </li>

    <li class="nav-item">
    <a class="nav-link <?php echo $isLaporanAdmin ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseLaporan"
        aria-expanded="<?php echo $isLaporanAdmin ? 'true' : 'false'; ?>" aria-controls="collapseLaporan">
        <i class="fas fa-fw fa-file"></i>
        <span>Berkas Laporan</span>
    </a>
    <div id="collapseLaporan" class="collapse <?php echo $isLaporanAdmin ? 'show' : ''; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item <?php echo isActive('cetak_buku_induk_inventaris.php'); ?>" href="../../cetak_laporan/cetak_buku_induk_inventaris.php">Data Laporan Buku<br>Induk Inventaris</a>
            <a class="collapse-item <?php echo isActive('cetak_barang_inventaris.php'); ?>" href="../../cetak_laporan/cetak_barang_inventaris.php">Data Laporan Barang<br>Inventaris</a>
            <a class="collapse-item <?php echo isActive('cetak_barang.php'); ?>" href="../../cetak_laporan/cetak_barang.php">Data Laporan Barang</a>
            <a class="collapse-item <?php echo isActive('cetak_barang_aktif.php'); ?>" href="../../cetak_laporan/cetak_barang_aktif.php">Data Laporan Barang<br>Aktif</a>
            <a class="collapse-item <?php echo isActive('cetak_barang_nonaktif.php'); ?>" href="../../cetak_laporan/cetak_barang_nonaktif.php">Data Laporan Barang<br>Non Aktif</a>
            <a class="collapse-item <?php echo isActive('kir.php'); ?>" href="../../data_master/cetak_kir/kir.php">Data Laporan KIR</a>
            <a class="collapse-item <?php echo isActive('cetak_tanah.php'); ?>" href="../../cetak_laporan/cetak_tanah.php">Data Laporan Tanah</a>
            <a class="collapse-item <?php echo isActive('cetak_bangunan.php'); ?>" href="../../cetak_laporan/cetak_bangunan.php">Data Laporan Bangunan</a>
            <a class="collapse-item <?php echo isActive('cetak_riwayat_bangunan.php'); ?>" href="../../cetak_laporan/cetak_riwayat_bangunan.php">Data Laporan Riwayat<br>Bangunan</a>
            <a class="collapse-item <?php echo isActive('cetak_pengajuan.php'); ?>" href="../../cetak_laporan/cetak_pengajuan.php">Data Laporan Pengajuan</a>
            <a class="collapse-item <?php echo isActive('cetak_aset.tetap.php'); ?>" href="../../cetak_laporan/cetak_aset_tetap.php">Data Laporan Aset Tetap</a>
            <a class="collapse-item <?php echo isActive('cetak_aset_berjalan.php'); ?>" href="../../cetak_laporan/cetak_aset_berjalan.php">Data Laporan Aset<br>Berjalan</a>
            <a class="collapse-item <?php echo isActive('cetak_perbaikan_aset.php'); ?>" href="../../cetak_laporan/cetak_perbaikan_aset.php">Data Laporan Perbaikan<br>Aset</a>
            <a class="collapse-item <?php echo isActive('laporan_pemusnahan.php'); ?>" href="../../data_master/pemusnahan/laporan_pemusnahan.php">Data Laporan Pemusnahan<br>Aset</a>
            <a class="collapse-item <?php echo isActive('laporan_maintenance.php'); ?>" href="../../data_master/maintenance/laporan_maintenance.php">Data Laporan Maintenance</a>
        </div>
    </div>
</li>

    <li class="nav-item <?php echo isActive('data_akun.php'); ?>">
        <a class="nav-link" href="../../data_master/data_akun/data_akun.php">
            <i class="fas fa-fw fa-users-cog"></i>
            <span>User</span></a>
    </li>

    <!-- USER -->
    <?php elseif ($_SESSION['level'] == 'user'): ?>
        <!-- User Items -->
        <li class="nav-item <?php echo isActive('form_pengajuan.php'); ?>">
        <a class="nav-link" href="../../data_master/pengajuan/form_pengajuan.php">
            <i class="fas fa-fw fa-cubes"></i>
            <span>Form Pengajuan</span></a>
    </li>

    <li class="nav-item <?php echo isActive('pemusnahan.php'); ?>">
        <a class="nav-link" href="../../data_master/pemusnahan/pemusnahan.php">
            <i class="fas fa-fw fa-trash-alt"></i>
            <span>Pemusnahan Aset</span></a>
    </li>

        <li class="nav-item">
    <a class="nav-link <?php echo $isLaporanUser ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseLaporan"
        aria-expanded="<?php echo $isLaporanUser ? 'true' : 'false'; ?>" aria-controls="collapseLaporan">
        <i class="fas fa-fw fa-file"></i>
        <span>Berkas Laporan</span>
    </a>
    <div id="collapseLaporan" class="collapse <?php echo $isLaporanUser ? 'show' : ''; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item <?php echo isActive('kir_user.php'); ?>" href="../../data_master/cetak_kir/kir_user.php">Data Laporan KIR</a>
            <a class="collapse-item <?php echo isActive('cetak_pengajuan_user.php'); ?>" href="../../cetak_laporan/cetak_pengajuan_user.php">Data Laporan Pengajuan</a>
            <a class="collapse-item <?php echo isActive('laporan_pemusnahan.php'); ?>" href="../../data_master/pemusnahan/laporan_pemusnahan.php">Data Laporan Pemusnahan<br>Aset</a>
        </div>
    </div>
</li>

<?php endif; ?>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>



<style>
/* Pastikan tidak ada background yang berubah */
.nav-item a.nav-link {
    background-color: transparent !important; /* Hapus background */
    color: #fff !important; /* Warna teks default */
    transition: color 0.3s ease;
}

/* Hanya teks dan ikon berubah warna saat hover */
.nav-item a.nav-link:hover, 
.nav-item a.nav-link:hover i {
    color: #dfbd69 !important; /* Warna teks dan ikon saat di-hover */
    background-color: transparent !important; /* Tidak ada perubahan background */
}

/* Tambahkan transisi untuk ikon juga */
.nav-item i {
    transition: color 0.3s ease;
}

/* Tambahkan warna untuk menu aktif */
.nav-item.active > a.nav-link,
.nav-item .collapse-item.active {
    color: #dfbd69 !important;
    font-weight: bold;
    background-color: transparent !important;
}

/* Ikon pada nav-link aktif */
.nav-item.active a.nav-link i {
    color: #fff !important;
}

/* Ikon ikut berubah warna saat link di-hover */
.nav-item a.nav-link:hover i,
.collapse-item:hover i {
    color: #fff !important;
}

/* Tambahkan efek transisi ke isi link */
.nav-item a.nav-link,
.collapse-item {
    transition: transform 0.2s ease, color 0.2s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Efek zoom saat hover (ikon & teks) */
.nav-item a.nav-link:hover,
.collapse-item:hover {
    transform: scale(1.05);
}
</style>

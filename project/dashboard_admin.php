<?php
session_start();
include 'setting/koneksi.php';
include_once 'setting/keamanan.php';

function isActive($pageName) {
    return basename($_SERVER['PHP_SELF']) === $pageName ? 'active' : '';
}
function isCollapseActive($pages = []) {
    return in_array(basename($_SERVER['PHP_SELF']), $pages) ? 'show' : '';
}
function isCollapseItemActive($pageName) {
    return basename($_SERVER['PHP_SELF']) === $pageName ? 'active' : '';
}

// Cek apakah user sudah login dan apakah dia admin
if (!isset($_SESSION['id_user']) || $_SESSION['level'] != 'admin') {
    header("Location:login/halaman_login.php");
    exit();
}

// Tambahkan header untuk mencegah caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.


$sesi = $_SESSION['username'];
prosesReminderMaintenance($konek, (int) $_SESSION['id_user']);
?>



<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>MANAJEMEN ASET PBB</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" type="text/css">
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <!-- CDN untuk Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<!-- <body id="page-top">
    <div id="loading">
        <span class="loader"></span>
        <div class="textLoader">
            <center>
                <b>Please Wait ... </b>
            </center>
        </div>
    </div> -->

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-custom sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="">

            <div class="sidebar-brand-icon">
                <img src="img/logo-perumda.png" alt="Logo" width="80" height="80" class="mt-3">
            </div>
            
            <div class="sidebar-brand-text text-custom1 mt-3">Data Inventaris</div>
            
            <!-- <div class="sidebar-brand-text mx-3">
                    <marquee direction="left">
                        <h2 class="sidebar-brand-text text-bold text-custom1" style="font-size: 23px">Data Inventaris</h2>
                    </marquee>
            </div> -->

            <!-- <div class="sidebar-brand-text text-custom1 text-center">DATA INVENTARIS</div> -->
            <!-- <div class="sidebar-brand-text mx-1">EVOLUTION STORE BJB</div> -->
            </a>

                

             <!-- Divider -->
    <hr class="sidebar-divider my-3">

    <!-- Nav Items -->
    <li class="nav-item <?= isActive('index.php') ?>">
        <a class="nav-link" href="index.php">
            <i class="fas fa-fw fa-home"></i>
            <span>Beranda</span>
        </a>
    </li>

    <li class="nav-item <?= isActive('data_divisi.php') ?>">
        <a class="nav-link" href="data_master/data_divisi/data_divisi.php">
            <i class="fas fa-fw fa-building"></i>
            <span>Divisi</span>
        </a>
    </li>

    <li class="nav-item <?= isActive('data_jabatan.php') ?>">
        <a class="nav-link" href="data_master/data_jabatan/data_jabatan.php">
            <i class="fas fa-fw fa-users"></i>
            <span>Data Pejabat</span>
        </a>
    </li>

    <li class="nav-item <?= isActive('data_lokasi.php') ?>">
        <a class="nav-link" href="data_master/data_lokasi/data_lokasi.php">
            <i class="fas fa-fw fa-map-marker-alt"></i>
            <span>Lokasi</span>
        </a>
    </li>

    <li class="nav-item <?= isActive('data_kode.php') ?>">
        <a class="nav-link" href="data_master/data_kode/data_kode.php">
            <i class="fas fa-fw fa-list-ol"></i>
            <span>Kode Inventaris</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAset"
           aria-expanded="true" aria-controls="collapseAset">
            <i class="fas fa-fw fa-file"></i>
            <span>Data Aset</span>
        </a>
        <div id="collapseAset" class="collapse <?= isCollapseActive(['aset_tetap.php', 'aset_berjalan.php']) ?>">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item <?= isCollapseItemActive('aset_tetap.php') ?>" href="data_master/data_aset/aset_tetap.php">Aset Tetap</a>
                <a class="collapse-item <?= isCollapseItemActive('aset_berjalan.php') ?>" href="data_master/data_aset/aset_berjalan.php">Aset Berjalan</a>
                <a class="collapse-item <?= isCollapseItemActive('perbaikan_aset.php') ?>" href="data_master/data_aset/perbaikan_aset.php">Perbaikan Aset</a>
                <a class="collapse-item <?= isCollapseItemActive('pemusnahan.php') ?>" href="data_master/pemusnahan/pemusnahan.php">Pemusnahan Aset</a>
                <a class="collapse-item <?= isCollapseItemActive('jadwal.php') ?>" href="data_master/maintenance/jadwal.php">Maintenance Berkala</a>
                <a class="collapse-item <?= isCollapseItemActive('kpi.php') ?>" href="data_master/maintenance/kpi.php">KPI Maintenance</a>
            </div>
        </div>
    </li>

    <li class="nav-item <?= isActive('data_barang.php') ?>">
        <a class="nav-link" href="data_master/data_barang/data_barang.php">
            <i class="fas fa-fw fa-cubes"></i>
            <span>Data Barang</span>
        </a>
    </li>

    <li class="nav-item <?= isActive('data_tanah.php') ?>">
        <a class="nav-link" href="data_master/data_tanah/data_tanah.php">
            <i class="fas fa-fw fa-tree"></i>
            <span>Data Tanah</span>
        </a>
    </li>

    <li class="nav-item <?= isActive('data_bangunan.php') ?>">
        <a class="nav-link" href="data_master/data_bangunan/data_bangunan.php">
            <i class="far fa-fw fa-building"></i>
            <span>Data Bangunan</span>
        </a>
    </li>

    <li class="nav-item <?= isActive('data_riwayat_bangunan.php') ?>">
        <a class="nav-link" href="data_master/data_riwayat/data_riwayat_bangunan.php">
            <i class="fas fa-fw fa-history"></i>
            <span>Riwayat Bangunan</span>
        </a>
    </li>

    <li class="nav-item <?= isActive('kelola_pengajuan.php') ?>">
        <a class="nav-link" href="data_master/pengajuan/kelola_pengajuan.php">
            <i class="fas fa-fw fa-cubes"></i>
            <span>Kelola Pengajuan</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan"
           aria-expanded="true" aria-controls="collapseLaporan">
            <i class="fas fa-fw fa-file"></i>
            <span>Berkas Laporan</span>
        </a>
        <div id="collapseLaporan" class="collapse <?= isCollapseActive([
            'cetak_buku_induk_inventaris.php', 'cetak_barang_inventaris.php', 'cetak_barang.php',
            'cetak_barang_aktif.php', 'cetak_barang_nonaktif.php', 'kir.php',
            'cetak_tanah.php', 'cetak_bangunan.php', 'cetak_riwayat_bangunan.php', 'cetak_pengajuan.php',
            'laporan_pemusnahan.php', 'laporan_maintenance.php'
        ]) ?>">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item <?= isCollapseItemActive('cetak_buku_induk_inventaris.php') ?>" href="cetak_laporan/cetak_buku_induk_inventaris.php">Data Laporan Buku <br>Induk Inventaris</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_barang_inventaris.php') ?>" href="cetak_laporan/cetak_barang_inventaris.php">Data Laporan Barang<br>Inventaris</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_barang.php') ?>" href="cetak_laporan/cetak_barang.php">Data Laporan Barang</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_barang_aktif.php') ?>" href="cetak_laporan/cetak_barang_aktif.php">Data Laporan Barang<br>Aktif</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_barang_nonaktif.php') ?>" href="cetak_laporan/cetak_barang_nonaktif.php">Data Laporan Barang<br>Non Aktif</a>
                <a class="collapse-item <?= isCollapseItemActive('kir.php') ?>" href="data_master/cetak_kir/kir.php">Data Laporan KIR</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_tanah.php') ?>" href="cetak_laporan/cetak_tanah.php">Data Laporan Tanah</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_bangunan.php') ?>" href="cetak_laporan/cetak_bangunan.php">Data Laporan Bangunan</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_riwayat_bangunan.php') ?>" href="cetak_laporan/cetak_riwayat_bangunan.php">Data Laporan Riwayat<br>Bangunan</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_pengajuan.php') ?>" href="cetak_laporan/cetak_pengajuan.php">Data Laporan Pengajuan</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_aset_tetap.php') ?>" href="cetak_laporan/cetak_aset_tetap.php">Data Laporan Aset Tetap</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_aset_berjalan.php') ?>" href="cetak_laporan/cetak_aset_berjalan.php">Data Laporan Aset<br>Berjalan</a>
                <a class="collapse-item <?= isCollapseItemActive('cetak_perbaikan_aset.php') ?>" href="cetak_laporan/cetak_perbaikan_aset.php">Data Laporan Perbaikan<br>Aset</a>
                <a class="collapse-item <?= isCollapseItemActive('laporan_pemusnahan.php') ?>" href="data_master/pemusnahan/laporan_pemusnahan.php">Data Laporan Pemusnahan<br>Aset</a>
                <a class="collapse-item <?= isCollapseItemActive('laporan_maintenance.php') ?>" href="data_master/maintenance/laporan_maintenance.php">Data Laporan Maintenance</a>
            </div>
        </div>
    </li>

    <li class="nav-item <?= isActive('data_akun.php') ?>">
        <a class="nav-link" href="data_master/data_akun/data_akun.php">
            <i class="fas fa-fw fa-users-cog"></i>
            <span>User</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <div class="datetime">
                        <span class="text-dark small">Sistem Informasi Data Manajemen Aset Perumda Pasar Bauntung Batuah</span>
                    </div>
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                    <?php
                        include 'setting/koneksi.php';
include_once 'setting/keamanan.php';
                    // Ambil data aset yang sisa umur kurang dari atau sama dengan 10 hari
                            $notif_query = mysqli_query($konek, "
                                SELECT b.*, i.nama_inventaris, b.no_register 
                                FROM barang b
                                JOIN inventaris i ON b.id_inventaris = i.id
                                WHERE DATEDIFF(DATE_ADD(b.tgl_perolehan, INTERVAL b.umur_ekonomis YEAR), CURDATE()) <= 10
                                AND b.is_seen = 0
                            ");

                            $jumlah_notifikasi_aset = mysqli_num_rows($notif_query);

                            // Notifikasi perbaikan aset dalam 7 hari ke depan
                            $notif_perbaikan_query = mysqli_query($konek, "
                                SELECT p.*, i.nama_inventaris, p.no_register
                                FROM perbaikan_aset p
                                JOIN inventaris i ON p.id_inventaris = i.id
                                WHERE DATEDIFF(p.tgl_mulai, CURDATE()) BETWEEN 0 AND 7
                                AND p.is_seen = 0
                            ");

                            $jumlah_notifikasi_perbaikan = mysqli_num_rows($notif_perbaikan_query);

                            // Total notifikasi
                            $jumlah_notifikasi = $jumlah_notifikasi_aset + $jumlah_notifikasi_perbaikan;
                            ?>

                        <?php if ($_SESSION['level'] === 'admin'): ?>
        
                            <!-- Notifikasi Aset Admin-->
                            <li class="nav-item dropdown no-arrow mx-1">
                                <a class="nav-link dropdown-toggle notif-icon" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-bell fa-fw"></i>
                                    <?php if ($jumlah_notifikasi > 0): ?>
                                        <span id="notifCount" class="badge badge-danger badge-counter"><?php echo $jumlah_notifikasi; ?></span>
                                    <?php endif; ?>
                                </a>
                                <!-- Dropdown - Alerts -->
                                <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                    aria-labelledby="alertsDropdown"
                                    style="max-height: 350px; overflow-y: auto;">
                                    <h6 class="dropdown-header">Notifikasi</h6>
                                    <?php if ($jumlah_notifikasi > 0): ?>
                                        <?php
                                        mysqli_data_seek($notif_query, 0); // Reset pointer untuk while
                                        while ($aset = mysqli_fetch_assoc($notif_query)):
                                            $tgl_habis = date('Y-m-d', strtotime($aset['tgl_perolehan'] . " +{$aset['umur_ekonomis']} years"));
                                            $sisa_hari = (new DateTime())->diff(new DateTime($tgl_habis))->days;
                                            $expired = (new DateTime($tgl_habis)) < new DateTime();
                                        ?>
                                            <a class="dropdown-item d-flex align-items-center" href="data_master/data_aset/aset_berjalan.php?id=<?php echo $aset['id']; ?>">
                                                <div class="mr-3">
                                                    <div class="icon-circle bg-<?php echo $expired ? 'danger' : 'warning'; ?>">
                                                        <i class="fas fa-exclamation-triangle text-white"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <span class="small text-gray-500"><?php echo $aset['nama_inventaris']; ?> (REG. <?php echo $aset['no_register']; ?>)</span><br>
                                                    <span class="font-weight-bold text-dark">
                                                        <?php if ($expired): ?>
                                                            Telah Habis Masa Aset (<?php echo $tgl_habis; ?>)
                                                        <?php else: ?>
                                                            Sisa <?php echo $sisa_hari; ?> Hari (Habis <?php echo $tgl_habis; ?>)
                                                        <?php endif; ?>
                                                    </span>
                                                </div>
                                            </a>
                                        <?php endwhile; ?>

                                        <!-- Notifikasi Perbaikan Aset -->
                            <?php if ($jumlah_notifikasi_perbaikan > 0): ?>
                                <?php while ($p = mysqli_fetch_assoc($notif_perbaikan_query)): ?>
                                    <a class="dropdown-item d-flex align-items-center" href="data_master/data_aset/perbaikan_aset.php?id=<?php echo $p['id']; ?>">
                                        <div class="mr-3">
                                            <div class="icon-circle bg-primary">
                                                <i class="fas fa-tools text-white"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="small text-gray-500"><?php echo $p['nama_inventaris']; ?> (REG. <?php echo $p['no_register']; ?>)</span><br>
                                            <span class="font-weight-bold text-dark">
                                                Perbaikan dimulai 
                                                <?php 
                                                    $tgl_mulai = new DateTime($p['tgl_mulai']);
                                                    $hari_lagi = (new DateTime())->diff($tgl_mulai)->days;

                                                    if ($tgl_mulai->format('Y-m-d') === date('Y-m-d')) {
                                                        echo "hari ini";
                                                    } else {
                                                        echo "dalam {$hari_lagi} hari (" . $tgl_mulai->format('Y-m-d') . ")";
                                                    }
                                                ?>
                                            </span>
                                        </div>
                                    </a>
                                <?php endwhile; ?>
                            <?php endif; ?>

                                    <?php else: ?>
                                        <span class="dropdown-item text-center small text-gray-500">Tidak ada notifikasi</span>
                                    <?php endif; ?>
                                </div>
                            </li>
                            <?php endif; ?>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-custom small">Selamat Datang, <b><?php echo $_SESSION['username']; ?></b>.</span>
                                <img class="img-profile rounded-circle" src="img/logo-ava.jpg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a href="login/logout.php" class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                    <style>
                    .notif-icon i.fas.fa-bell {
                        color: #4e73df;
                    }


                    .notif-icon:hover i.fas.fa-bell {
                        color:rgb(36, 54, 106) !important;
                    }


                    .datetime-text {
                        font-size: 0.9rem;
                        font-weight: 600;
                        color: #343a40;
                    }

                    </style>

                    <script>

                        document.addEventListener('DOMContentLoaded', function () {
                            const bellIcon = document.getElementById('alertsDropdown');
                            const notifCount = document.getElementById('notifCount');

                            if (bellIcon && notifCount) {
                                bellIcon.addEventListener('click', function () {
                                    notifCount.style.display = 'none'; // sembunyikan badge
                                });
                            }
                        });


                        document.addEventListener('DOMContentLoaded', function () {
                        const bell = document.getElementById('userNotifDropdown');
                        bell.addEventListener('click', function () {
                            // Kirim AJAX ke server untuk set seen = 1
                            fetch('../../data_master/pengajuan/mark_seen_pengajuan.php');
                            document.getElementById('notifCount')?.remove();
                        });
                    });

                    </script>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-900 fw-bolder text-center">SELAMAT DATANG <b class="text-primary"><?php echo $_SESSION['nama']; ?></b>.</h1>
                    </div>
                    <div class="row ">

                    <!-- Bar Chart -->
<div class="container my-5">
    <div class="row">
        <!-- <h3 class="text-center" >Diagram Seluruh Data</h3> -->
        <div class="col-md-6">
            <canvas id="myBarChart"></canvas>
        </div>
        <div class="col-md-6">
            <table class="table table-bordered mt-4">
                <thead style="background-color: #4e73df; color: white;">
                    <tr>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Mengambil data dari database
                    $data = [
                        'Total Barang' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang"))['total'],
                        'Barang Aktif' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE status_barang = 'Aktif'"))['total'],
                        'Barang Non Aktif' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE status_barang = 'Non Aktif'"))['total'],
                        'Barang Diatas 2.5 Juta' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE harga_perolehan >= 2500000"))['total'],
                        'Barang Dibawah 2.5 Juta' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE harga_perolehan < 2500000"))['total'],
                        'Aset Tanah' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM tanah"))['total'],
                        'Aset Bangunan' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM bangunan"))['total']
                    ];

                    // Tampilkan data dalam tabel
                    foreach ($data as $kategori => $jumlah) {
                        echo "<tr>
                                <td class='text-gray-700'>$kategori</td>
                                <td class='text-gray-700'>$jumlah</td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- End Bar Chart -->

<!-- Riwayat Aktivitas -->
<div class="card shadow mb-4">
    <div class="card-header py-3 bg-primary">
        <h5 class="m-0 font-weight-bold text-white">Riwayat Aktivitas Seluruh Pengguna</h5>
    </div>
    <div class="card-body">
        <a href="cetak_laporan/cetak_aktivitas.php" target="_blank" class="btn btn-sm btn-outline-primary mb-3">
            <i class="fa fa-print"></i> Cetak Seluruh Aktivitas
        </a>

        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
            <table class="table table-sm table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th style="position: sticky; top: 0; z-index: 2;">Waktu</th>
                        <th style="position: sticky; top: 0; z-index: 2;">Pengguna</th>
                        <th style="position: sticky; top: 0; z-index: 2;">Level</th>
                        <th style="position: sticky; top: 0; z-index: 2;">Aktivitas</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    include 'setting/koneksi.php';
include_once 'setting/keamanan.php'; // Pastikan path ke koneksi benar

                    // Ambil semua aktivitas dari tabel aktivitas tanpa filter level
                    $query = mysqli_query($konek, "SELECT * FROM aktivitas ORDER BY waktu DESC");

                    while ($row = mysqli_fetch_assoc($query)) {
                        $waktu = date("d-m-Y H:i:s", strtotime($row['waktu']));
                        $nama = htmlspecialchars($row['nama']);
                        $level = htmlspecialchars($row['level']);
                        $aktivitas = htmlspecialchars($row['aktivitas']);

                        // Tambahkan warna pada jenis aktivitas tertentu
                        if (str_contains($aktivitas, 'Menghapus')) {
                            $aktivitas = "<span style='color:red;font-weight:bold;'>$aktivitas</span>";
                        } elseif (str_contains($aktivitas, 'Menambahkan')) {
                            $aktivitas = "<span style='color:green;font-weight:bold;'>$aktivitas</span>";
                        } elseif (str_contains($aktivitas, 'Memperbarui')) {
                        $aktivitas = "<span style='color:#36b9cc;font-weight:bold;'>$aktivitas</span>";
                        } elseif (str_contains($aktivitas, 'Mengedit')) {
                            $aktivitas = "<span style='color:orange;font-weight:bold;'>$aktivitas</span>";
                        } elseif (str_contains($aktivitas, 'Pengajuan')) {
                            $aktivitas = "<span style='color:#36b9cc;font-weight:bold;'>$aktivitas</span>";
                        }

                        echo "<tr>
                            <td>$waktu</td>
                            <td>$nama</td>
                            <td>$level</td>
                            <td>$aktivitas</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


                        
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; <a href="" target="_blank">2024</a></span>
                        <!-- https://www.linkedin.com/in/agung-yoga-setiawan/ -->
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->

    <!-- <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a> -->

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Anda mau Keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Keluar" di bawah jika Anda siap untuk mengakhiri sesi Anda saat ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login/logout.php">Keluar</a>
                </div>
            </div>
        </div>
    </div>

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

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- datetime js -->
    <script type="text/javascript" src="js/datetime.js"></script>
    <script type="text/javascript">
        window.onload = date_time('date_time');
    </script>

    <!-- tooltip -->
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>

    <!-- load event -->
    <script>
        // set delay 10s
        var delay = 1000;

        $(window).on('load', function() {
            setTimeout(function() {
                $("#loading").hide();
                $(".loader").hide();
            }, delay);
        });
    </script>

<script>
// Mendapatkan data dari PHP
const data = <?php echo json_encode(array_values($data)); ?>;
const labels = <?php echo json_encode(array_keys($data)); ?>;

// Membuat Bar Chart dengan StepSize 1.0 pada Y-Axis
const ctx = document.getElementById('myBarChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [""], // Label kosong pada sumbu x
        datasets: labels.map((label, index) => ({
            label: label,
            data: [data[index]],
            backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#5a5c69', '#ff6347'][index],
            borderWidth: 1
        }))
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'bottom',
                labels: {
                    usePointStyle: true,
                    pointStyle: 'circle'
                },
                onClick: (e, legendItem, legend) => {
                    const index = legendItem.datasetIndex;
                    const chart = legend.chart;
                    const dataset = chart.data.datasets[index];
                    dataset.hidden = !dataset.hidden;
                    chart.update();
                }
            },
            tooltip: {
                enabled: true
            }
        },
        scales: {
            x: {
                display: false,
                grid: {
                    display: false
                }
            },
            y: {
                beginAtZero: true,
                stepSize: 1.0, // Menambahkan stepSize dengan kelipatan 1.0
                grid: {
                    display: true
                },
                ticks: {
                    stepSize: 1.0, // Menetapkan kelipatan 1 pada ticks
                    font: {
                        size: 10
                    }
                }
            }
        }
    }
});
</script>
<!-- End Bar Chart -->

</body>

</html>
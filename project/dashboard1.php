<?php
session_start();
include 'setting/koneksi.php';

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../login/halaman_login.php");
}

$sesi = $_SESSION['username'];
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

</head>

<body id="page-top">
    <div id="loading">
        <span class="loader"></span>
        <div class="textLoader">
            <center>
                <b>Please Wait ... </b>
            </center>
        </div>
    </div>

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-custom sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex flex-column align-items-center justify-content-center" href="">

            <div class="sidebar-brand-icon mt-2">
                <img src="img/logo-perumda.png" alt="Logo" width="100" height="100" class="mt-5">
            </div>

            <div class="sidebar-brand-text text-custom1 text-center">DATA INVENTARIS</div>
            <!-- <div class="sidebar-brand-text mx-1">EVOLUTION STORE BJB</div> -->
            </a>

                

            <!-- Divider -->
            <hr class="sidebar-divider my-2">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active mt-5">
                <a class="nav-link mt-3" href="index.php">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Beranda</span></a>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="data_master/data_divisi/data_divisi.php">
                    <i class="fas fa-fw fa-building"></i>
                    <span>Divisi</span></a>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="data_master/data_jabatan/data_jabatan.php">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Jabatan</span></a>
            </li>
            
            <li class="nav-item active">
                <a class="nav-link" href="data_master/data_lokasi/data_lokasi.php">
                    <i class="fas fa-fw fa-map-marker-alt"></i>
                    <span>Lokasi</span></a>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="data_master/data_kode/data_kode.php">
                    <i class="fas fa-fw fa-list-ol"></i>
                    <span>Kode Inventaris</span></a>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="data_master/data_barang/data_barang.php">
                    <i class="fas fa-fw fa-cubes"></i>
                    <span>Data Barang</span></a>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="data_master/data_tanah/data_tanah.php">
                    <i class="fas fa-fw fa-tree"></i>
                    <span>Data Tanah</span></a>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="data_master/data_bangunan/data_bangunan.php">
                    <i class="far fa-fw fa-building"></i>
                    <span>Data Bangunan</span></a>
            </li>

            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-file"></i>
                    <span>Berkas Laporan</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="cetak_laporan/cetak_buku_induk_inventaris.php">Data Laporan Buku<br> Induk Inventaris</a>
                    <a class="collapse-item" href="cetak_laporan/cetak_barang_inventaris.php">Data Laporan Barang<br>Inventaris</a>
                    <a class="collapse-item" href="cetak_laporan/cetak_barang.php">Data Laporan Barang</a>
                    <a class="collapse-item" href="cetak_laporan/cetak_barang_dilelang.php">Data Laporan Barang<br> Dilelang</a>
                    <a class="collapse-item" href="cetak_laporan/cetak_barang_dihapus.php">Data Laporan Barang<br> Dihapus</a>
                    <a class="collapse-item" href="data_master/cetak_kir/kir.php">Data Laporan KIR</a>
                    <a class="collapse-item" href="cetak_laporan/cetak_tanah.php">Data Laporan Tanah</a>
                    <a class="collapse-item" href="cetak_laporan/cetak_bangunan.php">Data Laporan Bangunan</a>
                    </div>
                </div>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="data_master/data_akun/data_akun.php">
                    <i class="fas fa-fw fa-users-cog"></i>
                    <span>User</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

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
                        <span class="text-gray-700 small">Sistem Informasi Data Manajemen Aset Perumda Pasar Bauntung Batuah</span>
                    </div>
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">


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

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800 fw-bolder text-capitalize">SELAMAT DATANG <b><?php echo $_SESSION['username']; ?></b>.</h1>
                    </div>
                    <div class="row ">
                        <!-- Jumlah Barang -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-bottom-custom shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Barang</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
                                                $qry = mysqli_query($konek, "SELECT COUNT(*) as total FROM barang" );
                                                $qry = mysqli_fetch_array($qry);
                                                echo $qry['total'];
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-cubes fa-3x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Jumlah Barang Dilelang-->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-bottom-custom shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Barang Dilelang</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
                                                $qry = mysqli_query($konek, "SELECT COUNT(*) as total 
                                                FROM barang WHERE status_barang = 'Dilelang'" );
                                                $qry = mysqli_fetch_array($qry);
                                                echo $qry['total'];
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-gavel fa-3x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Jumlah Barang Dihapus-->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-bottom-custom shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Barang Dihapus</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
                                                $qry = mysqli_query($konek, "SELECT COUNT(*) as total 
                                                FROM barang WHERE status_barang = 'Dihapus'" );
                                                $qry = mysqli_fetch_array($qry);
                                                echo $qry['total'];
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-ban fa-3x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pemisah baris -->
                        <div class="w-100"></div>

                        <!-- Jumlah Barang Diatas 2,5jt -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-bottom-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Barang Diatas 2,5 Juta</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
                                                $qry = mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE harga_perolehan >= 2500000" );
                                                $qry = mysqli_fetch_array($qry);
                                                echo $qry['total'];
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-arrow-up fa-3x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Jumlah Barang Dibawah 2,5jt -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-bottom-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Barang Dibawah 2,5 Juta</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
                                                $qry = mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE harga_perolehan < 2500000" );
                                                $qry = mysqli_fetch_array($qry);
                                                echo $qry['total'];
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-arrow-down fa-3x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pemisah baris -->
                        <div class="w-100"></div>

                        <!-- wasting -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-bottom-custom shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Aset Tanah</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
                                                $qry = mysqli_query($konek, "SELECT COUNT(*) as total FROM tanah" );
                                                $qry = mysqli_fetch_array($qry);
                                                echo $qry['total'];
                                                ?>
                                            </div> <!-- "SELECT COUNT(*) FROM pesanan" "SELECT SUM(total_pemasukan) as total FROM pesanan" -->
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tree fa-3x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>
                        <!-- buruk -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-bottom-custom shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Aset Bangunan</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
                                                $qry = mysqli_query($konek, "SELECT COUNT(*) as total FROM bangunan");
                                                $qry = mysqli_fetch_array($qry);
                                                echo $qry['total'];
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="far fa-building fa-3x text-gray-300"></i>
                                        </div>
                                    </div>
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

</body>

</html>


<!-- Donut Chart -->
<div class="container my-5">
                        <div class="row">
                            <div class="col-md-6">
                                <canvas id="myDonutChart"></canvas>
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
                        'Barang Dilelang' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE status_barang = 'Dilelang'"))['total'],
                        'Barang Dihapus' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE status_barang = 'Dihapus'"))['total'],
                        'Diatas 2.5 Juta' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE harga_perolehan >= 2500000"))['total'],
                        'Dibawah 2.5 Juta' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE harga_perolehan < 2500000"))['total'],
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
                    <!-- End Donut Chart -->

<script>
// Mendapatkan data dari PHP
const data = <?php echo json_encode(array_values($data)); ?>;
const labels = <?php echo json_encode(array_keys($data)); ?>;

// Membuat Donut Chart
const ctx = document.getElementById('myDonutChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut', // Menggunakan tipe "doughnut" untuk membuat lubang di tengah
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#5a5c69', '#ff6347'],
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%', // Menentukan ukuran lubang tengah
        plugins: {
            legend: {
                position: 'bottom', // Menempatkan legenda di bawah chart
                labels: {
                    usePointStyle: true // Menggunakan titik kecil untuk label
                }
            },
            tooltip: {
                enabled: true
            }
        }
    }
});
</script>
<!-- end Donut Chart -->



<!-- Bar Chart -->
<div class="container">
    <canvas id="myBarChart"></canvas>
</div>

<?php
// Mengambil data dari database
$data = [
    'totalBarang' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang"))['total'],
    'barangDilelang' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE status_barang = 'Dilelang'"))['total'],
    'barangDihapus' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE status_barang = 'Dihapus'"))['total'],
    'diatas2_5jt' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE harga_perolehan >= 2500000"))['total'],
    'dibawah2_5jt' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM barang WHERE harga_perolehan < 2500000"))['total'],
    'asetTanah' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM tanah"))['total'],
    'asetBangunan' => mysqli_fetch_array(mysqli_query($konek, "SELECT COUNT(*) as total FROM bangunan"))['total']
];
?>
<!-- End Bar Chart -->

<script>
// Mendapatkan data dari PHP
const data = <?php echo json_encode($data); ?>;

// Membuat Bar Chart
const ctx = document.getElementById('myBarChart').getContext('2d');
new Chart(ctx, {
    type: 'bar', // Menggunakan tipe "bar" untuk bar chart
    data: {
        labels: ['Kategori'], // Label untuk sumbu x (hanya sebagai placeholder)
        datasets: [
            {
                label: 'Total Barang',
                data: [data.totalBarang],
                backgroundColor: '#007bff',
                borderColor: '#ddd',
                borderWidth: 1
            },
            {
                label: 'Barang Dilelang',
                data: [data.barangDilelang],
                backgroundColor: '#28a745',
                borderColor: '#ddd',
                borderWidth: 1
            },
            {
                label: 'Barang Dihapus',
                data: [data.barangDihapus],
                backgroundColor: '#dc3545',
                borderColor: '#ddd',
                borderWidth: 1
            },
            {
                label: 'Diatas 2.5 Juta',
                data: [data.diatas2_5jt],
                backgroundColor: '#ffc107',
                borderColor: '#ddd',
                borderWidth: 1
            },
            {
                label: 'Dibawah 2.5 Juta',
                data: [data.dibawah2_5jt],
                backgroundColor: '#17a2b8',
                borderColor: '#ddd',
                borderWidth: 1
            },
            {
                label: 'Aset Tanah',
                data: [data.asetTanah],
                backgroundColor: '#8a2be2',
                borderColor: '#ddd',
                borderWidth: 1
            },
            {
                label: 'Aset Bangunan',
                data: [data.asetBangunan],
                backgroundColor: '#ff6347',
                borderColor: '#ddd',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top', // Menempatkan legenda di atas chart
                labels: {
                    usePointStyle: true // Menggunakan titik kecil untuk label
                }
            },
            tooltip: {
                enabled: true
            }
        },
        scales: {
            y: {
                beginAtZero: true // Mulai skala y dari nol
            }
        }
    }
});
</script>
<!-- end Bar Chart -->
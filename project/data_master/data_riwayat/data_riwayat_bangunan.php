<?php
session_start();

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Riwayat Bangunan</title>

    <!-- Custom fonts for this template-->

    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" type="text/css">
    <!-- Custom styles for this template-->
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../../css/sb-admin-2.css" rel="stylesheet">
    <link href="../../css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css" type="text/css">
    <link href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css">

</head>

<body id="page-top">


    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php include '../../template/sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php include '../../template/header.php'; ?>
                <!-- End of Topbar -->


                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <section id="main-content">
                        <section class="wrapper">
                            <a href="tambah_data.php" class="btn btn-primary btn-sm "><i class="fa fa fa-plus"></i> Tambah Data</a>
                            <div class="card mb-4 mt-2">
                                <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold">Riwayat Bangunan</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="tabel" width="100%" cellspacing="0">
                                            <thead style="background-color: #4e73df; color: white;">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Inventaris</th>
                                                    <th>Tanggal</th>
                                                    <th>Keterangan</th>
                                                    <th>Biaya</th>
                                                    <th>Foto</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include '../../setting/koneksi.php';

                                                // Mengambil data dari tabel riwayat bangunan dan inventaris menggunakan JOIN
                                                $query_bangunan = mysqli_query($konek, 
                                                "SELECT * FROM riwayat_bangunan
                                                INNER JOIN inventaris ON riwayat_bangunan.id_inventaris = inventaris.id
                                                ORDER BY riwayat_bangunan.created_at DESC");

                                                $no = 1;
                                                $tahun_sekarang = date('Y');

                                                while ($row = mysqli_fetch_array($query_bangunan)) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $no++; ?></td>
                                                        <td><?php echo $row['nama_inventaris']; ?></td>
                                                        <td><?php echo $row['tanggal']; ?></td>
                                                        <td><?php echo $row['keterangan']; ?></td>
                                                        <td><?php echo 'Rp. ' . number_format($row['biaya'], 0, ',', '.'); ?></td>
                                                        <td>
                                                            <?php if (!empty($row['gambar'])): ?>
                                                                <img src="../../img/<?php echo $row['gambar']; ?>" width="150">
                                                            <?php else: ?>
                                                                <p>(Gambar Tidak Ada)</p>
                                                            <?php endif; ?>
                                                        </td>
                                                        <?php 
                                                            echo "<td>";
                                                                echo "<div class='btn-row'>
                                                                    <div class='btn-group'>
                                                                        <a href='edit_data.php?id=$row[0]' class='btn btn-warning btn-sm mr-2'><i class='fa fa fa-pen'></i> Edit</a>
                                                                        <a href='hapus_data.php?id=$row[0]' class='btn btn-danger btn-sm mr-2 alert_hapus'> <i class='fa fa fa-trash'></i> Hapus</a>";
                                                                echo "</div>
                                                                    </div>
                                                        </td>"; ?>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </section>
                    <?php include '../../template/footer.php'; ?>
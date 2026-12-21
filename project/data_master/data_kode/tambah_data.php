<?php
session_start();
include '../../setting/db.php';
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

$kel = $_SESSION['username'];
// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}

if (isset($_POST['tambah'])) {
    $kode_inventaris = $_POST['kode_inventaris'];
    $nama_inventaris = $_POST['nama_inventaris'];
    $kategori = $_POST['kategori'];

    // Konversi kategori angka menjadi nama untuk pencatatan aktivitas
    switch ($kategori) {
        case "1": $nama_kategori = "Barang"; break;
        case "2": $nama_kategori = "Tanah"; break;
        case "3": $nama_kategori = "Bangunan"; break;
        default: $nama_kategori = "Tidak Diketahui";
    }

    $sql = "INSERT INTO inventaris VALUES (NULL, '$kode_inventaris', '$nama_inventaris', '$kategori')";
    $query = mysqli_query($konek, $sql);

    if ($query) {
    catatAktivitas("Menambahkan Kode Inventaris: - Nama: $nama_inventaris, Kategori: $nama_kategori");

        echo "<script>alert('Data Berhasil Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_kode.php">';
    } else {
        echo "<script>alert('Data Gagal Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_kode.php">';
    }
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

    <title>Tambah Data Inventaris</title>

    <!-- Custom fonts for this template-->
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" type="text/css">
    <!-- Custom styles for this template-->
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../../css/sb-admin-2.css" rel="stylesheet">
    <link href="../../css/style.css" rel="stylesheet">
    <!-- select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

</head>

<body id="page-top">



    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include '../../template/sidebar.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php include '../../template/header.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <section id="main-content">
                        <section class="wrapper">
                            <div class="card mb-4 mt-2">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold">Tambah Data Inventaris</h6>
                                </div>
                                <div class="card-body">
                                    <br>
                                    <form action="" method="POST" enctype="multipart/form-data">
                                    <div class="row">
                                            <div class="col">
                                                <!-- kode inventaris -->
                                                <div class="form-group row">
                                                    <label for="kode_inventaris" class="col-sm-2 col-form-label">Kode Inventaris</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="kode_inventaris" id="kode_inventaris" placeholder="Kode Inventaris" style="width: 250px;" required>
                                                    </div>
                                                </div>
                                                <!-- end kode inventaris -->
                                            </div>
                                    </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- no register -->
                                                <div class="form-group row">
                                                    <label for="nama_inventaris" class="col-sm-2 col-form-label">Nama Inventaris</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="nama_inventaris" id="nama_inventaris" placeholder="Nama Inventaris" style="width: 250px;" required>
                                                    </div>
                                                </div>
                                                <!-- end no register -->
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="kategori" class="col-sm-2 col-form-label">Kategori</label>
                                            <div class="col-sm-10">
                                                <select id="kategori" name="kategori" class="form-control" style="width:150px" required>
                                                    <option value="">- Pilih Kategori -</option>
                                                    <option value="1">Barang</option>
                                                    <option value="2">Tanah</option>
                                                    <option value="3">Bangunan</option>
                                                </select>
                                            </div>
                                        </div>

                                        <a class="btn btn-secondary btn-sm mb-3" href="data_kode.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                        <button type="submit" class="btn btn-primary btn-sm mb-3" name="tambah"><i class="fa fa fa-plus"></i> Tambah Data</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
<?php
session_start();
include '../../setting/db.php';
include '../../setting/koneksi.php';

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}

$id = $_GET['id'];
$find = "SELECT * FROM pesanan WHERE id = $id";
$result = mysqli_query($konek, $find);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['edit'])) {
    $id_user = $_POST['id_user'];
    $status = $_POST['status'];
    $id_produk = $_POST['id_produk'];
    $tgl_pesanan = $_POST['tgl_pesanan'];
    $find = "SELECT * FROM produk WHERE id = $id_produk";
    $result = mysqli_query($konek, $find);
    $row = mysqli_fetch_assoc($result);
    $ongkir =  $_POST['ongkir'];
    $total = $row['harga_produk'] + $ongkir;
    $query = "UPDATE pesanan SET id_user = '$id_user', status = '$status', id_produk = '$id_produk', tgl_pesanan = '$tgl_pesanan', ongkir = '$ongkir', total = $total WHERE id = $id";
    $update = mysqli_query($konek, $query);

    if ($update) {
        echo "<script>
        alert('Data berhasil disimpan!');
        document.location.href='data_pesanan.php';
    </script>
    ";
    } else {
        echo "<script>
        alert('Data gagal disimpan!');
        history.go(-1);
    </script>
    ";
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

    <title>Edit Data Pesanan</title>

    <!-- Custom fonts for this template-->
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" type="text/css">
    <!-- Custom styles for this template-->
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">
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
                                    <h6 class="m-0 font-weight-bold">Edit Data Pesanan</h6>
                                </div>
                                <div class="card-body">
                                    <br>
                                    <form action="" method="POST" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col">
                                                <!-- no register -->
                                                <div class="form-group row">
                                                    <label for="id_user" class="col-sm-2 col-form-label">Pembeli</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <select style="width: 250px;" class="form-select" id="id_user" name="id_user" required>
                                                            <option value="">Pilih Pembeli...</option>
                                                            <?php
                                                            $query_user = "SELECT * FROM user";
                                                            $result_user = mysqli_query($konek, $query_user);
                                                            while ($row_user = mysqli_fetch_assoc($result_user)) {
                                                            ?>
                                                                <option value="<?php echo $row_user['id'] ?>" <?php if (!(strcmp($row_user["id"], htmlentities($row["id_user"], ENT_COMPAT, 'utf-8')))) {
                                                                                                                    echo "selected";
                                                                                                                } ?>><?php echo $row_user['nama'] ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- end no register -->
                                            </div>
                                            <div class="col">
                                                <!-- kecamatan -->
                                                <div class="form-group row">
                                                    <label for="status" class="col-sm-2 col-form-label">Status</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="text" class="form-control" name="status" id="status" placeholder="Status" value="<?php echo $row['status'] ?>" style="width: 250px;">
                                                    </div>
                                                </div>
                                                <!-- end kecamatan -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- bulan -->
                                                <div class="form-group row">
                                                    <label for="id_produk" class="col-sm-2 col-form-label">Produk</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <select style="width: 250px;" class="form-select" id="id_produk" name="id_produk" required>
                                                            <option value="">Pilih Produk...</option>
                                                            <?php
                                                            $query_pro = "SELECT * FROM produk";
                                                            $result_pro = mysqli_query($konek, $query_pro);
                                                            while ($row_pro = mysqli_fetch_assoc($result_pro)) {
                                                            ?>
                                                                <option value="<?php echo $row_pro['id'] ?>" <?php if (!(strcmp($row_pro["id"], htmlentities($row["id_produk"], ENT_COMPAT, 'utf-8')))) {
                                                                                                                    echo "selected";
                                                                                                                } ?>><?php echo $row_pro['nm_produk'] ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- end bulan -->
                                            </div>
                                            <div class="col">
                                                <!-- tahun -->
                                                <div class="form-group row">
                                                    <label for="tgl_pesanan" class="col-sm-2 col-form-label">Tanggal Pesanan</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="date" class="form-control" name="tgl_pesanan" id="tgl_pesanan" placeholder="Tanggal Pesanan" value="<?php echo $row['tgl_pesanan'] ?>" style="width: 250px;">
                                                    </div>
                                                </div>
                                                <!-- end tahun -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- no_rmh_tangga -->
                                                <div class="form-group row">
                                                    <label for="ongkir" class="col-sm-2 col-form-label">Ongkir</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="number" class="form-control" name="ongkir" id="ongkir" value="<?php echo $row['ongkir'] ?>" style="width: 250px;">
                                                    </div>
                                                </div>
                                                <!-- end no_rmh_tangga -->
                                            </div>
                                            <div class="col">
                                                <div class="form-group row">
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="hidden" name="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <a class="btn btn-secondary btn-sm mb-3" href="data_pesanan.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                        <button type="submit" class="btn btn-success btn-sm mb-3" name="edit"><i class="fa fa fa-plus"></i> Edit Data</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
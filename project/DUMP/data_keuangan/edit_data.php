<?php
session_start();
include '../../setting/db.php';
include '../../setting/koneksi.php';

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}

$id = $_GET['id'];
$find = "SELECT * FROM keuangan WHERE id = $id";
$result = mysqli_query($konek, $find);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['edit'])) {
    $tanggal = $_POST['tanggal'];
    $total_pengeluaran = $_POST['total_pengeluaran'];
    $total_pemasukan = $_POST['total_pemasukan'];
    $keterangan = $_POST['keterangan'];
    $id_pesanan =  $_POST['id_pesanan'];
    $query = "UPDATE keuangan SET tanggal = '$tanggal', total_pengeluaran = '$total_pengeluaran', total_pemasukan = '$total_pemasukan', keterangan = '$keterangan', id_pesanan = '$id_pesanan' WHERE id = $id";
    $update = mysqli_query($konek, $query);

    if ($update) {
        echo "<script>
        alert('Data berhasil disimpan!');
        document.location.href='data_keuangan.php';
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

    <title>Edit Data Keuangan</title>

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
                                    <h6 class="m-0 font-weight-bold">Edit Data Keuangan</h6>
                                </div>
                                <div class="card-body">
                                    <br>
                                    <form action="" method="POST" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col">
                                                <!-- no register -->
                                                <div class="form-group row">
                                                    <label for="tanggal" class="col-sm-2 col-form-label">Tanggal</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="date" class="form-control" name="tanggal" id="tanggal" placeholder="Tanggal" value="<?php echo $row['tanggal'] ?>" style="width: 250px;">
                                                    </div>
                                                </div>
                                                <!-- end no register -->
                                            </div>
                                            <div class="col">
                                                <!-- kecamatan -->
                                                <div class="form-group row">
                                                    <label for="total_pengeluaran" class="col-sm-2 col-form-label">Total Pengeluaran</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="number" class="form-control" name="total_pengeluaran" id="total_pengeluaran" placeholder="Total Pengeluaran" value="<?php echo $row['total_pengeluaran'] ?>" style="width: 250px;">
                                                    </div>
                                                </div>
                                                <!-- end kecamatan -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- bulan -->
                                                <div class="form-group row">
                                                    <label for="total_pemasukan" class="col-sm-2 col-form-label">Total Pemasukan</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="number" class="form-control" name="total_pemasukan" id="total_pemasukan" placeholder="Total Pemasukan" value="<?php echo $row['total_pemasukan'] ?>" style="width: 250px;">
                                                    </div>
                                                </div>
                                                <!-- end bulan -->
                                            </div>
                                            <div class="col">
                                                <!-- tahun -->
                                                <div class="form-group row">
                                                    <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <textarea class="form-control" rows="3" placeholder="Keterangan Produk" id="keterangan" name="keterangan" style="width: 250px;"><?php echo $row['keterangan'] ?></textarea>
                                                    </div>
                                                </div>
                                                <!-- end tahun -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- no_rmh_tangga -->
                                                <div class="form-group row">
                                                    <label for="id_pesanan" class="col-sm-2 col-form-label">Pesanan</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <select style="width: 250px;" class="form-select" id="id_pesanan" name="id_pesanan" required>
                                                            <option value="">Pilih Pesanan...</option>
                                                            <?php
                                                            $query_pes = "SELECT * FROM pesanan";
                                                            $result_pes = mysqli_query($konek, $query_pes);
                                                            while ($row_pes = mysqli_fetch_assoc($result_pes)) {
                                                            ?>
                                                                <option value="<?php echo $row_pes['id'] ?>" <?php if (!(strcmp($row_pes["id"], htmlentities($row["id_pesanan"], ENT_COMPAT, 'utf-8')))) {
                                                                                                                    echo "selected";
                                                                                                                } ?>><?php echo $row_pes['tgl_pesanan'] ?></option>
                                                            <?php } ?>
                                                        </select>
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

                                        <a class="btn btn-secondary btn-sm mb-3" href="data_keuangan.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                        <button type="submit" class="btn btn-success btn-sm mb-3" name="edit"><i class="fa fa fa-plus"></i> Edit Data</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
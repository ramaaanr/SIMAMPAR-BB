<?php
session_start();
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}

$id = $_GET['id'];
$findSQL = "SELECT * FROM lokasi WHERE id = '$id'";
$result = mysqli_query($konek, $findSQL);
$data = mysqli_fetch_array($result);

if (isset($_POST['edit'])) {
    $nama_lokasi_baru = $_POST['nama_lokasi'];
    $nama_lokasi_lama = $data['nama_lokasi']; // ambil dari query awal

    $sql = "UPDATE lokasi SET nama_lokasi = '$nama_lokasi_baru' WHERE id = '$id'";
    mysqli_query($konek, $sql);

    // Catat aktivitas perubahan nama lokasi
    catatAktivitas("Mengedit Lokasi: '$nama_lokasi_lama' menjadi '$nama_lokasi_baru'");

    echo "<script>alert('Data Berhasil Diubah');</script>";
    echo '<meta http-equiv="refresh" content="1;url=data_lokasi.php">';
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

    <title>Edit Data Lokasi</title>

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
                                    <h6 class="m-0 font-weight-bold">Edit Data Lokasi</h6>
                                </div>
                                <div class="card-body">
                                    <br>
                                    <form action="" method="POST">
                                        <div class="row">
                                            <div class="col">
                                                <!-- Nama Lokasi -->
                                                <div class="form-group row">
                                                    <label for="nama_lokasi" class="col-sm-2 col-form-label">Nama Lokasi</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="nama_lokasi" id="nama_lokasi" placeholder="Masukkan Lokasi" style="width: 250px;" value="<?php echo $data['nama_lokasi'] ?>" required>
                                                    </div>
                                                </div>
                                                <!-- end Nama Lokasi -->
                                            </div>
                                        </div>
                                        <a class="btn btn-secondary btn-sm mb-3" href="data_lokasi.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                        <button type="submit" class="btn btn-primary btn-sm mb-3" name="edit" ><i class="fa fa fa-save"></i> Simpan</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
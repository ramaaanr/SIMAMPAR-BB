<?php
session_start();
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}

$id = $_GET['id'];
$findSQL = "SELECT * FROM divisi WHERE id = '$id'";
$result = mysqli_query($konek, $findSQL);
$data = mysqli_fetch_array($result);

if (isset($_POST['edit'])) {

    $nama_divisi_baru = $_POST['nama_divisi'];
    $nama_divisi_lama = $data['nama_divisi']; // ambil dari query awal

    $sql = "UPDATE divisi SET nama_divisi = '$nama_divisi_baru' WHERE id = '$id'";
    mysqli_query($konek, $sql);
        //$_SESSION['sukses_edit'] = 'Data berhasil disimpan!'; // Set session sukses
        //header('Location: data_divisi.php'); // Redirect ke halaman data_divisi }

    // Catat aktivitas perubahan nama divisi
    catatAktivitas("Mengedit Divisi: '$nama_divisi_lama' menjadi '$nama_divisi_baru'");

    echo "<script>alert('Data Berhasil Diubah');</script>";
    echo '<meta http-equiv="refresh" content="1;url=data_divisi.php">';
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

    <title>Data Hasil- Edit Data</title>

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
                                    <h6 class="m-0 font-weight-bold">Edit Data Divisi</h6>
                                </div>
                                <div class="card-body">
                                    <br>
                                    <form action="" method="POST">
                                        <div class="row">
                                            <div class="col">
                                                <!-- Nama Divisi -->
                                                <div class="form-group row">
                                                    <label for="nama_divisi" class="col-sm-2 col-form-label">Nama Divisi</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="nama_divisi" id="nama_divisi" placeholder="Masukkan Divisi" style="width: 250px;" value="<?php echo $data['nama_divisi'] ?>" required>
                                                    </div>
                                                </div>
                                                <!-- end Nama Divisi -->
                                            </div>
                                        </div>
                                        <a class="btn btn-secondary btn-sm mb-3" href="data_divisi.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                        <button type="submit" class="btn btn-primary btn-sm mb-3" name="edit" ><i class="fa fa fa-save"></i> Simpan</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
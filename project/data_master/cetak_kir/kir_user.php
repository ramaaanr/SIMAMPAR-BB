<?php
session_start();
include '../../setting/db.php';
include '../../setting/koneksi.php';

// Cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user'])) {
    header("location:../../login/halaman_login.php");
}

// Ambil data lokasi dari akun pengguna yang sedang login
$id_user = $_SESSION['id_user'];
$query_user = mysqli_query($konek, "SELECT id_lokasi FROM user WHERE id = '$id_user'");
$data_user = mysqli_fetch_array($query_user);
$lokasi_id = $data_user['id_lokasi'];

// Ambil nama lokasi dari tabel lokasi berdasarkan id_lokasi
$query_lokasi = mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '$lokasi_id'");
$data_lokasi = mysqli_fetch_array($query_lokasi);
$nama_lokasi = $data_lokasi['nama_lokasi'];

if (isset($_POST['print'])) {
    // Redirect ke halaman print dengan parameter lokasi yang diambil dari akun user
    echo '<meta http-equiv="refresh" content="1;url=../../cetak_laporan/cetak_kir.php?lokasi_id='.$lokasi_id.'">';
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

    <title>Print Data Lokasi</title>

    <!-- Custom fonts for this template-->
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" type="text/css">
    <!-- Custom styles for this template-->
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../../css/sb-admin-2.css" rel="stylesheet">
    <link href="../../css/style.css" rel="stylesheet">

</head>

<body id="page-top">
    <div id="wrapper">
        <?php include '../../template/sidebar.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include '../../template/header.php'; ?>
                <div class="container-fluid">

                    <section id="main-content">
                        <section class="wrapper">
                            <div class="card mb-4 mt-2">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold">Print Data Berdasarkan Lokasi</h6>
                                </div>
                                <div class="card-body">
                                    <br>
                                    <form action="" method="POST">
                                        <div class="row">
                                            <div class="col">
                                                <!-- Tampilkan nama lokasi sebagai teks biasa -->
                                                <div class="form-group row">
                                                    <label for="lokasi" class="col-sm-2 col-form-label">Lokasi</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" value="<?php echo $nama_lokasi; ?>" readonly style="width: 250px;">
                                                        <!-- Menyimpan id lokasi dalam input hidden -->
                                                        <input type="hidden" name="lokasi_id" value="<?php echo $lokasi_id; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-sm mt-3" name="print"><i class="fa fa fa-print"></i> Print Data</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
        </div>
    </div>
</body>

</html>

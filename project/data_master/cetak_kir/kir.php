    <?php
    session_start();
    include '../../setting/db.php';
    include '../../setting/koneksi.php';

    // cek apakah yang mengakses halaman ini sudah login
    if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
        header("location:../../login/halaman_login.php");
    }

    if (isset($_POST['print'])) {
        $lokasi_id = $_POST['lokasi'];

        // Redirect ke halaman print dengan parameter lokasi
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
        <!-- select2 -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
                                                    <!-- Combobox Lokasi -->
                                                    <div class="form-group row">
                                                        <label for="lokasi" class="col-sm-2 col-form-label">Pilih Lokasi</label>
                                                        <div class="col-sm-10">
                                                            <select class="form-control" name="lokasi" id="lokasi" style="width: 250px;" required>
                                                                <option value="">- Pilih Lokasi -</option>
                                                                <?php
                                                                // Query untuk mengambil data lokasi dari database
                                                                $query_lokasi = mysqli_query($konek, "SELECT * FROM lokasi");
                                                                while ($data_lokasi = mysqli_fetch_array($query_lokasi)) {
                                                                    echo '<option value="'.$data_lokasi['id'].'">'.$data_lokasi['nama_lokasi'].'</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <!-- end Combobox Lokasi -->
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

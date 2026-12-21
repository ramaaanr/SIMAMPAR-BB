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
    $id_inventaris = $_POST['nama_inventaris'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $biaya = $_POST['biaya'];

    // Proses upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp_gambar = $_FILES['gambar']['tmp_name'];
    $folder = '../../img/';
    move_uploaded_file($tmp_gambar, $folder.$gambar);

    // Query untuk insert data
    $query = "INSERT INTO riwayat_bangunan (id_inventaris, tanggal, keterangan, biaya, gambar) 
                VALUES ('$id_inventaris', '$tanggal', '$keterangan', '$biaya', '$gambar')";

    if (mysqli_query($konek, $query)) {
        // Ambil nama inventaris untuk log
        $nama_inventaris = '';
        $getNama = mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'");
        if ($row = mysqli_fetch_assoc($getNama)) {
            $nama_inventaris = $row['nama_inventaris'];
        }

        // Catat aktivitas
        catatAktivitas("Menambahkan Riwayat Bangunan: $nama_inventaris, Tanggal: $tanggal, Biaya: Rp.$biaya, Keterangan: $keterangan");

        echo "<script>alert('Data Berhasil Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_riwayat_bangunan.php">';
    } else {
        echo "<script>alert('Data Gagal Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_riwayat_bangunan.php">';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <title>Tambah Data Riwayat Bangunan</title>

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
                    <div class="card mb-4 mt-2">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold">Tambah Data Riwayat Bangunan</h6>
                        </div>
                        <div class="card-body">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="form-group row">
                                    <label for="nama_inventaris" class="col-sm-2 col-form-label">Nama/Kode Inventaris</label>
                                    <div class="col-sm-10">
                                        <select id="nama_inventaris" name="nama_inventaris" class="form-control" style="width:350px" required>
                                            <option value="">- Pilih Nama/Kode Inventaris -</option>
                                            <?php
                                            $query_inventaris = mysqli_query($konek, "SELECT id, nama_inventaris FROM inventaris WHERE kategori = 3");
                                            while ($data_inventaris = mysqli_fetch_array($query_inventaris)) {
                                                echo "<option value='$data_inventaris[id]'>$data_inventaris[nama_inventaris]</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="tanggal" class="col-sm-2 col-form-label">Tanggal Renovasi</label>
                                    <div class="col-sm-10">
                                        <input id="tanggal" type="date" name="tanggal" class="form-control" style="width:350px" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                                    <div class="col-sm-10">
                                        <textarea id="keterangan" name="keterangan" class="form-control" style="width:350px" required></textarea>
                                    </div>
                                </div>
                                
                                <div class="form-group row">
                                    <label for="biaya" class="col-sm-2 col-form-label">Biaya</label>
                                    <div class="col-sm-10">
                                        <div class="input-group" style="width:350px">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input id="biaya" type="text" name="biaya" class="form-control" placeholder="0" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="gambar" class="col-sm-2 col-form-label">Foto</label>
                                    <div class="col-sm-10">
                                        <input id="gambar" type="file" name="gambar" class="form-control" style="width:350px">
                                    </div>
                                </div>

                                <a class="btn btn-secondary btn-sm mb-3" href="data_riwayat_bangunan.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                <button type="submit" class="btn btn-primary btn-sm mb-3" name="tambah"><i class="fa fa fa-plus"></i> Tambah Data</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php include '../../template/footer.php'; ?>
        </div>
    </div>
</body>
</html>
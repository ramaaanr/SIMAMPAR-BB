<?php
session_start();
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
    exit();
}

$id = $_GET['id'];
$findSQL = "SELECT * FROM jabatan WHERE id = '$id'";
$result = mysqli_query($konek, $findSQL);
$data = mysqli_fetch_array($result);

if (isset($_POST['update'])) {
    $nama_pejabat = $_POST['nama_pejabat'];
    $nik = $_POST['nik'];
    $nama_jabatan = $_POST['nama_jabatan'];
    $id_divisi = $_POST['divisi'];
    $status = $_POST['status'];

    // Ambil nama divisi untuk log
    $getNamaDivisi = mysqli_query($konek, "SELECT nama_divisi FROM divisi WHERE id = '$id_divisi'");
    $rowDivisi = mysqli_fetch_assoc($getNamaDivisi);
    $nama_divisi = $rowDivisi['nama_divisi'];

    $sql = "UPDATE jabatan SET 
                nama_pejabat = '$nama_pejabat',
                nik = '$nik',
                nama_jabatan = '$nama_jabatan',
                id_divisi = '$id_divisi',
                status = '$status'
            WHERE id = '$id'";

    $query_update = mysqli_query($konek, $sql);

    if ($query_update) {
        catatAktivitas("Mengedit Data Jabatan: $nama_jabatan, NIK: $nik, Nama Pejabat: $nama_pejabat, Divisi: $nama_divisi, Status: $status");
        echo "<script>alert('Data Berhasil Diperbarui');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_jabatan.php">';
    } else {
        echo "<script>alert('Data Gagal Diperbarui');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_jabatan.php">';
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

    <title>Edit Data Jabatan</title>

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
                                    <h6 class="m-0 font-weight-bold">Edit Data Jabatan</h6>
                                </div>
                                <div class="card-body">
                                    <br>
                                    <form action="" method="POST">
                                        <div class="row">
                                            <div class="col">
                                                <!-- Nama Pejabat -->
                                                <div class="form-group row">
                                                    <label for="nama_pejabat" class="col-sm-2 col-form-label">Nama Pejabat</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="nama_pejabat" id="nama_pejabat" value="<?= $data['nama_pejabat']; ?>" style="width: 250px;" required>
                                                    </div>
                                                </div>
                                                <!-- end Nama Pejabat -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- NIK -->
                                                <div class="form-group row mt-2">
                                                    <label for="nik" class="col-sm-2 col-form-label">NIK</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="nik" id="nik" value="<?= $data['nik']; ?>" style="width: 250px;" required>
                                                    </div>
                                                </div>
                                                <!-- end NIK -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- Nama Jabatan -->
                                                <div class="form-group row mt-2">
                                                    <label for="nama_jabatan" class="col-sm-2 col-form-label">Nama Jabatan</label>
                                                    <div class="col-sm-10">
                                                        <select class="form-control" name="nama_jabatan" id="nama_jabatan" style="width: 250px;" required>
                                                            <option value="">- Pilih Nama Jabatan -</option>
                                                            <option value="Direktur" <?= $data['nama_jabatan'] == 'Direktur' ? 'selected' : ''; ?>>Direktur</option>
                                                            <option value="Kepala Bidang Ketatausahaan" <?= $data['nama_jabatan'] == 'Kepala Bidang Ketatausahaan' ? 'selected' : ''; ?>>Kepala Bidang Ketatausahaan</option>
                                                            <option value="Bendahara Barang" <?= $data['nama_jabatan'] == 'Bendahara Barang' ? 'selected' : ''; ?>>Bendahara Barang</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- end Nama Jabatan -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- Divisi -->
                                                <div class="form-group row mt-2">
                                                    <label for="divisi" class="col-sm-2 col-form-label">Divisi</label>
                                                    <div class="col-sm-10">
                                                        <select id="divisi" name="divisi" class="form-control" style="width: 250px;" required>
                                                            <option value="">- Pilih Divisi -</option>
                                                            <?php
                                                            // Query untuk mengambil data divisi dari tabel divisi
                                                            $query_divisi = mysqli_query($konek, "SELECT id, nama_divisi FROM divisi");
                                                            while ($divisi = mysqli_fetch_array($query_divisi)) {
                                                                // Jika ID divisi sama dengan ID divisi yang ada di database jabatan, set selected
                                                                $selected = ($divisi['id'] == $data['id_divisi']) ? "selected" : "";
                                                                echo "<option value='$divisi[id]' $selected>$divisi[nama_divisi]</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- end Divisi -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- Status -->
                                                <div class="form-group row mt-2">
                                                    <label for="status" class="col-sm-2 col-form-label">Status</label>
                                                    <div class="col-sm-10">
                                                        <select class="form-control" name="status" id="status" style="width: 250px;" required>
                                                            <option value="Aktif" <?= $data['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                                            <option value="Non Aktif" <?= $data['status'] == 'Non Aktif' ? 'selected' : ''; ?>>Non Aktif</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- end Status -->
                                            </div>
                                        </div>
                                        <a class="btn btn-secondary btn-sm mb-3" href="data_jabatan.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                        <button type="update" class="btn btn-primary btn-sm mb-3" name="update" ><i class="fa fa fa-save"></i> Simpan</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
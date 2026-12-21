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
    $username = $_POST['username'];
    $nama = $_POST['nama'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $no_telpon = $_POST['no_telpon'];
    $id_lokasi = $_POST['id_lokasi'];
    $level = $_POST['level'];
    $peran_approval = in_array($_POST['peran_approval'] ?? '', ['l1', 'l2'], true) ? $_POST['peran_approval'] : null;
    $keterangan = $_POST['keterangan'];

    // Ambil nama lokasi
    $q_lokasi = mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '$id_lokasi'");
    $data_lokasi = mysqli_fetch_assoc($q_lokasi);
    $nama_lokasi = $data_lokasi['nama_lokasi'] ?? '-';


    // Gunakan prepared statement untuk menghindari SQL injection
    $stmt = $konek->prepare("INSERT INTO user (username, nama, password, email, alamat, no_telpon, id_lokasi, level, peran_approval, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", $username, $nama, $password, $email, $alamat, $no_telpon, $id_lokasi, $level, $peran_approval, $keterangan);
    
    // Eksekusi statement
    if ($stmt->execute()) {
        catatAktivitas("Menambahkan Akun Baru: (Nama: $nama - Lokasi: $nama_lokasi - Level: $level)");


        echo "<script>alert('Data Berhasil Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_akun.php">';
    } else {
        echo "<script>alert('Data Gagal Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_akun.php">';
    }

    // Tutup statement
    $stmt->close();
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

    <title>Tambah Data User</title>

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
                                    <h6 class="m-0 font-weight-bold">Tambah Data Akun</h6>
                                </div>
                                <div class="card-body">
                                    <br>
                                    <form action="" method="POST">
                                        <div class="row">
                                            <div class="col">
                                                <!-- no register -->
                                                <div class="form-group row">
                                                    <label for="username" class="col-sm-2 col-form-label">Username</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan Username" style="width: 350px;" required>
                                                    </div>
                                                </div>
                                                <!-- end no register -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- no register -->
                                                <div class="form-group row">
                                                    <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan Nama" style="width: 350px;" required>
                                                    </div>
                                                </div>
                                                <!-- end no register -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- no register -->
                                                <div class="form-group row">
                                                    <label for="password" class="col-sm-2 col-form-label">Password</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="password" id="password" placeholder="Masukkan Password" style="width: 350px;" required>
                                                    </div>
                                                </div>
                                                <!-- end no register -->
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                                            <div class="col-sm-10">
                                                <textarea id="keterangan" name="keterangan" class="form-control" style="width:350px"></textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- no register -->
                                                <div class="form-group row">
                                                    <label for="email" class="col-sm-2 col-form-label">Email</label>
                                                    <div class="col-sm-10">
                                                        <input type="email" class="form-control" name="email" id="email" placeholder="Masukkan Email" style="width: 350px;">
                                                    </div>
                                                </div>
                                                <!-- end no register -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- no register -->
                                                <div class="form-group row">
                                                    <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="alamat" id="alamat" placeholder="Masukkan Alamat" style="width: 350px;">
                                                    </div>
                                                </div>
                                                <!-- end no register -->
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- no register -->
                                                <div class="form-group row">
                                                    <label for="no_telpon" class="col-sm-2 col-form-label">No Telpon</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="no_telpon" id="no_telpon" placeholder="Masukkan No Telpon" style="width: 350px;">
                                                    </div>
                                                </div>
                                                <!-- end no register -->
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="id_lokasi" class="col-sm-2 col-form-label">Lokasi</label>
                                            <div class="col-sm-10">
                                                <select id="id_lokasi" name="id_lokasi" class="form-control" style="width:200px" required>
                                                    <option value="">- Pilih Lokasi -</option>
                                                    <?php
                                                    $query_lokasi = mysqli_query($konek, "SELECT id, nama_lokasi FROM lokasi");
                                                    while ($data_lokasi = mysqli_fetch_array($query_lokasi)) {
                                                        echo "<option value='$data_lokasi[id]'>$data_lokasi[nama_lokasi]</option>";
                                                    }
                                                    ?>
                                                </select>
                                        <small class="form-text text-danger">Lokasi untuk Level "Admin" hanya untuk perantara agar terbaca/muncul di tabel akun (MOHON TETAP DIISI) !!!</small>

                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="level" class="col-sm-2 col-form-label">Level</label>
                                            <div class="col-sm-10"> 
                                                <select id="level" name="level" class="form-control" style="width:170px" required>
                                                    <option value="">- Pilih Level User -</option>
                                                    <option value="admin">Admin</option>
                                                    <option value="user">User</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="peran_approval" class="col-sm-2 col-form-label">Peran Approval</label>
                                            <div class="col-sm-10">
                                                <select id="peran_approval" name="peran_approval" class="form-control" style="width:220px">
                                                    <option value="">- Tidak Ada -</option>
                                                    <option value="l1">Approver L1 (Tingkat 1)</option>
                                                    <option value="l2">Approver L2 (Tingkat 2)</option>
                                                </select>
                                            </div>
                                        </div>

                                        <a class="btn btn-secondary btn-sm mb-3" href="data_akun.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                        <button type="submit" class="btn btn-primary btn-sm mb-3" name="tambah"><i class="fa fa fa-plus"></i> Tambah Data</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
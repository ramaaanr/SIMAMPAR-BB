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
    $alamat = $_POST['alamat'];
    $tahun_perolehan = $_POST['tahun_perolehan'];
    $cara_perolehan = $_POST['cara_perolehan'];
    $no_sertifikat = $_POST['no_sertifikat'];
    $luas = $_POST['luas'];
    $nilai_aset = $_POST['nilai_aset'];
    $status_kepemilikan = $_POST['status_kepemilikan'];
    $keterangan = $_POST['keterangan'];
    
    // Proses upload file dokumen
    $file_dokumen = $_FILES['file_dokumen']['name'];
    $tmp_name = $_FILES['file_dokumen']['tmp_name'];
    $upload_dir = '../../dokumen/';

    // Query untuk insert data
    $query = "INSERT INTO tanah (id_inventaris, alamat, tahun_perolehan, cara_perolehan, no_sertifikat, luas, nilai_aset, status_kepemilikan, keterangan, file_dokumen) 
                VALUES ('$id_inventaris', '$alamat', '$tahun_perolehan', '$cara_perolehan', '$no_sertifikat', '$luas', '$nilai_aset', '$status_kepemilikan', '$keterangan', '$file_dokumen')";

    if (mysqli_query($konek, $query)) {
        // Ambil nama inventaris untuk log
        $nama_inventaris = '';
        $getNama = mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'");
        if ($row = mysqli_fetch_assoc($getNama)) {
            $nama_inventaris = $row['nama_inventaris'];
        }

        // Catat aktivitas
        catatAktivitas("Menambahkan Data Tanah: $nama_inventaris, Alamat: $alamat, Tahun Perolehan: $tahun_perolehan,
                        Cara Perolehan: $cara_perolehan, No.Sertifikat: $no_sertifikat, Luas(m²): $luas, Nilai Aset: $nilai_aset,
                        Status Kepemilikan: $status_kepemilikan");

        echo "<script>alert('Data Berhasil Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_tanah.php">';
    } else {
        echo "<script>alert('Data Gagal Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_tanah.php">';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Tambah Data Tanah</title>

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
                                    <h6 class="m-0 font-weight-bold">Tambah Data Tanah</h6>
                                </div>
                                <div class="card-body">
                                    <form action="" method="POST" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-xl-5">
                                            <div class="form-group row">
                                                <label for="nama_inventaris" class="form-label">Nama/Kode Inventaris</label>
                                                <div class="col-sm-10">
                                                    <select id="nama_inventaris" name="nama_inventaris" class="form-control" style="width:350px" required>
                                                        <option value="">- Pilih Nama/Kode Inventaris -</option>
                                                        <?php
                                                        $query_inventaris = mysqli_query($konek, "SELECT id, nama_inventaris FROM inventaris WHERE kategori = 2");
                                                        while ($data_inventaris = mysqli_fetch_array($query_inventaris)) {
                                                            echo "<option value='$data_inventaris[id]'>$data_inventaris[nama_inventaris]</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="alamat" class="form-label">Alamat</label>
                                                <div class="col-sm-10">
                                                    <input id="alamat" type="text" name="alamat" class="form-control" style="width:350px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="tahun_perolehan" class="form-label">Tahun Perolehan</label>
                                                <div class="col-sm-10">
                                                <input type="number" name="tahun_perolehan" class="form-control" id="tahun_perolehan" style="width:100px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="cara_perolehan" class="form-label">Cara Perolehan</label>
                                                <div class="col-sm-10">
                                                <input type="text" name="cara_perolehan" class="form-control" id="cara_perolehan" style="width:350px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="no_sertifikat" class="form-label">Nomor Sertifikat</label>
                                                <div class="col-sm-10">
                                                <input type="text" name="no_sertifikat" class="form-control" id="no_sertifikat" style="width:350px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="luas" class="form-label">Luas</label>
                                                <div class="col-sm-10 mb-4">
                                                    <div class="input-group" style="width: 150px;">
                                                        <input type="number" name="luas" class="form-control" id="luas" required>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">(m²)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-5">
                                            <div class="form-group row">
                                                <label for="nilai_aset" class="form-label">Nilai Aset</label>
                                                <div class="col-sm-10">
                                                <input type="number" name="nilai_aset" class="form-control" id="nilai_aset" style="width:350px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="status_kepemilikan"class="form-label">Status Kepemilikan</label>
                                                <div class="col-sm-10">
                                                <input type="text" name="status_kepemilikan" class="form-control" id="status_kepemilikan" style="width:350px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="keterangan"class="form-label">Keterangan</label>
                                                <div class="col-sm-10">
                                                <textarea name="keterangan" class="form-control" id="keterangan" rows="3" style="width:500px"></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="file_dokumen" class="form-label">File Dokumen</label>
                                                <div class="col-sm-10">
                                                <input type="file" name="file_dokumen" class="form-control" id="file_dokumen"  style="width:500px">
                                                </div>
                                            </div>
                                        </div>

                                            <a class="btn btn-secondary btn-sm mb-3" href="data_tanah.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                            <button type="submit" class="btn btn-primary btn-sm mb-3" name="tambah"><i class="fa fa fa-plus"></i> Tambah Data</button>
                                    </form>
                                </div>
                            </div>
                        </section>
                    </section>

            <?php include '../../template/footer.php'; ?>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>
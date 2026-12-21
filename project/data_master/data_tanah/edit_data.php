<?php
session_start();
include '../../setting/db.php';
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';


// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}

$id = $_GET['id'];
$find = "SELECT * FROM tanah WHERE id = $id";
$result = mysqli_query($konek, $find);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $id_inventaris = $_POST['nama_inventaris'];
    $alamat = $_POST['alamat'];
    $tahun_perolehan = $_POST['tahun_perolehan'];
    $cara_perolehan = $_POST['cara_perolehan'];
    $no_sertifikat = $_POST['no_sertifikat'];
    $luas = $_POST['luas'];
    $nilai_aset = $_POST['nilai_aset'];
    $status_kepemilikan = $_POST['status_kepemilikan'];
    $keterangan = $_POST['keterangan'];

    // Ambil data lama
    $data_lama = mysqli_fetch_assoc(mysqli_query($konek, "SELECT * FROM tanah WHERE id = '$id'"));
    $id_inventaris_lama = $data_lama['id_inventaris'];

    // Ambil nama inventaris sebelum dan sesudah
    $nama_lama = '';
    $nama_baru = '';
    $getNamaLama = mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris_lama'");
    if ($rowLama = mysqli_fetch_assoc($getNamaLama)) {
        $nama_lama = $rowLama['nama_inventaris'];
    }

    $getNamaBaru = mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'");
    if ($rowBaru = mysqli_fetch_assoc($getNamaBaru)) {
        $nama_baru = $rowBaru['nama_inventaris'];
    }

    // Proses file
    if (isset($_POST['hapus_file_dokumen']) && $_POST['hapus_file_dokumen'] == 1) {
        if ($row['file_dokumen'] != '' && file_exists('../../dokumen/' . $row['file_dokumen'])) {
            unlink('../../dokumen/' . $row['file_dokumen']);
        }
        $file_dokumen = '';
    } else {
        if ($_FILES['file_dokumen']['name'] != '') {
            $file_dokumen = $_FILES['file_dokumen']['name'];
            $tmp_name = $_FILES['file_dokumen']['tmp_name'];
            $upload_dir = '../../dokumen/';
            move_uploaded_file($tmp_name, $upload_dir . $file_dokumen);
        } else {
            $file_dokumen = $row['file_dokumen'];
        }
    }

    // Simpan dulu log sebelum update
    $log = "Mengedit Data Tanah: 
    $nama_lama, Alamat: {$data_lama['alamat']}, Tahun: {$data_lama['tahun_perolehan']}, Cara: {$data_lama['cara_perolehan']}, 
    No.Sertifikat: {$data_lama['no_sertifikat']}, Luas: {$data_lama['luas']} m², Nilai Aset: {$data_lama['nilai_aset']}, 
    Status Kepemilikan: {$data_lama['status_kepemilikan']}
    Menjadi    -> $nama_baru, Alamat: $alamat, Tahun: $tahun_perolehan, Cara: $cara_perolehan, 
    No.Sertifikat: $no_sertifikat, Luas: $luas m², Nilai Aset: $nilai_aset, Status Kepemilikan: $status_kepemilikan";

    // Eksekusi update
    $query = "UPDATE tanah SET 
        id_inventaris = '$id_inventaris', 
        alamat = '$alamat', 
        tahun_perolehan = '$tahun_perolehan', 
        cara_perolehan = '$cara_perolehan', 
        no_sertifikat = '$no_sertifikat', 
        luas = '$luas', 
        nilai_aset = '$nilai_aset', 
        status_kepemilikan = '$status_kepemilikan', 
        keterangan = '$keterangan', 
        file_dokumen = '$file_dokumen' 
        WHERE id = '$id'";

    if (mysqli_query($konek, $query)) {
        catatAktivitas($log);
        echo "<script>alert('Data Berhasil Diupdate');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_tanah.php">';
    } else {
        echo "<script>alert('Data Gagal Diupdate');</script>";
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
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Edit Data Tanah</title>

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
                                <h6 class="m-0 font-weight-bold">Edit Data Tanah</h6>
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
                                                    $selected = ($row['id_inventaris'] == $data_inventaris['id']) ? 'selected' : '';
                                                    echo "<option value='$data_inventaris[id]' $selected>$data_inventaris[nama_inventaris]</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="alamat" class="form-label">Alamat</label>
                                        <div class="col-sm-10">
                                            <input id="alamat" type="text" name="alamat" class="form-control" value="<?php echo $row['alamat']; ?>" style="width:350px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="tahun_perolehan" class="form-label">Tahun Perolehan</label>
                                        <div class="col-sm-10">
                                        <input type="number" name="tahun_perolehan" class="form-control" id="tahun_perolehan" value="<?php echo $row['tahun_perolehan']; ?>" style="width:100px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="cara_perolehan" class="form-label">Cara Perolehan</label>
                                        <div class="col-sm-10">
                                        <input type="text" name="cara_perolehan" class="form-control" id="cara_perolehan" value="<?php echo $row['cara_perolehan']; ?>" style="width:350px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="no_sertifikat" class="form-label">Nomor Sertifikat</label>
                                        <div class="col-sm-10">
                                        <input type="text" name="no_sertifikat" class="form-control" id="no_sertifikat" value="<?php echo $row['no_sertifikat']; ?>" style="width:350px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="luas" class="form-label">Luas</label>
                                        <div class="col-sm-10 mb-4">
                                            <div class="input-group" style="width: 150px;">
                                                <input type="number" name="luas" class="form-control" id="luas" value="<?php echo $row['luas']; ?>" required>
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
                                            <div class="input-group" style="width:350px">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input id="nilai_aset" type="text" name="nilai_aset" class="form-control" placeholder="0" value="<?php echo $row['nilai_aset']; ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="status_kepemilikan"class="form-label">Status Kepemilikan</label>
                                        <div class="col-sm-10">
                                        <input type="text" name="status_kepemilikan" class="form-control" id="status_kepemilikan" value="<?php echo $row['status_kepemilikan']; ?>" style="width:350px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="keterangan"class="form-label">Keterangan</label>
                                        <div class="col-sm-10">
                                        <textarea name="keterangan" class="form-control" id="keterangan" rows="3" style="width:500px"><?php echo $row['keterangan']; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="file_dokumen" class="form-label">File Dokumen</label>
                                        <div class="col-sm-10">
                                            <!-- Tampilkan file dokumen lama jika ada -->
                                            <?php if ($row['file_dokumen'] != '') { ?>
                                                <p class="mt-2">File saat ini: <a href="../../dokumen/<?php echo $row['file_dokumen']; ?>" target="_blank"><?php echo $row['file_dokumen']; ?></a></p>
                                                <input type="checkbox" name="hapus_file_dokumen" value="1"> Hapus File Dokumen<br>
                                            <?php } ?>
                                            <input id="file_dokumen" type="file" name="file_dokumen" class="form-control mt-3" style="width:350px">
                                        </div>
                                    </div>
                                </div>

                                            <a class="btn btn-secondary btn-sm mb-3" href="data_tanah.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                            <button type="update" class="btn btn-primary btn-sm mb-3" name="update"><i class="fa fa fa-plus"></i> Edit Data</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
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
$find = "SELECT * FROM riwayat_bangunan WHERE id = $id";
$result = mysqli_query($konek, $find);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $id_inventaris = $_POST['nama_inventaris'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $biaya = $_POST['biaya'];

    // Cek apakah gambar akan dihapus
    if (isset($_POST['hapus_gambar']) && $_POST['hapus_gambar'] == 1) {
        // Hapus gambar dari folder jika file gambar ada
        if ($row['gambar'] != '' && file_exists('../../img/' . $row['gambar'])) {
            unlink('../../img/' . $row['gambar']);
        }
        $gambar = ''; // Kosongkan kolom gambar di database
    } else {
        // Jika ada gambar baru yang diupload
        if ($_FILES['gambar']['name'] != '') {
            $gambar = $_FILES['gambar']['name'];
            $tmp_name = $_FILES['gambar']['tmp_name'];
            $upload_dir = '../../img/';
            move_uploaded_file($tmp_name, $upload_dir . $gambar);
        } else {
            $gambar = $row['gambar']; // Jika tidak ada file baru, gunakan file lama
        }
    }

    // Ambil nama inventaris
    $nama_lama = '';
    $nama_baru = '';
    $getNamaLama = mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '{$row['id_inventaris']}'");
    if ($r1 = mysqli_fetch_assoc($getNamaLama)) {
        $nama_lama = $r1['nama_inventaris'];
    }
    $getNamaBaru = mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'");
    if ($r2 = mysqli_fetch_assoc($getNamaBaru)) {
        $nama_baru = $r2['nama_inventaris'];
    }

    $query = "UPDATE riwayat_bangunan SET 
    id_inventaris = '$id_inventaris', 
    tanggal = '$tanggal', 
    keterangan = '$keterangan', 
    biaya = '$biaya',
    gambar = '$gambar'
    WHERE id = '$id'";

    if (mysqli_query($konek, $query)) {
        // Log perubahan data
        catatAktivitas("Mengedit Riwayat Bangunan: 
        ($nama_lama, Tanggal: {$row['tanggal']}, Biaya: {$row['biaya']}, Keterangan: {$row['keterangan']})
        Menjadi → ($nama_baru, Tanggal: $tanggal, Biaya: $biaya, Keterangan: $keterangan)");


        echo "<script>alert('Data Berhasil Diupdate');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_riwayat_bangunan.php">';
    } else {
        echo "<script>alert('Data Gagal Diupdate');</script>";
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
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Edit Data Riwayat Bangunan</title>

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
                                <h6 class="m-0 font-weight-bold">Edit Data Riwayat Bangunan</h6>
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
                                                $selected = ($row['id_inventaris'] == $data_inventaris['id']) ? 'selected' : '';
                                                echo "<option value='$data_inventaris[id]' $selected>$data_inventaris[nama_inventaris]</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="tanggal" class="col-sm-2 col-form-label">Tanggal Renovasi</label>
                                    <div class="col-sm-10">
                                        <input id="tanggal" type="date" name="tanggal" class="form-control" style="width:350px" value="<?php echo $row['tanggal']; ?>" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="keterangan"class="col-sm-2 col-form-label">Keterangan</label>
                                    <div class="col-sm-10">
                                    <textarea name="keterangan" class="form-control" id="keterangan" rows="3" style="width:350px"><?php echo $row['keterangan']; ?></textarea>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="biaya" class="col-sm-2 col-form-label">Biaya</label>
                                    <div class="col-sm-10">
                                        <div class="input-group" style="width:350px">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input id="biaya" type="text" name="biaya" class="form-control" placeholder="0" value="<?php echo $row['biaya']; ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                        <label for="gambar" class="col-sm-2 col-form-label">Foto</label>
                                        <div class="col-sm-10">
                                            <!-- Tampilkan gambar lama jika ada -->
                                            <?php if ($row['gambar'] != '') { ?>
                                                <img src="../../img/<?php echo $row['gambar']; ?>" width="300" alt="Gambar Barang"><br>
                                                <input type="checkbox" name="hapus_gambar" value="1"> Hapus Gambar<br>
                                            <?php } ?>
                                            <input id="gambar" type="file" name="gambar" class="form-control" style="width:350px">
                                        </div>
                                    </div>

                                        <a class="btn btn-secondary btn-sm mb-3" href="data_riwayat_bangunan.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                        <button type="update" class="btn btn-primary btn-sm mb-3" name="update"><i class="fa fa fa-plus"></i> Edit Data</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
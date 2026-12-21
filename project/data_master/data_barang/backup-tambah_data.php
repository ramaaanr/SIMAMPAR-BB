<?php
session_start();
include '../../setting/db.php';
include '../../setting/koneksi.php';

$kel = $_SESSION['username'];
// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}

if (isset($_POST['tambah'])) {
    //$id_kategori = $_POST['id_kategori'];
    $nama_inventaris = $_POST['nama_inventaris'];
    $no_register = $_POST['no_register'];
    $merk = $_POST['merk'];
    $cara_perolehan = $_POST['cara_perolehan'];
    $tgl_perolehan = $_POST['tgl_perolehan'];
    $satuan = $_POST['satuan'];
    $kondisi_barang = $_POST['kondisi_barang'];
    $harga_perolehan = $_POST['harga_perolehan'];
    $id_lokasi = $_POST['id_lokasi'];
    $keterangan = $_POST['keterangan'];
    $umur_ekonomis = $_POST['umur_ekonomis'];
    
    // Proses upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp_gambar = $_FILES['gambar']['tmp_name'];
    $folder = '../../img/';
    move_uploaded_file($tmp_gambar, $folder.$gambar);
    // Query untuk insert data
    $query = "INSERT INTO barang (no_register, merk, cara_perolehan, tgl_perolehan, satuan, kondisi_barang, harga_perolehan, id_lokasi, keterangan, gambar, umur_ekonomis, id_inventaris) 
    VALUES ('$no_register', '$merk', '$cara_perolehan', '$tgl_perolehan', '$satuan', '$kondisi_barang', '$harga_perolehan', '$id_lokasi', '$keterangan', '$gambar', '$umur_ekonomis', '$id_inventaris')";
// $query = mysqli_query($konek, $sql);

    // $nm_produk = $_POST['nm_produk'];
    // $harga_produk = $_POST['harga_produk'];
    // $keterangan = $_POST['keterangan'];
    // $stok = $_POST['stok'];
    // $gambar = $_FILES['gambar']['name'];
    // $status = strtolower($_POST['status']);
    // $id_kategori =  $_POST['id_kategori'];
    // move_uploaded_file($_FILES['gambar']['tmp_name'], '../../img/' . $gambar);
    // $sql = "INSERT INTO produk VALUES (NULL, '$nm_produk', '$harga_produk', '$keterangan', '$stok', '$gambar','$id_kategori','$status')";

    if (mysqli_query($konek, $query)) {
        echo "<script>alert('Data Berhasil Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_barang.php">';
    } else {
        echo "<script>alert('Data Gagal Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=data_barang.php">';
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

    <title>Tambah Data Produk</title>

    <!-- Custom fonts for this template-->
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" type="text/css">
    <!-- Custom styles for this template-->
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">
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
                                    <h6 class="m-0 font-weight-bold">Tambah Data Produk</h6>
                                </div>
                                <div class="card-body">
                                    <br>
                                    <form action="" method="POST" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col">

                                            <div class="form-group row">
                                                <label for="nama_inventaris" class="col-sm-2 col-form-label">Nama/Kode Inventaris</label>
                                                <div class="col-sm-10">
                                                    <select id="nama_inventaris" name="nama_inventaris" class="form-control" style="width:350px" required>
                                                        <option value="">- Pilih Nama/Kode Inventaris -</option>
                                                        <?php
                                                        include '../../setting/koneksi.php';
                                                        $query_inventaris = mysqli_query($konek, "SELECT id, nama_inventaris FROM inventaris");
                                                        while ($data_inventaris = mysqli_fetch_array($query_inventaris)) {
                                                            echo "<option value='$data_inventaris[id]'>$data_inventaris[nama_inventaris]</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="nama_lokasi" class="col-sm-2 col-form-label">Nama Lokasi</label>
                                                <div class="col-sm-10">
                                                    <select id="nama_lokasi" name="id_lokasi" class="form-control" style="width:350px" required>
                                                        <option value="">- Pilih Nama Lokasi -</option>
                                                        <?php
                                                        $query_lokasi = mysqli_query($konek, "SELECT id, nama_lokasi FROM lokasi");
                                                        while ($data_lokasi = mysqli_fetch_array($query_lokasi)) {
                                                            echo "<option value='$data_lokasi[id]'>$data_lokasi[nama_lokasi]</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="nama_inventaris" class="col-sm-2 col-form-label">Nama Inventaris</label>
                                                <div class="col-sm-10">
                                                    <input id="nama_inventaris" type="text" name="nama_inventaris" class="form-control" placeholder="Masukkan Nama Inventaris" style="width:350px" >
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="no_register" class="col-sm-2 col-form-label">No Register</label>
                                                <div class="col-sm-10">
                                                    <input id="no_register" type="text" name="no_register" class="form-control" placeholder="Masukkan No Register" style="width:350px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="merk" class="col-sm-2 col-form-label">Merk</label>
                                                <div class="col-sm-10">
                                                    <input id="merk" type="text" name="merk" class="form-control" placeholder="Masukkan Merk" style="width:350px">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="cara_perolehan" class="col-sm-2 col-form-label">Cara Perolehan</label>
                                                <div class="col-sm-10">
                                                    <select id="cara_perolehan" name="cara_perolehan" class="form-control" style="width:350px" required>
                                                        <option value="Pembelian">Pembelian</option>
                                                        <option value="Kontrak">Kontrak</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="tgl_perolehan" class="col-sm-2 col-form-label">Tanggal Perolehan</label>
                                                <div class="col-sm-10">
                                                    <input id="tgl_perolehan" type="date" name="tgl_perolehan" class="form-control" style="width:350px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="satuan" class="col-sm-2 col-form-label">Satuan</label>
                                                <div class="col-sm-10">
                                                    <input id="satuan" type="text" name="satuan" class="form-control" placeholder="Masukkan Satuan" style="width:350px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="kondisi_barang" class="col-sm-2 col-form-label">Kondisi Barang</label>
                                                <div class="col-sm-10">
                                                    <select id="kondisi_barang" name="kondisi_barang" class="form-control" style="width:350px" required>
                                                        <option value="B">Baik</option>
                                                        <option value="KB">Kurang Baik</option>
                                                        <option value="RB">Rusak Berat</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="harga_perolehan" class="col-sm-2 col-form-label">Harga Perolehan</label>
                                                <div class="col-sm-10">
                                                    <input id="harga_perolehan" type="number" name="harga_perolehan" class="form-control" placeholder="Masukkan Harga Perolehan" style="width:350px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="umur_ekonomis" class="col-sm-2 col-form-label">Umur Ekonomis</label>
                                                <div class="col-sm-10">
                                                    <input id="umur_ekonomis" type="number" name="umur_ekonomis" class="form-control" placeholder="Masukkan Umur Ekonomis (dalam tahun)" style="width:350px" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                                                <div class="col-sm-10">
                                                    <textarea id="keterangan" name="keterangan" class="form-control" placeholder="Masukkan Keterangan" style="width:350px"></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="gambar" class="col-sm-2 col-form-label">Upload Foto</label>
                                                <div class="col-sm-10">
                                                    <input id="gambar" type="file" name="gambar" class="form-control" style="width:350px">
                                                </div>
                                            </div>

                                            <a class="btn btn-secondary btn-sm mb-3" href="data_barang.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                            <button type="submit" class="btn btn-primary btn-sm mb-3" name="tambah"><i class="fa fa fa-plus"></i> Tambah Data</button>
                                                <!-- PRODUK --
                                                <div class="form-group-row">
                                                    <label for="nm_produk" class="col-sm-2 col-form-label">Nama Produk</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="text" class="form-control" name="nm_produk" id="nm_produk" placeholder="Nama Produk" style="width: 250px;">
                                                    </div>
                                                </div>
                                                <!-- end PRODUK --
                                            </div>
                                            <div class="col">
                                                <!-- HARGA_PRODUK --
                                                <div class="form-group row">
                                                    <label for="harga_produk" class="col-sm-2 col-form-label">Harga Produk</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="number" class="form-control" name="harga_produk" id="harga_produk" placeholder="Harga Produk" style="width: 250px;" required>
                                                    </div>
                                                </div>
                                                <!-- end HARGA_PRODUK --
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- keterangan --
                                                <div class="form-group row">
                                                    <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <textarea class="form-control" rows="3" placeholder="Keterangan Produk" id="keterangan" name="keterangan" style="width: 250px;"></textarea>
                                                    </div>
                                                </div>
                                                <!-- end keterangan --
                                            </div>
                                            <div class="col">
                                                <!-- stok --
                                                <div class="form-group row">
                                                    <label for="stok" class="col-sm-2 col-form-label">Stok</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="number" class="form-control" name="stok" id="stok" placeholder="Stok" style="width: 250px;" required>
                                                    </div>
                                                </div>
                                                <!-- end stok --
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- GAMBAR_BARANG --
                                                <div class="form-group row">
                                                    <label for="gambar" class="col-sm-2 col-form-label">Gambar Barang</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="file" class="form-control" name="gambar" id="gambar" style="width: 250px;" required>
                                                    </div>
                                                </div>
                                                <!-- end GAMBAR_BARANG --
                                            </div>
                                            <div class="col">
                                                <div class="form-group row">
                                                    <label for="id_kategori" class="col-sm-2 col-form-label">Kategori</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <select style="width: 250px;" class="form-select" id="id_kategori" name="id_kategori" required>
                                                            <option value="">Pilih Kategori...</option>
                                                            <php
                                                            $query_ktg = "SELECT * FROM kategori";
                                                            $result_ktg = mysqli_query($konek, $query_ktg);
                                                            while ($row_ktg = mysqli_fetch_assoc($result_ktg)) {
                                                            ?>
                                                                <option value="<php echo $row_ktg['id'] ?>"><php echo $row_ktg['nm_produk'] ?></option>
                                                            <php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <!-- status --
                                                <div class="form-group row">
                                                    <label for="status" class="col-sm-2 col-form-label">Status</label>
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="text" class="form-control" name="status" id="status" placeholder="Masuk atau Keluar" style="width: 250px;" required>
                                                    </div>
                                                </div>
                                                <-- end status --
                                            </div>
                                            <div class="col">
                                                <div class="form-group row">
                                                    <div class="col-sm-10 mt-2">
                                                        <input type="hidden" name="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->

                                        <!-- <a class="btn btn-secondary btn-sm mb-3" href="data_produk.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                        <button type="submit" class="btn btn-primary btn-sm mb-3" name="tambah"><i class="fa fa fa-plus"></i> Tambah Data</button> -->
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
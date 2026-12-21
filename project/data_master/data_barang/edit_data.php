<?php
session_start();
include '../../setting/db.php';
include '../../setting/koneksi.php';

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmtFind = $konek->prepare("SELECT * FROM barang WHERE id = ? AND deleted_at IS NULL LIMIT 1");
$stmtFind->bind_param("i", $id);
$stmtFind->execute();
$row = $stmtFind->get_result()->fetch_assoc();

if (!$row) {
    echo "<script>alert('Data barang tidak ditemukan atau sudah dihapus.'); window.location='data_barang.php';</script>";
    exit();
}
if ($row['status_barang'] === 'Dimusnahkan') {
    echo "<script>alert('Barang berstatus Dimusnahkan terkunci dan tidak dapat diedit.'); window.location='data_barang.php';</script>";
    exit();
}

if (isset($_POST['update'])) {
    $id_inventaris = $_POST['nama_inventaris'];
    $merk = $_POST['merk'];
    $cara_perolehan = $_POST['cara_perolehan'];
    $tgl_perolehan = $_POST['tgl_perolehan'];
    $satuan = $_POST['satuan'];
    $kondisi_barang = $_POST['kondisi_barang'];
    $harga_perolehan = $_POST['harga_perolehan'];
    $id_lokasi = $_POST['id_lokasi'];
    $keterangan = $_POST['keterangan'];
    $umur_ekonomis = $_POST['umur_ekonomis'];
    $status_barang = $_POST['status_barang'];

    $data_lama = $row; // Menyimpan data sebelum diupdate
    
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

    // Misalnya, buat no_register baru berdasarkan ID barang
    $no_register = "REG" . str_pad($id_inventaris, 5, '0', STR_PAD_LEFT);

        
        $query = "UPDATE barang SET 
        merk = '$merk',
        cara_perolehan = '$cara_perolehan', 
        tgl_perolehan = '$tgl_perolehan', 
        satuan = '$satuan', 
        kondisi_barang = '$kondisi_barang', 
        harga_perolehan = '$harga_perolehan', 
        id_lokasi = '$id_lokasi', 
        keterangan = '$keterangan', 
        gambar = '$gambar', 
        umur_ekonomis = '$umur_ekonomis',
        status_barang = '$status_barang', 
        id_inventaris = '$id_inventaris' 
        WHERE id = '$id'";

    if (mysqli_query($konek, $query)) {
    // Ambil nama barang dari tabel inventaris
    $nama_barang_log = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'"))['nama_inventaris'];
    $nama_lokasi_lama = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '{$data_lama['id_lokasi']}'"))['nama_lokasi'];
    $nama_lokasi_baru = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '$id_lokasi'"))['nama_lokasi'];

    $no_register_lama = $data_lama['no_register'];
    $no_register_baru = $data_lama['no_register']; // Karena tidak berubah

    // Simpan data lama dari inventaris
    $id_inventaris_lama = $row['id_inventaris'];
    $nama_barang_lama = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris_lama'"))['nama_inventaris'];

    // Simpan data baru dari inventaris
    $nama_barang_baru = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'"))['nama_inventaris'];


    // Catat aktivitas edit
    include_once '../../log_aktivitas.php'; // jika belum di-include di atas
    catatAktivitas("Mengedit Data Barang:
    $nama_barang_lama, No.Register: $no_register_lama, Merk: {$data_lama['merk']}, 
    Cara Perolehan: {$data_lama['cara_perolehan']}, Tgl Perolehan: {$data_lama['tgl_perolehan']}, Satuan: {$data_lama['satuan']}, 
    Harga Perolehan: Rp.{$data_lama['harga_perolehan']}, Lokasi: $nama_lokasi_lama, Umur Ekonomis: {$data_lama['umur_ekonomis']}, 
    Kondisi Barang: {$data_lama['kondisi_barang']}, Status: {$data_lama['status_barang']}, Keterangan: {$data_lama['keterangan']}
    → $nama_barang_baru, No.Register: $no_register_baru, Merk: $merk, Cara Perolehan: $cara_perolehan, Tgl Perolehan: $tgl_perolehan, 
    Satuan: $satuan, Harga Perolehan: Rp.$harga_perolehan, Lokasi: $nama_lokasi_baru, Umur Ekonomis: $umur_ekonomis, 
    Kondisi Barang: $kondisi_barang, Status: $status_barang, Keterangan: $keterangan");

    echo "<script>alert('Data Berhasil Diupdate');</script>";
    echo '<meta http-equiv="refresh" content="1;url=data_barang.php">';
    } else {
        echo "<script>alert('Data Gagal Diupdate');</script>";
        echo '<meta http-equiv="refresh" content="1;url=edit_data.php?id=' . $id_barang . '">';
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

    <title>Edit Data Barang</title>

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
                                    <h6 class="m-0 font-weight-bold">Edit Data Barang</h6>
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
                                                        $query_inventaris = mysqli_query($konek, "SELECT id, nama_inventaris FROM inventaris WHERE kategori = 1");
                                                        while ($data_inventaris = mysqli_fetch_array($query_inventaris)) {
                                                            $selected = ($row['id_inventaris'] == $data_inventaris['id']) ? 'selected' : '';
                                                            echo "<option value='$data_inventaris[id]' $selected>$data_inventaris[nama_inventaris]</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="no_register" class="form-label">No Register</label>
                                                <div class="col-sm-10">
                                                    <input id="no_register" type="text" name="no_register" class="form-control" style="width:350px" value="<?php echo $row['no_register']; ?>" readonly>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="merk" class="form-label">Merk</label>
                                                <div class="col-sm-10">
                                                    <input id="merk" type="text" name="merk" class="form-control" style="width:350px" value="<?php echo $row['merk']; ?>" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="cara_perolehan" class="form-label">Cara Perolehan</label>
                                                <div class="col-sm-10">
                                                    <select id="cara_perolehan" name="cara_perolehan" class="form-control" style="width:200px" required>
                                                        <option value="Pembelian Langsung" <?php echo ($row['cara_perolehan'] == 'Pembelian Langsung') ? 'selected' : ''; ?>>Pembelian Langsung</option>
                                                        <option value="Kontrak" <?php echo ($row['cara_perolehan'] == 'Kontrak') ? 'selected' : ''; ?>>Kontrak</option>
                                                        <option value="Hibah" <?php echo ($row['cara_perolehan'] == 'Hibah') ? 'selected' : ''; ?>>Hibah</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="tgl_perolehan" class="form-label">Tanggal Perolehan</label>
                                                <div class="col-sm-10">
                                                    <input id="tgl_perolehan" type="date" name="tgl_perolehan" class="form-control" style="width:350px" value="<?php echo $row['tgl_perolehan']; ?>" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="satuan" class="form-label">Satuan</label>
                                                <div class="col-sm-10">
                                                    <input id="satuan" type="text" name="satuan" class="form-control" style="width:350px" value="<?php echo $row['satuan']; ?>" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="kondisi_barang" class="form-label">Kondisi Barang</label>
                                                <div class="col-sm-10">
                                                    <select id="kondisi_barang" name="kondisi_barang" class="form-control" style="width:200px" required>
                                                        <option value="B" <?php echo ($row['kondisi_barang'] == 'B') ? 'selected' : ''; ?>>Baik</option>
                                                        <option value="KB" <?php echo ($row['kondisi_barang'] == 'KB') ? 'selected' : ''; ?>>Kurang Baik</option>
                                                        <option value="RB" <?php echo ($row['kondisi_barang'] == 'RB') ? 'selected' : ''; ?>>Rusak Berat</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-5">
                                            <div class="form-group row">
                                            <label for="harga_perolehan" class="form-label">Harga Perolehan</label>
                                            <div class="col-sm-10">
                                                <div class="input-group" style="width:350px">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Rp</span>
                                                    </div>
                                                    <input id="harga_perolehan" type="text" name="harga_perolehan" class="form-control" placeholder="0" value="<?php echo $row['harga_perolehan']; ?>" required>
                                                </div>
                                            </div>
                                        </div>

                                            <div class="form-group row">
                                                <label for="id_lokasi" class="form-label">Lokasi</label>
                                                <div class="col-sm-10">
                                                    <select id="id_lokasi" name="id_lokasi" class="form-control" style="width:350px" required>
                                                        <option value="">- Pilih Lokasi -</option>
                                                        <?php
                                                        $query_lokasi = mysqli_query($konek, "SELECT id, nama_lokasi FROM lokasi");
                                                        while ($data_lokasi = mysqli_fetch_array($query_lokasi)) {
                                                            $selected = ($row['id_lokasi'] == $data_lokasi['id']) ? 'selected' : '';
                                                            echo "<option value='$data_lokasi[id]' $selected>$data_lokasi[nama_lokasi]</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="keterangan" class="form-label">Keterangan</label>
                                                <div class="col-sm-10">
                                                    <textarea id="keterangan" name="keterangan" class="form-control" style="width:350px"><?php echo $row['keterangan']; ?></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="umur_ekonomis" class="form-label">Umur Ekonomis</label>
                                                <div class="col-sm-10">
                                                    <input id="umur_ekonomis" type="number" name="umur_ekonomis" class="form-control" style="width:100px" value="<?php echo $row['umur_ekonomis']; ?>" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="gambar" class="form-label">Gambar</label>
                                                <div class="col-sm-10">
                                                    <!-- Tampilkan gambar lama jika ada -->
                                                    <?php if ($row['gambar'] != '') { ?>
                                                        <img src="../../img/<?php echo $row['gambar']; ?>" width="300" alt="Gambar Barang"><br>
                                                        <input type="checkbox" name="hapus_gambar" value="1"> Hapus Gambar<br>
                                                    <?php } ?>
                                                    <input id="gambar" type="file" name="gambar" class="form-control" style="width:350px">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="status_barang" class="form-label">Kondisi Barang</label>
                                                <div class="col-sm-10 mb-4">
                                                    <select id="status_barang" name="status_barang" class="form-control" style="width:190px" required>
                                                        <option value="Aktif" <?php echo ($row['status_barang'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                                                        <option value="Non Aktif" <?php echo ($row['status_barang'] == 'Non Aktif') ? 'selected' : ''; ?>>Non Aktif</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <a class="btn btn-secondary btn-sm mb-3" href="data_barang.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                        <button type="submit" class="btn btn-primary btn-sm mb-3" name="update"><i class="fa fa fa-plus"></i> Edit Data</button>
                                    </form>
                                </div>
                            </div>
                </div>
            </div>
            </section>
            </section>

            <?php include '../../template/footer.php'; ?>
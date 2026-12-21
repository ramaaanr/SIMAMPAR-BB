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
    $id_inventaris = $_POST['nama_inventaris']; // Mengambil ID inventaris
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
    
    // Proses upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp_gambar = $_FILES['gambar']['tmp_name'];
    $folder = '../../img/';
    move_uploaded_file($tmp_gambar, $folder.$gambar);

    // Query untuk mendapatkan no_register terbaru berdasarkan id_inventaris
    $query_register = "SELECT MAX(no_register) as max_register FROM barang WHERE id_inventaris = '$id_inventaris'";
    $result_register = mysqli_query($konek, $query_register);
    $row_register = mysqli_fetch_assoc($result_register);
    $no_register = sprintf("%04d", $row_register['max_register'] + 1); //Menambahkan angka nol di depan nomor & Jika sama, tambahkan angka

    // Query untuk insert data
    $query = "INSERT INTO barang (no_register, merk, cara_perolehan, tgl_perolehan, satuan, kondisi_barang, harga_perolehan, id_lokasi, keterangan, gambar, umur_ekonomis, id_inventaris, status_barang) 
    VALUES ('$no_register', '$merk', '$cara_perolehan', '$tgl_perolehan', '$satuan', '$kondisi_barang', '$harga_perolehan', '$id_lokasi', '$keterangan', '$gambar', '$umur_ekonomis', '$id_inventaris', '$status_barang')";

    if (mysqli_query($konek, $query)) {
    // Catat aktivitas setelah berhasil tambah
    $nama_barang_log = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'"))['nama_inventaris'];
    // Ambil nama lokasi berdasarkan ID
    $nama_lokasi_log = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '$id_lokasi'"))['nama_lokasi'];

    catatAktivitas("Menambahkan Data Barang: $nama_barang_log, No Register: $no_register, Merk: $merk, 
    Cara Perolehan: $cara_perolehan, Tanggal Perolehan: $tgl_perolehan, Satuan: $satuan, Harga Perolehan: Rp.$harga_perolehan, 
    Lokasi: $nama_lokasi_log, Umur Ekonomis: $umur_ekonomis, Kondisi Barang: $kondisi_barang, Status: $status_barang, Keterangan: $keterangan");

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

    <title>Tambah Data Barang</title>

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
                            <h6 class="m-0 font-weight-bold">Tambah Data Barang</h6>
                        </div>
                        <div class="card-body">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-xl-5">
                                    <div class="form-group row">
                                        <label for="nama_inventaris" class="form-label">Nama/Kode Inventaris</label>
                                        <div class="col-sm-7">
                                            <select id="nama_inventaris" name="nama_inventaris" class="form-control" style="width:350px" required>
                                                <option value="">- Pilih Nama/Kode Inventaris -</option>
                                                <?php
                                                $query_inventaris = mysqli_query($konek, "SELECT id, nama_inventaris FROM inventaris WHERE kategori = 1");
                                                while ($data_inventaris = mysqli_fetch_array($query_inventaris)) {
                                                    echo "<option value='$data_inventaris[id]'>$data_inventaris[nama_inventaris]</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="no_register" class="form-label">No Register</label>
                                        <div class="col-sm-7">
                                            <input id="no_register" type="text" name="no_register" class="form-control" style="width:350px" readonly>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="merk" class="form-label">Merk</label>
                                        <div class="col-sm-7">
                                            <input id="merk" type="text" name="merk" class="form-control" style="width:350px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="cara_perolehan" class="form-label">Cara Perolehan</label>
                                        <div class="col-sm-7">
                                            <select id="cara_perolehan" name="cara_perolehan" class="form-control" style="width:200px" required>
                                                <option value="">- Pilih Cara Perolehan -</option>
                                                <option value="Pembelian Langsung">Pembelian Langsung</option>
                                                <option value="Kontrak">Kontrak</option>
                                                <option value="Hibah">Hibah</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="tgl_perolehan" class="form-label">Tanggal Perolehan</label>
                                        <div class="col-sm-7">
                                            <input id="tgl_perolehan" type="date" name="tgl_perolehan" class="form-control" style="width:350px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="satuan" class="form-label">Satuan</label>
                                        <div class="col-sm-7">
                                            <input id="satuan" type="text" name="satuan" class="form-control" style="width:350px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="kondisi_barang" class="form-label">Kondisi Barang</label>
                                        <div class="col-sm-7 mb-3">
                                            <select id="kondisi_barang" name="kondisi_barang" class="form-control" style="width:200px" required>
                                                <option value="">- Pilih Kondisi Barang -</option>
                                                <option value="B">Baik</option>
                                                <option value="KB">Kurang Baik</option>
                                                <option value="RB">Rusak Berat</option>
                                            </select>
                                        </div>
                                    </div>

                                    <a class="btn btn-secondary btn-sm mb-3" href="data_barang.php"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                    <button type="submit" class="btn btn-primary btn-sm mb-3" name="tambah"><i class="fa fa fa-plus"></i> Tambah Data</button>
                                </div>

                                <div class="col-xl-5">

                                    <div class="form-group row">
                                        <label for="harga_perolehan" class="form-label">Harga Perolehan</label>
                                        <div class="col-sm-7">
                                            <div class="input-group" style="width:350px">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input id="harga_perolehan" type="text" name="harga_perolehan" class="form-control" placeholder="0" required>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <label for="id_lokasi" class="form-label">Lokasi</label>
                                        <div class="col-sm-7">
                                            <select id="id_lokasi" name="id_lokasi" class="form-control" style="width:350px" required>
                                                <option value="">- Pilih Lokasi -</option>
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
                                        <label for="keterangan" class="form-label">Keterangan</label>
                                        <div class="col-sm-7">
                                            <textarea id="keterangan" name="keterangan" class="form-control" style="width:350px"></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="umur_ekonomis" class="form-label">Umur Ekonomis</label>
                                        <div class="col-sm-7">
                                            <input id="umur_ekonomis" type="number" name="umur_ekonomis" class="form-control" style="width:100px" placeholder="(Tahun)" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="gambar" class="form-label">Gambar Barang</label>
                                        <div class="col-sm-7">
                                            <input id="gambar" type="file" name="gambar" class="form-control" style="width:350px">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="status_barang" class="form-label">Status Barang</label>
                                        <div class="col-sm-7">
                                            <select id="status_barang" name="status_barang" class="form-control" style="width:190px" required>
                                                <option value="">- Pilih Status Barang -</option>
                                                <option value="Aktif">Aktif</option>
                                                <option value="Non Aktif">Non Aktif</option>
                                            </select>
                                        </div>
                                    </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php include '../../template/footer.php'; ?>
        </div>
    </div>
    
    <!-- untuk mengimpor library jQuery versi 3.6.0 -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Ambil nomor register terbaru secara otomatis berdasarkan pilihan nama inventaris
            $('#nama_inventaris').change(function() {
                var id_inventaris = $(this).val();
                if (id_inventaris != '') {
                    $.ajax({
                        url: 'get_register.php',
                        method: 'POST',
                        data: {id_inventaris: id_inventaris},
                        success: function(response) {
                            $('#no_register').val(response);
                        }
                    });
                }
            });
        });
    </script>

</body>
</html>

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

// Simpan data perbaikan
if (isset($_POST['tambah'])) {
    $id_barang = isset($_POST['id_barang']) ? (int) $_POST['id_barang'] : 0;
    $id_inventaris = $_POST['nama_inventaris']; // Mengambil ID inventaris
    $jenis_perbaikan = $_POST['jenis_perbaikan'];
    $biaya = $_POST['biaya'];
    $tgl_mulai = $_POST['tgl_mulai'];
    $tgl_selesai = $_POST['tgl_selesai'];
    $keterangan = $_POST['keterangan'];

    $stmtBrg = $konek->prepare("SELECT id, id_inventaris, no_register, status_barang, deleted_at FROM barang WHERE id = ? LIMIT 1");
    $stmtBrg->bind_param("i", $id_barang);
    $stmtBrg->execute();
    $brgData = $stmtBrg->get_result()->fetch_assoc();
    if (!$brgData || $brgData['deleted_at'] !== null || $brgData['status_barang'] === 'Dimusnahkan') {
        echo "<script>alert('Unit barang tidak valid atau sudah dimusnahkan.'); window.location='tambah_perbaikan_aset.php';</script>";
        exit();
    }
    $id_inventaris = $brgData['id_inventaris'];

// Hitung jumlah data perbaikan dari inventaris yang sama
$q = mysqli_query($konek, "SELECT COUNT(*) as total FROM perbaikan_aset WHERE id_inventaris = '$id_inventaris'");
$data = mysqli_fetch_assoc($q);

// Buat no_register baru
$urutan = $data['total'] + 1;
$no_register = str_pad($urutan, 4, '0', STR_PAD_LEFT);

    $stmtIns = $konek->prepare("INSERT INTO perbaikan_aset (id_barang, id_inventaris, no_register, jenis_perbaikan, biaya, tgl_mulai, tgl_selesai, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmtIns->bind_param("iississs", $id_barang, $id_inventaris, $no_register, $jenis_perbaikan, $biaya, $tgl_mulai, $tgl_selesai, $keterangan);

    if ($stmtIns->execute()) {
    // Catat aktivitas setelah berhasil tambah
    $nama_barang_log = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'"))['nama_inventaris'];

    catatAktivitas("Menambahkan Perbaikan Aset: $nama_barang_log, No Register: $no_register, Jenis Perbaikan: $jenis_perbaikan, 
    Biaya: $biaya, Tanggal Mulai: $tgl_mulai, Tanggal Selesai: $tgl_selesai, Keterangan: $keterangan");

        echo "<script>alert('Data Berhasil Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=perbaikan_aset.php">';
    } else {
        echo "<script>alert('Data Gagal Ditambahkan');</script>";
        echo '<meta http-equiv="refresh" content="1;url=perbaikan_aset.php">';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Tambah Perbaikan Aset</title>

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
                            <h6 class="m-0 font-weight-bold">Tambah Perbaikan Aset</h6>
                        </div>
                        <div class="card-body">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-xl-4">
                                    <div class="form-group row">
                                        <label for="nama_inventaris" class="form-label">Nama/Kode Inventaris</label>
                                        <div class="col-sm-7">
                                            <select id="nama_inventaris" name="nama_inventaris" class="form-control" style="width:350px" required>
                                                <option value="">- Pilih Nama/Kode Inventaris -</option>
                                                <?php
                                                $query_inventaris = mysqli_query($konek, "SELECT id, nama_inventaris FROM inventaris WHERE kategori IN (2, 3)");
                                                while ($data_inventaris = mysqli_fetch_array($query_inventaris)) {
                                                    echo "<option value='$data_inventaris[id]'>$data_inventaris[nama_inventaris]</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="id_barang" class="form-label">Unit Barang</label>
                                        <div class="col-sm-7">
                                            <select id="id_barang" name="id_barang" class="form-control" style="width:350px" required>
                                                <option value="">- Pilih Unit Barang -</option>
                                                <?php
                                                $qUnit = mysqli_query($konek, "SELECT b.id, b.no_register, b.merk, i.nama_inventaris FROM barang b JOIN inventaris i ON b.id_inventaris = i.id WHERE b.deleted_at IS NULL AND b.status_barang != 'Dimusnahkan' ORDER BY i.nama_inventaris ASC, b.no_register ASC");
                                                while ($u = mysqli_fetch_assoc($qUnit)) {
                                                    echo '<option value="' . (int) $u['id'] . '">' . htmlspecialchars($u['nama_inventaris'] . ' - Reg ' . $u['no_register'] . ' (' . $u['merk'] . ')', ENT_QUOTES, 'UTF-8') . '</option>';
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
                                        <label for="jenis_perbaikan">Jenis Perbaikan</label>
                                        <div class="col-sm-7">
                                        <input type="text" name="jenis_perbaikan" class="form-control" style="width:350px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="biaya">Biaya</label>
                                        <div class="col-sm-7">
                                        <input type="number" name="biaya" class="form-control" style="width:350px" required>
                                        </div>
                                    </div>

                                    <button type="submit" name="tambah" class="btn btn-success btn-sm mb-3"><i class="fa fa fa-plus"></i> Tambah Data</button>
                                    <a href="perbaikan_aset.php" class="btn btn-secondary btn-sm mb-3"><i class="fa fa fa-arrow-left"></i> Batal</a>
                                </div>

                                    <div class="col-xl-5">

                                    <div class="form-group row">
                                        <label for="tgl_mulai">Tanggal Mulai</label>
                                        <div class="col-sm-7">
                                        <input type="date" name="tgl_mulai" class="form-control" style="width:350px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="tgl_selesai">Tanggal Selesai</label>
                                        <div class="col-sm-7">
                                        <input type="date" name="tgl_selesai" class="form-control" style="width:350px" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="keterangan">Keterangan</label>
                                        <div class="col-sm-7">
                                        <textarea name="keterangan" class="form-control"></textarea>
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

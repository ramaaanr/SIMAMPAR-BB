<?php
session_start();
include '../../setting/db.php';
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

if (!isset($_SESSION['id_user']) || $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
    exit();
}

$id = $_GET['id']; // ID dari perbaikan_aset
$query = mysqli_query($konek, "SELECT * FROM perbaikan_aset WHERE id = '$id'");
$data = mysqli_fetch_array($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location='perbaikan_aset.php';</script>";
    exit();
}

if (isset($_POST['update'])) {
    $id_inventaris = $_POST['nama_inventaris'];
    $jenis_perbaikan = $_POST['jenis_perbaikan'];
    $biaya = $_POST['biaya'];
    $tgl_mulai = $_POST['tgl_mulai'];
    $tgl_selesai = $_POST['tgl_selesai'];
    $keterangan = $_POST['keterangan'];

        if ($data['id_inventaris'] != $id_inventaris) {
            $query_register = mysqli_query($konek, "SELECT COUNT(*) as total FROM perbaikan_aset WHERE id_inventaris = '$id_inventaris'");
            $total = mysqli_fetch_assoc($query_register)['total'];
            $no_register = str_pad($total + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $no_register = $data['no_register'];
        }


        // Ambil data lama dan nama barang
    $nama_barang_lama = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '{$data['id_inventaris']}'"))['nama_inventaris'];
    $nama_barang_baru = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'"))['nama_inventaris'];

    $query_update = "UPDATE perbaikan_aset SET 
        id_inventaris = '$id_inventaris',
        no_register = '$no_register',
        jenis_perbaikan = '$jenis_perbaikan',
        biaya = '$biaya',
        tgl_mulai = '$tgl_mulai',
        tgl_selesai = '$tgl_selesai',
        keterangan = '$keterangan'
        WHERE id = '$id'";

    if (mysqli_query($konek, $query_update)) {
        // Ambil nama inventaris untuk log
        $nama_barang_log = mysqli_fetch_array(mysqli_query($konek, "SELECT nama_inventaris FROM inventaris WHERE id = '$id_inventaris'"))['nama_inventaris'];

        catatAktivitas("Mengedit Perbaikan Aset:
        {$nama_barang_lama}, No.Register: {$data['no_register']}, Jenis Perbaikan: {$data['jenis_perbaikan']}, Biaya: Rp.{$data['biaya']}, 
        Tanggal Mulai: {$data['tgl_mulai']}, Tanggal Selesai: {$data['tgl_selesai']}
        → $nama_barang_baru, No.Register: $no_register, Jenis Perbaikan: $jenis_perbaikan, Biaya: Rp.$biaya, 
        Tanggal Mulai: $tgl_mulai, Tanggal Selesai: $tgl_selesai");

        echo "<script>alert('Data Berhasil Diperbarui');</script>";
        echo '<meta http-equiv="refresh" content="1;url=perbaikan_aset.php">';
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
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

    <title>Edit Perbaikan Aset</title>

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
                                        <div class="col-xl-4">
                                            <div class="form-group row">
                                                <label for="nama_inventaris" class="form-label">Nama/Kode Inventaris</label>
                                                <div class="col-sm-10">
                                                    <select id="nama_inventaris" name="nama_inventaris" class="form-control" style="width:350px" required>
                                                        <option value="">- Pilih Nama/Kode Inventaris -</option>
                                                        <?php
                                                        $query_inventaris = mysqli_query($konek, "SELECT id, nama_inventaris FROM inventaris WHERE kategori IN (2, 3)");
                                                        while ($data_inventaris = mysqli_fetch_array($query_inventaris)) {
                                                            $selected = ($data['id_inventaris'] == $data_inventaris['id']) ? 'selected' : '';
                                                            echo "<option value='$data_inventaris[id]' $selected>$data_inventaris[nama_inventaris]</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="no_register" class="form-label">No Register</label>
                                                <div class="col-sm-10">
                                                    <input id="no_register" type="text" name="no_register" class="form-control" style="width:350px" value="<?php echo $data['no_register']; ?>" readonly>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="jenis_perbaikan" class="form-label">Jenis Perbaikan</label>
                                                <div class="col-sm-10">
                                                    <input id="jenis_perbaikan" type="text" name="jenis_perbaikan" class="form-control" style="width:350px" value="<?php echo $data['jenis_perbaikan']; ?>" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="biaya" class="form-label">Biaya</label>
                                                <div class="col-sm-10">
                                                    <input id="biaya" type="text" name="biaya" class="form-control" style="width:350px" value="<?php echo $data['biaya']; ?>" required>
                                                </div>
                                            </div>

                                            <button type="submit" name="update" class="btn btn-success btn-sm mb-3"><i class="fas fa-save"></i> Edit Data</button>
                                            <a href="perbaikan_aset.php" class="btn btn-secondary btn-sm mb-3"><i class="fas fa-arrow-left"></i> Batal</a>
                                        </div>

                                            <div class="col-xl-5">

                                                <div class="form-group row">
                                                    <label for="tgl_mulai" class="form-label">Tanggal Mulai</label>
                                                    <div class="col-sm-10">
                                                        <input id="tgl_mulai" type="date" name="tgl_mulai" class="form-control" style="width:350px" value="<?php echo $data['tgl_mulai']; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="tgl_selesai" class="form-label">Tanggal Selesai</label>
                                                    <div class="col-sm-10">
                                                        <input id="tgl_selesai" type="date" name="tgl_selesai" class="form-control" style="width:350px" value="<?php echo $data['tgl_selesai']; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="keterangan" class="form-label">Keterangan</label>
                                                    <div class="col-sm-10">
                                                        <textarea id="keterangan" name="keterangan" class="form-control" style="width:350px"><?php echo $data['keterangan']; ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                </div>
            </form>
        </div>
    </div>

</div>
<?php include '../../template/footer.php'; ?>

</body>
</html>

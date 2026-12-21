<?php
session_start();

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user'])) {
    header("location:../../login/halaman_login.php");
    exit();
}

include '../../setting/koneksi.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Perbaikan Aset</title>
    
    <!-- Custom fonts for this template-->
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" type="text/css">

    <!-- Custom styles for this template-->
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../../css/sb-admin-2.css" rel="stylesheet">
    <link href="../../css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css" type="text/css">
    <link href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css">
</head>

<body id="page-top">


    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php include '../../template/sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php include '../../template/header.php'; ?>
                <!-- End of Topbar -->


                <!-- Begin Page Content -->
                <div class="container-fluid">
                <section id="main-content">
                    <section class="wrapper">
                            <a href="tambah_perbaikan_aset.php" class="btn btn-primary btn-sm "><i class="fa fa fa-plus"></i> Tambah Data</a>
                        <div class="card mb-4 mt-2">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold">Perbaikan Aset</h6>
                            </div>
                                <div class="card-body">

                                <form method="GET" action="../../cetak_laporan/cetak_perbaikan_aset_tanggal.php" target="_blank" class="row g-2 mb-3">
                                    <div class="col-md-3">
                                        <label for="tglawal">Tanggal Awal</label>
                                        <input type="date" name="tglawal" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="tglakhir">Tanggal Akhir</label>
                                        <input type="date" name="tglakhir" class="form-control" required>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-info w-50"><i class="fa fa-print"></i> Cetak</button>
                                    </div>
                                </form>

                                    
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="tabel" width="100%" cellspacing="0">
                                            <thead style="background-color: #4e73df; color: white;">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Kode Inventaris</th>
                                                    <th>Nama Inventaris</th>
                                                    <th>No Register</th>
                                                    <th>Jenis Perbaikan</th>
                                                    <th>Biaya</th>
                                                    <th>Tanggal Mulai</th>
                                                    <th>Tanggal Selesai</th>
                                                    <th>Keterangan</th>
                                                    <th>Notifikasi</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include '../../setting/koneksi.php';
                                                // Mengambil semua data dari tabel barang dan inventaris menggunakan JOIN
                                                $query_barang = mysqli_query($konek, 
                                                "SELECT 
                                                    p.*, i.nama_inventaris, i.kode_inventaris
                                                FROM perbaikan_aset p
                                                INNER JOIN inventaris i ON p.id_inventaris = i.id
                                                ORDER BY p.created_at DESC");

                                                $no = 1;

                                                while ($row = mysqli_fetch_array($query_barang)) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $no++; ?></td>
                                                        <td><?php echo $row['kode_inventaris']; ?></td>
                                                        <td><?php echo $row['nama_inventaris']; ?></td>
                                                        <td><?php echo $row['no_register']; ?></td>
                                                        <td><?php echo $row['jenis_perbaikan']; ?></td>
                                                        <td><?php echo 'Rp.' . number_format($row['biaya'], 0, ',', '.'); ?></td>
                                                        <td><?php echo $row['tgl_mulai']; ?></td>
                                                        <td><?php echo $row['tgl_selesai']; ?></td>
                                                        <td><?php echo $row['keterangan']; ?></td>
                                                        <td>
                                                            <?php
                                                                $today = new DateTime();
                                                                $tgl_selesai = new DateTime($row['tgl_selesai']);

                                                                if ($today > $tgl_selesai) {
                                                                    echo "<span class='badge bg-dark'>Sudah lewat jatuh tempo</span>";
                                                                } elseif ($today->format('Y-m-d') === $tgl_selesai->format('Y-m-d')) {
                                                                    echo "<span class='badge bg-danger'>Jatuh tempo hari ini</span>";
                                                                } else {
                                                                    $interval = $today->diff($tgl_selesai);
                                                                    $sisa_hari = $interval->days;

                                                                    if ($sisa_hari <= 3) {
                                                                        echo "<span class='badge bg-danger'>Sisa $sisa_hari hari</span>";
                                                                    } elseif ($sisa_hari <= 7) {
                                                                        echo "<span class='badge bg-warning text-dark'>Sisa $sisa_hari hari</span>";
                                                                    } else {
                                                                        echo "<span class='badge bg-info'>Sisa $sisa_hari hari</span>";
                                                                    }
                                                                }
                                                            ?>
                                                        </td>
                                                        <?php 
                                                            echo "<td>";
                                                                echo "<div class='btn-row'>
                                                                    <div class='btn-group'>
                                                                        <a href='edit_perbaikan_aset.php?id=$row[0]' class='btn btn-warning btn-sm mr-2'><i class='fa fa fa-pen'></i> Edit</a>
                                                                        <a href='perbarui_perbaikan_aset.php?id=$row[0]' class='btn btn-info btn-sm mr-2'><i class='fa fa fa-sync-alt'></i> Perbarui</a>
                                                                        <a href='hapus_perbaikan_aset.php?id=$row[0]' class='btn btn-danger btn-sm mr-2 alert_hapus'> <i class='fa fa fa-trash'></i> Hapus</a>";
                                                                echo "</div>
                                                                    </div>
                                                        </td>"; ?>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </section>
                </div>        
                <?php include '../../template/footer.php'; ?>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#tabel').DataTable();
    });
</script>

</body>
</html>
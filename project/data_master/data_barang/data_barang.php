<?php
session_start();

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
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

    <title>Data Barang</title>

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
                            <a href="tambah_data.php" class="btn btn-primary btn-sm "><i class="fa fa fa-plus"></i> Tambah Data</a>
                            <div class="card mb-4 mt-2">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold">Data Barang</h6>
                                </div>
                                <div class="card-body">

<form method="GET" action="../../cetak_laporan/cetak_barang_inventaris_tanggal.php" target="_blank" class="row g-2 mb-3">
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
                                                    <th>Merk</th>
                                                    <th>Cara Perolehan</th>
                                                    <th>Tanggal Perolehan</th>
                                                    <th>Satuan</th>
                                                    <th>Harga Perolehan</th>
                                                    <th>Lokasi</th>
                                                    <th>Umur Ekonomis</th>
                                                    <th>Kondisi Barang</th>
                                                    <th>Status</th>
                                                    <th>Keterangan</th>
                                                    <th>Foto</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include '../../setting/koneksi.php';
                                                include_once '../../setting/keamanan.php';
                                                // Mengambil semua data dari tabel barang dan inventaris menggunakan JOIN
                                                $query_barang = mysqli_query($konek, 
                                                " SELECT * FROM barang
                                                INNER JOIN inventaris ON barang.id_inventaris = inventaris.id
                                                INNER JOIN lokasi ON barang.id_lokasi = lokasi.id
                                                WHERE barang.deleted_at IS NULL
                                                ORDER BY barang.created_at DESC
                                                ");
                                                $no = 1;

                                                while ($row = mysqli_fetch_array($query_barang)) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $no++; ?></td>
                                                        <td><?php echo $row['kode_inventaris']; ?></td>
                                                        <td><?php echo $row['nama_inventaris']; ?></td>
                                                        <td><?php echo $row['no_register']; ?></td>
                                                        <td><?php echo $row['merk']; ?></td>
                                                        <td><?php echo $row['cara_perolehan']; ?></td>
                                                        <td><?php echo $row['tgl_perolehan']; ?></td>
                                                        <td><?php echo $row['satuan']; ?></td>
                                                        <td><?php echo 'Rp.' . number_format($row['harga_perolehan'], 0, ',', '.'); ?></td>
                                                        <td><?php echo $row['nama_lokasi']; ?></td>
                                                        <td><?php echo $row['umur_ekonomis'] . ' Tahun'; ?></td>
                                                        <td><?php echo $row['kondisi_barang']; ?></td>
                                                        <td><?php echo $row['status_barang']; ?> </td>
                                                        <td><?php echo $row['keterangan']; ?></td>
                                                        <td>
                                                            <?php if (!empty($row['gambar'])): ?>
                                                                <img src="../../img/<?php echo $row['gambar']; ?>" width="150">
                                                            <?php else: ?>
                                                                <p>(Gambar Tidak Ada)</p>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if ($row['status_barang'] === 'Dimusnahkan'): ?>
                                                                <span class="badge badge-dark">Terkunci (Dimusnahkan)</span>
                                                            <?php else: ?>
                                                                <div class="btn-row">
                                                                    <div class="btn-group">
                                                                        <a href="edit_data.php?id=<?php echo (int) $row[0]; ?>" class="btn btn-warning btn-sm mr-2"><i class="fa fa-pen"></i> Edit</a>
                                                                        <form method="POST" action="hapus_data.php" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data barang ini?');">
                                                                            <?php echo csrfField(); ?>
                                                                            <input type="hidden" name="id" value="<?php echo (int) $row[0]; ?>">
                                                                            <button type="submit" class="btn btn-danger btn-sm mr-2"><i class="fa fa-trash"></i> Hapus</button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                        </td>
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
                    <?php include '../../template/footer.php'; ?>
<?php
session_start();

// Cek apakah user sudah login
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
    <title>Aset Berjalan</title>
    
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

<div id="wrapper">
    <?php include '../../template/sidebar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include '../../template/header.php'; ?>

            <div class="container-fluid">
                <section id="main-content">
                    <section class="wrapper">
                        <div class="card mb-4 mt-2">
                            <div class="card-header py-3 bg-primary">
                                <h6 class="m-0 font-weight-bold text-white">Data Barang</h6>
                            </div>
                            <div class="card-body">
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
                                                    <th>Sisa Umur Aset</th>
                                                    <th>Kondisi Barang</th>
                                                    <th>Status</th>
                                                    <th>Keterangan</th>
                                                    <th>Foto</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include '../../setting/koneksi.php';
                                                // Mengambil semua data dari tabel barang dan inventaris menggunakan JOIN
                                                $query_barang = mysqli_query($konek, 
                                                " SELECT * FROM barang
                                                INNER JOIN inventaris ON barang.id_inventaris = inventaris.id
                                                INNER JOIN lokasi ON barang.id_lokasi = lokasi.id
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
                                                        <?php
                                                            $tgl_perolehan = new DateTime($row['tgl_perolehan']);
                                                            $today = new DateTime();
                                                            $umur_aset = $tgl_perolehan->diff($today)->y;

                                                            $umur_ekonomis = (int)$row['umur_ekonomis'];
                                                            $sisa_umur = $umur_ekonomis - $umur_aset;

                                                            $tgl_habis = $tgl_perolehan->modify("+$umur_ekonomis years")->format('Y-m-d');

                                                            if ($sisa_umur <= 0) {
                                                                $keterangan_umur = "<span class='text-danger fw-bold'>Habis sejak $tgl_habis</span>";
                                                            } else {
                                                                $keterangan_umur = "<span class='text-success fw-bold'>Sisa {$sisa_umur} Tahun, habis pada <span class='fw-semibold'>$tgl_habis</span>";
                                                            }
                                                        ?>
                                                        <td><?php echo $keterangan_umur; ?></td>

                                                        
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

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#tabel').DataTable();
    });
</script>

<style>
    .progress-bar {
    font-size: 0.75rem;
    line-height: 20px;
}
</style>

</body>
</html>

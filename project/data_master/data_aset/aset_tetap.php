<?php
session_start();
if (!isset($_SESSION['id_user']) && $_SESSION['id_user'] == false) {
    header("location:../../login/halaman_login.php");
}
include '../../setting/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Data Aset Tetap</title>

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

                    <!-- Data Tanah -->
                    <div class="card mb-4">
                        <div class="card-header py-3 bg-primary text-white">
                            <h6 class="m-0 font-weight-bold">Data Tanah</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="tabelTanah" width="100%" cellspacing="0">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Inventaris</th>
                                            <th>Nama Inventaris</th>
                                            <th>Alamat</th>
                                            <th>Tahun</th>
                                            <th>Usia</th>
                                            <th>Cara Perolehan</th>
                                            <th>No Sertifikat</th>
                                            <th>Luas</th>
                                            <th>Nilai</th>
                                            <th>Status</th>
                                            <th>Keterangan</th>
                                            <th>Dokumen</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query_tanah = mysqli_query($konek, 
                                            "SELECT * FROM tanah 
                                            INNER JOIN inventaris ON tanah.id_inventaris = inventaris.id 
                                            ORDER BY tanah.created_at DESC");
                                        $no = 1;
                                        $tahun_sekarang = date('Y');
                                        while ($row = mysqli_fetch_array($query_tanah)) {
                                            $usia = $tahun_sekarang - $row['tahun_perolehan'];
                                            echo "<tr>
                                                <td>{$no}</td>
                                                <td>{$row['kode_inventaris']}</td>
                                                <td>{$row['nama_inventaris']}</td>
                                                <td>{$row['alamat']}</td>
                                                <td>{$row['tahun_perolehan']}</td>
                                                <td>{$usia} tahun</td>
                                                <td>{$row['cara_perolehan']}</td>
                                                <td>{$row['no_sertifikat']}</td>
                                                <td>{$row['luas']} m²</td>
                                                <td>Rp. " . number_format($row['nilai_aset'], 0, ',', '.') . "</td>
                                                <td>{$row['status_kepemilikan']}</td>
                                                <td>{$row['keterangan']}</td>
                                                <td>" . (!empty($row['file_dokumen']) ? "<a href='../../dokumen/{$row['file_dokumen']}' target='_blank'>Lihat</a>" : "(Tidak Ada)") . "</td>
                                            </tr>";
                                            $no++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Data Bangunan -->
                    <div class="card mb-4">
                        <div class="card-header py-3 bg-success text-white">
                            <h6 class="m-0 font-weight-bold">Data Bangunan</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="tabelBangunan" width="100%" cellspacing="0">
                                    <thead class="bg-success text-white">
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Inventaris</th>
                                            <th>Nama Inventaris</th>
                                            <th>Alamat</th>
                                            <th>Tahun</th>
                                            <th>Usia</th>
                                            <th>Cara Perolehan</th>
                                            <th>Luas</th>
                                            <th>Nilai</th>
                                            <th>Kondisi</th>
                                            <th>Status</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query_bangunan = mysqli_query($konek, 
                                            "SELECT * FROM bangunan 
                                            INNER JOIN inventaris ON bangunan.id_inventaris = inventaris.id 
                                            ORDER BY bangunan.created_at DESC");
                                        $no = 1;
                                        while ($row = mysqli_fetch_array($query_bangunan)) {
                                            $usia = $tahun_sekarang - $row['tahun_perolehan'];
                                            echo "<tr>
                                                <td>{$no}</td>
                                                <td>{$row['kode_inventaris']}</td>
                                                <td>{$row['nama_inventaris']}</td>
                                                <td>{$row['alamat']}</td>
                                                <td>{$row['tahun_perolehan']}</td>
                                                <td>{$usia} tahun</td>
                                                <td>{$row['cara_perolehan']}</td>
                                                <td>{$row['luas']} m²</td>
                                                <td>Rp. " . number_format($row['nilai_aset'], 0, ',', '.') . "</td>
                                                <td>{$row['kondisi']}</td>
                                                <td>{$row['status_kepemilikan']}</td>
                                                <td>{$row['keterangan']}</td>
                                            </tr>";
                                            $no++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <?php include '../../template/footer.php'; ?>
        </div>
    </div>

    <!-- DataTables init -->
    <script>
        $(document).ready(function () {
            $('#tabelTanah').DataTable();
            $('#tabelBangunan').DataTable();
        });
    </script>
</body>
</html>

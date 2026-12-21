<?php
session_start();
include '../../setting/koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['id_user']) || $_SESSION['level'] != 'admin') {
    header("Location: ../../login/halaman_login.php");
    exit();
}

// Ambil data pengajuan dari database
$query = mysqli_query($konek, 
    "SELECT pengajuan.*, user.nama FROM pengajuan 
    JOIN user ON pengajuan.user_id = user.id 
    ORDER BY pengajuan.created_at DESC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kelola Pengajuan</title>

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

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <section id="main-content">
                        <section class="wrapper">
                            <div class="card mb-4 mt-2">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold">Kelola Pengajuan</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="tabel" width="100%" cellspacing="0">
                            <thead style="background-color: #4e73df; color: white;">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pengaju</th>
                                    <th>Jenis Pengajuan</th>
                                    <th>Jenis Aset</th>
                                    <th>Deskripsi</th>
                                    <th>Foto</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($row = mysqli_fetch_array($query)) {
                                    echo "<tr>";
                                        echo "<td>" . $no++ . "</td>";
                                        echo "<td>" . ucfirst($row['nama']) . "</td>";
                                        echo "<td>" . ucfirst($row['jenis_pengajuan']) . "</td>";
                                        echo "<td>" . ucfirst(str_replace('_', ' ', $row['jenis_aset'])) . "</td>";
                                        echo "<td>" . ucfirst($row['deskripsi']) . "</td>";
                                        echo "<td>";
                                            if (!empty($row['gambar'])) {
                                                echo "<img src='../../img/{$row['gambar']}' width='150' height='150'>";
                                            } else {
                                                echo "Tidak ada foto";
                                            }
                                    echo "</td>";
                                        
                                    // Menampilkan status dengan warna sesuai
                                                    echo "<td>";
                                                    if ($row['status'] == 'pending') {
                                                        echo "<span class='badge bg-warning text-dark'>Menunggu</span>";
                                                    } elseif ($row['status'] == 'ditolak') {
                                                        echo "<span class='badge bg-danger'>Ditolak</span>";
                                                    } elseif ($row['status'] == 'disetujui') {
                                                        echo "<span class='badge bg-success'>Disetujui</span>";
                                                    } else {
                                                        echo "<span class='badge bg-secondary'>{$row['status']}</span>";
                                                    }
                                                    echo "</td>";

                                                    // Menampilkan tombol aksi hanya jika status masih pending
                                                    echo "<td>";
                                                    if ($row['status'] == 'pending') {
                                                        echo "<a href='status_pengajuan.php?id={$row['id']}&status=Disetujui' class='btn btn-success btn-sm me-2'><i class='fas fa-check'></i> Setujui</a>
                                                              <a href='status_pengajuan.php?id={$row['id']}&status=Ditolak' class='btn btn-danger btn-sm me-2'><i class='fas fa-times-circle'></i> Tolak</a>";
                                                    } else {
                                                        echo "<span class='badge bg-secondary me-2'>Selesai</span>";
                                                    }
                                                    
                                                    // Tombol hapus (tetap ada meskipun sudah ditolak/disetujui)
                                                    echo "<a href='hapus_pengajuan.php?id={$row['id']}' class='btn btn-danger btn-sm mr-2 alert_hapus'><i class='fa fa fa-trash'></i> Hapus</a>";

                                                    echo "</td>";
                                                    
                                                    echo "</tr>";
                                    $no++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php include '../../template/footer.php'; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
session_start();
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

// Cek apakah user sudah login dan memiliki level 'user'
if (!isset($_SESSION['id_user']) || $_SESSION['level'] != 'user') {
    header("Location: ../../login/halaman_login.php");
    exit();
}

// Deklarasikan $user_id agar tersedia di semua proses
$user_id = $_SESSION['id_user'];

// Pesan notifikasi setelah submit
$message = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['id_user'];
    $jenis = $_POST['jenis'];
    $jenis_aset = $_POST['jenis_aset'];
    $deskripsi = $_POST['deskripsi'];
    $status = 'pending'; // Default status
    $gambar = '';

    if (!empty($_FILES['gambar']['name'])) {
        $folder = '../../img/';
        $gambar = basename($_FILES['gambar']['name']);
        $tmp_gambar = $_FILES['gambar']['tmp_name'];

        if (move_uploaded_file($tmp_gambar, $folder . $gambar)) {
            $query = "INSERT INTO pengajuan (user_id, jenis_pengajuan, jenis_aset, deskripsi, gambar, status) 
                    VALUES ('$user_id', '$jenis', '$jenis_aset', '$deskripsi', '$gambar', '$status')";
        }
    } else {
        $query = "INSERT INTO pengajuan (user_id, jenis_pengajuan, jenis_aset, deskripsi, status) 
                  VALUES ('$user_id', '$jenis', '$jenis_aset', '$deskripsi', '$status')";
    }

    if (mysqli_query($konek, $query)) {
    $jenis_teks = ucfirst($jenis);
    $aset_teks = ucfirst(str_replace('_', ' ', $jenis_aset));
    $aktivitas = "Mengajukan Pengajuan: $jenis_teks - Jenis Aset: $aset_teks - Deskripsi: $deskripsi";
    catatAktivitas("{$aktivitas}");

    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
    exit();
    }
}

// Notifikasi sukses jika ada parameter success
if (isset($_GET['success'])) {
    $message = "<div class='alert alert-success'>Pengajuan berhasil dikirim!</div>";
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    
    <title>Form Pengajuan</title>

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
        <!-- Sidebar -->
        <?php include '../../template/sidebar.php'; ?>
        <!-- End of Sidebar -->

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include '../../template/header.php'; ?>

                <div class="container-fluid">
                <section id="main-content">
                        <section class="wrapper">
                            <div class="card mb-4 mt-2">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold">Form Pengajuan</h6>
                                </div>
                                <div class="card-body">
                        <?= $message; ?>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Jenis Pengajuan:</label>
                                <select name="jenis" class="form-select" required>
                                    <option value="penambahan">Penambahan</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="kerusakan">Barang Rusak</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Aset:</label>
                                <select name="jenis_aset" class="form-select" required>
                                    <option value="aset_tetap">Aset Tetap</option>
                                    <option value="aset_berjalan">Aset Berjalan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi:</label>
                                <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Upload Foto (Opsional):</label>
                                <input type="file" name="gambar" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Kirim Pengajuan</button>
                        </form>
                    </div>
                </div>
            </div>

            <?php
// Ambil data pengajuan yang diajukan oleh user yang sedang login
$query_pengajuan = "SELECT * FROM pengajuan WHERE user_id = '$user_id' ORDER BY id DESC";
$result_pengajuan = mysqli_query($konek, $query_pengajuan);
?>

<!-- Begin Page Content -->
                <div class="container-fluid">
                    <section id="main-content">
                        <section class="wrapper">
                            <div class="card mb-4 mt-2">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold">Riwayat Pengajuan</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="tabel" width="100%" cellspacing="0">
                            <thead style="background-color: #4e73df; color: white;">
        <tr>
            <th>No</th>
            <th>Jenis Pengajuan</th>
            <th>Jenis Aset</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th>Status</th>
            <th>Tanggal Pengajuan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result_pengajuan)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . ucfirst($row['jenis_pengajuan']) . "</td>";
            echo "<td>" . ucfirst(str_replace('_', ' ', $row['jenis_aset'])) . "</td>";
            echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
            echo "<td>";
            if (!empty($row['gambar'])) {
                echo "<img src='../../img/" . $row['gambar'] . "' width='150' height='150'>";
            } else {
                echo "Tidak ada gambar";
            }
            echo "</td>";

            echo "<td>";
            $status = strtolower($row['status']); // Ubah status ke huruf kecil
                if ($row['status'] == 'pending') {
                    echo "<span class='badge bg-warning text-dark'>Menunggu</span>";
                } elseif ($row['status'] == 'ditolak') {
                    echo "<span class='badge bg-danger'>Ditolak</span>";
                } elseif ($row['status'] == 'disetujui') {
                    echo "<span class='badge bg-success'>Disetujui</span>";
                } else {
                    echo "<span class='badge bg-secondary'>" . htmlspecialchars($row['status']) . "</span>";
                }
                echo "</td>";

            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
</div>
</div>


            <?php include '../../template/footer.php'; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

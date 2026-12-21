<?php
session_start();
include '../../setting/koneksi.php';
include '../../log_aktivitas.php';

// cek apakah yang mengakses halaman ini sudah login
if (!isset($_SESSION['id_user'])) {
    header("location:../../login/halaman_login.php");
}

$id = $_GET['id'];
$findSQL = "SELECT * FROM user WHERE id = '$id'";
$result = mysqli_query($konek, $findSQL);
$data = mysqli_fetch_array($result);

if (isset($_POST['edit'])) {
    $username = $_POST['username'];
    $nama = $_POST['nama'];
    
    // Cek jika password baru diisi
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $data['password'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $no_telpon = $_POST['no_telpon'];
    $id_lokasi = $_POST['id_lokasi'];
    $level = $_POST['level'];
    $peran_approval = in_array($_POST['peran_approval'] ?? '', ['l1', 'l2'], true) ? $_POST['peran_approval'] : null;
    $keterangan = $_POST['keterangan'];

    // Simpan data lama
    $old_data = $data;

    // Ambil nama lokasi lama
    $q_old_lokasi = mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '{$old_data['id_lokasi']}'");
    $nama_lokasi_lama = mysqli_fetch_assoc($q_old_lokasi)['nama_lokasi'] ?? '-';

    // Ambil nama lokasi baru
    $q_new_lokasi = mysqli_query($konek, "SELECT nama_lokasi FROM lokasi WHERE id = '$id_lokasi'");
    $nama_lokasi_baru = mysqli_fetch_assoc($q_new_lokasi)['nama_lokasi'] ?? '-';

    
    // Update query
    $peran_sql = $peran_approval === null ? "NULL" : "'" . mysqli_real_escape_string($konek, $peran_approval) . "'";
    $sql = "UPDATE user SET username = '$username', nama = '$nama', password = '$password', email = '$email', alamat = '$alamat', no_telpon = '$no_telpon', id_lokasi = '$id_lokasi', level = '$level', peran_approval = $peran_sql, keterangan = '$keterangan' WHERE id = '$id'";
    mysqli_query($konek, $sql);

    // Catat aktivitas
    catatAktivitas("Mengedit Akun: 
        (Nama: {$old_data['nama']} - Lokasi: $nama_lokasi_lama - Level: {$old_data['level']}) 
        → (Nama: $nama - Lokasi: $nama_lokasi_baru - Level: $level)");


    echo "<script>alert('Data Berhasil Diubah');</script>";
    echo '<meta http-equiv="refresh" content="1;url=data_akun.php">';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Edit Data Akun</title>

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
                                    <h6 class="m-0 font-weight-bold">Edit Data Akun</h6>
                                </div>
                                <div class="card-body">
                                    <form action="" method="POST">
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group row">
                                                    <label for="username" class="col-sm-2 col-form-label">Username</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan Username" value="<?php echo $data['username']; ?>" style="width: 350px;" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group row">
                                                    <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                                                    <div class="col-sm-10 ">
                                                        <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan Nama" value="<?php echo $data['nama']; ?>" style="width: 350px;" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group row">
                                                    <label for="password" class="col-sm-2 col-form-label">Password</label>
                                                    <div class="col-sm-10 ">
                                                        <input type="text" class="form-control" name="password" id="password" placeholder="Masukkan Password baru (biarkan kosong jika tidak ingin mengubah)" style="width: 600px;">
                                                        <small class="form-text text-info mt-2">Password saat ini (sudah di hash) : <?php echo $data['password']; ?></small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                        <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                                        <div class="col-sm-10">
                                            <textarea id="keterangan" name="keterangan" class="form-control" style="width:350px"><?php echo $data['keterangan']; ?></textarea>
                                        </div>
                                    </div>

                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group row">
                                                    <label for="email" class="col-sm-2 col-form-label">Email</label>
                                                    <div class="col-sm-10">
                                                        <input type="email" class="form-control" name="email" id="email" placeholder="Masukkan Email" value="<?php echo $data['email']; ?>"  style="width: 350px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group row">
                                                    <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="alamat" id="alamat" placeholder="Masukkan Alamat" value="<?php echo $data['alamat']; ?>"  style="width: 350px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group row">
                                                    <label for="no_telpon" class="col-sm-2 col-form-label">No Telpon</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="no_telpon" id="no_telpon" placeholder="Masukkan No Telpon" value="<?php echo $data['no_telpon']; ?>"  style="width: 350px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="id_lokasi" class="col-sm-2 col-form-label">Lokasi</label>
                                            <div class="col-sm-10">
                                                <select id="id_lokasi" name="id_lokasi" class="form-control" style="width:350px" required>
                                                    <option value="">- Pilih Lokasi -</option>
                                                    <?php
                                                    $query_lokasi = mysqli_query($konek, "SELECT id, nama_lokasi FROM lokasi");
                                                    while ($data_lokasi = mysqli_fetch_array($query_lokasi)) {
                                                        $selected = ($data['id_lokasi'] == $data_lokasi['id']) ? 'selected' : '';
                                                        echo "<option value='$data_lokasi[id]' $selected>$data_lokasi[nama_lokasi]</option>";
                                                    }
                                                    ?>
                                                </select>
                                        <small class="form-text text-danger">Lokasi untuk Level "Admin" hanya untuk perantara agar terbaca/muncul di tabel akun (MOHON TETAP DIISI) !!!</small>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="level" class="col-sm-2 col-form-label">Level</label>
                                            <div class="col-sm-10"> 
                                                <select id="level" name="level" class="form-control" style="width:170px" required>
                                                    <option value="" <?php echo ($data['level'] == '') ? 'selected' : ''; ?>>- Pilih Level User -</option>
                                                    <option value="admin" <?php echo ($data['level'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                                    <option value="user" <?php echo ($data['level'] == 'user') ? 'selected' : ''; ?>>User</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="peran_approval" class="col-sm-2 col-form-label">Peran Approval</label>
                                            <div class="col-sm-10">
                                                <select id="peran_approval" name="peran_approval" class="form-control" style="width:220px">
                                                    <option value="" <?php echo empty($data['peran_approval']) ? 'selected' : ''; ?>>- Tidak Ada -</option>
                                                    <option value="l1" <?php echo (($data['peran_approval'] ?? '') === 'l1') ? 'selected' : ''; ?>>Approver L1 (Tingkat 1)</option>
                                                    <option value="l2" <?php echo (($data['peran_approval'] ?? '') === 'l2') ? 'selected' : ''; ?>>Approver L2 (Tingkat 2)</option>
                                                </select>
                                            </div>
                                        </div>


                                        <a class="btn btn-secondary btn-sm mb-3" href="data_akun.php"><i class="fa fa-arrow-left"></i> Batal</a>
                                        <button type="submit" class="btn btn-primary btn-sm mb-3" name="edit"><i class="fa fa-save"></i> Simpan</button>
                                    </form>
                                </div>
                            </div>
                        </section>
                    </section>
                    <?php include '../../template/footer.php'; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

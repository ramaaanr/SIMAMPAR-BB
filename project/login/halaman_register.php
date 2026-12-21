<?php
session_start();
if (isset($_SESSION['id_user'])) {
  header('Location:../dashboard.php');
  exit();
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

  <title>Register</title>

  <!-- Custom fonts for this template-->
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="../css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

  <div class="container" style="margin-top: 70px;">

    <!-- Outer Row -->
    <div class="row justify-content-center">
      <div class="col-xl-10 col-lg-12 col-md-9">
        <h2 align="center" class="text-white">Register</h2>
        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
              <div class="col-lg-12">
                <div class="p-5">
                  <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4">Selamat Datang</h1>
                  </div>
                  <form class="user" action="aksi_register.php" method="post">
                    <div class="form-group">
                      <input type="text" class="form-control form-control-user" id="username" name="username" placeholder="Masukan Username" required>
                    </div>
                    <div class="form-group">
                      <input type="text" class="form-control form-control-user" id="nama" name="nama" placeholder="Masukan Nama" required>
                    </div>
                    <div class="form-group">
                      <input type="email" class="form-control form-control-user" id="email" name="email" placeholder="Masukan Email" required>
                    </div>
                    <div class="form-group">
                      <input type="text" class="form-control form-control-user" id="alamat" name="alamat" placeholder="Masukan Alamat">
                    </div>
                    <div class="form-group">
                      <input type="text" class="form-control form-control-user" id="no_telpon" name="no_telpon" placeholder="Masukan No Telpon">
                    </div>
                    <div class="form-group">
                      <input type="password" class="form-control form-control-user" id="password" name="password" placeholder="Masukan Password" required>
                    </div>
                    <button class="btn btn-primary btn-lg btn-block rounded-pill" type="submit" name="register">Daftar</button>
                  </form>

                  <?php
                  if (isset($_GET['error'])) {
                      if ($_GET['error'] == "kosong") {
                          echo "<div class='alert alert-danger mt-3'>Semua field wajib diisi!</div>";
                      } elseif ($_GET['error'] == "passwordpendek") {
                          echo "<div class='alert alert-danger mt-3'>Password harus minimal 6 karakter!</div>";
                      } elseif ($_GET['error'] == "salah") {
                          echo "<div class='alert alert-danger mt-3'>Username sudah terdaftar!</div>";
                      } elseif ($_GET['error'] == "gagal") {
                          echo "<div class='alert alert-danger mt-3'>Pendaftaran gagal, silakan coba lagi!</div>";
                      }
                  }
                  ?>

                  <p class="mt-2">Sudah punya akun? <a href="halaman_login.php">Login</a></p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>

  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="../js/sb-admin-2.min.js"></script>

</body>

</html>

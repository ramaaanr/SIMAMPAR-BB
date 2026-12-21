<?php
session_start();

// Tambahkan header cache control untuk mencegah browser caching halaman login
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// Jika user sudah login, arahkan mereka kembali ke dashboard sesuai level
if (isset($_SESSION['id_user'])) {
    if ($_SESSION['level'] == 'admin') {
        header("Location: ../dashboard_admin.php");
    } else {
        header("Location: ../dashboard_user.php");
    }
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

    <title>Login</title>

    <!-- Custom fonts for this template-->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-custom">

    <div class="container" style="margin-top: 70px;">
        

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-6 col-lg-10 col-md-9">
                <h2 align="center" class="text-white">Login</h2>
                <!-- Tambahkan logo/gambar di atas form login -->
                <div class="text-center">
                    <img src="../img/logo-perumda-text.png" alt="Logo" style="width: 240px;">
                </div>
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row justify-content-center ">
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Selamat Datang</h1>
                                    </div>
                                    <form class="user" action="aksi_login.php" method="post">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user" id="username" aria-describedby="username" name="username" placeholder="Masukan Username">
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user" id="password" name="password" placeholder="Masukan Password">
                                            <button type="button" class="show-password mt-3" id="togglePassword">Show Password</button>
                                        </div>
                                        <button class="btn btn-primary btn-lg btn-block rounded-pill" type="submit" name="login">Masuk</button>
                                    </form>
                                    <!-- Notifikasi Error -->
                                    <?php
                            if (isset($_GET['error'])) {
                                $error = htmlspecialchars($_GET['error']);  // Mencegah XSS
                                if ($error == "salah") {
                                    echo"<div class='alert alert-danger mt-3'> <strong>Login Gagal :</strong> Username atau Password tidak sesuai!</div>";
                                }   elseif ($error == "kosong") {
                                    echo "<div class='alert alert-danger mt-3'> <strong>Login Gagal :</strong> Username atau Password tidak boleh kosong!</div>";
                                } elseif ($error == "passwordsalah") {
                                    echo "<div class='alert alert-danger mt-3'> <strong>Login Gagal :</strong> Password salah!</div>";
                                } elseif ($error == "usernametidakada") {
                                    echo "<div class='alert alert-danger mt-3'> <strong>Login Gagal :</strong> Username tidak ditemukan!</div>";
                            }
                        }
                            ?>

                                    <!-- <p class="mt-2">Belum punya akun ? <a href="halaman_register.php">Daftar</a></p> -->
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


    <script>
    // Toggle password visibility
    const togglePassword = document.querySelector('#togglePassword');
    const passwordField = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
        // Toggle the type attribute
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        this.textContent = type === 'password' ? 'Show Password' : 'Hide Password'; // Update button text
    });
</script>

<style>
    .show-password {
        background: none;
        border: none;
        color: steelblue;
        cursor: pointer;
        padding: 0;
        margin-top: 10px;
    }

    .bg-gradient-custom {
  background-color: #000cad;
  background-image: linear-gradient(180deg, #000070 1%, #000cad 20%, #000cad 85%, #000070 100% );
  background-size: cover;
}
</style>



</body>

</html>
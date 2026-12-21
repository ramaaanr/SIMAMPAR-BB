<?php
session_start();
extract($_POST);
include '../setting/koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    }

    // Validasi apakah username dan password kosong
    if (empty($username) || empty($password)) {
        // Redirect ke halaman login dengan pesan error
        header("Location: halaman_login.php?error=kosong");
        exit();
    }

    $query = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
    //$cek = mysqli_num_rows($qry);
    $result = mysqli_query($konek, $query);

    // Cek apakah username ada di database
    if (mysqli_num_rows($result) > 0) {
        $status = mysqli_fetch_assoc($result);
        // Jika username dan password cocok, buat sesi
        $_SESSION['id_user'] = $username;
        header("Location: ../dashboard.php");
    } else {
        // Jika username atau password salah
        header("Location: halaman_login.php?error=salah");
    }
        // Verifikasi password dengan hash yang disimpan di database
        if (password_verify($password, $status['password'])) {
        $status = $result->fetch_assoc();
        $_SESSION['id_user'] = true;
        $_SESSION['username'] = $status['username'];
        $_SESSION['nama'] = $status['nama'];
        echo "<script>alert('Login Berhasil Selamat datang $username');</script>";
        echo '<meta http-equiv="refresh" content="1;url=../dashboard.php">';
        // echo "<script>alert('Login Berhasil Selamat datang $username');</script>";
        // header("Location:../dashboard.php");   
        // exit;
    } else {
        echo "<script>
        location.href='halaman_login.php?error=salah';
        </script>";
    }
?>
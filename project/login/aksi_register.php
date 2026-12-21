<?php
session_start();
include '../setting/koneksi.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $nama = $_POST['nama'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $no_telpon = $_POST['no_telpon'];

    // Tetapkan level otomatis menjadi "user"
    $level = 'user';

    // Validasi apakah semua field sudah diisi
    if (empty($username) || empty($password) || empty($nama) || empty($email)) {
        header("Location: halaman_register.php?error=kosong");
        exit();
    }

    // Validasi panjang password
    if (strlen($password) < 6) {
        header("Location: halaman_register.php?error=passwordpendek");
        exit();
    }

    // Validasi email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: halaman_register.php?error=emailinvalid");
        exit();
    }

    // Cek apakah username sudah ada di database
    $query = "SELECT * FROM user WHERE username = ?";
    $stmt = mysqli_prepare($konek, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        // Jika username sudah ada
        header("Location: halaman_register.php?error=sudahada");
        exit();
    }

    // Hash password sebelum disimpan ke database
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Query untuk memasukkan user baru ke dalam database
    $query = "INSERT INTO user (username, password, nama, email, alamat, no_telpon, level) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($konek, $query);
    mysqli_stmt_bind_param($stmt, "sssssss", $username, $password_hash, $nama, $email, $alamat, $no_telpon, $level);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Registrasi Berhasil! Silakan login.');</script>";
        echo '<meta http-equiv="refresh" content="1;url=halaman_login.php">';
        exit();
    } else {
        echo "<script>alert('Registrasi Gagal. Silakan coba lagi.');</script>";
        echo '<meta http-equiv="refresh" content="1;url=halaman_register.php">';
        exit();
    }
}
?>

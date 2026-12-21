<?php
session_start();
include '../setting/koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validasi apakah username atau password kosong
    if (empty($username) || empty($password)) {
        header("Location: halaman_login.php?error=kosong");
        exit();
    }

    // Query untuk mendapatkan user berdasarkan username
    $query = "SELECT * FROM user WHERE username = ?";
    $stmt = mysqli_prepare($konek, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Cek apakah username ada di database
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi password dengan hash yang disimpan di database
        if (password_verify($password, $user['password'])) {
            // Jika verifikasi password benar, set session dan cek role
            $_SESSION['id_user'] = $user['id']; // Simpan ID user di session
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['level'] = $user['level'];  // Simpan level user

            // Cek level user dan arahkan ke halaman sesuai level
            if ($user['level'] == 'admin') {
                echo "<script>alert('Login Berhasil! Selamat datang Admin ($username)');</script>";
                echo '<meta http-equiv="refresh" content="1;url=../dashboard_admin.php">';
            } else {
                echo "<script>alert('Login Berhasil! Selamat datang $username');</script>";
                echo '<meta http-equiv="refresh" content="1;url=../dashboard_user.php">';
            }
            exit();
        } else {
            // Password salah
            header("Location: halaman_login.php?error=passwordsalah");
            exit();
        }
    } else {
        // Username tidak ditemukan
        header("Location: halaman_login.php?error=usernametidakada");
        exit();
    }
}
?>

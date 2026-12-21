<?php
session_start();

// Tambahkan header untuk mencegah halaman di-cache oleh browser
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// Cek apakah user sudah login
if (isset($_SESSION['id_user'])) {
    // Redirect sesuai level user
    if ($_SESSION['level'] == 'admin') {
        header("Location: dashboard_admin.php"); // Redirect admin ke dashboard admin
    } else {
        header("Location: dashboard_user.php"); // Redirect user ke dashboard user
    }
    exit();
} else {
    // Jika belum login, arahkan ke halaman login
    header("Location:login/halaman_login.php");
    exit();
}


?>
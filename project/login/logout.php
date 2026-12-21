<?php
session_start();
session_unset();  // Hapus semua variabel session
session_destroy();  // Hancurkan session

// Tambahkan header untuk memastikan halaman login tidak di-cache setelah logout
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

header("Location:../index.php");
exit();
?>

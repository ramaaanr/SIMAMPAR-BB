<?php
include 'setting/koneksi.php';

// Update semua notifikasi perbaikan menjadi "sudah dilihat"
mysqli_query($konek, "UPDATE perbaikan_aset SET is_seen = 1 WHERE is_seen = 0");
echo "OK";
?>

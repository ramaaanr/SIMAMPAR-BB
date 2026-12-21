<?php
$konek = mysqli_connect("localhost", "root", "", "magang-semester7", 3306);

if (!$konek) {
    die("Koneksi Tidak Berhasil: " . mysqli_connect_error());
}

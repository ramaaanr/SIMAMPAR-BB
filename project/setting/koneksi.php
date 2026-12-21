<?php
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = (int) (getenv('DB_PORT') ?: 3306);
$dbName = getenv('DB_NAME') ?: 'magang-semester7';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPassword = getenv('DB_PASSWORD') ?: '';

$konek = mysqli_connect($dbHost, $dbUser, $dbPassword, $dbName, $dbPort);

if (!$konek) {
    error_log('MySQLi connection failed: ' . mysqli_connect_error());
    http_response_code(503);
    die('Koneksi database gagal. Periksa konfigurasi database.');
}

mysqli_set_charset($konek, 'utf8mb4');

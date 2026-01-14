<?php
// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Ganti dengan username MySQL Anda
define('DB_PASS', ''); // Ganti dengan password MySQL Anda
define('DB_NAME', 'warung_makan_db');

// Membuat koneksi ke database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($conn, "utf8");

// Set timezone
date_default_timezone_set('Asia/Jakarta');
?>
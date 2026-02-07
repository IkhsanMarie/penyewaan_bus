<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sewa_kendaraan');

// Buat koneksi
$koneksi = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$koneksi) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($koneksi, "utf8");

// Fungsi untuk escape input
function escape($str) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, $str);
}

// Fungsi untuk redirect
function redirect($page) {
    header("Location: " . $page);
    exit;
}
?>

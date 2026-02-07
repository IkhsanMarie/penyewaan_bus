<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../config/login.php");
    exit;
}

// Constant untuk enkripsi session
define('CSRF_TOKEN', md5($_SESSION['user_id'] . date('Y-m-d')));
?>

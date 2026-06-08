<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($level_akses)) {
    if ($_SESSION['level'] != $level_akses) {
        echo "<script>alert('Akses ditolak! Anda bukan $level_akses'); window.location='login.php';</script>";
        exit();
    }
}
?>

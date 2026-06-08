<?php
include "koneksi.php";
$id = $_GET['id'];
$conn->query("DELETE FROM tb_ekstrakurikuler WHERE id = $id");
echo "<script>alert('Data berhasil dihapus!'); window.location='admin_dashboard.php';</script>";
?>

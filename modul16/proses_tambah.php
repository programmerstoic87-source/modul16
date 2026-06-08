<?php
include "koneksi.php";

$nama_ekstra = $_POST['nama_ekstra'];
$pembina = $_POST['pembina'];
$jadwal = $_POST['jadwal'];
$ruangan = $_POST['ruangan'];

$stmt = $conn->prepare("INSERT INTO tb_ekstrakurikuler (nama_ekstra, pembina, jadwal, ruangan) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nama_ekstra, $pembina, $jadwal, $ruangan);

if ($stmt->execute()) {
    echo "<script>alert('Data berhasil ditambah!'); window.location='admin_dashboard.php';</script>";
} else {
    echo "Gagal menambah data!";
}
?>

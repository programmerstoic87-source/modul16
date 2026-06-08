<?php
include "koneksi.php";

$id = $_POST['id'];
$nama_ekstra = $_POST['nama_ekstra'];
$pembina = $_POST['pembina'];
$jadwal = $_POST['jadwal'];
$ruangan = $_POST['ruangan'];

$stmt = $conn->prepare("UPDATE tb_ekstrakurikuler SET nama_ekstra=?, pembina=?, jadwal=?, ruangan=? WHERE id=?");
$stmt->bind_param("ssssi", $nama_ekstra, $pembina, $jadwal, $ruangan, $id);

if ($stmt->execute()) {
    echo "<script>alert('Data berhasil diupdate!'); window.location='admin_dashboard.php';</script>";
} else {
    echo "Gagal update data!";
}
?>

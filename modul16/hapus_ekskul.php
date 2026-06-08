<?php
$level_akses = "admin";
include "cek.php";
include "koneksi.php";

$id = $_GET["id"];
$stmt = $conn->prepare("DELETE FROM tb_ekskul WHERE id_ekskul = ?");
$stmt->bind_param("i", $id);

if($stmt->execute()) {
    header("location: tampil_ekskul.php");
} else {
    echo "Gagal menghapus data.";
}
?>

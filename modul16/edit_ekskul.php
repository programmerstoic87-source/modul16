<?php 
$level_akses = "admin"; 
include "cek.php"; 
include "koneksi.php";

$id = $_GET["id"];
$query = mysqli_query($conn, "SELECT * FROM tb_ekskul WHERE id_ekskul=$id");
$d = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Ekskul</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; max-width: 400px; margin: auto; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #f6c23e; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Data Ekskul</h2>
        <form method="post" action="proses_edit.php">
            <input type="hidden" name="id_ekskul" value="<?php echo $d["id_ekskul"]; ?>">
            Nama Ekskul: <input type="text" name="nama_ekskul" value="<?php echo $d["nama_ekskul"]; ?>" required>
            Pembina: <input type="text" name="pembina" value="<?php echo $d["pembina"]; ?>" required>
            Jadwal: <input type="text" name="jadwal" value="<?php echo $d["jadwal"]; ?>" required>
            <button type="submit">Update Data</button>
        </form>
        <br>
        <a href="tampil_ekskul.php">Batal</a>
    </div>
</body>
</html>

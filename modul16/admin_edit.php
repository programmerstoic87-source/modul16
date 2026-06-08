<?php
$level_akses = "admin";
include "cek.php";
include "koneksi.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM tb_ekstrakurikuler WHERE id = $id");
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f6fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .form-container { max-width: 500px; width: 100%; background: white; padding: 35px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; margin-bottom: 25px; text-align: center; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: 500; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        input:focus { border-color: #f39c12; outline: none; }
        .btn-group { display: flex; gap: 10px; margin-top: 10px; }
        .btn { flex: 1; padding: 12px; border: none; border-radius: 8px; cursor: pointer; font-size: 15px; color: white; transition: 0.3s; }
        .btn-save { background: #f39c12; }
        .btn-back { background: #95a5a6; text-decoration: none; display: inline-block; text-align: center; line-height: 12px; }
        .btn:hover { opacity: 0.85; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Data</h2>
        <form method="post" action="proses_edit.php">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <label>Nama Ekstrakurikuler</label>
            <input type="text" name="nama_ekstra" value="<?php echo $data['nama_ekstra']; ?>" required>
            <label>Nama Pembina</label>
            <input type="text" name="pembina" value="<?php echo $data['pembina']; ?>" required>
            <label>Jadwal</label>
            <input type="text" name="jadwal" value="<?php echo $data['jadwal']; ?>" required>
            <label>Ruangan</label>
            <input type="text" name="ruangan" value="<?php echo $data['ruangan']; ?>" required>
            <div class="btn-group">
                <button type="submit" class="btn btn-save">Update</button>
                <a href="admin_dashboard.php" class="btn btn-back">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>

<?php
$level_akses = "admin";
include "cek.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f6fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .form-container { max-width: 500px; width: 100%; background: white; padding: 35px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; margin-bottom: 25px; text-align: center; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: 500; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        input:focus { border-color: #667eea; outline: none; }
        .btn-group { display: flex; gap: 10px; margin-top: 10px; }
        .btn { flex: 1; padding: 12px; border: none; border-radius: 8px; cursor: pointer; font-size: 15px; color: white; transition: 0.3s; }
        .btn-save { background: #27ae60; }
        .btn-back { background: #95a5a6; text-decoration: none; display: inline-block; text-align: center; line-height: 12px; }
        .btn:hover { opacity: 0.85; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Tambah Ekstrakurikuler</h2>
        <form method="post" action="proses_tambah.php">
            <label>Nama Ekstrakurikuler</label>
            <input type="text" name="nama_ekstra" placeholder="Contoh: Pramuka, Robotik..." required>
            <label>Nama Pembina</label>
            <input type="text" name="pembina" placeholder="Contoh: Pak Budi..." required>
            <label>Jadwal</label>
            <input type="text" name="jadwal" placeholder="Contoh: Sabtu 08:00-10:00" required>
            <label>Ruangan</label>
            <input type="text" name="ruangan" placeholder="Contoh: Lapangan, Aula..." required>
            <div class="btn-group">
                <button type="submit" class="btn btn-save">Simpan</button>
                <a href="admin_dashboard.php" class="btn btn-back">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>

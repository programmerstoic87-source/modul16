<?php $level_akses = "admin"; include "cek.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Tambah Ekskul</title></head>
<body>
    <h2>Tambah Data Ekskul</h2>
    <form method="post" action="proses_tambah.php">
        Nama Ekskul: <input type="text" name="nama_ekskul" required><br><br>
        Pembina: <input type="text" name="pembina" required><br><br>
        Jadwal: <input type="text" name="jadwal" required><br><br>
        <button type="submit">Simpan Data</button>
    </form>
</body>
</html>

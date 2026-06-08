<?php
$level_akses = "user";
include "cek.php";
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .navbar { background: rgba(255,255,255,0.95); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; }
        .navbar h2 { color: #667eea; font-size: 22px; }
        .navbar .user { display: flex; align-items: center; gap: 15px; }
        .navbar .user span { color: #555; }
        .navbar a { color: #e74c3c; text-decoration: none; font-weight: bold; padding: 8px 16px; border: 2px solid #e74c3c; border-radius: 20px; transition: 0.3s; }
        .navbar a:hover { background: #e74c3c; color: white; }
        .container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }
        .welcome { background: white; padding: 30px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .welcome h2 { color: #2c3e50; margin-bottom: 8px; }
        .welcome p { color: #7f8c8d; }
        .badge { display: inline-block; padding: 5px 15px; background: #3498db; color: white; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        .card .icon { font-size: 40px; margin-bottom: 15px; }
        .card h3 { color: #667eea; margin-bottom: 10px; font-size: 20px; }
        .card p { color: #666; margin: 8px 0; font-size: 14px; }
        .card p b { color: #2c3e50; }
        .card .tag { display: inline-block; padding: 4px 10px; background: #ecf0f1; border-radius: 15px; font-size: 12px; color: #555; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Sistem Ekstrakurikuler</h2>
        <div class="user">
            <span>Halo, <b><?php echo $_SESSION['username']; ?></b>! <span class="badge">USER</span></span>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="welcome">
            <div>
                <h2>Selamat Datang di Halaman User</h2>
                <p>Anda hanya dapat <b>melihat</b> data. Hubungi admin untuk perubahan.</p>
            </div>
        </div>
        <h2 style="color: white; margin-bottom: 25px; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Daftar Ekstrakurikuler</h2>
        <div class="card-grid">
            <?php
            $result = $conn->query("SELECT * FROM tb_ekstrakurikuler");
            $icons = ['', '', '', '', ''];
            $i = 0;
            while ($row = $result->fetch_assoc()) {
            ?>
            <div class="card">
                <div class="icon"><?php echo $icons[$i % count($icons)]; ?></div>
                <h3><?php echo $row['nama_ekstra']; ?></h3>
                <p><b>Pembina:</b> <?php echo $row['pembina']; ?></p>
                <p><b>Jadwal:</b> <?php echo $row['jadwal']; ?></p>
                <p><b>Ruangan:</b> <?php echo $row['ruangan']; ?></p>
                <span class="tag">Aktif</span>
            </div>
            <?php $i++; } ?>
        </div>
    </div>
</body>
</html>

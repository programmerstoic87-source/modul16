<?php
$level_akses = "admin";
include "cek.php";
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f6fa; }
        .sidebar { width: 260px; height: 100vh; background: #2c3e50; position: fixed; color: white; overflow-y: auto; }
        .sidebar h2 { padding: 25px; text-align: center; border-bottom: 1px solid #34495e; font-size: 18px; }
        .sidebar a { display: block; padding: 15px 25px; color: white; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a:hover { background: #34495e; border-left-color: #3498db; }
        .sidebar a.active { background: #34495e; border-left-color: #3498db; }
        .content { margin-left: 260px; padding: 30px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 25px; }
        .card h3 { margin-bottom: 15px; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ecf0f1; }
        th { background: #667eea; color: white; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        .btn { padding: 8px 16px; border: none; border-radius: 5px; cursor: pointer; color: white; font-size: 13px; text-decoration: none; display: inline-block; }
        .btn-add { background: #27ae60; margin-bottom: 15px; }
        .btn-edit { background: #f39c12; }
        .btn-delete { background: #e74c3c; }
        .btn:hover { opacity: 0.85; transform: translateY(-1px); }
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-admin { background: #e74c3c; color: white; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h3 { color: #667eea; font-size: 32px; margin-bottom: 5px; }
        .stat-card p { color: #7f8c8d; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php" class="active">Dashboard</a>
        <a href="admin_tambah.php">Tambah Data</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="content">
        <div class="card">
            <h2>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
            <p>Anda login sebagai <span class="badge badge-admin">ADMINISTRATOR</span></p>
            <p style="color:#7f8c8d;margin-top:10px;">Akses penuh untuk mengelola data.</p>
        </div>
        <?php
        $total = $conn->query("SELECT COUNT(*) as total FROM tb_ekstrakurikuler")->fetch_assoc()['total'];
        ?>
        <div class="stats">
            <div class="stat-card"><h3><?php echo $total; ?></h3><p>Total Ekstrakurikuler</p></div>
            <div class="stat-card"><h3>CRUD</h3><p>Akses Penuh</p></div>
        </div>
        <div class="card">
            <h3>Data Ekstrakurikuler</h3>
            <a href="admin_tambah.php"><button class="btn btn-add">+ Tambah Data Baru</button></a>
            <table>
                <tr><th>No</th><th>Nama</th><th>Pembina</th><th>Jadwal</th><th>Ruangan</th><th>Aksi</th></tr>
                <?php
                $result = $conn->query("SELECT * FROM tb_ekstrakurikuler");
                $no = 1;
                while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><b><?php echo $row['nama_ekstra']; ?></b></td>
                    <td><?php echo $row['pembina']; ?></td>
                    <td><?php echo $row['jadwal']; ?></td>
                    <td><?php echo $row['ruangan']; ?></td>
                    <td>
                        <a href="admin_edit.php?id=<?php echo $row['id']; ?>"><button class="btn btn-edit">Edit</button></a>
                        <a href="admin_hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')"><button class="btn btn-delete">Hapus</button></a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>

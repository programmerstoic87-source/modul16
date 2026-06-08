<?php
$level_akses = "user";
include "cek.php";
include "koneksi.php";
$users = $conn->query("SELECT id,username,level FROM tb_user ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard User</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="display:block; background:var(--bg);">
<div class="dashboard">
    <div class="topbar">
        <span class="brand">// DASHBOARD USER</span>
        <div>
            <span class="badge">USER</span>
            <span style="margin-right:.5rem;color:var(--muted);font-size:.88rem"><?= $_SESSION['username'] ?></span>
            <a href="logout.php" class="btn btn-danger btn-sm" style="text-decoration:none">Logout</a>
        </div>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Username</th><th>Level</th></tr>
        </thead>
        <tbody>
        <?php $no=1; while($row = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><span class="badge <?= $row['level'] ?>"><?= strtoupper($row['level']) ?></span></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>

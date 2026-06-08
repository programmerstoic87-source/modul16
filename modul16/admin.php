<?php
$level_akses = "admin";
include "cek.php";
include "koneksi.php";

$edit_data = null;
$msg = '';

// INSERT
if (isset($_POST['tambah'])) {
    $u = trim($_POST['username']);
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $l = $_POST['level'];
    $s = $conn->prepare("INSERT INTO tb_user (username,password,level) VALUES (?,?,?)");
    $s->bind_param("sss",$u,$p,$l);
    $msg = $s->execute() ? '<div class="alert alert-success">User ditambahkan!</div>' : '<div class="alert alert-danger">Gagal tambah!</div>';
}

// DELETE
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM tb_user WHERE id=$id");
    header("Location: admin.php"); exit();
}

// GET EDIT DATA
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $r  = $conn->query("SELECT * FROM tb_user WHERE id=$id");
    $edit_data = $r->fetch_assoc();
}

// UPDATE
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $u  = trim($_POST['username']);
    $l  = $_POST['level'];
    if (!empty($_POST['password'])) {
        $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $s = $conn->prepare("UPDATE tb_user SET username=?,password=?,level=? WHERE id=?");
        $s->bind_param("sssi",$u,$p,$l,$id);
    } else {
        $s = $conn->prepare("UPDATE tb_user SET username=?,level=? WHERE id=?");
        $s->bind_param("ssi",$u,$l,$id);
    }
    $s->execute();
    header("Location: admin.php"); exit();
}

$users = $conn->query("SELECT id,username,level FROM tb_user ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="display:block; background:var(--bg);">
<div class="dashboard">
    <div class="topbar">
        <span class="brand">// DASHBOARD ADMIN</span>
        <div>
            <span class="badge admin">ADMIN</span>
            <span style="margin-right:.5rem;color:var(--muted);font-size:.88rem"><?= $_SESSION['username'] ?></span>
            <a href="logout.php" class="btn btn-danger btn-sm" style="text-decoration:none">Logout</a>
        </div>
    </div>

    <?= $msg ?>

    <!-- FORM TAMBAH / EDIT -->
    <?php if ($edit_data): ?>
    <div class="form-inline">
        <h3>// EDIT USER #<?= $edit_data['id'] ?></h3>
        <form method="post">
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <div class="form-row">
                <input type="text" name="username" value="<?= htmlspecialchars($edit_data['username']) ?>" required placeholder="Username">
                <input type="password" name="password" placeholder="Password baru (kosongkan jika tidak ganti)">
                <select name="level">
                    <option value="admin" <?= $edit_data['level']==='admin'?'selected':'' ?>>Admin</option>
                    <option value="user"  <?= $edit_data['level']==='user' ?'selected':'' ?>>User</option>
                </select>
                <button class="btn btn-warning btn-sm" type="submit" name="update">Update</button>
                <a href="admin.php" class="btn btn-sm" style="background:var(--border);color:var(--text);text-decoration:none">Batal</a>
            </div>
        </form>
    </div>
    <?php else: ?>
    <div class="form-inline">
        <h3>// TAMBAH USER BARU</h3>
        <form method="post">
            <div class="form-row">
                <input type="text" name="username" required placeholder="Username">
                <input type="password" name="password" required placeholder="Password">
                <select name="level">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button class="btn btn-primary btn-sm" type="submit" name="tambah">+ Tambah</button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- TABEL DATA -->
    <table>
        <thead>
            <tr><th>#</th><th>Username</th><th>Level</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php $no=1; while($row = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><span class="badge <?= $row['level'] ?>"><?= strtoupper($row['level']) ?></span></td>
                <td>
                    <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm" style="text-decoration:none">Edit</a>
                    <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" style="text-decoration:none"
                       onclick="return confirm('Hapus user ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>

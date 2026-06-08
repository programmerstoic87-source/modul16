<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .box { text-align: center; background: white; padding: 50px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        .box h2 { color: #e74c3c; margin-bottom: 15px; font-size: 28px; }
        .box p { color: #666; margin-bottom: 25px; }
        .box a { display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; transition: 0.3s; }
        .box a:hover { background: #5568d3; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="box">
        <h2>Logout Berhasil!</h2>
        <p>Session telah dihapus. Terima kasih.</p>
        <a href="login.php">Login Kembali</a>
    </div>
</body>
</html>

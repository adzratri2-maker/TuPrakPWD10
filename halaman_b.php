<?php
session_start();
if($_SESSION['level'] != 1) header("Location: index.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; border-top: 5px solid #28a745; }
        .badge { background: #28a745; color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px; text-transform: uppercase; }
        h1 { color: #333; margin-top: 20px; }
        p { color: #666; font-size: 18px; }
        .logout-btn { display: inline-block; margin-top: 20px; padding: 10px 25px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; transition: 0.3s; }
        .logout-btn:hover { background: #5a6268; transform: scale(1.05); }
    </style>
</head>
<body>
    <div class="container">
        <span class="badge">Standard User</span>
        <h1>Selamat Datang di Halaman B</h1>
        <p>Halo, <strong><?php echo $_SESSION['username']; ?></strong>! Senang melihat Anda kembali.</p>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</body>
</html>
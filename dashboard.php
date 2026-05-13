<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");
require 'koneksi.php';
$uid = $_SESSION['user_id'];
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE user_id = $uid"))['c'];
$lancar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE user_id = $uid AND status_kemacetan = 'Lancar'"))['c'];
$padat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE user_id = $uid AND status_kemacetan = 'Padat'"))['c'];
$macet = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE user_id = $uid AND status_kemacetan = 'Macet'"))['c'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f9f9f9; margin: 0; }
        .container { padding: 40px 5%; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; border-bottom: 4px solid #FF9A86; }
        .card h3 { margin: 0; color: #888; font-size: 14px; }
        .card p { font-size: 32px; font-weight: bold; margin: 10px 0; color: #333; }
        .btn-main { display: inline-block; margin-top: 30px; padding: 15px 30px; background: #FF9A86; color: white; text-decoration: none; border-radius: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h1>Halo, <?= $_SESSION['nama'] ?>!</h1>
        <div class="grid">
            <div class="card"><h3>Total Data</h3><p><?= $total ?></p></div>
            <div class="card" style="border-color: #4caf50;"><h3>Lancar</h3><p><?= $lancar ?></p></div>
            <div class="card" style="border-color: #ff9800;"><h3>Padat</h3><p><?= $padat ?></p></div>
            <div class="card" style="border-color: #f44336;"><h3>Macet</h3><p><?= $macet ?></p></div>
        </div>
        <center><a href="monitoring.php" class="btn-main">Kelola Data Monitoring</a></center>
    </div>
</body>
</html>
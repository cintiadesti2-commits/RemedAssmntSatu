
<?php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");
$uid = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM monitoring WHERE user_id = $uid ORDER BY waktu_monitoring DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Monitoring</title>
    <style>
        body { font-family: sans-serif; background: #f9f9f9; margin: 0; }
        .container { padding: 40px 5%; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        th { background: #FF9A86; color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        .badge { padding: 5px 12px; border-radius: 20px; color: white; font-size: 12px; font-weight: bold; }
        .img-preview { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 2px solid #FFB399; }
        .btn-add { background: #FF9A86; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h2>Data Pantauan CCTV</h2>
        <a href="tambah_monitoring.php" class="btn-add">+ Tambah Data</a>
        <table>
            <thead>
                <tr>
                    <th>Lokasi</th>
                    <th>Waktu</th>
                    <th>Kendaraan</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['lokasi_cctv'] ?></td>
                    <td><?= $row['waktu_monitoring'] ?></td>
                    <td><?= $row['jumlah_kendaraan'] ?></td>
                    <td>
                        <?php 
                        $color = $row['status_kemacetan'] == 'Lancar' ? '#4caf50' : ($row['status_kemacetan'] == 'Padat' ? '#ff9800' : '#f44336');
                        echo "<span class='badge' style='background:$color'>".$row['status_kemacetan']."</span>";
                        ?>
                    </td>
                    <td><img src="uploads/<?= $row['foto_bukti'] ?>" class="img-preview"></td>
                    <td>
                        <a href="edit_monitoring.php?id=<?= $row['id'] ?>" style="color: #ff9800;">Edit</a> | 
                        <a href="hapus_monitoring.php?id=<?= $row['id'] ?>" style="color: #f44336;" onclick="return confirm('Hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
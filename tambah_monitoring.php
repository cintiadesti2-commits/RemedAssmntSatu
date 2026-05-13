
<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $waktu = $_POST['waktu'];
    $jumlah = (int)$_POST['jumlah'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $uid = $_SESSION['user_id'];

    // Status Otomatis
    if($jumlah <= 20) $status = 'Lancar';
    elseif($jumlah <= 50) $status = 'Padat';
    else $status = 'Macet';

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $foto_baru = time() . "_" . $foto;
    
    if (move_uploaded_file($tmp, "uploads/" . $foto_baru)) {
        $sql = "INSERT INTO monitoring (user_id, lokasi_cctv, waktu_monitoring, jumlah_kendaraan, status_kemacetan, deskripsi, foto_bukti) 
                VALUES ('$uid', '$lokasi', '$waktu', '$jumlah', '$status', '$deskripsi', '$foto_baru')";
        if (mysqli_query($conn, $sql)) {
            header("Location: monitoring.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Monitoring - SmartTraffic</title>
    <style>
        /* CSS LANGSUNG DI SINI BIAR GAK SALAH LAGI */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        
        body { background-color: #fefefe; padding-bottom: 50px; }

        .form-container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 35px;
            border-radius: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            border: 1px solid #eee;
        }

        h2 { color: #FF7F50; text-align: center; margin-bottom: 25px; font-size: 24px; }

        label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; font-size: 14px; }

        input[type="text"], input[type="number"], input[type="datetime-local"], textarea, input[type="file"] {
            width: 100%;
            padding: 12px 18px;
            margin-bottom: 20px;
            border: 1.5px solid #eee;
            border-radius: 15px; /* Biar inputnya juga cantik */
            outline: none;
            transition: 0.3s;
        }

        input:focus { border-color: #FF7F50; }

        /* TOMBOL OVAL CORAL (SESUAI REQUEST) */
        .btn-simpan {
            width: 100%;
            background-color: #FF7F50; /* Warna Coral */
            color: white;
            padding: 15px;
            border: none;
            border-radius: 50px; /* Bentuk Oval/Kapsul */
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(255, 127, 80, 0.3);
        }

        .btn-simpan:hover {
            background-color: #FF6347;
            transform: translateY(-2px);
        }

        .btn-batal {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #888;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="form-container">
        <h2>Input Data CCTV</h2>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Lokasi Titik CCTV</label>
            <input type="text" name="lokasi" placeholder="Masukkan nama jalan..." required>

            <label>Waktu Pantauan</label>
            <input type="datetime-local" name="waktu" required>

            <label>Jumlah Kendaraan (Unit)</label>
            <input type="number" name="jumlah" placeholder="Contoh: 45" required>

            <label>Keterangan Tambahan</label>
            <textarea name="deskripsi" rows="3" placeholder="Opsional..."></textarea>

            <label>Upload Foto Bukti</label>
            <input type="file" name="foto" accept="image/*" required>

            <button type="submit" name="simpan" class="btn-simpan">SIMPAN DATA</button>
            <a href="monitoring.php" class="btn-batal">Kembali ke Daftar</a>
        </form>
    </div>

</body>
</html>
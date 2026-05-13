<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SmartTraffic</title>
    <style>
        /* CSS LANGSUNG DI SINI AGAR PASTI MUNCUL WARNANYA */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        :root {
            --coral: #FF9A86;
            --peach: #FFB399;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .auth-card {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h2 { color: var(--coral); margin-bottom: 20px; font-size: 24px; }

        .form-group { margin-bottom: 15px; }

        input {
            width: 100%;
            padding: 14px;
            border: 1.5px solid #eee;
            border-radius: 12px;
            outline: none;
            transition: 0.3s;
            font-size: 14px;
        }

        input:focus { border-color: var(--coral); }

        /* TOMBOL OVAL CORAL SESUAI PERMINTAAN */
        .btn-oval {
            width: 100%;
            background-color: var(--coral);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 50px; /* Oval Sempurna */
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            box-shadow: 0 5px 15px rgba(255, 154, 134, 0.3);
        }

        .btn-oval:hover {
            background-color: var(--peach);
            transform: translateY(-2px);
        }

        .link { margin-top: 20px; font-size: 13px; color: #888; }
        .link a { color: var(--coral); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="auth-card">
        <h2>Register Akun</h2>
        <form action="" method="POST">
            <div class="form-group">
                <input type="text" name="nama" placeholder="Nama Lengkap" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="form-group">
                <input type="password" name="konfirmasi" placeholder="Konfirmasi Password" required>
            </div>
            <button type="submit" name="register" class="btn-oval">DAFTAR SEKARANG</button>
        </form>
        <div class="link">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>
    </div>

</body>
</html>
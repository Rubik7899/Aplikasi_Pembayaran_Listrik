<?php  
    include '../config/koneksi.php'; // untuk koneksi ke database
    include '../library/fungsi.php'; // untuk memasukkan library

    session_start(); // untuk menampung session
    date_default_timezone_set("Asia/Jakarta"); // untuk mengatur zona waktu

    $aksi = new oop(); // untuk memanggil class di library

    // Tampung us & pw agar dibaca string bukan syntax
    $username = isset($_POST['username']) ? mysqli_real_escape_string($connection, $_POST['username']) : '';
    $password = isset($_POST['password']) ? mysqli_real_escape_string($connection, $_POST['password']) : '';
    
    // Jika session username agen tidak kosong, pindah ke halaman utama
    if (@$_SESSION['username_agen'] != "") {
        $aksi->redirect("hal_utama.php?menu=home");
    }

    // Jika tekan login maka menjalankan fungsi login dari library 
    if (isset($_POST['login'])) {
        $aksi->login("agen", $username, $password, "hal_utama.php?menu=home");
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>FORM LOGIN AGEN PEMBAYARAN</title>
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: url('../images/bg_agen.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .panel {
            width: 400px;
            border-radius: 20px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 30px;
            text-align: center;
        }

        .panel-heading {
            background: linear-gradient(to right, #ff416c, #ff4b2b);
            padding: 20px;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            color: white;
            font-size: 22px;
            font-weight: bold;
        }

        .panel-heading img {
            width: 80px;
            margin-bottom: 10px;
        }

        .panel-body {
            padding: 20px;
        }

        .btn {
            background: linear-gradient(to right, #ff416c, #ff4b2b);
            color: white;
            font-weight: bold;
            border: none;
            padding: 12px;
            transition: 0.3s;
            border-radius: 25px;
            width: 100%;
            font-size: 16px;
        }

        .btn:hover {
            background: linear-gradient(to right, #ff4b2b, #ff416c);
            transform: scale(1.05);
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 14px;
        }

        .panel-footer {
            padding: 10px;
            text-align: center;
            font-size: 14px;
            color: #333;
        }

        .title {
            color: white !important;
        }
    </style>
</head>
<body>
    <div class="panel">
        <div class="panel-heading">
            <img src="../images/logo_setroom.png" alt="logo">
            <div>FORM LOGIN AGEN PEMBAYARAN</div>
        </div>
        <div class="panel-body">
            <form method="post">
                <div class="form-group">
                    <label>USERNAME</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukan username Anda..." required maxlength="30" autocomplete="off">
                </div>
                <div class="form-group">
                    <label>PASSWORD</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukan password Anda..." required maxlength="30" autocomplete="off">
                </div>
                <button type="submit" name="login" class="btn">LOGIN</button>
            </form>
        </div>
        <div class="panel-footer">
             <strong>&copy;2025 (<a href="https://www.youtube.com/channel/UCS0McpxsS8d0XC2AmJNQdpQ" style="color: #ff416c; text-decoration: none;">Han 22</a>)</strong>
        </div>
    </div>
</body>
</html>

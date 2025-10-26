<?php  
if (!isset($_SESSION)) {
    session_start();
}

include '../config/koneksi.php';
include '../library/fungsi.php';

date_default_timezone_set("Asia/Jakarta");

$aksi = new oop();
if (empty($_SESSION['username_agen'])) {
    $aksi->alert("Harap Login Dulu !!!","index.php");
}

if (isset($_GET['logout'])) {
    unset($_SESSION['username_agen']);
    unset($_SESSION['id_agen']);
    unset($_SESSION['nama_agen']);
    unset($_SESSION['biaya_admin']);
    unset($_SESSION['akses_agen']);
    $aksi->alert("Logout Berhasil !!!","index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGEN | APLIKASI PEMBAYARAN LISTRIK</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">

    <style>
        <style>
        /* Global styles */
        body {
            font-family: 'Poppins', sans-serif;
            margin-top: 30px; /* To give space below the fixed navbar */
        }
		.navbar .navbar-brand {
			display: flex;
			align-items: center;
		}

		.navbar .navbar-brand img {
			
			height: auto;
			vertical-align: middle;
		}


        /* Navbar styles */
        .navbar {
			max-width: 90%;
			width: 90%;
			margin: 15px auto;
			background: linear-gradient(to right, #ff416c, #ff4b2b);
			border: none;
			box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
			padding: 35px 20px; /* Tambahkan padding agar lebih lebar */
			border-radius: 30px; /* Opsional: buat sudut lebih halus */
		}


        .navbar-nav {
			list-style: none;
            display: flex;
            justify-content: center; /* Centers the menu horizontally */
            align-items: center; /* Vertically centers the items */
            margin: 0;
        }

        .navbar-nav li {
            margin: 0 20px; /* Adjusted margin for spacing */
        }

        .navbar-nav a {
            color: white;
            font-size: 20px;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 25px;
            transition: 0.3s;
        }

        .navbar-nav a:hover, .navbar-nav a:focus {
            background-color: rgba(255, 255, 255, 0.2);
            transform: scale(1.1);
            text-decoration: none;
        }

        .navbar .navbar-brand {
            font-size: 30px;
            font-weight: bold;
            color: white;
            text-align: center;
            flex-grow: 1;
        }

        .navbar .navbar-brand img {
            width: 200px; /* Adjust width to make logo larger */
            height: auto;
        }

        /* Centering the entire navbar */
        .navbar-collapse {
            display: flex;
            justify-content: space-between; /* Ensures the menu and logo are spaced correctly */
            align-items: center;
            width: 100%;
        }

       /* Footer styles */
	   footer {
			font-size:20px;
            background-color: #fffefe;
            text-align: center;
            padding: 20px;
        }

        footer a {
			font-size:20px;
            color: #ff416c;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="navbar-collapse">
            <a class="navbar-brand" href="?menu=home">
                <img src="../images/logo_pln1.png" alt="PLN Logo">
            </a>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="transaksi" data-toggle="dropdown">
                        <div class="glyphicon glyphicon-shopping-cart"></div>&nbsp;<strong>TRANSAKSI</strong>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="transaksi">
                        <li><a href="?menu=riwayat"><strong>RIWAYAT PEMBAYARAN</strong></a></li>
                        <li><a href="?menu=pembayaran"><strong>KELOLA PEMBAYARAN</strong></a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="laporan" data-toggle="dropdown">
                        <div class="glyphicon glyphicon-duplicate"></div>&nbsp;<strong>LAPORAN</strong>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="laporan">
                        <li><a href="?menu=laporan"><strong>RIWAYAT PEMBAYARAN</strong></a></li>
                    </ul>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="akun" data-toggle="dropdown">
                        <div class="glyphicon glyphicon-user"></div>&nbsp;<strong><?php echo isset($_SESSION['nama_agen']) ? $_SESSION['nama_agen'] : 'Nama Agen Tidak Tersedia'; ?></strong>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="akun">
                        <li><a href="?menu=profil"><div class="glyphicon glyphicon-cog"></div>&nbsp;<strong>PROFIL</strong></a></li>
                        <li><a href="?logout" onclick="return confirm('Yakin akan keluar dari aplikasi ini ?')"><div class="glyphicon glyphicon-log-out"></div>&nbsp;<strong>KELUAR</strong></a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <?php  
    switch (@$_GET['menu']) {
        case 'home': include 'home.php'; break;
        case 'riwayat': include 'riwayat.php'; break;
        case 'pembayaran': include 'pembayaran.php'; break;
        case 'laporan': include 'laporan.php'; break;
        case 'profil': include 'profil.php'; break;
        default: $aksi->redirect("?menu=home"); break;
    }
    ?>
</div>

<footer>
    <p>
        <strong>&copy;2025 (<a href="https://www.youtube.com/channel/UCS0McpxsS8d0XC2AmJNQdpQ" style="color: #ff416c; text-decoration: none;">Han 22</a>)</strong>
       </p>
</footer>

<script src="../js/jquery.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
</body>
</html>

<br>
<?php 
if (!isset($_SESSION)) {
    session_start();
}

	if (!isset($_GET['menu'])) {
	 	header('location:hal_utama.php?menu=home');
	}

	
	
?>


<!DOCTYPE html>
<html>
<head>
	<title>HOME</title>
	<link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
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
			margin: 0 auto;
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

	

		.carousel {
			margin-top: 20px;
			max-width: 90%;
			margin-left: auto;
			margin-right: auto;
			border-radius: 20px; /* Sesuaikan dengan gambar */
			overflow: hidden; /* Pastikan gambar tidak keluar dari border slider */
			box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2);
			height: 700px; /* Sesuaikan tinggi slider */
		}

		/* Pastikan setiap slide memiliki tinggi yang diinginkan */
		.carousel-inner,
		.carousel-item {
			height: 100%; /* Ikuti tinggi parent */
		}

		/* Pastikan gambar menyesuaikan dengan tinggi slider */
		.carousel-inner img {
			width: 100%;
			height: 100%; /* Sesuaikan tinggi dengan slider */
			object-fit: cover;
			border-radius: 20px; /* Sesuaikan dengan slider */
		}
	</style>
</head>
<body>
	<div class="container-fluid text-center">
		<div class="row">
			<div class="col-md-12">
				<marquee><h3>Selamat Datang <?php echo $_SESSION['nama_petugas']; ?>, di Aplikasi Pembayaran Listrik Pasca Bayar v.1.0</h3></marquee>
				<div id="myCarousel" class="carousel slide" data-ride="carousel">
				<!-- Indicators -->
				<ol class="carousel-indicators">
					<li data-target="#myCarousel" data-slide-to="0" class="active"></li>
					<li data-target="#myCarousel" data-slide-to="1"></li>
					<li data-target="#myCarousel" data-slide-to="2"></li>
				</ol>

				<!-- Wrapper for slides -->
				<div class="carousel-inner">
					<div class="item active">
						<img src="../images/indonesiaPLN.jpg" class="d-block w-100" alt="Slide 1">
					</div>
					<div class="item">
						<img src="../images/LISTRIK2.png" class="d-block w-100" alt="Slide 2">
					</div>
					<div class="item">
						<img src="../images/indonesiaPLN.jpg" class="d-block w-100" alt="Slide 3">
					</div>
				</div>

				<!-- Controls -->
				<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
					<span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
					<span class="sr-only">Previous</span>
				</a>
				<a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
					<span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
					<span class="sr-only">Next</span>
				</a>
			</div>
			</div>
		</div>
	</div>
	<script>
	$(document).ready(function() {
		$('#myCarousel').carousel({
			interval: 3000, // Ganti slide setiap 3 detik
			pause: "hover"  // Berhenti saat mouse hover
		});
	});
	</script>
</body>
</html>
<?php 
include 'koneksi.php'; 

// FILTER BRAND
$brand_filter = isset($_GET['brand']) ? $_GET['brand'] : '';

if($brand_filter){
    $query = mysqli_query($conn, "SELECT * FROM produk WHERE brand='$brand_filter'");
} else {
    $query = mysqli_query($conn, "SELECT * FROM produk");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Maroon Run - Toko Sepatu Lari</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Navbar */
        .navbar {
            background: #000;
        }

        .navbar-brand {
            color: #fff;
            font-weight: 600;
        }

        .nav-link {
            color: #ccc !important;
        }

        .nav-link:hover {
            color: #fff !important;
        }

        /* HERO */
        .hero {
            position: relative;
            height: 80vh;
            background: url('https://images.unsplash.com/photo-1600185365483-26d7a4cc7519') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.6);
        }

        .hero-content {
            position: relative;
            color: white;
        }

        .hero h1 {
            font-size: 55px;
            font-weight: 700;
        }

        /* FILTER */
        .filter-btn {
            border-radius: 20px;
            margin: 5px;
        }

        /* CARD */
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .card img {
            height: 220px;
            object-fit: contain;
            padding: 10px;
            transition: 0.3s;
        }

        .card:hover img {
            transform: scale(1.1);
        }

        .price {
            color: red;
            font-weight: 600;
        }

        .btn-dark {
            border-radius: 20px;
        }

        footer {
            background: #000;
            color: white;
            padding: 15px;
            text-align: center;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand" href="#">MAROON RUN</a>

    <div class="ms-auto">
        <a class="nav-link d-inline" href="#">Home</a>
        <a class="nav-link d-inline" href="#produk">Katalog</a>
        <a class="nav-link d-inline" href="admin.php">Admin Panel</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Lari Lebih Jauh</h1>
        <h1>dengan Maroon Run</h1>
        <p>Koleksi sepatu running premium</p>
        <a href="#produk" class="btn btn-light mt-3">Belanja Sekarang</a>
    </div>
</section>

<!-- PRODUK -->
<div class="container py-5" id="produk">

    <h2 class="text-center mb-4">Katalog Sepatu Running</h2>

    <!-- FILTER -->
    <div class="text-center mb-4">
        <a href="index.php" class="btn btn-outline-dark filter-btn">Semua</a>
        <a href="?brand=Adidas" class="btn btn-outline-dark filter-btn">Adidas</a>
        <a href="?brand=Nike" class="btn btn-outline-dark filter-btn">Nike</a>
        <a href="?brand=Puma" class="btn btn-outline-dark filter-btn">Puma</a>
    </div>

    <div class="row">
        <?php while($d = mysqli_fetch_array($query)){ ?>
        <div class="col-md-3 mb-4">
            <div class="card">

                <!-- GAMBAR -->
                <img src="images/<?php echo $d['gambar']; ?>" class="card-img-top">

                <div class="card-body text-center">
                    <h5><?php echo $d['nama_sepatu']; ?></h5>
                    <small class="text-muted"><?php echo $d['brand']; ?></small>

                    <p class="price mt-2">
                        Rp <?php echo number_format($d['harga']); ?>
                    </p>

                    <button class="btn btn-dark btn-sm">Beli Sekarang</button>
                </div>

            </div>
        </div>
        <?php } ?>
    </div>
</div>

<!-- FOOTER -->
<footer>
    © 2026 Maroon Run - Toko Sepatu Running
</footer>

</body>
</html>
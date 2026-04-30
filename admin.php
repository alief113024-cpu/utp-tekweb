<?php 
include 'koneksi.php'; 

// Tambah Data
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $brand = $_POST['brand'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_POST['gambar'];

    mysqli_query($conn, "INSERT INTO produk (nama_sepatu, brand, harga, stok, deskripsi, gambar) 
                         VALUES ('$nama', '$brand', '$harga', '$stok', '$deskripsi', '$gambar')");
    header("Location: admin.php");
}

// Hapus Data
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE id=$id");
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Maroon Run</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
        }

        /* Navbar */
        .navbar-custom {
            background: #000;
            padding: 15px 30px;
        }

        .navbar-custom h3 {
            color: #fff;
            font-weight: 600;
            margin: 0;
        }

        .logo {
            height: 30px;
            margin-right: 10px;
        }

        /* Card */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        /* Button */
        .btn-primary {
            background: #000;
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background: #333;
        }

        .btn-danger {
            border-radius: 8px;
        }

        /* Table */
        table {
            border-radius: 12px;
            overflow: hidden;
        }

        th {
            background: #000 !important;
            color: white;
        }

        td {
            vertical-align: middle;
        }

        .title {
            font-weight: 600;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<div class="navbar-custom d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
        <img src="https://upload.wikimedia.org/wikipedia/commons/2/20/Adidas_Logo.svg" class="logo">
        <h3>MAROON RUN ADMIN</h3>
    </div>
    <a href="index.php" class="btn btn-light btn-sm">Lihat Website</a>
</div>

<div class="container py-5">

    <h4 class="mb-4 title">Dashboard Produk Sepatu Running</h4>

    <!-- FORM TAMBAH -->
    <div class="card mb-5 p-4">
        <h5 class="mb-3">Tambah Produk Baru</h5>

        <form action="" method="POST" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="nama" class="form-control" placeholder="Nama Sepatu" required>
            </div>

            <div class="col-md-6">
                <input type="text" name="brand" class="form-control" placeholder="Brand (Adidas, Nike, dll)" required>
            </div>

            <div class="col-md-4">
                <input type="number" name="harga" class="form-control" placeholder="Harga (1000000)" required>
            </div>

            <div class="col-md-2">
                <input type="number" name="stok" class="form-control" placeholder="Stok" required>
            </div>

            <div class="col-md-6">
                <input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi">
            </div>

            <div class="col-md-6">
                <input type="text" name="gambar" class="form-control" placeholder="Nama file gambar (sepatu.jpg)" required>
            </div>

            <div class="col-12">
                <button type="submit" name="tambah" class="btn btn-primary w-100">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>

    <!-- TABLE -->
    <div class="card p-3">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Sepatu</th>
                    <th>Brand</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $data = mysqli_query($conn, "SELECT * FROM produk");
                while($d = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?php echo $d['id']; ?></td>
                    <td><?php echo $d['nama_sepatu']; ?></td>
                    <td><?php echo $d['brand']; ?></td>
                    <td><strong>Rp <?php echo number_format($d['harga']); ?></strong></td>
                    <td><?php echo $d['stok']; ?></td>
                    <td>
                        <a href="?hapus=<?php echo $d['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus?')">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
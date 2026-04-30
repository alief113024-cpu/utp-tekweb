<?php 
include 'koneksi.php'; 

// TAMBAH DATA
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

// HAPUS DATA
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE id=$id");
    header("Location: admin.php");
}

// AMBIL DATA EDIT
$edit = false;
if(isset($_GET['edit'])){
    $edit = true;
    $id = $_GET['edit'];
    $data_edit = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
    $d = mysqli_fetch_array($data_edit);
}

// UPDATE DATA
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $brand = $_POST['brand'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_POST['gambar'];

    mysqli_query($conn, "UPDATE produk SET 
        nama_sepatu='$nama',
        brand='$brand',
        harga='$harga',
        stok='$stok',
        deskripsi='$deskripsi',
        gambar='$gambar'
        WHERE id=$id");

    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Maroon Run</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background:#f5f5f5; }
        .card { border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
        th { background:black; color:white; }
    </style>
</head>

<body>
<div class="container py-5">

<h3 class="mb-4">Dashboard Admin</h3>

<!-- FORM -->
<div class="card p-4 mb-4">
<h5><?php echo $edit ? "Edit Produk" : "Tambah Produk"; ?></h5>

<form method="POST" class="row g-3">

<input type="hidden" name="id" value="<?php echo $edit ? $d['id'] : ''; ?>">

<div class="col-md-6">
<input type="text" name="nama" class="form-control" placeholder="Nama Sepatu"
value="<?php echo $edit ? $d['nama_sepatu'] : ''; ?>" required>
</div>

<div class="col-md-6">
<input type="text" name="brand" class="form-control" placeholder="Brand"
value="<?php echo $edit ? $d['brand'] : ''; ?>" required>
</div>

<div class="col-md-4">
<input type="number" name="harga" class="form-control" placeholder="Harga"
value="<?php echo $edit ? $d['harga'] : ''; ?>" required>
</div>

<div class="col-md-2">
<input type="number" name="stok" class="form-control" placeholder="Stok"
value="<?php echo $edit ? $d['stok'] : ''; ?>" required>
</div>

<div class="col-md-6">
<input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi"
value="<?php echo $edit ? $d['deskripsi'] : ''; ?>">
</div>

<div class="col-md-6">
<input type="text" name="gambar" class="form-control" placeholder="Gambar"
value="<?php echo $edit ? $d['gambar'] : ''; ?>" required>
</div>

<div class="col-12">
<?php if($edit){ ?>
<button type="submit" name="update" class="btn btn-warning w-100">Update Produk</button>
<?php } else { ?>
<button type="submit" name="tambah" class="btn btn-primary w-100">Tambah Produk</button>
<?php } ?>
</div>

</form>
</div>

<!-- TABLE -->
<div class="card p-3">
<table class="table">
<thead>
<tr>
<th>ID</th>
<th>Nama</th>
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
<td>Rp <?php echo number_format($d['harga']); ?></td>
<td><?php echo $d['stok']; ?></td>
<td>
<a href="?edit=<?php echo $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?hapus=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</body>
</html>
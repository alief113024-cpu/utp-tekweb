<?php 
include 'koneksi.php'; 

// ================= TAMBAH =================
if(isset($_POST['tambah'])){
    mysqli_query($conn, "INSERT INTO produk 
    (nama_sepatu, brand, harga, stok, deskripsi, gambar) VALUES (
    '$_POST[nama]',
    '$_POST[brand]',
    '$_POST[harga]',
    '$_POST[stok]',
    '$_POST[deskripsi]',
    '$_POST[gambar]'
    )");

    header("Location: admin.php");
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){
    mysqli_query($conn, "DELETE FROM produk WHERE id=$_GET[hapus]");
    header("Location: admin.php");
}

// ================= AMBIL DATA EDIT =================
$edit = false;
if(isset($_GET['edit'])){
    $edit = true;
    $data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$_GET[edit]");
    $d = mysqli_fetch_array($data);
}

// ================= UPDATE =================
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE produk SET
        nama_sepatu='$_POST[nama]',
        brand='$_POST[brand]',
        harga='$_POST[harga]',
        stok='$_POST[stok]',
        deskripsi='$_POST[deskripsi]',
        gambar='$_POST[gambar]'
        WHERE id=$_POST[id]
    ");

    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Maroon Run</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f5f5f5;
}

.card {
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

th {
    background: black;
    color: white;
}

.btn {
    border-radius: 8px;
}
</style>

</head>
<body>

<div class="container py-5">

<h3 class="mb-4">Dashboard Admin</h3>

<!-- FORM -->
<div class="card p-4 mb-4">

<h5><?php echo $edit ? "Edit Produk" : "Tambah Produk"; ?></h5>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $edit ? $d['id'] : ''; ?>">

<div class="row g-3">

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
<input type="text" name="gambar" class="form-control" placeholder="Nama file gambar"
value="<?php echo $edit ? $d['gambar'] : ''; ?>" required>
</div>

<div class="col-12">
<?php if($edit){ ?>
<button type="submit" name="update" class="btn btn-warning w-100">Update Produk</button>
<?php } else { ?>
<button type="submit" name="tambah" class="btn btn-primary w-100">Tambah Produk</button>
<?php } ?>
</div>

</div>
</form>
</div>

<!-- TABLE -->
<div class="card p-3">

<table class="table table-hover">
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
while($row = mysqli_fetch_array($data)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['nama_sepatu']; ?></td>
<td><?php echo $row['brand']; ?></td>
<td>Rp <?php echo number_format($row['harga']); ?></td>
<td><?php echo $row['stok']; ?></td>
<td>
<a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?hapus=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
</td>
</tr>
<?php } ?>
</tbody>

</table>

</div>

</div>

</body>
</html>
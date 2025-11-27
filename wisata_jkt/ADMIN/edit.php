<?php
session_start();
require "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM pariwisata WHERE id_wisata=$id"));

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $lokasi = $_POST['lokasi'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    if($_FILES['gambar']['name'] != ""){
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "../FRONT-END/uploads/".$gambar);

    } else {
        $gambar = $data['gambar'];
    }

    mysqli_query($con,"UPDATE pariwisata SET 
        nama='$nama',
        lokasi='$lokasi',
        deskripsi='$deskripsi',
        harga_tiket='$harga',
        gambar='$gambar'
        WHERE id_wisata=$id");

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Wisata</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="container mt-4">
<h3>Edit Wisata</h3>

<form method="POST" enctype="multipart/form-data">
    <input value="<?= $data['nama']; ?>" class="form-control mb-2" name="nama" required>
    <input value="<?= $data['lokasi']; ?>" class="form-control mb-2" name="lokasi" required>
    <input value="<?= $data['harga_tiket']; ?>" class="form-control mb-2" name="harga" required>
    <textarea class="form-control mb-2" name="deskripsi" rows="4"><?= $data['deskripsi']; ?></textarea>

    <p>Gambar Lama:</p>
    <img src="../FRONT-END/uploads/<?= $data['gambar']; ?>" width="120" class="mb-2">

    <input type="file" name="gambar" class="form-control mb-3">

    <button class="btn btn-warning">Update</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</form>
</body>
</html>

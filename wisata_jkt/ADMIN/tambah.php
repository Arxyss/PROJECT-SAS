<?php
session_start();
require "koneksi.php";

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $lokasi = $_POST['lokasi'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
   move_uploaded_file($tmp, "../FRONT-END/uploads/".$gambar);


    mysqli_query($con,"INSERT INTO pariwisata VALUES('', '$nama', '$lokasi', '$deskripsi', '$harga', '$gambar')");
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Wisata</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="container mt-4">
<h3>Tambah Data Wisata</h3>

<form method="POST" enctype="multipart/form-data">
    <input class="form-control mb-2" name="nama" placeholder="Nama" required>
    <input class="form-control mb-2" name="lokasi" placeholder="Lokasi" required>
    <input class="form-control mb-2" name="harga" placeholder="Harga Tiket" required>
    <textarea class="form-control mb-2" name="deskripsi" rows="4" placeholder="Deskripsi"></textarea>
    <input type="file" name="gambar" class="form-control mb-3" required>

    <button class="btn btn-primary">Simpan</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</form>
</body>
</html>

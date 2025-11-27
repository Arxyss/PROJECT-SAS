<?php
session_start();
if(!isset($_SESSION['login'])){ header("Location: index.php"); }
require "koneksi.php";

$result = mysqli_query($con, "SELECT * FROM pariwisata ORDER BY id_wisata DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Admin Pariwisata</span>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h3>Data Pariwisata</h3>
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Wisata</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Lokasi</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php 
            $no = 1;
            while($row = mysqli_fetch_assoc($result)){ ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['lokasi']; ?></td>
                    <td><?= $row['harga_tiket']; ?></td>
                    <td><img src="../FRONT-END/uploads/<?= $row['gambar']; ?>" width="100"></td>
                    <td>
                        <a href="edit.php?id=<?=$row['id_wisata']?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?=$row['id_wisata']?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus data?');">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>

<?php
include 'koneksi1.php';
$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM tb_pariwisata WHERE id_wisata='$id'");
header("Location: wisata.php");
?>
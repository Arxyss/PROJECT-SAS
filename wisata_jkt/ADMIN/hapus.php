<?php
require "koneksi.php";
$id = $_GET['id'];
mysqli_query($con, "DELETE FROM pariwisata WHERE id_wisata=$id");
header("Location: dashboard.php");
?>

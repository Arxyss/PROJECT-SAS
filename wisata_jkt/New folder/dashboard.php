<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}

echo "<h1>Dashboard Admin</h1>";
echo "<p>Selamat datang di web wisata jakarta " . $_SESSION['admin'] . "</p>";
?>

<a href="tambah data.php">Tambah Data Wisata</a><br><br>
<a href="wisata.php">Lihat Semua Wisata</a><br><br>
<a href="logout.php">Logout</a>
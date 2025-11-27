<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pariwisata";

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

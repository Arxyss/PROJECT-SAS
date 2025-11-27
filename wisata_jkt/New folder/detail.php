<?php
include "koneksi1.php";

$id = $_GET['id']; // Ambil ID dari URL

$query = mysqli_query($koneksi, "SELECT * FROM tb_pariwisata WHERE id_wisata='$id'");
$data = mysqli_fetch_array($query);
?>

<h2>Detail Wisata</h2>

<p><strong>Nama Wisata:</strong> <?= $data['nama'] ?></p>
<p><strong>Lokasi:</strong> <?= $data['lokasi'] ?></p>
<p><strong>Harga Tiket:</strong> <?= $data['harga_tiket'] ?></p>
<p><strong>Deskripsi:</strong> <?= $data['deskripsi'] ?></p>

<img src="img_wisata/<?= $data['gambar'] ?>" width="300">

<br><br>
<a href="wisata.php">Kembali</a>
<?php ?>
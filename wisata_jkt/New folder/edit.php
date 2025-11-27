<?php
include 'koneksi1.php';

$id = $_GET['id'];
$query = mysqli_query($connect, "SELECT * FROM tb_pariwisata WHERE id_wisata='$id'");
$data = mysqli_fetch_array($query);
?>

<h2>Edit Data Wisata</h2>
<form method="POST" enctype="multipart/form-data" action="">
    Nama: <input type="text" name="nama" value="<?php echo $data['nama']; ?>"><br>
    Lokasi: <input type="text" name="lokasi" value="<?php echo $data['lokasi']; ?>"><br>
    Harga: <input type="text" name="harga_tiket" value="<?php echo $data['harga_tiket']; ?>"><br>
    Deskripsi:<br>
    <textarea name="deskripsi"><?php echo $data['deskripsi']; ?></textarea><br>
    Gambar: <input type="file" name="gambar"><br>
    <button type="submit" name="simpan">Simpan Perubahan</button>
</form>

<?php
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $lokasi = $_POST['lokasi'];
    $harga = $_POST['harga_tiket'];
    $deskripsi = $_POST['deskripsi'];

    // Jika gambar baru diupload
    if($_FILES['gambar']['name'] != ""){
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "img_wisata/".$gambar);

        mysqli_query($koneksi, 
            "UPDATE tb_pariwisata SET 
            nama='$nama',
            lokasi='$lokasi',
            harga_tiket='$harga',
            deskripsi='$deskripsi',
            gambar='$gambar'
            WHERE id_wisata='$id'");
    } else {
        mysqli_query($connect,
            "UPDATE tb_pariwisata SET 
            nama='$nama',
            lokasi='$lokasi',
            harga_tiket='$harga',
            deskripsi='$deskripsi'
            WHERE id_wisata='$id'");
    }

    header("Location: wisata.php");
}
?>

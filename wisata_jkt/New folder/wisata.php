<?php 
include "koneksi1.php";

// QUERY AMBIL DATA
$query = mysqli_query($connect, "SELECT * FROM tb_pariwisata");
if (!$query) {
    die("Query error: " . mysqli_error($connect));
}
?>

<h1 class="h3 mb-4 text-gray-800">Data Pariwisata</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Lokasi</th>
        <th>Harga Tiket</th>
        <th>Deskripsi</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
while ($data = mysqli_fetch_array($query)) {
?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo $data['lokasi']; ?></td>
        <td><?php echo $data['harga_tiket']; ?></td>
        <td><?php echo $data['deskripsi']; ?></td>
        <td><img src="img_wisata/<?php echo $data['gambar']; ?>" width="100"></td>
        <td>
            <a href="edit.php?id=<?php echo $data['id_wisata']; ?>">Edit</a> |
            <a href="hapus.php?id=<?php echo $data['id_wisata']; ?>">Hapus</a>
        </td>
    </tr>
<?php }?>
</table>

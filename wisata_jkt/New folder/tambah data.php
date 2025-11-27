<h1 class="h3 mb-4 text-gray-800">Tambah Data Pariwisata</h1>

<form action="tambah_data_act.php" method="post" enctype="multipart/form-data">
    <table cellpadding="8">

        <tr>
            <td>Nama Wisata</td>
            <td><input type="text" name="nama_wisata"></td>
        </tr>

        <tr>
            <td>Lokasi</td>
            <td><input type="text" name="lokasi"></td>
        </tr>

        <tr>
            <td>Harga Tiket</td>
            <td><input type="text" name="harga_tiket"></td>
        </tr>

        <tr>
            <td>Deskripsi</td>
            <td><textarea name="deskripsi"></textarea></td>
        </tr>

        <tr>
            <td>Gambar</td>
            <td><input type="file" name="gambar"></td>
        </tr>

        <tr>
            <td></td>
            <td><input type="submit" name="tambah" value="Simpan" class="btn btn-primary"></td>
        </tr>

    </table>
</form>

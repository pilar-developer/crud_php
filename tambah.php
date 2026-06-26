<!DOCTYPE html>
<html>

<head>
    <title>Tambah Data</title>
</head>

<body>

    <h2>Tambah Mahasiswa</h2>

    <form method="post" action="simpan.php" enctype="multipart/form-data">
        <label>Nama</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Jurusan</label><br>
        <input type="text" name="jurusan" required><br><br>

        <label>No HP</label><br>
        <input type="number" name="no_hp" required><br><br>

        <label>Alamat</label><br>
        <input type="text" name="alamat" required><br><br>

        <label>Foto</label><br>
        <input type="file" name="foto"><br><br>

        <button type="submit">Simpan</button>
    </form>

</body>

</html>
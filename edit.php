<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Data</title>
</head>

<body>

    <h2>Edit Mahasiswa</h2>

    <form method="post" action="update.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label>Nama</label><br>
        <input type="text" name="nama" value="<?= $row['nama'] ?>" required><br><br>

        <label>Jurusan</label><br>
        <input type="text" name="jurusan" value="<?= $row['jurusan'] ?>" required><br><br>

        <label>No Hp</label><br>
        <input type="number" name="no_hp" value="<?= $row['no_hp'] ?>" required><br><br>

        <label>Alamat</label><br>
        <input type="text" name="alamat" value="<?= $row['alamat'] ?>" required><br><br>

        <label>Foto</label><br>
        <input type="file" name="foto">

        <button type="submit">Update</button>
    </form>

</body>

</html>
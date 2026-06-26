<?php

include 'koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD PHP Sederhana</title>
</head>

<body>
    <h2>Data Mahasiswa</h2>
    <a href="tambah.php">Tambah Data</a>
    <a href="cetak.php">Cetak PDF</a>
    <a href="export.php">Export Excel</a>

    <form action="import.php" method="post" enctype="multipart/form-data">
        <input type="file" name="file" required>
        <button type="submit" name="import">Import Data Excel</button>
    </form>

    <br><br>
    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php $no=1; while($row = mysqli_fetch_assoc($data)) {?>
        <tr>
            <td><?= $no++ ?></td>
            <td><img src="foto/<?= $row['foto'] ?>" width="100" alt="" srcset=""></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['jurusan'] ?></td>
            <td><?= $row['no_hp'] ?></td>
            <td><?= $row['alamat'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                |
                <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>

</html>
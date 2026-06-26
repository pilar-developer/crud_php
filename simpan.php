<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$no_hp = $_POST['no_hp'];
$alamat = $_POST['alamat'];

$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp, "foto/". $foto);

mysqli_query($koneksi, "INSERT INTO mahasiswa VALUES ('', '$nama', '$jurusan', '$no_hp', '$alamat', '$foto')");

header("location:index.php");
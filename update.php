<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$no_hp = $_POST['no_hp'];
$alamat = $_POST['alamat'];



// Cek apakah ada foto baru
if($_FILES['foto']['name'] != '') {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "foto/". $foto);

        mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', jurusan='$jurusan', no_hp='$no_hp', alamat='$alamat', foto='$foto' WHERE id='$id' ");
    } else{
        mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', jurusan='$jurusan', no_hp='$no_hp', alamat='$alamat', foto='$foto' WHERE id='$id'");
    }
    
header("location:index.php");
<?php
require 'vendor/autoload.php';
include 'koneksi.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['import'])) {

    $fileName = $_FILES['file']['tmp_name'];

    $spreadsheet = IOFactory::load($fileName);
    $sheet = $spreadsheet->getActiveSheet();
    $data = $sheet->toArray();

    foreach ($data as $key => $row) {

        if ($key == 0) continue; // skip header

        $nama = $row[1];
        $jurusan = $row[2];
        $no_hp = $row[3];
        $alamat = $row[4];

        mysqli_query($koneksi, 
        "INSERT INTO mahasiswa (nama, jurusan, no_hp, alamat) 
        VALUES ('$nama', '$jurusan', '$no_hp', '$alamat')");
    }

    header("Location: index.php");
}
?>
<?php

require 'vendor/autoload.php';
include 'koneksi.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header Kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Nama');
$sheet->setCellValue('C1', 'Jurusan');
$sheet->setCellValue('D1', 'No HP');
$sheet->setCellValue('E1', 'Alamat');


// Ambil semua data dari database MySql
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa");

$rowNumber = 2;
$no = 1;

while($row = mysqli_fetch_assoc($data))
    {
        $sheet->setCellValue('A'.$rowNumber,$no++);
        $sheet->setCellValue('B'.$rowNumber, $row['nama']);
        $sheet->setCellValue('C'.$rowNumber, $row['jurusan']);
        $sheet->setCellValue('D'.$rowNumber, $row['no_hp']);
        $sheet->setCellValue('E'.$rowNumber, $row['alamat']);
        $rowNumber++;
    }

// Download File Excelnya
$writer = new Xlsx($spreadsheet);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="data_mahasiswa.xlsx"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
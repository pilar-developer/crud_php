<?php
require 'vendor/autoload.php';
include 'koneksi.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

// Ambil semua data dari Database
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa");

// Membuat HTML
$html ='
<style>
    img{
        width: 70px;
        height: 70px;
    }
</style>
<h2 style="text-align:center;">Laporan Data Mahasiswa</h2>

<table border="1" width="100%" cellpadding="5">
    <tr>
        <th>No</th>
        <th>Foto</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>No HP</th>
        <th>Alamat</th>
    </tr>';
    $no = 1;
    while($row = mysqli_fetch_assoc($data)) {
        // Default jika tidak ada foto
        $fotoHtml ='Tidak ada foto';

        if(!empty($row['foto'])) {
            $path = 'foto/'. $row['foto'];

            if(file_exists($path)) {
                // Ambil ekstensi filenya
                $ext = pathinfo($path, PATHINFO_EXTENSION);

                // Baca isi gambar
                $imageData = file_get_contents($path);

                // Encode ke Base64
                $base64 = base64_encode($imageData);

                // Buat tag img
                $fotoHtml = '<img src="data:image/' . $ext . ';base64,' . $base64 . '">';
            }
        }
        $html .='
        <tr>
            <td>'.$no++.'</td>
            <td>'.$fotoHtml.'</td>
            <td>'.$row['nama'].'</td>
            <td>'.$row['jurusan'].'</td>
            <td>'.$row['no_hp'].'</td>
            <td>'.$row['alamat'].'</td>
        </tr>';
    } 

$html .= '</table>';

// Load HTML ke DOMPDF
$dompdf->loadHtml($html);

// Buat Ukurang Kertasnya
$dompdf->setPaper('A4','portrait');

// Render PDF
$dompdf->render();

// Download atau cetak Otomatis
$dompdf->stream("Laporan Data Mahasiswa.pdf", array("Attachment"=> true));
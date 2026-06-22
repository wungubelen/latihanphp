<?php
require_once __DIR__ . '/vendor/autoload.php';


if ($_SERVER["REQUEST_METHOD"] === "POST") {
   // Ambil data dari form
   $nama = htmlspecialchars($_POST['nama']);
   $nim = htmlspecialchars($_POST['nim']);

   // Buat PDF baru
   $pdf = new TCPDF();
   $pdf->setPrintHeader(false);
   $pdf->setPrintFooter(false);
   $pdf->SetMargins(20, 20, 20);
   $pdf->AddPage();

   // Konten HTML untuk dimasukkan ke PDF
   $html = '
       <h2 style="color: navy;">Laporan Praktikum</h2>
       <p>PDF ini dibuat menggunakan <strong>TCPDF</strong> berdasarkan input form.</p>
       <p><strong>Nama:</strong> ' . $nama . '</p>
       <p><strong>NIM:</strong> ' . $nim . '</p>
       <p><strong>Tanggal:</strong> ' . date('d-m-Y') . '</p>
   ';

   // Tulis HTML ke PDF
   $pdf->writeHTML($html, true, false, true, false, '');

   // Tampilkan PDF ke browser
   $pdf->Output("laporan_$nim.pdf", 'I');
   exit;
}
?>

<!DOCTYPE html>
<html>
<head>
   <title>Form Cetak PDF</title>
</head>
<body>
   <h2>Formulir Cetak PDF</h2>
   <form method="POST">
       <label>Nama:</label><br>
       <input type="text" name="nama" required><br><br>

       <label>NIM:</label><br>
       <input type="text" name="nim" required><br><br>

       <button type="submit">Cetak PDF</button>
   </form>
</body>
</html>

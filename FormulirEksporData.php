
<?php
// Memuat autoload Composer untuk menggunakan PhpSpreadsheet
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Mengecek apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
   // Mengambil data dari input form
   $nama = $_POST['nama'];
   $nim = $_POST['nim'];

   // Membuat objek spreadsheet baru
   $spreadsheet = new Spreadsheet();
   $sheet = $spreadsheet->getActiveSheet();// Mengakses sheet aktif

   // Menuliskan judul kolom di baris pertama
   $sheet->setCellValue('A1', 'Nama');
   $sheet->setCellValue('B1', 'NIM');

   // Mengisi data input pengguna pada baris kedua
   $sheet->setCellValue('A2', $nama);
   $sheet->setCellValue('B2', $nim);

   // Mengatur header HTTP agar file langsung terdownload dalam format Excel
   header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
   header('Content-Disposition: attachment;filename="data_mahasiswa.xlsx"'); // Nama file yang akan didownload
   header('Cache-Control: max-age=0');

   // Menyimpan output ke browser (php://output)
   $writer = new Xlsx($spreadsheet);
   $writer->save('php://output');
   exit; // Menghentikan eksekusi setelah file dikirim
}
?>

<!-- Bagian HTML: Form input sederhana -->
<!DOCTYPE html>
<html>
<head>
   <title>Form Ekspor ke Excel</title>
</head>
<body>
   <h2>Formulir Ekspor Data ke Excel</h2>

   <!-- Formulir untuk mengisi nama dan NIM -->
   <form method="POST">
       <label>Nama:</label><br>
       <input type="text" name="nama" required><br><br>

       <label>NIM:</label><br>
       <input type="text" name="nim" required><br><br>

       <!-- Tombol untuk submit dan men-trigger proses ekspor -->
       <button type="submit">Ekspor ke Excel</button>
   </form>
</body>
</html>


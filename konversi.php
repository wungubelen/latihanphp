
<?php
//setelah menginstall melalui composer akan terdapat file dan folder baru
//pastikan dalam folder yang sama terdapat folder vendor
require 'vendor/autoload.php';

use Money\Money;
use Money\Currency;
?>

<!DOCTYPE html>
<html>
<head>
   <title>Konversi Mata Uang USD ke IDR</title>
</head>
<body>
   <h2>Konversi Mata Uang USD ke IDR</h2>

   <form method="POST">
       <label>Jumlah dalam USD:</label><br>
       <input type="number" name="jumlah" step="0.01" required>
       <br><br>
       <input type="submit" value="Konversi">
   </form>

   <?php
   if ($_SERVER["REQUEST_METHOD"] == "POST") {
       $jumlahUSD = floatval($_POST['jumlah']); // Ambil input dari form
       $jumlahCent = intval($jumlahUSD * 100);  // Ubah ke cent (minor unit)

       // Buat objek Money dengan USD
       $uangUSD = new Money($jumlahCent, new Currency('USD'));

       // Simulasi nilai tukar tetap: 1 USD = 15.000 IDR
       // Untuk mendapatkan nilai aktual dan realtime, gunakan API
       $kurs = 15000;

       // Hitung hasil konversi ke IDR
       $jumlahIDR = ($uangUSD->getAmount() * $kurs) / 100;

       // Tampilkan hasil konversi
       echo "<h3>Hasil Konversi:</h3>";
       echo "<p>USD {$jumlahUSD} = <strong>Rp " . number_format($jumlahIDR, 2, ',', '.') . "</strong></p>";
   }
   ?>
</body>
</html>


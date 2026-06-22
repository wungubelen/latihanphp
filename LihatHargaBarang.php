<?php
// 1. Memanggil file autoload vendor agar semua library dari Composer bisa dimuat
require 'vendor/autoload.php';

// 2. Mengaktifkan library Faker untuk memuat bahasanya ke format Indonesia (id_ID)
$faker = Faker\Factory::create('id_ID');

$namaBarangInput = "";
$hasilProduk = null;
$formDisubmit = false;

// 3. Menjalankan proses jika tombol di halam web sudah diklik
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['nama_produk'])) {
    
    // Mengambil nama barang/produk yg sudah diketik oleh pengguna agar aman di proses
    $namaBarangInput = htmlspecialchars($_POST['nama_produk']);
    
    // 4. Menggunakan library Faker untuk menentukan data lainnya secara otomatis
    $hasilProduk = [
        'nama'        => $namaBarangInput,
        
        // Menentukan harga jual otomatis secara acak di rentang Rp 5.000 sampai Rp 150.000
        'harga_jual'  => $faker->numberBetween(5000, 150000),
        
        // Membuat kode barcode produk otomatis
        'kode_barcode'=> $faker->ean8(),
        
        // Membuat teks penjelaan tentang  fungsi library faker.
       'deskripsi'   => "Library ini sangat berguna bagi developer untuk membuat data acak seperti nama, barcode, dan harga secara cepat."
    ];
    
    $formDisubmit = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <title>Sistem Generator Harga Otomatis - Faker PHP</title>
   <style>
       /* Mengatur tampilan latar belakang halaman dan tulisan agar rapi */
       body
        {
          font-family: 'Segoe UI', Arial, sans-serif; 
          margin: 40px;
          background-color: #f3f4f6; color: #333;
        }
       
       /* Mengatur kotak putih ditengah agar kelihatan seperti aplikasi modern */
       .container 
       {
         background: white; 
         padding: 30px; 
         border-radius: 8px; 
         box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
         max-width: 500px; 
         margin: 0 auto; 
        }
       
       /* Mengatur ukuran dan jarak kotak tempat mengetik nama produk */
      input[type="text"] {
        width: 100%; 
        display: block; /* Ditambah ini agar otomatis turun ke bawah teks label */
        padding: 12px; 
        margin: 10px 0 15px 0; 
        border: 1px solid #ccc; 
        border-radius: 6px; 
        box-sizing: border-box; /* Tulisannya harus menyambung di satu baris ini */
        font-size: 15px; 
       }
       
       /* Mengatur warna, bentuk dan efek animasi saat tombol diklik */
       button
         {   
       background-color: #85849f; color: white; 
       padding: 12px; 
       border: none; 
       border-radius: 6px; cursor: 
       pointer; font-size: 16px; 
       font-weight: bold; 
       width: 100%; 
       transition: 0.2s; }
       button:hover 
       { background-color: #f0eff8; }
       
       /* Mengatur desain kotak khusus yang muncul dibawah saat menampilkan hasil harga barang dan barcode */
       .result-card
        {
         background-color: #ffffff; 
         border: 1px dashed #afabf3; 
         padding: 20px; 
         margin-top: 25px; 
         border-radius: 6px; }
       .price-tag 
       {
        font-size: 24px; 
        color: #dc2626; 
        font-weight: bold; 
        margin: 10px 0; 
     }
       .barcode 
       { font-family: monospace; 
       background: #a8aaad; 
       padding: 3px 8px; 
       border-radius: 4px; 
       color: #374151; }
   </style>
</head>
<body>

<div class="container">
   <h2>Sistem Pembuatan Harga Produk Otomatis</h2>
   <p>Ketik satu nama barang/produk di bawah ini, untuk menentukan harga jual dan barcode secara otomatis.</p>
   
   <form method="POST" action="">
       <label>Nama Produk:</label>
       <input type="text" name="nama_produk" required placeholder="Contoh: Nasi Goreng Komplit" value="<?php echo htmlspecialchars($namaBarangInput); ?>">
       <button type="submit">Tentukan Harga Jual</button>
   </form>

   <?php if ($formDisubmit && $hasilProduk !== null): ?>
       <div class="result-card">
           <h3 style="margin-top: 0; color: #5d56e4;">Label Produk Berhasil Dibuat!</h3>
           <hr style="border: 0; border-top: 1px solid #b3bbcc; margin-bottom: 15px;">
           
           <p><strong>Nama Produk:</strong> <span style="text-transform: capitalize;"><?php echo $hasilProduk['nama']; ?></span></p>
           
           <p><strong>Barcode:</strong> <span class="barcode"><?php echo $hasilProduk['kode_barcode']; ?></span></p>
           
           <p><strong>Perikiraan Harga Jual:</strong></p>
           <div class="price-tag">Rp <?php echo number_format($hasilProduk['harga_jual'], 0, ',', '.'); ?></div>
           
           <p><strong>Deskripsi Pemasaran:</strong><br>
           <em style="color: #6b7280; font-size: 14px;">"<?php echo $hasilProduk['deskripsi']; ?>"</em></p>
       </div>
   <?php endif; ?>
</div>

</body>
</html>
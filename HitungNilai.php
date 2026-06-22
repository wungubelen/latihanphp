<?php

$namaMahasiswa = "";
$tugasInput = 0;
$utsInput = 0;
$uasInput = 0;

$sudahDihitung = false;
$nilaiTotal = 0;
$statusLulus = "";
$hurufMutu = "";

//  MEMBUAT FUNGSI  //

// Fungsi 1: Menghitung nilai total (Tugas 30%, UTS 30%, UAS 40%)
function hitungNilaiTotal($tugas, $uts, $uas) {
    return ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);
}

// Fungsi 2: Menentukan Huruf Mutu (A, B, C, atau D)
function tentukanHurufMutu($nilai) {
    if ($nilai >= 80) {
        return "A (Sangat Baik)";
    } elseif ($nilai >= 65) {
        return "B (Baik)";
    } elseif ($nilai >= 50) {
        return "C (Cukup)";
    } else {
        return "D (Kurang)";
    }
}

// Fungsi 3: Menentukan apakah mahasiswa Lulus atau Remedial
function tentukanStatusLulus($nilai) {
    if ($nilai >= 60) {
        return "LULUS";
    } else {
        return "REMEDIAL";
    }
}


//  BAGIAN MEMPROSES DATA KETIKA TOMBOL DIKLIK //
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['nama_mahasiswa'])) {
    
    // Mengambil data angka dari kotak input form
    $namaMahasiswa = htmlspecialchars($_POST['nama_mahasiswa']);
    $tugasInput    = (float)$_POST['nilai_tugas'];
    $utsInput      = (float)$_POST['nilai_uts'];
    $uasInput      = (float)$_POST['nilai_uas'];
    
    // Menjalankan 3 fungsi buatan sendiri secara berurutan
    $nilaiTotal  = hitungNilaiTotal($tugasInput, $utsInput, $uasInput);
    $hurufMutu   = tentukanHurufMutu($nilaiTotal);
    $statusLulus = tentukanStatusLulus($nilaiTotal);
    
    $sudahDihitung = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <title>Kalkulator Nilai Ujian Sederhana</title>
   <style>
       /* Mengatur tampilan latar belakang halaman dan jenis tulisan agar rapi */
       body {
         font-family: 'Segoe UI', Arial, sans-serif; 
         margin: 40px; 
         background-color: #f3f4f6; 
         color: #333; }
       
       /* Mengatur kotak putih utama di tengah agar kelihatan seperti aplikasi modern */
       .container { 
        background: white; 
        padding: 30px; 
        border-radius: 8px; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
        max-width: 500px; 
        margin: 0 auto; }
       
       /* Mengatur ukuran dan jarak kotak tempat mengetik input */
       label { 
        font-weight: bold; 
        display: block; 
        margin-top: 10px; }
       input[type="text"], input[type="number"] { 
        width: 100%; 
        padding: 12px; 
        margin: 5px 0 15px 0; 
        border: 1px solid #ccc; 
        border-radius: 6px; 
        box-sizing: border-box; 
        font-size: 15px; }
       
       /* Mengatur warna, bentuk, dan efek animasi saat tombol diklik */
       button { 
       background-color: #969696b4; 
       color: white; 
       padding: 12px; 
       border: none; 
       border-radius: 6px; 
       cursor: pointer; 
       font-size: 16px; 
       font-weight: bold; 
       width: 100%; }
       button:hover { background-color: #4338ca; }
       
       /* Mengatur desain kotak khusus yang muncul di bawah saat menampilkan hasil */
       .result-card { 
        background-color: #fafafa; 
        border: 1px dashed #4f46e5; 
        padding: 20px; 
        margin-top: 25px; 
        border-radius: 6px; }
       .highlight-text { font-size: 22px; 
       color: #4f46e5; 
       font-weight: bold; 
       margin: 5px 0; }
       .detail-hitung { display: flex; 
       justify-content: space-between; 
       font-size: 14px; 
       color: #555; 
       margin-bottom: 5px; }
   </style>
</head>
<body>

<div class="container">
   <h2>Kalkulator Nilai Ujian</h2>
   <p>Masukkan nilai tugas, UTS, dan UAS untuk menghitung nilai akhir secara otomatis.</p>
   
   <form method="POST" action="">
       <label>Nama Mahasiswa:</label>
       <input type="text" name="nama_mahasiswa" required placeholder="Contoh: Maria" value="<?php echo htmlspecialchars($namaMahasiswa); ?>">
       
       <label>Nilai Tugas (0 - 100):</label>
       <input type="number" name="nilai_tugas" required min="0" max="100" placeholder="Contoh: 85" value="<?php echo $tugasInput > 0 ? $tugasInput : ''; ?>">
       
       <label>Nilai UTS (0 - 100):</label>
       <input type="number" name="nilai_uts" required min="0" max="100" placeholder="Contoh: 75" value="<?php echo $utsInput > 0 ? $utsInput : ''; ?>">
       
       <label>Nilai UAS (0 - 100):</label>
       <input type="number" name="nilai_uas" required min="0" max="100" placeholder="Contoh: 80" value="<?php echo $uasInput > 0 ? $uasInput : ''; ?>">
       
       <button type="submit">Hitung Nilai Akhir</button>
   </form>

   <?php if ($sudahDihitung): ?>
       <div class="result-card">
           <h3 style="margin-top: 0; color: #4f46e5;">Hasil Kelulusan: <?php echo $namaMahasiswa; ?></h3>
           <hr style="border: 0; border-top: 1px solid #e5e7eb; margin-bottom: 15px;">
           
           <div class="detail-hitung">
               <span>Nilai Angka Akhir:</span>
               <span><strong><?php echo number_format($nilaiTotal, 1); ?></strong></span>
           </div>
           <div class="detail-hitung">
               <span>Predikat Huruf:</span>
               <span><strong><?php echo $hurufMutu; ?></strong></span>
           </div>
           
           <hr style="border: 0; border-top: 1px dashed #e5e7eb; margin: 15px 0;">
           
           <p style="margin: 0; font-size: 14px; color: #555;">Status Kelulusan:</p>
           <div class="highlight-text" style="color: <?php echo $statusLulus === 'LULUS' ? '#059669' : '#dc2626'; ?>;">
               <?php echo $statusLulus; ?>
           </div>
       </div>
   <?php endif; ?>
</div>

</body>
</html>
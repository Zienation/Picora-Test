<?php
session_start();
// Halaman payment hanya perlu menampilkan ringkasan, tidak perlu koneksi DB
// Tapi pastikan datanya masih ada dari session
if (!isset($_SESSION['id_paket']) || !isset($_SESSION['id_frame'])) {
    header("Location: booking.php");
    exit();
}
$paket = $_SESSION["id_paket"];
$path_frame = $_SESSION["path_frame"];

$nama_pelanggan = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pelanggan';
$nama_paket = isset($_SESSION['nama_paket']) ? $_SESSION['nama_paket'] : 'Paket Tidak Dikenali';
$harga_paket = isset($_SESSION['harga_paket']) ? $_SESSION['harga_paket'] : 'Rp. -';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
        <nav class="logo">
        <a href="hometry.html">
        <img src="image/logoku2.png" alt="Logo Photobooth">
        </a>
        </nav>
        <nav class="navi">
        <a href="hometry.html">Home</a> 
        <a href="paket2.html">Paket</a> 
        <a href="booking.html">Booking</a>  
        <a href="testimoni.html">Testimoni</a>
        </nav>
    </header>

    <div class="payment-wrapper">
        
        <div class="payment-header-top">
        </div>
        <main class="payment-content-card">
            <div class="navigation-controls">
                <a href="preview.php" class="btn btn-kembali">Kembali</a>
            </div>
            
            <div class="greeting-text">
                <p class="headline">Halo,</p>
                <p class="headline">Silahkan Lakukan Pembayaran!</p>
            </div>

            <div class="order-payment-section">
                <div class="order-summary-details">
                    <h3 class="summary-title">Ringkasan Pemesanan :</h3>
                    <div class="detail-item">
                        <p class="customer-name">Nama: <?php echo htmlspecialchars($nama_pelanggan); ?></p>
                        <p class="package-name">Nama Paket: <?php echo htmlspecialchars($nama_paket); ?></p>
                        <p class="package-price">Harga: <?php echo htmlspecialchars($harga_paket); ?></p>
                    </div>
                    
                    <p class="qr-instruction">Silahkan scan QRIS disamping!</p>
                </div>
                
                <div class="qr-code-area">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=QRIS_Photobooth_Tugas_Simulasi" alt="QRIS Payment Code" class="qr-image">
                </div>
            </div>


            <form action="proses_transaksi.php" method="POST">
    <button type="submit" class="action-konfirmasi">Konfirmasi Pembayaran</button>
</form>
        </main>
        
    </div>

    <footer class="footer">
        <div class="icon-info">
         <div class="social-icons">
            <a href="https://instagram.com/zkaista" target="_blank">
            <i class="fab fa-instagram"></i>
            </a>
            <a href="mailto:24051214081@mhs.unesa.ac.id">
            <i class="fas fa-envelope"></i>
            </a>
            <a href="https://wa.me/6282244609300" target="_blank">
            <i class="fab fa-whatsapp"></i>
            </a>
            <a href="https://www.tiktok.com/@zakiiiara" target="_blank">
            <i class="fab fa-tiktok"></i>
            </a>
        </div>
        <div class="info">
            <p>🕒 Setiap Hari, 08.00 - 21.00 WIB</p>
            <p>📍 Jl. Ketintang No. 12, Surabaya</p>
        </div>
        </div>
        <div class="testimoni">
            <h3>Testimoni :</h3>
            <div class="testimoni-box">
            <div class="box">Nawa <br> <span>"Kualitas fotonya bagus banget"</span></div>
            <button class="next-btn" onclick="nextTestimonial()">&#187;</button>   
            </div>
        </div>
</div>

<script src="testimoni.js"></script>
<script>
// payment.js
// window.addEventListener("DOMContentLoaded", () => {
//   const nama = localStorage.getItem("namaLengkap") || "-";
//   const paket = localStorage.getItem("paketNama") || "-";
//   const harga = localStorage.getItem("paketHarga") || "-";

//   document.querySelector(".customer-name").textContent = nama;
//   document.querySelector(".package-name").textContent = paket;
//   document.querySelector(".package-price").textContent = harga;
// });

// document.querySelector(".action-konfirmasi").addEventListener("click", () => {
//   window.location.href = "confirm.html";
// });
</script>



</body>
</html>
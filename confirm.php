<?php
session_start();
include "connect.php"; // Diperlukan untuk mengambil detail paket



// 1. Ambil data dari SESSION
$nama_pelanggan = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pelanggan';
$order_booking = isset($_SESSION['id_booking']) ? $_SESSION['id_booking'] : 'Pelanggan';
$nama_paket = isset($_SESSION['nama_paket']) ? $_SESSION['nama_paket'] : 'Paket Tidak Dikenali';
$harga_paket = isset($_SESSION['harga_paket']) ? $_SESSION['harga_paket'] : 'Rp. -';

// 2. Ambil detail paket dari database (jika id_paket tersedia)

$harga_format = "Rp. " . number_format((int)$harga_paket, 0, ',', '.');
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Konfirmasi Pesanan</title>
 <link rel="stylesheet" href="style.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
 <header class="header">
<nav class="logo">
    <a href="hometry.html">
    <img src="image/logoku2.png">
    </a>
    </nav>
    <nav class="navi">
    <a href="hometry.html">Home</a> 
        <a href="paket.php">Paket</a> 
    <a href="booking.php">Booking</a> 
    <a href="testimoni.html">Testimoni</a>
    </nav>
  </header>

 <div class="confirm-container">
  <h1>Order Successful! 🎉</h1>
  <p class="message">Thank you for your purchase. Berikut detail pesanan Anda:</p>
    
    <div class="order-id-display">
        <strong>Nomor Booking:</strong> <span>PICORA-<?php echo htmlspecialchars($order_booking); ?></span>
    </div>

 <div class="order-summary">
    <p><strong>Name:</strong> <span id="customer-name"><?php echo htmlspecialchars($nama_pelanggan); ?></span></p>
  <p><strong>Package:</strong> <span id="package-name"><?php echo htmlspecialchars($nama_paket); ?></span></p>
  <p><strong>Price:</strong> <span id="package-price"><?php echo $harga_paket; ?></span></p>
 </div>

  <button id="download-pdf" class="btn">Download Bukti Pembayaran (PDF)</button>
  <button id="home-btn" class="btn">Back to Home</button>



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
      <div class="testimoni-box">
      <div class="box">Nawa <br> <span>"Kualitas fotonya bagus banget"</span></div>
      <button class="next-btn" onclick="nextTestimonial()">&#187;</button>  
      </div>
    </div>
  </footer>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

  <script src="testimoni.js"></script>
  <script>
    // Data untuk PDF disuntikkan dari PHP ke JavaScript
    const bookingId = "<?php echo htmlspecialchars($order_booking); ?>";
    const nama = "<?php echo htmlspecialchars($nama_pelanggan); ?>";
    const paket = "<?php echo htmlspecialchars($nama_paket); ?>";
    const harga = "<?php echo $harga_paket; ?>";

    document.getElementById("download-pdf").addEventListener("click", () => {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        doc.setFont("helvetica", "bold");
        doc.text("Bukti Pembayaran Picora Photobooth", 20, 20);
        doc.setFont("helvetica", "normal");
        
        doc.text(`Nomor Booking: #PICORA-${bookingId}`, 20, 40);
        doc.text(`Nama Pelanggan: ${nama}`, 20, 50);
        doc.text(`Paket Pilihan: ${paket}`, 20, 60);
        doc.text(`Total Harga: ${harga}`, 20, 70);
        doc.text("--------------------------------------------------------------------------------", 20, 80);
        doc.text("Terima kasih telah menggunakan layanan kami!", 20, 90);

        doc.save(`bukti-pembayaran-${bookingId}.pdf`);
    });

    document.getElementById("home-btn").addEventListener("click", () => {
        // Hapus data sesi pemesanan setelah semua selesai
        // Kita hanya redirect karena data sesi sudah dihapus di data_payment.php
        window.location.href = "clear_sesi.php";
    });
    
    // Hapus kode DOMContentLoaded karena data sudah disuntikkan langsung oleh PHP
</script>

</body>
</html>
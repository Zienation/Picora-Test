<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photobooth</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <nav class="logo">
        <a href="hometry.html"><img src="image/logoku2.png"></a>
    </nav>
    <nav class="navi">
        <a href="hometry.html">Home</a> 
        <a href="paket.php">Paket</a> 
        <a href="booking.php">Booking</a>  
        <a href="testimoni.html">Testimoni</a>
    </nav>
</header>

<main class="container">
    <h2>Halo, <br> <span>Silahkan Isi Data Berikut!</span></h2>
    
    <form class="form" id="bookingForm" method="POST" action="data_cust.php"> 
        <label>Nama Lengkap :</label>
        <input type="text" name="nama" placeholder="Masukkan nama lengkap" required> 

        <label>Nomor Hp :</label>
        <input type="tel" name="telepon" placeholder="Masukkan nomor HP" required> 

        <label>Email :</label>
        <input type="email" name="email" placeholder="Masukkan email" required> 

        <button type="submit" class="paket-btn">Lanjut Pilih Paket</button> 
    </form>
</main>

<footer class="footer">
    <div class="icon-info">
        <div class="social-icons">
            <a href="https://instagram.com/zkaista" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="mailto:24051214081@mhs.unesa.ac.id"><i class="fas fa-envelope"></i></a>
            <a href="https://wa.me/6282244609300" target="_blank"><i class="fab fa-whatsapp"></i></a>
            <a href="https://www.tiktok.com/@zakiiiara" target="_blank"><i class="fab fa-tiktok"></i></a>
        </div>
        <div class="info">
            <p>🕒 Setiap Hari, 08.00 - 21.00 WIB</p>
            <p>📍 Jl. Ketintang No. 12, Surabaya</p>
        </div>
    </div>
</footer>

</body>
</html>
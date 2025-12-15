<?php
include 'connect.php';

// =============================
// SIMPAN DATA KE DATABASE
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_paket   = $_POST['nama_paket'];
    $jumlah_orang = $_POST['jumlah_orang'];
    $durasi       = $_POST['durasi'];
    $jumlah_cetak = $_POST['jumlah_cetak'];
    $harga        = $_POST['harga'];

    $query = "INSERT INTO paket 
        (nama_paket, jumlah_orang, durasi, jumlah_cetak, harga)
        VALUES 
        ('$nama_paket', '$jumlah_orang', '$durasi', '$jumlah_cetak', '$harga')";

    mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Photobooth</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat';
        }

        body {
            background: linear-gradient(to bottom, #f5e6ff, #ffe5f0);
            min-height: 100vh;
        }

        .admin-container {
            max-width: 700px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .admin-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .admin-card h2 {
            margin-bottom: 20px;
            color: #4c228a;
        }

        .admin-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .admin-form label {
            font-weight: bold;
            font-size: 14px;
            color: #4c228a;
        }

        .admin-form input {
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #ccc;
        }

        .btn-save {
            margin-top: 15px;
            background: #b380ff;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 20px;
            font-weight: bold;
            cursor: pointer;
        }

    </style>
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

<main class="admin-container">
    <section class="admin-card">
        <h2>Tambah Paket</h2>

        <form class="admin-form" method="post">
            <label>Nama Paket</label>
            <input type="text" name="nama_paket" required>

            <label>Jumlah Orang</label>
            <input type="number" name="jumlah_orang" required>

            <label>Durasi</label>
            <input type="text" name="durasi" required>

            <label>Jumlah Cetak</label>
            <input type="text" name="jumlah_cetak" required>

            <label>Harga (Rp)</label>
            <input type="number" name="harga" required>

            <button type="submit" class="btn-save">Simpan Paket</button>
        </form>
    </section>
</main>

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
    </footer>
    <script src="testimoni.js"></script>
</body>
</html>

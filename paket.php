<?php
session_start(); // TAMBAHKAN INI
include "connect.php";
$query = "SELECT * FROM paket";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Photobooth</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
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

<section id="paket" class="paket">
    <h2><span>Halo,</span> Silahkan Pilih Paket!</h2>
    <p>Abadikan momenmu dengan pilihan paket photobooth kami ✨</p>

    <div class="paket-grid">
        <?php
        if (mysqli_num_rows($result) > 0) {
            $i = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo '
                <input type="radio" name="paket" id="paket'.$i.'" hidden
                    data-nama="'.$row['nama_paket'].'"
                    data-harga="'.number_format($row["harga"], 0, "", "").'"
                    value="'.$row['id_paket'].'"
                    '.($i==1?'checked':'').'>
                <label class="paket-card" for="paket'.$i.'">
                    <h3>'.$row["nama_paket"].'</h3>
                    <p>
                        '.$row["jumlah_orang"].' Orang<br>
                        Durasi: '.$row["durasi"].'<br>
                        Cetak: '.$row["jumlah_cetak"].'
                    </p>
                    <p class="harga">Rp. '.number_format($row["harga"], 0, ",", ".").'</p>
                </label>
                ';
                $i++;
            }   
        }
        ?>
    </div>

    <div class="action-buttons-paket">
        <a href="booking.php" class="btn btn-secondary" id="btn-kembali-paket">Kembali</a>
        <a href="#" class="btn btn-primary" id="btn-lanjut-paket">Lanjut</a> 
    </div>
</section>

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

<script>
document.getElementById("btn-lanjut-paket").addEventListener("click", function(event) {
    event.preventDefault();

    const selectedRadio = document.querySelector('input[name="paket"]:checked');
    if (!selectedRadio) {
        alert("Pilih paket dulu!");
        return;
    }

    const id_paket = selectedRadio.value;
    const nama_paket = selectedRadio.dataset.nama;
    const harga_paket = selectedRadio.dataset.harga;
    
    const form = document.createElement("form");
    form.method = "POST";
    form.action = "data_paket.php";

    const inputId = document.createElement("input");
    inputId.type = "hidden";
    inputId.name = "id_paket";
    inputId.value = id_paket;
    form.appendChild(inputId);
    
    const inputNama = document.createElement("input");
    inputNama.type = "hidden";
    inputNama.name = "nama_paket";
    inputNama.value = nama_paket;
    form.appendChild(inputNama);

    const inputHarga = document.createElement("input");
    inputHarga.type = "hidden";
    inputHarga.name = "harga_paket";
    inputHarga.value = harga_paket;
    form.appendChild(inputHarga);

    document.body.appendChild(form);
    form.submit();
});
</script>
</body>
</html>

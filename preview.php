<?php
session_start();
$path_frame = isset($_SESSION['path_frame']) ? $_SESSION['path_frame'] : 'images/frame_placeholder.png';

echo "";
echo "";
echo "";
echo "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Photobooth - Konfirmasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css"> 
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

    <main class="content-container">
        
        <div class="konfirmasi-text">
            <p>Sebelum pembayaran dilakukan, halaman ini menampilkan detail frame yang sudah dikonfirmasi.</p>
        </div>

        <section class="preview-page">
            <h2 class="page-title">Preview Page</h2>
            
            <div class="frame-preview-area">
                <div id="photostrip-container">
                    <div id="photostrip-frame">
                        <img id="frame-image" src="<?php echo htmlspecialchars($path_frame); ?>" alt="Frame Foto Pilihan">
                        
                        <div class="photo-slots">
                            <img src="image/photo_placeholder1.jpg" alt="Foto 1" class="photo-slot">
                            <img src="image/photo_placeholder2.jpg" alt="Foto 2" class="photo-slot">
                            </div>
                    </div>
                    
                </div>
            </div>

            <p class="instruksi-konfirmasi">Pastikan Frame Sudah Sesuai Yaa!</p>

            <div class="action-buttons">
                <a href="frame.php" class="btn btn-secondary" id="btn-kembali">Kembali</a>

                <a href="payment.php" class="btn btn-primary" id="btn-lanjut">Lanjut</a>
            </div>
        </section>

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
        <div class="testimoni">
            <h3>Testimoni :</h3>
            <div class="testimoni-box">
            <div class="box">Nawa <br> <span>"Kualitas fotonya bagus banget"</span></div>
            <button class="next-btn" onclick="nextTestimonial()">&#187;</button>   
            </div>
        </div>
    </footer>

    <script>
        // Data frame yang dipilih disimpan di Session, tapi kita bisa mengambilnya dari localStorage 
        // HANYA JIKA Anda masih menggunakan JS/LocalStorage untuk tampilan di halaman ini.
        // Jika tidak, biarkan script kosong (kecuali untuk fungsi testimoni)
        // const selectedFramePath = localStorage.getItem("path_frame"); // Ambil dari path_frame yang disimpan frame.php
        // const frameImage = document.getElementById("frame-image");

        // if(selectedFramePath) {
        //     frameImage.src = selectedFramePath;
        // }

        // Hapus fungsi goBack() dan goNext() karena sudah menggunakan tag <a> yang benar di atas.
    </script>
    <script src="testimoni.js"></script>

</body>
</html>
<?php
session_start();
// Cek apakah user sudah melewati tahap sebelumnya
if (!isset($_SESSION['id_paket'])) {
    header("Location: paket.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photobooth - Pilih Frame</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
    /* CSS ANDA TETAP SAMA (Saya persingkat disini agar rapi, tapi pakai CSS asli Anda) */
    .frame-gallery { display: flex; gap: 15px; overflow-x: auto; padding: 10px; max-width: 1000px; margin: 30px auto; }
    .frame-item { border-radius: 10px; overflow: hidden; cursor: pointer; flex: 0 0 140px; border: 3px solid transparent; }
    .frame-item img { width: 100%; height: 100%; object-fit: cover; }
    .frame-item:hover { transform: scale(1.05); }
    .selected { border: 3px solid #ec4899; }
    .pageframe { text-align: center; padding: 20px; }
    .pageframe h2 { color: #ec4899; margin-bottom: 20px; }
    </style>
</head>
<body>
    <header class="header">
        <nav class="logo"><a href="hometry.html"><img src="image/logoku2.png"></a></nav>
        <nav class="navi">
            <a href="hometry.html">Home</a> <a href="paket.php">Paket</a> <a href="booking.php">Booking</a>
        </nav>
    </header>

<main class="pageframe">
    <h2>Pilih Frame Favoritmu</h2>

  <div class="frame-gallery">
    <div class="frame-item" data-id="1" data-path="image/frameku5.png"><img src="image/frameku5.png" alt="Frame 1"></div>
    <div class="frame-item" data-id="2" data-path="image/frameku4.png"><img src="image/frameku4.png" alt="Frame 2"></div>
    <div class="frame-item" data-id="3" data-path="image/frameku.png"><img src="image/frameku.png" alt="Frame 3"></div>
    <div class="frame-item" data-id="4" data-path="image/frameku6.png"><img src="image/frameku6.png" alt="Frame 4"></div>
    <div class="frame-item" data-id="5" data-path="image/frameku3.png"><img src="image/frameku3.png" alt="Frame 5"></div>
    <div class="frame-item" data-id="6" data-path="image/frameku2.png"><img src="image/frameku2.png" alt="Frame 6"></div>
  </div>

  <div class="action-buttons">
      <a href="paket.php" class="btn btn-secondary">Kembali</a>
      <a href="#" class="btn btn-primary" id="btn-lanjut-frame">Lanjut</a>
  </div>
</main>

    <footer class="footer">...</footer>

    <script>
    const frameItems = document.querySelectorAll('.frame-item');
    const lanjutBtn = document.getElementById('btn-lanjut-frame');
    let selectedId = null;
    let selectedPath = null;

    frameItems.forEach(item => {
      item.addEventListener('click', () => {
        frameItems.forEach(i => i.classList.remove('selected'));
        item.classList.add('selected');
        
        // Ambil data dari atribut HTML
        selectedId = item.getAttribute('data-id');
        selectedPath = item.getAttribute('data-path');
      });
    });

    lanjutBtn.addEventListener('click', (e) => {
      e.preventDefault();
      if (!selectedId) {
        alert("Pilih frame dulu!");
        return;
      }
      
      // Kirim data ke PHP (data_frame.php)
      const form = document.createElement("form");
      form.method = "POST";
      form.action = "data_frame.php";

      const inputId = document.createElement("input");
      inputId.type = "hidden";
      inputId.name = "id_frame";
      inputId.value = selectedId;
      form.appendChild(inputId);

      const inputPath = document.createElement("input");
      inputPath.type = "hidden";
      inputPath.name = "path_frame";
      inputPath.value = selectedPath;
      form.appendChild(inputPath);

      document.body.appendChild(form);
      form.submit();
    });
    </script>
</body>
</html>
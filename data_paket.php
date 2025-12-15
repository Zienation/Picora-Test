<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil data dari POST
    $id_paket = $_POST['id_paket'];
    $nama_paket = $_POST['nama_paket'];
    $harga_paket = $_POST['harga_paket'];
    
    // 2. Simpan detail paket ke SESSION
    $_SESSION['id_paket'] = $id_paket;
    $_SESSION['nama_paket'] = $nama_paket;
    $_SESSION['harga_paket'] = $harga_paket;

    // 3. Arahkan ke halaman frame
    header("Location: frame.php"); // Ganti Frame.html menjadi Frame.php jika ingin menggunakan PHP
    exit();

} else {
    // Jika diakses tanpa POST, arahkan kembali ke paket.php
    header("Location: paket.php");
    exit();
}
?>
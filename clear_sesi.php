<?php
session_start();
// Bersihkan SEMUA Session terkait pemesanan
unset($_SESSION['id_pelanggan']);
unset($_SESSION['id_paket']);
unset($_SESSION['id_frame']);
unset($_SESSION['nama_cust']);
unset($_SESSION['nama_paket']);
unset($_SESSION['harga_paket']);
unset($_SESSION['id_booking']);
// Redirect ke halaman utama
header("Location: hometry.html");
exit();
?>
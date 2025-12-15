<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
include "connect.php"; // Pastikan koneksi DB Anda aktif

// Cek apakah data Session krusial sudah ada
if (!isset($_SESSION['id_pelanggan']) || !isset($_SESSION['id_paket']) || !isset($_SESSION['id_frame'])) {
    // Jika ada yang hilang, kembalikan ke awal alur
    header("Location: booking.php");
    exit();
}

// 1. Ambil semua data yang diperlukan dari SESSION
$id_pelanggan = $_SESSION['id_pelanggan'];
$id_paket = $_SESSION['id_paket'];
$id_frame = $_SESSION['id_frame'];

// Data tambahan untuk tabel transaksi:
$tanggal_booking = date('Y-m-d H:i:s'); // Mengambil waktu server saat ini
$status = 'pending'; // Status awal transaksi

// 2. Query SQL untuk INSERT ke tabel transaksi
// ❗ PERHATIAN: Pastikan nama kolom (id_booking, id_pelanggan, id_paket, dll.) sesuai dengan tabel transaksi Anda
// Berdasarkan gambar phpMyAdmin Anda, kolomnya adalah: id_booking, id_pelanggan, id_paket, tanggal_booking, status
$sql_insert = "INSERT INTO transaksi (id_pelanggan, id_paket, tanggal_booking, status) 
               VALUES ('$id_pelanggan', '$id_paket', '$tanggal_booking', '$status')";

if (mysqli_query($conn, $sql_insert)) {
    
    // Opsional: Ambil ID transaksi yang baru dibuat
    $id_transaksi_baru = mysqli_insert_id($conn);
    $_SESSION['id_booking'] = $id_transaksi_baru;
    
    // 3. Jika INSERT berhasil, alihkan ke halaman konfirmasi
    header("Location: confirm.php");
    exit();
    
} else {
    // Jika INSERT gagal (misalnya karena masalah DB)
    die("Error saat menyimpan transaksi: " . mysqli_error($conn));
}

mysqli_close($conn);
?>
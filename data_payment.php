<?php
session_start();
include "connect.php"; // Koneksi ke database

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['konfirmasi'])) {
    
    // 1. Ambil semua ID & Data dari SESSION 
    $id_pelanggan = $_SESSION['id_pelanggan'] ?? null;
    $id_paket = $_SESSION['id_paket'] ?? null;
    $id_frame = $_SESSION['id_frame'] ?? null;
    $harga_paket = $_SESSION['harga_paket'] ?? 0; 

    // Cek kelengkapan data
    if (!$id_pelanggan || !$id_paket || !$id_frame) {
        die("Error: Data pemesanan tidak lengkap! Silakan ulangi dari awal.");
    }
    
    // 2. Data untuk INSERT
    $tanggal_booking = date('Y-m-d H:i:s'); 
    $total_harga = (int)$harga_paket; 
    $status_pembayaran = "Success"; // Anggap konfirmasi = berhasil bayar

    // 3. Query untuk INSERT ke tabel 'booking'
    // PASTIKAN TABEL BOOKING PUNYA id_pelanggan, id_paket, id_frame, tanggal_booking, total_harga, status_pembayaran
    $sql_insert_booking = "INSERT INTO booking 
                           (id_pelanggan, id_paket, id_frame, tanggal_booking, total_harga, status_pembayaran) 
                           VALUES 
                           ('$id_pelanggan', '$id_paket', '$id_frame', '$tanggal_booking', '$total_harga', '$status_pembayaran')";
                           
    if (mysqli_query($conn, $sql_insert_booking)) {
        // Ambil ID Booking yang baru
        $id_booking_baru = mysqli_insert_id($conn);
        $_SESSION['id_booking'] = $id_booking_baru;
        
        // 4. INSERT BERHASIL, arahkan ke halaman konfirmasi
        header("Location: confirm.php"); 
        
        // Clear session data pemesanan (opsional, tapi disarankan)
        unset($_SESSION['id_pelanggan']);
        unset($_SESSION['id_paket']);
        unset($_SESSION['id_frame']);
        unset($_SESSION['harga_paket']);
        unset($_SESSION['path_frame']);
        
        exit();

    } else {
        // INSERT GAGAL - Tampilkan error
        die("Error saat menyimpan data booking: " . mysqli_error($conn));
    }

} else {
    header("Location: payment.php");
    exit();
}
?>
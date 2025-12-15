<?php
// PASTIKAN FILE CONNECT.PHP ADA DI SINI
include 'connect.php'; 

// Cek apakah data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil dan sanitasi (bersihkan) semua data yang dikirim dari form
    $id_booking = mysqli_real_escape_string($conn, $_POST['id_booking']);
    $klien      = mysqli_real_escape_string($conn, $_POST['klien']);
    $telepon    = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $tanggal    = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $waktu      = mysqli_real_escape_string($conn, $_POST['waktu']);
    $status     = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Gabungkan Tanggal dan Waktu menjadi format DATETIME yang diterima MySQL
    $tanggal_waktu_baru = $tanggal . ' ' . $waktu . ':00'; // Tambah :00 karena Waktu hanya HH:MM

    // 1. UPDATE DATA DI TABEL PELANGGAN (untuk Nama, Telepon, Email)
    // *Asumsi:* Anda perlu mencari id_pelanggan terlebih dahulu dari tabel transaksi.
    
    $query_get_pelanggan = "SELECT id_pelanggan FROM transaksi WHERE id_booking = '$id_booking'";
    $result_pelanggan = mysqli_query($conn, $query_get_pelanggan);
    
    if ($result_pelanggan && mysqli_num_rows($result_pelanggan) > 0) {
        $data_pelanggan = mysqli_fetch_assoc($result_pelanggan);
        $id_pelanggan = $data_pelanggan['id_pelanggan'];

        // Query UPDATE Pelanggan
        $query_pelanggan = "
            UPDATE pelanggan 
            SET nama = '$klien', 
                telepon = '$telepon', 
                email = '$email' 
            WHERE id_pelanggan = '$id_pelanggan'
        ";
        mysqli_query($conn, $query_pelanggan);
    }

    // 2. UPDATE DATA DI TABEL TRANSAKSI (untuk Tanggal/Waktu dan Status)
    $query_transaksi = "
        UPDATE transaksi 
        SET tanggal_booking = '$tanggal_waktu_baru', 
            status = '$status' 
        WHERE id_booking = '$id_booking'
    ";
    
    // Eksekusi Query
    if (mysqli_query($conn, $query_transaksi)) {
        // Berhasil! Arahkan kembali ke halaman manajemen
        header("Location: manajemenbooking.php?update_status=success");
        exit();
    } else {
        // Gagal
        header("Location: manajemenbooking.php?update_status=error&msg=" . urlencode(mysqli_error($conn)));
        exit();
    }

} else {
    // Jika diakses tanpa method POST (langsung diakses via URL)
    header("Location: manajemenbooking.php");
    exit();
}

mysqli_close($conn); 
?>
<?php
session_start();
include "connect.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil dan sanitasi data dari POST
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $id_pelanggan = null; // 💡 Inisialisasi variabel ID

    // 2. Cek apakah email sudah ada di database pelanggan
    $sql_check = "SELECT id_pelanggan FROM pelanggan WHERE email = '$email'";
    $result_check = mysqli_query($conn, $sql_check);
    
    if (mysqli_num_rows($result_check) > 0) {
        // KASUS 1: Pelanggan sudah ada di DB (Blok IF)
        $row = mysqli_fetch_assoc($result_check);
        $id_pelanggan = $row['id_pelanggan'];

        // Opsional: Update nama dan telepon pelanggan jika ada perubahan data
        $sql_update = "UPDATE pelanggan SET nama='$nama', telepon='$telepon' WHERE id_pelanggan='$id_pelanggan'";
        mysqli_query($conn, $sql_update);
        
    } else {
        // KASUS 2: Pelanggan baru, lakukan INSERT (Blok ELSE)
        $sql_insert = "INSERT INTO pelanggan (nama, telepon, email) 
                       VALUES ('$nama', '$telepon', '$email')";
                       
        if (mysqli_query($conn, $sql_insert)) {
            // Data berhasil di-insert, ambil ID yang baru dibuat
            $id_pelanggan = mysqli_insert_id($conn);
        } else {
            // Jika INSERT gagal
            die("Error saat menyimpan data pelanggan: " . mysqli_error($conn));
        }
    }
    
    // 3. Simpan data penting ke SESSION
    // Pastikan ID Pelanggan ditemukan/dibuat sebelum disimpan.
    if ($id_pelanggan) {
        $_SESSION['id_pelanggan'] = $id_pelanggan;
        $_SESSION['nama'] = $nama;
    } else {
         // Fallback jika ada error yang tidak terduga
        die("Error: Gagal mendapatkan ID Pelanggan. Cek koneksi DB atau skema tabel.");
    }

    // 4. Arahkan ke halaman paket
    header("Location: paket.php");
    exit();

} else {
    // Jika diakses tanpa POST, arahkan kembali ke booking.php
    header("Location: booking.php");
    exit();
}

mysqli_close($conn);
?>
<?php
session_start();

// Cek apakah data sudah dikirim (dari frame.php)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari POST
    $id_frame = isset($_POST['id_frame']) ? $_POST['id_frame'] : null;
    $path_frame = isset($_POST['path_frame']) ? $_POST['path_frame'] : null;

    // Simpan data ke SESSION
    $_SESSION['id_frame'] = $id_frame;
    $_SESSION['path_frame'] = $path_frame;
    
    // Alihkan pengguna ke halaman preview
    header("Location: preview.php");
    exit();

} else {
    // Jika diakses langsung tanpa POST, arahkan kembali
    header("Location: frame.php");
    exit();
}
?>
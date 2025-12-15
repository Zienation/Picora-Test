<?php
$host = "localhost";
$user = "root"; // default XAMPP
$pass = "";
$db = "picora"; // ganti sesuai nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 1. Fungsi Format Rupiah
function format_rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// 2. Fungsi Status Label
function get_status_label($status) {
    switch(strtolower($status)) {
        case 'pending': return 'Dipesan (Pending)';
        case 'completed': return 'Selesai (Completed)';
        case 'cancelled': return 'Batal (Cancelled)';
        default: return 'N/A';
    }
}
?>

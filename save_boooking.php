<?php
header('Content-Type: application/json; charset=utf-8');
include 'connect.php';

// Ambil JSON body
$body = json_decode(file_get_contents('php://input'), true);
if (!$body) {
    echo json_encode(['success'=>false, 'message'=>'No data received']);
    exit;
}

$nama = trim($body['nama'] ?? '');
$telepon = trim($body['telepon'] ?? '');
$email = trim($body['email'] ?? '');
$id_paket = intval($body['id_paket'] ?? 0);
$frame_src = trim($body['frame_src'] ?? '');
$frame_name = trim($body['frame_name'] ?? '');

if (!$nama || !$telepon || !$email || !$id_paket) {
    echo json_encode(['success'=>false, 'message'=>'Data tidak lengkap']);
    exit;
}

// 1) Cek apakah pelanggan sudah ada berdasarkan email (atau telepon)
$checkSql = "SELECT id_pelanggan FROM pelanggan WHERE email = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $checkSql);
if (!$stmt) {
    echo json_encode(['success'=>false, 'message'=>'DB prepare error: '.mysqli_error($conn)]);
    exit;
}
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $existing_id);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($existing_id) {
    $id_pelanggan = (int)$existing_id;
} else {
    // Insert pelanggan baru
    $insSql = "INSERT INTO pelanggan (nama, telepon, email) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insSql);
    if (!$stmt) {
        echo json_encode(['success'=>false, 'message'=>'DB prepare error (insert pelanggan): '.mysqli_error($conn)]);
        exit;
    }
    mysqli_stmt_bind_param($stmt, "sss", $nama, $telepon, $email);
    if (!mysqli_stmt_execute($stmt)) {
        $err = mysqli_error($conn);
        mysqli_stmt_close($stmt);
        echo json_encode(['success'=>false, 'message'=>'Gagal insert pelanggan: '.$err]);
        exit;
    }
    $id_pelanggan = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
}

// 2) Insert booking
$tanggal_booking = date('Y-m-d H:i:s');
$status = 'pending';

$insBooking = "INSERT INTO booking (id_pelanggan, id_paket, tanggal_booking, status) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $insBooking);
if (!$stmt) {
    echo json_encode(['success'=>false, 'message'=>'DB prepare error (insert booking): '.mysqli_error($conn)]);
    exit;
}
mysqli_stmt_bind_param($stmt, "iiss", $id_pelanggan, $id_paket, $tanggal_booking, $status);
if (!mysqli_stmt_execute($stmt)) {
    $err = mysqli_error($conn);
    mysqli_stmt_close($stmt);
    echo json_encode(['success'=>false, 'message'=>'Gagal insert booking: '.$err]);
    exit;
}
$id_booking = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

// 3) (Opsional) jika kamu mau simpan frame ke booking, harus ada kolom di tabel booking (mis: frame_src atau id_frame).
// Jika belum ada kolom, kita skip. Jika kamu mau, beri tau aku nanti supaya aku bantu ALTER TABLE.

echo json_encode(['success'=>true, 'id_booking' => $id_booking]);
exit;
?>

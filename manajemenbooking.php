<?php
// PASTIKAN FILE CONNECT.PHP ADA DI FOLDER YANG SAMA
// File ini berisi $conn = mysqli_connect(...) dan fungsi format_rupiah, get_status_label
include 'connect.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Manajemen Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <link rel="stylesheet" href="style.css"> 
    <style>
        /* CSS INLINE ANDA DIMASUKKAN DI SINI */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Montserrat", sans-serif;
        }

        :root {
            /* Palet Warna Anda */
            --color-primary: #4c228a; /* Deep Purple (Teks utama, hover) */
            --color-secondary: #b380ff; /* Light Purple/Lavender (Button utama) */
            --color-accent-pink: #ec4899; /* Pink Aksentuasi (Judul, highlight) */
            --color-button-submit: #e28ad4; /* Warna tombol Lanjut/Submit */
            --color-bg-light: #f5e6ff; /* Background 1 (Ungu sangat muda) */
            --color-bg-dark: #ffe5f0; /* Background 2 (Pink sangat muda) */
        }

        .login-btn.logout-btn {
            background: var(--color-button-submit);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }
        .login-btn.logout-btn:hover {
            box-shadow: 0 0 10px rgba(226, 138, 212, 0.7);
            opacity: 0.9;
        }

        /* ================== ADMIN CONTENT AREA (MAIN) ================== */
        body {
            background: linear-gradient(
                to bottom,
                var(--color-bg-light),
                var(--color-bg-dark)
            );
        }

        .admin-container {
            padding: 40px;
            min-height: 80vh;
            color: var(--color-primary);
            max-width: 1200px;
            margin: 0 auto;
        }

        .title-admin {
            font-size: 32px;
            margin-bottom: 5px;
            color: var(--color-primary);
            font-weight: 700;
        }

        .subtitle-admin {
            font-size: 16px;
            margin-bottom: 30px;
            color: #666;
            border-bottom: 2px solid var(--color-bg-dark); /* Border lembut */
            padding-bottom: 20px;
        }

        /* --- Control Panel (Filter & Export) --- */
        .control-panel {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); /* Shadow lebih menonjol */
            border: 1px solid var(--color-bg-light);
        }

        .filter-controls {
            display: flex;
            gap: 10px;
            align-items: center;
            font-size: 14px;
        }

        .input-filter {
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid var(--color-secondary); /* Border warna ungu */
            color: var(--color-primary);
        }

        /* Tombol Terapkan (Primary) */
        .btn-primary-admin {
            background: var(--color-secondary); /* Light Purple */
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        .btn-primary-admin:hover {
            background: var(--color-primary);
        }

        /* Tombol Export (Secondary) */
        .btn-secondary-admin {
            background: var(--color-accent-pink);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            margin-left: 10px;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        .btn-secondary-admin:hover {
            background: var(--color-primary);
        }

        /* --- Table Styling --- */
        .table-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate; /* Diganti agar bisa ada border-radius pada row */
            border-spacing: 0 8px; /* Jarak antar baris */
            min-width: 800px; /* Disesuaikan karena kolom lebih sedikit */
        }

        thead th {
            padding: 15px 15px;
            text-align: left;
            background-color: var(--color-bg-light); /* Light Purple Header */
            color: var(--color-primary);
            font-weight: 700;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        tbody tr {
            background-color: #ffffff;
            border-radius: 8px;
            transition: background-color 0.3s, box-shadow 0.3s;
        }

        tbody tr:hover {
            background-color: var(--color-bg-dark); /* Light Pink Hover */
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }

        td {
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
        /* Border radius untuk ujung tabel */
        tbody tr td:first-child {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }
        tbody tr td:last-child {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .booking-id {
            font-weight: bold;
            color: var(--color-accent-pink);
        }

        .harga-td {
            font-weight: 600;
            color: var(--color-primary);
        }

        /* --- Status Badges --- */
        .status {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.85em;
            font-weight: bold;
            text-transform: capitalize;
            display: inline-block;
        }
        .status.pending {
            background-color: #ffb74d; /* Orange */
            color: var(--color-primary);
        }
        .status.completed {
            /* Status Baru: Selesai */
            background-color: var(--color-secondary); /* Ungu Muda */
            color: white;
        }
        .status.cancelled {
            background-color: #ff6e8c; /* Merah Muda */
            color: white;
        }
        .status.done {
            /* Status Lama, untuk jaga-jaga */
            background-color: #d1d1d1;
            color: #495057;
        }

        /* --- Action Buttons --- */
        .btn-action {
            padding: 6px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 12px;
            transition: background-color 0.3s, opacity 0.3s;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-detail {
            background-color: var(--color-bg-dark);
            color: var(--color-primary);
        }
        .btn-detail:hover {
            background-color: var(--color-accent-pink);
            color: white;
        }

        .btn-status-ubah {
            background-color: var(--color-primary);
            color: white;
        }
        .btn-status-ubah:hover {
            background-color: #6a3eaf;
        }
        .btn-status-ubah:disabled {
            background-color: #ccc;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .btn-wa {
            background-color: #25d366;
            color: white;
        }
        .btn-wa:hover {
            background-color: #1da851;
        }

        /* ================== MODAL (Popup) STYLING ================== */
        .custom-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .custom-modal-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 450px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            color: var(--color-primary);
        }

        .custom-modal-box h3 {
            color: var(--color-accent-pink);
            margin-bottom: 20px;
            border-bottom: 1px solid var(--color-bg-light);
            padding-bottom: 10px;
        }

        .form-group-modal {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group-modal label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .form-group-modal select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--color-secondary);
            font-size: 16px;
            color: var(--color-primary);
        }

        .modal-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        /* Tombol Batal di Modal */
        .btn-secondary-modal {
            background: #ccc;
            color: #495057;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-secondary-modal:hover {
            background: #b3b3b3;
        }

        /* Detail Modal Spesifik */
        .detail-box {
            max-width: 600px;
            text-align: left;
        }

        #detailContent p {
            margin-bottom: 10px;
            line-height: 1.6;
            border-bottom: 1px dotted var(--color-bg-light);
            padding: 5px 0;
        }
        #detailContent p strong {
            color: var(--color-primary);
            display: inline-block;
            min-width: 150px;
            font-weight: 700;
        }

        /* ================== RESPONSIVE ================== */
        @media (max-width: 900px) {
            .header {
                flex-direction: column;
                text-align: center;
                padding: 15px 10px;
            }
            .navi {
                margin: 10px 0;
            }
            .login-btn.logout-btn {
                margin: 10px 0 0 0;
            }
            .control-panel {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }
            .filter-controls {
                flex-direction: column;
                align-items: stretch;
            }
            .input-filter {
                width: 100%;
            }
            .action-buttons {
                display: flex;
                justify-content: space-around;
                gap: 10px;
            }
            .btn-secondary-admin {
                margin-left: 0;
            }
            .admin-container {
                padding: 20px;
            }
            .footer {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            .social-icons {
                justify-content: center;
            }
            .info {
                align-items: center;
            }
            .testimoni {
                max-width: 100%;
            }
        }

        table {
            min-width: 1100px;
        }

        .form-group-modal input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--color-secondary);
            font-size: 14px;
            color: var(--color-primary);
        }
    </style>
</head>
<body>

    <header class="header">
        <nav class="logo">
            <a href="hometry.html"><img src="image/logoku2.png"></a>
        </nav>
        <nav class="navi">
            <a href="hometry.html">Home</a>
            <a href="paket.php">Paket</a>
            <a href="booking.php">Booking</a>
            <a href="testimoni.html">Testimoni</a>
        </nav>
    </header>
    <div class="admin-container">
        <h2 class="title-admin">Manajemen Booking</h2>
        <p class="subtitle-admin">Kelola semua jadwal pemesanan photobooth Anda.</p>

        <div class="control-panel">
            <div class="filter-controls">
                <label for="filterTanggal">Filter Tanggal Acara:</label>
                <input type="date" id="filterTanggal" class="input-filter">
                <button class="btn-primary-admin" onclick="alert('Fungsi filter belum diimplementasikan.')">Terapkan</button>
            </div>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Klien</th>
                            <th>No. Telp</th>
                            <th>Email</th>
                            <th>Tanggal & Waktu</th>
                            <th>Paket</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="bookingListBody">
                        <?php
                        // 2. Query untuk JOIN 3 Tabel (transaksi, pelanggan, paket)
                        $query = "
                            SELECT 
                                t.id_booking, 
                                p.nama AS nama_klien,         
                                p.telepon AS no_telp,         
                                p.email, 
                                k.nama_paket, 
                                k.harga AS total_harga,       
                                t.tanggal_booking, 
                                t.status
                            FROM 
                                transaksi t
                            JOIN 
                                pelanggan p ON t.id_pelanggan = p.id_pelanggan
                            JOIN 
                                paket k ON t.id_paket = k.id_paket
                            ORDER BY 
                                t.tanggal_booking DESC
                        ";
                        
                        $result = mysqli_query($conn, $query); 

                        if (mysqli_num_rows($result) > 0) {
                            // 3. Looping data
                            while ($data = mysqli_fetch_assoc($result)) {
                                $id = htmlspecialchars($data['id_booking']);
                                $nama = htmlspecialchars($data['nama_klien']); 
                                $telp = htmlspecialchars($data['no_telp']); 
                                $email = htmlspecialchars($data['email']); 
                                $paket = htmlspecialchars($data['nama_paket']); 
                                $harga_rp = format_rupiah($data['total_harga']); 
                                
                                // Memisahkan Tanggal dan Waktu dari kolom DATETIME
                                $tanggal_waktu_db = strtotime($data['tanggal_booking']);
                                $tanggal = date('Y-m-d', $tanggal_waktu_db); // Format Tanggal
                                $waktu = date('H:i', $tanggal_waktu_db);     // Format Waktu
                                $tanggal_waktu_display = $tanggal . ', ' . $waktu . ' WIB'; 

                                $status_db = strtolower($data['status']);
                                $status_label = get_status_label($status_db);

                                // Siapkan data sebagai JSON string untuk dikirim ke fungsi JavaScript
                                $data_json = json_encode([
                                    'id' => $id,
                                    'klien' => $nama,
                                    'telepon' => $telp,
                                    'email' => $email,
                                    'tanggal' => $tanggal,
                                    'waktu' => $waktu,
                                    'paket' => $paket,
                                    'harga' => $harga_rp, // Harga sudah diformat Rupiah
                                    'status' => $status_db
                                ]);

                                // Tampilkan Baris Tabel (<tr>)
                                echo '<tr>';
                                echo '<td><span class="booking-id">' . $id . '</span></td>';
                                echo '<td>' . $nama . '</td>';
                                echo '<td>' . $telp . '</td>';
                                echo '<td>' . $email . '</td>';
                                echo '<td>' . $tanggal_waktu_display . '</td>'; // TAMPILAN TANGGAL & WAKTU
                                echo '<td>' . $paket . '</td>';
                                echo '<td class="harga-td">' . $harga_rp . '</td>';
                                echo '<td>';
                                echo '<span class="status ' . $status_db . '">' . $status_label . '</span>';
                                echo '</td>';
                                echo '<td>';
                                
                                // Tombol DETAIL: Mengirim data JSON ke JavaScript
                                // htmlspecialchars(..., ENT_QUOTES) wajib agar kutip (') di JSON tidak merusak onclick
                                echo '<button class="btn-action btn-detail" onclick=\'showDetail(' . htmlspecialchars($data_json, ENT_QUOTES, 'UTF-8') . ')\'><i class="fas fa-eye"></i> Detail</button>';
                                
                                // Tombol UBAH STATUS: Mengirim data JSON ke JavaScript (Untuk modal ubah status)
                                if ($status_db !== 'cancelled') {
                                    echo '<button class="btn-action btn-status-ubah" onclick=\'openStatusModal(' . htmlspecialchars($data_json, ENT_QUOTES, 'UTF-8') . ')\'><i class="fas fa-edit"></i> Ubah</button>';
                                } else {
                                    echo '<button class="btn-action btn-status-ubah" disabled><i class="fas fa-ban"></i> Batal</button>';
                                }
                                
                                $telp_wa = preg_replace('/^0/', '62', $telp); 
                                echo '<a href="https://wa.me/' . $telp_wa . '" target="_blank" class="btn-action btn-wa"><i class="fab fa-whatsapp"></i> WA</a>';
                                
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="9" style="text-align: center; color: gray; padding: 20px;">Belum ada data transaksi booking yang tersedia.</td></tr>';
                        }
                        
                        mysqli_close($conn); 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>

    <div id="statusModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-box">
            <h3>Edit Booking: <span id="modalBookingId"></span></h3>
            <form id="editForm" method="POST" action="update_booking.php">
                <input type="hidden" name="id_booking" id="editBookingIdInput"> <div class="form-group-modal">
                    <label>Nama Klien</label>
                    <input type="text" id="editKlien" name="klien">
                </div>
                <div class="form-group-modal">
                    <label>No. Telp</label>
                    <input type="text" id="editTelepon" name="telepon">
                </div>
                <div class="form-group-modal">
                    <label>Email</label>
                    <input type="email" id="editEmail" name="email">
                </div>
                <div class="form-group-modal">
                    <label>Tanggal Booking</label>
                    <input type="date" id="editTanggal" name="tanggal">
                </div>
                <div class="form-group-modal">
                    <label>Waktu Booking</label>
                    <input type="time" id="editWaktu" name="waktu">
                </div>
                <div class="form-group-modal">
                    <label>Paket</label>
                    <input type="text" id="editPaket" disabled>
                </div>
                <div class="form-group-modal">
                    <label>Total Harga</label>
                    <input type="text" id="editHarga" disabled>
                </div>

                <div class="form-group-modal">
                    <label>Status</label>
                    <select id="editStatus" name="status">
                        <option value="pending">Dipesan (Pending)</option>
                        <option value="completed">Selesai (Completed)</option>
                        <option value="cancelled">Batal (Cancelled)</option>
                    </select>
                </div>

                <div class="modal-buttons">
                    <button type="submit" class="btn-primary-admin">Simpan Perubahan</button>
                    <button type="button" class="btn-secondary-modal" onclick="closeStatusModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <div id="detailModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-box detail-box">
            <h3>Detail Booking #<span id="detailModalId"></span></h3>
            <div id="detailContent">
                </div>
            <button class="btn-secondary-modal" onclick="closeDetailModal()">Tutup</button>
        </div>
    </div>


    <footer class="footer">
        <div class="icon-info">
            <div class="social-icons">
                <a href="https://instagram.com/zkaista" target="_blank">
                <i class="fab fa-instagram"></i>
                </a>
                <a href="mailto:24051214081@mhs.unesa.ac.id">
                <i class="fas fa-envelope"></i>
                </a>
                <a href="https://wa.me/6282244609300" target="_blank">
                <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://www.tiktok.com/@zakiiiara" target="_blank">
                <i class="fab fa-tiktok"></i>
                </a>
            </div>
            <div class="info">
                <p>🕒 Setiap Hari, 08.00 - 21.00 WIB</p>
                <p>📍 Jl. Ketintang No. 12, Surabaya</p>
            </div>
        </div>
        <div class="testimoni">
            <h3>Testimoni :</h3>
            <div class="testimoni-box">
                <div class="box">Nawa <br> <span>"Kualitas fotonya bagus banget"</span></div>
                <button class="next-btn" onclick="nextTestimonial()">&#187;</button> 
            </div>
        </div>
    </footer>
    
    <script>
        // Helper untuk mengubah string status menjadi label yang mudah dibaca
        function getStatusLabel(status) {
            switch (status) {
                case "pending":
                    return "Dipesan (Pending)";
                case "completed":
                    return "Selesai (Completed)";
                case "cancelled":
                    return "Batal (Cancelled)";
                default:
                    return "N/A";
            }
        }

        // --- FUNGSI MODAL DETAIL (Tombol Detail) ---
        // Fungsi ini menerima objek data booking langsung dari PHP (JSON)
        function showDetail(data_booking) {
            document.getElementById("detailModalId").textContent = data_booking.id;
            const detailContent = document.getElementById("detailContent");

            // Membangun konten detail menggunakan data yang dikirim dari PHP
            detailContent.innerHTML = `
                <p><strong>Nama Klien:</strong> ${data_booking.klien}</p>
                <p><strong>No. Telp:</strong> ${data_booking.telepon}</p>
                <p><strong>Email:</strong> ${data_booking.email}</p>
                <p><strong>Tanggal Booking:</strong> ${data_booking.tanggal}</p>
                <p><strong>Waktu Booking:</strong> ${data_booking.waktu}</p>
                <p><strong>Paket Dipilih:</strong> ${data_booking.paket}</p>
                <p><strong>Total Harga:</strong> ${data_booking.harga}</p>
                <p><strong>Status Terakhir:</strong>
                    <span class="status ${data_booking.status}">
                        ${getStatusLabel(data_booking.status)}
                    </span>
                </p>
            `;
            document.getElementById("detailModal").style.display = "flex";
        }

        function closeDetailModal() {
            document.getElementById("detailModal").style.display = "none";
        }

        // --- FUNGSI MODAL STATUS (UBAH STATUS) ---
        // Fungsi ini menerima objek data booking langsung dari PHP (JSON)
        function openStatusModal(data_booking) {
            // Mengisi judul modal dan input hidden
            document.getElementById("modalBookingId").textContent = data_booking.id;
            document.getElementById("editBookingIdInput").value = data_booking.id; 

            // Mengisi semua field input di modal
            document.getElementById("editKlien").value = data_booking.klien;
            document.getElementById("editTelepon").value = data_booking.telepon;
            document.getElementById("editEmail").value = data_booking.email;
            document.getElementById("editTanggal").value = data_booking.tanggal;
            document.getElementById("editWaktu").value = data_booking.waktu;
            document.getElementById("editPaket").value = data_booking.paket; // Disabled
            document.getElementById("editHarga").value = data_booking.harga; // Disabled
            document.getElementById("editStatus").value = data_booking.status;

            document.getElementById("statusModal").style.display = "flex";
        }

        function closeStatusModal() {
            document.getElementById("statusModal").style.display = "none";
        }
        
        // Event Listener agar modal bisa ditutup dengan klik di luar kotak
        window.onclick = function (event) {
            const statusModal = document.getElementById("statusModal");
            const detailModal = document.getElementById("detailModal");

            if (event.target == statusModal) {
                closeStatusModal();
            }
            if (event.target == detailModal) {
                closeDetailModal();
            }
        };
        // Fungsi filter dan testimoni.js perlu ditambahkan/dipertahankan jika Anda membutuhkannya.
    </script>
    <script src="testimoni.js"></script>
</body>
</html>
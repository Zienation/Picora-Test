console.log("booking.js berhasil terhubung!");

// 1. FUNGSI CUSTOM ALERT (Notifikasi CSS)

/**
 * Fungsi untuk menampilkan notifikasi custom (modal CSS) dan mengatur navigasi.
 * @param {string} message - Pesan yang akan ditampilkan.
 * @param {string} type - 'error' atau 'success' untuk mengatur tampilan.
 */
function showAlert(message, type) {
    const alertOverlay = document.getElementById('customAlert');
    // Jika overlay tidak ditemukan, langsung fallback ke alert standar
    if (!alertOverlay) {
        console.error("Elemen Custom Alert tidak ditemukan di HTML!");
        alert(`${type.toUpperCase()}: ${message}`);
        return;
    }
    const alertBox = alertOverlay.querySelector('.custom-alert-box');
    const messageElement = alertOverlay.querySelector('#alertMessage') || document.getElementById('alertMessage');
    const closeBtn = alertOverlay.querySelector('#alertCloseBtn') || document.getElementById('alertCloseBtn');
    if (!alertBox || !messageElement || !closeBtn) {
        console.error("Beberapa elemen Custom Alert hilang di dalam overlay!");
        alert(`${type.toUpperCase()}: ${message}`);
        return;
    }

    // Hapus class status sebelumnya dan tambahkan class status baru
    alertBox.classList.remove('error', 'success'); 
    alertBox.classList.add(type); 

    // Atur pesan dan tampilkan notifikasi
    messageElement.textContent = message;
    alertOverlay.style.display = 'flex'; 

    // Tambahkan event listener untuk tombol OK
    closeBtn.onclick = function() {
        alertOverlay.style.display = 'none';
        
        // Tambahkan logic navigasi jika sukses
        if (type === 'success') {
            window.location.href = 'paket.html'; 
        }
    };
}

// 2. FUNGSI VALIDASI FORM (Diperbarui)

function validateForm() {
    const namaLengkap = document.getElementById('namaLengkap')?.value.trim();
    const nomorHp = document.getElementById('nomorHp')?.value.trim();
    const email = document.getElementById('email')?.value.trim();

    // Validasi field kosong
    if (namaLengkap === "" || nomorHp === "" || email === "") {
        showAlert("⚠ Semua data harus diisi!", "error");
        return false;
    }
    
    // Untuk membersihkan input dari spasi atau strip yang tidak perlu
    let cleanedNomorHp = nomorHp.replace(/[^0-9]/g, ''); 

    // B. Validasi Format Nomor HP
    if (!/^\d{8,14}$/.test(cleanedNomorHp)) { 
        showAlert("Nomor HP harus berupa angka dan panjangnya masuk akal (8-14 digit).", "error");
        return false;
    }

    // C. Validasi Format Email
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showAlert("Format Email tidak valid. Mohon masukkan email yang benar.", "error");
        return false;
    }

    // Jika semua validasi LOLOS
    showAlert("Data terisi dengan benar. Melanjutkan proses booking...", "success");
    
    // Navigasi dilakukan di dalam fungsi showAlert() setelah user menekan OK
    return false;
}
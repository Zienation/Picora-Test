// let currentBookingId = null;

// // Helper untuk mengubah string status menjadi label yang mudah dibaca
// function getStatusLabel(status) {
//   switch (status) {
//     case "pending":
//       return "Dipesan (Pending)";
//     case "completed":
//       return "Selesai (Completed)";
//     case "cancelled":
//       return "Batal (Cancelled)";
//     default:
//       return "N/A";
//   }
// }

// // --- FUNGSI MENGISI TABEL ---
// function renderBookings(data) {
//   const tbody = document.getElementById("bookingListBody");
//   tbody.innerHTML = "";

//   data.forEach((booking) => {
//     const row = `
//             <tr>
//                 <td><span class="booking-id">${booking.id}</span></td>
//                 <td>${booking.klien}</td>
//                 <td>${booking.telepon}</td>
//                 <td>${booking.email}</td>
//                 <td>${booking.tanggal}, ${booking.waktu}</td>
//                 <td>${booking.paket}</td>
//                 <td class="harga-td">${booking.harga}</td>
//                 <td>
//                     <span class="status ${booking.status}">
//                         ${getStatusLabel(booking.status)}
//                     </span>
//                 </td>
//                 <td>
//                     <button class="btn-action btn-detail" onclick="showDetail('${
//                       booking.id
//                     }')">
//                         <i class="fas fa-eye"></i> Detail
//                     </button>

//                     ${
//                       booking.status !== "cancelled"
//                         ? `<button class="btn-action btn-status-ubah" onclick="openStatusModal('${booking.id}')">
//                             <i class="fas fa-edit"></i> Ubah
//                            </button>`
//                         : `<button class="btn-action btn-status-ubah" disabled>
//                             <i class="fas fa-ban"></i> Batal
//                            </button>`
//                     }

//                     <a href="https://wa.me/62${booking.telepon.substring(1)}"
//                        target="_blank"
//                        class="btn-action btn-wa">
//                        <i class="fab fa-whatsapp"></i> WA
//                     </a>
//                 </td>
//             </tr>
//         `;
//     tbody.innerHTML += row;
//   });
// }

// // Panggil fungsi ini saat halaman dimuat
// document.addEventListener("DOMContentLoaded", () => {
//   renderBookings(bookingData);
// });

// // --- FUNGSI MODAL STATUS (UBAH STATUS) ---

// function openStatusModal(id) {
//   currentBookingId = id;
//   const booking = bookingData.find((b) => b.id === id);
//   if (!booking) return;

//   document.getElementById("modalBookingId").textContent = id;

//   document.getElementById("editKlien").value = booking.klien;
//   document.getElementById("editTelepon").value = booking.telepon;
//   document.getElementById("editEmail").value = booking.email;
//   document.getElementById("editTanggal").value = booking.tanggal;
//   document.getElementById("editWaktu").value = booking.waktu;
//   document.getElementById("editPaket").value = booking.paket;
//   document.getElementById("editHarga").value = booking.harga;
//   document.getElementById("editStatus").value = booking.status;

//   document.getElementById("statusModal").style.display = "flex";
// }

// function saveEditBooking() {
//   const booking = bookingData.find((b) => b.id === currentBookingId);
//   if (!booking) return;

//   booking.klien = document.getElementById("editKlien").value;
//   booking.telepon = document.getElementById("editTelepon").value;
//   booking.email = document.getElementById("editEmail").value;
//   booking.tanggal = document.getElementById("editTanggal").value;
//   booking.waktu = document.getElementById("editWaktu").value;
//   booking.paket = document.getElementById("editPaket").value;
//   booking.harga = document.getElementById("editHarga").value;
//   booking.status = document.getElementById("editStatus").value;

//   renderBookings(bookingData);
//   alertMessage(`Booking ${currentBookingId} berhasil diperbarui.`, "success");
//   closeStatusModal();
// }

// function closeStatusModal() {
//   document.getElementById("statusModal").style.display = "none";
//   currentBookingId = null;
// }

// // --- FUNGSI MODAL DETAIL (Tombol Detail) ---
// function showDetail(id) {
//   const booking = bookingData.find((b) => b.id === id);
//   if (!booking) {
//     alertMessage("Data booking tidak ditemukan.", "error");
//     return;
//   }

//   document.getElementById("detailModalId").textContent = id;
//   const detailContent = document.getElementById("detailContent");

//   // Membangun konten detail (ini adalah hasil dari tombol DETAIL/EDIT)
//   detailContent.innerHTML = `
//     <p><strong>Nama Klien:</strong> ${booking.klien}</p>
//     <p><strong>No. Telp:</strong> ${booking.telepon}</p>
//     <p><strong>Email:</strong> ${booking.email}</p>
//     <p><strong>Tanggal Booking:</strong> ${booking.tanggal}</p>
//     <p><strong>Waktu Booking:</strong> ${booking.waktu}</p>
//     <p><strong>Paket Dipilih:</strong> ${booking.paket}</p>
//     <p><strong>Total Harga:</strong> ${booking.harga}</p>
//     <p><strong>Status Terakhir:</strong>
//         <span class="status ${booking.status}">
//             ${getStatusLabel(booking.status)}
//         </span>
//     </p>
// `;

//   document.getElementById("detailModal").style.display = "flex";
// }

// function closeDetailModal() {
//   document.getElementById("detailModal").style.display = "none";
// }

// // --- FUNGSI FILTER & EXPORT ---

// function filterBookings() {
//   const filterDate = document.getElementById("filterTanggal").value;

//   if (filterDate) {
//     const filtered = bookingData.filter((b) => b.tanggal === filterDate);
//     renderBookings(filtered);
//     alertMessage(
//       `Menampilkan ${filtered.length} booking untuk tanggal ${filterDate}.`,
//       "info"
//     );
//   } else {
//     renderBookings(bookingData);
//     alertMessage("Filter dinonaktifkan. Menampilkan semua booking.", "info");
//   }
// }

// // --- FUNGSI ALERT CUSTOM (Menggantikan alert() bawaan) ---
// function alertMessage(message, type = "info") {
//   window.alert(`[${type.toUpperCase()}] ${message}`);
// }

// // Event Listener agar modal bisa ditutup dengan klik di luar kotak
// window.onclick = function (event) {
//   const statusModal = document.getElementById("statusModal");
//   const detailModal = document.getElementById("detailModal");

//   if (event.target == statusModal) {
//     closeStatusModal();
//   }
//   if (event.target == detailModal) {
//     closeDetailModal();
//   }
// };

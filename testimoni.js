// ====== TESTIMONI FOOTER SLIDER ======
const testimonialData = [
  { nama: "Salsa", pesan: "Waaww. Fotonya kece parah!" },
  { nama: "Nency", pesan: "Kualtas fotonya bagus banget" },
  { nama: "Rina", pesan: "Fotonya langsung cetak, hasilnya bening" },
  { nama: "Kaira", pesan: "Tempatnya cozy buat foto-foto" },
  { nama: "Dira", pesan: "Booth-nya gemesin banget" },
  { nama: "Shenna", pesan: "Pokoknya puas banget deh sama hasilnya" },
  { nama: "Zara", pesan: "Udah repeat order berkali-kali" },
  { nama: "Bella", pesan: "Worth it banget, puas dehh!" },
  { nama: "Zena", pesan: "Pasti bakal balik lagi sama temen-temen!" },
];

let currentIndex = 0;

function nextTestimonial() {
  currentIndex = (currentIndex + 1) % testimonialData.length;

  const box = document.querySelector(".box");
  const { nama, pesan } = testimonialData[currentIndex];

  // Efek transisi agar halus
  box.style.opacity = 0;
  setTimeout(() => {
    box.innerHTML = `${nama} <br> <span>"${pesan}"</span>`;
    box.style.opacity = 1;
  }, 250);
  
}


// ====== LOGIN BUTTON ACTION ======
const loginButton = document.querySelector(".login-btn");

if (loginButton) {
  loginButton.addEventListener("click", () => {
    alert("Fitur login belum tersedia untuk versi demo 😊");
  });
}

// ====== SMOOTH SCROLL UNTUK NAVIGASI ======
const navLinks = document.querySelectorAll(".navi a");
navLinks.forEach(link => {
  link.addEventListener("click", event => {
    // Jika href mengarah ke bagian halaman yang sama (bukan file lain)
    if (link.getAttribute("href").startsWith("#")) {
      event.preventDefault();
      const targetId = link.getAttribute("href").substring(1);
      const targetSection = document.getElementById(targetId);
      if (targetSection) {
        targetSection.scrollIntoView({ behavior: "smooth" });
      }
    }
  });
});

// ====== EFEK HOVER OTOMATIS PADA TESTIMONI ======
const testiBoxes = document.querySelectorAll(".testimoni-page");
testiBoxes.forEach(box => {
  box.addEventListener("mouseenter", () => {
    box.style.transform = "scale(1.05)";
    box.style.transition = "0.3s";
  });
  box.addEventListener("mouseleave", () => {
    box.style.transform = "scale(1)";
  });
});
setInterval(nextTestimonial, 1500);

(function() {
  const testimonialData = [
  { nama: "Salsa", pesan: "Waaww. Fotonya kece parah!" },
  { nama: "Nency", pesan: "Kualtas fotonya bagus banget" },
  { nama: "Rina", pesan: "Fotonya langsung cetak, hasilnya bening" },
  { nama: "Kaira", pesan: "Tempatnya cozy buat foto-foto" },
  { nama: "Dira", pesan: "Booth-nya gemesin banget" },
  { nama: "Shenna", pesan: "Pokoknya puas banget deh sama hasilnya" },
  { nama: "Zara", pesan: "Udah repeat order berkali-kali" },
  { nama: "Bella", pesan: "Worth it banget, puas dehh!" },
  { nama: "Zena", pesan: "Pasti bakal balik lagi sama temen-temen!" },
  ];

  let currentIndex = 0;

  function updateTestimoni() {
    const box = document.querySelector(".box");
    if (!box) return; // Skip jika tidak ada footer testimoni

    const { nama, pesan } = testimonialData[currentIndex];
    box.style.opacity = 0;
    setTimeout(() => {
      box.innerHTML = `${nama} <br> <span>"${pesan}"</span>`;
      box.style.opacity = 1;
    }, 250);
  }

  // Fungsi untuk tombol next
  window.nextTestimonial = function() {
    const currentPage = window.location.pathname.split("/").pop(); // ambil nama file
    if (currentPage === "testimoni.html") {
      // Halaman testimoni utama → ganti testimonial di footer
      currentIndex = (currentIndex + 1) % testimonialData.length;
      updateTestimoni();
    } else {
      // Halaman lain → langsung pindah ke halaman testimoni
      window.location.href = "testimoni.html";
    }
  };

  // Auto-slide hanya jika di halaman testimoni utama
  document.addEventListener("DOMContentLoaded", () => {
    const currentPage = window.location.pathname.split("/").pop();
    if (currentPage === "testimoni.html") {
      setInterval(() => {
        currentIndex = (currentIndex + 1) % testimonialData.length;
        updateTestimoni();
      }, 1500);
      updateTestimoni(); // inisialisasi pertama
    }
  });
})();

// ====== LIGHTBOX TESTIMONI ======
const modal = document.getElementById("testimoniModal");
const modalImg = modal.querySelector(".modal-img");
const modalNama = modal.querySelector(".modal-nama");
const modalPesan = modal.querySelector(".modal-pesan");
const closeBtn = modal.querySelector(".close");

// Ambil semua box testimoni di main page
const testimoniBoxes = document.querySelectorAll(".testimoni-page");

testimoniBoxes.forEach(box => {
  box.addEventListener("click", () => {
    const img = box.querySelector("img").src;
    const nama = box.querySelector("strong").textContent;
    const pesan = box.querySelector("p").textContent;

    modal.style.display = "block";
    modalImg.src = img;
    modalNama.textContent = nama;
    modalPesan.textContent = pesan;
  });
});

// Close modal
closeBtn.addEventListener("click", () => {
  modal.style.display = "none";
});

// Close modal saat klik di luar gambar
modal.addEventListener("click", (e) => {
  if (e.target === modal) {
    modal.style.display = "none";
  }
});
document.addEventListener("DOMContentLoaded", function () {

  // ======================
  // 1. NAVBAR SCROLL
  // ======================
  const navbar = document.getElementById("navbar");

  window.addEventListener("scroll", function () {

    if (window.scrollY > 50) {

      navbar.style.backgroundColor = "#2B54E8";
      navbar.style.height = "55px";
      navbar.style.boxShadow = "0 10px 30px rgba(0,0,0,0.3)";
      navbar.style.transition = "all 0.4s ease";

    } else {

      navbar.style.backgroundColor = "";
      navbar.style.height = "";
      navbar.style.boxShadow = "";

    }

  });
  // “Kode ini berfungsi untuk membuat navbar berubah saat halaman di-scroll. 
  // Saat user menggulir lebih dari 50 pixel, maka class ‘scrolled’ akan ditambahkan
  // sehingga tampilan navbar berubah. Jika scroll kembali ke atas, class tersebut akan dihapus.”

  // ======================
  // 2. ANIMASI REVEAL
  // ======================
  const reveals = document.querySelectorAll(".reveal");

  function tampilkanReveal() {
    reveals.forEach(function (el) {
      const posisi = el.getBoundingClientRect().top;
      const tinggiLayar = window.innerHeight;

      if (posisi < tinggiLayar - 100) {
        el.classList.add("visible");
      }
    });
  }

  window.addEventListener("scroll", tampilkanReveal);
  tampilkanReveal();
  // “Kode ini digunakan untuk membuat animasi muncul saat discroll. 
  // JavaScript akan mengecek posisi elemen, dan jika sudah masuk ke layar, 
  // maka class ‘visible’ ditambahkan sehingga elemen akan tampil.”

  // ======================
  // 3. NOMINAL DONASI
  // ======================
  const nominalBtns = document.querySelectorAll(".nominal-btn");
  const inputNominal = document.getElementById("nominal-random");

  nominalBtns.forEach(function (btn) {
    btn.addEventListener("click", function () {
      nominalBtns.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

      if (inputNominal) {
        inputNominal.value = btn.textContent.replace("K", "000");
      }
    });
  });

  if (inputNominal) {
    inputNominal.addEventListener("input", function () {
      if (inputNominal.value.trim() !== "") {
        nominalBtns.forEach(b => b.classList.remove("active"));
      }
    });
  }
  // “Kode ini digunakan untuk mengisi input nominal donasi saat tombol nominal diklik. 
  // Saat tombol nominal diklik, semua tombol akan dihapus kelas ‘active’ dan hanya tombol yang diklik yang akan mendapatkan kelas tersebut. 
  // Kemudian, nilai input nominal akan diisi sesuai dengan teks tombol yang diklik, menggantikan ‘K’ dengan ‘000’. Jika pengguna mengetikkan nominal langsung, semua pilihan tombol nominal akan dibatalkan.”

  // ===============================
  // 4. FORM SUBMIT (SEMUA HALAMAN)
  // ===============================
  const forms = document.querySelectorAll("form");

  forms.forEach(function (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      // LOGIN
      if (form.querySelector('input[type="email"]') && form.querySelector('input[type="password"]') && form.querySelectorAll('input[type="password"]').length === 1) {
        alert("Login berhasil!");
      }

      // REGISTER
      else if (form.querySelectorAll('input[type="password"]').length === 2) {
        alert("Akun berhasil dibuat!");
      }

      // DONASI
      else if (inputNominal) {
        const nominal = inputNominal.value;
        if (!nominal) {
          alert("Pilih atau isi nominal dulu!");
        } else {
          alert("Donasi berhasil! Terima kasih 🙌");
        }
      }

      form.reset();
    });
  });

});
// “Kode ini menangani submit form untuk semua halaman.
// Saat form disubmit, JavaScript akan mencegah aksi default (refresh halaman) dan memeriksa jenis form berdasarkan input yang ada.
// Jika form memiliki input email dan satu input password, maka dianggap sebagai form login.
// Jika form memiliki dua input password, maka dianggap sebagai form register.
// Jika form memiliki input nominal, maka dianggap sebagai form donasi.
// Setelah memproses sesuai jenis form, akan menampilkan alert yang sesuai dan mereset form.”
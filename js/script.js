/* ==========================================================
   script.js — Vanilla JS untuk Portofolio MeiLani
   Berisi: menu mobile, efek ketik terminal, scroll reveal,
   navbar aktif sesuai section, dan tombol ke atas.
   ========================================================== */

document.addEventListener("DOMContentLoaded", function () {

  /* ---------- 1. MENU MOBILE (BURGER) ---------- */
  const burgerBtn = document.getElementById("burgerBtn");
  const navLinks = document.getElementById("navLinks");

  burgerBtn.addEventListener("click", function () {
    navLinks.classList.toggle("open");
    burgerBtn.classList.toggle("active");
  });

  // Tutup menu saat salah satu link diklik (khusus tampilan mobile)
  document.querySelectorAll(".nav-link").forEach(function (link) {
    link.addEventListener("click", function () {
      navLinks.classList.remove("open");
    });
  });

  /* ---------- 2. EFEK KETIK DI TERMINAL HERO ---------- */
  const typeTextEl = document.getElementById("typeText");
  const kalimatKetik = [
    "membangun website Glad2Glow...",
    "menjalankan project Laravel...",
    "remote server via SSH...",
    "belajar HTML, CSS, JS, & PHP..."
  ];

  let indexKalimat = 0;
  let indexHuruf = 0;
  let sedangMenghapus = false;

  function jalankanEfekKetik() {
    const kalimatSekarang = kalimatKetik[indexKalimat];

    if (!sedangMenghapus) {
      typeTextEl.textContent = kalimatSekarang.substring(0, indexHuruf + 1);
      indexHuruf++;

      if (indexHuruf === kalimatSekarang.length) {
        sedangMenghapus = true;
        setTimeout(jalankanEfekKetik, 1400); // jeda sebelum menghapus
        return;
      }
    } else {
      typeTextEl.textContent = kalimatSekarang.substring(0, indexHuruf - 1);
      indexHuruf--;

      if (indexHuruf === 0) {
        sedangMenghapus = false;
        indexKalimat = (indexKalimat + 1) % kalimatKetik.length;
      }
    }

    const kecepatan = sedangMenghapus ? 35 : 60;
    setTimeout(jalankanEfekKetik, kecepatan);
  }

  if (typeTextEl) jalankanEfekKetik();

  /* ---------- 3. SCROLL REVEAL (ANIMASI MUNCUL SAAT SCROLL) ---------- */
  const elemenUntukReveal = document.querySelectorAll(
    ".project-card, .skill-card, .info-item, .extra-item, .tentang-card, .kontak-card"
  );
  elemenUntukReveal.forEach(function (el) {
    el.classList.add("reveal");
  });

  const observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("active");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.15 }
  );

  elemenUntukReveal.forEach(function (el) {
    observer.observe(el);
  });

  /* ---------- 4. NAVBAR: TANDAI LINK AKTIF SESUAI SECTION ---------- */
  const semuaSection = document.querySelectorAll("section[id]");
  const semuaNavLink = document.querySelectorAll(".nav-link");

  window.addEventListener("scroll", function () {
    let sectionAktif = "";

    semuaSection.forEach(function (section) {
      const posisiAtas = section.offsetTop - 120;
      if (window.scrollY >= posisiAtas) {
        sectionAktif = section.getAttribute("id");
      }
    });

    semuaNavLink.forEach(function (link) {
      link.classList.remove("active");
      if (link.getAttribute("href") === "#" + sectionAktif) {
        link.classList.add("active");
      }
    });

    /* ---------- 5. TOMBOL KE ATAS ---------- */
    const tombolKeAtas = document.getElementById("toTop");
    if (window.scrollY > 500) {
      tombolKeAtas.classList.add("show");
    } else {
      tombolKeAtas.classList.remove("show");
    }
  });

  document.getElementById("toTop").addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

});

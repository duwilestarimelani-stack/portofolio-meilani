<?php
// ==========================================================
// index.php — Halaman utama Portofolio MeiLani
// Silakan ubah teks di variabel bawah ini kalau ada yang mau
// diganti manual, nanti otomatis kepakai di semua bagian HTML.
// ==========================================================

$nama_lengkap   = "Meilani Dwi Lestari";
$nama_panggilan = "Meilani";
$asal_sekolah   = "SMK Negeri 1 Giritontro";
$jurusan        = "Teknik Jaringan Komputer dan Telekomunikasi (TJKT)";
$profesi        = "Siswa SMK Negeri 1 Giritontro";
$deskripsi      = "Aku siswa SMK jurusan TJKT yang sedang menjalani PKL di Universitas Teknologi Digital Indonesia. Selama PKL ini aku belajar banyak hal baru, mulai dari pengalaman bekerja secara nyata sampai belajar tanggung jawab menyelesaikan tugas tepat waktu.";
$cita_cita      = "Menjadi pengusaha muda yang sukses dan tetap punya karir yang stabil.";
$no_wa          = "6281328197941"; // format internasional tanpa tanda + untuk link wa.me
$no_wa_display  = "0813 2819 7941";
$instagram      = "ltari_riii";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portofolio | <?php echo $nama_panggilan; ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<header class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="#beranda" class="logo">Mei<span>Lani</span><span class="dot">.</span></a>

    <nav class="nav-links" id="navLinks">
      <a href="#beranda" class="nav-link active">Beranda</a>
      <a href="#tentang" class="nav-link">Tentang</a>
      <a href="#pengalaman" class="nav-link">Pengalaman</a>
      <a href="#skill" class="nav-link">Skill</a>
      <a href="#kontak" class="nav-link">Kontak</a>
    </nav>

    <button class="burger" id="burgerBtn" aria-label="Buka menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<!-- ===== HERO / BERANDA ===== -->
<section class="hero" id="beranda">
  <div class="hero-bg-grid"></div>
  <div class="hero-inner">

    <div class="hero-text">
      <p class="eyebrow">// portofolio-siswa-tjkt</p>
      <h1>Halo, aku <span class="highlight"><?php echo $nama_panggilan; ?></span> <span class="wave">👋</span></h1>
      <p class="hero-sub"><?php echo $profesi; ?> — <?php echo $jurusan; ?></p>
      <p class="hero-desc"><?php echo $deskripsi; ?></p>

      <div class="hero-btns">
        <a href="#pengalaman" class="btn btn-primary">Lihat Proyekku</a>
        <a href="#kontak" class="btn btn-outline">Hubungi Aku</a>
      </div>
    </div>

    <div class="hero-terminal">
      <div class="hero-photo" id="heroPhoto">
        <img src="images/foto-profil.jpg" alt="Foto profil <?php echo $nama_panggilan; ?>"
             onerror="this.style.display='none'; document.getElementById('heroPhoto').classList.add('no-photo');">
        <span class="photo-fallback"><?php echo strtoupper(substr($nama_panggilan,0,1)); ?></span>
      </div>
      <div class="terminal-card">
        <div class="terminal-topbar">
          <span class="dot red"></span>
          <span class="dot yellow"></span>
          <span class="dot green"></span>
          <span class="terminal-title">meilani@giritontro: ~</span>
        </div>
        <div class="terminal-body" id="terminalBody">
          <p><span class="prompt">meilani@tjkt</span><span class="colon">:~$</span> <span class="type-text" id="typeText"></span><span class="cursor">|</span></p>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ===== TENTANG ===== -->
<section class="tentang" id="tentang">
  <div class="section-head">
    <p class="eyebrow">// tentang-aku</p>
    <h2>Kenalan Sama Aku Yuk</h2>
  </div>

  <div class="tentang-inner">
    <div class="tentang-card main-card">
      <p><?php echo $deskripsi; ?></p>
      <div class="cita-box">
        <p class="cita-label">Cita-cita</p>
        <p class="cita-text">"<?php echo $cita_cita; ?>"</p>
      </div>
    </div>

    <div class="info-grid">
      <div class="info-item">
        <p class="info-label">Nama Lengkap</p>
        <p class="info-value"><?php echo $nama_lengkap; ?></p>
      </div>
      <div class="info-item">
        <p class="info-label">Asal Sekolah</p>
        <p class="info-value"><?php echo $asal_sekolah; ?></p>
      </div>
      <div class="info-item">
        <p class="info-label">Jurusan</p>
        <p class="info-value"><?php echo $jurusan; ?></p>
      </div>
      <div class="info-item">
        <p class="info-label">Status</p>
        <p class="info-value">PKL — Universitas Teknologi Digital Indonesia</p>
      </div>
    </div>
  </div>
</section>

<!-- ===== PENGALAMAN ===== -->
<section class="pengalaman" id="pengalaman">
  <div class="section-head">
    <p class="eyebrow">// pengalaman-project</p>
    <h2>Proyek & Pengalaman yang Sudah Aku Kerjain</h2>
  </div>

  <div class="project-grid">

    <div class="project-card">
      <div class="project-img">
        <img src="images/project-glad2glow.png" alt="Website Glad2Glow Skincare">
      </div>
      <div class="project-info">
        <span class="tag">Web E-Commerce</span>
        <h3>Glad2Glow Skincare</h3>
        <p>Website toko skincare yang aku bangun dari nol pakai Laragon sebagai local server. Di sini aku belajar bikin tampilan landing page, sistem halaman produk, sampai alur belanja sederhana dengan PHP dan MySQL.</p>
      </div>
    </div>

    <div class="project-card">
      <div class="project-img">
        <img src="images/project-laravel.png" alt="Project Laravel via Virtual Box">
      </div>
      <div class="project-info">
        <span class="tag">Framework PHP</span>
        <h3>Project Laravel via Virtual Box</h3>
        <p>Aku belajar menjalankan project Laravel di dalam Virtual Box, mulai dari instalasi environment, konfigurasi server, sampai project berhasil diakses lewat browser. Ini melatih aku paham konsep server dan jaringan lebih dalam, sesuai jurusan TJKT-ku.</p>
      </div>
    </div>

    <div class="project-card">
      <div class="project-img">
        <img src="images/project-netflik.png" alt="Website clone Netflik">
      </div>
      <div class="project-info">
        <span class="tag">HTML &amp; CSS</span>
        <h3>Website Netflik (Clone)</h3>
        <p>Membuat ulang tampilan website streaming film menggunakan HTML dan CSS murni untuk melatih kemampuan layouting, styling, dan membuat tampilan yang rapi serta responsif.</p>
      </div>
    </div>

  </div>

  <div class="extra-exp">
    <div class="extra-item">
      <p class="extra-icon">🖥️</p>
      <p class="extra-title">Backend & Algoritma Dasar</p>
      <p class="extra-desc">Menyelesaikan tugas-tugas backend dan latihan algoritma dasar sebagai pondasi logika pemrograman.</p>
    </div>
    <div class="extra-item">
      <p class="extra-icon">🔐</p>
      <p class="extra-title">Remote SSH ke Ubuntu Server</p>
      <p class="extra-desc">Melakukan remote server menggunakan SSH ke Virtual Machine Ubuntu Server untuk konfigurasi dan pengelolaan server dari jarak jauh.</p>
    </div>
  </div>
</section>

<!-- ===== SKILL ===== -->
<section class="skill" id="skill">
  <div class="section-head light">
    <p class="eyebrow">// bahasa-pemrograman</p>
    <h2>Skill yang Aku Kuasai</h2>
  </div>

  <div class="skill-grid">

    <div class="skill-card">
      <div class="skill-icon html-icon">&lt;/&gt;</div>
      <h3>HTML</h3>
      <p>Dipakai untuk membangun struktur dan kerangka dasar setiap halaman website, seperti judul, paragraf, gambar, dan navigasi.</p>
    </div>

    <div class="skill-card">
      <div class="skill-icon css-icon">{ }</div>
      <h3>CSS</h3>
      <p>Dipakai untuk mempercantik tampilan website — mengatur warna, layout, jarak antar elemen, sampai membuat tampilan responsif di berbagai layar.</p>
    </div>

    <div class="skill-card">
      <div class="skill-icon js-icon">JS</div>
      <h3>JavaScript</h3>
      <p>Dipakai supaya website jadi interaktif, contohnya efek ketik pada halaman ini, tombol menu, dan animasi saat scroll — semua aku buat pakai Vanilla JS.</p>
    </div>

    <div class="skill-card">
      <div class="skill-icon php-icon">PHP</div>
      <h3>PHP</h3>
      <p>Dipakai untuk mengelola bagian backend website, seperti mengatur data yang tampil secara dinamis, contohnya seluruh teks di halaman portofolio ini.</p>
    </div>

  </div>
</section>

<!-- ===== KONTAK ===== -->
<section class="kontak" id="kontak">
  <div class="section-head">
    <p class="eyebrow">// hubungi-aku</p>
    <h2>Yuk, Terhubung Sama Aku</h2>
  </div>

  <div class="kontak-inner">
    <p class="kontak-desc">Kalau mau ngobrol, tanya-tanya soal project, atau sekadar say hi, jangan ragu buat hubungi aku lewat kontak di bawah ini ya!</p>

    <div class="kontak-btns">
      <a href="https://wa.me/<?php echo $no_wa; ?>" target="_blank" class="kontak-card wa-card">
        <span class="kontak-icon">💬</span>
        <span class="kontak-text">
          <span class="kontak-label">WhatsApp</span>
          <span class="kontak-value"><?php echo $no_wa_display; ?></span>
        </span>
      </a>

      <a href="https://instagram.com/<?php echo $instagram; ?>" target="_blank" class="kontak-card ig-card">
        <span class="kontak-icon">📸</span>
        <span class="kontak-text">
          <span class="kontak-label">Instagram</span>
          <span class="kontak-value">@<?php echo $instagram; ?></span>
        </span>
      </a>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
  <p>© <?php echo date("Y"); ?> — Dibuat dengan 💙 oleh <?php echo $nama_lengkap; ?></p>
</footer>

<button id="toTop" class="to-top" aria-label="Ke atas">↑</button>

<script src="js/script.js"></script>
</body>
</html>

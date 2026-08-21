PORTOFOLIO MEILANI — CARA PAKAI
================================

STRUKTUR FOLDER
----------------
portofolio-meilani/
├── index.php          -> halaman utama, semua teks & data ada di sini
├── css/style.css       -> semua tampilan & warna
├── js/script.js         -> efek ketik, menu mobile, animasi scroll
├── images/
│   ├── project-glad2glow.png   -> screenshot project toko skincare
│   ├── project-laravel.png     -> screenshot project Laravel
│   └── project-netflik.png     -> screenshot project clone Netflik
└── README.txt (file ini)

CARA JALANIN DI LOCAL (LARAGON / XAMPP)
----------------------------------------
1. Copy folder "portofolio-meilani" ke folder www (Laragon) atau
   htdocs (XAMPP).
2. Jalankan Laragon/XAMPP, lalu buka browser ke:
   http://localhost/portofolio-meilani/index.php

CARA GANTI TEKS (NAMA, DESKRIPSI, DLL)
----------------------------------------
Buka index.php, di paling atas ada variabel PHP seperti ini:

  $nama_lengkap   = "Meilani Dwi Lestari";
  $nama_panggilan = "Meilani";
  $asal_sekolah   = "SMK Negeri 1 Giritontro";
  $deskripsi      = "...";

Tinggal ganti isi teks di dalam tanda kutip " " sesuai yang kamu mau,
otomatis semua bagian di halaman ikut berubah.

CARA NAMBAHIN FOTO PROFIL
----------------------------
Slotnya udah disiapin di hero section (muncul bulat di atas kartu
terminal). Sekarang belum ada foto asli, jadi yang tampil masih
huruf "M" doang sebagai placeholder.

Cara pasang foto asli, gampang banget:
1. Siapkan foto kamu, crop kotak (persegi) biar hasilnya rapi.
2. Rename file foto itu jadi:  foto-profil.jpg
3. Taruh/copy file tersebut ke folder images/
   (jadi path-nya: portofolio-meilani/images/foto-profil.jpg)
4. Refresh browser — otomatis foto langsung muncul, gak perlu edit
   kode apapun.

Kalau format fotomu bukan .jpg (misal .png atau .jpeg), buka
index.php, cari baris:
   <img src="images/foto-profil.jpg" ...
lalu ganti "foto-profil.jpg" jadi nama file fotomu, misal
"foto-profil.png".

CARA GANTI WARNA
------------------
Buka css/style.css, cari bagian paling atas ":root { ... }".
Semua warna diatur dari situ, contoh:

  --biru-utama: #2f7fd6;
  --biru-muda: #6ab6ff;
  --biru-pucat: #eaf4ff;

Tinggal ganti kode warnanya (hex) sesuai selera.

CARA GANTI NOMOR WA / INSTAGRAM
----------------------------------
Masih di index.php, cari variabel:

  $no_wa = "6281328197941";
  $instagram = "ltari_riii";

Ganti sesuai kontak yang mau dipakai.

Selamat mengedit! 💙

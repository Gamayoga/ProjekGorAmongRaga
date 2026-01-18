<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GOR AMONG RAGA - Sistem Reservasi Lapangan</title>

<style>
html, body {
  margin: 0;
  padding: 0;
  overflow-x: hidden;
  scroll-behavior: smooth;
  font-family: 'Poppins', sans-serif;
  background-color: #0d0d0d;
  color: #eaeaea;
}

/* === NAVBAR === */
header {
  position: fixed;
  top: 0; left: 0; right: 0;
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 60px;
  z-index: 1000;
  box-shadow: 0 2px 5px rgba(0,0,0,0.3);
}

.logo {
  font-size: 22px;
  font-weight: bold;
  color: #1e90ff;
}

nav a {
  margin: 0 15px;
  text-decoration: none;
  color: #eaeaea;
  font-weight: 500;
  transition: color 0.3s ease;
}
nav a:hover { color: #1e90ff; }

/* === HERO === */
.hero {
  position: relative;
  width: 100%;
  height: 100vh;
  background: 
    linear-gradient(to bottom, rgba(0,0,0,0.2) 40%, rgba(0,0,0,0.8) 100%), 
    url('gambar/lapangan10.jpg') no-repeat center center/cover;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  text-align: center;
  color: #fff;
}
.hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.4);
  z-index: 1;
}
.hero h1, .hero p {
  position: relative;
  z-index: 2;
}
.hero h1 {
  font-size: 64px;
  font-weight: 700;
  text-transform: uppercase;
  text-shadow: 0 6px 18px rgba(0,0,0,0.9);
}
.hero p {
  font-size: 22px;
  margin-top: 15px;
  text-shadow: 0 3px 8px rgba(0,0,0,0.8);
}

/* === TENTANG KAMI === */
.tentang {
  position: relative;
  background: url('gambar/latar.jpg') center/cover fixed;
  color: #f1f1f1;
  text-align: center;
  padding: 120px 5%;
}
.tentang::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.6);
  z-index: 0;
}
.tentang h2, .tentang p { position: relative; z-index: 1; }
.tentang h2 {
  color: #1e90ff;
  font-size: 38px;
  margin-bottom: 40px;
}
.tentang p {
  font-size: 18px;
  line-height: 1.7;
  max-width: 900px;
  margin: 0 auto; /* ini yang memastikan teks center di layar */
}

/* === GALERI === */
.galeri {
  background: linear-gradient(180deg, #0d0d0d, #1a1a1a);
  padding: 100px 5%;
  text-align: center;
}
.galeri h2 {
  color: #1e90ff;
  font-size: 34px;
  margin-bottom: 40px;
}
.galeri-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 25px;
  max-width: 1200px;
  margin: 0 auto;
}
.galeri-grid img {
  width: 100%;
  height: 240px;
  object-fit: cover;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.5);
  transition: transform 0.3s ease;
}
.galeri-grid img:hover { transform: scale(1.05); }

/* === BOOKING === */
.booking {
  background: linear-gradient(180deg, #111, #000);
  padding: 100px 5%;
  text-align: center;
}
.booking h2 {
  color: #1e90ff;
  font-size: 34px;
  margin-bottom: 50px;
}
.container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 40px 60px;
  justify-content: center;
  align-items: stretch;
  max-width: 1200px;
  margin: 0 auto; /* agar grid center */
}
.card {
  background: #222;
  border-radius: 14px;
  padding: 25px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
  transition: transform 0.2s ease, box-shadow 0.3s ease;
}
.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 6px 14px rgba(0,0,0,0.5);
}
.card h3 { color: #1e90ff; }
.card p { color: #ccc; }
.btn {
  display: inline-block;
  background-color: #1e90ff;
  color: white;
  padding: 8px 16px;
  border-radius: 6px;
  text-decoration: none;
  transition: background 0.3s ease;
}
.btn:hover { background-color: #0077cc; }

/* === KONTAK === */
.kontak {
  text-align: center;
  background: linear-gradient(180deg, #0d0d0d, #001f3f, #000);
  color: white;
  padding: 100px 5%;
  position: relative;
  overflow: hidden;
}
.kontak h2 {
  font-size: 36px;
  margin-bottom: 40px;
  color: #1e90ff;
  text-shadow: 0 0 8px rgba(30,144,255,0.6);
}
.kontak::before {
  content: "";
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: conic-gradient(from 180deg, #1e90ff, #00bfff, #0077ff, #1e90ff);
  animation: spin 8s linear infinite;
  opacity: 0.1;
  z-index: 0;
}
@keyframes spin { 100% { transform: rotate(360deg); } }
.kontak-wrapper {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 30px;
  position: relative;
  z-index: 1;
}
.kontak-card {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 15px;
  padding: 25px 20px;
  width: 280px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.4);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.kontak-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 6px 20px rgba(30,144,255,0.5);
}
.kontak-card .icon {
  font-size: 40px;
  margin-bottom: 10px;
  text-shadow: 0 0 10px #1e90ff;
}
.kontak-card h3 {
  color: #1e90ff;
  font-size: 20px;
  margin-bottom: 10px;
}
.kontak-card p {
  color: #ccc;
  font-size: 16px;
  line-height: 1.5;
}
.footer-text {
  margin-top: 50px;
  font-size: 15px;
  color: #bbb;
}
/* Tombol Admin di Navbar */
nav .admin-btn {
  margin-left: 25px;
  padding: 8px 16px;
  background: #1e90ff;
  color: white !important;
  border-radius: 6px;
  font-weight: 600;
  transition: 0.3s;
}

nav .admin-btn:hover {
  background: #0077cc;
}

</style>
</head>

<body>

<header>
  <div class="logo">GOR AMONG RAGA</div>
  <nav>
    <a href="#home">Home</a>
    <a href="#tentang">Tentang Kami</a>
    <a href="#galeri">Galeri</a>
    <a href="#booking">Booking & Jadwal</a>
    <a href="#kontak">Kontak</a>
    <a href="admin/login_admin.php" class="admin-btn">Admin</a>
  </nav>
</header>

<div id="home" class="hero">
  <h1>Selamat Datang di GOR AMONG RAGA</h1>
  <p>Tempat terbaik untuk olahraga dan reservasi lapangan modern</p>
</div>

<section id="tentang" class="tentang">
  <h2>Tentang Kami</h2>
  <p>GOR Among Raga merupakan pusat kegiatan olahraga yang berdiri dengan tujuan untuk mendukung gaya hidup sehat dan aktif bagi masyarakat Bengkalis dan sekitarnya. Kami menyediakan berbagai fasilitas olahraga seperti lapangan futsal, badminton, tenis, basket, dan voli dengan standar yang nyaman, aman, dan terawat. Dengan hadirnya sistem reservasi lapangan berbasis web ini, kami berkomitmen memberikan kemudahan bagi masyarakat dalam melakukan pemesanan lapangan kapan pun dan di mana pun tanpa perlu datang langsung ke lokasi.</p>
</section>

<section id="galeri" class="galeri">
  <h2>Galeri Lapangan</h2>
  <div class="galeri-grid">
    <img src="gambar/badminton.jpg" alt="Lapangan Badminton">
    <img src="gambar/futsal.jpg" alt="Lapangan Futsal">
    <img src="gambar/basket.jpg" alt="Lapangan Basket">
    <img src="gambar/voli.jpg" alt="Lapangan Voli">
  </div>
</section>

<section id="booking" class="booking">
  <h2>Booking & Jadwal</h2>
  <?php
    $result = mysqli_query($conn, "SELECT * FROM lapangan");
    echo "<div class='container'>";
    while ($row = mysqli_fetch_assoc($result)) {
      echo "
        <div class='card'>
          <h3>{$row['nama_lapangan']}</h3>
          <p>Rp " . number_format($row['harga_per_jam'],0,',','.') . " / jam</p>
          <p>{$row['deskripsi']}</p>
          <a href='jadwal.php?id={$row['id_lapangan']}' class='btn'>Lihat Jadwal</a>
        </div>
      ";
    }
    echo "</div>";
  ?>
</section>

<section id="kontak" class="kontak">
  <h2>Hubungi Kami</h2>
  <div class="kontak-wrapper">
    <div class="kontak-card">
      <div class="icon">📍</div>
      <h3>Alamat</h3>
      <p>Jalan Gajah Mada No.12<br>Bengkalis, Riau</p>
    </div>
    <div class="kontak-card">
      <div class="icon">📞</div>
      <h3>Telepon</h3>
      <p>0812-3456-7890</p>
      <a href="https://wa.me/6281234567890" target="_blank" class="btn">Chat via WhatsApp</a>
    </div>
    <div class="kontak-card">
      <div class="icon">🕒</div>
      <h3>Jam Operasional</h3>
      <p>Setiap Hari<br>08.00 - 21.00 WIB</p>
    </div>
  </div>
  <p class="footer-text">✨ GOR Among Raga – Tempat olahraga terbaik untuk kebugaran & kebersamaan ✨</p>
</section>

</body>
</html>

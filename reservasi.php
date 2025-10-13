<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
  echo "<script>
    alert('Anda belum login! Silakan login terlebih dahulu.');
    window.location.href = 'login.php';
  </script>";
  exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservasi Acara | EventEase</title>
 <link rel="stylesheet" href="style.css">
 <link rel="stylesheet" href="reservasi.css">
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
 <link rel="icon" href="foto/Eventease-logo.png" type="image/x-icon">
</head>
<body>
  <!-- Header & Navbar (copy dari index.html) -->
  <header>
    <nav class="navbar">
      <div class="header_kiri">
        <h1>EventEase</h1>
        <?php if (isset($_SESSION['username'])): ?>
        <span class="halo-user">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
        <?php endif; ?>
        <nav>
          <a href="dashboard.php">Beranda</a>
          <a href="reservasi.php">Reservasi Acara</a>
          <a href="#">Layanan</a>
        </nav>
      </div>
      <div class="header_kanan">
        <a href="logout.php"><button class="login-btn">Logout</button></a>
        <button type="button" class="profile-btn" 
        onclick="window.location.href='profil.php'">Profil</button>
      </div>
    </nav>
  </header>
    <div id="profilePopup" class="profile-popup" style="display:none;">
    <div class="profile-content">
      <span class="close-profile" onclick="toggleProfile()">&times;</span>
      <h3>Profil Pengguna</h3>
      <p><b>Nama:</b> <span id="profileName">Guest</span></p>
      <h4>Acara yang sudah didaftar:</h4>
      <ul id="profileEvents">
        <li>Belum ada acara yang didaftar.</li>
      </ul>
    </div>
  </div>
  <div class="reservasi-container">
    <div class="reservasi-header">
      <h2>EaseEvent</h2>
      <p>Pilih acara favoritmu dan lakukan reservasi dengan mudah!</p>
    </div>
    <div id="detailPopup" class="detail-popup" style="display:none;">
  <div class="detail-content">
    <span class="close-detail" onclick="closeDetail()">&times;</span>
    <img id="detailFoto" src="" alt="Foto Acara" class="detail-foto">
    <h3 id="detailTitle"></h3>
    <p id="detailDesc"></p>
    <div class="detail-info">
      <p><b>Tanggal:</b> <span id="detailDate"></span></p>
      <p><b>Tempat:</b> <span id="detailTempat"></span></p>
      <p><b>Jam:</b> <span id="detailJam"></span></p>
      <p><b>Batas Pendaftaran:</b> <span id="detailBatas"></span></p>
    </div>
  </div>
</div>
    <div class="filter-group">
      <button class="filter-btn active" onclick="filterAcara('all')">Semua</button>
      <button class="filter-btn" onclick="filterAcara('seminar')">Seminar</button>
      <button class="filter-btn" onclick="filterAcara('workshop')">Workshop</button>
    </div>
    <div class="acara-list" id="acaraList">
    </div>
  </div>
  <script src="script.js"></script>
  
</body>
</html>
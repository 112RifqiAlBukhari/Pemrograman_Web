<?php

session_start();

?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventEase.Id</title>
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
  <link rel="icon" href="foto/Eventease-logo.png" type="image/x-icon">
</head>
<body>

  <!-- Header -->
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
      <a href="login.php">
       <button type="button"  class="login-btn">Login</button>
        </a>
      <button type="button" class="profile-btn" 
      onclick="window.location.href='profil.php'">Profil</button>

      </div>
      <div id="loginNotif" class="login-notif" style="display:none;">
    <span class="close-notif" onclick="closeLoginNotif()">&times;</span>
    <p>Anda belum login. Silakan login untuk mengakses profil!</p>
  </div>
    </nav>
  </header>

  <!-- Main Content -->
  <main>

    <!-- Tentang Section -->
    <section class="Tentang">
      <div class="tentang-kita">
        <h2>Tentang EventEase</h2>
        <p>EventEase adalah platform inovatif untuk pemesanan tiket acara dan workshop yang dirancang agar lebih praktis, cepat, dan terpercaya.
        <p>Melalui EventEase, pengguna dapat dengan mudah menemukan berbagai event menarik, mulai dari seminar edukatif, pelatihan pengembangan diri, hingga workshop kreatif yang dapat menambah wawasan dan keterampilan.</p>
        <p>Kami memahami bahwa pengalaman dalam mengikuti sebuah acara tidak hanya bergantung pada kualitas penyelenggara, tetapi juga pada kemudahan akses informasi serta proses registrasi yang sederhana.</p>
        <p>Dan Kami percaya bahwa setiap event adalah kesempatan untuk belajar, berkembang, dan terhubung dengan komunitas baru. Karena itu, EventEase hadir bukan sekadar menjadi tempat pemesanan tiket, tetapi juga menjadi jembatan yang menghubungkan ide, inspirasi, dan kolaborasi antara peserta dan penyelenggara.
        </p>
      </div>

      <div class="tentang-img">
        <img src="foto/bljr.jpg" alt="Tentang EventEase">
      </div>
    </section>

    <!-- Pengguna Section -->
     <section class="intro">
      <h3>Tempat Mencari Seminar & Workshop Terpercaya</h3> 
      <p>Website kami sudah dipercaya oleh ribuan pengguna.</p>
      <p>Jangan lewatkan event menarik untuk menambah wawasan dan koneksi!</p> 
      <div class="pengguna">
        <img src="foto/orang1.png">
        <p>10.000++</p>
      </div>
      <div class="pengguna-event">
        <h1>EaseEvent</h1>
      <p>100++</p>
      </div>
    </section>
    

    <!-- Sponsor Section -->
    <section class="sponsors">
      <h3>Di Percaya Oleh</h3>
      <img src="foto/aqua.png" alt="Sponsor 1">
      <img src="foto/micro1.png" alt="Sponsor 2">
      <img src="foto/ruangguru1.png" alt="Sponsor 3">
    </section>

    <!-- Ajakan Daftar -->
    <section class="ajakan-daftar">
      <h3>Ayo Bergabung dengan Kami!!!</h3>
      <br>
      <p>Bergabunglah bersama ribuan pengguna EventEase dan rasakan kemudahan dalam menemukan serta memesan</p>
      <p>tiket acara favoritmu! Mulai dari seminar inspiratif hingga workshop pengembangan diri, semua bisa kamu</p> 
      <p>dapatkan hanya dengan beberapa klik. Daftar sekarang dan jadilah bagian dari komunitas EventEase yang selalu </p>
      <p>terdepan dalam menghidupkan pengalaman acara yang lebih mudah, cepat, dan menyenangkan!
      </p>
       <button class="daftar-btn" onclick="showDaftarForm()">Daftar Sekarang</button>

      <div id="daftarFormPopup" class="daftar-form-popup" style="display:none;">
      <div class="daftar-form-content">
      <span class="close-daftar" onclick="closeDaftarForm()">&times;</span>
      <h3>Form Pendaftaran EventEase</h3>

      <form action="daftar.php" method="POST">
      <label for="nama">Nama Lengkap:</label>
      <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>

      <label for="username">Username:</label>
      <input type="text" id="username" name="username" placeholder="Masukkan username" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" placeholder="Masukkan email aktif" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" placeholder="Masukkan password" required>

      <button type="submit" class="daftar-btn">Daftar Sekarang</button>
    </form>

    <div id="daftarSuccess" style="display:none; color:#2563eb; margin-top:16px;">
      Pendaftaran berhasil! Silakan login untuk mulai menggunakan EventEase.
    </div>
  </div>
</div>

</div>
    </section>

  </main>

  <!-- Footer -->
  <footer>
    <p>© 2025 EventEase | By Rifqi Al Bukhari</p>
    <p>Email: support@eventease.com | Telepon: (021) 123-456</p>
    <p>Ikuti kami: <a href="#">Instagram</a> | <a href="#">Tiktok</a></p>
  </footer>

   <script src="script.js"></script>
</body>
</html>

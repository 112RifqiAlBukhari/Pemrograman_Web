<?php
include 'koneksi.php'; // Hubungkan ke database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $_POST['nama'];
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  // Enkripsi password
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  // Query untuk menyimpan data ke tabel users
  $sql = "INSERT INTO users (nama, email, username, password) 
          VALUES ('$nama', '$email', '$username', '$hashed_password')";

  if (mysqli_query($conn, $sql)) {
    echo "<script>
      alert('Pendaftaran berhasil! Silakan login sekarang.');
      window.location.href='login.php';
    </script>";
  } else {
    echo "<script>
      alert('Gagal mendaftar: " . mysqli_error($conn) . "');
    </script>";
  }
}
?>

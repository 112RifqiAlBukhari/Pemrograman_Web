<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Simpan data ke file (sederhana, belum pakai database)
  $data = $username . "," . password_hash($password, PASSWORD_DEFAULT) . "\n";
  file_put_contents("users.txt", $data, FILE_APPEND);

  echo "<script>
    alert('Pendaftaran berhasil! Silakan login sekarang.');
    window.location.href='login.php';
  </script>";
}
?>
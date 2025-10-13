<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Admin default (opsional)
$admin_user = "admin";
$admin_pass = "12345";

// Cek apakah user admin
if ($username === $admin_user && $password === $admin_pass) {
    $_SESSION['username'] = $username;
    $_SESSION['loggedin'] = true;
    header("Location: reservasi.php");
    exit;
}


// ...existing code...

// Kalau bukan admin, cek dari file daftar user
$users = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$found = false;

foreach ($users as $user) {
    list($savedUser, $savedHash) = explode(",", $user);
    if ($username === $savedUser && password_verify($password, $savedHash)) {
        $found = true;
        break;
    }
}

// Jika ditemukan di file users.txt
if ($found) {
    $_SESSION['username'] = $username;
    $_SESSION['loggedin'] = true;
    header("Location: reservasi.php");
    exit;
}

// --- Tambahkan pengecekan ke database di bawah ini ---
include 'koneksi.php';
$sql = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    if (password_verify($password, $row['password'])) {
        $_SESSION['username'] = $username;
        $_SESSION['loggedin'] = true;
        header("Location: reservasi.php");
        exit;
    }
}

// Jika tidak ditemukan di file maupun database
header("Location: login.php?error=1");
exit;
?>

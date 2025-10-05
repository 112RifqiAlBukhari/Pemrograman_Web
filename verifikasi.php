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

if ($found) {
    $_SESSION['username'] = $username;
    $_SESSION['loggedin'] = true;
    header("Location: reservasi.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
?>

<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "<script>
        alert('Silakan login terlebih dahulu untuk mendaftar workshop.');
        window.location.href = 'login.php';
    </script>";
    exit();
}

// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_tiket";
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data user
$username = mysqli_real_escape_string($conn, $_SESSION['username']);
$userQuery = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");

if (mysqli_num_rows($userQuery) === 0) {
    echo "<script>
        alert('Akun tidak ditemukan di database!');
        window.location.href = 'logout.php';
    </script>";
    exit();
}

$userData = mysqli_fetch_assoc($userQuery);
$user_id = $userData['id'];

// Ambil nama workshop dari permintaan POST
if (isset($_POST['nama_workshop']) && $_POST['nama_workshop'] !== '') {
    $nama_workshop = mysqli_real_escape_string($conn, $_POST['nama_workshop']);

    // Cek apakah user sudah daftar workshop yang sama
    $cek = mysqli_query($conn, "SELECT * FROM riwayat_workshop WHERE user_id=$user_id AND nama_workshop='$nama_workshop'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Kamu sudah terdaftar di workshop ini!');
            window.history.back();
        </script>";
        exit();
    }

    // Masukkan data baru
    $insert = "INSERT INTO riwayat_workshop (user_id, nama_workshop, tanggal_daftar) VALUES ($user_id, '$nama_workshop', NOW())";
    if (mysqli_query($conn, $insert)) {
        echo "<script>
            alert('Pendaftaran workshop berhasil!');
            window.history.back();
        </script>";
    } else {
        echo "<script>
            alert('Terjadi kesalahan: " . mysqli_error($conn) . "');
            window.history.back();
        </script>";
    }
} else {
    echo "<script>
        alert('Nama workshop tidak valid.');
        window.history.back();
    </script>";
}
?>

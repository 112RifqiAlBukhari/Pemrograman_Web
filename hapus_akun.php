<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_tiket";
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_SESSION['username'])) {
    $username = mysqli_real_escape_string($conn, $_SESSION['username']);

    // Ambil ID user berdasarkan username
    $userQuery = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");

    if ($userQuery && mysqli_num_rows($userQuery) > 0) {
        $userData = mysqli_fetch_assoc($userQuery);
        $user_id = $userData['id'];

        // Hapus semua riwayat workshop milik user ini
        $deleteWorkshop = mysqli_query($conn, "DELETE FROM riwayat_workshop WHERE user_id = $user_id");

        // Hapus akun user beserta username & password-nya dari tabel users
        $deleteUser = mysqli_query($conn, "DELETE FROM users WHERE id = $user_id");

        // Hapus sesi (pastikan semua sesi dihapus)
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();

        if ($deleteUser) {
            echo "<script>
                alert('Akun kamu dan seluruh data berhasil dihapus permanen.');
                window.location.href = 'login.php';
            </script>";
        } else {
            echo "<script>
                alert('Terjadi kesalahan saat menghapus akun.');
                window.location.href = 'profil.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Akun tidak ditemukan di database.');
            window.location.href = 'login.php';
        </script>";
    }
} else {
    header('Location: login.php');
    exit();
}
?>

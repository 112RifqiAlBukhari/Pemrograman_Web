<?php
session_start();



if (!isset($_SESSION['username'])) {

    header("Location: login.php?pesan=belum_login"); 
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

$username = $_SESSION['username'];

// Proses update profil jika ada data yang dikirim (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $user_id_to_update = $_POST['user_id']; // Ambil ID dari hidden input

    // Query awal untuk update nama dan deskripsi
    $update_sql = "UPDATE users SET nama='$nama', deskripsi='$deskripsi' WHERE id='$user_id_to_update'";
    
    // Logika untuk upload foto profil
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
        $upload_dir = 'foto/';
        $foto_lama = $_POST['foto_lama'];
        
        // Buat nama file baru yang unik untuk menghindari duplikat
        $file_extension = pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION);
        $nama_file_baru = 'user_' . $user_id_to_update . '_' . time() . '.' . $file_extension;
        $target_file = $upload_dir . $nama_file_baru;

        // Pindahkan file yang di-upload ke folder 'foto/'
        if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $target_file)) {
            // Jika berhasil, tambahkan update foto ke query SQL
            $update_sql = "UPDATE users SET nama='$nama', deskripsi='$deskripsi', foto_profil='$nama_file_baru' WHERE id='$user_id_to_update'";
            
            // Hapus foto lama jika bukan foto default
            if ($foto_lama != 'profile-default.png' && file_exists($upload_dir . $foto_lama)) {
                unlink($upload_dir . $foto_lama);
            }
        }
    }
    
    // Eksekusi query update ke database
    mysqli_query($conn, $update_sql);
    
    // Redirect kembali ke halaman profil untuk melihat perubahan
    header("Location: profil.php");
    exit();
}


// Ambil data user terbaru dari database
$sql = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
$user_id = $data['id'];

// Ambil riwayat workshop user
$sql_workshop = "SELECT * FROM riwayat_workshop WHERE user_id = $user_id ORDER BY tanggal_daftar DESC";
$result_workshop = mysqli_query($conn, $sql_workshop);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pengguna | EventEase</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        body {
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .profile-container {
            max-width: 700px;
            width: 100%;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.2);
            padding: 32px;
        }
        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .profile-details {
            text-align: left;
            flex-grow: 1;
        }
        .profile-picture-wrapper {
            text-align: center;
            margin-left: 30px;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 10px;
        }
        .upload-button {
            background-color: #007bff;
            color: white;
            padding: 6px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            display: inline-block;
        }
        .upload-button:hover {
            background-color: #0056b3;
        }
        input[type="file"] {
            display: none;
        }
        .profile-form .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        .profile-form label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        .profile-form input[type="text"],
        .profile-form textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
            box-sizing: border-box;
        }
        .profile-form input[type="text"]:disabled {
            background-color: #f0f0f0;
            cursor: not-allowed;
        }
        .profile-form textarea {
            resize: vertical;
            min-height: 80px;
        }
        button {
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            margin-top: 10px;
        }
        button[type="submit"] {
            background-color: #28a745;
            color: white;
        }
        button[type="submit"]:hover {
            background-color: #218838;
        }
        .workshop-list {
            margin-top: 25px;
            text-align: left;
        }
        .workshop-list h3 {
            color: #007bff;
        }
        .workshop-list ul { list-style-type: none; padding: 0; }
        .workshop-list li { background: #f7f9fc; padding: 10px; margin-bottom: 8px; border-radius: 6px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); }

        .logout-btn-wrapper {
            margin-top: 20px;
            text-align: center;
        }
        .logout-btn-wrapper button {
            background-color: #dc3545;
            color: white;
            width: 100%;
        }
        .logout-btn-wrapper button:hover {
            background-color: #c82333;
        }

        /* PASTE CSS UNTUK POPUP LOGOUT ANDA DI SINI JIKA BELUM ADA DI file style.css */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: none; /* Diubah oleh JS */
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .popup-box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .logout-actions button {
            margin: 0 10px;
        }
        /* CSS UNTUK TOMBOL BERANDA & LOGOUT */
.action-buttons {
    margin-top: 20px;
}

.btn-beranda {
    display: block;
    text-align: center;
    background-color: #007bff;
    color: white;
    padding: 10px 25px;
    border-radius: 8px;
    transition: background-color 0.2s;
}
.btn-beranda:hover {
    background-color: #0056b3;
}


    </style>
</head>
<body>
    <div class="profile-container">
        <form class="profile-form" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="user_id" value="<?= $data['id']; ?>">
            <input type="hidden" name="foto_lama" value="<?= $data['foto_profil']; ?>">

            <div class="profile-header">
                <div class="profile-details">
                    <h2>Profil Pengguna</h2>
                    <div class="form-group">
                        <label for="nama">Nama:</label>
                        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="text" value="<?= htmlspecialchars($data['email']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>Username:</label>
                        <input type="text" value="<?= htmlspecialchars($data['username']); ?>" disabled>
                    </div>
                     <p><strong>Tanggal Daftar:</strong> <?= date('d F Y, H:i', strtotime($data['tanggal_daftar'])); ?></p>
                </div>

                <div class="profile-picture-wrapper">
                    <img src="foto/<?= htmlspecialchars($data['foto_profil']); ?>" alt="Avatar" class="profile-avatar" id="avatar-preview">
                    <label for="foto_profil" class="upload-button">Ganti Foto</label>
                    <input type="file" id="foto_profil" name="foto_profil" accept="image/*">
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Diri:</label>
                <textarea name="deskripsi" id="deskripsi"><?= htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>
            </div>

            <button type="submit">Simpan Perubahan</button>
        </form>

        <div class="workshop-list">
            <h3>Riwayat Workshop</h3>
            <ul>
                <?php if (mysqli_num_rows($result_workshop) > 0): ?>
                    <?php while ($w = mysqli_fetch_assoc($result_workshop)): ?>
                        <li>
                            <strong><?= htmlspecialchars($w['nama_workshop']); ?></strong><br>
                            <small><?= date('d M Y', strtotime($w['tanggal_daftar'])); ?></small>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li>Belum pernah mendaftar workshop.</li>
                <?php endif; ?>
            </ul>
        </div>

  <button class="logout-btn" onclick="showLogoutPopup()">Logout</button>
  <div class="action-buttons">
    <a href="dashboard.php" class="btn-beranda">Kembali ke Beranda</a>              
  </div>

<!-- POPUP LOGOUT -->

<div id="logoutPopup" class="popup-overlay">
<div class="popup-box">
  <h3>Yakin mau logout?</h3>
  <div class="logout-actions">
      <button class="logout-btn" onclick="logoutSaja()">Logout Saja</button>
      <button class="delete-btn" onclick="hapusAkun()">Logout & Hapus Akun</button>
      <button class="cancel-btn" onclick="closeLogoutPopup()">Batal</button>
            </div>
        </div>
    </div>
    
    <script src="script.js"></script>
    <script>
        // Script untuk menampilkan preview gambar saat dipilih
        const fotoInput = document.getElementById('foto_profil');
        const avatarPreview = document.getElementById('avatar-preview');

        fotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

    </script>
</body>
</html>
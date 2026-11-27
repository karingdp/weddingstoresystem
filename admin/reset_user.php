<?php
session_start();
include '../koneksi.php';

// CEK ADMIN
if (!isset($_SESSION['user']) OR $_SESSION['user']['role'] !== 'admin') {
    exit();
}

$id_user = $_GET['id'];

// Ambil data user
$ambil = $koneksi->query("SELECT * FROM users WHERE id_user='$id_user'");
$user = $ambil->fetch_assoc();

if(isset($_POST['reset'])) {
    $pass_baru = $_POST['password_baru'];
    
    // Enkripsi Password Baru
    $pass_hash = password_hash($pass_baru, PASSWORD_DEFAULT);
    
    // Update ke Database
    $koneksi->query("UPDATE users SET password='$pass_hash' WHERE id_user='$id_user'");
    
    echo "<script>alert('Password berhasil direset! Password baru: $pass_baru'); location='users.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password User</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body style="background: #f4f4f4; padding: 50px;">

    <div style="max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h3 style="text-align: center; color: #333;">Reset Password User</h3>
        <p style="text-align: center;">Reset password untuk: <strong><?= $user['nama']; ?></strong></p>
        
        <form method="POST">
            <div style="margin-bottom: 15px;">
                <label>Password Baru</label>
                <input type="text" name="password_baru" class="form-control" required placeholder="Masukkan password baru..." style="width: 100%; padding: 10px; border: 1px solid #ccc;">
            </div>
            
            <button type="submit" name="reset" class="btn-cta" style="width: 100%; border: none; cursor: pointer;">Simpan Password Baru</button>
            <a href="users.php" style="display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #888;">Batal</a>
        </form>
    </div>

</body>
</html>
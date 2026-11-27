<?php
session_start();
include '../koneksi.php';

// CEK ADMIN
if (!isset($_SESSION['user']) OR $_SESSION['user']['role'] !== 'admin') {
    exit();
}

$id_user = $_GET['id'];

// Ambil data user agar Admin tau siapa yang sedang direset
$ambil = $koneksi->query("SELECT * FROM users WHERE id_user='$id_user'");
$user = $ambil->fetch_assoc();

if(isset($_POST['reset'])) {
    $pass_baru = $_POST['password_baru'];
    
    // ENKRIPSI PASSWORD BARU (PENTING!)
    $pass_hash = password_hash($pass_baru, PASSWORD_DEFAULT);
    
    // Update ke Database
    $koneksi->query("UPDATE users SET password='$pass_hash' WHERE id_user='$id_user'");
    
    // PERBAIKAN DI SINI: Ganti 'user.php' menjadi 'users.php' (sesuai nama file aslimu)
    echo "<script>alert('Berhasil! Password untuk $user[nama] telah diubah.'); location='users.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; font-family: sans-serif; }
        .box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 400px; }
        .form-control { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-save { background: #f39c12; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-save:hover { background: #e67e22; }
    </style>
</head>
<body>

    <div class="box">
        <h3 style="text-align: center; color: #333; margin-top: 0;">Reset Password User</h3>
        
        <div style="background: #eaf2f8; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; text-align: center;">
            User: <strong><?= $user['nama']; ?></strong><br>
            Email: <?= $user['email']; ?>
        </div>
        
        <form method="POST">
            <label>Masukkan Password Baru</label>
            <input type="text" name="password_baru" class="form-control" required placeholder="Contoh: user123" autocomplete="off">
            <small style="color: green; display: block; margin-bottom: 15px;">*Password akan otomatis dienkripsi sistem.</small>
            
            <button type="submit" name="reset" class="btn-save">Simpan Password Baru</button>
            
            <a href="users.php" style="display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #888;">Batal</a>
        </form>
    </div>

</body>
</html>
<?php
session_start();
include 'koneksi.php'; // Sesuaikan path koneksi jika file ini di dalam folder admin (include '../koneksi.php')

// CEK LOGIN
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Silakan login dulu!'); location='login.php';</script>";
    exit();
}

$id_user = $_SESSION['user']['id_user'];

if (isset($_POST['ganti'])) {
    $pass_lama = $_POST['pass_lama'];
    $pass_baru = $_POST['pass_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    // 1. Cek Password Lama Benar tidak?
    $ambil = $koneksi->query("SELECT * FROM users WHERE id_user='$id_user' AND password='$pass_lama'");
    $akun_cocok = $ambil->num_rows;

    if ($akun_cocok == 1) {
        // 2. Cek Password Baru vs Konfirmasi
        if ($pass_baru == $konfirmasi) {
            // Sukses Ganti
            $koneksi->query("UPDATE users SET password='$pass_baru' WHERE id_user='$id_user'");
            echo "<script>alert('Password berhasil diganti! Silakan login ulang.'); location='logout.php';</script>";
        } else {
            echo "<script>alert('Gagal! Konfirmasi password baru tidak cocok.');</script>";
        }
    } else {
        echo "<script>alert('Gagal! Password lama salah.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Password</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: #f4f6f9;">

    <div class="container" style="margin-top: 50px; max-width: 500px;">
        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            <h2 style="text-align: center; margin-bottom: 30px; color: #333;">Ganti Password</h2>
            
            <form method="POST">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Password Lama</label>
                    <input type="password" name="pass_lama" class="form-control" required style="width: 100%; padding: 10px; border:1px solid #ddd;">
                </div>
                
                <hr style="border: 0; border-top: 1px dashed #ddd; margin: 20px 0;">

                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Password Baru</label>
                    <input type="password" name="pass_baru" class="form-control" required style="width: 100%; padding: 10px; border:1px solid #ddd;">
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label>Ulangi Password Baru</label>
                    <input type="password" name="konfirmasi" class="form-control" required style="width: 100%; padding: 10px; border:1px solid #ddd;">
                </div>

                <button name="ganti" class="btn-cta" style="width: 100%; padding: 12px; border:none; cursor: pointer;">
                    <i class="fas fa-save"></i> Simpan Password Baru
                </button>
                
                <?php if($_SESSION['user']['role'] == 'admin'): ?>
                    <a href="admin/index.php" style="display: block; text-align: center; margin-top: 15px; color: #777;">Kembali ke Dashboard</a>
                <?php else: ?>
                    <a href="riwayat.php" style="display: block; text-align: center; margin-top: 15px; color: #777;">Kembali ke Profil</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

</body>
</html>
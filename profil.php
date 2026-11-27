<?php
session_start();
include 'koneksi.php';

// 1. Cek jika belum login, tendang ke login
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Silahkan login dulu'); location='login.php';</script>";
    exit();
}

// Ambil ID User yang sedang login
$id_user = $_SESSION['user']['id_user'];

// LOGIKA UPDATE DATA
if (isset($_POST['ubah'])) {
    // 2. Ambil semua data inputan dari form
    $email_baru = $_POST['email'];
    $nama       = $_POST['nama'];
    $hp         = $_POST['hp'];
    $alamat     = $_POST['alamat'];
    $password_baru = $_POST['password'];

    // 3. VALIDASI DUPLIKAT EMAIL
    $cek_email = $koneksi->query("SELECT * FROM users WHERE email='$email_baru' AND id_user != '$id_user'");
    
    if ($cek_email->num_rows > 0) {
        echo "<script>alert('Gagal! Email $email_baru sudah digunakan akun lain.'); location='profil.php';</script>";
        exit();
    }

    // 4. PROSES UPDATE DATABASE
    if (!empty($password_baru)) {
        $pass_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $koneksi->query("UPDATE users SET email='$email_baru', nama='$nama', no_hp='$hp', alamat='$alamat', password='$pass_hash' WHERE id_user='$id_user'");
    } else {
        $koneksi->query("UPDATE users SET email='$email_baru', nama='$nama', no_hp='$hp', alamat='$alamat' WHERE id_user='$id_user'");
    }

    // 5. Update Session
    $_SESSION['user']['email']  = $email_baru;
    $_SESSION['user']['nama']   = $nama;
    $_SESSION['user']['no_hp']  = $hp;
    $_SESSION['user']['alamat'] = $alamat;

    echo "<script>alert('Data profil berhasil diperbarui!'); location='profil.php';</script>";
}

// Ambil data terbaru
$ambil = $koneksi->query("SELECT * FROM users WHERE id_user='$id_user'");
$pecah = $ambil->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil Saya</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    
    <?php include 'header.php'; ?>
    
    <div class="container" style="margin-top: 50px; margin-bottom: 50px; max-width: 600px;">
        <h2 class="section-title">Edit Profil Saya</h2>
        
        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            
            <div style="background: #e3f2fd; color: #0d47a1; padding: 10px; border-radius: 5px; font-size: 13px; margin-bottom: 20px; border: 1px solid #b3e5fc;">
                <i class="fas fa-info-circle"></i> Jika Anda mengubah <b>Email</b>, gunakan email baru tersebut untuk Login selanjutnya.
            </div>

            <form method="post">
                <div class="form-group">
                    <label>Email Akun</label>
                    <input type="email" name="email" value="<?= $pecah['email'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= $pecah['nama'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>No. Handphone / WA</label>
                    <input type="number" name="hp" value="<?= $pecah['no_hp'] ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" required><?= $pecah['alamat'] ?></textarea>
                </div>

                <div class="form-group" style="margin-top: 20px; border-top: 1px dashed #ccc; padding-top: 10px;">
                    <label>Ganti Password <small class="text-muted">(Kosongkan jika tidak ingin mengubah password)</small></label>
                    <input type="password" name="password" class="form-control" placeholder="Password baru...">
                </div>

                <button name="ubah" class="btn-cta" style="width: 100%; margin-top: 20px;">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>
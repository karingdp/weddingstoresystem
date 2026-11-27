<?php
session_start();
include '../koneksi.php';

// CEK ADMIN
if (!isset($_SESSION['user']) OR $_SESSION['user']['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='../login.php';</script>";
    exit();
}

if (isset($_POST['save'])) {
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $hp    = trim($_POST['no_hp']);
    $role  = $_POST['role']; 
    $pass_input = $_POST['password'];

    // 1. CEK EMAIL DUPLIKAT (Pakai Prepared Statement biar aman)
    $stmt_cek = $koneksi->prepare("SELECT email FROM users WHERE email = ?");
    $stmt_cek->bind_param("s", $email);
    $stmt_cek->execute();
    $stmt_cek->store_result();

    if($stmt_cek->num_rows > 0){
        echo "<script>alert('Gagal! Email sudah terdaftar. Gunakan email lain.');</script>";
    } else {
        // 2. ENKRIPSI PASSWORD (WAJIB ADA)
        // Ini mengubah "farhan123" menjadi kode acak "$2y$10$..."
        $pass_hash = password_hash($pass_input, PASSWORD_DEFAULT); 

        // 3. SIMPAN KE DATABASE (Pakai Prepared Statement)
        $stmt_insert = $koneksi->prepare("INSERT INTO users (nama, email, password, no_hp, role) VALUES (?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("sssss", $nama, $email, $pass_hash, $hp, $role);

        if ($stmt_insert->execute()) {
            echo "<script>alert('User Baru Berhasil Ditambahkan!'); location='users.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User Baru</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-body">

    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <h2>Tambah User Baru (Admin / Pelanggan)</h2>
        
        <div style="background: white; padding: 30px; border-radius: 10px; max-width: 600px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <form method="POST">
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-weight: bold;">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required placeholder="Misal: Farhan" style="width: 100%; padding: 10px; border:1px solid #ddd; border-radius: 5px;">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-weight: bold;">Email (Untuk Login)</label>
                    <input type="email" name="email" class="form-control" required placeholder="email@contoh.com" style="width: 100%; padding: 10px; border:1px solid #ddd; border-radius: 5px;">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-weight: bold;">Password</label>
                    <input type="text" name="password" class="form-control" required placeholder="Buat password..." style="width: 100%; padding: 10px; border:1px solid #ddd; border-radius: 5px;">
                    <small style="color: green;">*Password akan otomatis dienkripsi (Hash) oleh sistem.</small>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-weight: bold;">No HP</label>
                    <input type="text" name="no_hp" class="form-control" required placeholder="08xxxxx" style="width: 100%; padding: 10px; border:1px solid #ddd; border-radius: 5px;">
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="font-weight: bold; color: var(--primary);">Role / Jabatan</label>
                    <select name="role" class="form-control" style="width: 100%; padding: 10px; border:1px solid #ddd; border-radius: 5px; background: #f9f9f9;">
                        <option value="pelanggan">Pelanggan (Customer)</option>
                        <option value="admin">ADMIN (Full Akses)</option>
                    </select>
                </div>

                <button type="submit" name="save" class="btn-cta" style="width: 100%; padding: 12px; border:none; cursor: pointer;">
                    <i class="fas fa-save"></i> Simpan User
                </button>
                <a href="users.php" style="display: block; text-align: center; margin-top: 15px; color: #777;">Batal</a>

            </form>
        </div>
    </div>
</body>
</html>
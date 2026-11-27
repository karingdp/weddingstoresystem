<?php
session_start();
include '../koneksi.php';

// CEK ADMIN
if (!isset($_SESSION['user']) OR $_SESSION['user']['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='../login.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-body">

    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <h2 style="color:var(--primary);">Manajemen Pengguna</h2>
        
        <a href="tambah_user.php" class="btn-cta" style="margin-bottom: 20px; display:inline-block;">
            <i class="fas fa-user-plus"></i> Tambah User Baru
        </a>

        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            <table class="table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa; text-align: left; border-bottom: 2px solid #ddd;">
                        <th style="padding: 15px;">No</th>
                        <th style="padding: 15px;">Nama</th>
                        <th style="padding: 15px;">Email</th>
                        <th style="padding: 15px;">Role</th>
                        <th style="padding: 15px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; ?>
                    <?php $ambil = $koneksi->query("SELECT * FROM users ORDER BY role ASC, id_user DESC"); ?>
                    <?php while($pecah = $ambil->fetch_assoc()){ ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px;"><?php echo $no++; ?></td>
                        <td style="padding: 15px; font-weight: bold;"><?php echo $pecah['nama']; ?></td>
                        <td style="padding: 15px;"><?php echo $pecah['email']; ?></td>
                        
                        <td style="padding: 15px;">
                            <?php if($pecah['role'] == 'admin'): ?>
                                <span style="background: #2c3e50; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">ADMIN</span>
                            <?php else: ?>
                                <span style="background: #2ecc71; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">PELANGGAN</span>
                            <?php endif; ?>
                        </td>

                        <td style="padding: 15px; text-align: center;">
                            <div style="display: flex; gap: 5px; justify-content: center;">
                                
                                <a href="reset_password.php?id=<?php echo $pecah['id_user']; ?>" 
                                   style="background: #f39c12; color: white; padding: 6px 10px; border-radius: 4px; text-decoration: none; font-size: 13px;" 
                                   title="Reset Password">
                                    <i class="fas fa-key"></i>
                                </a>

                                <?php if($pecah['id_user'] != $_SESSION['user']['id_user']): ?>
                                    <a href="hapus_user.php?id=<?php echo $pecah['id_user']; ?>" 
                                       onclick="return confirm('Yakin hapus user ini?')"
                                       style="background: #e74c3c; color: white; padding: 6px 10px; border-radius: 4px; text-decoration: none; font-size: 13px;" title="Hapus User">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
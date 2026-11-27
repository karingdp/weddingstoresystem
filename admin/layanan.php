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
    <title>Data Layanan</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-body">

    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <h2 style="color:var(--primary);">Data Layanan / Produk</h2>
        
        <a href="tambah_layanan.php" class="btn-cta" style="margin-bottom: 20px; display:inline-block;">
            <i class="fas fa-plus"></i> Tambah Layanan
        </a>

        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            <table class="table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa; text-align: left; border-bottom: 2px solid #ddd;">
                        <th style="padding: 15px;">No</th>
                        <th style="padding: 15px;">Foto</th>
                        <th style="padding: 15px;">Nama Layanan</th>
                        <th style="padding: 15px;">Kategori</th>
                        <th style="padding: 15px;">Harga</th>
                        <th style="padding: 15px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; ?>
                    <?php $ambil = $koneksi->query("SELECT * FROM layanan JOIN kategori ON layanan.id_kategori=kategori.id_kategori"); ?>
                    <?php while($pecah = $ambil->fetch_assoc()){ ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px;"><?php echo $no; ?></td>
                        <td style="padding: 15px;">
                            <img src="../uploads/<?php echo $pecah['gambar']; ?>" width="60" style="border-radius: 5px; object-fit: cover;">
                        </td>
                        <td style="padding: 15px; font-weight: bold;"><?php echo $pecah['nama_layanan']; ?></td>
                        <td style="padding: 15px;">
                            <span style="background: #eee; padding: 3px 8px; border-radius: 4px; font-size: 12px;">
                                <?php echo $pecah['nama_kategori']; ?>
                            </span>
                        </td>
                        <td style="padding: 15px;">Rp <?php echo number_format($pecah['harga']); ?></td>
                        <td style="padding: 15px; text-align: center;">
                            <a href="edit_layanan.php?id=<?php echo $pecah['id_layanan']; ?>" 
                               style="background: #17a2b8; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none; font-size: 13px; margin-right: 5px;" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="hapus_layanan.php?id=<?php echo $pecah['id_layanan']; ?>" 
                               onclick="return confirm('Hapus layanan ini?')"
                               style="background: #e74c3c; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none; font-size: 13px;" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php $no++; ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
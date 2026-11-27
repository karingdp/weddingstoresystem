<?php
session_start();
include '../koneksi.php';

// CEK ADMIN
if (!isset($_SESSION['user']) OR $_SESSION['user']['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='../login.php';</script>";
    exit();
}

$id = $_GET['id'];

// Ambil data layanan lama
$ambil = $koneksi->query("SELECT * FROM layanan WHERE id_layanan='$id'");
$pecah = $ambil->fetch_assoc();

// Ambil data kategori
$data_kategori = $koneksi->query("SELECT * FROM kategori");

if (isset($_POST['ubah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $id_kategori = $_POST['id_kategori'];
    
    // Ambil info file foto
    $nama_foto = $_FILES['foto']['name'];
    $lokasi_foto = $_FILES['foto']['tmp_name'];

    // JIKA ADA FOTO BARU YANG DIUPLOAD
    if (!empty($lokasi_foto)) {
        
        // --- 1. VALIDASI EKSTENSI (KEAMANAN) ---
        $ekstensiValid = ['jpg', 'jpeg', 'png'];
        // Ambil ekstensi file yang diupload (misal: "foto.JPG" jadi "jpg")
        $ekstensiFile = strtolower(pathinfo($nama_foto, PATHINFO_EXTENSION));

        // Cek apakah ekstensi ada di daftar valid?
        if (!in_array($ekstensiFile, $ekstensiValid)) {
            echo "<script>alert('GAGAL! Format file tidak valid. Harap upload hanya JPG, JPEG, atau PNG.'); window.location='edit_layanan.php?id=$id';</script>";
            exit(); // Stop proses disini agar file tidak terupload
        }
        // ---------------------------------------

        $nama_foto_fix = date("dmYHis") . "_" . $nama_foto;
        
        // Hapus foto lama jika ada
        if (file_exists("../uploads/" . $pecah['gambar'])) {
            unlink("../uploads/" . $pecah['gambar']);
        }

        // Upload foto baru
        move_uploaded_file($lokasi_foto, "../uploads/" . $nama_foto_fix);

        // Update Database DENGAN Foto Baru
        $koneksi->query("UPDATE layanan SET 
            id_kategori='$id_kategori', 
            nama_layanan='$nama', 
            harga='$harga', 
            deskripsi='$deskripsi', 
            gambar='$nama_foto_fix' 
            WHERE id_layanan='$id'");
            
    } else {
        // Update Database TANPA Ganti Foto
        $koneksi->query("UPDATE layanan SET 
            id_kategori='$id_kategori', 
            nama_layanan='$nama', 
            harga='$harga', 
            deskripsi='$deskripsi' 
            WHERE id_layanan='$id'");
    }
    
    echo "<script>alert('Data Berhasil Diubah'); window.location='layanan.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Layanan</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-body">
    
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <h2>Edit Layanan</h2>
        <div style="background: white; padding: 30px; border-radius: 10px; max-width: 800px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <form method="post" enctype="multipart/form-data">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: bold;">Kategori</label>
                    <select name="id_kategori" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        <?php foreach($data_kategori as $kat): ?>
                            <option value="<?php echo $kat['id_kategori']; ?>" 
                                <?php echo ($kat['id_kategori'] == $pecah['id_kategori']) ? 'selected' : ''; ?>>
                                <?php echo $kat['nama_kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: bold;">Nama Layanan</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $pecah['nama_layanan']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: bold;">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?php echo $pecah['harga']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: bold;">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="5" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"><?php echo $pecah['deskripsi']; ?></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: bold;">Foto Produk</label><br>
                    
                    <?php if (!empty($pecah['gambar']) && file_exists("../uploads/" . $pecah['gambar'])): ?>
                        <div style="margin-bottom: 10px;">
                            <img src="../uploads/<?php echo $pecah['gambar']; ?>" width="150" style="border-radius:5px; border: 1px solid #ddd; padding: 5px;">
                        </div>
                    <?php endif; ?>
                    
                    <input type="file" name="foto" class="form-control" accept=".jpg, .jpeg, .png" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <small style="color: #888;">*Format: JPG, JPEG, PNG. Biarkan kosong jika tidak ingin mengganti foto.</small>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button class="btn-cta" name="ubah" style="flex: 1; padding: 12px; font-size: 16px; border:none; cursor: pointer;">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    
                    <a href="layanan.php" style="background: #95a5a6; color: white; padding: 12px 20px; border-radius: 5px; text-decoration: none; display: flex; align-items: center;">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</body>
</html>
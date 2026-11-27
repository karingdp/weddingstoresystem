<?php
session_start();
include '../koneksi.php';

$data_kategori = $koneksi->query("SELECT * FROM kategori");

if (isset($_POST['save'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $id_kategori = $_POST['id_kategori'];
    
    // --- 1. AMBIL INFO FILE ---
    $nama_foto   = $_FILES['foto']['name'];
    $lokasi_foto = $_FILES['foto']['tmp_name'];
    $error       = $_FILES['foto']['error'];

    // --- 2. VALIDASI EKSTENSI ---
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $pecahNama     = explode('.', $nama_foto);
    $ekstensiFile  = strtolower(end($pecahNama));

    // Cek apakah ekstensi ada di daftar valid?
    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>alert('Gagal! Yang anda upload bukan foto. Harap upload JPG, JPEG, atau PNG.'); window.location='tambah_layanan.php';</script>";
        exit(); // Stop proses disini
    }

    // --- 3. PROSES UPLOAD JIKA LOLOS VALIDASI ---
    $nama_foto_fix = date("dmYHis") . "_" . $nama_foto;
    
    // Upload ke folder 'uploads' (naik satu folder dari admin)
    move_uploaded_file($lokasi_foto, "../uploads/" . $nama_foto_fix);
    
    // Simpan ke Database
    $koneksi->query("INSERT INTO layanan (id_kategori, nama_layanan, harga, deskripsi, gambar) 
                     VALUES ('$id_kategori', '$nama', '$harga', '$deskripsi', '$nama_foto_fix')");
    
    echo "<script>alert('Data Berhasil Disimpan'); window.location='layanan.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Layanan</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-body">
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <h2>Tambah Data Layanan</h2>
        <div style="background: white; padding: 20px; border-radius: 10px; max-width: 800px;">
            <form method="post" enctype="multipart/form-data">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Kategori</label>
                    <select name="id_kategori" class="form-control" required style="width: 100%; padding: 10px; border:1px solid #ddd;">
                        <option value="">-- Pilih Kategori --</option>
                        <?php while($kat = $data_kategori->fetch_assoc()){ ?>
                            <option value="<?= $kat['id_kategori'] ?>"><?= $kat['nama_kategori'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Nama Layanan</label>
                    <input type="text" name="nama" required class="form-control" style="width: 100%; padding: 10px; border:1px solid #ddd;">
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" required class="form-control" style="width: 100%; padding: 10px; border:1px solid #ddd;">
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="5" required class="form-control" style="width: 100%; padding: 10px; border:1px solid #ddd;"></textarea>
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Foto (JPG, JPEG, PNG)</label>
                    <input type="file" name="foto" required class="form-control" accept=".jpg, .jpeg, .png" style="width: 100%; padding: 10px;">
                </div>
                
                <button class="btn-cta" name="save" style="width: 100%; padding: 12px;">Simpan Data</button>
            </form>
        </div>
    </div>
</body>
</html>
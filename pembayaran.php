<?php
session_start();
include 'koneksi.php';
include 'header.php';

// 1. CEK LOGIN (Wajib Login)
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Silakan login dulu!'); location='login.php';</script>";
    exit();
}

// 2. CEK ID DI URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Data tagihan tidak valid!'); location='riwayat.php';</script>";
    exit();
}

$id_pemesanan = $_GET['id'];
$id_user_login = $_SESSION['user']['id_user']; // Ambil ID user yang sedang login

// 3. AMBIL DATA PESANAN (Tambahkan validasi ID USER agar tidak bayar punya orang)
$ambil = mysqli_query($koneksi, "SELECT * FROM pemesanan WHERE id_pemesanan='$id_pemesanan' AND id_user='$id_user_login'");
$detpem = mysqli_fetch_assoc($ambil);

// 4. CEK APAKAH DATANYA ADA? (PENTING: Ini solusi error kamu)
if (empty($detpem)) {
    echo "<script>alert('Data pesanan tidak ditemukan atau bukan milik Anda!'); location='riwayat.php';</script>";
    exit();
}

// 5. PROSES UPLOAD BUKTI
if (isset($_POST['kirim'])) {
    $jumlah  = $_POST['jumlah'];
    $tanggal = date("Y-m-d H:i:s");
    
    // --- AMBIL INFO FILE ---
    $nama_bukti   = $_FILES['bukti']['name'];
    $lokasi_bukti = $_FILES['bukti']['tmp_name'];
    $error_bukti  = $_FILES['bukti']['error'];

    // --- VALIDASI EKSTENSI ---
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $pecahNama     = explode('.', $nama_bukti);
    $ekstensiFile = strtolower(end($pecahNama));

    if ($error_bukti === 4) {
         echo "<script>alert('Harap pilih foto bukti transfer terlebih dahulu!');</script>";
         echo "<script>location='pembayaran.php?id=$id_pemesanan';</script>";
         exit();
    }

    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>alert('File tidak valid! Harap upload foto (JPG, JPEG, atau PNG)');</script>";
        echo "<script>location='pembayaran.php?id=$id_pemesanan';</script>";
        exit(); 
    }

    // --- PROSES UPLOAD ---
    $nama_fiks = date("YmdHis") . "_" . $nama_bukti;
    move_uploaded_file($lokasi_bukti, "uploads/" . $nama_fiks);

    // Simpan ke tabel pembayaran
    $koneksi->query("INSERT INTO pembayaran (id_pemesanan, tanggal_bayar, jumlah_bayar, bukti_pembayaran, status_verifikasi)
                      VALUES ('$id_pemesanan', '$tanggal', '$jumlah', '$nama_fiks', 'menunggu')");

    // Update status pemesanan
    $koneksi->query("UPDATE pemesanan SET status_pemesanan='menunggu_verifikasi' WHERE id_pemesanan='$id_pemesanan'");

    echo "<script>alert('Terima kasih! Bukti pembayaran sudah terkirim. Tunggu konfirmasi admin ya.'); location='riwayat.php';</script>";
}
?>

<div class="container" style="margin-top: 50px; margin-bottom: 50px;">
    <h2 class="section-title">Konfirmasi Pembayaran</h2>
    
    <div style="background: white; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        
        <p>Anda akan membayar untuk tagihan: <strong><?php echo $detpem['kode_transaksi']; ?></strong></p>
        <p>Total Tagihan: <strong style="color: #B76E79; font-size: 1.2rem;">Rp <?php echo number_format($detpem['total_harga']); ?></strong></p>

        <div style="background: #eaf2f8; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 5px solid #3498db;">
            <h4 style="margin-top: 0; color: #2980b9; margin-bottom: 15px;">
                <i class="fas fa-info-circle"></i> Silakan Transfer ke:
            </h4>
            
            <div style="margin-bottom: 10px;">
                <strong>BANK BCA</strong><br>
                No. Rek: <span style="font-size: 18px; font-family: monospace; letter-spacing: 1px;">123-456-7890</span><br>
                A.n : Wedding Store
            </div>
            
            <hr style="border: 0; border-top: 1px dashed #ccc; margin: 10px 0;">
            
            <div>
                <strong>BANK BRI</strong><br>
                No. Rek: <span style="font-size: 18px; font-family: monospace; letter-spacing: 1px;">098-765-4321</span><br>
                A.n : Wedding Store 
            </div>
            
            <p style="font-size: 12px; color: #666; margin-top: 10px; font-style: italic;">
                *Pastikan nominal transfer sesuai dengan total tagihan.
            </p>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 15px;">
                <label>Jumlah yang Anda Transfer</label>
                <input type="number" name="jumlah" class="form-control" value="<?php echo $detpem['total_harga']; ?>" readonly style="width:100%; padding:10px; border:1px solid #ccc; background: #eee;">
                <small style="color: gray;">Nominal otomatis disesuaikan dengan tagihan.</small>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label>Foto Bukti Transfer</label>
                <input type="file" name="bukti" required style="width:100%; padding:10px;" accept=".jpg, .jpeg, .png">
                <small style="color: red;">*Format foto JPG/PNG max 2MB</small>
            </div>

            <button type="submit" name="kirim" class="btn-cta" style="width:100%; border:none; cursor:pointer;">
                <i class="fas fa-paper-plane"></i> Kirim Bukti Pembayaran
            </button>
            
            <a href="riwayat.php" style="display:block; text-align:center; margin-top:15px; text-decoration:none; color: #555;">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
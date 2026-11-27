<?php
session_start();
include 'koneksi.php';

// 1. CEK LOGIN
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Silakan login dulu!'); location='login.php';</script>";
    exit();
}

$id_pemesanan = $_GET['id'];
$id_user_login = $_SESSION['user']['id_user'];

// 2. AMBIL DATA PESANAN (Header)
$ambil = $koneksi->query("SELECT * FROM pemesanan WHERE id_pemesanan='$id_pemesanan' AND id_user='$id_user_login'");
$detail = $ambil->fetch_assoc();

if (empty($detail)) {
    echo "<script>alert('Pesanan tidak ditemukan atau bukan milik Anda!'); location='riwayat.php';</script>";
    exit();
}

// 3. AMBIL DETAIL ITEM LAYANAN
$ambil_produk = $koneksi->query("SELECT * FROM detail_pemesanan JOIN layanan ON detail_pemesanan.id_layanan=layanan.id_layanan WHERE detail_pemesanan.id_pemesanan='$id_pemesanan'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan - #<?= $detail['kode_transaksi'] ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container" style="margin-bottom: 50px;">
        
        <div style="margin-top: 30px; margin-bottom: 20px;">
            <a href="riwayat.php" style="color: #555; text-decoration: none;"><i class="fas fa-arrow-left"></i> Kembali ke Riwayat</a>
        </div>

        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            
            <div style="border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 20px; display: flex; justify-content: space-between; flex-wrap: wrap;">
                <div>
                    <h2 style="color: var(--primary); margin: 0;">Detail Pesanan</h2>
                    <p style="color: #777; margin: 5px 0;">Kode Transaksi: <strong>#<?= $detail['kode_transaksi']; ?></strong></p>
                    <p style="color: #777; margin: 5px 0;">Tanggal Acara: <strong><?= date("d F Y", strtotime($detail['tanggal_acara'])); ?></strong></p>
                </div>
                <div style="text-align: right;">
                    <p>Status: 
                        <?php 
                        $status = $detail['status_pemesanan'];
                        if($status == 'pending') echo "<span style='background:#f39c12; color:white; padding:5px 10px; border-radius:4px; font-size:14px; font-weight:bold;'>Menunggu Pembayaran</span>";
                        elseif($status == 'lunas') echo "<span style='color:#27ae60; font-size:16px; font-weight:bold;'>Lunas</span>"; // <-- HANYA TEKS HIJAU
                        elseif($status == 'menunggu_verifikasi') echo "<span style='background:#3498db; color:white; padding:5px 10px; border-radius:4px; font-size:14px; font-weight:bold;'>Sedang Diverifikasi</span>";
                        else echo "<span style='background:#c0392b; color:white; padding:5px 10px; border-radius:4px; font-size:14px; font-weight:bold;'>".ucfirst($status)."</span>";
                        ?>
                    </p>
                    <p style="font-size: 14px; color: #555;">Metode: <?= $detail['opsi_pengiriman']; ?></p>
                </div>
            </div>

            <table class="table" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="background: #f9f9f9; text-align: left; border-bottom: 2px solid #ddd;">
                        <th style="padding: 15px;">No</th>
                        <th style="padding: 15px;">Nama Layanan</th>
                        <th style="padding: 15px;">Harga</th>
                        <th style="padding: 15px; text-align: center;">Jumlah</th>
                        <th style="padding: 15px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no=1; 
                    $total_barang = 0; 
                    ?>
                    <?php while($produk = $ambil_produk->fetch_assoc()){ ?>
                    <?php 
                        $subtotal = $produk['harga_saat_ini'] * $produk['jumlah'];
                        $total_barang += $subtotal;
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; vertical-align: top;"><?= $no++; ?></td>
                        <td style="padding: 15px; vertical-align: top;">
                            <strong><?= $produk['nama_layanan']; ?></strong>
                            <br>
                            <small style="color: #888;"><?= $produk['deskripsi']; ?></small>
                            
                            <?php if(!empty($produk['catatan']) && $produk['catatan'] != '-'): ?>
                                <br>
                                <small style="color: #e67e22; font-style: italic; background: #fff8e1; padding: 2px 5px; border-radius: 3px;">
                                    <i class="fas fa-sticky-note"></i> Note: <?= $produk['catatan']; ?>
                                </small>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px; vertical-align: top;">Rp <?= number_format($produk['harga_saat_ini']); ?></td>
                        <td style="padding: 15px; text-align: center; vertical-align: top;"><?= $produk['jumlah']; ?></td>
                        <td style="padding: 15px; font-weight: bold; vertical-align: top;">Rp <?= number_format($subtotal); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" style="text-align: right; padding: 10px 15px; color: #555;">Total Harga Barang</th>
                        <th style="padding: 10px 15px; color: #555;">Rp <?= number_format($total_barang); ?></th>
                    </tr>

                    <?php 
                        $ongkir = $detail['total_harga'] - $total_barang;
                    ?>
                    <?php if($ongkir > 0): ?>
                    <tr>
                        <th colspan="4" style="text-align: right; padding: 10px 15px; color: red;">Biaya Pengiriman / Transport</th>
                        <th style="padding: 10px 15px; color: red;">Rp <?= number_format($ongkir); ?></th>
                    </tr>
                    <?php endif; ?>

                    <tr style="background: #fdfdfd; border-top: 2px solid #ddd;">
                        <th colspan="4" style="text-align: right; padding: 15px; font-size: 16px;">TOTAL TAGIHAN</th>
                        <th style="padding: 15px; color: var(--primary); font-size: 18px;">Rp <?= number_format($detail['total_harga']); ?></th>
                    </tr>
                </tfoot>
            </table>
            
            <div style="text-align: right;">
                <?php if ($detail['status_pemesanan'] == 'pending'): ?>
                    <a href="pembayaran.php?id=<?= $detail['id_pemesanan']; ?>" class="btn-cta" style="padding: 12px 25px; font-size: 16px; background: #27ae60; text-decoration:none; color: white; border-radius: 5px;">
                        <i class="fas fa-wallet"></i> Bayar Sekarang
                    </a>
                <?php endif; ?>
                </div>

        </div>
    </div>

</body>
</html>
<?php
session_start();
include 'koneksi.php';

// 1. CEK LOGIN
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Silakan login dulu!'); location='login.php';</script>";
    exit();
}

$id_user = $_SESSION['user']['id_user'];

// --- LOGIKA PENCARIAN ---
$keyword = "";
$sql = "SELECT DISTINCT p.* FROM pemesanan p 
        LEFT JOIN detail_pemesanan dp ON p.id_pemesanan = dp.id_pemesanan
        LEFT JOIN layanan l ON dp.id_layanan = l.id_layanan
        WHERE p.id_user='$id_user'";

if (isset($_GET['cari'])) {
    $keyword = $_GET['keyword'];
    if (!empty($keyword)) {
        $sql .= " AND (p.kode_transaksi LIKE '%$keyword%' OR l.nama_layanan LIKE '%$keyword%')";
    }
}

$sql .= " ORDER BY p.created_at DESC";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .search-box { margin-bottom: 20px; display: flex; gap: 10px; justify-content: center; }
        .search-input { padding: 10px; border: 1px solid #ddd; border-radius: 5px; width: 300px; }
        .btn-search { padding: 10px 15px; background: var(--primary); color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h2 class="section-title" style="margin-top: 30px;">Riwayat Pesanan Anda</h2>
        
        <form method="GET" class="search-box">
            <input type="text" name="keyword" class="search-input" value="<?= $keyword ?>" placeholder="Cari nama paket / layanan...">
            <button type="submit" name="cari" class="btn-search"><i class="fas fa-search"></i> Cari</button>
            <?php if(!empty($keyword)): ?>
                <a href="riwayat.php" class="btn-search" style="background: #7f8c8d; text-decoration: none;">Reset</a>
            <?php endif; ?>
        </form>
        
        <div style="background: white; padding: 50px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa; text-align: left; border-bottom: 2px solid #ddd;">
                        <th style="padding: 20px;">No</th>
                        <th style="padding: 30px;">Info Pesanan</th>
                        <th style="padding: 20px;">Status</th>
                        <th style="padding: 20px;">Total Tagihan</th>
                        <th style="padding: 20px; text-align: center;">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='5' style='text-align:center; padding:30px; color: #777;'>
                                <i class='fas fa-search' style='font-size: 30px; margin-bottom: 10px;'></i><br>
                                Tidak ditemukan pesanan dengan kata kunci tersebut.
                              </td></tr>";
                    }

                    $no = 1;
                    while ($pecah = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; vertical-align: top;"><?php echo $no++; ?></td>
                        
                        <td style="padding: 15px; vertical-align: top;">
                            <div style="margin-bottom: 5px;">
                                <small style="color: #B76E79; font-weight: bold;">Tgl Acara:</small><br>
                                <span style="font-size: 15px; font-weight: bold; color: #333;">
                                    <?php echo date("d F Y", strtotime($pecah['tanggal_acara'])); ?>
                                </span>
                            </div>
                            <div style="margin-bottom: 5px;">
                                <small style="background: #eee; padding: 2px 5px; border-radius: 3px; color: #555;">
                                    #<?php echo $pecah['kode_transaksi']; ?>
                                </small>
                            </div>
                            <div style="margin-top: 5px;">
                                <small style="color:#999;">
                                    Pesan: <?php echo date("d/m/Y", strtotime($pecah['created_at'])); ?>
                                </small>
                            </div>
                        </td>

                        <td style="padding: 15px; vertical-align: top;">
                            <?php 
                            $status = $pecah['status_pemesanan'];
                            if($status == 'pending') echo "<span style='color:#e67e22; font-weight:bold;'>Menunggu Pembayaran</span>";
                            elseif($status == 'lunas') echo "<span style='color:green; font-weight:bold;'>Lunas</span>";
                            elseif($status == 'menunggu_verifikasi') echo "<span style='color:#3498db; font-weight:bold;'>Sedang Diverifikasi</span>";
                            else echo "<span style='color:red; font-weight:bold;'>".ucfirst($status)."</span>";
                            ?>
                        </td>

                        <td style="padding: 15px; vertical-align: top;">Rp <?php echo number_format($pecah['total_harga']); ?></td>
                        
                        <td style="padding: 15px; text-align: center; vertical-align: top;">
                            <a href="detail_riwayat.php?id=<?php echo $pecah['id_pemesanan']; ?>" class="btn-cta" style="padding: 8px 12px; font-size: 12px; background: #34495e; display:inline-block; text-decoration:none; color:white; border-radius:5px; margin-bottom: 5px;" title="Lihat Rincian">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <br>

                            <?php if ($pecah['status_pemesanan'] == 'pending'): ?>
                                <a href="pembayaran.php?id=<?php echo $pecah['id_pemesanan']; ?>" class="btn-cta" style="padding: 8px 12px; font-size: 12px; background: #27ae60; display:inline-block; text-decoration:none; color:white; border-radius:5px;">
                                    <i class="fas fa-money-bill-wave"></i> Bayar
                                </a>
                            
                            <?php elseif ($pecah['status_pemesanan'] == 'lunas'): ?>
                                <a href="cetak_nota_pelanggan.php?id=<?php echo $pecah['id_pemesanan']; ?>" target="_blank" class="btn-cta" style="padding: 8px 12px; font-size: 12px; background: #B76E79; display:inline-block; text-decoration:none; color:white; border-radius:5px;">
                                    <i class="fas fa-print"></i> Nota
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>
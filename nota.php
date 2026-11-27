<?php
session_start();
include 'koneksi.php';

// CEK LOGIN PELANGGAN
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Silakan login dulu!'); location='login.php';</script>";
    exit();
}

$id_pemesanan = $_GET['id'];
$id_user_login = $_SESSION['user']['id_user'];

// 1. AMBIL DATA PESANAN
$ambil = $koneksi->query("SELECT * FROM pemesanan 
    JOIN users ON pemesanan.id_user = users.id_user 
    WHERE pemesanan.id_pemesanan = '$id_pemesanan' AND pemesanan.id_user = '$id_user_login'");
$detail = $ambil->fetch_assoc();

if (empty($detail)) {
    echo "<script>alert('Data pesanan tidak ditemukan'); location='riwayat.php';</script>";
    exit();
}

// 2. AMBIL ITEM & HITUNG SUBTOTAL MURNI BARANG
$items = array();
$total_barang = 0; 
$ambil_item = $koneksi->query("SELECT * FROM detail_pemesanan 
    JOIN layanan ON detail_pemesanan.id_layanan = layanan.id_layanan 
    WHERE id_pemesanan = '$id_pemesanan'");

while($pecah = $ambil_item->fetch_assoc()){
    $items[] = $pecah;
    $total_barang += $pecah['harga_saat_ini'] * $pecah['jumlah']; 
}

// 3. HITUNG ONGKIR
$ongkir = $detail['total_harga'] - $total_barang;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $detail['kode_transaksi'] ?></title>
    <style>
        /* CSS UTAMA (TAMPILAN LAYAR) */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; background: #fff; margin: 0; padding: 20px; }
        .container { width: 100%; max-width: 800px; margin: 0 auto; padding: 40px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        .header { text-align: center; margin-bottom: 40px; border-bottom: 3px solid #B76E79; padding-bottom: 20px; }
        .invoice-info { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .table-item { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table-item th { background: #B76E79; color: white; padding: 12px; text-align: left; -webkit-print-color-adjust: exact; } /* Agar warna background tercetak */
        .table-item td { padding: 12px; border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
        .total-row td { font-weight: bold; font-size: 16px; background: #FFF5F7; color: #B76E79; -webkit-print-color-adjust: exact; }
        
        /* CSS KHUSUS PRINT (AGAR TIDAK TERPOTONG) */
        @media print {
            @page {
                margin: 10mm; /* Beri margin aman 1cm di sekeliling kertas */
                size: auto;   /* Biarkan printer mengatur ukuran kertas (biasanya A4) */
            }
            body {
                padding: 0;
                margin: 0;
                background: white;
            }
            .no-print {
                display: none !important; /* Hilangkan tombol cetak */
            }
            .container {
                width: 100% !important;
                max-width: 100% !important; /* Paksa lebar penuh kertas */
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
            }
            .table-item th, .table-item td {
                padding: 8px; /* Kecilkan padding dikit biar muat */
            }
            .invoice-info {
                display: flex;
                flex-direction: row; /* Pastikan tetap jejer ke samping */
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center; padding: 20px; background: #f9f9f9; margin-bottom: 20px;">
        <button onclick="window.print()" style="background: #B76E79; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">
            <i class="fas fa-print"></i> Cetak Invoice
        </button>
        <a href="riwayat.php" style="margin-left: 10px; color: #555; text-decoration: none;">Kembali ke Riwayat</a>
    </div>

    <div class="container">
        <div class="header">
            <h1 style="margin: 0; color: #B76E79;">Wedding Store System</h1>
            <p style="margin: 5px 0; color: #777;">Invoice Resmi / Bukti Pemesanan</p>
        </div>

        <div class="invoice-info">
            <div class="info-box">
                <h3 style="margin-top: 0; font-size: 14px; color: #B76E79;">DITAGIHKAN KEPADA:</h3>
                <p style="line-height: 1.6;">
                    <b><?= $detail['nama']; ?></b><br>
                    <?= $detail['no_hp']; ?><br>
                    <?= $detail['lokasi_acara']; ?>
                </p>
            </div>
            <div class="info-box text-right">
                <h3 style="margin-top: 0; font-size: 14px; color: #B76E79;">NO. INVOICE: <?= $detail['kode_transaksi']; ?></h3>
                
                <p style="font-size: 14px; margin-top: 10px; line-height: 1.6;">
                    Dipesan pada: <b><?= date("d F Y", strtotime($detail['created_at'])); ?></b><br>
                    Untuk Acara: <b><?= date("d F Y", strtotime($detail['tanggal_acara'])); ?></b>
                </p>
                <p>Status: <b style="color: #27ae60;"><?= strtoupper($detail['status_pemesanan']); ?></b></p>
            </div>
        </div>

        <table class="table-item">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th class="text-right">Harga</th>
                    <th style="text-align: center;">Qty</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <b><?= $item['nama_layanan']; ?></b><br>
                        <?php if(!empty($item['catatan']) && $item['catatan'] != '-'): ?>
                            <small style="color: #e67e22; font-style: italic;">Note: <?= $item['catatan']; ?></small>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">Rp <?= number_format($item['harga_saat_ini']); ?></td>
                    <td style="text-align: center;"><?= $item['jumlah']; ?></td>
                    <td class="text-right">Rp <?= number_format($item['harga_saat_ini'] * $item['jumlah']); ?></td>
                </tr>
                <?php endforeach ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right" style="border:none;">Total Layanan</td>
                    <td class="text-right" style="border:none;">Rp <?= number_format($total_barang); ?></td>
                </tr>

                <?php if ($ongkir > 0): ?>
                <tr>
                    <td colspan="3" class="text-right" style="border:none; color: red;">Biaya Transport / Pengiriman</td>
                    <td class="text-right" style="border:none; color: red;">Rp <?= number_format($ongkir); ?></td>
                </tr>
                <?php endif; ?>

                <tr class="total-row">
                    <td colspan="3" class="text-right">TOTAL TAGIHAN</td>
                    <td class="text-right">Rp <?= number_format($detail['total_harga']); ?></td>
                </tr>
            </tfoot>
        </table>
        
        <div style="margin-top: 40px; text-align: center; font-size: 12px; color: #bbb;">
            &copy; 2026 Unity Wedding Organizer
        </div>
    </div>
</body>
</html>
<?php
session_start();
include '../koneksi.php';

// CEK ADMIN
if (!isset($_SESSION['user']) OR $_SESSION['user']['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='../login.php';</script>";
    exit();
}

// 1. LOGIKA STATISTIK
$pesanan_pending = $koneksi->query("SELECT * FROM pemesanan WHERE status_pemesanan='pending' OR status_pemesanan='menunggu_verifikasi'")->num_rows;
$jumlah_layanan = $koneksi->query("SELECT * FROM layanan")->num_rows;
$jumlah_pelanggan = $koneksi->query("SELECT * FROM users WHERE role='pelanggan'")->num_rows;

// Hitung Total Pendapatan (Hanya yang LUNAS)
$result_pendapatan = $koneksi->query("SELECT SUM(total_harga) AS total FROM pemesanan WHERE status_pemesanan='lunas'");
$row_pendapatan = $result_pendapatan->fetch_assoc();
$total_pendapatan = $row_pendapatan['total'];

// 2. DATA UNTUK GRAFIK
$tahun_ini = date('Y');
$data_grafik = [];
$label_grafik = [];

// Loop 12 Bulan
for ($i = 1; $i <= 12; $i++) {
    $query_bulan = $koneksi->query("SELECT SUM(total_harga) AS total FROM pemesanan 
        WHERE status_pemesanan='lunas' AND MONTH(tanggal_acara)='$i' AND YEAR(tanggal_acara)='$tahun_ini'");
    $data = $query_bulan->fetch_assoc();
    $data_grafik[] = $data['total'] ? $data['total'] : 0; 
    $label_grafik[] = date("F", mktime(0, 0, 0, $i, 10)); 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* Layout Admin Flexbox (Wajib ada agar sidebar rapi) */
        body.admin-body {
            display: flex; 
            margin: 0; 
            min-height: 100vh;
            background: #f4f6f9;
        }

        /* Style Dashboard Cards (GAYA LAMA / KEMBALI KE ASAL) */
        .dashboard-cards { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px; 
        }
        
        .card { 
            background: white; 
            padding: 20px; 
            border-radius: 10px; 
            text-align: center; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
            /* Border dikembalikan ke KIRI */
        }
        
        .card h3 { 
            font-size: 28px; 
            margin-bottom: 5px; 
            font-weight: bold;
        }
        
        .card p { 
            color: #777; 
            font-size: 14px; 
            margin: 0;
        }
    </style>
</head>
<body class="admin-body">

    <?php include 'sidebar.php'; ?>

    <div class="admin-content" style="padding: 30px; flex-grow: 1;">
        <h2 style="margin-bottom: 30px; color: #333;">Dashboard Ringkasan</h2>

        <div class="dashboard-cards">
            
            <div class="card" style="border-left: 5px solid #e67e22;">
                <h3 style="color: #e67e22;"><?php echo $pesanan_pending; ?></h3>
                <p>Pesanan Pending</p>
            </div>

            <div class="card" style="border-left: 5px solid #3498db;">
                <h3 style="color: #3498db;"><?php echo $jumlah_layanan; ?></h3>
                <p>Jumlah Layanan</p>
            </div>

            <div class="card" style="border-left: 5px solid #9b59b6;">
                <h3 style="color: #9b59b6;"><?php echo $jumlah_pelanggan; ?></h3>
                <p>Pelanggan</p>
            </div>

            <div class="card" style="border-left: 5px solid #27ae60;">
                <h3 style="color: #27ae60;">Rp <?php echo number_format($total_pendapatan); ?></h3>
                <p>Total Pendapatan</p>
            </div>

        </div>

        <div style="background: white; padding: 20px; border-radius: 10px; margin-top: 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            <h3 style="margin-bottom: 20px; color: #444;">Statistik Pendapatan Tahun <?= $tahun_ini ?></h3>
            <div style="height: 350px;">
                <canvas id="incomeChart"></canvas>
            </div>
        </div>

    </div>

    <script>
        const ctx = document.getElementById('incomeChart').getContext('2d');
        const incomeChart = new Chart(ctx, {
            type: 'line', 
            data: {
                labels: <?= json_encode($label_grafik); ?>,
                datasets: [{
                    label: 'Pendapatan Bulanan (Rp)',
                    data: <?= json_encode($data_grafik); ?>,
                    // Warna dikembalikan ke gaya soft blue lama
                    backgroundColor: 'rgba(52, 152, 219, 0.2)',
                    borderColor: 'rgba(52, 152, 219, 1)',
                    borderWidth: 2,
                    tension: 0.3, 
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
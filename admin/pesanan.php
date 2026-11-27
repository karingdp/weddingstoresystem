<?php
session_start();
include '../koneksi.php';

// CEK ADMIN
if (!isset($_SESSION['user']) OR $_SESSION['user']['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='../login.php';</script>";
    exit();
}

// --- LOGIKA PENCARIAN & FILTER ---
$keyword = "";
$bulan_pilih = "";
$tahun_pilih = "";
$where_clauses = [];

// 1. Jika ada Keyword Pencarian (Nama / Kode)
if (isset($_GET['keyword']) AND !empty($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
    $where_clauses[] = "(users.nama LIKE '%$keyword%' OR pemesanan.kode_transaksi LIKE '%$keyword%')";
}

// 2. Jika ada Filter Bulan Acara
if (isset($_GET['bulan']) AND !empty($_GET['bulan'])) {
    $bulan_pilih = $_GET['bulan'];
    $where_clauses[] = "MONTH(pemesanan.tanggal_acara) = '$bulan_pilih'";
}

// 3. Jika ada Filter Tahun Acara
if (isset($_GET['tahun']) AND !empty($_GET['tahun'])) {
    $tahun_pilih = $_GET['tahun'];
    $where_clauses[] = "YEAR(pemesanan.tanggal_acara) = '$tahun_pilih'";
}

// GABUNGKAN QUERY
$sql = "SELECT * FROM pemesanan JOIN users ON pemesanan.id_user=users.id_user";

// Jika ada filter, tambahkan WHERE
if (count($where_clauses) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}

// Default urutan: Berdasarkan Tanggal Masuk Pesanan (Terbaru di atas)
// Agar admin "aware" kalau ada orderan baru masuk.
$sql .= " ORDER BY pemesanan.id_pemesanan DESC";

$ambil = $koneksi->query($sql);
$jumlah_data = $ambil->num_rows; // Hitung jumlah data yang ketemu
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Masuk</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .filter-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        .form-control {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body class="admin-body">

    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <h2 style="color:var(--primary);">Daftar Pesanan Masuk</h2>
        
        <form method="GET" class="filter-box">
            
            <input type="text" name="keyword" value="<?= $keyword ?>" class="form-control" placeholder="Cari Nama / Kode TRX..." style="flex: 2;">
            
            <select name="bulan" class="form-control" style="flex: 1;">
                <option value="">-- Semua Bulan --</option>
                <?php 
                $bulan_indo = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                foreach($bulan_indo as $key => $bln) {
                    $angka_bulan = $key + 1;
                    $selected = ($angka_bulan == $bulan_pilih) ? 'selected' : '';
                    echo "<option value='$angka_bulan' $selected>$bln</option>";
                }
                ?>
            </select>

            <select name="tahun" class="form-control" style="flex: 1;">
                <option value="">-- Semua Tahun --</option>
                <?php 
                $tahun_skrg = date('Y');
                for($t = $tahun_skrg - 1; $t <= $tahun_skrg + 2; $t++) {
                    $selected = ($t == $tahun_pilih) ? 'selected' : '';
                    echo "<option value='$t' $selected>$t</option>";
                }
                ?>
            </select>

            <button type="submit" class="btn-cta" style="padding: 10px 20px; border:none; cursor:pointer;">
                <i class="fas fa-search"></i> Filter
            </button>
            
            <a href="pesanan.php" style="padding: 10px 15px; background: #eee; color: #333; text-decoration: none; border-radius: 5px;">
                Reset
            </a>
        </form>

        <?php if(!empty($keyword) OR !empty($bulan_pilih)): ?>
            <div style="margin-bottom: 15px; color: #555;">
                Ditemukan <b><?= $jumlah_data ?></b> pesanan.
            </div>
        <?php endif; ?>

        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            <table class="table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa; text-align: left; border-bottom: 2px solid #ddd;">
                        <th style="padding: 15px;">No</th>
                        <th style="padding: 15px;">Tgl Order</th> <th style="padding: 15px;">Pelanggan</th>
                        <th style="padding: 15px;">Tgl Acara</th>
                        <th style="padding: 15px;">Status</th>
                        <th style="padding: 15px;">Total</th>
                        <th style="padding: 15px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($jumlah_data == 0) {
                        echo "<tr><td colspan='7' style='text-align:center; padding:30px;'>Data tidak ditemukan.</td></tr>";
                    }
                    ?>
                    <?php while($pecah = $ambil->fetch_assoc()){ ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        
                        <td style="padding: 15px;"><?php echo $no++; ?></td>
                        
                        <td style="padding: 15px;">
                            <small style="color:#888;"><?php echo date("d/m/Y", strtotime($pecah['created_at'])); ?></small><br>
                            <small style="color:#aaa;"><?php echo date("H:i", strtotime($pecah['created_at'])); ?></small>
                        </td>

                        <td style="padding: 15px;">
                            <b><?php echo $pecah['nama']; ?></b><br>
                            <small style="color: #777; background: #eee; padding: 2px 5px; border-radius: 3px;">
                                <?php echo $pecah['kode_transaksi']; ?>
                            </small>
                        </td>
                        
                        <td style="padding: 15px;">
                            <div style="color: #2980b9; font-weight: bold; background: #eaf2f8; padding: 5px 10px; border-radius: 5px; display: inline-block;">
                                <i class="far fa-calendar-alt"></i>
                                <?php echo date("d M Y", strtotime($pecah['tanggal_acara'])); ?>
                            </div>
                        </td>
                        
                        <td style="padding: 15px;">
                            <?php 
                                $status = $pecah['status_pemesanan'];
                                if($status=='pending') echo "<span style='color:orange; font-weight:bold;'>Pending</span>";
                                elseif($status=='lunas') echo "<span style='color:green; font-weight:bold;'>Lunas</span>";
                                elseif($status=='menunggu_verifikasi') echo "<span style='color:#3498db; font-weight:bold;'>Cek Bukti</span>";
                                else echo "<span style='color:red; font-weight:bold;'>".ucfirst($status)."</span>";
                            ?>
                        </td>
                        
                        <td style="padding: 15px;">Rp <?php echo number_format($pecah['total_harga']); ?></td>
                        
                        <td style="padding: 15px; text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 5px;">
                                <a href="detail_pesanan.php?id=<?php echo $pecah['id_pemesanan']; ?>" 
                                   style="background: #34495e; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none;" title="Detail">
                                    <i class="fas fa-info-circle"></i>
                                </a>

                                <a href="cetak_nota.php?id=<?php echo $pecah['id_pemesanan']; ?>" target="_blank" 
                                   style="background: #f39c12; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none;" title="Cetak">
                                    <i class="fas fa-print"></i>
                                </a>

                                <a href="hapus_pesanan.php?id=<?php echo $pecah['id_pemesanan']; ?>" 
                                   onclick="return confirm('Yakin hapus pesanan ini?')"
                                   style="background: #e74c3c; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none;" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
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
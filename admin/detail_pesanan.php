<?php
session_start();
include '../koneksi.php';

$id_pemesanan = $_GET['id'];

// -----------------------------------------------------------
// LOGIKA 1: TAMBAH ITEM LAYANAN (Input Manual)
// -----------------------------------------------------------
if (isset($_POST['tambah_item'])) {
    $id_layanan = $_POST['id_layanan'];
    $jumlah     = $_POST['jumlah'];
    $catatan    = !empty($_POST['catatan']) ? $_POST['catatan'] : '-';

    // Ambil info harga layanan
    $ambil_l = $koneksi->query("SELECT * FROM layanan WHERE id_layanan='$id_layanan'");
    $detail_l = $ambil_l->fetch_assoc();
    
    $harga    = $detail_l['harga'];
    $subtotal = $harga * $jumlah;

    // Masukkan ke detail
    $koneksi->query("INSERT INTO detail_pemesanan (id_pemesanan, id_layanan, harga_saat_ini, jumlah, subtotal, catatan)
                     VALUES ('$id_pemesanan', '$id_layanan', '$harga', '$jumlah', '$subtotal', '$catatan')");

    // Update TOTAL HARGA
    $koneksi->query("UPDATE pemesanan SET total_harga = total_harga + $subtotal WHERE id_pemesanan='$id_pemesanan'");

    echo "<script>alert('Item berhasil ditambahkan!'); location='detail_pesanan.php?id=$id_pemesanan';</script>";
}

// -----------------------------------------------------------
// LOGIKA 2: UPDATE STATUS PEMESANAN
// -----------------------------------------------------------
if (isset($_POST['proses'])) {
    $status_baru = $_POST['status'];
    $koneksi->query("UPDATE pemesanan SET status_pemesanan='$status_baru' WHERE id_pemesanan='$id_pemesanan'");
    
    if($status_baru == 'lunas'){
         $koneksi->query("UPDATE pembayaran SET status_verifikasi='valid' WHERE id_pemesanan='$id_pemesanan'");
    }
    
    echo "<script>alert('Status pesanan berhasil diupdate!'); location='detail_pesanan.php?id=$id_pemesanan';</script>";
}

// -----------------------------------------------------------
// LOGIKA 3: EDIT DATA PEMESAN (Tanggal, Lokasi, Opsi Kirim) - BARU!
// -----------------------------------------------------------
if (isset($_POST['ubah_data_pemesan'])) {
    $tgl_baru   = $_POST['tanggal_acara'];
    $lokasi_baru = $_POST['lokasi_acara'];
    $opsi_baru  = $_POST['opsi_pengiriman'];
    
    // Ambil data lama untuk cek ongkir
    $cek_lama = $koneksi->query("SELECT * FROM pemesanan WHERE id_pemesanan='$id_pemesanan'");
    $data_lama = $cek_lama->fetch_assoc();
    $opsi_lama = $data_lama['opsi_pengiriman'];
    $total_skrg = $data_lama['total_harga'];

    // Logika Ganti Ongkir (50.000)
    // Jika berubah dari 'Ambil' ke 'Diantar' -> Tambah 50rb
    if ($opsi_lama == 'Ambil Sendiri' && $opsi_baru == 'Diantar / Dilayani di Lokasi') {
        $total_skrg += 50000;
    }
    // Jika berubah dari 'Diantar' ke 'Ambil' -> Kurang 50rb
    elseif ($opsi_lama == 'Diantar / Dilayani di Lokasi' && $opsi_baru == 'Ambil Sendiri') {
        $total_skrg -= 50000;
    }

    // Update Database
    $koneksi->query("UPDATE pemesanan SET 
                    tanggal_acara='$tgl_baru', 
                    lokasi_acara='$lokasi_baru', 
                    opsi_pengiriman='$opsi_baru',
                    total_harga='$total_skrg'
                    WHERE id_pemesanan='$id_pemesanan'");

    echo "<script>alert('Data pemesan & Ongkir berhasil diperbarui!'); location='detail_pesanan.php?id=$id_pemesanan';</script>";
}

// Ambil Data Utama
$ambil = $koneksi->query("SELECT * FROM pemesanan JOIN users ON pemesanan.id_user = users.id_user WHERE pemesanan.id_pemesanan='$id_pemesanan'");
$detail = $ambil->fetch_assoc();

// Ambil Pembayaran
$ambil_bayar = $koneksi->query("SELECT * FROM pembayaran WHERE id_pemesanan='$id_pemesanan'");
$bayar = $ambil_bayar->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-container { display: flex; min-height: 100vh; background: #f4f4f4;}
        .content { flex: 1; padding: 40px; }
        .box { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .badge { padding: 5px 10px; border-radius: 5px; font-weight: bold; font-size: 12px; }
        .offline { background: #e2e6ea; color: #333; border: 1px solid #ccc; }
        .online { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .form-input { padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        
        /* Modal Style Sederhana */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: white; margin: 10% auto; padding: 20px; border-radius: 8px; width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .close { float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="content">
        <h2>
            Detail Pesanan: <?= $detail['kode_transaksi']; ?> 
            <?php if($detail['metode_pemesanan']=='offline'): ?>
                <span class="badge offline">OFFLINE / WALK-IN</span>
            <?php else: ?>
                <span class="badge online">ONLINE</span>
            <?php endif; ?>
        </h2>
        
        <div style="display: flex; gap: 20px;">
            
            <div style="flex: 2;">
                
                <div class="box" style="position: relative;">
                    <button onclick="document.getElementById('modalEdit').style.display='block'" 
                            style="position: absolute; top: 20px; right: 20px; background: none; border: 1px solid #ddd; padding: 5px 10px; cursor: pointer; border-radius: 5px;">
                        <i class="fas fa-edit"></i> Ubah Data
                    </button>

                    <h3>Data Pemesan</h3>
                    <p style="line-height: 1.8;">
                        <strong>Nama:</strong> <?= $detail['nama']; ?><br>
                        <strong>No HP:</strong> <?= $detail['no_hp']; ?><br>
                        <strong>Tanggal Acara:</strong> <?= date("d F Y", strtotime($detail['tanggal_acara'])); ?><br>
                        <strong>Lokasi:</strong> <?= $detail['lokasi_acara']; ?><br>
                        <strong>Opsi Pengiriman:</strong> 
                        <span style="background: #fff3cd; padding: 2px 5px; border-radius: 3px; border: 1px solid #ffeeba;">
                            <?= $detail['opsi_pengiriman']; ?>
                        </span>
                    </p>
                </div>

                <div id="modalEdit" class="modal">
                    <div class="modal-content">
                        <span class="close" onclick="document.getElementById('modalEdit').style.display='none'">&times;</span>
                        <h3>Ubah Data Pemesan</h3>
                        <form method="POST">
                            <label>Tanggal Acara</label>
                            <input type="date" name="tanggal_acara" value="<?= $detail['tanggal_acara']; ?>" class="form-input" style="width: 100%; margin-bottom: 10px;" required>
                            
                            <label>Lokasi Acara</label>
                            <textarea name="lokasi_acara" class="form-input" style="width: 100%; margin-bottom: 10px;" required><?= $detail['lokasi_acara']; ?></textarea>
                            
                            <label>Opsi Pengiriman (Update Ongkir Otomatis)</label>
                            <select name="opsi_pengiriman" class="form-input" style="width: 100%; margin-bottom: 20px;">
                                <option value="Diantar / Dilayani di Lokasi" <?= ($detail['opsi_pengiriman'] == 'Diantar / Dilayani di Lokasi') ? 'selected' : ''; ?>>Diantar / Dilayani di Lokasi (+Rp 50.000)</option>
                                <option value="Ambil Sendiri" <?= ($detail['opsi_pengiriman'] == 'Ambil Sendiri') ? 'selected' : ''; ?>>Ambil Sendiri (Tanpa Ongkir)</option>
                            </select>

                            <button type="submit" name="ubah_data_pemesan" class="btn-cta" style="width: 100%; border: none; cursor: pointer;">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>

                <?php if($detail['status_pemesanan'] == 'pending'): ?>
                <div class="box" style="background: #e3f2fd; border: 1px dashed #2196f3;">
                    <h4>+ Tambah Layanan Manual (Custom)</h4>
                    <form method="POST">
                        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                            <select name="id_layanan" class="form-input" required style="flex: 2;">
                                <option value="">-- Pilih Layanan --</option>
                                <?php 
                                $layanan = $koneksi->query("SELECT * FROM layanan WHERE status='tersedia'");
                                while($l = $layanan->fetch_assoc()){
                                    echo "<option value='".$l['id_layanan']."'>".$l['nama_layanan']." - Rp ".number_format($l['harga'])."</option>";
                                }
                                ?>
                            </select>
                            <input type="number" name="jumlah" value="1" min="1" class="form-input" style="width: 80px;" required>
                        </div>
                        
                        <div style="display: flex; gap: 10px;">
                            <input type="text" name="catatan" class="form-input" style="flex: 1;" placeholder="Tulis request/catatan custom di sini (Opsional)...">
                            <button type="submit" name="tambah_item" class="btn-cta" style="border:none; cursor:pointer; background: #2196f3;">Tambah</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>

                <div class="box">
                    <h3>Rincian Item</h3>
                    <table class="table table-bordered" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #eee;">
                                <th>No</th>
                                <th>Layanan</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $nomor = 1; 
                            $total_barang = 0;
                            // Ambil detail + join layanan
                            $ambil_detail = $koneksi->query("SELECT * FROM detail_pemesanan JOIN layanan ON detail_pemesanan.id_layanan=layanan.id_layanan WHERE detail_pemesanan.id_pemesanan='$id_pemesanan'"); 
                            ?>
                            <?php while($pecah = $ambil_detail->fetch_assoc()){ ?>
                            
                            <?php 
                                $subtotal = $pecah['harga_saat_ini'] * $pecah['jumlah'];
                                $total_barang += $subtotal;
                            ?>
                            <tr>
                                <td><?php echo $nomor; ?></td>
                                <td>
                                    <strong><?php echo $pecah['nama_layanan']; ?></strong>
                                    <?php if(!empty($pecah['catatan']) && $pecah['catatan'] != '-'): ?>
                                        <br><small style="color: #e67e22; font-style: italic;">Request: <?= $pecah['catatan']; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>Rp <?php echo number_format($pecah['harga_saat_ini']); ?></td>
                                <td style="text-align: center;"><?php echo $pecah['jumlah']; ?></td>
                                <td>Rp <?php echo number_format($subtotal); ?></td>
                            </tr>
                            <?php $nomor++; ?>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" style="text-align: right; padding: 10px;">Total Harga Barang</th>
                                <th style="padding: 10px;">Rp <?php echo number_format($total_barang); ?></th>
                            </tr>

                            <?php 
                                // Jika opsi "Diantar", maka Ongkir = Total Tagihan - Total Barang
                                // Jika opsi "Ambil", Ongkir = 0
                                $ongkir = 0;
                                if ($detail['opsi_pengiriman'] == 'Diantar / Dilayani di Lokasi') {
                                    $ongkir = 50000;
                                }
                            ?>
                            
                            <?php if($ongkir > 0): ?>
                            <tr>
                                <th colspan="4" style="text-align: right; color: red; padding: 10px;">Biaya Transport / Pengiriman</th>
                                <th style="color: red; padding: 10px;">Rp <?php echo number_format($ongkir); ?></th>
                            </tr>
                            <?php endif; ?>

                            <tr>
                                <th colspan="4" style="text-align: right; font-size: 18px; padding: 10px;">TOTAL TAGIHAN</th>
                                <th style="font-size: 18px; color: #B76E79; padding: 10px;">Rp <?php echo number_format($detail['total_harga']); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div style="flex: 1;">
                <div class="box">
                    <h3>Bukti Pembayaran</h3>
                    <?php if (isset($bayar['bukti_pembayaran'])): ?>
                        <img src="../uploads/<?= $bayar['bukti_pembayaran']; ?>" style="width:100%; border-radius:5px;">
                        <p style="margin-top: 10px;">Total Bayar: <strong>Rp <?= number_format($bayar['jumlah_bayar']); ?></strong></p>
                    <?php else: ?>
                        <div style="padding: 20px; text-align: center; background: #f9f9f9; border-radius: 5px; color: #777;">
                            Belum ada bukti pembayaran.<br>
                            (Mungkin bayar Tunai/Cash).
                        </div>
                    <?php endif; ?>

                    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
                    
                    <h3>Verifikasi / Update Status</h3>
                    <form method="POST">
                        <select name="status" style="width:100%; padding:10px; margin-bottom:10px; border: 1px solid #ddd; border-radius: 5px;">
                            <option value="pending" <?= $detail['status_pemesanan']=='pending'?'selected':''; ?>>Pending</option>
                            <option value="menunggu_verifikasi" <?= $detail['status_pemesanan']=='menunggu_verifikasi'?'selected':''; ?>>Menunggu Verifikasi</option>
                            <option value="lunas" <?= $detail['status_pemesanan']=='lunas'?'selected':''; ?>>✅ LUNAS (Cash/Transfer)</option>
                            <option value="batal" <?= $detail['status_pemesanan']=='batal'?'selected':''; ?>>❌ BATAL</option>
                        </select>
                        <button name="proses" class="btn-cta" style="width:100%; border:none; cursor:pointer;">Simpan Status</button>
                    </form>
                    <br>
                    <a href="pesanan.php" style="display:block; text-align:center; color: #777; text-decoration: none;">&larr; Kembali ke Daftar</a>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    var modal = document.getElementById('modalEdit');
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

</body>
</html>
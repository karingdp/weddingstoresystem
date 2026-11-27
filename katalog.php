<?php
include 'koneksi.php';
include 'header.php';
?>

<div class="container">
    
    <h2 class="section-title" style="margin-top: 40px;">Katalog Lengkap</h2>

    <div style="margin-bottom: 30px; text-align: center;">
        <form action="katalog.php" method="GET" style="display: inline-flex; gap: 10px; max-width: 500px; width: 100%;">
            <input type="text" name="keyword" placeholder="Cari layanan, paket, atau kategori..." 
                   value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>" 
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
            
            <button type="submit" class="btn-cta" style="border: none; cursor: pointer; padding: 12px 25px;">
                <i class="fas fa-search"></i> Cari
            </button>
        </form>
    </div>

    <div class="layanan-grid">
        <?php
        // LOGIKA PENCARIAN BARU (LEBIH CERDAS)
        if (isset($_GET['keyword'])) {
            $keyword = $_GET['keyword'];
            
            // Kita lakukan JOIN ke tabel kategori
            // Mencari berdasarkan: NAMA LAYANAN atau NAMA KATEGORI
            // (Pencarian 'deskripsi' dihapus agar hasil lebih akurat/valid)
            $query = mysqli_query($koneksi, "SELECT layanan.*, kategori.nama_kategori 
                                             FROM layanan 
                                             LEFT JOIN kategori ON layanan.id_kategori = kategori.id_kategori 
                                             WHERE layanan.nama_layanan LIKE '%$keyword%' 
                                             OR kategori.nama_kategori LIKE '%$keyword%' 
                                             ORDER BY layanan.id_layanan DESC");
        } else {
            // Jika tidak mencari, tampilkan semua
            $query = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY id_layanan DESC");
        }
        
        // Cek jika barang tidak ditemukan
        if (mysqli_num_rows($query) == 0) {
            echo '<div style="grid-column: 1/-1; text-align: center; padding: 50px; color: #777;">
                    <h3>Produk tidak ditemukan :(</h3>
                    <p>Coba gunakan kata kunci lain.</p>
                    <a href="katalog.php" class="btn-cta" style="background:#777; margin-top:10px; display:inline-block; text-decoration:none;">Lihat Semua Produk</a>
                  </div>';
        }

        while($data = mysqli_fetch_array($query)){
        ?>
            <div class="card">
                <img src="uploads/<?php echo $data['gambar']; ?>" alt="<?php echo $data['nama_layanan']; ?>">
                <div class="card-body">
                    <h3><?php echo $data['nama_layanan']; ?></h3>
                    <span class="harga">
                        Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?>
                    </span>
                    
                    <div style="margin-top: 10px; display: flex; gap: 5px;">
                        <a href="detail.php?id=<?php echo $data['id_layanan']; ?>" class="btn-cta" style="background: #ccc; color: #333; font-size: 14px; flex: 1; text-align: center; text-decoration:none;">Detail</a>
                        
                        <a href="beli.php?id=<?php echo $data['id_layanan']; ?>" class="btn-cta" style="font-size: 14px; flex: 1; text-align: center; text-decoration:none;">+ Keranjang</a>
                    </div>
                    
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
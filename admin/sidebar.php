<?php 
// Ambil nama admin dari session, jika tidak ada pakai 'Administrator'
// Kita gunakan session saja yang lebih cepat, tidak perlu query database lagi
$nama_admin = isset($_SESSION['user']['nama']) ? $_SESSION['user']['nama'] : 'Administrator'; 

$page = basename($_SERVER['PHP_SELF']); // Untuk deteksi menu aktif
?>

<div class="sidebar">
    <div style="padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px;">
        <h2>Admin Panel</h2>
        
        <div class="admin-profile" style="display: flex; align-items: center; background: rgba(255,255,255,0.1); padding: 15px; border-radius: 8px; margin-top: 15px;">
            
            <i class="fas fa-user-circle" style="font-size: 45px; margin-right: 15px; color: rgba(255,255,255,0.9);"></i>
            
            <div style="color: white; overflow: hidden;">
                <h4 style="margin: 0; font-size: 16px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    <?= substr($nama_admin, 0, 20); ?>
                </h4>
                <small style="font-size: 12px; color: rgba(255,255,255,0.6); display: block; margin-top: 2px;">Administrator</small>
            </div>
        </div>
    </div>

    <a href="index.php" class="<?= $page=='index.php'?'active':'' ?>"><i class="fas fa-home"></i> Dashboard</a>
    <a href="layanan.php" class="<?= $page=='layanan.php'?'active':'' ?>"><i class="fas fa-box"></i> Data Layanan</a>
    <a href="kategori.php" class="<?= $page=='kategori.php'?'active':'' ?>"><i class="fas fa-tags"></i> Data Kategori</a>
    <a href="pesanan.php" class="<?= $page=='pesanan.php' || $page=='detail_pesanan.php' ?'active':'' ?>"><i class="fas fa-shopping-cart"></i> Pesanan Masuk</a>
    <a href="laporan.php" class="<?= $page=='laporan.php'?'active':'' ?>"><i class="fas fa-file-alt"></i> Laporan</a>
    <a href="users.php" class="<?= $page=='users.php'?'active':'' ?>"><i class="fas fa-users-cog"></i> Manajemen User</a>

    <a href="tambah_pesanan.php" class="btn-sidebar-new <?= $page=='tambah_pesanan.php'?'active':'' ?>">
        <i class="fas fa-plus-circle"></i> Input Pesanan Baru
    </a>

    <div style="flex: 1;"></div>

    <a href="../logout.php" class="btn-logout">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(isset($_SESSION['notifikasi'])): ?>
    <script>
        Swal.fire({
            title: '<?php echo $_SESSION['notifikasi']['judul']; ?>',
            text: '<?php echo $_SESSION['notifikasi']['pesan']; ?>',
            icon: '<?php echo $_SESSION['notifikasi']['icon']; ?>',
            confirmButtonColor: '#34495e',
            confirmButtonText: 'Oke'
        });
    </script>
    <?php unset($_SESSION['notifikasi']); ?>
<?php endif; ?>

<script>
    // Cek apakah ada elemen dengan class 'tombol-hapus' di halaman ini
    if (document.querySelectorAll('.tombol-hapus').length > 0) {
        const tombolHapus = document.querySelectorAll('.tombol-hapus');
        tombolHapus.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e74c3c',
                    cancelButtonColor: '#95a5a6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.location.href = href;
                    }
                })
            });
        });
    }
</script>

<style>
    .sidebar {
        display: flex;
        flex-direction: column;
        min-height: 100vh; 
        width: 250px;
        flex-shrink: 0;
    }
    .admin-content {
        flex-grow: 1;
        overflow-x: hidden;
    }
    .btn-sidebar-new {
        background: rgba(255,255,255,0.1);
        margin-top: 20px;
        border: 1px dashed rgba(255,255,255,0.5);
    }
    .btn-sidebar-new:hover {
        background: rgba(255,255,255,0.2);
    }
    /* Tambahan style untuk profil agar lebih rapi */
    .admin-profile h4 {
        font-weight: 500;
        letter-spacing: 0.5px;
    }
</style>
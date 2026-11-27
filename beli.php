<?php
session_start();
include 'koneksi.php'; // Pastikan koneksi di-include

// 1. Ambil ID Produk dari URL
$id_produk = $_GET['id'];

// 2. Ambil Jumlah dari Form
if (isset($_POST['jumlah'])) {
    $jumlah = $_POST['jumlah'];
} else {
    $jumlah = 1;
}

// 3. Validasi ID Kosong
if (empty($id_produk)) {
    echo "<script>alert('Produk salah'); location='katalog.php';</script>";
    exit();
}

// --- (BARU) VALIDASI MINIMAL ORDER ---
// Ambil data produk dari database untuk melihat minimal ordernya
$ambil = $koneksi->query("SELECT * FROM layanan WHERE id_layanan='$id_produk'");
$detail = $ambil->fetch_assoc();

// Jaga-jaga kalau kolom minimal_order masih kosong/null, anggap 1
$minimal_wajib = empty($detail['minimal_order']) ? 1 : $detail['minimal_order'];

// Cek apakah jumlah yang diinput kurang dari minimal wajib?
if ($jumlah < $minimal_wajib) {
    echo "<script>
        alert('Gagal! Minimal pembelian untuk produk ini adalah $minimal_wajib pcs.'); 
        location='detail.php?id=$id_produk';
    </script>";
    exit();
}
// -------------------------------------

// 4. Cek Keranjang (Buat wadah jika belum ada)
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// 5. Masukkan ke Keranjang
if (isset($_SESSION['keranjang'][$id_produk])) {
    // Jika barang SUDAH ada, tambahkan jumlahnya
    $_SESSION['keranjang'][$id_produk] += $jumlah;
} else {
    // Jika barang BARU, masukkan sesuai jumlah input
    $_SESSION['keranjang'][$id_produk] = $jumlah;
}

// 6. Redirect ke Keranjang
echo "<script>alert('Berhasil memasukkan ke keranjang!'); location='keranjang.php';</script>";
?>
<?php
session_start();
include '../koneksi.php';

// CEK ADMIN
if (!isset($_SESSION['user']) OR $_SESSION['user']['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak!'); location='../login.php';</script>";
    exit();
}

if (!isset($_GET['id'])) {
    echo "<script>alert('ID User tidak ditemukan!'); location='users.php';</script>";
    exit();
}

$id = $_GET['id'];

// 1. Proteksi: Jangan sampai Admin menghapus dirinya sendiri
if ($id == $_SESSION['user']['id_user']) {
    echo "<script>alert('Anda tidak bisa menghapus akun sendiri yang sedang login!'); location='users.php';</script>";
    exit();
}

// 2. CEK KETERIKATAN DATA (PENTING!)
// Cek apakah user ini pernah melakukan pemesanan?
$cek_transaksi = $koneksi->query("SELECT * FROM pemesanan WHERE id_user='$id'");

if ($cek_transaksi->num_rows > 0) {
    // JIKA ADA TRANSAKSI: Tahan, jangan dihapus.
    echo "<script>
            alert('GAGAL MENGHAPUS! User ini memiliki riwayat pemesanan. Menghapus user ini akan merusak laporan keuangan/transaksi.'); 
            location='users.php';
          </script>";
    exit();
}

// 3. EKSEKUSI HAPUS (Hanya jika aman/tidak ada transaksi)
$hapus = $koneksi->query("DELETE FROM users WHERE id_user='$id'");

if ($hapus) {
    echo "<script>alert('User berhasil dihapus (User ini belum memiliki riwayat transaksi).'); location='users.php';</script>";
} else {
    echo "<script>alert('Terjadi kesalahan database: " . $koneksi->error . "'); location='users.php';</script>";
}
?>
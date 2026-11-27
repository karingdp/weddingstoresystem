<?php
session_start();
include '../koneksi.php';

// CEK ADMIN
if (!isset($_SESSION['user']) OR $_SESSION['user']['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='../login.php';</script>";
    exit();
}

$id_pemesanan = $_GET['id'];

// Cek apakah data ada
$ambil = $koneksi->query("SELECT * FROM pemesanan WHERE id_pemesanan='$id_pemesanan'");
$pecah = $ambil->fetch_assoc();

if (empty($pecah)) {
    echo "<script>alert('Data pesanan tidak ditemukan'); window.location='pesanan.php';</script>";
    exit();
}

// 1. Hapus data di tabel pembayaran (jika ada bukti bayar)
// Hapus fotonya dulu dari folder uploads
$ambil_bukti = $koneksi->query("SELECT * FROM pembayaran WHERE id_pemesanan='$id_pemesanan'");
while($data_bukti = $ambil_bukti->fetch_assoc()){
    $foto_bukti = $data_bukti['bukti_pembayaran'];
    if (file_exists("../uploads/$foto_bukti")) {
        unlink("../uploads/$foto_bukti");
    }
}
// Hapus record pembayarannya
$koneksi->query("DELETE FROM pembayaran WHERE id_pemesanan='$id_pemesanan'");


// 2. Hapus data di tabel detail_pemesanan (anak)
$koneksi->query("DELETE FROM detail_pemesanan WHERE id_pemesanan='$id_pemesanan'");


// 3. Hapus data di tabel pemesanan (induk)
$koneksi->query("DELETE FROM pemesanan WHERE id_pemesanan='$id_pemesanan'");

echo "<script>alert('Data Pesanan Terhapus Permanen'); window.location='pesanan.php';</script>";
?>
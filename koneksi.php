<?php
// Konfigurasi Database
$host       = "localhost"; 
$user       = "root";      
$password   = "";          
$database   = "wedding_organizer"; 

// PERBAIKAN DI SINI:
// Ganti mysql_connect jadi mysqli_connect
$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
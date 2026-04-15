<?php
$host     = "localhost";
$username = "root";
$password = "root"; // Default password MAMP biasanya adalah "root"
$database = "nama_database_anda"; // Silakan ganti dengan nama database Anda

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $username, $password, $database);

// Mengecek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
} else {
    // echo "Koneksi berhasil!"; // Anda bisa menghapus komentar baris ini untuk tes koneksi
}
?>
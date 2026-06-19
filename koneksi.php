<?php
// =============================================================================
// koneksi.php - Koneksi ke database MySQL (db_portofolio)
// =============================================================================

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_portofolio";

// Membuat koneksi ke database MySQL
$conn = mysqli_connect($host, $user, $pass, $db);

// Memeriksa apakah koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Pastikan karakter Indonesia (huruf, simbol, dll) tersimpan dengan benar
mysqli_set_charset($conn, "utf8mb4");
?>

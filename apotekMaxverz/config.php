<?php
// Konfigurasi koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db = "apotekMaxverz";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset ke utf8
mysqli_set_charset($conn, "utf8");
?>
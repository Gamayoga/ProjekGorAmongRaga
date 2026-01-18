<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "db_gor"; // ganti jika nama database kamu berbeda

// Membuat koneksi ke MySQL
$conn = mysqli_connect($servername, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

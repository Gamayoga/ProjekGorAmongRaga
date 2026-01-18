<?php
session_start();
include "../koneksi.php";

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

// Ambil ID jadwal dari URL
if (isset($_GET['id'])) {
    $id_jadwal = $_GET['id'];

    // Query hapus hanya untuk tabel jadwal
    $hapus = mysqli_query($conn, "DELETE FROM jadwal WHERE id_jadwal = '$id_jadwal'");

    if ($hapus) {
        echo "<script>alert('Jadwal berhasil dihapus!'); window.location='jadwal.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus jadwal! Mungkin jadwal ini sudah dipesan.'); window.location='jadwal.php';</script>";
    }
} else {
    header("Location: jadwal.php");
}
?>
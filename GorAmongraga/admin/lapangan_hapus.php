<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['admin'])) { exit; }

$id = $_GET['id'];

// Hapus jadwal terkait dulu (FK Constraint)
mysqli_query($conn, "DELETE FROM jadwal WHERE id_lapangan='$id'");

// Hapus lapangan
$hapus = mysqli_query($conn, "DELETE FROM lapangan WHERE id_lapangan='$id'");

if ($hapus) {
    echo "<script>alert('Lapangan berhasil dihapus!'); window.location='lapangan.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus lapangan!'); window.location='lapangan.php';</script>";
}
?>
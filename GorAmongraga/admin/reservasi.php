<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

include "../koneksi.php";

// Ambil semua reservasi
$reservasi = mysqli_query($conn, "
    SELECT r.*, p.nama_penyewa, p.no_hp,
           j.tanggal, j.jam_mulai, j.jam_selesai,
           l.nama_lapangan
    FROM reservasi r
    JOIN penyewa p ON r.id_penyewa = p.id_penyewa
    JOIN jadwal j ON r.id_jadwal = j.id_jadwal
    JOIN lapangan l ON j.id_lapangan = l.id_lapangan
    ORDER BY r.id_reservasi DESC
");

// Update status reservasi
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    mysqli_query($conn, "UPDATE reservasi SET status='$status' WHERE id_reservasi='$id'");

    // Jika status ditolak → jadwal kembali tersedia
    if ($status == "ditolak") {
        $jadwalId = mysqli_fetch_assoc(
            mysqli_query($conn, "SELECT id_jadwal FROM reservasi WHERE id_reservasi='$id'")
        )['id_jadwal'];

        mysqli_query($conn, "UPDATE jadwal SET status='tersedia' WHERE id_jadwal='$jadwalId'");
    }

    header("Location: reservasi.php");
    exit;
}

// Hapus reservasi
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM reservasi WHERE id_reservasi='$id'");
    header("Location: reservasi.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Reservasi</title>

<style>
body {
    font-family: Poppins, sans-serif;
    background: #eef2f5;
    margin: 0;
}
.container {
    width: 95%;
    max-width: 1100px;
    margin: 25px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
h2 { color: #0077cc; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
table th, table td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}
th {
    background: #0077cc;
    color: white;
}
.btn {
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
}
.btn-acc { background: #28a745; }
.btn-reject { background: #dc3545; }
.btn-del { background: #6c757d; }
.btn-view { background: #0077cc; }
</style>
</head>

<body>

<div class="container">
    <h2>Kelola Reservasi</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Penyewa</th>
            <th>Kontak</th>
            <th>Lapangan</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Status</th>
            <th>Bukti Bayar</th>
            <th>Aksi</th>
        </tr>

        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($reservasi)): ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_penyewa']; ?></td>
            <td><?= $row['no_hp']; ?></td>
            <td><?= $row['nama_lapangan']; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['jam_mulai'] . " - " . $row['jam_selesai']; ?></td>
            <td><b><?= $row['status']; ?></b></td>

            <td>
                <?php if ($row['bukti_bayar']): ?>
                    <a class="btn btn-view" href="../uploads/<?= $row['bukti_bayar']; ?>" target="_blank">Lihat</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>

            <td>
                <a class="btn btn-acc" href="reservasi.php?status=diterima&id=<?= $row['id_reservasi']; ?>">Terima</a>
                <a class="btn btn-reject" href="reservasi.php?status=ditolak&id=<?= $row['id_reservasi']; ?>">Tolak</a>
                <a class="btn btn-del" 
                   onclick="return confirm('Hapus reservasi ini?');"
                   href="reservasi.php?hapus=<?= $row['id_reservasi']; ?>">Hapus</a>
            </td>
        </tr>

        <?php endwhile; ?>
    </table>
</div>

</body>
</html>

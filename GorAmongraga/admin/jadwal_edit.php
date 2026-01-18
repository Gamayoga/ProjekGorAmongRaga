<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

include "../koneksi.php";

// Ambil ID jadwal dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil data jadwal berdasarkan ID
$jadwal = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM jadwal WHERE id_jadwal='$id'"
));

// Ambil daftar lapangan
$lapangan = mysqli_query($conn, "SELECT * FROM lapangan");

// Jika form disubmit
if (isset($_POST['update'])) {
    $id_lapangan = $_POST['id_lapangan'];
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $status = $_POST['status'];

    mysqli_query($conn,
        "UPDATE jadwal SET
            id_lapangan='$id_lapangan',
            tanggal='$tanggal',
            jam_mulai='$jam_mulai',
            jam_selesai='$jam_selesai',
            status='$status'
        WHERE id_jadwal='$id'"
    );

    header("Location: jadwal.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Jadwal</title>
<style>
body {
    font-family: Poppins, sans-serif;
    background: #eef2f5;
    margin: 0;
    padding: 0;
}
.container {
    width: 90%;
    max-width: 600px;
    margin: 30px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
label {
    display: block;
    margin-top: 15px;
    font-weight: 600;
}
input, select {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-top: 5px;
}
button {
    margin-top: 20px;
    padding: 10px;
    width: 100%;
    background: #0077cc;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}
button:hover {
    background: #005fa3;
}
a {
    display: block;
    text-align: center;
    margin-top: 15px;
    text-decoration: none;
    color: #0077cc;
}
</style>
</head>

<body>

<div class="container">
    <h2>Edit Jadwal</h2>

    <form method="POST">

        <label>Lapangan</label>
        <select name="id_lapangan" required>
            <?php while ($l = mysqli_fetch_assoc($lapangan)): ?>
                <option value="<?= $l['id_lapangan']; ?>"
                    <?= $l['id_lapangan'] == $jadwal['id_lapangan'] ? 'selected' : '' ?>>
                    <?= $l['nama_lapangan']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?= $jadwal['tanggal']; ?>" required>

        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai" value="<?= $jadwal['jam_mulai']; ?>" required>

        <label>Jam Selesai</label>
        <input type="time" name="jam_selesai" value="<?= $jadwal['jam_selesai']; ?>" required>

        <label>Status Jadwal</label>
        <select name="status">
            <option value="tersedia" <?= $jadwal['status'] == 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
            <option value="dipesan" <?= $jadwal['status'] == 'dipesan' ? 'selected' : '' ?>>Dipesan</option>
        </select>

        <button type="submit" name="update">Update Jadwal</button>
    </form>

    <a href="jadwal.php">← Kembali</a>
</div>

</body>
</html>

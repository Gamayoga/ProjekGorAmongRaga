<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

include "../koneksi.php";

// ========================================================
// SETUJUI REFUND
// ========================================================
if (isset($_GET['setujui'])) {
    $id = $_GET['setujui'];

    // Ambil id_jadwal
    $res = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT id_jadwal FROM reservasi WHERE id_reservasi='$id'"
    ));
    $id_jadwal = $res['id_jadwal'];

    // Update refund disetujui
    mysqli_query($conn,
        "UPDATE reservasi SET refund_status='disetujui', status='refund' 
         WHERE id_reservasi='$id'"
    );

    // Ubah jadwal menjadi tersedia
    mysqli_query($conn,
        "UPDATE jadwal SET status='tersedia' WHERE id_jadwal='$id_jadwal'"
    );

    header("Location: refund.php");
    exit;
}

// ========================================================
// TOLAK REFUND
// ========================================================
if (isset($_GET['tolak'])) {
    $id = $_GET['tolak'];

    // Update refund ditolak
    mysqli_query($conn,
        "UPDATE reservasi SET refund_status='ditolak' WHERE id_reservasi='$id'"
    );

    header("Location: refund.php");
    exit;
}

// ========================================================
// AMBIL DATA REFUND
// ========================================================
$query = mysqli_query($conn, "
    SELECT r.id_reservasi, r.refund_status, r.status,
           p.nama_penyewa, p.no_hp,
           l.nama_lapangan,
           j.tanggal, j.jam_mulai, j.jam_selesai
    FROM reservasi r
    JOIN penyewa p ON r.id_penyewa = p.id_penyewa
    JOIN jadwal j ON r.id_jadwal = j.id_jadwal
    JOIN lapangan l ON j.id_lapangan = l.id_lapangan
    WHERE r.status='diterima' OR r.refund_status IS NOT NULL
    ORDER BY r.id_reservasi DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Refund</title>

<style>
body { font-family: Poppins; background:#f2f2f2; margin:0; padding:0; }
.container { width:95%; max-width:1200px; margin:25px auto; }

h2 { color:#0077cc; }

table { width:100%; border-collapse: collapse; margin-top:20px; }
th, td { padding:12px; border:1px solid #ccc; text-align:center; }
th { background:#0077cc; color:white; }

.status-diajukan { color: orange; font-weight:bold; }
.status-disetujui { color: green; font-weight:bold; }
.status-ditolak { color: red; font-weight:bold; }

.btn { padding:6px 12px; border-radius:6px; text-decoration:none; color:white; font-weight:bold; }
.approve { background:#28a745; }
.reject { background:#dc3545; }
.disabled { background:#777; pointer-events:none; }

</style>
</head>
<body>

<div class="container">

<h2>Kelola Refund Reservasi</h2>

<table>
    <tr>
        <th>No</th>
        <th>Penyewa</th>
        <th>Lapangan</th>
        <th>Tanggal</th>
        <th>Waktu</th>
        <th>Status Refund</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($query)):

        // Tentukan warna status
        $class = "status-diajukan";
        if ($row['refund_status'] == 'disetujui') $class = "status-disetujui";
        if ($row['refund_status'] == 'ditolak') $class = "status-ditolak";

        // Tentukan tombol
        $tombol = "";

        if ($row['refund_status'] == "diajukan") {
            $tombol = "
                <a class='btn approve' href='refund.php?setujui={$row['id_reservasi']}'
                   onclick=\"return confirm('Setujui refund ini?')\">Setujui</a>
                <a class='btn reject' href='refund.php?tolak={$row['id_reservasi']}'
                   onclick=\"return confirm('Tolak refund ini?')\">Tolak</a>
            ";
        } else {
            $tombol = "<span class='btn disabled'> - </span>";
        }
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nama_penyewa']; ?><br><small><?= $row['no_hp']; ?></small></td>
        <td><?= $row['nama_lapangan']; ?></td>
        <td><?= $row['tanggal']; ?></td>
        <td><?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?></td>
        <td class="<?= $class; ?>"><?= $row['refund_status'] ?: 'Belum' ?></td>
        <td><?= $tombol; ?></td>
    </tr>

    <?php endwhile; ?>

</table>

</div>

</body>
</html>

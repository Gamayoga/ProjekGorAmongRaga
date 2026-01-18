<?php
include "../koneksi.php";
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login_admin.php");
    exit;
}

// === AKSI ADMIN UNTUK REFUND ===
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];

    if ($aksi == 'setuju') {
        // ubah status refund di reservasi
        $updateRefund = mysqli_query($conn, "UPDATE reservasi SET refund_status='disetujui', status='dibatalkan' WHERE id_reservasi='$id'");

        if (!$updateRefund) {
            die("❌ Gagal memperbarui reservasi: " . mysqli_error($conn));
        }

        // ambil id_jadwal dari reservasi ini
        $getJadwal = mysqli_query($conn, "SELECT id_jadwal FROM reservasi WHERE id_reservasi='$id'");
        $jadwal = mysqli_fetch_assoc($getJadwal);

        // pastikan data ditemukan
        if ($jadwal && isset($jadwal['id_jadwal'])) {
            $id_jadwal = $jadwal['id_jadwal'];

            // ubah jadwal jadi tersedia lagi
            $updateJadwal = mysqli_query($conn, "UPDATE jadwal SET status='tersedia' WHERE id_jadwal='$id_jadwal'");
            if (!$updateJadwal) {
                die("❌ Gagal memperbarui jadwal: " . mysqli_error($conn));
            }

            echo "<script>alert('✅ Refund disetujui! Jadwal sudah tersedia kembali.'); window.location='admin_refund.php';</script>";
            exit;
        } else {
            echo "<script>alert('❌ Jadwal tidak ditemukan.'); window.location='admin_refund.php';</script>";
            exit;
        }

    } elseif ($aksi == 'tolak') {
        mysqli_query($conn, "UPDATE reservasi SET refund_status='ditolak' WHERE id_reservasi='$id'");
        echo "<script>alert('❌ Refund ditolak.'); window.location='admin_refund.php';</script>";
        exit;
    }
}

// === AMBIL DATA REFUND YANG DIAJUKAN ===
$query = mysqli_query($conn, "
    SELECT 
        r.id_reservasi, r.refund_status, r.status,
        p.nama_penyewa, p.no_hp,
        l.nama_lapangan,
        j.tanggal, j.jam_mulai, j.jam_selesai
    FROM reservasi r
    JOIN penyewa p ON r.id_penyewa = p.id_penyewa
    JOIN jadwal j ON r.id_jadwal = j.id_jadwal
    JOIN lapangan l ON j.id_lapangan = l.id_lapangan
    WHERE r.refund_status IS NOT NULL
    ORDER BY r.id_reservasi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Kelola Refund</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #0d0d0d;
  color: #eaeaea;
  margin: 0;
  padding: 0;
}
header {
  background-color: #1e90ff;
  color: white;
  padding: 20px;
  text-align: center;
}
.container {
  width: 90%;
  max-width: 1000px;
  margin: 30px auto;
  background: #111;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.5);
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}
th, td {
  padding: 12px;
  text-align: center;
  border: 1px solid #333;
}
th {
  background-color: #1e90ff;
  color: white;
}
tr:nth-child(even) {
  background-color: #1a1a1a;
}
tr:hover {
  background-color: #222;
}
a.btn {
  padding: 6px 12px;
  border-radius: 6px;
  text-decoration: none;
  color: white;
  margin: 2px;
  display: inline-block;
  transition: background 0.3s ease;
}
.btn-setuju { background-color: #28a745; }
.btn-tolak { background-color: #dc3545; }
.btn-setuju:hover { background-color: #218838; }
.btn-tolak:hover { background-color: #c82333; }

.status {
  font-weight: bold;
  text-transform: capitalize;
}
.diajukan { color: #ffc107; }
.disetujui { color: #28a745; }
.ditolak { color: #dc3545; }

.navbar {
  background-color: #1e1e1e;
  padding: 15px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.navbar h1 {
  font-size: 22px;
  color: #1e90ff;
  margin: 0;
}
.navbar a {
  color: #eaeaea;
  text-decoration: none;
  font-weight: 500;
  background: #1e90ff;
  padding: 6px 12px;
  border-radius: 6px;
  transition: 0.3s;
}
.navbar a:hover {
  background: #0077cc;
}
</style>
</head>
<body>

<div class="navbar">
  <h1>GOR Among Raga - Admin Refund</h1>
  <a href="admin.php">⬅ Kembali ke Admin</a>
</div>

<header>
  <h2>Manajemen Refund Penyewa</h2>
</header>

<div class="container">
  <table>
    <tr>
      <th>No</th>
      <th>Nama Penyewa</th>
      <th>No HP</th>
      <th>Lapangan</th>
      <th>Tanggal</th>
      <th>Jam</th>
      <th>Status Refund</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            $aksiBtn = ($row['refund_status'] == 'diajukan')
                ? "<a href='?aksi=setuju&id={$row['id_reservasi']}' class='btn btn-setuju'>Setujui</a>
                   <a href='?aksi=tolak&id={$row['id_reservasi']}' class='btn btn-tolak'>Tolak</a>"
                : "-";

            echo "
            <tr>
              <td>{$no}</td>
              <td>{$row['nama_penyewa']}</td>
              <td>{$row['no_hp']}</td>
              <td>{$row['nama_lapangan']}</td>
              <td>{$row['tanggal']}</td>
              <td>{$row['jam_mulai']} - {$row['jam_selesai']}</td>
              <td class='status {$row['refund_status']}'>{$row['refund_status']}</td>
              <td>$aksiBtn</td>
            </tr>";
            $no++;
        }
    } else {
        echo "<tr><td colspan='8'>Belum ada permintaan refund.</td></tr>";
    }
    ?>
  </table>
</div>

</body>
</html>

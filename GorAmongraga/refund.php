<?php
include "koneksi.php";

// Ambil semua reservasi yang statusnya "diterima"
$query = mysqli_query($conn, "
    SELECT 
        r.id_reservasi, r.refund_status, 
        p.nama_penyewa,
        l.nama_lapangan,
        j.tanggal, j.jam_mulai, j.jam_selesai
    FROM reservasi r
    JOIN penyewa p ON r.id_penyewa = p.id_penyewa
    JOIN jadwal j ON r.id_jadwal = j.id_jadwal
    JOIN lapangan l ON j.id_lapangan = l.id_lapangan
    WHERE r.status = 'diterima'
    ORDER BY r.id_reservasi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Reservasi Diterima - Ajukan Refund</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #eef2f5;
  margin: 0;
  padding: 0;
}

/* Header */
header {
  background-color: #0077cc;
  color: white;
  padding: 20px;
  text-align: center;
  font-size: 20px;
  font-weight: 600;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

/* Container */
.container {
  width: 90%;
  max-width: 1000px;
  margin: 30px auto;
  background: white;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

/* Tabel */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

th, td {
  padding: 12px 14px;
  text-align: center;
  border: 1px solid #ddd;
  font-size: 15px;
}

th {
  background-color: #0077cc;
  color: white;
  text-transform: uppercase;
}

tr:nth-child(even) {
  background-color: #f9f9f9;
}

tr:hover {
  background-color: #e6f3ff;
}

/* Tombol Refund */
.btn-refund {
  display: inline-block;
  background-color: #0077cc;
  color: white;
  padding: 8px 14px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}

.btn-refund:hover {
  background-color: #005fa3;
}

/* Status warna */
.status-belum {
  color: #999;
  font-style: italic;
}
.status-diajukan {
  color: #ff9800;
  font-weight: 600;
}
.status-disetujui {
  color: #4caf50;
  font-weight: 600;
}
.status-ditolak {
  color: #f44336;
  font-weight: 600;
}

/* Tombol kembali */
.back-btn {
  display: inline-block;
  margin-top: 20px;
  background-color: #0077cc;
  color: white;
  text-decoration: none;
  padding: 10px 16px;
  border-radius: 8px;
  font-weight: 500;
}

.back-btn:hover {
  background-color: #005fa3;
}
</style>
</head>

<body>

<header>
  Daftar Reservasi Diterima - Ajukan Refund
</header>

<div class="container">
  <table>
    <tr>
      <th>No</th>
      <th>Nama Penyewa</th>
      <th>Lapangan</th>
      <th>Tanggal</th>
      <th>Waktu</th>
      <th>Status Refund</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            $statusText = "Belum diajukan";
            $statusClass = "status-belum";

            if ($row['refund_status'] == "diajukan") {
                $statusText = "Diajukan";
                $statusClass = "status-diajukan";
            } elseif ($row['refund_status'] == "disetujui") {
                $statusText = "Disetujui";
                $statusClass = "status-disetujui";
            } elseif ($row['refund_status'] == "ditolak") {
                $statusText = "Ditolak";
                $statusClass = "status-ditolak";
            }

            // Tombol hanya muncul jika belum atau sedang diajukan
            $btn = ($row['refund_status'] == null || $row['refund_status'] == "diajukan")
                ? "<a href='refund_ajukan.php?id={$row['id_reservasi']}' class='btn-refund'>Ajukan Refund</a>"
                : "-";

            echo "
            <tr>
                <td>{$no}</td>
                <td>{$row['nama_penyewa']}</td>
                <td>{$row['nama_lapangan']}</td>
                <td>{$row['tanggal']}</td>
                <td>{$row['jam_mulai']} - {$row['jam_selesai']}</td>
                <td class='{$statusClass}'>{$statusText}</td>
                <td>{$btn}</td>
            </tr>";
            $no++;
        }
    } else {
        echo "<tr><td colspan='7'>Belum ada reservasi yang diterima.</td></tr>";
    }
    ?>
  </table>

  <a href="index.php" class="back-btn">← Kembali ke Home</a>
</div>

</body>
</html>

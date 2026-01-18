<?php
include "koneksi.php";

// Ambil ID lapangan dari URL
$id_lapangan = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil data lapangan
$queryLapangan = mysqli_query($conn, "SELECT * FROM lapangan WHERE id_lapangan='$id_lapangan'");
$dataLapangan = mysqli_fetch_assoc($queryLapangan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Lapangan - <?= $dataLapangan['nama_lapangan']; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f5;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #0077cc;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            width: 90%;
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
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
            background-color: #0077cc;
            color: white;
        }
        .tersedia {
            background-color: #d4edda;
            color: #155724;
        }
        .dipesan {
            background-color: #f8d7da;
            color: #721c24;
        }
        .btn {
            background-color: #0077cc;
            color: white;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 500;
        }
        .btn:hover {
            background-color: #005fa3;
        }
        .btn-refund {
            background-color: #dc3545;
        }
        .btn-refund:hover {
            background-color: #a71d2a;
        }
        a.kembali {
            display: inline-block;
            margin-top: 15px;
            color: #0077cc;
            text-decoration: none;
        }
        .status-refund {
            font-weight: bold;
        }
        .pending { color: orange; }
        .approved { color: green; }
        .rejected { color: red; }
    </style>
</head>
<body>

<header>
    <h2>Jadwal Lapangan: <?= $dataLapangan['nama_lapangan']; ?></h2>
</header>

<div class="container">
    <p><strong>Harga Sewa:</strong> Rp <?= number_format($dataLapangan['harga_per_jam'], 0, ',', '.'); ?> / jam</p>
    <p><strong>Deskripsi:</strong> <?= $dataLapangan['deskripsi']; ?></p>

    <h3>Daftar Jadwal Ketersediaan</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $queryJadwal = mysqli_query($conn, "SELECT * FROM jadwal WHERE id_lapangan='$id_lapangan' ORDER BY tanggal, jam_mulai ASC");

        if (mysqli_num_rows($queryJadwal) > 0) {
            while ($jadwal = mysqli_fetch_assoc($queryJadwal)) {

                $statusClass = ($jadwal['status'] == 'tersedia') ? 'tersedia' : 'dipesan';

                // Kalau jadwal sudah tersedia, langsung bisa dipesan lagi
                if ($jadwal['status'] == 'tersedia') {
                    $btn = "<a href='reservasi.php?id_jadwal={$jadwal['id_jadwal']}' class='btn'>Pesan Sekarang</a>";

                // Kalau masih dipesan, cek status refund-nya
                } else {
                    $cekRefund = mysqli_query($conn, "
                        SELECT refund_status 
                        FROM reservasi 
                        WHERE id_jadwal='{$jadwal['id_jadwal']}'
                        ORDER BY id_reservasi DESC LIMIT 1
                    ");
                    $refund = mysqli_fetch_assoc($cekRefund);

                    if ($refund && $refund['refund_status'] == 'diajukan') {
                        $btn = "<span class='status-refund pending'>Menunggu Refund</span>";

                    } elseif ($refund && $refund['refund_status'] == 'disetujui') {
                        // Jika refund disetujui, ubah jadwal jadi tersedia dan tampilkan tombol pesan
                        mysqli_query($conn, "UPDATE jadwal SET status='tersedia' WHERE id_jadwal='{$jadwal['id_jadwal']}'");
                        $jadwal['status'] = 'tersedia';
                        $statusClass = 'tersedia';
                        $btn = "<a href='reservasi.php?id_jadwal={$jadwal['id_jadwal']}' class='btn'>Pesan Sekarang</a>";

                    } elseif ($refund && $refund['refund_status'] == 'ditolak') {
                        $btn = "<span class='status-refund rejected'>Refund Ditolak</span>";

                    } else {
                        $btn = "<a href='refund.php?id_jadwal={$jadwal['id_jadwal']}' class='btn btn-refund'>Ajukan Refund</a>";
                    }
                }

                echo "
                <tr class='$statusClass'>
                    <td>{$no}</td>
                    <td>{$jadwal['tanggal']}</td>
                    <td>{$jadwal['jam_mulai']} - {$jadwal['jam_selesai']}</td>
                    <td>{$jadwal['status']}</td>
                    <td>$btn</td>
                </tr>";

                $no++;
            }
        } else {
            echo "<tr><td colspan='5'>Belum ada jadwal untuk lapangan ini.</td></tr>";
        }
        ?>
    </table>

    <a href="index.php" class="kembali">← Kembali ke Daftar Lapangan</a>
</div>

</body>
</html>

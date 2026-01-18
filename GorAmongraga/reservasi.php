<?php
include "koneksi.php";

// ambil id_jadwal dari URL
$id_jadwal = isset($_GET['id_jadwal']) ? $_GET['id_jadwal'] : 0;

// ambil detail jadwal
$query = mysqli_query($conn, "SELECT j.*, l.nama_lapangan 
                              FROM jadwal j 
                              JOIN lapangan l ON j.id_lapangan = l.id_lapangan
                              WHERE j.id_jadwal = '$id_jadwal'");
$jadwal = mysqli_fetch_assoc($query);

// jika form dikirim
if (isset($_POST['submit'])) {
    $nama_penyewa = $_POST['nama_penyewa'];
    $no_hp = $_POST['no_hp'];
    $id_jadwal = $_POST['id_jadwal'];

    // upload bukti bayar
    $bukti = $_FILES['bukti_bayar']['name'];
    $tmp = $_FILES['bukti_bayar']['tmp_name'];
    $folder = "uploads/";
    if (!is_dir($folder)) mkdir($folder);
    move_uploaded_file($tmp, $folder . $bukti);

    // simpan ke tabel penyewa
    mysqli_query($conn, "INSERT INTO penyewa (nama_penyewa, no_hp) VALUES ('$nama_penyewa', '$no_hp')");
    $id_penyewa = mysqli_insert_id($conn);

    // simpan ke tabel reservasi
    mysqli_query($conn, "INSERT INTO reservasi (id_penyewa, id_jadwal, bukti_bayar) 
                         VALUES ('$id_penyewa', '$id_jadwal', '$bukti')");

    // ubah status jadwal jadi 'dipesan'
    mysqli_query($conn, "UPDATE jadwal SET status='dipesan' WHERE id_jadwal='$id_jadwal'");

    echo "<script>alert('Pemesanan berhasil dikirim!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Reservasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f5;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 600px;
            background: white;
            margin: 40px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #0077cc;
        }
        label {
            display: block;
            margin-top: 15px;
            color: #333;
        }
        input[type="text"], input[type="file"] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #005fa3;
        }
        a {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #0077cc;
            text-decoration: none;
        }
    </style>
</head>
<body>






<div class="container">
    <h2>Form Reservasi</h2>
    <div class="pembayaran" style="background:#f1f1f1; padding:15px; border-radius:8px; margin-bottom:20px;"> <h3 style="color:#0077cc; margin-top:0;">💳 Informasi Pembayaran</h3> <p style="color:#333; line-height:1.6;"> Silakan lakukan pembayaran terlebih dahulu ke salah satu rekening berikut:<br><br> 🏦 <b>Bank BRI:</b> 2190 1785 3001 a.n. <b>GOR Among Raga</b><br> 📱 <b>DANA / OVO:</b> 0812-6635-1209<br><br> Setelah melakukan pembayaran, unggah bukti transfer di bawah ini. </p> </div>

    <p><strong>Lapangan:</strong> <?= $jadwal['nama_lapangan']; ?></p>
    <p><strong>Tanggal:</strong> <?= $jadwal['tanggal']; ?></p>
    <p><strong>Waktu:</strong> <?= $jadwal['jam_mulai']; ?> - <?= $jadwal['jam_selesai']; ?></p>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_jadwal" value="<?= $jadwal['id_jadwal']; ?>">

        <label>Nama Penyewa</label>
        <input type="text" name="nama_penyewa" required>


        <label>No. HP</label>
        <input type="text" name="no_hp" required>

        <label>Upload Bukti Pembayaran</label>
        <input type="file" name="bukti_bayar" accept="image/*" required>

        <button type="submit" name="submit">Kirim Pemesanan</button>
    </form>

    <a href="jadwal.php?id=<?= $jadwal['id_lapangan']; ?>">← Kembali ke Jadwal</a>
</div>

</body>
</html>

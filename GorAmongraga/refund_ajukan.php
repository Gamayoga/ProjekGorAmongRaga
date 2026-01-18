<?php
include "koneksi.php";

// Ambil ID reservasi dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Pastikan data reservasi ada
$query = mysqli_query($conn, "SELECT * FROM reservasi WHERE id_reservasi='$id'");
if (mysqli_num_rows($query) == 0) {
    die("<script>alert('Data tidak ditemukan!'); window.location='refund.php';</script>");
}

$data = mysqli_fetch_assoc($query);

// Jika tombol diklik
if (isset($_POST['ajukan'])) {
    mysqli_query($conn, "UPDATE reservasi SET refund_status='diajukan' WHERE id_reservasi='$id'");
    echo "<script>alert('Refund telah diajukan dan menunggu konfirmasi admin.'); window.location='refund.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ajukan Refund</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #eef2f5;
  margin: 0;
  padding: 0;
}

.container {
  width: 90%;
  max-width: 600px;
  background: white;
  margin: 50px auto;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

h2 {
  text-align: center;
  color: #0077cc;
  margin-bottom: 20px;
}

p {
  color: #333;
  font-size: 16px;
  line-height: 1.6;
}

button {
  background-color: #0077cc;
  color: white;
  padding: 10px 16px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  width: 100%;
  cursor: pointer;
}

button:hover {
  background-color: #005fa3;
}

a {
  display: block;
  margin-top: 20px;
  text-align: center;
  color: #0077cc;
  text-decoration: none;
}
</style>
</head>

<body>

<div class="container">
  <h2>Konfirmasi Pengajuan Refund</h2>
  
  <p><strong>ID Reservasi:</strong> <?= $data['id_reservasi']; ?></p>
  <p>Anda akan mengajukan refund untuk reservasi ini. 
  Setelah diajukan, admin akan meninjau permintaan Anda dan memutuskan apakah refund disetujui atau ditolak.</p>
  
  <form method="POST">
    <button type="submit" name="ajukan">Ajukan Refund Sekarang</button>
  </form>

  <a href="refund.php">← Kembali</a>
</div>

</body>
</html>

<?php
session_start();
include "../koneksi.php";
if (!isset($_SESSION['admin'])) { header("Location: login_admin.php"); exit; }

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    mysqli_query($conn, "INSERT INTO lapangan (nama_lapangan, harga_per_jam, deskripsi) VALUES ('$nama', '$harga', '$deskripsi')");
    echo "<script>alert('Lapangan berhasil ditambahkan!'); window.location='lapangan.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Lapangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Tambah Lapangan</h2>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lapangan</label>
                <input type="text" name="nama" class="w-full border p-2.5 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Contoh: Lapangan A (Vinyl)" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Harga per Jam (Rp)</label>
                <input type="number" name="harga" class="w-full border p-2.5 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Contoh: 50000" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi Lapangan</label>
                <textarea name="deskripsi" rows="4" class="w-full border p-2.5 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Jelaskan kondisi lapangan..." required></textarea>
            </div>
            <button type="submit" name="simpan" class="w-full bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-700 transition shadow-lg">Simpan Lapangan</button>
            <a href="lapangan.php" class="block text-center text-gray-500 text-sm font-medium hover:text-blue-600 italic">Batal dan Kembali</a>
        </form>
    </div>
</body>
</html>
<?php
session_start();
include "../koneksi.php";
if (!isset($_SESSION['admin'])) { header("Location: login_admin.php"); exit; }

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM lapangan WHERE id_lapangan='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    mysqli_query($conn, "UPDATE lapangan SET nama_lapangan='$nama', harga_per_jam='$harga', deskripsi='$deskripsi' WHERE id_lapangan='$id'");
    echo "<script>alert('Data lapangan berhasil diperbarui!'); window.location='lapangan.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Lapangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Edit Data Lapangan</h2>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lapangan</label>
                <input type="text" name="nama" value="<?= $data['nama_lapangan'] ?>" class="w-full border p-2.5 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Harga per Jam (Rp)</label>
                <input type="number" name="harga" value="<?= $data['harga_per_jam'] ?>" class="w-full border p-2.5 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="w-full border p-2.5 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required><?= $data['deskripsi'] ?></textarea>
            </div>
            <button type="submit" name="update" class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 shadow-lg">Update Data</button>
            <a href="lapangan.php" class="block text-center text-gray-400 text-sm mt-4 italic underline">Kembali</a>
        </form>
    </div>
</body>
</html>
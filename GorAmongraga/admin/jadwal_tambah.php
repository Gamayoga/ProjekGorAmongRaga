<?php
session_start();
include "../koneksi.php";
if (!isset($_SESSION['admin'])) { header("Location: login_admin.php"); exit; }

$lapangan = mysqli_query($conn, "SELECT * FROM lapangan");

if (isset($_POST['submit'])) {
    $id_lapangan = $_POST['id_lapangan'];
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    // Ambil harga otomatis dari tabel lapangan jika ada, atau set manual
    $query = "INSERT INTO jadwal (id_lapangan, tanggal, jam_mulai, jam_selesai, status) VALUES ('$id_lapangan', '$tanggal', '$jam_mulai', '$jam_selesai', 'tersedia')";
    mysqli_query($conn, $query);
    header("Location: jadwal.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jadwal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-lg font-sans">
        <h2 class="text-2xl font-bold mb-6 text-blue-600 text-center">Tambah Jadwal Baru</h2>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700">Pilih Lapangan</label>
                <select name="id_lapangan" class="w-full border p-2 rounded-lg mt-1" required>
                    <?php while($row = mysqli_fetch_assoc($lapangan)): ?>
                        <option value="<?= $row['id_lapangan'] ?>"><?= $row['nama_lapangan'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700">Tanggal</label>
                <input type="date" name="tanggal" class="w-full border p-2 rounded-lg mt-1" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="w-full border p-2 rounded-lg mt-1" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="w-full border p-2 rounded-lg mt-1" required>
                </div>
            </div>
            <button type="submit" name="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition">Simpan Jadwal</button>
            <a href="jadwal.php" class="block text-center text-gray-500 text-sm mt-4 italic">Batal dan Kembali</a>
        </form>
    </div>
</body>
</html>
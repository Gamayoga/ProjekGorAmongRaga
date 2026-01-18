<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

$query = mysqli_query($conn, "SELECT j.*, l.nama_lapangan FROM jadwal j JOIN lapangan l ON j.id_lapangan = l.id_lapangan ORDER BY j.tanggal ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Jadwal - Among Raga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <a href="admin_dashboard.php" class="text-blue-600 font-bold mb-2 inline-block"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <h1 class="text-3xl font-extrabold text-gray-800">Kelola Jadwal</h1>
            </div>
            <a href="jadwal_tambah.php" class="bg-green-600 text-white px-5 py-2 rounded-lg shadow hover:bg-green-700 transition">
                <i class="fas fa-plus mr-2"></i> Tambah Jadwal
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-800 text-white">
                    <tr>
                        <th class="p-4 text-center">No</th>
                        <th class="p-4">Lapangan</th>
                        <th class="p-4">Waktu</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php $no=1; while($row = mysqli_fetch_assoc($query)): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 text-center"><?= $no++; ?></td>
                        <td class="p-4 font-bold text-gray-700"><?= $row['nama_lapangan']; ?></td>
                        <td class="p-4">
                            <span class="block text-sm font-semibold"><?= $row['tanggal']; ?></span>
                            <span class="text-xs text-blue-600 italic"><?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?></span>
                        </td>
                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase <?= $row['status'] == 'tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                <?= $row['status']; ?>
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex justify-center gap-4 text-lg">
                                <a href="jadwal_edit.php?id=<?= $row['id_jadwal']; ?>" class="text-blue-500 hover:text-blue-700"><i class="fas fa-edit"></i></a>
                                <a href="jadwal_hapus.php?id=<?= $row['id_jadwal']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Hapus jadwal ini?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
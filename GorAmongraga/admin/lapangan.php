<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM lapangan ORDER BY id_lapangan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Lapangan - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <a href="admin_dashboard.php" class="text-blue-600 font-bold flex items-center gap-2 mb-2"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <h1 class="text-3xl font-extrabold text-gray-800">Manajemen Lapangan</h1>
            </div>
            <a href="lapangan_tambah.php" class="bg-green-600 text-white px-6 py-2 rounded-xl shadow hover:bg-green-700 transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Lapangan
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">
            <table class="w-full text-left">
                <thead class="bg-slate-800 text-white text-sm uppercase tracking-wider">
                    <tr>
                        <th class="p-4 text-center">ID</th>
                        <th class="p-4">Nama Lapangan</th>
                        <th class="p-4">Harga / Jam</th>
                        <th class="p-4 w-1/3">Deskripsi</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 text-center text-gray-500 font-mono"><?= $row['id_lapangan']; ?></td>
                        <td class="p-4 font-bold text-gray-800"><?= $row['nama_lapangan']; ?></td>
                        <td class="p-4 font-semibold text-blue-600">Rp <?= number_format($row['harga_per_jam'],0,',','.'); ?></td>
                        <td class="p-4 text-sm text-gray-600 leading-relaxed"><?= $row['deskripsi']; ?></td>
                        <td class="p-4">
                            <div class="flex justify-center gap-3">
                                <a href="lapangan_edit.php?id=<?= $row['id_lapangan']; ?>" class="bg-amber-100 text-amber-600 p-2 rounded-lg hover:bg-amber-600 hover:text-white transition shadow-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="lapangan_hapus.php?id=<?= $row['id_lapangan']; ?>" 
                                   class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-600 hover:text-white transition shadow-sm" 
                                   onclick="return confirm('Menghapus lapangan akan menghapus semua jadwal terkait. Lanjutkan?')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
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
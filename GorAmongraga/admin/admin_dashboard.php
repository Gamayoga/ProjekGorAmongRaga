<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

// Algoritma hitung data (Tidak ada yang dihapus)
$lapangan   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM lapangan"))['total'];
$jadwal     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM jadwal"))['total'];
$reservasi  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM reservasi"))['total'];
$refund     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM reservasi WHERE refund_status='diajukan'"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - GOR Among Raga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans antialiased">

<div class="flex min-h-screen">
    <aside class="w-64 bg-slate-800 text-white flex-shrink-0 hidden md:flex flex-col">
        <div class="p-6 text-2xl font-bold text-blue-400 border-b border-slate-700">
            Among Raga
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="admin_dashboard.php" class="flex items-center p-3 bg-blue-600 rounded-lg text-white">
                <i class="fas fa-home mr-3"></i> Dashboard
            </a>
            <a href="admin.php" class="flex items-center p-3 hover:bg-slate-700 rounded-lg transition">
                <i class="fas fa-calendar-check mr-3"></i> Data Reservasi
            </a>
            <a href="jadwal.php" class="flex items-center p-3 hover:bg-slate-700 rounded-lg transition">
                <i class="fas fa-clock mr-3"></i> Kelola Jadwal
            </a>
            <a href="admin_refund.php" class="flex items-center p-3 hover:bg-slate-700 rounded-lg transition">
                <i class="fas fa-money-bill-wave mr-3"></i> Kelola Refund
            </a>
        </nav>
        <div class="p-4 border-t border-slate-700">
            <a href="logout.php" class="flex items-center p-3 text-red-400 hover:bg-red-500 hover:text-white rounded-lg transition">
                <i class="fas fa-sign-out-alt mr-3"></i> Logout
            </a>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto">
        <header class="bg-white shadow-sm p-6 flex justify-between items-center">
            <h1 class="text-2xl font-semibold text-gray-800">Admin Overview</h1>
            <span class="text-gray-500"><?php echo date('l, d F Y'); ?></span>
        </header>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500 transition hover:shadow-md">
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Lapangan</p>
                    <p class="text-3xl font-bold text-gray-800"><?= $lapangan; ?></p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500 transition hover:shadow-md">
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Jadwal</p>
                    <p class="text-3xl font-bold text-gray-800"><?= $jadwal; ?></p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500 transition hover:shadow-md">
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Reservasi</p>
                    <p class="text-3xl font-bold text-gray-800"><?= $reservasi; ?></p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-500 transition hover:shadow-md">
                    <p class="text-sm font-medium text-gray-500 uppercase">Refund Pending</p>
                    <p class="text-3xl font-bold text-gray-800"><?= $refund; ?></p>
                </div>
            </div>

            <div class="bg-blue-600 rounded-2xl p-8 text-white shadow-lg">
                <h2 class="text-2xl font-bold mb-2">Halo, Administrator!</h2>
                <p class="opacity-90">Gunakan menu di samping untuk memantau aktivitas GOR hari ini.</p>
            </div>
        </div>
    </main>
</div>

</body>
</html>
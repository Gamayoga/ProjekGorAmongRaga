<?php
session_start();
include "../koneksi.php"; 

if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

// LOGIKA AKSI (Terima, Tolak, Hapus)
if (isset($_GET['id']) && isset($_GET['aksi'])) {
    $id_verif = $_GET['id'];
    $aksi = $_GET['aksi'];
    
    if ($aksi == 'terima') {
        mysqli_query($conn, "UPDATE reservasi SET status = 'diterima' WHERE id_reservasi = '$id_verif'");
    } elseif ($aksi == 'tolak') {
        mysqli_query($conn, "UPDATE reservasi SET status = 'ditolak' WHERE id_reservasi = '$id_verif'");
    } elseif ($aksi == 'hapus') {
        mysqli_query($conn, "DELETE FROM reservasi WHERE id_reservasi = '$id_verif'");
    }
    echo "<script>window.location='admin.php';</script>";
}

// Query Data (Disesuaikan dengan Nama Kolom Database Anda)
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';
$query = "SELECT r.*, p.nama_penyewa, p.no_hp, l.nama_lapangan, j.tanggal, j.jam_mulai, j.jam_selesai 
          FROM reservasi r
          JOIN penyewa p ON r.id_penyewa = p.id_penyewa
          JOIN jadwal j ON r.id_jadwal = j.id_jadwal
          JOIN lapangan l ON j.id_lapangan = l.id_lapangan";

if ($filter_status != '') {
    $query .= " WHERE r.status = '$filter_status'";
}
$query .= " ORDER BY r.id_reservasi DESC";
$reservasi = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Reservasi - Among Raga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen p-4 md:p-8">

    <div class="max-w-7xl mx-auto">
        <div class="mb-6 flex justify-between items-center">
            <a href="admin_dashboard.php" class="inline-flex items-center bg-white border px-4 py-2 rounded-lg shadow-sm text-blue-600 font-bold hover:bg-blue-50 transition">
                <i class="fas fa-arrow-left mr-2"></i> Dashboard
            </a>
            <h1 class="text-2xl font-bold text-gray-800 uppercase">Data Reservasi</h1>
        </div>

        <div class="bg-white rounded-xl shadow-xl overflow-hidden border border-gray-200">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-800 text-white text-xs uppercase tracking-widest">
                    <tr>
                        <th class="p-4">Penyewa</th>
                        <th class="p-4">Lapangan</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Bukti Pembayaran</th>
                        <th class="p-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php while ($row = mysqli_fetch_assoc($reservasi)): ?>
                    <tr class="hover:bg-blue-50/50">
                        <td class="p-4">
                            <div class="font-bold"><?= $row['nama_penyewa']; ?></div>
                            <div class="text-xs text-blue-500"><?= $row['no_hp']; ?></div>
                        </td>
                        <td class="p-4 text-sm">
                            <div class="font-semibold"><?= $row['nama_lapangan']; ?></div>
                            <div class="text-[10px] text-gray-400"><?= $row['tanggal']; ?> | <?= $row['jam_mulai']; ?></div>
                        </td>
                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase border <?= $row['status'] == 'diterima' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' ?>">
                                <?= $row['status'] ?: 'menunggu' ?>
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <?php 
                            // PERBAIKAN: Menggunakan 'bukti_bayar' sesuai struktur database Anda
                            $file_bukti = $row['bukti_bayar']; 
                            $path_nyata = "../uploads/" . $file_bukti;

                            if (!empty($file_bukti)) {
                                if (file_exists($path_nyata)) {
                                    echo '<a href="'.$path_nyata.'" target="_blank">
                                            <img src="'.$path_nyata.'" class="w-16 h-16 object-cover rounded-lg border-2 border-white shadow mx-auto">
                                          </a>';
                                } else {
                                    echo '<div class="text-[9px] text-red-600 bg-red-50 p-1 rounded border border-red-200">
                                            <i class="fas fa-exclamation-triangle"></i> File tidak ada di folder:<br>
                                            /uploads/'.$file_bukti.'
                                          </div>';
                                }
                            } else {
                                echo '<span class="text-gray-400 text-[10px] italic font-bold">BELUM UPLOAD</span>';
                            }
                            ?>
                        </td>
                        <td class="p-4">
                            <div class="flex justify-center gap-3 text-lg">
                                <a href="admin.php?id=<?= $row['id_reservasi']; ?>&aksi=terima" class="text-green-600 hover:text-green-800" title="Terima"><i class="fas fa-check-circle"></i></a>
                                <a href="admin.php?id=<?= $row['id_reservasi']; ?>&aksi=tolak" class="text-amber-600 hover:text-amber-800" title="Tolak"><i class="fas fa-times-circle"></i></a>
                                <a href="admin.php?id=<?= $row['id_reservasi']; ?>&aksi=hapus" class="text-red-500 hover:text-red-700" onclick="return confirm('Hapus data ini?')" title="Hapus"><i class="fas fa-trash-alt text-sm"></i></a>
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
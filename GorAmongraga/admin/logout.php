<?php
session_start();

// Hapus semua data session admin
session_unset();
session_destroy();

// Redirect kembali ke halaman login admin
header("Location: ../index.php");
exit;
?>

<?php
include "../koneksi.php";

// buat hash baru
$new = password_hash("admin123", PASSWORD_BCRYPT);

// update admin
mysqli_query($conn, "UPDATE admin SET password='$new' WHERE username='admin'");

echo "Password admin berhasil direset ke: admin123";
?>

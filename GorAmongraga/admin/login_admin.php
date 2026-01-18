<?php
session_start();
include "../koneksi.php";

// Jika admin sudah login, langsung redirect ke dashboard
if (isset($_SESSION['admin'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepared statement untuk menghindari SQL Injection
    $query = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ?");
    mysqli_stmt_bind_param($query, "s", $username);
    mysqli_stmt_execute($query);
    $result = mysqli_stmt_get_result($query);

    if ($row = mysqli_fetch_assoc($result)) {

        // Cek kecocokan password dengan bcrypt
        if (password_verify($password, $row['password'])) {

            // Simpan session
            $_SESSION['admin'] = $row['username'];
            $_SESSION['id_admin'] = $row['id_admin'];

            // Redirect ke dashboard
            header("Location: admin_dashboard.php");
            exit;

        } else {
            $error = "⚠ Password salah!";
        }

    } else {
        $error = "⚠ Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin - GOR Among Raga</title>

<style>
body {
  font-family: Poppins, Arial;
  background: linear-gradient(135deg, #0d0d0d, #1a1a1a);
  color: white;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  margin: 0;
}

.form-box {
  width: 350px;
  background: #111;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 0 18px rgba(0,0,0,0.5);
  text-align: center;
}

.form-box h2 {
  margin-bottom: 20px;
  color: #1e90ff;
}

input {
  width: 90%;
  padding: 12px;
  margin-top: 12px;
  background: #222;
  border: 1px solid #333;
  border-radius: 6px;
  color: white;
}

input:focus {
  border-color: #1e90ff;
  outline: none;
}

button {
  margin-top: 20px;
  width: 100%;
  padding: 12px;
  background: #1e90ff;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
  font-size: 15px;
}

button:hover {
  background: #0077cc;
}

.error-msg {
  margin-top: 10px;
  color: #ff4d4d;
  font-weight: bold;
}
</style>

</head>
<body>

<div class="form-box">
  <h2>Login Admin</h2>

  <form method="POST">
    <input type="text" name="username" placeholder="Username admin" required>
    <input type="password" name="password" placeholder="Password" required>

    <button name="login">Masuk</button>

    <?php if ($error != "") echo "<p class='error-msg'>$error</p>"; ?>
  </form>
</div>

</body>
</html>

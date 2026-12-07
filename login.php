<?php
session_start();

// 1. Jika sudah login, langsung redirect ke data.php
if (isset($_SESSION['user_id'])) {
    header("Location: data.php");
    exit;
}

// 2. Jika ada pesan error dari proses_login.php, tampilkan
$error = $_SESSION['login_error'] ?? '';
// Hapus pesan error agar tidak muncul lagi saat refresh
unset($_SESSION['login_error']);

$status = $_GET['status'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Perpustakaan</title>
</head>
<body>
    <form action="proses_login.php" method="POST">
        <h2>Login Perpustakaan</h2>

        <label>Username : </label><br>
        <input type="text" id="username" name="username"><br><br>

        <label>Password : </label><br>
        <input type="password" id="password" name="password"><br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>
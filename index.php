<?php
session_start();
include "config.php";

$error = "";

// Kalau sudah login, langsung lempar ke dashboard
if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}

// Proses login saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // amankan input
    $u = mysqli_real_escape_string($koneksi, $username);

    $sql    = "SELECT * FROM tb_user WHERE username = '$u' LIMIT 1";
    $result = mysqli_query($koneksi, $sql);
    $user   = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password_hash'])) {
        // simpan ke session
        $_SESSION['id_user']      = $user['id_user'];
        $_SESSION['username']     = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['inisial']      = strtoupper(substr($user['nama_lengkap'], 0, 1));
        $_SESSION['role']         = $user['role'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sistem Penjadwalan Kuliah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-bg"></div>

    <div class="login-card">
        <div class="logo">
            <img src="assets/img/logo.png" alt="Logo Kampus">
        </div>
        <h1>Sistem Penjadwalan Mata Kuliah</h1>

        <?php if ($error): ?>
            <p style="color:#fff;background:#b91c1c;padding:8px 12px;
                      border-radius:8px;font-size:13px;margin-bottom:12px;">
                <?= htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form action="index.php" method="post" class="need-validation">
            <div class="form-group">
                <label for="username">Username</label>
                <input class="form-control" type="text" name="username" id="username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input class="form-control" type="password" name="password" id="password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-login">Masuk ke Dashboard</button>
        </form>
    </div>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>

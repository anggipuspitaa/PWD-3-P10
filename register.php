<?php
require_once 'session.php';
if (Auth::sudahLogin()) { header("Location: index.php"); exit; }

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama === "" || $username === "" || $password === "") {
        $error = "Semua field wajib diisi.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak sama.";
    } else {
        $hasil = (new Auth())->register($nama, $username, $password);
        if ($hasil === true) {
            header("Location: login.php?registered=1");
            exit;
        }
        $error = $hasil;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - Data Hewan</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth">
<div class="card">
  <h2>Register</h2>
  <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
    <label>Username</label>
    <input type="text" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
    <label>Password</label>
    <input type="password" name="password" required>
    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi" required>
    <button type="submit" class="btn primary full">Daftar</button>
  </form>
  <p class="note">Sudah punya akun? <a href="login.php">Login</a></p>
</div>
</body>
</html>

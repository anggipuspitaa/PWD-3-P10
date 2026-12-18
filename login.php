<?php
require_once 'session.php';
if (Auth::sudahLogin()) { header("Location: index.php"); exit; }

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new Auth();
    if ($auth->login(trim($_POST['username']), $_POST['password'])) {
        header("Location: index.php");
        exit;
    }
    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Data Hewan</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth">
<div class="card">
  <h2>Login</h2>
  <?php if (isset($_GET['registered'])): ?><div class="alert success">Registrasi berhasil, silakan login.</div><?php endif; ?>
  <?php if (isset($_GET['logout'])): ?><div class="alert success">Anda telah logout.</div><?php endif; ?>
  <?php if (isset($_GET['harus_login'])): ?><div class="alert error">Silakan login terlebih dahulu.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit" class="btn primary full">Masuk</button>
  </form>
  <p class="note">Belum punya akun? <a href="register.php">Register</a></p>
</div>
</body>
</html>

<?php
// Form bersama untuk tambah & ubah. Variabel: $judul, $row, $error
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $judul ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth">
<div class="card">
  <h2><?= $judul ?></h2>
  <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" onsubmit="return validasiForm(this)">
    <label>Nama</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>">
    <label>Umur (tahun)</label>
    <input type="number" name="umur" min="0" value="<?= htmlspecialchars($row['umur']) ?>">
    <label>Jenis</label>
    <select name="jenis">
      <option value="">-- Pilih --</option>
      <option value="Kucing" <?= $row['jenis'] === 'Kucing' ? 'selected' : '' ?>>Kucing</option>
      <option value="Anjing" <?= $row['jenis'] === 'Anjing' ? 'selected' : '' ?>>Anjing</option>
    </select>
    <button type="submit" class="btn primary full">Simpan</button>
    <a href="index.php" class="btn secondary full">Batal</a>
  </form>
</div>
<script src="assets/script.js"></script>
</body>
</html>

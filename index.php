<?php
require_once 'session.php';
Auth::wajibLogin();

$db = new Database();
$data = $db->tampilData('hewan');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Hewan</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <h1>Data Hewan</h1>
  <div>
    Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
    <a href="logout.php" class="btn danger small" onclick="return confirm('Yakin ingin logout?')">Logout</a>
  </div>
</header>

<main class="container">
  <?php if (isset($_GET['pesan'])): ?>
    <div class="alert success"><?= htmlspecialchars($_GET['pesan']) ?></div>
  <?php endif; ?>

  <a href="tambah.php" class="btn primary">+ Tambah Data</a>

  <table>
    <thead>
      <tr><th>No</th><th>Nama</th><th>Umur</th><th>Jenis</th><th>Suara</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$data): ?>
      <tr><td colspan="6" class="center">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($data as $i => $row):
        $hewan = buatHewan($row); ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($hewan->getNama()) ?></td>
        <td><?= (int)$hewan->getUmur() ?> tahun</td>
        <td><?= $hewan->getJenis() ?></td>
        <td><?= $hewan->getSuara() ?></td>
        <td>
          <a href="ubah.php?id=<?= $row['id'] ?>" class="btn warning small">Ubah</a>
          <a href="hapus.php?id=<?= $row['id'] ?>" class="btn danger small"
             onclick="return konfirmasiHapus('<?= htmlspecialchars($row['nama'], ENT_QUOTES) ?>')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
<script src="assets/script.js"></script>
</body>
</html>

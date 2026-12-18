<?php
require_once 'session.php';
Auth::wajibLogin();

$db = new Database();
$id = (int)($_GET['id'] ?? 0);
$row = $db->ambilData('hewan', ['id' => $id]);
if (!$row) { header("Location: index.php"); exit; }

$judul = "Ubah Data Hewan";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $row = [
        'nama'  => trim($_POST['nama']),
        'umur'  => $_POST['umur'],
        'jenis' => $_POST['jenis'],
    ];
    if ($row['nama'] === '' || $row['umur'] === '' || !in_array($row['jenis'], ['Kucing', 'Anjing'])) {
        $error = "Semua field wajib diisi dengan benar.";
    } else {
        $db->ubahData('hewan', $row, ['id' => $id]);
        header("Location: index.php?pesan=" . urlencode("Data berhasil diubah"));
        exit;
    }
}
require 'form_hewan.php';

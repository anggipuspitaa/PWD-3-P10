<?php
require_once 'session.php';
Auth::wajibLogin();

$judul = "Tambah Data Hewan";
$row = ['nama' => '', 'umur' => '', 'jenis' => ''];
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
        (new Database())->tambahData('hewan', $row);
        header("Location: index.php?pesan=" . urlencode("Data berhasil ditambahkan"));
        exit;
    }
}
require 'form_hewan.php';

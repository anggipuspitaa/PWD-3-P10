<?php
require_once 'session.php';
Auth::wajibLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    (new Database())->hapusData('hewan', ['id' => $id]);
}
header("Location: index.php?pesan=" . urlencode("Data berhasil dihapus"));
exit;

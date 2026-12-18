<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: anggota.php");
    exit;
}
cek_csrf();
$id = (int) ($_POST['id'] ?? 0);

$cek = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE anggota_id = :id");
$cek->execute(['id' => $id]);
if ($cek->fetchColumn() > 0) {
    set_flash('error', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.');
} else {
    $del = $pdo->prepare("DELETE FROM anggota WHERE id = :id");
    $del->execute(['id' => $id]);
    set_flash('sukses', 'Anggota berhasil dihapus.');
}
header("Location: anggota.php");
exit;

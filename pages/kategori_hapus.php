<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: kategori.php");
    exit;
}
cek_csrf();
$id = (int) ($_POST['id'] ?? 0);

// Kategori tidak boleh dihapus jika masih dipakai buku
$cek = $pdo->prepare("SELECT COUNT(*) FROM buku WHERE kategori_id = :id");
$cek->execute(['id' => $id]);
if ($cek->fetchColumn() > 0) {
    set_flash('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh buku.');
} else {
    $del = $pdo->prepare("DELETE FROM kategori WHERE id = :id");
    $del->execute(['id' => $id]);
    set_flash('sukses', 'Kategori berhasil dihapus.');
}
header("Location: kategori.php");
exit;

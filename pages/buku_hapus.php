<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: buku.php");
    exit;
}
cek_csrf();
$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT sampul FROM buku WHERE id = :id");
$stmt->execute(['id' => $id]);
$buku = $stmt->fetch();

if ($buku) {
    // Buku tidak boleh dihapus jika masih punya riwayat peminjaman
    $cek = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE buku_id = :id");
    $cek->execute(['id' => $id]);
    if ($cek->fetchColumn() > 0) {
        set_flash('error', 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.');
    } else {
        $del = $pdo->prepare("DELETE FROM buku WHERE id = :id");
        $del->execute(['id' => $id]);
        hapus_gambar($buku['sampul']);
        set_flash('sukses', 'Buku berhasil dihapus.');
    }
}
header("Location: buku.php");
exit;

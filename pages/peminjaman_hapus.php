<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: peminjaman.php");
    exit;
}
cek_csrf();
$id = (int) ($_POST['id'] ?? 0);

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT * FROM peminjaman WHERE id = :id FOR UPDATE");
    $stmt->execute(['id' => $id]);
    $pinjam = $stmt->fetch();

    if ($pinjam) {
        // Jika buku belum dikembalikan, kembalikan stoknya saat catatan dihapus
        if ($pinjam['status'] === 'Dipinjam') {
            $pdo->prepare("UPDATE buku SET stok = stok + 1 WHERE id = :id")->execute(['id' => $pinjam['buku_id']]);
        }
        $pdo->prepare("DELETE FROM peminjaman WHERE id = :id")->execute(['id' => $id]);
        $pdo->commit();
        set_flash('sukses', 'Catatan peminjaman berhasil dihapus.');
    } else {
        $pdo->rollBack();
        set_flash('error', 'Data peminjaman tidak ditemukan.');
    }
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash('error', 'Terjadi kesalahan saat menghapus data.');
}
header("Location: peminjaman.php");
exit;

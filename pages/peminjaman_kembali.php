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
    $stmt = $pdo->prepare("SELECT * FROM peminjaman WHERE id = :id AND status = 'Dipinjam' FOR UPDATE");
    $stmt->execute(['id' => $id]);
    $pinjam = $stmt->fetch();

    if ($pinjam) {
        $pdo->prepare("UPDATE peminjaman SET status = 'Dikembalikan', tanggal_kembali = CURDATE() WHERE id = :id")
            ->execute(['id' => $id]);
        $pdo->prepare("UPDATE buku SET stok = stok + 1 WHERE id = :id")
            ->execute(['id' => $pinjam['buku_id']]);
        $pdo->commit();
        set_flash('sukses', 'Buku berhasil dikembalikan. Stok bertambah.');
    } else {
        $pdo->rollBack();
        set_flash('error', 'Data peminjaman tidak ditemukan atau sudah dikembalikan.');
    }
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash('error', 'Terjadi kesalahan saat memproses pengembalian.');
}
header("Location: peminjaman.php");
exit;

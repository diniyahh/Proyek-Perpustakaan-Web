<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

// Pencarian dan filter status
$cari = trim($_GET['cari'] ?? '');
$status = $_GET['status'] ?? '';

$sql = "SELECT p.*, b.judul, a.nama AS nama_anggota, a.nim
        FROM peminjaman p
        JOIN buku b ON b.id = p.buku_id
        JOIN anggota a ON a.id = p.anggota_id
        WHERE 1=1";
$param = [];
if ($cari !== '') {
    $sql .= " AND (b.judul LIKE :cari OR a.nama LIKE :cari OR a.nim LIKE :cari)";
    $param['cari'] = "%$cari%";
}
if ($status === 'Dipinjam') {
    $sql .= " AND p.status = 'Dipinjam'";
} elseif ($status === 'Dikembalikan') {
    $sql .= " AND p.status = 'Dikembalikan'";
} elseif ($status === 'Terlambat') {
    $sql .= " AND p.status = 'Dipinjam' AND p.tanggal_jatuh_tempo < CURDATE()";
}
$sql .= " ORDER BY p.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($param);
$daftar = $stmt->fetchAll();

$judul_halaman = 'Peminjaman';
$menu_aktif = 'peminjaman';
$root = '../';
require '../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Peminjaman Buku</h1>
        <p class="sub">Catat peminjaman dan pengembalian buku.</p>
    </div>
    <a href="peminjaman_tambah.php" class="btn btn-tambah">+ Catat Peminjaman</a>
</div>

<section class="card">
    <form method="GET" class="filter">
        <input type="text" name="cari" placeholder="Cari judul buku, nama, atau NIM..." value="<?= e($cari) ?>">
        <select name="status">
            <option value="">Semua Status</option>
            <option value="Dipinjam" <?= $status === 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
            <option value="Terlambat" <?= $status === 'Terlambat' ? 'selected' : '' ?>>Terlambat</option>
            <option value="Dikembalikan" <?= $status === 'Dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
        </select>
        <button type="submit" class="btn">Cari</button>
        <?php if ($cari !== '' || $status !== ''): ?><a href="peminjaman.php" class="btn btn-abu">Reset</a><?php endif; ?>
    </form>

    <div class="tabel-wrap">
        <table>
            <thead>
                <tr><th>Buku</th><th>Peminjam</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$daftar): ?>
                <tr><td colspan="7" class="kosong">Data peminjaman tidak ditemukan.</td></tr>
            <?php endif; ?>
            <?php foreach ($daftar as $p): ?>
                <tr>
                    <td><?= e($p['judul']) ?></td>
                    <td><?= e($p['nama_anggota']) ?><br><small><?= e($p['nim']) ?></small></td>
                    <td><?= e(date('d-m-Y', strtotime($p['tanggal_pinjam']))) ?></td>
                    <td><?= e(date('d-m-Y', strtotime($p['tanggal_jatuh_tempo']))) ?></td>
                    <td><?= $p['tanggal_kembali'] ? e(date('d-m-Y', strtotime($p['tanggal_kembali']))) : '-' ?></td>
                    <td>
                        <?php if ($p['status'] === 'Dikembalikan'): ?>
                            <span class="badge badge-kembali">Dikembalikan</span>
                        <?php elseif ($p['tanggal_jatuh_tempo'] < date('Y-m-d')): ?>
                            <span class="badge badge-telat">Terlambat</span>
                        <?php else: ?>
                            <span class="badge badge-dipinjam">Dipinjam</span>
                        <?php endif; ?>
                    </td>
                    <td class="aksi">
                        <?php if ($p['status'] === 'Dipinjam'): ?>
                            <form method="POST" action="peminjaman_kembali.php" onsubmit="return confirm('Tandai buku sudah dikembalikan?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="btn btn-kecil btn-tambah">Kembalikan</button>
                            </form>
                        <?php endif; ?>
                        <form method="POST" action="peminjaman_hapus.php" onsubmit="return confirm('Hapus catatan peminjaman ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button type="submit" class="btn btn-kecil btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require '../includes/footer.php'; ?>

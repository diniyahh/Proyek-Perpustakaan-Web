<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

$cari = trim($_GET['cari'] ?? '');
$sql = "SELECT * FROM anggota";
$param = [];
if ($cari !== '') {
    $sql .= " WHERE nim LIKE :cari OR nama LIKE :cari OR email LIKE :cari";
    $param['cari'] = "%$cari%";
}
$sql .= " ORDER BY nama";
$stmt = $pdo->prepare($sql);
$stmt->execute($param);
$daftar = $stmt->fetchAll();

$judul_halaman = 'Data Anggota';
$menu_aktif = 'anggota';
$root = '../';
require '../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Data Anggota</h1>
        <p class="sub">Kelola anggota perpustakaan.</p>
    </div>
    <a href="anggota_tambah.php" class="btn btn-tambah">+ Tambah Anggota</a>
</div>

<section class="card">
    <form method="GET" class="filter">
        <input type="text" name="cari" placeholder="Cari NIM, nama, atau email..." value="<?= e($cari) ?>">
        <button type="submit" class="btn">Cari</button>
        <?php if ($cari !== ''): ?><a href="anggota.php" class="btn btn-abu">Reset</a><?php endif; ?>
    </form>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>No</th><th>NIM</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (!$daftar): ?>
                <tr><td colspan="6" class="kosong">Data anggota tidak ditemukan.</td></tr>
            <?php endif; ?>
            <?php $no = 1; foreach ($daftar as $a): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($a['nim']) ?></td>
                    <td><?= e($a['nama']) ?></td>
                    <td><?= e($a['email']) ?></td>
                    <td><?= e($a['telepon']) ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-edit" href="anggota_edit.php?id=<?= (int) $a['id'] ?>">Edit</a>
                        <form method="POST" action="anggota_hapus.php" onsubmit="return confirm('Hapus anggota ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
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

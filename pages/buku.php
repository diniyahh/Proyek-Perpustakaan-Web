<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

// Pencarian (LIKE) dan filter kategori
$cari = trim($_GET['cari'] ?? '');
$filter_kategori = (int) ($_GET['kategori'] ?? 0);

$sql = "SELECT b.*, k.nama_kategori FROM buku b JOIN kategori k ON k.id = b.kategori_id WHERE 1=1";
$param = [];
if ($cari !== '') {
    $sql .= " AND (b.judul LIKE :cari OR b.penulis LIKE :cari OR b.penerbit LIKE :cari)";
    $param['cari'] = "%$cari%";
}
if ($filter_kategori > 0) {
    $sql .= " AND b.kategori_id = :kategori";
    $param['kategori'] = $filter_kategori;
}
$sql .= " ORDER BY b.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($param);
$daftar = $stmt->fetchAll();

$kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

$judul_halaman = 'Data Buku';
$menu_aktif = 'buku';
$root = '../';
require '../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Data Buku</h1>
        <p class="sub">Kelola koleksi buku perpustakaan.</p>
    </div>
    <a href="buku_tambah.php" class="btn btn-tambah">+ Tambah Buku</a>
</div>

<section class="card">
    <form method="GET" class="filter">
        <input type="text" name="cari" placeholder="Cari judul, penulis, atau penerbit..." value="<?= e($cari) ?>">
        <select name="kategori">
            <option value="0">Semua Kategori</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= (int) $k['id'] ?>" <?= $filter_kategori === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Cari</button>
        <?php if ($cari !== '' || $filter_kategori > 0): ?><a href="buku.php" class="btn btn-abu">Reset</a><?php endif; ?>
    </form>

    <div class="tabel-wrap">
        <table>
            <thead>
                <tr><th>Sampul</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$daftar): ?>
                <tr><td colspan="7" class="kosong">Data buku tidak ditemukan.</td></tr>
            <?php endif; ?>
            <?php foreach ($daftar as $b): ?>
                <tr>
                    <td>
                        <?php if ($b['sampul']): ?>
                            <img class="thumb" src="../assets/uploads/<?= e($b['sampul']) ?>" alt="Sampul <?= e($b['judul']) ?>">
                        <?php else: ?>
                            <span class="thumb-kosong">📖</span>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= e($b['judul']) ?></strong><br><small><?= e($b['penerbit']) ?></small></td>
                    <td><?= e($b['penulis']) ?></td>
                    <td><?= e($b['nama_kategori']) ?></td>
                    <td><?= e($b['tahun_terbit']) ?></td>
                    <td>
                        <?php if ($b['stok'] > 0): ?>
                            <span class="badge badge-ada"><?= (int) $b['stok'] ?> tersedia</span>
                        <?php else: ?>
                            <span class="badge badge-habis">Habis</span>
                        <?php endif; ?>
                    </td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-edit" href="buku_edit.php?id=<?= (int) $b['id'] ?>">Edit</a>
                        <form method="POST" action="buku_hapus.php" onsubmit="return confirm('Hapus buku ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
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

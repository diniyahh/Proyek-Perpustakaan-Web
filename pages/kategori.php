<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

$error = '';
// Create: tambah kategori baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama = trim($_POST['nama_kategori'] ?? '');
    if ($nama === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        $cek = $pdo->prepare("SELECT id FROM kategori WHERE nama_kategori = :n");
        $cek->execute(['n' => $nama]);
        if ($cek->fetch()) {
            $error = 'Kategori sudah ada.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (:n)");
            $stmt->execute(['n' => $nama]);
            set_flash('sukses', 'Kategori berhasil ditambahkan.');
            header("Location: kategori.php");
            exit;
        }
    }
}

// Read: daftar kategori + jumlah buku
$daftar = $pdo->query(
    "SELECT k.*, COUNT(b.id) AS jumlah_buku
     FROM kategori k LEFT JOIN buku b ON b.kategori_id = k.id
     GROUP BY k.id ORDER BY k.nama_kategori"
)->fetchAll();

$judul_halaman = 'Kategori';
$menu_aktif = 'kategori';
$root = '../';
require '../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Kategori Buku</h1>
        <p class="sub">Kelola kategori untuk mengelompokkan koleksi buku.</p>
    </div>
</div>

<section class="card">
    <h2>Tambah Kategori</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" class="filter">
        <?= csrf_field() ?>
        <input type="text" name="nama_kategori" placeholder="Nama kategori baru" maxlength="60" required>
        <button type="submit" class="btn btn-tambah">+ Tambah</button>
    </form>
</section>

<section class="card">
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>No</th><th>Nama Kategori</th><th>Jumlah Buku</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (!$daftar): ?>
                <tr><td colspan="4" class="kosong">Belum ada kategori.</td></tr>
            <?php endif; ?>
            <?php $no = 1; foreach ($daftar as $k): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($k['nama_kategori']) ?></td>
                    <td><?= (int) $k['jumlah_buku'] ?></td>
                    <td class="aksi">
                        <a class="btn btn-kecil btn-edit" href="kategori_edit.php?id=<?= (int) $k['id'] ?>">Edit</a>
                        <form method="POST" action="kategori_hapus.php" onsubmit="return confirm('Hapus kategori ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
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

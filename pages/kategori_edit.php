<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM kategori WHERE id = :id");
$stmt->execute(['id' => $id]);
$kategori = $stmt->fetch();
if (!$kategori) {
    set_flash('error', 'Kategori tidak ditemukan.');
    header("Location: kategori.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama = trim($_POST['nama_kategori'] ?? '');
    if ($nama === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        $cek = $pdo->prepare("SELECT id FROM kategori WHERE nama_kategori = :n AND id <> :id");
        $cek->execute(['n' => $nama, 'id' => $id]);
        if ($cek->fetch()) {
            $error = 'Nama kategori sudah dipakai.';
        } else {
            $upd = $pdo->prepare("UPDATE kategori SET nama_kategori = :n WHERE id = :id");
            $upd->execute(['n' => $nama, 'id' => $id]);
            set_flash('sukses', 'Kategori berhasil diperbarui.');
            header("Location: kategori.php");
            exit;
        }
    }
    $kategori['nama_kategori'] = $nama;
}

$judul_halaman = 'Edit Kategori';
$menu_aktif = 'kategori';
$root = '../';
require '../includes/header.php';
?>
<h1>Edit Kategori</h1>
<p class="sub">Ubah nama kategori buku.</p>
<section class="card">
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <div class="form-grup">
            <label for="nama_kategori">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" maxlength="60" value="<?= e($kategori['nama_kategori']) ?>" required>
        </div>
        <div class="form-aksi">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="kategori.php" class="btn btn-abu">Batal</a>
        </div>
    </form>
</section>
<?php require '../includes/footer.php'; ?>

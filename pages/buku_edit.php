<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM buku WHERE id = :id");
$stmt->execute(['id' => $id]);
$buku = $stmt->fetch();
if (!$buku) {
    set_flash('error', 'Buku tidak ditemukan.');
    header("Location: buku.php");
    exit;
}

$kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$errors = [];
$data = $buku;
$sampul_lama = $buku['sampul'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $data['judul'] = trim($_POST['judul'] ?? '');
    $data['penulis'] = trim($_POST['penulis'] ?? '');
    $data['penerbit'] = trim($_POST['penerbit'] ?? '');
    $data['tahun_terbit'] = (int) ($_POST['tahun_terbit'] ?? 0);
    $data['stok'] = (int) ($_POST['stok'] ?? 0);
    $data['kategori_id'] = (int) ($_POST['kategori_id'] ?? 0);

    if ($data['judul'] === '') $errors[] = 'Judul wajib diisi.';
    if ($data['penulis'] === '') $errors[] = 'Penulis wajib diisi.';
    if ($data['penerbit'] === '') $errors[] = 'Penerbit wajib diisi.';
    if ($data['tahun_terbit'] < 1900 || $data['tahun_terbit'] > (int) date('Y') + 1) $errors[] = 'Tahun terbit tidak valid.';
    if ($data['stok'] < 0) $errors[] = 'Stok tidak boleh negatif.';

    $cek = $pdo->prepare("SELECT id FROM kategori WHERE id = :id");
    $cek->execute(['id' => $data['kategori_id']]);
    if (!$cek->fetch()) $errors[] = 'Kategori tidak valid.';

    $sampul_baru = upload_gambar($_FILES['sampul'] ?? null, $err_upload);
    if ($err_upload) $errors[] = $err_upload;

    if ($errors) {
        hapus_gambar($sampul_baru);
    } else {
        $upd = $pdo->prepare(
            "UPDATE buku SET kategori_id = :kategori_id, judul = :judul, penulis = :penulis,
             penerbit = :penerbit, tahun_terbit = :tahun, stok = :stok, sampul = :sampul WHERE id = :id"
        );
        $upd->execute([
            'kategori_id' => $data['kategori_id'],
            'judul' => $data['judul'],
            'penulis' => $data['penulis'],
            'penerbit' => $data['penerbit'],
            'tahun' => $data['tahun_terbit'],
            'stok' => $data['stok'],
            'sampul' => $sampul_baru ?? $buku['sampul'],
            'id' => $id,
        ]);
        if ($sampul_baru) {
            hapus_gambar($buku['sampul']); // hapus sampul lama
        }
        set_flash('sukses', 'Data buku berhasil diperbarui.');
        header("Location: buku.php");
        exit;
    }
}

$judul_halaman = 'Edit Buku';
$menu_aktif = 'buku';
$root = '../';
require '../includes/header.php';
?>
<h1>Edit Buku</h1>
<p class="sub">Perbarui data buku.</p>
<section class="card">
    <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php $tombol = 'Simpan Perubahan'; require '../includes/form_buku.php'; ?>
    </form>
</section>
<?php require '../includes/footer.php'; ?>

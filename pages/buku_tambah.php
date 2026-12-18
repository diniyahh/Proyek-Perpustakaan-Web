<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

$kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$errors = [];
$data = ['judul' => '', 'penulis' => '', 'penerbit' => '', 'tahun_terbit' => date('Y'), 'stok' => 1, 'kategori_id' => ''];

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

    $sampul = upload_gambar($_FILES['sampul'] ?? null, $err_upload);
    if ($err_upload) $errors[] = $err_upload;

    if ($errors) {
        hapus_gambar($sampul);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO buku (kategori_id, judul, penulis, penerbit, tahun_terbit, stok, sampul)
             VALUES (:kategori_id, :judul, :penulis, :penerbit, :tahun, :stok, :sampul)"
        );
        $stmt->execute([
            'kategori_id' => $data['kategori_id'],
            'judul' => $data['judul'],
            'penulis' => $data['penulis'],
            'penerbit' => $data['penerbit'],
            'tahun' => $data['tahun_terbit'],
            'stok' => $data['stok'],
            'sampul' => $sampul,
        ]);
        set_flash('sukses', 'Buku berhasil ditambahkan.');
        header("Location: buku.php");
        exit;
    }
}

$judul_halaman = 'Tambah Buku';
$menu_aktif = 'buku';
$root = '../';
require '../includes/header.php';
?>
<h1>Tambah Buku</h1>
<p class="sub">Isi data buku baru.</p>
<section class="card">
    <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php $tombol = 'Simpan Buku'; require '../includes/form_buku.php'; ?>
    </form>
</section>
<?php require '../includes/footer.php'; ?>

<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM anggota WHERE id = :id");
$stmt->execute(['id' => $id]);
$anggota = $stmt->fetch();
if (!$anggota) {
    set_flash('error', 'Anggota tidak ditemukan.');
    header("Location: anggota.php");
    exit;
}

$errors = [];
$data = $anggota;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    foreach (['nim', 'nama', 'email', 'telepon'] as $k) {
        $data[$k] = trim($_POST[$k] ?? '');
    }
    if ($data['nim'] === '') $errors[] = 'NIM wajib diisi.';
    if ($data['nama'] === '') $errors[] = 'Nama wajib diisi.';
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if ($data['telepon'] !== '' && !preg_match('/^[0-9+\-\s]{6,20}$/', $data['telepon'])) $errors[] = 'Format telepon tidak valid.';

    if (!$errors) {
        $cek = $pdo->prepare("SELECT id FROM anggota WHERE nim = :nim AND id <> :id");
        $cek->execute(['nim' => $data['nim'], 'id' => $id]);
        if ($cek->fetch()) $errors[] = 'NIM sudah dipakai anggota lain.';
    }

    if (!$errors) {
        $upd = $pdo->prepare("UPDATE anggota SET nim = :nim, nama = :nama, email = :email, telepon = :telepon WHERE id = :id");
        $upd->execute([
            'nim' => $data['nim'],
            'nama' => $data['nama'],
            'email' => $data['email'] ?: null,
            'telepon' => $data['telepon'] ?: null,
            'id' => $id,
        ]);
        set_flash('sukses', 'Data anggota berhasil diperbarui.');
        header("Location: anggota.php");
        exit;
    }
}

$judul_halaman = 'Edit Anggota';
$menu_aktif = 'anggota';
$root = '../';
require '../includes/header.php';
?>
<h1>Edit Anggota</h1>
<p class="sub">Perbarui data anggota.</p>
<section class="card">
    <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <?php $tombol = 'Simpan Perubahan'; require '../includes/form_anggota.php'; ?>
    </form>
</section>
<?php require '../includes/footer.php'; ?>

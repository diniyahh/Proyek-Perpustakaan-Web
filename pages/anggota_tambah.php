<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

$errors = [];
$data = ['nim' => '', 'nama' => '', 'email' => '', 'telepon' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    foreach ($data as $k => $v) {
        $data[$k] = trim($_POST[$k] ?? '');
    }
    if ($data['nim'] === '') $errors[] = 'NIM wajib diisi.';
    if ($data['nama'] === '') $errors[] = 'Nama wajib diisi.';
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if ($data['telepon'] !== '' && !preg_match('/^[0-9+\-\s]{6,20}$/', $data['telepon'])) $errors[] = 'Format telepon tidak valid.';

    if (!$errors) {
        $cek = $pdo->prepare("SELECT id FROM anggota WHERE nim = :nim");
        $cek->execute(['nim' => $data['nim']]);
        if ($cek->fetch()) $errors[] = 'NIM sudah terdaftar.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO anggota (nim, nama, email, telepon) VALUES (:nim, :nama, :email, :telepon)");
        $stmt->execute([
            'nim' => $data['nim'],
            'nama' => $data['nama'],
            'email' => $data['email'] ?: null,
            'telepon' => $data['telepon'] ?: null,
        ]);
        set_flash('sukses', 'Anggota berhasil ditambahkan.');
        header("Location: anggota.php");
        exit;
    }
}

$judul_halaman = 'Tambah Anggota';
$menu_aktif = 'anggota';
$root = '../';
require '../includes/header.php';
?>
<h1>Tambah Anggota</h1>
<p class="sub">Isi data anggota baru.</p>
<section class="card">
    <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="POST">
        <?= csrf_field() ?>
        <?php $tombol = 'Simpan Anggota'; require '../includes/form_anggota.php'; ?>
    </form>
</section>
<?php require '../includes/footer.php'; ?>

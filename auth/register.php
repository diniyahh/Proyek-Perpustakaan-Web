<?php
require '../config/koneksi.php';
require '../config/session.php';

if (!empty($_SESSION['user_id'])) {
    header("Location: ../pages/dashboard.php");
    exit;
}

$errors = [];
$nama = $username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) $errors[] = 'Username 4-20 karakter (huruf, angka, underscore).';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $konfirmasi) $errors[] = 'Konfirmasi password tidak sama.';

    if (!$errors) {
        $cek = $pdo->prepare("SELECT id FROM users WHERE username = :username");
        $cek->execute(['username' => $username]);
        if ($cek->fetch()) {
            $errors[] = 'Username sudah digunakan.';
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO users (nama, username, password) VALUES (:nama, :username, :password)");
        $stmt->execute([
            'nama' => $nama,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        set_flash('sukses', 'Registrasi berhasil. Silakan login.');
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Perpustakaan Sederhana</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-body">
<main class="auth-card">
    <h1>Buat Akun</h1>
    <p class="sub">Daftar sebagai petugas perpustakaan</p>

    <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>

    <form method="POST" autocomplete="off">
        <?= csrf_field() ?>
        <div class="form-grup">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required>
        </div>
        <div class="form-grup">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required>
        </div>
        <div class="form-grup">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-grup">
            <label for="konfirmasi">Konfirmasi Password</label>
            <input type="password" id="konfirmasi" name="konfirmasi" required>
        </div>
        <button type="submit" class="btn">Daftar</button>
    </form>
    <p class="auth-link">Sudah punya akun? <a href="login.php">Login</a></p>
</main>
</body>
</html>

<?php
require '../config/koneksi.php';
require '../config/session.php';

if (!empty($_SESSION['user_id'])) {
    header("Location: ../pages/dashboard.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        header("Location: ../pages/dashboard.php");
        exit;
    }
    $error = 'Username atau password salah.';
}
$flash = ambil_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Perpustakaan Sederhana</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-body">
<main class="auth-card">
    <h1>📚 Perpustakaan</h1>
    <p class="sub">Silakan login untuk melanjutkan</p>

    <?php if ($flash): ?><div class="alert alert-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <form method="POST" autocomplete="off">
        <?= csrf_field() ?>
        <div class="form-grup">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($_POST['username'] ?? '') ?>" required>
        </div>
        <div class="form-grup">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
    <p class="auth-link">Belum punya akun? <a href="register.php">Daftar</a></p>
    <p class="demo">Akun demo: <strong>admin</strong> / <strong>admin123</strong></p>
</main>
</body>
</html>

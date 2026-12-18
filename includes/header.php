<?php
// Variabel yang diharapkan: $judul_halaman, $root ('' untuk root, '../' untuk subfolder), $menu_aktif
$root = $root ?? '../';
$menu_aktif = $menu_aktif ?? '';
$flash = ambil_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul_halaman ?? 'Perpustakaan') ?> | Perpustakaan Sederhana</title>
    <link rel="stylesheet" href="<?= $root ?>assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="<?= $root ?>pages/dashboard.php">📚 Perpustakaan</a>
        <button class="menu-toggle" type="button" aria-label="Buka menu" onclick="document.getElementById('menu').classList.toggle('terbuka')">☰</button>
        <nav id="menu" class="nav">
            <a href="<?= $root ?>pages/dashboard.php" class="<?= $menu_aktif === 'dashboard' ? 'aktif' : '' ?>">Dashboard</a>
            <a href="<?= $root ?>pages/buku.php" class="<?= $menu_aktif === 'buku' ? 'aktif' : '' ?>">Buku</a>
            <a href="<?= $root ?>pages/kategori.php" class="<?= $menu_aktif === 'kategori' ? 'aktif' : '' ?>">Kategori</a>
            <a href="<?= $root ?>pages/anggota.php" class="<?= $menu_aktif === 'anggota' ? 'aktif' : '' ?>">Anggota</a>
            <a href="<?= $root ?>pages/peminjaman.php" class="<?= $menu_aktif === 'peminjaman' ? 'aktif' : '' ?>">Peminjaman</a>
            <span class="nav-user">Halo, <?= e($_SESSION['nama'] ?? '') ?></span>
            <a href="<?= $root ?>auth/logout.php" class="btn btn-kecil btn-hapus">Logout</a>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div>
<?php endif; ?>

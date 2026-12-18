<?php
require '../config/koneksi.php';
require '../config/session.php';
wajib_login();

$total_buku     = $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$total_anggota  = $pdo->query("SELECT COUNT(*) FROM anggota")->fetchColumn();
$sedang_pinjam  = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam'")->fetchColumn();
$terlambat      = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam' AND tanggal_jatuh_tempo < CURDATE()")->fetchColumn();

$terbaru = $pdo->query(
    "SELECT p.*, b.judul, a.nama AS nama_anggota
     FROM peminjaman p
     JOIN buku b ON b.id = p.buku_id
     JOIN anggota a ON a.id = p.anggota_id
     ORDER BY p.id DESC LIMIT 5"
)->fetchAll();

$judul_halaman = 'Dashboard';
$menu_aktif = 'dashboard';
$root = '../';
require '../includes/header.php';
?>
<h1>Dashboard</h1>
<p class="sub">Ringkasan data perpustakaan.</p>

<section class="statistik">
    <div class="stat"><div class="angka"><?= (int) $total_buku ?></div><div class="label">Judul Buku</div></div>
    <div class="stat"><div class="angka"><?= (int) $total_anggota ?></div><div class="label">Anggota</div></div>
    <div class="stat"><div class="angka"><?= (int) $sedang_pinjam ?></div><div class="label">Sedang Dipinjam</div></div>
    <div class="stat"><div class="angka"><?= (int) $terlambat ?></div><div class="label">Terlambat</div></div>
</section>

<section class="card">
    <h2>Peminjaman Terbaru</h2>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Buku</th><th>Peminjam</th><th>Tgl Pinjam</th><th>Status</th></tr></thead>
            <tbody>
            <?php if (!$terbaru): ?>
                <tr><td colspan="4" class="kosong">Belum ada transaksi peminjaman.</td></tr>
            <?php endif; ?>
            <?php foreach ($terbaru as $row): ?>
                <tr>
                    <td><?= e($row['judul']) ?></td>
                    <td><?= e($row['nama_anggota']) ?></td>
                    <td><?= e(date('d-m-Y', strtotime($row['tanggal_pinjam']))) ?></td>
                    <td>
                        <?php if ($row['status'] === 'Dikembalikan'): ?>
                            <span class="badge badge-kembali">Dikembalikan</span>
                        <?php elseif ($row['tanggal_jatuh_tempo'] < date('Y-m-d')): ?>
                            <span class="badge badge-telat">Terlambat</span>
                        <?php else: ?>
                            <span class="badge badge-dipinjam">Dipinjam</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require '../includes/footer.php'; ?>
